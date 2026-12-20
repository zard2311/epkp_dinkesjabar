<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Konsolidasi EPKP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1, h2, h3 { color: #333; }
        .section { margin-bottom: 30px; page-break-inside: avoid; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0066cc; padding-bottom: 10px; }
        .meta-info { display: flex; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        .meta-item { background: #f5f5f5; padding: 8px 12px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #0066cc; color: white; }
        tr:nth-child(even) { background-color: #fafafa; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; page-break-after: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DASHBOARD TERKONSOLIDE</h1>
        <div class="meta-info">
            <div class="meta-item">Tahun: {{ $year }}</div>
            <div class="meta-item">Tipe: {{ $type === 5 || $type === 6 ? 'Tahunan' : 'Triwulan' }}</div>
            <div class="meta-item">Admin: {{ $admin }}</div>
            <div class="meta-item">Wilayah: {{ $region }}</div>
        </div>
    </div>

    {{-- Ringkasan Nilai Akhir Kab/Kota --}}
    <div class="section">
        <h2>Ringkasan Nilai Akhir Kab/Kota</h2>
        {{-- Tabel nilai akhir kab/kota --}}
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kab/Kota</th>
                    <th>Nilai Akhir</th>
                    <th>Kelompok</th>
                    <th>Kinerja</th>
                    <th>Manajemen</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($nilaiAkhirKabKota as $index => $row)
                <tr>
                    <td>{{ (int)$index + 1 }}</td>
                    <td>{{ $row['nama_region'] ?? 'N/A' }}</td>
                    <td>{{ number_format($row['nilai_akhir'] ?? 0, 2) }}</td>
                    <td>{{ $row['kelompok'] ?? 'N/A' }}</td>
                    <td>{{ number_format($row['nilai_kinerja'] ?? 0, 2) }}</td>
                    <td>{{ number_format($row['nilai_manajemen'] ?? 0, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Detail Status Pengisian & Capaian Nilai Puskesmas --}}
    <div class="section">
        <h2>Detail Status Pengisian &amp; Capaian Nilai Puskesmas</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Puskesmas</th>
                    <th>Status Pengisian</th>
                    <th>Nilai Kinerja</th>
                    <th>Nilai Manajemen</th>
                    <th>Kelompok</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($nilaiAkhirPuskesmas as $index => $row)
                <tr>
                    <td>{{ (int)$index + 1 }}</td>
                    <td>{{ $row['nama_puskesmas'] ?? 'N/A' }}</td>
                    <td>{{ $row['status_pengisian'] ?? 'N/A' }}</td>
                    <td>{{ number_format($row['nilai_kinerja'] ?? 0, 2) }}</td>
                    <td>{{ number_format($row['nilai_manajemen'] ?? 0, 2) }}</td>
                    <td>{{ $row['kelompok'] ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Kinerja per Kluster --}}
    <div class="section">
        <h2>Kinerja per Kluster</h2>

        @if(!empty($top10Cluster1))
        <h3>Kluster 1 - Manajemen</h3>
        <table>
            <thead><tr><th>No</th><th>Puskesmas</th><th>Nilai</th><th>Kelompok</th></tr></thead>
            <tbody>
                @foreach ($top10Cluster1 as $index => $row)
                <tr><td>{{ (int)$index + 1 }}</td><td>{{ $row->nama_puskesmas ?? 'N/A' }}</td><td>{{ number_format($row->nilai ?? 0, 2) }}</td><td>{{ $row->kelompok ?? 'N/A' }}</td></tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if(!empty($top10Cluster2))
        <h3>Kluster 2 - Pelayanan</h3>
        <table>
            <thead><tr><th>No</th><th>Puskesmas</th><th>Nilai</th><th>Kelompok</th></tr></thead>
            <tbody>
                @foreach ($top10Cluster2 as $index => $row)
                <tr><td>{{ (int)$index + 1 }}</td><td>{{ $row->nama_puskesmas ?? 'N/A' }}</td><td>{{ number_format($row->nilai ?? 0, 2) }}</td><td>{{ $row->kelompok ?? 'N/A' }}</td></tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if(!empty($top10Cluster3))
        <h3>Kluster 3</h3>
        <table>
            <thead><tr><th>No</th><th>Puskesmas</th><th>Nilai</th><th>Kelompok</th></tr></thead>
            <tbody>
                @foreach ($top10Cluster3 as $index => $row)
                <tr><td>{{ (int)$index + 1 }}</td><td>{{ $row->nama_puskesmas ?? 'N/A' }}</td><td>{{ number_format($row->nilai ?? 0, 2) }}</td><td>{{ $row->kelompok ?? 'N/A' }}</td></tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if(!empty($top10Cluster4))
        <h3>Kluster 4</h3>
        <table>
            <thead><tr><th>No</th><th>Puskesmas</th><th>Nilai</th><th>Kelompok</th></tr></thead>
            <tbody>
                @foreach ($top10Cluster4 as $index => $row)
                <tr><td>{{ (int)$index + 1 }}</td><td>{{ $row->nama_puskesmas ?? 'N/A' }}</td><td>{{ number_format($row->nilai ?? 0, 2) }}</td><td>{{ $row->kelompok ?? 'N/A' }}</td></tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if(!empty($top10Cluster5))
        <h3>Kluster 5</h3>
        <table>
            <thead><tr><th>No</th><th>Puskesmas</th><th>Nilai</th><th>Kelompok</th></tr></thead>
            <tbody>
                @foreach ($top10Cluster5 as $index => $row)
                <tr><td>{{ (int)$index + 1 }}</td><td>{{ $row->nama_puskesmas ?? 'N/A' }}</td><td>{{ number_format($row->nilai ?? 0, 2) }}</td><td>{{ $row->kelompok ?? 'N/A' }}</td></tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    {{-- Top 10 Ranking --}}
    <div class="section">
        <h2>Top 10 Peringkat Keseluruhan</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Puskesmas</th>
                    <th>Nilai Kinerja</th>
                    <th>Nilai Manajemen</th>
                    <th>Nilai Akhir</th>
                    <th>Kelompok</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($top10Overall as $index => $row)
                <tr>
                    <td>{{ (int)$index + 1 }}</td>
                    <td>{{ $row->nama_puskesmas ?? 'N/A' }}</td>
                    <td>{{ number_format($row->nilai_kinerja ?? 0, 2) }}</td>
                    <td>{{ number_format($row->nilai_manajemen ?? 0, 2) }}</td>
                    <td>{{ number_format($row->nilai_akhir ?? 0, 2) }}</td>
                    <td>{{ $row->kelompok ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Indikator Summary --}}
    <div class="section">
        <h2>Rangkuman Indikator</h2>
        <div class="meta-info">
            <div class="meta-item">Total Indikator: {{ count($revisedIndicators) }}</div>
            <div class="meta-item">Indikator Dikoreksi: {{ count($managementIndikatorSummary) }}</div>
        </div>
        <ul>
            @foreach ($revisedIndicators as $indikator)
            <li>{{ is_object($indikator) ? ($indikator->name ?? $indikator->indicator_name ?? 'Indikator') : $indikator }}</li>
            @endforeach
        </ul>
    </div>

    {{-- Puskesmas Trends --}}
    <div class="section">
        <h2>Trend Puskesmas</h2>
        <p>Data tren performa dan manajemen tersedia dalam laporan ini.</p>
    </div>

    <div class="footer">
        <p>Laporan di-generate pada: {{ date('d F Y H:i:s') }}</p>
        <p>Aplikasi Dinkes EPKP - Sistem Pelaporan Kinerja</p>
    </div>
</body>
</html>