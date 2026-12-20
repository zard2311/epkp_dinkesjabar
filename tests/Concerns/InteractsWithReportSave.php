<?php

namespace Tests\Concerns;

use Laravel\Dusk\Browser;

/**
 * Helper autosave rekomendasi per baris di halaman Report.
 */
trait InteractsWithReportSave
{
    /**
     * @param Browser $browser
     * @param string $textareaId
     * @param string $text
     * @return void
     */
    protected function setTextareaValue(Browser $browser, $textareaId, $text)
    {
        $selector = '#' . $textareaId;
        $browser->script(
            'var el = document.querySelector(' . json_encode($selector) . ');'
            . 'if (el) {'
            . '  el.scrollIntoView({block: "center"});'
            . '  el.value = ' . json_encode($text) . ';'
            . '  el.dispatchEvent(new Event("input", {bubbles: true}));'
            . '  el.dispatchEvent(new Event("change", {bubbles: true}));'
            . '}'
        );
        $browser->pause(400);
    }

    /**
     * @param Browser $browser
     * @param string $rowId
     * @return void
     */
    protected function waitForPerRowSaved(Browser $browser, $rowId)
    {
        for ($i = 0; $i < 25; $i++) {
            $saved = $browser->script(
                'var el = document.querySelector(".rec-save-status-' . $rowId . '");'
                . 'return el && el.textContent.indexOf("Tersimpan") !== -1;'
            )[0];
            if ($saved) {
                return;
            }
            $browser->pause(300);
        }

        $this->fail('Status simpan per baris belum menampilkan Tersimpan untuk ' . $rowId);
    }

    /**
     * @param Browser $browser
     * @param string $rowId
     * @return void
     */
    protected function saveRowRecommendation(Browser $browser, $rowId)
    {
        $textareaId = 'textarea-' . $rowId;
        $browser->script(
            'var el = document.querySelector(' . json_encode('#' . $textareaId) . ');'
            . 'if (el) { el.blur(); }'
        );
        $this->waitForPerRowSaved($browser, $rowId);
        $browser->pause(500);
    }
}
