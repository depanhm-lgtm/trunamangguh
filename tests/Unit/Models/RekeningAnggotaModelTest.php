<?php

namespace Tests\Unit\Models;

use PHPUnit\Framework\TestCase;
use App\Models\Finance\RekeningAnggotaModel;

class RekeningAnggotaModelTest extends TestCase
{
    public function testClassExists()
    {
        $this->assertTrue(class_exists(RekeningAnggotaModel::class));
    }

    public function testExtendsCodeIgniterModel()
    {
        $ref = new \ReflectionClass(RekeningAnggotaModel::class);
        $this->assertTrue($ref->isSubclassOf(\CodeIgniter\Model::class));
    }

    public function testHasGenerateNomorRekeningMethod()
    {
        $this->assertTrue(method_exists(RekeningAnggotaModel::class, 'generateNomorRekening'));
    }

    public function testTablePropertyExists()
    {
        $ref = new \ReflectionClass(RekeningAnggotaModel::class);
        $this->assertTrue($ref->hasProperty('table'));
    }
}
