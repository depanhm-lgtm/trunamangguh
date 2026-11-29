<?php

namespace Tests\Unit\Controllers;

use PHPUnit\Framework\TestCase;
use App\Controllers\Admin\KeuanganController;

class KeuanganControllerTest extends TestCase
{
    public function testControllerClassExists()
    {
        $this->assertTrue(class_exists(KeuanganController::class));
    }

    public function testControllerHasTampilMethod()
    {
        $this->assertTrue(method_exists(KeuanganController::class, 'tampil'));
    }

    public function testControllerHasSimpanPemasukanMethod()
    {
        $this->assertTrue(method_exists(KeuanganController::class, 'simpanPemasukan'));
    }

    public function testControllerHasSimpanPengeluaranMethod()
    {
        $this->assertTrue(method_exists(KeuanganController::class, 'simpanPengeluaran'));
    }

    public function testControllerHasLaporanMethod()
    {
        $this->assertTrue(method_exists(KeuanganController::class, 'laporan'));
    }
}
