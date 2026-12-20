<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Kelompok C — Daftar Indikator di Bawah Target & Kolom Klaster (FR-01)
 *
 * Mapping: docs/functional-test-cases-rekomendasi.md
 * TC.LIST.001 – TC.LIST.004
 *
 * Fixture: assessment #5633 (PKMBLANAKAN Tw4 2026) — jalankan
 * `php storage/dusk_discover_group_c.php 5633` untuk refresh sample teks.
 */
class GroupC_ListTest extends DuskTestCase
{
    /**
     * TC.LIST.001 — Hanya indikator gagal tervalidasi yang muncul (positif)
     *
     * @return void
     */
    public function test_tc_list_001_hanya_indikator_gagal_tervalidasi()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.rec-row', 15)
                ->assertSee('Persentase bayi usia kurang dari 6 bulan mendapat ASI eksklusif')
                ->assertDontSee('Persentase Antenatal Care ANC 6 kali');
        });
    }

    /**
     * TC.LIST.002 — Kolom KLASTER menampilkan label klaster benar (positif)
     *
     * @return void
     */
    public function test_tc_list_002_kolom_klaster_menampilkan_label()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.rec-row', 15)
                ->assertSee('Klaster 2')
                ->assertSee('Klaster 5');
        });
    }

    /**
     * TC.LIST.003 — Kolom No dan Kategori-Sub Kategori (positif)
     *
     * @return void
     */
    public function test_tc_list_003_kolom_no_dan_kategori_sub_kategori()
    {
        $assessmentId = config('dusk.assessment_with_report_id');
        $categoryName = 'Balita dan Anak Pra-Sekolah';

        $this->browse(function (Browser $browser) use ($assessmentId, $categoryName) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.rec-row', 15)
                ->assertSee($categoryName)
                ->assertSee('Bayi, Balita dan anak Pra sekolah')
                ->assertSee('Persentase bayi usia kurang dari 6 bulan mendapat ASI eksklusif');

            $browser->script('document.querySelector(".table-rekom") && document.querySelector(".table-rekom").scrollIntoView({block: "start"});');
            $browser->pause(300);

            $noText = $browser->script(
                'var category = ' . json_encode($categoryName) . ';'
                . 'var cells = document.querySelectorAll("td.col-kategori");'
                . 'for (var i = 0; i < cells.length; i++) {'
                . 'if (cells[i].innerText.indexOf(category) === -1) { continue; }'
                . 'var row = cells[i].closest("tr");'
                . 'if (!row) { continue; }'
                . 'var noCell = row.querySelector("td.col-no");'
                . 'return noCell ? noCell.innerText.trim() : null;'
                . '}'
                . 'return null;'
            )[0];

            $this->assertNotEmpty(
                $noText,
                'Kolom No tidak ditemukan pada baris kategori: ' . $categoryName
            );
            $this->assertRegExp('/^\d+(\.\d+)+$/', $noText, 'Kolom No harus format hierarki (mis. 4.6.1).');
        });
    }

    /**
     * TC.LIST.004 — Indikator belum divalidasi tidak muncul (negatif)
     *
     * @return void
     */
    public function test_tc_list_004_indikator_belum_divalidasi_tidak_muncul()
    {
        $assessmentId = config('dusk.assessment_with_report_id');

        $this->browse(function (Browser $browser) use ($assessmentId) {
            $this->actingAsSuperAdmin($browser)
                ->visit($this->reportPath($assessmentId))
                ->waitFor('.rec-row', 15)
                ->assertDontSee('Persentase remaja putri mengonsumsi Tablet Tambah Darah');
        });
    }
}
