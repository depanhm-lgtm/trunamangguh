<?php

/**
 * Add Soft Delete Columns Migration
 * 
 * Adds deleted_at columns to tables that need soft delete functionality
 * for proper data recovery and audit trail.
 * 
 * Run: php spark migrate
 */

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSoftDeleteColumns extends Migration
{
    public function up()
    {
        // Add deleted_at to kehadiran_rotasi table
        if (!$this->db->fieldExists('deleted_at', 'kehadiran_rotasi')) {
            $this->db->query("
                ALTER TABLE `kehadiran_rotasi` 
                ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `updated_at`
            ");
        }

        // Add deleted_at to keuangan_anggota table if it exists
        if ($this->db->tableExists('keuangan_anggota') && !$this->db->fieldExists('deleted_at', 'keuangan_anggota')) {
            $this->db->query("
                ALTER TABLE `keuangan_anggota` 
                ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `updated_at`
            ");
        }

        // Add deleted_at to mutasi_rekening table if it exists
        if ($this->db->tableExists('mutasi_rekening') && !$this->db->fieldExists('deleted_at', 'mutasi_rekening')) {
            $this->db->query("
                ALTER TABLE `mutasi_rekening` 
                ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `created_at`
            ");
        }

        // Add deleted_at to jadwal_rotasi table
        if ($this->db->tableExists('jadwal_rotasi') && !$this->db->fieldExists('deleted_at', 'jadwal_rotasi')) {
            $this->db->query("
                ALTER TABLE `jadwal_rotasi` 
                ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `updated_at`
            ");
        }

        // Add deleted_at to rotasi table if it exists
        if ($this->db->tableExists('rotasi') && !$this->db->fieldExists('deleted_at', 'rotasi')) {
            $this->db->query("
                ALTER TABLE `rotasi` 
                ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `updated_at`
            ");
        }

        // Add deleted_at to pinjaman table if it exists
        if ($this->db->tableExists('pinjaman') && !$this->db->fieldExists('deleted_at', 'pinjaman')) {
            $this->db->query("
                ALTER TABLE `pinjaman` 
                ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `updated_at`
            ");
        }

        // Add deleted_at to nota table
        if ($this->db->tableExists('nota') && !$this->db->fieldExists('deleted_at', 'nota')) {
            $this->db->query("
                ALTER TABLE `nota` 
                ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `updated_at`
            ");
        }

        // Add deleted_at to transaksi_keuangan table
        if ($this->db->tableExists('transaksi_keuangan') && !$this->db->fieldExists('deleted_at', 'transaksi_keuangan')) {
            $this->db->query("
                ALTER TABLE `transaksi_keuangan` 
                ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `updated_at`
            ");
        }

        // Add deleted_at to kegiatan table
        if ($this->db->tableExists('kegiatan') && !$this->db->fieldExists('deleted_at', 'kegiatan')) {
            $this->db->query("
                ALTER TABLE `kegiatan` 
                ADD COLUMN `deleted_at` DATETIME DEFAULT NULL AFTER `updated_at`
            ");
        }

        // Add indexes for deleted_at columns for better query performance
        $this->db->query("CREATE INDEX IF NOT EXISTS idx_kehadiran_rotasi_deleted ON kehadiran_rotasi(deleted_at)");
        
        if ($this->db->tableExists('jadwal_rotasi')) {
            $this->db->query("CREATE INDEX IF NOT EXISTS idx_jadwal_rotasi_deleted ON jadwal_rotasi(deleted_at)");
        }
        
        if ($this->db->tableExists('kegiatan')) {
            $this->db->query("CREATE INDEX IF NOT EXISTS idx_kegiatan_deleted ON kegiatan(deleted_at)");
        }
    }

    public function down()
    {
        // Remove deleted_at columns (cascade to dependent structures)
        if ($this->db->fieldExists('deleted_at', 'kehadiran_rotasi')) {
            $this->db->query("ALTER TABLE `kehadiran_rotasi` DROP COLUMN `deleted_at`");
        }

        if ($this->db->tableExists('keuangan_anggota') && $this->db->fieldExists('deleted_at', 'keuangan_anggota')) {
            $this->db->query("ALTER TABLE `keuangan_anggota` DROP COLUMN `deleted_at`");
        }

        if ($this->db->tableExists('mutasi_rekening') && $this->db->fieldExists('deleted_at', 'mutasi_rekening')) {
            $this->db->query("ALTER TABLE `mutasi_rekening` DROP COLUMN `deleted_at`");
        }

        if ($this->db->tableExists('jadwal_rotasi') && $this->db->fieldExists('deleted_at', 'jadwal_rotasi')) {
            $this->db->query("ALTER TABLE `jadwal_rotasi` DROP COLUMN `deleted_at`");
        }

        if ($this->db->tableExists('rotasi') && $this->db->fieldExists('deleted_at', 'rotasi')) {
            $this->db->query("ALTER TABLE `rotasi` DROP COLUMN `deleted_at`");
        }

        if ($this->db->tableExists('pinjaman') && $this->db->fieldExists('deleted_at', 'pinjaman')) {
            $this->db->query("ALTER TABLE `pinjaman` DROP COLUMN `deleted_at`");
        }

        if ($this->db->tableExists('nota') && $this->db->fieldExists('deleted_at', 'nota')) {
            $this->db->query("ALTER TABLE `nota` DROP COLUMN `deleted_at`");
        }

        if ($this->db->tableExists('transaksi_keuangan') && $this->db->fieldExists('deleted_at', 'transaksi_keuangan')) {
            $this->db->query("ALTER TABLE `transaksi_keuangan` DROP COLUMN `deleted_at`");
        }

        if ($this->db->tableExists('kegiatan') && $this->db->fieldExists('deleted_at', 'kegiatan')) {
            $this->db->query("ALTER TABLE `kegiatan` DROP COLUMN `deleted_at`");
        }
    }
}
