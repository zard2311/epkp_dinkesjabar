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

class UploadDokumenTest extends DuskTestCase
{
    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        $fixturesDir = __DIR__ . '/fixtures';
        if (!is_dir($fixturesDir)) {
            mkdir($fixturesDir, 0755, true);
        }
        
        // Minimal valid PDF content
        $pdfContent = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] >>\nendobj\nxref\n0 4\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \ntrailer\n<< /Size 4 /Root 1 0 R >>\nstartxref\n210\n%%EOF";
        file_put_contents($fixturesDir . '/test.pdf', $pdfContent);
        file_put_contents($fixturesDir . '/reupload.pdf', $pdfContent . "\n%reupload");
        file_put_contents($fixturesDir . '/test.exe', "MZdummy_exe");
    }

    public static function tearDownAfterClass(): void
    {
        parent::tearDownAfterClass();
        $fixturesDir = __DIR__ . '/fixtures';
        @unlink($fixturesDir . '/test.pdf');
        @unlink($fixturesDir . '/reupload.pdf');
        @unlink($fixturesDir . '/test.exe');
        @rmdir($fixturesDir);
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
    private function ensureSelfAssessmentComplete()
    {
        $id = $this->getIdentityId();
        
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

        // Complete Instrument 4 (Peralatan) - seed using the separate answers table to match schema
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
     * 1) test_upload_all_documents (Positive)
     * Login Puskesmas -> upload dokumen PDF -> Simpan -> semua file tersimpan, nama file tampil.
     */
    public function test_upload_all_documents()
    {
        $this->browse(function (Browser $browser) {
            $this->ensureSelfAssessmentComplete();
            $id = $this->getIdentityId();

            // Set to Perpanjangan (is_terakreditasi = 1) to test 5 slots (doc_1, doc_3, doc_4, doc_5, doc_6)
            PerizinanIdentity::where('id', $id)->update(['is_terakreditasi' => 1]);

            // Clear any previously uploaded documents
            PerizinanKelengkapanDocument::where('identity_id', $id)->delete();

            $this->loginPuskesmas($browser);
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/kelengkapan-dokumen");

            // Attach files to visible fields
            $pdfPath = __DIR__ . '/fixtures/test.pdf';
            $browser->attach('doc_1', $pdfPath)
                    ->attach('doc_3', $pdfPath)
                    ->attach('doc_4', $pdfPath)
                    ->attach('doc_5', $pdfPath)
                    ->attach('doc_6', $pdfPath);

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            // Assert that the files are saved and filenames are shown
            $browser->assertSee('test.pdf')
                    ->assertSee('Semua dokumen wajib untuk kategori Anda sudah terunggah');

            // Set to Baru (is_terakreditasi = 0) to test doc_2 (kajian kelayakan)
            PerizinanIdentity::where('id', $id)->update(['is_terakreditasi' => 0]);

            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/kelengkapan-dokumen")
                    ->attach('doc_2', $pdfPath);

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            $browser->assertSee('test.pdf');
        });
    }

    /**
     * 2) test_reupload_document (Positive)
     * Upload ulang salah satu dokumen -> file lama terganti, nama baru tampil.
     */
    public function test_reupload_document()
    {
        $this->browse(function (Browser $browser) {
            $this->ensureSelfAssessmentComplete();
            $id = $this->getIdentityId();

            // Set to Perpanjangan (is_terakreditasi = 1)
            PerizinanIdentity::where('id', $id)->update(['is_terakreditasi' => 1]);

            $this->loginPuskesmas($browser);
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/kelengkapan-dokumen");

            // Attach new file to doc_1
            $newPdfPath = __DIR__ . '/fixtures/reupload.pdf';
            $browser->attach('doc_1', $newPdfPath);

            $browser->press('Simpan')
                    ->waitForText('berhasil disimpan');

            $this->clearOverlays($browser);

            // Assert that the new filename is displayed
            $browser->assertSee('reupload.pdf');
        });
    }

    /**
     * 3) test_upload_invalid_format (Negative)
     * Upload file .exe -> sistem menolak dengan pesan error.
     */
    public function test_upload_invalid_format()
    {
        $this->browse(function (Browser $browser) {
            $this->ensureSelfAssessmentComplete();
            $id = $this->getIdentityId();

            // Set to Perpanjangan (is_terakreditasi = 1)
            PerizinanIdentity::where('id', $id)->update(['is_terakreditasi' => 1]);

            $this->loginPuskesmas($browser);
            $browser->visit("/admin/main/perizinan/self-assessment/{$id}/kelengkapan-dokumen");

            // Attach invalid .exe file to doc_1
            $exePath = __DIR__ . '/fixtures/test.exe';
            $browser->attach('doc_1', $exePath);

            $browser->press('Simpan')
                    ->waitForText('Tolong periksa kembali berkas yang diunggah')
                    ->assertSee('harus berupa berkas');
        });
    }

    /**
     * 4) test_upload_without_login (Negative)
     * Akses halaman upload tanpa login -> redirect ke login.
     */
    public function test_upload_without_login()
    {
        $this->browse(function (Browser $browser) {
            $this->ensureSelfAssessmentComplete();
            $id = $this->getIdentityId();

            $browser->visit('/admin/logout')
                    ->visit("/admin/main/perizinan/self-assessment/{$id}/kelengkapan-dokumen")
                    ->waitForLocation('/admin/login')
                    ->assertPathIs('/admin/login');
        });
    }
}
