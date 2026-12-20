@extends('admin.layouts.app')

@section('title')

    {{$title}}

@endsection

@section('style')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/10.3.3/highcharts.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/10.3.3/highcharts-more.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/10.3.3/modules/exporting.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/10.3.3/modules/export-data.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/10.3.3/modules/accessibility.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <style>
        .select2-selection__rendered {

            line-height: 40px !important;

        }



        .select2-container .select2-selection--single {

            height: 45px !important;

        }



        .select2-selection__arrow {

            height: 37px !important;

        }



        @keyframes fadeSlideDown {

            from {

                opacity: 0;

                transform: translateY(-8px);

            }

            to {

                opacity: 1;

                transform: translateY(0);

            }

        }



        .summarize-panel-visible {

            animation: fadeSlideDown 0.2s ease forwards;

        }



        #btnSummarizeKlaster1:hover {

            transform: translateY(-1px);

            box-shadow: 0 4px 14px rgba(102, 126, 234, 0.55) !important;

        }



        #btnSummarizeKlaster1.active {

            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%) !important;

        }
    </style>

@endsection

@section('content')

    @include('admin.layouts.headers.without-card')

    <div class="container-fluid mt--9">

        <div class="row align-items-center">

            <div class="col-12 col-lg-6 mb-2 mb-lg-0">

                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">

                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">

                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>

                        </li>

                        <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>

                    </ol>

                </nav>

            </div>

            <div class="col-12 col-lg-6">
                <div class="d-flex flex-column flex-sm-row justify-content-lg-end align-items-stretch align-items-sm-center" style="gap: 8px;">
                    <a href="{{ route('admin.dashboard.puskesmas.export', ['year_filter' => $year, 'type_filter' => $type, 'puskesmas' => $admin->id]) }}"
                        class="btn btn-sm btn-success m-0">
                        <i class="fas fa-file-excel mr-1"></i> Export Dashboard Excel
                    </a>
                    <a href="{{ route('admin.dashboard.consolidated.export', ['year_filter' => $year, 'type_filter' => $type, 'scope' => 'puskesmas', 'puskesmas' => $admin->id]) }}"
                        class="btn btn-sm btn-danger m-0">
                        <i class="fas fa-file-pdf mr-1"></i> Download Laporan PDF
                    </a>
                </div>
            </div>

        </div>

        <div class="row mt-3">

            <div class="col-xl-12 mb-3 mb-xl-0">

                <div class="card shadow">

                    <div class="card-header border-0">

                        <div class="row d-flex align-items-center">

                            <div class="col-12 col-lg-5 mb-3 mb-lg-0">

                                @if($assessment)

                                    <h3 class="mb-0">{{$title}} {{$admin->name}}</h3><small class="mb-0">

                                        {{ in_array($assessment->type, [5, 6]) ? 'Laporan Tahunan' : 'Laporan Triwulan ' . $assessment->type }} -

                                        Tahun {{$assessment->year}}<br>

                                        ID {{$assessment->id}}

                                    </small>

                                @else

                                    Laporan Tidak Ditemukan

                                @endif

                            </div>

                            <div class="col-12 col-lg-7">

                                <!-- <a href="" class="btn btn-sm btn-primary">See all</a> -->

                                <form action="" method="get">

                                    <div class="row">

                                        @role('Puskesmas')

                                        <div class="col-12 col-md-8 mb-3">

                                            <select name="type_filter" class="form-control" id="">

                                                <option value="1" @if($type == 1) selected @endif>Laporan Triwulan 1

                                                </option>

                                                <option value="2" @if($type == 2) selected @endif>Laporan Triwulan 2

                                                </option>

                                                <option value="3" @if($type == 3) selected @endif>Laporan Triwulan 3

                                                </option>

                                                <option value="4" @if($type == 4) selected @endif>Laporan Triwulan 4

                                                </option>

                                                <option value="5" @if($type == 5) selected @endif>Laporan Tahunan</option>

                                            </select>

                                        </div>

                                        @endrole



                                        @hasanyrole('SuperAdmin|Kabupaten')

                                        <div class="col-12 mb-3">

                                            <select name="type_filter" class="form-control" id="">

                                                <option value="1" @if($type == 1) selected @endif>Laporan Triwulan 1

                                                </option>

                                                <option value="2" @if($type == 2) selected @endif>Laporan Triwulan 2

                                                </option>

                                                <option value="3" @if($type == 3) selected @endif>Laporan Triwulan 3

                                                </option>

                                                <option value="4" @if($type == 4) selected @endif>Laporan Triwulan 4

                                                </option>

                                                <option value="5" @if($type == 5) selected @endif>Laporan Tahunan</option>

                                            </select>

                                        </div>

                                        <div class="col-12 col-md-8 mb-2 mb-md-0">

                                            <select name="puskesmas" class="form-control select2" id="puskesmas"
                                                style="height: 60px!important;">

                                                @foreach($listAdmin as $item)

                                                    <option value="{{$item->id}}" @if($admin->id == $item->id) selected @endif>

                                                        {{$item->name}}

                                                    </option>

                                                @endforeach

                                            </select>

                                        </div>

                                        @endhasanyrole

                                        <div class="col-12 col-md-4 mt-2 mt-md-0">

                                            <button type="submit" class="btn btn-warning btn-block">

                                                Search

                                            </button>

                                        </div>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            @if($assessment)

                <div class="col-12 mt-3 mb-5 mb-xl-0">

                    <div class="card shadow border-0" style="overflow: hidden; border-radius: 18px;">

                        <div class="row no-gutters">



                            {{-- ===== KOLOM KIRI: SCORECARD COMPACT ===== --}}

                            <div class="col-md-4"
                                style="background: linear-gradient(160deg, #257C47 0%, #298d51 35%, #ffffff 100%); padding: 28px 24px; display: flex; flex-direction: column; justify-content: center;">

                                <div class="mb-3">

                                    <span
                                        style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.8);">Status
                                        Validasi Indikator</span>

                                    <h4
                                        style="color: #fff; font-weight: 700; font-size: 14px; margin: 4px 0 0 0; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $admin->name }}
                                    </h4>

                                    <span style="font-size: 11px; color: rgba(255,255,255,0.75);">

                                        {{ in_array($assessment->type, [5, 6]) ? 'Laporan Tahunan' : 'Triwulan ' . $assessment->type }} –
                                        {{ $assessment->year }}

                                    </span>

                                </div>



                                {{-- 4 Stat Boxes --}}

                                <div class="row no-gutters mx-n1">

                                    <div class="col-6 px-1 mb-2">

                                        <div
                                            style="background: #ffffff; border-radius: 12px; padding: 12px 6px; text-align: center; border: 1.5px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">

                                            <div style="font-size: 22px; font-weight: 800; color: #2d3748; line-height: 1;">
                                                {{ $scorecard['total'] }}
                                            </div>

                                            <div
                                                style="font-size: 8px; color: #718096; font-weight: 600; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                Total</div>

                                        </div>

                                    </div>

                                    <div class="col-6 px-1 mb-2">

                                        <div
                                            style="background: #e6fffa; border-radius: 12px; padding: 12px 6px; text-align: center; border: 1.5px solid #b2f5ea; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">

                                            <div style="font-size: 22px; font-weight: 800; color: #00b5ad; line-height: 1;">
                                                {{ $scorecard['validated'] }}
                                            </div>

                                            <div
                                                style="font-size: 8px; color: #319795; font-weight: 600; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                Tervalidasi</div>

                                        </div>

                                    </div>

                                    <div class="col-6 px-1 mb-2">

                                        <div
                                            style="background: #fffbeb; border-radius: 12px; padding: 12px 6px; text-align: center; border: 1.5px solid #fbd38d; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">

                                            <div style="font-size: 22px; font-weight: 800; color: #d69e2e; line-height: 1;">
                                                {{ $scorecard['revised'] ?? 0 }}
                                            </div>

                                            <div
                                                style="font-size: 8px; color: #b7791f; font-weight: 600; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                Direvisi</div>

                                        </div>

                                    </div>

                                    <div class="col-6 px-1 mb-2">

                                        <div
                                            style="background: #fff5f5; border-radius: 12px; padding: 12px 6px; text-align: center; border: 1.5px solid #fed7d7; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">

                                            <div style="font-size: 22px; font-weight: 800; color: #e53e3e; line-height: 1;">
                                                {{ $scorecard['unvalidated'] }}
                                            </div>

                                            <div
                                                style="font-size: 8px; color: #e53e3e; font-weight: 600; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                Belum</div>

                                        </div>

                                    </div>

                                </div>



                                {{-- Progress bar --}}

                                @php

                                    $percentVal = $scorecard['total'] > 0 ? round(($scorecard['validated'] / $scorecard['total']) * 100, 1) : 0;

                                @endphp

                                <div class="mt-2">

                                    <div class="d-flex justify-content-between align-items-center mb-1">

                                        <span style="font-size: 11px; font-weight: 600; color: #2d3748;">Progres Validasi</span>

                                        <span
                                            style="font-size: 11px; font-weight: 700; color: #278d50;">{{ $percentVal }}%</span>

                                    </div>

                                    <div class="progress"
                                        style="height: 6px; background-color: #e2e8f0; border-radius: 3px; margin: 0; box-shadow: none;">

                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: {{ $percentVal }}%; border-radius: 3px; background-color: #278d50 !important;"
                                            aria-valuenow="{{ $percentVal }}" aria-valuemin="0" aria-valuemax="100"></div>

                                    </div>

                                </div>

                            </div>



                            {{-- ===== KOLOM KANAN: GRAFIK TREN ===== --}}

                            <div class="col-md-8 p-4 d-flex flex-column justify-content-center" style="background: #ffffff;">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div>

                                        <h4 class="mb-0" style="font-weight: 700; color: #2d3748; font-size: 15px;">Tren
                                            Analisis Validasi</h4>

                                        <p class="text-muted mb-0" style="font-size: 11px;">Persentase indikator tervalidasi per
                                            triwulan</p>

                                    </div>

                                    <span class="badge badge-success"
                                        style="font-size: 10px; padding: 4px 8px; border-radius: 12px; background-color: rgba(37,124,71,0.1); color: #278d50; font-weight: 600;">

                                        Tahun {{ $assessment->year }}

                                    </span>

                                </div>

                                <div id="trendTriwulanChart" style="height: 160px; width: 100%;"></div>

                            </div>



                        </div>

                    </div>

                </div>

                {{-- ===== NILAI AKHIR PUSKESMAS ===== --}}
                @if(isset($nilaiAkhirPuskesmas))
                <div class="col-12 mt-4 mb-2">
                    <div class="card shadow border-0" style="border-radius: 16px; overflow: hidden;">
                        <div class="card-header border-0 pb-3" style="background: linear-gradient(135deg, #1a4a6e 0%, #257C47 100%);">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape bg-white rounded-circle shadow mr-3" style="width:42px;height:42px;min-width:42px;display:flex;align-items:center;justify-content:center;">
                                    <i class="fas fa-star text-warning" style="font-size:18px;"></i>
                                </div>
                                <div>
                                    <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,.75);">Rekapitulasi Akhir</span>
                                    <h3 class="mb-0 text-white" style="font-weight:700;">Nilai Akhir Puskesmas</h3>
                                </div>
                                @php
                                    $nakP = $nilaiAkhirPuskesmas;
                                    $nakPKelompok = $nakP['kelompok'] ?? 0;
                                    $nakPText = $nakP['kelompok_text'] ?? 'Belum Selesai';
                                    $nakPBadge = $nakPKelompok == 1 ? 'badge-success' : ($nakPKelompok == 2 ? 'badge-warning' : ($nakPKelompok == 3 ? 'badge-danger' : 'badge-secondary'));
                                @endphp
                                <div class="ml-auto text-right">
                                    <span class="badge {{ $nakPBadge }}" style="font-size:13px;padding:8px 16px;border-radius:8px;">
                                        <i class="fas fa-layer-group mr-1"></i> {{ $nakPText }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body pb-3">
                            <div class="row">

                                {{-- Nilai Akhir Manajemen --}}
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#64748b;">Klaster 1 — Manajemen</span>
                                                <h6 class="mb-0 font-weight-bold text-dark">Nilai Akhir Manajemen</h6>
                                            </div>
                                            @php
                                                $mScore = $nakP['management_score'] ?? 0;
                                                $mBadge = $mScore == 3 ? 'badge-success' : ($mScore == 2 ? 'badge-warning' : ($mScore == 1 ? 'badge-danger' : 'badge-secondary'));
                                            @endphp
                                            <span class="badge {{ $mBadge }}" style="font-size:11px;padding:5px 10px;">{{ $nakP['management_status'] ?? '-' }}</span>
                                        </div>
                                        <div class="d-flex align-items-end">
                                            <h2 class="mb-0 font-weight-bold text-default" style="font-size:2.2rem;line-height:1;">
                                                {{ number_format($nakP['management_validated'] ?? 0, 2) }}
                                            </h2>
                                            <span class="ml-1 text-muted" style="font-size:12px;margin-bottom:4px;">/ 10</span>
                                        </div>
                                        @php $mPct = min(100, (($nakP['management_validated'] ?? 0) / 10) * 100); @endphp
                                        <div class="progress mt-2" style="height:8px;border-radius:4px;">
                                            <div class="progress-bar {{ $mScore == 3 ? 'bg-success' : ($mScore == 2 ? 'bg-warning' : 'bg-danger') }}"
                                                 style="width:{{ $mPct }}%;border-radius:4px;"></div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-1">
                                            <small class="text-muted">Nilai Tervalidasi</small>
                                            <small class="text-muted">SA: <strong>{{ number_format($nakP['management_sa'] ?? 0, 2) }}</strong></small>
                                        </div>
                                    </div>
                                </div>

                                {{-- Nilai Akhir Cakupan Kegiatan --}}
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#64748b;">Klaster 2 s/d Lintas Klaster</span>
                                                <h6 class="mb-0 font-weight-bold text-dark">Nilai Akhir Cakupan Kegiatan</h6>
                                            </div>
                                            @php
                                                $pScore = $nakP['performance_score'] ?? 0;
                                                $pBadge = $pScore == 3 ? 'badge-success' : ($pScore == 2 ? 'badge-warning' : ($pScore == 1 ? 'badge-danger' : 'badge-secondary'));
                                            @endphp
                                            <span class="badge {{ $pBadge }}" style="font-size:11px;padding:5px 10px;">{{ $nakP['performance_status'] ?? '-' }}</span>
                                        </div>
                                        <div class="d-flex align-items-end">
                                            <h2 class="mb-0 font-weight-bold text-primary" style="font-size:2.2rem;line-height:1;">
                                                {{ number_format($nakP['performance_validated'] ?? 0, 2) }}
                                            </h2>
                                            <span class="ml-1 text-muted" style="font-size:12px;margin-bottom:4px;">%</span>
                                        </div>
                                        @php $pPct = min(100, $nakP['performance_validated'] ?? 0); @endphp
                                        <div class="progress mt-2" style="height:8px;border-radius:4px;">
                                            <div class="progress-bar {{ $pScore == 3 ? 'bg-success' : ($pScore == 2 ? 'bg-warning' : 'bg-danger') }}"
                                                 style="width:{{ $pPct }}%;border-radius:4px;"></div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-1">
                                            <small class="text-muted">Nilai Tervalidasi (rata-rata per kategori)</small>
                                            <small class="text-muted">SA: <strong>{{ number_format($nakP['performance_sa'] ?? 0, 2) }}%</strong></small>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- KLASTER 1 --}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="row">

                        {{-- Kiri: Card Chart --}}

                        <div class="col-md-7 mb-3">

                            <div class="card card-profile shadow h-100">

                                <div class="card-header bg-white border-0">

                                    <div class="row align-items-center">

                                        <div class="col">

                                            <h3 class="mb-0">Klaster 1</h3>

                                            <small class="mb-0">Self Assessment & Tervalidasi</small>

                                        </div>

                                        <div class="col-auto d-flex" style="gap: 6px;">

                                            <a href="javascript:void(0)"
                                                onclick="_actions.exportExcel('#ManagementKategori', 'Klaster1_Per_Kategori')"
                                                class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"
                                                title="Export Excel">

                                                <i class="fas fa-file-excel"></i>

                                            </a>

                                            <a href="javascript:void(0)" onclick="_actions.print('#ManagementKategori')"
                                                class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;"
                                                title="Export PDF">

                                                <i class="fas fa-file-pdf"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                                <div class="px-3">

                                    <figure class="highcharts-figure">

                                        <div id="klaster1"></div>

                                    </figure>

                                </div>

                                <div class="px-4 pb-3">

                                    <p class="mb-0 text-muted" style="font-size: 13px; font-style: italic;">

                                        <i class="fas fa-info-circle mr-1 text-primary"></i>

                                        {{ $spiderManagement['insight_chart'] ?? '-' }}

                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- Kanan: Smart Summary --}}

                        <div class="col-md-5 mb-3">

                            @php

                                $table1 = $spiderManagement['table'] ?? [];

                                $avg1 = count($table1) ? round(array_sum(array_column($table1, 'validated')) / count($table1), 2) : 0;

                                $maxItem1 = null;

                                $minItem1 = null;

                                foreach ($table1 as $r1) {

                                    if (!$maxItem1 || $r1['validated'] > $maxItem1['validated'])
                                        $maxItem1 = $r1;

                                    if (!$minItem1 || $r1['validated'] < $minItem1['validated'])
                                        $minItem1 = $r1;

                                }

                            @endphp

                            <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                                {{-- Header Hijau --}}

                                <div
                                    style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                    <div class="d-flex align-items-center">

                                        <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                        <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                    </div>

                                    <span
                                        style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Klaster
                                        1</span>

                                </div>



                                <div class="card-body p-3">

                                    {{-- Rata-rata --}}

                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2"
                                        style="border-bottom: 1px solid #f0f0f0;">

                                        <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                        <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg1 }}</span>

                                    </div>



                                    {{-- Terbaik --}}

                                    <div
                                        style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Terbaik</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #166534;">{{ $maxItem1['name'] ?? '-' }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem1['validated'] ?? 0, 1) }}</span>

                                        </div>

                                    </div>



                                    {{-- Perhatian --}}

                                    <div
                                        style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Perhatian</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $minItem1['name'] ?? '-' }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem1['validated'] ?? 0, 1) }}</span>

                                        </div>

                                    </div>



                                    {{-- Ringkasan --}}

                                    <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Ringkasan</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $spiderManagement['summary_text'] ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Insight --}}

                                    <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Insight</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $spiderManagement['insight_text'] ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Tabel Kategori --}}

                                    <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                        <table id="ManagementKategori"
                                            style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                            <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                                <tr style="border-bottom: 2px solid #e5e7eb;">

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        #</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        Kategori</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        SA</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        Val</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach($table1 as $idx1 => $row1)

                                                    @php

                                                        $gap1 = $row1['sa'] - $row1['validated'];

                                                        if ($row1['validated'] <= 8.0) {

                                                            $dotColor1 = '#ef4444'; // Merah: kurang (≤80%)

                                                        } elseif ($gap1 > 1.0) {

                                                            $dotColor1 = '#f59e0b'; // Kuning: ada gap SA vs Val

                                                        } else {

                                                            $dotColor1 = '#22c55e'; // Hijau: cukup/baik & selaras

                                                        }

                                                        $valColor1 = $row1['validated'] < $avg1 ? '#ef4444' : '#374151';

                                                        $formattedName1 = str_replace(

                                                            ['dan informasi', 'dan Dashboard Pws', 'dan dashboard pws', 'Dan Informasi'],

                                                            ['dan Informasi', 'dan Dashboard PWS', 'dan Dashboard PWS', 'dan Informasi'],

                                                            str_replace(' Dan ', ' dan ', ucwords(strtolower($row1['name'])))

                                                        );

                                                    @endphp

                                                    <tr style="border-bottom: 1px solid #f3f4f6;">

                                                        <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $idx1 + 1 }}
                                                        </td>

                                                        <td style="padding: 6px 4px;">

                                                            <span
                                                                style="width: 7px; height: 7px; background: {{ $dotColor1 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                            <span
                                                                style="color: #374151; font-weight: 500;">{{ $formattedName1 }}</span>

                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">
                                                            {{ round($row1['sa'], 1) }}
                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; font-weight: 700; color: {{ $valColor1 }}; white-space: nowrap;">
                                                            {{ round($row1['validated'], 1) }}
                                                        </td>

                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- KLASTER 2 --}}

                {{-- KLASTER 2 --}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="row">

                        {{-- Kiri: Card Chart --}}

                        <div class="col-md-7 mb-3">

                            <div class="card card-profile shadow h-100">

                                <div class="card-header bg-white border-0">

                                    <div class="row align-items-center">

                                        <div class="col">

                                            <h3 class="mb-0">Klaster 2</h3>

                                            <small class="mb-0">Per Kategori Indikator</small>

                                        </div>

                                        <div class="col-auto d-flex" style="gap: 6px;">

                                            <a href="javascript:void(0)"
                                                onclick="_actions.exportExcel('#cluster2', 'Klaster2_Per_Kategori')"
                                                class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"
                                                title="Export Excel">

                                                <i class="fas fa-file-excel"></i>

                                            </a>

                                            <a href="javascript:void(0)" onclick="_actions.print('#cluster2')"
                                                class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;"
                                                title="Export PDF">

                                                <i class="fas fa-file-pdf"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                                <div class="px-3">

                                    <figure class="highcharts-figure">

                                        <div id="klaster2"></div>

                                    </figure>

                                </div>

                                <div class="px-4 pb-3">

                                    <p class="mb-0 text-muted" style="font-size: 13px; font-style: italic;">

                                        <i class="fas fa-info-circle mr-1 text-primary"></i>

                                        {{ $spiderPerformanceCluster2['summary_chart'] ?? '-' }}

                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- Kanan: Smart Summary --}}

                        <div class="col-md-5 mb-3">

                            @php

                                $table2 = $spiderPerformanceCluster2['table'] ?? [];

                                $avg2 = count($table2) ? round(array_sum(array_column($table2, 'validated')) / count($table2), 2) : 0;

                                $maxItem2 = null;

                                $minItem2 = null;

                                foreach ($table2 as $r2) {

                                    if (!$maxItem2 || $r2['validated'] > $maxItem2['validated'])
                                        $maxItem2 = $r2;

                                    if (!$minItem2 || $r2['validated'] < $minItem2['validated'])
                                        $minItem2 = $r2;

                                }

                            @endphp

                            <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                                <div
                                    style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                    <div class="d-flex align-items-center">

                                        <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                        <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                    </div>

                                    <span
                                        style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Klaster
                                        2</span>

                                </div>



                                <div class="card-body p-3">

                                    {{-- Rata-rata --}}

                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2"
                                        style="border-bottom: 1px solid #f0f0f0;">

                                        <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                        <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg2 }}%</span>

                                    </div>



                                    {{-- Terbaik --}}

                                    <div
                                        style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Terbaik</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            @php

                                                $formattedMaxName2 = str_replace(

                                                    ['dan ', ' Dan '],

                                                    ['dan ', ' dan '],

                                                    ucwords(strtolower($maxItem2['name'] ?? '-'))

                                                );

                                            @endphp

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #166534;">{{ $formattedMaxName2 }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem2['validated'] ?? 0, 1) }}%</span>

                                        </div>

                                    </div>



                                    {{-- Perhatian --}}

                                    <div
                                        style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Perhatian</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            @php

                                                $formattedMinName2 = str_replace(

                                                    ['dan ', ' Dan '],

                                                    ['dan ', ' dan '],

                                                    ucwords(strtolower($minItem2['name'] ?? '-'))

                                                );

                                            @endphp

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $formattedMinName2 }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem2['validated'] ?? 0, 1) }}%</span>

                                        </div>

                                    </div>



                                    {{-- Ringkasan --}}

                                    <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Ringkasan</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $summary_cluster2 ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Insight --}}

                                    <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Insight</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $insight_cluster2 ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Tabel Kategori --}}

                                    <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                        <table id="cluster2" style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                            <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                                <tr style="border-bottom: 2px solid #e5e7eb;">

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        #</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        Kategori</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        SA</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        Val</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach($table2 as $key => $item)

                                                    @php

                                                        $gap2 = $item['sa'] - $item['validated'];

                                                        if ($item['validated'] <= 80.0) {

                                                            $dotColor2 = '#ef4444'; // Merah: kurang (≤80%)

                                                        } elseif ($gap2 > 10.0) {

                                                            $dotColor2 = '#f59e0b'; // Kuning: ada gap SA vs Val (>10%)

                                                        } else {

                                                            $dotColor2 = '#22c55e'; // Hijau: cukup/baik & selaras

                                                        }

                                                        $formattedName2 = str_replace(

                                                            ['dan ', ' Dan '],

                                                            ['dan ', ' dan '],

                                                            ucwords(strtolower($item['name']))

                                                        );

                                                    @endphp

                                                    <tr style="border-bottom: 1px solid #f3f4f6;">

                                                        <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $key + 1 }}
                                                        </td>

                                                        <td style="padding: 6px 4px;">

                                                            <span
                                                                style="width: 7px; height: 7px; background: {{ $dotColor2 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                            <span
                                                                style="color: #374151; font-weight: 500;">{{ $formattedName2 }}</span>

                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">
                                                            {{ round($item['sa'], 1) }}%
                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; font-weight: 700; color: #374151; white-space: nowrap;">
                                                            {{ round($item['validated'], 1) }}%
                                                        </td>

                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- KLASTER 3 --}}

                {{-- KLASTER 3 --}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="row">

                        {{-- Kiri: Card Chart --}}

                        <div class="col-md-7 mb-3">

                            <div class="card card-profile shadow h-100">

                                <div class="card-header bg-white border-0">

                                    <div class="row align-items-center">

                                        <div class="col">

                                            <h3 class="mb-0">Klaster 3</h3>

                                            <small class="mb-0">Per Kategori Indikator</small>

                                        </div>

                                        <div class="col-auto d-flex" style="gap: 6px;">

                                            <a href="javascript:void(0)"
                                                onclick="_actions.exportExcel('#cluster3', 'Klaster3_Per_Kategori')"
                                                class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"
                                                title="Export Excel">

                                                <i class="fas fa-file-excel"></i>

                                            </a>

                                            <a href="javascript:void(0)" onclick="_actions.print('#cluster3')"
                                                class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;"
                                                title="Export PDF">

                                                <i class="fas fa-file-pdf"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                                <div class="px-3">

                                    <figure class="highcharts-figure">

                                        <div id="klaster3"></div>

                                    </figure>

                                </div>

                                <div class="px-4 pb-3">

                                    <p class="mb-0 text-muted" style="font-size: 13px; font-style: italic;">

                                        <i class="fas fa-info-circle mr-1 text-primary"></i>

                                        {{ $spiderPerformanceCluster3['summary_chart'] ?? '-' }}

                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- Kanan: Smart Summary --}}

                        <div class="col-md-5 mb-3">

                            @php

                                $table3 = $spiderPerformanceCluster3['table'] ?? [];

                                $avg3 = count($table3) ? round(array_sum(array_column($table3, 'validated')) / count($table3), 2) : 0;

                                $maxItem3 = null;

                                $minItem3 = null;

                                foreach ($table3 as $r3) {

                                    if (!$maxItem3 || $r3['validated'] > $maxItem3['validated'])
                                        $maxItem3 = $r3;

                                    if (!$minItem3 || $r3['validated'] < $minItem3['validated'])
                                        $minItem3 = $r3;

                                }

                            @endphp

                            <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                                <div
                                    style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                    <div class="d-flex align-items-center">

                                        <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                        <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                    </div>

                                    <span
                                        style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Klaster
                                        3</span>

                                </div>



                                <div class="card-body p-3">

                                    {{-- Rata-rata --}}

                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2"
                                        style="border-bottom: 1px solid #f0f0f0;">

                                        <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                        <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg3 }}%</span>

                                    </div>



                                    {{-- Terbaik --}}

                                    <div
                                        style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Terbaik</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            @php

                                                $formattedMaxName3 = str_replace(

                                                    ['dan ', ' Dan '],

                                                    ['dan ', ' dan '],

                                                    ucwords(strtolower($maxItem3['name'] ?? '-'))

                                                );

                                            @endphp

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #166534;">{{ $formattedMaxName3 }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem3['validated'] ?? 0, 1) }}%</span>

                                        </div>

                                    </div>



                                    {{-- Perhatian --}}

                                    <div
                                        style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Perhatian</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            @php

                                                $formattedMinName3 = str_replace(

                                                    ['dan ', ' Dan '],

                                                    ['dan ', ' dan '],

                                                    ucwords(strtolower($minItem3['name'] ?? '-'))

                                                );

                                            @endphp

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $formattedMinName3 }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem3['validated'] ?? 0, 1) }}%</span>

                                        </div>

                                    </div>



                                    {{-- Ringkasan --}}

                                    <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Ringkasan</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $summary_cluster3 ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Insight --}}

                                    <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Insight</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $insight_cluster3 ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Tabel Kategori --}}

                                    <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                        <table id="cluster3" style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                            <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                                <tr style="border-bottom: 2px solid #e5e7eb;">

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        #</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        Kategori</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        SA</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        Val</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach($table3 as $key => $item)

                                                    @php

                                                        $gap3 = $item['sa'] - $item['validated'];

                                                        if ($item['validated'] <= 80.0) {

                                                            $dotColor3 = '#ef4444'; // Merah: kurang (≤80%)

                                                        } elseif ($gap3 > 10.0) {

                                                            $dotColor3 = '#f59e0b'; // Kuning: ada gap SA vs Val (>10%)

                                                        } else {

                                                            $dotColor3 = '#22c55e'; // Hijau: cukup/baik & selaras

                                                        }

                                                        $formattedName3 = str_replace(

                                                            ['dan ', ' Dan '],

                                                            ['dan ', ' dan '],

                                                            ucwords(strtolower($item['name']))

                                                        );

                                                    @endphp

                                                    <tr style="border-bottom: 1px solid #f3f4f6;">

                                                        <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $key + 1 }}
                                                        </td>

                                                        <td style="padding: 6px 4px;">

                                                            <span
                                                                style="width: 7px; height: 7px; background: {{ $dotColor3 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                            <span
                                                                style="color: #374151; font-weight: 500;">{{ $formattedName3 }}</span>

                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">
                                                            {{ round($item['sa'], 1) }}%
                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; font-weight: 700; color: #374151; white-space: nowrap;">
                                                            {{ round($item['validated'], 1) }}%
                                                        </td>

                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- KLASTER 4 --}}

                {{-- KLASTER 4 --}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="row">

                        {{-- Kiri: Card Chart --}}

                        <div class="col-md-7 mb-3">

                            <div class="card card-profile shadow h-100">

                                <div class="card-header bg-white border-0">

                                    <div class="row align-items-center">

                                        <div class="col">

                                            <h3 class="mb-0">Klaster 4</h3>

                                            <small class="mb-0">Per Kategori Indikator</small>

                                        </div>

                                        <div class="col-auto d-flex" style="gap: 6px;">

                                            <a href="javascript:void(0)"
                                                onclick="_actions.exportExcel('#cluster4', 'Klaster4_Per_Kategori')"
                                                class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"
                                                title="Export Excel">

                                                <i class="fas fa-file-excel"></i>

                                            </a>

                                            <a href="javascript:void(0)" onclick="_actions.print('#cluster4')"
                                                class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;"
                                                title="Export PDF">

                                                <i class="fas fa-file-pdf"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                                <div class="px-3">

                                    <figure class="highcharts-figure">

                                        <div id="klaster4"></div>

                                    </figure>

                                </div>

                                <div class="px-4 pb-3">

                                    <p class="mb-0 text-muted" style="font-size: 13px; font-style: italic;">

                                        <i class="fas fa-info-circle mr-1 text-primary"></i>

                                        {{ $spiderPerformanceCluster4['summary_chart'] ?? '-' }}

                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- Kanan: Smart Summary --}}

                        <div class="col-md-5 mb-3">

                            @php

                                $table4 = $spiderPerformanceCluster4['table'] ?? [];

                                $avg4 = count($table4) ? round(array_sum(array_column($table4, 'validated')) / count($table4), 2) : 0;

                                $maxItem4 = null;

                                $minItem4 = null;

                                foreach ($table4 as $r4) {

                                    if (!$maxItem4 || $r4['validated'] > $maxItem4['validated'])
                                        $maxItem4 = $r4;

                                    if (!$minItem4 || $r4['validated'] < $minItem4['validated'])
                                        $minItem4 = $r4;

                                }

                            @endphp

                            <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                                <div
                                    style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                    <div class="d-flex align-items-center">

                                        <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                        <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                    </div>

                                    <span
                                        style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Klaster
                                        4</span>

                                </div>



                                <div class="card-body p-3">

                                    {{-- Rata-rata --}}

                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2"
                                        style="border-bottom: 1px solid #f0f0f0;">

                                        <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                        <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg4 }}%</span>

                                    </div>



                                    {{-- Terbaik --}}

                                    <div
                                        style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Terbaik</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            @php

                                                $formattedMaxName4 = str_replace(

                                                    ['dan ', ' Dan '],

                                                    ['dan ', ' dan '],

                                                    ucwords(strtolower($maxItem4['name'] ?? '-'))

                                                );

                                            @endphp

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #166534;">{{ $formattedMaxName4 }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem4['validated'] ?? 0, 1) }}%</span>

                                        </div>

                                    </div>



                                    {{-- Perhatian --}}

                                    <div
                                        style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Perhatian</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            @php

                                                $formattedMinName4 = str_replace(

                                                    ['dan ', ' Dan '],

                                                    ['dan ', ' dan '],

                                                    ucwords(strtolower($minItem4['name'] ?? '-'))

                                                );

                                            @endphp

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $formattedMinName4 }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem4['validated'] ?? 0, 1) }}%</span>

                                        </div>

                                    </div>



                                    {{-- Ringkasan --}}

                                    <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Ringkasan</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $summary_cluster4 ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Insight --}}

                                    <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Insight</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $insight_cluster4 ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Tabel Kategori --}}

                                    <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                        <table id="cluster4" style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                            <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                                <tr style="border-bottom: 2px solid #e5e7eb;">

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        #</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        Kategori</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        SA</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        Val</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach($table4 as $key => $item)

                                                    @php

                                                        $gap4 = $item['sa'] - $item['validated'];

                                                        if ($item['validated'] <= 80.0) {

                                                            $dotColor4 = '#ef4444'; // Merah: kurang (≤80%)

                                                        } elseif ($gap4 > 10.0) {

                                                            $dotColor4 = '#f59e0b'; // Kuning: ada gap SA vs Val (>10%)

                                                        } else {

                                                            $dotColor4 = '#22c55e'; // Hijau: cukup/baik & selaras

                                                        }

                                                        $formattedName4 = str_replace(

                                                            ['dan ', ' Dan '],

                                                            ['dan ', ' dan '],

                                                            ucwords(strtolower($item['name']))

                                                        );

                                                    @endphp

                                                    <tr style="border-bottom: 1px solid #f3f4f6;">

                                                        <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $key + 1 }}
                                                        </td>

                                                        <td style="padding: 6px 4px;">

                                                            <span
                                                                style="width: 7px; height: 7px; background: {{ $dotColor4 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                            <span
                                                                style="color: #374151; font-weight: 500;">{{ $formattedName4 }}</span>

                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">
                                                            {{ round($item['sa'], 1) }}%
                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; font-weight: 700; color: #374151; white-space: nowrap;">
                                                            {{ round($item['validated'], 1) }}%
                                                        </td>

                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- KLASTER 5 --}}

                {{-- KLASTER 5 --}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="row">

                        {{-- Kiri: Card Chart --}}

                        <div class="col-md-7 mb-3">

                            <div class="card card-profile shadow h-100">

                                <div class="card-header bg-white border-0">

                                    <div class="row align-items-center">

                                        <div class="col">

                                            <h3 class="mb-0">Lintas Klaster</h3>

                                            <small class="mb-0">Per Kategori Indikator</small>

                                        </div>

                                        <div class="col-auto d-flex" style="gap: 6px;">

                                            <a href="javascript:void(0)"
                                                onclick="_actions.exportExcel('#cluster5', 'Klaster5_Per_Kategori')"
                                                class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"
                                                title="Export Excel">

                                                <i class="fas fa-file-excel"></i>

                                            </a>

                                            <a href="javascript:void(0)" onclick="_actions.print('#cluster5')"
                                                class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;"
                                                title="Export PDF">

                                                <i class="fas fa-file-pdf"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                                <div class="px-3">

                                    <figure class="highcharts-figure">

                                        <div id="klaster5"></div>

                                    </figure>

                                </div>

                                <div class="px-4 pb-3">

                                    <p class="mb-0 text-muted" style="font-size: 13px; font-style: italic;">

                                        <i class="fas fa-info-circle mr-1 text-primary"></i>

                                        {{ $spiderPerformanceCluster5['summary_chart'] ?? '-' }}

                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- Kanan: Smart Summary --}}

                        <div class="col-md-5 mb-3">

                            @php

                                $table5 = $spiderPerformanceCluster5['table'] ?? [];

                                $avg5 = count($table5) ? round(array_sum(array_column($table5, 'validated')) / count($table5), 2) : 0;

                                $maxItem5 = null;

                                $minItem5 = null;

                                foreach ($table5 as $r5) {

                                    if (!$maxItem5 || $r5['validated'] > $maxItem5['validated'])
                                        $maxItem5 = $r5;

                                    if (!$minItem5 || $r5['validated'] < $minItem5['validated'])
                                        $minItem5 = $r5;

                                }

                            @endphp

                            <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                                <div
                                    style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                    <div class="d-flex align-items-center">

                                        <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                        <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                    </div>

                                    <span
                                        style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Lintas
                                        Klaster</span>

                                </div>



                                <div class="card-body p-3">

                                    {{-- Rata-rata --}}

                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2"
                                        style="border-bottom: 1px solid #f0f0f0;">

                                        <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                        <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg5 }}%</span>

                                    </div>



                                    {{-- Terbaik --}}

                                    <div
                                        style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Terbaik</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            @php

                                                $formattedMaxName5 = str_replace(

                                                    ['dan ', ' Dan '],

                                                    ['dan ', ' dan '],

                                                    ucwords(strtolower($maxItem5['name'] ?? '-'))

                                                );

                                            @endphp

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #166534;">{{ $formattedMaxName5 }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem5['validated'] ?? 0, 1) }}%</span>

                                        </div>

                                    </div>



                                    {{-- Perhatian --}}

                                    <div
                                        style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">
                                            Perhatian</div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            @php

                                                $formattedMinName5 = str_replace(

                                                    ['dan ', ' Dan '],

                                                    ['dan ', ' dan '],

                                                    ucwords(strtolower($minItem5['name'] ?? '-'))

                                                );

                                            @endphp

                                            <span
                                                style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $formattedMinName5 }}</span>

                                            <span
                                                style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem5['validated'] ?? 0, 1) }}%</span>

                                        </div>

                                    </div>



                                    {{-- Ringkasan --}}

                                    <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Ringkasan</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $summary_cluster5 ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Insight --}}

                                    <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                        <div
                                            style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                            Insight</div>

                                        <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">
                                            {{ $insight_cluster5 ?? '-' }}
                                        </p>

                                    </div>



                                    {{-- Tabel Kategori --}}

                                    <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                        <table id="cluster5" style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                            <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                                <tr style="border-bottom: 2px solid #e5e7eb;">

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        #</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">
                                                        Kategori</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        SA</th>

                                                    <th
                                                        style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">
                                                        Val</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach($table5 as $key => $item)

                                                    @php

                                                        $gap5 = $item['sa'] - $item['validated'];

                                                        if ($item['validated'] <= 80.0) {

                                                            $dotColor5 = '#ef4444'; // Merah: kurang (≤80%)

                                                        } elseif ($gap5 > 10.0) {

                                                            $dotColor5 = '#f59e0b'; // Kuning: ada gap SA vs Val (>10%)

                                                        } else {

                                                            $dotColor5 = '#22c55e'; // Hijau: cukup/baik & selaras

                                                        }

                                                        $formattedName5 = str_replace(

                                                            ['dan ', ' Dan '],

                                                            ['dan ', ' dan '],

                                                            ucwords(strtolower($item['name']))

                                                        );

                                                    @endphp

                                                    <tr style="border-bottom: 1px solid #f3f4f6;">

                                                        <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $key + 1 }}
                                                        </td>

                                                        <td style="padding: 6px 4px;">

                                                            <span
                                                                style="width: 7px; height: 7px; background: {{ $dotColor5 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                            <span
                                                                style="color: #374151; font-weight: 500;">{{ $formattedName5 }}</span>

                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">
                                                            {{ round($item['sa'], 1) }}%
                                                        </td>

                                                        <td
                                                            style="padding: 6px 4px; text-align: right; font-weight: 700; color: #374151; white-space: nowrap;">
                                                            {{ round($item['validated'], 1) }}%
                                                        </td>

                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- KLASTER 1 --}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="card card-profile shadow">

                        <div class="card-header bg-white border-0">

                            <div class="row align-items-center">

                                <div class="col">

                                    <h3 class="mb-0">Klaster 1</h3><small class="mb-0">Per

                                        Indikator</small>

                                </div>

                                <div class="col text-right d-flex align-items-center justify-content-end"
                                    style="gap: 8px; position: relative;">

                                    {{-- Tombol Summarize --}}

                                    <button type="button" id="btnSummarizeIndikator1"
                                        onclick="toggleSummarizePanel('indikator1SummarizePanel', 'btnSummarizeIndikator1')"
                                        class="btn btn-sm d-flex align-items-center"
                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(26,107,58,0.4); transition: all 0.2s ease;">

                                        <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                        Summarize

                                    </button>

                                    <a href="javascript:void(0)"
                                        onclick="_actions.exportExcel('#managementPerIndicator', 'Klaster1_Per_Indikator')"
                                        class="btn btn-teal btn-sm"
                                        style="background-color: #1d6f42; border-color: #1d6f42; color: #fff;"
                                        title="Export Excel">

                                        <i class="fas fa-file-excel"></i>

                                    </a>

                                    <a href="javascript:void(0)" onclick="_actions.print('#managementPerIndicator')"
                                        class="btn btn-danger btn-sm"
                                        style="background-color: #dc3545; border-color: #dc3545; color: #fff;"
                                        title="Export PDF">

                                        <i class="fas fa-file-pdf"></i>

                                    </a>



                                    {{-- Panel Summarize Popup --}}

                                    <div id="indikator1SummarizePanel"
                                        style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 380px; z-index: 9999;

                                                                                    background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                                                                    border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease;">

                                        {{-- Panel Header --}}

                                        <div
                                            style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                            <div class="d-flex align-items-center">

                                                <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                                <span style="color: white; font-weight: 700; font-size: 14px;">Smart
                                                    Summary</span>

                                                <span
                                                    style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px; margin-left: 8px;">Klaster
                                                    1</span>

                                            </div>

                                            <button type="button"
                                                onclick="toggleSummarizePanel('indikator1SummarizePanel', 'btnSummarizeIndikator1')"
                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                                &times;

                                            </button>

                                        </div>

                                        {{-- Panel Body --}}

                                        <div style="padding: 16px 18px;">

                                            {{-- Stat Grid: 3 kolom --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 12px;">

                                                {{-- Total Indikator --}}

                                                <div
                                                    style="background: #f8fafc; border-radius: 12px; padding: 12px 8px; text-align: center; border: 1.5px solid #e2e8f0;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #334155; line-height: 1;">

                                                        {{ $spiderManagement['summary']['total_indicators'] ?? 0 }}

                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #64748b; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Total Indikator</div>

                                                </div>

                                                {{-- Total Sub Indikator --}}

                                                <div
                                                    style="background: #f0fdf4; border-radius: 12px; padding: 12px 8px; text-align: center; border: 1.5px solid #bbf7d0;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #166534; line-height: 1;">

                                                        {{ $spiderManagement['summary']['total_sub_indikator'] ?? 0 }}

                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #166534; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Diinput</div>

                                                </div>

                                                {{-- Belum Diinput --}}

                                                <div
                                                    style="background: #fffbeb; border-radius: 12px; padding: 12px 8px; text-align: center; border: 1.5px solid #fef3c7;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #b45309; line-height: 1;">

                                                        {{ $spiderManagement['summary']['not_inputed'] ?? 0 }}

                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b45309; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Belum Diinput</div>

                                                </div>

                                            </div>

                                            {{-- Divider --}}

                                            <div style="height: 1px; background: #f0f0f0; margin-bottom: 12px;"></div>

                                            {{-- Stat Grid: 3 kolom status --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 12px;">

                                                {{-- Divalidasi --}}

                                                <div
                                                    style="background: #f0fdf4; border-radius: 12px; padding: 12px 8px; text-align: center; border: 1.5px solid #bbf7d0;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #16a34a; line-height: 1;">

                                                        {{ $spiderManagement['summary']['approved'] ?? 0 }}

                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #15803d; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Divalidasi</div>

                                                </div>

                                                {{-- Pending --}}

                                                <div
                                                    style="background: #eff6ff; border-radius: 12px; padding: 12px 8px; text-align: center; border: 1.5px solid #bfdbfe;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #2563eb; line-height: 1;">

                                                        {{ $spiderManagement['summary']['pending'] ?? 0 }}

                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #1d4ed8; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Pending</div>

                                                </div>

                                                {{-- Ditolak --}}

                                                <div
                                                    style="background: #fef2f2; border-radius: 12px; padding: 12px 8px; text-align: center; border: 1.5px solid #fecaca;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #dc2626; line-height: 1;">

                                                        {{ $spiderManagement['summary']['rejected'] ?? 0 }}

                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b91c1c; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Ditolak</div>

                                                </div>

                                            </div>

                                            {{-- Nonaktif badge --}}

                                            @if(($spiderManagement['summary']['nonactive'] ?? 0) > 0)

                                                <div
                                                    style="background: #faf5ff; border-radius: 10px; padding: 8px 12px; display: flex; align-items: center; gap: 8px; border: 1px solid #e9d8fd;">

                                                    <i class="fas fa-ban" style="color: #805ad5; font-size: 12px;"></i>

                                                    <span
                                                        style="font-size: 12px; color: #553c9a; font-weight: 600;">{{ $spiderManagement['summary']['nonactive'] }}
                                                        indikator dinonaktifkan</span>

                                                </div>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">

                            <table class="table align-items-center table-flush" id="managementPerIndicator">

                                <thead class="thead-light text-center">

                                    <tr>

                                        <th scope="col">No</th>

                                        <th scope="col">Kategori</th>

                                        <th scope="col">Nama - Sub Kategori</th>

                                        <th scope="col">Nilai</th>

                                        <th scope="col">Status</th>

                                    </tr>

                                </thead>

                                @php

                                    $notPassed = [];

                                @endphp

                                @foreach($categoryManagement as $cat)

                                    @foreach ($data2->where('c_id', $cat->id) as $k => $item)

                                        <tr @if($item->management) @if ($item->management->status == 2 || $item->management->status == 1)
                                        style="background-color: #bdffe3;" @else style="background-color: #ffdde4;" @endif @else
                                            style="background-color: #ffdde4;" @endif>

                                            <th scope="row" class="text-center">

                                                {{$cat->orders}}.{{ $item->orders }}

                                            </th>

                                            <td class="table-break-line-small">{{$cat->name}}</td>

                                            <td class="table-break-line-small">{{$item->name}}

                                                @if($item->subCategory)

                                                    <br><small class="mb-0">{{ $item->subCategory->name }}</small>

                                                @endif

                                            </td>

                                            <td class="text-center">

                                                @if($item->management)

                                                    {{$item->management->value}}

                                                    @if($item->management->is_nonactive == 1)

                                                        <br>

                                                        <span class="badge badge-danger">Dinonaktifkan</span>

                                                    @endif

                                                @else

                                                    <span class="text-danger">0</span>

                                                @endif

                                            </td>

                                            <td class="text-center">

                                                @if($item->management)

                                                    @if($item->management->status == 1)

                                                        <span class="badge badge-info">Menunggu Validasi</span>

                                                    @elseif ($item->management->status == 2)

                                                        <span class="badge badge-success">Divalidasi</span>

                                                    @else

                                                        <span class="badge badge-danger">Ditolak</span>

                                                    @endif

                                                    <br><br>

                                                    <div class="table-break-line-small">

                                                        @if ($item->management->note)

                                                            <span class="font-weight-bold">Note:</span><br>

                                                            <div class="text-justify">

                                                                {!! nl2br($item->management->note) !!}

                                                            </div>

                                                        @endif

                                                    </div>

                                                @else

                                                    <span class="badge badge-warning">Belum Diinput</span>

                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                @endforeach

                                <tbody>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                {{-- KLASTER 2--}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="card card-profile shadow">

                        <div class="card-header bg-white border-0">

                            <div class="row align-items-center">

                                <div class="col">

                                    <h3 class="mb-0">Klaster 2</h3><small class="mb-0">Per

                                        Indikator</small>

                                </div>

                                <div class="col text-right d-flex align-items-center justify-content-end"
                                    style="gap: 8px; position: relative;">

                                    <button type="button" id="btnSummarizeIndikator2"
                                        onclick="toggleSummarizePanel('indikator2SummarizePanel', 'btnSummarizeIndikator2')"
                                        class="btn btn-sm d-flex align-items-center"
                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(26,107,58,0.4); transition: all 0.2s ease;">

                                        <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                        Summarize

                                    </button>

                                    <a href="javascript:void(0)"
                                        onclick="_actions.exportExcel('#indikatorCluster2', 'Klaster2_Per_Indikator')"
                                        class="btn btn-teal btn-sm"
                                        style="background-color: #1d6f42; border-color: #1d6f42; color: #fff;"
                                        title="Export Excel">

                                        <i class="fas fa-file-excel"></i>

                                    </a>

                                    <a href="javascript:void(0)" onclick="_actions.print('#indikatorCluster2')"
                                        class="btn btn-danger btn-sm"
                                        style="background-color: #dc3545; border-color: #dc3545; color: #fff;"
                                        title="Export PDF">

                                        <i class="fas fa-file-pdf"></i>

                                    </a>

                                    <div id="indikator2SummarizePanel"
                                        style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 400px; z-index: 9999;

                                                                                    background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                                                                    border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease;">

                                        <div
                                            style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                            <div class="d-flex align-items-center">

                                                <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                                <span style="color: white; font-weight: 700; font-size: 14px;">Smart
                                                    Summary</span>

                                                <span
                                                    style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px; margin-left: 8px;">Klaster
                                                    2</span>

                                            </div>

                                            <button type="button"
                                                onclick="toggleSummarizePanel('indikator2SummarizePanel', 'btnSummarizeIndikator2')"
                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                                &times;

                                            </button>

                                        </div>

                                        <div style="padding: 16px 18px;">

                                            {{-- Baris 1: Divalidasi --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">

                                                <div
                                                    style="background: #f0fdf4; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #bbf7d0;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #16a34a; line-height: 1;">
                                                        {{ $spiderPerformanceCluster2['summary']['approved_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #15803d; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Divalidasi &amp; Mencapai Target</div>

                                                </div>

                                                <div
                                                    style="background: #fffbeb; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fef3c7;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #d97706; line-height: 1;">
                                                        {{ $spiderPerformanceCluster2['summary']['approved_not_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b45309; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Divalidasi, Tidak Mencapai</div>

                                                </div>

                                            </div>

                                            {{-- Baris 2: Ditolak --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px;">

                                                <div
                                                    style="background: #fffbeb; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fef3c7;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #b45309; line-height: 1;">
                                                        {{ $spiderPerformanceCluster2['summary']['rejected_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b45309; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Ditolak, Mencapai Target</div>

                                                </div>

                                                <div
                                                    style="background: #fef2f2; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fecaca;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #dc2626; line-height: 1;">
                                                        {{ $spiderPerformanceCluster2['summary']['rejected'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b91c1c; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Ditolak</div>

                                                </div>

                                            </div>

                                            <div style="height: 1px; background: #f0f0f0; margin-bottom: 14px;"></div>

                                            {{-- Highlight --}}

                                            <div style="margin-bottom: 8px;">

                                                <div class="d-flex align-items-center mb-1">

                                                    <span
                                                        style="width: 8px; height: 8px; background: #2d9e5f; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                    <span
                                                        style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2d9e5f; letter-spacing: 0.5px;">Highlight</span>

                                                </div>

                                                <div
                                                    style="background: #f0fdf4; border-radius: 10px; padding: 10px 12px; margin-bottom: 8px; border: 1px solid #bbf7d0; border-left: 3px solid #2d9e5f;">

                                                    <div
                                                        style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">
                                                        Capaian Target Tertinggi</div>

                                                    <div style="font-size: 13px; color: #1e293b; font-weight: 700;">
                                                        {{ $spiderPerformanceCluster2['summary']['top_achieved_category'] ?? '-' }}
                                                    </div>

                                                    <div style="font-size: 11px; color: #4b5563;">
                                                        {{ $spiderPerformanceCluster2['summary']['top_achieved_value'] ?? 0 }}
                                                        indikator mencapai target
                                                    </div>

                                                </div>

                                                <div
                                                    style="background: #fff5f5; border-radius: 10px; padding: 10px 12px; border: 1px solid #fecaca; border-left: 3px solid #dc2626;">

                                                    <div
                                                        style="font-size: 9px; font-weight: 700; color: #991b1b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">
                                                        Capaian Target Terendah</div>

                                                    <div style="font-size: 13px; color: #1e293b; font-weight: 700;">
                                                        {{ $spiderPerformanceCluster2['summary']['top_not_achieved_category'] ?? '-' }}
                                                    </div>

                                                    <div style="font-size: 11px; color: #4b5563;">
                                                        {{ $spiderPerformanceCluster2['summary']['top_not_achieved_value'] ?? 0 }}
                                                        indikator tidak mencapai target
                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">

                            <table class="table align-items-center table-flush" id="indikatorCluster2">

                                <thead class="thead-light text-center">

                                    <tr>

                                        <th scope="col">No</th>

                                        <th scope="col">Kategori</th>

                                        <th scope="col">Nama - Sub Kategori</th>

                                        <th scope="col">Target</th>

                                        <th scope="col">Nilai</th>

                                        <th scope="col">Status</th>

                                    </tr>

                                </thead>

                                @php

                                    $notPassed = [];

                                @endphp

                                @foreach($categoryPerformanceCluster2 as $cat)

                                    @foreach ($data->where('c_id', $cat->id) as $k => $item)

                                        @php

                                            $isPassed = false;

                                            if ($item->target_type == 1) {

                                                if ($item->performance) {

                                                    if ($item->target <= $item->performance->result) {

                                                        $isPassed = true;

                                                    }

                                                }

                                            } else {

                                                if ($item->performance) {

                                                    if ($item->performance->result == 100) {

                                                        $isPassed = true;

                                                    }

                                                }

                                            }

                                        @endphp

                                        <tr @if($isPassed) style="background-color: #bdffe3;" @else style="background-color: #ffdde4;"
                                        @endif>

                                            <th scope="row" class="text-center">

                                                {{$cat->orders}}.{{ $item->orders }}

                                            </th>

                                            <td class="table-break-line-small">{{$cat->name}}</td>

                                            <td class="table-break-line-small">{{$item->name}}

                                                @if($item->subCategory)

                                                    <br><small class="mb-0">{{ $item->subCategory->name }}</small>

                                                @endif

                                            </td>

                                            <td class="text-center">@if($item->target_type == 1)

                                                >=

                                            @else

                                                < @endif {{ $item->target }}%

                                            </td>

                                            <td class="text-center">

                                                @if($item->performance)

                                                    {{$item->performance->result}}%

                                                    @if($item->performance->is_nonactive == 1)

                                                        <br>

                                                        <span class="badge badge-danger">Dinonaktifkan</span>

                                                    @endif

                                                @else

                                                    <span class="text-danger">0%</span>

                                                @endif



                                            </td>

                                            <td class="text-center">

                                                @if($isPassed)

                                                    <span class="badge badge-success">Mencapai Target</span><br>

                                                @endif

                                                @if($item->performance)

                                                    @if($item->performance->status == 2)

                                                        <span class="badge badge-success">Divalidasi</span>

                                                    @elseif ($item->performance->status == 0)

                                                        @if($isPassed)

                                                            <span class="badge badge-warning">Ditolak, Mencapai Target</span>

                                                        @else

                                                            <span class="badge badge-danger">Ditolak</span>

                                                        @endif

                                                    @endif

                                                    <br><br>

                                                    <div class="table-break-line-small">

                                                        @if ($item->performance->note)

                                                            <span class="font-weight-bold">Note:</span><br>

                                                            <div class="text-justify">

                                                                {!! nl2br($item->performance->note) !!}

                                                            </div>

                                                        @endif

                                                    </div>

                                                @else

                                                    <span class="badge badge-warning">Belum Diinput</span>

                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                @endforeach

                                <tbody>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                {{-- KLASTER 3--}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="card card-profile shadow">

                        <div class="card-header bg-white border-0">

                            <div class="row align-items-center">

                                <div class="col">

                                    <h3 class="mb-0">Klaster 3</h3><small class="mb-0">Per

                                        Indikator</small>

                                </div>

                                <div class="col text-right d-flex align-items-center justify-content-end"
                                    style="gap: 8px; position: relative;">

                                    <button type="button" id="btnSummarizeIndikator3"
                                        onclick="toggleSummarizePanel('indikator3SummarizePanel', 'btnSummarizeIndikator3')"
                                        class="btn btn-sm d-flex align-items-center"
                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(26,107,58,0.4); transition: all 0.2s ease;">

                                        <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                        Summarize

                                    </button>

                                    <a href="javascript:void(0)"
                                        onclick="_actions.exportExcel('#indikatorCluster3', 'Klaster3_Per_Indikator')"
                                        class="btn btn-teal btn-sm"
                                        style="background-color: #1d6f42; border-color: #1d6f42; color: #fff;"
                                        title="Export Excel">

                                        <i class="fas fa-file-excel"></i>

                                    </a>

                                    <a href="javascript:void(0)" onclick="_actions.print('#indikatorCluster3')"
                                        class="btn btn-danger btn-sm"
                                        style="background-color: #dc3545; border-color: #dc3545; color: #fff;"
                                        title="Export PDF">

                                        <i class="fas fa-file-pdf"></i>

                                    </a>

                                    <div id="indikator3SummarizePanel"
                                        style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 400px; z-index: 9999;

                                                                        background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                                                        border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease;">

                                        <div
                                            style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                            <div class="d-flex align-items-center">

                                                <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                                <span style="color: white; font-weight: 700; font-size: 14px;">Smart
                                                    Summary</span>

                                                <span
                                                    style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px; margin-left: 8px;">Klaster
                                                    3</span>

                                            </div>

                                            <button type="button"
                                                onclick="toggleSummarizePanel('indikator3SummarizePanel', 'btnSummarizeIndikator3')"
                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                                &times;

                                            </button>

                                        </div>

                                        <div style="padding: 16px 18px;">

                                            {{-- Baris 1: Divalidasi --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">

                                                <div
                                                    style="background: #f0fdf4; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #bbf7d0;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #16a34a; line-height: 1;">
                                                        {{ $spiderPerformanceCluster3['summary']['approved_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #15803d; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Divalidasi &amp; Mencapai Target</div>

                                                </div>

                                                <div
                                                    style="background: #fffbeb; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fef3c7;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #d97706; line-height: 1;">
                                                        {{ $spiderPerformanceCluster3['summary']['approved_not_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b45309; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Divalidasi, Tidak Mencapai</div>

                                                </div>

                                            </div>

                                            {{-- Baris 2: Ditolak --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px;">

                                                <div
                                                    style="background: #fffbeb; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fef3c7;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #b45309; line-height: 1;">
                                                        {{ $spiderPerformanceCluster3['summary']['rejected_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b45309; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Ditolak, Mencapai Target</div>

                                                </div>

                                                <div
                                                    style="background: #fef2f2; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fecaca;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #dc2626; line-height: 1;">
                                                        {{ $spiderPerformanceCluster3['summary']['rejected'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b91c1c; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Ditolak</div>

                                                </div>

                                            </div>

                                            <div style="height: 1px; background: #f0f0f0; margin-bottom: 14px;"></div>

                                            {{-- Highlight --}}

                                            <div style="margin-bottom: 8px;">

                                                <div class="d-flex align-items-center mb-1">

                                                    <span
                                                        style="width: 8px; height: 8px; background: #2d9e5f; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                    <span
                                                        style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2d9e5f; letter-spacing: 0.5px;">Highlight</span>

                                                </div>

                                                <div
                                                    style="background: #f0fdf4; border-radius: 10px; padding: 10px 12px; margin-bottom: 8px; border: 1px solid #bbf7d0; border-left: 3px solid #2d9e5f;">

                                                    <div
                                                        style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">
                                                        Capaian Target Tertinggi</div>

                                                    <div style="font-size: 13px; color: #1e293b; font-weight: 700;">
                                                        {{ $spiderPerformanceCluster3['summary']['top_achieved_category'] ?? '-' }}
                                                    </div>

                                                    <div style="font-size: 11px; color: #4b5563;">
                                                        {{ $spiderPerformanceCluster3['summary']['top_achieved_value'] ?? 0 }}
                                                        indikator mencapai target
                                                    </div>

                                                </div>

                                                <div
                                                    style="background: #fff5f5; border-radius: 10px; padding: 10px 12px; border: 1px solid #fecaca; border-left: 3px solid #dc2626;">

                                                    <div
                                                        style="font-size: 9px; font-weight: 700; color: #991b1b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">
                                                        Capaian Target Terendah</div>

                                                    <div style="font-size: 13px; color: #1e293b; font-weight: 700;">
                                                        {{ $spiderPerformanceCluster3['summary']['top_not_achieved_category'] ?? '-' }}
                                                    </div>

                                                    <div style="font-size: 11px; color: #4b5563;">
                                                        {{ $spiderPerformanceCluster3['summary']['top_not_achieved_value'] ?? 0 }}
                                                        indikator tidak mencapai target
                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">

                            <table class="table align-items-center table-flush" id="indikatorCluster3">

                                <thead class="thead-light text-center">

                                    <tr>

                                        <th scope="col">No</th>

                                        <th scope="col">Kategori</th>

                                        <th scope="col">Nama - Sub Kategori</th>

                                        <th scope="col">Target</th>

                                        <th scope="col">Nilai</th>

                                        <th scope="col">Status</th>

                                    </tr>

                                </thead>

                                @php

                                    $notPassed = [];

                                @endphp

                                @foreach($categoryPerformanceCluster3 as $cat)

                                    @foreach ($data->where('c_id', $cat->id) as $k => $item)

                                        @php

                                            $isPassed = false;

                                            if ($item->target_type == 1) {

                                                if ($item->performance) {

                                                    if ($item->target <= $item->performance->result) {

                                                        $isPassed = true;

                                                    }

                                                }

                                            } else {

                                                if ($item->performance) {

                                                    if ($item->performance->result == 100) {

                                                        $isPassed = true;

                                                    }

                                                }

                                            }

                                        @endphp

                                        <tr @if($isPassed) style="background-color: #bdffe3;" @else style="background-color: #ffdde4;"
                                        @endif>

                                            <th scope="row" class="text-center">

                                                {{$cat->orders}}.{{ $item->orders }}

                                            </th>

                                            <td class="table-break-line-small">{{$cat->name}}</td>

                                            <td class="table-break-line-small">{{$item->name}}

                                                @if($item->subCategory)

                                                    <br><small class="mb-0">{{ $item->subCategory->name }}</small>

                                                @endif

                                            </td>

                                            <td class="text-center">@if($item->target_type == 1)

                                                >=

                                            @else

                                                < @endif {{ $item->target }}%

                                            </td>

                                            <td class="text-center">

                                                @if($item->performance)

                                                    {{$item->performance->result}}%

                                                    @if($item->performance->is_nonactive == 1)

                                                        <br>

                                                        <span class="badge badge-danger">Dinonaktifkan</span>

                                                    @endif

                                                @else

                                                    <span class="text-danger">0%</span>

                                                @endif



                                            </td>

                                            <td class="text-center">

                                                @if($isPassed)

                                                    <span class="badge badge-success">Mencapai Target</span><br>

                                                @endif

                                                @if($item->performance)

                                                    @if($item->performance->status == 2)

                                                        <span class="badge badge-success">Divalidasi</span>

                                                    @elseif ($item->performance->status == 0)

                                                        @if($isPassed)

                                                            <span class="badge badge-warning">Ditolak, Mencapai Target</span>

                                                        @else

                                                            <span class="badge badge-danger">Ditolak</span>

                                                        @endif

                                                    @endif

                                                    <br><br>

                                                    <div class="table-break-line-small">

                                                        @if ($item->performance->note)

                                                            <span class="font-weight-bold">Note:</span><br>

                                                            <div class="text-justify">

                                                                {!! nl2br($item->performance->note) !!}

                                                            </div>

                                                        @endif

                                                    </div>

                                                @else

                                                    <span class="badge badge-warning">Belum Diinput</span>

                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                @endforeach

                                <tbody>

                                </tbody>

                            </table>

                        </div>



                    </div>

                </div>

                {{-- KLASTER 4--}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="card card-profile shadow">

                        <div class="card-header bg-white border-0">

                            <div class="row align-items-center">

                                <div class="col">

                                    <h3 class="mb-0">Klaster 4</h3><small class="mb-0">Per

                                        Indikator</small>

                                </div>

                                <div class="col text-right d-flex align-items-center justify-content-end"
                                    style="gap: 8px; position: relative;">

                                    <button type="button" id="btnSummarizeIndikator4"
                                        onclick="toggleSummarizePanel('indikator4SummarizePanel', 'btnSummarizeIndikator4')"
                                        class="btn btn-sm d-flex align-items-center"
                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(26,107,58,0.4); transition: all 0.2s ease;">

                                        <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                        Summarize

                                    </button>

                                    <a href="javascript:void(0)"
                                        onclick="_actions.exportExcel('#indikatorCluster4', 'Klaster4_Per_Indikator')"
                                        class="btn btn-teal btn-sm"
                                        style="background-color: #1d6f42; border-color: #1d6f42; color: #fff;"
                                        title="Export Excel">

                                        <i class="fas fa-file-excel"></i>

                                    </a>

                                    <a href="javascript:void(0)" onclick="_actions.print('#indikatorCluster4')"
                                        class="btn btn-danger btn-sm"
                                        style="background-color: #dc3545; border-color: #dc3545; color: #fff;"
                                        title="Export PDF">

                                        <i class="fas fa-file-pdf"></i>

                                    </a>

                                    <div id="indikator4SummarizePanel"
                                        style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 400px; z-index: 9999;

                                                                                    background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                                                                    border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease;">

                                        <div
                                            style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                            <div class="d-flex align-items-center">

                                                <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                                <span style="color: white; font-weight: 700; font-size: 14px;">Smart
                                                    Summary</span>

                                                <span
                                                    style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px; margin-left: 8px;">Klaster
                                                    4</span>

                                            </div>

                                            <button type="button"
                                                onclick="toggleSummarizePanel('indikator4SummarizePanel', 'btnSummarizeIndikator4')"
                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                                &times;

                                            </button>

                                        </div>

                                        <div style="padding: 16px 18px;">

                                            {{-- Baris 1: Divalidasi --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">

                                                <div
                                                    style="background: #f0fdf4; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #bbf7d0;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #16a34a; line-height: 1;">
                                                        {{ $spiderPerformanceCluster4['summary']['approved_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #15803d; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Divalidasi &amp; Mencapai Target</div>

                                                </div>

                                                <div
                                                    style="background: #fffbeb; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fef3c7;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #d97706; line-height: 1;">
                                                        {{ $spiderPerformanceCluster4['summary']['approved_not_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b45309; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Divalidasi, Tidak Mencapai</div>

                                                </div>

                                            </div>

                                            {{-- Baris 2: Ditolak --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px;">

                                                <div
                                                    style="background: #fffbeb; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fef3c7;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #b45309; line-height: 1;">
                                                        {{ $spiderPerformanceCluster4['summary']['rejected_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b45309; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Ditolak, Mencapai Target</div>

                                                </div>

                                                <div
                                                    style="background: #fef2f2; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fecaca;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #dc2626; line-height: 1;">
                                                        {{ $spiderPerformanceCluster4['summary']['rejected'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b91c1c; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Ditolak</div>

                                                </div>

                                            </div>

                                            <div style="height: 1px; background: #f0f0f0; margin-bottom: 14px;"></div>

                                            {{-- Highlight --}}

                                            <div style="margin-bottom: 8px;">

                                                <div class="d-flex align-items-center mb-1">

                                                    <span
                                                        style="width: 8px; height: 8px; background: #2d9e5f; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                    <span
                                                        style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2d9e5f; letter-spacing: 0.5px;">Highlight</span>

                                                </div>

                                                <div
                                                    style="background: #f0fdf4; border-radius: 10px; padding: 10px 12px; margin-bottom: 8px; border: 1px solid #bbf7d0; border-left: 3px solid #2d9e5f;">

                                                    <div
                                                        style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">
                                                        Capaian Target Tertinggi</div>

                                                    <div style="font-size: 13px; color: #1e293b; font-weight: 700;">
                                                        {{ $spiderPerformanceCluster4['summary']['top_achieved_category'] ?? '-' }}
                                                    </div>

                                                    <div style="font-size: 11px; color: #4b5563;">
                                                        {{ $spiderPerformanceCluster4['summary']['top_achieved_value'] ?? 0 }}
                                                        indikator mencapai target
                                                    </div>

                                                </div>

                                                <div
                                                    style="background: #fff5f5; border-radius: 10px; padding: 10px 12px; border: 1px solid #fecaca; border-left: 3px solid #dc2626;">

                                                    <div
                                                        style="font-size: 9px; font-weight: 700; color: #991b1b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">
                                                        Capaian Target Terendah</div>

                                                    <div style="font-size: 13px; color: #1e293b; font-weight: 700;">
                                                        {{ $spiderPerformanceCluster4['summary']['top_not_achieved_category'] ?? '-' }}
                                                    </div>

                                                    <div style="font-size: 11px; color: #4b5563;">
                                                        {{ $spiderPerformanceCluster4['summary']['top_not_achieved_value'] ?? 0 }}
                                                        indikator tidak mencapai target
                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">

                            <table class="table align-items-center table-flush" id="indikatorCluster4">

                                <thead class="thead-light text-center">

                                    <tr>

                                        <th scope="col">No</th>

                                        <th scope="col">Kategori</th>

                                        <th scope="col">Nama - Sub Kategori</th>

                                        <th scope="col">Target</th>

                                        <th scope="col">Nilai</th>

                                        <th scope="col">Status</th>

                                    </tr>

                                </thead>

                                @php

                                    $notPassed = [];

                                @endphp

                                @foreach($categoryPerformanceCluster4 as $cat)

                                    @foreach ($data->where('c_id', $cat->id) as $k => $item)

                                        @php

                                            $isPassed = false;

                                            if ($item->target_type == 1) {

                                                if ($item->performance) {

                                                    if ($item->target <= $item->performance->result) {

                                                        $isPassed = true;

                                                    }

                                                }

                                            } else {

                                                if ($item->performance) {

                                                    if ($item->performance->result == 100) {

                                                        $isPassed = true;

                                                    }

                                                }

                                            }

                                        @endphp

                                        <tr @if($isPassed) style="background-color: #bdffe3;" @else style="background-color: #ffdde4;"
                                        @endif>

                                            <th scope="row" class="text-center">

                                                {{$cat->orders}}.{{ $item->orders }}

                                            </th>

                                            <td class="table-break-line-small">{{$cat->name}}</td>

                                            <td class="table-break-line-small">{{$item->name}}

                                                @if($item->subCategory)

                                                    <br><small class="mb-0">{{ $item->subCategory->name }}</small>

                                                @endif

                                            </td>

                                            <td class="text-center">@if($item->target_type == 1)

                                                >=

                                            @else

                                                < @endif {{ $item->target }}%

                                            </td>

                                            <td class="text-center">

                                                @if($item->performance)

                                                    {{$item->performance->result}}%

                                                    @if($item->performance->is_nonactive == 1)

                                                        <br>

                                                        <span class="badge badge-danger">Dinonaktifkan</span>

                                                    @endif

                                                @else

                                                    <span class="text-danger">0%</span>

                                                @endif



                                            </td>

                                            <td class="text-center">

                                                @if($isPassed)

                                                    <span class="badge badge-success">Mencapai Target</span><br>

                                                @endif

                                                @if($item->performance)

                                                    @if($item->performance->status == 2)

                                                        <span class="badge badge-success">Divalidasi</span>

                                                    @elseif ($item->performance->status == 0)

                                                        @if($isPassed)

                                                            <span class="badge badge-warning">Ditolak, Mencapai Target</span>

                                                        @else

                                                            <span class="badge badge-danger">Ditolak</span>

                                                        @endif

                                                    @endif

                                                    <br><br>

                                                    <div class="table-break-line-small">

                                                        @if ($item->performance->note)

                                                            <span class="font-weight-bold">Note:</span><br>

                                                            <div class="text-justify">

                                                                {!! nl2br($item->performance->note) !!}

                                                            </div>

                                                        @endif

                                                    </div>

                                                @else

                                                    <span class="badge badge-warning">Belum Diinput</span>

                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                @endforeach

                                <tbody>

                                </tbody>

                            </table>

                        </div>



                    </div>

                </div>

                {{-- KLASTER 5--}}

                <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                    <div class="card card-profile shadow">

                        <div class="card-header bg-white border-0">

                            <div class="row align-items-center">

                                <div class="col">

                                    <h3 class="mb-0">Lintas Klaster</h3><small class="mb-0">Per

                                        Indikator</small>

                                </div>

                                <div class="col text-right d-flex align-items-center justify-content-end"
                                    style="gap: 8px; position: relative;">

                                    <button type="button" id="btnSummarizeIndikator5"
                                        onclick="toggleSummarizePanel('indikator5SummarizePanel', 'btnSummarizeIndikator5')"
                                        class="btn btn-sm d-flex align-items-center"
                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(26,107,58,0.4); transition: all 0.2s ease;">

                                        <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                        Summarize

                                    </button>

                                    <a href="javascript:void(0)"
                                        onclick="_actions.exportExcel('#indikatorCluster5', 'Klaster5_Per_Indikator')"
                                        class="btn btn-teal btn-sm"
                                        style="background-color: #1d6f42; border-color: #1d6f42; color: #fff;"
                                        title="Export Excel">

                                        <i class="fas fa-file-excel"></i>

                                    </a>

                                    <a href="javascript:void(0)" onclick="_actions.print('#indikatorCluster5')"
                                        class="btn btn-danger btn-sm"
                                        style="background-color: #dc3545; border-color: #dc3545; color: #fff;"
                                        title="Export PDF">

                                        <i class="fas fa-file-pdf"></i>

                                    </a>

                                    <div id="indikator5SummarizePanel"
                                        style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 400px; z-index: 9999;

                                                                                    background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                                                                    border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease;">

                                        <div
                                            style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                            <div class="d-flex align-items-center">

                                                <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                                <span style="color: white; font-weight: 700; font-size: 14px;">Smart
                                                    Summary</span>

                                                <span
                                                    style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px; margin-left: 8px;">Lintas
                                                    Klaster</span>

                                            </div>

                                            <button type="button"
                                                onclick="toggleSummarizePanel('indikator5SummarizePanel', 'btnSummarizeIndikator5')"
                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                                &times;

                                            </button>

                                        </div>

                                        <div style="padding: 16px 18px;">

                                            {{-- Baris 1: Divalidasi --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">

                                                <div
                                                    style="background: #f0fdf4; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #bbf7d0;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #16a34a; line-height: 1;">
                                                        {{ $spiderPerformanceCluster5['summary']['approved_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #15803d; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Divalidasi &amp; Mencapai Target</div>

                                                </div>

                                                <div
                                                    style="background: #fffbeb; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fef3c7;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #d97706; line-height: 1;">
                                                        {{ $spiderPerformanceCluster5['summary']['approved_not_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b45309; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Divalidasi, Tidak Mencapai</div>

                                                </div>

                                            </div>

                                            {{-- Baris 2: Ditolak --}}

                                            <div
                                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px;">

                                                <div
                                                    style="background: #fffbeb; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fef3c7;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #b45309; line-height: 1;">
                                                        {{ $spiderPerformanceCluster5['summary']['rejected_achieved'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b45309; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Ditolak, Mencapai Target</div>

                                                </div>

                                                <div
                                                    style="background: #fef2f2; border-radius: 12px; padding: 12px 10px; text-align: center; border: 1.5px solid #fecaca;">

                                                    <div
                                                        style="font-size: 22px; font-weight: 800; color: #dc2626; line-height: 1;">
                                                        {{ $spiderPerformanceCluster5['summary']['rejected'] ?? 0 }}
                                                    </div>

                                                    <div
                                                        style="font-size: 9px; color: #b91c1c; font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Ditolak</div>

                                                </div>

                                            </div>

                                            <div style="height: 1px; background: #f0f0f0; margin-bottom: 14px;"></div>

                                            {{-- Highlight --}}

                                            <div style="margin-bottom: 8px;">

                                                <div class="d-flex align-items-center mb-1">

                                                    <span
                                                        style="width: 8px; height: 8px; background: #2d9e5f; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                    <span
                                                        style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2d9e5f; letter-spacing: 0.5px;">Highlight</span>

                                                </div>

                                                <div
                                                    style="background: #f0fdf4; border-radius: 10px; padding: 10px 12px; margin-bottom: 8px; border: 1px solid #bbf7d0; border-left: 3px solid #2d9e5f;">

                                                    <div
                                                        style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">
                                                        Capaian Target Tertinggi</div>

                                                    <div style="font-size: 13px; color: #1e293b; font-weight: 700;">
                                                        {{ $spiderPerformanceCluster5['summary']['top_achieved_category'] ?? '-' }}
                                                    </div>

                                                    <div style="font-size: 11px; color: #4b5563;">
                                                        {{ $spiderPerformanceCluster5['summary']['top_achieved_value'] ?? 0 }}
                                                        indikator mencapai target
                                                    </div>

                                                </div>

                                                <div
                                                    style="background: #fff5f5; border-radius: 10px; padding: 10px 12px; border: 1px solid #fecaca; border-left: 3px solid #dc2626;">

                                                    <div
                                                        style="font-size: 9px; font-weight: 700; color: #991b1b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">
                                                        Capaian Target Terendah</div>

                                                    <div style="font-size: 13px; color: #1e293b; font-weight: 700;">
                                                        {{ $spiderPerformanceCluster5['summary']['top_not_achieved_category'] ?? '-' }}
                                                    </div>

                                                    <div style="font-size: 11px; color: #4b5563;">
                                                        {{ $spiderPerformanceCluster5['summary']['top_not_achieved_value'] ?? 0 }}
                                                        indikator tidak mencapai target
                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">

                            <table class="table align-items-center table-flush" id="indikatorCluster5">

                                <thead class="thead-light text-center">

                                    <tr>

                                        <th scope="col">No</th>

                                        <th scope="col">Kategori</th>

                                        <th scope="col">Nama - Sub Kategori</th>

                                        <th scope="col">Target</th>

                                        <th scope="col">Nilai</th>

                                        <th scope="col">Status</th>

                                    </tr>

                                </thead>

                                @php

                                    $notPassed = [];

                                @endphp

                                @foreach($categoryPerformanceCluster5 as $cat)

                                    @foreach ($data->where('c_id', $cat->id) as $k => $item)

                                        @php

                                            $isPassed = false;

                                            if ($item->target_type == 1) {

                                                if ($item->performance) {

                                                    if ($item->target <= $item->performance->result) {

                                                        $isPassed = true;

                                                    }

                                                }

                                            } else {

                                                if ($item->performance) {

                                                    if ($item->performance->result == 100) {

                                                        $isPassed = true;

                                                    }

                                                }

                                            }

                                        @endphp

                                        <tr @if($isPassed) style="background-color: #bdffe3;" @else style="background-color: #ffdde4;"
                                        @endif>

                                            <th scope="row" class="text-center">

                                                {{$cat->orders}}.{{ $item->orders }}

                                            </th>

                                            <td class="table-break-line-small">{{$cat->name}}</td>

                                            <td class="table-break-line-small">{{$item->name}}

                                                @if($item->subCategory)

                                                    <br><small class="mb-0">{{ $item->subCategory->name }}</small>

                                                @endif

                                            </td>

                                            <td class="text-center">@if($item->target_type == 1)

                                                >=

                                            @else

                                                < @endif {{ $item->target }}%

                                            </td>

                                            <td class="text-center">

                                                @if($item->performance)

                                                    {{$item->performance->result}}%

                                                    @if($item->performance->is_nonactive == 1)

                                                        <br>

                                                        <span class="badge badge-danger">Dinonaktifkan</span>

                                                    @endif

                                                @else

                                                    <span class="text-danger">0%</span>

                                                @endif



                                            </td>

                                            <td class="text-center">

                                                @if($isPassed)

                                                    <span class="badge badge-success">Mencapai Target</span><br>

                                                @endif

                                                @if($item->performance)

                                                    @if($item->performance->status == 2)

                                                        <span class="badge badge-success">Divalidasi</span>

                                                    @elseif ($item->performance->status == 0)

                                                        @if($isPassed)

                                                            <span class="badge badge-warning">Ditolak, Mencapai Target</span>

                                                        @else

                                                            <span class="badge badge-danger">Ditolak</span>

                                                        @endif

                                                    @endif

                                                    <br><br>

                                                    <div class="table-break-line-small">

                                                        @if ($item->performance->note)

                                                            <span class="font-weight-bold">Note:</span><br>

                                                            <div class="text-justify">

                                                                {!! nl2br($item->performance->note) !!}

                                                            </div>

                                                        @endif

                                                    </div>

                                                @else

                                                    <span class="badge badge-warning">Belum Diinput</span>

                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                @endforeach

                                <tbody>

                                </tbody>

                            </table>

                        </div>



                    </div>

                </div>



            @endif

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>

    @if($assessment)

        <script>



            Highcharts.chart('klaster1', {



                chart: {

                    polar: true,

                    type: 'line'

                },



                title: {

                    text: 'Self Assessment & Tervalidasi',

                    x: -80

                },



                pane: {

                    size: '80%'

                },



                xAxis: {

                    categories: @json($spiderManagement['category']),

                    tickmarkPlacement: 'on',

                    lineWidth: 0,

                    labels: {

                        allowOverlap: true

                    },

                },



                yAxis: {

                    gridLineInterpolation: 'polygon',

                    lineWidth: 0,

                    min: 0

                },



                tooltip: {

                    shared: true,

                    pointFormat: '<span style="color:{series.color}">{series.name}: <b>' +

                        '{point.y:,.2f}</b><br/>'

                },



                legend: {

                    align: 'right',

                    verticalAlign: 'middle',

                    layout: 'vertical'

                },



                series: [{

                    name: 'Self Assessment',

                    data: @json($spiderManagement['management_sa']),

                    pointPlacement: 'on'

                }, {

                    name: 'Tervalidasi',

                    data: @json($spiderManagement['management_validated']),

                    pointPlacement: 'on'

                }],



                responsive: {

                    rules: [{

                        condition: {

                            maxWidth: 500

                        },

                        chartOptions: {

                            title: {

                                x: 0

                            },

                            legend: {

                                align: 'center',

                                verticalAlign: 'bottom',

                                layout: 'horizontal'

                            },

                            pane: {

                                size: '70%'

                            }

                        }

                    }]

                }



            });

            Highcharts.chart('klaster2', {

                chart: {

                    polar: true,

                    type: 'line'

                },



                title: {

                    text: 'Self Assessment & Tervalidasi',

                    x: -80

                },



                pane: {

                    size: '80%'

                },



                xAxis: {

                    categories: @json($spiderPerformanceCluster2['category']),

                    tickmarkPlacement: 'on',

                    lineWidth: 0,

                    labels: {

                        allowOverlap: true

                    },

                },



                yAxis: {

                    gridLineInterpolation: 'polygon',

                    lineWidth: 0,

                    min: 0

                },



                tooltip: {

                    shared: true,

                    pointFormat: '<span style="color:{series.color}">{series.name}: <b>' +

                        '{point.y:,.0f}%</b><br/>'

                },



                legend: {

                    align: 'right',

                    verticalAlign: 'middle',

                    layout: 'vertical'

                },



                series: [{

                    name: 'Self Assessment',

                    data: @json($spiderPerformanceCluster2['performance_sa']),

                    pointPlacement: 'on'

                }, {

                    name: 'Tervalidasi',

                    data: @json($spiderPerformanceCluster2['performance_validated']),

                    pointPlacement: 'on'

                }],



                responsive: {

                    rules: [{

                        condition: {

                            maxWidth: 500

                        },

                        chartOptions: {

                            title: {

                                x: 0

                            },

                            legend: {

                                align: 'center',

                                verticalAlign: 'bottom',

                                layout: 'horizontal'

                            },

                            pane: {

                                size: '70%'

                            }

                        }

                    }]

                }



            });

            Highcharts.chart('klaster3', {

                chart: {

                    polar: true,

                    type: 'line'

                },



                title: {

                    text: 'Self Assessment & Tervalidasi',

                    x: -80

                },



                pane: {

                    size: '80%'

                },



                xAxis: {

                    categories: @json($spiderPerformanceCluster3['category']),

                    tickmarkPlacement: 'on',

                    lineWidth: 0,

                    labels: {

                        allowOverlap: true

                    },

                },



                yAxis: {

                    gridLineInterpolation: 'polygon',

                    lineWidth: 0,

                    min: 0

                },



                tooltip: {

                    shared: true,

                    pointFormat: '<span style="color:{series.color}">{series.name}: <b>' +

                        '{point.y:,.0f}%</b><br/>'

                },



                legend: {

                    align: 'right',

                    verticalAlign: 'middle',

                    layout: 'vertical'

                },



                series: [{

                    name: 'Self Assessment',

                    data: @json($spiderPerformanceCluster3['performance_sa']),

                    pointPlacement: 'on'

                }, {

                    name: 'Tervalidasi',

                    data: @json($spiderPerformanceCluster3['performance_validated']),

                    pointPlacement: 'on'

                }],



                responsive: {

                    rules: [{

                        condition: {

                            maxWidth: 500

                        },

                        chartOptions: {

                            title: {

                                x: 0

                            },

                            legend: {

                                align: 'center',

                                verticalAlign: 'bottom',

                                layout: 'horizontal'

                            },

                            pane: {

                                size: '70%'

                            }

                        }

                    }]

                }



            });

            Highcharts.chart('klaster4', {

                chart: {

                    polar: true,

                    type: 'line'

                },



                title: {

                    text: 'Self Assessment & Tervalidasi',

                    x: -80

                },



                pane: {

                    size: '80%'

                },



                xAxis: {

                    categories: @json($spiderPerformanceCluster4['category']),

                    tickmarkPlacement: 'on',

                    lineWidth: 0,

                    labels: {

                        allowOverlap: true

                    },

                },



                yAxis: {

                    gridLineInterpolation: 'polygon',

                    lineWidth: 0,

                    min: 0

                },



                tooltip: {

                    shared: true,

                    pointFormat: '<span style="color:{series.color}">{series.name}: <b>' +

                        '{point.y:,.0f}%</b><br/>'

                },



                legend: {

                    align: 'right',

                    verticalAlign: 'middle',

                    layout: 'vertical'

                },



                series: [{

                    name: 'Self Assessment',

                    data: @json($spiderPerformanceCluster4['performance_sa']),

                    pointPlacement: 'on'

                }, {

                    name: 'Tervalidasi',

                    data: @json($spiderPerformanceCluster4['performance_validated']),

                    pointPlacement: 'on'

                }],



                responsive: {

                    rules: [{

                        condition: {

                            maxWidth: 500

                        },

                        chartOptions: {

                            title: {

                                x: 0

                            },

                            legend: {

                                align: 'center',

                                verticalAlign: 'bottom',

                                layout: 'horizontal'

                            },

                            pane: {

                                size: '70%'

                            }

                        }

                    }]

                }



            });

            Highcharts.chart('klaster5', {

                chart: {

                    polar: true,

                    type: 'line'

                },



                title: {

                    text: 'Self Assessment & Tervalidasi',

                    x: -80

                },



                pane: {

                    size: '80%'

                },



                xAxis: {

                    categories: @json($spiderPerformanceCluster5['category']),

                    tickmarkPlacement: 'on',

                    lineWidth: 0,

                    labels: {

                        allowOverlap: true

                    },

                },



                yAxis: {

                    gridLineInterpolation: 'polygon',

                    lineWidth: 0,

                    min: 0

                },



                tooltip: {

                    shared: true,

                    pointFormat: '<span style="color:{series.color}">{series.name}: <b>' +

                        '{point.y:,.0f}%</b><br/>'

                },



                legend: {

                    align: 'right',

                    verticalAlign: 'middle',

                    layout: 'vertical'

                },



                series: [{

                    name: 'Self Assessment',

                    data: @json($spiderPerformanceCluster5['performance_sa']),

                    pointPlacement: 'on'

                }, {

                    name: 'Tervalidasi',

                    data: @json($spiderPerformanceCluster5['performance_validated']),

                    pointPlacement: 'on'

                }],



                responsive: {

                    rules: [{

                        condition: {

                            maxWidth: 500

                        },

                        chartOptions: {

                            title: {

                                x: 0

                            },

                            legend: {

                                align: 'center',

                                verticalAlign: 'bottom',

                                layout: 'horizontal'

                            },

                            pane: {

                                size: '70%'

                            }

                        }

                    }]

                }



            });

            // ===== TREN TRIWULAN CHART =====

            @if($assessment)

                (function () {

                    const trendLabels = @json($trendData['labels']);

                    const trendValidated = @json($trendData['validated']);

                    const trendHasData = @json($trendData['has_data']);

                    const activeType = {{ $type <= 4 ? $type : 4 }};



                    // Map nilai: jika triwulan belum ada data, jadikan null (gapped line)

                    const seriesData = trendValidated.map((val, i) => ({

                        y: trendHasData[i] ? val : null,

                        marker: {

                            radius: i === (activeType - 1) ? 8 : 4,

                            fillColor: i === (activeType - 1) ? '#257C47' : null,

                            lineColor: i === (activeType - 1) ? '#fff' : null,

                            lineWidth: i === (activeType - 1) ? 2 : 1,

                        }

                    }));



                    Highcharts.chart('trendTriwulanChart', {

                        chart: {

                            type: 'areaspline',

                            margin: [10, 16, 36, 48],

                            backgroundColor: 'transparent',

                            animation: { duration: 800, easing: 'easeOutBounce' },

                            style: { fontFamily: "'Inter', sans-serif" }

                        },

                        title: { text: '' },

                        credits: { enabled: false },

                        legend: { enabled: false },

                        xAxis: {

                            categories: trendLabels,

                            lineColor: '#e2e8f0',

                            tickColor: 'transparent',

                            labels: {

                                style: { color: '#718096', fontSize: '11px', fontWeight: '600' }

                            },

                            plotBands: [{

                                from: activeType - 1.5,

                                to: activeType - 0.5,

                                color: 'rgba(37, 124, 71, 0.08)',

                                borderWidth: 0

                            }]

                        },

                        yAxis: {

                            title: { text: 'Persentase Indikator Tervalidasi', style: { color: '#718096', fontSize: '10px' } },

                            min: 0,

                            max: 100,

                            gridLineColor: '#f0f4f8',

                            gridLineDashStyle: 'ShortDash',

                            labels: {

                                format: '{value}%',

                                style: { color: '#a0aec0', fontSize: '10px' }

                            }

                        },

                        tooltip: {

                            useHTML: true,

                            backgroundColor: '#2d3748',

                            borderRadius: 10,

                            borderWidth: 0,

                            shadow: true,

                            style: { color: '#fff', fontSize: '12px' },

                            formatter: function () {

                                if (this.y === null) return '<b>' + this.x + '</b><br>Belum ada data validasi';

                                return '<b>' + this.x + '</b><br>Tervalidasi: <b>' + this.y.toFixed(1) + '%</b>';

                            }

                        },

                        plotOptions: {

                            areaspline: {

                                fillColor: {

                                    linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },

                                    stops: [

                                        [0, 'rgba(37, 124, 71, 0.45)'],

                                        [1, 'rgba(37, 124, 71, 0.00)']

                                    ]

                                },

                                lineColor: '#257C47',

                                lineWidth: 3,

                                connectNulls: true

                            }

                        },

                        series: [{

                            name: 'Tervalidasi',

                            data: seriesData

                        }]

                    });

                })();

            @endif



                                                const _actions = {

                print: function (tag) {

                    const doc = new jspdf.jsPDF({

                        orientation: 'l', // landscape

                    });

                    doc.autoTable({ html: tag })

                    let date = new Date().toJSON().slice(0, 10);

                    doc.save(`export_${date}.pdf`)

                },

                exportExcel: function (tag, filename) {

                    const table = document.querySelector(tag);

                    if (!table) { alert('Tabel tidak ditemukan!'); return; }

                    const wb = XLSX.utils.book_new();

                    const ws = XLSX.utils.table_to_sheet(table);

                    XLSX.utils.book_append_sheet(wb, ws, 'Data');

                    let date = new Date().toJSON().slice(0, 10);

                    XLSX.writeFile(wb, `${filename || 'export'}_${date}.xlsx`);

                }

            }



            // ===== SUMMARIZE PANEL TOGGLE =====

            function toggleSummarizePanel(panelId, btnId) {

                const panel = document.getElementById(panelId);

                const btn = document.getElementById(btnId);

                const isVisible = panel.style.display === 'block';



                // Tutup semua panel lain dulu

                document.querySelectorAll('[id$="SummarizePanel"]').forEach(function (p) {

                    p.style.display = 'none';

                });

                document.querySelectorAll('[id^="btnSummarize"]').forEach(function (b) {

                    b.classList.remove('active');

                });



                if (!isVisible) {

                    panel.style.display = 'block';

                    panel.style.animation = 'fadeSlideDown 0.2s ease';

                    if (btn) btn.classList.add('active');

                }

            }



            // Tutup panel jika klik di luar

            document.addEventListener('click', function (event) {

                const panels = document.querySelectorAll('[id$="SummarizePanel"]');

                const btns = document.querySelectorAll('[id^="btnSummarize"]');

                let clickedInsideAny = false;



                panels.forEach(function (panel) {

                    if (panel.contains(event.target)) clickedInsideAny = true;

                });

                btns.forEach(function (btn) {

                    if (btn.contains(event.target)) clickedInsideAny = true;

                });



                if (!clickedInsideAny) {

                    panels.forEach(function (p) { p.style.display = 'none'; });

                    btns.forEach(function (b) { b.classList.remove('active'); });

                }

            });

            // =================================



            $(document).ready(function () {

                $('#puskesmas').select2({});

            });

        </script>

    @endif

@endsection