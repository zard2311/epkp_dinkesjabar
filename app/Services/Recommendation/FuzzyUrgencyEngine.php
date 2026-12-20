<?php

namespace App\Services\Recommendation;

/**
 * FuzzyUrgencyEngine
 * ==================
 * Computes urgency level (TINGGI / SEDANG / RENDAH) from performance vs target
 * using Mamdani-style fuzzy inference. Mirrors Python step6_final_v11.py logic.
 *
 * Locked config (Path C / v11):
 *   - target_type=1 (higher-is-better): F = max(0, (target - capaian) / target)
 *   - target_type=2 (lower-is-better) : F = max(0, (capaian - target) / target)
 *   - G (gap ratio) defaults to F for compact rule base.
 *   - 9-rule weighted-average; thresholds: >=65=TINGGI, >=32=SEDANG, else RENDAH.
 *
 * Skip conditions returning null:
 *   - target == 0          (denominator zero)
 *   - capaian is null      (no performance row)
 */
class FuzzyUrgencyEngine
{
    /** Membership: low/rendah trapezoid */
    public static function mfRendah(float $x, float $lo, float $hi): float
    {
        if ($x <= $lo) return 1.0;
        if ($x >= $hi) return 0.0;
        return ($hi - $x) / ($hi - $lo);
    }

    /** Membership: medium/sedang triangle */
    public static function mfSedang(float $x, float $lo, float $peak, float $hi): float
    {
        if ($x <= $lo || $x >= $hi) return 0.0;
        if ($x <= $peak) return ($x - $lo) / ($peak - $lo);
        return ($hi - $x) / ($hi - $peak);
    }

    /** Membership: high/tinggi trapezoid */
    public static function mfTinggi(float $x, float $lo, float $hi): float
    {
        if ($x <= $lo) return 0.0;
        if ($x >= $hi) return 1.0;
        return ($x - $lo) / ($hi - $lo);
    }

    /**
     * Compute fuzzy urgency level.
     *
     * @param float|null $capaian      result_old from performances (nullable)
     * @param float      $target       indicators.target
     * @param int        $targetType   1 = higher-is-better, 2 = lower-is-better
     * @return string|null  'TINGGI' | 'SEDANG' | 'RENDAH' | null (skip)
     */
    public static function compute(?float $capaian, float $target, int $targetType): ?string
    {
        // Skip cases (denominator zero or no performance)
        if ($target <= 0.0) return null;
        if ($capaian === null) return null;

        // Compute failure rate F based on target_type
        if ($targetType === 2) {
            // Lower-is-better: failure when capaian exceeds target
            $F = max(0.0, ($capaian - $target) / max($target, 1.0));
        } else {
            // Higher-is-better (default)
            $F = max(0.0, ($target - $capaian) / max($target, 1.0));
        }

        // Cap F at 1.0 (relative gap can theoretically exceed 100%)
        $F = min(1.0, $F);
        $G = $F; // unified gap metric (same as step6 reference)

        // Membership degrees
        $fRend = self::mfRendah($F, 0.30, 0.40);
        $fSed  = self::mfSedang($F, 0.30, 0.50, 0.70);
        $fTing = self::mfTinggi($F, 0.60, 0.70);
        $gKecil = self::mfRendah($G, 0.15, 0.20);
        $gSed   = self::mfSedang($G, 0.15, 0.30, 0.50);
        $gBesar = self::mfTinggi($G, 0.45, 0.60);

        // 9-rule weighted average (mirror Python reference)
        $rules = [
            [min($fTing, $gBesar), 85],
            [min($fTing, $gSed),   75],
            [min($fSed,  $gBesar), 70],
            [min($fSed,  $gSed),   50],
            [min($fRend, $gBesar), 55],
            [min($fTing, $gKecil), 45],
            [min($fSed,  $gKecil), 30],
            [min($fRend, $gSed),   28],
            [min($fRend, $gKecil), 15],
        ];
        $totalW = 0.0; $sum = 0.0;
        foreach ($rules as [$w, $v]) { $totalW += $w; $sum += $w * $v; }
        $score = $totalW > 0 ? ($sum / $totalW) : 50.0;

        if ($score >= 65) return 'TINGGI';
        if ($score >= 32) return 'SEDANG';
        return 'RENDAH';
    }

    /**
     * Helper to expose internal F/G/score for debugging or UI tooltips.
     */
    public static function explain(?float $capaian, float $target, int $targetType): array
    {
        if ($target <= 0.0 || $capaian === null) {
            return ['urgency' => null, 'F' => null, 'G' => null, 'score' => null, 'reason' => 'SKIP'];
        }
        $F = ($targetType === 2)
            ? max(0.0, ($capaian - $target) / max($target, 1.0))
            : max(0.0, ($target - $capaian) / max($target, 1.0));
        $F = min(1.0, $F);
        $urgency = self::compute($capaian, $target, $targetType);
        return [
            'urgency' => $urgency,
            'F' => round($F, 4),
            'G' => round($F, 4),
            'reason' => 'OK',
        ];
    }
}
