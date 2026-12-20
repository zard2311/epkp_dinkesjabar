<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
@php
    if (!isset($nilaiAkhirKabKota) || empty($nilaiAkhirKabKota)) {
        $puskList = $statusFilled['table'] ?? [];
        $puskWithMgmt = array_filter($puskList, fn($p) => isset($p['management']) && floatval($p['management']) > 0);
        $puskWithPerf = array_filter($puskList, fn($p) => isset($p['performance']) && floatval($p['performance']) > 0);
        $puskWithMgmtSa = array_filter($puskList, fn($p) => isset($p['management_sa']) && floatval($p['management_sa']) > 0);
        $puskWithPerfSa = array_filter($puskList, fn($p) => isset($p['performance_sa']) && floatval($p['performance_sa']) > 0);

        $avgMgmtVal = count($puskWithMgmt) ? round(array_sum(array_column($puskWithMgmt, 'management')) / count($puskWithMgmt), 2) : 0;
        $avgPerfVal = count($puskWithPerf) ? round(array_sum(array_column($puskWithPerf, 'performance')) / count($puskWithPerf), 2) : 0;
        $avgMgmtSa = count($puskWithMgmtSa) ? round(array_sum(array_column($puskWithMgmtSa, 'management_sa')) / count($puskWithMgmtSa), 2) : 0;
        $avgPerfSa = count($puskWithPerfSa) ? round(array_sum(array_column($puskWithPerfSa, 'performance_sa')) / count($puskWithPerfSa), 2) : 0;

        $mgmtStatus = $avgMgmtVal >= 8.5 ? 'Baik' : ($avgMgmtVal >= 5.5 ? 'Cukup' : ($avgMgmtVal > 0 ? 'Kurang' : '-'));
        $perfStatus = $avgPerfVal >= 90.0 ? 'Baik' : ($avgPerfVal >= 80.0 ? 'Cukup' : ($avgPerfVal > 0 ? 'Kurang' : '-'));

        $mgmtScore = $avgMgmtVal >= 8.5 ? 3 : ($avgMgmtVal >= 5.5 ? 2 : ($avgMgmtVal > 0 ? 1 : 0));
        $perfScore = $avgPerfVal >= 90.0 ? 3 : ($avgPerfVal >= 80.0 ? 2 : ($avgPerfVal > 0 ? 1 : 0));
        $minScore = min($mgmtScore, $perfScore);
        $kelompokText = $minScore == 3 ? 'Kelompok 1 (Baik)' : ($minScore == 2 ? 'Kelompok 2 (Cukup)' : ($minScore == 1 ? 'Kelompok 3 (Kurang)' : 'Belum Selesai'));

        $nilaiAkhirKabKota = [
            'management_validated' => $avgMgmtVal,
            'management_status'    => $mgmtStatus,
            'performance_validated'=> $avgPerfVal,
            'performance_status'   => $perfStatus,
            'management_sa'        => $avgMgmtSa,
            'performance_sa'       => $avgPerfSa,
            'kelompok_text'        => $kelompokText,
        ];
    }
@endphp
<table>
    <thead>
    <tr>
        <th colspan="8" style="font-size: 14pt; font-weight: bold;">DASHBOARD KINERJA KABUPATEN/KOTA</th>
    </tr>
    <tr>
        <th style="font-weight: bold;">Wilayah</th>
        <td colspan="7">{{ $region ? $region->name : '-' }}</td>
    </tr>
    <tr>
        <th style="font-weight: bold;">Tahun</th>
        <td colspan="7">{{ $year }}</td>
    </tr>
    <tr>
        <th style="font-weight: bold;">Periode</th>
        <td colspan="7">{{ $type == 5 ? 'Laporan Tahunan' : 'Laporan Triwulan ' . $type }}</td>
    </tr>
    <tr><td colspan="8"></td></tr>

    {{-- RINGKASAN NILAI AKHIR KABUPATEN/KOTA --}}
    <tr>
        <th colspan="8" style="background-color: #0284c7; color: #ffffff; font-weight: bold;">NILAI AKHIR KABUPATEN / KOTA</th>
    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold;">Nilai Akhir Manajemen (Tervalidasi)</th>
        <td style="font-weight: bold;">{{ $nilaiAkhirKabKota['management_validated'] }} / 10</td>
        <th style="font-weight: bold;">Kategori</th>
        <td>{{ $nilaiAkhirKabKota['management_status'] }}</td>
        <th style="font-weight: bold;">Nilai Manajemen SA</th>
        <td colspan="2">{{ $nilaiAkhirKabKota['management_sa'] }}</td>
    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold;">Nilai Akhir Cakupan Kegiatan (Tervalidasi)</th>
        <td style="font-weight: bold;">{{ $nilaiAkhirKabKota['performance_validated'] }}%</td>
        <th style="font-weight: bold;">Kategori</th>
        <td>{{ $nilaiAkhirKabKota['performance_status'] }}</td>
        <th style="font-weight: bold;">Nilai Kegiatan SA</th>
        <td colspan="2">{{ $nilaiAkhirKabKota['performance_sa'] }}%</td>
    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold;">Kelompok Kinerja Kab/Kota</th>
        <td colspan="6" style="font-weight: bold;">{{ $nilaiAkhirKabKota['kelompok_text'] }}</td>
    </tr>
    <tr><td colspan="8"></td></tr>
    </thead>
    <tbody>

    {{-- DETAIL STATUS PENGISIAN PUSKESMAS --}}
    <tr>
        <th colspan="8" style="background-color: #f1f5f9; font-weight: bold;">DETAIL STATUS PENGISIAN &amp; CAPAIAN NILAI PUSKESMAS</th>
    </tr>
    <tr style="background-color: #e2e8f0; font-weight: bold;">
        <th>No</th>
        <th>Nama Puskesmas</th>
        <th>Nilai Cakupan Kegiatan SA (%)</th>
        <th>Nilai Manajemen SA</th>
        <th>Kelompok Puskesmas SA</th>
        <th>Nilai Cakupan Kegiatan Tervalidasi (Nilai Akhir %)</th>
        <th>Nilai Manajemen Tervalidasi (Nilai Akhir)</th>
        <th>Kelompok Puskesmas Tervalidasi</th>
    </tr>
    @if(!empty($statusFilled['table']))
        @foreach($statusFilled['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $row['name'] }}</td>
                <td>{{ isset($row['performance_sa']) ? round($row['performance_sa'], 2) : 0 }}%</td>
                <td>{{ isset($row['management_sa']) ? round($row['management_sa'], 2) : 0 }}</td>
                <td>
                    @if(isset($row['kelompok_sa']))
                        @if($row['kelompok_sa'] == 1) Kelompok 1 (Baik)
                        @elseif($row['kelompok_sa'] == 2) Kelompok 2 (Cukup)
                        @elseif($row['kelompok_sa'] == 3) Kelompok 3 (Kurang)
                        @else Belum Selesai @endif
                    @else - @endif
                </td>
                <td>{{ isset($row['performance']) ? round($row['performance'], 2) : 0 }}%</td>
                <td>{{ isset($row['management']) ? round($row['management'], 2) : 0 }}</td>
                <td>
                    @if(isset($row['kelompok']))
                        @if($row['kelompok'] == 1) Kelompok 1 (Baik)
                        @elseif($row['kelompok'] == 2) Kelompok 2 (Cukup)
                        @elseif($row['kelompok'] == 3) Kelompok 3 (Kurang)
                        @else Belum Selesai @endif
                    @else - @endif
                </td>
            </tr>
        @endforeach
        {{-- BARIS RATA-RATA / NILAI AKHIR KABUPATEN KOTA --}}
        <tr style="font-weight: bold; background-color: #e2e8f0;">
            <td colspan="2" style="text-align: center; font-weight: bold;">RATA-RATA / NILAI AKHIR KABUPATEN KOTA</td>
            <td style="font-weight: bold;">{{ $nilaiAkhirKabKota['performance_sa'] }}%</td>
            <td style="font-weight: bold;">{{ $nilaiAkhirKabKota['management_sa'] }}</td>
            <td>-</td>
            <td style="font-weight: bold;">{{ $nilaiAkhirKabKota['performance_validated'] }}%</td>
            <td style="font-weight: bold;">{{ $nilaiAkhirKabKota['management_validated'] }}</td>
            <td style="font-weight: bold;">{{ $nilaiAkhirKabKota['kelompok_text'] }}</td>
        </tr>
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="8"></td></tr>

    {{-- KINERJA PER KLUSTER --}}
    <tr>
        <th colspan="8" style="background-color: #f1f5f9; font-weight: bold;">REKAPITULASI KINERJA PER KLUSTER</th>
    </tr>

    {{-- KLUSTER 1 (MANAJEMEN) --}}
    <tr>
        <th colspan="8" style="font-weight: bold;">MANAJEMEN PUSKESMAS (Kluster 1)</th>
    </tr>
    <tr style="background-color: #e2e8f0; font-weight: bold;">
        <th>No</th>
        <th colspan="5">Kategori / Indikator</th>
        <th>Nilai SA</th>
        <th>Nilai Tervalidasi</th>
    </tr>
    @if(!empty($spiderManagement['table']))
        @foreach($spiderManagement['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td colspan="5">{{ $row['name'] }}</td>
                <td>{{ round($row['sa'], 2) }}</td>
                <td>{{ round($row['validated'], 2) }}</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="8"></td></tr>

    {{-- KLUSTER 2 --}}
    <tr>
        <th colspan="8" style="font-weight: bold;">UKM ESENSIAL (Kluster 2)</th>
    </tr>
    <tr style="background-color: #e2e8f0; font-weight: bold;">
        <th>No</th>
        <th colspan="5">Kategori / Indikator</th>
        <th>Nilai SA (%)</th>
        <th>Nilai Tervalidasi (%)</th>
    </tr>
    @if(!empty($spiderPerformanceCluster2['table']))
        @foreach($spiderPerformanceCluster2['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td colspan="5">{{ $row['name'] }}</td>
                <td>{{ round($row['sa'], 2) }}%</td>
                <td>{{ round($row['validated'], 2) }}%</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="8"></td></tr>

    {{-- KLUSTER 3 --}}
    <tr>
        <th colspan="8" style="font-weight: bold;">UKM PENGEMBANGAN (Kluster 3)</th>
    </tr>
    <tr style="background-color: #e2e8f0; font-weight: bold;">
        <th>No</th>
        <th colspan="5">Kategori / Indikator</th>
        <th>Nilai SA (%)</th>
        <th>Nilai Tervalidasi (%)</th>
    </tr>
    @if(!empty($spiderPerformanceCluster3['table']))
        @foreach($spiderPerformanceCluster3['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td colspan="5">{{ $row['name'] }}</td>
                <td>{{ round($row['sa'], 2) }}%</td>
                <td>{{ round($row['validated'], 2) }}%</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="8"></td></tr>

    {{-- KLUSTER 4 --}}
    <tr>
        <th colspan="8" style="font-weight: bold;">UKP, KEFARMASIAN DAN LABORATORIUM (Kluster 4)</th>
    </tr>
    <tr style="background-color: #e2e8f0; font-weight: bold;">
        <th>No</th>
        <th colspan="5">Kategori / Indikator</th>
        <th>Nilai SA (%)</th>
        <th>Nilai Tervalidasi (%)</th>
    </tr>
    @if(!empty($spiderPerformanceCluster4['table']))
        @foreach($spiderPerformanceCluster4['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td colspan="5">{{ $row['name'] }}</td>
                <td>{{ round($row['sa'], 2) }}%</td>
                <td>{{ round($row['validated'], 2) }}%</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="8"></td></tr>

    {{-- KLUSTER 5 --}}
    <tr>
        <th colspan="8" style="font-weight: bold;">JARINGAN DAN JEJARING (Kluster 5)</th>
    </tr>
    <tr style="background-color: #e2e8f0; font-weight: bold;">
        <th>No</th>
        <th colspan="5">Kategori / Indikator</th>
        <th>Nilai SA (%)</th>
        <th>Nilai Tervalidasi (%)</th>
    </tr>
    @if(!empty($spiderPerformanceCluster5['table']))
        @foreach($spiderPerformanceCluster5['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td colspan="5">{{ $row['name'] }}</td>
                <td>{{ round($row['sa'], 2) }}%</td>
                <td>{{ round($row['validated'], 2) }}%</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif

    </tbody>
</table>
</body>
</html>
