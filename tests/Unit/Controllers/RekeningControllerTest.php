<?php

namespace Tests\Unit\Controllers;

use PHPUnit\Framework\TestCase;
use App\Controllers\Admin\RekeningController;

class RekeningControllerTest extends TestCase
{
    public function testControllerClassExists()
    {
        $this->assertTrue(class_exists(RekeningController::class));
    }

    public function testControllerHasIndexMethod()
    {
        $this->assertTrue(method_exists(RekeningController::class, 'index'));
    }

    public function testControllerHasBukaMethod()
    {
        $this->assertTrue(method_exists(RekeningController::class, 'buka'));
    }

    public function testControllerHasSetorMethod()
    {
        $this->assertTrue(method_exists(RekeningController::class, 'setor'));
    }

    public function testControllerHasTarikMethod()
    {
        $this->assertTrue(method_exists(RekeningController::class, 'tarik'));
    }

    public function testControllerHasDetailMethod()
    {
        $this->assertTrue(method_exists(RekeningController::class, 'detail'));
    }

    public function testControllerHasApiInfoMethod()
    {
        $this->assertTrue(method_exists(RekeningController::class, 'apiInfo'));
    }
}
