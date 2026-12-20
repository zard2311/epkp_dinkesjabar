@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@push('css')
<style>
    .navbar-top {
        z-index: 1050 !important;
    }
    .rtl-card {
        overflow: visible !important;
    }
    .rtl-sticky-header {
        position: -webkit-sticky;
        position: sticky;
        top: 0;
        z-index: 1020;
        background-color: #ffffff !important;
        border-bottom: 1px solid #e9ecef !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        border-top-left-radius: 0.375rem;
        border-top-right-radius: 0.375rem;
    }
    #rtl-table input[type="date"].form-control {
        height: 38px !important;
        padding: 0 12px !important;
        line-height: 36px !important;
        display: flex;
        align-items: center;
    }
    #rtl-table input[type="date"].form-control::-webkit-datetime-edit {
        padding: 0;
        display: inline-flex;
        align-items: center;
    }
    .rtl-textarea-wrap {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }
    .rtl-textarea-wrap textarea {
        flex: 1;
    }
    .btn-voice-rtl {
        width: 38px;
        height: 38px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 0.375rem;
        transition: all 0.2s ease;
    }
    .btn-voice-rtl.is-listening {
        animation: rtlVoicePulse 1.4s infinite;
    }
    @keyframes rtlVoicePulse {
        0% { box-shadow: 0 0 0 0 rgba(245, 54, 92, 0.55); }
        70% { box-shadow: 0 0 0 8px rgba(245, 54, 92, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 54, 92, 0); }
    }
    .voice-live-status {
        font-size: 0.75rem;
        margin-top: 4px;
        display: none;
    }

    /* Mobile Card View untuk input RTL & Voice Typing di HP */
    @media (max-width: 767.98px) {
        .rtl-sticky-header {
            position: -webkit-sticky !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 1025 !important;
            padding: 0.75rem 0.9rem !important;
        }
        .rtl-sticky-header p.text-muted {
            display: none;
        }
        #rtl-form .table-responsive {
            overflow-x: visible !important;
        }
        #rtl-table,
        #rtl-table tbody {
            display: block !important;
            width: 100% !important;
        }
        #rtl-table thead {
            display: none !important;
        }
        #rtl-table tbody {
            padding: 0.75rem;
            background: #f8fafc;
        }
        #rtl-table tbody tr {
            display: block;
            width: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 0.9rem;
            margin-bottom: 0.85rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        #rtl-table tbody tr td {
            display: block;
            width: 100% !important;
            padding: 0.35rem 0 !important;
            border: none !important;
            text-align: left !important;
        }
        #rtl-table tbody tr td.rtl-no {
            font-size: 0.82rem;
            color: #5e72e4;
            padding-bottom: 0.45rem !important;
            border-bottom: 1px solid #f1f5f9 !important;
            margin-bottom: 0.45rem;
        }
        #rtl-table tbody tr td.rtl-no::before {
            content: "RTL #";
        }
        #rtl-table tbody tr td:nth-child(3)::before {
            content: "Tanggal Pelaksanaan";
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 4px;
            margin-top: 6px;
        }
        #rtl-table tbody tr td:nth-child(4) {
            padding-top: 0.55rem !important;
            text-align: right !important;
        }
        #rtl-table tbody tr td:nth-child(4) .remove-rtl-row {
            width: 100%;
        }
    }
</style>
@endpush
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-8 col-12">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">Perizinan Puskesmas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Rencana Tindak Lanjut</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-xl-12">
                <div class="card shadow mb-4">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="mb-0 text-primary"><i class="fas fa-clipboard-list mr-2"></i> Rencana Tindak Lanjut (RTL)</h4>
                                <small class="text-muted">{{ $identity->nama_puskesmas }} — Tahun {{ $identity->year }}</small>
                            </div>
                            <div class="col-auto ml-auto">
                                <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-sm" style="color: #5e72e4; font-weight: 500; background: transparent; border: none; box-shadow: none;">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow border-0 rtl-card">
                    <div class="card-header bg-white border-0 rtl-sticky-header py-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
                            <div>
                                <h3 class="mb-0">RENCANA TINDAK LANJUT</h3>
                                <p class="text-sm text-muted mt-1 mb-0">Catat rencana tindak lanjut perbaikan berdasarkan hasil validasi lapangan.</p>
                            </div>
                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                <span id="rtl-autosave-status" class="badge badge-light border text-muted py-2 px-3 d-inline-flex align-items-center" style="font-size: 0.78rem; font-weight: 600; height: 32px; line-height: 1;">
                                    <i class="fas fa-cloud mr-1"></i> Auto-save aktif
                                </span>
                                <button type="button" class="btn btn-sm btn-success d-inline-flex align-items-center" id="add-rtl-row" style="height: 32px;">
                                    <i class="fas fa-plus mr-1"></i> Tambah Rencana
                                </button>
                            </div>
                        </div>
                    </div>
                    <form id="rtl-form" action="{{ route('admin.main.perizinan.prov.rtl.store', $identity->id) }}" method="POST">
                        @csrf
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush" id="rtl-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 60px;" class="text-center">NO</th>
                                        <th style="min-width: 360px;">RENCANA TINDAK LANJUT</th>
                                        <th style="width: 220px;">TANGGAL PELAKSANAAN</th>
                                        <th style="width: 90px;" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $existingRtls = $identity->prov_validation_data['rtls'] ?? [];
                                    @endphp
                                    @if(count($existingRtls) > 0)
                                        @foreach($existingRtls as $idx => $rtl)
                                            <tr>
                                                <td class="rtl-no text-center font-weight-bold">{{ $idx + 1 }}</td>
                                                <td>
                                                    <div class="rtl-textarea-wrap">
                                                        <textarea name="rtls[{{ $idx }}][action]" class="form-control form-control-sm" rows="2" lang="id" autocapitalize="sentences" spellcheck="true" placeholder="Contoh: Melengkapi alat kesehatan...">{{ $rtl['action'] }}</textarea>
                                                        <button type="button" class="btn btn-sm btn-outline-primary btn-voice-rtl" title="Dikte suara (Bahasa Indonesia)" aria-label="Dikte suara Bahasa Indonesia">
                                                            <i class="fas fa-microphone"></i>
                                                        </button>
                                                    </div>
                                                    <div class="voice-live-status text-muted"></div>
                                                </td>
                                                <td>
                                                    <input type="date" name="rtls[{{ $idx }}][date]" class="form-control form-control-sm" value="{{ $rtl['date'] }}">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-outline-danger remove-rtl-row"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td class="rtl-no text-center font-weight-bold">1</td>
                                            <td>
                                                <div class="rtl-textarea-wrap">
                                                    <textarea name="rtls[0][action]" class="form-control form-control-sm" rows="2" lang="id" autocapitalize="sentences" spellcheck="true" placeholder="Contoh: Melengkapi alat kesehatan..."></textarea>
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-voice-rtl" title="Dikte suara (Bahasa Indonesia)" aria-label="Dikte suara Bahasa Indonesia">
                                                        <i class="fas fa-microphone"></i>
                                                    </button>
                                                </div>
                                                <div class="voice-live-status text-muted"></div>
                                            </td>
                                            <td>
                                                <input type="date" name="rtls[0][date]" class="form-control form-control-sm">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-rtl-row"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white border-0 text-right">
                             <button type="submit" class="btn btn-primary shadow-sm">
                                <i class="fas fa-save mr-1"></i> Simpan RTL
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        let rtlIndex = {{ count($existingRtls) > 0 ? count($existingRtls) : 1 }};

        $('#add-rtl-row').on('click', function() {
            let rowCount = $('#rtl-table tbody tr').length;
            let newRow = `
                <tr>
                    <td class="rtl-no text-center font-weight-bold">${rowCount + 1}</td>
                    <td>
                        <div class="rtl-textarea-wrap">
                            <textarea name="rtls[${rtlIndex}][action]" class="form-control form-control-sm" rows="2" lang="id" autocapitalize="sentences" spellcheck="true" placeholder="Contoh: Melengkapi alat kesehatan..."></textarea>
                            <button type="button" class="btn btn-sm btn-outline-primary btn-voice-rtl" title="Dikte suara (Bahasa Indonesia)" aria-label="Dikte suara Bahasa Indonesia">
                                <i class="fas fa-microphone"></i>
                            </button>
                        </div>
                        <div class="voice-live-status text-muted"></div>
                    </td>
                    <td>
                        <input type="date" name="rtls[${rtlIndex}][date]" class="form-control form-control-sm">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-rtl-row"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
            const $newRow = $(newRow);
            $('#rtl-table tbody').append($newRow);
            rtlIndex++;
            const $textarea = $newRow.find('textarea');
            $('html, body').animate({
                scrollTop: $newRow.offset().top - 120
            }, 250, function() {
                $textarea.focus();
            });
        });

        $(document).on('click', '.remove-rtl-row', function() {
            const $row = $(this).closest('tr');
            if (activeVoiceRow && activeVoiceRow.is($row)) {
                stopVoiceTyping();
            }
            if ($('#rtl-table tbody tr').length > 1) {
                $row.remove();
                reindexRtlRows();
            } else {
                $row.find('textarea, input').val('');
            }
            scheduleAutoSave(300);
        });

        function reindexRtlRows() {
            $('#rtl-table tbody tr').each(function(index) {
                $(this).find('.rtl-no').text(index + 1);
            });
        }

        // ---- Auto-save Rencana Tindak Lanjut (RTL) ----
        let autoSaveTimer = null;
        let isSaving = false;
        let pendingSave = false;
        let hasUnsavedChanges = false;
        const $statusBadge = $('#rtl-autosave-status');
        const $rtlForm = $('#rtl-form');

        function setStatus(type, html) {
            $statusBadge
                .removeClass('badge-light badge-warning badge-info badge-success badge-danger text-muted text-dark text-white text-warning text-info text-success text-danger')
                .addClass(type)
                .html(html);
        }

        function scheduleAutoSave(delayMs = 1000) {
            hasUnsavedChanges = true;
            setStatus('badge-light border text-warning', '<i class="fas fa-pen mr-1"></i> Menunggu selesai mengetik...');
            if (autoSaveTimer) {
                clearTimeout(autoSaveTimer);
            }
            autoSaveTimer = setTimeout(function() {
                runAutoSave();
            }, delayMs);
        }

        function runAutoSave() {
            if (isSaving) {
                pendingSave = true;
                return;
            }
            isSaving = true;
            pendingSave = false;
            setStatus('badge-light border text-info', '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan otomatis...');

            $.ajax({
                url: $rtlForm.attr('action'),
                method: 'POST',
                data: $rtlForm.serialize(),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                success: function(res) {
                    hasUnsavedChanges = false;
                    const savedAt = (res && res.saved_at) ? res.saved_at : '';
                    setStatus('badge-light border text-success', '<i class="fas fa-check-circle mr-1"></i> Tersimpan otomatis' + (savedAt ? ' (' + savedAt + ')' : ''));
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan otomatis';
                    setStatus('badge-light border text-danger', '<i class="fas fa-exclamation-circle mr-1"></i> ' + msg);
                },
                complete: function() {
                    isSaving = false;
                    if (pendingSave) {
                        runAutoSave();
                    }
                }
            });
        }

        // Trigger auto-save saat mengetik rencana atau mengubah tanggal
        $(document).on('input', '#rtl-table textarea[name^="rtls"]', function() {
            scheduleAutoSave(1000);
        });

        $(document).on('change', '#rtl-table input[type="date"][name^="rtls"]', function() {
            scheduleAutoSave(300);
        });

        // Batalkan auto-save timer saat submit manual
        $rtlForm.on('submit', function() {
            if (autoSaveTimer) {
                clearTimeout(autoSaveTimer);
            }
            hasUnsavedChanges = false;
        });

        // ---- Voice Typing Bahasa Indonesia (Web Speech API) ----
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        let recognition = null;
        let isListening = false;
        let activeVoiceRow = null;
        let activeVoiceBtn = null;
        let activeVoiceTextarea = null;
        let activeVoiceStatus = null;
        let manualStopRequested = false;

        function resetVoiceButtonUI($btn, $status, hideStatus = true) {
            if ($btn && $btn.length) {
                $btn.removeClass('btn-danger is-listening').addClass('btn-outline-primary');
                $btn.attr('title', 'Dikte suara (Bahasa Indonesia)');
                $btn.find('i').removeClass('fa-stop').addClass('fa-microphone');
            }
            if ($status && $status.length && hideStatus) {
                $status.hide().text('').removeClass('text-danger text-primary').addClass('text-muted');
            }
        }

        function stopVoiceTyping(hideStatus = true) {
            manualStopRequested = true;
            if (recognition) {
                try {
                    recognition.stop();
                } catch (e) {}
            }
            isListening = false;
            resetVoiceButtonUI(activeVoiceBtn, activeVoiceStatus, hideStatus);
            activeVoiceRow = null;
            activeVoiceBtn = null;
            activeVoiceTextarea = null;
            activeVoiceStatus = null;
        }

        function appendTranscriptToTextarea($textarea, text) {
            const cleanText = (text || '').trim();
            if (!cleanText) return;
            const currentVal = $textarea.val() || '';
            const needsSpace = currentVal.length > 0 && !/[\s\n]$/.test(currentVal);
            $textarea.val(currentVal + (needsSpace ? ' ' : '') + cleanText);
            $textarea.trigger('input');
        }

        if (!SpeechRecognition) {
            $(document).on('click', '.btn-voice-rtl', function() {
                const $td = $(this).closest('td');
                const $textarea = $td.find('textarea');
                const $status = $td.find('.voice-live-status');
                $textarea.focus();
                $status
                    .removeClass('text-danger text-primary')
                    .addClass('text-info')
                    .html('<i class="fas fa-keyboard mr-1"></i> Keyboard dibuka — silakan ketuk ikon <strong>Mikrofon</strong> di keyboard HP Anda.')
                    .show();
            });
        } else {
            $(document).on('click', '.btn-voice-rtl', function() {
                const $btn = $(this);
                const $td = $btn.closest('td');
                const $row = $btn.closest('tr');
                const $textarea = $td.find('textarea');
                const $status = $td.find('.voice-live-status');

                // Jika klik tombol baris yang sedang aktif merekam -> hentikan
                if (isListening && activeVoiceBtn && activeVoiceBtn.is($btn)) {
                    stopVoiceTyping(true);
                    return;
                }

                // Jika baris lain sedang merekam -> hentikan dulu
                if (isListening) {
                    stopVoiceTyping(true);
                }

                if (!window.isSecureContext) {
                    $status
                        .removeClass('text-primary text-muted')
                        .addClass('text-danger')
                        .text('Mikrofon diblokir browser karena halaman tidak dibuka lewat HTTPS. Gunakan HTTPS atau tekan ikon mikrofon pada keyboard HP Anda.')
                        .show();
                    return;
                }

                const isAndroid = /Android/i.test(navigator.userAgent || '');

                function startSpeechRecognition() {
                    manualStopRequested = false;
                    activeVoiceRow = $row;
                    activeVoiceBtn = $btn;
                    activeVoiceTextarea = $textarea;
                    activeVoiceStatus = $status;

                    recognition = new SpeechRecognition();
                    recognition.lang = 'id-ID';
                    // Di Chrome Android, continuous=true sering memicu duplikasi teks atau gagal; pakai false + auto-lanjut
                    recognition.continuous = !isAndroid;
                    recognition.interimResults = true;
                    recognition.maxAlternatives = 1;

                    let lastFinalChunk = '';

                    recognition.onstart = function() {
                        isListening = true;
                        $btn.removeClass('btn-outline-primary').addClass('btn-danger is-listening');
                        $btn.attr('title', 'Klik untuk berhenti merekam');
                        $btn.find('i').removeClass('fa-microphone').addClass('fa-stop');
                        $status
                            .removeClass('text-danger text-muted')
                            .addClass('text-primary')
                            .html('<i class="fas fa-circle mr-1" style="font-size: 0.6rem;"></i> Mendengarkan (Bahasa Indonesia)...')
                            .show();
                    };

                    recognition.onresult = function(event) {
                        if (!activeVoiceTextarea) return;
                        let finalTranscript = '';
                        let interimTranscript = '';

                        for (let i = event.resultIndex; i < event.results.length; i++) {
                            const transcript = (event.results[i][0] && event.results[i][0].transcript) ? event.results[i][0].transcript : '';
                            if (event.results[i].isFinal) {
                                finalTranscript += transcript + ' ';
                            } else {
                                interimTranscript += transcript;
                            }
                        }

                        const cleanFinal = finalTranscript.trim();
                        if (cleanFinal && cleanFinal !== lastFinalChunk) {
                            lastFinalChunk = cleanFinal;
                            appendTranscriptToTextarea(activeVoiceTextarea, cleanFinal);
                        }

                        if (activeVoiceStatus) {
                            if (interimTranscript.trim()) {
                                activeVoiceStatus
                                    .removeClass('text-danger text-muted')
                                    .addClass('text-primary')
                                    .html('<i class="fas fa-wave-square mr-1"></i> <em>' + $('<div>').text(interimTranscript.trim()).html() + '</em>')
                                    .show();
                            } else {
                                activeVoiceStatus
                                    .removeClass('text-danger text-muted')
                                    .addClass('text-primary')
                                    .html('<i class="fas fa-circle mr-1" style="font-size: 0.6rem;"></i> Mendengarkan (Bahasa Indonesia)...')
                                    .show();
                            }
                        }
                    };

                    recognition.onerror = function(event) {
                        let errMsg = 'Gagal mengenali suara.';
                        let showKeyboardFallback = false;
                        if (event.error === 'not-allowed') {
                            errMsg = 'Izin mikrofon ditolak. Ketuk ikon pengaturan/gembok di samping URL Chrome lalu izinkan Mikrofon.';
                            showKeyboardFallback = true;
                        } else if (event.error === 'service-not-allowed') {
                            errMsg = 'Layanan suara browser dibatasi perangkat ini. Pastikan izin Mikrofon untuk aplikasi Google aktif, atau pakai Mic Keyboard HP.';
                            showKeyboardFallback = true;
                        } else if (event.error === 'no-speech') {
                            errMsg = 'Tidak ada suara terdeteksi. Coba bicara lebih dekat ke mikrofon.';
                        } else if (event.error === 'audio-capture') {
                            errMsg = 'Mikrofon tidak ditemukan atau sedang dipakai aplikasi lain.';
                        } else if (event.error === 'network') {
                            errMsg = 'Koneksi internet diperlukan untuk pengenalan suara.';
                        }

                        const $targetStatus = activeVoiceStatus;
                        const $targetTa = activeVoiceTextarea;
                        stopVoiceTyping(false);
                        if ($targetStatus && $targetStatus.length) {
                            if (showKeyboardFallback && $targetTa && $targetTa.length) {
                                // Otomatis fokuskan textarea agar keyboard bawaan HP langsung terbuka untuk memakai mic keyboard
                                $targetTa.focus();
                                $targetStatus
                                    .removeClass('text-danger text-primary text-muted')
                                    .addClass('text-info')
                                    .html('<i class="fas fa-microphone-alt mr-1"></i> Mic browser dibatasi perangkat ini. Keyboard sudah dibuka — silakan ketuk ikon <strong>Mikrofon pada keyboard HP Anda</strong>.')
                                    .show();
                            } else {
                                $targetStatus
                                    .removeClass('text-primary text-muted text-info')
                                    .addClass('text-danger')
                                    .text(errMsg)
                                    .show();
                            }
                        }
                    };

                    recognition.onend = function() {
                        if (isListening && !manualStopRequested) {
                            if (isAndroid && activeVoiceTextarea) {
                                // Di Android (continuous=false), lanjutkan sesi berikutnya secara otomatis jika user belum klik Stop
                                try {
                                    lastFinalChunk = '';
                                    recognition.start();
                                    return;
                                } catch (e) {}
                            }
                            isListening = false;
                            resetVoiceButtonUI(activeVoiceBtn, activeVoiceStatus, true);
                            activeVoiceRow = null;
                            activeVoiceBtn = null;
                            activeVoiceTextarea = null;
                            activeVoiceStatus = null;
                        }
                    };

                    try {
                        recognition.start();
                    } catch (err) {
                        stopVoiceTyping(false);
                        $status
                            .removeClass('text-primary text-muted')
                            .addClass('text-danger')
                            .text('Tidak dapat memulai mikrofon. Coba muat ulang halaman.')
                            .show();
                    }
                }

                // Panggil langsung secara sinkron di dalam event click agar user-gesture token browser mobile tidak hilang
                startSpeechRecognition();
            });
        }

        // Peringatan jika meninggalkan halaman saat proses auto-save belum selesai
        $(window).on('beforeunload', function() {
            if (hasUnsavedChanges || isSaving) {
                return 'Perubahan Rencana Tindak Lanjut sedang disimpan. Yakin ingin keluar?';
            }
        });
    });
</script>
@endpush
