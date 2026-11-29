<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Landing Page
$routes->get('/', 'LandingController::index');

// Auth Routes
$routes->get('/login', 'Auth\AuthController::masuk');
$routes->post('/login', 'Auth\AuthController::prosesMasuk');
$routes->get('/logout', 'Auth\AuthController::keluar');

// Public / Root (redirect to admin dashboard if authenticated)
$routes->get('/dashboard', 'Admin\BerandaController::tampil', ['filter' => ['auth', 'role:admin,superadmin']]);

// Public Nota (tanpa login)
$routes->get('nota/(:segment)', 'NotaPublicController::show/$1');

// Support /public prefix redirects (in case accessed via subfolder /public/)
$routes->get('public', static function() { return redirect()->to(''); });
$routes->get('public/(:any)', static function($path) { return redirect()->to($path); });

// Legacy Redirects
$routes->get('kehadiran', static function() { return redirect()->to('admin/attendance'); });
$routes->get('admin/kehadiran', static function() { return redirect()->to('admin/attendance'); });
$routes->get('admin/attendance/fines', static function() { return redirect()->to('admin/fines'); });
$routes->get('members', static function() { return redirect()->to('admin/members'); });
$routes->get('activities', static function() { return redirect()->to('admin/activities'); });

// View Mode Switch
$routes->get('switch-mode/(:segment)', 'Auth\AuthController::switchMode/$1');

// Setup (Dev only) - tanpa filter agar bisa diakses saat DB belum ada
if (ENVIRONMENT !== 'production') {
    $routes->get('setup', 'SetupController::setupDatabase');
}

// Admin Group
$routes->group('admin', ['filter' => ['auth', 'role:admin,superadmin']], static function ($routes) {
    
    // Beranda / Dashboard
    $routes->get('/', 'Admin\BerandaController::tampil');
    $routes->get('dashboard', 'Admin\BerandaController::tampil');
    $routes->get('panduan', 'Admin\BerandaController::panduan');
    
    // AJAX for Dashboard
    $routes->get('dashboard/getStatistics', 'Admin\BerandaController::ambilStatistik');
    $routes->get('dashboard/getFinanceChart', 'Admin\BerandaController::ambilGrafikKeuangan');
    $routes->get('dashboard/getAttendanceByMonth', 'Admin\BerandaController::ambilKehadiranBulanan');
    $routes->get('dashboard/getRecentTransactions', 'Admin\BerandaController::ambilTransaksiTerbaru');

    // Anggota / Members
    $routes->group('members', ['filter' => ['role:admin,superadmin']], static function ($routes) {
        $routes->get('/', 'Admin\AnggotaController::daftar');
        $routes->get('create', 'Admin\AnggotaController::formTambah');
        $routes->post('store', 'Admin\AnggotaController::simpan');
        $routes->get('(:num)/detail', 'Admin\AnggotaController::detail/$1');
        $routes->get('(:num)/edit', 'Admin\AnggotaController::formUbah/$1');
        $routes->post('(:num)/update', 'Admin\AnggotaController::perbarui/$1');
        // Member deletion requires superadmin/admin role
        $routes->post('(:num)/delete', 'Admin\AnggotaController::hapus/$1', ['filter' => 'role:superadmin,admin']);
        $routes->get('archive', 'Admin\AnggotaController::arsip');

        // Status changes require superadmin/admin
        $routes->post('set-pending', 'Admin\AnggotaController::tetapkanStatusPending', ['filter' => 'role:superadmin,admin']);
        $routes->post('set-nonaktif', 'Admin\AnggotaController::arsipkanAnggota', ['filter' => 'role:superadmin,admin']);
        $routes->post('resign', 'Admin\AnggotaController::resignAnggota', ['filter' => 'role:superadmin,admin']);
        $routes->post('update-sayye', 'Admin\AnggotaController::perbaruiSayye');
    });

    // Kegiatan / Activities
    $routes->group('activities', ['filter' => ['role:admin,superadmin']], static function ($routes) {
        $routes->get('/', 'Admin\KegiatanController::daftar');
        $routes->get('create', 'Admin\KegiatanController::formTambah');
        $routes->post('store', 'Admin\KegiatanController::simpan');
        $routes->get('(:num)/edit', 'Admin\KegiatanController::formUbah/$1');
        $routes->post('(:num)/update', 'Admin\KegiatanController::perbarui/$1');
        // Activity deletion requires superadmin/admin
        $routes->post('(:num)/delete', 'Admin\KegiatanController::hapus/$1', ['filter' => 'role:superadmin,admin']);
    });

    // Kehadiran / Attendance
    $routes->group('attendance', ['filter' => ['role:admin,superadmin']], static function ($routes) {
        $routes->get('/', 'Admin\KehadiranController::daftar');
        $routes->get('notes', 'Admin\KehadiranController::daftarCatatan');
        $routes->get('export-excel', 'Admin\KehadiranController::eksporExcel');
        $routes->get('export-pdf', 'Admin\KehadiranController::eksporPdf');
        $routes->post('update', 'Admin\KehadiranController::perbaruiStatus');
        $routes->get('note', 'Admin\KehadiranController::formCatatanKegiatan');
        $routes->post('note', 'Admin\KehadiranController::simpanCatatanKegiatan');
        $routes->post('lock-activity', 'Admin\KehadiranController::kunciKegiatan');
        $routes->post('unlock-activity', 'Admin\KehadiranController::bukaKunciKegiatan');
        $routes->post('save-activity', 'Admin\KehadiranController::simpanKegiatan');
    });

    // Manajemen Denda / Fines Management — deprecated, redirect ke Keuangan Anggota
    $routes->group('fines', static function ($routes) {
        $routes->get('/', static function() { return redirect()->to('admin/keuangan-anggota/ringkasan-denda'); });
        $routes->get('attendance', static function() { return redirect()->to('admin/keuangan-anggota/ringkasan-denda'); });
        $routes->get('rotation', static function() { return redirect()->to('admin/keuangan-anggota/ringkasan-denda'); });
        $routes->get('pay/(:num)', static function($routes, $id) { return redirect()->to('admin/keuangan-anggota'); });
        $routes->post('pay', static function() { return redirect()->to('admin/keuangan-anggota'); });
        $routes->get('detail-rotation/(:num)', static function($routes, $id) { return redirect()->to('admin/keuangan-anggota'); });
        $routes->get('detail-attendance/(:num)', static function($routes, $id) { return redirect()->to('admin/keuangan-anggota'); });
        $routes->get('detail-all/(:num)', static function($routes, $id) { return redirect()->to('admin/keuangan-anggota'); });
    });

    // Keuangan / Finance (CRUD: edit requires admin, delete requires superadmin)
    $routes->group('finance', ['filter' => ['role:admin,superadmin']], static function ($routes) {
        $routes->get('/', 'Admin\KeuanganController::tampil');
        
        $routes->get('create-income', 'Admin\KeuanganController::formPemasukan');
        $routes->post('save-income', 'Admin\KeuanganController::simpanPemasukan');
        
        $routes->get('create-expense', 'Admin\KeuanganController::formPengeluaran');
        $routes->post('save-expense', 'Admin\KeuanganController::simpanPengeluaran');
        
        $routes->get('create-loan', 'Admin\KeuanganController::formPinjaman');
        $routes->post('save-loan', 'Admin\KeuanganController::simpanPinjaman');

        $routes->get('create-installment', 'Admin\KeuanganController::formCicilan');
        $routes->post('save-installment', 'Admin\KeuanganController::simpanCicilan');
        
        // CRUD Operations - edit requires admin, delete requires superadmin
        $routes->get('edit/(:num)', 'Admin\KeuanganController::formUbahTransaksi/$1');
        $routes->post('update/(:num)', 'Admin\KeuanganController::perbaruiTransaksi/$1');
        $routes->post('delete/(:num)', 'Admin\KeuanganController::hapusTransaksi/$1', ['filter' => 'role:superadmin,admin']);
        
        $routes->get('receipts', 'Admin\KeuanganController::daftarNota');
        $routes->get('receipts/(:num)', 'Admin\KeuanganController::detailNota/$1');
        $routes->get('transactions', 'Admin\KeuanganController::riwayatTransaksi');
        $routes->get('transactions/(:num)', 'Admin\KeuanganController::detailTransaksi/$1');
        $routes->get('report', 'Admin\KeuanganController::laporan');
        $routes->get('export-pdf', 'Admin\KeuanganAnggotaController::exportRingkasanDendaPdf');
    });

    // Sistem Rotasi (filter: admin,superadmin untuk CRUD operations)
    $routes->group('sistem-rotasi', ['filter' => ['role:admin,superadmin']], static function ($routes) {
        $routes->get('/', 'Admin\RotasiController::tampil');
        
        // Unified Route Handler
        $routes->get('mekemit', 'Admin\RotasiController::jadwal/mekemit');
        $routes->get('nunas', 'Admin\RotasiController::jadwal/nunas');
        $routes->get('malang', 'Admin\RotasiController::jadwal/malang');
        $routes->get('pesuan-ambu', 'Admin\RotasiController::jadwal/pesuan-ambu');
        $routes->get('dudonan-banten', 'Admin\RotasiController::jadwal/dudonan-banten');
        $routes->get('dudonan-mendak', 'Admin\RotasiController::jadwal/dudonan-mendak');
        
        // API Endpoints for Rotation System
        $routes->post('buat-jadwal', 'Admin\RotasiController::buatJadwal');
        $routes->get('ambil-jadwal', 'Admin\RotasiController::ambilJadwal');
        $routes->get('riwayat-bulanan', 'Admin\RotasiController::riwayatBulanan');
        // Deletion operations require superadmin/admin
        $routes->post('hapus-jadwal/(:num)', 'Admin\RotasiController::hapusDetailRotasi/$1', ['filter' => 'role:superadmin,admin']);
        $routes->post('hapus-jadwal-schedule/(:num)', 'Admin\RotasiController::apiHapusJadwal/$1', ['filter' => 'role:superadmin,admin']);
        $routes->post('hapus-jadwal-tanggal', 'Admin\RotasiController::hapusJadwalTanggal', ['filter' => 'role:superadmin,admin']);
        $routes->post('ubah-jadwal-tanggal', 'Admin\RotasiController::ubahJadwalTanggal', ['filter' => 'role:superadmin,admin']);
        $routes->post('tandai-kehadiran', 'Admin\RotasiController::tandaiKehadiran');
        $routes->post('simpan-absen', 'Admin\RotasiController::simpanAbsen');
        $routes->post('simpan-item', 'Admin\RotasiController::simpanItem');
        $routes->get('pointer/(:segment)', 'Admin\RotasiController::formPointer/$1');
        $routes->post('pointer/(:segment)', 'Admin\RotasiController::simpanPointer/$1');
        $routes->get('catatan/(:num)', 'Admin\RotasiController::formCatatanKehadiran/$1');
        $routes->post('catatan/(:num)', 'Admin\RotasiController::simpanCatatanKehadiran/$1');
        $routes->get('tukar', 'Admin\RotasiController::formTukarJadwal');
        $routes->post('tukar', 'Admin\RotasiController::prosesTukarJadwal');
        $routes->get('kegiatan', 'Admin\RotasiController::kegiatan');
        $routes->get('kegiatan/edit/(:num)', 'Admin\RotasiController::formUbahJadwal/$1');
        $routes->post('kegiatan/edit/(:num)', 'Admin\RotasiController::perbaruiJadwal/$1');
        $routes->post('kegiatan/delete/(:num)', 'Admin\RotasiController::hapusJadwal/$1', ['filter' => 'role:superadmin,admin']);
        $routes->post('update-jadwal-detail', 'Admin\RotasiController::perbaruiDetailJadwal');
        $routes->post('update-pointer', 'Admin\RotasiController::perbaruiPenunjuk');
        $routes->post('preview-grup', 'Admin\RotasiController::previewGrup');
        $routes->post('bulk-kehadiran', 'Admin\RotasiController::bulkKehadiran');
        $routes->post('tukar-jadwal', 'Admin\RotasiController::apiTukarJadwal');
        $routes->post('backfill-kehadiran', 'Admin\RotasiController::backfillKehadiranRotasi', ['filter' => 'role:superadmin,admin']);
    });

    // Pengaturan Sistem (Settings)
    $routes->group('settings', ['filter' => ['role:superadmin,admin']], static function ($routes) {
        $routes->get('/', 'Admin\PengaturanController::tampil');
        $routes->post('save-denda', 'Admin\PengaturanController::simpanDenda');
        $routes->post('save-kuota', 'Admin\PengaturanController::simpanKuota');
        $routes->post('save-general', 'Admin\PengaturanController::simpanGeneral');
        $routes->post('save-membership', 'Admin\PengaturanController::simpanMembership');
        $routes->post('add-activity', 'Admin\PengaturanController::tambahKegiatan');
        
        // Master Data CRUD
        $routes->post('master/(:segment)/store', 'Admin\PengaturanController::simpanMaster/$1');
        $routes->post('master/(:segment)/update/(:num)', 'Admin\PengaturanController::updateMaster/$1/$2');
        $routes->post('master/(:segment)/delete/(:num)', 'Admin\PengaturanController::hapusMaster/$1/$2');
    });

    // User Management
    $routes->group('admins', ['filter' => ['role:superadmin']], static function ($routes) {
        $routes->get('/', 'Admin\PenggunaController::daftar');
        $routes->get('create', 'Admin\PenggunaController::formTambah');
        $routes->post('store', 'Admin\PenggunaController::simpan');
        $routes->get('edit/(:num)', 'Admin\PenggunaController::formUbah/$1');
        $routes->post('update/(:num)', 'Admin\PenggunaController::perbarui/$1');
        $routes->post('delete/(:num)', 'Admin\PenggunaController::hapus/$1');
    });

    // Keuangan Anggota (Member Finance - requires admin,superadmin)
    $routes->group('keuangan-anggota', ['filter' => ['role:admin,superadmin']], static function ($routes) {
        $routes->get('/', 'Admin\KeuanganAnggotaController::index');
        $routes->get('bayar-denda/(:num)', 'Admin\KeuanganAnggotaController::formBayarDenda/$1');
        $routes->post('bayarDenda', 'Admin\KeuanganAnggotaController::bayarDenda');
        $routes->get('bayar-pinjaman/(:num)', 'Admin\KeuanganAnggotaController::formBayarPinjaman/$1');
        $routes->post('bayarPinjaman', 'Admin\KeuanganAnggotaController::bayarPinjaman');
        $routes->get('riwayat', 'Admin\KeuanganAnggotaController::riwayat');
        $routes->get('ringkasan-denda', 'Admin\KeuanganAnggotaController::ringkasanDenda');
        $routes->get('ringkasan-denda/arsip', 'Admin\KeuanganAnggotaController::ringkasanDendaArsip');
        $routes->post('sync-denda', 'Admin\KeuanganAnggotaController::syncDenda');
        $routes->get('export-pdf', 'Admin\KeuanganAnggotaController::exportRingkasanDendaPdf');
        $routes->get('export-pdf/arsip', 'Admin\KeuanganAnggotaController::exportRingkasanDendaPdfArsip');
        $routes->get('export-excel', 'Admin\KeuanganAnggotaController::exportRingkasanDendaExcel');
        $routes->get('export-excel/arsip', 'Admin\KeuanganAnggotaController::exportRingkasanDendaExcelArsip');
        $routes->post('refresh-nomor-absen', 'Admin\KeuanganAnggotaController::refreshNomorAbsen');
    });

    // Rekening Anggota (Professional Banking)
    $routes->group('rekening', ['filter' => ['role:superadmin,admin']], static function ($routes) {
        $routes->get('/', 'Admin\RekeningController::index');
        $routes->get('arsip', 'Admin\RekeningController::arsip');
        $routes->post('buka', 'Admin\RekeningController::buka');
        $routes->post('setor', 'Admin\RekeningController::setor');
        $routes->post('tarik', 'Admin\RekeningController::tarik');
        $routes->get('detail/(:num)', 'Admin\RekeningController::detail/$1');
        $routes->get('api/(:num)', 'Admin\RekeningController::apiInfo/$1');
        $routes->get('mutasi', 'Admin\RekeningController::mutasi');
        $routes->post('auto-sync/(:num)', 'Admin\RekeningController::autoSync/$1');
    });
});

// Alias Routes
$routes->group('rotasi', ['filter' => ['auth', 'role:admin,superadmin']], static function ($routes) {
    $routes->get('/', static function() { return redirect()->to('admin/sistem-rotasi'); });
    $routes->get('piket-penjaga', static function() { return redirect()->to('admin/sistem-rotasi/mekemit'); });
    $routes->get('tugas-pergi', static function() { return redirect()->to('admin/sistem-rotasi/nunas'); });
    $routes->get('uang-saku', static function() { return redirect()->to('admin/sistem-rotasi/malang'); });
    $routes->get('bawa-barang', static function() { return redirect()->to('admin/sistem-rotasi/pesuan-ambu'); });
    $routes->get('dudonan-banten', static function() { return redirect()->to('admin/sistem-rotasi/dudonan-banten'); });
    $routes->get('dudonan-mendak', static function() { return redirect()->to('admin/sistem-rotasi/dudonan-mendak'); });
});

// ============================================================
// MEMBER PORTAL - Akses khusus anggota untuk melihat tugas & denda
// ============================================================
$routes->group('portal', ['namespace' => 'App\Controllers\Member'], static function ($routes) {
    // Public routes (login page)
    $routes->get('login', 'PortalController::login');
    $routes->post('login', 'PortalController::prosesLogin');
    $routes->get('logout', 'PortalController::logout');
    $routes->get('quick-search', 'PortalController::quickSearch');



    // Protected routes (require member session)
    $routes->group('dashboard', ['filter' => 'member-auth'], static function ($routes) {
        $routes->get('/', 'PortalController::index');
        $routes->get('denda', 'PortalController::denda');
        $routes->get('denda/detail/(:num)', 'PortalController::dendaDetail/$1');
        $routes->get('jadwal', 'PortalController::jadwal');
        $routes->get('jadwal/detail', 'PortalController::jadwalDetail');
    });
});
