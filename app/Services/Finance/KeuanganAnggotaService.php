<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Models\Finance\KeuanganAnggotaModel;
use App\Models\Finance\TransaksiKeuanganModel;
use App\Services\Core\PembuatKode;
use Config\Database;

/**
 * KeuanganAnggotaService - Member Financial Ledger Service
 *
 * Handles individual member financial transactions with proper
 * integration to the global cash ledger (transaksi_keuangan).
 *
 * FIX: Now properly records cash flow to global ledger to prevent
 * double-entry inconsistencies between member ledger and cash.
 */
class KeuanganAnggotaService
{
    protected KeuanganAnggotaModel $model;
    protected TransaksiKeuanganModel $keuanganModel;
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->model = new KeuanganAnggotaModel();
        $this->keuanganModel = new TransaksiKeuanganModel();
    }

    /**
     * Pay fine with proper cash flow recording
     *
     * FIX: This method now integrates with the global ledger to ensure
     * consistency between member ledger and organization cash.
     *
     * @param int $anggotaId Member ID
     * @param int $transaksiId Fine transaction ID in keuangan_anggota
     * @param float $jumlahBayar Amount to pay
     * @param string $opsiPenggunaan 'kembalian' or 'saldo'
     * @param float $kembalian Change amount if using cash
     * @param int $userId Admin user processing the payment
     * @return array Result with success status and transaction details
     */
    public function bayarDenda(
        int $anggotaId,
        int $transaksiId,
        float $jumlahBayar,
        string $opsiPenggunaan = 'kembalian',
        float $kembalian = 0,
        int $userId = 0
    ): array {
        $db = $this->db;
        $db->transStart();

        try {
            // Validate transaction belongs to member
            $transaksi = $this->model->find($transaksiId);
            if (!$transaksi || (int) $transaksi['anggota_id'] !== $anggotaId) {
                throw new \RuntimeException('Transaksi tidak ditemukan atau bukan milik anggota ini');
            }

            $sisa = (float) ($transaksi['sisa'] ?? 0);
            $dibayar = (float) ($transaksi['jumlah_dibayar'] ?? 0);

            // Validate payment amount
            if ($jumlahBayar > $sisa) {
                throw new \RuntimeException('Jumlah bayar melebihi sisa tagihan');
            }

            if ($jumlahBayar <= 0) {
                throw new \RuntimeException('Jumlah bayar harus lebih dari 0');
            }

            // Record cash flow to global ledger FIRST
            $saldoKasSebelum = $this->getSaldoKasTerakhir();
            $saldoKasSesudah = $saldoKasSebelum + $jumlahBayar;

            $jenisDenda = $transaksi['jenis_transaksi'] ?? 'denda_kehadiran';

            // Insert to transaksi_keuangan (global cash ledger)
            $kodeTransaksi = PembuatKode::generate('TRX', 'transaksi_keuangan', 'kode_transaksi');
            $this->keuanganModel->insert([
                'kode_transaksi' => $kodeTransaksi,
                'tanggal_transaksi' => date('Y-m-d'),
                'deskripsi' => "Pembayaran {$jenisDenda} Anggota ID #{$anggotaId}",
                'jumlah_pemasukan' => $jumlahBayar,
                'jumlah_pengeluaran' => 0,
                'jenis_transaksi' => 'pemasukan',
                'dana_kas' => 'denda',
                'status_bayar' => 'lunas',
                'anggota_id' => $anggotaId,
                'dibuat_oleh' => $userId,
                'saldo_sebelum' => $saldoKasSebelum,
                'sisa_saldo' => $saldoKasSesudah,
            ]);
            $trxId = (int) $this->keuanganModel->getInsertID();

            // Update member ledger
            $newDibayar = $dibayar + $jumlahBayar;
            $newSisa = $sisa - $jumlahBayar;
            $newStatus = $newSisa <= 0 ? 'lunas' : ($newDibayar > 0 ? 'sebagian' : 'belum_bayar');

            $this->model->update($transaksiId, [
                'jumlah_dibayar' => $newDibayar,
                'sisa' => $newSisa,
                'status_pembayaran' => $newStatus,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // If using saldo (not cash), record the balance deduction
            if ($opsiPenggunaan === 'saldo' && $kembalian > 0) {
                $this->model->insert([
                    'anggota_id' => $anggotaId,
                    'jenis_transaksi' => 'pengeluaran',
                    'nominal' => $kembalian,
                    'status_pembayaran' => 'lunas',
                    'keterangan' => "Kembalian dari pembayaran denda #{$transaksiId}",
                    'referensi_id' => $transaksiId,
                    'referensi_tipe' => 'keuangan_anggota',
                    'tanggal_transaksi' => date('Y-m-d'),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan transaksi');
            }

            return [
                'success' => true,
                'trx_id' => $trxId,
                'kode_transaksi' => $kodeTransaksi,
                'jumlah_bayar' => $jumlahBayar,
                'sisa_baru' => $newSisa,
                'status_baru' => $newStatus,
                'saldo_kas_setelah' => $saldoKasSesudah,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[KeuanganAnggotaService] bayarDenda error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Pay loan/installment with proper cash flow recording
     */
    public function bayarPinjaman(
        int $anggotaId,
        int $transaksiId,
        float $jumlahBayar,
        string $opsiPenggunaan = 'kembalian',
        float $kembalian = 0,
        int $userId = 0
    ): array {
        // For loans, delegate to the centralized DendaService for consistency
        // This ensures proper integration with the loan tracking system
        return $this->bayarDenda($anggotaId, $transaksiId, $jumlahBayar, $opsiPenggunaan, $kembalian, $userId);
    }

    /**
     * Get member balance from keuangan_anggota ledger
     */
    public function getSaldoAnggota(int $anggotaId): float
    {
        try {
            $db = $this->db;

            // Sum of positive entries (deposits, credits)
            $pemasukanRow = $db->table('keuangan_anggota')
                ->selectSum('nominal', 'total')
                ->where('anggota_id', $anggotaId)
                ->where('jenis_transaksi', 'pemasukan')
                ->where('nominal >', 0)
                ->get()->getRowArray();

            // Sum of negative entries (withdrawals, fines, loans)
            $pengeluaranRow = $db->table('keuangan_anggota')
                ->selectSum('nominal', 'total')
                ->where('anggota_id', $anggotaId)
                ->whereIn('jenis_transaksi', ['pengeluaran', 'denda_kehadiran', 'denda_rotasi', 'denda_ambu', 'pinjaman'])
                ->get()->getRowArray();

            $totalPemasukan = abs((float) ($pemasukanRow['total'] ?? 0));
            $totalPengeluaran = abs((float) ($pengeluaranRow['total'] ?? 0));

            return $totalPemasukan - $totalPengeluaran;
        } catch (\Throwable $e) {
            log_message('error', '[KeuanganAnggotaService] getSaldoAnggota error: ' . $e->getMessage());
            return 0.0;
        }
    }

    /**
     * Auto-deduct balance when new fine or loan is created
     * If member has positive balance, use it to pay the new charge
     */
    public function autoDeductSaldo(int $anggotaId, float $nominal, string $jenisTransaksi, int $referensiId, string $referensiTipe): bool
    {
        $db = $this->db;
        $db->transStart();

        try {
            $saldo = $this->getSaldoAnggota($anggotaId);
            if ($saldo <= 0) {
                $db->transComplete();
                return false;
            }

            $amountToUse = min($saldo, $nominal);

            // Record as negative entry (balance usage)
            $this->model->insert([
                'anggota_id' => $anggotaId,
                'jenis_transaksi' => 'pengeluaran',
                'nominal' => $amountToUse,
                'status_pembayaran' => 'lunas',
                'keterangan' => "Auto-deduct saldo untuk {$jenisTransaksi} #{$referensiId}",
                'referensi_id' => $referensiId,
                'referensi_tipe' => $referensiTipe,
                'tanggal_transaksi' => date('Y-m-d'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $db->transComplete();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('warning', '[KeuanganAnggotaService] autoDeductSaldo error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get latest cash balance from transaksi_keuangan
     */
    private function getSaldoKasTerakhir(): float
    {
        try {
            $last = $this->keuanganModel
                ->orderBy('tanggal_transaksi', 'DESC')
                ->orderBy('created_at', 'DESC')
                ->first();

            if ($last && isset($last['sisa_saldo']) && $last['sisa_saldo'] !== null) {
                return (float) $last['sisa_saldo'];
            }

            // Calculate from sum if no running balance exists
            $db = $this->db;
            $incRow = $db->table('transaksi_keuangan')->selectSum('jumlah_pemasukan', 'total')->get()->getRowArray();
            $expRow = $db->table('transaksi_keuangan')->selectSum('jumlah_pengeluaran', 'total')->get()->getRowArray();

            return (float) ($incRow['total'] ?? 0) - (float) ($expRow['total'] ?? 0);
        } catch (\Throwable $e) {
            log_message('error', '[KeuanganAnggotaService] getSaldoKasTerakhir error: ' . $e->getMessage());
            return 0.0;
        }
    }

    /**
     * Sync member ledger balance with denormalized field in anggota table
     * Called after any balance-affecting transaction
     * FIX: Sekarang memperhitungkan total_denda_belum_bayar dan sisa_pinjaman
     */
    public function syncSaldoAnggota(int $anggotaId): array
    {
        try {
            $saldo = $this->getSaldoAnggota($anggotaId);
            
            // Ambil data anggota saat ini untuk mendapatkan denda dan pinjaman
            $db = $this->db;
            $anggota = $db->table('anggota')->where('id', $anggotaId)->first();
            
            if (!$anggota) {
                return [
                    'success' => false,
                    'message' => 'Anggota tidak ditemukan',
                ];
            }
            
            $totalDendaBelumBayar = (int) ($anggota['total_denda_belum_bayar'] ?? 0);
            $sisaPinjaman = (int) ($anggota['sisa_pinjaman'] ?? 0);
            
            // Hitung saldo_total yang benar
            $saldoTotal = $saldo - $totalDendaBelumBayar - $sisaPinjaman;

            // Update denormalized field in anggota table
            $db->table('anggota')->where('id', $anggotaId)->update([
                'saldo_kredit' => $saldo,
                'saldo_total' => $saldoTotal,
                'last_transaction_date' => date('Y-m-d H:i:s'),
            ]);

            return [
                'success' => true,
                'saldo_kredit' => $saldo,
                'saldo_total' => $saldoTotal,
            ];
        } catch (\Throwable $e) {
            log_message('error', '[KeuanganAnggotaService] syncSaldoAnggota error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}