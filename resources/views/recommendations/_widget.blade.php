{{-- ===========================================================
     Recommendation Widget — on-demand (Page 2 spec)
     ===========================================================
     Inline mode (report row):

         @include('recommendations._widget', [
             'layout' => 'inline',
             'puskesmasId' => $item->user_id,
             'indicatorId' => $p->indicator->id,
             'year' => $data->year,
             'triwulan' => $data->type,
             'existingValue' => $p->recomendation ?? '',
             'textareaName' => 'recomendation[]',
             'rows' => 10,
             'rowId' => $recRowId,
             'performanceId' => $p->id,
             'encIId' => $recIIdEnc,
             'encSaId' => $recSaIdEnc,
             'encAId' => $recAIdEnc,
             'cluster' => $recCluster,
             'readonly' => !$isAssessmentOpen,
         ])

     Standalone mode (detail page / demo):

         @include('recommendations._widget', [
             'layout' => 'standalone',
             'puskesmasId' => $puskesmas->id,
             'indicatorId' => $indicator->id,
             'year' => 2026,
             'triwulan' => 2,
         ])

     Assets (once per layout):

         <link rel="stylesheet" href="{{ asset('css/recommendation-widget.css') }}">
         <script defer src="{{ asset('js/recommendation-widget.js') }}"></script>
=========================================================== --}}

@php
    $_widgetId = 'rec-widget-' . uniqid();
    $_layout = $layout ?? 'inline';
    $_mode = $mode ?? 'single';
    $_year = $year ?? date('Y');
    $_triwulan = $triwulan ?? (int) ceil((int) date('n') / 3);
    $_version = $version ?? 'v2_2026q2';
    $_twLabel = ['I', 'II', 'III', 'IV'][$_triwulan - 1] ?? (string) $_triwulan;
    $_textareaName = $textareaName ?? 'recomendation';
    $_existingValue = $existingValue ?? '';
    $_rows = isset($rows) ? (int) $rows : 4;
    $_readonly = !empty($readonly);
    $_rowId = $rowId ?? $_widgetId;
    $_textareaId = $textareaId ?? ('textarea-' . $_rowId);
    $_textareaClass = trim('rec-widget__textarea form-control rec-report-textarea ' . ($textareaClass ?? 'only-screen'));
    // Tombol AI tetap tampil meski readonly (assessment ditutup) — hanya untuk melihat saran, bukan mengisi.
    // Kirim showAiButton=false secara eksplisit untuk menyembunyikan sepenuhnya.
    $_showAiButton = !isset($showAiButton) || $showAiButton;
    $_cluster = isset($cluster) ? (int) $cluster : 0;
@endphp

<div
    id="{{ $_widgetId }}"
    class="rec-widget rec-widget--{{ $_layout }}"
    data-rec-widget="true"
    data-api-base="{{ url('/api') }}"
    data-layout="{{ $_layout }}"
    data-mode="{{ $_mode }}"
    data-puskesmas-id="{{ $puskesmasId }}"
    @if($_mode === 'single')
    data-indicator-id="{{ $indicatorId }}"
    @endif
    data-year="{{ $_year }}"
    data-triwulan="{{ $_triwulan }}"
    data-version="{{ $_version }}"
    data-csrf="{{ csrf_token() }}"
    @if($_layout === 'inline')
    data-row-id="{{ $_rowId }}"
    data-performance-id="{{ $performanceId ?? '' }}"
    data-management-id="{{ $managementId ?? '' }}"
    data-cluster="{{ $_cluster }}"
    @endif
>
    @if($_layout === 'standalone')
    <div class="rec-widget__header">
        <h3 class="rec-widget__title">
            <span class="rec-widget__icon">💡</span>
            Rekomendasi Tindak Lanjut
        </h3>
        <div class="rec-widget__meta">
            <span class="rec-widget__badge">{{ strtoupper($_version) }}</span>
            <span class="rec-widget__period">{{ $_year }} · Triwulan {{ $_twLabel }}</span>
        </div>
    </div>
    @endif

    @if($_layout === 'inline')
    <textarea
        name="{{ $_textareaName }}"
        id="{{ $_textareaId }}"
        rows="{{ $_rows }}"
        cols="30"
        class="{{ $_textareaClass }}"
        @if($_readonly) readonly @endif
        @if(!empty($encIId)) data-i-id="{{ $encIId }}" @endif
        @if(!empty($encSaId)) data-sa-id="{{ $encSaId }}" @endif
        @if(!empty($encAId)) data-a-id="{{ $encAId }}" @endif
        data-print-target="print-{{ $_rowId }}"
    data-row-id="{{ $_rowId }}"
    data-performance-id="{{ $performanceId ?? '' }}"
    data-cluster="{{ $_cluster }}"
        data-last-saved="{{ $_existingValue }}"
        data-rec-textarea="true"
        {!! $extraTextareaAttrs ?? '' !!}
    >{{ $_existingValue }}</textarea>

    @if(!empty($showSaveStatus))
    <small class="rec-save-status rec-save-status-{{ $_rowId }} text-muted only-screen"></small>
    @endif

    @if($_showAiButton)
    <button type="button"
            class="btn btn-sm {{ $_readonly ? 'btn-outline-secondary' : 'btn-outline-primary' }} btn-block rec-widget__load mt-2"
            data-rec-load="true"
            title="{{ $_readonly ? 'Lihat saran AI (assessment sudah ditutup, tidak dapat diedit)' : 'Muat saran AI untuk diisikan ke rekomendasi' }}">
        <i class="fas fa-magic"></i> {{ $_readonly ? 'Lihat Saran AI' : 'Muat Saran AI' }}
    </button>
    @endif
    @elseif($_layout === 'standalone')
    <div class="rec-widget__toolbar">
        <button type="button" class="rec-widget__load btn btn-sm btn-outline-primary" data-rec-load="true">
            <i class="fas fa-magic"></i> Muat Saran AI
        </button>
    </div>
    @endif

    <div class="rec-widget__panel" data-rec-panel hidden>
        <div class="rec-widget__loading" data-rec-loading hidden>
            <div class="rec-widget__spinner" aria-hidden="true"></div>
            <span>Memuat rekomendasi…</span>
        </div>

        <div class="rec-widget__cards" data-rec-cards></div>

        <div class="rec-widget__error" data-rec-error hidden>
            <strong>Gagal memuat rekomendasi.</strong>
            <p data-rec-error-message></p>
            <button type="button" class="rec-widget__retry" data-rec-retry>Coba lagi</button>
        </div>

        <div class="rec-widget__skip" data-rec-skip hidden></div>

        <div class="text-right">
            <button type="button" class="rec-widget__dismiss-all btn btn-sm btn-outline-secondary btn-block rec-btn-dismiss mt-2" data-rec-dismiss-all hidden>
                <i class="fas fa-times"></i> Lewati semua
            </button>
        </div>
    </div>

    @if($_layout === 'inline')
    <input type="hidden" data-rec-selected-rec-id value="">
    <input type="hidden" data-rec-original-card-text value="">
    <input type="hidden" data-rec-urgency-snapshot value="">
    @endif
</div>
