<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: Add Foreign Key Constraints
 *
 * Adds explicit foreign key constraints to enforce referential integrity
 * and prevent orphaned data in critical tables.
 *
 * Run order: After core tables are created
 */
class AddForeignKeyConstraints extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if MySQL version supports FK (all modern versions do)
        // This migration uses direct queries for compatibility

        // 1. Add FK: keuangan_anggota -> anggota
        // First check if columns exist and FK doesn't exist
        if ($this->db->tableExists('keuangan_anggota') && $this->db->tableExists('anggota')) {
            // Add index first if not exists (MySQL requires index before FK)
            try {
                $db->query("ALTER TABLE keuangan_anggota ADD INDEX idx_ka_anggota (anggota_id)");
            } catch (\Exception $e) {
                // Index might already exist, ignore
            }

            // Add FK constraint
            try {
                $db->query("
                    ALTER TABLE keuangan_anggota
                    ADD CONSTRAINT fk_ka_anggota
                    FOREIGN KEY (anggota_id) REFERENCES anggota(id)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE
                ");
            } catch (\Exception $e) {
                // FK might already exist or table engine doesn't support it
                log_message('info', 'FK keuangan_anggota->anggota: ' . $e->getMessage());
            }
        }

        // 2. Add FK: kehadiran_kegiatan -> anggota
        if ($this->db->tableExists('kehadiran_kegiatan') && $this->db->tableExists('anggota')) {
            try {
                $db->query("ALTER TABLE kehadiran_kegiatan ADD INDEX idx_hk_anggota (anggota_id)");
            } catch (\Exception $e) {
                // Index might already exist
            }

            try {
                $db->query("
                    ALTER TABLE kehadiran_kegiatan
                    ADD CONSTRAINT fk_hk_anggota
                    FOREIGN KEY (anggota_id) REFERENCES anggota(id)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE
                ");
            } catch (\Exception $e) {
                log_message('info', 'FK kehadiran_kegiatan->anggota: ' . $e->getMessage());
            }
        }

        // 3. Add FK: rotasi -> anggota
        if ($this->db->tableExists('rotasi') && $this->db->tableExists('anggota')) {
            try {
                $db->query("ALTER TABLE rotasi ADD INDEX idx_rotasi_anggota (anggota_id)");
            } catch (\Exception $e) {
                // Index might already exist
            }

            try {
                $db->query("
                    ALTER TABLE rotasi
                    ADD CONSTRAINT fk_rotasi_anggota
                    FOREIGN KEY (anggota_id) REFERENCES anggota(id)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE
                ");
            } catch (\Exception $e) {
                log_message('info', 'FK rotasi->anggota: ' . $e->getMessage());
            }
        }

        // 4. Add FK: kehadiran_rotasi -> rotasi
        if ($this->db->tableExists('kehadiran_rotasi') && $this->db->tableExists('rotasi')) {
            try {
                $db->query("ALTER TABLE kehadiran_rotasi ADD INDEX idx_hr_rotasi (rotasi_id)");
            } catch (\Exception $e) {
                // Index might already exist
            }

            try {
                $db->query("
                    ALTER TABLE kehadiran_rotasi
                    ADD CONSTRAINT fk_hr_rotasi
                    FOREIGN KEY (rotasi_id) REFERENCES rotasi(id)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE
                ");
            } catch (\Exception $e) {
                log_message('info', 'FK kehadiran_rotasi->rotasi: ' . $e->getMessage());
            }
        }

        // 5. Add FK: transaksi_keuangan -> anggota (nullable, but with FK for integrity)
        if ($this->db->tableExists('transaksi_keuangan') && $this->db->tableExists('anggota')) {
            // Check if anggota_id column exists
            if ($db->fieldExists('anggota_id', 'transaksi_keuangan')) {
                try {
                    $db->query("
                        ALTER TABLE transaksi_keuangan
                        ADD CONSTRAINT fk_tk_anggota
                        FOREIGN KEY (anggota_id) REFERENCES anggota(id)
                        ON DELETE SET NULL
                        ON UPDATE CASCADE
                    ");
                } catch (\Exception $e) {
                    log_message('info', 'FK transaksi_keuangan->anggota: ' . $e->getMessage());
                }
            }
        }

        // 6. Add FK: pinjaman -> anggota
        if ($this->db->tableExists('pinjaman') && $this->db->tableExists('anggota')) {
            try {
                $db->query("ALTER TABLE pinjaman ADD INDEX idx_pinjaman_anggota (anggota_id)");
            } catch (\Exception $e) {
                // Index might already exist
            }

            try {
                $db->query("
                    ALTER TABLE pinjaman
                    ADD CONSTRAINT fk_pinjaman_anggota
                    FOREIGN KEY (anggota_id) REFERENCES anggota(id)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE
                ");
            } catch (\Exception $e) {
                log_message('info', 'FK pinjaman->anggota: ' . $e->getMessage());
            }
        }

        // 7. Add additional performance indexes (non-FK)
        $this->addPerformanceIndexes();
    }

    /**
     * Add performance indexes for frequently queried columns
     */
    private function addPerformanceIndexes()
    {
        $db = \Config\Database::connect();

        // Indexes for transaksi_keuangan
        $indexes = [
            'transaksi_keuangan' => [
                'idx_tanggal' => 'tanggal_transaksi',
                'idx_dana_kas' => 'dana_kas',
                'idx_jenis' => 'jenis_transaksi',
                'idx_status' => 'status_bayar',
            ],
            'kehadiran_kegiatan' => [
                'idx_hk_status' => 'status_pembayaran',
                'idx_hk_kegiatan' => 'kegiatan_id',
            ],
            'kehadiran_rotasi' => [
                'idx_hr_status' => 'status_pembayaran',
            ],
            'keuangan_anggota' => [
                'idx_ka_tanggal' => 'tanggal_transaksi',
                'idx_ka_jenis' => 'jenis_transaksi',
                'idx_ka_status' => 'status_pembayaran',
            ],
            'anggota' => [
                'idx_status_gabung' => 'status_aktif, tanggal_gabung',
            ],
        ];

        foreach ($indexes as $table => $cols) {
            if (!$this->db->tableExists($table)) {
                continue;
            }

            foreach ($cols as $idxName => $columns) {
                try {
                    // Check if index exists
                    $existing = $db->query("SHOW INDEX FROM {$table} WHERE Key_name = '{$idxName}'")->getRow();
                    if (!$existing) {
                        $db->query("ALTER TABLE {$table} ADD INDEX {$idxName} ({$columns})");
                    }
                } catch (\Exception $e) {
                    log_message('info', "Index {$idxName} on {$table}: " . $e->getMessage());
                }
            }
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();

        // List of FK constraints to drop
        $constraints = [
            'keuangan_anggota' => ['fk_ka_anggota'],
            'kehadiran_kegiatan' => ['fk_hk_anggota'],
            'rotasi' => ['fk_rotasi_anggota'],
            'kehadiran_rotasi' => ['fk_hr_rotasi'],
            'transaksi_keuangan' => ['fk_tk_anggota'],
            'pinjaman' => ['fk_pinjaman_anggota'],
        ];

        foreach ($constraints as $table => $constraintList) {
            if (!$this->db->tableExists($table)) {
                continue;
            }

            foreach ($constraintList as $constraint) {
                try {
                    $db->query("ALTER TABLE {$table} DROP FOREIGN KEY {$constraint}");
                } catch (\Exception $e) {
                    log_message('info', "Drop FK {$constraint}: " . $e->getMessage());
                }
            }
        }

        // Drop performance indexes
        $indexes = [
            'transaksi_keuangan' => ['idx_tanggal', 'idx_dana_kas', 'idx_jenis', 'idx_status', 'idx_transaksi_anggota', 'idx_transaksi_nota'],
            'kehadiran_kegiatan' => ['idx_hk_status', 'idx_hk_kegiatan'],
            'kehadiran_rotasi' => ['idx_hr_status'],
            'keuangan_anggota' => ['idx_ka_tanggal', 'idx_ka_jenis', 'idx_ka_status'],
            'anggota' => ['idx_status_gabung'],
        ];

        foreach ($indexes as $table => $indexList) {
            if (!$this->db->tableExists($table)) {
                continue;
            }

            foreach ($indexList as $idxName) {
                try {
                    $db->query("ALTER TABLE {$table} DROP INDEX {$idxName}");
                } catch (\Exception $e) {
                    // Index might not exist, ignore
                }
            }
        }
    }
}