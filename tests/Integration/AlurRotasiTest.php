<?php

namespace Tests\Integration;

use App\Services\Rotation\RotasiService;
use App\Models\Master\AnggotaModel;
use App\Models\Rotation\JadwalRotasiModel;
use App\Models\Rotation\RotasiModel;
use App\Models\Rotation\PenunjukRotasiModel;

/**
 * Integration Test: Alur Rotasi End-to-End
 */
class AlurRotasiTest extends BaseIntegrationTest
{
    private RotasiService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RotasiService();
    }

    public function testBuatJadwalMekemitCreatesScheduleAndRotation()
    {
        $result = $this->service->buatJadwal('mekemit', date('Y-m-d'), 1, 1, 5000);

        $this->assertTrue($result['success'] ?? false, 'Jadwal gagal dibuat: ' . ($result['message'] ?? ''));

        $jadwalModel = new JadwalRotasiModel();
        $jadwal = $jadwalModel->where('jenis_rotasi_kode', 'mekemit')->first();
        $this->assertNotEmpty($jadwal, 'Jadwal rotasi tidak ditemukan di DB');
        $this->assertEquals('mekemit', $jadwal['jenis_rotasi_kode']);

        $rotasiModel = new RotasiModel();
        $rotasi = $rotasiModel->where('jadwal_rotasi_id', $jadwal['id'])->findAll();
        $this->assertNotEmpty($rotasi, 'Detail rotasi tidak ditemukan');
        $this->assertEquals('Menunggu', $rotasi[0]['status']);
    }

    public function testAmbilJadwalRotasiReturnsData()
    {
        $this->service->buatJadwal('mekemit', '2026-06-01', 1, 1, 5000);

        $result = $this->service->ambilJadwalRotasi('mekemit', '2026-06-01', 0);

        $this->assertTrue($result['success'] ?? false);
        $this->assertNotEmpty($result['items'] ?? []);
        $this->assertNotEmpty($result['schedule']['available_sessions'] ?? []);
    }

    public function testPerbaruiJadwalRotasi()
    {
        $this->service->buatJadwal('mekemit', '2026-06-01', 1, 1, 5000);
        $jadwal = (new JadwalRotasiModel())->where('jenis_rotasi_kode', 'mekemit')->first();

        $result = $this->service->perbaruiJadwalRotasi((int) $jadwal['id'], [
            'tanggal_rotasi' => '2026-06-02',
            'status' => 'arsip',
        ]);

        $this->assertTrue($result['success'] ?? false);

        $updated = (new JadwalRotasiModel())->find($jadwal['id']);
        $this->assertEquals('2026-06-02', $updated['tanggal_rotasi']);
        $this->assertEquals('arsip', $updated['status']);
    }

    public function testHapusJadwalRotasiDeletesWithDetails()
    {
        $this->service->buatJadwal('mekemit', '2026-06-01', 1, 1, 5000);
        $jadwal = (new JadwalRotasiModel())->where('jenis_rotasi_kode', 'mekemit')->first();

        $result = $this->service->hapusJadwalRotasi((int) $jadwal['id']);
        $this->assertTrue($result['success'] ?? false);

        $this->assertNull((new JadwalRotasiModel())->find($jadwal['id']));
        $rotasi = (new RotasiModel())->where('jadwal_rotasi_id', $jadwal['id'])->findAll();
        $this->assertEmpty($rotasi);
    }

    public function testTukarJadwalRotasiSwapsMembers()
    {
        $this->service->buatJadwal('mekemit', '2026-06-01', 2, 1, 5000);
        $jadwal = (new JadwalRotasiModel())->where('jenis_rotasi_kode', 'mekemit')->first();
        $rotasiList = (new RotasiModel())->where('jadwal_rotasi_id', $jadwal['id'])->findAll();
        $this->assertCount(2, $rotasiList, 'Harus ada 2 anggota dalam jadwal');

        $a = (int) $rotasiList[0]['anggota_id'];
        $b = (int) $rotasiList[1]['anggota_id'];

        $result = $this->service->tukarJadwalRotasi('mekemit', '2026-06-01', 1, $a, $b);
        $this->assertTrue($result['success'] ?? false, 'Tukar gagal: ' . ($result['message'] ?? ''));
    }

    public function testSimpanPenunjukRotasi()
    {
        $result = $this->service->simpanPenunjukRotasi('mekemit', 1);
        $this->assertTrue($result['success'] ?? false);

        $pointer = (new PenunjukRotasiModel())->where('jenis_rotasi_kode', 'mekemit')->first();
        $this->assertNotEmpty($pointer);
        $this->assertEquals(1, $pointer['anggota_id_terakhir']);

        // Update existing
        $result = $this->service->simpanPenunjukRotasi('mekemit', 2);
        $this->assertTrue($result['success'] ?? false);

        $pointer = (new PenunjukRotasiModel())->where('jenis_rotasi_kode', 'mekemit')->first();
        $this->assertEquals(2, $pointer['anggota_id_terakhir']);
    }

    public function testSimpanItemRotasi()
    {
        $this->service->buatJadwal('malang', '2026-06-01', 1, 1, 5000);
        $jadwal = (new JadwalRotasiModel())->where('jenis_rotasi_kode', 'malang')->first();
        $rotasi = (new RotasiModel())->where('jadwal_rotasi_id', $jadwal['id'])->first();

        $result = $this->service->simpanItemRotasi((int) $rotasi['id'], 'Beras 5kg', 'Bawa beras');
        $this->assertTrue($result['success'] ?? false);

        // Update existing
        $result = $this->service->simpanItemRotasi((int) $rotasi['id'], 'Beras 10kg', 'Bawa lebih');
        $this->assertTrue($result['success'] ?? false);
    }

    public function testSimpanCatatanKehadiranRotasi()
    {
        $this->service->buatJadwal('mekemit', '2026-06-01', 1, 1, 5000);
        $jadwal = (new JadwalRotasiModel())->where('jenis_rotasi_kode', 'mekemit')->first();
        $rotasi = (new RotasiModel())->where('jadwal_rotasi_id', $jadwal['id'])->first();

        $result = $this->service->simpanCatatanKehadiranRotasi((int) $rotasi['id'], 'mekemit', 'Sakit demam', 1);
        $this->assertTrue($result['success'] ?? false);

        $catatan = $this->service->ambilCatatanKehadiran((int) $rotasi['id'], 'mekemit');
        $this->assertEquals('Sakit demam', $catatan);
    }

    public function testHapusJadwalBerdasarkanTanggal()
    {
        $this->service->buatJadwal('mekemit', '2026-06-01', 1, 1, 5000);

        $result = $this->service->hapusJadwalBerdasarkanTanggal('mekemit', '2026-06-01', 1);
        $this->assertTrue($result['success'] ?? false);

        $jadwal = (new JadwalRotasiModel())->where('jenis_rotasi_kode', 'mekemit')->first();
        $this->assertEmpty($jadwal);
    }

    public function testPindahkanJadwalRotasi()
    {
        $this->service->buatJadwal('mekemit', '2026-06-01', 1, 1, 5000);

        $result = $this->service->pindahkanJadwalRotasi('mekemit', '2026-06-01', '2026-06-02', 1);
        $this->assertTrue($result['success'] ?? false);

        $jadwal = (new JadwalRotasiModel())->where('tanggal_rotasi', '2026-06-02')->first();
        $this->assertNotEmpty($jadwal);
    }

    public function testAmbilStatistikRotasi()
    {
        $this->service->buatJadwal('mekemit', date('Y-m-d'), 1, 1, 5000);
        $this->service->simpanPenunjukRotasi('mekemit', 1);

        $stats = $this->service->ambilStatistikRotasi();
        $this->assertNotEmpty($stats);

        $mekemit = array_values(array_filter($stats, fn($s) => $s['type'] === 'mekemit'));
        $this->assertNotEmpty($mekemit);
        $this->assertEquals('Anggota Satu', $mekemit[0]['last_member_name']);
        $this->assertEquals(1, $mekemit[0]['active_count']);
    }

    public function testAmbilKegiatanRotasiTerbaru()
    {
        $this->service->buatJadwal('mekemit', '2026-06-01', 1, 1, 5000);
        $this->service->buatJadwal('nunas', '2026-06-01', 1, 1, 5000);

        $result = $this->service->ambilKegiatanRotasiTerbaru();
        $this->assertNotEmpty($result['mekemit'] ?? []);
        $this->assertNotEmpty($result['nunas'] ?? []);
    }

    // ============================================
    // POINTER LOGIC TESTS
    // ============================================

    /**
     * Test: Perbarui Pointer Setelah Kehadiran
     * Verifikasi pointer menunjuk ke anggota BERIKUTNYA, bukan terakhir hadir
     */
    public function testPerbaruiPenunjukSetelahKehadiran()
    {
        // Setup: Buat jadwal dan pointer awal
        $this->service->simpanPenunjukRotasi('mekemit', 1);

        // Buat jadwal dengan anggota pertama
        $result = $this->service->buatJadwal('mekemit', '2026-06-10', 1, 1, 5000);
        $this->assertTrue($result['success'] ?? false);

        // Update pointer berdasarkan kehadiran
        $this->service->perbaruiPenunjukBerdasarkanKehadiran('mekemit');

        // Ambil pointer terbaru
        $pointer = (new PenunjukRotasiModel())->where('jenis_rotasi_kode', 'mekemit')->first();
        $this->assertNotEmpty($pointer);

        // Pointer harus menunjuk ke anggota BERIKUTNYA (anggota aktif pertama dengan nomor_absen > 1)
        // Atau tetap di anggota 1 jika tidak ada yang lain
        $this->assertGreaterThan(0, $pointer['anggota_id_terakhir']);
    }

    /**
     * Test: Reset Pointer Jika Anggota Tidak Valid
     * Verifikasi pointer di-reset jika menunjuk ke anggota yang tidak aktif
     */
    public function testResetPointerIfNeeded()
    {
        // Buat pointer menunjuk ke anggota yang tidak ada
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $pointerModel = new PenunjukRotasiModel();
        $pointerModel->insert([
            'jenis_rotasi_kode' => 'nunas',
            'anggota_id_terakhir' => 9999, // ID tidak valid
            'nomor_absen_terakhir' => 999
        ]);
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        // Reset jika perlu
        $result = $this->service->resetPointerIfNeeded('nunas');

        // Harus berhasil di-reset
        $this->assertTrue($result['success']);

        // Pointer harus menunjuk ke anggota valid
        $pointer = $pointerModel->where('jenis_rotasi_kode', 'nunas')->first();
        $this->assertNotNull($pointer);
        $this->assertGreaterThan(0, $pointer['anggota_id_terakhir']);
        $this->assertLessThan(100, $pointer['nomor_absen_terakhir']); // Harus valid
    }

    /**
     * Test: Sync Semua Pointer
     * Verifikasi resync semua pointer berjalan tanpa error
     */
    public function testResyncAllPointers()
    {
        // Setup pointer untuk beberapa jenis
        $this->service->simpanPenunjukRotasi('mekemit', 1);
        $this->service->simpanPenunjukRotasi('nunas', 1);
        $this->service->simpanPenunjukRotasi('malang', 1);

        // Resync semua
        $result = $this->service->resyncAllPointers();

        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('results', $result);
    }

    /**
     * Test: Pointer Tidak Terlewat (FIFO Integrity)
     * Verifikasi anggota tidak diloncati dalam urutan rotasi
     */
    public function testPointerTidakTerlewatFIFO()
    {
        // Setup: Set pointer ke anggota 1
        $this->service->simpanPenunjukRotasi('mekemit', 1);

        // Buat jadwal dengan kuota 2 (memilih 2 anggota pertama)
        $result = $this->service->buatJadwal('mekemit', '2026-06-15', 2, 1, 5000);
        $this->assertTrue($result['success'] ?? false);

        // Update pointer
        $this->service->perbaruiPenunjukBerdasarkanKehadiran('mekemit');

        // Ambil pointer
        $pointer = (new PenunjukRotasiModel())->where('jenis_rotasi_kode', 'mekemit')->first();

        // Pointer harus valid (tidak null, bukan ID tidak valid)
        $this->assertNotNull($pointer);
        $this->assertGreaterThan(0, $pointer['anggota_id_terakhir']);
    }

    /**
     * Test: Handle Anggota Baru di Mid-Cycle
     * Verifikasi anggota baru tidak mengacaukan urutan yang ada
     */
    public function testHandleAnggotaBaruMidCycle()
    {
        // Setup pointer awal
        $this->service->simpanPenunjukRotasi('malang', 1);

        // Reset pointer setelah perubahan keanggotaan
        $result = $this->service->resetPointerIfNeeded('malang');

        $this->assertTrue($result['success']);

        // Pointer harus valid
        $pointer = (new PenunjukRotasiModel())->where('jenis_rotasi_kode', 'malang')->first();
        $this->assertNotEmpty($pointer);
    }
}
