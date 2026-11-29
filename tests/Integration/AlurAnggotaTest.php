<?php

namespace Tests\Integration;

use App\Models\Master\AnggotaModel;

/**
 * Integration Test: Alur Anggota CRUD
 */
class AlurAnggotaTest extends BaseIntegrationTest
{
    public function testCreateAnggota()
    {
        $model = new AnggotaModel();
        $id = $model->insert([
            'nama_lengkap' => 'Test Anggota',
            'nomor_telepon' => '081234567890',
            'jabatan' => 'Anggota',
            'status_aktif' => 1,
            'status_pending' => 0,
            'tanggal_gabung' => '2024-01-01',
        ]);

        $this->assertNotEmpty($id);

        $anggota = $model->find($id);
        $this->assertEquals('Test Anggota', $anggota['nama_lengkap']);
        $this->assertNotEmpty($anggota['kode_anggota']);
        $this->assertNotEmpty($anggota['pin_unik']);
    }

    public function testReadAnggota()
    {
        $model = new AnggotaModel();
        $anggota = $model->find(1);

        $this->assertNotEmpty($anggota);
        $this->assertEquals('Anggota Satu', $anggota['nama_lengkap']);
    }

    public function testUpdateAnggota()
    {
        $model = new AnggotaModel();
        $model->update(1, ['nama_lengkap' => 'Updated Name']);

        $anggota = $model->find(1);
        $this->assertEquals('Updated Name', $anggota['nama_lengkap']);
    }

    public function testDeleteAnggotaSoftDelete()
    {
        $model = new AnggotaModel();
        $model->delete(1);

        $this->assertNull($model->find(1));
        $this->assertNotEmpty($model->withDeleted()->find(1));
    }

    public function testGetAnggotaUntukRotasiExcludesKelian()
    {
        $model = new AnggotaModel();
        $list = $model->getAnggotaUntukRotasi();

        $this->assertCount(3, $list); // 3 anggota (id 1,2,3), Kelian (id 4) excluded
        foreach ($list as $a) {
            $this->assertNotEquals('Kelian', $a['jabatan']);
        }
    }

    public function testGetKelian()
    {
        $model = new AnggotaModel();
        $list = $model->getKelian();

        $this->assertCount(1, $list);
        $this->assertEquals('Kelian Satu', $list[0]['nama_lengkap']);
    }
}
