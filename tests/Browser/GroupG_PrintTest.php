<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\Concerns\ManagesReportFixture;
use Tests\DuskTestCase;

/**
 * Kelompok G — Cetak Laporan PDF & Word
 *
 * Mapping: docs/functional-test-cases-rekomendasi.md
 * TC.PRT.001 – TC.PRT.003
 *
 * Catatan: blokir cetak memeriksa rekomendasi di DB (bukan isian form sementara).
 */
class GroupG_PrintTest extends DuskTestCase
{
    use ManagesReportFixture;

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
     * @param Browser $browser
     * @return void
     */
    protected function assertPrintBlockedIncomplete(Browser $browser)
    {
        $browser->waitForText('Rekomendasi Belum Lengkap', 15)
            ->assertSee('Semua rekomendasi indikator kinerja wajib diisi sebelum mencetak laporan.');

        $this->assertStringContainsString(
            '/admin/main/assessment/report/',
            $browser->driver->getCurrentURL()
        );
    }

    /**
     * @param Browser $browser
     * @param string $fragment
     * @return void
     */
    protected function assertCurrentPathContains(Browser $browser, $fragment)
    {
        $this->assertStringContainsString($fragment, $browser->driver->getCurrentURL());
    }

    /**
     * @param Browser $browser
     * @param string $fragment
     * @return void
     */
    protected function assertCurrentPathDoesNotContain(Browser $browser, $fragment)
    {
        $this->assertStringNotContainsString($fragment, $browser->driver->getCurrentURL());
    }

    /**
     * @param Browser $browser
     * @param int $assessmentId
     * @return void
     */
    protected function assertWordEndpointReturnsDocx(Browser $browser, $assessmentId)
    {
        $wordPath = $this->reportWordPath($assessmentId);

        $info = $browser->script(
            'var xhr = new XMLHttpRequest();'
            . 'xhr.open("GET", ' . json_encode($wordPath) . ', false);'
            . 'xhr.send();'
            . 'return {'
            . '  status: xhr.status,'
            . '  contentType: xhr.getResponseHeader("Content-Type"),'
            . '  disposition: xhr.getResponseHeader("Content-Disposition")'
            . '};'
        )[0];

        $this->assertEquals(200, $info['status']);
        $this->assertStringContainsString('wordprocessingml', strtolower((string) $info['contentType']));
        $this->assertStringContainsString('.docx', strtolower((string) $info['disposition']));
    }

    /**
     * TC.PRT.001 — Cetak laporan ke PDF (positif)
     *
     * @return void
     */
    public function test_tc_prt_001_cetak_ke_pdf()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);

            $this->openReportExportDropdown($browser)
                ->click('@report-export-pdf')
                ->waitForText('LAPORAN PENILAIAN KINERJA', 15);

            $this->assertCurrentPathContains($browser, 'report-download');

            $browser
                ->assertSee('PERIODE: TRIWULAN 4')
                ->assertSee('PKMBLANAKAN_PKP');

            $headers = $browser->script(
                'return Array.from(document.querySelectorAll("thead th"))'
                . '.map(function (el) { return el.textContent.replace(/\\s+/g, " ").trim(); });'
            )[0];

            $this->assertContains('Klaster', $headers);
            $this->assertContains('Hasil verifikasi', $headers);
            $this->assertContains('Rekomendasi', $headers);
        });
    }

    /**
     * TC.PRT.002 — Unduh laporan format Word (positif)
     *
     * @return void
     */
    public function test_tc_prt_002_unduh_word_docx()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->visitReportAsSuperAdmin($browser, $assessmentId);

            $browser->waitFor('.btn-group.noPrint', 10);

            $printGroupHtml = $browser->script(
                'var el = document.querySelector(".btn-group.noPrint");'
                . 'return el ? el.innerHTML : "";'
            )[0];
            $this->assertStringContainsString('report-word', $printGroupHtml);
            $this->assertStringContainsString('report-export-word', $printGroupHtml);

            $this->openReportExportDropdown($browser);
            $browser->waitFor('@report-export-word', 10);

            $this->assertWordEndpointReturnsDocx($browser, $assessmentId);
        });
    }

    /**
     * TC.PRT.003 — Cetak ditolak jika rekomendasi belum lengkap (negatif)
     *
     * @return void
     */
    public function test_tc_prt_003_cetak_ditolak_rekomendasi_kosong()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $performanceIds = $this->reportPerformanceIds($assessmentId);
        $backup = $this->backupRecommendations($performanceIds);

        $this->assertNotEmpty($performanceIds, 'Fixture harus memiliki baris performance cluster 2–5.');

        try {
            $this->clearRecommendations($performanceIds);

            $this->browse(function (Browser $browser) use ($assessmentId) {
                $this->visitReportAsSuperAdmin($browser, $assessmentId);

                $emptyCount = $browser->script(
                    'return Array.from(document.querySelectorAll("textarea[id^=\'textarea-performance-\']"))'
                    . '.filter(function (el) { return el.offsetParent !== null; })'
                    . '.filter(function (el) { return !el.value || !el.value.trim(); })'
                    . '.length;'
                )[0];
                $this->assertGreaterThan(0, $emptyCount, 'Textarea rekomendasi harus kosong di UI.');

                $this->openReportExportDropdown($browser)
                    ->click('@report-export-pdf');
                $this->assertPrintBlockedIncomplete($browser);
                $this->assertCurrentPathDoesNotContain($browser, 'report-download');

                $this->assertWordEndpointBlocked($browser, $assessmentId);
            });
        } finally {
            $this->restoreRecommendations($backup);
        }
    }

    /**
     * @param Browser $browser
     * @param int $assessmentId
     * @return void
     */
    protected function assertWordEndpointBlocked(Browser $browser, $assessmentId)
    {
        $wordPath = $this->reportWordPath($assessmentId);

        $info = $browser->script(
            'var xhr = new XMLHttpRequest();'
            . 'xhr.open("GET", ' . json_encode($wordPath) . ', false);'
            . 'xhr.send();'
            . 'return {'
            . '  status: xhr.status,'
            . '  finalUrl: xhr.responseURL,'
            . '  contentType: xhr.getResponseHeader("Content-Type"),'
            . '  disposition: xhr.getResponseHeader("Content-Disposition")'
            . '};'
        )[0];

        $this->assertStringNotContainsString(
            'wordprocessingml',
            strtolower((string) ($info['contentType'] ?? ''))
        );
        $this->assertTrue(
            empty($info['disposition']) || stripos((string) $info['disposition'], '.docx') === false,
            'Endpoint Word tidak boleh mengembalikan file .docx saat rekomendasi kosong.'
        );
    }
}
