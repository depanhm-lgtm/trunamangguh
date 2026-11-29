<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class SetupController extends BaseController
{
    public function setupDatabase()
    {
        if (ENVIRONMENT === 'production' || session()->get('role') !== 'superadmin') {
            throw PageNotFoundException::forPageNotFound();
        }

        try {
            $migration = \Config\Services::migrations();
            $migration->latest();
            
            echo "<h3>✅ Migrasi database berhasil!</h3>";
            echo "<p>Semua tabel telah dibuat atau diperbarui menggunakan sistem migrasi CI4.</p>";
            echo "<p><a href='/login'>Klik di sini untuk login</a></p>";
            
        } catch (\Exception $e) {
            echo "❌ Error migrasi: " . $e->getMessage();
        }
    }
}
