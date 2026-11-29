<?php namespace App\Services\Report;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Config\Database;

class ExcelExportService
{
    /**
     * Export ringkasan denda ke Excel (.xlsx) dengan kolom seimbang (balanced)
     * @param array $anggotaList Data anggota aktif
     * @param mixed $extra Tipe string ('aktif'/'arsip') atau array anggota arsip
     */
    public function exportRingkasanDenda(array $anggotaList, $extra = 'aktif'): string
    {
        $spreadsheet = new Spreadsheet();
        
        $hasArsipSheet = is_array($extra) && !empty($extra);
        
        // Sheet 1: Anggota Aktif
        $sheet = $spreadsheet->getActiveSheet();
        $sheetTitle = is_string($extra) && $extra === 'arsip' ? 'Denda Arsip' : 'Denda Anggota Aktif';
        $sheet->setTitle($sheetTitle);
        $this->renderDendaSheet($sheet, $anggotaList, 'REKAPITULASI DENDA ANGGOTA AKTIF');

        // Sheet 2: Anggota Arsip (jika $extra berisi list arsip)
        if ($hasArsipSheet) {
            $arsipSheet = $spreadsheet->createSheet();
            $arsipSheet->setTitle('Denda Anggota Arsip');
            $this->renderDendaSheet($arsipSheet, $extra, 'REKAPITULASI DENDA ANGGOTA ARSIP (NON-AKTIF)');
            $spreadsheet->setActiveSheetIndex(0);
        }

        $prefix = (is_string($extra) && $extra === 'arsip') ? 'Ringkasan_Denda_Arsip' : 'Ringkasan_Denda';
        $filename = $prefix . '_' . date('Ymd_His') . '.xlsx';
        $path = WRITEPATH . 'exports/' . $filename;
        if (!is_dir(WRITEPATH . 'exports')) {
            mkdir(WRITEPATH . 'exports', 0755, true);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($path);
        return $path;
    }

    /**
     * Render satu sheet denda dengan format dan rumus yang balance
     */
    private function renderDendaSheet($sheet, array $list, string $title): void
    {
        // Judul Sheet
        $sheet->setCellValue('A1', $title);
        $sheet->mergeCells('A1:J1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Tabel
        $headers = [
            'No', 
            'No Absen', 
            'Nama Lengkap', 
            'Denda Kegiatan (Rp)', 
            'Denda Rotasi (Rp)', 
            'Total Denda (Rp)', 
            'Jumlah Disetor (Rp)', 
            'Pemotongan Denda (Rp)', 
            'Saldo Kredit / Lebih (Rp)', 
            'Sisa Denda (Rp)'
        ];

        $headerRow = 3;
        foreach ($headers as $colIdx => $label) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $coord = $colLetter . $headerRow;
            $sheet->setCellValue($coord, $label);
            $sheet->getStyle($coord)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheet->getStyle($coord)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1E3A8A');
            $sheet->getStyle($coord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }

        // Isi Data
        $rowNum = 4;
        foreach ($list as $idx => $a) {
            $keg = (int)($a['denda_kegiatan_total'] ?? 0);
            $rot = (int)($a['denda_rotasi_total'] ?? 0);
            $tot = (int)($a['total_denda'] ?? 0);
            $setor = (int)($a['jumlah_bayar_disetor'] ?? 0);
            $potong = (int)($a['pemotongan_denda'] ?? ($a['total_denda_sudah_bayar'] ?? 0));
            $kredit = (int)($a['saldo_kredit'] ?? 0);
            $sisa = (int)($a['total_denda_belum_bayar'] ?? 0);

            $sheet->setCellValue('A' . $rowNum, $idx + 1);
            $sheet->setCellValue('B' . $rowNum, $a['nomor_absen'] ?? '-');
            $sheet->setCellValue('C' . $rowNum, $a['nama_lengkap']);
            $sheet->setCellValue('D' . $rowNum, $keg);
            $sheet->setCellValue('E' . $rowNum, $rot);
            $sheet->setCellValue('F' . $rowNum, $tot);
            $sheet->setCellValue('G' . $rowNum, $setor);
            $sheet->setCellValue('H' . $rowNum, $potong);
            $sheet->setCellValue('I' . $rowNum, $kredit);
            $sheet->setCellValue('J' . $rowNum, $sisa);

            $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            foreach (['D', 'E', 'F', 'G', 'H', 'I', 'J'] as $col) {
                $sheet->getStyle($col . $rowNum)->getNumberFormat()->setFormatCode('#,##0');
            }

            $rowNum++;
        }

        // Baris Total
        $sheet->setCellValue('A' . $rowNum, 'TOTAL');
        $sheet->mergeCells('A' . $rowNum . ':C' . $rowNum);
        $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('A' . $rowNum . ':J' . $rowNum)->getFont()->setBold(true);
        $sheet->getStyle('A' . $rowNum . ':J' . $rowNum)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E2E8F0');

        $dataStart = 4;
        $dataEnd = $rowNum - 1;
        if ($dataEnd >= $dataStart) {
            foreach (['D', 'E', 'F', 'G', 'H', 'I', 'J'] as $col) {
                $sheet->setCellValue($col . $rowNum, "=SUM({$col}{$dataStart}:{$col}{$dataEnd})");
                $sheet->getStyle($col . $rowNum)->getNumberFormat()->setFormatCode('#,##0');
            }
        }

        // Border
        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
        ];
        $sheet->getStyle("A{$headerRow}:J{$rowNum}")->applyFromArray($borderStyle);

        // Auto width
        foreach (range(1, 10) as $colIdx) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx))->setAutoSize(true);
        }
    }

    /**
     * Ekspor Catatan Kehadiran Tahunan dalam format Excel Native (.xlsx)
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

        $monthNames = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        $spreadsheet = new Spreadsheet();

        // 1. Sheet Rangkuman Tahunan Denda per Anggota
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Rangkuman Denda ' . $year);
        $sheet1->setCellValue('A1', 'RANGKUMAN TAHUNAN DENDA PER ANGGOTA TAHUN ' . $year);
        $sheet1->mergeCells('A1:O1');
        $sheet1->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $sheet1->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $headersAnnual = ['No', 'Nama Anggota'];
        for ($mi = 1; $mi <= 12; $mi++) {
            $headersAnnual[] = substr($monthNames[$mi], 0, 3);
        }
        $headersAnnual[] = 'Total Denda (Rp)';

        $hRow = 3;
        foreach ($headersAnnual as $colIdx => $lbl) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet1->setCellValue($colLetter . $hRow, $lbl);
            $sheet1->getStyle($colLetter . $hRow)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheet1->getStyle($colLetter . $hRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1E3A8A');
            $sheet1->getStyle($colLetter . $hRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $rowsAnnual = [];
        foreach ($members as $mem) {
            $rowsAnnual[] = ['m' => $mem, 't' => (int) ($annualFinePerMember[$mem['id']] ?? 0)];
        }
        usort($rowsAnnual, static fn($a, $b) => $b['t'] <=> $a['t']);

        $rNum = 4;
        foreach ($rowsAnnual as $idx => $r) {
            $sheet1->setCellValue('A' . $rNum, $idx + 1);
            $sheet1->setCellValue('B' . $rNum, $r['m']['nama_lengkap']);
            $colIdx = 3;
            for ($mi = 1; $mi <= 12; $mi++) {
                $v = (int) ($months[$mi - 1]['fineTotalPerMember'][$r['m']['id']] ?? 0);
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $sheet1->setCellValue($colLetter . $rNum, $v);
                $sheet1->getStyle($colLetter . $rNum)->getNumberFormat()->setFormatCode('#,##0');
                $colIdx++;
            }
            $totCol = Coordinate::stringFromColumnIndex($colIdx);
            $sheet1->setCellValue($totCol . $rNum, "=SUM(C{$rNum}:N{$rNum})");
            $sheet1->getStyle($totCol . $rNum)->getNumberFormat()->setFormatCode('#,##0');
            $sheet1->getStyle($totCol . $rNum)->getFont()->setBold(true);
            $rNum++;
        }

        // Total Row Sheet 1
        $sheet1->setCellValue('A' . $rNum, 'TOTAL');
        $sheet1->mergeCells("A{$rNum}:B{$rNum}");
        $sheet1->getStyle("A{$rNum}:O{$rNum}")->getFont()->setBold(true);
        $sheet1->getStyle("A{$rNum}:O{$rNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E2E8F0');
        $sheet1->getStyle("A{$rNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        for ($c = 3; $c <= 15; $c++) {
            $colLetter = Coordinate::stringFromColumnIndex($c);
            $sheet1->setCellValue($colLetter . $rNum, "=SUM({$colLetter}4:{$colLetter}" . ($rNum - 1) . ")");
            $sheet1->getStyle($colLetter . $rNum)->getNumberFormat()->setFormatCode('#,##0');
        }

        foreach (range(1, 15) as $c) {
            $sheet1->getColumnDimension(Coordinate::stringFromColumnIndex($c))->setAutoSize(true);
        }

        // 2. Sheet Mutasi Kas & Keuangan Global
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Mutasi Kas ' . $year);
        $sheet2->setCellValue('A1', 'BUKU KAS & MUTASI KEUANGAN TAHUN ' . $year);
        $sheet2->mergeCells('A1:H1');
        $sheet2->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $sheet2->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $trxHeaders = ['Tanggal', 'Kode Transaksi', 'Deskripsi / Uraian', 'Jenis', 'Dana Kas', 'Pemasukan (Rp)', 'Pengeluaran (Rp)', 'Status'];
        $hRow2 = 3;
        foreach ($trxHeaders as $colIdx => $lbl) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet2->setCellValue($colLetter . $hRow2, $lbl);
            $sheet2->getStyle($colLetter . $hRow2)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheet2->getStyle($colLetter . $hRow2)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1E3A8A');
            $sheet2->getStyle($colLetter . $hRow2)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $rNum2 = 4;
        foreach ($transactions as $trx) {
            $sheet2->setCellValue('A' . $rNum2, $trx['tanggal_transaksi'] ?? '');
            $sheet2->setCellValue('B' . $rNum2, $trx['kode_transaksi'] ?? '');
            $sheet2->setCellValue('C' . $rNum2, $trx['deskripsi'] ?? '');
            $sheet2->setCellValue('D' . $rNum2, strtoupper($trx['jenis_transaksi'] ?? ''));
            $sheet2->setCellValue('E' . $rNum2, strtoupper($trx['dana_kas'] ?? ''));
            $sheet2->setCellValue('F' . $rNum2, (float)($trx['jumlah_pemasukan'] ?? 0));
            $sheet2->setCellValue('G' . $rNum2, (float)($trx['jumlah_pengeluaran'] ?? 0));
            $sheet2->setCellValue('H' . $rNum2, strtoupper($trx['status_bayar'] ?? ''));

            $sheet2->getStyle('F' . $rNum2)->getNumberFormat()->setFormatCode('#,##0');
            $sheet2->getStyle('G' . $rNum2)->getNumberFormat()->setFormatCode('#,##0');
            $rNum2++;
        }

        // Total Kas Row
        $sheet2->setCellValue('A' . $rNum2, 'TOTAL MUTASI');
        $sheet2->mergeCells("A{$rNum2}:E{$rNum2}");
        $sheet2->getStyle("A{$rNum2}:H{$rNum2}")->getFont()->setBold(true);
        $sheet2->getStyle("A{$rNum2}:H{$rNum2}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E2E8F0');
        $sheet2->getStyle("A{$rNum2}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet2->setCellValue('F' . $rNum2, "=SUM(F4:F" . ($rNum2 - 1) . ")");
        $sheet2->setCellValue('G' . $rNum2, "=SUM(G4:G" . ($rNum2 - 1) . ")");
        $sheet2->getStyle('F' . $rNum2)->getNumberFormat()->setFormatCode('#,##0');
        $sheet2->getStyle('G' . $rNum2)->getNumberFormat()->setFormatCode('#,##0');

        foreach (range(1, 8) as $c) {
            $sheet2->getColumnDimension(Coordinate::stringFromColumnIndex($c))->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $dir = WRITEPATH . 'arsip/kehadiran/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $filename = 'catatan_kehadiran_' . $year . '_' . date('Ymd_His') . '.xlsx';
        $path = $dir . $filename;

        $writer = new Xlsx($spreadsheet);
        $writer->save($path);

        return $path;
    }
}
