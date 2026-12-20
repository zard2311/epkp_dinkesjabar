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

class PenyusunanRtlTest extends DuskTestCase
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
     * Helper to simulate all 4 instruments validated (instrumen 3,4,5,6).
     * This is required for the RTL "Kelola RTL" button to be enabled.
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
     * Helper to clear existing RTL data for an identity.
     */
    private function clearRtlData($id)
    {
        $identity = PerizinanIdentity::find($id);
        $data = $identity->prov_validation_data ?? [];
        unset($data['rtls']);
        $identity->prov_validation_data = $data;
        $identity->save();
    }

    // =====================================================================
    // TEST CASES
    // =====================================================================

    /**
     * 1) test_add_rtl_items
     * Login Provinsi → buka RTL → tambah 3 item (uraian + target waktu) → semua tersimpan
     */
    public function test_add_rtl_items()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->clearRtlData($id);

            $this->loginProvinsi($browser);

            // Navigate directly to RTL page
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/rtl")
                    ->waitForText('Rencana Tindak Lanjut (RTL)');

            // Row 1 already exists by default, fill it
            $browser->script("
                document.querySelector('textarea[name=\"rtls[0][action]\"]').value = 'Melengkapi alat kesehatan dasar yang belum tersedia';
                document.querySelector('input[name=\"rtls[0][date]\"]').value = 'Januari 2027';
            ");

            // Add row 2 by clicking "Tambah Rencana"
            $browser->click('#add-rtl-row');
            $browser->pause(500);
            $browser->script("
                document.querySelector('textarea[name=\"rtls[1][action]\"]').value = 'Perbaikan gedung bangunan utama puskesmas';
                document.querySelector('input[name=\"rtls[1][date]\"]').value = 'Februari 2027';
            ");

            // Add row 3
            $browser->click('#add-rtl-row');
            $browser->pause(500);
            $browser->script("
                document.querySelector('textarea[name=\"rtls[2][action]\"]').value = 'Pengadaan obat-obatan esensial sesuai standar';
                document.querySelector('input[name=\"rtls[2][date]\"]').value = 'Maret 2027';
            ");

            // Submit form by clicking "Simpan RTL"
            $browser->press('Simpan RTL');
            $browser->waitForLocation('/admin/main/perizinan');
            $this->clearOverlays($browser);

            // Verify in database that 3 RTL items are stored
            $identity = PerizinanIdentity::find($id);
            $rtls = $identity->prov_validation_data['rtls'] ?? [];
            $this->assertCount(3, $rtls);
            $this->assertEquals('Melengkapi alat kesehatan dasar yang belum tersedia', $rtls[0]['action']);
            $this->assertEquals('Januari 2027', $rtls[0]['date']);
            $this->assertEquals('Perbaikan gedung bangunan utama puskesmas', $rtls[1]['action']);
            $this->assertEquals('Februari 2027', $rtls[1]['date']);
            $this->assertEquals('Pengadaan obat-obatan esensial sesuai standar', $rtls[2]['action']);
            $this->assertEquals('Maret 2027', $rtls[2]['date']);
        });
    }

    /**
     * 2) test_delete_rtl_item
     * Hapus salah satu item RTL → item hilang dari daftar
     */
    public function test_delete_rtl_item()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);

            // Pre-populate 3 RTL items via database
            $identity = PerizinanIdentity::find($id);
            $data = $identity->prov_validation_data ?? [];
            $data['rtls'] = [
                ['action' => 'Item pertama untuk dihapus', 'date' => 'Januari 2027'],
                ['action' => 'Item kedua tetap ada', 'date' => 'Februari 2027'],
                ['action' => 'Item ketiga tetap ada', 'date' => 'Maret 2027'],
            ];
            $identity->prov_validation_data = $data;
            $identity->save();

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/rtl")
                    ->waitForText('Rencana Tindak Lanjut (RTL)');

            // Verify 3 rows exist
            $browser->assertSee('Item pertama untuk dihapus')
                    ->assertSee('Item kedua tetap ada')
                    ->assertSee('Item ketiga tetap ada');

            // Click the first delete button (remove "Item pertama untuk dihapus")
            $browser->script("document.querySelectorAll('.remove-rtl-row')[0].click();");
            $browser->pause(500);

            // The first row should be removed from UI
            $browser->assertDontSee('Item pertama untuk dihapus')
                    ->assertSee('Item kedua tetap ada')
                    ->assertSee('Item ketiga tetap ada');

            // Submit to persist the deletion
            $browser->press('Simpan RTL');
            $browser->waitForLocation('/admin/main/perizinan');
            $this->clearOverlays($browser);

            // Verify in database: only 2 items remain
            $identity = PerizinanIdentity::find($id);
            $rtls = $identity->fresh()->prov_validation_data['rtls'] ?? [];
            $this->assertCount(2, $rtls);
            $this->assertEquals('Item kedua tetap ada', $rtls[0]['action']);
            $this->assertEquals('Item ketiga tetap ada', $rtls[1]['action']);
        });
    }

    /**
     * 3) test_rtl_disabled_before_validation
     * Buka halaman perizinan saat 4 instrumen belum selesai divalidasi →
     * tombol "Kelola RTL" disabled (locked)
     */
    public function test_rtl_disabled_before_validation()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();

            // Make sure NO validation records exist (0/4 done)
            PerizinanProvValidation::where('identity_id', $id)->delete();
            $this->clearRtlData($id);

            $this->loginProvinsi($browser);
            $browser->visit('/admin/main/perizinan')
                    ->waitForText('Rencana Tindak Lanjut (RTL)');

            // The RTL section should show a disabled button with lock icon for PUSKESMAS TEST DUSK
            // because validation is not complete (0/4 instruments)
            $browser->assertSee('PUSKESMAS TEST DUSK');

            // The "Kelola RTL" button for this puskesmas should be disabled
            // We verify that a disabled button with title about "belum selesai" exists
            $disabledButtons = $browser->script("
                return document.querySelectorAll('button[disabled][title*=\"belum selesai\"]').length;
            ");
            $this->assertGreaterThan(0, $disabledButtons[0]);
        });
    }

    /**
     * 4) test_add_rtl_empty_fields
     * Tambah RTL tanpa isi uraian → controller filters empty rows → no data saved
     */
    public function test_add_rtl_empty_fields()
    {
        $this->browse(function (Browser $browser) {
            $id = $this->ensurePermohonanApproved();
            $this->ensureAllValidated($id);
            $this->clearRtlData($id);

            $this->loginProvinsi($browser);
            $browser->visit("/admin/main/perizinan/prov/identitas/{$id}/rtl")
                    ->waitForText('Rencana Tindak Lanjut (RTL)');

            // Leave the default textarea empty (don't type anything)
            // Just click "Simpan RTL" with empty action field
            $browser->press('Simpan RTL');
            $browser->waitForLocation('/admin/main/perizinan');
            $this->clearOverlays($browser);

            // Controller filters out empty action rows: $filteredRtls should be empty
            $identity = PerizinanIdentity::find($id);
            $rtls = $identity->prov_validation_data['rtls'] ?? [];
            $this->assertCount(0, $rtls, 'Empty action fields should be filtered out by controller');
        });
    }
}
