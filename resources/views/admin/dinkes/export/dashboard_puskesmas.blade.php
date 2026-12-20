<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<table>
    <thead>
    <tr>
        <th colspan="4">DASHBOARD KINERJA PUSKESMAS</th>
    </tr>
    <tr>
        <th>Puskesmas</th>
        <td colspan="3">{{ $admin ? $admin->name : '-' }}</td>
    </tr>
    <tr>
        <th>Kab/Kota</th>
        <td colspan="3">{{ ($admin && $admin->region) ? $admin->region->name : '-' }}</td>
    </tr>
    <tr>
        <th>Tahun</th>
        <td colspan="3">{{ $year }}</td>
    </tr>
    <tr>
        <th>Periode</th>
        <td colspan="3">{{ $type == 5 ? 'Laporan Tahunan' : 'Laporan Triwulan ' . $type }}</td>
    </tr>
    <tr><td colspan="4"></td></tr>
    </thead>
    <tbody>

    <tr>
        <th colspan="4">REKAPITULASI KINERJA PER KLASTER</th>
    </tr>

    {{-- MANAJEMEN / KLUSTER 1 --}}
    <tr>
        <th colspan="4">MANAJEMEN PUSKESMAS (Kluster 1)</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Kategori</th>
        <th>Nilai SA (%)</th>
        <th>Nilai Tervalidasi (%)</th>
    </tr>
    @if(!empty($spiderManagement['table']))
        @foreach($spiderManagement['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $row['name'] }}</td>
                <td>{{ isset($row['sa']) ? round($row['sa'], 2) : 0 }}</td>
                <td>{{ isset($row['validated']) ? round($row['validated'], 2) : 0 }}</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="4">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="4"></td></tr>

    {{-- KLUSTER 2 --}}
    <tr>
        <th colspan="4">UKM ESENSIAL (Kluster 2)</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Kategori</th>
        <th>Nilai SA (%)</th>
        <th>Nilai Tervalidasi (%)</th>
    </tr>
    @if(!empty($spiderPerformanceCluster2['table']))
        @foreach($spiderPerformanceCluster2['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $row['name'] }}</td>
                <td>{{ isset($row['sa']) ? round($row['sa'], 2) : 0 }}</td>
                <td>{{ isset($row['validated']) ? round($row['validated'], 2) : 0 }}</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="4">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="4"></td></tr>

    {{-- KLUSTER 3 --}}
    <tr>
        <th colspan="4">UKM PENGEMBANGAN (Kluster 3)</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Kategori</th>
        <th>Nilai SA (%)</th>
        <th>Nilai Tervalidasi (%)</th>
    </tr>
    @if(!empty($spiderPerformanceCluster3['table']))
        @foreach($spiderPerformanceCluster3['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $row['name'] }}</td>
                <td>{{ isset($row['sa']) ? round($row['sa'], 2) : 0 }}</td>
                <td>{{ isset($row['validated']) ? round($row['validated'], 2) : 0 }}</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="4">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="4"></td></tr>

    {{-- KLUSTER 4 --}}
    <tr>
        <th colspan="4">UKP, KEFARMASIAN DAN LABORATORIUM (Kluster 4)</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Kategori</th>
        <th>Nilai SA (%)</th>
        <th>Nilai Tervalidasi (%)</th>
    </tr>
    @if(!empty($spiderPerformanceCluster4['table']))
        @foreach($spiderPerformanceCluster4['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $row['name'] }}</td>
                <td>{{ isset($row['sa']) ? round($row['sa'], 2) : 0 }}</td>
                <td>{{ isset($row['validated']) ? round($row['validated'], 2) : 0 }}</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="4">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="4"></td></tr>

    {{-- KLUSTER 5 --}}
    <tr>
        <th colspan="4">JARINGAN DAN JEJARING (Kluster 5)</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Kategori</th>
        <th>Nilai SA (%)</th>
        <th>Nilai Tervalidasi (%)</th>
    </tr>
    @if(!empty($spiderPerformanceCluster5['table']))
        @foreach($spiderPerformanceCluster5['table'] as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $row['name'] }}</td>
                <td>{{ isset($row['sa']) ? round($row['sa'], 2) : 0 }}</td>
                <td>{{ isset($row['validated']) ? round($row['validated'], 2) : 0 }}</td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="4">Data tidak tersedia</td></tr>
    @endif

    </tbody>

    {{-- NILAI AKHIR PUSKESMAS --}}
    @if(isset($nilaiAkhirPuskesmas))
    @php $nak = $nilaiAkhirPuskesmas; @endphp
    <tr><td colspan="4"></td></tr>
    <tr>
        <th colspan="4">NILAI AKHIR PUSKESMAS</th>
    </tr>
    <tr>
        <th colspan="2">Komponen</th>
        <th>Nilai SA</th>
        <th>Nilai Tervalidasi</th>
    </tr>
    <tr>
        <td colspan="2">Nilai Akhir Manajemen (Skala 0–10)</td>
        <td>{{ number_format($nak['management_sa'] ?? 0, 2) }}</td>
        <td>{{ number_format($nak['management_validated'] ?? 0, 2) }}</td>
    </tr>
    <tr>
        <td colspan="2">Kategori Manajemen</td>
        <td>-</td>
        <td>{{ $nak['management_status'] ?? '-' }}</td>
    </tr>
    <tr>
        <td colspan="2">Nilai Akhir Cakupan Kegiatan (%)</td>
        <td>{{ number_format($nak['performance_sa'] ?? 0, 2) }}</td>
        <td>{{ number_format($nak['performance_validated'] ?? 0, 2) }}</td>
    </tr>
    <tr>
        <td colspan="2">Kategori Cakupan Kegiatan</td>
        <td>-</td>
        <td>{{ $nak['performance_status'] ?? '-' }}</td>
    </tr>
    <tr>
        <th colspan="2">Kelompok Kinerja Puskesmas</th>
        <td>-</td>
        <th>{{ $nak['kelompok_text'] ?? '-' }}</th>
    </tr>
    @endif

</table>
</body>
</html>
