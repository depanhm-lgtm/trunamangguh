<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPartialPaymentColumnsAndIndexes extends Migration
{
    public function up()
    {
        $db = $this->db;

        // 1. Expand status_pembayaran enum on kehadiran_kegiatan to include 'sebagian'
        $db->query("ALTER TABLE kehadiran_kegiatan MODIFY status_pembayaran ENUM('belum_bayar','sebagian','lunas') NOT NULL DEFAULT 'belum_bayar'");

        // 2. Add jumlah_dibayar and sisa columns to kehadiran_kegiatan
        $db->query("ALTER TABLE kehadiran_kegiatan ADD COLUMN jumlah_dibayar INT(11) NOT NULL DEFAULT 0 AFTER jumlah_denda");
        $db->query("ALTER TABLE kehadiran_kegiatan ADD COLUMN sisa INT(11) NOT NULL DEFAULT 0 AFTER jumlah_dibayar");

        // Initialize sisa = jumlah_denda for existing rows
        $db->query("UPDATE kehadiran_kegiatan SET sisa = jumlah_denda WHERE jumlah_denda > 0");

        // 3. Expand status_pembayaran enum on kehadiran_rotasi to include 'sebagian'
        $db->query("ALTER TABLE kehadiran_rotasi MODIFY status_pembayaran ENUM('belum_bayar','sebagian','lunas') DEFAULT 'belum_bayar'");

        // 4. Add jumlah_dibayar and sisa columns to kehadiran_rotasi
        $db->query("ALTER TABLE kehadiran_rotasi ADD COLUMN jumlah_dibayar INT(11) NOT NULL DEFAULT 0 AFTER jumlah_denda");
        $db->query("ALTER TABLE kehadiran_rotasi ADD COLUMN sisa INT(11) NOT NULL DEFAULT 0 AFTER jumlah_dibayar");

        // Initialize sisa = jumlah_denda for existing rows
        $db->query("UPDATE kehadiran_rotasi SET sisa = jumlah_denda WHERE jumlah_denda > 0");

        // 5. Add missing indexes on transaksi_keuangan
        $db->query("ALTER TABLE transaksi_keuangan ADD INDEX idx_transaksi_anggota (anggota_id)");
        $db->query("ALTER TABLE transaksi_keuangan ADD INDEX idx_transaksi_nota (nota_id)");

        // 6. Add composite index on anggota for common filter queries
        $db->query("ALTER TABLE anggota ADD INDEX idx_anggota_status_composite (status_aktif, status_pending)");

        // 7. Add CHECK constraints to transaksi_keuangan (optional, MySQL 8.0.16+)
        try {
            $db->query("ALTER TABLE transaksi_keuangan ADD CONSTRAINT chk_saldo_non_neg CHECK (sisa_saldo >= 0)");
            $db->query("ALTER TABLE transaksi_keuangan ADD CONSTRAINT chk_pemasukan_non_neg CHECK (jumlah_pemasukan >= 0)");
            $db->query("ALTER TABLE transaksi_keuangan ADD CONSTRAINT chk_pengeluaran_non_neg CHECK (jumlah_pengeluaran >= 0)");
        } catch (\Exception $e) {
            // CHECK constraints may fail on older MySQL versions; skip silently
        }
    }

    public function down()
    {
        $db = $this->db;

        // Revert kehadiran_kegiatan
        $db->query("ALTER TABLE kehadiran_kegiatan DROP COLUMN jumlah_dibayar");
        $db->query("ALTER TABLE kehadiran_kegiatan DROP COLUMN sisa");
        $db->query("ALTER TABLE kehadiran_kegiatan MODIFY status_pembayaran ENUM('belum_bayar','lunas') NOT NULL DEFAULT 'belum_bayar'");

        // Revert kehadiran_rotasi
        $db->query("ALTER TABLE kehadiran_rotasi DROP COLUMN jumlah_dibayar");
        $db->query("ALTER TABLE kehadiran_rotasi DROP COLUMN sisa");
        $db->query("ALTER TABLE kehadiran_rotasi MODIFY status_pembayaran ENUM('belum_bayar','lunas') DEFAULT 'belum_bayar'");

        // Drop added indexes
        $db->query("ALTER TABLE transaksi_keuangan DROP INDEX idx_transaksi_anggota");
        $db->query("ALTER TABLE transaksi_keuangan DROP INDEX idx_transaksi_nota");
        $db->query("ALTER TABLE anggota DROP INDEX idx_anggota_status_composite");

        // Drop CHECK constraints
        try {
            $db->query("ALTER TABLE transaksi_keuangan DROP CONSTRAINT chk_saldo_non_neg");
            $db->query("ALTER TABLE transaksi_keuangan DROP CONSTRAINT chk_pemasukan_non_neg");
            $db->query("ALTER TABLE transaksi_keuangan DROP CONSTRAINT chk_pengeluaran_non_neg");
        } catch (\Exception $e) {
            // Ignore if constraints don't exist
        }
    }
}
