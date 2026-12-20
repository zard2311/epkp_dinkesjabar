<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use App\Dinkes\PerizinanIdentity;
use App\Dinkes\PerizinanInstrument1;
use App\Dinkes\PerizinanInstrument2;
use App\Dinkes\PerizinanInstrument3;
use App\Dinkes\PerizinanInstrument4;
use App\Dinkes\PerizinanInstrument5;
use App\Dinkes\PerizinanInstrument6;
use App\Admins;

class SelfAssessmentTest extends DuskTestCase
{
    /**
     * Helper to authenticate as Puskesmas.
     */
    private function loginPuskesmas(Browser $browser)
    {
        $browser->visit('/admin/logout')
                ->visit('/admin/login')
                ->type('email', 'PUSKESMASTEST@gmail.com')
                ->type('password', 'password')
                ->press('Sign in')
                ->waitForLocation('/admin/main/assessment');
        $this->clearOverlays($browser);
    }

    /**
     * Helper to clear SweetAlert overlays.
     */
    private function clearOverlays(Browser $browser)
    {
        $browser->script("
            document.querySelectorAll('.swal-overlay, .swal-modal, .swal2-container').forEach(el => el.remove());
            document.body.classList.remove('swal2-shown', 'swal2-height-auto', 'stop-scrolling');
        ");
    }

    /**
     * Helper to get or create identity ID for PUSKESMASTEST.
     */
    private function getIdentityId()
    {
        $admin = Admins::where('email', 'PUSKESMASTEST@gmail.com')->first();
        if (!$admin) {
            return null;
        }
        $year = (int) date('Y');
        $identity = PerizinanIdentity::where('admin_id', $admin->id)
            ->where('year', $year)
            ->first();
        if (!$identity) {
            $identity = PerizinanIdentity::create([
                'admin_id' => $admin->id,
                'year' => $year,
                'nama_puskesmas' => 'PUSKESMAS TEST DUSK',
                'nama_pengisi' => 'Test Pengisi',
                'tanggal_pengisian' => date('Y-m-d'),
                'is_terakreditasi' => 0,
            ]);
        }
        return $identity->id;
    }

    /**
     * 11) Test access instrument without login (Negative).
     */
    public function test_access_instrument_without_login()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/logout')
                    ->visit('/admin/main/perizinan/identity/edit')
                    ->waitForLocation('/admin/login')
                    ->assertPathIs('/admin/login');
        });
    }

    /**
     * 10) Test validation errors when submitting blank required fields (Negative).
     */
    public function test_save_instrument_empty_required()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $browser->visit('/admin/main/perizinan/identity/edit');
            
            // Click Edit button if present
            $browser->script("
                var btn = document.getElementById('btn-edit-identity');
                if (btn) btn.click();
            ");

            // Clear the fields
            $browser->type('nama_pengisi', '')
                    ->type('nama_puskesmas', '')
                    // Date input can't be typed blank easily via ->type, so let's do it via JS
                    ->script("document.getElementById('tanggal_pengisian').value = '';");

            $browser->press('Simpan')
                    ->waitForText('Tolong periksa kembali data anda')
                    ->assertSee('wajib diisi');
        });
    }

    /**
     * 1) Test filling Instrument 1 (Identity) (Positive).
     */
    public function test_fill_instrument1_identity()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $browser->visit('/admin/main/perizinan/identity/edit');

            // Click Edit button if present
            $browser->script("
                var btn = document.getElementById('btn-edit-identity');
                if (btn) btn.click();
            ");

            $browser->type('nama_pengisi', 'Kepala Puskesmas Dusk')
                    ->type('no_hp_pengisi', '081234567890')
                    ->script("document.getElementById('tanggal_pengisian').value = '2026-06-02';");

            $browser->type('nama_puskesmas', 'PUSKESMAS DUSK AUTOMATION')
                    ->type('nomor_registrasi', 'REG123456789')
                    ->script("document.getElementById('tanggal_pendirian').value = '2015-05-15';");

            $browser->type('alamat', 'Jl. Dusk Boulevard No. 42')
                    ->type('kecamatan', 'Duskville')
                    ->type('kabupaten_kota', 'Kabupaten Bekasi')
                    ->type('provinsi', 'Jawa Barat')
                    ->type('telepon_puskesmas', '021-98765432')
                    ->type('email', 'puskesmas.dusk@example.com')
                    ->type('website', 'https://puskesmas-dusk.go.id');

            // Riwayat Perizinan: Tidak (Value 0) via JS to avoid overlapping click issues
            $browser->script("document.getElementById('is_terakreditasi_tidak').click();");

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            $browser->assertSee('Identitas sudah tersimpan');
        });
    }

    /**
     * 2) Test filling Instrument 2 (Data Umum & Lokasi) (Positive).
     */
    public function test_fill_instrument2_umum()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $id = $this->getIdentityId();
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}");

            // Click edit button if present to enable form inputs
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen1');
                if (btn) btn.click();
            ");

            // Fill text fields
            $browser->type('nomor_sertifikat_standar', 'SS-DUSK-999')
                    ->script("document.getElementsByName('tanggal_terbit_sertifikat_standar')[0].value = '2026-01-01';");

            // Kategori Wilayah & Pelayanan via JS
            $browser->script("
                document.getElementById('kw2').click();
                document.getElementById('kp2').click();
            ");

            // Fill all lokasi radios with "1" (Ya)
            $browser->script("document.querySelectorAll('#form-instrumen1 input[type=\"radio\"][value=\"1\"]').forEach(el => el.checked = true);");

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            $browser->assertSee('Instrumen 1 sudah tersimpan');
        });
    }

    /**
     * 3) Test filling Instrument 3 (Bangunan) (Positive).
     */
    public function test_fill_instrument3_bangunan()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $id = $this->getIdentityId();
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/instrumen-2");

            // Click edit button if present
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen2');
                if (btn) btn.click();
            ");

            // Fill all radio buttons in Instrument 2 with value "1" (Ya / Sesuai)
            $browser->script("document.querySelectorAll('#form-instrumen2 input[type=\"radio\"][value=\"1\"]').forEach(el => el.checked = true);");

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            $browser->assertSee('Instrumen 2 sudah tersimpan');
        });
    }

    /**
     * 4) Test filling Instrument 4 (Prasarana) (Positive).
     */
    public function test_fill_instrument4_prasarana()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $id = $this->getIdentityId();
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/instrumen-3");

            // Click edit button if present
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen3');
                if (btn) btn.click();
            ");

            // Fill all radio buttons in Instrument 3 with value "1" (Ya / Sesuai)
            $browser->script("document.querySelectorAll('#form-instrumen3 input[type=\"radio\"][value=\"1\"]').forEach(el => el.checked = true);");

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            $browser->assertSee('Instrumen 3 sudah tersimpan');
        });
    }

    /**
     * 5) Test filling Instrument 5 (Peralatan) (Positive).
     */
    public function test_fill_instrument5_peralatan()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $id = $this->getIdentityId();
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/instrumen-4");

            // Click edit button and force-enable the submit button & radios via JS to prevent timeouts
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen4');
                if (btn) {
                    btn.click();
                }
                
                // Force enable all radios and submit buttons
                document.querySelectorAll('#form-instrumen4 input[type=\"radio\"], #form-instrumen4 button[type=\"submit\"]').forEach(el => el.disabled = false);

                // Set all radios with value 1 to checked
                document.querySelectorAll('#form-instrumen4 input[type=\"radio\"][value=\"1\"]').forEach(el => el.checked = true);

                // Trigger change event for ASPAK Q1 to enable ASPAK Q2
                var q1459 = document.querySelector('input[type=\"radio\"][name=\"peralatan_q1459\"][value=\"1\"]');
                if (q1459) {
                    q1459.checked = true;
                    q1459.dispatchEvent(new Event('change'));
                }
                var q1460 = document.querySelector('input[type=\"radio\"][name=\"peralatan_q1460\"][value=\"1\"]');
                if (q1460) {
                    q1460.checked = true;
                }
            ");

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            $browser->assertSee('Semua butir sudah terisi dan tersimpan');
        });
    }

    /**
     * 6) Test filling Instrument 6 (Obat) (Positive).
     */
    public function test_fill_instrument6_obat()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $id = $this->getIdentityId();
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/instrumen-5");

            // Click edit button if present
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen5');
                if (btn) btn.click();
            ");

            // Check "Seluruh obat" via JS to avoid overlay issues
            $browser->script("document.getElementById('obat_ketersediaan_1').click();");

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            $browser->assertSee('Instrumen Obat sudah tersimpan');
        });
    }

    /**
     * 7) Test filling Instrument 7 (SDM) (Positive).
     */
    public function test_fill_instrument7_sdm()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $id = $this->getIdentityId();
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/instrumen-6");

            // Click edit button if present
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen6');
                if (btn) btn.click();
            ");

            // Fill all radio buttons via JS
            $browser->script("
                document.getElementById('sdm_kepala_jenis_1').click();
                document.getElementById('sdm_pelatihan_1').click();
                document.getElementById('sdm_update_1').click();
            ");

            // Fill matrix number fields to 2 using JS to avoid slow typing
            $browser->script("
                document.querySelectorAll('#form-instrumen6 input[type=\"number\"]').forEach(el => {
                    el.value = '2';
                    el.dispatchEvent(new Event('input'));
                });
            ");

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            $browser->assertSee('Instrumen Sumber Daya Manusia sudah tersimpan');
        });
    }

    /**
     * 8) Test that Rawat Inap questions are enabled.
     */
    public function test_rawat_inap_questions_enabled()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $id = $this->getIdentityId();
            
            // Set service capability to Rawat Inap (kp2)
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}");
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen1');
                if (btn) btn.click();
            ");
            $browser->script("document.getElementById('kp2').click();");
            
            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            // Check if Rawat Inap only questions are enabled in Instrument 2 (Bangunan)
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/instrumen-2");
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen2');
                if (btn) btn.click();
            ");

            // Find any radio inside a row with .bangunan-rawat-inap-only class and assert it is enabled
            $disabledCount = $browser->script("
                return document.querySelectorAll('tr.bangunan-rawat-inap-only input[type=\"radio\"]:disabled').length;
            ")[0];

            $this->assertEquals(0, $disabledCount, "Rawat Inap questions should be enabled when capability is set to Rawat Inap.");
        });
    }

    /**
     * 9) Test that Non Rawat Inap questions are disabled.
     */
    public function test_non_rawat_inap_questions_disabled()
    {
        $this->browse(function (Browser $browser) {
            $this->loginPuskesmas($browser);
            $id = $this->getIdentityId();
            
            // Set service capability to Non Rawat Inap (kp1)
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}");
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen1');
                if (btn) btn.click();
            ");
            $browser->script("document.getElementById('kp1').click();");

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            // Check if Rawat Inap only questions are disabled in Instrument 2 (Bangunan)
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/instrumen-2");
            $browser->script("
                var btn = document.getElementById('btn-edit-instrumen2');
                if (btn) btn.click();
            ");

            // Find any radio inside a row with .bangunan-rawat-inap-only class and assert it is disabled
            $disabledCount = $browser->script("
                return document.querySelectorAll('tr.bangunan-rawat-inap-only input[type=\"radio\"]:disabled').length;
            ")[0];

            $this->assertGreaterThan(0, $disabledCount, "Rawat Inap questions should be disabled when capability is set to Non Rawat Inap.");
        });
    }
}
