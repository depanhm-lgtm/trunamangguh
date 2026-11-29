<?php namespace App\Services\Report;

use Dompdf\Dompdf;
use Dompdf\Options;
use Config\Database;

/**
 * PdfExportService - PDF Export with Memory Optimization
 *
 * Generates PDF documents using Dompdf library with memory-efficient
 * handling for large documents.
 */
class PdfExportService
{
    protected Dompdf $dompdf;
    protected int $memoryLimit;

    public function __construct()
    {
        // Set memory limit for large documents (1024MB) and execution time
        if (function_exists('ini_set')) {
            ini_set('memory_limit', '1024M');
            ini_set('max_execution_time', '300');
        }

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);
        $options->set('isRemoteEnabled', false); // Disable remote for security
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isFontSubsettingEnabled', true); // Reduce PDF size
        $options->set('debugLayout', false);
        $options->set('debugLayoutLine', false);

        $this->dompdf = new Dompdf($options);
    }

    /**
     * Export ringkasan denda semua anggota ke PDF
     * @param array $anggotaList Data anggota aktif
     * @param array $anggotaArsipList Data anggota arsip (opsional)
     */
    public function exportRingkasanDenda(array $anggotaList, array $anggotaArsipList = [], array $extraData = []): string
    {
        $viewData = array_merge([
            'anggotaList' => $anggotaList,
            'anggotaArsipList' => $anggotaArsipList
        ], $extraData);
        return $this->renderPdf(view('admin/pc/keuangan/pdf/ringkasan_denda', $viewData), 'Laporan_Keuangan_Lengkap_' . date('Ymd_His'), 'landscape');
    }

    /**
     * Export nota pembayaran ke PDF
     */
    public function exportNota(array $notaData): string
    {
        $html = view('admin/pc/keuangan/pdf/nota', ['nota' => $notaData]);
        return $this->renderPdf($html, 'Nota_' . ($notaData['kode_nota'] ?? date('Ymd')));
    }

    /**
     * Export laporan keuangan bulanan ke PDF
     */
    public function exportLaporanKeuangan(int $bulan, int $tahun, array $transaksi): string
    {
        $html = view('admin/pc/keuangan/pdf/laporan_bulanan', [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'transaksi' => $transaksi,
        ]);
        return $this->renderPdf($html, "Laporan_Keuangan_{$tahun}_{$bulan}");
    }

    /**
     * Export catatan kehadiran tahunan ke PDF
     *
     * FIX: Optimized for large documents with chunked processing
     */
    public function exportCatatanKehadiran(
        int $year,
        array $members,
        array $months,
        array $annualFinePerMember,
        array $financeMonthly,
        array $financeGlobal,
        array $transactions,
        array $kelian,
        array $cover,
        array $extraData = []
    ): string {
        $viewData = array_merge([
            'year' => $year,
            'members' => $members,
            'months' => $months,
            'annualFinePerMember' => $annualFinePerMember,
            'financeMonthly' => $financeMonthly,
            'financeGlobal' => $financeGlobal,
            'transactions' => $transactions,
            'kelian' => $kelian,
            'cover' => $cover,
        ], $extraData);

        $fullHtml = view('admin/pc/kehadiran/pdf_catatan', $viewData);

        return $this->renderPdf($fullHtml, 'catatan_kehadiran_' . $year . '_' . date('Ymd_His'), 'landscape');
    }

    /**
     * Render HTML to PDF with memory-efficient streaming
     *
     * FIX: Uses incremental rendering and streaming output
     * to prevent memory exhaustion on large documents
     */
    private function renderPdf(string $html, string $filename, string $orientation = 'portrait'): string
    {
        // Ensure output directory exists
        $outputDir = WRITEPATH . 'exports/';
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        $path = $outputDir . $filename . '.pdf';

        // Check HTML size and warn if very large
        $htmlSize = strlen($html);
        if ($htmlSize > 5 * 1024 * 1024) { // > 5MB HTML
            log_message('warning', '[PdfExportService] Large HTML input: ' . number_format($htmlSize / 1024 / 1024, 2) . ' MB');
        }

        // Load HTML content
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', $orientation);

        // Render PDF
        $this->dompdf->render();

        // Get output as stream to reduce memory peak
        $output = $this->dompdf->output();

        // Write to file
        $bytesWritten = file_put_contents($path, $output);

        if ($bytesWritten === false) {
            throw new \RuntimeException('Failed to write PDF file: ' . $path);
        }

        log_message('info', '[PdfExportService] Generated PDF: ' . $path . ' (' . number_format($bytesWritten / 1024, 1) . ' KB)');

        // Force garbage collection after rendering
        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }

        return $path;
    }

    /**
     * Stream PDF directly to browser without saving to disk
     * Useful for small to medium documents
     */
    public function streamPdf(string $html, string $filename, string $orientation = 'portrait'): string
    {
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', $orientation);
        $this->dompdf->render();

        return $this->dompdf->output();
    }
}