<?php
// Simple database connection without full CodeIgniter bootstrap
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'orgsys';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Find all members with fines
echo "=== SEMUA ANGGOTA DENGAN DENDA ===\n";
$sql = "
    SELECT a.id, a.nomor_absen, a.nama_lengkap,
           (SELECT COALESCE(SUM(kr.sisa), 0) FROM kehadiran_rotasi kr JOIN rotasi r ON r.id = kr.rotasi_id WHERE r.anggota_id = a.id AND kr.sisa > 0) as rotasi_sisa,
           (SELECT COALESCE(SUM(kk.sisa), 0) FROM kehadiran_kegiatan kk WHERE kk.anggota_id = a.id AND kk.sisa > 0) as kegiatan_sisa
    FROM anggota a
    WHERE a.status_aktif = 1
    HAVING (rotasi_sisa > 0 OR kegiatan_sisa > 0)
    ORDER BY a.nomor_absen
";
$result = $conn->query($sql);

while ($m = $result->fetch_assoc()) {
    $totalSisa = (int) $m['rotasi_sisa'] + (int) $m['kegiatan_sisa'];
    echo "ID: {$m['id']}, No Absen: {$m['nomor_absen']}, Nama: {$m['nama_lengkap']}, Sisa: Rp " . number_format($totalSisa, 0, ',', '.') . "\n";
}

echo "\n";

// Check member with sisa 49.000 (I Kadek Seti, ID: 5, nomor_absen: 4)
$memberId = 5;
$sql = "SELECT id, nomor_absen, nama_lengkap FROM anggota WHERE id = $memberId";
$result = $conn->query($sql);
$member = $result->fetch_assoc();

echo "=== MEMBER INFO (SISA 49.000) ===\n";
echo "ID: {$member['id']}\n";
echo "Nama: {$member['nama_lengkap']}\n";
echo "No Absen: {$member['nomor_absen']}\n\n";

// Check pinjaman
echo "=== DATA PINJAMAN ===\n";
$sql = "
    SELECT id, jumlah_pinjaman, jumlah_pembayaran, sisa_tagihan, status, tanggal_transaksi
    FROM pinjaman
    WHERE anggota_id = $memberId
    ORDER BY tanggal_transaksi DESC
";
$result = $conn->query($sql);

$totalPinjaman = 0;
$totalDibayarPinjaman = 0;
$totalSisaPinjaman = 0;

while ($p = $result->fetch_assoc()) {
    echo "ID: {$p['id']}, Tanggal: {$p['tanggal_transaksi']}\n";
    echo "  Pinjaman: {$p['jumlah_pinjaman']}, Dibayar: {$p['jumlah_pembayaran']}, Sisa: {$p['sisa_tagihan']}, Status: {$p['status']}\n";
    $totalPinjaman += (int) $p['jumlah_pinjaman'];
    $totalDibayarPinjaman += (int) $p['jumlah_pembayaran'];
    $totalSisaPinjaman += (int) $p['sisa_tagihan'];
}
echo "TOTAL Pinjaman - Pinjaman: $totalPinjaman, Dibayar: $totalDibayarPinjaman, Sisa: $totalSisaPinjaman\n\n";

// Check transaksi_keuangan for this member
echo "=== TRANSAKSI KEUANGAN ===\n";
$sql = "
    SELECT id, jenis_transaksi, tanggal_transaksi
    FROM transaksi_keuangan
    WHERE anggota_id = $memberId
    ORDER BY tanggal_transaksi DESC
";
$result = $conn->query($sql);

while ($t = $result->fetch_assoc()) {
    echo "ID: {$t['id']}, Tanggal: {$t['tanggal_transaksi']}, Jenis: {$t['jenis_transaksi']}\n";
}
echo "\n";

// Check kehadiran_rotasi
echo "=== KEHADIRAN ROTASI ===\n";
$sql = "
    SELECT kr.id, kr.jumlah_denda, kr.jumlah_dibayar, kr.sisa, kr.status_pembayaran, jr.tanggal_rotasi, jr.jenis_rotasi_kode
    FROM kehadiran_rotasi kr
    JOIN rotasi r ON r.id = kr.rotasi_id
    JOIN jadwal_rotasi jr ON jr.id = r.jadwal_rotasi_id
    WHERE r.anggota_id = $memberId
    ORDER BY jr.tanggal_rotasi DESC
";
$result = $conn->query($sql);

$totalDendaRotasi = 0;
$totalDibayarRotasi = 0;
$totalSisaRotasi = 0;

while ($r = $result->fetch_assoc()) {
    echo "ID: {$r['id']}, Tanggal: {$r['tanggal_rotasi']}, Jenis: {$r['jenis_rotasi_kode']}\n";
    echo "  Denda: {$r['jumlah_denda']}, Dibayar: {$r['jumlah_dibayar']}, Sisa: {$r['sisa']}, Status: {$r['status_pembayaran']}\n";
    $totalDendaRotasi += (int) $r['jumlah_denda'];
    $totalDibayarRotasi += (int) $r['jumlah_dibayar'];
    $totalSisaRotasi += (int) $r['sisa'];
}
echo "TOTAL Rotasi - Denda: $totalDendaRotasi, Dibayar: $totalDibayarRotasi, Sisa: $totalSisaRotasi\n\n";

// Check kehadiran_kegiatan
echo "=== KEHADIRAN KEGIATAN ===\n";
$sql = "
    SELECT kk.id, kk.jumlah_denda, kk.jumlah_dibayar, kk.sisa, kk.status_pembayaran, k.tanggal_kegiatan, k.nama_kegiatan
    FROM kehadiran_kegiatan kk
    JOIN kegiatan k ON k.id = kk.kegiatan_id
    WHERE kk.anggota_id = $memberId
    ORDER BY k.tanggal_kegiatan DESC
";
$result = $conn->query($sql);

$totalDendaKegiatan = 0;
$totalDibayarKegiatan = 0;
$totalSisaKegiatan = 0;

while ($k = $result->fetch_assoc()) {
    echo "ID: {$k['id']}, Tanggal: {$k['tanggal_kegiatan']}, Kegiatan: {$k['nama_kegiatan']}\n";
    echo "  Denda: {$k['jumlah_denda']}, Dibayar: {$k['jumlah_dibayar']}, Sisa: {$k['sisa']}, Status: {$k['status_pembayaran']}\n";
    $totalDendaKegiatan += (int) $k['jumlah_denda'];
    $totalDibayarKegiatan += (int) $k['jumlah_dibayar'];
    $totalSisaKegiatan += (int) $k['sisa'];
}
echo "TOTAL Kegiatan - Denda: $totalDendaKegiatan, Dibayar: $totalDibayarKegiatan, Sisa: $totalSisaKegiatan\n\n";

// Grand total
$grandTotalDenda = $totalDendaRotasi + $totalDendaKegiatan;
$grandTotalDibayar = $totalDibayarRotasi + $totalDibayarKegiatan;
$grandTotalSisa = $totalSisaRotasi + $totalSisaKegiatan;

echo "=== GRAND TOTAL ===\n";
echo "Total Denda: Rp " . number_format($grandTotalDenda, 0, ',', '.') . "\n";
echo "Total Dibayar: Rp " . number_format($grandTotalDibayar, 0, ',', '.') . "\n";
echo "Total Sisa: Rp " . number_format($grandTotalSisa, 0, ',', '.') . "\n";
echo "Cek Perhitungan: $grandTotalDibayar + $grandTotalSisa = " . ($grandTotalDibayar + $grandTotalSisa) . " (harusnya $grandTotalDenda)\n";

if (($grandTotalDibayar + $grandTotalSisa) != $grandTotalDenda) {
    echo "\n*** ADA KESALAHAN PERHITUNGAN! ***\n";
    echo "Selisih: " . ($grandTotalDenda - ($grandTotalDibayar + $grandTotalSisa)) . "\n";
}

$conn->close();
