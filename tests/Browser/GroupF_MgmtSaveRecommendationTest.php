<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\Concerns\InteractsWithRecommendationWidget;
use Tests\Concerns\InteractsWithReportSave;
use Tests\Concerns\ManagesReportFixture;
use Tests\DuskTestCase;

/**
 * Kelompok F (Klaster 1) — Isi, Edit, dan Simpan Rekomendasi Manajemen (FR-MGMT-05)
 *
 * Melengkapi alur setelah "Gunakan Ini" dari Kelompok I.
 * Dokumentasi: docs/FUNCTIONAL_TEST_CASES_CLUSTER1_MGMT.md
 * TC.MGMT.SAVE.001 – TC.MGMT.SAVE.004
 */
class GroupF_MgmtSaveRecommendationTest extends DuskTestCase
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
     * @param string $rowId
     * @return void
     */
    protected function clickMuatSaranAndGunakanIni(Browser $browser, $rowId)
    {
        $this->clickMuatSaranAi($browser, $rowId);
        $this->waitForRecommendationCards($browser, $rowId);
        $this->clickGunakanIni($browser, $rowId);
    }

    /**
     * TC.MGMT.SAVE.001 — Isi rekomendasi manajemen manual tanpa AI (positif)
     */
    public function test_tc_mgmt_save_001_isi_manual_tanpa_ai()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id');
        $textareaId = 'textarea-' . $rowId;
        $manualText = 'DUSK_MGMT_SAVE_001 manual tanpa AI ' . uniqid();

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId, $manualText) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->setTextareaValue($browser, $textareaId, $manualText);
            $this->saveRowRecommendation($browser, $rowId);

            $browser->visit($this->reportPath($assessmentId))
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($manualText, $browser->value('#' . $textareaId));
        });
    }

    /**
     * TC.MGMT.SAVE.002 — Edit rekomendasi setelah Gunakan Ini lalu simpan (positif)
     */
    public function test_tc_mgmt_save_002_edit_setelah_gunakan_ini()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id_reload');
        $textareaId = 'textarea-' . $rowId;
        $editedText = 'DUSK_MGMT_SAVE_002 diedit setelah AI ' . uniqid();

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId, $editedText) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAndGunakanIni($browser, $rowId);
            $this->waitForPerRowSaved($browser, $rowId);
            $this->setTextareaValue($browser, $textareaId, $editedText);
            $this->saveRowRecommendation($browser, $rowId);

            $browser->visit($this->reportPath($assessmentId))
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($editedText, $browser->value('#' . $textareaId));
        });
    }

    /**
     * TC.MGMT.SAVE.003 — Autosave setelah Gunakan Ini (positif)
     */
    public function test_tc_mgmt_save_003_persistensi_gunakan_ini_autosave()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id_reload');
        $textareaId = 'textarea-' . $rowId;

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAndGunakanIni($browser, $rowId);
            $this->waitForPerRowSaved($browser, $rowId);

            $aiText = $browser->value('#' . $textareaId);
            $this->assertNotEmpty($aiText);

            $browser->visit($this->reportPath($assessmentId))
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($aiText, $browser->value('#' . $textareaId));
        });
    }

    /**
     * TC.MGMT.SAVE.004 — Persistensi setelah keluar dan masuk kembali (positif)
     */
    public function test_tc_mgmt_save_004_persistensi_setelah_keluar_masuk()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.mgmt_ai_row_id');
        $textareaId = 'textarea-' . $rowId;
        $manualText = 'DUSK_MGMT_SAVE_004 persistensi ' . uniqid();

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId, $manualText) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->setTextareaValue($browser, $textareaId, $manualText);
            $this->saveRowRecommendation($browser, $rowId);

            $browser->click('@report-back-btn')
                ->waitFor('#book-table', 15)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($manualText, $browser->value('#' . $textareaId));
        });
    }
}
