<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\Concerns\InteractsWithRecommendationWidget;
use Tests\Concerns\ManagesReportFixture;
use Tests\DuskTestCase;

/**
 * Kelompok E — Muat Saran AI & Kartu Rekomendasi (FR-02, FR-04)
 *
 * Mapping: docs/functional-test-cases-rekomendasi.md
 * TC.AI.001 – TC.AI.005
 *
 * Fixture: `php storage/dusk_discover_group_e.php 5633`
 */
class GroupE_AiRecommendationTest extends DuskTestCase
{
    use ManagesReportFixture;
    use InteractsWithRecommendationWidget;

    public function setUp(): void
    {
        parent::setUp();
        $this->backupReportRecommendations();
    }

    public function tearDown(): void
    {
        $this->restoreReportRecommendations();
        parent::tearDown();
    }

    /**
     * @param Browser $browser
     * @param int $assessmentId
     * @return Browser
     */
    protected function visitReportAsSuperAdmin(Browser $browser, $assessmentId)
    {
        return $this->actingAsSuperAdmin($browser)
            ->visit($this->reportPath($assessmentId))
            ->waitFor('.rec-row', 15);
    }

    /**
     * TC.AI.001 — Muat Saran AI menampilkan kartu rekomendasi (positif)
     *
     * @return void
     */
    public function test_tc_ai_001_muat_saran_ai_menampilkan_kartu()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id');

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAi($browser, $rowId);
            $this->waitForRecommendationCards($browser, $rowId);

            $browser->assertSee('Gunakan ini')
                ->assertPresent($this->recWidgetSelector($rowId) . ' .rec-widget__card-urgency');
        });
    }

    /**
     * TC.AI.002 — Badge urgensi Fuzzy Logic di kartu saran (positif)
     *
     * @return void
     */
    public function test_tc_ai_002_badge_urgensi_fuzzy_logic()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id');

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAi($browser, $rowId);
            $this->waitForRecommendationCards($browser, $rowId);

            $badge = $browser->text($this->recWidgetSelector($rowId) . ' [data-rec-urgency-badge]');
            $this->assertRegExp('/^(TINGGI|SEDANG|RENDAH)$/i', trim($badge));
        });
    }

    /**
     * TC.AI.003 — Gunakan Ini mengisi textarea dan menutup kartu (positif)
     *
     * @return void
     */
    public function test_tc_ai_003_gunakan_ini_mengisi_textarea()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id');
        $textarea = '#textarea-' . $rowId;

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textarea) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAi($browser, $rowId);
            $this->waitForRecommendationCards($browser, $rowId);
            $this->clickGunakanIni($browser, $rowId);

            $value = $browser->value($textarea);
            $this->assertNotEmpty($value, 'Textarea harus terisi setelah Gunakan Ini.');

            $browser->assertMissing($this->recWidgetSelector($rowId) . ' .rec-widget__card')
                ->assertVisible($this->recWidgetSelector($rowId) . ' [data-rec-load]');
        });
    }

    /**
     * TC.AI.004 — Muat Saran AI dapat diklik ulang setelah Gunakan Ini (positif)
     *
     * @return void
     */
    public function test_tc_ai_004_muat_saran_ai_dapat_diklik_ulang()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id_reload');
        $textarea = '#textarea-' . $rowId;

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textarea) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAi($browser, $rowId);
            $this->waitForRecommendationCards($browser, $rowId);
            $this->clickGunakanIni($browser, $rowId);

            $savedText = $browser->value($textarea);
            $this->assertNotEmpty($savedText);

            $this->clickMuatSaranAi($browser, $rowId);
            $this->waitForRecommendationCards($browser, $rowId);

            $browser->assertSee('Gunakan ini');
            $this->assertEquals($savedText, $browser->value($textarea), 'Textarea tetap berisi teks sebelumnya.');
        });
    }

    /**
     * TC.AI.005 — Muat Saran AI gagal saat API error (negatif)
     *
     * @return void
     */
    public function test_tc_ai_005_muat_saran_ai_timeout()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id_timeout');
        $textarea = '#textarea-' . $rowId;
        $timeoutMsg = 'Permintaan melebihi batas waktu (60 detik)';

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textarea, $timeoutMsg) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);

            $browser->script(
                'window.__recOrigFetch = window.fetch;'
                . 'window.fetch = function (url, opts) {'
                . '  if (String(url).indexOf("/api/recommendations/") !== -1) {'
                . '    return Promise.reject(new Error(' . json_encode($timeoutMsg) . '));'
                . '  }'
                . '  return window.__recOrigFetch(url, opts);'
                . '};'
            );

            $valueBefore = $browser->value($textarea);

            $this->clickMuatSaranAi($browser, $rowId);
            $browser->waitForText($timeoutMsg, 15);

            $browser->assertSee($timeoutMsg)
                ->assertMissing($this->recWidgetSelector($rowId) . ' .rec-widget__card')
                ->assertVisible($this->recWidgetSelector($rowId) . ' [data-rec-retry]');

            $this->assertEquals(
                $valueBefore,
                $browser->value($textarea),
                'Textarea tidak boleh berubah otomatis saat error.'
            );
        });
    }
}
