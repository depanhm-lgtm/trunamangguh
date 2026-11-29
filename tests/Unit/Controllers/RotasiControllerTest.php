<?php

namespace Tests\Unit\Controllers;

use PHPUnit\Framework\TestCase;
use App\Controllers\Admin\RotasiController;

class RotasiControllerTest extends TestCase
{
    public function testControllerClassExists()
    {
        $this->assertTrue(class_exists(RotasiController::class));
    }

    public function testControllerHasTampilMethod()
    {
        $this->assertTrue(method_exists(RotasiController::class, 'tampil'));
    }

    public function testControllerHasBuatJadwalMethod()
    {
        $this->assertTrue(method_exists(RotasiController::class, 'buatJadwal'));
    }

    public function testControllerHasAmbilJadwalMethod()
    {
        $this->assertTrue(method_exists(RotasiController::class, 'ambilJadwal'));
    }

    public function testControllerHasSimpanAbsenMethod()
    {
        $this->assertTrue(method_exists(RotasiController::class, 'simpanAbsen'));
    }

    public function testControllerHasTandaiKehadiranMethod()
    {
        $this->assertTrue(method_exists(RotasiController::class, 'tandaiKehadiran'));
    }

    public function testControllerHasRiwayatBulananMethod()
    {
        $this->assertTrue(method_exists(RotasiController::class, 'riwayatBulanan'));
    }
}
