<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Services\Finance\KeuanganService;
use App\Services\Attendance\DendaService;

class TambahTransaksiTertunda extends BaseCommand
{
    protected $group = 'Finance';
    protected $name = 'transaksi:tambah-tertunda';
    protected $description = 'Menambahkan transaksi pembayaran denda Putu Krisna';

    public function run(array $params)
    {
        $keuanganService = new KeuanganService();
        $dendaService = new DendaService();
        $tgl = date('Y-m-d');
        $userId = 2; // Admin

        CLI::write("=== MENAMBAHKAN PEMBAYARAN DENDA PUTU KRISNA ===", "green");
        CLI::write("Tanggal Transaksi: $tgl", "yellow");

        // Pembayaran Denda Putu Krisna Rp 100.000
        CLI::write("\nMenambahkan Pembayaran Denda Putu Krisna (Rp 100.000)...", "cyan");
        $res2 = $dendaService->bayarDenda(50, 100000, 'Pembayaran denda Putu Krisna', $userId);
        if ($res2['success'] ?? false) {
            CLI::write("  [OK] TRX ID: {$res2['trx_id']} | Denda Terbayar: Rp " . number_format($res2['denda_paid'], 0, ',', '.') . " | Kelebihan/Deposit: Rp " . number_format($res2['excess_amount'], 0, ',', '.') . " | Saldo Kas: Rp " . number_format($res2['saldo_after'], 0, ',', '.'), "green");
        } else {
            CLI::error("  [GAGAL] " . ($res2['message'] ?? 'Error'));
        }

        CLI::write("\nSaldo Kas Akhir: Rp " . number_format($keuanganService->getSaldoKasTerakhir(), 0, ',', '.') . "\n", "yellow");
    }
}
