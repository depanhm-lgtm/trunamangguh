<?php

namespace Tests\Unit\Services;

use PHPUnit\Framework\TestCase;
use App\Services\Finance\KeuanganService;

class KeuanganServiceTest extends TestCase
{
    public function testClassExists()
    {
        $this->assertTrue(class_exists(KeuanganService::class));
    }

    public function testGetSaldoKasTerakhirMethodExists()
    {
        $this->assertTrue(method_exists(KeuanganService::class, 'getSaldoKasTerakhir'));
    }

    public function testCatatPemasukanMethodExists()
    {
        $this->assertTrue(method_exists(KeuanganService::class, 'catatPemasukan'));
    }

    public function testCatatPengeluaranMethodExists()
    {
        $this->assertTrue(method_exists(KeuanganService::class, 'catatPengeluaran'));
    }

    public function testCatatPinjamanMethodExists()
    {
        $this->assertTrue(method_exists(KeuanganService::class, 'catatPinjaman'));
    }

    public function testCatatCicilanMethodExists()
    {
        $this->assertTrue(method_exists(KeuanganService::class, 'catatCicilan'));
    }
}
