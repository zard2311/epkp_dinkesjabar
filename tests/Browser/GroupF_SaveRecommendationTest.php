<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\Concerns\InteractsWithRecommendationWidget;
use Tests\Concerns\ManagesReportFixture;
use Tests\DuskTestCase;

/**
 * Kelompok F — Isi, Edit, dan Simpan Rekomendasi (FR-05)
 *
 * Mapping: docs/functional-test-cases-rekomendasi.md
 * TC.SAVE.001 – TC.SAVE.006
 *
 * Catatan: rekomendasi per indikator disimpan via AJAX (autosave / tombol Simpan per baris).
 * Tombol simpan global hanya untuk metadata laporan + sinkronisasi form; tidak wajib semua terisi.
 */
class GroupF_SaveRecommendationTest extends DuskTestCase
{
    use ManagesReportFixture;
    use InteractsWithRecommendationWidget;

    /** @var string */
    protected $fillerText = 'DUSK filler rekomendasi wajib';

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
        $browser = $this->actingAsSuperAdmin($browser)
            ->visit($this->reportPath($assessmentId))
            ->waitFor('.rec-row', 15);

        $this->dismissSwalIfPresent($browser);

        return $browser;
    }

    /**
     * @param Browser $browser
     * @param string|null $exceptTextareaId
     * @param string|null $value
     * @return void
     */
    protected function fillPerformanceTextareas(Browser $browser, $exceptTextareaId = null, $value = null)
    {
        $value = $value ?? $this->fillerText;
        $browser->script(
            'var filler = ' . json_encode($value) . ';'
            . 'var exceptId = ' . json_encode($exceptTextareaId) . ';'
            . 'document.querySelectorAll("textarea[id^=\'textarea-performance-\']").forEach(function (el) {'
            . 'if (exceptId && el.id === exceptId) { return; }'
            . 'if (!el.value || !el.value.trim()) { el.value = filler; }'
            . '});'
        );
    }

    /**
     * @param Browser $browser
     * @return void
     */
    protected function fillAllPerformanceTextareas(Browser $browser)
    {
        $browser->script(
            'var filler = ' . json_encode($this->fillerText) . ';'
            . 'document.querySelectorAll("textarea[id^=\'textarea-performance-\']").forEach(function (el) {'
            . 'el.value = filler;'
            . '});'
        );
    }

    /**
     * @param Browser $browser
     * @param string $textareaId
     * @param string $text
     * @return void
     */
    protected function scrollAndTypeInTextarea(Browser $browser, $textareaId, $text)
    {
        $selector = '#' . $textareaId;
        $browser->script(
            'var el = document.querySelector(' . json_encode($selector) . ');'
            . 'if (el) { el.scrollIntoView({block: "center"}); }'
        );
        $browser->pause(300)
            ->clear($selector)
            ->type($selector, $text);
    }

    /**
     * @param Browser $browser
     * @param string $rowId
     * @return void
     */
    protected function waitForPerRowSaved(Browser $browser, $rowId)
    {
        for ($i = 0; $i < 20; $i++) {
            $saved = $browser->script(
                'var el = document.querySelector(".rec-save-status-' . $rowId . '");'
                . 'return el && el.textContent.indexOf("Tersimpan") !== -1;'
            )[0];
            if ($saved) {
                return;
            }
            $browser->pause(300);
        }

        $this->fail('Status simpan per baris belum menampilkan Tersimpan untuk ' . $rowId);
    }

    /**
     * @param Browser $browser
     * @return void
     */
    protected function clickSimpan(Browser $browser)
    {
        $this->dismissSwalIfPresent($browser);
        $browser->press('@report-save-btn')
            ->pause(500);
    }

    /**
     * Tunggu autosave selesai (debounce + blur) sampai status Tersimpan.
     *
     * @param Browser $browser
     * @param string $rowId
     * @return void
     */
    protected function saveRowRecommendation(Browser $browser, $rowId)
    {
        $textareaId = 'textarea-' . $rowId;
        $browser->script(
            'var el = document.querySelector(' . json_encode('#' . $textareaId) . ');'
            . 'if (el) { el.blur(); }'
        );
        $this->waitForPerRowSaved($browser, $rowId);
    }

    /**
     * @param Browser $browser
     * @return void
     */
    protected function assertSaveSuccess(Browser $browser)
    {
        $browser->waitForText('Update Report Berhasil Tersimpan', 20)
            ->assertSee('Update Report Berhasil Tersimpan');
    }

    /**
     * @param Browser $browser
     * @return void
     */
    protected function assertSaveBlockedIncomplete(Browser $browser)
    {
        $browser->waitForText('Rekomendasi Belum Lengkap', 15)
            ->assertPathBeginsWith('/admin/main/assessment/report/');
    }

    /**
     * @param Browser $browser
     * @param string $rowId
     * @return void
     */
    protected function loadAiCardsOnly(Browser $browser, $rowId)
    {
        $this->dismissSwalIfPresent($browser);
        $this->clickMuatSaranAi($browser, $rowId);
        $this->waitForRecommendationCards($browser, $rowId);
        $browser->pause(500);
    }

    /**
     * @param Browser $browser
     * @return void
     */
    protected function dismissSwalIfPresent(Browser $browser)
    {
        $hasSwal = $browser->script('return !!document.querySelector(".swal-button");')[0];
        if ($hasSwal) {
            $browser->script('var b = document.querySelector(".swal-button"); if (b) { b.click(); }');
            $browser->pause(400);
        }
    }

    /**
     * @param Browser $browser
     * @param string $rowId
     * @return void
     */
    protected function clickMuatSaranAndGunakanIni(Browser $browser, $rowId)
    {
        $this->loadAiCardsOnly($browser, $rowId);
        $this->clickGunakanIni($browser, $rowId);
    }

    /**
     * TC.SAVE.001 — Isi rekomendasi manual tanpa AI (positif)
     *
     * @return void
     */
    public function test_tc_save_001_isi_manual_tanpa_ai()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id');
        $textareaId = 'textarea-' . $rowId;
        $manualText = 'DUSK_SAVE_001 manual tanpa AI ' . uniqid();

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId, $manualText) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->scrollAndTypeInTextarea($browser, $textareaId, $manualText);
            $this->saveRowRecommendation($browser, $rowId);

            $browser->refresh()
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($manualText, $browser->value('#' . $textareaId));
        });
    }

    /**
     * TC.SAVE.002 — Edit rekomendasi setelah Gunakan Ini lalu Simpan (positif)
     *
     * @return void
     */
    public function test_tc_save_002_edit_setelah_gunakan_ini()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id_reload');
        $textareaId = 'textarea-' . $rowId;
        $editedText = 'DUSK_SAVE_002 diedit setelah AI ' . uniqid();

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId, $editedText) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAndGunakanIni($browser, $rowId);
            $this->scrollAndTypeInTextarea($browser, $textareaId, $editedText);
            $this->saveRowRecommendation($browser, $rowId);

            $browser->refresh()
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($editedText, $browser->value('#' . $textareaId));
        });
    }

    /**
     * TC.SAVE.003 — Tidak pakai saran AI, isi manual berbeda (positif)
     *
     * @return void
     */
    public function test_tc_save_003_manual_tanpa_gunakan_ini()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = 'performance-693178';
        $textareaId = 'textarea-' . $rowId;
        $manualText = 'DUSK_SAVE_003 manual tanpa Gunakan Ini ' . uniqid();

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId, $manualText) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->loadAiCardsOnly($browser, $rowId);

            $hasGunakanIni = $browser->script(
                'return !!document.querySelector(' . json_encode($this->recWidgetSelector($rowId) . ' .rec-widget__card-use') . ');'
            )[0];
            $this->assertTrue($hasGunakanIni, 'Kartu AI harus menampilkan tombol Gunakan Ini.');

            $this->scrollAndTypeInTextarea($browser, $textareaId, $manualText);
            $this->saveRowRecommendation($browser, $rowId);

            $browser->refresh()
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($manualText, $browser->value('#' . $textareaId));
        });
    }

    /**
     * TC.SAVE.004 — Persistensi setelah keluar dan masuk kembali (positif)
     *
     * @return void
     */
    public function test_tc_save_004_persistensi_setelah_keluar_masuk()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id');
        $textareaId = 'textarea-' . $rowId;
        $manualText = 'DUSK_SAVE_004 persistensi ' . uniqid();

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId, $manualText) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->scrollAndTypeInTextarea($browser, $textareaId, $manualText);
            $this->saveRowRecommendation($browser, $rowId);

            $browser->click('@report-back-btn')
                ->waitFor('#book-table', 15)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($manualText, $browser->value('#' . $textareaId));
        });
    }

    /**
     * TC.SAVE.005 — Persistensi setelah Gunakan Ini tanpa klik Simpan (positif)
     *
     * @return void
     */
    public function test_tc_save_005_persistensi_gunakan_ini_tanpa_simpan()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id_reload');
        $textareaId = 'textarea-' . $rowId;

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);
            $this->clickMuatSaranAndGunakanIni($browser, $rowId);
            $this->waitForPerRowSaved($browser, $rowId);

            $aiText = $browser->value('#' . $textareaId);
            $this->assertNotEmpty($aiText);

            $browser->click('@report-back-btn')
                ->waitFor('#book-table', 15)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($aiText, $browser->value('#' . $textareaId));
        });
    }

    /**
     * TC.SAVE.006 — Simpan parsial: hanya satu indikator cukup, tanpa wajib isi semua (positif)
     *
     * @return void
     */
    public function test_tc_save_006_simpan_parsial_satu_indikator()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $rowId = config('dusk.ai_row_id_timeout');
        $textareaId = 'textarea-' . $rowId;
        $manualText = 'DUSK_SAVE_006 parsial ' . uniqid();

        $this->browse(function (Browser $browser) use ($assessmentId, $rowId, $textareaId, $manualText) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);

            $this->scrollAndTypeInTextarea($browser, $textareaId, $manualText);
            $this->saveRowRecommendation($browser, $rowId);

            $browser->refresh()
                ->waitFor('#' . $textareaId, 15);

            $this->assertEquals($manualText, $browser->value('#' . $textareaId));
        });
    }
}
