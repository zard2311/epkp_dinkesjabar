<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Kelompok A — Navigasi ke Halaman Report
 *
 * Mapping: docs/functional-test-cases-rekomendasi.md
 * TC.NAV.001 – TC.NAV.004
 */
class GroupA_NavigationTest extends DuskTestCase
{
    /**
     * TC.NAV.001 — Akses menu Report dari list penilaian (positif)
     *
     * @return void
     */
    public function test_tc_nav_001_akses_menu_report_dari_list()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit('/admin/main/assessment')
                ->waitFor('#book-table', 15)
                ->assertSee('Penilaian Kinerja Puskesmas')
                ->assertPresent("#puskesmas-{$assessmentId}");

            $browser->within("#puskesmas-{$assessmentId}", function (Browser $row) {
                $row->click('.dropdown > a.btn')
                    ->pause(500)
                    ->clickLink('Report');
            });

            $browser->waitForText('LAPORAN PENILAIAN KINERJA', 15)
                ->assertPathBeginsWith('/admin/main/assessment/report/');
        });
    }

    /**
     * TC.NAV.002 — Tombol Kembali dari halaman Report (positif)
     *
     * @return void
     */
    public function test_tc_nav_002_tombol_kembali_dari_report()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitForText('LAPORAN PENILAIAN KINERJA', 15)
                ->click('@report-back-btn')
                ->waitFor('#book-table', 15)
                ->assertPathIs('/admin/main/assessment')
                ->assertSee('Penilaian Kinerja Puskesmas');
        });
    }

    /**
     * TC.NAV.003 — Report tanpa indikator gagal tetap terbuka (positif)
     *
     * @return void
     */
    public function test_tc_nav_003_report_tanpa_indikator_gagal_tetap_terbuka()
    {
        $assessmentId = config('dusk.assessment_empty_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitForText('LAPORAN PENILAIAN KINERJA', 15)
                ->assertSee('Tidak ada data indikator yang sesuai dengan filter.')
                ->assertSee('Ekspor');
        });
    }

    /**
     * TC.NAV.004 — Role Puskesmas read-only di Report (negatif)
     *
     * @return void
     */
    public function test_tc_nav_004_puskesmas_read_only_di_report()
    {
        $assessmentId = config('dusk.puskesmas_assessment_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsPuskesmas($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitForText('LAPORAN PENILAIAN KINERJA', 15)
                ->assertDontSee('Muat Saran AI')
                ->assertMissing('button[type="submit"].btn-success')
                ->assertMissing('textarea.only-screen');
        });
    }
}
