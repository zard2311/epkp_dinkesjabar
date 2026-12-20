@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@push('css')
<style>
    /* Tabel dokumen kelengkapan Kab — satu kolom aksi + validasi, tema seragam */
    .table-kab-kel-dok > thead > tr > th,
    .table-kab-kel-dok > tbody > tr > td {
        vertical-align: middle;
    }
    .table-kab-kel-dok th.kab-th-tindakan,
    .table-kab-kel-dok td.kab-td-tindakan {
        text-align: right !important;
        min-width: 17.5rem;
    }
    .table-kab-kel-dok .kab-merged-row {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 0.35rem;
        width: 100%;
    }
    .table-kab-kel-dok .kab-merged-row > .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .table-kab-kel-dok .kab-merged-sep {
        width: 1px;
        align-self: stretch;
        min-height: 1.6rem;
        margin: 0 0.15rem;
        background-color: rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
    }
    .table-kab-kel-dok .kab-doc-val {
        display: inline-flex;
        align-items: center;
        flex-wrap: nowrap;
    }
    .table-kab-kel-dok .kab-doc-val .kab-val-btn + .kab-val-btn {
        margin-left: 0.35rem;
    }
    .table-kab-kel-dok .kab-val-clear {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        margin: 0 !important;
        padding: 0 0.35rem !important;
        min-height: 2rem;
        line-height: 1.2;
        font-size: 0.8125rem;
        border: none !important;
        text-decoration: none !important;
        vertical-align: middle;
    }
    .table-kab-kel-dok .kab-val-clear:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
    .kab-kel-doc-form .kab-kel-doc-footer.card-footer {
        padding-top: 0.75rem;
        padding-bottom: 1.25rem;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        border-top: 1px solid rgba(0, 0, 0, 0.06) !important;
    }
    /* Kartu catatan pengembalian: judul lebih rapat ke textarea */
    .card-kab-catatan-pm > .card-header {
        padding-top: 1rem;
        padding-bottom: 0.45rem;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }
    .card-kab-catatan-pm > .card-body {
        padding-top: 0.45rem;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
        padding-bottom: 1.5rem;
    }
    .card-kab-catatan-pm .kab-catatan-form-group {
        margin-top: 0;
        margin-bottom: 0.75rem;
    }
    /* Kartu surat permohonan: meta "Diunggah" rapat ke judul */
    .card-kab-surat > .card-header {
        padding-bottom: 0.35rem;
    }
    .card-kab-surat > .card-body {
        padding-top: 0.35rem;
    }
    .card-kab-surat .kab-surat-diunggah {
        margin-top: 0;
        margin-bottom: 0.5rem;
        line-height: 1.35;
        color: #8898aa;
    }
    /* Catatan pengembalian terakhir — bukan oranye, tampilan callout lembut */
    .alert-kab-catatan-bubble {
        color: #2d3a4a;
        background: linear-gradient(180deg, #f4f8fc 0%, #eef3f9 100%);
        border: 1px solid rgba(94, 114, 228, 0.22) !important;
        border-left: 4px solid #5e72e4 !important;
        border-radius: 0.375rem;
        box-shadow: 0 0.125rem 0.375rem rgba(45, 55, 72, 0.06) !important;
    }
    .alert-kab-catatan-bubble strong {
        display: block;
        color: #1e2a3a;
        font-size: 0.875rem;
        font-weight: 600;
        letter-spacing: 0.01em;
    }

    .kelengkapan-intro {
        background: #f2f8ff;
        border: 1px solid #cfe7ff;
        color: #2d4f6c;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        line-height: 1.5;
    }
    .alert-kab-revalidasi {
        background: linear-gradient(180deg, #fff8e8 0%, #fff3d6 100%);
        border: 1px solid #f5d78e;
        border-left: 4px solid #fb6340;
        color: #5c4a1f;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        line-height: 1.55;
    }
    .alert-kab-revalidasi strong {
        color: #3d2f12;
    }
    .table-kab-kel-dok tr.kel-doc-ulang-wajib > td {
        border-top: 2px solid #f5365c;
        border-bottom: 2px solid #f5365c;
        background: linear-gradient(180deg, #fff5f7 0%, #fff0f2 100%);
        box-shadow: 0 0.125rem 0.5rem rgba(245, 54, 92, 0.08);
    }
    .table-kab-kel-dok tr.kel-doc-ulang-wajib > td:first-child {
        border-left: 2px solid #f5365c;
        border-radius: 0.5rem 0 0 0.5rem;
    }
    .table-kab-kel-dok tr.kel-doc-ulang-wajib > td:last-child {
        border-right: 2px solid #f5365c;
        border-radius: 0 0.5rem 0.5rem 0;
    }
    .kel-doc-ulang-badge { font-size: 0.7rem; vertical-align: middle; }
    .table-kab-kel-dok tr.kel-doc-row-sudah-ok > td {
        background: #f6fff9;
        border-color: rgba(45, 206, 137, 0.25);
    }
    .table-kab-kel-dok .kab-doc-val.kab-doc-val-locked .kab-val-btn,
    .table-kab-kel-dok .kab-doc-val.kab-doc-val-locked .kab-val-clear {
        pointer-events: none;
        opacity: 0.45;
    }
    .alert-kab-catatan-bubble .kab-catatan-isi {
        margin-top: 0.65rem;
        white-space: pre-wrap;
        font-size: 0.9375rem;
        line-height: 1.6;
        color: #3d4d63;
        font-weight: 600;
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
                        <li class="breadcrumb-item active" aria-current="page">Tinjauan</li>
                    </ol>
                </nav>
            </div>
        </div>

        @php
            $st = $identity->kabkota_kel_status;
            $tinjauLabel = 'Belum ditinjau';
            $tinjauClass = 'badge-secondary';
            if ($st === 'lengkap') {
                $tinjauLabel = 'Ditandai lengkap';
                $tinjauClass = 'badge-success';
            } elseif ($st === 'perlu_perbaikan') {
                $tinjauLabel = 'Perlu perbaikan';
                $tinjauClass = 'badge-warning';
            } elseif ($st === 'menunggu_validasi_ulang') {
                $tinjauLabel = 'Menunggu validasi ulang';
                $tinjauClass = 'badge-info';
            }
            $bangunanTargetTerisi = ($instrument1 && (int) ($instrument1->kategori_pelayanan ?? 0) === 2)
                ? 75
                : 72;
            $instrumentRows = [
                [
                    'name' => 'Instrumen 1 - Identitas Pengisi dan Puskesmas',
                    'tipe' => 'Form Administratif',
                    'nilai' => 'Tidak dinilai',
                    'status' => $identity ? 'Selesai' : 'Belum Selesai',
                ],
                [
                    'name' => 'Instrumen 2 - Data Umum dan Lokasi',
                    'tipe' => 'Form Administratif',
                    'nilai' => 'Tidak dinilai',
                    'status' => $instrument1 ? 'Selesai' : 'Belum Selesai',
                ],
                [
                    'name' => 'Instrumen 3 - Bangunan Puskesmas',
                    'tipe' => 'Self Assessment',
                    'nilai' => $instrument2 ? ($instrument2->bangunan_persentase.'%') : '-',
                    'status' => ($instrument2 && (int) ($instrument2->bangunan_total_terisi ?? 0) >= $bangunanTargetTerisi)
                        ? 'Selesai'
                        : 'Belum Selesai',
                ],
                [
                    'name' => 'Instrumen 4 - Prasarana Puskesmas',
                    'tipe' => 'Self Assessment',
                    'nilai' => $instrument3 ? ($instrument3->prasarana_persentase.'%') : '-',
                    'status' => ($instrument3 && (int) ($instrument3->prasarana_total_terisi ?? 0) >= ($prasaranaButirLengkap ?? 66))
                        ? 'Selesai'
                        : 'Belum Selesai',
                ],
                [
                    'name' => 'Instrumen 5 - Peralatan Puskesmas',
                    'tipe' => 'Self Assessment',
                    'nilai' => $instrument4 ? ($instrument4->peralatan_persentase.'%') : '-',
                    'status' => $instrument4
                        ? ($instrument4Complete ? 'Selesai' : 'Belum Selesai')
                        : 'Belum Selesai',
                ],
                [
                    'name' => 'Instrumen 6 - Obat Puskesmas',
                    'tipe' => 'Self Assessment',
                    'nilai' => $instrument5
                        ? (rtrim(rtrim(number_format((((float) ($instrument5->obat_skor ?? 0)) / 10.0) * 100.0, 2, '.', ''), '0'), '.').'%')
                        : '-',
                    'status' => $instrument5
                        ? ($instrument5Complete ? 'Selesai' : 'Belum Selesai')
                        : 'Belum Selesai',
                ],
                [
                    'name' => 'Instrumen 7 - Sumber Daya Manusia',
                    'tipe' => 'Self Assessment',
                    'nilai' => $instrument6 && $instrument6->sdm_persentase !== null
                        ? (number_format((float) $instrument6->sdm_persentase, 2, '.', '').'%')
                        : '-',
                    'status' => $instrument6
                        ? ($instrument6Complete ? 'Selesai' : 'Belum Selesai')
                        : 'Belum Selesai',
                ],
            ];
        @endphp

        @php
            $oldDocVal = old('doc_val', []);
            $kabOldHasTidak = false;
            if (is_array($oldDocVal)) { foreach ($oldDocVal as $v) { if ($v === 'tidak') { $kabOldHasTidak = true; break; } } }
            $kabCatatanPanelOpen = $kabKelHasAnyTidak || $errors->has('catatan_pengembalian') || $kabOldHasTidak;
            $reuploadDocNums = $reuploadDocNums ?? [];
            $pendingReuploadDocNums = $pendingReuploadDocNums ?? [];
            $kabPerluValidasiUlang = $kelengkapanComplete && $st === 'menunggu_validasi_ulang';
        @endphp

        @if($kabPerluValidasiUlang)
            <div class="row">
                <div class="col-12 mb-3">
                    <div class="alert alert-kab-revalidasi mb-0 shadow-sm" role="alert">
                        <strong><i class="fas fa-exclamation-circle mr-1"></i> Puskesmas sudah mengunggah ulang dokumen perbaikan</strong>
                        <p class="mb-1 mt-2">Tinjau berkas pada baris yang ditandai <span class="badge badge-info kel-doc-ulang-badge">Perlu validasi ulang</span>, pilih <strong>Sesuai (✓)</strong> atau <strong>Tidak sesuai (✗)</strong>, lalu wajib klik <strong>Simpan validasi</strong> agar hasil tinjauan tersimpan.</p>
                        @if(count($pendingReuploadDocNums) > 0)
                            <p class="mb-0 text-sm">Dokumen yang perlu ditinjau ulang:
                                @foreach($pendingReuploadDocNums as $pn)
                                    <strong>No. {{ $pn }}</strong>@if(!$loop->last), @endif
                                @endforeach
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="row mt-2">
            <div class="col-xl-12 mb-3">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <h3 class="mb-0">{{ $identity->nama_puskesmas }}</h3>
                                <small class="text-muted d-block">Tahun {{ $year }} — {{ optional($identity->admin)->name ?? '—' }}</small>
                                <div class="mt-2">
                                    <span class="badge {{ $tinjauClass }}">{{ $tinjauLabel }}</span>
                                    @if($kelengkapanComplete)
                                        <span class="badge badge-success">Kelengkapan dokumen: lengkap</span>
                                    @else
                                        <span class="badge badge-warning">Kelengkapan dokumen: belum lengkap</span>
                                    @endif
                                    @if($kelengkapanComplete)
                                        @if($kelDocChecklistComplete)
                                            <span class="badge badge-success">Validasi dokumen: semua sesuai</span>
                                        @else
                                            <span class="badge badge-secondary">Validasi dokumen: belum selesai</span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-sm btn-outline-secondary shadow-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke daftar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 mb-3">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Ringkasan Nilai Self Assessment</h3>
                        <small class="text-muted">Nilai mengikuti data yang diisi Puskesmas (validasi butir oleh Provinsi terpisah).</small>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light text-center">
                            <tr>
                                <th class="text-left">Instrumen</th>
                                <th>Tipe</th>
                                <th>Nilai SA</th>
                                <th>Status pengisian</th>
                            </tr>
                            </thead>
                            <tbody class="text-center">
                            @foreach($instrumentRows as $row)
                                <tr>
                                    <td class="text-left">{{ $row['name'] }}</td>
                                    <td>
                                        @if($row['tipe'] === 'Form Administratif')
                                            <span class="badge badge-secondary">{{ $row['tipe'] }}</span>
                                        @else
                                            <span class="badge badge-info">{{ $row['tipe'] }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['tipe'] === 'Form Administratif')
                                            <span class="text-muted">Tidak dinilai</span>
                                        @else
                                            {{ $row['nilai'] }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['status'] === 'Selesai')
                                            <span class="badge badge-success">{{ $row['status'] }}</span>
                                        @else
                                            <span class="badge badge-warning">{{ $row['status'] }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 mb-4">
                <div class="card shadow border-0">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">Daftar Tinjauan Rincian Instrumen</h3>
                        </div>
                        <p class="text-sm text-muted mt-1 mb-0">Lihat rincian jawaban self assessment puskesmas dan detail hasil validasi Provinsi.</p>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>Instrumen Penilaian</th>
                                    <th class="text-center">Skor Puskesmas</th>
                                    <th class="text-center">Skor Validasi Provinsi</th>
                                    <th class="text-center">Status Validasi</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $valItems = [
                                        ['no' => 1, 'name' => 'Instrumen 1 - Identitas Pengisi dan Puskesmas'],
                                        ['no' => 2, 'name' => 'Instrumen 2 - Data Umum dan Lokasi'],
                                        ['no' => 3, 'name' => 'Instrumen 3 - Bangunan Puskesmas'],
                                        ['no' => 4, 'name' => 'Instrumen 4 - Prasarana Puskesmas'],
                                        ['no' => 5, 'name' => 'Instrumen 5 - Peralatan Puskesmas'],
                                        ['no' => 6, 'name' => 'Instrumen 6 - Obat Puskesmas'],
                                        ['no' => 7, 'name' => 'Instrumen 7 - Sumber Daya Manusia'],
                                    ];
                                @endphp
                                @foreach($valItems as $item)
                                    @php
                                        $instrumenNo = $item['no'];
                                        $valRecord = $identity->provValidations->where('instrumen_no', $instrumenNo)->first();
                                        $provScore = $valRecord ? [
                                            'percentage' => $valRecord->percentage,
                                            'total_ya' => $valRecord->total_ya,
                                            'total_terisi' => $valRecord->total_terisi,
                                        ] : null;
                                        
                                        $puskesmasScore = null;
                                        $isAdmin = in_array($instrumenNo, [1, 2]);
                                        $isReviewOnly = ($instrumenNo === 7);
                                        
                                        if($instrumenNo === 3) $puskesmasScore = optional($instrument2)->bangunan_persentase;
                                        elseif($instrumenNo === 4) $puskesmasScore = optional($instrument3)->prasarana_persentase;
                                        elseif($instrumenNo === 5) $puskesmasScore = optional($instrument4)->peralatan_persentase;
                                        elseif($instrumenNo === 6) {
                                            $puskesmasScore = $instrument5 ? (((float) ($instrument5->obat_skor ?? 0)) / 10.0) * 100.0 : null;
                                        }
                                        elseif($instrumenNo === 7) $puskesmasScore = optional($instrument6)->sdm_persentase;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold text-dark">{{ $item['name'] }}</div>
                                        </td>
                                        <td class="text-center font-weight-bold">
                                            @if($isAdmin)
                                                <span class="text-muted small">Tinjauan</span>
                                            @elseif($puskesmasScore !== null)
                                                {{ number_format($puskesmasScore, 2) }}%
                                            @else
                                                <span class="text-muted small">N/A</span>
                                            @endif
                                        </td>
                                        <td class="text-center font-weight-bold text-primary">
                                            @if($isAdmin)
                                                <span class="text-muted small">Tinjauan</span>
                                            @elseif($isReviewOnly)
                                                @if($puskesmasScore !== null)
                                                    {{ number_format($puskesmasScore, 2) }}%
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            @elseif($provScore !== null)
                                                {{ number_format($provScore['percentage'], 2) }}%
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($isAdmin || $isReviewOnly)
                                                <span class="badge badge-info"><i class="fas fa-eye mr-1"></i> Tinjauan</span>
                                            @elseif($provScore)
                                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Teruji Lapangan</span>
                                            @else
                                                <span class="badge badge-secondary">Belum divalidasi</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.main.perizinan.prov.validate.view', [$identity->id, $instrumenNo]) }}" 
                                               class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye mr-1"></i> Tinjau Data
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 mb-4">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Dokumen kelengkapan</h3>
                        <small class="text-muted">Tinjau berkas, pilih <strong>Sesuai</strong> (✓) atau <strong>Tidak sesuai</strong> (✗) per dokumen, lalu klik <strong>Simpan validasi</strong>.</small>
                    </div>
                    <form id="form-kab-kel-validasi" class="kab-kel-doc-form mb-0" method="post" action="{{ route('admin.main.perizinan.kab.checklist.store', $identity->id) }}" data-kelengkapan-complete="{{ $kelengkapanComplete ? '1' : '0' }}">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-kab-kel-dok align-items-center table-flush mb-0">
                                <thead class="thead-light">
                                <tr>
                                    <th class="align-middle">No</th>
                                    <th class="align-middle">Jenis dokumen</th>
                                    <th class="text-right align-middle kab-th-tindakan">Aksi &amp; validasi</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($docSlots as $slot)
                                    @php
                                        $num = (int) $slot['num'];
                                        $cur = $kabDocChecklist[(string) $num] ?? null;
                                        $posted = old('doc_val.'.$num);
                                        if ($posted === 'ok' || $posted === 'tidak') {
                                            $cur = $posted;
                                        }
                                    @endphp
                                    @php
                                        $savedVal = $kabDocChecklist[(string) $num] ?? null;
                                        $isPendingReupload = !empty($slot['path']) && in_array($num, $pendingReuploadDocNums, true);
                                        $kabValLocked = !empty($slot['path']) && $savedVal === 'ok' && !$isPendingReupload;
                                    @endphp
                                    <tr class="@if($isPendingReupload) kel-doc-ulang-wajib @elseif($kabValLocked) kel-doc-row-sudah-ok @endif">
                                        <td class="align-middle">{{ $num }}</td>
                                        <td class="align-middle">
                                            <div class="font-weight-bold">{{ $slot['label'] }}
                                                @if($isPendingReupload)
                                                    <span class="badge badge-info kel-doc-ulang-badge ml-1">Perlu validasi ulang</span>
                                                @elseif($kabValLocked)
                                                    <span class="badge badge-success kel-doc-ulang-badge ml-1">Sudah divalidasi</span>
                                                @endif
                                            </div>
                                            @if(!empty($slot['path']))
                                                <div class="text-muted small mt-1">
                                                    <i class="fas fa-paperclip text-muted mr-1"></i>
                                                    <span class="font-italic text-dark">{{ $slot['original'] ?: basename($slot['path']) }}</span>
                                                    @if($record && $record->updated_at)
                                                        <span class="text-muted ml-2">
                                                            <i class="far fa-clock mr-1"></i>Diperbarui: {{ $record->updated_at->format('d/m/Y H:i') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-right align-middle kab-td-tindakan">
                                            @if(!empty($slot['path']))
                                                <input type="hidden" name="doc_val[{{ $num }}]" id="doc_val_inp_{{ $num }}" value="{{ $cur === 'ok' || $cur === 'tidak' ? $cur : '' }}">
                                                <div class="kab-merged-row">
                                                    <a class="btn btn-sm btn-outline-primary mb-0" target="_blank" rel="noopener"
                                                       href="{{ route('admin.main.perizinan.kelengkapan.inline', ['identityId' => $identity->id, 'docNum' => $num]) }}?v={{ optional($record->updated_at)->timestamp ?? time() }}">Lihat</a>
                                                    <a class="btn btn-sm btn-outline-primary mb-0"
                                                       href="{{ route('admin.main.perizinan.kelengkapan.download', ['identityId' => $identity->id, 'docNum' => $num]) }}?v={{ optional($record->updated_at)->timestamp ?? time() }}">Unduh</a>
                                                    <span class="kab-merged-sep" aria-hidden="true"></span>
                                                    <div class="kab-doc-val @if($kabValLocked) kab-doc-val-locked @endif" data-num="{{ $num }}" data-locked="{{ $kabValLocked ? '1' : '0' }}" role="group" aria-label="Validasi dokumen {{ $num }}">
                                                        <button type="button" class="btn btn-sm btn-outline-success px-2 kab-val-btn @if($cur === 'ok') active @endif" data-val="ok" title="Sesuai" @if($kabValLocked) disabled @endif>✓</button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger px-2 kab-val-btn @if($cur === 'tidak') active @endif" data-val="tidak" title="Tidak sesuai" @if($kabValLocked) disabled @endif>✗</button>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-link text-muted kab-val-clear" data-num="{{ $num }}" title="Hapus pilihan validasi di baris ini" @if($kabValLocked || !($cur === 'ok' || $cur === 'tidak')) disabled @endif>Batal</button>
                                                </div>
                                            @else
                                                <span class="text-muted d-inline-block">Belum diunggah</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-muted text-center py-3">Tidak ada slot dokumen untuk identitas ini.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div id="kab-catatan-panel" class="px-3 pt-3 border-top @unless($kabCatatanPanelOpen) d-none @endunless">
                            <div class="form-group mb-0">
                                <label for="catatan_pengembalian" class="font-weight-bold text-sm">Catatan pengembalian ke Puskesmas</label>
                                <textarea name="catatan_pengembalian" id="catatan_pengembalian" rows="4"
                                    class="form-control form-control-sm @error('catatan_pengembalian') is-invalid @enderror"
                                    placeholder="Jelaskan dokumen yang kurang, tidak sesuai, atau perlu diperbaiki."
                                    aria-label="Catatan pengembalian ke Puskesmas"
                                    @unless($kabCatatanPanelOpen) disabled @endunless>{{ old('catatan_pengembalian') }}</textarea>
                                @error('catatan_pengembalian')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Wajib diisi jika ada dokumen yang ditandai <strong>Tidak sesuai</strong> (✗).</small>
                            </div>
                        </div>
                        <div class="card-footer kab-kel-doc-footer border-0 pt-2">
                            <button type="submit" id="kab-btn-submit-validasi" class="btn btn-sm mb-0 @if($kabCatatanPanelOpen) btn-success @else btn-primary @endif">
                                @if($kabCatatanPanelOpen) Simpan@else Simpan validasi @endif
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6 mb-4">
                <div class="card shadow card-kab-catatan-pm">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Catatan pengembalian</h3>
                    </div>
                    <div class="card-body">
                        @if(!$kelengkapanComplete)
                            <p class="text-sm text-muted mb-0">Validasi dokumen aktif setelah Puskesmas menyelesaikan Instrumen 7 dan mengunggah semua dokumen wajib.</p>
                        @elseif($st === 'lengkap')
                            <p class="text-sm text-success mb-0">Dokumen Kelengkapan sudah divalidasi.</p>
                        @elseif($kelDocChecklistComplete)
                            <p class="text-sm text-muted mb-0">Semua dokumen wajib sudah divalidasi <strong>Sesuai</strong>. Klik <strong>Simpan validasi</strong> di atas untuk menandai kelengkapan lengkap.</p>
                        @elseif($kelengkapanComplete)
                            <p class="text-sm text-muted mb-0">Jika ada dokumen <strong>Tidak sesuai</strong> (✗), isi catatan di panel validasi lalu klik <strong>Kirim</strong>.</p>
                        @endif
                    </div>
                </div>

                @if(!empty($identity->kabkota_kel_catatan) && ($st === 'perlu_perbaikan' || $st === 'menunggu_validasi_ulang'))
                    <div class="alert alert-kab-catatan-bubble mb-0 mt-3 shadow-sm" role="alert">
                        <strong>Catatan pengembalian terakhir</strong>
                        <div class="kab-catatan-isi">{{ $identity->kabkota_kel_catatan }}</div>
                    </div>
                @endif
            </div>

            <div class="col-xl-6 mb-4">
                <div class="card shadow card-kab-surat">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Surat Permohonan Tertulis (Kab/Kota)</h3>
                    </div>
                    <div class="card-body">
                        @if($kelengkapanComplete && $kelDocChecklistComplete)
                            @if(!empty($identity->kabkota_surat_permohonan_path))
                                <p class="text-sm kab-surat-diunggah">
                                    Diunggah: {{ optional($identity->kabkota_surat_permohonan_at)->format('d-m-Y H:i') ?? '—' }}
                                </p>
                                @if(!empty($suratProvStatus))
                                    <p class="text-sm mb-2">
                                        Status Dinas Provinsi:
                                        @if($suratProvStatus === 'disetujui')
                                            <span class="badge badge-success">Disetujui</span>
                                        @else
                                            <span class="badge badge-warning text-dark">Menunggu persetujuan</span>
                                        @endif
                                    </p>
                                @endif
                                @if(!empty($suratProvNotifBaru))
                                    <div class="alert alert-success py-2 px-3 mb-3" role="alert">
                                        <strong><i class="fas fa-check-circle mr-1"></i> Surat permohonan telah disetujui Dinas Provinsi.</strong>
                                        @if($identity->kabkota_surat_prov_reviewed_at)
                                            <span class="d-block text-sm mt-1">{{ $identity->kabkota_surat_prov_reviewed_at->format('d-m-Y H:i') }}</span>
                                        @endif
                                    </div>
                                @endif


                                <div class="mb-3 d-flex align-items-center">
                                    <a class="btn btn-sm btn-outline-primary mr-2 mb-0" target="_blank" rel="noopener"
                                       href="{{ route('admin.main.perizinan.kab.surat.inline', $identity->id) }}">Lihat</a>
                                    <a class="btn btn-sm btn-outline-primary mb-0" href="{{ route('admin.main.perizinan.kab.surat.download', $identity->id) }}">Unduh surat</a>
                                </div>
                            @endif
                            <form method="post" action="{{ route('admin.main.perizinan.kab.surat.store', $identity->id) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="surat">Unggah (PDF, maks. 10 MB)</label>
                                    <input type="file" name="surat" id="surat" class="form-control-file @error('surat') is-invalid @enderror" accept=".pdf" @if(empty($identity->kabkota_surat_permohonan_path)) required @endif>
                                    @error('surat')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan surat</button>
                            </form>
                        @else
                            <p class="text-sm text-muted mb-0">Unggah Surat Permohonan Tertulis tersedia setelah semua dokumen wajib terunggah dan divalidasi.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
function kabValApplySelection(wrap, btn, newVal) {
    wrap.querySelectorAll('.kab-val-btn').forEach(function (b) { b.classList.remove('active'); });
    btn.classList.add('active');
    var num = wrap.getAttribute('data-num');
    var inp = document.getElementById('doc_val_inp_' + num);
    if (inp) {
        inp.value = newVal;
    }
    kabValUpdateClearState(num);
    kabCatatanRefreshUI();
}

function kabValClearRow(num) {
    var inp = document.getElementById('doc_val_inp_' + num);
    var wrap = document.querySelector('.kab-doc-val[data-num="' + num + '"]');
    if (!inp || !wrap || wrap.getAttribute('data-locked') === '1') return;
    inp.value = '';
    wrap.querySelectorAll('.kab-val-btn').forEach(function (b) { b.classList.remove('active'); });
    kabValUpdateClearState(num);
    kabCatatanRefreshUI();
}

function kabCatatanRefreshUI(){var f=document.getElementById('form-kab-kel-validasi');if(!f||f.getAttribute('data-kelengkapan-complete')!=='1')return;var t=false;f.querySelectorAll('input[id^="doc_val_inp_"]').forEach(function(i){if(i.value==='tidak')t=true;});var p=document.getElementById('kab-catatan-panel'),x=document.getElementById('catatan_pengembalian'),b=document.getElementById('kab-btn-submit-validasi');if(!p||!b)return;if(t){p.classList.remove('d-none');if(x){x.disabled=false;x.setAttribute('required','required');}b.textContent='Kirim';b.classList.remove('btn-primary');b.classList.add('btn-success');}else{p.classList.add('d-none');if(x){x.disabled=true;x.removeAttribute('required');}b.textContent='Simpan validasi';b.classList.add('btn-primary');b.classList.remove('btn-success');}}
function kabValUpdateClearState(num) {
    var inp = document.getElementById('doc_val_inp_' + num);
    var clearBtn = document.querySelector('.kab-val-clear[data-num="' + num + '"]');
    var wrap = document.querySelector('.kab-doc-val[data-num="' + num + '"]');
    if (!inp || !clearBtn) return;
    if (wrap && wrap.getAttribute('data-locked') === '1') {
        clearBtn.disabled = true;
        return;
    }
    clearBtn.disabled = !inp.value;
}

document.querySelectorAll('.kab-doc-val').forEach(function (wrap) {
    if (wrap.getAttribute('data-locked') === '1') return;
    var num = wrap.getAttribute('data-num');
    var inp = document.getElementById('doc_val_inp_' + num);
    if (!inp) return;
    wrap.querySelectorAll('.kab-val-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (btn.disabled) return;
            var newVal = btn.getAttribute('data-val') || '';
            if (inp.value === newVal) {
                return;
            }
            var isOk = newVal === 'ok';
            if (typeof swal !== 'function') {
                kabValApplySelection(wrap, btn, newVal);
                return;
            }
            swal({
                title: 'Konfirmasi validasi',
                text: isOk
                    ? 'Tandai dokumen no. ' + num + ' sebagai Sesuai (✓)?'
                    : 'Tandai dokumen no. ' + num + ' sebagai Tidak sesuai (✗)?',
                icon: 'warning',
                buttons: ['Batal', 'Ya, lanjutkan'],
                dangerMode: !isOk,
            }).then(function (confirmed) {
                if (!confirmed) {
                    return;
                }
                kabValApplySelection(wrap, btn, newVal);
            });
        });
    });
});

document.querySelectorAll('.kab-val-clear').forEach(function (clearBtn) {
    clearBtn.addEventListener('click', function () {
        var num = clearBtn.getAttribute('data-num');
        var wrap = document.querySelector('.kab-doc-val[data-num="' + num + '"]');
        if (wrap && wrap.getAttribute('data-locked') === '1') return;
        var inp = document.getElementById('doc_val_inp_' + num);
        if (!inp || !inp.value) {
            return;
        }
        if (typeof swal !== 'function') {
            kabValClearRow(num);
            return;
        }
        swal({
            title: 'Hapus pilihan?',
            text: 'Validasi dokumen no. ' + num + ' akan dikosongkan. Anda harus memilih lagi sebelum menyimpan.',
            icon: 'warning',
            buttons: ['Batal', 'Ya, hapus'],
            dangerMode: true,
        }).then(function (confirmed) {
            if (!confirmed) {
                return;
            }
            kabValClearRow(num);
        });
    });
});

document.querySelectorAll('input[id^="doc_val_inp_"]').forEach(function (inp) {
    var m = inp.id.match(/^doc_val_inp_(\d+)$/);
    if (m) {
        kabValUpdateClearState(m[1]);
    }
});
kabCatatanRefreshUI();
</script>
@endpush

@if($kabPerluValidasiUlang && count($pendingReuploadDocNums) > 0)
@push('js')
<script>document.addEventListener('DOMContentLoaded',function(){if(typeof swal!=='function')return;swal({title:'Dokumen perbaikan diunggah ulang',text:'Puskesmas telah memperbarui berkas. Tinjau baris «Perlu validasi ulang», pilih ✓ atau ✗, lalu klik Simpan validasi.',icon:'warning',dangerMode:true,button:'Mengerti'});});</script>
@endpush
@endif
