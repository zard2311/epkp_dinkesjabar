<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\Concerns\InteractsWithRecommendationWidget;
use Tests\Concerns\ManagesReportFixture;
use Tests\DuskTestCase;

/**
 * Kelompok I — Muat Saran AI Klaster 1 (Manajemen) di halaman Report
 *
 * Metode: TF-IDF retrieval + Rule-Based urgency (skor 0/4/7)
 * Dokumentasi: docs/FUNCTIONAL_TEST_CASES_CLUSTER1_MGMT.md
 * Fixture: php storage/dusk_discover_group_i.php 5633
 * TC.MGMT.AI.001 – TC.MGMT.AI.006
 */
class GroupI_MgmtAiRecommendationTest extends DuskTestCase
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
     * @param string $rowId
     * @param string $expectedUrgency
     * @return void
     */
    protected function assertUrgencyBadgeOnCards(Browser $browser, $rowId, $expectedUrgency)
    {
        $this->clickMuatSaranAi($browser, $rowId);
        $this->waitForRecommendationCards($browser, $rowId);

        $badge = trim($browser->text($this->recWidgetSelector($rowId) . ' [data-rec-urgency-badge]'));
        $this->assertSame(strtoupper($expectedUrgency), strtoupper($badge));
    }

    /**
     * TC.MGMT.AI.001 — Tombol Muat Saran AI Klaster 1 menampilkan kartu TF-IDF
     */
    public function test_tc_mgmt_ai_001_muat_saran_menampilkan_kartu()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id');

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAi($browser, $rowId);
            $this->waitForRecommendationCards($browser, $rowId);

            $browser->assertSee('Gunakan ini')
                ->assertPresent($this->recWidgetSelector($rowId) . ' .rec-widget__card-urgency');
        });
    }

    /**
     * TC.MGMT.AI.002a — Rule-based: skor 0 → urgensi TINGGI
     */
    public function test_tc_mgmt_ai_002a_urgensi_tinggi_skor_0()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id_tinggi');

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->assertUrgencyBadgeOnCards($browser, $rowId, 'TINGGI');
        });
    }

    /**
     * TC.MGMT.AI.002b — Rule-based: skor 4 → urgensi SEDANG
     */
    public function test_tc_mgmt_ai_002b_urgensi_sedang_skor_4()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id_sedang');

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->assertUrgencyBadgeOnCards($browser, $rowId, 'SEDANG');
        });
    }

    /**
     * TC.MGMT.AI.002c — Rule-based: skor 7 → urgensi RENDAH
     */
    public function test_tc_mgmt_ai_002c_urgensi_rendah_skor_7()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id');

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->assertUrgencyBadgeOnCards($browser, $rowId, 'RENDAH');
        });
    }

    /**
     * TC.MGMT.AI.003 — Gunakan Ini mengisi textarea rekomendasi manajemen
     */
    public function test_tc_mgmt_ai_003_gunakan_ini_mengisi_textarea()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id');
        $textarea = '#textarea-' . $rowId;

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textarea) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAi($browser, $rowId);
            $this->waitForRecommendationCards($browser, $rowId);
            $this->clickGunakanIni($browser, $rowId);

            $value = $browser->value($textarea);
            $this->assertNotEmpty($value, 'Textarea manajemen harus terisi setelah Gunakan Ini.');

            $browser->assertMissing($this->recWidgetSelector($rowId) . ' .rec-widget__card')
                ->assertVisible($this->recWidgetSelector($rowId) . ' [data-rec-load]');
        });
    }

    /**
     * TC.MGMT.AI.004 — Muat ulang setelah Gunakan Ini (textarea tetap)
     */
    public function test_tc_mgmt_ai_004_muat_ulang_setelah_gunakan_ini()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id_reload');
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
            $this->assertEquals($savedText, $browser->value($textarea));
        });
    }

    /**
     * TC.MGMT.AI.005 — API management error ditampilkan di widget (negatif)
     */
    public function test_tc_mgmt_ai_005_api_error_ditampilkan()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id');
        $textarea = '#textarea-' . $rowId;

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textarea) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);

            $browser->script(
                'window.__recOrigFetch = window.fetch;'
                . 'window.fetch = function (url, opts) {'
                . '  if (String(url).indexOf("/api/management/") !== -1) {'
                . '    return Promise.reject(new Error("HTTP 500 Internal Server Error"));'
                . '  }'
                . '  return window.__recOrigFetch(url, opts);'
                . '};'
            );

            $valueBefore = $browser->value($textarea);
            $this->clickMuatSaranAi($browser, $rowId, false);
            $browser->waitForText('Gagal memuat rekomendasi', 15);

            $browser->assertSee('Gagal memuat rekomendasi')
                ->assertVisible($this->recWidgetSelector($rowId) . ' [data-rec-retry]');

            $this->assertEquals($valueBefore, $browser->value($textarea));
        });
    }

    /**
     * TC.MGMT.AI.006 — Skip saat artefak TF-IDF hilang (negatif)
     */
    public function test_tc_mgmt_ai_006_skip_tfidf_artifacts_missing()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id');
        $textarea = '#textarea-' . $rowId;
        $skipLabel = 'Artefak TF-IDF belum tersedia';

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textarea, $skipLabel) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);

            $browser->script(
                'window.__recOrigFetch = window.fetch;'
                . 'window.fetch = function (url, opts) {'
                . '  if (String(url).indexOf("/api/management/") !== -1) {'
                . '    return Promise.resolve({'
                . '      ok: true,'
                . '      json: function () {'
                . '        return Promise.resolve({ skipped: true, skip_reason: "TFIDF_ARTIFACTS_MISSING" });'
                . '      }'
                . '    });'
                . '  }'
                . '  return window.__recOrigFetch(url, opts);'
                . '};'
            );

            $valueBefore = $browser->value($textarea);
            $this->clickMuatSaranAi($browser, $rowId, false);
            $browser->waitForText($skipLabel, 15);

            $browser->assertSee($skipLabel)
                ->assertMissing($this->recWidgetSelector($rowId) . ' .rec-widget__card');

            $this->assertEquals($valueBefore, $browser->value($textarea));
        });
    }
}
