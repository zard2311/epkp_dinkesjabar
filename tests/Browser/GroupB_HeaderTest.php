<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Kelompok B — Header & Keselarasan Periode Triwulan
 *
 * Mapping: docs/functional-test-cases-rekomendasi.md
 * TC.RPT.001 – TC.RPT.004
 */
class GroupB_HeaderTest extends DuskTestCase
{
    /**
     * TC.RPT.001 — Header laporan Triwulan 4 selaras dengan baris list (positif)
     *
     * @return void
     */
    public function test_tc_rpt_001_header_triwulan_4_selaras_dengan_list()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit('/admin/main/assessment')
                ->waitFor("#puskesmas-{$assessmentId}", 15);

            $browser->within("#puskesmas-{$assessmentId}", function (Browser $row) {
                $row->assertSee('Laporan Triwulan 4')
                    ->assertSee('Tahun 2026')
                    ->assertSee('PKMBLANAKAN_PKP')
                    ->assertSee('PKPKSU-03')
                    ->assertSee('Kabupaten Subang');
            });

            $browser->visit($this->reportPath($assessmentId))
                ->waitFor('.report-identity-header', 15)
                ->assertSee('LAPORAN PENILAIAN KINERJA TAHUN 2026')
                ->assertSee('PERIODE: TRIWULAN 4')
                ->assertSee('PKMBLANAKAN_PKP (PKPKSU-03)')
                ->assertSee('Wilayah Kabupaten Subang');
        });
    }

    /**
     * TC.RPT.002 — Target Triwulan 4 sama dengan target tahunan (positif)
     *
     * @return void
     */
    public function test_tc_rpt_002_target_triwulan_4_sama_target_tahunan()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.rec-row', 15)
                ->assertSee('Capaian:')
                ->assertSee('Target:')
                ->assertDontSee('Target Tahunan')
                ->assertDontSee('Target Tw-');
        });
    }

    /**
     * TC.RPT.003 — Target proporsional di Triwulan 1–3 (positif)
     *
     * @return void
     */
    public function test_tc_rpt_003_target_proporsional_triwulan_2()
    {
        $assessmentId = config('dusk.assessment_tw2_proportional_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.rec-row', 15)
                ->assertSee('Capaian:')
                ->assertSee('Target Tw-2:')
                ->assertSee('Target Tahunan:');
        });
    }

    /**
     * TC.RPT.004 — Akses Report dengan ID assessment tidak ada (negatif)
     *
     * @return void
     */
    public function test_tc_rpt_004_report_assessment_tidak_ada_404()
    {
        $missingId = config('dusk.assessment_not_found_id');

        $this->browse(function (Browser $browser) use ($missingId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($missingId))
                ->waitForText('404', 15)
                ->assertSee('Not Found')
                ->assertDontSee('LAPORAN PENILAIAN KINERJA');
        });
    }
}
