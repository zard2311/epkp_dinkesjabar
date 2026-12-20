<?php

namespace Tests\Concerns;

use Laravel\Dusk\Browser;

trait InteractsWithRecommendationWidget
{
    /**
     * @param string $rowId
     * @return string
     */
    protected function recWidgetSelector($rowId)
    {
        return '[data-rec-widget][data-row-id="' . $rowId . '"]';
    }

    /**
     * @param Browser $browser
     * @param string $rowId
     * @return void
     */
    protected function scrollToRecWidget(Browser $browser, $rowId)
    {
        $textareaId = '#textarea-' . $rowId;
        $browser->script(
            'var el = document.querySelector(' . json_encode($textareaId) . ');'
            . 'if (el) { el.scrollIntoView({block: "center"}); }'
        );
        $browser->pause(400);
    }

    /**
     * @param Browser $browser
     * @param string $rowId
     * @param bool $waitForLoading Tunggu teks loading (nonaktifkan untuk mock fetch yang selesai instan)
     * @return void
     */
    protected function clickMuatSaranAi(Browser $browser, $rowId, $waitForLoading = true)
    {
        $loadBtn = $this->recWidgetSelector($rowId) . ' [data-rec-load]';
        $this->scrollToRecWidget($browser, $rowId);
        $browser->waitFor($loadBtn, 15)
            ->click($loadBtn);

        if ($waitForLoading) {
            $browser->waitForText('Memuat rekomendasi', 10);
        }
    }

    /**
     * @param Browser $browser
     * @param string $rowId
     * @return void
     */
    protected function waitForRecommendationCards(Browser $browser, $rowId)
    {
        $browser->waitFor($this->recWidgetSelector($rowId) . ' .rec-widget__card', 45);
    }

    /**
     * @param Browser $browser
     * @param string $rowId
     * @return void
     */
    protected function clickGunakanIni(Browser $browser, $rowId)
    {
        $btnSelector = $this->recWidgetSelector($rowId) . ' .rec-widget__card-use';

        for ($i = 0; $i < 24; $i++) {
            $ready = $browser->script(
                'var btn = document.querySelector(' . json_encode($btnSelector) . ');'
                . 'return btn && btn.offsetParent !== null;'
            )[0];
            if ($ready) {
                break;
            }
            $browser->pause(250);
        }

        $browser->script(
            'var btn = document.querySelector(' . json_encode($btnSelector) . ');'
            . 'if (btn) { btn.scrollIntoView({block: "center"}); btn.click(); }'
        );
        $browser->pause(800);
    }
}
