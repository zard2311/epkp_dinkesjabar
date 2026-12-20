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
use App\Dinkes\PerizinanRtlUpload;
use App\Admins;

class RtlPerbaikanTest extends DuskTestCase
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
     * Helper to authenticate as Dinkes Provinsi (SuperAdmin).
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
     * Get or create testing identity.
     */
    private function setupPublishedBa()
    {
        $admin = Admins::where('email', 'PUSKESMASTEST@gmail.com')->first();
        $kabAdmin = Admins::where('email', 'farmasikabupatenbekasi@gmail.com')->first();
        if ($admin && $kabAdmin) {
            $admin->region_id = $kabAdmin->region_id;
            $admin->save();
        }

        $year = (int) date('Y');
        $identity = PerizinanIdentity::updateOrCreate(
            ['admin_id' => $admin->id, 'year' => $year],
            [
                'nama_puskesmas' => 'PUSKESMAS TEST DUSK',
                'nama_pengisi' => 'Test Pengisi',
                'tanggal_pengisian' => date('Y-m-d'),
                'is_terakreditasi' => 0,
            ]
        );

        // Complete instruments
        PerizinanInstrument1::updateOrCreate(
            ['identity_id' => $identity->id],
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
        PerizinanInstrument2::updateOrCreate(['identity_id' => $identity->id], $bangunanData);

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
        PerizinanInstrument3::updateOrCreate(['identity_id' => $identity->id], $prasaranaData);

        PerizinanInstrument4::updateOrCreate(
            ['identity_id' => $identity->id],
            [
                'peralatan_total_bobot' => 1460,
                'peralatan_total_terisi' => 1460,
                'peralatan_persentase' => 100.00,
                'peralatan_skor' => 10,
            ]
        );
        PerizinanInstrument4Answer::where('identity_id', $identity->id)->delete();
        $answers = [];
        for ($i = 1; $i <= 1460; $i++) {
            $answers[] = [
                'identity_id' => $identity->id,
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
            ['identity_id' => $identity->id],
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
            ['identity_id' => $identity->id],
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

        PerizinanKelengkapanDocument::updateOrCreate(
            ['identity_id' => $identity->id],
            [
                'dokumen_sertifikat_tanah' => 'uploads/test.pdf',
                'dokumen_kajian_kelayakan' => 'uploads/test.pdf',
                'dokumen_pengelolaan_lingkungan' => 'uploads/test.pdf',
                'original_filenames' => ['1' => 'test.pdf', '2' => 'test.pdf', '3' => 'test.pdf']
            ]
        );

        // Validation records
        foreach ([3, 4, 5, 6] as $instrumenNo) {
            PerizinanProvValidation::updateOrCreate(
                ['identity_id' => $identity->id, 'instrumen_no' => $instrumenNo],
                [
                    'validation_answers' => ['test_answer' => '1'],
                    'total_ya' => 1,
                    'total_terisi' => 1,
                    'percentage' => 100.00,
                    'validated_by' => Admins::where('email', 'DINKESPROV@gmail.com')->first()->id,
                ]
            );
        }

        // Set RTL and publish BA
        $data = $identity->prov_validation_data ?? [];
        $data['rtls'] = [
            ['action' => 'Melengkapi alat kesehatan dasar', 'date' => date('Y-m-d', strtotime('+3 days'))],
            ['action' => 'Melakukan pembaruan profil sdm', 'date' => date('Y-m-d', strtotime('-1 days'))], // Past deadline (late test)
        ];
        $data['ba_published_at'] = now()->toDateTimeString();
        $data['ba_signatures'] = [
            'provinsi' => ['name' => 'Prov', 'instansi' => 'Prov', 'phone' => '1', 'approved_at' => now()->toDateTimeString(), 'token' => 't1'],
            'ptsp' => ['name' => 'PTSP', 'instansi' => 'PTSP', 'phone' => '2', 'approved_at' => now()->toDateTimeString(), 'token' => 't2'],
            'kabkota' => ['name' => 'Kab', 'instansi' => 'Kab', 'phone' => '3', 'approved_at' => now()->toDateTimeString(), 'token' => 't3'],
        ];
        unset($data['rtl_reminder']); // clear reminder history
        
        $identity->prov_validation_data = $data;
        $identity->save();

        // Clear existing uploads for clean test
        PerizinanRtlUpload::where('identity_id', $identity->id)->delete();

        return $identity->id;
    }

    /**
     * Test that Puskesmas can upload RTL perbaikan proof files.
     */
    public function test_puskesmas_can_upload_rtl_perbaikan_proof()
    {
        $id = $this->setupPublishedBa();

        $this->browse(function (Browser $browser) use ($id) {
            $this->loginPuskesmas($browser);
            
            $browser->visit('/admin/main/perizinan')
                    ->waitForText('Perbaikan Rencana Tindak Lanjut (RTL)')
                    ->clickLink('Upload Bukti')
                    ->waitForLocation('/admin/main/perizinan/rtl-perbaikan/' . $id)
                    ->assertSee('Perbaikan Rencana Tindak Lanjut (RTL)')
                    ->assertSee('Melengkapi alat kesehatan dasar')
                    ->assertSee('Melakukan pembaruan profil sdm');

            $tempFile = tempnam(sys_get_temp_dir(), 'rtl_test_') . '.txt';
            file_put_contents($tempFile, 'Dusk test contents for RTL repair.');

            $browser->within('.card-rtl-item', function (Browser $card) use ($tempFile) {
                $card->type('description', 'Deskripsi bukti dokumen perbaikan.')
                     ->attach('file', $tempFile)
                     ->press('Unggah Bukti');
            });

            $browser->waitForText('Berhasil mengunggah bukti perbaikan RTL.');
            $this->clearOverlays($browser);

            $keterangan = $browser->script("return document.querySelector('.table tbody tr td:nth-child(3)').textContent.trim();")[0];
            $this->assertEquals('Deskripsi bukti dokumen perbaikan.', $keterangan);

            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        });
    }

    /**
     * Test that Dinkes Provinsi can monitor and review Puskesmas RTL perbaikan.
     */
    public function test_dinkes_provinsi_can_monitor_and_review_rtl_perbaikan()
    {
        $id = $this->setupPublishedBa();

        // Programmatically insert a dummy upload first
        PerizinanRtlUpload::create([
            'identity_id' => $id,
            'rtl_index' => 0,
            'file_path' => 'uploads/test_rtl.pdf',
            'original_filename' => 'test_rtl.pdf',
            'description' => 'Deskripsi bukti dokumen perbaikan.',
            'uploaded_by' => Admins::where('email', 'PUSKESMASTEST@gmail.com')->first()->id,
            'is_accepted' => false,
        ]);

        $this->browse(function (Browser $browser) use ($id) {
            $this->loginProvinsi($browser);

            $browser->visit('/admin/main/perizinan/prov/monitoring-rtl')
                    ->waitForText('Rencana Tindak Lanjut (RTL)')
                    ->assertSee('PUSKESMAS TEST DUSK')
                    ->assertSee('PROSES PERBAIKAN');

            $detailUrl = $browser->script("
                const rtlCard = Array.from(document.querySelectorAll('.card')).find(c => c.textContent.includes('Rencana Tindak Lanjut (RTL)'));
                const rows = Array.from(rtlCard.querySelectorAll('table tbody tr'));
                const targetRow = rows.find(r => r.textContent.includes('PUSKESMAS TEST DUSK'));
                return targetRow ? targetRow.querySelector('a[href*=\"monitoring-rtl\"]').getAttribute('href') : null;
            ")[0];

            $this->assertNotNull($detailUrl);
            $browser->visit($detailUrl)
                    ->waitForLocation('/admin/main/perizinan/prov/monitoring-rtl/' . $id)
                    ->assertSee('Detail Progres')
                    ->assertSee('Deskripsi bukti dokumen perbaikan.');

            $provStatus = $browser->script("return document.querySelector('.table tbody tr td:nth-child(4)').textContent.trim();")[0];
            $this->assertTrue(strpos($provStatus, 'Tepat Waktu') !== false);

        });
    }

    /**
     * Test that Puskesmas receives warning/reminder alerts from Dinkes Provinsi.
     */
    public function test_puskesmas_receives_reminder_alert_from_dinkes()
    {
        $id = $this->setupPublishedBa();

        $this->browse(function (Browser $browser) use ($id) {
            $this->loginPuskesmas($browser);

            $browser->visit('/admin/main/assessment')
                    ->waitForText('Notifikasi')
                    ->assertSee('Pengingat Sistem: Segera lengkapi bukti perbaikan RTL yang telah melewati batas waktu');
        });
    }
}
