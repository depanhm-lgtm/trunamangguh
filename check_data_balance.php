<?php
/**
 * Script untuk mengecek keseimbangan data antar tabel
 * Menjalankan pengecekan konsistensi data keuangan dan denda
 */

echo "========================================\n";
echo "PEMERIKSAAN KESEIMBANGAN DATA\n";
echo "========================================\n\n";

// Koneksi langsung ke database
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'orgsys';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "❌ Gagal koneksi ke database: " . $e->getMessage() . "\n";
    exit(1);
}

// 1. Cek Transaksi Keuangan Global
echo "1. TRANSAKSI KEUANGAN GLOBAL\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(jumlah_pemasukan) as total_pemasukan,
    SUM(jumlah_pengeluaran) as total_pengeluaran,
    COUNT(*) as total_transaksi
    FROM transaksi_keuangan");
$trxResult = $stmt->fetch(PDO::FETCH_ASSOC);

$totalPemasukan = (float) ($trxResult['total_pemasukan'] ?? 0);
$totalPengeluaran = (float) ($trxResult['total_pengeluaran'] ?? 0);
$saldoGlobal = $totalPemasukan - $totalPengeluaran;

echo "Total Pemasukan: Rp " . number_format($totalPemasukan, 0, ',', '.') . "\n";
echo "Total Pengeluaran: Rp " . number_format($totalPengeluaran, 0, ',', '.') . "\n";
echo "Saldo Global: Rp " . number_format($saldoGlobal, 0, ',', '.') . "\n";
echo "Total Transaksi: " . ($trxResult['total_transaksi'] ?? 0) . "\n\n";

// 2. Cek Saldo Anggota
echo "2. SALDO ANGGOTA\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(saldo_kredit) as total_saldo_kredit,
    SUM(saldo_total) as total_saldo_total,
    SUM(total_denda) as total_denda,
    SUM(total_denda_belum_bayar) as total_denda_belum_bayar,
    SUM(total_denda_sudah_bayar) as total_denda_sudah_bayar,
    SUM(sisa_pinjaman) as total_sisa_pinjaman,
    COUNT(*) as total_anggota
    FROM anggota");
$saldoResult = $stmt->fetch(PDO::FETCH_ASSOC);

$totalSaldoKredit = (float) ($saldoResult['total_saldo_kredit'] ?? 0);
$totalSaldoTotal = (float) ($saldoResult['total_saldo_total'] ?? 0);
$totalDenda = (float) ($saldoResult['total_denda'] ?? 0);
$totalDendaBelumBayar = (float) ($saldoResult['total_denda_belum_bayar'] ?? 0);
$totalDendaSudahBayar = (float) ($saldoResult['total_denda_sudah_bayar'] ?? 0);
$totalSisaPinjaman = (float) ($saldoResult['total_sisa_pinjaman'] ?? 0);

echo "Total Saldo Kredit: Rp " . number_format($totalSaldoKredit, 0, ',', '.') . "\n";
echo "Total Saldo Total: Rp " . number_format($totalSaldoTotal, 0, ',', '.') . "\n";
echo "Total Denda: Rp " . number_format($totalDenda, 0, ',', '.') . "\n";
echo "Total Denda Belum Bayar: Rp " . number_format($totalDendaBelumBayar, 0, ',', '.') . "\n";
echo "Total Denda Sudah Bayar: Rp " . number_format($totalDendaSudahBayar, 0, ',', '.') . "\n";
echo "Total Sisa Pinjaman: Rp " . number_format($totalSisaPinjaman, 0, ',', '.') . "\n";
echo "Total Anggota: " . ($saldoResult['total_anggota'] ?? 0) . "\n\n";

// 3. Cek Denda Kehadiran Kegiatan
echo "3. DENDA KEHADIRAN KEGIATAN\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(jumlah_denda) as total_denda,
    SUM(jumlah_dibayar) as total_dibayar,
    SUM(sisa) as total_sisa,
    COUNT(*) as total_record
    FROM kehadiran_kegiatan");
$kegiatanResult = $stmt->fetch(PDO::FETCH_ASSOC);

$totalDendaKegiatan = (float) ($kegiatanResult['total_denda'] ?? 0);
$totalDibayarKegiatan = (float) ($kegiatanResult['total_dibayar'] ?? 0);
$totalSisaKegiatan = (float) ($kegiatanResult['total_sisa'] ?? 0);

echo "Total Denda Kegiatan: Rp " . number_format($totalDendaKegiatan, 0, ',', '.') . "\n";
echo "Total Dibayar Kegiatan: Rp " . number_format($totalDibayarKegiatan, 0, ',', '.') . "\n";
echo "Total Sisa Kegiatan: Rp " . number_format($totalSisaKegiatan, 0, ',', '.') . "\n";
echo "Total Record: " . ($kegiatanResult['total_record'] ?? 0) . "\n\n";

// 4. Cek Denda Kehadiran Rotasi
echo "4. DENDA KEHADIRAN ROTASI\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(jumlah_denda) as total_denda,
    SUM(jumlah_dibayar) as total_dibayar,
    SUM(sisa) as total_sisa,
    COUNT(*) as total_record
    FROM kehadiran_rotasi");
$rotasiResult = $stmt->fetch(PDO::FETCH_ASSOC);

$totalDendaRotasi = (float) ($rotasiResult['total_denda'] ?? 0);
$totalDibayarRotasi = (float) ($rotasiResult['total_dibayar'] ?? 0);
$totalSisaRotasi = (float) ($rotasiResult['total_sisa'] ?? 0);

echo "Total Denda Rotasi: Rp " . number_format($totalDendaRotasi, 0, ',', '.') . "\n";
echo "Total Dibayar Rotasi: Rp " . number_format($totalDibayarRotasi, 0, ',', '.') . "\n";
echo "Total Sisa Rotasi: Rp " . number_format($totalSisaRotasi, 0, ',', '.') . "\n";
echo "Total Record: " . ($rotasiResult['total_record'] ?? 0) . "\n\n";

// 5. Cek Keuangan Anggota
echo "5. KEUANGAN ANGGOTA\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(nominal) as total_nominal,
    SUM(jumlah_dibayar) as total_dibayar,
    SUM(sisa) as total_sisa,
    COUNT(*) as total_record
    FROM keuangan_anggota");
$keuanganResult = $stmt->fetch(PDO::FETCH_ASSOC);

$totalNominalKeuangan = (float) ($keuanganResult['total_nominal'] ?? 0);
$totalDibayarKeuangan = (float) ($keuanganResult['total_dibayar'] ?? 0);
$totalSisaKeuangan = (float) ($keuanganResult['total_sisa'] ?? 0);

echo "Total Nominal: Rp " . number_format($totalNominalKeuangan, 0, ',', '.') . "\n";
echo "Total Dibayar: Rp " . number_format($totalDibayarKeuangan, 0, ',', '.') . "\n";
echo "Total Sisa: Rp " . number_format($totalSisaKeuangan, 0, ',', '.') . "\n";
echo "Total Record: " . ($keuanganResult['total_record'] ?? 0) . "\n\n";

// 6. Cek Pinjaman
echo "6. PINJAMAN\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(jumlah_pinjaman) as total_pinjaman,
    SUM(jumlah_pembayaran) as total_pembayaran,
    SUM(sisa_tagihan) as total_sisa,
    COUNT(*) as total_pinjaman
    FROM pinjaman WHERE status = 'aktif'");
$pinjamanResult = $stmt->fetch(PDO::FETCH_ASSOC);

$totalPinjaman = (float) ($pinjamanResult['total_pinjaman'] ?? 0);
$totalPembayaranPinjaman = (float) ($pinjamanResult['total_pembayaran'] ?? 0);
$totalSisaPinjamanDb = (float) ($pinjamanResult['total_sisa'] ?? 0);

echo "Total Pinjaman: Rp " . number_format($totalPinjaman, 0, ',', '.') . "\n";
echo "Total Pembayaran: Rp " . number_format($totalPembayaranPinjaman, 0, ',', '.') . "\n";
echo "Total Sisa: Rp " . number_format($totalSisaPinjamanDb, 0, ',', '.') . "\n";
echo "Total Pinjaman Aktif: " . ($pinjamanResult['total_pinjaman'] ?? 0) . "\n\n";

// 7. ANALISIS KESEIMBANGAN
echo "========================================\n";
echo "ANALISIS KESEIMBANGAN\n";
echo "========================================\n\n";

$issues = [];

// Cek keseimbangan denda
$totalDendaSemua = $totalDendaKegiatan + $totalDendaRotasi;
$totalSisaSemua = $totalSisaKegiatan + $totalSisaRotasi;
$totalDibayarSemua = $totalDibayarKegiatan + $totalDibayarRotasi;

echo "7.1 Keseimbangan Denda\n";
echo "----------------------------------------\n";
echo "Total Denda (Kegiatan + Rotasi): Rp " . number_format($totalDendaSemua, 0, ',', '.') . "\n";
echo "Total Denda (Tabel Anggota): Rp " . number_format($totalDenda, 0, ',', '.') . "\n";
$selisihDenda = abs($totalDendaSemua - $totalDenda);
if ($selisihDenda > 1) {
    echo "⚠️ INKONSISTEN: Selisih Rp " . number_format($selisihDenda, 0, ',', '.') . "\n";
    $issues[] = "Total denda di tabel anggota tidak sama dengan total denda di tabel kehadiran";
} else {
    echo "✅ SEIMBANG\n";
}

echo "\nTotal Sisa (Kegiatan + Rotasi): Rp " . number_format($totalSisaSemua, 0, ',', '.') . "\n";
echo "Total Sisa (Tabel Anggota): Rp " . number_format($totalDendaBelumBayar, 0, ',', '.') . "\n";
$selisihSisa = abs($totalSisaSemua - $totalDendaBelumBayar);
if ($selisihSisa > 1) {
    echo "⚠️ INKONSISTEN: Selisih Rp " . number_format($selisihSisa, 0, ',', '.') . "\n";
    $issues[] = "Total sisa denda di tabel anggota tidak sama dengan total sisa di tabel kehadiran";
} else {
    echo "✅ SEIMBANG\n";
}

// Cek keseimbangan pinjaman
echo "\n7.2 Keseimbangan Pinjaman\n";
echo "----------------------------------------\n";
echo "Total Sisa Pinjaman (Tabel Pinjaman): Rp " . number_format($totalSisaPinjamanDb, 0, ',', '.') . "\n";
echo "Total Sisa Pinjaman (Tabel Anggota): Rp " . number_format($totalSisaPinjaman, 0, ',', '.') . "\n";
$selisihPinjaman = abs($totalSisaPinjamanDb - $totalSisaPinjaman);
if ($selisihPinjaman > 1) {
    echo "⚠️ INKONSISTEN: Selisih Rp " . number_format($selisihPinjaman, 0, ',', '.') . "\n";
    $issues[] = "Total sisa pinjaman di tabel anggota tidak sama dengan total sisa di tabel pinjaman";
} else {
    echo "✅ SEIMBANG\n";
}

// Cek keseimbangan saldo
echo "\n7.3 Keseimbangan Saldo\n";
echo "----------------------------------------\n";
$saldoDiharapkan = $totalSaldoKredit - $totalDendaBelumBayar - $totalSisaPinjaman;
echo "Saldo Total (Tabel Anggota): Rp " . number_format($totalSaldoTotal, 0, ',', '.') . "\n";
echo "Saldo Diharapkan (Kredit - Denda - Pinjaman): Rp " . number_format($saldoDiharapkan, 0, ',', '.') . "\n";
$selisihSaldo = abs($totalSaldoTotal - $saldoDiharapkan);
if ($selisihSaldo > 1) {
    echo "⚠️ INKONSISTEN: Selisih Rp " . number_format($selisihSaldo, 0, ',', '.') . "\n";
    $issues[] = "Total saldo di tabel anggota tidak sesuai dengan rumus saldo";
} else {
    echo "✅ SEIMBANG\n";
}

// 8. KESIMPULAN
echo "\n========================================\n";
echo "KESIMPULAN\n";
echo "========================================\n";

if (empty($issues)) {
    echo "✅ SEMUA DATA SEIMBANG DAN KONSISTEN\n";
} else {
    echo "⚠️ DITEMUKAN " . count($issues) . " INKONSISTENSI:\n";
    foreach ($issues as $i => $issue) {
        echo ($i + 1) . ". " . $issue . "\n";
    }
}

echo "\nSelesai.\n";
