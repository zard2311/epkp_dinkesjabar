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

class BeritaAcaraFinalTest extends DuskTestCase
{
    /**
     * Helper to authenticate as Provinsi (SuperAdmin).
     */
    private function loginProvinsi(Browser $browser)
    {
        $browser->visit('/admin/logout')
                ->visit('/admin/login')
                ->type('email', 'DINKESPROV@gmail.com')
                ->type('password', 'Agustus2025')
                ->press('Sign in')
                ->waitForLocation('/admin/main/assessment');
        $this->clearOverlays($browser);
    }

    /**
     * Helper to authenticate as DPMPTSP.
     */
    private function loginPtsp(Browser $browser)
    {
        $browser->visit('/admin/logout')
                ->visit('/admin/login')
                ->type('email', 'ptsp@gmail.com')
                ->type('password', 'password123')
                ->press('Sign in')
                ->waitForLocation('/admin/main/perizinan');
        $this->clearOverlays($browser);
    }

    /**
     * Helper to authenticate as Kab/Kota.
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
        $this->ensureSelfAssessmentComplete($id);

        PerizinanIdentity::where('id', $id)->update([
            'nama_puskesmas' => 'PUSKESMAS TEST DUSK',
            'is_terakreditasi' => 0,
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
     * Helper to simulate all 4 instruments validated.
     */
    private function ensureAllValidated($id)
    {
        foreach ([3, 4, 5, 6] as $instrumenNo) {
            PerizinanProvValidation::updateOrCreate(
                ['identity_id' => $id, 'instrumen_no' => $instrumenNo],
                [
                    'validation_answers' => ['test_answer' => '1'],
                    'total_ya' => 1,
                    'total_terisi' => 1,
                    'percentage' => 100.00,
                    'validated_by' => Admins::where('email', 'DINKESPROV@gmail.com')->first()->id,
                ]
            );
        }
    }

    /**
     * Helper to set dynamic RTL data.
     */
    private function ensureRtlFilled($id)
    {
        $identity = PerizinanIdentity::find($id);
        $data = $identity->prov_validation_data ?? [];
        $data['rtls'] = [
            ['action' => 'Melengkapi alat kesehatan dasar yang belum tersedia', 'date' => 'Januari 2027'],
        ];
        $identity->prov_validation_data = $data;
        $identity->save();
    }

    /**
     * Helper to clear all signatures and publication status.
     */
    private function clearSignatures($id)
    {
        $identity = PerizinanIdentity::find($id);
        $data = $identity->prov_validation_data ?? [];
        unset($data['ba_signatures']);
        unset($data['ba_published_at']);
        $identity->prov_validation_data = $data;
        $identity->save();
    }

    // =====================================================================
    // SKENARIO TEST
    // =====================================================================

    /**
     * 1) test_preview_berita_acara
     * Login Provinsi → buka preview BA → skor, kesimpulan, RTL, kolom tanda tangan tampil
     */
    public function test_preview_berita_acara()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            $this->clearSignatures($id);

            $this->loginProvinsi($browser);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('BERITA ACARA PENILAIAN DAN VALIDASI LAPANGAN')
                    // A. Hasil Penilaian & Validasi
                    ->assertSee('Hasil Penilaian & Validasi Instrumen')
                    ->assertSee('TOTAL SKOR AKHIR')
                    // B. Kesimpulan
                    ->assertSee('Kesimpulan Rekomendasi Izin')
                    // C. RTL
                    ->assertSee('Rencana Tindak Lanjut (RTL)')
                    ->assertSee('Melengkapi alat kesehatan dasar yang belum tersedia')
                    // Signature columns
                    ->assertSee('Dinas Kesehatan Provinsi')
                    ->assertSee('DPMPTSP / PTSP')
                    ->assertSee('Dinas Kesehatan Kab/Kota')
                    ->assertSee('Belum Approve');
        });
    }

    /**
     * 2) test_dpmptsp_sign_ba
     * Login DPMPTSP → isi nama & instansi → Tandatangani → QR Code muncul
     */
    public function test_dpmptsp_sign_ba()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            $this->clearSignatures($id);

            $this->loginPtsp($browser);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('Form Tanda Tangan Anda')
                    ->type('signer_name', 'Budi Santoso, SE')
                    ->type('signer_instansi', 'Dinas Penanaman Modal Kab Bekasi')
                    ->type('signer_phone', '081299998888')
                    ->press('Setujui & Tanda Tangani');

            $browser->waitForText('Anda Sudah Menyetujui')
                    ->assertDontSee('Form Tanda Tangan Anda');

            // Verify DPMPTSP signature exists in database
            $identity = PerizinanIdentity::find($id);
            $signatures = $identity->prov_validation_data['ba_signatures'] ?? [];
            $this->assertArrayHasKey('ptsp', $signatures);
            $this->assertEquals('Budi Santoso, SE', $signatures['ptsp']['name']);
            $this->assertEquals('Dinas Penanaman Modal Kab Bekasi', $signatures['ptsp']['instansi']);
            $this->assertNotEmpty($signatures['ptsp']['token']);
        });
    }

    /**
     * 3) test_kabkota_sign_ba
     * Login Kab/Kota → Tandatangani BA → QR Code muncul
     */
    public function test_kabkota_sign_ba()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            $this->clearSignatures($id);

            $this->loginKabkota($browser);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('Form Tanda Tangan Anda')
                    ->type('signer_name', 'Dr. Hendra Wijaya')
                    ->type('signer_instansi', 'Dinas Kesehatan Kabupaten Bekasi')
                    ->type('signer_phone', '081377778888')
                    ->press('Setujui & Tanda Tangani');

            $browser->waitForText('Anda Sudah Menyetujui');

            // Verify Kabkota signature exists in database
            $identity = PerizinanIdentity::find($id);
            $signatures = $identity->prov_validation_data['ba_signatures'] ?? [];
            $this->assertArrayHasKey('kabkota', $signatures);
            $this->assertEquals('Dr. Hendra Wijaya', $signatures['kabkota']['name']);
        });
    }

    /**
     * 4) test_provinsi_sign_after_others
     * Login Provinsi (setelah DPMPTSP & Kab/Kota ttd) → Tandatangani → QR muncul
     */
    public function test_provinsi_sign_after_others()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            $this->clearSignatures($id);

            // Pre-populate DPMPTSP and Kab/Kota signatures directly in DB
            $identity = PerizinanIdentity::find($id);
            $data = $identity->prov_validation_data ?? [];
            $data['ba_signatures'] = [
                'ptsp' => [
                    'name' => 'Budi Santoso, SE',
                    'instansi' => 'DPMPTSP',
                    'phone' => '081200000000',
                    'approved_at' => now()->toDateTimeString(),
                    'token' => 'token_ptsp_mock_123456789'
                ],
                'kabkota' => [
                    'name' => 'Dr. Hendra Wijaya',
                    'instansi' => 'Dinkes Kab',
                    'phone' => '081300000000',
                    'approved_at' => now()->toDateTimeString(),
                    'token' => 'token_kabkota_mock_123456789'
                ]
            ];
            $identity->prov_validation_data = $data;
            $identity->save();

            $this->loginProvinsi($browser);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('Form Tanda Tangan Anda')
                    ->type('signer_name', 'Hj. Annisa Sani, S.KM, M.Kes')
                    ->type('signer_instansi', 'Dinas Kesehatan Provinsi Jawa Barat')
                    ->type('signer_phone', '081122223333')
                    ->press('Setujui & Tanda Tangani');

            $browser->waitForText('Anda Sudah Menyetujui');

            // Verify Provinsi signature exists
            $identity = PerizinanIdentity::find($id);
            $signatures = $identity->fresh()->prov_validation_data['ba_signatures'] ?? [];
            $this->assertArrayHasKey('provinsi', $signatures);
            $this->assertEquals('Hj. Annisa Sani, S.KM, M.Kes', $signatures['provinsi']['name']);
        });
    }

    /**
     * 5) test_download_ba_pdf
     * Klik "Unduh PDF" → file PDF berhasil diunduh (verifikasi HTTP Status 200)
     */
    public function test_download_ba_pdf()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);

            $this->loginProvinsi($browser);

            // Directly visit the PDF generation route and check if it loads successfully without 500 error
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-pdf");
            
            // Should either trigger a PDF download or display the PDF inline.
            // Check that the page doesn't crash (does not show Exception or Error messages)
            $browser->assertDontSee('Exception')
                    ->assertDontSee('Error')
                    ->assertDontSee('FatalError');
        });
    }

    /**
     * 6) test_verify_qr_code
     * Scan/klik URL QR Code → halaman verifikasi muncul bertuliskan "SAH & ASLI"
     */
    public function test_verify_qr_code()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            
            // Set a signature with a specific token
            $identity = PerizinanIdentity::find($id);
            $data = $identity->prov_validation_data ?? [];
            $token = 'test_token_verification_xyz12345';
            $data['ba_signatures'] = [
                'provinsi' => [
                    'name' => 'Hj. Annisa Sani, S.KM, M.Kes',
                    'instansi' => 'Dinas Kesehatan Provinsi Jawa Barat',
                    'phone' => '081122223333',
                    'approved_at' => now()->toDateTimeString(),
                    'token' => $token
                ]
            ];
            $identity->prov_validation_data = $data;
            $identity->save();

            // Visit public verification route (no login required)
            $browser->visit("/verify-ba/{$token}")
                    ->waitForText('Tanda Tangan Terverifikasi')
                    ->assertSee('DOKUMEN SAH & ASLI')
                    ->assertSee('Hj. Annisa Sani, S.KM, M.Kes')
                    ->assertSee('Dinas Kesehatan Provinsi Jawa Barat');
        });
    }

    /**
     * 7) test_publish_ba
     * Login Provinsi → klik Publikasi → BA dipublikasi, Puskesmas bisa akses
     */
    public function test_publish_ba()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);

            // Pre-populate all 3 signatures
            $identity = PerizinanIdentity::find($id);
            $data = $identity->prov_validation_data ?? [];
            $data['ba_signatures'] = [
                'provinsi' => ['name' => 'Prov', 'instansi' => 'Prov', 'phone' => '1', 'approved_at' => now()->toDateTimeString(), 'token' => 't1'],
                'ptsp' => ['name' => 'PTSP', 'instansi' => 'PTSP', 'phone' => '2', 'approved_at' => now()->toDateTimeString(), 'token' => 't2'],
                'kabkota' => ['name' => 'Kab', 'instansi' => 'Kab', 'phone' => '3', 'approved_at' => now()->toDateTimeString(), 'token' => 't3'],
            ];
            unset($data['ba_published_at']);
            $identity->prov_validation_data = $data;
            $identity->save();

            $this->loginProvinsi($browser);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('Kirim Berita Acara Final')
                    ->press('Submit Berita Acara Final');

            $browser->waitForLocation('/admin/main/perizinan');
            $this->clearOverlays($browser);

            // Re-visit the preview page to verify it now displays "Berita Acara Final Terkirim"
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('Berita Acara Final Terkirim');

            // Verify in DB that it is published
            $identity = PerizinanIdentity::find($id);
            $this->assertNotEmpty($identity->prov_validation_data['ba_published_at']);
        });
    }

    /**
     * 8) test_provinsi_sign_before_others
     * Provinsi coba ttd sebelum DPMPTSP dan Kab/Kota → muncul pesan error
     */
    public function test_provinsi_sign_before_others()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            $this->clearSignatures($id); // No signatures exist yet

            $this->loginProvinsi($browser);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('Menunggu Pihak Lain')
                    ->assertSee('Dinas Kesehatan Provinsi baru dapat menandatangani setelah DPMPTSP dan Dinas Kesehatan Kabupaten/Kota memberikan persetujuan');
        });
    }

    /**
     * 9) test_ba_disabled_before_rtl
     * Buka BA saat RTL belum diisi → tombol "Proses BA" / "Proses Berita Acara" disable
     */
    public function test_ba_disabled_before_rtl()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->clearSignatures($id);

            // Make sure RTL is empty
            $identity = PerizinanIdentity::find($id);
            $data = $identity->prov_validation_data ?? [];
            unset($data['rtls']);
            $identity->prov_validation_data = $data;
            $identity->save();

            $this->loginProvinsi($browser);
            $browser->visit('/admin/main/perizinan')
                    ->waitForText('Rencana Tindak Lanjut (RTL)');

            // Verify that "Proses Berita Acara" button is disabled because RTL is not filled
            $disabledBaButtons = $browser->script("
                return document.querySelectorAll('button[disabled][title*=\"RTL belum diisi\"]').length;
            ");
            $this->assertGreaterThan(0, $disabledBaButtons[0]);
        });
    }

    /**
     * 10) test_puskesmas_cannot_sign_ba
     * Login Puskesmas → coba akses fitur tanda tangan / preview BA saat belum dipublish → 403
     */
    public function test_puskesmas_cannot_sign_ba()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            
            // Set not published
            $identity = PerizinanIdentity::find($id);
            $data = $identity->prov_validation_data ?? [];
            unset($data['ba_published_at']);
            $identity->prov_validation_data = $data;
            $identity->save();

            $this->loginPuskesmas($browser);

            // Directly visit the preview page which should return 403 Forbidden
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview");
            
            // Assert either 403 HTTP status code or Forbidden text is shown
            $browser->assertSee('403')
                    ->assertSee('Forbidden');
        });
    }
}
