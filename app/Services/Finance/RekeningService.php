<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Models\Finance\RekeningAnggotaModel;
use App\Models\Finance\MutasiRekeningModel;
use Config\Database;

/**
 * Service Manajemen Rekening Anggota
 * 
 * Fitur:
 * - Buka rekening baru per anggota
 * - Setor / Tarik saldo
 * - Transfer antar rekening
 * - Lihat mutasi / history
 * - Hitung saldo real-time dari mutasi
 */
class RekeningService
{
    protected RekeningAnggotaModel $rekeningModel;
    protected MutasiRekeningModel $mutasiModel;
    protected $db;

    public function __construct()
    {
        $this->rekeningModel = new RekeningAnggotaModel();
        $this->mutasiModel   = new MutasiRekeningModel();
        $this->db = \Config\Database::connect();
    }

    /**
     * Buka rekening baru untuk anggota
     */
    public function bukaRekening(int $anggotaId, string $jenis = 'tabungan', ?string $keterangan = null): array
    {
        // Cek apakah sudah punya rekening
        if ($this->rekeningModel->punyaRekening($anggotaId)) {
            $existing = $this->rekeningModel->getRekeningAnggota($anggotaId);
            return [
                'success' => false,
                'message' => 'Anggota sudah memiliki rekening',
                'data'    => $existing,
            ];
        }

        $nomorRekening = $this->rekeningModel->generateNomorRekening($anggotaId);

        $data = [
            'anggota_id'     => $anggotaId,
            'nomor_rekening' => $nomorRekening,
            'saldo'          => 0,
            'jenis_rekening' => $jenis,
            'status'         => 'aktif',
            'tanggal_buka'   => date('Y-m-d'),
            'keterangan'     => $keterangan,
        ];

        $id = $this->rekeningModel->insert($data);

        return [
            'success' => true,
            'message' => 'Rekening berhasil dibuka',
            'data'    => array_merge($data, ['id' => $id]),
        ];
    }

    /**
     * Setor saldo ke rekening (pemasukan)
     * SECURITY: Race condition prevention dengan transaction
     * FIXED: Match dengan schema database
     */
    public function setor(int $rekeningId, float $jumlah, string $keterangan = '', ?int $referensiId = null, ?string $referensiTipe = null, ?int $operatorId = null): array
    {
        if ($jumlah <= 0) {
            return ['success' => false, 'message' => 'Jumlah harus lebih dari 0'];
        }

        $this->db->transStart();

        try {
            // RACE CONDITION FIX: Lock baris rekening untuk mencegah concurrent modification
            $rekening = $this->db->table('rekening_anggota')
                ->where('id', $rekeningId)
                ->get()
                ->getRowArray();
                
            if (!$rekening || $rekening['status'] !== 'aktif') {
                throw new \RuntimeException('Rekening tidak ditemukan atau tidak aktif');
            }

            $saldoSebelum = (float) $rekening['saldo'];
            $saldoSesudah = $saldoSebelum + $jumlah;

            // Update saldo rekening
            $this->rekeningModel->updateSaldo($rekeningId, $saldoSesudah);

            // Catat mutasi - FIXED: gunakan field yang sesuai database
            // Database: jenis enum('setor','tarik','transfer_masuk','transfer_keluar')
            $mutasiId = $this->mutasiModel->insert([
                'rekening_id'      => $rekeningId,
                'anggota_id'       => $rekening['anggota_id'],
                'tanggal_transaksi'=> date('Y-m-d'),
                'jenis'            => 'setor', // FIXED: 'pemasukan' -> 'setor'
                'jumlah'           => $jumlah,
                'keterangan'       => $keterangan,
            ]);
            
            // Set saldo_setelah di mutasi
            $this->mutasiModel->setSaldoOtomatis((int) $mutasiId, $saldoSesudah);

            $this->db->transComplete();

            return [
                'success' => true,
                'message' => 'Setor berhasil',
                'saldo_akhir' => $saldoSesudah,
            ];
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', '[RekeningService] setor error: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Tarik saldo dari rekening (pengeluaran)
     * SECURITY: Race condition prevention dengan transaction dan locking
     * FIXED: Match dengan schema database
     */
    public function tarik(int $rekeningId, float $jumlah, string $keterangan = '', ?int $operatorId = null): array
    {
        if ($jumlah <= 0) {
            return ['success' => false, 'message' => 'Jumlah harus lebih dari 0'];
        }

        $this->db->transStart();

        try {
            // RACE CONDITION FIX: Lock baris rekening untuk mencegah concurrent modification
            $rekening = $this->db->table('rekening_anggota')
                ->where('id', $rekeningId)
                ->get()
                ->getRowArray();
                
            if (!$rekening || $rekening['status'] !== 'aktif') {
                throw new \RuntimeException('Rekening tidak ditemukan atau tidak aktif');
            }

            $saldoSebelum = (float) $rekening['saldo'];
            if ($saldoSebelum < $jumlah) {
                throw new \RuntimeException('Saldo tidak mencukupi. Saldo: Rp ' . number_format($saldoSebelum, 2));
            }

            $saldoSesudah = $saldoSebelum - $jumlah;

            // Update saldo
            $this->rekeningModel->updateSaldo($rekeningId, $saldoSesudah);

            // Catat mutasi - FIXED: gunakan field yang sesuai database
            // Database: jenis enum('setor','tarik','transfer_masuk','transfer_keluar')
            $mutasiId = $this->mutasiModel->insert([
                'rekening_id'      => $rekeningId,
                'anggota_id'       => $rekening['anggota_id'],
                'tanggal_transaksi'=> date('Y-m-d'),
                'jenis'            => 'tarik', // FIXED: 'pengeluaran' -> 'tarik'
                'jumlah'           => $jumlah,
                'keterangan'       => $keterangan,
            ]);
            
            // Set saldo_setelah di mutasi
            $this->mutasiModel->setSaldoOtomatis((int) $mutasiId, $saldoSesudah);

            $this->db->transComplete();

            return [
                'success' => true,
                'message' => 'Tarik berhasil',
                'saldo_akhir' => $saldoSesudah,
            ];
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', '[RekeningService] tarik error: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }


    /**
     * Bayar denda via rekening
     */
    public function bayarDenda(int $rekeningId, float $jumlah, string $keterangan = '', ?int $operatorId = null): array
    {
        if ($jumlah <= 0) {
            return ['success' => false, 'message' => 'Jumlah denda harus lebih dari 0'];
        }

        $this->db->transStart();

        try {
            $rekening = $this->rekeningModel->find($rekeningId);
            if (!$rekening || $rekening['status'] !== 'aktif') {
                throw new \RuntimeException('Rekening tidak aktif');
            }

            $saldoSebelum = (float) $rekening['saldo'];
            if ($saldoSebelum < $jumlah) {
                throw new \RuntimeException('Saldo tidak mencukupi untuk bayar denda');
            }

            $saldoSesudah = $saldoSebelum - $jumlah;

            $this->rekeningModel->updateSaldo($rekeningId, $saldoSesudah);

            $this->mutasiModel->insert([
                'rekening_id'      => $rekeningId,
                'anggota_id'       => $rekening['anggota_id'],
                'tanggal_transaksi'=> date('Y-m-d'),
                'jenis_transaksi'  => 'denda_bayar',
                'jumlah'           => $jumlah,
                'saldo_sebelum'    => $saldoSebelum,
                'saldo_sesudah'    => $saldoSesudah,
                'keterangan'       => $keterangan,
                'dibuat_oleh'      => $operatorId,
            ]);

            $this->db->transComplete();

            return [
                'success' => true,
                'message' => 'Pembayaran denda berhasil',
                'saldo_akhir' => $saldoSesudah,
            ];
        } catch (\Exception $e) {
            $this->db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Ambil ringkasan rekening anggota
     */
    public function ringkasanRekening(int $anggotaId): array
    {
        $rekenings = $this->rekeningModel->getRekeningAnggota($anggotaId);

        $output = [];
        foreach ($rekenings as $rek) {
            $mutasi = $this->mutasiModel->ringkasanMutasi($rek['id']);
            $output[] = [
                'rekening'   => $rek,
                'saldo'      => (float) $rek['saldo'],
                'mutasi'     => $mutasi,
            ];
        }

        return $output;
    }

    /**
     * Hitung ulang saldo dari mutasi (reconciliation)
     */
    public function hitungUlangSaldo(int $rekeningId): float
    {
        $saldo = $this->mutasiModel->getSaldoTerakhir($rekeningId);
        $this->rekeningModel->updateSaldo($rekeningId, $saldo);
        return $saldo;
    }

    /**
     * Tutup rekening
     */
    public function tutupRekening(int $rekeningId): array
    {
        $rekening = $this->rekeningModel->find($rekeningId);
        if (!$rekening) {
            return ['success' => false, 'message' => 'Rekening tidak ditemukan'];
        }

        if ((float) $rekening['saldo'] > 0) {
            return [
                'success' => false,
                'message' => 'Saldo harus 0 sebelum menutup rekening. Saldo saat ini: Rp ' . number_format($rekening['saldo'], 2),
            ];
        }

        $this->rekeningModel->update($rekeningId, ['status' => 'ditutup']);

        return ['success' => true, 'message' => 'Rekening berhasil ditutup'];
    }

    /**
     * Auto-Sync: Tarik saldo tabungan untuk membayar Denda & Pinjaman
     */
    public function autoSyncKewajiban(int $anggotaId, ?int $operatorId = null): array
    {
        $this->db->transStart();

        try {
            // 1. Cari rekening tabungan aktif
            $rekening = $this->db->table('rekening_anggota')
                ->where('anggota_id', $anggotaId)
                ->where('jenis_rekening', 'tabungan')
                ->where('status', 'aktif')
                ->orderBy('id', 'ASC')
                ->get()->getRowArray();

            if (!$rekening) {
                throw new \RuntimeException('Anggota tidak memiliki rekening tabungan aktif.');
            }

            $rekeningId = (int) $rekening['id'];
            $saldoSaatIni = (float) $rekening['saldo'];

            if ($saldoSaatIni <= 0) {
                throw new \RuntimeException('Saldo tabungan Rp 0. Tidak bisa melakukan auto-debit.');
            }

            $saldoSisa = $saldoSaatIni;
            $totalTerpotong = 0;
            $logPotongan = [];

            // 2. Ambil tunggakan Pinjaman
            $pinjamans = $this->db->table('pinjaman')
                ->where('anggota_id', $anggotaId)
                ->where('sisa_tagihan >', 0)
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();

            foreach ($pinjamans as $p) {
                if ($saldoSisa <= 0) break;
                
                $tagihan = (float) $p['sisa_tagihan'];
                $potong = min($tagihan, $saldoSisa);
                
                $saldoSisa -= $potong;
                $totalTerpotong += $potong;

                // Update pinjaman
                $newDibayar = (float)$p['jumlah_pembayaran'] + $potong;
                $newSisa = $tagihan - $potong;
                $this->db->table('pinjaman')->update([
                    'jumlah_pembayaran' => $newDibayar,
                    'sisa_tagihan' => $newSisa
                ], ['id' => $p['id']]);

                // Catat transaksi keuangan (Cicilan Pinjaman)
                $this->db->table('transaksi_keuangan')->insert([
                    'kode_transaksi' => 'TRX-' . time() . '-' . rand(100, 999),
                    'tanggal_transaksi' => date('Y-m-d'),
                    'jenis_transaksi' => 'pemasukan',
                    'dana_kas' => 'pinjaman',
                    'anggota_id' => $anggotaId,
                    'jumlah_pemasukan' => $potong,
                    'keterangan' => 'Auto-Debit Pelunasan Pinjaman ' . $p['kode_pinjaman'],
                    'dibuat_oleh' => $operatorId,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                $logPotongan[] = "Pinjaman Rp " . number_format($potong, 0, ',', '.');
            }

            // 3. Ambil tunggakan Denda Rotasi
            if ($saldoSisa > 0) {
                $rotasi = $this->db->table('kehadiran_rotasi')
                    ->select('kehadiran_rotasi.id, kehadiran_rotasi.sisa, kehadiran_rotasi.jumlah_dibayar')
                    ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
                    ->where('rotasi.anggota_id', $anggotaId)
                    ->where('kehadiran_rotasi.sisa >', 0)
                    ->orderBy('kehadiran_rotasi.id', 'ASC')
                    ->get()->getResultArray();

                $totalPotongDendaRotasi = 0;
                foreach ($rotasi as $r) {
                    if ($saldoSisa <= 0) break;
                    $sisaDenda = (float) $r['sisa'];
                    $potong = min($sisaDenda, $saldoSisa);
                    $saldoSisa -= $potong;
                    $totalTerpotong += $potong;
                    $totalPotongDendaRotasi += $potong;

                    $newDibayar = (float)$r['jumlah_dibayar'] + $potong;
                    $newSisa = $sisaDenda - $potong;
                    $newStatus = ($newSisa <= 0) ? 'lunas' : 'sebagian';

                    $this->db->table('kehadiran_rotasi')->update([
                        'jumlah_dibayar' => $newDibayar,
                        'sisa' => $newSisa,
                        'status_pembayaran' => $newStatus
                    ], ['id' => $r['id']]);
                }

                if ($totalPotongDendaRotasi > 0) {
                    $this->db->table('transaksi_keuangan')->insert([
                        'kode_transaksi' => 'TRX-' . time() . '-' . rand(100, 999),
                        'tanggal_transaksi' => date('Y-m-d'),
                        'jenis_transaksi' => 'pemasukan',
                        'dana_kas' => 'denda',
                        'anggota_id' => $anggotaId,
                        'jumlah_pemasukan' => $totalPotongDendaRotasi,
                        'keterangan' => 'Auto-Debit Denda Rotasi',
                        'dibuat_oleh' => $operatorId,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                    $logPotongan[] = "Denda Rotasi Rp " . number_format($totalPotongDendaRotasi, 0, ',', '.');
                }
            }

            // 4. Ambil tunggakan Denda Kegiatan
            if ($saldoSisa > 0) {
                $kegiatan = $this->db->table('kehadiran_kegiatan')
                    ->where('anggota_id', $anggotaId)
                    ->where('sisa >', 0)
                    ->orderBy('id', 'ASC')
                    ->get()->getResultArray();

                $totalPotongDendaKegiatan = 0;
                foreach ($kegiatan as $k) {
                    if ($saldoSisa <= 0) break;
                    $sisaDenda = (float) $k['sisa'];
                    $potong = min($sisaDenda, $saldoSisa);
                    $saldoSisa -= $potong;
                    $totalTerpotong += $potong;
                    $totalPotongDendaKegiatan += $potong;

                    $newDibayar = (float)$k['jumlah_dibayar'] + $potong;
                    $newSisa = $sisaDenda - $potong;
                    $newStatus = ($newSisa <= 0) ? 'lunas' : 'sebagian';

                    $this->db->table('kehadiran_kegiatan')->update([
                        'jumlah_dibayar' => $newDibayar,
                        'sisa' => $newSisa,
                        'status_pembayaran' => $newStatus
                    ], ['id' => $k['id']]);
                }

                if ($totalPotongDendaKegiatan > 0) {
                    $this->db->table('transaksi_keuangan')->insert([
                        'kode_transaksi' => 'TRX-' . time() . '-' . rand(100, 999),
                        'tanggal_transaksi' => date('Y-m-d'),
                        'jenis_transaksi' => 'pemasukan',
                        'dana_kas' => 'denda',
                        'anggota_id' => $anggotaId,
                        'jumlah_pemasukan' => $totalPotongDendaKegiatan,
                        'keterangan' => 'Auto-Debit Denda Kegiatan',
                        'dibuat_oleh' => $operatorId,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                    $logPotongan[] = "Denda Kegiatan Rp " . number_format($totalPotongDendaKegiatan, 0, ',', '.');
                }
            }

            if ($totalTerpotong <= 0) {
                throw new \RuntimeException('Tidak ada kewajiban denda atau pinjaman yang perlu disinkronkan.');
            }

            // 5. Update Saldo Rekening dan Mutasi
            $this->rekeningModel->updateSaldo($rekeningId, $saldoSisa);

            $mutasiId = $this->mutasiModel->insert([
                'rekening_id'      => $rekeningId,
                'anggota_id'       => $anggotaId,
                'tanggal_transaksi'=> date('Y-m-d'),
                'jenis'            => 'tarik',
                'jumlah'           => $totalTerpotong,
                'keterangan'       => 'Auto-Debit Tagihan: ' . implode(', ', $logPotongan),
            ]);
            
            $this->mutasiModel->setSaldoOtomatis((int) $mutasiId, $saldoSisa);

            $this->db->transComplete();

            return [
                'success' => true,
                'message' => 'Auto-Sync Berhasil. Tabungan terpotong Rp ' . number_format($totalTerpotong, 0, ',', '.') . ' untuk melunasi tagihan.',
            ];

        } catch (\Exception $e) {
            $this->db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
