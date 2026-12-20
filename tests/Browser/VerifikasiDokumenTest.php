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
use App\Admins;

class VerifikasiDokumenTest extends DuskTestCase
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
            if (in_array($i, [16, 20, 31, 32, 33, 34], true)) {
                continue;
            }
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

        // Clear existing docs and status
        PerizinanIdentity::where('id', $id)->update([
            'nama_puskesmas' => 'PUSKESMAS TEST DUSK',
            'is_terakreditasi' => 0, // Baru: requires docs 1, 2, 3
            'kabkota_kel_status' => null,
            'kabkota_kel_catatan' => null,
            'kabkota_kel_doc_checklist' => null,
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

        return $id;
    }

    /**
     * 1) test_kabkota_sees_submissions
     * Login Kab/Kota -> daftar pengajuan dari PKM di wilayahnya tampil.
     */
    public function test_kabkota_sees_submissions()
    {
        $this->browse(function (Browser $browser) {
            $this->ensureDocumentsUploaded();

            $this->loginKabkota($browser);
            $browser->visit('/admin/main/perizinan')
                    ->waitForText('Daftar Puskesmas')
                    ->assertSee('PUSKESMAS TEST DUSK');
        });
    }

    /**
     * 2) test_kabkota_approve_documents
     * Buka detail -> checklist semua dokumen -> klik Setujui -> status jadi "Disetujui" (Ditandai lengkap).
     */
    public function test_kabkota_approve_documents()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensureDocumentsUploaded();

            $this->loginKabkota($browser);
            $browser->visit("/admin/main/perizinan/kab/identitas/{$id}")
                    ->waitForText('Dokumen kelengkapan');

            // Select "Sesuai" (✓) for docs 1, 2, 3 by calling the internal selection function directly (bypassing SweetAlert dialog)
            $browser->script('
                var w1 = document.querySelector(\'.kab-doc-val[data-num="1"]\');
                var b1 = w1.querySelector(\'button[data-val="ok"]\');
                kabValApplySelection(w1, b1, "ok");

                var w2 = document.querySelector(\'.kab-doc-val[data-num="2"]\');
                var b2 = w2.querySelector(\'button[data-val="ok"]\');
                kabValApplySelection(w2, b2, "ok");

                var w3 = document.querySelector(\'.kab-doc-val[data-num="3"]\');
                var b3 = w3.querySelector(\'button[data-val="ok"]\');
                kabValApplySelection(w3, b3, "ok");
            ');
            $browser->pause(500);

            // Click Simpan validasi and wait for redirect
            $browser->click('#kab-btn-submit-validasi')
                    ->pause(1500);

            $this->clearOverlays($browser);

            $browser->waitForText('DITANDAI LENGKAP')
                    ->assertSee('DITANDAI LENGKAP');

            // Verify database state is set to "lengkap"
            $this->assertEquals('lengkap', PerizinanIdentity::find($id)->kabkota_kel_status);
        });
    }

    /**
     * 3) test_kabkota_reject_with_notes
     * Buka detail -> isi catatan penolakan -> klik Tolak -> status "Ditolak", catatan tersimpan.
     */
    public function test_kabkota_reject_with_notes()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensureDocumentsUploaded();

            $this->loginKabkota($browser);
            $browser->visit("/admin/main/perizinan/kab/identitas/{$id}")
                    ->waitForText('Dokumen kelengkapan');

            // Select Sesuai for doc 1 & 2, but Tidak Sesuai for doc 3 by calling the internal selection function directly (bypassing SweetAlert dialog)
            $browser->script('
                var w1 = document.querySelector(\'.kab-doc-val[data-num="1"]\');
                var b1 = w1.querySelector(\'button[data-val="ok"]\');
                kabValApplySelection(w1, b1, "ok");

                var w2 = document.querySelector(\'.kab-doc-val[data-num="2"]\');
                var b2 = w2.querySelector(\'button[data-val="ok"]\');
                kabValApplySelection(w2, b2, "ok");

                var w3 = document.querySelector(\'.kab-doc-val[data-num="3"]\');
                var b3 = w3.querySelector(\'button[data-val="tidak"]\');
                kabValApplySelection(w3, b3, "tidak");
            ');
            $browser->pause(500);

            // Type rejection note and submit form
            $browser->type('catatan_pengembalian', 'File Sertifikat tanah kabur / tidak terbaca. Harap upload ulang.')
                    ->click('#kab-btn-submit-validasi')
                    ->pause(1500);

            $this->clearOverlays($browser);

            $browser->waitForText('PERLU PERBAIKAN')
                    ->assertSee('PERLU PERBAIKAN')
                    ->assertSee('File Sertifikat tanah kabur');

            // Verify database status is need improvement (perlu_perbaikan) and includes note
            $identity = PerizinanIdentity::find($id);
            $this->assertEquals('perlu_perbaikan', $identity->kabkota_kel_status);
            $this->assertStringContainsString('File Sertifikat tanah kabur', $identity->kabkota_kel_catatan);
        });
    }

    /**
     * 4) test_puskesmas_cannot_verify
     * Login sebagai Puskesmas -> coba akses halaman verifikasi -> 403 Forbidden.
     */
    public function test_puskesmas_cannot_verify()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensureDocumentsUploaded();

            $this->loginPuskesmas($browser);
            $browser->visit("/admin/main/perizinan/kab/identitas/{$id}")
                    ->assertSee('403');
        });
    }

    /**
     * 5) test_provinsi_cannot_verify_kabkota
     * Login sebagai Provinsi -> coba akses fitur verifikasi dokumen Kab/Kota -> akses ditolak (403).
     */
    public function test_provinsi_cannot_verify_kabkota()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensureDocumentsUploaded();

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/kab/identitas/{$id}")
                    ->assertSee('403');
        });
    }
}
