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

class PenerimaanBeritaAcaraTest extends DuskTestCase
{
    /**
     * Helper to authenticate as Puskesmas.
     */
    private function loginPuskesmas(Browser $browser, $email = 'PUSKESMASTEST@gmail.com')
    {
        $browser->visit('/admin/logout')
                ->visit('/admin/login')
                ->type('email', $email)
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
     * Helper to simulate BA publication.
     */
    private function publishBa($id)
    {
        $identity = PerizinanIdentity::find($id);
        $data = $identity->prov_validation_data ?? [];
        $data['ba_published_at'] = now()->toDateTimeString();
        $data['ba_signatures'] = [
            'provinsi' => ['name' => 'Prov', 'instansi' => 'Prov', 'phone' => '1', 'approved_at' => now()->toDateTimeString(), 'token' => 't1'],
            'ptsp' => ['name' => 'PTSP', 'instansi' => 'PTSP', 'phone' => '2', 'approved_at' => now()->toDateTimeString(), 'token' => 't2'],
            'kabkota' => ['name' => 'Kab', 'instansi' => 'Kab', 'phone' => '3', 'approved_at' => now()->toDateTimeString(), 'token' => 't3'],
        ];
        $identity->prov_validation_data = $data;
        $identity->save();
    }

    /**
     * Helper to simulate BA retraction (unpublish).
     */
    private function unpublishBa($id)
    {
        $identity = PerizinanIdentity::find($id);
        $data = $identity->prov_validation_data ?? [];
        unset($data['ba_published_at']);
        $identity->prov_validation_data = $data;
        $identity->save();
    }

    // =====================================================================
    // SKENARIO TEST
    // =====================================================================

    /**
     * 1) test_puskesmas_view_published_ba
     * Login Puskesmas → buka BA yang sudah dipublikasi → data lengkap tampil
     */
    public function test_puskesmas_view_published_ba()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            $this->publishBa($id);

            $this->loginPuskesmas($browser);

            $browser->visit('/admin/main/perizinan')
                    ->waitForText('Berita Acara Kelulusan Izin Terbit!')
                    ->clickLink('Tinjau Berita Acara Final')
                    ->waitForText('BERITA ACARA PENILAIAN DAN VALIDASI LAPANGAN')
                    ->assertSee('Hasil Penilaian & Validasi Instrumen')
                    ->assertSee('TOTAL SKOR AKHIR')
                    ->assertSee('Melengkapi alat kesehatan dasar yang belum tersedia');
        });
    }

    /**
     * 2) test_puskesmas_download_ba_pdf
     * Puskesmas klik "Unduh PDF" → file berhasil diunduh (verifikasi endpoint terlayani tanpa error)
     */
    public function test_puskesmas_download_ba_pdf()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            $this->publishBa($id);

            $this->loginPuskesmas($browser);

            // Directly visit the PDF download route as Puskesmas owner and check it loads successfully
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-pdf")
                    ->assertDontSee('Exception')
                    ->assertDontSee('Error')
                    ->assertDontSee('FatalError');
        });
    }

    /**
     * 3) test_puskesmas_see_conclusion
     * Kesimpulan rekomendasi (Izin Permanen/Sementara/Tidak) tampil sesuai skor
     */
    public function test_puskesmas_see_conclusion()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureRtlFilled($id);
            $this->publishBa($id);

            $this->loginPuskesmas($browser);

            // A. Test Izin Permanen (Score 50/50)
            foreach ([3, 4, 5, 6] as $instrumenNo) {
                PerizinanProvValidation::updateOrCreate(
                    ['identity_id' => $id, 'instrumen_no' => $instrumenNo],
                    ['percentage' => 100.00]
                );
            }
            PerizinanInstrument6::where('identity_id', $id)->update(['sdm_persentase' => 100.00]);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('Kesimpulan Rekomendasi Izin')
                    ->assertSee('IZIN PERMANEN');

            // B. Test Izin Sementara (Score 25/50)
            // Bangunan (3) 65% -> 5 points
            // Prasarana (4) 65% -> 5 points
            // Peralatan (5) 55% -> 5 points
            // Obat (6) 55% -> 5 points
            // SDM (7) 55% -> 5 points
            // Total score: 25
            foreach ([3, 4, 5, 6] as $instrumenNo) {
                $percentage = ($instrumenNo === 3 || $instrumenNo === 4) ? 65.00 : 55.00;
                PerizinanProvValidation::updateOrCreate(
                    ['identity_id' => $id, 'instrumen_no' => $instrumenNo],
                    ['percentage' => $percentage]
                );
            }
            PerizinanInstrument6::where('identity_id', $id)->update(['sdm_persentase' => 55.00]);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('Kesimpulan Rekomendasi Izin')
                    ->assertSee('IZIN SEMENTARA');

            // C. Test Tidak Diberikan Izin (Score 0/50)
            foreach ([3, 4, 5, 6] as $instrumenNo) {
                PerizinanProvValidation::updateOrCreate(
                    ['identity_id' => $id, 'instrumen_no' => $instrumenNo],
                    ['percentage' => 0.00]
                );
            }
            PerizinanInstrument6::where('identity_id', $id)->update(['sdm_persentase' => 0.00]);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->waitForText('Kesimpulan Rekomendasi Izin')
                    ->assertSee('TIDAK DIBERIKAN IZIN');
        });
    }

    /**
     * 4) test_puskesmas_access_ba_before_publish
     * Coba akses BA sebelum dipublikasi → 403 Forbidden
     */
    public function test_puskesmas_access_ba_before_publish()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            $this->unpublishBa($id); // Retract publication

            $this->loginPuskesmas($browser);

            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->assertSee('403')
                    ->assertSee('Forbidden');
        });
    }

    /**
     * 5) test_other_puskesmas_cannot_access
     * Puskesmas lain coba akses BA yang bukan miliknya → 403 Forbidden
     */
    public function test_other_puskesmas_cannot_access()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->ensureRtlFilled($id);
            $this->publishBa($id);

            // Setup a different Puskesmas user in DB
            $otherPuskesmas = Admins::where('email', 'otherpuskesmas@gmail.com')->first();
            if (!$otherPuskesmas) {
                $otherPuskesmas = Admins::create([
                    'name' => 'Puskesmas Lain',
                    'email' => 'otherpuskesmas@gmail.com',
                    'password' => bcrypt('password'),
                    'region_id' => 1,
                ]);
                $otherPuskesmas->assignRole('Puskesmas');
            }

            // Log in as other Puskesmas
            $this->loginPuskesmas($browser, 'otherpuskesmas@gmail.com');

            // Try to view PUSKESMASTEST's BA
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/ba-preview")
                    ->assertSee('403')
                    ->assertSee('Forbidden');
        });
    }
}
