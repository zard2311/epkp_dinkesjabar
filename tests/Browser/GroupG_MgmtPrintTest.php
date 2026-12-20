<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\Concerns\InteractsWithRecommendationWidget;
use Tests\Concerns\InteractsWithReportSave;
use Tests\Concerns\ManagesReportFixture;
use Tests\DuskTestCase;

/**
 * Kelompok G (Klaster 1) — Cetak PDF & Word untuk baris manajemen (FR-MGMT-06)
 *
 * Opsional: validasi rekomendasi manajemen muncul di export.
 * Catatan: blokir cetak hanya memeriksa rekomendasi performance klaster 2–5.
 * Dokumentasi: docs/FUNCTIONAL_TEST_CASES_CLUSTER1_MGMT.md
 * TC.MGMT.PRT.001 – TC.MGMT.PRT.002
 */
class GroupG_MgmtPrintTest extends DuskTestCase
{
    use ManagesReportFixture;
    use InteractsWithRecommendationWidget;
    use InteractsWithReportSave;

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
     * @return Browser
     */
    protected function openReportExportDropdown(Browser $browser)
    {
        $browser->script(
            'window.scrollTo(0, 0);'
            . 'var toggle = document.querySelector("[dusk=\'report-export-group\'] .dropdown-toggle");'
            . 'if (toggle) { toggle.click(); }'
        );

        return $browser->waitFor('@report-export-pdf', 10);
    }

    /**
     * TC.MGMT.PRT.001 — PDF menampilkan rekomendasi manajemen yang tersimpan (positif)
     */
    public function test_tc_mgmt_prt_001_pdf_menampilkan_rekomendasi_manajemen()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id');
        $textareaId = 'textarea-' . $rowId;
        $markerText = 'DUSK_MGMT_PRT_001 marker cetak ' . uniqid();

        $this->fillPerformanceRecommendationsForPrint($assessmentId);

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId, $markerText) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->setTextareaValue($browser, $textareaId, $markerText);
            $this->saveRowRecommendation($browser, $rowId);

            $this->openReportExportDropdown($browser)
                ->click('@report-export-pdf')
                ->waitForText('LAPORAN PENILAIAN KINERJA', 15);

            $browser->assertSee($markerText)
                ->assertSee('Capaian Manajemen');
        });
    }

    /**
     * TC.MGMT.PRT.002 — Link export Word tersedia di dropdown (positif)
     *
     * Catatan: verifikasi binary .docx di headless Chrome tidak reliabel (download file).
     * Backend: php storage/smoke_word_export.php
     */
    public function test_tc_mgmt_prt_002_word_link_tersedia()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->fillPerformanceRecommendationsForPrint($assessmentId);

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);

            $hasMgmtRow = $browser->script(
                'return !!document.querySelector("textarea[id^=\'textarea-management-\']");'
            )[0];
            $this->assertTrue($hasMgmtRow, 'Report harus memiliki baris manajemen Klaster 1.');

            $this->openReportExportDropdown($browser);

            $browser->waitFor('@report-export-word', 10)
                ->assertVisible('@report-export-word');

            $href = $browser->attribute('@report-export-word', 'href');
            $this->assertNotEmpty($href);
            $this->assertStringContainsString('report-word', (string) $href);
            $this->assertStringContainsString('admin/main/assessment', (string) $href);
        });
    }
}
