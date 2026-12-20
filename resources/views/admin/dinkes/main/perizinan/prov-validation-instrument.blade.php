@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@push('css')
<style>
    .val-table thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #f6f9fc;
    }
    .answer-box {
        padding: 8px;
        border-radius: 4px;
        font-weight: bold;
        text-align: center;
    }
    .answer-ya { background-color: #e6fffa; color: #38a169; border: 1px solid #b2f5ea; }
    .answer-tidak { background-color: #fff5f5; color: #e53e3e; border: 1px solid #fed7d7; }
    .answer-na { background-color: #f7fafc; color: #718096; border: 1px solid #edf2f7; }
    
    .validation-col {
        background-color: #f0f7ff;
        border-left: 2px solid #2196f3 !important;
    }
    .sticky-summary {
        position: sticky;
        top: 80px; /* Di bawah navbar Argon */
        z-index: 5; /* Pastikan di bawah dropdown navbar */
        background: white;
        border-bottom: 2px solid #e9ecef;
    }
    .navbar-top {
        z-index: 1050 !important;
    }
    .btn-bulk-action {
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 4px;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
        line-height: 1.5;
        display: inline-block;
        text-align: center;
        vertical-align: middle;
        user-select: none;
        color: #fff !important;
        box-shadow: 0 4px 6px rgba(50,50,93,.11), 0 1px 3px rgba(0,0,0,.08);
    }
    .btn-bulk-ada {
        background-color: #2dce89;
        border-color: #2dce89;
    }
    .btn-bulk-ada:hover {
        background-color: #24b47e;
        border-color: #24b47e;
        transform: translateY(-1px);
    }

    /* Mobile Card View untuk Form Validasi Lapangan Perizinan */
    @media (max-width: 767.98px) {
        .sticky-summary {
            position: relative !important;
            top: 0 !important;
            z-index: 2 !important;
        }
        .val-score-panel {
            border-left: none !important;
            margin-left: 0 !important;
            padding-left: 0 !important;
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            border-top: 1px solid #e9ecef;
            width: 100%;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between !important;
        }
        .val-score-panel .val-score-box {
            flex: 1 1 42%;
            margin-right: 0 !important;
            background: #f8fafc;
            border-radius: 10px;
            padding: 8px 10px;
        }
        .val-score-panel .val-action-box {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .val-score-panel .val-action-box .btn {
            flex: 1 1 auto;
            margin-right: 0 !important;
        }
        .card-body > .table-responsive {
            overflow-x: visible !important;
        }
        .val-table,
        .val-table tbody {
            display: block !important;
            width: 100% !important;
        }
        .val-table thead {
            display: none !important;
        }
        .val-table tbody tr {
            display: block;
            width: 100%;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem;
            background: #ffffff;
        }
        .val-table tbody tr td {
            display: block;
            width: 100% !important;
            padding: 4px 0 !important;
            border: none !important;
            text-align: left !important;
        }
        .val-table tbody tr td[colspan] {
            background: #f1f5f9;
            padding: 10px 12px !important;
            border-radius: 8px;
            font-size: 0.85rem;
        }
        .val-table tbody tr td.validation-col {
            background: #f0f7ff !important;
            border-left: none !important;
            border: 1px solid #bfdbfe !important;
            border-radius: 10px;
            padding: 10px 12px !important;
            margin-top: 8px;
        }
        .val-table tbody tr td.validation-col::before {
            content: "Penilaian Dinas Provinsi";
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #1d4ed8;
            margin-bottom: 6px;
        }
        .val-table tbody tr td.validation-col .d-flex {
            justify-content: flex-start !important;
            flex-wrap: wrap;
            gap: 10px;
        }
    }
    }
    .btn-bulk-tidak {
        background-color: #f5365c;
        border-color: #f5365c;
    }
    .btn-bulk-tidak:hover {
        background-color: #ec1c47;
        border-color: #ec1c47;
        transform: translateY(-1px);
    }
    .btn-bulk-simpan {
        background-color: #5e72e4;
        border-color: #5e72e4;
        color: #fff !important;
    }
    .btn-bulk-simpan:hover {
        background-color: #324cdd;
        border-color: #324cdd;
        transform: translateY(-1px);
    }
    .row-highlight-peer {
        background-color: #fff8e1 !important;
        transition: background-color 1s ease;
    }
    .row-highlight-saved {
        background-color: #e8f5e9 !important;
        transition: background-color 1s ease;
    }
</style>
@endpush
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9 pb-5">
        <div class="row align-items-center mb-3">
            <div class="col-12">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">Perizinan</a></li>
                        @if(isset($isReadOnly) && $isReadOnly)
                            <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.kab.detail', $identity->id) }}">Tinjauan</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Instrumen {{ $instrumenNo }}</li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.prov.validate.index', $identity->id) }}">Validasi Lapangan</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Instrumen {{ $instrumenNo }}</li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>

        <div class="card shadow mb-4 sticky-summary">
            <div class="card-body py-3">
                <div class="row align-items-center">
                    <div class="col-12 col-md">
                        <h4 class="mb-0 text-primary"><i class="fas fa-check-double mr-2"></i> {{ in_array($instrumenNo, [1, 2, 7]) ? 'Tinjauan' : 'Validasi Lapangan' }}: Instrumen {{ $instrumenNo }}</h4>
                        <small class="text-muted">{{ $identity->nama_puskesmas }} — Tahun {{ $identity->year }}</small>
                    </div>
                    <div class="col-12 col-md-auto ml-md-auto mt-2 mt-md-0">
                        @if(isset($isReadOnly) && $isReadOnly)
                            <a href="{{ route('admin.main.perizinan.kab.detail', $identity->id) }}" class="btn btn-sm px-0 px-md-2" style="color: #5e72e4; font-weight: 500; background: transparent; border: none; box-shadow: none;">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Tinjauan
                            </a>
                        @else
                            <a href="{{ route('admin.main.perizinan.prov.validate.index', $identity->id) }}" class="btn btn-sm px-0 px-md-2" style="color: #5e72e4; font-weight: 500; background: transparent; border: none; box-shadow: none;">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                            </a>
                        @endif
                    </div>
                    @if(!in_array($instrumenNo, [1, 2, 7]))
                    <div class="col-12 col-md-auto d-flex align-items-center border-left ml-md-3 pl-md-3 val-score-panel">
                        <div class="mr-4 text-center val-score-box">
                            <small class="d-block text-uppercase font-weight-bold text-muted">Skor Puskesmas</small>
                            <span class="h4 mb-0">
                                @php
                                    $pScore = 0;
                                    if($instrumenNo === 3) $pScore = $puskesmasData->bangunan_persentase ?? 0;
                                    elseif($instrumenNo === 4) $pScore = $puskesmasData->prasarana_persentase ?? 0;
                                    elseif($instrumenNo === 5) $pScore = $puskesmasData->peralatan_persentase ?? 0;
                                    elseif($instrumenNo === 6) $pScore = $puskesmasData ? (($puskesmasData->obat_skor ?? 0) / 10 * 100) : 0;
                                    elseif($instrumenNo === 7) $pScore = $puskesmasData->sdm_persentase ?? 0;
                                @endphp
                                {{ number_format($pScore, 2) }}%
                            </span>
                        </div>
                        <div class="mr-4 text-center val-score-box">
                            <small class="d-block text-uppercase font-weight-bold text-primary">Skor Validasi Provinsi</small>
                            <span class="h4 mb-0 text-primary" id="validation-score-display">
                                {{ number_format($valRecord->percentage ?? 0, 2) }}%
                            </span>
                        </div>
                        @if(!isset($isReadOnly) || !$isReadOnly)
                        <div class="d-flex align-items-center val-action-box">
                            @if($valRecord)
                                <button type="button" id="btn-edit-validation" class="btn btn-outline-primary mr-2">
                                    <i class="fas fa-edit mr-1"></i> Edit Validasi
                                </button>
                            @endif
                            <button type="submit" id="btn-save-validation" form="form-validation" class="btn btn-success" @if($valRecord) style="display: none;" @endif>
                                <i class="fas fa-save mr-1"></i> Simpan Hasil Validasi
                            </button>
                        </div>
                        @else
                        <div class="d-flex align-items-center">
                            <span class="badge badge-warning py-2 px-3"><i class="fas fa-eye mr-1"></i> Mode Tinjauan (Read Only)</span>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body p-0">
                <form id="form-validation" action="{{ route('admin.main.perizinan.prov.validate.store', [$identity->id, $instrumenNo]) }}" method="post">
                    @csrf
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush val-table">
                            <thead class="thead-light">
                                <tr>
                                @if(in_array($instrumenNo, [1, 2]))
                                    <th style="width: 300px;">Parameter / Informasi</th>
                                    <th>Detail Data Puskesmas</th>
                                @elseif($instrumenNo === 7)
                                    <th style="width: 50px;">No</th>
                                    <th>Pernyataan / Parameter Penilaian</th>
                                    <th class="text-center" style="width: 180px;">Data Puskesmas</th>
                                @else
                                    <th style="width: 50px;">No</th>
                                    <th>Pernyataan / Parameter Penilaian</th>
                                    <th class="text-center" style="width: 180px;">Jawaban Puskesmas</th>
                                    @if(!in_array($instrumenNo, [1, 2]))
                                     <th class="text-center validation-col" style="width: 250px;">Penilaian Dinas Provinsi</th>
                                     @endif
                                @endif
                                </tr>
                            </thead>
                            <tbody>
                                @if($instrumenNo === 1)
                                    @include('admin.dinkes.main.perizinan.partials.validation-instrumen-identitas')
                                @elseif($instrumenNo === 2)
                                    @include('admin.dinkes.main.perizinan.partials.validation-instrumen-umum')
                                @elseif($instrumenNo === 3)
                                    @include('admin.dinkes.main.perizinan.partials.validation-instrumen-bangunan')
                                @elseif($instrumenNo === 4)
                                    @include('admin.dinkes.main.perizinan.partials.validation-instrumen-prasarana')
                                @elseif($instrumenNo === 5)
                                    @include('admin.dinkes.main.perizinan.partials.validation-instrumen-peralatan')
                                @elseif($instrumenNo === 6)
                                    @include('admin.dinkes.main.perizinan.partials.validation-instrumen-obat')
                                @elseif($instrumenNo === 7)
                                    @include('admin.dinkes.main.perizinan.partials.validation-instrumen-sdm')
                                @endif
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        const isReadOnly = @json($isReadOnly ?? false);
        const isSaved = isReadOnly || @json($valRecord ? true : false);
        const $form = $('#form-validation');
        const $inputs = $form.find('input[type="radio"], input[type="text"], select, textarea');
        const $saveBtn = $('#btn-save-validation');
        const $editBtn = $('#btn-edit-validation');
        const instrumenNo = @json($instrumenNo);
        let lastKnownUpdatedAt = @json($valRecord ? $valRecord->updated_at->toIso8601String() : null);

        // Function to sync incoming peer answers to UI
        function syncAnswersToUI(answers) {
            Object.keys(answers).forEach(function(key) {
                const value = answers[key];
                const $radio = $('input[type="radio"][name="' + key + '"][value="' + value + '"]');
                if ($radio.length > 0 && !$radio.is(':checked')) {
                    $radio.prop('checked', true).trigger('change');
                    const $parentTr = $radio.closest('tr');
                    $parentTr.addClass('row-highlight-peer');
                    setTimeout(function() {
                        $parentTr.removeClass('row-highlight-peer');
                    }, 3000);
                }
            });
        }

        // Section-level Bulk Action Buttons for Instrument 4 (Prasarana) and Instrument 5 (Peralatan)
        if (!isReadOnly && (instrumenNo === 4 || instrumenNo === 5)) {
            var prefix = instrumenNo === 4 ? 'prasarana_q' : 'peralatan_q';

            $('table.val-table tbody tr').each(function() {
                var $tr = $(this);
                var $td = $tr.find('td[colspan="4"]');
                if ($td.length > 0) {
                    // Check if there are actual question rows under this section before adding buttons
                    var hasQuestions = false;
                    var $next = $tr.next();
                    while ($next.length > 0 && $next.find('td[colspan="4"]').length === 0) {
                        if ($next.find('input[type="radio"][name^="' + prefix + '"]').length > 0) {
                            hasQuestions = true;
                            break;
                        }
                        $next = $next.next();
                    }
                    
                    if (hasQuestions) {
                        // Change colspan of the title td to 3
                        $td.attr('colspan', '3');
                        
                        // Create the new td for the 4th column (validation column) to host the buttons
                        var tdClass = $td.attr('class') || '';
                        
                        var $newTd = $('<td class="' + tdClass + ' text-center py-2" style="width: 320px; border-left: 1px solid #e9ecef !important; vertical-align: middle;">' +
                            '<div class="bulk-actions-wrapper d-flex align-items-center justify-content-center">' +
                                '<button type="button" class="btn-bulk-action btn-bulk-ada mr-1" style="font-size: 11px; padding: 4px 6px;">Ada Semua</button>' +
                                '<button type="button" class="btn-bulk-action btn-bulk-tidak mr-1" style="font-size: 11px; padding: 4px 6px;">Tidak Semua</button>' +
                                '<button type="button" class="btn-bulk-action btn-bulk-kosong mr-1" style="font-size: 11px; padding: 4px 6px; background-color: #6c757d; color: white;">Kosongkan</button>' +
                                '<button type="button" class="btn-bulk-action btn-bulk-simpan" style="font-size: 11px; padding: 4px 8px; font-weight: bold;"><i class="fas fa-save mr-1"></i>Simpan</button>' +
                            '</div>' +
                        '</td>');
                        
                        $tr.append($newTd);
                    }
                }
            });

            // Handle section "Ada Semua" click
            $(document).on('click', '.btn-bulk-ada', function(e) {
                e.preventDefault();
                var $tr = $(this).closest('tr');
                var $next = $tr.next();
                
                // Disable state check
                if ($next.find('input[type="radio"]').first().prop('disabled')) {
                    return;
                }

                while ($next.length > 0 && $next.find('td[colspan="3"], td[colspan="4"]').length === 0) {
                    $next.find('input[type="radio"][value="1"]').prop('checked', true).trigger('change');
                    $next = $next.next();
                }
            });

            // Handle section "Tidak Ada Semua" click
            $(document).on('click', '.btn-bulk-tidak', function(e) {
                e.preventDefault();
                var $tr = $(this).closest('tr');
                var $next = $tr.next();

                // Disable state check
                if ($next.find('input[type="radio"]').first().prop('disabled')) {
                    return;
                }

                while ($next.length > 0 && $next.find('td[colspan="3"], td[colspan="4"]').length === 0) {
                    // Try checking 3 (Tidak Ada), then 0 (Tidak/Tidak Sesuai), then 4 (<= 60%) depending on what exists
                    var $radio = $next.find('input[type="radio"][value="3"]');
                    if ($radio.length === 0) {
                        $radio = $next.find('input[type="radio"][value="0"]');
                    }
                    if ($radio.length === 0) {
                        $radio = $next.find('input[type="radio"][value="4"]');
                    }
                    $radio.prop('checked', true).trigger('change');
                    $next = $next.next();
                }
            });

            // Handle section "Kosongkan" click
            $(document).on('click', '.btn-bulk-kosong', function(e) {
                e.preventDefault();
                var $tr = $(this).closest('tr');
                var $next = $tr.next();

                // Disable state check
                if ($next.find('input[type="radio"]').first().prop('disabled')) {
                    return;
                }

                while ($next.length > 0 && $next.find('td[colspan="3"], td[colspan="4"]').length === 0) {
                    $next.find('input[type="radio"]').prop('checked', false).trigger('change');
                    $next = $next.next();
                }
            });

            // Handle AJAX Save Set click
            $(document).on('click', '.btn-bulk-simpan', function(e) {
                e.preventDefault();
                const $tr = $(this).closest('tr');
                const $saveBtnSelf = $(this);
                
                // Disable state check
                let $nextFirst = $tr.next();
                if ($nextFirst.length > 0 && $nextFirst.find('input[type="radio"]').first().prop('disabled')) {
                    return;
                }

                // Gather answers in this section
                const answers = {};
                var $next = $tr.next();
                while ($next.length > 0 && $next.find('td[colspan="3"], td[colspan="4"]').length === 0) {
                    var $radios = $next.find('input[type="radio"]');
                    if ($radios.length > 0) {
                        var name = $radios.first().attr('name');
                        var $checked = $radios.filter(':checked');
                        if ($checked.length > 0) {
                            answers[name] = $checked.val();
                        } else {
                            answers[name] = "";
                        }
                    }
                    $next = $next.next();
                }

                if (Object.keys(answers).length === 0) {
                    Swal.fire('Info', 'Tidak ada parameter penilaian dalam kelompok ini.', 'info');
                    return;
                }

                // Disable button and show loader
                $saveBtnSelf.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>...');

                saveSectionAjax(answers, false, $tr, $saveBtnSelf);
            });

            function saveSectionAjax(answers, overwrite, $tr, $btn) {
                $.ajax({
                    url: "{{ route('admin.main.perizinan.prov.validate.store.ajax', [$identity->id, $instrumenNo]) }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        answers: answers,
                        last_known_updated_at: lastKnownUpdatedAt,
                        overwrite: overwrite ? 1 : 0
                    },
                    success: function(response) {
                        $btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i>Simpan');

                        if (response.status === 'conflict') {
                            Swal.fire({
                                title: 'Tabrakan Data Terdeteksi',
                                text: response.message + ' Apakah Anda ingin menimpa (overwrite) jawaban rekan Anda dengan jawaban Anda?',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Ya, Timpa Jawaban',
                                cancelButtonText: 'Tidak, Muat Jawaban Rekan',
                                customClass: {
                                    confirmButton: 'btn btn-primary',
                                    cancelButton: 'btn btn-secondary'
                                }
                            }).then((result) => {
                                if (result.value) {
                                    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>...');
                                    saveSectionAjax(answers, true, $tr, $btn);
                                } else {
                                    syncAnswersToUI(response.db_answers);
                                    lastKnownUpdatedAt = response.db_updated_at;
                                }
                            });
                        } else if (response.status === 'success') {
                            lastKnownUpdatedAt = response.updated_at;
                            // Update UI Score
                            $('#validation-score-display').text(roundHalfUp2(parseFloat(response.percentage)) + '%');
                            
                            // Success visual feedback (green highlight)
                            $tr.addClass('row-highlight-saved');
                            setTimeout(function() { $tr.removeClass('row-highlight-saved'); }, 1500);
                            
                            var $next = $tr.next();
                            while ($next.length > 0 && $next.find('td[colspan="3"], td[colspan="4"]').length === 0) {
                                const $row = $next;
                                $row.addClass('row-highlight-saved');
                                setTimeout(function() { $row.removeClass('row-highlight-saved'); }, 1500);
                                $next = $next.next();
                            }

                            // Show brief toast
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000,
                                timerProgressBar: true
                            });
                            Toast.fire({
                                icon: 'success',
                                title: 'Progres kelompok berhasil disimpan'
                            });
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i>Simpan');
                        Swal.fire('Error', xhr.responseJSON?.error || 'Gagal menyimpan data kelompok ini.', 'error');
                    }
                });
            }

            // AJAX Polling for Collaborative Sync (Every 20 seconds)
            setInterval(function() {
                // Don't poll if inputs are currently disabled (view-only mode)
                if ($inputs.first().prop('disabled')) {
                    return;
                }
                
                $.ajax({
                    url: "{{ route('admin.main.perizinan.prov.validate.poll', [$identity->id, $instrumenNo]) }}",
                    method: "GET",
                    success: function(response) {
                        if (response.updated_at && response.updated_at !== lastKnownUpdatedAt) {
                            lastKnownUpdatedAt = response.updated_at;
                            $('#validation-score-display').text(roundHalfUp2(parseFloat(response.percentage)) + '%');
                            syncAnswersToUI(response.answers);
                        }
                    }
                });
            }, 20000);
        }

        // ---- Perhitungan Skor Validasi Provinsi Secara Realtime ----
        function roundHalfUp2(num) {
            if (isNaN(num)) return '0.00';
            return (Math.round((num + 1e-9) * 100) / 100).toFixed(2);
        }

        function vaMemenuhi(val) {
            if (val === null || val === undefined || String(val).trim() === '') return 0;
            const n = parseFloat(val);
            return (!isNaN(n) && n > 0) ? 1 : 0;
        }

        function recalculateRealtimeValidationScore() {
            let percentage = 0;

            if (instrumenNo === 3 || instrumenNo === 4) {
                const specialKeys = [
                    'prasarana_sumber_air_bersih', 'prasarana_sumber_air_lainnya',
                    'prasarana_sumber_listrik_utama', 'prasarana_sumber_listrik_utama_lainnya',
                    'prasarana_kekuatan_daya_pln', 'prasarana_sumber_listrik_cadangan',
                    'prasarana_kekuatan_daya_cadangan'
                ];
                const evalAnswers = {};

                $('table.val-table input[type="radio"]:checked:not(:disabled)').each(function() {
                    const name = $(this).attr('name');
                    if (!name) return;
                    if (instrumenNo === 4 && specialKeys.includes(name)) return;
                    evalAnswers[name] = parseInt($(this).val(), 10) === 1 ? 1 : 0;
                });

                if (instrumenNo === 4) {
                    const air = $('table.val-table [name="prasarana_sumber_air_bersih"]').val();
                    if (air !== undefined && air !== null && String(air).trim() !== '') {
                        evalAnswers['prasarana_q20'] = 1;
                    }
                    const listrikUtama = $('table.val-table [name="prasarana_sumber_listrik_utama"]').val();
                    if (listrikUtama !== undefined && listrikUtama !== null && String(listrikUtama).trim() !== '') {
                        evalAnswers['prasarana_q31'] = 1;
                        if (parseInt(listrikUtama, 10) === 1) {
                            const dayaPln = $('table.val-table [name="prasarana_kekuatan_daya_pln"]').val();
                            if (dayaPln !== undefined) {
                                evalAnswers['prasarana_q32'] = vaMemenuhi(dayaPln);
                            } else {
                                evalAnswers['prasarana_q32'] = 1;
                            }
                        } else {
                            evalAnswers['prasarana_q32'] = 1;
                        }
                    }
                    const listrikCad = $('table.val-table [name="prasarana_sumber_listrik_cadangan"]').val();
                    if (listrikCad !== undefined && listrikCad !== null && String(listrikCad).trim() !== '') {
                        evalAnswers['prasarana_q33'] = 1;
                        if (parseInt(listrikCad, 10) === 1) {
                            const dayaCad = $('table.val-table [name="prasarana_kekuatan_daya_cadangan"]').val();
                            if (dayaCad !== undefined) {
                                evalAnswers['prasarana_q34'] = vaMemenuhi(dayaCad);
                            } else {
                                evalAnswers['prasarana_q34'] = 1;
                            }
                        } else {
                            evalAnswers['prasarana_q34'] = 1;
                        }
                    }
                }

                let totalTerisi = 0;
                let totalYa = 0;
                Object.keys(evalAnswers).forEach(function(k) {
                    totalTerisi++;
                    if (evalAnswers[k] === 1) totalYa++;
                });
                percentage = totalTerisi > 0 ? (totalYa / totalTerisi) * 100 : 0;
            } else if (instrumenNo === 5) {
                let totalTerisi = 0;
                let totalBobot = 0;
                const q1459Val = parseInt($('table.val-table input[type="radio"][name="peralatan_q1459"]:checked').val() || '0', 10);
                $('table.val-table input[type="radio"][name^="peralatan_q"]:checked:not(:disabled)').each(function() {
                    const name = $(this).attr('name');
                    const qNo = parseInt(name.replace('peralatan_q', ''), 10);
                    if (qNo === 1460 && q1459Val !== 1) return;
                    const provVal = parseInt($(this).val(), 10);
                    totalTerisi++;
                    if (qNo === 1460) {
                        if (provVal === 1) totalBobot += 1.0;
                        else if (provVal === 2) totalBobot += 0.75;
                        else if (provVal === 3) totalBobot += 0.5;
                    } else {
                        if (provVal === 1 || provVal === 2) totalBobot += 1.0;
                    }
                });
                percentage = totalTerisi > 0 ? (totalBobot / totalTerisi) * 100 : 0;
            } else if (instrumenNo === 6) {
                const vChoose = $('table.val-table [name="obat_ketersediaan"]:checked').val()
                    || $('table.val-table select[name="obat_ketersediaan"]').val();
                if (vChoose !== undefined && vChoose !== null && String(vChoose).trim() !== '') {
                    const valInt = parseInt(vChoose, 10);
                    if (valInt === 1) percentage = 100.0;
                    else if (valInt === 2) percentage = 50.0;
                    else percentage = 0.0;
                }
            }

            $('#validation-score-display').text(roundHalfUp2(percentage) + '%');
        }

        $(document).on('change input', 'table.val-table input, table.val-table select', function() {
            recalculateRealtimeValidationScore();
        });

        // Sinkronkan tampilan awal agar pembulatan langsung konsisten dengan SA
        recalculateRealtimeValidationScore();

        // Allow unchecking / cancelling radio buttons in validation table
        $(document).on('mousedown touchstart', 'table.val-table input[type="radio"], table.val-table label', function() {
            let $input;
            if (this.tagName.toLowerCase() === 'label') {
                const forId = $(this).attr('for');
                $input = forId ? $('#' + forId) : $(this).find('input[type="radio"]');
            } else {
                $input = $(this);
            }
            if ($input.length && $input.is(':radio') && !$input.prop('disabled')) {
                $input.data('wasChecked', $input.prop('checked'));
            }
        });

        $(document).on('click', 'table.val-table input[type="radio"]', function() {
            if ($(this).prop('disabled')) return;
            if ($(this).data('wasChecked')) {
                this.checked = false;
                $(this).data('wasChecked', false);
                $(this).trigger('change');
            }
        });

        // Initial state
        if (isSaved) {
            $inputs.prop('disabled', true);
            $('.bulk-actions-wrapper').hide();
        }

        $editBtn.on('click', function() {
            const isCurrentlyDisabled = $inputs.first().prop('disabled');
            
            if (isCurrentlyDisabled) {
                $inputs.prop('disabled', false);
                $('.bulk-actions-wrapper').fadeIn();
                $saveBtn.fadeIn();
                $(this).html('<i class="fas fa-times mr-1"></i> Batal Edit')
                       .removeClass('btn-outline-primary')
                       .addClass('btn-outline-danger');
            } else {
                $inputs.prop('disabled', true);
                $('.bulk-actions-wrapper').fadeOut();
                $saveBtn.fadeOut();
                $(this).html('<i class="fas fa-edit mr-1"></i> Edit Validasi')
                       .removeClass('btn-outline-danger')
                       .addClass('btn-outline-primary');
            }
        });

        // Ensure inputs are enabled before submit and serialize all inputs to avoid max_input_vars limit
        $form.on('submit', function() {
            $inputs.prop('disabled', false);

            const serialized = $form.serializeArray();
            const answers = {};
            serialized.forEach(function(item) {
                if (item.name !== '_token' && item.name !== 'validation_answers_json') {
                    answers[item.name] = item.value;
                }
            });

            // Prepend hidden input containing the JSON string to ensure PHP parses it first
            $('<input>').attr({
                type: 'hidden',
                name: 'validation_answers_json',
                value: JSON.stringify(answers)
            }).prependTo($form);
        });
    });
</script>
@endpush

