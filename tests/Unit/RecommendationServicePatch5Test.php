<?php

namespace Tests\Unit;

use App\Services\Recommendation\RecommendationService;
use App\Services\Recommendation\FuzzyUrgencyEngine;
use App\Services\Recommendation\RotationHelper;
use App\Services\Recommendation\SeverityCalculator;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Patch 5 tests: verify Service queries the new rec_* schema correctly.
 *
 * Requires existing DB state with v2_2026q2 active in rec_meta_version.
 */
class RecommendationServicePatch5Test extends TestCase
{
    /** @var RecommendationService */
    protected $svc;

    public function setUp(): void
    {
        parent::setUp();
        $fuzzy = new FuzzyUrgencyEngine();
        $rotation = new RotationHelper();
        $this->svc = new RecommendationService($fuzzy, $rotation);
    }

    public function test_active_version_resolves_v2_2026q2()
    {
        $v = $this->svc->getActiveVersion();
        $this->assertNotNull($v);
        $this->assertEquals('v2_2026q2', $v['version_label']);
        $this->assertEquals(2787, $v['total_narasi']);
        $this->assertEquals(203, $v['indicator_covered']);
    }

    public function test_cluster_1_indicator_returns_excluded_skip()
    {
        // Find any cluster=1 indicator if exists in indicators table
        $ind = DB::table('indicators')
            ->whereNull('deleted_at')
            ->where('cluster', 1)
            ->first();

        if (!$ind) {
            $this->markTestSkipped('No cluster=1 indicator present (managements use separate schema).');
            return;
        }

        $result = $this->svc->getRecommendations(1, $ind->id, 2026, 2);
        $this->assertTrue($result['skipped']);
        $this->assertEquals('CLUSTER_MANAJEMEN_EXCLUDED', $result['skip_reason']);
    }

    public function test_unknown_indicator_returns_not_found()
    {
        $result = $this->svc->getRecommendations(1, 999999, 2026, 2);
        $this->assertTrue($result['skipped']);
        $this->assertEquals('INDICATOR_NOT_FOUND', $result['skip_reason']);
    }

    public function test_pool_size_for_indicator_97_per_urgency()
    {
        // Indicator 97 (skrining kolesterol) has 15 narratives → 5 per urgency
        $versionId = DB::table('rec_meta_version')->where('is_active', 1)->value('id');
        $this->assertNotNull($versionId);

        foreach (['TINGGI', 'SEDANG', 'RENDAH'] as $urg) {
            $cnt = DB::table('rec_recommendations')
                ->where('indicator_id', 97)
                ->where('urgency_level', $urg)
                ->where('version_id', $versionId)
                ->where('passed_threshold', 1)
                ->count();
            $this->assertEquals(5, $cnt, "Pool size for indicator 97 urgency=$urg should be 5");
        }
    }

    public function test_dual_tier_text_columns_populated()
    {
        $row = DB::table('rec_recommendations')
            ->where('indicator_id', 97)
            ->first();

        $this->assertNotNull($row);
        $this->assertNotEmpty($row->recommendation_text_short);
        $this->assertNotEmpty($row->recommendation_text_full);
    }

    public function test_placeholder_substitution()
    {
        $text = 'Pada {triwulan_label}, capaian {capaian}% dari target {target}%.';
        $context = [
            'capaian' => 35.0,
            'target' => 75.0,
            'triwulan' => 2,
            'puskesmas_id' => 5,
            'year' => 2026,
        ];
        $result = $this->svc->substitutePlaceholders($text, $context, 2);
        $this->assertStringContainsString('Triwulan II', $result);
        $this->assertStringContainsString('35', $result);
        $this->assertStringContainsString('75', $result);
        $this->assertStringNotContainsString('{capaian}', $result);
    }

    public function test_resolve_effective_target_proporsional_triwulan()
    {
        // target_type 1: 25% tahunan → Tw-3 = 18.75%
        $this->assertEquals(18.75, $this->svc->resolveEffectiveTarget(25.0, 1, 3));
        $this->assertEquals(12.5, $this->svc->resolveEffectiveTarget(25.0, 1, 2));
        $this->assertEquals(6.25, $this->svc->resolveEffectiveTarget(25.0, 1, 1));
        $this->assertEquals(25.0, $this->svc->resolveEffectiveTarget(25.0, 1, 4));
    }

    public function test_resolve_effective_target_type2_juga_diproporsikan()
    {
        // Type 2: batas maksimum triwulan = tahunan × tw/4 (lower is better)
        $this->assertEquals(0.5, $this->svc->resolveEffectiveTarget(2.0, 2, 1));
        $this->assertEquals(5.0, $this->svc->resolveEffectiveTarget(10.0, 2, 2));
        $this->assertEquals(7.5, $this->svc->resolveEffectiveTarget(10.0, 2, 3));
        $this->assertEquals(10.0, $this->svc->resolveEffectiveTarget(10.0, 2, 4));
    }

    public function test_type2_capaian_above_target_fails_and_tinggi_urgency()
    {
        $sev = new \App\Services\Recommendation\SeverityCalculator();
        // Batas maks tahunan 10%, Tw-2 efektif 5%
        $this->assertTrue($sev->capaianFailsTarget(22.3, 10.0, 2, 2));
        $this->assertFalse($sev->capaianFailsTarget(4.0, 10.0, 2, 2));

        $urgency = FuzzyUrgencyEngine::compute(22.3, 5.0, 2);
        $this->assertEquals('TINGGI', $urgency);

        $urgencyModerate = FuzzyUrgencyEngine::compute(5.5, 5.0, 2);
        $this->assertEquals('RENDAH', $urgencyModerate);
    }

    public function test_type2_narrative_mentions_melebihi_batas_maksimum()
    {
        $text = 'Pada {triwulan_label}, capaian indikator ini tercatat {capaian}% dari target {target}%, sehingga berada jauh dari target dan memerlukan tindakan prioritas.';
        $context = [
            'capaian' => 22.3,
            'target' => 5.0,
            'target_tahunan' => 10.0,
            'target_type' => 2,
            'triwulan' => 2,
            'year' => 2026,
        ];
        $result = $this->svc->substitutePlaceholders($text, $context, 2);
        $this->assertStringContainsString('melebihi batas maksimum 5%', $result);
        $this->assertStringNotContainsString('dari target', $result);
        $this->assertStringNotContainsString('jauh dari target', $result);
    }

    public function test_type1_capaian_below_proportional_target_fails()
    {
        $sev = new \App\Services\Recommendation\SeverityCalculator();
        // target tahunan 100%, Tw-1 efektif 25%
        $this->assertTrue($sev->capaianFailsTarget(20.0, 100.0, 1, 1));
        $this->assertFalse($sev->capaianFailsTarget(30.0, 100.0, 1, 1));
    }

    public function test_total_narrative_count_matches_meta()
    {
        $meta = DB::table('rec_meta_version')->where('is_active', 1)->first();
        $actual = DB::table('rec_recommendations')->where('version_id', $meta->id)->count();
        $this->assertEquals((int)$meta->total_narasi, $actual);
    }

    public function test_cluster_distribution_matches_spec()
    {
        $meta = DB::table('rec_meta_version')->where('is_active', 1)->first();
        $rows = DB::table('rec_recommendations as r')
            ->join('indicators as i', 'r.indicator_id', '=', 'i.id')
            ->where('r.version_id', $meta->id)
            ->select('i.cluster', DB::raw('COUNT(*) as cnt'))
            ->groupBy('i.cluster')
            ->orderBy('i.cluster')
            ->get()
            ->keyBy('cluster');

        $this->assertEquals(1614, (int)$rows[2]->cnt, 'Cluster 2 (UKM Esensial) should have 1614 narratives (1542 KB + 72 Bridge)');
        $this->assertEquals(291,  (int)$rows[3]->cnt, 'Cluster 3 (UKM Pengembangan) should have 291');
        $this->assertEquals(402,  (int)$rows[4]->cnt, 'Cluster 4 (UKP) should have 402 narratives (384 KB + 18 Bridge)');
        $this->assertEquals(480,  (int)$rows[5]->cnt, 'Cluster 5 (Mutu) should have 480 narratives (453 KB + 27 Bridge)');
        $this->assertFalse(isset($rows[1]), 'Cluster 1 (Manajemen) must have 0 narratives');
    }
}
