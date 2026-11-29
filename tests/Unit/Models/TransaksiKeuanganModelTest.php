<?php

namespace Tests\Unit\Models;

use PHPUnit\Framework\TestCase;
use App\Models\Finance\TransaksiKeuanganModel;

class TransaksiKeuanganModelTest extends TestCase
{
    protected TransaksiKeuanganModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new TransaksiKeuanganModel();
    }

    public function testModelInstantiated()
    {
        $this->assertInstanceOf(TransaksiKeuanganModel::class, $this->model);
    }

    public function testTableName()
    {
        $this->assertEquals('transaksi_keuangan', $this->model->getTable());
    }

    public function testAllowedFields()
    {
        $reflector = new \ReflectionClass($this->model);
        $property = $reflector->getProperty('allowedFields');
        $property->setAccessible(true);
        $fields = $property->getValue($this->model);
        
        $this->assertContains('jenis_transaksi', $fields);
        $this->assertContains('jumlah_pemasukan', $fields);
        $this->assertContains('jumlah_pengeluaran', $fields);
        $this->assertContains('tanggal_transaksi', $fields);
    }
}
