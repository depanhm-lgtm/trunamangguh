<?php

/**
 * Routes untuk Modul KeuanganAdvanced
 * 
 * Modul ini adalah contoh modular architecture di CI4.
 * Semua route otomatis di-discover oleh CI4 karena namespace Modules\KeuanganAdvanced
 * sudah diregistrasi di app/Config/Autoload.php.
 */

$routes->group('admin/finance-advanced', ['filter' => ['auth', 'role:admin,superadmin']], static function ($routes) {
    $routes->get('reports', 'Modules\KeuanganAdvanced\Controllers\ReportController::index');
    $routes->get('export/(:any)', 'Modules\KeuanganAdvanced\Controllers\ReportController::export/$1');
});
