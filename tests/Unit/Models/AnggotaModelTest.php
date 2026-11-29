<?php

namespace Tests\Unit\Models;

use PHPUnit\Framework\TestCase;
use App\Models\Master\AnggotaModel;

class AnggotaModelTest extends TestCase
{
    public function testClassExists()
    {
        $this->assertTrue(class_exists(AnggotaModel::class));
    }

    public function testExtendsCodeIgniterModel()
    {
        $ref = new \ReflectionClass(AnggotaModel::class);
        $this->assertTrue($ref->isSubclassOf(\CodeIgniter\Model::class));
    }

    public function testTablePropertyExists()
    {
        $ref = new \ReflectionClass(AnggotaModel::class);
        $this->assertTrue($ref->hasProperty('table'));
    }

    public function testPrimaryKeyPropertyExists()
    {
        $ref = new \ReflectionClass(AnggotaModel::class);
        $this->assertTrue($ref->hasProperty('primaryKey'));
    }
}
