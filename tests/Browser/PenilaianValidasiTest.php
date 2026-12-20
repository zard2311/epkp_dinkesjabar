<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use App\Dinkes\PerizinanIdentity;
use App\Dinkes\PerizinanInstrument1;
use App\Dinkes\PerizinanInstrument2;
use App\Dinkes\PerizinanInstrument3;
use App\Dinkes\PerizinanInstrument4;
use App\Dinkes\PerizinanInstrument4Answer;
use App\Dinkes\PerizinanInstrument5;
use App\Dinkes\PerizinanInstrument6;
use App\Dinkes\PerizinanKelengkapanDocument;
use App\Dinkes\PerizinanProvValidation;
use App\Admins;

class PenilaianValidasiTest extends DuskTestCase
{
    /**
     * Helper to authenticate as Kabupaten.
     */
    private function loginKabkota(Browser $browser)
    {
        $browser->visit('/admin/logout')
                ->visit('/admin/login')
                ->type('email', 'farmasikabupatenbekasi@gmail.com')
                ->type('password', 'password')
                ->press('Sign in')
                ->waitForLocation('/admin/main/assessment');
        $this->clearOverlays($browser);
    }

    /**
     * Helper to authenticate as Provinsi.
     */
    private function loginProvinsi(Browser $browser)
    {
        $browser->visit('/admin/logout')
                ->visit('/admin/login')
                ->type('email', 'DINKESPROV@gmail.com')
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
     * Helper to check all value=1 radios, build JSON payload, and submit form.
     * This replicates the blade's jQuery submit handler which serializes inputs
     * into validation_answers_json to bypass PHP max_input_vars.
     */
    private function checkRadiosAndSubmit(Browser $browser)
    {
        $browser->script("
            (function() {
                var form = document.getElementById('form-validation');
                // Check all value=1 radios
                var radios = form.querySelectorAll('input[type=radio][value=\"1\"]');
                for (var i = 0; i < radios.length; i++) {
                    radios[i].checked = true;
                }
                // Build JSON from all checked radios (excluding hidden/disabled ones with empty value)
                var answers = {};
                var allInputs = form.querySelectorAll('input[type=radio]:checked, input[type=hidden]');
                for (var j = 0; j < allInputs.length; j++) {
                    var inp = allInputs[j];
                    if (inp.name && inp.name !== '_token' && inp.name !== 'validation_answers_json' && inp.value !== '') {
                        answers[inp.name] = inp.value;
                    }
                }
                // Inject hidden input with JSON
                var hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'validation_answers_json';
                hidden.value = JSON.stringify(answers);
                form.prepend(hidden);
                // Submit natively
                form.submit();
            })();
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
     * Helper to force complete all self-assessment instruments in DB.
     */
    private function ensureSelfAssessmentComplete($id)
    {
        // Complete Instrument 1 (General & Location)
        PerizinanInstrument1::updateOrCreate(
            ['identity_id' => $id],
            [
                'nomor_sertifikat_standar' => 'SS-DUSK-999',
                'tanggal_terbit_sertifikat_standar' => '2026-01-01',
                'kategori_wilayah' => 2,
                'kategori_pelayanan' => 2,
                'lokasi_q1' => 1, 'lokasi_q2' => 1, 'lokasi_q3' => 1, 'lokasi_q4' => 1, 'lokasi_q5' => 1,
                'lokasi_q6' => 1, 'lokasi_q7' => 1, 'lokasi_q8' => 1, 'lokasi_q9' => 1, 'lokasi_q10' => 1,
                'lokasi_q11' => 1, 'lokasi_q12' => 1, 'lokasi_q13' => 1, 'lokasi_q14' => 1, 'lokasi_q15' => 1,
                'lokasi_q16' => 1, 'lokasi_q17' => 1, 'lokasi_q18' => 1, 'lokasi_q19' => 1, 'lokasi_q20' => 1,
                'lokasi_total' => 20,
            ]
        );

        // Complete Instrument 2 (Bangunan)
        $bangunanData = [];
        for ($i = 1; $i <= 39; $i++) {
            $bangunanData['bangunan_q'.$i] = 1;
        }
        foreach (['a', 'b', 'c', 'd', 'e'] as $c) {
            $bangunanData['bangunan_q40_'.$c] = 1;
        }
        foreach (['a', 'b1', 'b2', 'c1', 'c2', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm1', 'm2', 'n', 'o', 'p', 'q'] as $c) {
            $bangunanData['bangunan_q41_'.$c] = 1;
        }
        foreach (['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k'] as $c) {
            $bangunanData['bangunan_q42_'.$c] = 1;
        }
        $bangunanData['bangunan_q40'] = 1;
        $bangunanData['bangunan_q41'] = 1;
        $bangunanData['bangunan_q42'] = 1;
        $bangunanData['bangunan_total_ya'] = 72;
        $bangunanData['bangunan_total_terisi'] = 72;
        $bangunanData['bangunan_persentase'] = 100.00;
        $bangunanData['bangunan_skor'] = 10;
        PerizinanInstrument2::updateOrCreate(['identity_id' => $id], $bangunanData);

        // Complete Instrument 3 (Prasarana)
        $prasaranaData = [
            'prasarana_sumber_air_bersih' => 1,
            'prasarana_sumber_listrik_utama' => 1,
            'prasarana_kekuatan_daya_pln' => 2200,
            'prasarana_sumber_listrik_cadangan' => 1,
            'prasarana_kekuatan_daya_cadangan' => 2200,
            'prasarana_mobil_jenazah_jumlah' => 2,
            'prasarana_roda2_jumlah' => 2,
            'prasarana_total_ya' => 61,
            'prasarana_total_terisi' => 61,
            'prasarana_persentase' => 100.00,
            'prasarana_skor' => 10,
        ];
        for ($i = 1; $i <= 67; $i++) {
            $prasaranaData['prasarana_q'.$i] = 1;
        }
        PerizinanInstrument3::updateOrCreate(['identity_id' => $id], $prasaranaData);

        // Complete Instrument 4 (Peralatan)
        PerizinanInstrument4::updateOrCreate(
            ['identity_id' => $id],
            [
                'peralatan_total_bobot' => 1460,
                'peralatan_total_terisi' => 1460,
                'peralatan_persentase' => 100.00,
                'peralatan_skor' => 10,
            ]
        );
        PerizinanInstrument4Answer::where('identity_id', $id)->delete();
        $answers = [];
        for ($i = 1; $i <= 1460; $i++) {
            $answers[] = [
                'identity_id' => $id,
                'question_no' => $i,
                'value' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }
        foreach (array_chunk($answers, 500) as $chunk) {
            PerizinanInstrument4Answer::insert($chunk);
        }

        // Complete Instrument 5 (Obat)
        PerizinanInstrument5::updateOrCreate(
            ['identity_id' => $id],
            [
                'obat_ketersediaan' => 1,
                'obat_total_ya' => 1,
                'obat_total_terisi' => 1,
                'obat_persentase' => 100.00,
                'obat_skor' => 10,
            ]
        );

        // Complete Instrument 6 (SDM)
        $matrix = [];
        $rowKeys = ['a1', 'a2', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q'];
        $colKeys = ['pns', 'pppk', 'non_pns', 'pensiun'];
        foreach ($rowKeys as $rk) {
            $matrix[$rk] = [];
            foreach ($colKeys as $ck) {
                $matrix[$rk][$ck] = 2;
            }
        }
        PerizinanInstrument6::updateOrCreate(
            ['identity_id' => $id],
            [
                'sdm_kepala_jenis' => 1,
                'sdm_pelatihan_manajemen' => 1,
                'sdm_update_aplikasi' => 1,
                'sdm_tenaga_matrix' => $matrix,
                'sdm_total_ya' => 13,
                'sdm_total_terisi' => 13,
                'sdm_persentase' => 100.00,
                'sdm_skor' => 10,
            ]
        );
    }

    /**
     * Helper to simulate all documents uploaded.
     */
    private function ensureDocumentsUploaded()
    {
        $admin = Admins::where('email', 'PUSKESMASTEST@gmail.com')->first();
        $kabAdmin = Admins::where('email', 'farmasikabupatenbekasi@gmail.com')->first();
        if ($admin && $kabAdmin) {
            $admin->region_id = $kabAdmin->region_id;
            $admin->save();
        }

        $id = $this->getIdentityId();

        // Make sure self assessment is complete
        $this->ensureSelfAssessmentComplete($id);

        // Clear existing docs, status and validation
        PerizinanIdentity::where('id', $id)->update([
            'nama_puskesmas' => 'PUSKESMAS TEST DUSK',
            'is_terakreditasi' => 0, // Baru: requires docs 1, 2, 3
            'kabkota_kel_status' => null,
            'kabkota_kel_catatan' => null,
            'kabkota_kel_doc_checklist' => null,
            'kabkota_surat_permohonan_path' => null,
            'kabkota_surat_permohonan_at' => null,
            'kabkota_surat_prov_status' => null,
            'kabkota_surat_prov_reviewed_at' => null,
            'kabkota_surat_prov_reviewed_by' => null,
            'kabkota_surat_prov_notif_ack_at' => null,
        ]);

        PerizinanKelengkapanDocument::updateOrCreate(
            ['identity_id' => $id],
            [
                'dokumen_sertifikat_tanah' => 'uploads/test.pdf',
                'dokumen_kajian_kelayakan' => 'uploads/test.pdf',
                'dokumen_pengelolaan_lingkungan' => 'uploads/test.pdf',
                'dokumen_sk_bupati' => null,
                'dokumen_profil_puskesmas' => null,
                'dokumen_penilaian_kinerja' => null,
                'original_filenames' => [
                    '1' => 'test.pdf',
                    '2' => 'test.pdf',
                    '3' => 'test.pdf',
                ]
            ]
        );

        PerizinanProvValidation::where('identity_id', $id)->delete();

        return $id;
    }

    /**
     * Helper to simulate documents fully approved by Kabupaten.
     */
    private function ensureDocumentsApproved()
    {
        $id = $this->ensureDocumentsUploaded();

        $identity = PerizinanIdentity::find($id);
        $identity->kabkota_kel_status = 'lengkap';
        $identity->kabkota_kel_doc_checklist = [
            '1' => 'ok',
            '2' => 'ok',
            '3' => 'ok',
        ];
        $identity->save();

        return $id;
    }

    /**
     * Helper to simulate permohonan approved by Dinas Provinsi.
     */
    private function ensurePermohonanApproved()
    {
        $id = $this->ensureDocumentsApproved();

        $identity = PerizinanIdentity::find($id);
        $identity->kabkota_surat_permohonan_path = 'document/perizinan_kab_surat/' . $id . '/test.pdf';
        $identity->kabkota_surat_permohonan_at = now();
        $identity->kabkota_surat_prov_status = 'disetujui';
        $identity->save();

        return $id;
    }

    /**
     * 1) test_validate_instrument_bangunan
     * Login Provinsi → validasi instrumen bangunan → simpan → persentase validasi terhitung
     */
    public function test_validate_instrument_bangunan()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen")
                    ->waitForText('Daftar Instrumen Validasi Lapangan');

            // Click Mulai Validasi on Instrument 3 (Bangunan)
            $browser->click('a[href$="/validasi-instrumen/3"]')
                    ->waitForText('Validasi Lapangan: Instrumen 3');

            // Check all value=1 radios, then serialize + submit via JS
            $this->checkRadiosAndSubmit($browser);
            $browser->waitForLocation("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen");

            $this->clearOverlays($browser);

            // Assert database entry is correct
            $validation = PerizinanProvValidation::where('identity_id', $id)
                ->where('instrumen_no', 3)
                ->first();
            $this->assertNotNull($validation);
            $this->assertGreaterThan(0, $validation->percentage);
        });
    }

    /**
     * 2) test_validate_instrument_prasarana
     * Validasi instrumen prasarana → simpan → persentase terhitung
     */
    public function test_validate_instrument_prasarana()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen")
                    ->waitForText('Daftar Instrumen Validasi Lapangan');

            // Click Mulai Validasi on Instrument 4 (Prasarana)
            $browser->click('a[href$="/validasi-instrumen/4"]')
                    ->waitForText('Validasi Lapangan: Instrumen 4');

            $this->checkRadiosAndSubmit($browser);
            $browser->waitForLocation("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen");

            $this->clearOverlays($browser);

            // Verify database
            $validation = PerizinanProvValidation::where('identity_id', $id)
                ->where('instrumen_no', 4)
                ->first();
            $this->assertNotNull($validation);
            $this->assertGreaterThan(0, $validation->percentage);
        });
    }

    /**
     * 3) test_validate_instrument_peralatan
     * Validasi instrumen peralatan → simpan → persentase terhitung
     */
    public function test_validate_instrument_peralatan()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen")
                    ->waitForText('Daftar Instrumen Validasi Lapangan');

            // Click Mulai Validasi on Instrument 5 (Peralatan)
            $browser->click('a[href$="/validasi-instrumen/5"]')
                    ->waitForText('Validasi Lapangan: Instrumen 5');

            $this->checkRadiosAndSubmit($browser);
            $browser->waitForLocation("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen");

            $this->clearOverlays($browser);

            // Verify database
            $validation = PerizinanProvValidation::where('identity_id', $id)
                ->where('instrumen_no', 5)
                ->first();
            $this->assertNotNull($validation);
            $this->assertGreaterThan(0, $validation->percentage);
        });
    }

    /**
     * 4) test_validate_instrument_obat
     * Validasi instrumen obat → simpan → tersimpan
     */
    public function test_validate_instrument_obat()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen")
                    ->waitForText('Daftar Instrumen Validasi Lapangan');

            // Click Mulai Validasi on Instrument 6 (Obat)
            $browser->click('a[href$="/validasi-instrumen/6"]')
                    ->waitForText('Validasi Lapangan: Instrumen 6');

            $this->checkRadiosAndSubmit($browser);
            $browser->waitForLocation("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen");

            $this->clearOverlays($browser);

            // Verify database
            $validation = PerizinanProvValidation::where('identity_id', $id)
                ->where('instrumen_no', 6)
                ->first();
            $this->assertNotNull($validation);
            $this->assertGreaterThan(0, $validation->percentage);
        });
    }

    /**
     * 5) test_rawat_inap_validation_enabled
     * Buka validasi Puskesmas rawat inap → pertanyaan (*) aktif, bisa divalidasi
     */
    public function test_rawat_inap_validation_enabled()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();

            // Kategori Pelayanan 2 = Rawat Inap
            PerizinanInstrument1::where('identity_id', $id)->update(['kategori_pelayanan' => 2]);

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen/3")
                    ->waitForText('Validasi Lapangan: Instrumen 3');

            // Radio button for Ruang Rawat Inap (bangunan_q41_p) should be present
            $browser->assertPresent('#bangunan_q41_p_1');

            // Now set Kategori Pelayanan 1 = Non Rawat Inap
            PerizinanInstrument1::where('identity_id', $id)->update(['kategori_pelayanan' => 1]);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen/3")
                    ->waitForText('Validasi Lapangan: Instrumen 3');

            // Radio button for Ruang Rawat Inap (bangunan_q41_p) should NOT be present (auto-N/A is hidden)
            $browser->assertMissing('#bangunan_q41_p_1');
        });
    }

    /**
     * 6) test_validation_before_permohonan_approved
     * Coba akses validasi saat permohonan belum disetujui → redirect + pesan error
     */
    public function test_validation_before_permohonan_approved()
    {
        $this->browse(function (Browser $browser) {
            // Document approved by Kabkota, but Permohonan tertulis NOT approved by Provinsi yet (status: menunggu)
            $id = $this->ensureDocumentsApproved();

            $identity = PerizinanIdentity::find($id);
            $identity->kabkota_surat_permohonan_path = 'document/perizinan_kab_surat/' . $id . '/test.pdf';
            $identity->kabkota_surat_permohonan_at = now();
            $identity->kabkota_surat_prov_status = 'menunggu';
            $identity->save();

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen")
                    ->pause(1000);

            $this->clearOverlays($browser);
            $browser->assertPathIs('/admin/main/perizinan');
        });
    }

    /**
     * 7) test_kabkota_cannot_validate
     * Login Kab/Kota → coba akses halaman validasi instrumen → 403
     */
    public function test_kabkota_cannot_validate()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();

            $this->loginKabkota($browser);
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen");

            // Since Kabupaten has no authorization to validate, it should return 403 Forbidden page
            $browser->assertSee('403')
                    ->assertSee('Forbidden');
        });
    }
}
