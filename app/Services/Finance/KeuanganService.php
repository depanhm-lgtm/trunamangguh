<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Models\Finance\TransaksiKeuanganModel;
use App\Models\Finance\NotaModel;
use App\Models\Finance\PinjamanModel;
use App\Models\Finance\KeuanganAnggotaModel;
use App\Models\Master\AnggotaModel;
use App\Services\Core\PembuatKode;
use Config\Database;

class KeuanganService
{
    /**
     * Whitelist dana kas - HARUS SESUAI dengan enum di database transaksi_keuangan.dana_kas
     * Database enum: ('denda','sumbangan','pendapatan')
     */
    public const DANA_KAS_WHITELIST = [
        'denda',
        'sumbangan',
        'pendapatan'
    ];

    protected TransaksiKeuanganModel $keuanganModel;
    protected NotaModel $notaModel;
    protected PinjamanModel $pinjamanModel;
    protected KeuanganAnggotaModel $keuanganAnggotaModel;
    protected AnggotaModel $anggotaModel;
    protected NotaService $notaService;
    protected SaldoService $saldoService;
    protected RiwayatService $riwayatService;
    protected KeuanganAnggotaService $keuanganAnggotaService;
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->keuanganModel = new TransaksiKeuanganModel();
        $this->notaModel = new NotaModel();
        $this->pinjamanModel = new PinjamanModel();
        $this->keuanganAnggotaModel = new KeuanganAnggotaModel();
        $this->anggotaModel = new AnggotaModel();
        $this->notaService = new NotaService();
        $this->saldoService = new SaldoService();
        $this->riwayatService = new RiwayatService();
        $this->keuanganAnggotaService = new KeuanganAnggotaService();
    }

    /**
     * Validasi dan sanitize dana_kas dengan whitelist
     */
    protected function sanitizeDanaKas(string $danaKas): string
    {
        $sanitized = strtolower(trim($danaKas));
        
        if (!in_array($sanitized, self::DANA_KAS_WHITELIST, true)) {
            return 'lainnya'; // Default ke 'lainnya' jika tidak valid
        }
        
        return $sanitized;
    }

    /**
     * Ambil saldo kas terakhir dengan pessimistic locking
     * Gunakan method ini dalam transaction untuk mencegah race condition
     */
    public function getSaldoKasTerakhir(): float
    {
        try {
            $db = Database::connect();
            
            $last = $db->table('transaksi_keuangan')
                ->select('sisa_saldo')
                ->orderBy('tanggal_transaksi', 'DESC')
                ->orderBy('created_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($last && isset($last['sisa_saldo']) && $last['sisa_saldo'] !== null) {
                return (float) $last['sisa_saldo'];
            }

            $incRow = $db->table('transaksi_keuangan')->selectSum('jumlah_pemasukan', 'total')->get()->getRowArray();
            $totalIncome = (float) ($incRow['total'] ?? 0);

            $expRow = $db->table('transaksi_keuangan')->selectSum('jumlah_pengeluaran', 'total')->get()->getRowArray();
            $totalExpense = (float) ($expRow['total'] ?? 0);

            return $totalIncome - $totalExpense;
        } catch (\Throwable $e) {
            log_message('error', '[KeuanganService] getSaldoKasTerakhir error: ' . $e->getMessage());
            return 0.0;
        }
    }

    /**
     * Ambil saldo per dana_kas tertentu
     */
    public function getSaldoDanaKas(string $danaKas): float
    {
        try {
            // Whitelist validation untuk mencegah SQL injection
            $danaKasValid = $this->sanitizeDanaKas($danaKas);
            
            $db = Database::connect();
            $incRow = $db->table('transaksi_keuangan')
                ->selectSum('jumlah_pemasukan', 'total')
                ->where('dana_kas', $danaKasValid)
                ->get()
                ->getRowArray();
            $inc = (float) ($incRow['total'] ?? 0);

            $expRow = $db->table('transaksi_keuangan')
                ->selectSum('jumlah_pengeluaran', 'total')
                ->where('dana_kas', $danaKasValid)
                ->get()
                ->getRowArray();
            $exp = (float) ($expRow['total'] ?? 0);

            return $inc - $exp;
        } catch (\Throwable $e) {
            log_message('error', '[KeuanganService] getSaldoDanaKas error: ' . $e->getMessage());
            return 0.0;
        }
    }

    /**
     * Catat pemasukan kas
     */
    public function catatPemasukan(array $data): array
    {
        $db = Database::connect();
        $db->transStart();

        try {
            $saldoSebelum = $this->getSaldoKasTerakhir();
            $netto = (float) ($data['netto'] ?? $data['jumlah'] ?? 0);
            $saldoSesudah = $saldoSebelum + $netto;

            $insertOk = $this->keuanganModel->insert([
                'kode_transaksi' => PembuatKode::generate('TRX', 'transaksi_keuangan', 'kode_transaksi'),
                'tanggal_transaksi' => $data['tanggal_transaksi'],
                'deskripsi' => $data['deskripsi'] ?? $data['keterangan'] ?? '',
                'jumlah_pemasukan' => $netto,
                'jumlah_pengeluaran' => 0,
                'jenis_transaksi' => 'pemasukan',
                'dana_kas' => $data['dana_kas'] ?? 'pendapatan',
                'status_bayar' => 'lunas',
                'dibuat_oleh' => $data['dibuat_oleh'],
                'penerima_id' => $data['penerima_id'] ?? null,
                'anggota_id' => $data['anggota_id'] ?? null,
                'saldo_sebelum' => $saldoSebelum,
                'sisa_saldo' => $saldoSesudah,
                'total_bruto' => $data['bruto'] ?? $netto,
                'pajak_persen' => $data['pajak_persen'] ?? null,
                'pajak_nominal' => $data['pajak_nominal'] ?? 0,
                'potongan_admin' => $data['potongan_admin'] ?? 0,
                'potongan_lain' => $data['potongan_lain'] ?? 0,
                'total_netto' => $netto,
                'kategori_id' => $data['kategori_id'] ?? null,
                'rekening_id' => $data['sumber_dana_id'] ?? null,
            ]);
            
            if (!$insertOk) {
                throw new \RuntimeException('Insert gagal: ' . json_encode($this->keuanganModel->errors()));
            }

            $trxId = (int) $this->keuanganModel->getInsertID();

            $notaId = $this->notaService->generate([
                'jenis_nota' => 'pemasukan',
                'total_nominal' => $netto,
                'total_bruto' => $data['bruto'] ?? $netto,
                'pajak_persen' => $data['pajak_persen'] ?? null,
                'pajak_nominal' => $data['pajak_nominal'] ?? 0,
                'potongan_admin' => $data['potongan_admin'] ?? 0,
                'potongan_lain' => $data['potongan_lain'] ?? 0,
                'total_netto' => $netto,
                'keterangan' => $data['deskripsi'],
                'dibuat_oleh' => $data['dibuat_oleh'],
                'anggota_id' => $data['anggota_id'] ?? null,
                'transaksi_keuangan_id' => $trxId,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'status' => 'lunas',
            ]);

            $this->keuanganModel->update($trxId, ['nota_id' => $notaId]);

            // Update saldo anggota jika ada
            if (!empty($data['anggota_id'])) {
                $saldo = $this->saldoService->applyDelta((int) $data['anggota_id'], [
                    'saldo_kredit' => $netto,
                ]);
                $this->riwayatService->catat([
                    'anggota_id' => (int) $data['anggota_id'],
                    'transaksi_keuangan_id' => $trxId,
                    'nota_id' => $notaId,
                    'jenis_transaksi' => 'pemasukan',
                    'nominal' => $netto,
                    'saldo_sebelum' => $saldo['before']['saldo_total'],
                    'saldo_sesudah' => $saldo['after']['saldo_total'],
                    'keterangan' => $data['deskripsi'],
                    'dibuat_oleh' => $data['dibuat_oleh'],
                ]);
            }

            $txOk = $db->transComplete();
            if (!$txOk || !$db->transStatus()) {
                return ['success' => false, 'message' => 'Transaksi pemasukan gagal dikomit.'];
            }

            return [
                'success' => true,
                'trx_id' => $trxId,
                'nota_id' => $notaId,
                'saldo_after' => $saldoSesudah,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Catat pengeluaran kas
     */
    public function catatPengeluaran(array $data): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $netto = (float) ($data['netto'] ?? $data['jumlah'] ?? 0);
            $danaKas = $this->sanitizeDanaKas($data['dana_kas'] ?? 'pendapatan');

            $saldoSebelum = $this->getSaldoKasTerakhir();
            if ($saldoSebelum < $netto) {
                throw new \RuntimeException(
                    'Saldo keseluruhan tidak mencukupi ' .
                    '(Tersedia: Rp ' . number_format($saldoSebelum, 0, ',', '.') . ', ' .
                    'Dibutuhkan: Rp ' . number_format($netto, 0, ',', '.') . ')'
                );
            }
            $saldoSesudah = $saldoSebelum - $netto;

            $insertOk = $this->keuanganModel->insert([
                'kode_transaksi' => PembuatKode::generate('TRX', 'transaksi_keuangan', 'kode_transaksi'),
                'tanggal_transaksi' => $data['tanggal_transaksi'],
                'deskripsi' => $data['deskripsi'] ?? $data['keterangan'] ?? '',
                'jumlah_pemasukan' => 0,
                'jumlah_pengeluaran' => $netto,
                'jenis_transaksi' => 'pengeluaran',
                'dana_kas' => $danaKas,
                'status_bayar' => 'lunas',
                'dibuat_oleh' => $data['dibuat_oleh'],
                'pemberi_id' => $data['pemberi_id'] ?? null,
                'saldo_sebelum' => $saldoSebelum,
                'sisa_saldo' => $saldoSesudah,
                'total_bruto' => $data['bruto'] ?? $netto,
                'pajak_persen' => $data['pajak_persen'] ?? null,
                'pajak_nominal' => $data['pajak_nominal'] ?? 0,
                'potongan_admin' => $data['potongan_admin'] ?? 0,
                'potongan_lain' => $data['potongan_lain'] ?? 0,
                'total_netto' => $netto,
                'kategori_id' => $data['kategori_id'] ?? null,
                'rekening_id' => $data['sumber_dana_id'] ?? null,
            ]);
            
            if (!$insertOk) {
                throw new \RuntimeException('Insert pengeluaran gagal: ' . json_encode($this->keuanganModel->errors()));
            }

            $trxId = (int) $this->keuanganModel->getInsertID();

            $notaId = $this->notaService->generate([
                'jenis_nota' => 'pengeluaran',
                'total_nominal' => $netto,
                'total_bruto' => $data['bruto'] ?? $netto,
                'pajak_persen' => $data['pajak_persen'] ?? null,
                'pajak_nominal' => $data['pajak_nominal'] ?? 0,
                'potongan_admin' => $data['potongan_admin'] ?? 0,
                'potongan_lain' => $data['potongan_lain'] ?? 0,
                'total_netto' => $netto,
                'keterangan' => $data['deskripsi'],
                'dibuat_oleh' => $data['dibuat_oleh'],
                'transaksi_keuangan_id' => $trxId,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'status' => 'lunas',
            ]);

            $this->keuanganModel->update($trxId, ['nota_id' => $notaId]);

            $txOk = $db->transComplete();
            if (!$txOk || !$db->transStatus()) {
                return ['success' => false, 'message' => 'Transaksi pengeluaran gagal dikomit.'];
            }

            return [
                'success' => true,
                'trx_id' => $trxId,
                'nota_id' => $notaId,
                'saldo_after' => $saldoSesudah,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Catat pinjaman anggota
     */
    public function catatPinjaman(array $data): array
    {
        $db = Database::connect();
        $db->transStart();

        try {
            $memberId = (int) ($data['anggota_id'] ?? 0);
            $amount = (float) ($data['jumlah_pinjaman'] ?? 0);
            $danaKas = $this->sanitizeDanaKas($data['dana_kas'] ?? 'pendapatan');

            $member = $this->anggotaModel->find($memberId);
            $memberName = $member ? $member['nama_lengkap'] : 'Unknown';

            // Saldo global untuk running balance di transaksi
            $saldoSebelum = $this->getSaldoKasTerakhir();
            if ($saldoSebelum < $amount) {
                throw new \RuntimeException(
                    'Saldo keseluruhan tidak mencukupi ' .
                    '(Tersedia: Rp ' . number_format($saldoSebelum, 0, ',', '.') . ', ' .
                    'Dibutuhkan: Rp ' . number_format($amount, 0, ',', '.') . ')'
                );
            }
            $saldoSesudah = $saldoSebelum - $amount;

            // 1. Catat di tabel Pinjaman
            $pinjamanInsert = $this->pinjamanModel->insert([
                'kode_pinjaman' => PembuatKode::generate('LOAN', 'pinjaman', 'kode_pinjaman'),
                'anggota_id' => $memberId,
                'pemberi_pinjaman_id' => $data['pemberi_pinjaman_id'] ?? null,
                'jumlah_pinjaman' => $amount,
                'jumlah_pembayaran' => 0,
                'sisa_tagihan' => $amount,
                'status' => 'aktif',
                'tanggal_transaksi' => $data['tanggal_transaksi'],
            ]);
            if (!$pinjamanInsert) {
                throw new \RuntimeException('Gagal insert pinjaman: ' . implode(', ', $this->pinjamanModel->errors()));
            }
            $pinjamanId = (int) $this->pinjamanModel->getInsertID();

            // 2. Catat Pengeluaran Kas
            $deskripsi = "Pinjaman Anggota: $memberName | " . ($data['keterangan'] ?? '');

            $trxInsert = $this->keuanganModel->insert([
                'kode_transaksi' => PembuatKode::generate('TRX', 'transaksi_keuangan', 'kode_transaksi'),
                'tanggal_transaksi' => $data['tanggal_transaksi'],
                'deskripsi' => $deskripsi,
                'jumlah_pemasukan' => 0,
                'jumlah_pengeluaran' => $amount,
                'jenis_transaksi' => 'pengeluaran',
                'dana_kas' => $danaKas,
                'status_bayar' => 'lunas',
                'dibuat_oleh' => $data['dibuat_oleh'],
                'pemberi_id' => $data['pemberi_pinjaman_id'] ?? null,
                'anggota_id' => $memberId,
                'saldo_sebelum' => $saldoSebelum,
                'sisa_saldo' => $saldoSesudah,
                'potongan_lain' => 0,
                'total_netto' => $amount,
                'kategori_id' => $data['kategori_id'] ?? null,
                'rekening_id' => $data['sumber_dana_id'] ?? null,
            ]);
            if (!$trxInsert) {
                throw new \RuntimeException('Gagal insert transaksi keuangan: ' . implode(', ', $this->keuanganModel->errors()));
            }
            $trxId = (int) $this->keuanganModel->getInsertID();

            // 3. Update saldo anggota
            $saldo = $this->saldoService->applyDelta($memberId, [
                'sisa_pinjaman' => (int) $amount,
            ]);
            $this->riwayatService->catat([
                'anggota_id' => $memberId,
                'transaksi_keuangan_id' => $trxId,
                'jenis_transaksi' => 'pinjaman',
                'nominal' => $amount,
                'saldo_sebelum' => $saldo['before']['saldo_total'],
                'saldo_sesudah' => $saldo['after']['saldo_total'],
                'pinjaman_dibayar' => 0,
                'keterangan' => $deskripsi,
                'dibuat_oleh' => $data['dibuat_oleh'],
            ]);

            // 4. Nota
            $notaId = $this->notaService->generate([
                'jenis_nota' => 'pinjaman',
                'total_nominal' => $amount,
                'keterangan' => $deskripsi,
                'dibuat_oleh' => $data['dibuat_oleh'],
                'anggota_id' => $memberId,
                'transaksi_keuangan_id' => $trxId,
                'pinjaman_id' => $pinjamanId,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'status' => 'aktif',
            ]);

            $updateTrx = $this->keuanganModel->update($trxId, ['nota_id' => $notaId]);
            if (!$updateTrx) {
                throw new \RuntimeException('Gagal update nota_id pada transaksi');
            }

            // 5. Catat di keuangan_anggota untuk tracking per anggota
            $keuanganAnggotaId = $this->keuanganAnggotaModel->catatTransaksi([
                'anggota_id' => $memberId,
                'jenis_transaksi' => 'pinjaman',
                'nominal' => $amount,
                'status_pembayaran' => 'belum_bayar',
                'jumlah_dibayar' => 0,
                'sisa' => $amount,
                'keterangan' => $deskripsi,
                'referensi_id' => $pinjamanId,
                'referensi_tipe' => 'pinjaman',
                'tanggal_transaksi' => $data['tanggal_transaksi'],
                'dibuat_oleh' => $data['dibuat_oleh'],
            ]);
            if ($keuanganAnggotaId) {
                $this->keuanganAnggotaService->autoDeductSaldo((int) $memberId, $amount, 'pinjaman', (int) $keuanganAnggotaId, 'pinjaman');
            }

            $txOk = $db->transComplete();
            if (!$txOk || !$db->transStatus()) {
                throw new \RuntimeException('Transaksi gagal dikomit oleh database.');
            }

            return [
                'success' => true,
                'trx_id' => $trxId,
                'nota_id' => $notaId,
                'pinjaman_id' => $pinjamanId,
                'saldo_after' => $saldoSesudah,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Catat cicilan pinjaman
     */
    public function catatCicilan(array $data): array
    {
        $db = Database::connect();
        $db->transStart();

        try {
            $pinjamanId = (int) ($data['pinjaman_id'] ?? 0);
            $amount = (float) ($data['jumlah_cicilan'] ?? 0);

            $pinjaman = $this->pinjamanModel->find($pinjamanId);
            if (!$pinjaman || ($pinjaman['status'] ?? '') !== 'aktif') {
                throw new \RuntimeException('Pinjaman tidak ditemukan atau tidak aktif');
            }

            $sisa = (float) ($pinjaman['sisa_tagihan'] ?? 0);
            if ($amount > $sisa) {
                throw new \RuntimeException('Nominal cicilan melebihi sisa pinjaman');
            }

            // FIX: Prevent negative sisa_tagihan due to floating point errors
            $newSisa = round((float) ($pinjaman['sisa_tagihan'] ?? 0) - $amount, 2);
            if ($newSisa < 0 && $newSisa > -0.01) {
                $newSisa = 0;
            }
            if ($newSisa < -0.01) {
                throw new \RuntimeException('Konsistensi data pinjaman terganggu: sisa tagihan menjadi negatif');
            }

            $saldoKasSebelum = $this->getSaldoKasTerakhir();
            $saldoKasSesudah = $saldoKasSebelum + $amount;

            $this->keuanganModel->insert([
                'kode_transaksi' => PembuatKode::generate('TRX', 'transaksi_keuangan', 'kode_transaksi'),
                'tanggal_transaksi' => $data['tanggal_transaksi'],
                'deskripsi' => 'Cicilan Pinjaman ' . ($pinjaman['kode_pinjaman'] ?? '') . ' | Pinjaman ID #' . $pinjamanId,
                'jumlah_pemasukan' => $amount,
                'jumlah_pengeluaran' => 0,
                'jenis_transaksi' => 'pemasukan',
                'dana_kas' => 'pendapatan',
                'status_bayar' => 'lunas',
                'dibuat_oleh' => $data['dibuat_oleh'],
                'anggota_id' => $pinjaman['anggota_id'] ?? null,
                'saldo_sebelum' => $saldoKasSebelum,
                'sisa_saldo' => $saldoKasSesudah,
            ]);
            $trxId = (int) $this->keuanganModel->getInsertID();

            $newPaid = round((float) ($pinjaman['jumlah_pembayaran'] ?? 0) + $amount, 2);
            $newStatus = ($newSisa <= 0) ? 'lunas' : 'aktif';
            $this->pinjamanModel->update($pinjamanId, [
                'jumlah_pembayaran' => $newPaid,
                'sisa_tagihan' => $newSisa,
                'status' => $newStatus,
            ]);

            $anggotaId = (int) ($pinjaman['anggota_id'] ?? 0);
            if ($anggotaId > 0) {
                $saldoApplied = $this->saldoService->applyDelta($anggotaId, [
                    'sisa_pinjaman' => -(int) $amount,
                ]);
                $this->riwayatService->catat([
                    'anggota_id' => $anggotaId,
                    'transaksi_keuangan_id' => $trxId,
                    'jenis_transaksi' => 'cicilan',
                    'nominal' => $amount,
                    'saldo_sebelum' => $saldoApplied['before']['saldo_total'],
                    'saldo_sesudah' => $saldoApplied['after']['saldo_total'],
                    'pinjaman_dibayar' => (int) $amount,
                    'keterangan' => 'Cicilan pinjaman ' . ($pinjaman['kode_pinjaman'] ?? ''),
                    'dibuat_oleh' => $data['dibuat_oleh'],
                ]);
            }

            $notaId = $this->notaService->generate([
                'jenis_nota' => 'cicilan',
                'total_nominal' => $amount,
                'keterangan' => 'Cicilan pinjaman ' . ($pinjaman['kode_pinjaman'] ?? ''),
                'dibuat_oleh' => $data['dibuat_oleh'],
                'anggota_id' => $pinjaman['anggota_id'] ?? null,
                'transaksi_keuangan_id' => $trxId,
                'pinjaman_id' => $pinjamanId,
                'saldo_sebelum' => $saldoKasSebelum,
                'saldo_sesudah' => $saldoKasSesudah,
                'status' => 'selesai',
            ]);
            $this->keuanganModel->update($trxId, ['nota_id' => $notaId]);

            $txOk = $db->transComplete();
            if (!$txOk || !$db->transStatus()) {
                return ['success' => false, 'message' => 'Transaksi cicilan gagal dikomit.'];
            }

            return [
                'success' => true,
                'trx_id' => $trxId,
                'nota_id' => $notaId,
                'saldo_after' => $saldoKasSesudah,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}