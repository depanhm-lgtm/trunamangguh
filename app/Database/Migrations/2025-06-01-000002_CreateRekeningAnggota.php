<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Sistem Rekening Anggota - Keuangan Profesional
 * 
 * Setiap anggota memiliki rekening untuk pencatatan keuangan.
 * Data lama tetap ada (backward compatible).
 */
class CreateRekeningAnggota extends Migration
{
    public function up()
    {
        // 1. Tabel rekening anggota
        if (!$this->db->tableExists('rekening_anggota')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'anggota_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'nomor_rekening' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'unique'     => true,
                ],
                'saldo' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '15,2',
                    'default'    => 0,
                ],
                'jenis_rekening' => [
                    'type'       => 'ENUM',
                    'constraint' => ['tabungan', 'pinjaman', 'denda'],
                    'default'    => 'tabungan',
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['aktif', 'nonaktif', 'ditutup'],
                    'default'    => 'aktif',
                ],
                'tanggal_buka' => [
                    'type' => 'DATE',
                ],
                'keterangan' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('anggota_id');
            $this->forge->addKey('nomor_rekening');
            $this->forge->createTable('rekening_anggota');
        }

        // 2. Tabel mutasi rekening (history transaksi per rekening)
        if (!$this->db->tableExists('mutasi_rekening')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'rekening_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'anggota_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'tanggal_transaksi' => [
                    'type' => 'DATE',
                ],
                'jenis_transaksi' => [
                    'type'       => 'ENUM',
                    'constraint' => ['pemasukan', 'pengeluaran', 'pinjaman', 'cicilan', 'denda_bayar', 'bunga'],
                ],
                'jumlah' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '15,2',
                    'default'    => 0,
                ],
                'saldo_sebelum' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '15,2',
                    'default'    => 0,
                ],
                'saldo_sesudah' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '15,2',
                    'default'    => 0,
                ],
                'keterangan' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'referensi_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'comment'    => 'ID transaksi_keuangan atau kehadiran',
                ],
                'referensi_tipe' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'dibuat_oleh' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('rekening_id');
            $this->forge->addKey('anggota_id');
            $this->forge->addKey('tanggal_transaksi');
            $this->forge->createTable('mutasi_rekening');
        }

        // 3. Tabel jenis transaksi keuangan (master)
        if (!$this->db->tableExists('jenis_transaksi_keuangan')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'kode' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'unique'     => true,
                ],
                'nama' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'tipe' => [
                    'type'       => 'ENUM',
                    'constraint' => ['pemasukan', 'pengeluaran'],
                ],
                'kategori' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['aktif', 'nonaktif'],
                    'default'    => 'aktif',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('jenis_transaksi_keuangan');

            // 4. Seed default jenis transaksi
            $this->db->query("
                INSERT INTO jenis_transaksi_keuangan (kode, nama, tipe, kategori, status, created_at) VALUES
                ('SUMBANGAN', 'Sumbangan', 'pemasukan', 'kas', 'aktif', NOW()),
                ('IURAN', 'Iuran Anggota', 'pemasukan', 'kas', 'aktif', NOW()),
                ('PINJAMAN_MASUK', 'Pencairan Pinjaman', 'pemasukan', 'pinjaman', 'aktif', NOW()),
                ('CICILAN', 'Cicilan Masuk', 'pemasukan', 'pinjaman', 'aktif', NOW()),
                ('DENDA_BAYAR', 'Pembayaran Denda', 'pemasukan', 'denda', 'aktif', NOW()),
                ('OPERASIONAL', 'Biaya Operasional', 'pengeluaran', 'operasional', 'aktif', NOW()),
                ('PEMBELIAN', 'Pembelian Barang', 'pengeluaran', 'barang', 'aktif', NOW()),
                ('PINJAMAN_KELUAR', 'Pinjaman Keluar', 'pengeluaran', 'pinjaman', 'aktif', NOW())
            ");
        }

        // 5. Tambah kolom rekening_id ke transaksi_keuangan (nullable, backward compatible)
        if (!$this->db->fieldExists('rekening_id', 'transaksi_keuangan')) {
            $this->forge->addColumn('transaksi_keuangan', [
                'rekening_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'anggota_id',
                ],
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('transaksi_keuangan', 'rekening_id');
        $this->forge->dropTable('jenis_transaksi_keuangan');
        $this->forge->dropTable('mutasi_rekening');
        $this->forge->dropTable('rekening_anggota');
    }
}
