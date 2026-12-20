<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * RecommendationService (Patch 5 — rec_* schema).
 *
 * Refactored to match real DB schema:
 *   - rec_recommendations  (replaces recommendation_narratives)
 *   - rec_meta_version     (replaces recommendation_versions)
 *   - rec_kb_strategies    (joined for strategy metadata)
 *
 * Dual-tier text: recommendation_text_short + recommendation_text_full
 *
 * Skip reasons:
 *   - INDICATOR_NOT_FOUND
 *   - CLUSTER_MANAJEMEN_EXCLUDED
 *   - NO_PERFORMANCE_DATA
 *   - TARGET_DENOMINATOR_ZERO
 *   - VERSION_NOT_FOUND
 *   - NO_NARRATIVES_FOR_URGENCY
 */
class RecommendationService
{
    const CLUSTER_EXCLUDED = [1]; // Manajemen — schema terpisah, defensive filter
    const URGENCY_LEVELS = ['TINGGI', 'SEDANG', 'RENDAH'];

    /** @var FuzzyUrgencyEngine */
    protected $fuzzy;

    /** @var RotationHelper */
    protected $rotation;

    /** @var PerformanceRepository */
    protected $performance;

    /** @var SeverityCalculator */
    protected $severity;

    public function __construct(
        FuzzyUrgencyEngine $fuzzy,
        RotationHelper $rotation,
        PerformanceRepository $performance = null,
        SeverityCalculator $severity = null
    ) {
        $this->fuzzy = $fuzzy;
        $this->rotation = $rotation;
        $this->performance = $performance ?: new PerformanceRepository();
        $this->severity = $severity ?: new SeverityCalculator();
    }

    /**
     * Get recommendations for one (puskesmas, indicator, year, triwulan).
     *
     * @return array {
     *   skipped: bool,
     *   skip_reason?: string,
     *   urgency_level?: 'TINGGI'|'SEDANG'|'RENDAH',
     *   urgency_score?: float,
     *   context?: array,
     *   cards?: array<array>,
     *   version_label?: string
     * }
     */
    public function getRecommendations($puskesmasId, $indicatorId, $year, $triwulan, $versionLabel = null)
    {
        // 1) Validate indicator existence + cluster filter
        $indicator = DB::table('indicators')
            ->whereNull('deleted_at')
            ->where('id', $indicatorId)
            ->first();

        if (!$indicator) {
            return $this->skip('INDICATOR_NOT_FOUND', ['indicator_id' => $indicatorId]);
        }

        if (in_array((int)$indicator->cluster, self::CLUSTER_EXCLUDED, true)) {
            return $this->skip('CLUSTER_MANAJEMEN_EXCLUDED', [
                'indicator_id' => $indicatorId,
                'cluster' => (int)$indicator->cluster,
            ]);
        }

        if ((float) $indicator->target <= 0.0) {
            return $this->skip('TARGET_DENOMINATOR_ZERO', [
                'indicator_id' => $indicatorId,
                'target_type' => (int) $indicator->target_type,
            ]);
        }

        // 2) Resolve version_id
        $versionRow = $versionLabel
            ? DB::table('rec_meta_version')->where('version_label', $versionLabel)->first()
            : DB::table('rec_meta_version')->where('is_active', 1)->first();

        if (!$versionRow) {
            return $this->skip('VERSION_NOT_FOUND', ['version_label' => $versionLabel]);
        }

        // 3) Get performance context (capaian, target, denominator)
        $context = $this->getPerformanceContext($puskesmasId, $indicatorId, $year, $triwulan);

        if ($context === null) {
            return $this->skip('NO_PERFORMANCE_DATA', [
                'puskesmas_id' => $puskesmasId,
                'indicator_id' => $indicatorId,
                'year' => $year,
                'triwulan' => $triwulan,
            ]);
        }

        // 4) Compute urgency via fuzzy engine (capaian vs target triwulan — sama seperti report ePKP)
        $urgencyLevel = FuzzyUrgencyEngine::compute(
            $context['capaian'],
            (float) $context['target'],
            (int) $indicator->target_type
        );

        if ($urgencyLevel === null) {
            return $this->skip('TARGET_DENOMINATOR_ZERO', [
                'indicator_id' => $indicatorId,
                'capaian' => $context['capaian'],
                'target' => (float) $context['target'],
                'target_tahunan' => (float) $context['target_tahunan'],
            ]);
        }

        $urgencyScore = $this->urgencyScoreFromLevel($urgencyLevel);

        // 5) Fetch narrative pool from rec_recommendations
        $pool = DB::table('rec_recommendations as r')
            ->leftJoin('rec_kb_strategies as s', 'r.kb_strategy_id', '=', 's.id')
            ->where('r.indicator_id', $indicatorId)
            ->where('r.urgency_level', $urgencyLevel)
            ->where('r.version_id', $versionRow->id)
            ->where('r.passed_threshold', 1)
            ->orderBy('r.rec_rank', 'asc')
            ->select([
                'r.id as rec_id',
                'r.rec_rank',
                'r.family_score',
                'r.recommendation_text_short',
                'r.recommendation_text_full',
                'r.kb_strategy_id',
                's.strategy_name',
                's.family_name',
                's.domain',
                's.subdomain',
                's.care_trigger',
                's.operational_flow',
            ])
            ->get();

        if ($pool->isEmpty()) {
            return $this->skip('NO_NARRATIVES_FOR_URGENCY', [
                'indicator_id' => $indicatorId,
                'urgency_level' => $urgencyLevel,
                'version_id' => $versionRow->id,
            ]);
        }

        // 6) Rotate: pick 3 of N based on (puskesmas, indicator, year)
        $selected = $this->pickRotatedFromPool($pool->all(), $puskesmasId, $indicatorId, (int) $year);

        // 7) Substitute placeholders + build card array
        $cards = [];
        foreach ($selected as $row) {
            $textShort = $this->substitutePlaceholders($row->recommendation_text_short, $context, $triwulan);
            $textFull = $this->substitutePlaceholders($row->recommendation_text_full, $context, $triwulan);

            $cards[] = [
                'rec_id' => (int)$row->rec_id,
                'rec_rank' => (int)$row->rec_rank,
                'urgency_level' => $urgencyLevel,
                'urgency_score' => $urgencyScore,
                'family_score' => (float)$row->family_score,
                'text_short' => $textShort,
                'text_full' => $textFull,
                'kb_strategy_id' => $row->kb_strategy_id ? (int)$row->kb_strategy_id : null,
                'strategy_name' => $row->strategy_name,
                'family_name' => $row->family_name,
                'domain' => $row->domain,
                'subdomain' => $row->subdomain,
                'care_trigger' => $row->care_trigger,
                'operational_flow' => $row->operational_flow,
            ];
        }

        return [
            'skipped' => false,
            'urgency_level' => $urgencyLevel,
            'urgency_score' => $urgencyScore,
            'context' => $context,
            'cards' => $cards,
            'version_label' => $versionRow->version_label,
            'version_id' => (int)$versionRow->id,
            'pool_size' => $pool->count(),
        ];
    }

    /**
     * Bulk fetch for all eligible indicators of one puskesmas.
     *
     * @return array<int, array> keyed by indicator_id
     */
    public function getRecommendationsForPuskesmas($puskesmasId, $year, $triwulan, $clusterFilter = null, $versionLabel = null)
    {
        $q = DB::table('indicators')
            ->whereNull('deleted_at')
            ->whereNotIn('cluster', self::CLUSTER_EXCLUDED);

        if ($clusterFilter !== null) {
            $q->where('cluster', (int)$clusterFilter);
        }

        $indicators = $q->orderBy('cluster')->orderBy('orders')->get(['id']);
        $out = [];
        foreach ($indicators as $ind) {
            $out[(int)$ind->id] = $this->getRecommendations($puskesmasId, (int)$ind->id, $year, $triwulan, $versionLabel);
        }
        return $out;
    }

    /**
     * Get performance context for placeholder substitution.
     *
     * @return array|null { capaian, target, target_tahunan, gap_ratio, failure_rate, triwulan, target_type }
     */
    protected function getPerformanceContext($puskesmasId, $indicatorId, $year, $triwulan)
    {
        $indicator = DB::table('indicators')
            ->whereNull('deleted_at')
            ->where('id', $indicatorId)
            ->first();

        if (!$indicator) {
            return null;
        }

        $capaian = $this->performance->getCapaianByPuskesmas(
            (int) $puskesmasId,
            (int) $indicatorId,
            (int) $year,
            (int) $triwulan
        );

        if ($capaian === null) {
            return null;
        }

        $targetTahunan = (float) $indicator->target;
        $targetType = (int) $indicator->target_type;
        $target = $this->severity->effectiveTarget($targetTahunan, $targetType, (int) $triwulan);

        if ($target <= 0) {
            return null;
        }

        $severity = $this->severity->calculate($capaian, $targetTahunan, $targetType, (int) $triwulan);
        $gapRatio = $severity['gap_ratio'];

        // Failure rate: historical (last 4 triwulan including current)
        $failureRate = $this->computeFailureRate(
            $puskesmasId,
            $indicatorId,
            $year,
            $triwulan,
            $targetType,
            $targetTahunan
        );

        return [
            'capaian' => $capaian,
            'target' => $target,
            'target_tahunan' => $targetTahunan,
            'target_type' => $targetType,
            'gap_ratio' => $gapRatio,
            'is_failed' => $severity['is_failed'],
            'failure_rate' => $failureRate,
            'triwulan' => (int)$triwulan,
            'year' => (int)$year,
            'puskesmas_id' => (int)$puskesmasId,
            'indicator_id' => (int)$indicatorId,
        ];
    }

    /**
     * @deprecated Use SeverityCalculator::resolveEffectiveTarget()
     */
    public function resolveEffectiveTarget(float $targetTahunan, int $targetType, int $triwulan): float
    {
        return $this->severity->effectiveTarget($targetTahunan, $targetType, $triwulan);
    }

    /**
     * Failure rate over last 4 quarters (rolling window).
     */
    protected function computeFailureRate($puskesmasId, $indicatorId, $year, $triwulan, $targetType, $targetTahunan)
    {
        $windows = $this->lastNTriwulans((int) $year, (int) $triwulan, 4);
        $fails = 0;
        $count = 0;

        foreach ($windows as $window) {
            $cap = $this->performance->getCapaianByPuskesmas(
                (int) $puskesmasId,
                (int) $indicatorId,
                (int) $window[0],
                (int) $window[1]
            );

            if ($cap === null) {
                continue;
            }

            $count++;
            $effectiveTarget = $this->severity->effectiveTarget(
                (float) $targetTahunan,
                (int) $targetType,
                (int) $window[1]
            );
            $isFail = ($targetType === 2)
                ? $cap > $effectiveTarget
                : $cap < $effectiveTarget;
            if ($isFail) {
                $fails++;
            }
        }

        return $count > 0 ? $fails / $count : 0.0;
    }

    /**
     * Pick 3 rows from pool via deterministic rank rotation.
     */
    protected function pickRotatedFromPool(array $pool, $puskesmasId, $indicatorId, $year)
    {
        if (empty($pool)) {
            return [];
        }

        $maxRank = 0;
        $byRank = [];
        foreach ($pool as $row) {
            $rank = (int) $row->rec_rank;
            $byRank[$rank] = $row;
            if ($rank > $maxRank) {
                $maxRank = $rank;
            }
        }

        $selectedRanks = RotationHelper::pickRotatedRanks(
            (int) $puskesmasId,
            (int) $indicatorId,
            (int) $year,
            max($maxRank, 3)
        );

        $selected = [];
        foreach ($selectedRanks as $rank) {
            if (isset($byRank[$rank])) {
                $selected[] = $byRank[$rank];
            }
        }

        return $selected;
    }

    protected function urgencyScoreFromLevel($level)
    {
        switch ($level) {
            case 'TINGGI': return 85.0;
            case 'SEDANG': return 50.0;
            default: return 15.0;
        }
    }

    /**
     * @return array<array{0:int,1:int}> [[year, triwulan], ...]
     */
    protected function lastNTriwulans($year, $triwulan, $n)
    {
        $out = [];
        $y = (int)$year;
        $t = (int)$triwulan;
        for ($i = 0; $i < $n; $i++) {
            $out[] = [$y, $t];
            $t--;
            if ($t < 1) {
                $t = 4;
                $y--;
            }
        }
        return $out;
    }

    /**
     * Substitute placeholders in narrative text.
     *
     * Supports: {capaian}, {target}, {batas_maks}, {triwulan_label}, {triwulan}, {puskesmas_id}, {year}
     */
    public function substitutePlaceholders($text, array $context, $triwulan = null)
    {
        $tw = $triwulan !== null ? (int)$triwulan : (int)($context['triwulan'] ?? 0);
        $targetType = (int)($context['target_type'] ?? 1);
        $targetFormatted = $this->formatNumber($context['target'] ?? 0);

        $replacements = [
            '{capaian}' => $this->formatNumber($context['capaian'] ?? 0),
            '{target}' => $targetFormatted,
            '{batas_maks}' => $targetFormatted,
            '{triwulan}' => (string)$tw,
            '{triwulan_label}' => $this->triwulanLabel($tw),
            '{puskesmas_id}' => (string)($context['puskesmas_id'] ?? ''),
            '{year}' => (string)($context['year'] ?? ''),
        ];

        $text = strtr((string)$text, $replacements);

        if ($targetType === 2) {
            $text = $this->adaptNarrativeForLowerIsBetter($text, $context);
        }

        return $text;
    }

    /**
     * Sesuaikan template narasi pipeline (dirancang untuk higher-is-better)
     * agar eksplisit untuk indikator lower-is-better (batas maksimum).
     */
    protected function adaptNarrativeForLowerIsBetter($text, array $context)
    {
        $capaian = (float)($context['capaian'] ?? 0);
        $target = (float)($context['target'] ?? 0);
        $capStr = $this->formatNumber($capaian);
        $tgtStr = $this->formatNumber($target);
        $exceeds = $target > 0 && $capaian > $target;

        if ($exceeds) {
            $text = preg_replace(
                '/tercatat\s+' . preg_quote($capStr, '/') . '%\s+dari target\s+' . preg_quote($tgtStr, '/') . '%/u',
                'tercatat ' . $capStr . '%, melebihi batas maksimum ' . $tgtStr . '%',
                $text
            );
            $text = str_replace(
                [
                    'berada jauh dari target',
                    'jauh dari target',
                    'sedang berjalan menuju target',
                    'menuju target',
                ],
                [
                    'melebihi batas maksimum yang ditetapkan',
                    'melebihi batas maksimum yang ditetapkan',
                    'masih berada di atas batas maksimum',
                    'menurunkan capaian ke batas maksimum',
                ],
                $text
            );
        } else {
            $text = preg_replace(
                '/tercatat\s+' . preg_quote($capStr, '/') . '%\s+dari target\s+' . preg_quote($tgtStr, '/') . '%/u',
                'tercatat ' . $capStr . '% dengan batas maksimum ' . $tgtStr . '%',
                $text
            );
            $text = str_replace(
                'mendekati atau memenuhi target',
                'masih dalam batas maksimum',
                $text
            );
        }

        return $text;
    }

    protected function formatNumber($n)
    {
        $f = round((float) $n, 2);
        if (floor($f) == $f) {
            return (string) (int) $f;
        }
        $s = number_format($f, 2, '.', '');
        return rtrim(rtrim($s, '0'), '.');
    }

    protected function triwulanLabel($tw)
    {
        switch ((int)$tw) {
            case 1: return 'Triwulan I';
            case 2: return 'Triwulan II';
            case 3: return 'Triwulan III';
            case 4: return 'Triwulan IV';
            default: return 'Triwulan';
        }
    }

    protected function skip($reason, array $debug = [])
    {
        return [
            'skipped' => true,
            'skip_reason' => $reason,
            'reason' => $reason,
            'debug' => $debug,
        ];
    }

    /**
     * Get active version metadata. Useful for footer display.
     */
    public function getActiveVersion()
    {
        $row = DB::table('rec_meta_version')->where('is_active', 1)->first();
        if (!$row) {
            return null;
        }
        return [
            'id' => (int)$row->id,
            'version_label' => $row->version_label,
            'total_narasi' => (int)$row->total_narasi,
            'indicator_covered' => (int)$row->indicator_covered,
            'threshold_value' => (float)$row->threshold_value,
            'kb_master_hash' => $row->kb_master_hash,
            'activated_at' => $row->activated_at,
        ];
    }
}
