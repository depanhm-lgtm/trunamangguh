<?php

declare(strict_types=1);

namespace App\Services\Attendance;

use App\Models\Finance\TransaksiKeuanganModel;
use App\Models\Attendance\KehadiranRotasiModel;
use App\Models\Attendance\KehadiranKegiatanModel;
use App\Models\Finance\NotaModel;
use App\Services\Finance\NotaService;
use App\Services\Finance\SaldoService;
use App\Services\Finance\RiwayatService;
use App\Services\Finance\KeuanganService;
use App\Services\Core\PembuatKode;
use Config\Database;

class DendaService
{
    protected TransaksiKeuanganModel $keuanganModel;
    protected KehadiranRotasiModel $kehadiranRotasiModel;
    protected KehadiranKegiatanModel $kehadiranKegiatanModel;
    protected NotaModel $notaModel;
    protected NotaService $notaService;
    protected SaldoService $saldoService;
    protected RiwayatService $riwayatService;
    protected KeuanganService $keuanganService;

    public function __construct()
    {
        $this->keuanganModel = new TransaksiKeuanganModel();
        $this->kehadiranRotasiModel = new KehadiranRotasiModel();
        $this->kehadiranKegiatanModel = new KehadiranKegiatanModel();
        $this->notaModel = new NotaModel();
        $this->notaService = new NotaService();
        $this->saldoService = new SaldoService();
        $this->riwayatService = new RiwayatService();
        $this->keuanganService = new KeuanganService();
    }

    /**
     * Proses pembayaran denda untuk satu anggota.
     * Distribusikan ke semua denda belum bayar (FIFO berdasarkan tanggal).
     */
    public function bayarDenda(int $memberId, int $amount, string $description, int $userId): array
    {
        if ($memberId <= 0) {
            return ['success' => false, 'message' => 'Member tidak valid'];
        }
        if ($amount <= 0) {
            return ['success' => false, 'message' => 'Jumlah pembayaran tidak valid'];
        }

        $saldoMemberBefore = $this->saldoService->getSaldoAnggota($memberId);
        $totalDendaUnpaid = max(0, (int) ($saldoMemberBefore['total_denda_belum_bayar'] ?? 0));

        // Tentukan alokasi pembayaran: untuk denda unpaid dan kelebihan untuk saldo kredit
        $dendaPaid = min($amount, $totalDendaUnpaid);
        $excessAmount = $amount - $dendaPaid;

        $db = Database::connect();
        $db->transStart();

        $validUserId = $userId > 0 ? $userId : null;

        try {
            $saldoKasSebelum = $this->keuanganService->getSaldoKasTerakhir();
            $saldoKasSesudah = $saldoKasSebelum + $amount;

            $descDetail = $description !== '' ? " ($description)" : "";
            if ($excessAmount > 0 && $dendaPaid > 0) {
                $descText = "Pembayaran Denda Member #$memberId Rp " . number_format($dendaPaid, 0, ',', '.') . " & Kelebihan Rp " . number_format($excessAmount, 0, ',', '.') . " (Saldo Kredit)$descDetail";
            } elseif ($excessAmount > 0 && $dendaPaid == 0) {
                $descText = "Deposit / Saldo Kredit Member #$memberId Rp " . number_format($excessAmount, 0, ',', '.') . "$descDetail";
            } else {
                $descText = "Pembayaran Denda Member #$memberId Rp " . number_format($dendaPaid, 0, ',', '.') . "$descDetail";
            }

            $inserted = $this->keuanganModel->insert([
                'kode_transaksi' => PembuatKode::generate('TRX', 'transaksi_keuangan', 'kode_transaksi'),
                'tanggal_transaksi' => date('Y-m-d'),
                'deskripsi' => $descText,
                'jumlah_pemasukan' => $amount,
                'jumlah_pengeluaran' => 0,
                'jenis_transaksi' => 'pemasukan',
                'dana_kas' => 'denda',
                'status_bayar' => 'lunas',
                'dibuat_oleh' => $validUserId,
                'anggota_id' => $memberId,
                'saldo_sebelum' => $saldoKasSebelum,
                'sisa_saldo' => $saldoKasSesudah,
            ]);
            $trxId = (int) $this->keuanganModel->getInsertID();
            if ($inserted === false || $trxId <= 0) {
                throw new \RuntimeException('Gagal mencatat transaksi keuangan ke database');
            }

            $notaId = $this->notaService->generate([
                'jenis_nota' => 'pembayaran_denda',
                'total_nominal' => $amount,
                'total_bruto' => $amount,
                'total_netto' => $amount,
                'keterangan' => $descText,
                'dibuat_oleh' => $validUserId,
                'anggota_id' => $memberId,
                'transaksi_keuangan_id' => $trxId,
                'saldo_sebelum' => $saldoKasSebelum,
                'saldo_sesudah' => $saldoKasSesudah,
                'status' => 'lunas',
            ]);

            $this->keuanganModel->update($trxId, ['nota_id' => $notaId]);

            // Distribusikan pembayaran ke denda-denda jika ada denda unpaid
            if ($dendaPaid > 0) {
                $this->distribusikanPembayaranDenda($memberId, $dendaPaid);
                $this->syncJumlahDibayar($memberId);
            }

            // Update saldo anggota: kurangi denda belum bayar, tambah denda sudah bayar, tambah saldo kredit (jika kelebihan)
            $saldoApplied = $this->saldoService->applyDelta($memberId, [
                'total_denda_belum_bayar' => -$dendaPaid,
                'total_denda_sudah_bayar' => $dendaPaid,
                'saldo_kredit' => $excessAmount,
            ]);

            $this->riwayatService->catat([
                'anggota_id' => $memberId,
                'transaksi_keuangan_id' => $trxId,
                'nota_id' => $notaId,
                'jenis_transaksi' => 'pembayaran_denda',
                'nominal' => $amount,
                'saldo_sebelum' => $saldoApplied['before']['saldo_total'],
                'saldo_sesudah' => $saldoApplied['after']['saldo_total'],
                'denda_dibayar' => $dendaPaid,
                'keterangan' => $descText,
                'dibuat_oleh' => $validUserId,
            ]);

            $db->transComplete();

            return [
                'success' => true,
                'message' => 'Pembayaran denda berhasil diproses',
                'denda_paid' => $dendaPaid,
                'excess_amount' => $excessAmount,
                'trx_id' => $trxId,
                'nota_id' => $notaId,
                'saldo_after' => $saldoKasSesudah,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Ringkasan denda keseluruhan per anggota (kegiatan + rotasi)
     * @return array{rows: list<array>, grandTotal: int}
     */
    public function ringkasanDendaKeseluruhan(array $members): array
    {
        $db = Database::connect();

        $kegiatan = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(sisa) as total')
            ->where('sisa >', 0)
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $kegiatanMap = [];
        foreach ($kegiatan as $r) {
            $kegiatanMap[(int) $r['anggota_id']] = (int) ($r['total'] ?? 0);
        }

        $rotasi = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id as anggota_id, SUM(kehadiran_rotasi.sisa) as total')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('kehadiran_rotasi.sisa >', 0)
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();

        $rotasiMap = [];
        foreach ($rotasi as $r) {
            $rotasiMap[(int) $r['anggota_id']] = (int) ($r['total'] ?? 0);
        }

        $rows = [];
        $grand = 0;
        foreach ($members as $m) {
            $mid = (int) $m['id'];
            $a = (int) ($kegiatanMap[$mid] ?? 0);
            $b = (int) ($rotasiMap[$mid] ?? 0);
            $t = $a + $b;
            if ($t <= 0) {
                continue;
            }
            $grand += $t;
            $rows[] = [
                'member' => $m,
                'kegiatan' => $a,
                'rotasi' => $b,
                'total' => $t,
            ];
        }

        usort($rows, static fn($x, $y) => (int) $y['total'] <=> (int) $x['total']);

        return ['rows' => $rows, 'grandTotal' => $grand];
    }

    /**
     * Ringkasan denda kehadiran per anggota
     * @return array{rows: list<array>, grandTotal: int}
     */
    public function ringkasanDendaKehadiran(array $members): array
    {
        $db = Database::connect();

        $kegiatan = $db->table('kehadiran_kegiatan')
            ->select('anggota_id, SUM(sisa) as total')
            ->where('sisa >', 0)
            ->groupBy('anggota_id')
            ->get()->getResultArray();

        $kegiatanMap = [];
        foreach ($kegiatan as $r) {
            $kegiatanMap[(int) $r['anggota_id']] = (int) ($r['total'] ?? 0);
        }

        $rows = [];
        $grand = 0;
        foreach ($members as $m) {
            $mid = (int) $m['id'];
            $a = (int) ($kegiatanMap[$mid] ?? 0);
            if ($a <= 0) {
                continue;
            }
            $grand += $a;
            $rows[] = [
                'member' => $m,
                'total' => $a,
            ];
        }

        usort($rows, static fn($x, $y) => (int) $y['total'] <=> (int) $x['total']);

        return ['rows' => $rows, 'grandTotal' => $grand];
    }

    /**
     * Ringkasan denda rotasi per anggota
     * @return array{rows: list<array>, grandTotal: int}
     */
    public function ringkasanDendaRotasi(array $members): array
    {
        $db = Database::connect();

        $rotasi = $db->table('kehadiran_rotasi')
            ->select('rotasi.anggota_id as anggota_id, SUM(kehadiran_rotasi.sisa) as total')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('kehadiran_rotasi.sisa >', 0)
            ->groupBy('rotasi.anggota_id')
            ->get()->getResultArray();

        $rotasiMap = [];
        foreach ($rotasi as $r) {
            $rotasiMap[(int) $r['anggota_id']] = (int) ($r['total'] ?? 0);
        }

        $rows = [];
        $grand = 0;
        foreach ($members as $m) {
            $mid = (int) $m['id'];
            $b = (int) ($rotasiMap[$mid] ?? 0);
            if ($b <= 0) {
                continue;
            }
            $grand += $b;
            $rows[] = [
                'member' => $m,
                'total' => $b,
            ];
        }

        usort($rows, static fn($x, $y) => (int) $y['total'] <=> (int) $x['total']);

        return ['rows' => $rows, 'grandTotal' => $grand];
    }

    /**
     * Ambil semua denda belum bayar untuk satu anggota (rotasi + kegiatan)
     * Membaca sisa (remaining) dari kolom sisa yang sudah ada di DB
     *
     * FIX: Using float for amounts to prevent integer truncation
     * with large rupiah values
     */
    public function dapatkanDendaBelumBayar(int $memberId): array
    {
        $rotasiUnpaid = $this->kehadiranRotasiModel
            ->select('kehadiran_rotasi.id, kehadiran_rotasi.jumlah_denda, kehadiran_rotasi.jumlah_dibayar, kehadiran_rotasi.sisa, jadwal_rotasi.tanggal_rotasi')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->join('jadwal_rotasi', 'jadwal_rotasi.id = rotasi.jadwal_rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->where('kehadiran_rotasi.sisa >', 0)
            ->orderBy('jadwal_rotasi.tanggal_rotasi', 'ASC')
            ->findAll();

        $kegiatanUnpaid = $this->kehadiranKegiatanModel
            ->select('kehadiran_kegiatan.id, kehadiran_kegiatan.jumlah_denda, kehadiran_kegiatan.jumlah_dibayar, kehadiran_kegiatan.sisa, kegiatan.tanggal_kegiatan')
            ->join('kegiatan', 'kegiatan.id = kehadiran_kegiatan.kegiatan_id')
            ->where('kehadiran_kegiatan.anggota_id', $memberId)
            ->where('kehadiran_kegiatan.sisa >', 0)
            ->orderBy('kegiatan.tanggal_kegiatan', 'ASC')
            ->findAll();

        $allUnpaid = [];
        foreach ($rotasiUnpaid as $r) {
            // FIX: Use float for precise monetary calculations
            $allUnpaid[] = [
                'type' => 'rotasi',
                'id' => $r['id'],
                'amount' => (float) $r['jumlah_denda'],
                'paid' => (float) ($r['jumlah_dibayar'] ?? 0),
                'sisa' => (float) ($r['sisa'] ?? 0),
                'date' => $r['tanggal_rotasi'],
            ];
        }
        foreach ($kegiatanUnpaid as $k) {
            // FIX: Use float for precise monetary calculations
            $allUnpaid[] = [
                'type' => 'kegiatan',
                'id' => $k['id'],
                'amount' => (float) $k['jumlah_denda'],
                'paid' => (float) ($k['jumlah_dibayar'] ?? 0),
                'sisa' => (float) ($k['sisa'] ?? 0),
                'date' => $k['tanggal_kegiatan'],
            ];
        }

        usort($allUnpaid, static function ($a, $b) {
            return strtotime($a['date']) - strtotime($b['date']);
        });

        return $allUnpaid;
    }

    /**
     * Distribusikan pembayaran ke denda-denda (FIFO)
     * Update jumlah_dibayar dan sisa per item, status menjadi lunas jika sisa=0
     *
     * FIX: Using float for amounts and proper rounding to prevent
     * integer truncation and partial payment handling
     */
    private function distribusikanPembayaranDenda(int $memberId, int|float $amount): void
    {
        $allUnpaid = $this->dapatkanDendaBelumBayar($memberId);

        // FIX: Use float for precise monetary calculations
        $remainingPay = (float) $amount;

        foreach ($allUnpaid as $item) {
            if ($remainingPay <= 0) {
                break;
            }

            // FIX: Compare with float precision, not integer
            $sisaItem = (float) $item['sisa'];
            if ($sisaItem <= 0) {
                continue;
            }

            // Calculate payment for this fine item
            $payForThisItem = min($remainingPay, $sisaItem);

            // FIX: Ensure no negative values due to floating point errors
            $payForThisItem = max(0, round($payForThisItem, 2));

            // Calculate new values with float precision
            $newPaid = round((float) $item['paid'] + $payForThisItem, 2);
            $newSisa = round($sisaItem - $payForThisItem, 2);

            // FIX: Prevent negative sisa due to floating point precision
            if ($newSisa < 0 && $newSisa > -0.01) {
                $newSisa = 0;
            }

            // Determine status
            $newStatus = ($newSisa <= 0) ? 'lunas' : 'sebagian';

            if ($item['type'] === 'rotasi') {
                $this->kehadiranRotasiModel->update($item['id'], [
                    'jumlah_dibayar' => $newPaid,
                    'sisa' => $newSisa,
                    'status_pembayaran' => $newStatus,
                ]);
            } else {
                $this->kehadiranKegiatanModel->update($item['id'], [
                    'jumlah_dibayar' => $newPaid,
                    'sisa' => $newSisa,
                    'status_pembayaran' => $newStatus,
                ]);
            }

            $remainingPay = round($remainingPay - $payForThisItem, 2);
        }
    }

    /**
     * Sync jumlah_dibayar dengan total pembayaran di transaksi_keuangan
     * Mencegah selisih antara jumlah_dibayar di tabel dengan transaksi yang tercatat
     */
    private function syncJumlahDibayar(int $memberId): void
    {
        $db = Database::connect();

        // Hitung total pembayaran denda dari transaksi_keuangan
        $trxRow = $db->table('transaksi_keuangan')
            ->selectSum('jumlah_pemasukan', 'total')
            ->where('anggota_id', $memberId)
            ->where('dana_kas', 'denda')
            ->get()->getRowArray();
        $totalFromTrx = (float) ($trxRow['total'] ?? 0);

        // Hitung jumlah_dibayar dari tabel kehadiran_kegiatan dan kehadiran_rotasi
        $kegRow = $db->table('kehadiran_kegiatan')
            ->selectSum('jumlah_dibayar', 'total')
            ->where('anggota_id', $memberId)
            ->get()->getRowArray();
        $totalFromTabel = (float) ($kegRow['total'] ?? 0);

        $rotRow = $db->table('kehadiran_rotasi')
            ->selectSum('kehadiran_rotasi.jumlah_dibayar', 'total')
            ->join('rotasi', 'rotasi.id = kehadiran_rotasi.rotasi_id')
            ->where('rotasi.anggota_id', $memberId)
            ->get()->getRowArray();
        $totalFromRotasi = (float) ($rotRow['total'] ?? 0);

        $totalFromTabel += $totalFromRotasi;

        // Hitung selisih
        $selisih = round($totalFromTrx - $totalFromTabel, 2);

        if ($selisih <= 0) {
            return; // Tidak ada selisih atau sudah melebihi
        }

        // Distribusikan selisih ke denda yang belum lunas (FIFO)
        $allUnpaid = $this->dapatkanDendaBelumBayar($memberId);

        foreach ($allUnpaid as $item) {
            if ($selisih <= 0) {
                break;
            }

            $sisaItem = (float) $item['sisa'];
            if ($sisaItem <= 0) {
                continue;
            }

            $payForThisItem = min($selisih, $sisaItem);
            $newPaid = round((float) $item['paid'] + $payForThisItem, 2);
            $newSisa = round($sisaItem - $payForThisItem, 2);

            if ($newSisa < 0 && $newSisa > -0.01) {
                $newSisa = 0;
            }

            $newStatus = ($newSisa <= 0) ? 'lunas' : 'sebagian';

            if ($item['type'] === 'rotasi') {
                $this->kehadiranRotasiModel->update($item['id'], [
                    'jumlah_dibayar' => $newPaid,
                    'sisa' => $newSisa,
                    'status_pembayaran' => $newStatus,
                ]);
            } else {
                $this->kehadiranKegiatanModel->update($item['id'], [
                    'jumlah_dibayar' => $newPaid,
                    'sisa' => $newSisa,
                    'status_pembayaran' => $newStatus,
                ]);
            }

            $selisih = round($selisih - $payForThisItem, 2);
        }
    }
}