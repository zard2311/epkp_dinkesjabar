<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<table>
    <thead>
    <tr>
        <th colspan="8">DASHBOARD PROVINSI JAWA BARAT</th>
    </tr>
    <tr>
        <th>Tahun</th>
        <td colspan="7">{{ $year }}</td>
    </tr>
    <tr>
        <th>Periode</th>
        <td colspan="7">{{ $type == 5 ? 'Laporan Tahunan' : 'Laporan Triwulan ' . $type }}</td>
    </tr>
    <tr><td colspan="8"></td></tr>
    </thead>
    <tbody>

    {{-- DETAIL STATUS PENGISIAN PUSKESMAS --}}
    <tr>
        <th colspan="8">DETAIL STATUS PENGISIAN PUSKESMAS</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Puskesmas - Daerah - ID</th>
        <th>Nilai Cakupan Kegiatan SA</th>
        <th>Nilai Management SA</th>
        <th>Kelompok Puskesmas SA</th>
        <th>Nilai Cakupan Kegiatan Tervalidasi</th>
        <th>Nilai Management Tervalidasi</th>
        <th>Kelompok Puskesmas Tervalidasi</th>
    </tr>
    @if(!empty($statusFilled['table']))
        @foreach($statusFilled['table'] as $key => $item)
            <tr>
                <td>{{$key+1}}</td>
                <td>{{$item['name']}} - {{$item['region']}} - ID {{$item['assessment_id']}}</td>
                <td>{{ $item['performance_sa'] != 0 ? $item['performance_sa'].'%' : '' }}</td>
                <td>{{ $item['management_sa'] != 0 ? $item['management_sa'] : '' }}</td>
                <td>
                    @if($item['kelompok_sa'] == 1) Kelompok 1: Baik
                    @elseif($item['kelompok_sa'] == 2) Kelompok 2: Cukup
                    @elseif($item['kelompok_sa'] == 3) Kelompok 3: Kurang
                    @else Belum Selesai @endif
                </td>
                <td>{{ $item['performance'] != 0 ? $item['performance'].'%' : '' }}</td>
                <td>{{ $item['management'] != 0 ? $item['management'] : '' }}</td>
                <td>
                    @if($item['kelompok'] == 1) Kelompok 1: Baik
                    @elseif($item['kelompok'] == 2) Kelompok 2: Cukup
                    @elseif($item['kelompok'] == 3) Kelompok 3: Kurang
                    @else Belum Selesai @endif
                </td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="8"></td></tr>

    {{-- CAKUPAN PENILAIAN KEGIATAN PER KATEGORI --}}
    <tr>
        <th colspan="8">CAKUPAN PENILAIAN KEGIATAN (Per Kategori Indikator)</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Rata-rata Self Assessment</th>
        <th>Rata-rata Tervalidasi</th>
        <td colspan="4"></td>
    </tr>
    @if(!empty($spiderPerformance['table']))
        @foreach($spiderPerformance['table'] as $key => $item)
            <tr>
                <td>{{$key+1}}</td>
                <td>{{$item['name']}}</td>
                <td>{{round($item['sa'],2)}}%</td>
                <td>{{round($item['validated'],2)}}%</td>
                <td colspan="4"></td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="8"></td></tr>

    {{-- MANAGEMENT PER KATEGORI --}}
    <tr>
        <th colspan="8">MANAGEMENT (Per Kategori Indikator)</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Rata-rata Self Assessment</th>
        <th>Rata-rata Tervalidasi</th>
        <td colspan="4"></td>
    </tr>
    @if(!empty($spiderManagement['table']))
        @foreach($spiderManagement['table'] as $key => $item)
            <tr>
                <td>{{$key+1}}</td>
                <td>{{$item['name']}}</td>
                <td>{{round($item['sa'],2)}}</td>
                <td>{{round($item['validated'],2)}}</td>
                <td colspan="4"></td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="8"></td></tr>

    {{-- CAKUPAN PENILAIAN KEGIATAN PER INDIKATOR --}}
    <tr>
        <th colspan="8">CAKUPAN PENILAIAN KEGIATAN (Per Indikator)</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Kategori</th>
        <th>Nama - Sub Kategori</th>
        <th>Target</th>
        <th>Nilai Self Assessment</th>
        <th>Nilai Tervalidasi</th>
        <td colspan="2"></td>
    </tr>
    @if(!empty($performanceAll))
        @foreach($performanceAll as $item)
            <tr>
                <td>{{ $item['number'] }}</td>
                <td>{{ $item['category'] }}</td>
                <td>{{ strip_tags(html_entity_decode($item['indicator_name'] ?? '')) }}</td>
                <td>{{ strip_tags(html_entity_decode($item['target'] ?? '')) }}</td>
                <td>{{$item['result_sa_all']}}%</td>
                <td>{{$item['result_validated_all']}}%</td>
                <td colspan="2"></td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif
    <tr><td colspan="8"></td></tr>

    {{-- MANAGEMENT PER INDIKATOR --}}
    <tr>
        <th colspan="8">MANAGEMENT (Per Indikator)</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Kategori</th>
        <th>Nama - Sub Kategori</th>
        <th>Nilai Self Assessment</th>
        <th>Nilai Tervalidasi</th>
        <td colspan="3"></td>
    </tr>
    @if(!empty($managementAll))
        @foreach($managementAll as $item)
            <tr>
                <td>{{ $item['number'] }}</td>
                <td>{{ $item['category'] }}</td>
                <td>{{ strip_tags(html_entity_decode($item['indicator_name'] ?? '')) }}</td>
                <td>{{$item['result_sa_all']}}</td>
                <td>{{$item['result_validated_all']}}</td>
                <td colspan="3"></td>
            </tr>
        @endforeach
    @else
        <tr><td colspan="8">Data tidak tersedia</td></tr>
    @endif

    </tbody>
</table>
</body>
</html>
