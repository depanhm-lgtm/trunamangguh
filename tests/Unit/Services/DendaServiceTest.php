<?php

namespace Tests\Unit\Services;

use PHPUnit\Framework\TestCase;
use App\Services\Attendance\DendaService;

class DendaServiceTest extends TestCase
{
    public function testClassExists()
    {
        $this->assertTrue(class_exists(DendaService::class));
    }

    public function testBayarDendaMethodExists()
    {
        $this->assertTrue(method_exists(DendaService::class, 'bayarDenda'));
    }

    public function testDapatkanDendaBelumBayarMethodExists()
    {
        $this->assertTrue(method_exists(DendaService::class, 'dapatkanDendaBelumBayar'));
    }

    public function testRingkasanDendaKeseluruhanMethodExists()
    {
        $this->assertTrue(method_exists(DendaService::class, 'ringkasanDendaKeseluruhan'));
    }

    public function testRingkasanDendaKehadiranMethodExists()
    {
        $this->assertTrue(method_exists(DendaService::class, 'ringkasanDendaKehadiran'));
    }

    public function testRingkasanDendaRotasiMethodExists()
    {
        $this->assertTrue(method_exists(DendaService::class, 'ringkasanDendaRotasi'));
    }
}
