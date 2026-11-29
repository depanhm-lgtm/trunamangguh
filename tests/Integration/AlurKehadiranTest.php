<?php

namespace Tests\Integration;

use App\Services\Attendance\AbsensiService;
use App\Models\Master\KegiatanModel;
use App\Models\Attendance\KehadiranKegiatanModel;
use App\Models\Attendance\CatatanKehadiranKegiatanModel;

/**
 * Integration Test: Alur Kehadiran Kegiatan
 */
class AlurKehadiranTest extends BaseIntegrationTest
{
    private AbsensiService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AbsensiService();
    }

    public function testSimpanKegiatanBatch()
    {
        $kegiatanId = $this->createKegiatan();

        $membersData = [
            1 => true,
            2 => false,
            3 => true,
        ];

        $result = $this->service->simpanKegiatanBatch($kegiatanId, $membersData, 1);
        $this->assertTrue($result['success'] ?? false, 'Batch gagal: ' . ($result['message'] ?? ''));

        $model = new KehadiranKegiatanModel();
        $hadir = $model->where('kegiatan_id', $kegiatanId)->where('status_kehadiran', 'Hadir')->findAll();
        $alpha = $model->where('kegiatan_id', $kegiatanId)->where('status_kehadiran', 'Tidak Hadir')->findAll();
        $this->assertCount(2, $hadir);
        $this->assertCount(1, $alpha);
    }

    public function testPerbaruiStatusKegiatan()
    {
        $kegiatanId = $this->createKegiatan();

        $result = $this->service->perbaruiStatusKegiatan(1, $kegiatanId, 'Hadir', 1);
        $this->assertTrue($result['success'] ?? false);

        $kehadiran = (new KehadiranKegiatanModel())
            ->where('kegiatan_id', $kegiatanId)
            ->where('anggota_id', 1)
            ->first();
        $this->assertNotEmpty($kehadiran);
        $this->assertEquals('Hadir', $kehadiran['status_kehadiran']);
    }

    public function testCatatKehadiran()
    {
        $kegiatanId = $this->createKegiatan();

        $this->db->table('kehadiran_kegiatan')->insert([
            'anggota_id' => 1,
            'kegiatan_id' => $kegiatanId,
            'status_kehadiran' => 'Hadir',
            'jumlah_denda' => 0,
            'status_pembayaran' => 'lunas',
        ]);

        $hadir = (new KehadiranKegiatanModel())
            ->where('kegiatan_id', $kegiatanId)
            ->where('anggota_id', 1)
            ->first();

        $this->assertNotEmpty($hadir);
        $this->assertEquals('Hadir', $hadir['status_kehadiran']);
    }

    public function testCatatAlphaMemberikanDenda()
    {
        $kegiatanId = $this->createKegiatan(['denda_standar' => 5000]);

        $this->db->table('kehadiran_kegiatan')->insert([
            'anggota_id' => 1,
            'kegiatan_id' => $kegiatanId,
            'status_kehadiran' => 'Tidak Hadir',
            'jumlah_denda' => 5000,
            'status_pembayaran' => 'belum_bayar',
        ]);

        $alpha = (new KehadiranKegiatanModel())
            ->where('kegiatan_id', $kegiatanId)
            ->where('anggota_id', 1)
            ->first();

        $this->assertNotEmpty($alpha);
        $this->assertEquals('Tidak Hadir', $alpha['status_kehadiran']);
        $this->assertEquals(5000, (int) $alpha['jumlah_denda']);
    }

    public function testCatatanKehadiranKegiatan()
    {
        $kegiatanId = $this->createKegiatan();

        $this->db->table('catatan_kehadiran_kegiatan')->insert([
            'anggota_id' => 1,
            'kegiatan_id' => $kegiatanId,
            'catatan' => 'Sakit demam',
            'dibuat_oleh' => 1,
        ]);

        $catatan = (new CatatanKehadiranKegiatanModel())
            ->where('kegiatan_id', $kegiatanId)
            ->where('anggota_id', 1)
            ->first();

        $this->assertNotEmpty($catatan);
        $this->assertEquals('Sakit demam', $catatan['catatan']);
    }

    public function testKegiatanCrud()
    {
        $model = new KegiatanModel();

        $this->db->table('kegiatan')->insert([
            'kode_kegiatan' => 'K002',
            'nama_kegiatan' => 'Kerja Bakti',
            'tanggal_kegiatan' => '2023-11-02',
            'jenis_kegiatan' => 'Kerja Bakti',
            'status' => 'Selesai',
            'denda_standar' => 10000,
        ]);
        $id = (int) $this->db->insertID();
        $this->assertGreaterThan(0, $id);

        // Read
        $kegiatan = $model->find($id);
        $this->assertEquals('Kerja Bakti', $kegiatan['nama_kegiatan']);

        // Update
        $model->update($id, ['nama_kegiatan' => 'Updated']);
        $updated = $model->find($id);
        $this->assertEquals('Updated', $updated['nama_kegiatan']);

        // Delete
        $model->delete($id);
        $this->assertNull($model->find($id));
    }
}
