@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection

@section('style')
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/highcharts-more.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"/>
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

        #btnSummarizeKlaster1:hover, #btnSummarizeKlaster2:hover, #btnSummarizeKlaster3:hover, #btnSummarizeKlaster4:hover, #btnSummarizeKlaster5:hover {

            transform: translateY(-1px);

            box-shadow: 0 4px 14px rgba(102, 126, 234, 0.55) !important;

        }

        #btnSummarizeKlaster1Indikator:hover, #btnSummarizeKlaster2Indikator:hover, #btnSummarizeKlaster3Indikator:hover, #btnSummarizeKlaster4Indikator:hover, #btnSummarizeKlaster5Indikator:hover {

            transform: translateY(-1px);

            box-shadow: 0 4px 14px rgba(45, 158, 95, 0.55) !important;

        }

        #btnSummarizeKlaster1.active, #btnSummarizeKlaster2.active, #btnSummarizeKlaster3.active, #btnSummarizeKlaster4.active, #btnSummarizeKlaster5.active {

            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%) !important;

        }

        #btnSummarizeKlaster1Indikator.active, #btnSummarizeKlaster2Indikator.active, #btnSummarizeKlaster3Indikator.active, #btnSummarizeKlaster4Indikator.active, #btnSummarizeKlaster5Indikator.active {

            background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%) !important;

        }

        /* â”€â”€ Button Detail Puskesmas â”€â”€ */

        .btn-detail-puskesmas {

            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);

            color: #fff !important;

            border: none;

            border-radius: 8px;

            padding: 5px 13px;

            font-size: 0.78rem;

            font-weight: 600;

            letter-spacing: 0.03em;

            box-shadow: 0 3px 10px rgba(17, 153, 142, 0.35);

            transition: transform 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;

            white-space: nowrap;

        }

        .btn-detail-puskesmas:hover {

            transform: translateY(-2px);

            box-shadow: 0 6px 18px rgba(17, 153, 142, 0.5);

            opacity: 0.93;

            color: #fff !important;

        }

        .btn-detail-puskesmas:active {

            transform: translateY(0);

            box-shadow: 0 2px 6px rgba(17, 153, 142, 0.3);

        }

        .btn-detail-puskesmas i {

            font-size: 0.78rem;

        }

        .dashboard-table-scroll {

            height: 500px;

            overflow: auto;

            overscroll-behavior: contain;

            -webkit-overflow-scrolling: touch;

        }

        #statusPengisianScroll {

            height: 400px;

        }

        .dashboard-table-scroll thead th {

            position: sticky;

            top: 0;

            z-index: 2;

            background-color: #f6f9fc;

            box-shadow: inset 0 -1px 0 #dee2e6;

        }

    </style>

@endsection

@section('content')

    @include('admin.layouts.headers.without-card')

    @include('admin.dinkes.main.assessment.help_index_performance')

    @include('admin.dinkes.main.assessment.help_index_management')

    @include('admin.dinkes.main.assessment.help_index_puskesmas')

    <div class="container-fluid mt--9">

        <div class="row align-items-center">

            <div class="col-lg-6 col-7">

                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">

                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">

                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>

                        </li>

                        <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>

                    </ol>

                </nav>

            </div>

            <div class="col-12 col-lg-6">
                @if($performancePerRegion->isNotEmpty() || $managementPerRegion->isNotEmpty())
                <div class="d-flex flex-column flex-sm-row justify-content-lg-end align-items-stretch align-items-sm-center" style="gap: 8px;">
                    <a href="javascript:void(0)" onclick="exportFullDashboard()"
                       class="btn btn-sm btn-success m-0">
                        <i class="fas fa-file-excel mr-1"></i> Export Dashboard Excel
                    </a>
                    <a href="{{ route('admin.dashboard.consolidated.export', ['year_filter' => $year, 'type_filter' => $type, 'scope' => 'dinkes', 'region' => $regionId]) }}"
                       class="btn btn-sm btn-danger m-0">
                        <i class="fas fa-file-pdf mr-1"></i> Download Laporan PDF
                    </a>
                </div>
                @endif
            </div>

        </div>

        <div class="row mt-3">

            <div class="col-xl-12 mb-3 mb-xl-0">

                <div class="card shadow">

                    <div class="card-header border-0">

                        <div class="row d-flex align-items-center">

                            <div class="col-12 col-lg-5 mb-3 mb-lg-0">

                                @if($region)

                                    <h3 class="mb-0">{{$title}} {{$region->name}}</h3><small class="mb-0">

                                        Laporan Triwulan {{$type}} -

                                        Tahun {{$year}}

                                    </small>

                                @else

                                    Laporan Tidak Ditemukan

                                @endif

                            </div>

                            <div class="col-12 col-lg-7">

                                <!-- <a href="" class="btn btn-sm btn-primary">See all</a> -->

                                <form action="" method="get">

                                    <div class="row">

                                        @hasanyrole('Kabupaten')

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

                                        @endhasanyrole

                                        @hasanyrole('SuperAdmin')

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

                                        <div class="col-12 col-md-8">

                                            <select name="region" class="form-control select2" id="region"

                                                    style="height: 60px!important;">

                                                @foreach($listRegion as $item)

                                                    <option value="{{$item->id}}"

                                                            @if($regionId == $item->id) selected @endif>

                                                        {{$item->name}}

                                                    </option>

                                                @endforeach

                                            </select>

                                        </div>

                                        @endhasanyrole

                                        <div class="col-12 col-md-4">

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

            {{-- Scorecard --}}

            @if(isset($scorecard))

            <div class="col-12 mt-3 mb-5 mb-xl-0">

                <div class="card card-profile shadow border-0 text-center p-4">

                    <h2 class="mb-1" style="font-weight: 700; color: #172b4d;">Status Validasi Indikator Kab/Kota</h2>

                    <h4 class="text-muted mb-4">{{$region ? $region->name : 'Semua'}} - Laporan {{ $type <= 4 ? 'Triwulan '.$type : ($type == 6 ? 'Tahunan (Berbasis TW 4)' : 'Tahunan') }} {{$year}}</h4>

                    <div class="row text-center mt-3 mb-2">

                        <div class="col-6 col-md-3 mb-3">

                            <h5 class="text-uppercase text-muted mb-2">Jumlah Puskesmas</h5>

                            <h1 class="display-3 font-weight-bold mb-0 text-info">{{ number_format($totalPuskesmas, 0, ',', '.') }}</h1>

                            <p class="text-sm mb-0 text-muted">di {{ $region ? $region->name : 'Semua' }}</p>

                        </div>

                        <div class="col-6 col-md-3 mb-3 border-md-left">

                            <h5 class="text-uppercase text-muted mb-2">Total Indikator</h5>

                            <h1 class="display-3 font-weight-bold mb-0 text-dark">{{ number_format($scorecard['total'], 0, ',', '.') }}</h1>

                            <p class="text-sm mb-0 text-muted">di seluruh Puskesmas</p>

                        </div>

                        <div class="col-6 col-md-2 mb-3 border-md-left">

                            <h5 class="text-uppercase text-muted mb-2">Sudah Tervalidasi</h5>

                            <h1 class="display-3 font-weight-bold mb-0 text-success">{{ number_format($scorecard['validated'], 0, ',', '.') }}</h1>

                            @php

                                $percentVal = $scorecard['total'] > 0 ? round(($scorecard['validated'] / $scorecard['total']) * 100, 1) : 0;

                            @endphp

                            <p class="text-sm mb-0 text-success"><i class="fas fa-check-circle mr-1"></i> {{$percentVal}}% dari total</p>

                        </div>

                        <div class="col-6 col-md-2 mb-3 border-md-left">

                            <h5 class="text-uppercase text-muted mb-2">Harus Direvisi</h5>

                            <h1 class="display-3 font-weight-bold mb-0 text-warning">{{ number_format($scorecard['revised'] ?? 0, 0, ',', '.') }}</h1>

                            @php
                                $percentRevised = $scorecard['total'] > 0 ? round((($scorecard['revised'] ?? 0) / $scorecard['total']) * 100, 1) : 0;
                            @endphp

                            <p class="text-sm mb-0 text-warning"><i class="fas fa-redo mr-1"></i> {{$percentRevised}}% dikembalikan</p>

                        </div>

                        <div class="col-12 col-md-2 mb-3 border-md-left">

                            <h5 class="text-uppercase text-muted mb-2">Belum Tervalidasi</h5>

                            <h1 class="display-3 font-weight-bold mb-0 text-danger">{{ number_format($scorecard['unvalidated'], 0, ',', '.') }}</h1>

                            @php

                                $percentUnval = $scorecard['total'] > 0 ? round(($scorecard['unvalidated'] / $scorecard['total']) * 100, 1) : 0;

                            @endphp

                            <p class="text-sm mb-0 text-danger"><i class="fas fa-exclamation-circle mr-1"></i> {{$percentUnval}}% menunggu</p>

                        </div>

                    </div>

                </div>

            </div>

            @endif

            {{-- ===== SECTION: NILAI AKHIR KABUPATEN/KOTA ===== --}}
            @if(isset($nilaiAkhirKabKota))
            <div class="col-12 mt-4">
                <div class="card shadow border-0" style="border-radius: 16px; overflow: hidden;">
                    <div class="card-header bg-gradient-default text-white border-0 pb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon icon-shape bg-white text-default rounded-circle shadow mr-3" style="width:42px;height:42px;min-width:42px;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-trophy text-warning" style="font-size:18px;"></i>
                            </div>
                            <div>
                                <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;opacity:.75;">Rekapitulasi Kabupaten/Kota</span>
                                <h3 class="mb-0 text-white" style="font-weight:700;">Nilai Akhir Kabupaten / Kota</h3>
                            </div>
                            @php
                                $nak = $nilaiAkhirKabKota;
                                $nakKelompok = $nak['kelompok'] ?? 0;
                                $nakKelompokText = $nak['kelompok_text'] ?? 'Belum Selesai';
                                $nakBadgeClass = $nakKelompok == 1 ? 'badge-success' : ($nakKelompok == 2 ? 'badge-warning' : ($nakKelompok == 3 ? 'badge-danger' : 'badge-secondary'));
                            @endphp
                            <div class="ml-auto text-right">
                                <span class="badge {{ $nakBadgeClass }} badge-lg" style="font-size:13px;padding:8px 16px;border-radius:8px;">
                                    <i class="fas fa-layer-group mr-1"></i>
                                    {{ $nakKelompokText }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card-body pb-3">
                        <div class="row">

                            {{-- Nilai Akhir Manajemen --}}
                            <div class="col-md-5 mb-3">
                                <div class="p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#64748b;">Klaster 1</span>
                                            <h6 class="mb-0 font-weight-bold text-dark">Nilai Akhir Manajemen</h6>
                                        </div>
                                        @php
                                            $mgmtScore = $nak['management_score'] ?? 0;
                                            $mgmtBadge = $mgmtScore == 3 ? 'badge-success' : ($mgmtScore == 2 ? 'badge-warning' : ($mgmtScore == 1 ? 'badge-danger' : 'badge-secondary'));
                                        @endphp
                                        <span class="badge {{ $mgmtBadge }}" style="font-size:11px;padding:5px 10px;">
                                            {{ $nak['management_status'] ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-end mt-1">
                                        <h2 class="mb-0 font-weight-bold text-default" style="font-size:2.2rem;line-height:1;">
                                            {{ number_format($nak['management_validated'] ?? 0, 2) }}
                                        </h2>
                                        <span class="ml-1 text-muted" style="font-size:12px;margin-bottom:4px;">/ 10</span>
                                    </div>
                                    @php $mgmtPct = min(100, (($nak['management_validated'] ?? 0) / 10) * 100); @endphp
                                    <div class="progress mt-2" style="height:8px;border-radius:4px;">
                                        <div class="progress-bar {{ $mgmtScore == 3 ? 'bg-success' : ($mgmtScore == 2 ? 'bg-warning' : 'bg-danger') }}"
                                             style="width:{{ $mgmtPct }}%;border-radius:4px;"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="text-muted">Tervalidasi</small>
                                        <small class="text-muted">SA: <strong>{{ number_format($nak['management_sa'] ?? 0, 2) }}</strong></small>
                                    </div>
                                </div>
                            </div>

                            {{-- Nilai Akhir Cakupan Kegiatan --}}
                            <div class="col-md-5 mb-3">
                                <div class="p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#64748b;">Klaster 2 s/d Lintas Klaster</span>
                                            <h6 class="mb-0 font-weight-bold text-dark">Nilai Akhir Cakupan Kegiatan</h6>
                                        </div>
                                        @php
                                            $perfScore = $nak['performance_score'] ?? 0;
                                            $perfBadge = $perfScore == 3 ? 'badge-success' : ($perfScore == 2 ? 'badge-warning' : ($perfScore == 1 ? 'badge-danger' : 'badge-secondary'));
                                        @endphp
                                        <span class="badge {{ $perfBadge }}" style="font-size:11px;padding:5px 10px;">
                                            {{ $nak['performance_status'] ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-end mt-1">
                                        <h2 class="mb-0 font-weight-bold text-primary" style="font-size:2.2rem;line-height:1;">
                                            {{ number_format($nak['performance_validated'] ?? 0, 2) }}
                                        </h2>
                                        <span class="ml-1 text-muted" style="font-size:12px;margin-bottom:4px;">%</span>
                                    </div>
                                    @php $perfPct = min(100, $nak['performance_validated'] ?? 0); @endphp
                                    <div class="progress mt-2" style="height:8px;border-radius:4px;">
                                        <div class="progress-bar {{ $perfScore == 3 ? 'bg-success' : ($perfScore == 2 ? 'bg-warning' : 'bg-danger') }}"
                                             style="width:{{ $perfPct }}%;border-radius:4px;"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="text-muted">Tervalidasi (rata-rata se-Kab/Kota)</small>
                                        <small class="text-muted">SA: <strong>{{ number_format($nak['performance_sa'] ?? 0, 2) }}%</strong></small>
                                    </div>
                                </div>
                            </div>

                            {{-- Info Puskesmas Terhitung --}}
                            <div class="col-md-2 mb-3">
                                <div class="p-3 rounded text-center" style="background:#f8fafc;border:1px solid #e2e8f0;height:100%;display:flex;flex-direction:column;justify-content:center;">
                                    <i class="fas fa-hospital text-info mb-2" style="font-size:28px;"></i>
                                    <h4 class="mb-0 font-weight-bold text-info">{{ $nak['pusk_validated_count'] ?? 0 }}</h4>
                                    <small class="text-muted">Puskesmas<br>Tervalidasi</small>
                                    <hr class="my-2">
                                    <h4 class="mb-0 font-weight-bold text-dark">{{ $nak['total_puskesmas'] ?? 0 }}</h4>
                                    <small class="text-muted">Total<br>Puskesmas</small>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- ===== SECTION: TREN TRIWULAN & RANKING PUSKESMAS ===== --}}

            @if(isset($scorecard))

             <div class="col-12 mt-4">

                 <div class="row">

                      {{-- 1. Grafik Tren Nilai Manajemen (col-lg-6) --}}

                      <div class="col-lg-6 col-12 mb-4">

                          <div class="card shadow border-0" style="border-radius: 16px; height: 100%; overflow: hidden;">

                              <div class="card-header bg-white border-0 pb-0 pt-4 px-4">

                                  <div class="d-flex justify-content-between align-items-center">

                                      <div>

                                          <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #4299e1;">Klaster 1</span>

                                          <h4 class="mb-0 font-weight-bold" style="color: #2d3748;">Tren Nilai Manajemen Puskesmas</h4>

                                          <small class="text-muted">Skala 0 - 10 (Triwulan 1 - 4 Tahun {{ $year }})</small>

                                      </div>

                                      <span class="badge badge-primary px-3 py-2" style="border-radius: 12px; font-size: 11px;">TW 1 - 4</span>

                                  </div>

                              </div>

                              <div class="card-body px-3 pb-3">

                                  <div id="dinkesTrendChart" style="height: 380px;"></div>

                              </div>

                          </div>

                      </div>

                      {{-- 2. Grafik Tren Nilai Cakupan Kegiatan (col-lg-6) --}}

                      <div class="col-lg-6 col-12 mb-4">

                          <div class="card shadow border-0" style="border-radius: 16px; height: 100%; overflow: hidden;">

                              <div class="card-header bg-white border-0 pb-0 pt-4 px-4">

                                  <div class="d-flex justify-content-between align-items-center">

                                      <div>

                                          <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #38a169;">Klaster 2 - 5 / Kinerja</span>

                                          <h4 class="mb-0 font-weight-bold" style="color: #2d3748;">Tren Cakupan Kegiatan Puskesmas</h4>

                                          <small class="text-muted">Persentase Capaian % (Triwulan 1 - 4 Tahun {{ $year }})</small>

                                      </div>

                                      <span class="badge badge-success px-3 py-2" style="border-radius: 12px; font-size: 11px;">TW 1 - 4</span>

                                  </div>

                              </div>

                              <div class="card-body px-3 pb-3">

                                  <div id="dinkesPerformanceTrendChart" style="height: 380px;"></div>

                              </div>

                          </div>

                      </div>

                 </div>{{-- end .row (trend chart row) --}}

             </div>{{-- end .col-12 mt-4 --}}

             {{-- KLASEMEN SELURUH PUSKESMAS PER KLASTER & KESELURUHAN --}}
             <div class="row mt-3">
                 <div class="col-12 mb-4">
                     <div class="card shadow border-0" style="border-radius: 16px;">
                         <div class="card-header bg-white border-0 pb-0 pt-4 px-4">
                             <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #a0aec0;">Peringkat Capaian</span>
                             <h3 class="mb-1" style="color: #2d3748; font-weight: 700;">Klasemen Puskesmas Per Klaster &amp; Keseluruhan</h3>
                             <small class="text-muted">Berdasarkan data {{ $type <= 4 ? 'Triwulan '.$type : ($type == 6 ? 'Tahunan (Berbasis TW 4)' : 'Tahunan') }} {{ $year }} &bull; Menampilkan seluruh {{ count($top10Overall ?? []) }} Puskesmas</small>

                             {{-- Nav Tabs --}}
                             <ul class="nav nav-tabs mt-3" id="top10ClusterTabs" role="tablist" style="border-bottom: 2px solid #e2e8f0;">
                                 <li class="nav-item">
                                     <a class="nav-link active font-weight-bold" id="tab-overall-link" data-toggle="tab" href="#tab-overall" role="tab" style="font-size: 13px;">
                                         <i class="fas fa-trophy mr-1" style="color:#f6ad55;"></i> Rekap Keseluruhan
                                     </a>
                                 </li>
                                 <li class="nav-item">
                                     <a class="nav-link font-weight-bold" id="tab-c1-link" data-toggle="tab" href="#tab-c1" role="tab" style="font-size: 13px;">
                                         <i class="fas fa-cogs mr-1" style="color:#4299e1;"></i> Klaster 1
                                     </a>
                                 </li>
                                 <li class="nav-item">
                                     <a class="nav-link font-weight-bold" id="tab-c2-link" data-toggle="tab" href="#tab-c2" role="tab" style="font-size: 13px;">
                                         <i class="fas fa-baby mr-1" style="color:#68d391;"></i> Klaster 2
                                     </a>
                                 </li>
                                 <li class="nav-item">
                                     <a class="nav-link font-weight-bold" id="tab-c3-link" data-toggle="tab" href="#tab-c3" role="tab" style="font-size: 13px;">
                                         <i class="fas fa-heartbeat mr-1" style="color:#ed64a6;"></i> Klaster 3
                                     </a>
                                 </li>
                                 <li class="nav-item">
                                     <a class="nav-link font-weight-bold" id="tab-c4-link" data-toggle="tab" href="#tab-c4" role="tab" style="font-size: 13px;">
                                         <i class="fas fa-disease mr-1" style="color:#b794f4;"></i> Klaster 4
                                     </a>
                                 </li>
                                 <li class="nav-item">
                                     <a class="nav-link font-weight-bold" id="tab-c5-link" data-toggle="tab" href="#tab-c5" role="tab" style="font-size: 13px;">
                                         <i class="fas fa-hand-holding-heart mr-1" style="color:#f6ad55;"></i> Klaster 5
                                     </a>
                                 </li>
                             </ul>
                         </div>

                         <div class="card-body px-4 pt-3" id="top10ClusterTabContent">
                             <div class="tab-content">

                                 {{-- ===== TAB: REKAP KESELURUHAN ===== --}}
                                 <div class="tab-pane fade show active" id="tab-overall" role="tabpanel">
                                     <div class="table-responsive dashboard-table-scroll" style="height: auto; max-height: 560px;">
                                         <table class="table table-hover align-middle mb-0" style="font-size: 13px; border-collapse: separate; border-spacing: 0;">
                                             <thead>
                                                 <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                                                     <th class="text-center py-3" style="width: 60px; color: #4a5568; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Rank</th>
                                                     <th class="py-3" style="min-width: 200px; color: #4a5568; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Nama Puskesmas</th>
                                                     <th class="text-center py-3" style="min-width: 110px;">
                                                         <span class="badge badge-pill px-2 py-1" style="background: #ebf8ff; color: #2b6cb0; font-size: 11px; font-weight: 700;">Klaster 1</span>
                                                         <div class="text-muted" style="font-size: 10px; margin-top: 2px; font-weight: 600;">Manajemen (0-10)</div>
                                                     </th>
                                                     <th class="text-center py-3" style="min-width: 105px;">
                                                         <span class="badge badge-pill px-2 py-1" style="background: #f0fff4; color: #276749; font-size: 11px; font-weight: 700;">Klaster 2</span>
                                                         <div class="text-muted" style="font-size: 10px; margin-top: 2px; font-weight: 600;">Usia Prod & Lansia</div>
                                                     </th>
                                                     <th class="text-center py-3" style="min-width: 105px;">
                                                         <span class="badge badge-pill px-2 py-1" style="background: #fff5f7; color: #b83280; font-size: 11px; font-weight: 700;">Klaster 3</span>
                                                         <div class="text-muted" style="font-size: 10px; margin-top: 2px; font-weight: 600;">Perempuan & Anak</div>
                                                     </th>
                                                     <th class="text-center py-3" style="min-width: 105px;">
                                                         <span class="badge badge-pill px-2 py-1" style="background: #faf5ff; color: #6b46c1; font-size: 11px; font-weight: 700;">Klaster 4</span>
                                                         <div class="text-muted" style="font-size: 10px; margin-top: 2px; font-weight: 600;">Penyakit Menular</div>
                                                     </th>
                                                     <th class="text-center py-3" style="min-width: 105px;">
                                                         <span class="badge badge-pill px-2 py-1" style="background: #fffaf0; color: #c05621; font-size: 11px; font-weight: 700;">Klaster 5</span>
                                                         <div class="text-muted" style="font-size: 10px; margin-top: 2px; font-weight: 600;">Lintas Klaster</div>
                                                     </th>
                                                     <th class="text-center py-3" style="min-width: 125px; background: #fffaf0; border-left: 2px solid #feebc8;">
                                                         <span class="badge badge-pill px-2 py-1" style="background: #dd6b20; color: #fff; font-size: 11px; font-weight: 700;">Nilai Akhir</span>
                                                         <div class="text-muted" style="font-size: 10px; margin-top: 2px; font-weight: 600;">Rata-rata Capaian</div>
                                                     </th>
                                                 </tr>
                                             </thead>
                                             <tbody>
                                                 @forelse($top10Overall as $i => $item)
                                                     @php
                                                         $bgRow = $i == 0 ? 'background: #fffdf5;' : ($i == 1 ? 'background: #fbfcfe;' : ($i == 2 ? 'background: #f8fff9;' : ''));
                                                         $badgeColors = ['#f6ad55', '#a0aec0', '#d69e2e'];
                                                         $rankBadges  = [
                                                             0 => ['bg' => '#fffaf0', 'border' => '#fbd38d', 'color' => '#c05621', 'icon' => 'fas fa-trophy'],
                                                             1 => ['bg' => '#f7fafc', 'border' => '#cbd5e0', 'color' => '#4a5568', 'icon' => 'fas fa-medal'],
                                                             2 => ['bg' => '#fffff0', 'border' => '#fefcbf', 'color' => '#975a16', 'icon' => 'fas fa-award']
                                                         ];
                                                     @endphp
                                                     <tr style="{{ $bgRow }} border-bottom: 1px solid #edf2f7;">
                                                         <td class="text-center py-3 align-middle">
                                                             @if($i < 3)
                                                                 <div class="d-inline-flex align-items-center justify-content-center"
                                                                      style="width: 32px; height: 32px; border-radius: 8px; background: {{ $rankBadges[$i]['bg'] }}; border: 1.5px solid {{ $rankBadges[$i]['border'] }}; color: {{ $rankBadges[$i]['color'] }}; font-weight: 800; font-size: 12px;">
                                                                     <i class="{{ $rankBadges[$i]['icon'] }}"></i>
                                                                 </div>
                                                             @else
                                                                 <div class="d-inline-flex align-items-center justify-content-center"
                                                                      style="width: 28px; height: 28px; border-radius: 6px; background: #edf2f7; color: #718096; font-weight: 700; font-size: 12px;">
                                                                     {{ $i + 1 }}
                                                                 </div>
                                                             @endif
                                                         </td>
                                                         <td class="py-3 align-middle">
                                                             <div class="font-weight-bold text-dark" style="font-size: 13.5px; line-height: 1.3;">
                                                                 {{ $item['name'] }}
                                                             </div>
                                                             <div class="d-flex align-items-center mt-1">
                                                                @php
                                                                    $kat = $item['kategori'] ?? null;
                                                                    $badgeStyle = 'background: #edf2f7; color: #718096;';
                                                                    if ($kat === 'Baik') {
                                                                        $badgeStyle = 'background: #def7ec; color: #03543f;';
                                                                    } elseif ($kat === 'Cukup') {
                                                                        $badgeStyle = 'background: #feecdc; color: #92400e;';
                                                                    } elseif ($kat === 'Kurang') {
                                                                        $badgeStyle = 'background: #fde8e8; color: #9b1c1c;';
                                                                    }
                                                                @endphp
                                                                @if($kat && $kat !== '-')
                                                                    <span class="badge badge-pill mr-1 px-2 py-0" style="{{ $badgeStyle }} font-size: 10px; font-weight: 700;">
                                                                        Kategori {{ $kat }}
                                                                    </span>
                                                                @endif
                                                                <small class="text-muted" style="font-size: 10.5px;">
                                                                    Puskesmas Terakreditasi
                                                                </small>
                                                            </div>
                                                         </td>
                                                         {{-- Klaster 1 --}}
                                                         <td class="text-center py-3 align-middle">
                                                             @php $c1 = $item['mgmt_score'] ?? 0; @endphp
                                                             <div class="font-weight-bold" style="color: #2b6cb0; font-size: 13px;">
                                                                 {{ number_format($c1, 2) }}
                                                             </div>
                                                             <div class="progress mt-1" style="height: 5px; background: #edf2f7; border-radius: 4px; max-width: 80px; margin: 0 auto;">
                                                                 <div class="progress-bar" style="width: {{ min($c1 * 10, 100) }}%; background: linear-gradient(90deg, #4299e1, #63b3ed); border-radius: 4px;"></div>
                                                             </div>
                                                         </td>
                                                         {{-- Klaster 2 --}}
                                                         <td class="text-center py-3 align-middle">
                                                             @php $c2 = $item['c2_score'] ?? 0; @endphp
                                                             <div class="font-weight-bold" style="color: #276749; font-size: 13px;">
                                                                 {{ number_format($c2, 1) }}%
                                                             </div>
                                                             <div class="progress mt-1" style="height: 5px; background: #edf2f7; border-radius: 4px; max-width: 80px; margin: 0 auto;">
                                                                 <div class="progress-bar" style="width: {{ min($c2, 100) }}%; background: linear-gradient(90deg, #38a169, #68d391); border-radius: 4px;"></div>
                                                             </div>
                                                         </td>
                                                         {{-- Klaster 3 --}}
                                                         <td class="text-center py-3 align-middle">
                                                             @php $c3 = $item['c3_score'] ?? 0; @endphp
                                                             <div class="font-weight-bold" style="color: #b83280; font-size: 13px;">
                                                                 {{ number_format($c3, 1) }}%
                                                             </div>
                                                             <div class="progress mt-1" style="height: 5px; background: #edf2f7; border-radius: 4px; max-width: 80px; margin: 0 auto;">
                                                                 <div class="progress-bar" style="width: {{ min($c3, 100) }}%; background: linear-gradient(90deg, #ed64a6, #f687b3); border-radius: 4px;"></div>
                                                             </div>
                                                         </td>
                                                         {{-- Klaster 4 --}}
                                                         <td class="text-center py-3 align-middle">
                                                             @php $c4 = $item['c4_score'] ?? 0; @endphp
                                                             <div class="font-weight-bold" style="color: #6b46c1; font-size: 13px;">
                                                                 {{ number_format($c4, 1) }}%
                                                             </div>
                                                             <div class="progress mt-1" style="height: 5px; background: #edf2f7; border-radius: 4px; max-width: 80px; margin: 0 auto;">
                                                                 <div class="progress-bar" style="width: {{ min($c4, 100) }}%; background: linear-gradient(90deg, #805ad5, #b794f4); border-radius: 4px;"></div>
                                                             </div>
                                                         </td>
                                                         {{-- Klaster 5 --}}
                                                         <td class="text-center py-3 align-middle">
                                                             @php $c5 = $item['c5_score'] ?? 0; @endphp
                                                             <div class="font-weight-bold" style="color: #c05621; font-size: 13px;">
                                                                 {{ number_format($c5, 1) }}%
                                                             </div>
                                                             <div class="progress mt-1" style="height: 5px; background: #edf2f7; border-radius: 4px; max-width: 80px; margin: 0 auto;">
                                                                 <div class="progress-bar" style="width: {{ min($c5, 100) }}%; background: linear-gradient(90deg, #dd6b20, #f6ad55); border-radius: 4px;"></div>
                                                             </div>
                                                         </td>
                                                         {{-- Rata-rata Keseluruhan --}}
                                                         <td class="text-center py-3 align-middle" style="background: #fffaf0; border-left: 2px solid #feebc8;">
                                                             @php $sc = $item['score'] ?? 0; @endphp
                                                             <div class="font-weight-bold" style="font-size: 14.5px; color: #c05621;">
                                                                 {{ number_format($sc, 1) }}%
                                                             </div>
                                                             <div class="progress mt-1" style="height: 6px; background: #feebc8; border-radius: 4px; max-width: 90px; margin: 0 auto;">
                                                                 <div class="progress-bar" style="width: {{ min($sc, 100) }}%; background: linear-gradient(90deg, #dd6b20, #f6ad55); border-radius: 4px;"></div>
                                                             </div>
                                                         </td>
                                                     </tr>
                                                 @empty
                                                     <tr>
                                                         <td colspan="8" class="text-center text-muted py-5">
                                                             <i class="fas fa-inbox fa-2x mb-2 text-gray-300 d-block"></i>
                                                             Belum ada data capaian puskesmas untuk periode ini
                                                         </td>
                                                     </tr>
                                                 @endforelse
                                             </tbody>
                                         </table>
                                     </div>
                                 </div>

                                 {{-- ===== MACRO: rank list tabs for Klaster 1-5 ===== --}}
                                 @php
                                     $clusterTabs = [
                                         'tab-c1' => ['label'=>'Klaster 1 – Manajemen',  'data'=>$top10Cluster1 ?? [], 'scale'=>'10', 'unit'=>'', 'color'=>'linear-gradient(90deg,#4299e1,#63b3ed)', 'textColor'=>'#2b6cb0'],
                                         'tab-c2' => ['label'=>'Klaster 2 – Usia Produktif & Lansia',  'data'=>$top10Cluster2 ?? [], 'scale'=>'100','unit'=>'%','color'=>'linear-gradient(90deg,#38a169,#68d391)','textColor'=>'#276749'],
                                         'tab-c3' => ['label'=>'Klaster 3 – Kesehatan Perempuan & Anak','data'=>$top10Cluster3 ?? [], 'scale'=>'100','unit'=>'%','color'=>'linear-gradient(90deg,#d53f8c,#f687b3)','textColor'=>'#b83280'],
                                         'tab-c4' => ['label'=>'Klaster 4 – Penyakit Menular',  'data'=>$top10Cluster4 ?? [], 'scale'=>'100','unit'=>'%','color'=>'linear-gradient(90deg,#805ad5,#b794f4)','textColor'=>'#6b46c1'],
                                         'tab-c5' => ['label'=>'Klaster 5 – Lintas Klaster',   'data'=>$top10Cluster5 ?? [], 'scale'=>'100','unit'=>'%','color'=>'linear-gradient(90deg,#dd6b20,#f6ad55)','textColor'=>'#c05621'],
                                     ];
                                 @endphp

                                 @foreach($clusterTabs as $tabId => $tabCfg)
                                     <div class="tab-pane fade" id="{{ $tabId }}" role="tabpanel">
                                         <div class="px-1 py-2">
                                             <p class="text-muted mb-3" style="font-size:12px;">
                                                 <i class="fas fa-info-circle mr-1"></i>
                                                 {{ $tabCfg['label'] }}
                                                 @if($tabCfg['scale'] == '10')
                                                     — Nilai skala 0–10
                                                 @else
                                                     — Capaian dalam persen (%)
                                                 @endif
                                             </p>
                                             <div class="row" style="max-height: 540px; overflow-y: auto; padding-right: 4px;">
                                                 @forelse($tabCfg['data'] as $idx => $rItem)
                                                     @php
                                                         $sc = $rItem['score'] ?? 0;
                                                         $barWidth = $tabCfg['scale'] == '10' ? min($sc * 10, 100) : min($sc, 100);
                                                         $rankBg    = $idx==0 ? '#fff3cd' : ($idx==1 ? '#e2e8f0' : ($idx==2 ? '#f0fff4' : '#f7fafc'));
                                                         $rankColor = $idx==0 ? '#b7791f' : ($idx==1 ? '#4a5568' : ($idx==2 ? '#22543d' : '#718096'));
                                                         $rankBorder= $idx==0 ? '#fbe380' : ($idx==1 ? '#cbd5e0' : ($idx==2 ? '#c6f6d5' : '#e2e8f0'));
                                                     @endphp
                                                     <div class="col-md-6 col-lg-4 mb-3">
                                                         <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px; box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                                                             <div class="d-flex align-items-center">
                                                                 {{-- Rank badge --}}
                                                                 <div class="d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                                                      style="width:34px; height:34px; border-radius:9px; font-weight:800; font-size:14px;
                                                                             background:{{ $rankBg }}; color:{{ $rankColor }}; border:1px solid {{ $rankBorder }};">
                                                                     {{ $idx + 1 }}
                                                                 </div>
                                                                 {{-- Name + bar --}}
                                                                 <div class="flex-grow-1" style="min-width:0;">
                                                                     <div class="d-flex justify-content-between align-items-center mb-1">
                                                                         <span class="font-weight-bold text-dark text-truncate" style="font-size:12px; max-width:140px;" title="{{ $rItem['name'] }}">
                                                                             {{ $rItem['name'] }}
                                                                         </span>
                                                                         <span class="font-weight-bold ml-1 flex-shrink-0" style="font-size:13px; color:{{ $tabCfg['textColor'] }};">
                                                                             {{ number_format($sc, $tabCfg['scale']=='10' ? 2 : 1) }}{{ $tabCfg['unit'] }}
                                                                         </span>
                                                                     </div>
                                                                     <div style="background:#edf2f7; border-radius:10px; height:6px; overflow:hidden;">
                                                                         <div style="width:{{ $barWidth }}%; background:{{ $tabCfg['color'] }}; height:100%; border-radius:10px; transition:width .5s;"></div>
                                                                     </div>
                                                                 </div>
                                                             </div>
                                                         </div>
                                                     </div>
                                                 @empty
                                                     <div class="col-12 text-center text-muted py-4">Belum ada data peringkat untuk klaster ini</div>
                                                 @endforelse
                                             </div>
                                         </div>
                                     </div>
                                 @endforeach

                             </div>{{-- end tab-content --}}
                         </div>{{-- end card-body --}}
                     </div>{{-- end card --}}
                 </div>{{-- end col-12 --}}
             </div>{{-- end row Top 10 --}}

             @endif

            {{--            PIE KELOMPOK--}}

            <div class="col-12 col-md-6 mb-5 mb-xl-0 mt-3">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Kelompok Puskesmas Self Assessment </h3>

                            </div>

                        </div>

                    </div>

                    <div class="px-3">

                        <figure class="highcharts-figure">

                            <div id="pie7"></div>

                        </figure>

                    </div>

                    <table class="table align-items-center table-flush" id="book-table">

                        <thead class="thead-light text-center">

                        <tr>

                            <th scope="col">No</th>

                            <th scope="col">Kelompok</th>

                            <th scope="col">Jumlah</th>

                        </tr>

                        </thead>

                        <tbody>

                        <tr>

                            <td class="text-center">1</td>

                            <td>Kelompok 1: Baik</td>

                            <td class="text-center">{{ $statusFilled['kelompok1_sa'] }}</td>

                        </tr>

                        <tr>

                            <td class="text-center">2</td>

                            <td>Kelompok 2: Cukup</td>

                            <td class="text-center">{{ $statusFilled['kelompok2_sa'] }}</td>

                        </tr>

                        <tr>

                            <td class="text-center">3</td>

                            <td>Kelompok 3: Kurang</td>

                            <td class="text-center">{{ $statusFilled['kelompok3_sa'] }}</td>

                        </tr>

                        <tr>

                            <td class="text-center">4</td>

                            <td>Belum Selesai</td>

                            <td class="text-center">{{ $statusFilled['kelompok0_sa'] }}</td>

                        </tr>

                        </tbody>

                        <tfoot>

                        <tr>

                            <td class="text-center fw-bolder" colspan="2">Total</td>

                            <td class="text-center">{{ $statusFilled['kelompok0_sa']+$statusFilled['kelompok1_sa']+$statusFilled['kelompok2_sa']+$statusFilled['kelompok3_sa'] }}</td>

                        </tr>

                        </tfoot>

                    </table>

                </div>

            </div>

            <div class="col-12 col-md-6 mb-5 mb-xl-0 mt-3">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Kelompok Puskesmas Tervalidasi </h3>

                            </div>

                        </div>

                    </div>

                    <div class="px-3">

                        <figure class="highcharts-figure">

                            <div id="pie8"></div>

                        </figure>

                    </div>

                    <table class="table align-items-center table-flush" id="book-table">

                        <thead class="thead-light text-center">

                        <tr>

                            <th scope="col">No</th>

                            <th scope="col">Kelompok</th>

                            <th scope="col">Jumlah</th>

                        </tr>

                        </thead>

                        <tbody>

                        <tr>

                            <td class="text-center">1</td>

                            <td>Kelompok 1: Baik</td>

                            <td class="text-center">{{ $statusFilled['kelompok1'] }}</td>

                        </tr>

                        <tr>

                            <td class="text-center">2</td>

                            <td>Kelompok 2: Cukup</td>

                            <td class="text-center">{{ $statusFilled['kelompok2'] }}</td>

                        </tr>

                        <tr>

                            <td class="text-center">3</td>

                            <td>Kelompok 3: Kurang</td>

                            <td class="text-center">{{ $statusFilled['kelompok3'] }}</td>

                        </tr>

                        <tr>

                            <td class="text-center">4</td>

                            <td>Belum Selesai</td>

                            <td class="text-center">{{ $statusFilled['kelompok0'] }}</td>

                        </tr>

                        </tbody>

                        <tfoot>

                        <tr>

                            <td class="text-center fw-bolder" colspan="2">Total</td>

                            <td class="text-center">{{ $statusFilled['kelompok0']+$statusFilled['kelompok1']+$statusFilled['kelompok2']+$statusFilled['kelompok3'] }}</td>

                        </tr>

                        </tfoot>

                    </table>

                </div>

            </div>

            {{--            PIE SELF ASSESSMENT--}}

            <div class="col-12 col-md-4 mb-5 mb-xl-0 mt-3">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Persentase Self

                                    Assessment Puskemas </h3><small class="mb-0">Selesai Self

                                    Assessment</small>

                            </div>

                        </div>

                    </div>

                    <div class="px-3">

                        <figure class="highcharts-figure">

                            <div id="pie"></div>

                        </figure>

                    </div>

                </div>

            </div>

            <div class="col-12 col-md-4 mb-5 mb-xl-0 mt-3">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Persentase Self

                                    Assessment Puskemas </h3><small class="mb-0">Selesai Pengisian

                                    Penilaian Cakupan Kegiatan Self

                                    Assessment</small>

                            </div>

                        </div>

                    </div>

                    <div class="px-3">

                        <figure class="highcharts-figure">

                            <div id="pie2"></div>

                        </figure>

                    </div>

                </div>

            </div>

            <div class="col-12 col-md-4 mb-5 mb-xl-0 mt-3">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Persentase Self

                                    Assessment Puskemas </h3><small class="mb-0">Selesai Pengisian

                                    Penilaian Management Self

                                    Assessment</small>

                            </div>

                        </div>

                    </div>

                    <div class="px-3">

                        <figure class="highcharts-figure">

                            <div id="pie3"></div>

                        </figure>

                    </div>

                </div>

            </div>

            {{--            PIE TERVALIDASI--}}

            <div class="col-12 col-md-4 mb-5 mb-xl-0 mt-3">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Persentase Puskesmas Tervalidasi </h3><small class="mb-0">Selesai

                                    Tervalidasi</small>

                            </div>

                        </div>

                    </div>

                    <div class="px-3">

                        <figure class="highcharts-figure">

                            <div id="pie4"></div>

                        </figure>

                    </div>

                </div>

            </div>

            <div class="col-12 col-md-4 mb-5 mb-xl-0 mt-3">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Persentase Puskesmas Tervalidasi </h3><small class="mb-0">Selesai

                                    Pengisian

                                    Penilaian Cakupan Kegiatan Tervalidasi</small>

                            </div>

                        </div>

                    </div>

                    <div class="px-3">

                        <figure class="highcharts-figure">

                            <div id="pie5"></div>

                        </figure>

                    </div>

                </div>

            </div>

            <div class="col-12 col-md-4 mb-5 mb-xl-0 mt-3">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Persentase Puskesmas Tervalidasi </h3><small class="mb-0">Selesai

                                    Pengisian

                                    Penilaian Management Tervalidasi</small>

                            </div>

                        </div>

                    </div>

                    <div class="px-3">

                        <figure class="highcharts-figure">

                            <div id="pie6"></div>

                        </figure>

                    </div>

                </div>

            </div>

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Detail Status Pengisian Puskesmas</h3><small class="mb-0">Kabupaten

                                    apa</small>

                            </div>

                            <div class="col text-right d-flex align-items-center justify-content-end" style="gap: 8px; position: relative;">

                                <a href="javascript:void(0)" onclick="_actions.exportExcel('#statusPengisianTable', 'Status_Pengisian_Puskesmas')"

                                   class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"

                                   title="Export Excel"><i class="fas fa-file-excel"></i></a>

                                <a href="javascript:void(0)" onclick="_actions.print('#statusPengisianTable')"

                                   class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF"><i class="fas fa-file-pdf"></i></a>

                            </div>

                        </div>

                    </div>

                    <div class="table-responsive dashboard-table-scroll" id="statusPengisianScroll">

                        <table class="table align-items-center table-flush" id="statusPengisianTable">

                            <thead class="thead-light text-center">

                            <tr>

                                <th scope="col">No</th>

                                <th scope="col" class="text-left">Puskesmas - <br>Daerah - ID</th>

                                <th scope="col">Nilai Cakupan <br> Kegiatan SA</th>

                                <th scope="col">Nilai Management <br> SA</th>

                                <th scope="col">Kelompok Puskesmas <br> SA</th>

                                <th scope="col">Nilai Cakupan <br> Kegiatan Tervalidasi</th>

                                <th scope="col">Nilai Management <br> Tervalidasi</th>

                                <th scope="col">Kelompok Puskesmas <br> Tervalidasi</th>

                                <th scope="col">Detail</th>

                            </tr>

                            </thead>

                            @foreach($statusFilled['table'] as $key => $item)

                                @php

                                    $var = 0;

                                @endphp

                                <tr>

                                    <td>{{$key+1}}</td>

                                    <td>{{$item['name']}} <br>

                                        <span class="font-weight-normal">{{$item['region']}}</span> <br>

                                        ID {{$item['assessment_id']}}

                                    </td>

                                    <td class="text-center">

                                        <div class="row">

                                            <div class="col-12 col-md-4 pl-0">

                                                <div

                                                    class="d-flex justify-content-center justify-content-md-start align-items-center">

                                                    {{ $item['performance_sa'] != 0 ? $item['performance_sa'].'%' : '' }}

                                                    @if($item['score_performance_sa'] == 3)

                                                        <span class="badge badge-success ml-1">Baik</span>

                                                    @elseif($item['score_performance_sa'] == 2)

                                                        <span class="badge badge-warning ml-1">Cukup</span>

                                                    @elseif($item['score_performance_sa'] == 1)

                                                        <span class="badge badge-danger ml-1">Kurang</span>

                                                    @else

                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    <td class="text-center">

                                        <div class="row mt-1">

                                            <div class="col-12 col-md-4 pl-0">

                                                <div

                                                    class="d-flex justify-content-center justify-content-md-start align-items-center">

                                                    {{ $item['management_sa'] != 0 ? $item['management_sa'] : '' }}

                                                    @if($item['score_management_sa'] == 3)

                                                        <span class="badge badge-success ml-1">Baik</span>

                                                    @elseif($item['score_management_sa'] == 2)

                                                        <span class="badge badge-warning ml-1">Cukup</span>

                                                    @elseif($item['score_management_sa'] == 1)

                                                        <span class="badge badge-danger ml-1">Kurang</span>

                                                    @else

                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    <td class="text-center">

                                        <div class="row mt-1">

                                            <div class="col-12 col-md-4 pl-0">

                                                <div

                                                    class="d-flex justify-content-center justify-content-md-start align-items-center">

                                                    @if($item['kelompok_sa'] == 1)

                                                        <span

                                                            class="badge badge-success ml-1">Puskesmas Kelompok 1: <br>Baik</span>

                                                    @elseif($item['kelompok_sa'] == 2)

                                                        <span

                                                            class="badge badge-warning ml-1">Puskesmas Kelompok 2: <br>Cukup</span>

                                                    @elseif($item['kelompok_sa'] == 3)

                                                        <span class="badge badge-danger ml-1">Puskesmas Kelompok 3: <br>Kurang</span>

                                                    @else

                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    <td class="text-center">

                                        <div class="row">

                                            <div class="col-12 col-md-4 pl-0">

                                                <div

                                                    class="d-flex justify-content-center justify-content-md-start align-items-center">

                                                    {{ $item['performance'] != 0 ? $item['performance'].'%' : '' }}

                                                    @if($item['score_performance'] == 3)

                                                        <span class="badge badge-success ml-1">Baik</span>

                                                    @elseif($item['score_performance'] == 2)

                                                        <span class="badge badge-warning ml-1">Cukup</span>

                                                    @elseif($item['score_performance'] == 1)

                                                        <span class="badge badge-danger ml-1">Kurang</span>

                                                    @else

                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    <td class="text-center">

                                        <div class="row mt-1">

                                            <div class="col-12 col-md-4 pl-0">

                                                <div

                                                    class="d-flex justify-content-center justify-content-md-start align-items-center">

                                                    {{ $item['management'] != 0 ? $item['management'] : '' }}

                                                    @if($item['score_management'] == 3)

                                                        <span class="badge badge-success ml-1">Baik</span>

                                                    @elseif($item['score_management'] == 2)

                                                        <span class="badge badge-warning ml-1">Cukup</span>

                                                    @elseif($item['score_management'] == 1)

                                                        <span class="badge badge-danger ml-1">Kurang</span>

                                                    @else

                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    <td class="text-center">

                                        <div class="row mt-1">

                                            <div class="col-12 col-md-4 pl-0">

                                                <div

                                                    class="d-flex justify-content-center justify-content-md-start align-items-center">

                                                    @if($item['kelompok'] == 1)

                                                        <span

                                                            class="badge badge-success ml-1">Puskesmas Kelompok 1: <br>Baik</span>

                                                    @elseif($item['kelompok'] == 2)

                                                        <span

                                                            class="badge badge-warning ml-1">Puskesmas Kelompok 2: <br>Cukup</span>

                                                    @elseif($item['kelompok'] == 3)

                                                        <span class="badge badge-danger ml-1">Puskesmas Kelompok 3: <br>Kurang</span>

                                                    @else

                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    <td class="text-center">

                                        <a href="{{ route('admin.main.dashboard.all', [

                                                'year_filter'  => $year,

                                                'type_filter'  => $type,

                                                'puskesmas'    => $item['puskesmas_id'],

                                            ]) }}"

                                           class="btn btn-sm btn-detail-puskesmas"

                                           title="Lihat Dashboard {{ $item['name'] }}">

                                            <i class="fas fa-chart-bar mr-1"></i> Detail

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                            {{-- TFOOT: Nilai Akhir Kabupaten/Kota --}}
                            @if(isset($nilaiAkhirKabKota))
                            @php $nak = $nilaiAkhirKabKota; @endphp
                            <tfoot style="background:#f1f5f9;font-weight:bold;border-top:2px solid #cbd5e1;">
                                <tr>
                                    <td colspan="2" class="text-left text-uppercase" style="font-size:11px;letter-spacing:.5px;color:#374151;">
                                        <i class="fas fa-trophy text-warning mr-1"></i>
                                        RATA-RATA / NILAI AKHIR KABUPATEN/KOTA
                                    </td>
                                    {{-- Nilai Cakupan SA --}}
                                    <td class="text-center">
                                        <span>{{ number_format($nak['performance_sa'] ?? 0, 2) }}%</span>
                                    </td>
                                    {{-- Nilai Manajemen SA --}}
                                    <td class="text-center">
                                        <span>{{ number_format($nak['management_sa'] ?? 0, 2) }}</span>
                                    </td>
                                    {{-- Kelompok SA --}}
                                    <td class="text-center">
                                        <span class="badge badge-secondary">SA</span>
                                    </td>
                                    {{-- Nilai Cakupan Tervalidasi --}}
                                    <td class="text-center">
                                        {{ number_format($nak['performance_validated'] ?? 0, 2) }}%
                                        @php $ps = $nak['performance_score'] ?? 0; @endphp
                                        @if($ps == 3)<span class="badge badge-success ml-1">Baik</span>
                                        @elseif($ps == 2)<span class="badge badge-warning ml-1">Cukup</span>
                                        @elseif($ps == 1)<span class="badge badge-danger ml-1">Kurang</span>
                                        @endif
                                    </td>
                                    {{-- Nilai Manajemen Tervalidasi --}}
                                    <td class="text-center">
                                        {{ number_format($nak['management_validated'] ?? 0, 2) }}
                                        @php $ms = $nak['management_score'] ?? 0; @endphp
                                        @if($ms == 3)<span class="badge badge-success ml-1">Baik</span>
                                        @elseif($ms == 2)<span class="badge badge-warning ml-1">Cukup</span>
                                        @elseif($ms == 1)<span class="badge badge-danger ml-1">Kurang</span>
                                        @endif
                                    </td>
                                    {{-- Kelompok Tervalidasi --}}
                                    <td class="text-center">
                                        @php $kk = $nak['kelompok'] ?? 0; @endphp
                                        @if($kk == 1)<span class="badge badge-success">Kelompok 1: Baik</span>
                                        @elseif($kk == 2)<span class="badge badge-warning">Kelompok 2: Cukup</span>
                                        @elseif($kk == 3)<span class="badge badge-danger">Kelompok 3: Kurang</span>
                                        @else<span class="badge badge-secondary">Belum Selesai</span>
                                        @endif
                                    </td>
                                    {{-- Kolom Detail (kosong) --}}
                                    <td></td>
                                </tr>
                            </tfoot>
                            @endif

                            <tbody></tbody>

                        </table>

                    </div>

                </div>

            </div>

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="klaster1">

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

                                        <a href="javascript:void(0)" onclick="_actions.exportExcel('#managementIndikatorTable', 'Klaster1_Per_Kategori')"

                                           class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;" title="Export Excel">

                                            <i class="fas fa-file-excel"></i>

                                        </a>

                                        <a href="javascript:void(0)" onclick="_actions.print('#managementIndikatorTable')"

                                           class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF">

                                            <i class="fas fa-file-pdf"></i>

                                        </a>

                                    </div>

                                </div>

                            </div>

                            <div class="px-3">

                                <figure class="highcharts-figure">

                                    <div id="container2"></div>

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

                            $table1    = $spiderManagement['table'] ?? [];

                            $avg1      = count($table1) ? round(array_sum(array_column($table1, 'validated')) / count($table1), 2) : 0;

                            $maxItem1  = null;

                            $minItem1  = null;

                            foreach ($table1 as $r1) {

                                if (!$maxItem1 || $r1['validated'] > $maxItem1['validated']) $maxItem1 = $r1;

                                if (!$minItem1 || $r1['validated'] < $minItem1['validated']) $minItem1 = $r1;

                            }

                        @endphp

                        <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                            {{-- Header Hijau --}}

                            <div style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                <div class="d-flex align-items-center">

                                    <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                    <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                </div>

                                <span style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Klaster 1</span>

                            </div>

                            <div class="card-body p-3">

                                {{-- Rata-rata --}}

                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid #f0f0f0;">

                                    <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                    <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg1 }}</span>

                                </div>

                                {{-- Terbaik --}}

                                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Terbaik</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMaxName1 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($maxItem1['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #166534;">{{ $formattedMaxName1 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem1['validated'] ?? 0, 2) }}</span>

                                    </div>

                                </div>

                                {{-- Perhatian --}}

                                <div style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Perhatian</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMinName1 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($minItem1['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $formattedMinName1 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem1['validated'] ?? 0, 2) }}</span>

                                    </div>

                                </div>

                                {{-- Ringkasan --}}

                                <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Ringkasan</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderManagement['summary_text'] ?? '-' }}</p>

                                </div>

                                {{-- Insight --}}

                                <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Insight</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderManagement['insight_text'] ?? '-' }}</p>

                                </div>

                                {{-- Tabel Kategori --}}

                                <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                    <table id="managementIndikatorTable" style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                        <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                            <tr style="border-bottom: 2px solid #e5e7eb;">

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">#</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">Kategori</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">SA</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">Val</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($table1 as $key => $item)

                                                @php

                                                    $gap1      = $item['sa'] - $item['validated'];

                                                    if ($item['validated'] <= 8.0) {

                                                        $dotColor1 = '#ef4444'; // Merah: kurang (â‰¤8.0)

                                                    } elseif ($gap1 > 1.0) {

                                                        $dotColor1 = '#f59e0b'; // Kuning: ada gap SA vs Val (>1.0)

                                                    } else {

                                                        $dotColor1 = '#22c55e'; // Hijau: cukup/baik & selaras

                                                    }

                                                    $formattedName1 = str_replace(

                                                        ['dan ', ' Dan '],

                                                        ['dan ', ' dan '],

                                                        ucwords(strtolower($item['name']))

                                                    );

                                                @endphp

                                                <tr style="border-bottom: 1px solid #f3f4f6;">

                                                    <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $key + 1 }}</td>

                                                    <td style="padding: 6px 4px;">

                                                        <span style="width: 7px; height: 7px; background: {{ $dotColor1 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                        <span style="color: #374151; font-weight: 500;">{{ $formattedName1 }}</span>

                                                    </td>

                                                    <td style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">{{ round($item['sa'], 2) }}</td>

                                                    <td style="padding: 6px 4px; text-align: right; font-weight: 700; color: #374151; white-space: nowrap;">{{ round($item['validated'], 2) }}</td>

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

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="klaster2">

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

                                        <a href="javascript:void(0)" onclick="_actions.exportExcel('#performaKlaster2Table', 'Klaster2_Per_Kategori')"

                                           class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;" title="Export Excel">

                                            <i class="fas fa-file-excel"></i>

                                        </a>

                                        <a href="javascript:void(0)" onclick="_actions.print('#performaKlaster2Table')"

                                           class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF">

                                            <i class="fas fa-file-pdf"></i>

                                        </a>

                                    </div>

                                </div>

                            </div>

                            <div class="px-3">

                                <figure class="highcharts-figure">

                                    <div id="klaster2-chart"></div>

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

                            $table2    = $spiderPerformanceCluster2['table'] ?? [];

                            $avg2      = count($table2) ? round(array_sum(array_column($table2, 'validated')) / count($table2), 2) : 0;

                            $maxItem2  = null;

                            $minItem2  = null;

                            foreach ($table2 as $r2) {

                                if (!$maxItem2 || $r2['validated'] > $maxItem2['validated']) $maxItem2 = $r2;

                                if (!$minItem2 || $r2['validated'] < $minItem2['validated']) $minItem2 = $r2;

                            }

                        @endphp

                        <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                            {{-- Header Hijau --}}

                            <div style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                <div class="d-flex align-items-center">

                                    <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                    <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                </div>

                                <span style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Klaster 2</span>

                            </div>

                            <div class="card-body p-3">

                                {{-- Rata-rata --}}

                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid #f0f0f0;">

                                    <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                    <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg2 }}%</span>

                                </div>

                                {{-- Terbaik --}}

                                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Terbaik</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMaxName2 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($maxItem2['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #166534;">{{ $formattedMaxName2 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem2['validated'] ?? 0, 2) }}%</span>

                                    </div>

                                </div>

                                {{-- Perhatian --}}

                                <div style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Perhatian</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMinName2 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($minItem2['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $formattedMinName2 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem2['validated'] ?? 0, 2) }}%</span>

                                    </div>

                                </div>

                                {{-- Ringkasan --}}

                                <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Ringkasan</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderPerformanceCluster2['summary_text'] ?? '-' }}</p>

                                </div>

                                {{-- Insight --}}

                                <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Insight</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderPerformanceCluster2['insight_text'] ?? '-' }}</p>

                                </div>

                                {{-- Tabel Kategori --}}

                                <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                    <table id="performaKlaster2Table" style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                        <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                            <tr style="border-bottom: 2px solid #e5e7eb;">

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">#</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">Kategori</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">SA</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">Val</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($table2 as $key => $item)

                                                @php

                                                    $gap2      = $item['sa'] - $item['validated'];

                                                    if ($item['validated'] <= 80.0) {

                                                        $dotColor2 = '#ef4444'; // Merah: kurang (â‰¤80%)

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

                                                    <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $key + 1 }}</td>

                                                    <td style="padding: 6px 4px;">

                                                        <span style="width: 7px; height: 7px; background: {{ $dotColor2 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                        <span style="color: #374151; font-weight: 500;">{{ $formattedName2 }}</span>

                                                    </td>

                                                    <td style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">{{ round($item['sa'], 2) }}%</td>

                                                    <td style="padding: 6px 4px; text-align: right; font-weight: 700; color: #374151; white-space: nowrap;">{{ round($item['validated'], 2) }}%</td>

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

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="klaster3">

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

                                        <a href="javascript:void(0)" onclick="_actions.exportExcel('#performaKlaster3Table', 'Klaster3_Per_Kategori')"

                                           class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;" title="Export Excel">

                                            <i class="fas fa-file-excel"></i>

                                        </a>

                                        <a href="javascript:void(0)" onclick="_actions.print('#performaKlaster3Table')"

                                           class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF">

                                            <i class="fas fa-file-pdf"></i>

                                        </a>

                                    </div>

                                </div>

                            </div>

                            <div class="px-3">

                                <figure class="highcharts-figure">

                                    <div id="klaster3-chart"></div>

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

                            $table3    = $spiderPerformanceCluster3['table'] ?? [];

                            $avg3      = count($table3) ? round(array_sum(array_column($table3, 'validated')) / count($table3), 2) : 0;

                            $maxItem3  = null;

                            $minItem3  = null;

                            foreach ($table3 as $r3) {

                                if (!$maxItem3 || $r3['validated'] > $maxItem3['validated']) $maxItem3 = $r3;

                                if (!$minItem3 || $r3['validated'] < $minItem3['validated']) $minItem3 = $r3;

                            }

                        @endphp

                        <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                            {{-- Header Hijau --}}

                            <div style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                <div class="d-flex align-items-center">

                                    <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                    <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                </div>

                                <span style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Klaster 3</span>

                            </div>

                            <div class="card-body p-3">

                                {{-- Rata-rata --}}

                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid #f0f0f0;">

                                    <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                    <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg3 }}%</span>

                                </div>

                                {{-- Terbaik --}}

                                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Terbaik</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMaxName3 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($maxItem3['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #166534;">{{ $formattedMaxName3 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem3['validated'] ?? 0, 2) }}%</span>

                                    </div>

                                </div>

                                {{-- Perhatian --}}

                                <div style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Perhatian</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMinName3 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($minItem3['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $formattedMinName3 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem3['validated'] ?? 0, 2) }}%</span>

                                    </div>

                                </div>

                                {{-- Ringkasan --}}

                                <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Ringkasan</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderPerformanceCluster3['summary_text'] ?? '-' }}</p>

                                </div>

                                {{-- Insight --}}

                                <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Insight</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderPerformanceCluster3['insight_text'] ?? '-' }}</p>

                                </div>

                                {{-- Tabel Kategori --}}

                                <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                    <table id="performaKlaster3Table" style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                        <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                            <tr style="border-bottom: 2px solid #e5e7eb;">

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">#</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">Kategori</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">SA</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">Val</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($table3 as $key => $item)

                                                @php

                                                    $gap3      = $item['sa'] - $item['validated'];

                                                    if ($item['validated'] <= 80.0) {

                                                        $dotColor3 = '#ef4444'; // Merah: kurang (â‰¤80%)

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

                                                    <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $key + 1 }}</td>

                                                    <td style="padding: 6px 4px;">

                                                        <span style="width: 7px; height: 7px; background: {{ $dotColor3 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                        <span style="color: #374151; font-weight: 500;">{{ $formattedName3 }}</span>

                                                    </td>

                                                    <td style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">{{ round($item['sa'], 2) }}%</td>

                                                    <td style="padding: 6px 4px; text-align: right; font-weight: 700; color: #374151; white-space: nowrap;">{{ round($item['validated'], 2) }}%</td>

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

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="klaster4">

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

                                        <a href="javascript:void(0)" onclick="_actions.exportExcel('#performaKlaster4Table', 'Klaster4_Per_Kategori')"

                                           class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;" title="Export Excel">

                                            <i class="fas fa-file-excel"></i>

                                        </a>

                                        <a href="javascript:void(0)" onclick="_actions.print('#performaKlaster4Table')"

                                           class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF">

                                            <i class="fas fa-file-pdf"></i>

                                        </a>

                                    </div>

                                </div>

                            </div>

                            <div class="px-3">

                                <figure class="highcharts-figure">

                                    <div id="klaster4-chart"></div>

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

                            $table4    = $spiderPerformanceCluster4['table'] ?? [];

                            $avg4      = count($table4) ? round(array_sum(array_column($table4, 'validated')) / count($table4), 2) : 0;

                            $maxItem4  = null;

                            $minItem4  = null;

                            foreach ($table4 as $r4) {

                                if (!$maxItem4 || $r4['validated'] > $maxItem4['validated']) $maxItem4 = $r4;

                                if (!$minItem4 || $r4['validated'] < $minItem4['validated']) $minItem4 = $r4;

                            }

                        @endphp

                        <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                            {{-- Header Hijau --}}

                            <div style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                <div class="d-flex align-items-center">

                                    <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                    <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                </div>

                                <span style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Klaster 4</span>

                            </div>

                            <div class="card-body p-3">

                                {{-- Rata-rata --}}

                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid #f0f0f0;">

                                    <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                    <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg4 }}%</span>

                                </div>

                                {{-- Terbaik --}}

                                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Terbaik</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMaxName4 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($maxItem4['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #166534;">{{ $formattedMaxName4 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem4['validated'] ?? 0, 2) }}%</span>

                                    </div>

                                </div>

                                {{-- Perhatian --}}

                                <div style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Perhatian</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMinName4 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($minItem4['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $formattedMinName4 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem4['validated'] ?? 0, 2) }}%</span>

                                    </div>

                                </div>

                                {{-- Ringkasan --}}

                                <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Ringkasan</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderPerformanceCluster4['summary_text'] ?? '-' }}</p>

                                </div>

                                {{-- Insight --}}

                                <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Insight</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderPerformanceCluster4['insight_text'] ?? '-' }}</p>

                                </div>

                                {{-- Tabel Kategori --}}

                                <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                    <table id="performaKlaster4Table" style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                        <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                            <tr style="border-bottom: 2px solid #e5e7eb;">

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">#</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">Kategori</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">SA</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">Val</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($table4 as $key => $item)

                                                @php

                                                    $gap4      = $item['sa'] - $item['validated'];

                                                    if ($item['validated'] <= 80.0) {

                                                        $dotColor4 = '#ef4444'; // Merah: kurang (â‰¤80%)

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

                                                    <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $key + 1 }}</td>

                                                    <td style="padding: 6px 4px;">

                                                        <span style="width: 7px; height: 7px; background: {{ $dotColor4 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                        <span style="color: #374151; font-weight: 500;">{{ $formattedName4 }}</span>

                                                    </td>

                                                    <td style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">{{ round($item['sa'], 2) }}%</td>

                                                    <td style="padding: 6px 4px; text-align: right; font-weight: 700; color: #374151; white-space: nowrap;">{{ round($item['validated'], 2) }}%</td>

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

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="klaster5">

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

                                        <a href="javascript:void(0)" onclick="_actions.exportExcel('#performaKlaster5Table', 'LintasKlaster_Per_Kategori')"

                                           class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;" title="Export Excel">

                                            <i class="fas fa-file-excel"></i>

                                        </a>

                                        <a href="javascript:void(0)" onclick="_actions.print('#performaKlaster5Table')"

                                           class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF">

                                            <i class="fas fa-file-pdf"></i>

                                        </a>

                                    </div>

                                </div>

                            </div>

                            <div class="px-3">

                                <figure class="highcharts-figure">

                                    <div id="klaster5-chart"></div>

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

                            $table5    = $spiderPerformanceCluster5['table'] ?? [];

                            $avg5      = count($table5) ? round(array_sum(array_column($table5, 'validated')) / count($table5), 2) : 0;

                            $maxItem5  = null;

                            $minItem5  = null;

                            foreach ($table5 as $r5) {

                                if (!$maxItem5 || $r5['validated'] > $maxItem5['validated']) $maxItem5 = $r5;

                                if (!$minItem5 || $r5['validated'] < $minItem5['validated']) $minItem5 = $r5;

                            }

                        @endphp

                        <div class="card shadow h-100" style="border-radius: 12px; overflow: hidden; border: none;">

                            {{-- Header Hijau --}}

                            <div style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">

                                <div class="d-flex align-items-center">

                                    <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 13px;"></i>

                                    <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summary</span>

                                </div>

                                <span style="background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.5px;">Lintas Klaster</span>

                            </div>

                            <div class="card-body p-3">

                                {{-- Rata-rata --}}

                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid #f0f0f0;">

                                    <span style="font-size: 13px; color: #6b7280; font-weight: 500;">Rata-rata</span>

                                    <span style="font-size: 24px; font-weight: 800; color: #1a202c;">{{ $avg5 }}%</span>

                                </div>

                                {{-- Terbaik --}}

                                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Terbaik</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMaxName5 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($maxItem5['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #166534;">{{ $formattedMaxName5 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #16a34a;">{{ round($maxItem5['validated'] ?? 0, 2) }}%</span>

                                    </div>

                                </div>

                                {{-- Perhatian --}}

                                <div style="background: #fff5f5; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 3px;">Perhatian</div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        @php

                                            $formattedMinName5 = str_replace(

                                                ['dan ', ' Dan '],

                                                ['dan ', ' dan '],

                                                ucwords(strtolower($minItem5['name'] ?? '-'))

                                            );

                                        @endphp

                                        <span style="font-size: 13px; font-weight: 600; color: #991b1b;">{{ $formattedMinName5 }}</span>

                                        <span style="font-size: 17px; font-weight: 800; color: #dc2626;">{{ round($minItem5['validated'] ?? 0, 2) }}%</span>

                                    </div>

                                </div>

                                {{-- Ringkasan --}}

                                <div style="border-left: 3px solid #2d9e5f; padding-left: 10px; margin-bottom: 10px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #2d9e5f; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Ringkasan</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderPerformanceCluster5['summary_text'] ?? '-' }}</p>

                                </div>

                                {{-- Insight --}}

                                <div style="border-left: 3px solid #d97706; padding-left: 10px; margin-bottom: 14px;">

                                    <div style="font-size: 9px; font-weight: 700; color: #d97706; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Insight</div>

                                    <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0;">{{ $spiderPerformanceCluster5['insight_text'] ?? '-' }}</p>

                                </div>

                                {{-- Tabel Kategori --}}

                                <div style="max-height: 210px; overflow-y: auto; border-top: 1px solid #f3f4f6;">

                                    <table id="performaKlaster5Table" style="width: 100%; font-size: 12px; border-collapse: collapse;">

                                        <thead style="position: sticky; top: 0; background: #fff; z-index: 2;">

                                            <tr style="border-bottom: 2px solid #e5e7eb;">

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">#</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: left; background: #fff;">Kategori</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">SA</th>

                                                <th style="padding: 6px 4px; color: #9ca3af; font-weight: 700; font-size: 10px; text-transform: uppercase; text-align: right; background: #fff;">Val</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($table5 as $key => $item)

                                                @php

                                                    $gap5      = $item['sa'] - $item['validated'];

                                                    if ($item['validated'] <= 80.0) {

                                                        $dotColor5 = '#ef4444'; // Merah: kurang (â‰¤80%)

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

                                                    <td style="padding: 6px 4px; color: #9ca3af; width: 20px;">{{ $key + 1 }}</td>

                                                    <td style="padding: 6px 4px;">

                                                        <span style="width: 7px; height: 7px; background: {{ $dotColor5 }}; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>

                                                        <span style="color: #374151; font-weight: 500;">{{ $formattedName5 }}</span>

                                                    </td>

                                                    <td style="padding: 6px 4px; text-align: right; color: #6b7280; white-space: nowrap;">{{ round($item['sa'], 2) }}%</td>

                                                    <td style="padding: 6px 4px; text-align: right; font-weight: 700; color: #374151; white-space: nowrap;">{{ round($item['validated'], 2) }}%</td>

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

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="klaster1-indikator">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Klaster 1</h3>

                                <small class="mb-0">Per Indikator</small>

                            </div>

                            <div class="col text-right d-flex align-items-center justify-content-end" style="gap: 8px; position: relative;">

                                {{-- Tombol Summarize --}}

                                <button type="button" id="btnSummarizeKlaster1Indikator"

                                        onclick="toggleSummarizePanel('klaster1IndikatorSummarizePanel', 'btnSummarizeKlaster1Indikator')"

                                        class="btn btn-sm d-flex align-items-center"

                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(45,158,95,0.4); transition: all 0.2s ease;">

                                    <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                    Summarize

                                </button>

                                <a href="javascript:void(0)" onclick="_actions.exportExcel('#tabelKlaster1Indikator', 'Klaster1_Per_Indikator')"

                                   class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"

                                   title="Export Excel"><i class="fas fa-file-excel"></i></a>

                                <a href="javascript:void(0)" onclick="_actions.print('#tabelKlaster1Indikator')"

                                   class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF"><i class="fas fa-file-pdf"></i></a>

                                {{-- Panel Summarize Popup --}}

                                <div id="klaster1IndikatorSummarizePanel"

                                     style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 420px; z-index: 9999;

                                            background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                            border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease; text-align: left;">

                                    {{-- Panel Header --}}

                                    <div style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                        <div class="d-flex align-items-center">

                                            <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                            <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summarize</span>

                                            <span style="margin-left: 8px; background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 10px;">Klaster 1</span>

                                        </div>

                                        <button type="button" onclick="toggleSummarizePanel('klaster1IndikatorSummarizePanel', 'btnSummarizeKlaster1Indikator')"

                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                            &times;

                                        </button>

                                    </div>

                                    {{-- Panel Body --}}

                                    <div style="padding: 16px 18px; max-height: 420px; overflow-y: auto;">

                                        {{-- Kartu Statistik Agregat --}}

                                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px;">

                                            <div style="background: #ebf8ff; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #bee3f8;">

                                                <div style="font-size: 10px; font-weight: 700; color: #2b6cb0; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Partisipasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #2b6cb0;">{{ round($managementIndikatorSummary['avg_participation'], 1) }}%</div>

                                            </div>

                                            <div style="background: #f0fff4; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #c6f6d5;">

                                                <div style="font-size: 10px; font-weight: 700; color: #22543d; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Validasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #22543d;">{{ round($managementIndikatorSummary['avg_validation'], 1) }}%</div>

                                            </div>

                                            <div style="background: #faf5ff; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #e9d8fd;">

                                                <div style="font-size: 10px; font-weight: 700; color: #4c51bf; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Rata-Rata Skor</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #4c51bf;">{{ round($managementIndikatorSummary['avg_score'], 2) }}</div>

                                            </div>

                                        </div>

                                        {{-- Summary --}}

                                        <div style="margin-bottom: 14px;">

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #2d9e5f; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2d9e5f; letter-spacing: 0.5px;">Summary</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal;">

                                                {{ $managementIndikatorSummary['summary_text'] ?? '-' }}

                                            </p>

                                        </div>

                                        <div style="height: 1px; background: #f0f0f0; margin-bottom: 14px;"></div>

                                        {{-- Insight --}}

                                        <div>

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #d97706; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #d97706; letter-spacing: 0.5px;">Insight</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal;">

                                                {{ $managementIndikatorSummary['insight_text'] ?? '-' }}

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="table-responsive dashboard-table-scroll">

                        <table class="table align-items-center table-flush" id="tabelKlaster1Indikator">

                            <thead class="thead-light text-center">

                            <tr>

                                <th scope="col">No</th>

                                <th scope="col">Kategori</th>

                                <th scope="col">Nama Sub-Kategori</th>

                                <th scope="col">Puskesmas Mengisi</th>

                                <th scope="col">Puskesmas Dinilai</th>

                                <th scope="col">Rata-rata Self Assessment</th>

                                <th scope="col">Rata-rata Tervalidasi</th>

                            </tr>

                            </thead>

                            <tbody>

                            @php

                                $catIndex = 1;

                                $groupedManagement = $managementPerRegion->groupBy('c_id');

                            @endphp

                            @foreach($groupedManagement as $c_id => $items)

                                @php $itemIndex = 1; @endphp

                                @foreach($items as $item)

                                    <tr>

                                        <td>{{ $catIndex }}.{{ $itemIndex }}</td>

                                        <td class="table-break-line-small">{{$item->indicator->category->name ?? '-'}}</td>

                                        <td class="table-break-line">

                                            {{$item->indicator->name}}

                                            @if($item->indicator->subCategory)

                                                <br><small class="text-muted">{{ $item->indicator->subCategory->name }}</small>

                                            @endif

                                        </td>

                                        <td class="text-center">{{$item->total_assessment}}</td>

                                        <td class="text-center">{{$item->total_assessment_validated}}</td>

                                        <td class="text-center">{{round($item->result_sa_all,2)}}</td>

                                        <td class="text-center">{{round($item->result_validated_all,2)}}</td>

                                    </tr>

                                    @php $itemIndex++; @endphp

                                @endforeach

                                @php $catIndex++; @endphp

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="klaster2-indikator">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Klaster 2</h3>

                                <small class="mb-0">Per Indikator</small>

                            </div>

                            <div class="col text-right d-flex align-items-center justify-content-end" style="gap: 8px; position: relative;">

                                {{-- Tombol Summarize --}}

                                <button type="button" id="btnSummarizeKlaster2Indikator"

                                        onclick="toggleSummarizePanel('klaster2IndikatorSummarizePanel', 'btnSummarizeKlaster2Indikator')"

                                        class="btn btn-sm d-flex align-items-center"

                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(45,158,95,0.4); transition: all 0.2s ease;">

                                    <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                    Summarize

                                </button>

                                <a href="javascript:void(0)" onclick="_actions.exportExcel('#tabelKlaster2Indikator', 'Klaster2_Per_Indikator')"

                                   class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"

                                   title="Export Excel"><i class="fas fa-file-excel"></i></a>

                                <a href="javascript:void(0)" onclick="_actions.print('#tabelKlaster2Indikator')"

                                   class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF"><i class="fas fa-file-pdf"></i></a>

                                {{-- Panel Summarize Popup --}}

                                <div id="klaster2IndikatorSummarizePanel"

                                     style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 420px; z-index: 9999;

                                            background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                            border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease; text-align: left;">

                                    <div style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                        <div class="d-flex align-items-center">

                                            <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                            <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summarize</span>

                                            <span style="margin-left: 8px; background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 10px;">Klaster 2</span>

                                        </div>

                                        <button type="button" onclick="toggleSummarizePanel('klaster2IndikatorSummarizePanel', 'btnSummarizeKlaster2Indikator')"

                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                            &times;

                                        </button>

                                    </div>

                                    <div style="padding: 16px 18px; max-height: 420px; overflow-y: auto;">

                                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px;">

                                            <div style="background: #e6fffa; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #b2f5ea;">

                                                <div style="font-size: 10px; font-weight: 700; color: #319795; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Target Capai</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #319795;">{{ round($klaster2IndikatorSummary['target_achievement_rate'], 1) }}%</div>

                                            </div>

                                            <div style="background: #ebf8ff; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #bee3f8;">

                                                <div style="font-size: 10px; font-weight: 700; color: #2b6cb0; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Partisipasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #2b6cb0;">{{ round($klaster2IndikatorSummary['avg_participation'], 1) }}%</div>

                                            </div>

                                            <div style="background: #f0fff4; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #c6f6d5;">

                                                <div style="font-size: 10px; font-weight: 700; color: #22543d; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Validasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #22543d;">{{ round($klaster2IndikatorSummary['avg_validation'], 1) }}%</div>

                                            </div>

                                        </div>

                                        <div style="margin-bottom: 14px;">

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #2d9e5f; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2d9e5f; letter-spacing: 0.5px;">Summary</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal; text-align: left;">

                                                {{ $klaster2IndikatorSummary['summary_text'] ?? '-' }}

                                            </p>

                                        </div>

                                        <div style="height: 1px; background: #f0f0f0; margin-bottom: 14px;"></div>

                                        <div>

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #d97706; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #d97706; letter-spacing: 0.5px;">Insight</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal; text-align: left;">

                                                {{ $klaster2IndikatorSummary['insight_text'] ?? '-' }}

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="table-responsive dashboard-table-scroll">

                        <table class="table align-items-center table-flush" id="tabelKlaster2Indikator">

                            <thead class="thead-light text-center">

                            <tr>

                                <th scope="col">No</th>

                                <th scope="col">Kategori</th>

                                <th scope="col">Nama Sub-Kategori</th>

                                <th scope="col">Target (%)</th>

                                <th scope="col">Puskesmas Mengisi</th>

                                <th scope="col">Puskesmas Dinilai</th>

                                <th scope="col">Rata-rata Self Assessment</th>

                                <th scope="col">Rata-rata Tervalidasi</th>

                            </tr>

                            </thead>

                            <tbody>

                            @php

                                $catIndex2 = 1;

                                $groupedPerformance2 = $performancePerRegion

                                    ->filter(fn($i) => optional(optional($i->indicator)->category)->cluster == 2)

                                    ->groupBy('c_id');

                            @endphp

                            @foreach($groupedPerformance2 as $c_id => $items)

                                @php $itemIndex2 = 1; @endphp

                                @foreach($items as $item)

                                    @php

                                        $isPassed = false;

                                        if ($item->indicator) {

                                            $val = floatval($item->result_validated_all);

                                            $target = floatval($item->indicator->target);

                                            if ($item->indicator->target_type == 1) {

                                                if ($val >= $target) {

                                                    $isPassed = true;

                                                }

                                            } else {

                                                if ($val < $target) {

                                                    $isPassed = true;

                                                }

                                            }

                                        }

                                    @endphp

                                    <tr style="background-color: {{ $isPassed ? '#bdffe3' : '#ffdde4' }};">

                                        <td>{{ $catIndex2 }}.{{ $itemIndex2 }}</td>

                                        <td class="table-break-line-small">{{$item->indicator->category->name ?? '-'}}</td>

                                        <td class="table-break-line">

                                            {{$item->indicator->name}}

                                            @if($item->indicator->subCategory)

                                                <br><small class="text-muted">{{ $item->indicator->subCategory->name }}</small>

                                            @endif

                                        </td>

                                        <td class="text-center">{{$item->indicator->target ?? '-'}}%</td>

                                        <td class="text-center">{{$item->total_assessment}}</td>

                                        <td class="text-center">{{$item->total_assessment_validated}}</td>

                                        <td class="text-center">{{round($item->result_sa_all,2)}}%</td>

                                        <td class="text-center">{{round($item->result_validated_all,2)}}%</td>

                                    </tr>

                                    @php $itemIndex2++; @endphp

                                @endforeach

                                @php $catIndex2++; @endphp

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            {{-- Klaster 3 Per Indikator --}}

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="klaster3-indikator">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Klaster 3</h3>

                                <small class="mb-0">Per Indikator</small>

                            </div>

                            <div class="col text-right d-flex align-items-center justify-content-end" style="gap: 8px; position: relative;">

                                {{-- Tombol Summarize --}}

                                <button type="button" id="btnSummarizeKlaster3Indikator"

                                        onclick="toggleSummarizePanel('klaster3IndikatorSummarizePanel', 'btnSummarizeKlaster3Indikator')"

                                        class="btn btn-sm d-flex align-items-center"

                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(45,158,95,0.4); transition: all 0.2s ease;">

                                    <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                    Summarize

                                </button>

                                <a href="javascript:void(0)" onclick="_actions.exportExcel('#tabelklaster3Indikator', 'klaster3Indikator')"

                                   class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"

                                   title="Export Excel"><i class="fas fa-file-excel"></i></a>

                                <a href="javascript:void(0)" onclick="_actions.print('#tabelklaster3Indikator')"

                                   class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF"><i class="fas fa-file-pdf"></i></a>

                                {{-- Panel Summarize Popup --}}

                                <div id="klaster3IndikatorSummarizePanel"

                                     style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 420px; z-index: 9999;

                                            background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                            border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease; text-align: left;">

                                    <div style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                        <div class="d-flex align-items-center">

                                            <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                            <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summarize</span>

                                            <span style="margin-left: 8px; background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 10px;">Klaster 3</span>

                                        </div>

                                        <button type="button" onclick="toggleSummarizePanel('klaster3IndikatorSummarizePanel', 'btnSummarizeKlaster3Indikator')"

                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                            &times;

                                        </button>

                                    </div>

                                    <div style="padding: 16px 18px; max-height: 420px; overflow-y: auto;">

                                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px;">

                                            <div style="background: #e6fffa; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #b2f5ea;">

                                                <div style="font-size: 10px; font-weight: 700; color: #319795; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Target Capai</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #319795;">{{ round($klaster3IndikatorSummary['target_achievement_rate'], 1) }}%</div>

                                            </div>

                                            <div style="background: #ebf8ff; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #bee3f8;">

                                                <div style="font-size: 10px; font-weight: 700; color: #2b6cb0; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Partisipasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #2b6cb0;">{{ round($klaster3IndikatorSummary['avg_participation'], 1) }}%</div>

                                            </div>

                                            <div style="background: #f0fff4; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #c6f6d5;">

                                                <div style="font-size: 10px; font-weight: 700; color: #22543d; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Validasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #22543d;">{{ round($klaster3IndikatorSummary['avg_validation'], 1) }}%</div>

                                            </div>

                                        </div>

                                        <div style="margin-bottom: 14px;">

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #2d9e5f; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2d9e5f; letter-spacing: 0.5px;">Summary</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal; text-align: left;">

                                                {{ $klaster3IndikatorSummary['summary_text'] ?? '-' }}

                                            </p>

                                        </div>

                                        <div style="height: 1px; background: #f0f0f0; margin-bottom: 14px;"></div>

                                        <div>

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #d97706; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #d97706; letter-spacing: 0.5px;">Insight</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal; text-align: left;">

                                                {{ $klaster3IndikatorSummary['insight_text'] ?? '-' }}

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="table-responsive dashboard-table-scroll">

                        <table class="table align-items-center table-flush" id="tabelKlaster3Indikator">

                            <thead class="thead-light text-center">

                            <tr>

                                <th scope="col">No</th>

                                <th scope="col">Kategori</th>

                                <th scope="col">Nama Sub-Kategori</th>

                                <th scope="col">Target (%)</th>

                                <th scope="col">Puskesmas Mengisi</th>

                                <th scope="col">Puskesmas Dinilai</th>

                                <th scope="col">Rata-rata Self Assessment</th>

                                <th scope="col">Rata-rata Tervalidasi</th>

                            </tr>

                            </thead>

                            <tbody>

                            @php

                                $catIndex3 = 1;

                                $groupedPerformance3 = $performancePerRegion

                                    ->filter(fn($i) => optional(optional($i->indicator)->category)->cluster == 3)

                                    ->groupBy('c_id');

                            @endphp

                            @foreach($groupedPerformance3 as $c_id => $items)

                                @php $itemIndex3 = 1; @endphp

                                @foreach($items as $item)

                                                                        @php

                                        $isPassed = false;

                                        if ($item->indicator) {

                                            $val = floatval($item->result_validated_all);

                                            $target = floatval($item->indicator->target);

                                            if ($item->indicator->target_type == 1) {

                                                if ($val >= $target) {

                                                    $isPassed = true;

                                                }

                                            } else {

                                                if ($val < $target) {

                                                    $isPassed = true;

                                                }

                                            }

                                        }

                                    @endphp

                                    <tr style="background-color: {{ $isPassed ? '#bdffe3' : '#ffdde4' }};">

                                        <td>{{ $catIndex3 }}.{{ $itemIndex3 }}</td>

                                        <td class="table-break-line-small">{{$item->indicator->category->name ?? '-'}}</td>

                                        <td class="table-break-line">

                                            {{$item->indicator->name}}

                                            @if($item->indicator->subCategory)

                                                <br><small class="text-muted">{{ $item->indicator->subCategory->name }}</small>

                                            @endif

                                        </td>

                                        <td class="text-center">{{$item->indicator->target ?? '-'}}%</td>

                                        <td class="text-center">{{$item->total_assessment}}</td>

                                        <td class="text-center">{{$item->total_assessment_validated}}</td>

                                        <td class="text-center">{{round($item->result_sa_all,2)}}%</td>

                                        <td class="text-center">{{round($item->result_validated_all,2)}}%</td>

                                    </tr>

                                    @php $itemIndex3++; @endphp

                                @endforeach

                                @php $catIndex3++; @endphp

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            {{-- Klaster 4 Per Indikator --}}

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="klaster4-indikator">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Klaster 4</h3>

                                <small class="mb-0">Per Indikator</small>

                            </div>

                            <div class="col text-right d-flex align-items-center justify-content-end" style="gap: 8px; position: relative;">

                                {{-- Tombol Summarize --}}

                                <button type="button" id="btnSummarizeKlaster4Indikator"

                                        onclick="toggleSummarizePanel('klaster4IndikatorSummarizePanel', 'btnSummarizeKlaster4Indikator')"

                                        class="btn btn-sm d-flex align-items-center"

                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(45,158,95,0.4); transition: all 0.2s ease;">

                                    <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                    Summarize

                                </button>

                                <a href="javascript:void(0)" onclick="_actions.exportExcel('#tabelklaster4Indikator', 'klaster4Indikator')"

                                   class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"

                                   title="Export Excel"><i class="fas fa-file-excel"></i></a>

                                <a href="javascript:void(0)" onclick="_actions.print('#tabelklaster4Indikator')"

                                   class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF"><i class="fas fa-file-pdf"></i></a>

                                {{-- Panel Summarize Popup --}}

                                <div id="klaster4IndikatorSummarizePanel"

                                     style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 420px; z-index: 9999;

                                            background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                            border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease; text-align: left;">

                                    <div style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                        <div class="d-flex align-items-center">

                                            <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                            <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summarize</span>

                                            <span style="margin-left: 8px; background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 10px;">Klaster 4</span>

                                        </div>

                                        <button type="button" onclick="toggleSummarizePanel('klaster4IndikatorSummarizePanel', 'btnSummarizeKlaster4Indikator')"

                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                            &times;

                                        </button>

                                    </div>

                                    <div style="padding: 16px 18px; max-height: 420px; overflow-y: auto;">

                                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px;">

                                            <div style="background: #e6fffa; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #b2f5ea;">

                                                <div style="font-size: 10px; font-weight: 700; color: #319795; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Target Capai</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #319795;">{{ round($klaster4IndikatorSummary['target_achievement_rate'], 1) }}%</div>

                                            </div>

                                            <div style="background: #ebf8ff; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #bee3f8;">

                                                <div style="font-size: 10px; font-weight: 700; color: #2b6cb0; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Partisipasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #2b6cb0;">{{ round($klaster4IndikatorSummary['avg_participation'], 1) }}%</div>

                                            </div>

                                            <div style="background: #f0fff4; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #c6f6d5;">

                                                <div style="font-size: 10px; font-weight: 700; color: #22543d; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Validasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #22543d;">{{ round($klaster4IndikatorSummary['avg_validation'], 1) }}%</div>

                                            </div>

                                        </div>

                                        <div style="margin-bottom: 14px;">

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #2d9e5f; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2d9e5f; letter-spacing: 0.5px;">Summary</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal; text-align: left;">

                                                {{ $klaster4IndikatorSummary['summary_text'] ?? '-' }}

                                            </p>

                                        </div>

                                        <div style="height: 1px; background: #f0f0f0; margin-bottom: 14px;"></div>

                                        <div>

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #d97706; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #d97706; letter-spacing: 0.5px;">Insight</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal; text-align: left;">

                                                {{ $klaster4IndikatorSummary['insight_text'] ?? '-' }}

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="table-responsive dashboard-table-scroll">

                        <table class="table align-items-center table-flush" id="tabelKlaster4Indikator">

                            <thead class="thead-light text-center">

                            <tr>

                                <th scope="col">No</th>

                                <th scope="col">Kategori</th>

                                <th scope="col">Nama Sub-Kategori</th>

                                <th scope="col">Target (%)</th>

                                <th scope="col">Puskesmas Mengisi</th>

                                <th scope="col">Puskesmas Dinilai</th>

                                <th scope="col">Rata-rata Self Assessment</th>

                                <th scope="col">Rata-rata Tervalidasi</th>

                            </tr>

                            </thead>

                            <tbody>

                            @php

                                $catIndex4 = 1;

                                $groupedPerformance4 = $performancePerRegion

                                    ->filter(fn($i) => optional(optional($i->indicator)->category)->cluster == 4)

                                    ->groupBy('c_id');

                            @endphp

                            @foreach($groupedPerformance4 as $c_id => $items)

                                @php $itemIndex4 = 1; @endphp

                                @foreach($items as $item)

                                                                        @php

                                        $isPassed = false;

                                        if ($item->indicator) {

                                            $val = floatval($item->result_validated_all);

                                            $target = floatval($item->indicator->target);

                                            if ($item->indicator->target_type == 1) {

                                                if ($val >= $target) {

                                                    $isPassed = true;

                                                }

                                            } else {

                                                if ($val < $target) {

                                                    $isPassed = true;

                                                }

                                            }

                                        }

                                    @endphp

                                    <tr style="background-color: {{ $isPassed ? '#bdffe3' : '#ffdde4' }};">

                                        <td>{{ $catIndex4 }}.{{ $itemIndex4 }}</td>

                                        <td class="table-break-line-small">{{$item->indicator->category->name ?? '-'}}</td>

                                        <td class="table-break-line">

                                            {{$item->indicator->name}}

                                            @if($item->indicator->subCategory)

                                                <br><small class="text-muted">{{ $item->indicator->subCategory->name }}</small>

                                            @endif

                                        </td>

                                        <td class="text-center">{{$item->indicator->target ?? '-'}}%</td>

                                        <td class="text-center">{{$item->total_assessment}}</td>

                                        <td class="text-center">{{$item->total_assessment_validated}}</td>

                                        <td class="text-center">{{round($item->result_sa_all,2)}}%</td>

                                        <td class="text-center">{{round($item->result_validated_all,2)}}%</td>

                                    </tr>

                                    @php $itemIndex4++; @endphp

                                @endforeach

                                @php $catIndex4++; @endphp

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            {{-- Lintas Klaster Per Indikator --}}

            <div class="col-12 col-md-12 mb-5 mb-xl-0 mt-3" id="lintasklaster-indikator">

                <div class="card card-profile shadow">

                    <div class="card-header bg-white border-0">

                        <div class="row align-items-center">

                            <div class="col">

                                <h3 class="mb-0">Lintas Klaster</h3>

                                <small class="mb-0">Per Indikator</small>

                            </div>

                            <div class="col text-right d-flex align-items-center justify-content-end" style="gap: 8px; position: relative;">

                                {{-- Tombol Summarize --}}

                                <button type="button" id="btnSummarizeKlaster5Indikator"

                                        onclick="toggleSummarizePanel('klaster5IndikatorSummarizePanel', 'btnSummarizeKlaster5Indikator')"

                                        class="btn btn-sm d-flex align-items-center"

                                        style="background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); color: white; border: none; border-radius: 20px; padding: 6px 16px; font-weight: 600; box-shadow: 0 2px 8px rgba(45,158,95,0.4); transition: all 0.2s ease;">

                                    <i class="fas fa-chart-bar mr-2" style="font-size: 12px;"></i>

                                    Summarize

                                </button>

                                <a href="javascript:void(0)" onclick="_actions.exportExcel('#tabelklaster5Indikator', 'klaster5Indikator')"

                                   class="btn btn-sm" style="background:#1d6f42;color:#fff;border-radius:6px;"

                                   title="Export Excel"><i class="fas fa-file-excel"></i></a>

                                <a href="javascript:void(0)" onclick="_actions.print('#tabelklaster5Indikator')"

                                   class="btn btn-sm" style="background:#dc3545;color:#fff;border-radius:6px;" title="Export PDF"><i class="fas fa-file-pdf"></i></a>

                                {{-- Panel Summarize Popup --}}

                                <div id="klaster5IndikatorSummarizePanel"

                                     style="display: none; position: absolute; top: calc(100% + 10px); right: 0; width: 420px; z-index: 9999;

                                            background: #ffffff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.18);

                                            border: 1px solid #e8ecf0; overflow: hidden; animation: fadeSlideDown 0.2s ease; text-align: left;">

                                    <div style="padding: 14px 18px; background: linear-gradient(135deg, #1a6b3a 0%, #2d9e5f 100%); display: flex; align-items: center; justify-content: space-between;">

                                        <div class="d-flex align-items-center">

                                            <i class="fas fa-chart-bar mr-2" style="color: white; font-size: 14px;"></i>

                                            <span style="color: white; font-weight: 700; font-size: 14px;">Smart Summarize</span>

                                            <span style="margin-left: 8px; background: rgba(255,255,255,0.25); color: white; font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 10px;">Lintas Klaster</span>

                                        </div>

                                        <button type="button" onclick="toggleSummarizePanel('klaster5IndikatorSummarizePanel', 'btnSummarizeKlaster5Indikator')"

                                                style="background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 24px; height: 24px; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; line-height: 1;">

                                            &times;

                                        </button>

                                    </div>

                                    <div style="padding: 16px 18px; max-height: 420px; overflow-y: auto;">

                                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px;">

                                            <div style="background: #e6fffa; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #b2f5ea;">

                                                <div style="font-size: 10px; font-weight: 700; color: #319795; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Target Capai</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #319795;">{{ round($klaster5IndikatorSummary['target_achievement_rate'], 1) }}%</div>

                                            </div>

                                            <div style="background: #ebf8ff; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #bee3f8;">

                                                <div style="font-size: 10px; font-weight: 700; color: #2b6cb0; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Partisipasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #2b6cb0;">{{ round($klaster5IndikatorSummary['avg_participation'], 1) }}%</div>

                                            </div>

                                            <div style="background: #f0fff4; border-radius: 10px; padding: 10px 6px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border: 1.5px solid #c6f6d5;">

                                                <div style="font-size: 10px; font-weight: 700; color: #22543d; text-transform: uppercase; margin-bottom: 0; line-height: 1.2; min-height: 28px; display: flex; align-items: center; justify-content: center;">Validasi</div>

                                                <div style="font-size: 15px; font-weight: 800; color: #22543d;">{{ round($klaster5IndikatorSummary['avg_validation'], 1) }}%</div>

                                            </div>

                                        </div>

                                        <div style="margin-bottom: 14px;">

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #2d9e5f; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #2d9e5f; letter-spacing: 0.5px;">Summary</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal; text-align: left;">

                                                {{ $klaster5IndikatorSummary['summary_text'] ?? '-' }}

                                            </p>

                                        </div>

                                        <div style="height: 1px; background: #f0f0f0; margin-bottom: 14px;"></div>

                                        <div>

                                            <div class="d-flex align-items-center mb-1">

                                                <span style="width: 8px; height: 8px; background: #d97706; border-radius: 50%; display: inline-block; margin-right: 8px; flex-shrink: 0;"></span>

                                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #d97706; letter-spacing: 0.5px;">Insight</span>

                                            </div>

                                            <p style="font-size: 12px; color: #4a5568; line-height: 1.6; margin: 0 0 0 16px; white-space: normal; text-align: left;">

                                                {{ $klaster5IndikatorSummary['insight_text'] ?? '-' }}

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="table-responsive dashboard-table-scroll">

                        <table class="table align-items-center table-flush" id="tabelLintasKlasterIndikator">

                            <thead class="thead-light text-center">

                            <tr>

                                <th scope="col">No</th>

                                <th scope="col">Kategori</th>

                                <th scope="col">Nama Sub-Kategori</th>

                                <th scope="col">Target (%)</th>

                                <th scope="col">Puskesmas Mengisi</th>

                                <th scope="col">Puskesmas Dinilai</th>

                                <th scope="col">Rata-rata Self Assessment</th>

                                <th scope="col">Rata-rata Tervalidasi</th>

                            </tr>

                            </thead>

                            <tbody>

                            @php

                                $catIndex5 = 1;

                                $groupedPerformance5 = $performancePerRegion

                                    ->filter(fn($i) => optional(optional($i->indicator)->category)->cluster == 5)

                                    ->groupBy('c_id');

                            @endphp

                            @foreach($groupedPerformance5 as $c_id => $items)

                                @php $itemIndex5 = 1; @endphp

                                @foreach($items as $item)

                                                                        @php

                                        $isPassed = false;

                                        if ($item->indicator) {

                                            $val = floatval($item->result_validated_all);

                                            $target = floatval($item->indicator->target);

                                            if ($item->indicator->target_type == 1) {

                                                if ($val >= $target) {

                                                    $isPassed = true;

                                                }

                                            } else {

                                                if ($val < $target) {

                                                    $isPassed = true;

                                                }

                                            }

                                        }

                                    @endphp

                                    <tr style="background-color: {{ $isPassed ? '#bdffe3' : '#ffdde4' }};">

                                        <td>{{ $catIndex5 }}.{{ $itemIndex5 }}</td>

                                        <td class="table-break-line-small">{{$item->indicator->category->name ?? '-'}}</td>

                                        <td class="table-break-line">

                                            {{$item->indicator->name}}

                                            @if($item->indicator->subCategory)

                                                <br><small class="text-muted">{{ $item->indicator->subCategory->name }}</small>

                                            @endif

                                        </td>

                                        <td class="text-center">{{$item->indicator->target ?? '-'}}%</td>

                                        <td class="text-center">{{$item->total_assessment}}</td>

                                        <td class="text-center">{{$item->total_assessment_validated}}</td>

                                        <td class="text-center">{{round($item->result_sa_all,2)}}%</td>

                                        <td class="text-center">{{round($item->result_validated_all,2)}}%</td>

                                    </tr>

                                    @php $itemIndex5++; @endphp

                                @endforeach

                                @php $catIndex5++; @endphp

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>

    <script>

        Highcharts.chart('container2', {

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

        Highcharts.chart('klaster2-chart', {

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

                    '{point.y:,.2f}%</b><br/>'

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

        Highcharts.chart('klaster3-chart', {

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

                    '{point.y:,.2f}%</b><br/>'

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

        Highcharts.chart('klaster4-chart', {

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

                    '{point.y:,.2f}%</b><br/>'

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

        Highcharts.chart('klaster5-chart', {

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

                    '{point.y:,.2f}%</b><br/>'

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

        Highcharts.chart('pie', {

            chart: {

                type: 'pie'

            },

            title: {

                text: 'Selesai Self Assessment'

            },

            tooltip: {

                valueSuffix: '%'

            },

            plotOptions: {

                series: {

                    allowPointSelect: true,

                    cursor: 'pointer',

                    dataLabels: [{

                        enabled: true,

                        distance: 20

                    }, {

                        enabled: true,

                        distance: -40,

                        format: '{point.percentage:.0f}%',

                        style: {

                            fontSize: '1.2em',

                            textOutline: 'none',

                            opacity: 0.7

                        },

                        filter: {

                            operator: '>',

                            property: 'percentage',

                            value: 10

                        }

                    }]

                }

            },

            series: [

                {

                    name: 'Percentage',

                    colorByPoint: true,

                    data: [

                        {

                            name: 'Selesai',

                            y: @json($statusFilled['finished_all_sa'])

                        },

                        {

                            name: 'Belum Selesai',

                            y: @json($statusFilled['unfinished_all_sa'])

                        }

                    ]

                }

            ]

        });

        Highcharts.chart('pie2', {

            chart: {

                type: 'pie'

            },

            title: {

                text: 'Selesai Penilaian Cakupan Kegiatan Self Assessment'

            },

            tooltip: {

                valueSuffix: '%'

            },

            plotOptions: {

                series: {

                    allowPointSelect: true,

                    cursor: 'pointer',

                    dataLabels: [{

                        enabled: true,

                        distance: 20

                    }, {

                        enabled: true,

                        distance: -40,

                        format: '{point.percentage:.0f}%',

                        style: {

                            fontSize: '1.2em',

                            textOutline: 'none',

                            opacity: 0.7

                        },

                        filter: {

                            operator: '>',

                            property: 'percentage',

                            value: 10

                        }

                    }]

                }

            },

            series: [

                {

                    name: 'Percentage',

                    colorByPoint: true,

                    data: [

                        {

                            name: 'Selesai',

                            y: @json($statusFilled['finished_performance_sa'])

                        },

                        {

                            name: 'Belum Selesai',

                            y: @json($statusFilled['unfinished_performance_sa'])

                        }

                    ]

                }

            ]

        });

        Highcharts.chart('pie3', {

            chart: {

                type: 'pie'

            },

            title: {

                text: 'Selesai Penilaian Management Self Assessment'

            },

            tooltip: {

                valueSuffix: '%'

            },

            plotOptions: {

                series: {

                    allowPointSelect: true,

                    cursor: 'pointer',

                    dataLabels: [{

                        enabled: true,

                        distance: 20

                    }, {

                        enabled: true,

                        distance: -40,

                        format: '{point.percentage:.0f}%',

                        style: {

                            fontSize: '1.2em',

                            textOutline: 'none',

                            opacity: 0.7

                        },

                        filter: {

                            operator: '>',

                            property: 'percentage',

                            value: 10

                        }

                    }]

                }

            },

            series: [

                {

                    name: 'Percentage',

                    colorByPoint: true,

                    data: [

                        {

                            name: 'Selesai',

                            y: @json($statusFilled['finished_management_sa'])

                        },

                        {

                            name: 'Belum Selesai',

                            y: @json($statusFilled['unfinished_management_sa'])

                        }

                    ]

                }

            ]

        });

        Highcharts.chart('pie4', {

            chart: {

                type: 'pie'

            },

            title: {

                text: 'Selesai Tervalidasi'

            },

            tooltip: {

                valueSuffix: '%'

            },

            plotOptions: {

                series: {

                    allowPointSelect: true,

                    cursor: 'pointer',

                    dataLabels: [{

                        enabled: true,

                        distance: 20

                    }, {

                        enabled: true,

                        distance: -40,

                        format: '{point.percentage:.0f}%',

                        style: {

                            fontSize: '1.2em',

                            textOutline: 'none',

                            opacity: 0.7

                        },

                        filter: {

                            operator: '>',

                            property: 'percentage',

                            value: 10

                        }

                    }]

                }

            },

            series: [

                {

                    name: 'Percentage',

                    colorByPoint: true,

                    data: [

                        {

                            name: 'Selesai',

                            y: @json($statusFilled['finished_all'])

                        },

                        {

                            name: 'Belum Selesai',

                            y: @json($statusFilled['unfinished_all'])

                        }

                    ]

                }

            ]

        });

        Highcharts.chart('pie5', {

            chart: {

                type: 'pie'

            },

            title: {

                text: 'Selesai Penilaian Cakupan Kegiatan Tervalidasi'

            },

            tooltip: {

                valueSuffix: '%'

            },

            plotOptions: {

                series: {

                    allowPointSelect: true,

                    cursor: 'pointer',

                    dataLabels: [{

                        enabled: true,

                        distance: 20

                    }, {

                        enabled: true,

                        distance: -40,

                        format: '{point.percentage:.0f}%',

                        style: {

                            fontSize: '1.2em',

                            textOutline: 'none',

                            opacity: 0.7

                        },

                        filter: {

                            operator: '>',

                            property: 'percentage',

                            value: 10

                        }

                    }]

                }

            },

            series: [

                {

                    name: 'Percentage',

                    colorByPoint: true,

                    data: [

                        {

                            name: 'Selesai',

                            y: @json($statusFilled['finished_performance'])

                        },

                        {

                            name: 'Belum Selesai',

                            y: @json($statusFilled['unfinished_performance'])

                        }

                    ]

                }

            ]

        });

        Highcharts.chart('pie6', {

            chart: {

                type: 'pie'

            },

            title: {

                text: 'Selesai Penilaian Management Tervalidasi'

            },

            tooltip: {

                valueSuffix: '%'

            },

            plotOptions: {

                series: {

                    allowPointSelect: true,

                    cursor: 'pointer',

                    dataLabels: [{

                        enabled: true,

                        distance: 20

                    }, {

                        enabled: true,

                        distance: -40,

                        format: '{point.percentage:.0f}%',

                        style: {

                            fontSize: '1.2em',

                            textOutline: 'none',

                            opacity: 0.7

                        },

                        filter: {

                            operator: '>',

                            property: 'percentage',

                            value: 10

                        }

                    }]

                }

            },

            series: [

                {

                    name: 'Percentage',

                    colorByPoint: true,

                    data: [

                        {

                            name: 'Selesai',

                            y: @json($statusFilled['finished_management'])

                        },

                        {

                            name: 'Belum Selesai',

                            y: @json($statusFilled['unfinished_management'])

                        }

                    ]

                }

            ]

        });

        Highcharts.chart('pie7', {

            chart: {

                type: 'pie'

            },

            title: {

                text: 'Kelompok Puskesmas Self Assessment'

            },

            tooltip: {

                valueSuffix: '%'

            },

            plotOptions: {

                series: {

                    allowPointSelect: true,

                    cursor: 'pointer',

                    dataLabels: [{

                        enabled: true,

                        distance: 20

                    }, {

                        enabled: true,

                        distance: -40,

                        format: '{point.percentage:.0f}%',

                        style: {

                            fontSize: '1.2em',

                            textOutline: 'none',

                            opacity: 0.7

                        },

                        filter: {

                            operator: '>',

                            property: 'percentage',

                            value: 10

                        }

                    }]

                }

            },

            series: [

                {

                    name: 'Percentage',

                    colorByPoint: true,

                    data: [

                        {

                            name: 'Belum Selesai',

                            y: @json($statusFilled['kelompok0_sa'])

                        },

                        {

                            name: 'Kelompok 1: Baik',

                            y: @json($statusFilled['kelompok1_sa'])

                        },

                        {

                            name: 'Kelompok 2: Cukup',

                            y: @json($statusFilled['kelompok2_sa'])

                        },

                        {

                            name: 'Kelompok 3: Kurang',

                            y: @json($statusFilled['kelompok3_sa'])

                        }

                    ]

                }

            ]

        });

        Highcharts.chart('pie8', {

            chart: {

                type: 'pie'

            },

            title: {

                text: 'Kelompok Puskesmas Tervalidasi'

            },

            tooltip: {

                valueSuffix: '%'

            },

            plotOptions: {

                series: {

                    allowPointSelect: true,

                    cursor: 'pointer',

                    dataLabels: [{

                        enabled: true,

                        distance: 20

                    }, {

                        enabled: true,

                        distance: -40,

                        format: '{point.percentage:.0f}%',

                        style: {

                            fontSize: '1.2em',

                            textOutline: 'none',

                            opacity: 0.7

                        },

                        filter: {

                            operator: '>',

                            property: 'percentage',

                            value: 10

                        }

                    }]

                }

            },

            series: [

                {

                    name: 'Percentage',

                    colorByPoint: true,

                    data: [

                        {

                            name: 'Belum Selesai',

                            y: @json($statusFilled['kelompok0'])

                        },

                        {

                            name: 'Kelompok 1: Baik',

                            y: @json($statusFilled['kelompok1'])

                        },

                        {

                            name: 'Kelompok 2: Cukup',

                            y: @json($statusFilled['kelompok2'])

                        },

                        {

                            name: 'Kelompok 3: Kurang',

                            y: @json($statusFilled['kelompok3'])

                        }

                    ]

                }

            ]

        });

        // ===== DINKES TREND CHART (MANAJEMEN & CAKUPAN KEGIATAN) =====

        @if(isset($scorecard))

        (function() {

            const trendCategories = ['TW 1', 'TW 2', 'TW 3', 'TW 4'];

            const trendSeries = @json($puskesmasTrends);
            const perfTrendSeries = @json($puskesmasPerformanceTrends ?? []);

            const activeType = {{ $type <= 4 ? $type : 4 }};

            // Helper format series
            const formatSeries = function(seriesList, activeColor) {
                return seriesList.map(series => ({
                    name: series.name,
                    data: series.data.map((val, i) => ({
                        y: val,
                        marker: {
                            radius: i === (activeType - 1) ? 6 : 3,
                            fillColor: i === (activeType - 1) ? activeColor : null,
                            lineColor: i === (activeType - 1) ? '#fff' : null,
                            lineWidth: i === (activeType - 1) ? 2 : 1,
                        }
                    })),
                    lineWidth: 2,
                    states: { hover: { lineWidth: 3 } }
                }));
            };

            const formattedSeries = formatSeries(trendSeries, '#2b6cb0');
            const formattedPerfSeries = formatSeries(perfTrendSeries, '#257C47');

            // 1. Chart Tren Nilai Manajemen
            Highcharts.chart('dinkesTrendChart', {

                chart: {

                    type: 'spline',

                    backgroundColor: 'transparent',

                    style: { fontFamily: "'Inter', sans-serif" }

                },

                title: { text: '' },

                credits: { enabled: false },

                xAxis: {

                    categories: trendCategories,

                    lineColor: '#e2e8f0',

                    tickColor: 'transparent',

                    labels: {

                        style: { color: '#718096', fontSize: '11px', fontWeight: '600' }

                    },

                    plotBands: [{

                        from: activeType - 1.5,

                        to: activeType - 0.5,

                        color: 'rgba(66, 153, 225, 0.05)',

                        borderWidth: 0

                    }]

                },

                yAxis: {

                    title: { text: 'Nilai Manajemen (0-10)', style: { color: '#718096', fontSize: '11px' } },

                    min: 0,

                    max: 10,

                    gridLineColor: '#f0f4f8',

                    gridLineDashStyle: 'ShortDash',

                    labels: {

                        format: '{value}',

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

                    formatter: function() {

                        if (this.y === null) return '<b>' + this.series.name + '</b><br>' + this.x + ': Belum ada data';

                        return '<b>' + this.series.name + '</b><br>' + this.x + ': <b>Nilai Manajemen: ' + this.y.toFixed(2) + '</b>';

                    }

                },

                plotOptions: {

                    spline: {

                        marker: {

                            enabled: true,

                            symbol: 'circle',

                            radius: 3

                        },

                        connectNulls: true

                    }

                },

                legend: {

                    enabled: true,

                    itemStyle: { fontSize: '10px', color: '#718096' },

                    maxHeight: 60

                },

                series: formattedSeries

            });

            // 2. Chart Tren Cakupan Kegiatan (Kinerja)
            Highcharts.chart('dinkesPerformanceTrendChart', {

                chart: {

                    type: 'spline',

                    backgroundColor: 'transparent',

                    style: { fontFamily: "'Inter', sans-serif" }

                },

                title: { text: '' },

                credits: { enabled: false },

                xAxis: {

                    categories: trendCategories,

                    lineColor: '#e2e8f0',

                    tickColor: 'transparent',

                    labels: {

                        style: { color: '#718096', fontSize: '11px', fontWeight: '600' }

                    },

                    plotBands: [{

                        from: activeType - 1.5,

                        to: activeType - 0.5,

                        color: 'rgba(37, 124, 71, 0.05)',

                        borderWidth: 0

                    }]

                },

                yAxis: {

                    title: { text: 'Capaian Kegiatan (%)', style: { color: '#718096', fontSize: '11px' } },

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

                    formatter: function() {

                        if (this.y === null) return '<b>' + this.series.name + '</b><br>' + this.x + ': Belum ada data';

                        return '<b>' + this.series.name + '</b><br>' + this.x + ': <b>Capaian: ' + this.y.toFixed(2) + '%</b>';

                    }

                },

                plotOptions: {

                    spline: {

                        marker: {

                            enabled: true,

                            symbol: 'circle',

                            radius: 3

                        },

                        connectNulls: true

                    }

                },

                legend: {

                    enabled: true,

                    itemStyle: { fontSize: '10px', color: '#718096' },

                    maxHeight: 60

                },

                series: formattedPerfSeries

            });

        })();

        @endif

        const _actions = {

            print: function (tag) {

                const doc = new jspdf.jsPDF({

                    orientation: 'l', // landscape

                });

                doc.autoTable({html: tag})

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

            document.querySelectorAll('[id$="SummarizePanel"]').forEach(function(p) {

                p.style.display = 'none';

            });

            document.querySelectorAll('[id^="btnSummarize"]').forEach(function(b) {

                b.classList.remove('active');

            });

            if (!isVisible) {

                panel.style.display = 'block';

                panel.style.animation = 'fadeSlideDown 0.2s ease';

                if (btn) btn.classList.add('active');

            }

        }

        // Tutup panel jika klik di luar

        document.addEventListener('click', function(event) {

            const panels = document.querySelectorAll('[id$="SummarizePanel"]');

            const btns = document.querySelectorAll('[id^="btnSummarize"]');

            let clickedInsideAny = false;

            panels.forEach(function(panel) {

                if (panel.contains(event.target)) clickedInsideAny = true;

            });

            btns.forEach(function(btn) {

                if (btn.contains(event.target)) clickedInsideAny = true;

            });

            if (!clickedInsideAny) {

                panels.forEach(function(p) { p.style.display = 'none'; });

                btns.forEach(function(b) { b.classList.remove('active'); });

            }

        });

        // =================================

        function initAxisLockedScroll(container) {

            if (!container) {

                return;

            }

            var lockedAxis = null;

            var unlockTimer = null;

            container.addEventListener('wheel', function (e) {

                var absX = Math.abs(e.deltaX);

                var absY = Math.abs(e.deltaY);

                if (absX < 1 && absY < 1) {

                    return;

                }

                if (!lockedAxis) {

                    lockedAxis = absX > absY ? 'x' : 'y';

                }

                e.preventDefault();

                if (lockedAxis === 'x') {

                    container.scrollLeft += e.deltaX;

                } else {

                    container.scrollTop += e.deltaY;

                }

                clearTimeout(unlockTimer);

                unlockTimer = setTimeout(function () {

                    lockedAxis = null;

                }, 120);

            }, {passive: false});

        }

        $(document).ready(function () {

            $('#region').select2({});

            document.querySelectorAll('.dashboard-table-scroll').forEach(function (el) {

                initAxisLockedScroll(el);

            });
        }); // End of document.ready

        function exportFullDashboard() {
            try {
                const wb = XLSX.utils.book_new();

                function getTableAoA(selector) {
                    const table = document.querySelector(selector);
                    if (!table) return [];
                    let aoa = [];
                    const rows = table.querySelectorAll('tr');
                    rows.forEach(row => {
                        let rowData = [];
                        const cells = row.querySelectorAll('th, td');
                        cells.forEach(cell => {
                            rowData.push(cell.innerText.trim());
                        });
                        aoa.push(rowData);
                    });
                    return aoa;
                }

                // ==========================================
                // SHEET 1: RINGKASAN
                // ==========================================
                let sheet1AoA = [
                    ['RINGKASAN DASHBOARD DINKES KAB/KOTA'],
                    ['Tahun', '{{ $year }}'],
                    ['Tipe Evaluasi', '{{ $type == 1 ? "Self Assessment" : "Validasi Dinkes" }}'],
                    [''],
                    ['SCORECARD'],
                    ['Jumlah Puskesmas', '{{ $totalPuskesmas ?? 0 }}'],
                    ['Total Indikator', '{{ $scorecard["total"] ?? 0 }}'],
                    ['Sudah Tervalidasi', '{{ $scorecard["validated"] ?? 0 }}'],
                    ['Belum Tervalidasi', '{{ $scorecard["unvalidated"] ?? 0 }}'],
                    [''],
                    ['KELOMPOK PUSKESMAS (Jumlah Puskesmas)'],
                    ['Kelompok 1 - Baik', '{{ $type == 1 ? ($statusFilled["kelompok1_sa"] ?? 0) : ($statusFilled["kelompok1"] ?? 0) }}'],
                    ['Kelompok 2 - Cukup', '{{ $type == 1 ? ($statusFilled["kelompok2_sa"] ?? 0) : ($statusFilled["kelompok2"] ?? 0) }}'],
                    ['Kelompok 3 - Kurang', '{{ $type == 1 ? ($statusFilled["kelompok3_sa"] ?? 0) : ($statusFilled["kelompok3"] ?? 0) }}'],
                    [''],
                    ['NILAI AKHIR KABUPATEN/KOTA (TERVALIDASI)'],
                    ['Nilai Akhir Manajemen (Skala 0-10)', '{{ number_format($nilaiAkhirKabKota["management_validated"] ?? 0, 2) }}'],
                    ['Kategori Manajemen', '{{ $nilaiAkhirKabKota["management_status"] ?? "-" }}'],
                    ['Nilai Akhir Cakupan Kegiatan (%)', '{{ number_format($nilaiAkhirKabKota["performance_validated"] ?? 0, 2) }}'],
                    ['Kategori Cakupan Kegiatan', '{{ $nilaiAkhirKabKota["performance_status"] ?? "-" }}'],
                    ['Kelompok Kinerja Kabupaten/Kota', '{{ $nilaiAkhirKabKota["kelompok_text"] ?? "-" }}'],
                    [''],
                    ['NILAI SELF ASSESSMENT KABUPATEN/KOTA (RATA-RATA)'],
                    ['Nilai Manajemen SA (Skala 0-10)', '{{ number_format($nilaiAkhirKabKota["management_sa"] ?? 0, 2) }}'],
                    ['Nilai Cakupan Kegiatan SA (%)', '{{ number_format($nilaiAkhirKabKota["performance_sa"] ?? 0, 2) }}'],
                    ['Puskesmas Tervalidasi', '{{ $nilaiAkhirKabKota["pusk_validated_count"] ?? 0 }} dari {{ $nilaiAkhirKabKota["total_puskesmas"] ?? 0 }}']
                ];
                
                const ws1 = XLSX.utils.aoa_to_sheet(sheet1AoA);
                XLSX.utils.book_append_sheet(wb, ws1, 'Ringkasan');

                // ==========================================
                // SHEET 2: DETAIL PUSKESMAS
                // ==========================================
                const ws2AoA = getTableAoA('#statusPengisianTable');
                const ws2 = XLSX.utils.aoa_to_sheet(ws2AoA.length ? ws2AoA : [['Tabel tidak ditemukan']]);
                XLSX.utils.book_append_sheet(wb, ws2, 'Detail Puskesmas');

                // ==========================================
                // SHEET 3: PER KATEGORI INDIKATOR
                // ==========================================
                let sheet3AoA = [];
                const klasterNames = [
                    'KLASTER 1 - MANAJEMEN', 
                    'KLASTER 2 - IBU HAMIL, BERSALIN & NIFAS', 
                    'KLASTER 3 - USIA PENDIDIKAN DAN REMAJA', 
                    'KLASTER 4 - USIA PRODUKTIF DAN LANSIA', 
                    'LINTAS KLASTER - PENGENDALIAN PENYAKIT'
                ];
                const categoryTables = [
                    '#managementIndikatorTable', 
                    '#performaKlaster2Table', 
                    '#performaKlaster3Table', 
                    '#performaKlaster4Table', 
                    '#performaKlaster5Table'
                ];
                
                categoryTables.forEach((selector, index) => {
                    sheet3AoA.push([klasterNames[index]]);
                    sheet3AoA.push([]);
                    const tableData = getTableAoA(selector);
                    sheet3AoA = sheet3AoA.concat(tableData);
                    sheet3AoA.push([]);
                    sheet3AoA.push([]);
                });
                const ws3 = XLSX.utils.aoa_to_sheet(sheet3AoA);
                XLSX.utils.book_append_sheet(wb, ws3, 'Per Kategori Indikator');

                // ==========================================
                // SHEET 4: PER INDIKATOR + NLG SUMMARY
                // ==========================================
                let sheet4AoA = [];
                const indikatorTables = [
                    '#tabelKlaster1Indikator', 
                    '#tabelKlaster2Indikator', 
                    '#tabelKlaster3Indikator', 
                    '#tabelKlaster4Indikator', 
                    '#tabelKlaster5Indikator'
                ];
                
                const nlgSummaries = [
                    `{{ $managementIndikatorSummary['summary_text'] ?? '-' }}`,
                    `{{ $klaster2IndikatorSummary['summary_text'] ?? '-' }}`,
                    `{{ $klaster3IndikatorSummary['summary_text'] ?? '-' }}`,
                    `{{ $klaster4IndikatorSummary['summary_text'] ?? '-' }}`,
                    `{{ $klaster5IndikatorSummary['summary_text'] ?? '-' }}`
                ];
                const nlgInsights = [
                    `{{ $managementIndikatorSummary['insight_text'] ?? '-' }}`,
                    `{{ $klaster2IndikatorSummary['insight_text'] ?? '-' }}`,
                    `{{ $klaster3IndikatorSummary['insight_text'] ?? '-' }}`,
                    `{{ $klaster4IndikatorSummary['insight_text'] ?? '-' }}`,
                    `{{ $klaster5IndikatorSummary['insight_text'] ?? '-' }}`
                ];

                indikatorTables.forEach((selector, index) => {
                    sheet4AoA.push([klasterNames[index]]);
                    sheet4AoA.push([]);
                    const tableData = getTableAoA(selector);
                    sheet4AoA = sheet4AoA.concat(tableData);
                    sheet4AoA.push([]);
                    sheet4AoA.push(['SUMMARY:', nlgSummaries[index]]);
                    sheet4AoA.push(['INSIGHT:', nlgInsights[index]]);
                    sheet4AoA.push([]);
                    sheet4AoA.push([]);
                });

                const ws4 = XLSX.utils.aoa_to_sheet(sheet4AoA);
                XLSX.utils.book_append_sheet(wb, ws4, 'Per Indikator');

                // ==========================================
                // EXPORT
                // ==========================================
                let date = new Date().toJSON().slice(0, 10);
                XLSX.writeFile(wb, `Export_Dashboard_KabKota_${date}.xlsx`);
            } catch (e) {
                console.error(e);
                alert('Terjadi kesalahan saat mengekspor Excel: ' + e.message);
            }
        }



</script>

@endsection