<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Kelompok D — Filter Klaster & Pencarian
 *
 * Mapping: docs/functional-test-cases-rekomendasi.md
 * TC.FLT.001 – TC.FLT.004
 *
 * Fixture: assessment #5633 — `php storage/dusk_discover_group_d.php 5633`
 */
class GroupD_FilterTest extends DuskTestCase
{
    /** @var string */
    protected $searchKeyword = 'Usia Dewasa';

    /** @var string */
    protected $searchNoMatch = 'ZZZ_DUSK_TIDAK_ADA_KATEGORI';

    /**
     * @param Browser $browser
     * @return int
     */
    protected function countVisibleRecRows(Browser $browser)
    {
        return (int) $browser->script(
            'var n = 0;'
            . 'document.querySelectorAll(".rec-row").forEach(function (row) {'
            . 'if (row.offsetParent !== null) { n++; }'
            . '});'
            . 'return n;'
        )[0];
    }

    /**
     * @param Browser $browser
     * @return array
     */
    protected function visibleClusterLabels(Browser $browser)
    {
        return $browser->script(
            'var labels = [];'
            . 'document.querySelectorAll(".rec-row").forEach(function (row) {'
            . 'if (row.offsetParent === null) { return; }'
            . 'var cell = row.querySelector(".col-klaster");'
            . 'if (cell) { labels.push(cell.innerText.trim()); }'
            . '});'
            . 'return labels;'
        )[0];
    }

    /**
     * @param Browser $browser
     * @return void
     */
    protected function scrollToRecommendationTable(Browser $browser)
    {
        $browser->script(
            'document.querySelector(".table-rekom") && document.querySelector(".table-rekom").scrollIntoView({block: "start"});'
        );
        $browser->pause(300);
    }

    /**
     * TC.FLT.001 — Dropdown klaster hanya opsi yang punya masalah (positif)
     *
     * @return void
     */
    public function test_tc_flt_001_dropdown_klaster_hanya_yang_bermasalah()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.report-cluster-filter', 15);

            $options = $browser->script(
                'return Array.from(document.querySelector(".report-cluster-filter").options)'
                . '.map(function (o) { return o.text.trim(); });'
            )[0];

            $this->assertContains('Semua Klaster', $options);
            $this->assertContains('Klaster 2', $options);
            $this->assertContains('Klaster 5', $options);
            $this->assertNotContains('Klaster 6', $options);

            foreach ($options as $label) {
                if ($label === 'Semua Klaster') {
                    continue;
                }
                $this->assertRegExp('/^Klaster \d+$/', $label);
            }
        });
    }

    /**
     * TC.FLT.002 — Filter klaster menyaring baris tanpa reload (positif)
     *
     * @return void
     */
    public function test_tc_flt_002_filter_klaster_menyaring_baris()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.rec-row', 15);

            $this->scrollToRecommendationTable($browser);

            $totalVisible = $this->countVisibleRecRows($browser);
            $this->assertGreaterThan(0, $totalVisible);

            $browser->select('.report-cluster-filter', '2')
                ->pause(400);

            $visible = $this->countVisibleRecRows($browser);
            $labels = $this->visibleClusterLabels($browser);

            $this->assertGreaterThan(0, $visible);
            $this->assertLessThan($totalVisible, $visible);
            $this->assertNotEmpty($labels);

            foreach ($labels as $label) {
                $this->assertEquals('Klaster 2', $label);
            }
        });
    }

    /**
     * TC.FLT.003 — Search bar Cari Kategori-Sub Kategori (positif)
     *
     * @return void
     */
    public function test_tc_flt_003_search_bar_kategori_sub_kategori()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $keyword = $this->searchKeyword;

        $this->browse(function (Browser $browser) use ($assessmentId, $keyword) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.report-search-input', 15)
                ->waitFor('.rec-row', 15);

            $this->scrollToRecommendationTable($browser);

            $before = $this->countVisibleRecRows($browser);

            $browser->type('.report-search-input', $keyword)
                ->pause(400);

            $visible = $this->countVisibleRecRows($browser);
            $this->assertGreaterThan(0, $visible);
            $this->assertLessThan($before, $visible, 'Pencarian harus mengurangi jumlah baris terlihat.');

            $hasKeyword = $browser->script(
                'var keyword = ' . json_encode(strtolower($keyword)) . ';'
                . 'var found = false;'
                . 'document.querySelectorAll(".rec-row").forEach(function (row) {'
                . 'if (row.offsetParent === null) { return; }'
                . 'if (row.innerText.toLowerCase().indexOf(keyword) !== -1) { found = true; }'
                . '});'
                . 'return found;'
            )[0];

            $this->assertTrue($hasKeyword, 'Baris terfilter harus mengandung kata kunci pencarian.');
        });
    }

    /**
     * TC.FLT.004 — Pesan kosong saat filter tidak cocok (negatif)
     *
     * @return void
     */
    public function test_tc_flt_004_pesan_kosong_saat_filter_tidak_cocok()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $keyword = $this->searchNoMatch;

        $this->browse(function (Browser $browser) use ($assessmentId, $keyword) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.report-search-input', 15)
                ->waitFor('.rec-row', 15);

            $this->scrollToRecommendationTable($browser);

            $browser->type('.report-search-input', $keyword)
                ->pause(400);

            $this->assertEquals(0, $this->countVisibleRecRows($browser));

            $hintVisible = $browser->script(
                'var hint = document.querySelector("#rec-no-result-hint");'
                . 'return hint ? (hint.offsetParent !== null) : false;'
            )[0];

            $this->assertTrue($hintVisible, 'Pesan filter kosong harus terlihat.');
            $browser->assertSee('Tidak ada data indikator yang sesuai dengan filter.');
        });
    }
}
