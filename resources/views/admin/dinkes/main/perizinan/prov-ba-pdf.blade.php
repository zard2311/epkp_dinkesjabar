<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 1.5cm 1.5cm 1.5cm 1.5cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-uppercase {
            text-transform: uppercase;
        }
        .font-bold {
            font-weight: bold;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .kop-text h2 {
            font-size: 14pt;
            margin: 0;
            padding: 0;
            letter-spacing: 0.5px;
        }
        .kop-text h1 {
            font-size: 18pt;
            margin: 3px 0 0 0;
            padding: 0;
        }
        .kop-text p {
            font-size: 8.5pt;
            margin: 3px 0 0 0;
            padding: 0;
            font-family: Arial, sans-serif;
            color: #333;
        }
        .title-section {
            margin-bottom: 15px;
        }
        .title-section h3 {
            font-size: 13pt;
            text-decoration: underline;
            margin: 0;
            padding: 0;
        }
        .title-section p {
            font-size: 10.5pt;
            margin: 3px 0 0 0;
            padding: 0;
        }
        .intro-p {
            text-align: justify;
            margin-bottom: 12px;
            font-size: 10.5pt;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
            font-size: 10.5pt;
        }
        .info-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .section-title {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 6px;
            text-transform: uppercase;
            page-break-after: avoid;
            break-after: avoid;
        }
        .ba-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 9.5pt;
            table-layout: fixed;
            word-wrap: break-word;
        }
        .ba-table thead {
            display: table-header-group;
        }
        .ba-table tfoot {
            display: table-footer-group;
        }
        .ba-table tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .ba-table th, .ba-table td {
            border: 1px solid #000;
            padding: 5px 7px;
            vertical-align: middle;
            word-break: break-word;
        }
        .ba-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .section-row, tr.section-row, td.section-header-td {
            page-break-inside: avoid;
            break-inside: avoid;
            page-break-after: avoid;
            break-after: avoid;
        }
        .kesimpulan-box {
            border: 1px solid #000;
            padding: 8px 12px;
            background-color: #fafafa;
            margin-bottom: 15px;
            font-size: 10.5pt;
        }
        .kesimpulan-box h3 {
            margin: 3px 0 0 0;
            font-size: 13pt;
            color: #000;
        }
        .signatures-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }
        .signatures-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            padding: 5px;
        }
        .sig-role {
            font-size: 9.5pt;
            font-weight: bold;
            margin-bottom: 8px;
            height: 30px;
        }
        .qr-container {
            height: 125px;
            margin-bottom: 8px;
        }
        .qr-code-img {
            width: 120px;
            height: 120px;
        }
        .no-sig {
            font-size: 9pt;
            color: #777;
            font-style: italic;
            line-height: 120px;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 9.5pt;
            margin: 0;
        }
        .sig-instansi {
            font-size: 8.5pt;
            color: #333;
            margin: 2px 0 0 0;
        }
        .answer-box {
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
            text-align: center;
            display: inline-block;
            font-size: 8pt;
        }
        .answer-ya { background-color: #e6fffa; color: #38a169; border: 1px solid #b2f5ea; }
        .answer-tidak { background-color: #fff5f5; color: #e53e3e; border: 1px solid #fed7d7; }
        .answer-warning { background-color: #fffaf0; color: #dd6b20; border: 1px solid #fbd38d; }
        .answer-na { background-color: #f7fafc; color: #718096; border: 1px solid #edf2f7; }
        
        .validation-col {
            background-color: #f0f7ff;
            text-align: center;
        }

        /* Custom styles for validation columns are pre-processed in PHP */
        .lampiran-title {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 8px;
            text-transform: uppercase;
            border-bottom: 1.5px solid #000;
            padding-bottom: 4px;
            page-break-after: avoid;
            break-after: avoid;
        }
        /* Prevent font-awesome squares in PDF */
        .fas, .far, .fa {
            display: none !important;
        }
    </style>
</head>
<body>

    @php
        $baDate = !empty($identity->prov_validation_data['ba_published_at'])
            ? \Carbon\Carbon::parse($identity->prov_validation_data['ba_published_at'])
            : \Carbon\Carbon::now();
        $published = !empty($identity->prov_validation_data['ba_published_at']);
        $baMethod = $baMethod ?? ($identity->prov_validation_data['ba_method'] ?? 'digital');
        $baData = $identity->prov_validation_data['ba_signatures'] ?? [];
        $rtls = $identity->prov_validation_data['rtls'] ?? [];
        
        $assessors = $identity->prov_validation_data['assessors'] ?? [];
        $prov1_name = $assessors['dinkes_prov'][0]['name'] ?? '';
        $prov1_jabatan = $assessors['dinkes_prov'][0]['jabatan'] ?? '';
        $ptsp1_name = $assessors['dpmptsp'][0]['name'] ?? '';
        $ptsp1_jabatan = $assessors['dpmptsp'][0]['jabatan'] ?? '';
        $kab1_name = $assessors['dinkes_kab'][0]['name'] ?? '';
        $kab1_jabatan = $assessors['dinkes_kab'][0]['jabatan'] ?? '';

        $manualProvName = $baData['provinsi']['name'] ?? $prov1_name ?: '(Nama Gelar)';
        $manualProvInstansi = $baData['provinsi']['instansi'] ?? $prov1_jabatan ?: 'Dinas Kesehatan Provinsi Jawa Barat';
        $manualPtspName = $baData['ptsp']['name'] ?? $ptsp1_name ?: '(Nama Gelar)';
        $manualPtspInstansi = $baData['ptsp']['instansi'] ?? $ptsp1_jabatan ?: 'DPMPTSP';
        $manualKabName = $baData['kabkota']['name'] ?? $kab1_name ?: '(Nama Gelar)';
        $manualKabInstansi = $baData['kabkota']['instansi'] ?? $kab1_jabatan ?: 'Dinas Kesehatan Kabupaten/Kota';
        
        $tanggal_pembinaan = $assessors['tanggal_pembinaan'] ?? null;
        $pembinaanDate = $tanggal_pembinaan ? \Carbon\Carbon::parse($tanggal_pembinaan) : $baDate;
    @endphp

    @if($baMethod === 'manual')
        <!-- ========================================== -->
        <!-- MANUAL BA LAYOUT                           -->
        <!-- ========================================== -->

        @if(!($signatureOnly ?? false))
        <!-- 1. Annex / Lampiran Instruments 1-7 at the very top -->
        <div class="text-center font-bold" style="font-size: 14pt; margin-top: 25px; margin-bottom: 25px; text-transform: uppercase;">
            BERITA ACARA<br>
            RINCIAN HASIL PENILAIAN &amp; VALIDASI LAPANGAN
        </div>

        <!-- Instrumen 1 -->
        <div class="lampiran-title">Instrumen 1: Identitas Puskesmas</div>
        <table class="ba-table">
            <tbody>
                @php $puskesmasData = $identity; @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-identitas')
            </tbody>
        </table>

        <!-- Instrumen 2 -->
        <div class="lampiran-title">Instrumen 2: Persyaratan Umum &amp; Administrasi</div>
        <table class="ba-table">
            <tbody>
                @php $puskesmasData = $puskesmasDataUmum; @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-umum')
            </tbody>
        </table>

        <!-- Instrumen 3 -->
        <div style="page-break-before: always;"></div>
        <div class="lampiran-title">Instrumen 3: Pemenuhan Standar Bangunan</div>
        <table class="ba-table recap-mode">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 55%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 20%;">Jawaban Puskesmas</th>
                    <th style="width: 20%;">Validasi Provinsi</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $puskesmasData = $puskesmasDataBangunan;
                    $currentVal = isset($valRecords[3]) ? $valRecords[3]->validation_answers : [];
                    $isRecapMode = true;
                @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-bangunan')
            </tbody>
        </table>

        <!-- Instrumen 4 -->
        <div style="page-break-before: always;"></div>
        <div class="lampiran-title">Instrumen 4: Pemenuhan Standar Prasarana</div>
        <table class="ba-table recap-mode">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 55%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 20%;">Jawaban Puskesmas</th>
                    <th style="width: 20%;">Validasi Provinsi</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $puskesmasData = $puskesmasDataPrasarana;
                    $currentVal = isset($valRecords[4]) ? $valRecords[4]->validation_answers : [];
                    $isRecapMode = true;
                @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-prasarana')
            </tbody>
        </table>

        <!-- Instrumen 5 -->
        <div style="page-break-before: always;"></div>
        <div class="lampiran-title">Instrumen 5: Pemenuhan Standar Peralatan</div>
        <table class="ba-table recap-mode">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 55%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 20%;">Jawaban Puskesmas</th>
                    <th style="width: 20%;">Validasi Provinsi</th>
                </tr>
            </thead>
            @php 
                $puskesmasData = $puskesmasDataPeralatan;
                $currentVal = isset($valRecords[5]) ? $valRecords[5]->validation_answers : [];
                $isRecapMode = true;
                $isPdfBa = true;
            @endphp
            @include('admin.dinkes.main.perizinan.partials.ba-instrumen-peralatan')
            @php unset($isPdfBa); @endphp
        </table>

        <!-- Instrumen 6 -->
        <div class="lampiran-title">Instrumen 6: Ketersediaan Obat</div>
        <table class="ba-table recap-mode">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 55%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 20%;">Jawaban Puskesmas</th>
                    <th style="width: 20%;">Validasi Provinsi</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $puskesmasData = $puskesmasDataObat;
                    $currentVal = isset($valRecords[6]) ? $valRecords[6]->validation_answers : [];
                    $isRecapMode = true;
                @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-obat')
            </tbody>
        </table>

        <!-- Instrumen 7 -->
        <div class="lampiran-title">Instrumen 7: Pemenuhan SDM</div>
        <table class="ba-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 65%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 30%;">Data Puskesmas</th>
                </tr>
            </thead>
            <tbody>
                @php $puskesmasData = $puskesmasDataSdm; @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-sdm')
            </tbody>
        </table>
        @endif

        @if(!($signatureOnly ?? false) && !($lampiranOnly ?? false))
        <!-- 2. Final Summary (Section A, B, C) and physical signatures at the bottom -->
        <div style="page-break-before: always;"></div>
        @endif

        @if(!($lampiranOnly ?? false))
        <div class="section-title">A. Hasil Penilaian &amp; Validasi Instrumen</div>
        <table class="ba-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 50%;">Instrumen Evaluasi</th>
                    <th style="width: 15%;">Skor Self Assessment</th>
                    <th style="width: 15%;">Skor Validasi Lapangan</th>
                    <th style="width: 15%;">Bobot Poin</th>
                </tr>
            </thead>
            <tbody>
                @foreach($scores as $no => $sc)
                    <tr>
                        <td class="text-center">{{ $no - 2 }}</td>
                        <td>{{ $sc['name'] }}</td>
                        <td class="text-center">{{ $sc['puskesmas_percentage'] !== null ? number_format($sc['puskesmas_percentage'], 1).'%' : '—' }}</td>
                        <td class="text-center">{{ $sc['provinsi_percentage'] !== null ? number_format($sc['provinsi_percentage'], 1).'%' : '—' }}</td>
                        <td class="text-center font-bold">{{ $sc['provinsi_points'] }} / 10</td>
                    </tr>
                @endforeach
                <tr style="background-color: #f9f9f9; font-weight: bold;">
                    <td colspan="4" class="text-right font-bold">TOTAL SKOR AKHIR:</td>
                    <td class="text-center font-bold">{{ $provinsiTotal }} / 50</td>
                </tr>
            </tbody>
        </table>

        <div class="section-title">B. Kesimpulan Rekomendasi Izin</div>
        <div class="kesimpulan-box">
            <p style="margin: 0; font-size: 10.5pt;">
                Berdasarkan akumulasi hasil validasi lapangan dengan total skor akhir sebesar <strong>{{ $provinsiTotal }}</strong>, maka Puskesmas dinyatakan:
            </p>
            <h3 class="text-uppercase font-bold" style="margin-top: 5px; color: #1a73e8;">
                {{ $statusKesimpulan }}
            </h3>
            <p style="margin: 5px 0 0 0; font-size: 8.5pt; color: #666; font-style: italic;">
                *Ambang batas kelulusan: Izin Permanen (45-50), Izin Sementara (25-44), Tidak Diberikan Izin (&lt;25)
            </p>
        </div>

        <div class="section-title">C. Rencana Tindak Lanjut (RTL)</div>
        @if(count($rtls) > 0)
            <table class="ba-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">No</th>
                        <th style="width: 67%;">Uraian Rencana Tindak Lanjut (RTL)</th>
                        <th style="width: 25%;">Target Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rtls as $index => $rtl)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $rtl['action'] }}</td>
                            <td>{{ (strtotime($rtl['date']) !== false) ? \Carbon\Carbon::parse($rtl['date'])->translatedFormat('d F Y') : $rtl['date'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="font-size: 10pt; color: #666; font-style: italic; margin-bottom: 20px;">
                Tidak ada rencana tindak lanjut yang dicatat.
            </p>
        @endif

        <!-- D. SIGNATURES (Manual Signature Blocks) -->
        @php
            // Collect all assessors per group (up to 4 each)
            $provAssessorsPdf = $assessors['dinkes_prov'] ?? [];
            $ptspAssessorsPdf = $assessors['dpmptsp'] ?? [];
            $kabAssessorsPdf  = $assessors['dinkes_kab'] ?? [];

            // Filter out empty entries
            $provAssessorsPdf = array_filter($provAssessorsPdf, fn($a) => !empty($a['name']));
            $ptspAssessorsPdf = array_filter($ptspAssessorsPdf, fn($a) => !empty($a['name']));
            $kabAssessorsPdf  = array_filter($kabAssessorsPdf,  fn($a) => !empty($a['name']));

            // Fallback to ba_signatures for backward compatibility (first slot only)
            if (empty($provAssessorsPdf)) {
                $provAssessorsPdf = [['name' => $manualProvName, 'jabatan' => $manualProvInstansi]];
            }
            if (empty($ptspAssessorsPdf)) {
                $ptspAssessorsPdf = [['name' => $manualPtspName, 'jabatan' => $manualPtspInstansi]];
            }
            if (empty($kabAssessorsPdf)) {
                $kabAssessorsPdf = [['name' => $manualKabName, 'jabatan' => $manualKabInstansi]];
            }
        @endphp
        <table class="signatures-table" style="width:100%; border-collapse: collapse;">
            <tr style="vertical-align: top; text-align: center;">
                <!-- Dinkes Provinsi -->
                <td style="width: 33%; padding: 0 8px; vertical-align: top;">
                    <div class="sig-role" style="font-weight: bold; margin-bottom: 8px; border-bottom: 1px solid #000; padding-bottom: 4px;">Dinas Kesehatan Provinsi</div>
                    @foreach(array_values($provAssessorsPdf) as $i => $assessor)
                        <div style="{{ $i > 0 ? 'margin-top: 20px;' : '' }}">
                            <div style="height: 75px; margin-bottom: 8px; text-align: center;">
                                <!-- Empty spacer for manual signature & stamp -->
                            </div>
                            <p class="sig-name" style="text-decoration: underline; font-weight: bold; margin: 0;">{{ $assessor['name'] }}</p>
                            <p class="sig-instansi" style="font-size: 8.5pt; margin: 2px 0 0 0;">{{ $assessor['jabatan'] ?? 'Dinas Kesehatan Provinsi' }}</p>
                        </div>
                    @endforeach
                </td>

                <!-- PTSP -->
                <td style="width: 33%; padding: 0 8px; vertical-align: top;">
                    <div class="sig-role" style="font-weight: bold; margin-bottom: 8px; border-bottom: 1px solid #000; padding-bottom: 4px;">DPMPTSP / PTSP</div>
                    @foreach(array_values($ptspAssessorsPdf) as $i => $assessor)
                        <div style="{{ $i > 0 ? 'margin-top: 20px;' : '' }}">
                            <div style="height: 75px; margin-bottom: 8px; text-align: center;">
                                <!-- Empty spacer for manual signature & stamp -->
                            </div>
                            <p class="sig-name" style="text-decoration: underline; font-weight: bold; margin: 0;">{{ $assessor['name'] }}</p>
                            <p class="sig-instansi" style="font-size: 8.5pt; margin: 2px 0 0 0;">{{ $assessor['jabatan'] ?? 'DPMPTSP' }}</p>
                        </div>
                    @endforeach
                </td>

                <!-- Kab/Kota -->
                <td style="width: 33%; padding: 0 8px; vertical-align: top;">
                    <div class="sig-role" style="font-weight: bold; margin-bottom: 8px; border-bottom: 1px solid #000; padding-bottom: 4px;">Dinas Kesehatan Kab/Kota</div>
                    @foreach(array_values($kabAssessorsPdf) as $i => $assessor)
                        <div style="{{ $i > 0 ? 'margin-top: 20px;' : '' }}">
                            <div style="height: 75px; margin-bottom: 8px; text-align: center;">
                                <!-- Empty spacer for manual signature & stamp -->
                            </div>
                            <p class="sig-name" style="text-decoration: underline; font-weight: bold; margin: 0;">{{ $assessor['name'] }}</p>
                            <p class="sig-instansi" style="font-size: 8.5pt; margin: 2px 0 0 0;">{{ $assessor['jabatan'] ?? 'Dinas Kesehatan Kab/Kota' }}</p>
                        </div>
                    @endforeach
                </td>
            </tr>
        </table>
        @endif

    @else
        <!-- ========================================== -->
        <!-- DIGITAL BA LAYOUT (Original Structure)     -->
        <!-- PAGE BREAK FOR PDF LAMPIRAN -->
        
        <div class="text-center font-bold" style="font-size: 14pt; margin-bottom: 20px; text-transform: uppercase;">
            BERITA ACARA<br>
            <span style="font-size: 12pt;">RINCIAN HASIL PENILAIAN & VALIDASI LAPANGAN</span>
        </div>

        <!-- Instrumen 1 -->
        <div class="lampiran-title">Instrumen 1: Identitas Puskesmas</div>
        <table class="ba-table">
            <tbody>
                @php $puskesmasData = $identity; @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-identitas')
            </tbody>
        </table>

        <!-- Instrumen 2 -->
        <div class="lampiran-title">Instrumen 2: Persyaratan Umum &amp; Administrasi</div>
        <table class="ba-table">
            <tbody>
                @php $puskesmasData = $puskesmasDataUmum; @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-umum')
            </tbody>
        </table>

        <!-- Instrumen 3 -->
        <div style="page-break-before: always;"></div>
        <div class="lampiran-title">Instrumen 3: Pemenuhan Standar Bangunan</div>
        <table class="ba-table recap-mode">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 55%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 20%;">Jawaban Puskesmas</th>
                    <th style="width: 20%;">Validasi Provinsi</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $puskesmasData = $puskesmasDataBangunan;
                    $currentVal = isset($valRecords[3]) ? $valRecords[3]->validation_answers : [];
                    $isRecapMode = true;
                @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-bangunan')
            </tbody>
        </table>

        <!-- Instrumen 4 -->
        <div style="page-break-before: always;"></div>
        <div class="lampiran-title">Instrumen 4: Pemenuhan Standar Prasarana</div>
        <table class="ba-table recap-mode">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 55%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 20%;">Jawaban Puskesmas</th>
                    <th style="width: 20%;">Validasi Provinsi</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $puskesmasData = $puskesmasDataPrasarana;
                    $currentVal = isset($valRecords[4]) ? $valRecords[4]->validation_answers : [];
                    $isRecapMode = true;
                @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-prasarana')
            </tbody>
        </table>

        <!-- Instrumen 5 -->
        <div style="page-break-before: always;"></div>
        <div class="lampiran-title">Instrumen 5: Pemenuhan Standar Peralatan</div>
        <table class="ba-table recap-mode">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 55%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 20%;">Jawaban Puskesmas</th>
                    <th style="width: 20%;">Validasi Provinsi</th>
                </tr>
            </thead>
            @php 
                $puskesmasData = $puskesmasDataPeralatan;
                $currentVal = isset($valRecords[5]) ? $valRecords[5]->validation_answers : [];
                $isRecapMode = true;
                $isPdfBa = true;
            @endphp
            @include('admin.dinkes.main.perizinan.partials.ba-instrumen-peralatan')
            @php unset($isPdfBa); @endphp
        </table>

        <!-- Instrumen 6 -->
        <div class="lampiran-title">Instrumen 6: Ketersediaan Obat</div>
        <table class="ba-table recap-mode">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 55%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 20%;">Jawaban Puskesmas</th>
                    <th style="width: 20%;">Validasi Provinsi</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $puskesmasData = $puskesmasDataObat;
                    $currentVal = isset($valRecords[6]) ? $valRecords[6]->validation_answers : [];
                    $isRecapMode = true;
                @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-obat')
            </tbody>
        </table>

        <!-- Instrumen 7 -->
        <div class="lampiran-title">Instrumen 7: Pemenuhan SDM</div>
        <table class="ba-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 65%;">Pernyataan / Parameter Penilaian</th>
                    <th style="width: 30%;">Data Puskesmas</th>
                </tr>
            </thead>
            <tbody>
                @php $puskesmasData = $puskesmasDataSdm; @endphp
                @include('admin.dinkes.main.perizinan.partials.validation-instrumen-sdm')
            </tbody>
        </table>

        <div style="page-break-before: always;"></div>




        <!-- HASIL INSTRUMEN -->
        <div class="section-title">A. Hasil Penilaian &amp; Validasi Instrumen</div>
        <table class="ba-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 50%;">Instrumen Evaluasi</th>
                    <th style="width: 15%;">Skor Self Assessment</th>
                    <th style="width: 15%;">Skor Validasi Lapangan</th>
                    <th style="width: 15%;">Bobot Poin</th>
                </tr>
            </thead>
            <tbody>
                @foreach($scores as $no => $sc)
                    <tr>
                        <td class="text-center">{{ $no - 2 }}</td>
                        <td>{{ $sc['name'] }}</td>
                        <td class="text-center">{{ $sc['puskesmas_percentage'] !== null ? number_format($sc['puskesmas_percentage'], 1).'%' : '—' }}</td>
                        <td class="text-center">{{ $sc['provinsi_percentage'] !== null ? number_format($sc['provinsi_percentage'], 1).'%' : '—' }}</td>
                        <td class="text-center font-bold">{{ $sc['provinsi_points'] }} / 10</td>
                    </tr>
                @endforeach
                <tr style="background-color: #f9f9f9; font-weight: bold;">
                    <td colspan="4" class="text-right font-bold">TOTAL SKOR AKHIR:</td>
                    <td class="text-center font-bold">{{ $provinsiTotal }} / 50</td>
                </tr>
            </tbody>
        </table>

        <!-- KESIMPULAN -->
        <div class="section-title">B. Kesimpulan Rekomendasi Izin</div>
        <div class="kesimpulan-box">
            <p style="margin: 0; font-size: 10.5pt;">
                Berdasarkan akumulasi hasil validasi lapangan dengan total skor akhir sebesar <strong>{{ $provinsiTotal }}</strong>, maka Puskesmas dinyatakan:
            </p>
            <h3 class="text-uppercase font-bold" style="margin-top: 5px; color: #1a73e8;">
                {{ $statusKesimpulan }}
            </h3>
            <p style="margin: 5px 0 0 0; font-size: 8.5pt; color: #666; font-style: italic;">
                *Ambang batas kelulusan: Izin Permanen (45-50), Izin Sementara (25-44), Tidak Diberikan Izin (&lt;25)
            </p>
        </div>

        <!-- RTL -->
        <div class="section-title">C. Rencana Tindak Lanjut (RTL)</div>
        @if(count($rtls) > 0)
            <table class="ba-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">No</th>
                        <th style="width: 67%;">Uraian Rencana Tindak Lanjut (RTL)</th>
                        <th style="width: 25%;">Target Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rtls as $index => $rtl)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $rtl['action'] }}</td>
                            <td>{{ (strtotime($rtl['date']) !== false) ? \Carbon\Carbon::parse($rtl['date'])->translatedFormat('d F Y') : $rtl['date'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="font-size: 10pt; color: #666; font-style: italic; margin-bottom: 20px;">
                Tidak ada rencana tindak lanjut yang dicatat.
            </p>
        @endif

        <!-- SIGNATURES -->
        <table class="signatures-table">
            <tr>
                <!-- Dinkes Provinsi -->
                <td>
                    <div class="sig-role">Dinas Kesehatan Provinsi</div>
                    @if(!empty($signatures['provinsi']['approved_at']))
                        <!-- Signer 1 -->
                        <div style="margin-bottom: 12px;">
                            <div style="height: 95px; margin-bottom: 4px; text-align: center;">
                                @if($qrCodes['provinsi'])
                                    <img src="{{ $qrCodes['provinsi'] }}" alt="QR Code" style="width: 85px; height: 85px;">
                                @else
                                    <div class="no-sig" style="line-height: 85px; font-size: 8pt;">Belum Approve</div>
                                @endif
                            </div>
                            <p class="sig-name">{{ $signatures['provinsi']['name'] ?? $manualProvName }}</p>
                            <p class="sig-instansi">{{ $signatures['provinsi']['instansi'] ?? $manualProvInstansi }}</p>
                        </div>

                        <!-- Signer 2 -->
                        @if(!empty($signatures['provinsi']['name_2']))
                            <div style="margin-top: 12px;">
                                <div style="height: 95px; margin-bottom: 4px; text-align: center;">
                                    @if($qrCodes['provinsi_2'] ?? $qrCodes['provinsi'])
                                        <img src="{{ $qrCodes['provinsi_2'] ?? $qrCodes['provinsi'] }}" alt="QR Code" style="width: 85px; height: 85px;">
                                    @else
                                        <div class="no-sig" style="line-height: 85px; font-size: 8pt;">Belum Approve</div>
                                    @endif
                                </div>
                                <p class="sig-name">{{ $signatures['provinsi']['name_2'] }}</p>
                                <p class="sig-instansi">{{ $signatures['provinsi']['instansi_2'] ?? 'Dinas Kesehatan Prov' }}</p>
                            </div>
                        @endif
                    @else
                        <div class="qr-container">
                            <div class="no-sig">Belum Approve</div>
                        </div>
                        <p class="sig-name">{{ $manualProvName }}</p>
                        <p class="sig-instansi">{{ $manualProvInstansi }}</p>
                    @endif
                </td>

                <!-- PTSP -->
                <td>
                    <div class="sig-role">DPMPTSP / PTSP</div>
                    @if(!empty($signatures['ptsp']['approved_at']))
                        <!-- Signer 1 -->
                        <div style="margin-bottom: 12px;">
                            <div style="height: 95px; margin-bottom: 4px; text-align: center;">
                                @if($qrCodes['ptsp'])
                                    <img src="{{ $qrCodes['ptsp'] }}" alt="QR Code" style="width: 85px; height: 85px;">
                                @else
                                    <div class="no-sig" style="line-height: 85px; font-size: 8pt;">Belum Approve</div>
                                @endif
                            </div>
                            <p class="sig-name">{{ $signatures['ptsp']['name'] ?? $manualPtspName }}</p>
                            <p class="sig-instansi">{{ $signatures['ptsp']['instansi'] ?? $manualPtspInstansi }}</p>
                        </div>

                        <!-- Signer 2 -->
                        @if(!empty($signatures['ptsp']['name_2']))
                            <div style="margin-top: 12px;">
                                <div style="height: 95px; margin-bottom: 4px; text-align: center;">
                                    @if($qrCodes['ptsp_2'] ?? $qrCodes['ptsp'])
                                        <img src="{{ $qrCodes['ptsp_2'] ?? $qrCodes['ptsp'] }}" alt="QR Code" style="width: 85px; height: 85px;">
                                    @else
                                        <div class="no-sig" style="line-height: 85px; font-size: 8pt;">Belum Approve</div>
                                    @endif
                                </div>
                                <p class="sig-name">{{ $signatures['ptsp']['name_2'] }}</p>
                                <p class="sig-instansi">{{ $signatures['ptsp']['instansi_2'] ?? 'DPMPTSP' }}</p>
                            </div>
                        @endif
                    @else
                        <div class="qr-container">
                            <div class="no-sig">Belum Approve</div>
                        </div>
                        <p class="sig-name">{{ $manualPtspName }}</p>
                        <p class="sig-instansi">{{ $manualPtspInstansi }}</p>
                    @endif
                </td>

                <!-- Kab/Kota -->
                <td>
                    <div class="sig-role">Dinas Kesehatan Kab/Kota</div>
                    @if(!empty($signatures['kabkota']['approved_at']))
                        <!-- Signer 1 -->
                        <div style="margin-bottom: 12px;">
                            <div style="height: 95px; margin-bottom: 4px; text-align: center;">
                                @if($qrCodes['kabkota'])
                                    <img src="{{ $qrCodes['kabkota'] }}" alt="QR Code" style="width: 85px; height: 85px;">
                                @else
                                    <div class="no-sig" style="line-height: 85px; font-size: 8pt;">Belum Approve</div>
                                @endif
                            </div>
                            <p class="sig-name">{{ $signatures['kabkota']['name'] ?? $manualKabName }}</p>
                            <p class="sig-instansi">{{ $signatures['kabkota']['instansi'] ?? $manualKabInstansi }}</p>
                        </div>

                        <!-- Signer 2 -->
                        @if(!empty($signatures['kabkota']['name_2']))
                            <div style="margin-top: 12px;">
                                <div style="height: 95px; margin-bottom: 4px; text-align: center;">
                                    @if($qrCodes['kabkota_2'] ?? $qrCodes['kabkota'])
                                        <img src="{{ $qrCodes['kabkota_2'] ?? $qrCodes['kabkota'] }}" alt="QR Code" style="width: 85px; height: 85px;">
                                    @else
                                        <div class="no-sig" style="line-height: 85px; font-size: 8pt;">Belum Approve</div>
                                    @endif
                                </div>
                                <p class="sig-name">{{ $signatures['kabkota']['name_2'] }}</p>
                                <p class="sig-instansi">{{ $signatures['kabkota']['instansi_2'] ?? 'Dinas Kesehatan Kab/Kota' }}</p>
                            </div>
                        @endif
                    @else
                        <div class="qr-container">
                            <div class="no-sig">Belum Approve</div>
                        </div>
                        <p class="sig-name">{{ $manualKabName }}</p>
                        <p class="sig-instansi">{{ $manualKabInstansi }}</p>
                    @endif
                </td>
            </tr>
        </table>

    @endif
</body>
</html>
