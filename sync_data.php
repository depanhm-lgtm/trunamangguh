<?php
/**
 * Script untuk sinkronisasi data ke tabel anggota
 * Memperbaiki inkonsistensi data denda, pinjaman, dan saldo
 */

echo "========================================\n";
echo "SINKRONISASI DATA KE TABEL ANGGOTA\n";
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

echo "Memulai sinkronisasi...\n\n";

// 1. Sinkronisasi Denda Kehadiran Kegiatan per Anggota
echo "1. Sinkronisasi Denda Kehadiran Kegiatan...\n";
$stmt = $db->query("SELECT anggota_id, SUM(jumlah_denda) as total_denda, SUM(sisa) as total_sisa FROM kehadiran_kegiatan GROUP BY anggota_id");
$kegiatanDenda = $stmt->fetchAll(PDO::FETCH_ASSOC);

$updates = 0;
foreach ($kegiatanDenda as $kd) {
    $anggotaId = (int) $kd['anggota_id'];
    $totalDenda = (float) $kd['total_denda'];
    $totalSisa = (float) $kd['total_sisa'];
    
    // Update anggota - kita akan menyimpan di temporary field atau langsung update
    // Untuk sekarang kita hitung dulu semua denda per anggota
}

// 2. Sinkronisasi Denda Kehadiran Rotasi per Anggota
echo "2. Sinkronisasi Denda Kehadiran Rotasi...\n";
$stmt = $db->query("SELECT r.anggota_id, SUM(kr.jumlah_denda) as total_denda, SUM(kr.sisa) as total_sisa FROM kehadiran_rotasi kr JOIN rotasi r ON kr.rotasi_id = r.id GROUP BY r.anggota_id");
$rotasiDenda = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Hitung total denda per anggota
echo "3. Menghitung total denda per anggota...\n";
$dendaPerAnggota = [];

// Inisialisasi dengan 0
$stmt = $db->query("SELECT id FROM anggota");
$allAnggota = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($allAnggota as $a) {
    $dendaPerAnggota[(int) $a['id']] = [
        'total_denda' => 0,
        'total_sisa' => 0
    ];
}

// Tambah denda kegiatan
foreach ($kegiatanDenda as $kd) {
    $anggotaId = (int) $kd['anggota_id'];
    if (isset($dendaPerAnggota[$anggotaId])) {
        $dendaPerAnggota[$anggotaId]['total_denda'] += (float) $kd['total_denda'];
        $dendaPerAnggota[$anggotaId]['total_sisa'] += (float) $kd['total_sisa'];
    }
}

// Tambah denda rotasi
foreach ($rotasiDenda as $rd) {
    $anggotaId = (int) $rd['anggota_id'];
    if (isset($dendaPerAnggota[$anggotaId])) {
        $dendaPerAnggota[$anggotaId]['total_denda'] += (float) $rd['total_denda'];
        $dendaPerAnggota[$anggotaId]['total_sisa'] += (float) $rd['total_sisa'];
    }
}

// 4. Update tabel anggota dengan denda yang benar
echo "4. Update tabel anggota dengan denda yang benar...\n";
$stmt = $db->prepare("UPDATE anggota SET total_denda = ?, total_denda_belum_bayar = ?, total_denda_sudah_bayar = ? WHERE id = ?");
$updatedCount = 0;

foreach ($dendaPerAnggota as $anggotaId => $denda) {
    $totalDenda = $denda['total_denda'];
    $totalSisa = $denda['total_sisa'];
    $totalSudahBayar = $totalDenda - $totalSisa;
    
    $stmt->execute([$totalDenda, $totalSisa, $totalSudahBayar, $anggotaId]);
    $updatedCount++;
}

echo "✅ Update denda untuk $updatedCount anggota\n\n";

// 5. Sinkronisasi Pinjaman
echo "5. Sinkronisasi Pinjaman ke tabel anggota...\n";
$stmt = $db->query("SELECT anggota_id, SUM(sisa_tagihan) as total_sisa FROM pinjaman WHERE status = 'aktif' GROUP BY anggota_id");
$pinjamanPerAnggota = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmtUpdatePinjaman = $db->prepare("UPDATE anggota SET sisa_pinjaman = ? WHERE id = ?");
$updatedPinjaman = 0;

foreach ($pinjamanPerAnggota as $pa) {
    $anggotaId = (int) $pa['anggota_id'];
    $totalSisa = (float) $pa['total_sisa'];
    
    $stmtUpdatePinjaman->execute([$totalSisa, $anggotaId]);
    $updatedPinjaman++;
}

// Reset sisa_pinjaman untuk anggota yang tidak punya pinjaman aktif
$stmtReset = $db->prepare("UPDATE anggota SET sisa_pinjaman = 0 WHERE id NOT IN (SELECT DISTINCT anggota_id FROM pinjaman WHERE status = 'aktif')");
$stmtReset->execute();

echo "✅ Update pinjaman untuk $updatedPinjaman anggota\n\n";

// 6. Sinkronisasi Saldo
echo "6. Sinkronisasi Saldo anggota...\n";
$stmt = $db->query("SELECT id, saldo_kredit, total_denda_belum_bayar, sisa_pinjaman FROM anggota");
$anggotaSaldo = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmtUpdateSaldo = $db->prepare("UPDATE anggota SET saldo_total = ? WHERE id = ?");
$updatedSaldo = 0;

foreach ($anggotaSaldo as $as) {
    $anggotaId = (int) $as['id'];
    $saldoKredit = (float) $as['saldo_kredit'];
    $totalDendaBelumBayar = (float) $as['total_denda_belum_bayar'];
    $sisaPinjaman = (float) $as['sisa_pinjaman'];
    
    // Rumus saldo yang sudah diperbaiki sebelumnya
    $saldoTotal = $saldoKredit - $totalDendaBelumBayar - $sisaPinjaman;
    
    $stmtUpdateSaldo->execute([$saldoTotal, $anggotaId]);
    $updatedSaldo++;
}

echo "✅ Update saldo untuk $updatedSaldo anggota\n\n";

echo "========================================\n";
echo "SINKRONISASI SELESAI\n";
echo "========================================\n";
echo "✅ Data denda: $updatedCount anggota diupdate\n";
echo "✅ Data pinjaman: $updatedPinjaman anggota diupdate\n";
echo "✅ Data saldo: $updatedSaldo anggota diupdate\n";
echo "\nSilakan jalankan kembali check_data_balance.php untuk verifikasi.\n";
