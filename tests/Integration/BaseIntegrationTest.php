<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use CodeIgniter\Database\BaseConnection;

/**
 * Base Integration Test dengan koneksi MySQL test database via CI4.
 */
abstract class BaseIntegrationTest extends TestCase
{
    protected BaseConnection $db;

    protected function setUp(): void
    {
        parent::setUp();
        $this->db = \Config\Database::connect();
        $this->truncateTables();
        $this->seedBaseData();
    }

    protected function tearDown(): void
    {
        $this->truncateTables();
        $this->db->close();
        parent::tearDown();
    }

    protected function truncateTables(): void
    {
        $tables = [
            'anggota', 'kegiatan', 'kehadiran_kegiatan',
            'jadwal_rotasi', 'rotasi', 'penunjuk_rotasi',
            'item_rotasi', 'catatan_pesuan',
            'catatan_kehadiran_mekemit', 'catatan_kehadiran_nunas',
            'catatan_kehadiran_malang', 'catatan_kehadiran_pesuan_ambu',
            'catatan_kehadiran_kegiatan',
            'transaksi_keuangan', 'riwayat_transaksi_anggota',
            'pinjaman', 'pembayaran', 'nota',
            'pengaturan_sistem', 'pengaturan_rotasi',
            'master_jenis_kegiatan', 'master_kategori_keuangan',
            'master_sumber_dana', 'siklus_nunas', 'riwayat_denda_nunas',
            'pengguna_sistem', 'riwayat_sayye', 'kehadiran_rotasi', 'keuangan_anggota',
        ];

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($tables as $table) {
            try {
                $this->db->query("TRUNCATE TABLE {$table}");
            } catch (\Throwable $e) {
                // Table mungkin tidak ada, abaikan
            }
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }

    protected function seedBaseData(): void
    {
        $anggotaData = [
            [
                'id' => 1, 'kode_anggota' => 'TM001', 'nomor_absen' => 1,
                'nama_lengkap' => 'Anggota Satu', 'jabatan' => 'Anggota',
                'status_aktif' => 1, 'status_pending' => 0,
                'tanggal_gabung' => '2023-01-01', 'saldo_kredit' => 0,
                'balance_credit' => 0, 'saldo_total' => 0,
            ],
            [
                'id' => 2, 'kode_anggota' => 'TM002', 'nomor_absen' => 2,
                'nama_lengkap' => 'Anggota Dua', 'jabatan' => 'Anggota',
                'status_aktif' => 1, 'status_pending' => 0,
                'tanggal_gabung' => '2023-01-01', 'saldo_kredit' => 0,
                'balance_credit' => 0, 'saldo_total' => 0,
            ],
            [
                'id' => 3, 'kode_anggota' => 'TM003', 'nomor_absen' => 3,
                'nama_lengkap' => 'Anggota Tiga', 'jabatan' => 'Anggota',
                'status_aktif' => 1, 'status_pending' => 0,
                'tanggal_gabung' => '2023-01-01', 'saldo_kredit' => 0,
                'balance_credit' => 0, 'saldo_total' => 0,
            ],
            [
                'id' => 4, 'kode_anggota' => 'TM004', 'nomor_absen' => 4,
                'nama_lengkap' => 'Kelian Satu', 'jabatan' => 'Kelian',
                'status_aktif' => 1, 'status_pending' => 0,
                'tanggal_gabung' => '2023-01-01', 'saldo_kredit' => 0,
                'balance_credit' => 0, 'saldo_total' => 0,
            ],
        ];

        $builder = $this->db->table('anggota');
        foreach ($anggotaData as $row) {
            $builder->insert($row);
        }

        // Seed pengaturan_sistem untuk rotasi
        $pengaturan = [
            ['kunci' => 'kuota_mekemit', 'nilai' => '1'],
            ['kunci' => 'denda_mekemit', 'nilai' => '5000'],
            ['kunci' => 'kuota_nunas', 'nilai' => '1'],
            ['kunci' => 'denda_nunas', 'nilai' => '5000'],
            ['kunci' => 'kuota_malang', 'nilai' => '1'],
            ['kunci' => 'denda_malang', 'nilai' => '5000'],
            ['kunci' => 'kuota_pesuan', 'nilai' => '1'],
            ['kunci' => 'denda_pesuan', 'nilai' => '5000'],
            ['kunci' => 'eskalasi_denda', 'nilai' => '1'],
        ];
        $builderP = $this->db->table('pengaturan_sistem');
        foreach ($pengaturan as $p) {
            $builderP->insert($p);
        }

        // Seed master tables for foreign keys
        $this->db->table('pengguna_sistem')->insert(['id' => 1, 'nama_pengguna' => 'admin', 'kata_sandi' => password_hash('admin123', PASSWORD_DEFAULT), 'peran' => 'superadmin', 'aktif' => 1]);
        $this->db->table('master_jenis_kegiatan')->insert(['id' => 1, 'nama' => 'Rapat', 'keterangan' => 'Rapat rutin', 'denda_default' => 5000, 'status' => 'aktif']);
        $this->db->table('master_kategori_keuangan')->insert(['id' => 1, 'nama' => 'Test Kat', 'jenis' => 'pemasukan', 'status' => 'aktif']);
        $this->db->table('master_sumber_dana')->insert(['id' => 1, 'nama' => 'Kas', 'nomor_rekening' => '123', 'saldo_awal' => 0, 'status' => 'aktif']);
    }

    protected function createKegiatan(array $override = []): int
    {
        $data = array_merge([
            'kode_kegiatan' => 'KG' . time(),
            'nama_kegiatan' => 'Kegiatan Test',
            'tanggal_kegiatan' => date('Y-m-d'),
            'jenis_kegiatan' => 'Rapat',
            'status' => 'Selesai',
            'denda_standar' => 5000,
        ], $override);
        $this->db->table('kegiatan')->insert($data);
        return (int) $this->db->insertID();
    }

    protected function createJadwalRotasi(array $override = []): int
    {
        $data = array_merge([
            'kode_rotasi' => 'JR' . time(),
            'jenis_rotasi_kode' => 'mekemit',
            'tanggal_rotasi' => date('Y-m-d'),
            'sesi_ke' => 1,
            'status' => 'Aktif',
            'denda_dasar' => 5000,
            'auto_pengganti' => 0,
            'maks_pengganti' => 0,
        ], $override);
        $this->db->table('jadwal_rotasi')->insert($data);
        return (int) $this->db->insertID();
    }

    protected function createRotasi(array $override = []): int
    {
        $jadwalId = $override['jadwal_rotasi_id'] ?? $this->createJadwalRotasi();
        $data = array_merge([
            'kode_penugasan' => 'RP' . time(),
            'jadwal_rotasi_id' => $jadwalId,
            'anggota_id' => 1,
            'nomor_absen_saatiitu' => 1,
            'status' => 'Menunggu',
            'denda_diperoleh' => 0,
        ], $override);
        $this->db->table('rotasi')->insert($data);
        return (int) $this->db->insertID();
    }

    protected function createTransaksiKeuangan(array $override = []): int
    {
        $data = array_merge([
            'kode_transaksi' => 'TRX' . time(),
            'kode_struk' => 'STR' . time(),
            'jenis' => 'pemasukan',
            'kategori_id' => 1,
            'sumber_dana_id' => 1,
            'anggota_id' => 1,
            'jumlah' => 100000,
            'keterangan' => 'Test transaksi',
            'tanggal_transaksi' => date('Y-m-d'),
            'status' => 'sukses',
            'metode_pembayaran' => 'tunai',
            'dibuat_oleh' => 1,
        ], $override);
        $this->db->table('transaksi_keuangan')->insert($data);
        return (int) $this->db->insertID();
    }
}
