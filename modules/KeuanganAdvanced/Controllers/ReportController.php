<?php

namespace Modules\KeuanganAdvanced\Controllers;

use App\Controllers\BaseController;

/**
 * Contoh Controller dari Modul Eksternal
 * 
 * Modul ini tidak mengganggu code aplikasi utama.
 * Jika modul ini dihapus, aplikasi utama tetap berjalan normal.
 */
class ReportController extends BaseController
{
    public function index()
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Modul KeuanganAdvanced aktif',
            'module' => 'KeuanganAdvanced',
        ]);
    }

    public function export($type)
    {
        return $this->response->setJSON([
            'success' => true,
            'type' => $type,
            'message' => 'Export dari modul',
        ]);
    }
}
