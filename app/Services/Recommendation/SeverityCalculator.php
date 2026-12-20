<?php

namespace App\Services\Recommendation;

/**
 * SeverityCalculator
 *
 * Menghitung gap_ratio dan severity_level (CRITICAL / WARNING / GOOD)
 * berdasarkan capaian aktual vs target efektif per triwulan.
 *
 * Digunakan oleh RecommendationService (Path C) dan AssessmentController (laporan).
 * Threshold dibaca dari config('epkp.severity').
 */
class SeverityCalculator
{
    /**
     * Target efektif per triwulan (type 1 & 2): target_tahunan × (triwulan / 4).
     *
     * - target_type 1 (higher is better): gagal jika capaian < target efektif
     * - target_type 2 (lower is better) : gagal jika capaian > target efektif (batas maksimum triwulan)
     *
     * @param float    $target       Target tahunan (indicators.target)
     * @param int      $targetType   1 = Higher is Better, 2 = Lower is Better
     * @param int|null $triwulan     1–4
     * @return float
     */
    public function effectiveTarget($target, $targetType, $triwulan = null)
    {
        $target = (float) $target;
        $targetType = (int) $targetType;
        $triwulan = (int) $triwulan;

        if ($triwulan >= 1 && $triwulan <= 4) {
            return round($target * $triwulan / 4, 2);
        }

        return $target;
    }

    /**
     * Apakah capaian dianggap gagal vs target efektif?
     *
     * Type 1: gagal jika capaian < target efektif triwulan
     * Type 2: gagal jika capaian > batas maksimum efektif triwulan
     */
    public function capaianFailsTarget($actualResult, $annualTarget, $targetType, $triwulan = null)
    {
        return $this->calculate($actualResult, $annualTarget, $targetType, $triwulan)['is_failed'];
    }

    public static function resolveEffectiveTarget($annualTarget, $targetType, $triwulan)
    {
        return (new self())->effectiveTarget($annualTarget, $targetType, $triwulan);
    }

    /**
     * @param float    $actualResult Nilai capaian (result_old atau result)
     * @param float    $target       Target tahunan indikator
     * @param int      $targetType   1 = Higher is Better, 2 = Lower is Better
     * @param int|null $triwulan     Nomor triwulan assessment (1–4), opsional
     * @return array{gap_ratio: float, severity_level: string, is_failed: bool}
     */
    public function calculate($actualResult, $target, $targetType, $triwulan = null)
    {
        $actualResult = (float) $actualResult;
        $targetType   = (int) $targetType;
        $target       = $this->effectiveTarget($target, $targetType, $triwulan);

        if ($target <= 0) {
            return [
                'gap_ratio'       => 0.0,
                'severity_level'  => 'GOOD',
                'is_failed'       => false,
            ];
        }

        if ($targetType === 1) {
            $isFailed = $actualResult < $target;
            $gapRatio = $isFailed
                ? ($target - $actualResult) / $target
                : 0.0;
        } else {
            $isFailed = $actualResult > $target;
            $gapRatio = $isFailed
                ? ($actualResult - $target) / $target
                : 0.0;
        }

        $gapRatio = min(max($gapRatio, 0.0), 1.0);

        $sevConfig     = config('epkp.severity', []);
        $critThreshold = isset($sevConfig['critical_threshold']) ? (float) $sevConfig['critical_threshold'] : 0.50;
        $warnThreshold = isset($sevConfig['warning_threshold'])  ? (float) $sevConfig['warning_threshold']  : 0.20;

        if (!$isFailed) {
            $severityLevel = 'GOOD';
        } elseif ($gapRatio >= $critThreshold) {
            $severityLevel = 'CRITICAL';
        } elseif ($gapRatio >= $warnThreshold) {
            $severityLevel = 'WARNING';
        } else {
            $severityLevel = 'GOOD';
        }

        return [
            'gap_ratio'       => round($gapRatio, 4),
            'severity_level'  => $severityLevel,
            'is_failed'       => $isFailed,
        ];
    }
}
