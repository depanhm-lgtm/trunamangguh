<?php

namespace Tests\Unit\Services;

use PHPUnit\Framework\TestCase;
use App\Services\Rotation\RotasiService;
use ReflectionMethod;

/**
 * Unit Tests for RotasiService
 * Tests the core algorithms and logic without database dependencies
 */
class RotasiServiceTest extends TestCase
{
    public function testClassExists()
    {
        $this->assertTrue(class_exists(RotasiService::class));
    }

    public function testBuatJadwalMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'buatJadwal'));
    }

    public function testAmbilJadwalRotasiMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'ambilJadwalRotasi'));
    }

    public function testSimpanAbsenRotasiMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'simpanAbsenRotasi'));
    }

    public function testTandaiKehadiranRotasiMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'tandaiKehadiranRotasi'));
    }

    public function testRiwayatBulananRotasiMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'riwayatBulananRotasi'));
    }

    // ============================================
    // POINTER-RELATED METHOD TESTS
    // ============================================

    public function testPerbaruiPenunjukBerdasarkanKehadiranMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'perbaruiPenunjukBerdasarkanKehadiran'));
    }

    public function testResetPointerIfNeededMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'resetPointerIfNeeded'));
    }

    public function testResyncAllPointersMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'resyncAllPointers'));
    }

    public function testCalculateNextInLineMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'calculateNextInLine'));
    }

    public function testGetEligibleMembersForRotationMethodExists()
    {
        $this->assertTrue(method_exists(RotasiService::class, 'getEligibleMembersForRotation'));
    }

    // ============================================
    // ALGORITHM LOGIC TESTS (Pure Unit Tests)
    // These tests verify the core algorithm without database dependencies
    // by using ReflectionMethod to invoke private methods
    // ============================================

    /**
     * Helper: Invoke a private method using reflection
     */
    private function invokePrivateMethod(object $object, string $methodName, array $parameters = [])
    {
        $reflection = new ReflectionMethod($object, $methodName);
        $reflection->setAccessible(true);
        return $reflection->invokeArgs($object, $parameters);
    }

    /**
     * Test: Calculate Next In Line Algorithm
     * Tests the core FIFO logic without database
     */
    public function testCalculateNextInLineAlgorithm()
    {
        // Create a mock RotasiService that skips database calls
        $service = new class extends RotasiService {
            public function __construct() {
                // Skip parent constructor to avoid database connection
            }
            public function publicCalculateNextInLine(array $eligible, int $currentAbsen, int $modeGrup, int $currentGroupIndex): ?array
            {
                return $this->calculateNextInLine($eligible, $currentAbsen, $modeGrup, $currentGroupIndex);
            }
        };

        // Test case 1: Normal FIFO progression
        $eligible = [
            ['id' => 1, 'nomor_absen' => 1],
            ['id' => 2, 'nomor_absen' => 2],
            ['id' => 3, 'nomor_absen' => 3],
        ];

        // After member 1, next should be member 2
        $next = $service->publicCalculateNextInLine($eligible, 1, 0, 0);
        $this->assertNotNull($next);
        $this->assertEquals(2, $next['id']);
        $this->assertEquals(2, $next['nomor_absen']);

        // Test case 2: Wrap around from last to first
        $next = $service->publicCalculateNextInLine($eligible, 3, 0, 0);
        $this->assertNotNull($next);
        $this->assertEquals(1, $next['id']);
        $this->assertEquals(1, $next['nomor_absen']);

        // Test case 3: Empty eligible list
        $next = $service->publicCalculateNextInLine([], 1, 0, 0);
        $this->assertNull($next);

        // Test case 4: Pointer not found (use first member)
        $next = $service->publicCalculateNextInLine($eligible, 0, 0, 0);
        $this->assertNotNull($next);
        $this->assertEquals(1, $next['id']);
    }

    /**
     * Test: FIFO Integrity with Multiple Members
     * Verifies no member is skipped in the rotation
     */
    public function testFIFOIntegrity()
    {
        $service = new class extends RotasiService {
            public function __construct() {
                // Skip parent constructor to avoid database connection
            }
            public function publicCalculateNextInLine(array $eligible, int $currentAbsen, int $modeGrup, int $currentGroupIndex): ?array
            {
                return $this->calculateNextInLine($eligible, $currentAbsen, $modeGrup, $currentGroupIndex);
            }
        };

        // 10 members in rotation
        $eligible = [];
        for ($i = 1; $i <= 10; $i++) {
            $eligible[] = ['id' => $i, 'nomor_absen' => $i];
        }

        // Simulate a full cycle
        $visited = [];
        $currentAbsen = 0;

        for ($round = 0; $round < 10; $round++) {
            $next = $service->publicCalculateNextInLine($eligible, $currentAbsen, 0, 0);
            $this->assertNotNull($next, "Round $round: Should find next member");

            $id = $next['id'];
            $this->assertNotContains($id, $visited, "Round $round: Member $id should not be visited yet");
            $visited[] = $id;
            $currentAbsen = $next['nomor_absen'];
        }

        // After full cycle, all members should be visited once
        $this->assertCount(10, $visited);
        sort($visited);
        $this->assertEquals(range(1, 10), $visited);
    }

    /**
     * Test: Find Next Active Member (Handles Non-Active Members)
     */
    public function testFindNextActiveMember()
    {
        $service = new class extends RotasiService {
            public function __construct() {
                // Skip parent constructor to avoid database connection
            }
            public function setAnggotaModel($model) {
                $this->anggotaModel = $model;
            }
            public function publicFindNextActiveMember(array $eligible, int $afterAbsen): ?array
            {
                return $this->findNextActiveMember($eligible, $afterAbsen);
            }
        };

        $mockModel = $this->createMock(\App\Models\Master\AnggotaModel::class);
        $mockModel->method('find')->willReturn(['id' => 1, 'status_aktif' => 1]);
        $service->setAnggotaModel($mockModel);

        // Eligible includes some that might be filtered out
        $eligible = [
            ['id' => 1, 'nomor_absen' => 1],
            ['id' => 2, 'nomor_absen' => 2],
            ['id' => 3, 'nomor_absen' => 3],
        ];

        // After absen 2, should return absen 3
        $next = $service->publicFindNextActiveMember($eligible, 2);
        $this->assertNotNull($next);
        $this->assertEquals(3, $next['id']);

        // After absen 3, should wrap to absen 1
        $next = $service->publicFindNextActiveMember($eligible, 3);
        $this->assertNotNull($next);
        $this->assertEquals(1, $next['id']);
    }

    /**
     * Test: Edge Case - Single Member
     */
    public function testSingleMemberRotation()
    {
        $service = new class extends RotasiService {
            public function __construct() {
                // Skip parent constructor to avoid database connection
            }
            public function publicCalculateNextInLine(array $eligible, int $currentAbsen, int $modeGrup, int $currentGroupIndex): ?array
            {
                return $this->calculateNextInLine($eligible, $currentAbsen, $modeGrup, $currentGroupIndex);
            }
        };

        $eligible = [['id' => 1, 'nomor_absen' => 1]];

        // Single member should always return themselves
        $next = $service->publicCalculateNextInLine($eligible, 1, 0, 0);
        $this->assertNotNull($next);
        $this->assertEquals(1, $next['id']);
    }

    /**
     * Test: Algorithm Handles Gap in Nomor Absen
     * Tests that the algorithm works when there are gaps in nomor_absen
     */
    public function testAlgorithmHandlesGapInNomorAbsen()
    {
        $service = new class extends RotasiService {
            public function __construct() {
                // Skip parent constructor to avoid database connection
            }
            public function publicCalculateNextInLine(array $eligible, int $currentAbsen, int $modeGrup, int $currentGroupIndex): ?array
            {
                return $this->calculateNextInLine($eligible, $currentAbsen, $modeGrup, $currentGroupIndex);
            }
        };

        // Members with gaps: 1, 3, 5, 7, 9
        $eligible = [
            ['id' => 1, 'nomor_absen' => 1],
            ['id' => 3, 'nomor_absen' => 3],
            ['id' => 5, 'nomor_absen' => 5],
            ['id' => 7, 'nomor_absen' => 7],
            ['id' => 9, 'nomor_absen' => 9],
        ];

        // After 5, should go to 7
        $next = $service->publicCalculateNextInLine($eligible, 5, 0, 0);
        $this->assertNotNull($next);
        $this->assertEquals(7, $next['id']);

        // After 9, should wrap to 1
        $next = $service->publicCalculateNextInLine($eligible, 9, 0, 0);
        $this->assertNotNull($next);
        $this->assertEquals(1, $next['id']);

        // After 0 (start), should go to 1
        $next = $service->publicCalculateNextInLine($eligible, 0, 0, 0);
        $this->assertNotNull($next);
        $this->assertEquals(1, $next['id']);
    }
}
