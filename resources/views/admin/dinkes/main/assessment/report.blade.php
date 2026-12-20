@extends('admin.layouts.app')
@section('title')
{{$title}}
@endsection
@push('css')
    @include('admin.dinkes.main._cluster_list_scroll_styles')
@endpush
@section('content')
<style>

    html, body {
        overflow-x: hidden !important;
    }

    #mainContent,
    .main-content {
        overflow-x: auto !important;
        overflow-y: visible !important;
    }

    .card.card-profile {
        max-width: 100%;
        overflow-x: auto !important;
        word-break: break-word;
        overflow-wrap: break-word;
    }

    .table-responsive-wrapper {
        width: 100%;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
        display: block;
        position: relative;
        z-index: 2;
    }
    .table-responsive-wrapper > table {
        min-width: 700px;
        width: 100%;
        table-layout: auto;
    }
    .table-responsive-wrapper.table-rekom > table {
        min-width: 900px;
        table-layout: fixed;
    }

    .table-rekom th,
    .table-rekom td {
        word-wrap: break-word;
        overflow-wrap: break-word;
        word-break: break-word;
        white-space: normal;
        vertical-align: top;
        padding: .65rem .75rem;
    }
    /* Override global .table-break-line (max-width:300px) khusus di tabel rekomendasi report */
    .table-rekom .table-break-line {
        max-width: none !important;
    }
    .table-rekom .col-no { width: 7%; }
    .table-rekom .col-klaster { width: 10%; white-space: nowrap; }
    .table-rekom .col-kategori { width: 23%; }
    .table-rekom .col-hasil { width: 20%; }
    .table-rekom .col-rekomendasi { width: 40%; }

    .table-rekom .col-kategori small {
        display: block;
    }

    #sidenav-main {
        z-index: 1060 !important;
    }

    /* Only-print: hidden di layar */
    .only-print {
        display: none;
    }

    /* Alpine.js: cegah flash [x-cloak] */
    [x-cloak] { display: none !important; }

    .report-identity-header {
        text-align: center;
        font-family: 'Times New Roman', Times, serif;
        line-height: 1.15;
        padding-bottom: 1; 
    }
    .report-identity-header .report-identity-title {
        margin: 0;
        font-size: 22px;
        font-weight: 800;
        text-transform: uppercase;
    }
    .report-identity-header .report-identity-subtitle {
        font-size: 16px;
        font-weight: 700;
        letter-spacing: .6px;
        margin: 2.5px 1 0 0;
        text-transform: uppercase;
    }
    .report-identity-header .report-identity-subtitle.report-identity-org {
        letter-spacing: 1;
        text-transform: none;
    }
    .report-identity-header .report-identity-region {
        margin: 2px 0 0 0;
        font-size: 14px;
        color: #6c757d;
    }

    /* ===== Nodin D5: action bar (filter + search + simpan) ===== */
    .report-actionbar {
        flex-wrap: nowrap;
    }
    .rec-ai-toolbar {
        background: #f8f9fe;
    }
    .report-top-nav {
        display: inline-flex;
        align-items: stretch;
        background: #fff;
        border-radius: 0.375rem;
        box-shadow: 0 0 2rem 0 rgba(136, 152, 177, 0.15);
    }
    .report-top-nav .breadcrumb {
        padding: 0.75rem 1rem;
    }
    .report-back-btn {
        width: 50px;
        height: 50px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #fff;
        border: 0;
        border-radius: 0.375rem;
        box-shadow: 0 0 2rem 0 rgba(136, 152, 177, 0.15);
        color: #5e72e4;
        font-size: 1.2rem;
        line-height: 1;
    }
    .report-back-btn:hover {
        background: #f6f9fc;
        color: #324cdd;
        text-decoration: none;
    }
    .report-save-btn {
        padding: 0 0.35rem !important;
        border: 0;
        background: transparent !important;
        box-shadow: none !important;
        color: #24a46d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
    .report-save-btn:hover,
    .report-save-btn:focus {
        color: #1a8a55;
        background: transparent !important;
        box-shadow: none !important;
        text-decoration: none;
    }
    .report-save-btn .fa-save {
        font-size: 1.50rem;
        display: inline-block;
        transform: scale(1.05, 1.32);
    }
    .rec-save-status {
        font-size: 11px;
        min-height: 1.25rem;
        display: block;
        margin-top: 0.25rem;
    }
    .report-actionbar * {
        overflow: visible; /* no clipping policy */
    }
    .report-search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #8898aa;
        font-size: 12px;
        pointer-events: none;
    }
    .report-search-input {
        padding-left: 30px;
    }
    @media (max-width: 991.98px) {
        /* tablet: tetap 1 baris, tapi boleh mengecil */
        .report-search-wrap { min-width: 160px !important; }
        .report-cluster-filter { min-width: 140px !important; }
    }

    @media print {
        .only-screen, .no-print {
            display: none !important;
        }
        .only-print {
            display: block;
        }
        #mainContent, .main-content {
            overflow: visible !important;
        }
        .table-responsive-wrapper {
            overflow: visible !important;
        }
        .table-responsive-wrapper > table {
            min-width: unset !important;
            width: 100% !important;
        }
    }
</style>
@include('admin.layouts.headers.without-card')
@php
    $nav = session('assessment_nav', []);
    $params = [];
    if(!empty($nav['page'])) $params['page'] = $nav['page'];
    if(!empty($nav['search'])) $params['search'] = $nav['search'];
    $backUrl = route('admin.main.assessment.index', $params);
    if(!empty($nav['last_id'])) {
        $backUrl .= '#puskesmas-' . $nav['last_id'];
    }
@endphp
<div class="container-fluid mt--9">
    <div class="row align-items-center only-screen">
        <div class="col-lg-6 col-7 d-flex align-items-center">
            <a href="{{ $backUrl }}"
               class="report-back-btn mr-3"
               dusk="report-back-btn"
               aria-label="Kembali">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="report-top-nav">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block mb-0">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="col-lg-6 col-5 text-right mt-5 mt-md-0">
            <div class="btn-group noPrint" dusk="report-export-group">
                <button type="button"
                        class="btn btn-secondary dropdown-toggle"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false">
                    <i class="fas fa-file-export"></i> Ekspor
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item"
                       href="{{ route('admin.main.assessment.report-download', Crypt::encryptString($data->id)) }}"
                       dusk="report-export-pdf">
                        <i class="fas fa-file-pdf text-danger"></i> PDF
                    </a>
                    <a class="dropdown-item"
                       href="{{ route('admin.main.assessment.report-word', Crypt::encryptString($data->id)) }}"
                       dusk="report-export-word">
                        <i class="fas fa-file-word" style="color: #2b579a;"></i> Word
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <form id="report-form" action="{{ route('admin.main.assessment.report.store',Crypt::encryptString($data->id))}}" method="post" x-data="{
            search: '',
            cluster: '',
            clusterLabel(id) {
                if (String(id) === '5') return 'Lintas Klaster';
                return 'Klaster ' + id;
            }
        }">
            @csrf
            @method('patch')
            @php
                /** @var \App\Dinkes\Assessment $assessment */
                $assessment = $data;
                // Naming alignment for "Puskesmas" in Nota Dinas
                $puskesmas = $assessment->puskesmas ?? $assessment->admins ?? null;
                $puskesmasName = $puskesmas ? ($puskesmas->name ?? '-') : '-';
                $puskesmasCode = $puskesmas ? ($puskesmas->code ?? '-') : '-';
                $puskesmasCity = '-';
                if ($puskesmas) {
                    if (!empty($puskesmas->city)) {
                        $puskesmasCity = $puskesmas->city;
                    } elseif (isset($puskesmas->region) && !empty($puskesmas->region->name)) {
                        $puskesmasCity = $puskesmas->region->name;
                    }
                }
                // Triwulan mengikuti data assessment yang sedang dibuka.
                // Di halaman list assessment, triwulan ditampilkan dari kolom `type`.
                $triwulan = !empty($assessment->triwulan) ? $assessment->triwulan : ($assessment->type ?? '-');

                // Opsi Klaster dropdown: dari controller ($reportClusterOptions), hanya klaster yang punya masalah (core filter)
                $isAssessmentOpen = $data->isInputOpen();
            @endphp
            {{-- x-data Alpine.js ada di <form> — scope mencakup search bar DAN seluruh tabel di bawah --}}
            <div class="col-xl-12 mb-3 mb-xl-0 only-screen">
                <div class="card">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0">Laporan Penilaian Kinerja Tahun {{$data->year}} {{ $data->admins->name }} ({{ $data->admins->code }})</h3>
                                <small class="mb-0">Wilayah {{ $data->admins->region->name }}</small>
                            </div>
                            @hasanyrole('SuperAdmin|Kabupaten')
                            <div class="col">
                                <div class="d-flex align-items-center justify-content-end gap-2 report-actionbar">
                                    {{-- Search bar --}}
                                    @include('admin.dinkes.main._search_input_with_clear', [
                                        'name' => '',
                                        'bindValue' => false,
                                        'placeholder' => 'Cari Kategori - Sub Kategori',
                                        'wrapperClass' => 'report-search-wrap mr-3',
                                        'wrapperStyle' => 'flex-grow:1; max-width:320px; min-width:200px;',
                                        'inputClass' => 'form-control',
                                        'inputAttrs' => 'x-model="search" @keydown.enter.prevent',
                                    ])

                                    {{-- Dropdown filter Klaster (client-side, tidak submit form simpan) --}}
                                    <select
                                        class="form-control report-cluster-filter mr-3"
                                        x-model="cluster"
                                        @change="window.scrollTo({top:0, behavior:'smooth'})"
                                        style="min-width:180px; max-width:220px; flex-shrink:0;"
                                    >
                                        <option value="">Semua Klaster</option>
                                        @php
                                            // Menghilangkan duplikat klaster
                                            $mergedClusters = [];
                                            if($hasManagement) $mergedClusters[] = 1;
                                            foreach($clusterOptions as $c) {
                                                if(!in_array($c, $mergedClusters)) $mergedClusters[] = $c;
                                            }
                                            sort($mergedClusters);
                                        @endphp
                                        @foreach($mergedClusters as $c)
                                            <option value="{{ $c }}">{{ (int) $c === 5 ? 'Lintas Klaster' : 'Klaster '.$c }}</option>
                                        @endforeach
                                    </select>

                                    {{-- Reset filter/search --}}
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary mr-3"
                                        x-show="search !== '' || cluster !== ''"
                                        x-cloak
                                        @click="
                                            search='';
                                            cluster='';
                                            window.scrollTo({top:0, behavior:'smooth'});
                                        "
                                        aria-label="Reset filter"
                                        style="flex-shrink:0;"
                                    >
                                        <i class="fas fa-times"></i>
                                    </button>

                                    <button type="submit"
                                            class="btn btn-link report-save-btn"
                                            dusk="report-save-btn"
                                            aria-label="Simpan metadata laporan"
                                            title="Simpan nomor surat, lampiran, dan rekomendasi yang belum tersimpan via autosave"
                                            style="flex-shrink:0;">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </div>
                            </div>
                            @endhasanyrole
                        </div>
                    </div>
                    @hasanyrole('SuperAdmin|Kabupaten')
                    <div class="card-body py-2 border-top rec-ai-toolbar">
                        <div class="d-flex justify-content-end align-items-center gap-2">
                            @if($isAssessmentOpen)
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary rec-btn-dismiss mr-2"
                                    id="rec-bulk-dismiss-btn">
                                <i class="fas fa-times"></i>
                                <span x-text="cluster ? 'Lewati Saran ' + clusterLabel(cluster) : 'Lewati Semua'"></span>
                            </button>
                            @endif
                            <button type="button"
                                    class="btn btn-sm {{ $isAssessmentOpen ? 'btn-outline-primary' : 'btn-outline-secondary' }}"
                                    id="rec-bulk-load-btn"
                                    title="{{ $isAssessmentOpen ? 'Muat semua saran AI ke kolom rekomendasi' : 'Lihat saran AI (assessment sudah ditutup, rekomendasi tidak dapat diedit)' }}">
                                <i class="fas fa-magic"></i>
                                <span x-text="cluster ? '{{ $isAssessmentOpen ? 'Muat Saran' : 'Lihat Saran' }} ' + clusterLabel(cluster) : '{{ $isAssessmentOpen ? 'Muat Semua Saran' : 'Lihat Semua Saran AI' }}'"></span>
                            </button>
                        </div>
                        <div id="rec-bulk-status" class="mt-2" style="display:none;">
                            <div class="d-flex justify-content-between align-items-center flex-nowrap">
                                <small class="text-muted mb-0 text-truncate mr-2">
                                    <i class="fas fa-spinner fa-spin rec-bulk-spinner"></i>
                                    <span id="rec-bulk-status-text">Memuat saran… 0/0</span>
                                </small>
                                <button type="button" class="btn btn-sm btn-link text-muted p-0 flex-shrink-0" id="rec-bulk-cancel-btn">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="progress mt-2" style="height:4px;">
                                <div id="rec-bulk-progress-bar" class="progress-bar bg-primary" role="progressbar" style="width:0%;"></div>
                            </div>
                        </div>
                    </div>
                    @endhasanyrole
                </div>
            </div>
            <div class="col-xl-12 order-xl-2 mb-5 mb-xl-0 mt-3" style="font-family: 'Times New Roman', Times, serif; font-size: 16px;">
                <div class="card card-profile">
                    <div class="row m-3">
                        <div class="col-12 text-center mt-3 mb-2">
                            <div class="report-identity-header">
                                <h2 class="report-identity-title mb-2" style="font-family: 'Times New Roman', Times, serif; font-weight: bold;">
                                    LAPORAN PENILAIAN KINERJA TAHUN {{ $assessment->year }}
                                </h2>
                                <div class="report-identity-subtitle mb-2" style="font-weight: bold; font-size: 1.1rem;">
                                    PERIODE: TRIWULAN {{ $triwulan }}
                                </div>
                                <div class="report-identity-subtitle report-identity-org mb-2" style="font-weight: bold; font-size: 1.1rem;">
                                    {{ $puskesmasName }} ({{ $puskesmasCode }})
                                </div>
                                <div class="report-identity-region mb-3" style="font-size: 1.1rem;">
                                    Wilayah {{ $puskesmasCity }}
                                </div>
                            </div>
                        </div>
                        <div class="col-12 px-2 px-md-5 mb-2">
                            @hasanyrole('SuperAdmin|Kabupaten')
                                <div class="row">
                                    <div class="col-3 col-md-2 font-weight-bold">
                                        Nomor
                                    </div>
                                    <div class="col-8 col-md-10 text-left only-screen">
                                        : <input type="text" name="letter_number" value="{{ $data->letter_number }}"></input>
                                    </div>
                                    <div class="col-8 col-md-10 text-left only-print">
                                        : {{ $data->letter_number }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3 col-md-2 font-weight-bold">
                                        Lampiran
                                    </div>
                                    <div class="col-8 col-md-10 text-left only-screen">
                                        : <input type="text" name="lampiran" value="{{ $data->lampiran }}"></input>
                                    </div>
                                    <div class="col-8 col-md-10 text-left only-print">
                                        : {{ $data->lampiran }}
                                    </div>
                                </div>
                            @else
                                <div class="row">
                                    <div class="col-3 col-md-2 font-weight-bold">
                                        Nomor
                                    </div>
                                    <div class="col-8 col-md-10 text-left">
                                        : {{ $data->letter_number }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3 col-md-2 font-weight-bold">
                                        Lampiran
                                    </div>
                                    <div class="col-8 col-md-10 text-left">
                                        : {{ $data->lampiran }}
                                    </div>
                                </div>
                            @endhasanyrole
                            <div class="row">
                                <div class="col-3 col-md-2 font-weight-bold">
                                    Perihal
                                </div>
                                <div class="col-8 col-md-10 text-left">
                                    : Hasil Verifikasi Penilaian Kinerja Puskesmas {{ $data->admins->name }} ({{ $data->admins->code }})
                                </div>
                            </div>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <p>Sehubungan dengan laporan Penilaian Kinerja Puskesmas {{ $data->admins->name }} ({{ $data->admins->code }}) tahun {{$data->year}}, kami sampaikan hasil verifikasi sebagai berikut:</p>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <div class="table-responsive-wrapper">
                            <table class="table align-items-center">
                                <thead class="thead-light text-center">
                                    <tr>
                                        <th scope="col">&nbsp;</th>
                                        <th scope="col">{{ $data->admins->name }} <br>({{ $data->admins->code }})</th>
                                        <th scope="col">Nilai Rata-rata</th>
                                        <th scope="col">Nilai Konversi</th>
                                        <th scope="col">Nilai min</th>
                                        <th scope="col">Nilai max</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data->subAssessment as $key => $item)
                                        <tr class="text-center">
                                            <th scope="row">
                                                {{ $item->name }}
                                            </th>
                                            <td>
                                                @if($item->name != 'MANAGEMENT')
                                                    {{ $item->sub_total_result }}%
                                                @else
                                                    {{ $item->sub_total_result }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->name != 'MANAGEMENT')
                                                    @php
                                                        $rata = 0;
                                                        $count = 0;
                                                        $p_arr = [];
                                                    @endphp
                                                    @foreach ($item->performance as $p)
                                                        @php
                                                            if($p->status == 2){
                                                                $rata += $p->result;
                                                                $p_arr[] = $p->result;
                                                            }
                                                            $count += 1;
                                                        @endphp
                                                    @endforeach
                                                    @if($count != 0)
                                                    {{ number_format($rata / $count, 2, '.', '') }}%
                                                    @else
                                                        0
                                                    @endif

                                                @else
                                                    @php
                                                        $rata = 0;
                                                        $count = 0;
                                                        $p_arr = [];
                                                    @endphp
                                                    @foreach ($item->management as $p)
                                                        @php
                                                            if($p->status == 2){
                                                                $rata += $p->value;
                                                                $p_arr[] = $p->value;
                                                            }
                                                            $count += 1;
                                                        @endphp
                                                    @endforeach
                                                    @if($count != 0)
                                                        {{ number_format($rata / $count, 2, '.', '') }}
                                                    @else
                                                        0
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $nilaiKonversi = $item->name === 'MANAGEMENT'
                                                        ? round((float) $item->sub_total_result * 2.5, 2)
                                                        : round((float) $item->sub_total_result * 0.25, 2);
                                                @endphp
                                                {{ $nilaiKonversi }}%
                                            </td>
                                            <td>
                                                {{ $p_arr ? min($p_arr) : '-' }}
                                            </td>
                                            <td>
                                                {{ $p_arr ? max($p_arr) : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach


                                </tbody>
                            </table>
                            </div>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <p>Maka hasil penilaian kinerja {{ $data->admins->name }} ({{ $data->admins->code }}) tahun {{$data->year}},
                                masuk dalam kategori puskesma dengan tingkat kinerja
                                <b><u>
                                    @if(!($reportKonversiSummary['complete'] ?? false))
                                        <span class="badge badge-warning">Belum Selesai</span>
                                    @else
                                        {{ $reportKonversiSummary['kategori_label'] }}
                                    @endif
                                </u></b>
                            </p>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <p>Kami sampaikan ucapan selamat untuk Puskesmas {{ $data->admins->name }} ({{ $data->admins->code }}) atas kinerjanya selama tahun {{$data->year}}. Untuk pencapaian yang lebih baik di tahun berikutnya,
                                ada beberapa rekomendasi yang ingin kami sampaikan sebagai berikut:
                            </p>
                        </div>
                        {{-- ===== TABEL REKOMENDASI — filter via Alpine.js dari card-header ===== --}}
                        <div class="col-12 px-2 px-md-5" id="rec-table-section">
                            {{-- Tabel Rekomendasi --}}
                            <div class="table-responsive-wrapper table-rekom">
                            <table class="table align-items-center">
                                <thead class="thead-light text-center">
                                    <tr>
                                        <th scope="col" class="col-no">No</th>
                                        <th scope="col" class="col-klaster">KLASTER</th>
                                        <th scope="col" class="text-left col-kategori">Kategori -<br>Sub Kategori</th>
                                        <th scope="col" class="text-left col-hasil">Hasil verifikasi</th>
                                        <th scope="col" class="text-left col-rekomendasi">Rekomendasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{--
                                        Nodin D6: baris dikumpulkan di AssessmentController —
                                        core: verified + capaian < target (+ dedupe type+i_id).
                                        Filter klaster (?cluster=): sekunder, subset dari kumpulan masalah tersebut.
                                        Pencarian: tetap Alpine (tidak mempengaruhi PATCH simpan).
                                    --}}
                                    @foreach (($reportRecommendationRows ?? collect()) as $idx => $row)
                                        @php
                                            /** @var \App\Dinkes\SubAssessment $item */
                                            $item = $row['item'];
                                            /** @var \App\Dinkes\Performance|\App\Dinkes\Management $p */
                                            $p = $row['p'];
                                            $type = $row['type'];
                                            $clusterLabel = $row['cluster_label'];
                                            $catName     = $p->indicator ? ($p->indicator->category    ? $p->indicator->category->name    : '') : '';
                                            $subCatName  = $p->indicator ? ($p->indicator->subCategory ? $p->indicator->subCategory->name : '') : '';
                                            $indName     = $p->indicator ? $p->indicator->name : '';
                                            $p->recomendation = str_replace(["ΓÇó", "\u{0393}\u{00C7}\u{00F3}", "â€¢"], "•", $p->recomendation ?? '');
                                        @endphp
                                        @php
                                            $rowClusterId = $row['cluster_id'];
                                            $noStr = $row['indicator_number'] ?? ($idx + 1);
                                        @endphp
                                        <tr class="rec-row" data-cluster-id="{{ $rowClusterId }}" x-show="(cluster === '' || cluster == '{{ $rowClusterId }}') && (search === '' || $el.innerText.toLowerCase().includes(search.toLowerCase()))">
                                            <td class="text-center col-no">{{ $noStr }}</td>
                                            <td class="text-center col-klaster">{{ $clusterLabel }}</td>
                                            <td class="text-left col-kategori">{{ $catName ?: '-' }} <br>
                                                <small>{{ $subCatName ?: '-' }}</small></td>
                                            <td class="table-break-line col-hasil">
                                                @if ($type === 'performance')
                                                    @php
                                                        $tw         = (int) $data->type;
                                                        $tgtTahunan = $p->indicator->target ?? null;
                                                        $targetType = (int)($p->indicator->target_type ?? 1);
                                                        $tgtProp    = ($tgtTahunan !== null)
                                                            ? round((float)$tgtTahunan * $tw / 4, 2)
                                                            : (float)($tgtTahunan ?? 0);
                                                        $capaian    = $p->result_old !== null
                                                            ? round((float)$p->result_old, 2)
                                                            : round((float)$p->result, 2);
                                                        // Sembunyikan "Target Tahunan" jika sama dengan target proporsional (misal Triwulan 4)
                                                        $sameTgt    = ($tgtTahunan !== null && abs($tgtProp - (float)$tgtTahunan) < 0.01);
                                                    @endphp
                                                    @if($targetType === 1)
                                                        <div x-data="{ expanded: false }" style="margin-bottom: 6px;">
                                                            <div x-show="!expanded">{{ \Illuminate\Support\Str::limit($indName ?: '-', 100) }}</div>
                                                            <div x-show="expanded" x-cloak>{{ $indName ?: '-' }}</div>
                                                            @if(strlen($indName ?: '') > 100)
                                                                <a href="#" @click.prevent="expanded = !expanded" class="text-primary" style="font-size: 0.85rem;" x-text="expanded ? 'Sembunyikan' : 'Lihat selengkapnya'"></a>
                                                            @endif
                                                        </div>
                                                        <span style="color:#555;">
                                                            Capaian: <strong>{{ $capaian }}%</strong>
                                                            &nbsp;&middot;&nbsp;
                                                            @if($sameTgt)
                                                                Target: <strong>{{ $tgtTahunan }}%</strong>
                                                            @else
                                                                Target Tw-{{ $tw }}: <strong>{{ $tgtProp }}%</strong>
                                                                &nbsp;&middot;&nbsp;
                                                                <span style="color:#888;">Target Tahunan: {{ $tgtTahunan }}%</span>
                                                            @endif
                                                        </span>
                                                    @else
                                                        <div x-data="{ expanded: false }" style="margin-bottom: 6px;">
                                                            <div x-show="!expanded">{{ \Illuminate\Support\Str::limit($indName ?: '-', 100) }}</div>
                                                            <div x-show="expanded" x-cloak>{{ $indName ?: '-' }}</div>
                                                            @if(strlen($indName ?: '') > 100)
                                                                <a href="#" @click.prevent="expanded = !expanded" class="text-primary" style="font-size: 0.85rem;" x-text="expanded ? 'Sembunyikan' : 'Lihat selengkapnya'"></a>
                                                            @endif
                                                        </div>
                                                        <span style="color:#555;">
                                                            Capaian: <strong>{{ $capaian }}%</strong>
                                                            &nbsp;&middot;&nbsp;
                                                            @if($sameTgt)
                                                                Batas Maks: <strong>{{ $tgtTahunan }}%</strong>
                                                            @else
                                                                Batas Maks Tw-{{ $tw }}: <strong>{{ $tgtProp }}%</strong>
                                                                &nbsp;&middot;&nbsp;
                                                                <span style="color:#888;">Batas Maks Tahunan: {{ $tgtTahunan }}%</span>
                                                            @endif
                                                        </span>
                                                    @endif
                                                @else
                                                    <div x-data="{ expanded: false }" style="margin-bottom: 6px;">
                                                        <div x-show="!expanded">{{ \Illuminate\Support\Str::limit($indName ?: '-', 100) }}</div>
                                                        <div x-show="expanded" x-cloak>{{ $indName ?: '-' }}</div>
                                                        @if(strlen($indName ?: '') > 100)
                                                            <a href="#" @click.prevent="expanded = !expanded" class="text-primary" style="font-size: 0.85rem;" x-text="expanded ? 'Sembunyikan' : 'Lihat selengkapnya'"></a>
                                                        @endif
                                                    </div>
                                                    <span style="color:#555;">
                                                        Capaian Manajemen: <strong>{{ $p->value }}</strong>
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="col-rekomendasi">
                                                @hasanyrole('SuperAdmin|Kabupaten')
                                                @php
                                                    $recRowId = $type . '-' . $p->id;
                                                    $recIIdEnc = Crypt::encryptString($p->indicator ? $p->indicator->id : 0);
                                                    $recSaIdEnc = Crypt::encryptString($item->id);
                                                    $recAIdEnc = Crypt::encryptString($data->id);
                                                    $recCluster = ($type === 'management')
                                                        ? 1
                                                        : (int) ($p->indicator && isset($p->indicator->cluster) ? $p->indicator->cluster : 4);
                                                @endphp
                                                <input type="hidden" name="type[]" value="{{ $type }}">
                                                <input type="hidden" name="id[]" value="{{ $p->id }}">

                                                @if($type === 'performance' && $recCluster !== 1)
                                                     @include('recommendations._widget', [
                                                        'layout'         => 'inline',
                                                        'puskesmasId'    => $item->user_id,
                                                        'indicatorId'    => $p->indicator ? $p->indicator->id : 0,
                                                        'year'           => $data->year,
                                                        'triwulan'       => $data->type,
                                                        'existingValue'  => $p->recomendation ?? '',
                                                        'textareaName'   => 'recomendation[]',
                                                        'rows'           => 10,
                                                        'rowId'          => $recRowId,
                                                        'performanceId'  => $p->id,
                                                        'encIId'         => $recIIdEnc,
                                                        'encSaId'        => $recSaIdEnc,
                                                        'encAId'         => $recAIdEnc,
                                                        'cluster'        => $recCluster,
                                                        'readonly'       => !$isAssessmentOpen,
                                                        'showSaveStatus' => $isAssessmentOpen,
                                                        'showAiButton'   => true,
                                                    ])
                                                @elseif($type === 'management')
                                                     @include('recommendations._widget', [
                                                        'layout'         => 'inline',
                                                        'puskesmasId'    => $item->user_id,
                                                        'indicatorId'    => $p->indicator ? $p->indicator->id : 0,
                                                        'year'           => $data->year,
                                                        'triwulan'       => $data->type,
                                                        'existingValue'  => $p->recomendation ?? '',
                                                        'textareaName'   => 'recomendation[]',
                                                        'rows'           => 10,
                                                        'rowId'          => $recRowId,
                                                        'managementId'   => $p->id,
                                                        'encIId'         => $recIIdEnc,
                                                        'encSaId'        => $recSaIdEnc,
                                                        'encAId'         => $recAIdEnc,
                                                        'cluster'        => 1,
                                                        'readonly'       => !$isAssessmentOpen,
                                                        'showSaveStatus' => $isAssessmentOpen,
                                                        'showAiButton'   => true,
                                                    ])
                                                @else
                                                    <textarea name="recomendation[]"
                                                              id="textarea-{{ $recRowId }}"
                                                              cols="30"
                                                              rows="10"
                                                              class="form-control only-screen rec-report-textarea"
                                                              @if(!$isAssessmentOpen) readonly @endif
                                                              data-print-target="print-{{ $recRowId }}"
                                                              data-row-id="{{ $recRowId }}"
                                                              data-i-id="{{ $recIIdEnc }}"
                                                              data-sa-id="{{ $recSaIdEnc }}"
                                                              data-a-id="{{ $recAIdEnc }}"
                                                              data-cluster="{{ $recCluster }}"
                                                              data-performance-id="{{ $p->id }}"
                                                              data-last-saved="{{ $p->recomendation ?? '' }}">{{ $p->recomendation }}</textarea>
                                                    @if($isAssessmentOpen)
                                                    <small class="rec-save-status rec-save-status-{{ $recRowId }} text-muted only-screen"></small>
                                                    @endif
                                                @endif

                                                <span class="only-print" id="print-{{ $recRowId }}">{!! nl2br($p->recomendation) !!}</span>
                                                @else
                                                    {!! nl2br($p->recomendation) !!}
                                                @endhasanyrole
                                            </td>
                                        </tr>
                                    @endforeach
                                    <style>
                                        /* Logika fallback no-result menggunakan CSS Sibling Selector */
                                        tbody tr.rec-row:not([style*="display: none"]) ~ tr#rec-no-result-hint {
                                            display: none !important;
                                        }
                                    </style>
                                    <tr id="rec-no-result-hint">
                                        <td colspan="5" class="text-center py-4">
                                            <div class="search-empty-msg" style="color:#888;">
                                                <i class="fas fa-search mr-1"></i>
                                                Tidak ada data indikator yang sesuai dengan filter.
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>
                        <div class="col-12 px-2 px-md-5 mt-2">
                            <p>Demikian kami sampaikan, atas perhatiannya diucapkan terimakasih.</p>
                        </div>
                        <div class="col-12 px-2 px-md-5 text-right">
                            <p>{{Auth::user()->region->name}}, {{Carbon\Carbon::now()->format('d F Y')}}.</p>
                            <br>
                            <br>
                            <br>
                            <p>_____________________________</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@include('admin.dinkes.main._cluster_list_back_to_top')

@endsection

@push('js')
{{-- Alpine.js v3 — CDN, defer agar tidak blokir render --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

{{-- FIX: Paksa #mainContent overflow-x: auto via JS
     (CSS !important saja tidak cukup jika argon.js set style secara inline) --}}
<script>
    (function applyMainContentScrollFix() {
        function fix() {
            var mc = document.getElementById('mainContent');
            if (!mc) return;
            // Paksa via inline style agar menang dari Argon JS
            mc.style.setProperty('overflow-x', 'auto', 'important');
            mc.style.setProperty('overflow-y', 'visible', 'important');

            // Pastikan sidebar tetap fixed & z-index tinggi
            var sidebar = document.getElementById('sidenav-main');
            if (sidebar) {
                sidebar.style.setProperty('position', 'fixed', 'important');
                sidebar.style.setProperty('z-index',  '1060',  'important');
            }
        }

        // Jalankan segera (saat DOMContentLoaded)
        if (document.readyState !== 'loading') {
            fix();
        } else {
            document.addEventListener('DOMContentLoaded', fix);
        }

        // Jalankan lagi setelah semua script (termasuk argon.js) selesai
        window.addEventListener('load', fix);

        // Insurance: amati perubahan attribute style pada #mainContent
        // agar jika argon.js mengubahnya kembali, langsung di-revert
        window.addEventListener('load', function() {
            var mc = document.getElementById('mainContent');
            if (!mc || !window.MutationObserver) return;
            var observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(m) {
                    if (m.attributeName === 'style') {
                        var curr = mc.style.getPropertyValue('overflow-x');
                        if (curr !== 'auto') {
                            mc.style.setProperty('overflow-x', 'auto', 'important');
                        }
                    }
                });
            });
            observer.observe(mc, { attributes: true, attributeFilter: ['style', 'class'] });
        });
    })();
</script>
<script>
    var loadedRecommendations = {};
    var recSaveState = {};
    var REC_INPUT_LOCKED = @json(!$isAssessmentOpen);
    var REC_AUTOSAVE_DELAY_MS = 3000;
    var REC_SAVED_FADE_MS = 2500;
    var REC_BULK_CONCURRENCY = 2;
    var recBulkState = {
        running: false,
        cancelled: false,
        queue: [],
        active: 0,
        done: 0,
        total: 0,
        ok: 0,
        fail: 0,
        clusterFilter: ''
    };

    $(document).on('input', '.rec-report-textarea', function() {
        if (REC_INPUT_LOCKED) {
            return;
        }
        var $ta = $(this);
        var rowId = $ta.data('row-id');
        syncPrintRecommendation(rowId, $ta.val());
        setRecSaveStatus(rowId, 'dirty');
        scheduleRecAutosave(rowId);
    });

    $(document).on('blur', '.rec-report-textarea', function() {
        if (REC_INPUT_LOCKED) {
            return;
        }
        var rowId = $(this).data('row-id');
        clearRecAutosaveTimer(rowId);
        saveReportRecommendation(rowId);
    });

    function getRecTextarea(rowId) {
        return $('#textarea-' + rowId);
    }

    function clearRecAutosaveTimer(rowId) {
        if (recSaveState[rowId] && recSaveState[rowId].timer) {
            clearTimeout(recSaveState[rowId].timer);
            recSaveState[rowId].timer = null;
        }
    }

    function scheduleRecAutosave(rowId) {
        if (!recSaveState[rowId]) {
            recSaveState[rowId] = {};
        }
        clearRecAutosaveTimer(rowId);
        recSaveState[rowId].timer = setTimeout(function() {
            saveReportRecommendation(rowId);
        }, REC_AUTOSAVE_DELAY_MS);
    }

    function clearRecSaveFadeTimer(rowId) {
        if (recSaveState[rowId] && recSaveState[rowId].fadeTimer) {
            clearTimeout(recSaveState[rowId].fadeTimer);
            recSaveState[rowId].fadeTimer = null;
        }
    }

    function scheduleRecSaveFade(rowId) {
        if (!recSaveState[rowId]) {
            recSaveState[rowId] = {};
        }
        clearRecSaveFadeTimer(rowId);
        recSaveState[rowId].fadeTimer = setTimeout(function() {
            setRecSaveStatus(rowId, 'idle');
        }, REC_SAVED_FADE_MS);
    }

    function setRecSaveStatus(rowId, state, message) {
        var $el = $('.rec-save-status-' + rowId);
        $el.removeClass('text-muted text-info text-success text-danger');

        if (state !== 'saved') {
            clearRecSaveFadeTimer(rowId);
        }

        if (state === 'saving') {
            $el.addClass('text-info').html('<i class="fas fa-spinner fa-spin"></i> Menyimpan…');
        } else if (state === 'saved') {
            $el.addClass('text-success').html('<i class="fas fa-check"></i> Tersimpan');
            scheduleRecSaveFade(rowId);
        } else if (state === 'error') {
            $el.addClass('text-danger').html(
                '<i class="fas fa-exclamation-circle"></i> ' + (message || 'Gagal menyimpan')
            );
        } else if (state === 'dirty') {
            $el.addClass('text-muted').html('<i class="fas fa-pencil-alt"></i> Belum disimpan');
        } else if (state === 'idle') {
            $el.addClass('text-muted').html('');
        } else {
            $el.addClass('text-muted').html(message || '');
        }
    }

    function saveReportRecommendation(rowId, options) {
        options = options || {};
        if (REC_INPUT_LOCKED) {
            return $.Deferred().reject().promise();
        }
        var $ta = getRecTextarea(rowId);
        if (!$ta.length) {
            return $.Deferred().reject().promise();
        }

        var text = ($ta.val() || '').trim();
        var lastSaved = String($ta.data('last-saved') || '').trim();

        if (!options.force && text === lastSaved) {
            setRecSaveStatus(rowId, 'idle');
            return $.Deferred().resolve({ success: true, skipped: true }).promise();
        }

        if (recSaveState[rowId] && recSaveState[rowId].saving) {
            return recSaveState[rowId].pending || $.Deferred().resolve({ success: true, skipped: true }).promise();
        }

        if (!recSaveState[rowId]) {
            recSaveState[rowId] = {};
        }
        recSaveState[rowId].saving = true;
        setRecSaveStatus(rowId, 'saving');

        var engine = options.engine_used || '';
        var label = options.source_label || '';
        var score = options.score || 0;
        var wasEdited = options.was_edited;

        if (wasEdited === undefined) {
            wasEdited = engine ? 0 : 1;
        }

        if (!label) {
            label = engine ? 'AI' : 'Manual';
        }

        var $widget = $ta.closest('[data-rec-widget]');
        var auditData = {};
        if ($widget.length) {
            auditData.selected_rec_id = $widget.find('[data-rec-selected-rec-id]').val() || '';
            auditData.original_card_text = $widget.find('[data-rec-original-card-text]').val() || '';
            auditData.urgency_snapshot = $widget.find('[data-rec-urgency-snapshot]').val() || '';
            auditData.puskesmas_id = $widget.data('puskesmas-id') || '';
            auditData.performance_id = $widget.data('performance-id') || $ta.data('performance-id') || '';
        } else {
            auditData.performance_id = $ta.data('performance-id') || '';
        }

        var req = $.ajax({
            url: "{{ route('admin.main.recommendation.save') }}",
            type: "POST",
            data: $.extend({
                _token: "{{ csrf_token() }}",
                i_id: $ta.data('i-id'),
                sa_id: $ta.data('sa-id'),
                a_id: $ta.data('a-id'),
                cluster: $ta.data('cluster'),
                recomendation: text,
                final_recommendation: text,
                engine_used: engine,
                source_label: label,
                recommendation_source: label,
                similarity_score: score,
                was_edited: wasEdited,
                edited_from_ai: options.edited_from_ai || 0
            }, auditData)
        });

        recSaveState[rowId].pending = req;

        return req.done(function(res) {
            if (res && res.success) {
                $ta.data('last-saved', text);
                setRecSaveStatus(rowId, 'saved');
            } else {
                setRecSaveStatus(rowId, 'error', (res && res.message) ? res.message : 'Gagal menyimpan');
            }
        }).fail(function(xhr) {
            var msg = 'Gagal menghubungi server';
            try {
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
            } catch (e) {}
            setRecSaveStatus(rowId, 'error', msg);
        }).always(function() {
            recSaveState[rowId].saving = false;
            recSaveState[rowId].pending = null;
        });
    }

    function initRecSaveStatuses() {
        if (REC_INPUT_LOCKED) {
            return;
        }
        $('.rec-report-textarea').each(function() {
            setRecSaveStatus($(this).data('row-id'), 'idle');
        });
    }

    initRecSaveStatuses();

    function getRecWidgetEl(rowId) {
        var $ta = getRecTextarea(rowId);
        return $ta.length ? $ta.closest('[data-rec-widget]')[0] : null;
    }

    function isRecWidgetPanelOpen(rowId) {
        var widget = getRecWidgetEl(rowId);
        if (widget) {
            var panel = widget.querySelector('[data-rec-panel]');
            return panel && !panel.hidden;
        }
        return $('.rec-results-' + rowId).is(':visible');
    }

    function recLoadWidgetReport(row_id, options) {
        options = options || {};
        var onComplete = typeof options.onComplete === 'function' ? options.onComplete : function() {};
        var widget = getRecWidgetEl(row_id);

        if (!widget) {
            onComplete({ success: false, hadCards: false });
            return $.Deferred().resolve({ success: false }).promise();
        }

        var handler = function(ev) {
            widget.removeEventListener('rec-widget:loaded', handler);
            onComplete(ev.detail || {});
        };
        widget.addEventListener('rec-widget:loaded', handler);

        if (window.RecWidget && typeof window.RecWidget.load === 'function') {
            window.RecWidget.load(widget);
        } else {
            var btn = widget.querySelector('[data-rec-load]');
            if (btn) {
                btn.click();
            } else {
                onComplete({ success: false, hadCards: false });
            }
        }

        return $.Deferred().resolve({ success: true }).promise();
    }

    function collectOpenSuggestionRows(filterState) {
        filterState = filterState || getReportFilterState();
        var rowIds = [];

        $('tr.rec-row').each(function() {
            var $tr = $(this);
            if (!isRecRowVisibleForFilter($tr, filterState)) {
                return;
            }

            var $widget = $tr.find('[data-rec-widget]').first();
            var rowId = $widget.data('row-id') || $tr.find('.rec-report-textarea').data('row-id');
            if (!rowId) {
                return;
            }

            if (isRecWidgetPanelOpen(rowId)) {
                rowIds.push(rowId);
            }
        });

        return rowIds;
    }

    $('#rec-bulk-load-btn').on('click', function() {
        recBulkLoadReport();
    });

    $('#rec-bulk-dismiss-btn').on('click', function() {
        recBulkDismissAll();
    });

    $('#rec-bulk-cancel-btn').on('click', function() {
        recBulkCancel();
    });

    function getReportFilterState() {
        var form = document.getElementById('report-form');
        if (!form || typeof window.Alpine === 'undefined') {
            return { cluster: '', search: '' };
        }

        try {
            var data = Alpine.$data(form);
            return {
                cluster: data.cluster != null && data.cluster !== '' ? String(data.cluster) : '',
                search: data.search != null ? String(data.search).trim() : ''
            };
        } catch (e) {
            return { cluster: '', search: '' };
        }
    }

    function getReportClusterLabel(clusterId) {
        if (!clusterId) {
            return '';
        }
        if (String(clusterId) === '5') {
            return 'Lintas Klaster';
        }
        return 'Klaster ' + clusterId;
    }

    function isRecRowVisibleForFilter($tr, filterState) {
        filterState = filterState || getReportFilterState();

        var rowCluster = String($tr.attr('data-cluster-id') || '');
        if (filterState.cluster !== '' && rowCluster !== filterState.cluster) {
            return false;
        }

        if (filterState.search !== '') {
            var search = filterState.search.toLowerCase();
            if ($tr.text().toLowerCase().indexOf(search) === -1) {
                return false;
            }
        }

        return $tr[0] && $tr[0].offsetParent !== null;
    }

    function setReportFiltersDisabled(disabled) {
        var $form = $('#report-form');
        $form.find('.report-cluster-filter').prop('disabled', disabled);
        $form.find('.report-search-wrap input').prop('disabled', disabled);
    }

    function collectBulkLoadJobs(filterState) {
        filterState = filterState || getReportFilterState();
        var jobs = [];

        $('tr.rec-row').each(function() {
            var $tr = $(this);
            if (!isRecRowVisibleForFilter($tr, filterState)) {
                return;
            }

            var $widget = $tr.find('[data-rec-widget]').first();
            if (!$widget.length) {
                return;
            }

            var rowId = $widget.data('row-id');
            var $textarea = $('#textarea-' + rowId);

            if (!$textarea.length || $.trim($textarea.val()) !== '') {
                return;
            }

            if (isRecWidgetPanelOpen(rowId)) {
                return;
            }

            var widgetEl = $widget[0];
            var loadingEl = widgetEl.querySelector('[data-rec-loading]');
            if (loadingEl && !loadingEl.hidden) {
                return;
            }

            var jobCluster = String($textarea.data('cluster') || $widget.data('cluster') || '');
            if (filterState.cluster !== '' && jobCluster !== filterState.cluster) {
                return;
            }

            jobs.push({ row_id: rowId });
        });

        return jobs;
    }

    function recBulkDismissAll() {
        if (recBulkState.running) {
            alert('Tunggu proses muat saran selesai, atau batalkan terlebih dahulu.');
            return;
        }

        var filterState = getReportFilterState();
        var rowIds = collectOpenSuggestionRows(filterState);
        if (rowIds.length === 0) {
            var emptyMsg = filterState.cluster
                ? 'Tidak ada panel saran yang terbuka di ' + getReportClusterLabel(filterState.cluster) + '.'
                : 'Tidak ada panel saran yang terbuka.';
            alert(emptyMsg);
            return;
        }

        var scopeLabel = filterState.cluster
            ? (' di ' + getReportClusterLabel(filterState.cluster))
            : '';
        var confirmed = window.confirm(
            'Tutup semua saran yang terbuka' + scopeLabel + ' (' + rowIds.length + ' indikator)?\n\n'
            + 'Rekomendasi tidak diisi — Anda bisa isi manual per indikator.'
        );

        if (!confirmed) {
            return;
        }

        for (var i = 0; i < rowIds.length; i++) {
            dismissSuggestionReport(rowIds[i]);
        }
    }

    function recBulkLoadReport() {
        if (REC_INPUT_LOCKED) {
            return;
        }
        if (recBulkState.running) {
            return;
        }

        var filterState = getReportFilterState();
        var jobs = collectBulkLoadJobs(filterState);
        if (jobs.length === 0) {
            var noJobMsg = filterState.cluster
                ? ('Tidak ada indikator kosong yang perlu dimuat di ' + getReportClusterLabel(filterState.cluster) + '.')
                : 'Tidak ada indikator kosong yang perlu dimuat.';
            alert(noJobMsg);
            return;
        }

        var estMin = Math.max(1, Math.ceil(jobs.length * 3 / REC_BULK_CONCURRENCY / 60));
        var confirmMsg;

        if (filterState.cluster) {
            confirmMsg =
                'Muat saran AI untuk ' + jobs.length + ' indikator di '
                + getReportClusterLabel(filterState.cluster) + ' yang belum diisi?\n\n'
                + 'Mohon tunggu sekitar ' + estMin + ' menit & saran akan muncul per indikator.';
        } else {
            confirmMsg =
                'Anda akan memuat saran untuk ' + jobs.length + ' indikator (semua klaster).\n'
                + 'Proses ini memakan waktu sekitar ' + estMin + ' menit.\n\n'
                + 'Untuk memuat per klaster, pilih klaster di dropdown terlebih dahulu.\n\n'
                + 'Lanjutkan memuat semua?';
        }

        var confirmed = window.confirm(confirmMsg);

        if (!confirmed) {
            return;
        }

        recBulkState = {
            running: true,
            cancelled: false,
            queue: jobs,
            active: 0,
            done: 0,
            total: jobs.length,
            ok: 0,
            fail: 0,
            clusterFilter: filterState.cluster
        };

        $('#rec-bulk-status').show();
        $('#rec-bulk-load-btn').prop('disabled', true);
        $('#rec-bulk-dismiss-btn').prop('disabled', true);
        $('#rec-bulk-cancel-btn').prop('disabled', false);
        setReportFiltersDisabled(true);
        updateBulkProgressUi();
        pumpBulkQueue();
    }

    function pumpBulkQueue() {
        if (recBulkState.cancelled) {
            if (recBulkState.active === 0) {
                finishBulkLoad(true);
            }
            return;
        }

        while (
            !recBulkState.cancelled
            && recBulkState.active < REC_BULK_CONCURRENCY
            && recBulkState.queue.length > 0
        ) {
            var job = recBulkState.queue.shift();
            recBulkState.active++;

            recLoadWidgetReport(job.row_id, {
                    onComplete: function(detail) {
                        var hadCards = detail && detail.hadCards === true;

                        recBulkState.active--;
                        recBulkState.done++;

                        if (hadCards) {
                            recBulkState.ok++;
                        } else {
                            recBulkState.fail++;
                        }

                        updateBulkProgressUi();

                        if (recBulkState.cancelled) {
                            if (recBulkState.active === 0) {
                                finishBulkLoad(true);
                            }
                            return;
                        }

                        if (recBulkState.done >= recBulkState.total) {
                            finishBulkLoad(false);
                        } else {
                            pumpBulkQueue();
                        }
                    }
                }
            );
        }
    }

    function getBulkProgressPrefix() {
        return recBulkState.clusterFilter
            ? ('Memuat saran ' + getReportClusterLabel(recBulkState.clusterFilter) + '… ')
            : 'Memuat saran… ';
    }

    function updateBulkProgressUi() {
        var pct = recBulkState.total > 0
            ? Math.round((recBulkState.done / recBulkState.total) * 100)
            : 0;

        $('#rec-bulk-status-text').text(
            getBulkProgressPrefix() + recBulkState.done + '/' + recBulkState.total
        );
        $('#rec-bulk-progress-bar').css('width', pct + '%');
    }

    function finishBulkLoad(cancelled) {
        recBulkState.running = false;
        recBulkState.queue = [];
        $('#rec-bulk-load-btn').prop('disabled', false);
        $('#rec-bulk-dismiss-btn').prop('disabled', false);
        $('#rec-bulk-cancel-btn').prop('disabled', false);
        setReportFiltersDisabled(false);
        $('.rec-bulk-spinner').toggle(!cancelled);

        var scopeSuffix = recBulkState.clusterFilter
            ? (' (' + getReportClusterLabel(recBulkState.clusterFilter) + ')')
            : '';

        if (cancelled) {
            $('#rec-bulk-status-text').text(
                'Dibatalkan' + scopeSuffix + ' — ' + recBulkState.done + '/' + recBulkState.total + ' selesai.'
            );
        } else {
            $('#rec-bulk-status-text').text(
                'Selesai' + scopeSuffix + ' — ' + recBulkState.ok + ' saran dimuat.'
            );
        }

        setTimeout(function() {
            if (!recBulkState.running) {
                $('#rec-bulk-status').fadeOut();
            }
        }, cancelled ? 8000 : 12000);
    }

    function recBulkCancel() {
        if (!recBulkState.running) {
            return;
        }
        recBulkState.cancelled = true;
        recBulkState.queue = [];
        $('#rec-bulk-cancel-btn').prop('disabled', true);
        updateBulkProgressUi();
        if (recBulkState.active === 0) {
            finishBulkLoad(true);
        }
    }

    /**
     * Tutup panel saran tanpa mengisi textarea (verifikator isi manual / tidak pakai saran).
     */
    function dismissSuggestionReport(row_id) {
        var widget = getRecWidgetEl(row_id);
        if (widget && window.RecWidget) {
            window.RecWidget.resetPanel(widget);
            var loadBtn = widget.querySelector('[data-rec-load]');
            if (loadBtn) {
                loadBtn.hidden = false;
            }
        }
        delete loadedRecommendations[row_id];
    }

    function syncPrintRecommendation(row_id, text) {
        var safeHtml = $('<div/>').text(text || '').html().replace(/\n/g, '<br>');
        $('#print-'+row_id).html(safeHtml);
    }

    (function initReportBackToTop() {
        var btn = document.getElementById('clusterBackToTop');
        if (!btn) {
            return;
        }

        var threshold = 300;

        function toggleBackToTop() {
            if ((window.pageYOffset || window.scrollY || 0) > threshold) {
                btn.classList.add('visible');
            } else {
                btn.classList.remove('visible');
            }
        }

        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        window.addEventListener('scroll', toggleBackToTop, { passive: true });
        toggleBackToTop();
    })();

    document.addEventListener('rec-widget:applied', function(ev) {
        if (REC_INPUT_LOCKED || !ev.detail) {
            return;
        }
        var widget = ev.target;
        if (!widget || !widget.getAttribute('data-row-id')) {
            return;
        }
        var rowId = widget.getAttribute('data-row-id');
        syncPrintRecommendation(rowId, ev.detail.text || '');
        clearRecAutosaveTimer(rowId);
        saveReportRecommendation(rowId, {
            force: true,
            engine_used: 'path_c',
            source_label: 'AI',
            score: 0,
            was_edited: 0,
            edited_from_ai: 0
        });
    });
</script>
@endpush
