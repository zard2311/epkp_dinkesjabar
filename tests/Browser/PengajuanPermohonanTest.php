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

class PengajuanPermohonanTest extends DuskTestCase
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
     * 1) test_upload_surat_permohonan
     * Login Kab/Kota → buka pengajuan yang sudah disetujui → upload surat → status "Menunggu"
     */
    public function test_upload_surat_permohonan()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensureDocumentsApproved();

            $this->loginKabkota($browser);
            $browser->visit("/admin/main/perizinan/kab/identitas/{$id}")
                    ->waitForText('Dokumen kelengkapan');

            // Generate dummy PDF file to upload
            $tempFile = tempnam(sys_get_temp_dir(), 'dusk_test') . '.pdf';
            file_put_contents($tempFile, "%PDF-1.4\n1 0 obj\n<<\/Type\/Catalog\/Pages 2 0 R>>\nendobj\n2 0 obj\n<<\/Type\/Pages\/Kids[3 0 R]\/Count 1>>\nendobj\n3 0 obj\n<<\/Type\/Page\/Parent 2 0 R\/MediaBox[0 0 595 842]>>\nendobj\nxref\n0 4\n0000000000 65535 f\n0000000009 00000 n\n0000000052 00000 n\n0000000101 00000 n\ntrailer\n<<\/Size 4\/Root 1 0 R>>\nstartxref\n178\n%%EOF");

            // Attach and submit
            $browser->attach('surat', $tempFile)
                    ->press('Simpan surat')
                    ->pause(1500);

            @unlink($tempFile);

            $this->clearOverlays($browser);

            // Wait for text "MENUNGGU PERSETUJUAN" (rendered uppercase due to text-transform)
            $browser->waitForText('MENUNGGU PERSETUJUAN')
                    ->assertSee('MENUNGGU PERSETUJUAN');

            // Verify database state is set to "menunggu"
            $this->assertEquals('menunggu', PerizinanIdentity::find($id)->kabkota_surat_prov_status);
        });
    }

    /**
     * 2) test_provinsi_approve_permohonan
     * Login Provinsi → buka surat masuk → klik Setujui → status "Disetujui"
     */
    public function test_provinsi_approve_permohonan()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensureDocumentsApproved();

            // Setup state to simulate uploaded surat permohonan waiting approval
            $identity = PerizinanIdentity::find($id);
            $identity->kabkota_surat_permohonan_path = 'document/perizinan_kab_surat/' . $id . '/test.pdf';
            $identity->kabkota_surat_permohonan_at = now();
            $identity->kabkota_surat_prov_status = 'menunggu';
            $identity->save();

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/prov/surat-permohonan/{$id}")
                    ->waitForText('Tinjauan Dokumen');

            // Submit approval form directly using JS to bypass SweetAlert confirm modal
            $browser->script("document.getElementById('form-approve-surat').submit();");
            $browser->pause(1500);

            $this->clearOverlays($browser);

            // Wait for text "SURAT DISETUJUI DINAS PROVINSI" (rendered uppercase)
            $browser->waitForText('SURAT DISETUJUI DINAS PROVINSI')
                    ->assertSee('SURAT DISETUJUI DINAS PROVINSI');

            // Verify database state is set to "disetujui"
            $this->assertEquals('disetujui', PerizinanIdentity::find($id)->kabkota_surat_prov_status);
        });
    }

    /**
     * 3) test_kabkota_receive_notification
     * Setelah Provinsi setujui → login Kab/Kota → ada notifikasi/indikator persetujuan
     */
    public function test_kabkota_receive_notification()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensureDocumentsApproved();

            // Setup state to simulate approved status and not acknowledged notification yet
            $identity = PerizinanIdentity::find($id);
            $identity->kabkota_surat_permohonan_path = 'document/perizinan_kab_surat/' . $id . '/test.pdf';
            $identity->kabkota_surat_permohonan_at = now();
            $identity->kabkota_surat_prov_status = 'disetujui';
            $identity->kabkota_surat_prov_notif_ack_at = null;
            $identity->save();

            $this->loginKabkota($browser);
            $browser->visit('/admin/main/perizinan')
                    ->waitForText('Daftar Puskesmas')
                    ->assertSee('Surat permohonan disetujui Dinas Provinsi');
        });
    }

    /**
     * 4) test_upload_surat_before_doc_approved
     * Coba upload surat saat kelengkapan belum disetujui → tombol disable/tidak tersedia
     */
    public function test_upload_surat_before_doc_approved()
    {
        $this->browse(function (Browser $browser) {
            // Document uploaded but NOT approved by Kabkota yet (status is null)
            $id = $this->ensureDocumentsUploaded();

            $this->loginKabkota($browser);
            $browser->visit("/admin/main/perizinan/kab/identitas/{$id}")
                    ->waitForText('Dokumen kelengkapan');

            // Verify that the upload form is not rendered and helper warning text is shown
            $browser->assertSee('Unggah Surat Permohonan Tertulis tersedia setelah semua dokumen wajib terunggah dan divalidasi.')
                    ->assertMissing('#surat');
        });
    }

    /**
     * 5) test_penilaian_disabled_before_permohonan
     * Login Provinsi → buka pengajuan yang belum disetujui → tombol penilaian disable
     */
    public function test_penilaian_disabled_before_permohonan()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensureDocumentsApproved();

            // Set state where permohonan is uploaded but waiting approval
            $identity = PerizinanIdentity::find($id);
            $identity->kabkota_surat_permohonan_path = 'document/perizinan_kab_surat/' . $id . '/test.pdf';
            $identity->kabkota_surat_permohonan_at = now();
            $identity->kabkota_surat_prov_status = 'menunggu';
            $identity->save();

            $this->loginProvinsi($browser);
            $browser->visit('/admin/main/perizinan')
                    ->waitForText('Daftar Penilaian Self Assesment Puskesmas');

            // Assert that the Validasi Lapangan button is disabled on the list page
            $browser->assertPresent('button[disabled][title="Permohonan tertulis belum disetujui"]');

            // Assert that trying to access the validation route directly redirects back to index
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/validasi-instrumen")
                    ->pause(1000);

            $this->clearOverlays($browser);
            $browser->assertPathIs('/admin/main/perizinan');
        });
    }
}
