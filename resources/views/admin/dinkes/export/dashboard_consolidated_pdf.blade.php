<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Dashboard E-PKP</title>
    <style>
        @page {
            margin: 14mm 12mm 14mm 12mm;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9px;
            color: #1e293b;
            line-height: 1.38;
        }
        .header-banner {
            border-bottom: 2px solid #0284c7;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header-title {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 3px 0;
        }
        .header-subtitle {
            font-size: 9.5px;
            color: #475569;
            margin: 0;
        }
        .meta-bar {
            margin-top: 6px;
            font-size: 8.5px;
            color: #334155;
        }
        .meta-pill {
            display: inline-block;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 2px 6px;
            margin-right: 4px;
        }
        .section {
            margin-bottom: 14px;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #0369a1;
            border-left: 3px solid #0284c7;
            padding-left: 6px;
            margin: 0 0 7px 0;
            text-transform: uppercase;
        }
        .sub-title {
            font-size: 9.5px;
            font-weight: bold;
            color: #334155;
            margin: 8px 0 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 4px 6px;
            vertical-align: middle;
        }
        th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: bold;
            font-size: 8px;
            text-transform: uppercase;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .kpi-table td {
            text-align: center;
            background: #f8fafc !important;
            padding: 7px 5px;
        }
        .kpi-label {
            font-size: 7.5px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
            display: block;
            margin-bottom: 3px;
        }
        .kpi-val {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            display: block;
        }
        .kpi-sub {
            font-size: 7.5px;
            color: #475569;
            display: block;
            margin-top: 2px;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7.5px;
            font-weight: bold;
        }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }
        .badge-info    { background: #e0f2fe; color: #075985; }
        .badge-muted   { background: #e2e8f0; color: #334155; }
        .text-success { color: #15803d; }
        .text-warning { color: #b45309; }
        .text-danger  { color: #b91c1c; }
        .text-info    { color: #0369a1; }
        .insight-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 6px 8px;
            margin-bottom: 6px;
            font-size: 8.5px;
        }
        .footer-note {
            margin-top: 12px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 7.5px;
            color: #64748b;
        }
        .chart-box {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 6px 8px;
            margin-bottom: 10px;
            text-align: center;
            background: #ffffff;
            page-break-inside: avoid;
        }
        .chart-box img {
            width: 100%;
            max-width: 520px;
            height: auto;
        }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    @php
        $periodeLabel = $type <= 4
            ? 'Laporan Triwulan ' . $type
            : ($type == 6 ? 'Laporan Tahunan (Berbasis TW 4)' : 'Laporan Tahunan');
    @endphp

    <div class="header-banner">
        <h1 class="header-title">LAPORAN LENGKAP DASHBOARD E-PKP JAWA BARAT</h1>
        <p class="header-subtitle">
            @if($scope === 'prov')
                Dashboard Provinsi Jawa Barat
            @elseif($scope === 'dinkes')
                Dashboard Dinas Kesehatan {{ $regionName ?? 'Kabupaten/Kota' }}
            @else
                Dashboard Puskesmas {{ $admin ? $admin->name : '-' }}
            @endif
            &mdash; {{ $periodeLabel }} Tahun {{ $year }}
        </p>
        <div class="meta-bar">
            <span class="meta-pill"><strong>Periode:</strong> {{ $periodeLabel }}</span>
            <span class="meta-pill"><strong>Tahun:</strong> {{ $year }}</span>
            @if($scope === 'puskesmas' && $admin)
                <span class="meta-pill"><strong>Puskesmas:</strong> {{ $admin->name }} ({{ $admin->code ?? '-' }})</span>
                <span class="meta-pill"><strong>Kab/Kota:</strong> {{ optional($admin->region)->name ?? $regionName }}</span>
            @elseif($scope === 'dinkes')
                <span class="meta-pill"><strong>Wilayah:</strong> {{ $regionName }}</span>
            @else
                <span class="meta-pill"><strong>Wilayah:</strong> Provinsi Jawa Barat</span>
            @endif
            <span class="meta-pill"><strong>Dicetak:</strong> {{ date('d/m/Y H:i') }}</span>
        </div>
    </div>

    {{-- ================================================================= --}}
    {{-- MODE 1: DASHBOARD PROVINSI                                        --}}
    {{-- ================================================================= --}}
    @if($scope === 'prov')
        @php
            $totalPuskProv = $scorecardProv['total_puskesmas'] ?? 0;
            $puskValProv   = $scorecardProv['puskesmas_validated'] ?? 0;
            $puskUnvalProv = max(0, $totalPuskProv - $puskValProv);
            $pctPuskProv   = $totalPuskProv > 0 ? round(($puskValProv / $totalPuskProv) * 100, 1) : 0;
        @endphp
        <div class="section">
            <h2 class="section-title">1. Status Validasi Penilaian EPKP Provinsi</h2>
            <table class="kpi-table">
                <tr>
                    <td style="width:25%;">
                        <span class="kpi-label">Total Kab / Kota</span>
                        <span class="kpi-val text-info">{{ $scorecardProv['total_region'] ?? 27 }}</span>
                        <span class="kpi-sub">{{ $scorecardProv['region_filled'] ?? 0 }} Kab/Kota mengisi</span>
                    </td>
                    <td style="width:25%;">
                        <span class="kpi-label">Total Puskesmas</span>
                        <span class="kpi-val">{{ number_format($totalPuskProv, 0, ',', '.') }}</span>
                        <span class="kpi-sub">di seluruh Jawa Barat</span>
                    </td>
                    <td style="width:25%;">
                        <span class="kpi-label">Puskesmas Tervalidasi</span>
                        <span class="kpi-val text-success">{{ number_format($puskValProv, 0, ',', '.') }}</span>
                        <span class="kpi-sub text-success">{{ $pctPuskProv }}% dari total</span>
                    </td>
                    <td style="width:25%;">
                        <span class="kpi-label">Belum Tervalidasi</span>
                        <span class="kpi-val text-danger">{{ number_format($puskUnvalProv, 0, ',', '.') }}</span>
                        <span class="kpi-sub text-danger">menunggu verifikasi</span>
                    </td>
                </tr>
            </table>
        </div>

        @if(!empty($nilaiAkhirProv))
        <div class="section">
            <h2 class="section-title">2. Nilai Akhir Provinsi Jawa Barat</h2>
            <table>
                <thead>
                    <tr>
                        <th>Komponen Penilaian</th>
                        <th class="text-center">Rata-rata Tervalidasi</th>
                        <th class="text-center">Rata-rata Self Assessment</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="font-bold">Klaster 1 &mdash; Manajemen Puskesmas (Skala 0&ndash;10)</td>
                        <td class="text-center font-bold">{{ number_format($nilaiAkhirProv['management_validated'] ?? 0, 2) }}</td>
                        <td class="text-center">{{ number_format($nilaiAkhirProv['management_sa'] ?? 0, 2) }}</td>
                        <td class="text-center"><span class="badge badge-info">{{ $nilaiAkhirProv['management_status'] ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Klaster 2 s/d Lintas Klaster &mdash; Cakupan Kegiatan (%)</td>
                        <td class="text-center font-bold">{{ number_format($nilaiAkhirProv['performance_validated'] ?? 0, 2) }}%</td>
                        <td class="text-center">{{ number_format($nilaiAkhirProv['performance_sa'] ?? 0, 2) }}%</td>
                        <td class="text-center"><span class="badge badge-info">{{ $nilaiAkhirProv['performance_status'] ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Kelompok Provinsi Jawa Barat</td>
                        <td colspan="3" class="text-center font-bold">
                            <span class="badge badge-success">{{ $nilaiAkhirProv['kelompok_text'] ?? 'Belum Selesai' }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        @if(!empty($provRegionSummary))
        <div class="section">
            <h2 class="section-title">3. Rekapitulasi per Kabupaten / Kota</h2>
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width:26px;">No</th>
                        <th>Kabupaten / Kota</th>
                        <th class="text-center">Jml Puskesmas</th>
                        <th class="text-center">Cakupan SA</th>
                        <th class="text-center">Manajemen SA</th>
                        <th class="text-center">Cakupan Tervalidasi</th>
                        <th class="text-center">Manajemen Tervalidasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($provRegionSummary as $idx => $reg)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="font-bold">{{ $reg['region_name'] }}</td>
                        <td class="text-center">{{ $reg['total_puskesmas'] }}</td>
                        <td class="text-center">{{ number_format($reg['perf_sa'], 2) }}%</td>
                        <td class="text-center">{{ number_format($reg['mgmt_sa'], 2) }}</td>
                        <td class="text-center font-bold">{{ number_format($reg['perf_val'], 2) }}%</td>
                        <td class="text-center font-bold">{{ number_format($reg['mgmt_val'], 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <div class="section">
            <h2 class="section-title">4. Rata-rata Capaian Kategori Manajemen &amp; Kinerja</h2>
            @if(!empty($spiderManagement['table']))
            <p class="sub-title">Klaster 1 &mdash; Manajemen</p>
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width:26px;">No</th>
                        <th>Kategori Manajemen</th>
                        <th class="text-center">Rata-rata SA</th>
                        <th class="text-center">Rata-rata Tervalidasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($spiderManagement['table'] as $idx => $row)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $row['category'] ?? ($row['name'] ?? '-') }}</td>
                        <td class="text-center">{{ number_format($row['sa'] ?? 0, 2) }}</td>
                        <td class="text-center font-bold">{{ number_format($row['validated'] ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif

            @if(!empty($spiderPerformance['table']))
            <p class="sub-title">Klaster 2 s/d Lintas Klaster &mdash; Cakupan Kegiatan</p>
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width:26px;">No</th>
                        <th>Kategori Pelayanan</th>
                        <th class="text-center">Rata-rata SA</th>
                        <th class="text-center">Rata-rata Tervalidasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($spiderPerformance['table'] as $idx => $row)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $row['category'] ?? ($row['name'] ?? '-') }}</td>
                        <td class="text-center">{{ number_format($row['sa'] ?? 0, 2) }}%</td>
                        <td class="text-center font-bold">{{ number_format($row['validated'] ?? 0, 2) }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>

        @if(!empty($trendCharts['mgmt']) || !empty($trendCharts['perf']))
        <div class="section page-break">
            <h2 class="section-title">5. Diagram Tren Triwulan Provinsi (TW 1 &ndash; TW 4)</h2>
            @if(!empty($trendCharts['mgmt']))
                <div class="chart-box"><img src="{{ $trendCharts['mgmt'] }}" alt="Tren Manajemen Provinsi"></div>
            @endif
            @if(!empty($trendCharts['perf']))
                <div class="chart-box"><img src="{{ $trendCharts['perf'] }}" alt="Tren Cakupan Kegiatan Provinsi"></div>
            @endif
        </div>
        @endif

        @if(!empty($spiderCharts['mgmt']) || !empty($spiderCharts['perf']))
        <div class="section page-break">
            <h2 class="section-title">6. Diagram Spider Capaian Provinsi</h2>
            @if(!empty($spiderCharts['mgmt']))
                <div class="chart-box"><img src="{{ $spiderCharts['mgmt'] }}" alt="Spider Manajemen Provinsi"></div>
            @endif
            @if(!empty($spiderCharts['perf']))
                <div class="chart-box"><img src="{{ $spiderCharts['perf'] }}" alt="Spider Cakupan Kegiatan Provinsi"></div>
            @endif
        </div>
        @endif

        @if(!empty($indicatorLists['mgmt']) || !empty($indicatorLists['perf']))
        <div class="section page-break">
            <h2 class="section-title">7. Daftar Indikator Provinsi</h2>
            @foreach(['mgmt' => 'Indikator Manajemen (Klaster 1)', 'perf' => 'Indikator Cakupan Kegiatan (Klaster 2 - Lintas Klaster)'] as $ik => $iTitle)
                @if(!empty($indicatorLists[$ik]))
                <p class="sub-title">{{ $iTitle }}</p>
                <table>
                    <thead>
                        <tr>
                            <th class="text-center" style="width:24px;">No</th>
                            <th>Nama Indikator</th>
                            <th class="text-center" style="width:55px;">Target</th>
                            <th class="text-center" style="width:65px;">Rata-rata SA</th>
                            <th class="text-center" style="width:75px;">Tervalidasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($indicatorLists[$ik] as $idx => $ind)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>{{ $ind['name'] }}</td>
                            <td class="text-center">{{ $ind['target'] }}</td>
                            <td class="text-center">{{ number_format($ind['sa'], 2) }}{{ $ind['unit'] }}</td>
                            <td class="text-center font-bold">{{ number_format($ind['validated'], 2) }}{{ $ind['unit'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            @endforeach
        </div>
        @endif
    @endif

    {{-- ================================================================= --}}
    {{-- MODE 2: DASHBOARD KABUPATEN / KOTA                                --}}
    {{-- ================================================================= --}}
    @if($scope === 'dinkes')
        @if(!empty($scorecardDinkes))
        @php
            $scTotal = $scorecardDinkes['total'] ?? 0;
            $scVal   = $scorecardDinkes['validated'] ?? 0;
            $scRev   = $scorecardDinkes['revised'] ?? 0;
            $scUnval = $scorecardDinkes['unvalidated'] ?? 0;
            $pctVal  = $scTotal > 0 ? round(($scVal / $scTotal) * 100, 1) : 0;
            $pctRev  = $scTotal > 0 ? round(($scRev / $scTotal) * 100, 1) : 0;
            $pctUnv  = $scTotal > 0 ? round(($scUnval / $scTotal) * 100, 1) : 0;
        @endphp
        <div class="section">
            <h2 class="section-title">1. Status Validasi Indikator {{ $regionName }}</h2>
            <table class="kpi-table">
                <tr>
                    <td style="width:20%;">
                        <span class="kpi-label">Jumlah Puskesmas</span>
                        <span class="kpi-val text-info">{{ number_format($totalPuskesmasRegion ?? 0, 0, ',', '.') }}</span>
                    </td>
                    <td style="width:20%;">
                        <span class="kpi-label">Total Indikator</span>
                        <span class="kpi-val">{{ number_format($scTotal, 0, ',', '.') }}</span>
                    </td>
                    <td style="width:20%;">
                        <span class="kpi-label">Sudah Tervalidasi</span>
                        <span class="kpi-val text-success">{{ number_format($scVal, 0, ',', '.') }}</span>
                        <span class="kpi-sub text-success">{{ $pctVal }}%</span>
                    </td>
                    <td style="width:20%;">
                        <span class="kpi-label">Harus Direvisi</span>
                        <span class="kpi-val text-warning">{{ number_format($scRev, 0, ',', '.') }}</span>
                        <span class="kpi-sub text-warning">{{ $pctRev }}%</span>
                    </td>
                    <td style="width:20%;">
                        <span class="kpi-label">Belum Tervalidasi</span>
                        <span class="kpi-val text-danger">{{ number_format($scUnval, 0, ',', '.') }}</span>
                        <span class="kpi-sub text-danger">{{ $pctUnv }}%</span>
                    </td>
                </tr>
            </table>
        </div>
        @endif

        @if(!empty($nilaiAkhirKabKota))
        <div class="section">
            <h2 class="section-title">2. Nilai Akhir {{ $regionName }}</h2>
            <table>
                <thead>
                    <tr>
                        <th>Komponen Penilaian</th>
                        <th class="text-center">Rata-rata Tervalidasi</th>
                        <th class="text-center">Rata-rata Self Assessment</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="font-bold">Nilai Manajemen (Klaster 1)</td>
                        <td class="text-center font-bold">{{ number_format($nilaiAkhirKabKota['management_validated'] ?? 0, 2) }}</td>
                        <td class="text-center">{{ number_format($nilaiAkhirKabKota['management_sa'] ?? 0, 2) }}</td>
                        <td class="text-center"><span class="badge badge-info">{{ $nilaiAkhirKabKota['management_status'] ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Nilai Cakupan Kegiatan (Klaster 2&ndash;5)</td>
                        <td class="text-center font-bold">{{ number_format($nilaiAkhirKabKota['performance_validated'] ?? 0, 2) }}%</td>
                        <td class="text-center">{{ number_format($nilaiAkhirKabKota['performance_sa'] ?? 0, 2) }}%</td>
                        <td class="text-center"><span class="badge badge-info">{{ $nilaiAkhirKabKota['performance_status'] ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Kelompok Kabupaten/Kota</td>
                        <td colspan="3" class="text-center font-bold">
                            <span class="badge badge-success">{{ $nilaiAkhirKabKota['kelompok_text'] ?? 'Belum Selesai' }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        <div class="section">
            <h2 class="section-title">3. Status Pengisian &amp; Capaian Nilai Puskesmas</h2>
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width:24px;">No</th>
                        <th>Nama Puskesmas</th>
                        <th class="text-center">Cakupan SA</th>
                        <th class="text-center">Manajemen SA</th>
                        <th class="text-center">Cakupan Tervalidasi</th>
                        <th class="text-center">Manajemen Tervalidasi</th>
                        <th class="text-center">Kelompok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($statusFilled['table'] ?? []) as $idx => $item)
                        @php
                            $kel = $item['kelompok'] ?? 0;
                            $kelText = $kel == 1 ? 'Kelompok 1: Baik' : ($kel == 2 ? 'Kelompok 2: Cukup' : ($kel == 3 ? 'Kelompok 3: Kurang' : 'Belum Selesai'));
                            $kelBadge = $kel == 1 ? 'badge-success' : ($kel == 2 ? 'badge-warning' : ($kel == 3 ? 'badge-danger' : 'badge-muted'));
                        @endphp
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="font-bold">{{ $item['name'] ?? '-' }}</td>
                            <td class="text-center">{{ number_format($item['performance_sa'] ?? 0, 2) }}%</td>
                            <td class="text-center">{{ number_format($item['management_sa'] ?? 0, 2) }}</td>
                            <td class="text-center font-bold">{{ number_format($item['performance'] ?? 0, 2) }}%</td>
                            <td class="text-center font-bold">{{ number_format($item['management'] ?? 0, 2) }}</td>
                            <td class="text-center"><span class="badge {{ $kelBadge }}">{{ $kelText }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Belum ada data puskesmas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2 class="section-title">4. Rangkuman Capaian per Klaster ({{ $regionName }})</h2>
            @foreach([
                'Klaster 1 - Manajemen' => $spiderManagement['table'] ?? [],
                'Klaster 2 - Ibu & Anak' => $spiderPerformanceCluster2['table'] ?? [],
                'Klaster 3 - Usia Produktif & Lansia' => $spiderPerformanceCluster3['table'] ?? [],
                'Klaster 4 - Penanggulangan Penyakit Menular' => $spiderPerformanceCluster4['table'] ?? [],
                'Lintas Klaster' => $spiderPerformanceCluster5['table'] ?? [],
            ] as $cTitle => $cRows)
                @if(!empty($cRows))
                <p class="sub-title">{{ $cTitle }}</p>
                <table>
                    <thead>
                        <tr>
                            <th class="text-center" style="width:24px;">No</th>
                            <th>Kategori</th>
                            <th class="text-center">Rata-rata SA</th>
                            <th class="text-center">Rata-rata Tervalidasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cRows as $idx => $row)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>{{ $row['category'] ?? ($row['name'] ?? '-') }}</td>
                            <td class="text-center">{{ number_format($row['sa'] ?? 0, 2) }}</td>
                            <td class="text-center font-bold">{{ number_format($row['validated'] ?? 0, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            @endforeach
        </div>
        @if(!empty($trendCharts['mgmt']) || !empty($trendCharts['perf']))
        <div class="section page-break">
            <h2 class="section-title">5. Diagram Tren Triwulan ({{ $regionName }})</h2>
            @if(!empty($trendCharts['mgmt']))
                <div class="chart-box"><img src="{{ $trendCharts['mgmt'] }}" alt="Tren Manajemen"></div>
            @endif
            @if(!empty($trendCharts['perf']))
                <div class="chart-box"><img src="{{ $trendCharts['perf'] }}" alt="Tren Cakupan Kegiatan"></div>
            @endif
        </div>
        @endif

        @if(!empty($spiderCharts))
        <div class="section page-break">
            <h2 class="section-title">6. Diagram Spider per Klaster ({{ $regionName }})</h2>
            @foreach(['mgmt', 'c2', 'c3', 'c4', 'c5'] as $ck)
                @if(!empty($spiderCharts[$ck]))
                    <div class="chart-box"><img src="{{ $spiderCharts[$ck] }}" alt="Diagram Spider {{ $ck }}"></div>
                @endif
            @endforeach
        </div>
        @endif

        @if(!empty($indicatorLists))
        <div class="section page-break">
            <h2 class="section-title">7. Daftar Indikator Lengkap per Klaster ({{ $regionName }})</h2>
            @foreach([
                'mgmt' => 'Klaster 1 - Manajemen',
                'c2' => 'Klaster 2 - Ibu & Anak',
                'c3' => 'Klaster 3 - Usia Produktif & Lansia',
                'c4' => 'Klaster 4 - Penanggulangan Penyakit Menular',
                'c5' => 'Lintas Klaster',
            ] as $ck => $cTitle)
                @if(!empty($indicatorLists[$ck]))
                <p class="sub-title">{{ $cTitle }} ({{ count($indicatorLists[$ck]) }} indikator)</p>
                <table>
                    <thead>
                        <tr>
                            <th class="text-center" style="width:24px;">No</th>
                            <th>Nama Indikator</th>
                            <th class="text-center" style="width:55px;">Target</th>
                            <th class="text-center" style="width:65px;">Rata-rata SA</th>
                            <th class="text-center" style="width:75px;">Tervalidasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($indicatorLists[$ck] as $idx => $ind)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>{{ $ind['name'] }}</td>
                            <td class="text-center">{{ $ind['target'] }}</td>
                            <td class="text-center">{{ number_format($ind['sa'], 2) }}{{ $ind['unit'] }}</td>
                            <td class="text-center font-bold">{{ number_format($ind['validated'], 2) }}{{ $ind['unit'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            @endforeach
        </div>
        @endif
    @endif

    {{-- ================================================================= --}}
    {{-- MODE 3: DASHBOARD PUSKESMAS                                       --}}
    {{-- ================================================================= --}}
    @if($scope === 'puskesmas')
        @if(!empty($scorecardPuskesmas))
        <div class="section">
            <h2 class="section-title">1. Status Validasi Indikator Puskesmas</h2>
            <table class="kpi-table">
                <tr>
                    <td style="width:25%;">
                        <span class="kpi-label">Total Indikator</span>
                        <span class="kpi-val">{{ number_format($scorecardPuskesmas['total'] ?? 0, 0, ',', '.') }}</span>
                    </td>
                    <td style="width:25%;">
                        <span class="kpi-label">Tervalidasi</span>
                        <span class="kpi-val text-success">{{ number_format($scorecardPuskesmas['validated'] ?? 0, 0, ',', '.') }}</span>
                    </td>
                    <td style="width:25%;">
                        <span class="kpi-label">Direvisi</span>
                        <span class="kpi-val text-warning">{{ number_format($scorecardPuskesmas['revised'] ?? 0, 0, ',', '.') }}</span>
                    </td>
                    <td style="width:25%;">
                        <span class="kpi-label">Belum Divalidasi</span>
                        <span class="kpi-val text-danger">{{ number_format($scorecardPuskesmas['unvalidated'] ?? 0, 0, ',', '.') }}</span>
                    </td>
                </tr>
            </table>
        </div>
        @endif

        @if(!empty($nilaiAkhirPuskesmas))
        <div class="section">
            <h2 class="section-title">2. Nilai Akhir Puskesmas</h2>
            <table>
                <thead>
                    <tr>
                        <th>Komponen Penilaian</th>
                        <th class="text-center">Nilai Tervalidasi</th>
                        <th class="text-center">Nilai Self Assessment</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="font-bold">Nilai Manajemen (Klaster 1)</td>
                        <td class="text-center font-bold">{{ number_format($nilaiAkhirPuskesmas['management_validated'] ?? 0, 2) }}</td>
                        <td class="text-center">{{ number_format($nilaiAkhirPuskesmas['management_sa'] ?? 0, 2) }}</td>
                        <td class="text-center"><span class="badge badge-info">{{ $nilaiAkhirPuskesmas['management_status'] ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Nilai Cakupan Kegiatan (Klaster 2&ndash;5)</td>
                        <td class="text-center font-bold">{{ number_format($nilaiAkhirPuskesmas['performance_validated'] ?? 0, 2) }}%</td>
                        <td class="text-center">{{ number_format($nilaiAkhirPuskesmas['performance_sa'] ?? 0, 2) }}%</td>
                        <td class="text-center"><span class="badge badge-info">{{ $nilaiAkhirPuskesmas['performance_status'] ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="font-bold">Kelompok Puskesmas</td>
                        <td colspan="3" class="text-center font-bold">
                            <span class="badge badge-success">{{ $nilaiAkhirPuskesmas['kelompok_text'] ?? 'Belum Selesai' }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        <div class="section">
            <h2 class="section-title">3. Rincian Capaian per Klaster</h2>
            @foreach([
                'Klaster 1 - Manajemen' => $spiderManagement['table'] ?? [],
                'Klaster 2 - Ibu & Anak' => $spiderPerformanceCluster2['table'] ?? [],
                'Klaster 3 - Usia Produktif & Lansia' => $spiderPerformanceCluster3['table'] ?? [],
                'Klaster 4 - Penanggulangan Penyakit Menular' => $spiderPerformanceCluster4['table'] ?? [],
                'Lintas Klaster' => $spiderPerformanceCluster5['table'] ?? [],
            ] as $cTitle => $cRows)
                @if(!empty($cRows))
                <p class="sub-title">{{ $cTitle }}</p>
                <table>
                    <thead>
                        <tr>
                            <th class="text-center" style="width:24px;">No</th>
                            <th>Kategori</th>
                            <th class="text-center">Nilai SA</th>
                            <th class="text-center">Nilai Tervalidasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cRows as $idx => $row)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>{{ $row['category'] ?? ($row['name'] ?? '-') }}</td>
                            <td class="text-center">{{ number_format($row['sa'] ?? 0, 2) }}</td>
                            <td class="text-center font-bold">{{ number_format($row['validated'] ?? 0, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            @endforeach
        </div>
        @if(!empty($trendCharts['validasi']))
        <div class="section page-break">
            <h2 class="section-title">4. Diagram Tren Analisis Validasi</h2>
            <div class="chart-box"><img src="{{ $trendCharts['validasi'] }}" alt="Tren Analisis Validasi"></div>
        </div>
        @endif

        @if(!empty($spiderCharts))
        <div class="section page-break">
            <h2 class="section-title">5. Diagram Spider Capaian per Klaster</h2>
            @foreach(['mgmt', 'c2', 'c3', 'c4', 'c5'] as $ck)
                @if(!empty($spiderCharts[$ck]))
                    <div class="chart-box"><img src="{{ $spiderCharts[$ck] }}" alt="Diagram Spider {{ $ck }}"></div>
                @endif
            @endforeach
        </div>
        @endif

        @if(!empty($indicatorLists))
        <div class="section page-break">
            <h2 class="section-title">6. Daftar Indikator Lengkap per Klaster</h2>
            @foreach([
                'mgmt' => 'Klaster 1 - Manajemen',
                'c2' => 'Klaster 2 - Ibu & Anak',
                'c3' => 'Klaster 3 - Usia Produktif & Lansia',
                'c4' => 'Klaster 4 - Penanggulangan Penyakit Menular',
                'c5' => 'Lintas Klaster',
            ] as $ck => $cTitle)
                @if(!empty($indicatorLists[$ck]))
                <p class="sub-title">{{ $cTitle }} ({{ count($indicatorLists[$ck]) }} indikator)</p>
                <table>
                    <thead>
                        <tr>
                            <th class="text-center" style="width:24px;">No</th>
                            <th>Nama Indikator</th>
                            <th class="text-center" style="width:55px;">Target</th>
                            <th class="text-center" style="width:65px;">Nilai SA</th>
                            <th class="text-center" style="width:75px;">Tervalidasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($indicatorLists[$ck] as $idx => $ind)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>{{ $ind['name'] }}</td>
                            <td class="text-center">{{ $ind['target'] }}</td>
                            <td class="text-center">{{ number_format($ind['sa'], 2) }}{{ $ind['unit'] }}</td>
                            <td class="text-center font-bold">{{ number_format($ind['validated'], 2) }}{{ $ind['unit'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            @endforeach
        </div>
        @endif
    @endif

    <div class="footer-note">
        Dokumen ini dihasilkan otomatis oleh Sistem E-PKP Dinas Kesehatan Provinsi Jawa Barat pada {{ date('d/m/Y H:i:s') }}.
    </div>
</body>
</html>
