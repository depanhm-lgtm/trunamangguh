<?php

declare(strict_types=1);

namespace App\Services\Member;

use App\Models\Master\AnggotaModel;
use App\Models\Attendance\KehadiranKegiatanModel;
use App\Models\Attendance\KehadiranRotasiModel;
use App\Models\Finance\KeuanganAnggotaModel;
use App\Models\Finance\PinjamanModel;
use Config\Database;

class AnggotaService
{
    protected AnggotaModel $anggotaModel;
    protected KehadiranKegiatanModel $kehadiranKegiatanModel;
    protected KehadiranRotasiModel $kehadiranRotasiModel;
    protected KeuanganAnggotaModel $keuanganAnggotaModel;
    protected PinjamanModel $pinjamanModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
        $this->kehadiranKegiatanModel = new KehadiranKegiatanModel();
        $this->kehadiranRotasiModel = new KehadiranRotasiModel();
        $this->keuanganAnggotaModel = new KeuanganAnggotaModel();
        $this->pinjamanModel = new PinjamanModel();
    }

    /**
     * Refresh nomor_absen untuk semua anggota aktif.
     * Mengisi ulang urutan dimulai dari 1, 2, 3, dst.
     * Dipanggil otomatis saat ada anggota yang keluar/nonaktif/dihapus.
     *
     * @return array{success: bool, message: string, count: int}
     */
    public function refreshNomorAbsen(): array
    {
        $db = Database::connect();

        try {
            // Ambil semua anggota aktif, urut berdasarkan nomor_absen saat ini
            // Jika nomor_absen NULL, gunakan ID sebagai fallback
            $anggotaAktif = $this->anggotaModel
                ->select('id, nomor_absen, tanggal_gabung')
                ->where('status_aktif', 1)
                ->where('status_pending', 0)
                ->orderBy('CAST(nomor_absen AS UNSIGNED)', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll();

            if (empty($anggotaAktif)) {
                return ['success' => true, 'message' => 'Tidak ada anggota aktif untuk di-refresh', 'count' => 0];
            }

            $db->transStart();

            // Set null terlebih dahulu untuk menghindari bentrok UNIQUE constraint
            $this->anggotaModel->builder()
                ->where('status_aktif', 1)
                ->where('status_pending', 0)
                ->update(['nomor_absen' => null]);

            $no = 1;
            foreach ($anggotaAktif as $anggota) {
                $this->anggotaModel->update($anggota['id'], [
                    'nomor_absen' => $no,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                $no++;
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return ['success' => false, 'message' => 'Gagal menyimpan perubahan', 'count' => 0];
            }

            return [
                'success' => true,
                'message' => "Nomor absen berhasil di-refresh untuk " . count($anggotaAktif) . " anggota",
                'count' => count($anggotaAktif),
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage(), 'count' => 0];
        }
    }

    /**
     * Cek apakah kegiatan/rotasi terjadi sebelum tanggal gabung anggota.
     * Jika ya, anggota dianggap exempt dari absensi tersebut.
     *
     * @param int $anggotaId
     * @param string $tanggalEvent Tanggal kegiatan/rotasi (Y-m-d)
     * @return bool True jika exempt (sebelum tanggal gabung)
     */
    public function isExemptBeforeJoinDate(int $anggotaId, string $tanggalEvent): bool
    {
        $anggota = $this->anggotaModel->find($anggotaId);
        if (!$anggota) {
            return true; // Safety: jika anggota tidak ditemukan, exempt
        }

        $tanggalGabung = $anggota['tanggal_gabung'] ?? null;
        if (!$tanggalGabung) {
            return false; // Jika tidak ada tanggal gabung, tidak exempt
        }

        // Compare dates (only date part, not time)
        $joinDate = new \DateTime($tanggalGabung);
        $eventDate = new \DateTime($tanggalEvent);

        return $eventDate < $joinDate;
    }

    /**
     * Cek apakah anggota masih dalam masa bebas denda (30 hari pertama).
     *
     * @param int $anggotaId
     * @return bool True jika masih dalam masa bebas
     */
    public function isInFreePeriod(int $anggotaId): bool
    {
        $anggota = $this->anggotaModel->find($anggotaId);
        if (!$anggota) {
            return false;
        }

        $tanggalGabung = $anggota['tanggal_gabung'] ?? null;
        if (!$tanggalGabung) {
            return false;
        }

        $joinDate = new \DateTime($tanggalGabung);
        $today = new \DateTime();
        $daysDiff = $joinDate->diff($today)->days;

        // Free period 30 hari dari tanggal gabung
        return $daysDiff <= 30;
    }

    /**
     * Ambil ringkasan lengkap anggota untuk halaman detail
     */
    public function ambilRingkasanAnggota(int $anggotaId): array
    {
        $anggota = $this->anggotaModel->find($anggotaId);
        if (!$anggota) {
            return ['success' => false, 'message' => 'Anggota tidak ditemukan'];
        }

        $totalKehadiranKegiatan = $this->kehadiranKegiatanModel
            ->where('anggota_id', $anggotaId)
            ->where('status_kehadiran', 'hadir')
            ->countAllResults();

        $totalKehadiranRotasi = $this->kehadiranRotasiModel
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('rotasi.anggota_id', $anggotaId)
            ->where('status_kehadiran', 'hadir')
            ->countAllResults();

        $saldo = (float) ($anggota['saldo_total'] ?? 0);
        $totalDendaBelumBayar = $this->keuanganAnggotaModel->getTotalDendaBelumBayar($anggotaId);
        $riwayatTransaksi = $this->keuanganAnggotaModel->getRiwayatTransaksi($anggotaId, 10);

        $pinjamanAktif = $this->pinjamanModel
            ->where('anggota_id', $anggotaId)
            ->where('status', 'aktif')
            ->findAll();

        return [
            'success' => true,
            'anggota' => $anggota,
            'total_kehadiran_kegiatan' => $totalKehadiranKegiatan,
            'total_kehadiran_rotasi' => $totalKehadiranRotasi,
            'saldo' => $saldo,
            'total_denda_belum_bayar' => $totalDendaBelumBayar,
            'riwayat_transaksi' => $riwayatTransaksi,
            'pinjaman_aktif' => $pinjamanAktif,
        ];
    }

    /**
     * Proses resign anggota (arsipkan) dan auto-refresh nomor absen
     */
    public function resignAnggota(int $anggotaId, string $alasanResign): array
    {
        $db = Database::connect();
        $db->transStart();

        try {
            $this->anggotaModel->update($anggotaId, [
                'status_aktif' => 0,
                'status_pending' => 0,
                'nomor_absen' => null,
                'tanggal_nonaktif' => date('Y-m-d'),
                'alasan_nonaktif' => $alasanResign,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return ['success' => false, 'message' => 'Gagal memproses resign anggota'];
            }

            // Auto-refresh nomor absen setelah resign
            $refreshResult = $this->refreshNomorAbsen();

            return [
                'success' => true,
                'message' => 'Anggota berhasil diarsipkan (resign). ' . $refreshResult['message'],
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => 'Gagal memproses resign anggota: ' . $e->getMessage()];
        }
    }
}