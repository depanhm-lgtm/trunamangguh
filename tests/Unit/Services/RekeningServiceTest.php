<?php

namespace Tests\Unit\Services;

use PHPUnit\Framework\TestCase;
use App\Services\Finance\RekeningService;

class RekeningServiceTest extends TestCase
{
    public function testClassExists()
    {
        $this->assertTrue(class_exists(RekeningService::class));
    }

    public function testBukaRekeningMethodExists()
    {
        $this->assertTrue(method_exists(RekeningService::class, 'bukaRekening'));
    }

    public function testSetorMethodExists()
    {
        $this->assertTrue(method_exists(RekeningService::class, 'setor'));
    }

    public function testTarikMethodExists()
    {
        $this->assertTrue(method_exists(RekeningService::class, 'tarik'));
    }

    public function testBayarDendaMethodExists()
    {
        $this->assertTrue(method_exists(RekeningService::class, 'bayarDenda'));
    }

    public function testTutupRekeningMethodExists()
    {
        $this->assertTrue(method_exists(RekeningService::class, 'tutupRekening'));
    }

    public function testRingkasanRekeningMethodExists()
    {
        $this->assertTrue(method_exists(RekeningService::class, 'ringkasanRekening'));
    }
}
