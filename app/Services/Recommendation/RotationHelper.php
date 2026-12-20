<?php

namespace App\Services\Recommendation;

/**
 * RotationHelper
 * ==============
 * Deterministic cyclic rotation (Opsi A LOCKED).
 * Each (puskesmas_id, indicator_id, year) tuple deterministically picks
 * 3 of N rec_ranks. Same tuple in different years cycles through all C(N,3)
 * combinations — no collisions, fully reproducible.
 *
 * Use case:
 *   Per indikator, KB menghasilkan max 5 narasi per urgency level (rec_rank 1..5).
 *   UI hanya tampilkan 3 narasi untuk readability. Pemilihan 3-of-5 ini harus:
 *     - deterministik (replayable untuk audit)
 *     - bervariasi antar tahun (tidak monoton)
 *     - tidak duplikat dalam satu tahun untuk satu tuple
 */
class RotationHelper
{
    /**
     * Pick 3 of N rec_ranks deterministically.
     *
     * @param int $puskesmasId
     * @param int $indicatorId
     * @param int $year
     * @param int $totalRanks   default 5 (5 family per indikator)
     * @param int $baseYear     default 2025
     * @return int[]            array of selected rec_rank values (1-indexed)
     */
    public static function pickRotatedRanks(
        int $puskesmasId,
        int $indicatorId,
        int $year,
        int $totalRanks = 5,
        int $baseYear = 2025
    ): array {
        if ($totalRanks < 3) {
            return range(1, $totalRanks);
        }

        $allCombos = self::combinations(range(1, $totalRanks), 3);
        $nCombos = count($allCombos);

        $yearOffset = $year - $baseYear;
        // Deterministic seed from (puskesmas, indicator)
        $seed = (($puskesmasId * 31) + $indicatorId) & 0x7fffffff;
        $idx = ($seed + $yearOffset) % $nCombos;

        return $allCombos[$idx];
    }

    /**
     * Generate all C(n,k) combinations of input array.
     * Lexicographic order, returns array of arrays of values.
     */
    public static function combinations(array $items, int $k): array
    {
        $n = count($items);
        if ($k < 1 || $k > $n) return [];
        $result = [];
        $indices = range(0, $k - 1);
        while (true) {
            $combo = [];
            foreach ($indices as $i) $combo[] = $items[$i];
            $result[] = $combo;
            // Advance indices
            $i = $k - 1;
            while ($i >= 0 && $indices[$i] === $n - $k + $i) $i--;
            if ($i < 0) break;
            $indices[$i]++;
            for ($j = $i + 1; $j < $k; $j++) {
                $indices[$j] = $indices[$j - 1] + 1;
            }
        }
        return $result;
    }
}
