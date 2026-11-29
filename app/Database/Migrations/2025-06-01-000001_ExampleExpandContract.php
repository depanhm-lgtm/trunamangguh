<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use App\Services\Core\MigrationHelper;

/**
 * CONTOH: Expand-Contract Pattern
 * 
 * Skenario: Menambah kolom 'email' ke tabel anggota
 * Tanpa menghapus atau merubah kolom existing.
 * 
 * Cara pakai:
 * 1. Deploy code ini (migration jalan → kolom baru ditambah, data dicopy)
 * 2. Update aplikasi untuk baca/tulis ke kolom baru
 * 3. Setelah stabil, buat migration 'contract' untuk hapus kolom lama (jika ada)
 */
class ExampleExpandContract extends Migration
{
    public function up()
    {
        $helper = new MigrationHelper();

        // ========================================
        // PHASE 1: EXPAND — Tambah kolom baru
        // ========================================
        
        // Hanya tambah jika belum ada
        if (!$this->db->fieldExists('email', 'anggota')) {
            $helper->expandAddColumn('anggota', 'email', [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,     // ← nullable = backward compatible
                'after'      => 'nomor_telepon',
            ]);
        }

        // ========================================
        // PHASE 2: MIGRATE — Copy data (jika ada)
        // ========================================
        
        // Contoh: jika sebelumnya email disimpan di kolom lain
        // atau default value untuk data lama
        $this->db->query("
            UPDATE anggota 
            SET email = CONCAT('anggota', id, '@temp.local')
            WHERE email IS NULL
        ");

        // Log
        $affected = $this->db->affectedRows();
        log_message('info', "Migration Expand-Contract: {$affected} rows updated with default email");
    }

    public function down()
    {
        // Hapus kolom baru (rollback)
        $this->forge->dropColumn('anggota', 'email');
    }
}
