<?php

namespace Tests\Feature;

use App\Services\Recommendation\FuzzyUrgencyEngine;
use App\Services\Recommendation\RotationHelper;
use App\Services\Recommendation\RecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * RecommendationServiceTest
 * =========================
 * Feature & unit tests untuk Path C / v11 lock contract.
 *
 * Coverage:
 *   - FuzzyUrgencyEngine: target_type 1/2, edge cases (denom=0, capaian null)
 *   - RotationHelper: determinism + uniqueness per year
 *   - RecommendationService: skip reasons, urgency mapping, placeholder substitution
 *
 * NOTE: Run on a SEPARATE test database. Use .env.testing with DB_DATABASE=epkp_test.
 */
class RecommendationServiceTest extends TestCase
{
    /** @var RecommendationService */
    protected $svc;

    protected function setUp(): void
    {
        parent::setUp();
        $this->svc = new RecommendationService(new FuzzyUrgencyEngine(), new RotationHelper());
    }

    /** @test FuzzyUrgencyEngine: target_type=1 (higher-better) high gap → TINGGI */
    public function fuzzy_target_type_1_high_gap_returns_tinggi(): void
    {
        // capaian 30, target 100 → F = 70/100 = 0.70 → TINGGI
        $u = FuzzyUrgencyEngine::compute(30.0, 100.0, 1);
        $this->assertSame('TINGGI', $u);
    }

    /** @test FuzzyUrgencyEngine: target_type=1 medium gap → SEDANG */
    public function fuzzy_target_type_1_medium_gap_returns_sedang(): void
    {
        // capaian 60, target 100 → F = 0.40 → SEDANG
        $u = FuzzyUrgencyEngine::compute(60.0, 100.0, 1);
        $this->assertSame('SEDANG', $u);
    }

    /** @test FuzzyUrgencyEngine: target_type=1 low gap → RENDAH */
    public function fuzzy_target_type_1_low_gap_returns_rendah(): void
    {
        // capaian 95, target 100 → F = 0.05 → RENDAH
        $u = FuzzyUrgencyEngine::compute(95.0, 100.0, 1);
        $this->assertSame('RENDAH', $u);
    }

    /** @test FuzzyUrgencyEngine: target_type=2 REVERSED — capaian higher than target = failure */
    public function fuzzy_target_type_2_reversed_logic(): void
    {
        // target_type=2: lower better. target=10, capaian=20 → F = 10/10 = 1.0 → TINGGI
        $u = FuzzyUrgencyEngine::compute(20.0, 10.0, 2);
        $this->assertSame('TINGGI', $u);

        // target_type=2 success: capaian below target
        $u2 = FuzzyUrgencyEngine::compute(5.0, 10.0, 2);
        $this->assertSame('RENDAH', $u2);
    }

    /** @test Skip when target (denominator) is 0 */
    public function fuzzy_target_zero_returns_null(): void
    {
        $this->assertNull(FuzzyUrgencyEngine::compute(50.0, 0.0, 1));
    }

    /** @test Skip when capaian is null (no performance data) */
    public function fuzzy_null_capaian_returns_null(): void
    {
        $this->assertNull(FuzzyUrgencyEngine::compute(null, 100.0, 1));
    }

    /** @test RotationHelper: deterministic — same input → same output */
    public function rotation_is_deterministic(): void
    {
        $a = RotationHelper::pickRotatedRanks(1, 100, 2026);
        $b = RotationHelper::pickRotatedRanks(1, 100, 2026);
        $this->assertSame($a, $b);
        $this->assertCount(3, $a);
    }

    /** @test RotationHelper: different years — different ranks */
    public function rotation_varies_by_year(): void
    {
        $picks = [];
        for ($y = 2025; $y < 2025 + 10; $y++) {
            $picks[] = RotationHelper::pickRotatedRanks(1, 100, $y);
        }
        // At least 5 unique combinations across 10 years (C(5,3)=10 combos)
        $unique = array_unique(array_map('json_encode', $picks));
        $this->assertGreaterThanOrEqual(5, count($unique));
    }

    /** @test RotationHelper: ranks are valid (1..totalRanks) and unique */
    public function rotation_picks_valid_unique_ranks(): void
    {
        $ranks = RotationHelper::pickRotatedRanks(7, 42, 2026, 5);
        $this->assertCount(3, $ranks);
        $this->assertCount(3, array_unique($ranks));
        foreach ($ranks as $r) {
            $this->assertGreaterThanOrEqual(1, $r);
            $this->assertLessThanOrEqual(5, $r);
        }
    }

    /** @test RotationHelper: combinations() generates C(5,3)=10 */
    public function combinations_generates_correct_count(): void
    {
        $combos = RotationHelper::combinations([1, 2, 3, 4, 5], 3);
        $this->assertCount(10, $combos);
        $this->assertSame([1, 2, 3], $combos[0]);
        $this->assertSame([3, 4, 5], $combos[9]);
    }

    /** @test Service: skips cluster 1 (manajemen) */
    public function service_skips_cluster_manajemen(): void
    {
        $ind = DB::table('indicators')
            ->where('cluster', 1)
            ->whereNull('deleted_at')
            ->first();
        if (!$ind) {
            $this->markTestSkipped('No cluster=1 (manajemen) indicator in DB');
        }

        $svc = $this->svc;
        $r = $svc->getRecommendations(1, (int) $ind->id, 2026, 2);

        $this->assertTrue($r['skipped']);
        $this->assertSame('CLUSTER_MANAJEMEN_EXCLUDED', $r['skip_reason']);
    }

    /** @test Service: returns NO_PERFORMANCE_DATA when no row in performances */
    public function service_returns_no_performance_data(): void
    {
        // Pick an existing indicator with cluster != 1
        $ind = DB::table('indicators')
            ->where('cluster', '!=', 1)
            ->whereNull('deleted_at')
            ->first();
        $this->assertNotNull($ind, 'Need at least one non-manajemen indicator in DB');

        $svc = $this->svc;
        // Use puskesmas_id=99999 (unlikely to have performance rows)
        $r = $svc->getRecommendations(99999, $ind->id, 2026, 2);

        $this->assertTrue($r['skipped']);
        $this->assertSame('NO_PERFORMANCE_DATA', $r['skip_reason']);
    }

    /** @test Service: substitutes placeholders correctly */
    public function service_substitutes_placeholders(): void
    {
        // This test requires an actual indicator + performance + narasi seed.
        // Marked incomplete until SeederData ready; uncomment after seeding.
        $this->markTestIncomplete('Requires integrated test seeder — see SETUP_TEST_DB.md');
    }
}
