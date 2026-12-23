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
        .select2-selection__rendered { line-height: 40px !important; }
        .select2-container .select2-selection--single { height: 45px !important; }
        .select2-selection__arrow { height: 37px !important; }

        .dashboard-table-scroll { height: 500px; overflow: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; }
        .dashboard-table-scroll thead th { position: sticky; top: 0; z-index: 2; background-color: #f6f9fc; box-shadow: inset 0 -1px 0 #dee2e6; }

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
    </style>
@endsection

@section('content')
    @include('admin.layouts.headers.without-card')
    @include('admin.dinkes.main.assessment.help_index_performance')
    @include('admin.dinkes.main.assessment.help_index_management')
    @include('admin.dinkes.main.assessment.help_index_puskesmas')

    <div class="container-fluid mt--9">

        {{-- ===== BREADCRUMB + EXPORT ===== --}}
        <div class="row align-items-center">
            <div class="col-12 col-lg-6 mb-2 mb-lg-0">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
                    </ol>
                </nav>
            </div>
            <div class="col-12 col-lg-6">
                <div class="d-flex flex-column flex-sm-row justify-content-lg-end align-items-stretch align-items-sm-center" style="gap: 8px;">
                    <a href="{{ route('admin.dashboard.prov.export', ['year_filter' => $year, 'type_filter' => $type]) }}"
                       class="btn btn-sm btn-success m-0">
                        <i class="fas fa-file-excel mr-1"></i> Export Dashboard Excel
                    </a>
                    <a href="{{ route('admin.dashboard.consolidated.export', ['year_filter' => $year, 'type_filter' => $type, 'scope' => 'prov']) }}"
                       class="btn btn-sm btn-danger m-0">
                        <i class="fas fa-file-pdf mr-1"></i> Download Laporan PDF
                    </a>
                </div>
            </div>
        </div>

        {{-- ===== CARD FILTER ===== --}}
        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row d-flex align-items-center">
                            <div class="col-12 col-lg-5 mb-3 mb-lg-0">
                                <h3 class="mb-0">{{$title}} Provinsi Jawa Barat</h3>
                                <small class="mb-0">Laporan {{ $type <= 4 ? 'Triwulan '.$type : ($type == 6 ? 'Tahunan (Berbasis TW 4)' : 'Tahunan') }} - Tahun {{$year}}</small>
                            </div>
                            <div class="col-12 col-lg-7">
                                <form action="" method="get">
                                    <div class="row">
                                        <div class="col-12 col-md-5 mb-3">
                                            <select name="type_filter" class="form-control">
                                                <option value="1" @if($type==1) selected @endif>Laporan Triwulan 1</option>
                                                <option value="2" @if($type==2) selected @endif>Laporan Triwulan 2</option>
                                                <option value="3" @if($type==3) selected @endif>Laporan Triwulan 3</option>
                                                <option value="4" @if($type==4) selected @endif>Laporan Triwulan 4</option>
                                                <option value="5" @if($type==5) selected @endif>Laporan Tahunan</option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-5 mb-3">
                                            <select name="year_filter" class="form-control">
                                                @for($y = date('Y'); $y >= 2023; $y--)
                                                    <option value="{{ $y }}" @if($year==$y) selected @endif>Tahun {{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-2 mb-3">
                                            <button type="submit" class="btn btn-warning btn-block">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== SCORECARD PROVINSI ===== --}}
            <div class="col-12 mt-3 mb-3 mb-xl-0">
                <div class="card card-profile shadow border-0 text-center p-4">
                    <h2 class="mb-1" style="font-weight: 700; color: #172b4d;">Status Validasi Penilaian EPKP Provinsi</h2>
                    <h4 class="text-muted mb-4">Provinsi Jawa Barat — Laporan {{ $type <= 4 ? 'Triwulan '.$type : ($type == 6 ? 'Tahunan (Berbasis TW 4)' : 'Tahunan') }} {{$year}}</h4>
                    <div class="row text-center mt-3 mb-2">
                        <div class="col-6 col-md-3 mb-3">
                            <h5 class="text-uppercase text-muted mb-2">Total Kab / Kota</h5>
                            <h1 class="display-3 font-weight-bold mb-0 text-info">{{ $scorecardProv['total_region'] ?? 27 }}</h1>
                            <p class="text-sm mb-0 text-muted">{{ $scorecardProv['region_filled'] ?? 0 }} Kab/Kota mengisi</p>
                        </div>
                        <div class="col-6 col-md-3 mb-3 border-md-left">
                            <h5 class="text-uppercase text-muted mb-2">Total Puskesmas</h5>
                            <h1 class="display-3 font-weight-bold mb-0 text-dark">{{ number_format($scorecardProv['total_puskesmas'] ?? 0, 0, ',', '.') }}</h1>
                            <p class="text-sm mb-0 text-muted">di seluruh Jawa Barat</p>
                        </div>
                        <div class="col-6 col-md-3 mb-3 border-md-left border-md-right">
                            <h5 class="text-uppercase text-muted mb-2">Puskesmas Tervalidasi</h5>
                            <h1 class="display-3 font-weight-bold mb-0 text-success">{{ number_format($scorecardProv['puskesmas_validated'] ?? 0, 0, ',', '.') }}</h1>
                            @php
                                $totalPusk = $scorecardProv['total_puskesmas'] ?? 0;
                                $puskVal   = $scorecardProv['puskesmas_validated'] ?? 0;
                                $pctPuskVal = $totalPusk > 0 ? round(($puskVal / $totalPusk) * 100, 1) : 0;
                            @endphp
                            <p class="text-sm mb-0 text-success"><i class="fas fa-check-circle mr-1"></i>{{$pctPuskVal}}% dari total</p>
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <h5 class="text-uppercase text-muted mb-2">Belum Tervalidasi</h5>
                            @php $puskUnval = max(0, $totalPusk - $puskVal); @endphp
                            <h1 class="display-3 font-weight-bold mb-0 text-danger">{{ number_format($puskUnval, 0, ',', '.') }}</h1>
                            <p class="text-sm mb-0 text-danger"><i class="fas fa-exclamation-circle mr-1"></i>menunggu verifikasi</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== NILAI AKHIR PROVINSI ===== --}}
            @if(isset($nilaiAkhirProv))
            <div class="col-12 mt-2">
                <div class="card shadow border-0" style="border-radius: 16px; overflow: hidden;">
                    <div class="card-header bg-gradient-default text-white border-0 pb-3">
                        <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                            <div class="icon icon-shape bg-white text-default rounded-circle shadow mr-3"
                                 style="width:42px;height:42px;min-width:42px;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-trophy text-warning" style="font-size:18px;"></i>
                            </div>
                            <div>
                                <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;opacity:.75;">Rekapitulasi Provinsi</span>
                                <h3 class="mb-0 text-white" style="font-weight:700;">Nilai Akhir Provinsi Jawa Barat</h3>
                            </div>
                            @php
                                $np = $nilaiAkhirProv;
                                $npKelompok = $np['kelompok'] ?? 0;
                                $npBadgeClass = $npKelompok == 3 ? 'badge-success' : ($npKelompok == 2 ? 'badge-warning' : ($npKelompok == 1 ? 'badge-danger' : 'badge-secondary'));
                            @endphp
                            <div class="ml-auto text-right">
                                <span class="badge {{ $npBadgeClass }} badge-lg" style="font-size:13px;padding:8px 16px;border-radius:8px;">
                                    <i class="fas fa-layer-group mr-1"></i>{{ $np['kelompok_text'] ?? 'Belum Selesai' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pb-3">
                        <div class="row">
                            {{-- Nilai Manajemen --}}
                            <div class="col-md-5 mb-3">
                                <div class="p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#64748b;">Klaster 1</span>
                                            <h6 class="mb-0 font-weight-bold text-dark">Rata-rata Nilai Manajemen Kab/Kota</h6>
                                        </div>
                                        @php $ms = $np['management_score'] ?? 0; $mBadge = $ms==3 ? 'badge-success' : ($ms==2 ? 'badge-warning' : ($ms==1 ? 'badge-danger' : 'badge-secondary')); @endphp
                                        <span class="badge {{ $mBadge }}" style="font-size:11px;padding:5px 10px;">{{ $np['management_status'] ?? '-' }}</span>
                                    </div>
                                    <div class="d-flex align-items-end mt-1">
                                        <h2 class="mb-0 font-weight-bold text-default" style="font-size:2.2rem;line-height:1;">{{ number_format($np['management_validated'] ?? 0, 2) }}</h2>
                                        <span class="ml-1 text-muted" style="font-size:12px;margin-bottom:4px;">/ 10</span>
                                    </div>
                                    @php $mgmtPct = min(100, (($np['management_validated'] ?? 0) / 10) * 100); @endphp
                                    <div class="progress mt-2" style="height:8px;border-radius:4px;">
                                        <div class="progress-bar {{ $ms==3 ? 'bg-success' : ($ms==2 ? 'bg-warning' : 'bg-danger') }}" style="width:{{ $mgmtPct }}%;border-radius:4px;"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="text-muted">Rata-rata Tervalidasi Kab/Kota</small>
                                        <small class="text-muted">SA: <strong>{{ number_format($np['management_sa'] ?? 0, 2) }}</strong></small>
                                    </div>
                                </div>
                            </div>
                            {{-- Nilai Kinerja --}}
                            <div class="col-md-5 mb-3">
                                <div class="p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#64748b;">Klaster 2 s/d Lintas Klaster</span>
                                            <h6 class="mb-0 font-weight-bold text-dark">Rata-rata Cakupan Kegiatan Kab/Kota</h6>
                                        </div>
                                        @php $ps = $np['performance_score'] ?? 0; $pBadge = $ps==3 ? 'badge-success' : ($ps==2 ? 'badge-warning' : ($ps==1 ? 'badge-danger' : 'badge-secondary')); @endphp
                                        <span class="badge {{ $pBadge }}" style="font-size:11px;padding:5px 10px;">{{ $np['performance_status'] ?? '-' }}</span>
                                    </div>
                                    <div class="d-flex align-items-end mt-1">
                                        <h2 class="mb-0 font-weight-bold text-primary" style="font-size:2.2rem;line-height:1;">{{ number_format($np['performance_validated'] ?? 0, 2) }}</h2>
                                        <span class="ml-1 text-muted" style="font-size:12px;margin-bottom:4px;">%</span>
                                    </div>
                                    @php $perfPct = min(100, $np['performance_validated'] ?? 0); @endphp
                                    <div class="progress mt-2" style="height:8px;border-radius:4px;">
                                        <div class="progress-bar {{ $ps==3 ? 'bg-success' : ($ps==2 ? 'bg-warning' : 'bg-danger') }}" style="width:{{ $perfPct }}%;border-radius:4px;"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="text-muted">Rata-rata Tervalidasi Kab/Kota</small>
                                        <small class="text-muted">SA: <strong>{{ number_format($np['performance_sa'] ?? 0, 2) }}%</strong></small>
                                    </div>
                                </div>
                            </div>
                            {{-- Info Kab/Kota & Puskesmas --}}
                            <div class="col-md-2 mb-3">
                                <div class="p-3 rounded text-center" style="background:#f8fafc;border:1px solid #e2e8f0;height:100%;display:flex;flex-direction:column;justify-content:center;">
                                    <i class="fas fa-city text-info mb-2" style="font-size:24px;"></i>
                                    <h4 class="mb-0 font-weight-bold text-info">{{ $np['region_validated_count'] ?? 0 }} / {{ $np['total_region'] ?? 27 }}</h4>
                                    <small class="text-muted">Kab/Kota Terisi</small>
                                    <hr class="my-2">
                                    <h4 class="mb-0 font-weight-bold text-success">{{ number_format($np['pusk_validated_count'] ?? 0, 0, ',', '.') }}</h4>
                                    <small class="text-muted">Puskesmas Tervalidasi</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- ===== TREN TRIWULAN KAB/KOTA ===== --}}
            <div class="col-12 mt-4">
                <div class="row">
                    {{-- Tren Manajemen --}}
                    <div class="col-lg-6 col-12 mb-4">
                        <div class="card shadow border-0" style="border-radius: 16px; height: 100%; overflow: hidden;">
                            <div class="card-header bg-white border-0 pb-0 pt-4 px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#4299e1;">Klaster 1</span>
                                        <h4 class="mb-0 font-weight-bold" style="color:#2d3748;">Tren Nilai Manajemen Kab/Kota</h4>
                                        <small class="text-muted">Skala 0–10 (Triwulan 1–4 Tahun {{$year}})</small>
                                    </div>
                                    <span class="badge badge-primary px-3 py-2" style="border-radius:12px;font-size:11px;">TW 1–4</span>
                                </div>
                            </div>
                            <div class="card-body px-3 pb-3">
                                <div id="provManagementTrendChart" style="height:380px;"></div>
                            </div>
                        </div>
                    </div>
                    {{-- Tren Cakupan Kegiatan --}}
                    <div class="col-lg-6 col-12 mb-4">
                        <div class="card shadow border-0" style="border-radius: 16px; height: 100%; overflow: hidden;">
                            <div class="card-header bg-white border-0 pb-0 pt-4 px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#38a169;">Klaster 2–5 / Kinerja</span>
                                        <h4 class="mb-0 font-weight-bold" style="color:#2d3748;">Tren Cakupan Kegiatan Kab/Kota</h4>
                                        <small class="text-muted">Persentase Capaian % (Triwulan 1–4 Tahun {{$year}})</small>
                                    </div>
                                    <span class="badge badge-success px-3 py-2" style="border-radius:12px;font-size:11px;">TW 1–4</span>
                                </div>
                            </div>
                            <div class="card-body px-3 pb-3">
                                <div id="provPerformanceTrendChart" style="height:380px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== TOP 10 KAB/KOTA ===== --}}
            <div class="row mt-3">
                <div class="col-12 mb-4">
                    <div class="card shadow border-0" style="border-radius:16px;">
                        <div class="card-header bg-white border-0 pb-0 pt-4 px-4">
                            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#a0aec0;">Peringkat Capaian</span>
                            <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:8px;">
                                <h3 class="mb-1" style="color:#2d3748;font-weight:700;">Klasemen Kab/Kota Per Klaster &amp; Keseluruhan</h3>
                                <span class="badge badge-pill px-3 py-1" style="background:#edf2f7;color:#4a5568;font-size:11px;font-weight:700;">
                                    Menampilkan semua {{ count($top10Overall ?? []) }} Kab/Kota
                                </span>
                            </div>
                            <small class="text-muted">Berdasarkan data {{ $type <= 4 ? 'Triwulan '.$type : ($type == 6 ? 'Tahunan (Berbasis TW 4)' : 'Tahunan') }} {{ $year }}</small>

                            <ul class="nav nav-tabs mt-3" id="top10ProvTabs" role="tablist" style="border-bottom:2px solid #e2e8f0;">
                                <li class="nav-item"><a class="nav-link active font-weight-bold" data-toggle="tab" href="#prov-tab-overall" style="font-size:13px;"><i class="fas fa-trophy mr-1" style="color:#f6ad55;"></i> Rekap Keseluruhan</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#prov-tab-c1" style="font-size:13px;"><i class="fas fa-cogs mr-1" style="color:#4299e1;"></i> Klaster 1</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#prov-tab-c2" style="font-size:13px;"><i class="fas fa-baby mr-1" style="color:#68d391;"></i> Klaster 2</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#prov-tab-c3" style="font-size:13px;"><i class="fas fa-heartbeat mr-1" style="color:#ed64a6;"></i> Klaster 3</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#prov-tab-c4" style="font-size:13px;"><i class="fas fa-disease mr-1" style="color:#b794f4;"></i> Klaster 4</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#prov-tab-c5" style="font-size:13px;"><i class="fas fa-hand-holding-heart mr-1" style="color:#f6ad55;"></i> Lintas Klaster</a></li>
                            </ul>
                        </div>

                        <div class="card-body px-4 pt-3">
                            <div class="tab-content">

                                {{-- TAB: REKAP KESELURUHAN --}}
                                <div class="tab-pane fade show active" id="prov-tab-overall" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0 w-100" style="font-size:12.5px;">
                                            <thead>
                                                <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                                                    <th class="text-center py-3 px-2" style="width:50px;color:#4a5568;font-weight:700;text-transform:uppercase;font-size:11px;">Rank</th>
                                                    <th class="py-3 px-2" style="color:#4a5568;font-weight:700;text-transform:uppercase;font-size:11px;">Kabupaten / Kota</th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#ebf8ff;color:#2b6cb0;font-size:10.5px;font-weight:700;">Klaster 1</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;font-weight:600;">Manajemen (0-10)</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#f0fff4;color:#276749;font-size:10.5px;font-weight:700;">Klaster 2</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Ibu &amp; Anak</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#fff5f7;color:#b83280;font-size:10.5px;font-weight:700;">Klaster 3</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Usia Produktif</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#faf5ff;color:#6b46c1;font-size:10.5px;font-weight:700;">Klaster 4</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Penyakit Menular</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#fffaf0;color:#c05621;font-size:10.5px;font-weight:700;">Lintas Klaster</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Klaster 5</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2" style="background:#fffaf0;border-left:2px solid #feebc8;">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#dd6b20;color:#fff;font-size:10.5px;font-weight:700;">Nilai Kinerja</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Rata-rata Capaian</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($top10Overall as $i => $item)
                                                    @php
                                                        $bgRow = $i==0 ? 'background:#fffdf5;' : ($i==1 ? 'background:#fbfcfe;' : ($i==2 ? 'background:#f8fff9;' : ''));
                                                        $rankBadges = [
                                                            0 => ['bg'=>'#fffaf0','border'=>'#fbd38d','color'=>'#c05621','icon'=>'fas fa-trophy'],
                                                            1 => ['bg'=>'#f7fafc','border'=>'#cbd5e0','color'=>'#4a5568','icon'=>'fas fa-medal'],
                                                            2 => ['bg'=>'#fffff0','border'=>'#fefcbf','color'=>'#975a16','icon'=>'fas fa-award'],
                                                        ];
                                                    @endphp
                                                    <tr style="{{ $bgRow }} border-bottom:1px solid #edf2f7;">
                                                        <td class="text-center py-3 align-middle">
                                                            @if($i < 3)
                                                                <div class="d-inline-flex align-items-center justify-content-center"
                                                                     style="width:32px;height:32px;border-radius:8px;background:{{ $rankBadges[$i]['bg'] }};border:1.5px solid {{ $rankBadges[$i]['border'] }};color:{{ $rankBadges[$i]['color'] }};font-weight:800;font-size:12px;">
                                                                    <i class="{{ $rankBadges[$i]['icon'] }}"></i>
                                                                </div>
                                                            @else
                                                                <div class="d-inline-flex align-items-center justify-content-center"
                                                                     style="width:28px;height:28px;border-radius:6px;background:#edf2f7;color:#718096;font-weight:700;font-size:12px;">{{ $i+1 }}</div>
                                                            @endif
                                                        </td>
                                                        <td class="py-3 align-middle">
                                                            <div class="font-weight-bold text-dark" style="font-size:13.5px;line-height:1.3;">{{ $item['name'] }}</div>
                                                            <div class="d-flex align-items-center mt-1">
                                                                @php
                                                                    $katKK = $item['kategori'] ?? null;
                                                                    $badgeStyleKK = 'background: #edf2f7; color: #718096;';
                                                                    if ($katKK === 'Baik') {
                                                                        $badgeStyleKK = 'background: #def7ec; color: #03543f;';
                                                                    } elseif ($katKK === 'Cukup') {
                                                                        $badgeStyleKK = 'background: #feecdc; color: #92400e;';
                                                                    } elseif ($katKK === 'Kurang') {
                                                                        $badgeStyleKK = 'background: #fde8e8; color: #9b1c1c;';
                                                                    }
                                                                @endphp
                                                                @if($katKK && $katKK !== '-')
                                                                    <span class="badge badge-pill mr-1 px-2 py-0" style="{{ $badgeStyleKK }} font-size: 10px; font-weight: 700;">
                                                                        Kategori {{ $katKK }}
                                                                    </span>
                                                                @endif
                                                                <small class="text-muted" style="font-size:10.5px;">Dinas Kesehatan</small>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3 align-middle">
                                                            @php $c1 = $item['mgmt_score'] ?? 0; @endphp
                                                            <div class="font-weight-bold" style="color:#2b6cb0;font-size:13px;">{{ number_format($c1,2) }}</div>
                                                            <div class="progress mt-1" style="height:5px;background:#edf2f7;border-radius:4px;max-width:80px;margin:0 auto;">
                                                                <div class="progress-bar" style="width:{{ min($c1*10,100) }}%;background:linear-gradient(90deg,#4299e1,#63b3ed);border-radius:4px;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3 align-middle">
                                                            @php $c2 = $item['c2_score'] ?? 0; @endphp
                                                            <div class="font-weight-bold" style="color:#276749;font-size:13px;">{{ number_format($c2,1) }}%</div>
                                                            <div class="progress mt-1" style="height:5px;background:#edf2f7;border-radius:4px;max-width:80px;margin:0 auto;">
                                                                <div class="progress-bar" style="width:{{ min($c2,100) }}%;background:linear-gradient(90deg,#38a169,#68d391);border-radius:4px;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3 align-middle">
                                                            @php $c3 = $item['c3_score'] ?? 0; @endphp
                                                            <div class="font-weight-bold" style="color:#b83280;font-size:13px;">{{ number_format($c3,1) }}%</div>
                                                            <div class="progress mt-1" style="height:5px;background:#edf2f7;border-radius:4px;max-width:80px;margin:0 auto;">
                                                                <div class="progress-bar" style="width:{{ min($c3,100) }}%;background:linear-gradient(90deg,#ed64a6,#f687b3);border-radius:4px;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3 align-middle">
                                                            @php $c4 = $item['c4_score'] ?? 0; @endphp
                                                            <div class="font-weight-bold" style="color:#6b46c1;font-size:13px;">{{ number_format($c4,1) }}%</div>
                                                            <div class="progress mt-1" style="height:5px;background:#edf2f7;border-radius:4px;max-width:80px;margin:0 auto;">
                                                                <div class="progress-bar" style="width:{{ min($c4,100) }}%;background:linear-gradient(90deg,#805ad5,#b794f4);border-radius:4px;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3 align-middle">
                                                            @php $c5 = $item['c5_score'] ?? 0; @endphp
                                                            <div class="font-weight-bold" style="color:#c05621;font-size:13px;">{{ number_format($c5,1) }}%</div>
                                                            <div class="progress mt-1" style="height:5px;background:#edf2f7;border-radius:4px;max-width:80px;margin:0 auto;">
                                                                <div class="progress-bar" style="width:{{ min($c5,100) }}%;background:linear-gradient(90deg,#dd6b20,#f6ad55);border-radius:4px;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3 align-middle" style="background:#fffaf0;border-left:2px solid #feebc8;">
                                                            @php $sc = $item['score'] ?? 0; @endphp
                                                            <div class="font-weight-bold" style="font-size:14.5px;color:#c05621;">{{ number_format($sc,1) }}%</div>
                                                            <div class="progress mt-1" style="height:6px;background:#feebc8;border-radius:4px;max-width:90px;margin:0 auto;">
                                                                <div class="progress-bar" style="width:{{ min($sc,100) }}%;background:linear-gradient(90deg,#dd6b20,#f6ad55);border-radius:4px;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3 align-middle">
                                                            <a href="{{ route('admin.main.dashboard.dinkes', ['year_filter' => $year, 'type_filter' => $type, 'region' => $item['id']]) }}"
                                                               class="btn btn-sm btn-detail-puskesmas"
                                                               title="Lihat Dashboard Dinkes {{ $item['name'] }}">
                                                                <i class="fas fa-chart-bar mr-1"></i> Detail
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="9" class="text-center text-muted py-5"><i class="fas fa-inbox fa-2x mb-2 text-gray-300 d-block"></i>Belum ada data capaian Kab/Kota untuk periode ini</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- TABS Klaster 1-5 --}}
                                @php
                                    $provClusterTabs = [
                                        'prov-tab-c1' => ['label'=>'Klaster 1 – Manajemen',         'data'=>$top10Cluster1 ?? [], 'scale'=>'10',  'unit'=>'',  'color'=>'linear-gradient(90deg,#4299e1,#63b3ed)', 'textColor'=>'#2b6cb0', 'scoreKey'=>'mgmt_score'],
                                        'prov-tab-c2' => ['label'=>'Klaster 2 – Ibu, Hamil & Anak', 'data'=>$top10Cluster2 ?? [], 'scale'=>'100', 'unit'=>'%', 'color'=>'linear-gradient(90deg,#38a169,#68d391)', 'textColor'=>'#276749', 'scoreKey'=>'c2_score'],
                                        'prov-tab-c3' => ['label'=>'Klaster 3 – Usia Produktif',    'data'=>$top10Cluster3 ?? [], 'scale'=>'100', 'unit'=>'%', 'color'=>'linear-gradient(90deg,#d53f8c,#f687b3)', 'textColor'=>'#b83280', 'scoreKey'=>'c3_score'],
                                        'prov-tab-c4' => ['label'=>'Klaster 4 – Penyakit Menular',  'data'=>$top10Cluster4 ?? [], 'scale'=>'100', 'unit'=>'%', 'color'=>'linear-gradient(90deg,#805ad5,#b794f4)', 'textColor'=>'#6b46c1', 'scoreKey'=>'c4_score'],
                                        'prov-tab-c5' => ['label'=>'Lintas Klaster',                'data'=>$top10Cluster5 ?? [], 'scale'=>'100', 'unit'=>'%', 'color'=>'linear-gradient(90deg,#dd6b20,#f6ad55)', 'textColor'=>'#c05621', 'scoreKey'=>'c5_score'],
                                    ];
                                @endphp

                                @foreach($provClusterTabs as $tabId => $tabCfg)
                                    <div class="tab-pane fade" id="{{ $tabId }}" role="tabpanel">
                                        <div class="px-1 py-2">
                                            <p class="text-muted mb-3" style="font-size:12px;">
                                                <i class="fas fa-info-circle mr-1"></i>{{ $tabCfg['label'] }}
                                                @if($tabCfg['scale']=='10') — Nilai skala 0–10 @else — Capaian dalam persen (%) @endif
                                            </p>
                                            <div class="row">
                                                @forelse($tabCfg['data'] as $idx => $rItem)
                                                    @php
                                                        $sc = $rItem[$tabCfg['scoreKey']] ?? $rItem['score'] ?? 0;
                                                        $barWidth = $tabCfg['scale']=='10' ? min($sc*10,100) : min($sc,100);
                                                        $rankBg    = $idx==0 ? '#fff3cd' : ($idx==1 ? '#e2e8f0' : ($idx==2 ? '#f0fff4' : '#f7fafc'));
                                                        $rankColor = $idx==0 ? '#b7791f' : ($idx==1 ? '#4a5568' : ($idx==2 ? '#22543d' : '#718096'));
                                                        $rankBorder= $idx==0 ? '#fbe380' : ($idx==1 ? '#cbd5e0' : ($idx==2 ? '#c6f6d5' : '#e2e8f0'));
                                                    @endphp
                                                    <div class="col-md-6 col-lg-4 mb-3">
                                                        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;box-shadow:0 1px 4px rgba(0,0,0,.05);">
                                                            <div class="d-flex align-items-center">
                                                                <div class="d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                                                     style="width:34px;height:34px;border-radius:9px;font-weight:800;font-size:14px;background:{{ $rankBg }};color:{{ $rankColor }};border:1px solid {{ $rankBorder }};">
                                                                    {{ $idx+1 }}
                                                                </div>
                                                                <div class="flex-grow-1" style="min-width:0;">
                                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                                        <span class="font-weight-bold text-dark text-truncate" style="font-size:12px;max-width:140px;" title="{{ $rItem['name'] }}">
                                                                            {{ $rItem['name'] }}
                                                                        </span>
                                                                        <span class="font-weight-bold ml-1 flex-shrink-0" style="font-size:13px;color:{{ $tabCfg['textColor'] }};">
                                                                            {{ number_format($sc, $tabCfg['scale']=='10' ? 2 : 1) }}{{ $tabCfg['unit'] }}
                                                                        </span>
                                                                    </div>
                                                                    <div style="background:#edf2f7;border-radius:10px;height:6px;overflow:hidden;">
                                                                        <div style="width:{{ $barWidth }}%;background:{{ $tabCfg['color'] }};height:100%;border-radius:10px;transition:width .5s;"></div>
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
            </div>{{-- end row Klasemen Kab/Kota --}}

            {{-- ===== KLASEMEN 10 TERBAIK PUSKESMAS SE-JAWA BARAT ===== --}}
            <div class="row mt-4 mb-4">
                <div class="col-12">
                    <div class="card shadow-sm" style="border-radius:16px;border:none;">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#a0aec0;">Peringkat Puskesmas Tingkat Provinsi</span>
                            <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:8px;">
                                <h3 class="mb-1" style="color:#2d3748;font-weight:700;">Klasemen 10 Terbaik Puskesmas se-Jawa Barat</h3>
                                <span class="badge badge-pill px-3 py-1" style="background:#e6fffa;color:#234e52;font-size:11px;font-weight:700;">
                                    Top 10 Puskesmas Se-Jabar
                                </span>
                            </div>
                            <small class="text-muted">Berdasarkan data {{ $type <= 4 ? 'Triwulan '.$type : ($type == 6 ? 'Tahunan (Berbasis TW 4)' : 'Tahunan') }} {{ $year }}</small>

                            <ul class="nav nav-tabs mt-3" id="top10PuskProvTabs" role="tablist" style="border-bottom:2px solid #e2e8f0;">
                                <li class="nav-item"><a class="nav-link active font-weight-bold" data-toggle="tab" href="#pusk-prov-tab-overall" style="font-size:13px;"><i class="fas fa-trophy mr-1" style="color:#f6ad55;"></i> Rekap Keseluruhan</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#pusk-prov-tab-c1" style="font-size:13px;"><i class="fas fa-cogs mr-1" style="color:#4299e1;"></i> Klaster 1</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#pusk-prov-tab-c2" style="font-size:13px;"><i class="fas fa-baby mr-1" style="color:#68d391;"></i> Klaster 2</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#pusk-prov-tab-c3" style="font-size:13px;"><i class="fas fa-heartbeat mr-1" style="color:#ed64a6;"></i> Klaster 3</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#pusk-prov-tab-c4" style="font-size:13px;"><i class="fas fa-disease mr-1" style="color:#b794f4;"></i> Klaster 4</a></li>
                                <li class="nav-item"><a class="nav-link font-weight-bold" data-toggle="tab" href="#pusk-prov-tab-c5" style="font-size:13px;"><i class="fas fa-hand-holding-heart mr-1" style="color:#f6ad55;"></i> Lintas Klaster</a></li>
                            </ul>
                        </div>

                        <div class="card-body px-4 pt-3">
                            <div class="tab-content">

                                {{-- TAB: REKAP KESELURUHAN PUSKESMAS SE-JABAR --}}
                                <div class="tab-pane fade show active" id="pusk-prov-tab-overall" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0 w-100" style="font-size:12.5px;">
                                            <thead>
                                                <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                                                    <th class="text-center py-3 px-2" style="width:50px;color:#4a5568;font-weight:700;text-transform:uppercase;font-size:11px;">Rank</th>
                                                    <th class="py-3 px-2" style="color:#4a5568;font-weight:700;text-transform:uppercase;font-size:11px;">Puskesmas &amp; Kab/Kota</th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#ebf8ff;color:#2b6cb0;font-size:10.5px;font-weight:700;">Klaster 1</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;font-weight:600;">Manajemen (0-10)</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#f0fff4;color:#276749;font-size:10.5px;font-weight:700;">Klaster 2</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Ibu &amp; Anak</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#fff5f7;color:#b83280;font-size:10.5px;font-weight:700;">Klaster 3</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Usia Produktif</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#faf5ff;color:#6b46c1;font-size:10.5px;font-weight:700;">Klaster 4</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Penyakit Menular</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#fffaf0;color:#c05621;font-size:10.5px;font-weight:700;">Lintas Klaster</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Klaster 5</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2" style="background:#fffaf0;border-left:2px solid #feebc8;">
                                                        <span class="badge badge-pill px-2 py-1" style="background:#dd6b20;color:#fff;font-size:10.5px;font-weight:700;">Nilai Kinerja</span>
                                                        <div class="text-muted" style="font-size:9.5px;margin-top:2px;">Rata-rata Capaian</div>
                                                    </th>
                                                    <th class="text-center py-3 px-2">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($top10PuskOverall ?? [] as $i => $item)
                                                    @php
                                                        $bgRow = $i==0 ? 'background:#fffdf5;' : ($i==1 ? 'background:#fbfcfe;' : ($i==2 ? 'background:#f8fff9;' : ''));
                                                        $rankBadges = [
                                                            0 => ['bg'=>'#fffaf0','border'=>'#fbd38d','color'=>'#c05621','icon'=>'fas fa-trophy'],
                                                            1 => ['bg'=>'#f7fafc','border'=>'#cbd5e0','color'=>'#4a5568','icon'=>'fas fa-medal'],
                                                            2 => ['bg'=>'#fffff0','border'=>'#fefcbf','color'=>'#975a16','icon'=>'fas fa-award'],
                                                        ];
                                                        $katBadge = $item['kategori'] == 'Baik' ? 'background:#c6f6d5;color:#22543d;' : ($item['kategori'] == 'Cukup' ? 'background:#feebc8;color:#7b341e;' : ($item['kategori'] == 'Kurang' ? 'background:#fed7d7;color:#822727;' : 'background:#edf2f7;color:#4a5568;'));
                                                    @endphp
                                                    <tr style="{{ $bgRow }}border-bottom:1px solid #edf2f7;">
                                                        <td class="text-center py-3">
                                                            @if(isset($rankBadges[$i]))
                                                                <span class="d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;border-radius:10px;background:{{ $rankBadges[$i]['bg'] }};border:1px solid {{ $rankBadges[$i]['border'] }};color:{{ $rankBadges[$i]['color'] }};">
                                                                    <i class="{{ $rankBadges[$i]['icon'] }}"></i>
                                                                </span>
                                                            @else
                                                                <span class="d-inline-flex align-items-center justify-content-center font-weight-bold" style="width:28px;height:28px;border-radius:8px;background:#f7fafc;color:#4a5568;border:1px solid #e2e8f0;font-size:12px;">
                                                                    {{ $i + 1 }}
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td class="py-3">
                                                            <div class="font-weight-bold text-dark" style="font-size:13.5px;">{{ $item['name'] }}</div>
                                                            <div class="d-flex flex-wrap align-items-center mt-1" style="gap:6px;">
                                                                <span class="badge px-2 py-1" style="{{ $katBadge }}font-size:10px;font-weight:700;border-radius:6px;">
                                                                    {{ $item['kategori'] != '-' ? 'KATEGORI '.strtoupper($item['kategori']) : 'BELUM DINILAI' }}
                                                                </span>
                                                                <small class="text-muted"><i class="fas fa-map-marker-alt mr-1"></i>{{ $item['region_name'] }}</small>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3">
                                                            <div class="font-weight-bold" style="color:#2b6cb0;">{{ number_format($item['mgmt_score'], 2) }}</div>
                                                            <div class="mx-auto mt-1" style="width:65px;background:#edf2f7;border-radius:6px;height:5px;overflow:hidden;">
                                                                <div style="width:{{ min($item['mgmt_score']*10, 100) }}%;background:#4299e1;height:100%;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3">
                                                            <div class="font-weight-bold" style="color:#276749;">{{ number_format($item['c2_score'], 1) }}%</div>
                                                            <div class="mx-auto mt-1" style="width:65px;background:#edf2f7;border-radius:6px;height:5px;overflow:hidden;">
                                                                <div style="width:{{ min($item['c2_score'], 100) }}%;background:#48bb78;height:100%;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3">
                                                            <div class="font-weight-bold" style="color:#b83280;">{{ number_format($item['c3_score'], 1) }}%</div>
                                                            <div class="mx-auto mt-1" style="width:65px;background:#edf2f7;border-radius:6px;height:5px;overflow:hidden;">
                                                                <div style="width:{{ min($item['c3_score'], 100) }}%;background:#ed64a6;height:100%;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3">
                                                            <div class="font-weight-bold" style="color:#6b46c1;">{{ number_format($item['c4_score'], 1) }}%</div>
                                                            <div class="mx-auto mt-1" style="width:65px;background:#edf2f7;border-radius:6px;height:5px;overflow:hidden;">
                                                                <div style="width:{{ min($item['c4_score'], 100) }}%;background:#9f7aea;height:100%;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3">
                                                            <div class="font-weight-bold" style="color:#c05621;">{{ number_format($item['c5_score'], 1) }}%</div>
                                                            <div class="mx-auto mt-1" style="width:65px;background:#edf2f7;border-radius:6px;height:5px;overflow:hidden;">
                                                                <div style="width:{{ min($item['c5_score'], 100) }}%;background:#ed8936;height:100%;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3" style="background:#fffaf0;border-left:2px solid #feebc8;">
                                                            <div class="font-weight-bold" style="font-size:15px;color:#c05621;">{{ number_format($item['score'], 1) }}%</div>
                                                            <div class="mx-auto mt-1" style="width:75px;background:#feebc8;border-radius:6px;height:5px;overflow:hidden;">
                                                                <div style="width:{{ min($item['score'], 100) }}%;background:#dd6b20;height:100%;"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center py-3">
                                                            <a href="{{ route('admin.main.dashboard.all', ['year_filter' => $year, 'type_filter' => $type, 'puskesmas' => $item['id']]) }}"
                                                               class="btn btn-sm btn-detail-puskesmas">
                                                                <i class="fas fa-chart-bar mr-1"></i>Detail
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="9" class="text-center text-muted py-5"><i class="fas fa-inbox fa-2x mb-2 text-gray-300 d-block"></i>Belum ada data capaian Puskesmas untuk periode ini</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- TABS Klaster 1-5 Puskesmas se-Jabar --}}
                                @php
                                    $puskProvClusterTabs = [
                                        'pusk-prov-tab-c1' => ['label'=>'Klaster 1 – Manajemen',         'data'=>$top10PuskCluster1 ?? [], 'scale'=>'10',  'unit'=>'',  'color'=>'linear-gradient(90deg,#4299e1,#63b3ed)', 'textColor'=>'#2b6cb0'],
                                        'pusk-prov-tab-c2' => ['label'=>'Klaster 2 – Ibu, Hamil & Anak', 'data'=>$top10PuskCluster2 ?? [], 'scale'=>'100', 'unit'=>'%', 'color'=>'linear-gradient(90deg,#38a169,#68d391)', 'textColor'=>'#276749'],
                                        'pusk-prov-tab-c3' => ['label'=>'Klaster 3 – Usia Produktif',    'data'=>$top10PuskCluster3 ?? [], 'scale'=>'100', 'unit'=>'%', 'color'=>'linear-gradient(90deg,#d53f8c,#f687b3)', 'textColor'=>'#b83280'],
                                        'pusk-prov-tab-c4' => ['label'=>'Klaster 4 – Penyakit Menular',  'data'=>$top10PuskCluster4 ?? [], 'scale'=>'100', 'unit'=>'%', 'color'=>'linear-gradient(90deg,#805ad5,#b794f4)', 'textColor'=>'#6b46c1'],
                                        'pusk-prov-tab-c5' => ['label'=>'Lintas Klaster',                'data'=>$top10PuskCluster5 ?? [], 'scale'=>'100', 'unit'=>'%', 'color'=>'linear-gradient(90deg,#dd6b20,#f6ad55)', 'textColor'=>'#c05621'],
                                    ];
                                @endphp

                                @foreach($puskProvClusterTabs as $tabId => $tabCfg)
                                    <div class="tab-pane fade" id="{{ $tabId }}" role="tabpanel">
                                        <div class="px-1 py-2">
                                            <p class="text-muted mb-3" style="font-size:12px;">
                                                <i class="fas fa-info-circle mr-1"></i>{{ $tabCfg['label'] }}
                                                @if($tabCfg['scale']=='10') — Top 10 Puskesmas se-Jawa Barat (Nilai skala 0–10) @else — Top 10 Puskesmas se-Jawa Barat (Capaian dalam %) @endif
                                            </p>
                                            <div class="row">
                                                @forelse($tabCfg['data'] as $idx => $rItem)
                                                    @php
                                                        $sc = $rItem['score'] ?? 0;
                                                        $barWidth = $tabCfg['scale']=='10' ? min($sc*10,100) : min($sc,100);
                                                        $rankBg    = $idx==0 ? '#fff3cd' : ($idx==1 ? '#e2e8f0' : ($idx==2 ? '#f0fff4' : '#f7fafc'));
                                                        $rankColor = $idx==0 ? '#b7791f' : ($idx==1 ? '#4a5568' : ($idx==2 ? '#22543d' : '#718096'));
                                                        $rankBorder= $idx==0 ? '#fbe380' : ($idx==1 ? '#cbd5e0' : ($idx==2 ? '#c6f6d5' : '#e2e8f0'));
                                                    @endphp
                                                    <div class="col-md-6 col-lg-4 mb-3">
                                                        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;box-shadow:0 1px 4px rgba(0,0,0,.05);">
                                                            <div class="d-flex align-items-center">
                                                                <div class="d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                                                     style="width:34px;height:34px;border-radius:9px;font-weight:800;font-size:14px;background:{{ $rankBg }};color:{{ $rankColor }};border:1px solid {{ $rankBorder }};">
                                                                    {{ $idx+1 }}
                                                                </div>
                                                                <div class="flex-grow-1" style="min-width:0;">
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <span class="font-weight-bold text-dark text-truncate" style="font-size:12px;max-width:150px;" title="{{ $rItem['name'] }}">
                                                                            {{ $rItem['name'] }}
                                                                        </span>
                                                                        <span class="font-weight-bold ml-1 flex-shrink-0" style="font-size:13px;color:{{ $tabCfg['textColor'] }};">
                                                                            {{ number_format($sc, $tabCfg['scale']=='10' ? 2 : 1) }}{{ $tabCfg['unit'] }}
                                                                        </span>
                                                                    </div>
                                                                    <div class="text-muted text-truncate mb-1" style="font-size:10.5px;">
                                                                        <i class="fas fa-map-marker-alt mr-1"></i>{{ $rItem['region_name'] ?? '-' }}
                                                                    </div>
                                                                    <div style="background:#edf2f7;border-radius:10px;height:6px;overflow:hidden;">
                                                                        <div style="width:{{ $barWidth }}%;background:{{ $tabCfg['color'] }};height:100%;border-radius:10px;transition:width .5s;"></div>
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
            </div>{{-- end row Klasemen 10 Terbaik Puskesmas se-Jawa Barat --}}

            {{-- ===== PIE KELOMPOK ===== --}}
            <div class="col-12 col-md-6 mb-5 mb-xl-0 mt-3">
                <div class="card card-profile shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col"><h3 class="mb-0">Kelompok Self Assessment</h3><small>Puskesmas se-Jawa Barat</small></div>
                        </div>
                    </div>
                    <div class="px-3">
                        <figure class="highcharts-figure"><div id="pie7"></div></figure>
                    </div>
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light text-center">
                            <tr><th>No</th><th>Kelompok</th><th>Jumlah</th></tr>
                        </thead>
                        <tbody>
                            <tr><td class="text-center">1</td><td>Kelompok 1: Baik</td><td class="text-center">{{ $statusFilled['kelompok1_sa'] ?? 0 }}</td></tr>
                            <tr><td class="text-center">2</td><td>Kelompok 2: Cukup</td><td class="text-center">{{ $statusFilled['kelompok2_sa'] ?? 0 }}</td></tr>
                            <tr><td class="text-center">3</td><td>Kelompok 3: Kurang</td><td class="text-center">{{ $statusFilled['kelompok3_sa'] ?? 0 }}</td></tr>
                            <tr><td class="text-center">4</td><td>Belum Selesai</td><td class="text-center">{{ $statusFilled['kelompok0_sa'] ?? 0 }}</td></tr>
                        </tbody>
                        <tfoot>
                            <tr><td class="text-center fw-bolder" colspan="2">Total</td>
                            <td class="text-center">{{ ($statusFilled['kelompok0_sa']??0)+($statusFilled['kelompok1_sa']??0)+($statusFilled['kelompok2_sa']??0)+($statusFilled['kelompok3_sa']??0) }}</td></tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="col-12 col-md-6 mb-5 mb-xl-0 mt-3">
                <div class="card card-profile shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col"><h3 class="mb-0">Kelompok Tervalidasi</h3><small>Puskesmas se-Jawa Barat</small></div>
                        </div>
                    </div>
                    <div class="px-3">
                        <figure class="highcharts-figure"><div id="pie8"></div></figure>
                    </div>
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light text-center">
                            <tr><th>No</th><th>Kelompok</th><th>Jumlah</th></tr>
                        </thead>
                        <tbody>
                            <tr><td class="text-center">1</td><td>Kelompok 1: Baik</td><td class="text-center">{{ $statusFilled['kelompok1'] ?? 0 }}</td></tr>
                            <tr><td class="text-center">2</td><td>Kelompok 2: Cukup</td><td class="text-center">{{ $statusFilled['kelompok2'] ?? 0 }}</td></tr>
                            <tr><td class="text-center">3</td><td>Kelompok 3: Kurang</td><td class="text-center">{{ $statusFilled['kelompok3'] ?? 0 }}</td></tr>
                            <tr><td class="text-center">4</td><td>Belum Selesai</td><td class="text-center">{{ $statusFilled['kelompok0'] ?? 0 }}</td></tr>
                        </tbody>
                        <tfoot>
                            <tr><td class="text-center fw-bolder" colspan="2">Total</td>
                            <td class="text-center">{{ ($statusFilled['kelompok0']??0)+($statusFilled['kelompok1']??0)+($statusFilled['kelompok2']??0)+($statusFilled['kelompok3']??0) }}</td></tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- ===== DETAIL STATUS PENGISIAN (KAB/KOTA & PUSKESMAS) ===== --}}
            <div class="col-12 mt-4 mb-4">
                <div class="card shadow border-0" style="border-radius: 16px;">
                    <div class="card-header bg-white border-0 pb-0 pt-4 px-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #a0aec0;">Tabel Penilaian</span>
                                <h3 class="mb-1" style="color: #2d3748; font-weight: 700;">Detail Status Penilaian Kabupaten / Kota &amp; Puskesmas</h3>
                                <small class="text-muted">Laporan {{ $type <= 4 ? 'Triwulan '.$type : ($type == 6 ? 'Tahunan (Berbasis TW 4)' : 'Tahunan') }} Tahun {{ $year }}</small>
                            </div>
                            <div class="d-flex align-items-center mt-2 mt-md-0" style="gap: 8px;">
                                <a href="javascript:void(0)" onclick="_actions.exportExcel('#tabelStatusKabKota', 'Status_Penilaian_KabKota')"
                                   class="btn btn-sm btn-outline-success" title="Export Excel Kab/Kota"><i class="fas fa-file-excel mr-1"></i> Excel Kab/Kota</a>
                                <a href="javascript:void(0)" onclick="_actions.exportExcel('#statusPengisianTable', 'Status_Penilaian_Puskesmas')"
                                   class="btn btn-sm btn-outline-info" title="Export Excel Puskesmas"><i class="fas fa-file-excel mr-1"></i> Excel Puskesmas</a>
                            </div>
                        </div>

                        {{-- Nav Tabs Penilaian: Kab/Kota vs Puskesmas --}}
                        <ul class="nav nav-tabs mt-3" id="statusDetailTabs" role="tablist" style="border-bottom: 2px solid #e2e8f0;">
                            <li class="nav-item">
                                <a class="nav-link active font-weight-bold" id="tab-kabkota-link" data-toggle="tab" href="#tab-kabkota-view" role="tab" style="font-size: 13px;">
                                    <i class="fas fa-city mr-1 text-primary"></i> Penilaian Kabupaten / Kota (27 Wilayah)
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-pusk-link" data-toggle="tab" href="#tab-pusk-view" role="tab" style="font-size: 13px;">
                                    <i class="fas fa-hospital mr-1 text-success"></i> Penilaian Seluruh Puskesmas ({{ number_format(count($statusFilled['table'] ?? []), 0, ',', '.') }})
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body px-4 pt-3">
                        <div class="tab-content" id="statusDetailTabContent">

                            {{-- TAB 1: KABUPATEN / KOTA --}}
                            <div class="tab-pane fade show active" id="tab-kabkota-view" role="tabpanel">
                                <div class="table-responsive dashboard-table-scroll">
                                    <table class="table table-hover align-middle mb-0" id="tabelStatusKabKota" style="font-size: 13px;">
                                        <thead class="thead-light text-center">
                                            <tr>
                                                <th style="width: 40px;">No</th>
                                                <th class="text-left" style="min-width: 180px;">Kabupaten / Kota</th>
                                                <th>Cakupan SA</th>
                                                <th>Manajemen SA</th>
                                                <th>Kelompok SA</th>
                                                <th>Cakupan Tervalidasi</th>
                                                <th>Manajemen Tervalidasi</th>
                                                <th>Kelompok Tervalidasi</th>
                                                <th>Puskesmas</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($regionListTable ?? [] as $k => $regItem)
                                                <tr>
                                                    <td class="text-center font-weight-bold">{{ $k + 1 }}</td>
                                                    <td class="text-left font-weight-bold">
                                                        {{ $regItem['name'] }}
                                                    </td>
                                                    {{-- Cakupan SA --}}
                                                    <td class="text-center">
                                                        @if($regItem['performance_sa'] > 0)
                                                            <span class="font-weight-bold text-dark">{{ number_format($regItem['performance_sa'], 2) }}%</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    {{-- Manajemen SA --}}
                                                    <td class="text-center">
                                                        @if($regItem['management_sa'] > 0)
                                                            <span class="font-weight-bold text-dark">{{ number_format($regItem['management_sa'], 2) }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    {{-- Kelompok SA --}}
                                                    <td class="text-center">
                                                        <span class="badge badge-secondary">SA</span>
                                                    </td>
                                                    {{-- Cakupan Tervalidasi --}}
                                                    <td class="text-center">
                                                        @if($regItem['performance_validated'] > 0)
                                                            <span class="font-weight-bold text-primary">{{ number_format($regItem['performance_validated'], 2) }}%</span>
                                                            @if($regItem['performance_score'] == 3)
                                                                <span class="badge badge-success ml-1">Baik</span>
                                                            @elseif($regItem['performance_score'] == 2)
                                                                <span class="badge badge-warning ml-1">Cukup</span>
                                                            @elseif($regItem['performance_score'] == 1)
                                                                <span class="badge badge-danger ml-1">Kurang</span>
                                                            @endif
                                                        @else
                                                            <span class="badge badge-secondary">Belum Ada</span>
                                                        @endif
                                                    </td>
                                                    {{-- Manajemen Tervalidasi --}}
                                                    <td class="text-center">
                                                        @if($regItem['management_validated'] > 0)
                                                            <span class="font-weight-bold text-default">{{ number_format($regItem['management_validated'], 2) }}</span>
                                                            @if($regItem['management_score'] == 3)
                                                                <span class="badge badge-success ml-1">Baik</span>
                                                            @elseif($regItem['management_score'] == 2)
                                                                <span class="badge badge-warning ml-1">Cukup</span>
                                                            @elseif($regItem['management_score'] == 1)
                                                                <span class="badge badge-danger ml-1">Kurang</span>
                                                            @endif
                                                        @else
                                                            <span class="badge badge-secondary">Belum Ada</span>
                                                        @endif
                                                    </td>
                                                    {{-- Kelompok Tervalidasi --}}
                                                    <td class="text-center">
                                                        @if($regItem['kelompok'] == 1)
                                                            <span class="badge badge-success">Kelompok 1: Baik</span>
                                                        @elseif($regItem['kelompok'] == 2)
                                                            <span class="badge badge-warning">Kelompok 2: Cukup</span>
                                                        @elseif($regItem['kelompok'] == 3)
                                                            <span class="badge badge-danger">Kelompok 3: Kurang</span>
                                                        @else
                                                            <span class="badge badge-secondary">Belum Selesai</span>
                                                        @endif
                                                    </td>
                                                    {{-- Info Puskesmas --}}
                                                    <td class="text-center">
                                                        <small class="font-weight-bold">{{ $regItem['pusk_validated_count'] }} / {{ $regItem['total_puskesmas'] }}</small>
                                                    </td>
                                                    {{-- Tombol Detail --}}
                                                    <td class="text-center">
                                                        <a href="{{ route('admin.main.dashboard.dinkes', ['year_filter' => $year, 'type_filter' => $type, 'region' => $regItem['id']]) }}"
                                                           class="btn btn-sm btn-detail-puskesmas"
                                                           title="Buka Dashboard {{ $regItem['name'] }}">
                                                            <i class="fas fa-chart-bar mr-1"></i> Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10" class="text-center text-muted py-4">Belum ada data Kabupaten/Kota</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                        @if(isset($nilaiAkhirProv))
                                        <tfoot style="background:#f1f5f9;font-weight:bold;border-top:2px solid #cbd5e1;">
                                            <tr>
                                                <td colspan="2" class="text-left text-uppercase" style="font-size:11px;letter-spacing:.5px;color:#374151;">
                                                    <i class="fas fa-trophy text-warning mr-1"></i> RATA-RATA / NILAI AKHIR PROVINSI
                                                </td>
                                                <td class="text-center">{{ number_format($nilaiAkhirProv['performance_sa'] ?? 0, 2) }}%</td>
                                                <td class="text-center">{{ number_format($nilaiAkhirProv['management_sa'] ?? 0, 2) }}</td>
                                                <td class="text-center"><span class="badge badge-secondary">SA</span></td>
                                                <td class="text-center">
                                                    {{ number_format($nilaiAkhirProv['performance_validated'] ?? 0, 2) }}%
                                                    @if(($nilaiAkhirProv['performance_score'] ?? 0) == 3)<span class="badge badge-success ml-1">Baik</span>
                                                    @elseif(($nilaiAkhirProv['performance_score'] ?? 0) == 2)<span class="badge badge-warning ml-1">Cukup</span>
                                                    @elseif(($nilaiAkhirProv['performance_score'] ?? 0) == 1)<span class="badge badge-danger ml-1">Kurang</span>@endif
                                                </td>
                                                <td class="text-center">
                                                    {{ number_format($nilaiAkhirProv['management_validated'] ?? 0, 2) }}
                                                    @if(($nilaiAkhirProv['management_score'] ?? 0) == 3)<span class="badge badge-success ml-1">Baik</span>
                                                    @elseif(($nilaiAkhirProv['management_score'] ?? 0) == 2)<span class="badge badge-warning ml-1">Cukup</span>
                                                    @elseif(($nilaiAkhirProv['management_score'] ?? 0) == 1)<span class="badge badge-danger ml-1">Kurang</span>@endif
                                                </td>
                                                <td class="text-center">
                                                    @php $kkProv = $nilaiAkhirProv['kelompok'] ?? 0; @endphp
                                                    @if($kkProv == 3)<span class="badge badge-success">Kelompok 1: Baik</span>
                                                    @elseif($kkProv == 2)<span class="badge badge-warning">Kelompok 2: Cukup</span>
                                                    @elseif($kkProv == 1)<span class="badge badge-danger">Kelompok 3: Kurang</span>
                                                    @else<span class="badge badge-secondary">Belum Selesai</span>@endif
                                                </td>
                                                <td class="text-center">{{ $nilaiAkhirProv['pusk_validated_count'] ?? 0 }} / {{ $nilaiAkhirProv['total_puskesmas'] ?? 0 }}</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                        @endif
                                    </table>
                                </div>
                            </div>

                            {{-- TAB 2: SELURUH PUSKESMAS SE-JAWA BARAT --}}
                            <div class="tab-pane fade" id="tab-pusk-view" role="tabpanel">
                                <div class="table-responsive dashboard-table-scroll" id="statusPengisianScroll">
                                    <table class="table table-hover align-middle mb-0" id="statusPengisianTable" style="font-size: 13px;">
                                        <thead class="thead-light text-center">
                                            <tr>
                                                <th style="width: 40px;">No</th>
                                                <th class="text-left" style="min-width: 180px;">Puskesmas - Daerah</th>
                                                <th>Cakupan SA</th>
                                                <th>Manajemen SA</th>
                                                <th>Kelompok SA</th>
                                                <th>Cakupan Tervalidasi</th>
                                                <th>Manajemen Tervalidasi</th>
                                                <th>Kelompok Tervalidasi</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($statusFilled['table'] ?? [] as $key => $item)
                                                <tr>
                                                    <td class="text-center font-weight-bold">{{ $key + 1 }}</td>
                                                    <td class="text-left">
                                                        <span class="font-weight-bold text-dark">{{ $item['name'] ?? '-' }}</span><br>
                                                        <small class="text-muted">{{ $item['region'] ?? '-' }}</small>
                                                    </td>
                                                    {{-- Cakupan SA --}}
                                                    <td class="text-center">
                                                        {{ ($item['performance_sa'] ?? 0) != 0 ? ($item['performance_sa'].'%') : '-' }}
                                                        @if(($item['score_performance_sa'] ?? 0) == 3)
                                                            <span class="badge badge-success ml-1">Baik</span>
                                                        @elseif(($item['score_performance_sa'] ?? 0) == 2)
                                                            <span class="badge badge-warning ml-1">Cukup</span>
                                                        @elseif(($item['score_performance_sa'] ?? 0) == 1)
                                                            <span class="badge badge-danger ml-1">Kurang</span>
                                                        @endif
                                                    </td>
                                                    {{-- Manajemen SA --}}
                                                    <td class="text-center">
                                                        {{ ($item['management_sa'] ?? 0) != 0 ? $item['management_sa'] : '-' }}
                                                        @if(($item['score_management_sa'] ?? 0) == 3)
                                                            <span class="badge badge-success ml-1">Baik</span>
                                                        @elseif(($item['score_management_sa'] ?? 0) == 2)
                                                            <span class="badge badge-warning ml-1">Cukup</span>
                                                        @elseif(($item['score_management_sa'] ?? 0) == 1)
                                                            <span class="badge badge-danger ml-1">Kurang</span>
                                                        @endif
                                                    </td>
                                                    {{-- Kelompok SA --}}
                                                    <td class="text-center">
                                                        @if(($item['kelompok_sa'] ?? 0) == 1)
                                                            <span class="badge badge-success">Kelompok 1: Baik</span>
                                                        @elseif(($item['kelompok_sa'] ?? 0) == 2)
                                                            <span class="badge badge-warning">Kelompok 2: Cukup</span>
                                                        @elseif(($item['kelompok_sa'] ?? 0) == 3)
                                                            <span class="badge badge-danger">Kelompok 3: Kurang</span>
                                                        @else
                                                            <span class="badge badge-secondary">Belum Selesai</span>
                                                        @endif
                                                    </td>
                                                    {{-- Cakupan Tervalidasi --}}
                                                    <td class="text-center">
                                                        {{ ($item['performance'] ?? 0) != 0 ? ($item['performance'].'%') : '-' }}
                                                        @if(($item['score_performance'] ?? 0) == 3)
                                                            <span class="badge badge-success ml-1">Baik</span>
                                                        @elseif(($item['score_performance'] ?? 0) == 2)
                                                            <span class="badge badge-warning ml-1">Cukup</span>
                                                        @elseif(($item['score_performance'] ?? 0) == 1)
                                                            <span class="badge badge-danger ml-1">Kurang</span>
                                                        @endif
                                                    </td>
                                                    {{-- Manajemen Tervalidasi --}}
                                                    <td class="text-center">
                                                        {{ ($item['management'] ?? 0) != 0 ? $item['management'] : '-' }}
                                                        @if(($item['score_management'] ?? 0) == 3)
                                                            <span class="badge badge-success ml-1">Baik</span>
                                                        @elseif(($item['score_management'] ?? 0) == 2)
                                                            <span class="badge badge-warning ml-1">Cukup</span>
                                                        @elseif(($item['score_management'] ?? 0) == 1)
                                                            <span class="badge badge-danger ml-1">Kurang</span>
                                                        @endif
                                                    </td>
                                                    {{-- Kelompok Tervalidasi --}}
                                                    <td class="text-center">
                                                        @if(($item['kelompok'] ?? 0) == 1)
                                                            <span class="badge badge-success">Kelompok 1: Baik</span>
                                                        @elseif(($item['kelompok'] ?? 0) == 2)
                                                            <span class="badge badge-warning">Kelompok 2: Cukup</span>
                                                        @elseif(($item['kelompok'] ?? 0) == 3)
                                                            <span class="badge badge-danger">Kelompok 3: Kurang</span>
                                                        @else
                                                            <span class="badge badge-secondary">Belum Selesai</span>
                                                        @endif
                                                    </td>
                                                    {{-- Detail Puskesmas --}}
                                                    <td class="text-center">
                                                        @if(!empty($item['puskesmas_id']))
                                                            <a href="{{ route('admin.main.dashboard.all', [
                                                                    'year_filter'  => $year,
                                                                    'type_filter'  => $type,
                                                                    'puskesmas'    => $item['puskesmas_id'],
                                                                ]) }}"
                                                               class="btn btn-sm btn-detail-puskesmas"
                                                               title="Buka Dashboard Puskesmas">
                                                                <i class="fas fa-chart-bar mr-1"></i> Detail
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted py-4">Belum ada data status pengisian puskesmas</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>{{-- end tab-content statusDetail --}}
                    </div>{{-- end card-body --}}
                </div>{{-- end card Detail Status Penilaian --}}
            </div>{{-- end col-12 --}}

            {{-- ===== SPIDER CHARTS (RADAR) ===== --}}
            <div class="col-12 col-md-6 mb-5 mb-xl-0 mt-2">
                <div class="card card-profile shadow border-0" style="border-radius: 16px;">
                    <div class="card-header bg-white border-0 pb-0 pt-4 px-4">
                        <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #38a169;">Klaster 2 s/d 5</span>
                        <h3 class="mb-0 font-weight-bold" style="color: #2d3748;">Penilaian Cakupan Kegiatan (Kinerja)</h3>
                        <small class="text-muted">Rata-rata Per Klaster Seluruh Jawa Barat</small>
                    </div>
                    <div class="px-3 pt-2">
                        <figure class="highcharts-figure"><div id="container" style="min-height:360px;"></div></figure>
                    </div>
                    <div class="table-responsive px-3 pb-3">
                        <table class="table align-items-center table-sm table-flush">
                            <thead class="thead-light text-center">
                                <tr>
                                    <th class="text-left">Klaster</th>
                                    <th>SA (%)</th>
                                    <th>Tervalidasi (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($spiderPerformance['table'] ?? [] as $row)
                                <tr>
                                    <td class="font-weight-bold text-dark">{{ $row['name'] }}</td>
                                    <td class="text-center">{{ round($row['sa'] ?? 0, 2) }}%</td>
                                    <td class="text-center font-weight-bold text-success">{{ round($row['validated'] ?? 0, 2) }}%</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 mb-5 mb-xl-0 mt-2">
                <div class="card card-profile shadow border-0" style="border-radius: 16px;">
                    <div class="card-header bg-white border-0 pb-0 pt-4 px-4">
                        <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #4299e1;">Klaster 1</span>
                        <h3 class="mb-0 font-weight-bold" style="color: #2d3748;">Penilaian Manajemen (Klaster 1)</h3>
                        <small class="text-muted">Rata-rata Per Kategori Manajemen Seluruh Jawa Barat</small>
                    </div>
                    <div class="px-3 pt-2">
                        <figure class="highcharts-figure"><div id="container2" style="min-height:360px;"></div></figure>
                    </div>
                    <div class="table-responsive px-3 pb-3">
                        <table class="table align-items-center table-sm table-flush">
                            <thead class="thead-light text-center">
                                <tr>
                                    <th class="text-left">Kategori Manajemen</th>
                                    <th>SA</th>
                                    <th>Tervalidasi</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($spiderManagement['table'] ?? [] as $row)
                                <tr>
                                    <td class="font-weight-bold text-dark">{{ $row['name'] }}</td>
                                    <td class="text-center">{{ round($row['sa'] ?? 0, 2) }}</td>
                                    <td class="text-center font-weight-bold text-primary">{{ round($row['validated'] ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>{{-- end row --}}
    </div>{{-- end container-fluid --}}

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>

<script>
    const _actions = {
        exportExcel: function (tag, filename) {
            const table = document.querySelector(tag);
            if (!table) { alert('Tabel tidak ditemukan!'); return; }
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.table_to_sheet(table);
            XLSX.utils.book_append_sheet(wb, ws, 'Data');
            let date = new Date().toJSON().slice(0, 10);
            XLSX.writeFile(wb, `${filename || 'export'}_${date}.xlsx`);
        }
    };

    $(document).ready(function () {
        $('#region').select2({});
    });

    // ===== SPIDER: Cakupan Kegiatan (Kinerja) =====
    Highcharts.chart('container', {
        chart: {
            polar: true,
            type: 'line',
            backgroundColor: 'transparent',
            style: { fontFamily: "'Inter', sans-serif" }
        },
        title: {
            text: ''
        },
        pane: {
            size: '80%'
        },
        xAxis: {
            categories: @json(array_values($spiderPerformance['category'] ?? [])),
            tickmarkPlacement: 'on',
            lineWidth: 0,
            labels: {
                style: { color: '#4a5568', fontSize: '11px', fontWeight: '600' }
            }
        },
        yAxis: {
            gridLineInterpolation: 'polygon',
            lineWidth: 0,
            min: 0,
            max: 100,
            labels: { format: '{value}%' }
        },
        tooltip: {
            shared: true,
            useHTML: true,
            pointFormat: '<span style="color:{series.color}">{series.name}: <b>{point.y:,.2f}%</b><br/>'
        },
        legend: {
            align: 'center',
            verticalAlign: 'bottom',
            layout: 'horizontal'
        },
        credits: { enabled: false },
        series: [{
            name: 'Self Assessment',
            data: @json(array_map('floatval', array_values($spiderPerformance['performance_sa'] ?? []))),
            pointPlacement: 'on',
            color: '#fb6340'
        }, {
            name: 'Tervalidasi',
            data: @json(array_map('floatval', array_values($spiderPerformance['performance_validated'] ?? []))),
            pointPlacement: 'on',
            color: '#2dce89'
        }],
        responsive: {
            rules: [{
                condition: { maxWidth: 500 },
                chartOptions: {
                    legend: { align: 'center', verticalAlign: 'bottom', layout: 'horizontal' },
                    pane: { size: '70%' }
                }
            }]
        }
    });

    // ===== SPIDER: Manajemen (Klaster 1) =====
    Highcharts.chart('container2', {
        chart: {
            polar: true,
            type: 'line',
            backgroundColor: 'transparent',
            style: { fontFamily: "'Inter', sans-serif" }
        },
        title: {
            text: ''
        },
        pane: {
            size: '80%'
        },
        xAxis: {
            categories: @json(array_values($spiderManagement['category'] ?? [])),
            tickmarkPlacement: 'on',
            lineWidth: 0,
            labels: {
                style: { color: '#4a5568', fontSize: '11px', fontWeight: '600' }
            }
        },
        yAxis: {
            gridLineInterpolation: 'polygon',
            lineWidth: 0,
            min: 0,
            max: 10,
            labels: { format: '{value}' }
        },
        tooltip: {
            shared: true,
            useHTML: true,
            pointFormat: '<span style="color:{series.color}">{series.name}: <b>{point.y:,.2f}</b><br/>'
        },
        legend: {
            align: 'center',
            verticalAlign: 'bottom',
            layout: 'horizontal'
        },
        credits: { enabled: false },
        series: [{
            name: 'Self Assessment',
            data: @json(array_map('floatval', array_values($spiderManagement['management_sa'] ?? []))),
            pointPlacement: 'on',
            color: '#fb6340'
        }, {
            name: 'Tervalidasi',
            data: @json(array_map('floatval', array_values($spiderManagement['management_validated'] ?? []))),
            pointPlacement: 'on',
            color: '#2dce89'
        }],
        responsive: {
            rules: [{
                condition: { maxWidth: 500 },
                chartOptions: {
                    legend: { align: 'center', verticalAlign: 'bottom', layout: 'horizontal' },
                    pane: { size: '70%' }
                }
            }]
        }
    });

    // ===== PIE: Kelompok SA =====
    Highcharts.chart('pie7', {
        chart: { type: 'pie' },
        title: { text: '' },
        credits: { enabled: false },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b>: {point.percentage:.1f}%'
                }
            }
        },
        series: [{
            name: 'Jumlah Puskesmas',
            colorByPoint: true,
            data: [
                { name: 'Kelompok 1: Baik',    y: @json($statusFilled['kelompok1_sa'] ?? 0), color: '#2dce89' },
                { name: 'Kelompok 2: Cukup',   y: @json($statusFilled['kelompok2_sa'] ?? 0), color: '#fb6340' },
                { name: 'Kelompok 3: Kurang',  y: @json($statusFilled['kelompok3_sa'] ?? 0), color: '#f5365c' },
                { name: 'Belum Selesai',       y: @json($statusFilled['kelompok0_sa'] ?? 0), color: '#adb5bd' }
            ]
        }]
    });

    // ===== PIE: Kelompok Tervalidasi =====
    Highcharts.chart('pie8', {
        chart: { type: 'pie' },
        title: { text: '' },
        credits: { enabled: false },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b>: {point.percentage:.1f}%'
                }
            }
        },
        series: [{
            name: 'Jumlah Puskesmas',
            colorByPoint: true,
            data: [
                { name: 'Kelompok 1: Baik',    y: @json($statusFilled['kelompok1'] ?? 0), color: '#2dce89' },
                { name: 'Kelompok 2: Cukup',   y: @json($statusFilled['kelompok2'] ?? 0), color: '#fb6340' },
                { name: 'Kelompok 3: Kurang',  y: @json($statusFilled['kelompok3'] ?? 0), color: '#f5365c' },
                { name: 'Belum Selesai',       y: @json($statusFilled['kelompok0'] ?? 0),  color: '#adb5bd' }
            ]
        }]
    });

    // ===== TREN KAB/KOTA =====
    (function () {
        const trendCategories = ['TW 1', 'TW 2', 'TW 3', 'TW 4'];
        const trendSeries     = @json($regionTrends ?? []);
        const perfTrendSeries = @json($regionPerformanceTrends ?? []);
        const activeType      = {{ $type <= 4 ? $type : 4 }};

        const formatSeries = function (seriesList, activeColor) {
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

        const formattedSeries     = formatSeries(trendSeries, '#2b6cb0');
        const formattedPerfSeries = formatSeries(perfTrendSeries, '#257C47');

        Highcharts.chart('provManagementTrendChart', {
            chart: { type: 'spline', backgroundColor: 'transparent', style: { fontFamily: "'Inter', sans-serif" } },
            title: { text: '' },
            credits: { enabled: false },
            xAxis: {
                categories: trendCategories, lineColor: '#e2e8f0', tickColor: 'transparent',
                labels: { style: { color: '#718096', fontSize: '11px', fontWeight: '600' } },
                plotBands: [{ from: activeType-1.5, to: activeType-0.5, color: 'rgba(66,153,225,0.05)', borderWidth: 0 }]
            },
            yAxis: {
                title: { text: 'Nilai Manajemen (0-10)', style: { color: '#718096', fontSize: '11px' } },
                min: 0, max: 10, gridLineColor: '#f0f4f8', gridLineDashStyle: 'ShortDash',
                labels: { format: '{value}', style: { color: '#a0aec0', fontSize: '10px' } }
            },
            tooltip: {
                useHTML: true, backgroundColor: '#2d3748', borderRadius: 10, borderWidth: 0, shadow: true,
                style: { color: '#fff', fontSize: '12px' },
                formatter: function () {
                    if (this.y === null) return '<b>' + this.series.name + '</b><br>' + this.x + ': Belum ada data';
                    return '<b>' + this.series.name + '</b><br>' + this.x + ': <b>Nilai: ' + this.y.toFixed(2) + '</b>';
                }
            },
            plotOptions: { spline: { marker: { enabled: true, symbol: 'circle', radius: 3 }, connectNulls: true } },
            legend: { enabled: true, itemStyle: { fontSize: '10px', color: '#718096' }, maxHeight: 60 },
            series: formattedSeries
        });

        Highcharts.chart('provPerformanceTrendChart', {
            chart: { type: 'spline', backgroundColor: 'transparent', style: { fontFamily: "'Inter', sans-serif" } },
            title: { text: '' },
            credits: { enabled: false },
            xAxis: {
                categories: trendCategories, lineColor: '#e2e8f0', tickColor: 'transparent',
                labels: { style: { color: '#718096', fontSize: '11px', fontWeight: '600' } },
                plotBands: [{ from: activeType-1.5, to: activeType-0.5, color: 'rgba(37,124,71,0.05)', borderWidth: 0 }]
            },
            yAxis: {
                title: { text: 'Capaian Kab/Kota (%)', style: { color: '#718096', fontSize: '11px' } },
                min: 0, max: 100, gridLineColor: '#f0f4f8', gridLineDashStyle: 'ShortDash',
                labels: { format: '{value}%', style: { color: '#a0aec0', fontSize: '10px' } }
            },
            tooltip: {
                useHTML: true, backgroundColor: '#2d3748', borderRadius: 10, borderWidth: 0, shadow: true,
                style: { color: '#fff', fontSize: '12px' },
                formatter: function () {
                    if (this.y === null) return '<b>' + this.series.name + '</b><br>' + this.x + ': Belum ada data';
                    return '<b>' + this.series.name + '</b><br>' + this.x + ': <b>Capaian: ' + this.y.toFixed(2) + '%</b>';
                }
            },
            plotOptions: { spline: { marker: { enabled: true, symbol: 'circle', radius: 3 }, connectNulls: true } },
            legend: { enabled: true, itemStyle: { fontSize: '10px', color: '#718096' }, maxHeight: 60 },
            series: formattedPerfSeries
        });
    })();
</script>
@endsection
