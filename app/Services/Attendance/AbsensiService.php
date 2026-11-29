<?php

declare(strict_types=1);

namespace App\Services\Attendance;

use App\Models\Master\AnggotaModel;
use App\Models\Master\KegiatanModel;
use App\Models\Attendance\KehadiranKegiatanModel;
use App\Models\Finance\KeuanganAnggotaModel;
use App\Services\Rotation\JabatanService;
use App\Services\Finance\KeuanganAnggotaService;
use App\Services\Member\AnggotaService;
use App\Services\Core\PembuatKode;
use Config\Database;

class AbsensiService
{
    protected KegiatanModel $kegiatanModel;
    protected KehadiranKegiatanModel $kehadiranKegiatanModel;
    protected KeuanganAnggotaModel $keuanganAnggotaModel;
    protected JabatanService $jabatanService;
    protected KeuanganAnggotaService $keuanganAnggotaService;
    protected AnggotaService $anggotaService;
    protected AnggotaModel $anggotaModel;
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->kegiatanModel = new KegiatanModel();
        $this->kehadiranKegiatanModel = new KehadiranKegiatanModel();
        $this->keuanganAnggotaModel = new KeuanganAnggotaModel();
        $this->jabatanService = new JabatanService();
        $this->keuanganAnggotaService = new KeuanganAnggotaService();
        $this->anggotaService = new AnggotaService();
        $this->anggotaModel = new AnggotaModel();
    }

    /**
     * Perbarui status kehadiran kegiatan dan catat denda
     * Dengan validasi: tidak ada denda jika kegiatan terjadi sebelum tanggal gabung
     */
    public function perbaruiStatusKegiatan(int $memberId, int $activityId, string $status, int $userId): array
    {
        $kegiatan = $this->kegiatanModel->find($activityId);
        if (!$kegiatan) {
            return ['success' => false, 'message' => 'Kegiatan tidak ditemukan'];
        }

        // --- CHECK: Kegiatan sebelum tanggal gabung = EXEMPT ---
        $tanggalKegiatan = $kegiatan['tanggal_kegiatan'] ?? null;
        if ($tanggalKegiatan && $this->anggotaService->isExemptBeforeJoinDate($memberId, $tanggalKegiatan)) {
            return [
                'success' => true,
                'kehadiran_id' => null,
                'denda' => 0,
                'exempt' => true,
                'message' => 'Anggota exempt dari kegiatan ini (terjadi sebelum tanggal gabung)',
            ];
        }

        // --- JABATAN LOGIC ---
        $statusOtomatis = $this->jabatanService->getStatusKehadiranOtomatis($memberId);
        if ($statusOtomatis === 'Hadir') {
            $status = 'Hadir';
        }
        if ($statusOtomatis === 'Tidak Hadir') {
            $status = 'Tidak Hadir';
        }

        $dendaNormal = ($status === 'Hadir') ? 0 : ($kegiatan['denda_standar'] ?? 0);
        $denda = $this->jabatanService->hitungDendaDenganJabatan($memberId, $dendaNormal);

        // Upsert kehadiran_kegiatan
        $existing = $this->kehadiranKegiatanModel
            ->where('anggota_id', $memberId)
            ->where('kegiatan_id', $activityId)
            ->first();

        $kehadiranId = null;
        $dendaLama = 0;
        $statusPembayaran = $denda > 0 ? 'belum_bayar' : 'lunas';
        
        if ($existing) {
            $dendaLama = (int) ($existing['jumlah_denda'] ?? 0);
            $this->kehadiranKegiatanModel->update($existing['id'], [
                'status_kehadiran' => $status,
                'jumlah_denda' => $denda,
                'jumlah_dibayar' => 0,
                'sisa' => $denda,
                'status_pembayaran' => $statusPembayaran,
            ]);
            $kehadiranId = (int) $existing['id'];
        } else {
            $kehadiranId = (int) $this->kehadiranKegiatanModel->insert([
                'kode_kehadiran' => PembuatKode::generate('HDR', 'kehadiran_kegiatan', 'kode_kehadiran'),
                'anggota_id' => $memberId,
                'kegiatan_id' => $activityId,
                'status_kehadiran' => $status,
                'jumlah_denda' => $denda,
                'jumlah_dibayar' => 0,
                'sisa' => $denda,
                'status_pembayaran' => $statusPembayaran,
            ]);
        }
        
        // FIX: Sinkronkan total_denda ke tabel anggota
        $selisihDenda = $denda - $dendaLama;
        if ($selisihDenda != 0) {
            $anggota = $this->anggotaModel->find($memberId);
            if ($anggota) {
                $totalDendaBaru = (int) ($anggota['total_denda'] ?? 0) + $selisihDenda;
                $totalDendaBelumBayarBaru = (int) ($anggota['total_denda_belum_bayar'] ?? 0) + $selisihDenda;
                
                $this->anggotaModel->update($memberId, [
                    'total_denda' => max(0, $totalDendaBaru),
                    'total_denda_belum_bayar' => max(0, $totalDendaBelumBayarBaru),
                    'last_transaction_date' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // Catat denda di keuangan_anggota jika ada denda
        if ($denda > 0 && $kehadiranId) {
            $this->catatDendaKehadiran($memberId, $kehadiranId, $denda, $kegiatan, $userId);
        }

        return ['success' => true, 'kehadiran_id' => $kehadiranId, 'denda' => $denda];
    }

    /**
     * Simpan batch kehadiran kegiatan untuk satu aktivitas
     * Dengan validasi: exclude anggota yang belum gabung saat kegiatan berlangsung
     */
    public function simpanKegiatanBatch(int $activityId, array $membersData, int $userId): array
    {
        $kegiatan = $this->kegiatanModel->find($activityId);
        if (!$kegiatan) {
            return ['success' => false, 'message' => 'Kegiatan tidak ditemukan', 'code' => 404];
        }

        if (!empty($kegiatan['dikunci'])) {
            return ['success' => false, 'message' => 'Kegiatan sudah dikunci, tidak dapat disimpan', 'code' => 409];
        }

        $db = $this->db;
        $db->transStart();

        $totalHadir = 0;
        $totalTidakHadir = 0;
        $totalDenda = 0;
        $totalExempt = 0;

        $tanggalKegiatan = $kegiatan['tanggal_kegiatan'] ?? null;

        foreach ($membersData as $memberIdRaw => $hadir) {
            $memberId = (int) $memberIdRaw;
            if ($memberId <= 0) {
                continue;
            }

            $isHadir = filter_var($hadir, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
            $isHadir = ($isHadir === null) ? false : $isHadir;

            // --- CHECK: Kegiatan sebelum tanggal gabung = EXEMPT ---
            if ($tanggalKegiatan && $this->anggotaService->isExemptBeforeJoinDate($memberId, $tanggalKegiatan)) {
                $totalExempt++;
                continue; // Skip, tidak dihitung
            }

            // --- JABATAN LOGIC ---
            $statusOtomatis = $this->jabatanService->getStatusKehadiranOtomatis($memberId);
            if ($statusOtomatis === 'Hadir') {
                $isHadir = true;
            } elseif ($statusOtomatis === 'Tidak Hadir') {
                $isHadir = false;
            }

            $status = $isHadir ? 'Hadir' : 'Tidak Hadir';
            $dendaNormal = $isHadir ? 0 : (int) ($kegiatan['denda_standar'] ?? 0);
            $denda = $this->jabatanService->hitungDendaDenganJabatan($memberId, $dendaNormal);

            if ($isHadir) {
                $totalHadir++;
            } else {
                $totalTidakHadir++;
                $totalDenda += $denda;
            }

            $existing = $this->kehadiranKegiatanModel
                ->where('anggota_id', $memberId)
                ->where('kegiatan_id', $activityId)
                ->first();

            $dendaLama = 0;
            if ($existing) {
                $dendaLama = (int) ($existing['jumlah_denda'] ?? 0);
                $this->kehadiranKegiatanModel->update($existing['id'], [
                    'status_kehadiran' => $status,
                    'jumlah_denda' => $denda,
                    'jumlah_dibayar' => 0,
                    'sisa' => $denda,
                    'status_pembayaran' => $denda > 0 ? 'belum_bayar' : 'lunas',
                ]);
            } else {
                $insert = [
                    'anggota_id' => $memberId,
                    'kegiatan_id' => $activityId,
                    'status_kehadiran' => $status,
                    'jumlah_denda' => $denda,
                    'jumlah_dibayar' => 0,
                    'sisa' => $denda,
                    'status_pembayaran' => $denda > 0 ? 'belum_bayar' : 'lunas',
                ];

                if ($db->fieldExists('kode_kehadiran', 'kehadiran_kegiatan')) {
                    $insert['kode_kehadiran'] = PembuatKode::generate('HDR', 'kehadiran_kegiatan', 'kode_kehadiran');
                }

                $this->kehadiranKegiatanModel->insert($insert);
            }
            
            // FIX: Sinkronkan total_denda ke tabel anggota
            $selisihDenda = $denda - $dendaLama;
            if ($selisihDenda != 0) {
                $anggota = $this->anggotaModel->find($memberId);
                if ($anggota) {
                    $totalDendaBaru = (int) ($anggota['total_denda'] ?? 0) + $selisihDenda;
                    $totalDendaBelumBayarBaru = (int) ($anggota['total_denda_belum_bayar'] ?? 0) + $selisihDenda;
                    
                    $this->anggotaModel->update($memberId, [
                        'total_denda' => max(0, $totalDendaBaru),
                        'total_denda_belum_bayar' => max(0, $totalDendaBelumBayarBaru),
                        'last_transaction_date' => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }

        $db->transComplete();
        if ($db->transStatus() === false) {
            return ['success' => false, 'message' => 'Gagal menyimpan data', 'code' => 500];
        }

        $message = "Data kegiatan berhasil disimpan";
        if ($totalExempt > 0) {
            $message .= ". $totalExempt anggota exempt (kegiatan sebelum tanggal gabung)";
        }

        return [
            'success' => true,
            'message' => $message,
            'ringkasan' => [
                'hadir' => $totalHadir,
                'tidak_hadir' => $totalTidakHadir,
                'total_denda' => $totalDenda,
                'exempt' => $totalExempt,
            ],
        ];
    }

    /**
     * Ambil daftar anggota yang valid untuk absensi kegiatan tertentu.
     * Exclude anggota yang belum gabung saat kegiatan berlangsung.
     *
     * @param int $activityId
     * @return array
     */
    public function getAnggotaValidUntukKegiatan(int $activityId): array
    {
        $kegiatan = $this->kegiatanModel->find($activityId);
        if (!$kegiatan) {
            return [];
        }

        $tanggalKegiatan = $kegiatan['tanggal_kegiatan'] ?? null;

        // Ambil semua anggota aktif
        $anggotaAktif = $this->anggotaModel
            ->select('id, nama_lengkap, nomor_absen, tanggal_gabung, jabatan, status_aktif, status_pending')
            ->where('status_aktif', 1)
            ->where('status_pending', 0)
            ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
            ->findAll();

        // Filter berdasarkan tanggal gabung
        $valid = [];
        foreach ($anggotaAktif as $a) {
            if ($tanggalKegiatan && $this->anggotaService->isExemptBeforeJoinDate($a['id'], $tanggalKegiatan)) {
                continue; // Skip jika kegiatan sebelum gabung
            }
            $valid[] = $a;
        }

        return $valid;
    }

    /**
     * Catat atau perbarui transaksi denda kehadiran di keuangan_anggota
     */
    private function catatDendaKehadiran(int $memberId, int $kehadiranId, int $denda, array $kegiatan, int $userId): void
    {
        $db = $this->db;
        $db->transStart();

        try {
            $transaksiDenda = $this->keuanganAnggotaModel
                ->where('referensi_id', $kehadiranId)
                ->where('referensi_tipe', 'kehadiran_kegiatan')
                ->first();

            if ($transaksiDenda) {
                $this->keuanganAnggotaModel->update($transaksiDenda['id'], [
                    'nominal' => $denda,
                    'sisa' => $denda,
                    'jumlah_dibayar' => 0,
                    'status_pembayaran' => 'belum_bayar',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            } else {
                $keuanganAnggotaId = (int) $this->keuanganAnggotaModel->catatTransaksi([
                    'anggota_id' => $memberId,
                    'jenis_transaksi' => 'denda_kehadiran',
                    'nominal' => $denda,
                    'status_pembayaran' => 'belum_bayar',
                    'jumlah_dibayar' => 0,
                    'sisa' => $denda,
                    'keterangan' => 'Denda kehadiran - ' . $kegiatan['nama_kegiatan'],
                    'referensi_id' => $kehadiranId,
                    'referensi_tipe' => 'kehadiran_kegiatan',
                    'tanggal_transaksi' => $kegiatan['tanggal_kegiatan'],
                    'dibuat_oleh' => $userId,
                ]);

                // Auto-deduct saldo jika anggota punya saldo
                $this->keuanganAnggotaService->autoDeductSaldo($memberId, $denda, 'denda', $keuanganAnggotaId, 'kehadiran_kegiatan');
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            $db->transRollback();
            // Log error tapi tetap lanjut
        }
    }
}