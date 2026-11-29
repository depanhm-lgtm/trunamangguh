<?php

namespace Tests\Unit\Controllers;

use PHPUnit\Framework\TestCase;
use App\Controllers\Admin\KehadiranController;

class KehadiranControllerTest extends TestCase
{
    public function testControllerClassExists()
    {
        $this->assertTrue(class_exists(KehadiranController::class));
    }

    public function testControllerHasDaftarMethod()
    {
        $this->assertTrue(method_exists(KehadiranController::class, 'daftar'));
    }

    public function testControllerHasSimpanKegiatanMethod()
    {
        $this->assertTrue(method_exists(KehadiranController::class, 'simpanKegiatan'));
    }

    public function testControllerHasPerbaruiStatusMethod()
    {
        $this->assertTrue(method_exists(KehadiranController::class, 'perbaruiStatus'));
    }

    public function testControllerHasDendaKehadiranMethod()
    {
        $this->assertTrue(method_exists(KehadiranController::class, 'dendaKehadiran'));
    }
}
