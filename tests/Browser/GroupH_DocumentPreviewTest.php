<?php

namespace Tests\Browser;

use App\Dinkes\Performance;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Kelompok H — Preview Dokumen Evidence (FR-06, FR-07)
 *
 * Mapping: docs/functional-test-cases-rekomendasi.md
 * TC.DOC.001 – TC.DOC.005
 */
class GroupH_DocumentPreviewTest extends DuskTestCase
{
    /** @var string */
    protected $samplePdfPath;

    /** @var string|null */
    protected $oversizedFilePath;

    public function setUp(): void
    {
        parent::setUp();

        $this->samplePdfPath = realpath(__DIR__ . '/../fixtures/dusk-sample.pdf');
        $this->oversizedFilePath = storage_path('app/dusk-oversized-upload.pdf');

        if (!is_file($this->oversizedFilePath)) {
            file_put_contents($this->oversizedFilePath, str_repeat('0', (5121 * 1024)));
        }
    }

    public function tearDown(): void
    {
        if ($this->oversizedFilePath && is_file($this->oversizedFilePath)) {
            @unlink($this->oversizedFilePath);
        }

        parent::tearDown();
    }

    /**
     * @param Browser $browser
     * @return void
     */
    protected function dismissSwalIfPresent(Browser $browser)
    {
        $hasSwal = $browser->script('return !!document.querySelector(".swal-button");')[0];
        if ($hasSwal) {
            $browser->script('var b = document.querySelector(".swal-button"); if (b) { b.click(); }');
            $browser->pause(400);
        }
    }

    /**
     * @param Browser $browser
     * @param int $partId
     * @return Browser
     */
    protected function visitPerformancePage(Browser $browser, $partId)
    {
        $browser->visit($this->performancePath($partId))
            ->pause(500);

        $this->dismissSwalIfPresent($browser);

        return $browser;
    }

    /**
     * @param Browser $browser
     * @param int $indicatorId
     * @return void
     */
    protected function openDocPreviewOnRow(Browser $browser, $indicatorId)
    {
        $rowSelector = '#row' . $indicatorId;

        $browser->waitFor($rowSelector, 15);
        $browser->script(
            'var row = document.querySelector(' . json_encode($rowSelector) . ');'
            . 'var btn = row ? row.querySelector("[data-target=\'#docPreviewModal\']") : null;'
            . 'if (btn) { btn.scrollIntoView({block: "center"}); btn.click(); }'
        );
        $browser->pause(500)
            ->waitFor('#docPreviewModal', 10)
            ->waitForText('Preview Dokumen Pendukung', 10);
    }

    /**
     * @param Browser $browser
     * @return void
     */
    protected function waitForPreviewLoaded(Browser $browser)
    {
        for ($i = 0; $i < 30; $i++) {
            $state = $browser->script(
                'var body = document.querySelector("#docPreviewBody");'
                . 'if (!body) { return {loading: true}; }'
                . 'var text = body.textContent || "";'
                . 'return {'
                . '  loading: text.indexOf("Memuat dokumen") !== -1,'
                . '  hasEmbed: !!body.querySelector("embed"),'
                . '  hasImg: !!body.querySelector("img"),'
                . '  notFound: text.indexOf("Dokumen belum tersedia di local storage ini") !== -1'
                . '};'
            )[0];

            if (!empty($state['hasEmbed']) || !empty($state['hasImg']) || !empty($state['notFound'])) {
                return;
            }

            if (empty($state['loading'])) {
                return;
            }

            $browser->pause(500);
        }
    }

    /**
     * @param int $saId
     * @param int $indicatorId
     * @return void
     */
    protected function deletePerformanceIfExists($saId, $indicatorId)
    {
        $performance = Performance::where('sa_id', $saId)
            ->where('i_id', $indicatorId)
            ->whereNull('deleted_at')
            ->first();

        if ($performance) {
            $performance->delete();
        }
    }

    /**
     * TC.DOC.001 — Dinkes preview dokumen PDF tanpa download (positif)
     *
     * @return void
     */
    public function test_tc_doc_001_preview_pdf_superadmin()
    {
        $partId = config('dusk.doc_pdf_part_id');
        $indicatorId = config('dusk.doc_pdf_indicator_id');

        $this->browse(function (Browser $browser) use ($partId, $indicatorId) {
            $this->actingAsSuperAdmin($browser);
            $this->visitPerformancePage($browser, $partId);
            $this->openDocPreviewOnRow($browser, $indicatorId);
            $this->waitForPreviewLoaded($browser);

            $browser->assertPresent('#docPreviewBody embed');
            $embedType = $browser->attribute('#docPreviewBody embed', 'type');
            $this->assertStringContainsString('pdf', strtolower((string) $embedType));

            $previewUrl = $browser->attribute('#docPreviewBody embed', 'src');
            $this->assertStringContainsString('preview', $previewUrl);

            $info = $browser->script(
                'var xhr = new XMLHttpRequest();'
                . 'xhr.open("HEAD", ' . json_encode($previewUrl) . ', false);'
                . 'xhr.send();'
                . 'return {'
                . '  status: xhr.status,'
                . '  disposition: xhr.getResponseHeader("Content-Disposition")'
                . '};'
            )[0];

            $this->assertEquals(200, $info['status']);
            $this->assertStringContainsString('inline', strtolower((string) $info['disposition']));
        });
    }

    /**
     * TC.DOC.002 — Dinkes preview dokumen gambar JPG/PNG (positif)
     *
     * @return void
     */
    public function test_tc_doc_002_preview_image_superadmin()
    {
        $partId = config('dusk.doc_image_part_id');
        $indicatorId = config('dusk.doc_image_indicator_id');

        $this->browse(function (Browser $browser) use ($partId, $indicatorId) {
            $this->actingAsSuperAdmin($browser);
            $this->visitPerformancePage($browser, $partId);
            $this->openDocPreviewOnRow($browser, $indicatorId);
            $this->waitForPreviewLoaded($browser);

            $browser->assertPresent('#docPreviewBody img');

            $imgSrc = $browser->attribute('#docPreviewBody img', 'src');
            $this->assertNotEmpty($imgSrc);
        });
    }

    /**
     * TC.DOC.003 — Puskesmas upload dan preview dokumen sendiri (positif)
     *
     * @return void
     */
    public function test_tc_doc_003_puskesmas_upload_dan_preview()
    {
        $partId = config('dusk.doc_upload_part_id');
        $indicatorId = config('dusk.doc_upload_indicator_id');
        $saId = config('dusk.doc_upload_sa_id');
        $modalId = 'create' . $indicatorId;
        $rowSelector = '#row' . $indicatorId;

        $this->deletePerformanceIfExists($saId, $indicatorId);

        try {
            $this->browse(function (Browser $browser) use ($partId, $indicatorId, $modalId, $rowSelector) {
                $this->actingAsPuskesmas($browser);
                $this->visitPerformancePage($browser, $partId);

                $browser->waitFor($rowSelector, 15);
                $browser->script(
                    'var btn = document.querySelector(' . json_encode($rowSelector . ' a[data-target="#' . $modalId . '"]') . ');'
                    . 'if (btn) { btn.click(); }'
                );
                $browser->waitFor('#' . $modalId, 10)
                    ->type('#' . $modalId . ' input[name=numerator]', '12')
                    ->type('#' . $modalId . ' input[name=denominator]', '100')
                    ->attach('#' . $modalId . ' input[name=document]', $this->samplePdfPath);

                $browser->within('#' . $modalId, function (Browser $modal) {
                    $modal->press('Simpan');
                });

                $browser->waitForText('Berhasil Tersimpan', 20);
                $this->dismissSwalIfPresent($browser);

                $browser->waitFor($rowSelector . ' [data-target="#docPreviewModal"]', 15);
                $this->openDocPreviewOnRow($browser, $indicatorId);
                $this->waitForPreviewLoaded($browser);

                $browser->assertPresent('#docPreviewBody embed');
            });
        } finally {
            $this->deletePerformanceIfExists($saId, $indicatorId);
        }
    }

    /**
     * TC.DOC.004 — Upload file lebih dari 5MB ditolak (negatif)
     *
     * @return void
     */
    public function test_tc_doc_004_upload_file_lebih_5mb_ditolak()
    {
        $partId = config('dusk.doc_upload_part_id');
        $indicatorId = config('dusk.doc_upload_indicator_id');
        $modalId = 'create' . $indicatorId;
        $rowSelector = '#row' . $indicatorId;

        $this->browse(function (Browser $browser) use ($partId, $indicatorId, $modalId, $rowSelector) {
            $this->actingAsPuskesmas($browser);
            $this->visitPerformancePage($browser, $partId);

            $browser->waitFor($rowSelector, 15);
            $browser->script(
                'var btn = document.querySelector(' . json_encode($rowSelector . ' a[data-target="#' . $modalId . '"]') . ');'
                . 'if (btn) { btn.click(); }'
            );

            $browser->waitFor('#' . $modalId, 10)
                ->type('#' . $modalId . ' input[name=numerator]', '8')
                ->type('#' . $modalId . ' input[name=denominator]', '100')
                ->attach('#' . $modalId . ' input[name=document]', $this->oversizedFilePath);

            $browser->within('#' . $modalId, function (Browser $modal) {
                $modal->press('Simpan');
            });

            $browser->waitForText('5120', 60);

            $this->assertNull(
                Performance::where('sa_id', config('dusk.doc_upload_sa_id'))
                    ->where('i_id', $indicatorId)
                    ->whereNull('deleted_at')
                    ->value('document')
            );
        });
    }

    /**
     * TC.DOC.005 — Preview dokumen tidak tersedia di storage (negatif)
     *
     * @return void
     */
    public function test_tc_doc_005_preview_file_tidak_ada_di_storage()
    {
        $partId = config('dusk.doc_missing_part_id');
        $indicatorId = config('dusk.doc_missing_indicator_id');

        $this->browse(function (Browser $browser) use ($partId, $indicatorId) {
            $this->actingAsSuperAdmin($browser);
            $this->visitPerformancePage($browser, $partId);
            $this->openDocPreviewOnRow($browser, $indicatorId);
            $this->waitForPreviewLoaded($browser);

            $browser->assertSee('Dokumen belum tersedia di local storage ini')
                ->assertDontSee('Memuat dokumen...');

            $downloadClass = $browser->attribute('#docPreviewDownloadBtn', 'class');
            $this->assertStringContainsString('disabled', (string) $downloadClass);
        });
    }
}
