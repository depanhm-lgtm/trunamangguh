<?php

declare(strict_types=1);

namespace App\Services\Report;

use Config\Database;

class ExportService
{
    protected LaporanService $laporanService;

    public function __construct()
    {
        $this->laporanService = new LaporanService();
    }

    /**
     * Ekspor catatan kehadiran tahunan ke CSV
     */
    public function eksporKehadiranTahunan(int $year, array $members, array $months, array $annualFinePerMember): string
    {
        $db = Database::connect();
        $yearStart = $year . '-01-01';
        $yearEnd = $year . '-12-31';
        $transactions = $db->table('transaksi_keuangan')
            ->select('kode_transaksi, tanggal_transaksi, deskripsi, jumlah_pemasukan, jumlah_pengeluaran, jenis_transaksi, dana_kas, status_bayar')
            ->where('tanggal_transaksi >=', $yearStart)
            ->where('tanggal_transaksi <=', $yearEnd)
            ->orderBy('tanggal_transaksi', 'ASC')
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();

        $financeMonthly = [];
        for ($i = 1; $i <= 12; $i++) {
            $financeMonthly[$i] = ['income' => 0, 'expense' => 0, 'count' => 0];
        }
        $financeGlobal = ['income' => 0, 'expense' => 0, 'count' => 0];
        foreach ($transactions as $trx) {
            $mIdx = (int) date('n', strtotime((string) ($trx['tanggal_transaksi'] ?? $yearStart)));
            $inc = (int) ($trx['jumlah_pemasukan'] ?? 0);
            $exp = (int) ($trx['jumlah_pengeluaran'] ?? 0);
            $financeMonthly[$mIdx]['income'] += $inc;
            $financeMonthly[$mIdx]['expense'] += $exp;
            $financeMonthly[$mIdx]['count'] += 1;
            $financeGlobal['income'] += $inc;
            $financeGlobal['expense'] += $exp;
            $financeGlobal['count'] += 1;
        }

        $dir = WRITEPATH . 'arsip/kehadiran/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $filename = 'catatan_kehadiran_' . $year . '_' . date('Ymd_His') . '.csv';
        $path = $dir . $filename;

        $fp = fopen($path, 'w');
        if (!$fp) {
            throw new \RuntimeException('Gagal membuat file ekspor.');
        }

        // UTF-8 BOM for Excel
        fwrite($fp, "\xEF\xBB\xBF");

        $monthNames = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        foreach ($months as $md) {
            $acts = $md['activities'];
            if (empty($acts)) {
                continue;
            }

            fputcsv($fp, ['Bulan', ($monthNames[(int)$md['month']] ?? ('Bulan ' . (int)$md['month'])) . ' ' . $year]);
            $header = ['No', 'Nama Anggota'];
            foreach ($acts as $a) {
                $header[] = $a['nama_kegiatan'] . ' (' . date('d/m', strtotime($a['tanggal_kegiatan'])) . ')';
            }
            fputcsv($fp, $header);

            foreach ($members as $i => $mem) {
                $row = [($i + 1), $mem['nama_lengkap']];
                foreach ($acts as $a) {
                    $rec = $md['attendance'][$mem['id']][$a['id']] ?? null;
                    $status = $rec['attendance_status'] ?? '';
                    if ($status === '') {
                        $status = 'Tidak Hadir';
                    }
                    $row[] = $status === 'Hadir' ? 'Hadir' : 'Tidak';
                }
                fputcsv($fp, $row);
            }

            // Totals
            $totalRow = ['','Total Denda (Rp)'];
            foreach ($acts as $a) {
                $totalRow[] = (string) ($md['fineTotalPerActivity'][$a['id']] ?? 0);
            }
            fputcsv($fp, $totalRow);

            $hadirRow = ['','Total Hadir (org)'];
            foreach ($acts as $a) {
                $hadirRow[] = (string) ($md['hadirCountPerActivity'][$a['id']] ?? 0);
            }
            fputcsv($fp, $hadirRow);

            fputcsv($fp, []); // spacer
        }

        fputcsv($fp, ['RANGKUMAN TAHUNAN DENDA PER ANGGOTA', (string) $year]);
        $headerAnnual = ['No', 'Nama Anggota'];
        for ($mi = 1; $mi <= 12; $mi++) {
            $headerAnnual[] = substr($monthNames[$mi], 0, 3);
        }
        $headerAnnual[] = 'Total';
        fputcsv($fp, $headerAnnual);
        $rowsAnnual = [];
        foreach ($members as $mem) {
            $rowsAnnual[] = ['m' => $mem, 't' => (int) ($annualFinePerMember[$mem['id']] ?? 0)];
        }
        usort($rowsAnnual, static fn($a, $b) => $b['t'] <=> $a['t']);
        foreach ($rowsAnnual as $idx => $r) {
            $row = [$idx + 1, $r['m']['nama_lengkap']];
            $sum = 0;
            for ($mi = 1; $mi <= 12; $mi++) {
                $v = (int) ($months[$mi - 1]['fineTotalPerMember'][$r['m']['id']] ?? 0);
                $sum += $v;
                $row[] = (string) $v;
            }
            $row[] = (string) $sum;
            fputcsv($fp, $row);
        }
        fputcsv($fp, []);

        fputcsv($fp, ['REKAP KEUANGAN GLOBAL', (string) $year]);
        fputcsv($fp, ['Bulan', 'Total Pemasukan', 'Total Pengeluaran', 'Saldo Bersih', 'Jumlah Transaksi']);
        for ($mi = 1; $mi <= 12; $mi++) {
            $inc = (int) ($financeMonthly[$mi]['income'] ?? 0);
            $exp = (int) ($financeMonthly[$mi]['expense'] ?? 0);
            $cnt = (int) ($financeMonthly[$mi]['count'] ?? 0);
            fputcsv($fp, [$monthNames[$mi], (string)$inc, (string)$exp, (string)($inc - $exp), (string)$cnt]);
        }
        fputcsv($fp, ['TOTAL', (string)$financeGlobal['income'], (string)$financeGlobal['expense'], (string)($financeGlobal['income'] - $financeGlobal['expense']), (string)$financeGlobal['count']]);
        fputcsv($fp, []);

        fputcsv($fp, ['REKAP SEMUA TRANSAKSI KEUANGAN', (string) $year]);
        fputcsv($fp, ['Tanggal', 'Kode', 'Deskripsi', 'Jenis', 'Dana Kas', 'Pemasukan', 'Pengeluaran', 'Status']);
        foreach ($transactions as $trx) {
            fputcsv($fp, [
                (string) ($trx['tanggal_transaksi'] ?? ''),
                (string) ($trx['kode_transaksi'] ?? ''),
                (string) ($trx['deskripsi'] ?? ''),
                (string) ($trx['jenis_transaksi'] ?? ''),
                (string) ($trx['dana_kas'] ?? ''),
                (string) ($trx['jumlah_pemasukan'] ?? ''),
                (string) ($trx['jumlah_pengeluaran'] ?? ''),
                (string) ($trx['status_bayar'] ?? ''),
            ]);
        }

        fclose($fp);

        return $path;
    }
}