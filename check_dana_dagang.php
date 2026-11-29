<?php
/**
 * Script untuk mengecek dana dagang/saldo kas
 */

echo "========================================\n";
echo "PEMERIKSAAN DANA DAGANG/SALDO KAS\n";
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

// 1. Cek Saldo Global dari transaksi_keuangan
echo "1. SALDO GLOBAL DARI TRANSAKSI KEUANGAN\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(jumlah_pemasukan) as total_pemasukan,
    SUM(jumlah_pengeluaran) as total_pengeluaran,
    COUNT(*) as total_transaksi
    FROM transaksi_keuangan");
$result = $stmt->fetch(PDO::FETCH_ASSOC);

$totalPemasukan = (float) ($result['total_pemasukan'] ?? 0);
$totalPengeluaran = (float) ($result['total_pengeluaran'] ?? 0);
$saldoGlobal = $totalPemasukan - $totalPengeluaran;

echo "Total Pemasukan: Rp " . number_format($totalPemasukan, 0, ',', '.') . "\n";
echo "Total Pengeluaran: Rp " . number_format($totalPengeluaran, 0, ',', '.') . "\n";
echo "SALDO GLOBAL (Dana Dagang): Rp " . number_format($saldoGlobal, 0, ',', '.') . "\n";
echo "Total Transaksi: " . ($result['total_transaksi'] ?? 0) . "\n\n";

// 2. Cek Saldo per dana_kas
echo "2. SALDO PER DANA KAS\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    dana_kas,
    SUM(jumlah_pemasukan) as total_pemasukan,
    SUM(jumlah_pengeluaran) as total_pengeluaran
    FROM transaksi_keuangan
    GROUP BY dana_kas");
$danaKas = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($danaKas as $dk) {
    $pemasukan = (float) ($dk['total_pemasukan'] ?? 0);
    $pengeluaran = (float) ($dk['total_pengeluaran'] ?? 0);
    $saldo = $pemasukan - $pengeluaran;
    $tipe = $dk['dana_kas'] ?? 'unknown';
    
    echo strtoupper($tipe) . ":\n";
    echo "  Pemasukan: Rp " . number_format($pemasukan, 0, ',', '.') . "\n";
    echo "  Pengeluaran: Rp " . number_format($pengeluaran, 0, ',', '.') . "\n";
    echo "  Saldo: Rp " . number_format($saldo, 0, ',', '.') . "\n\n";
}

// 3. Cek Saldo Kredit Anggota
echo "3. SALDO KREDIT ANGGOTA\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(saldo_kredit) as total_saldo_kredit,
    SUM(saldo_total) as total_saldo_total,
    COUNT(*) as total_anggota
    FROM anggota");
$saldoAnggota = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Total Saldo Kredit: Rp " . number_format((float) ($saldoAnggota['total_saldo_kredit'] ?? 0), 0, ',', '.') . "\n";
echo "Total Saldo Total: Rp " . number_format((float) ($saldoAnggota['total_saldo_total'] ?? 0), 0, ',', '.') . "\n";
echo "Total Anggota: " . ($saldoAnggota['total_anggota'] ?? 0) . "\n\n";

// 4. Cek Sisa Pinjaman
echo "4. SISA PINJAMAN\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(jumlah_pinjaman) as total_pinjaman,
    SUM(jumlah_pembayaran) as total_pembayaran,
    SUM(sisa_tagihan) as total_sisa,
    COUNT(*) as total_pinjaman
    FROM pinjaman WHERE status = 'aktif'");
$pinjaman = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Total Pinjaman: Rp " . number_format((float) ($pinjaman['total_pinjaman'] ?? 0), 0, ',', '.') . "\n";
echo "Total Pembayaran: Rp " . number_format((float) ($pinjaman['total_pembayaran'] ?? 0), 0, ',', '.') . "\n";
echo "Total Sisa: Rp " . number_format((float) ($pinjaman['total_sisa'] ?? 0), 0, ',', '.') . "\n";
echo "Total Pinjaman Aktif: " . ($pinjaman['total_pinjaman'] ?? 0) . "\n\n";

// 5. Cek Sisa Denda
echo "5. SISA DENDA\n";
echo "----------------------------------------\n";
$stmt = $db->query("SELECT 
    SUM(total_denda) as total_denda,
    SUM(total_denda_belum_bayar) as total_sisa_denda,
    SUM(total_denda_sudah_bayar) as total_dibayar
    FROM anggota");
$denda = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Total Denda: Rp " . number_format((float) ($denda['total_denda'] ?? 0), 0, ',', '.') . "\n";
echo "Total Denda Belum Bayar: Rp " . number_format((float) ($denda['total_sisa_denda'] ?? 0), 0, ',', '.') . "\n";
echo "Total Denda Sudah Bayar: Rp " . number_format((float) ($denda['total_dibayar'] ?? 0), 0, ',', '.') . "\n\n";

echo "========================================\n";
echo "RINGKASAN DANA DAGANG\n";
echo "========================================\n";
echo "SALDO GLOBAL (Dana Dagang Tersedia): Rp " . number_format($saldoGlobal, 0, ',', '.') . "\n";
echo "SALDO KREDIT ANGGOTA: Rp " . number_format((float) ($saldoAnggota['total_saldo_kredit'] ?? 0), 0, ',', '.') . "\n";
echo "SISA PINJAMAN (Kewajiban): Rp " . number_format((float) ($pinjaman['total_sisa'] ?? 0), 0, ',', '.') . "\n";
echo "SISA DENDA (Kewajiban): Rp " . number_format((float) ($denda['total_sisa_denda'] ?? 0), 0, ',', '.') . "\n";
echo "\nSelesai.\n";
