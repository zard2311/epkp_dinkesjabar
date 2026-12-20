<?php

namespace App\Support;

class DashboardPdfChartHelper
{
    /**
     * Hasilkan data-URI SVG untuk Spider / Radar Chart (2 seri: SA & Tervalidasi).
     *
     * @param array<int, string> $labels
     * @param array<int, float|int> $saValues
     * @param array<int, float|int> $valValues
     */
    public static function spiderChartDataUri(
        array $labels,
        array $saValues,
        array $valValues,
        float $maxVal = 100.0,
        string $unit = '%',
        string $title = ''
    ): string {
        $n = count($labels);
        if ($n < 3) {
            return '';
        }

        $w = 560;
        $h = 330;
        $cx = 280;
        $cy = 168;
        $r = 98;
        $maxVal = $maxVal > 0 ? $maxVal : 100.0;

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $w . '" height="' . $h . '" viewBox="0 0 ' . $w . ' ' . $h . '">';
        $svg .= '<rect width="100%" height="100%" fill="#ffffff"/>';

        if ($title !== '') {
            $svg .= '<text x="' . $cx . '" y="18" text-anchor="middle" font-family="DejaVu Sans, Arial, sans-serif" font-size="11" font-weight="bold" fill="#0f172a">' . self::esc($title) . '</text>';
        }

        // Grid rings (25%, 50%, 75%, 100%)
        $levels = [0.25, 0.5, 0.75, 1.0];
        foreach ($levels as $lvl) {
            $pts = [];
            for ($i = 0; $i < $n; $i++) {
                $angle = (-M_PI / 2) + (2 * M_PI * $i / $n);
                $px = $cx + cos($angle) * ($r * $lvl);
                $py = $cy + sin($angle) * ($r * $lvl);
                $pts[] = round($px, 1) . ',' . round($py, 1);
            }
            $stroke = $lvl === 1.0 ? '#94a3b8' : '#e2e8f0';
            $svg .= '<polygon points="' . implode(' ', $pts) . '" fill="none" stroke="' . $stroke . '" stroke-width="1"/>';
            $tickLabel = round($maxVal * $lvl, $maxVal <= 10 ? 1 : 0) . $unit;
            $svg .= '<text x="' . ($cx + 4) . '" y="' . round($cy - $r * $lvl + 3, 1) . '" font-family="DejaVu Sans, Arial, sans-serif" font-size="7" fill="#64748b">' . self::esc($tickLabel) . '</text>';
        }

        // Axis lines & Labels
        for ($i = 0; $i < $n; $i++) {
            $angle = (-M_PI / 2) + (2 * M_PI * $i / $n);
            $ex = $cx + cos($angle) * $r;
            $ey = $cy + sin($angle) * $r;
            $svg .= '<line x1="' . $cx . '" y1="' . $cy . '" x2="' . round($ex, 1) . '" y2="' . round($ey, 1) . '" stroke="#cbd5e1" stroke-width="0.9"/>';

            $lx = $cx + cos($angle) * ($r + 18);
            $ly = $cy + sin($angle) * ($r + 18);
            $cos = cos($angle);
            $anchor = $cos > 0.25 ? 'start' : ($cos < -0.25 ? 'end' : 'middle');
            $lbl = self::shorten((string) $labels[$i], $n > 10 ? 18 : 26);
            $svg .= '<text x="' . round($lx, 1) . '" y="' . round($ly + 3, 1) . '" text-anchor="' . $anchor . '" font-family="DejaVu Sans, Arial, sans-serif" font-size="' . ($n > 12 ? '6.5' : '7.5') . '" fill="#334155">' . self::esc($lbl) . '</text>';
        }

        // SA polygon (blue)
        $saPts = [];
        for ($i = 0; $i < $n; $i++) {
            $val = max(0, min($maxVal, (float) ($saValues[$i] ?? 0)));
            $ratio = $val / $maxVal;
            $angle = (-M_PI / 2) + (2 * M_PI * $i / $n);
            $saPts[] = round($cx + cos($angle) * ($r * $ratio), 1) . ',' . round($cy + sin($angle) * ($r * $ratio), 1);
        }
        $svg .= '<polygon points="' . implode(' ', $saPts) . '" fill="rgba(2,132,199,0.22)" stroke="#0284c7" stroke-width="1.8"/>';
        foreach ($saPts as $pt) {
            [$px, $py] = explode(',', $pt);
            $svg .= '<circle cx="' . $px . '" cy="' . $py . '" r="2.6" fill="#0284c7"/>';
        }

        // Validated polygon (green)
        $valPts = [];
        for ($i = 0; $i < $n; $i++) {
            $val = max(0, min($maxVal, (float) ($valValues[$i] ?? 0)));
            $ratio = $val / $maxVal;
            $angle = (-M_PI / 2) + (2 * M_PI * $i / $n);
            $valPts[] = round($cx + cos($angle) * ($r * $ratio), 1) . ',' . round($cy + sin($angle) * ($r * $ratio), 1);
        }
        $svg .= '<polygon points="' . implode(' ', $valPts) . '" fill="rgba(16,185,129,0.24)" stroke="#059669" stroke-width="1.8"/>';
        foreach ($valPts as $pt) {
            [$px, $py] = explode(',', $pt);
            $svg .= '<circle cx="' . $px . '" cy="' . $py . '" r="2.6" fill="#059669"/>';
        }

        // Legend
        $ly = $h - 14;
        $svg .= '<rect x="195" y="' . ($ly - 7) . '" width="10" height="7" fill="rgba(2,132,199,0.35)" stroke="#0284c7" stroke-width="1"/>';
        $svg .= '<text x="209" y="' . $ly . '" font-family="DejaVu Sans, Arial, sans-serif" font-size="8.5" fill="#1e293b">Self Assessment (SA)</text>';
        $svg .= '<rect x="310" y="' . ($ly - 7) . '" width="10" height="7" fill="rgba(16,185,129,0.35)" stroke="#059669" stroke-width="1"/>';
        $svg .= '<text x="324" y="' . $ly . '" font-family="DejaVu Sans, Arial, sans-serif" font-size="8.5" fill="#1e293b">Tervalidasi</text>';

        $svg .= '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Hasilkan data-URI SVG untuk Line Chart Tren Triwulan (TW 1 - TW 4).
     *
     * @param array<int, string> $labels
     * @param array<int, array{name:string, color:string, data:array<int, float|int>}> $series
     */
    public static function trendLineChartDataUri(
        array $labels,
        array $series,
        float $maxVal = 100.0,
        string $unit = '%',
        string $title = ''
    ): string {
        $n = count($labels);
        if ($n < 1 || empty($series)) {
            return '';
        }

        $w = 560;
        $h = 195;
        $padL = 42;
        $padR = 24;
        $padT = 28;
        $padB = 40;
        $plotW = $w - $padL - $padR;
        $plotH = $h - $padT - $padB;
        $maxVal = $maxVal > 0 ? $maxVal : 100.0;

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $w . '" height="' . $h . '" viewBox="0 0 ' . $w . ' ' . $h . '">';
        $svg .= '<rect width="100%" height="100%" fill="#ffffff"/>';

        if ($title !== '') {
            $svg .= '<text x="' . ($w / 2) . '" y="16" text-anchor="middle" font-family="DejaVu Sans, Arial, sans-serif" font-size="10.5" font-weight="bold" fill="#0f172a">' . self::esc($title) . '</text>';
        }

        // Horizontal grid lines
        $steps = 4;
        for ($s = 0; $s <= $steps; $s++) {
            $val = $maxVal * ($s / $steps);
            $y = $padT + $plotH - ($plotH * ($s / $steps));
            $svg .= '<line x1="' . $padL . '" y1="' . round($y, 1) . '" x2="' . ($w - $padR) . '" y2="' . round($y, 1) . '" stroke="' . ($s === 0 ? '#94a3b8' : '#e2e8f0') . '" stroke-width="0.9"/>';
            $tick = round($val, $maxVal <= 10 ? 1 : 0) . $unit;
            $svg .= '<text x="' . ($padL - 6) . '" y="' . round($y + 3, 1) . '" text-anchor="end" font-family="DejaVu Sans, Arial, sans-serif" font-size="7.5" fill="#64748b">' . self::esc($tick) . '</text>';
        }

        // X positions & labels
        $xs = [];
        for ($i = 0; $i < $n; $i++) {
            $x = $n > 1 ? $padL + ($plotW * $i / ($n - 1)) : $padL + $plotW / 2;
            $xs[] = $x;
            $svg .= '<text x="' . round($x, 1) . '" y="' . ($padT + $plotH + 14) . '" text-anchor="middle" font-family="DejaVu Sans, Arial, sans-serif" font-size="8.5" font-weight="bold" fill="#334155">' . self::esc((string) $labels[$i]) . '</text>';
        }

        // Plot series
        foreach ($series as $sIdx => $sr) {
            $color = $sr['color'] ?? '#0284c7';
            $data = $sr['data'] ?? [];
            $pts = [];
            for ($i = 0; $i < $n; $i++) {
                $v = max(0, min($maxVal, (float) ($data[$i] ?? 0)));
                $y = $padT + $plotH - (($v / $maxVal) * $plotH);
                $pts[] = [$xs[$i], $y, $v];
            }

            if (count($pts) > 1) {
                $poly = implode(' ', array_map(fn($p) => round($p[0], 1) . ',' . round($p[1], 1), $pts));
                $svg .= '<polyline points="' . $poly . '" fill="none" stroke="' . self::esc($color) . '" stroke-width="2.2"/>';
            }

            $dy = $sIdx === 0 ? -7 : 12;
            foreach ($pts as $p) {
                $svg .= '<circle cx="' . round($p[0], 1) . '" cy="' . round($p[1], 1) . '" r="3.4" fill="' . self::esc($color) . '" stroke="#ffffff" stroke-width="1"/>';
                $svg .= '<text x="' . round($p[0], 1) . '" y="' . round($p[1] + $dy, 1) . '" text-anchor="middle" font-family="DejaVu Sans, Arial, sans-serif" font-size="7.5" font-weight="bold" fill="' . self::esc($color) . '">' . round($p[2], 2) . $unit . '</text>';
            }
        }

        // Legend
        $lx = $padL + 120;
        $ly = $h - 10;
        foreach ($series as $sr) {
            $color = $sr['color'] ?? '#0284c7';
            $name = $sr['name'] ?? '';
            $svg .= '<rect x="' . $lx . '" y="' . ($ly - 7) . '" width="12" height="4" fill="' . self::esc($color) . '"/>';
            $svg .= '<text x="' . ($lx + 16) . '" y="' . $ly . '" font-family="DejaVu Sans, Arial, sans-serif" font-size="8.2" fill="#1e293b">' . self::esc($name) . '</text>';
            $lx += 130;
        }

        $svg .= '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    private static function shorten(string $text, int $max): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $text));
        if (mb_strlen($text) <= $max) {
            return $text;
        }
        return mb_substr($text, 0, $max - 1) . '…';
    }

    private static function esc(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
