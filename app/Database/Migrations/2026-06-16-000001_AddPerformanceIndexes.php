<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration untuk menambahkan database indexes
 * Ini meningkatkan performa query pada tabel-tabel besar
 */
class AddPerformanceIndexes extends Migration
{
    public function up()
    {
        // Indexes untuk transaksi_keuangan
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_transaksi_tanggal ON transaksi_keuangan(tanggal_transaksi)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_transaksi_jenis ON transaksi_keuangan(jenis_transaksi)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_transaksi_dana_kas ON transaksi_keuangan(dana_kas)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_transaksi_anggota ON transaksi_keuangan(anggota_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_transaksi_status ON transaksi_keuangan(status_bayar)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_transaksi_tanggal_jenis ON transaksi_keuangan(tanggal_transaksi, jenis_transaksi)');

        // Indexes untuk kehadiran_rotasi
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_kehadiran_rotasi_rotasi ON kehadiran_rotasi(rotasi_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_kehadiran_rotasi_status ON kehadiran_rotasi(status_kehadiran)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_kehadiran_rotasi_sisa ON kehadiran_rotasi(sisa)');

        // Indexes untuk kehadiran_kegiatan
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_kehadiran_keg_anggota ON kehadiran_kegiatan(anggota_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_kehadiran_keg_kegiatan ON kehadiran_kegiatan(kegiatan_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_kehadiran_keg_status ON kehadiran_kegiatan(status_kehadiran)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_kehadiran_keg_sisa ON kehadiran_kegiatan(sisa)');

        // Indexes untuk jadwal_rotasi
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_jadwal_rotasi_jenis ON jadwal_rotasi(jenis_rotasi_kode)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_jadwal_rotasi_tanggal ON jadwal_rotasi(tanggal_rotasi)');

        // Indexes untuk rotasi
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_rotasi_anggota ON rotasi(anggota_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_rotasi_jadwal ON rotasi(jadwal_rotasi_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_rotasi_status ON rotasi(status)');

        // Indexes untuk anggota
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_anggota_status ON anggota(status_aktif, status_pending)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_anggota_jabatan ON anggota(jabatan)');

        // Indexes untuk pinjaman
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_pinjaman_anggota ON pinjaman(anggota_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_pinjaman_status ON pinjaman(status)');

        // Indexes untuk keuangan_anggota
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_keu_anggota_anggota ON keuangan_anggota(anggota_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_keu_anggota_jenis ON keuangan_anggota(jenis_transaksi)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_keu_anggota_status ON keuangan_anggota(status_pembayaran)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_keu_anggota_sisa ON keuangan_anggota(sisa)');

        // Indexes untuk audit_log (jika ada)
        if ($this->db->tableExists('audit_log')) {
            $this->db->query('CREATE INDEX IF NOT EXISTS idx_audit_user ON audit_log(user_id)');
            $this->db->query('CREATE INDEX IF NOT EXISTS idx_audit_entity ON audit_log(entity_type, entity_id)');
            $this->db->query('CREATE INDEX IF NOT EXISTS idx_audit_action ON audit_log(action)');
            $this->db->query('CREATE INDEX IF NOT EXISTS idx_audit_tanggal ON audit_log(created_at)');
        }

        // Indexes untuk rekening_anggota
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_rekening_anggota ON rekening_anggota(anggota_id)');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_rekening_status ON rekening_anggota(status)');

        // Indexes untuk mutasi_rekening
        if ($this->db->tableExists('mutasi_rekening')) {
            $this->db->query('CREATE INDEX IF NOT EXISTS idx_mutasi_rekening ON mutasi_rekening(rekening_id)');
            $this->db->query('CREATE INDEX IF NOT EXISTS idx_mutasi_tanggal ON mutasi_rekening(tanggal_transaksi)');
        }

        // Indexes untuk penunjuk_rotasi
        if ($this->db->tableExists('penunjuk_rotasi')) {
            $this->db->query('CREATE INDEX IF NOT EXISTS idx_penunjuk_rotasi_jenis ON penunjuk_rotasi(jenis_rotasi_kode)');
        }

        log_message('info', '[Migration] AddPerformanceIndexes: All indexes created successfully');
    }

    public function down()
    {
        // Drop indexes (MySQL/MariaDB syntax)
        $indexes = [
            'idx_transaksi_tanggal',
            'idx_transaksi_jenis',
            'idx_transaksi_dana_kas',
            'idx_transaksi_anggota',
            'idx_transaksi_status',
            'idx_transaksi_tanggal_jenis',
            'idx_kehadiran_rotasi_rotasi',
            'idx_kehadiran_rotasi_status',
            'idx_kehadiran_rotasi_sisa',
            'idx_kehadiran_keg_anggota',
            'idx_kehadiran_keg_kegiatan',
            'idx_kehadiran_keg_status',
            'idx_kehadiran_keg_sisa',
            'idx_jadwal_rotasi_jenis',
            'idx_jadwal_rotasi_tanggal',
            'idx_rotasi_anggota',
            'idx_rotasi_jadwal',
            'idx_rotasi_status',
            'idx_anggota_status',
            'idx_anggota_jabatan',
            'idx_pinjaman_anggota',
            'idx_pinjaman_status',
            'idx_keu_anggota_anggota',
            'idx_keu_anggota_jenis',
            'idx_keu_anggota_status',
            'idx_keu_anggota_sisa',
            'idx_audit_user',
            'idx_audit_entity',
            'idx_audit_action',
            'idx_audit_tanggal',
            'idx_rekening_anggota',
            'idx_rekening_status',
            'idx_mutasi_rekening',
            'idx_mutasi_tanggal',
            'idx_penunjuk_rotasi_jenis',
        ];

        foreach ($indexes as $index) {
            try {
                $this->db->query("DROP INDEX {$index} ON {$this->db->getPrefix()}transaksi_keuangan");
            } catch (\Throwable $e) {
                // Ignore errors if index doesn't exist
            }
        }

        log_message('info', '[Migration] AddPerformanceIndexes: All indexes dropped');
    }
}
