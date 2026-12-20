@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@push('css')
<style>
    .navbar-top {
        z-index: 1050 !important;
    }
    .ba-document {
        background: #fff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border-radius: 8px;
        padding: 40px;
        color: #333;
        font-family: 'Times New Roman', Times, serif;
        line-height: 1.6;
        font-size: 14px;
    }
    .ba-document h1, .ba-document h2, .ba-document h3, .ba-document h4 {
        font-family: 'Times New Roman', Times, serif;
        color: #000;
        font-weight: bold;
    }
    .ba-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        margin-bottom: 15px;
    }
    .ba-table th, .ba-table td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
        white-space: normal !important;
        word-break: break-word !important;
    }
    .ba-table th {
        background-color: #f2f2f2;
        font-weight: bold;
    }
    .text-center {
        text-align: center !important;
    }
    .text-right {
        text-align: right !important;
    }
    .kop-surat {
        border-bottom: 3px double #000;
        padding-bottom: 15px;
        margin-bottom: 25px;
    }
    .answer-box {
        padding: 5px 8px;
        border-radius: 4px;
        font-weight: bold;
        text-align: center;
        display: inline-block;
        font-size: 11px;
    }
    .answer-ya { background-color: #e6fffa; color: #38a169; border: 1px solid #b2f5ea; }
    .answer-tidak { background-color: #fff5f5; color: #e53e3e; border: 1px solid #fed7d7; }
    .answer-warning { background-color: #fffaf0; color: #dd6b20; border: 1px solid #fbd38d; }
    .answer-na { background-color: #f7fafc; color: #718096; border: 1px solid #edf2f7; }
    
    .validation-col {
        background-color: #f0f7ff;
    }

    /* Recap mode custom styles to hide inputs and show checked value as label */
    .recap-mode .validation-col .custom-control {
        padding-left: 0 !important;
        margin-right: 0 !important;
        display: inline-block !important;
    }
    .recap-mode .validation-col input[type="radio"] {
        display: none !important;
    }
    .recap-mode .validation-col .custom-control-label {
        display: none !important;
        cursor: default !important;
        padding-left: 0 !important;
    }
    .recap-mode .validation-col .custom-control-label::before,
    .recap-mode .validation-col .custom-control-label::after {
        display: none !important;
    }
    .recap-mode .validation-col input[type="radio"]:checked + .custom-control-label {
        display: inline-block !important;
        font-weight: bold;
    }
    .recap-mode .validation-col input[value="1"]:checked + .custom-control-label {
        color: #2f855a !important; /* Green for Sesuai */
    }
    .recap-mode .validation-col input[value="0"]:checked + .custom-control-label {
        color: #e53e3e !important; /* Red for Tidak Sesuai */
    }

    /* Accordion style */
    .accordion .card {
        border-radius: 6px !important;
        overflow: hidden;
    }
    .accordion .btn-link {
        font-family: inherit !important;
        font-size: 14px;
        text-decoration: none !important;
    }
    .accordion .btn-link i {
        transition: transform 0.2s;
    }
    .accordion .btn-link.collapsed i {
        transform: rotate(-90deg);
    }
</style>
@endpush

@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9 pb-5">
        <div class="row align-items-center mb-3">
            <div class="col-12">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">Perizinan Puskesmas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Preview Berita Acara</li>
                    </ol>
                </nav>
            </div>
        </div>

        @php
            $signatures = $identity->prov_validation_data['ba_signatures'] ?? [];
            $published = !empty($identity->prov_validation_data['ba_published_at']);
            
            $approvedCount = 0;
            if(!empty($signatures['provinsi']['approved_at'])) $approvedCount++;
            if(!empty($signatures['ptsp']['approved_at'])) $approvedCount++;
            if(!empty($signatures['kabkota']['approved_at'])) $approvedCount++;
            
            $allApproved = ($approvedCount === 3);
            
            $userRole = 'unknown';
            if (Auth::user()->hasRole('SuperAdmin')) {
                $userRole = 'provinsi';
            } elseif (Auth::user()->hasRole('PTSP')) {
                $userRole = 'ptsp';
            } elseif (Auth::user()->hasRole('Kabupaten')) {
                $userRole = 'kabkota';
            }
            
            $hasSigned = !empty($signatures[$userRole]['approved_at']);

            $baDate = !empty($identity->prov_validation_data['ba_published_at'])
                ? \Carbon\Carbon::parse($identity->prov_validation_data['ba_published_at'])
                : \Carbon\Carbon::now();

            $assessors = $identity->prov_validation_data['assessors'] ?? [];
            $prov1_name = $assessors['provinsi'][0]['name'] ?? '';
            $prov1_jabatan = $assessors['provinsi'][0]['jabatan'] ?? '';
            $prov2_name = $assessors['provinsi'][1]['name'] ?? '';
            $prov2_jabatan = $assessors['provinsi'][1]['jabatan'] ?? '';

            $ptsp1_name = $assessors['dpmptsp'][0]['name'] ?? '';
            $ptsp1_jabatan = $assessors['dpmptsp'][0]['jabatan'] ?? '';
            $ptsp2_name = $assessors['dpmptsp'][1]['name'] ?? '';
            $ptsp2_jabatan = $assessors['dpmptsp'][1]['jabatan'] ?? '';

            $kab1_name = $assessors['kabkota'][0]['name'] ?? '';
            $kab1_jabatan = $assessors['kabkota'][0]['jabatan'] ?? '';
            $kab2_name = $assessors['kabkota'][1]['name'] ?? '';
            $kab2_jabatan = $assessors['kabkota'][1]['jabatan'] ?? '';

            $baMethod = $identity->prov_validation_data['ba_method'] ?? 'digital';
            $baManualFile = $identity->prov_validation_data['ba_manual_file_path'] ?? '';
        @endphp

        <div class="row">
            <!-- Left Side: BA Paper Preview -->
            <div class="col-lg-8">
                <div class="ba-document">


                    <h4 class="mb-2">A. Hasil Penilaian & Validasi Instrumen</h4>
                    <table class="ba-table">
                        <thead>
                            <tr class="text-center">
                                <th style="width: 40px;">No</th>
                                <th>Instrumen Evaluasi</th>
                                <th style="width: 120px;">Skor Self Assessment</th>
                                <th style="width: 120px;">Skor Validasi Lapangan</th>
                                <th style="width: 100px;">Bobot Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($scores as $no => $sc)
                                <tr>
                                    <td class="text-center">{{ $no - 2 }}</td>
                                    <td>{{ $sc['name'] }}</td>
                                    <td class="text-center">{{ $sc['puskesmas_percentage'] !== null ? number_format($sc['puskesmas_percentage'], 1).'%' : '—' }}</td>
                                    <td class="text-center">{{ $sc['provinsi_percentage'] !== null ? number_format($sc['provinsi_percentage'], 1).'%' : '—' }}</td>
                                    <td class="text-center"><strong>{{ $sc['provinsi_points'] }} / 10</strong></td>
                                </tr>
                            @endforeach
                            <tr style="background-color: #f9f9f9; font-weight: bold;">
                                <td colspan="4" class="text-right">TOTAL SKOR AKHIR:</td>
                                <td class="text-center">{{ $provinsiTotal }} / 50</td>
                            </tr>
                        </tbody>
                    </table>

                    <h4 class="mb-2 mt-4">B. Kesimpulan Rekomendasi Izin</h4>
                    <div style="border: 1px solid #000; padding: 15px; background: #fafafa; margin-bottom: 25px;">
                        <p class="mb-1">
                            Berdasarkan akumulasi hasil validasi lapangan dengan total skor akhir sebesar <strong>{{ $provinsiTotal }}</strong>, maka Puskesmas dinyatakan:
                        </p>
                        <h3 class="text-uppercase mb-0 text-primary" style="font-size: 18px;">
                            <i class="fas fa-certificate mr-2"></i> {{ $statusKesimpulan }}
                        </h3>
                        <small class="text-muted mt-2 d-block">
                            *Ambang batas kelulusan: Izin Permanen (45-50), Izin Sementara (25-44), Tidak Diberikan Izin (&lt;25)
                        </small>
                    </div>

                    <h4 class="mb-2">C. Rencana Tindak Lanjut (RTL)</h4>
                    @php
                        $rtls = $identity->prov_validation_data['rtls'] ?? [];
                    @endphp
                    @if(count($rtls) > 0)
                        <table class="ba-table">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Uraian RTL</th>
                                    <th style="width: 150px;">Target Waktu</th>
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
                        <p class="text-muted"><i>Tidak ada rencana tindak lanjut yang dicatat.</i></p>
                    @endif

                    <!-- SIGNATURES SECTION -->
                    <div class="mt-5 pt-4">
                        <div class="row text-center notranslate">
                            <!-- Provinsi -->
                            <div class="col-4">
                                <p class="mb-1" style="font-size: 12px; font-weight: bold;">Dinas Kesehatan Provinsi</p>
                                    @if(!empty($signatures['provinsi']['approved_at']))
                                        <!-- Signer 1 -->
                                        <div class="d-flex flex-column align-items-center mb-3">
                                            <div style="height: 110px;" class="d-flex align-items-center justify-content-center">
                                                {!! QrCode::size(90)->generate($qrUrls['provinsi']) !!}
                                            </div>
                                            <small class="d-block text-success mb-1" style="font-size: 8px;">Approved by QR</small>
                                            <p class="mb-0" style="text-decoration: underline; font-weight: bold;">
                                                {{ $signatures['provinsi']['name'] ?? '(Nama Gelar)' }}
                                            </p>
                                            <p class="text-muted small mb-0">{{ $signatures['provinsi']['instansi'] ?? 'Dinas Kesehatan Prov' }}</p>
                                        </div>

                                        <!-- Signer 2 -->
                                        @if(!empty($signatures['provinsi']['name_2']))
                                            <div class="d-flex flex-column align-items-center mt-2">
                                                <div style="height: 110px;" class="d-flex align-items-center justify-content-center">
                                                    {!! QrCode::size(90)->generate($qrUrls['provinsi_2'] ?? $qrUrls['provinsi']) !!}
                                                </div>
                                                <small class="d-block text-success mb-1" style="font-size: 8px;">Approved by QR</small>
                                                <p class="mb-0" style="text-decoration: underline; font-weight: bold;">
                                                    {{ $signatures['provinsi']['name_2'] }}
                                                </p>
                                                <p class="text-muted small mb-0">{{ $signatures['provinsi']['instansi_2'] ?? 'Dinas Kesehatan Prov' }}</p>
                                            </div>
                                        @endif
                                    @else
                                        <div style="height: 140px;" class="d-flex align-items-center justify-content-center">
                                            <span class="text-muted small"><i>Belum Approve</i></span>
                                        </div>
                                        <p class="mb-0" style="text-decoration: underline; font-weight: bold;">(Nama Gelar)</p>
                                        <p class="text-muted small mb-0">Dinas Kesehatan Prov</p>
                                    @endif
                            </div>

                            <!-- PTSP -->
                            <div class="col-4">
                                <p class="mb-1" style="font-size: 12px; font-weight: bold;">DPMPTSP / PTSP</p>
                                    @if(!empty($signatures['ptsp']['approved_at']))
                                        <!-- Signer 1 -->
                                        <div class="d-flex flex-column align-items-center mb-3">
                                            <div style="height: 110px;" class="d-flex align-items-center justify-content-center">
                                                {!! QrCode::size(90)->generate($qrUrls['ptsp']) !!}
                                            </div>
                                            <small class="d-block text-success mb-1" style="font-size: 8px;">Approved by QR</small>
                                            <p class="mb-0" style="text-decoration: underline; font-weight: bold;">
                                                {{ $signatures['ptsp']['name'] ?? '(Nama Gelar)' }}
                                            </p>
                                            <p class="text-muted small mb-0">{{ $signatures['ptsp']['instansi'] ?? 'DPMPTSP' }}</p>
                                        </div>

                                        <!-- Signer 2 -->
                                        @if(!empty($signatures['ptsp']['name_2']))
                                            <div class="d-flex flex-column align-items-center mt-2">
                                                <div style="height: 110px;" class="d-flex align-items-center justify-content-center">
                                                    {!! QrCode::size(90)->generate($qrUrls['ptsp_2'] ?? $qrUrls['ptsp']) !!}
                                                </div>
                                                <small class="d-block text-success mb-1" style="font-size: 8px;">Approved by QR</small>
                                                <p class="mb-0" style="text-decoration: underline; font-weight: bold;">
                                                    {{ $signatures['ptsp']['name_2'] }}
                                                </p>
                                                <p class="text-muted small mb-0">{{ $signatures['ptsp']['instansi_2'] ?? 'DPMPTSP' }}</p>
                                            </div>
                                        @endif
                                    @else
                                        <div style="height: 140px;" class="d-flex align-items-center justify-content-center">
                                            <span class="text-muted small"><i>Belum Approve</i></span>
                                        </div>
                                        <p class="mb-0" style="text-decoration: underline; font-weight: bold;">(Nama Gelar)</p>
                                        <p class="text-muted small mb-0">DPMPTSP</p>
                                    @endif
                            </div>

                            <!-- Kab/Kota -->
                            <div class="col-4">
                                <p class="mb-1" style="font-size: 12px; font-weight: bold;">Dinas Kesehatan Kab/Kota</p>
                                    @if(!empty($signatures['kabkota']['approved_at']))
                                        <!-- Signer 1 -->
                                        <div class="d-flex flex-column align-items-center mb-3">
                                            <div style="height: 110px;" class="d-flex align-items-center justify-content-center">
                                                {!! QrCode::size(90)->generate($qrUrls['kabkota']) !!}
                                            </div>
                                            <small class="d-block text-success mb-1" style="font-size: 8px;">Approved by QR</small>
                                            <p class="mb-0" style="text-decoration: underline; font-weight: bold;">
                                                {{ $signatures['kabkota']['name'] ?? '(Nama Gelar)' }}
                                            </p>
                                            <p class="text-muted small mb-0">{{ $signatures['kabkota']['instansi'] ?? 'Dinas Kesehatan Kab/Kota' }}</p>
                                        </div>

                                        <!-- Signer 2 -->
                                        @if(!empty($signatures['kabkota']['name_2']))
                                            <div class="d-flex flex-column align-items-center mt-2">
                                                <div style="height: 110px;" class="d-flex align-items-center justify-content-center">
                                                    {!! QrCode::size(90)->generate($qrUrls['kabkota_2'] ?? $qrUrls['kabkota']) !!}
                                                </div>
                                                <small class="d-block text-success mb-1" style="font-size: 8px;">Approved by QR</small>
                                                <p class="mb-0" style="text-decoration: underline; font-weight: bold;">
                                                    {{ $signatures['kabkota']['name_2'] }}
                                                </p>
                                                <p class="text-muted small mb-0">{{ $signatures['kabkota']['instansi_2'] ?? 'Dinas Kesehatan Kab/Kota' }}</p>
                                            </div>
                                        @endif
                                    @else
                                        <div style="height: 140px;" class="d-flex align-items-center justify-content-center">
                                            <span class="text-muted small"><i>Belum Approve</i></span>
                                        </div>
                                        <p class="mb-0" style="text-decoration: underline; font-weight: bold;">(Nama Gelar)</p>
                                        <p class="text-muted small mb-0">Dinas Kesehatan Kab/Kota</p>
                                    @endif
                            </div>
                        </div>
                    </div>
                        </div>


                    <!-- PAGE BREAK / SEPARATOR FOR LAMPIRAN -->
                    <hr style="border-top: 2px dashed #000; margin-top: 50px; margin-bottom: 30px;">
                    
                    <h4 class="mb-2 mt-4 text-center text-uppercase" style="font-size: 16px; font-family: 'Times New Roman', Times, serif;">
                        BERITA ACARA PENILAIAN DAN VALIDASI LAPANGAN
                    </h4>
                    <p class="text-muted text-center mb-4" style="font-family: sans-serif; font-size: 12px;">
                        Berikut adalah rincian data pengisian self-assessment Puskesmas dan hasil validasi lapangan oleh Dinas Kesehatan Provinsi Jawa Barat.
                    </p>

                    <!-- Instrument Accordion -->
                    <div class="accordion notranslate" id="accordionValidationRecap">
                        <!-- Instrumen 1: Identitas -->
                        <div class="card border mb-2 shadow-none">
                            <div class="card-header bg-light py-2 px-3" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link btn-block text-left font-weight-bold text-dark p-0" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        <i class="fas fa-chevron-down mr-2 text-primary"></i> Instrumen 1: Identitas Puskesmas
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionValidationRecap">
                                <div class="card-body p-0">
                                    <table class="table table-bordered ba-table mb-0" style="font-size: 13px; table-layout: fixed; width: 100%;">
                                        <colgroup>
                                            <col style="width: 40%;">
                                            <col style="width: 60%;">
                                        </colgroup>
                                        <tbody>
                                            @php 
                                                $puskesmasData = $identity; 
                                            @endphp
                                            @include('admin.dinkes.main.perizinan.partials.validation-instrumen-identitas')
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Instrumen 2: Umum -->
                        <div class="card border mb-2 shadow-none">
                            <div class="card-header bg-light py-2 px-3" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link btn-block text-left font-weight-bold text-dark p-0 collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        <i class="fas fa-chevron-right mr-2 text-primary"></i> Instrumen 2: Persyaratan Umum & Administrasi
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionValidationRecap">
                                <div class="card-body p-0">
                                    <table class="table table-bordered ba-table mb-0" style="font-size: 13px; table-layout: fixed; width: 100%;">
                                        <colgroup>
                                            <col style="width: 40%;">
                                            <col style="width: 60%;">
                                        </colgroup>
                                        <tbody>
                                        @if($puskesmasDataUmum)
                                            @php
                                                $d2 = $puskesmasDataUmum;
                                                $wilayahMap = [1=>'Tidak Terpencil',2=>'Kawasan Tidak Terpencil (Kawasan Pedesaan)',3=>'Kawasan Tidak Terpencil (Kawasan Perkotaan)',4=>'Kawasan Terpencil',5=>'Kawasan Sangat Terpencil'];
                                                $pelayananMap = [1=>'Puskesmas Non Rawat Inap',2=>'Puskesmas Rawat Inap'];
                                            @endphp
                                            <tr>
                                                <td colspan="2" class="bg-secondary text-dark font-weight-bold py-2">III.A ORGANISASI MANAJEMEN</td>
                                            </tr>
                                            <tr>
                                                <td class="font-weight-bold text-dark" style="width: 300px; background-color: #f8f9fe;">Nomor Sertifikat Standar</td>
                                                <td class="text-left py-3">
                                                    <strong style="color: #212529; font-size: 14px;">{{ $d2->nomor_sertifikat_standar ?: '—' }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="font-weight-bold text-dark" style="width: 300px; background-color: #f8f9fe;">Tanggal Terbit Sertifikat Standar</td>
                                                <td class="text-left py-3">
                                                    <strong style="color: #212529; font-size: 14px;">{{ $d2->tanggal_terbit_sertifikat_standar ? \Carbon\Carbon::parse($d2->tanggal_terbit_sertifikat_standar)->format('d-m-Y') : '—' }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="font-weight-bold text-dark" style="width: 300px; background-color: #f8f9fe;">Kategori Puskesmas (berdasarkan karakteristik wilayah kerja)</td>
                                                <td class="text-left py-3">
                                                    <strong style="color: #212529; font-size: 14px;">{{ $wilayahMap[(int)$d2->kategori_wilayah] ?? '—' }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="font-weight-bold text-dark" style="width: 300px; background-color: #f8f9fe;">Kategori Puskesmas (berdasarkan kemampuan pelayanan)</td>
                                                <td class="text-left py-3">
                                                    <strong style="color: #212529; font-size: 14px;">{{ $pelayananMap[(int)$d2->kategori_pelayanan] ?? '—' }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" class="bg-secondary text-dark font-weight-bold py-2">III.B LOKASI PUSKESMAS</td>
                                            </tr>
                                            @php
                                                $lokasiQ = [
                                                    'lokasi_q1'=>'1. Puskesmas mempunyai sertifikat tanah',
                                                    'lokasi_q2'=>'2. Puskesmas mempunyai Sertifikat Laik Fungsi',
                                                    'lokasi_q3'=>'3. Puskesmas tidak di tepi lereng',
                                                    'lokasi_q4'=>'4. Puskesmas tidak dekat kaki gunung yang rawan terhadap tanah longsor',
                                                    'lokasi_q5'=>'5. Puskesmas tidak dekat anak sungai, sungai atau badan air yang dapat mengikis pondasi bangunan',
                                                    'lokasi_q6'=>'6. Puskesmas tidak di atas atau dekat dengan jalur patahan aktif',
                                                    'lokasi_q7'=>'7. Puskesmas tidak di daerah rawan tsunami',
                                                    'lokasi_q8'=>'8. Puskesmas tidak di daerah rawan banjir',
                                                    'lokasi_q9'=>'9. Puskesmas tidak dalam zona topan',
                                                    'lokasi_q10'=>'10. Puskesmas tidak di daerah rawan badai',
                                                    'lokasi_q11'=>'11. Puskesmas mudah dijangkau oleh masyarakat',
                                                    'lokasi_q12'=>'12. Puskesmas memiliki akses transportasi',
                                                    'lokasi_q13'=>'13. Tersedia jalur yang aksesibel untuk penyandang disabilitas yang rapi dan bersih',
                                                    'lokasi_q14'=>'14. Fasilitas parkir Puskesmas memadai, rapi dan bersih',
                                                    'lokasi_q15'=>'15. Tersedia pagar keliling untuk pengamanan Puskesmas dalam kondisi baik, rapi dan bersih',
                                                    'lokasi_q16'=>'16. Puskesmas tidak berdiri di area sekitar SUTT dan SUTET',
                                                ];
                                            @endphp
                                            @foreach($lokasiQ as $qKey => $qLabel)
                                            <tr>
                                                <td class="font-weight-bold text-dark" style="width: 300px; background-color: #f8f9fe;">{{ $qLabel }}</td>
                                                <td class="text-left py-3">
                                                    @if($d2->$qKey == 1)
                                                        <span class="font-weight-bold" style="font-size: 14px; color: #38a169;">
                                                            <i class="fas fa-check-circle mr-1"></i> Ya
                                                        </span>
                                                    @elseif($d2->$qKey !== null && $d2->$qKey == 0)
                                                        <span class="font-weight-bold" style="font-size: 14px; color: #e53e3e;">
                                                            <i class="fas fa-times-circle mr-1"></i> Tidak
                                                        </span>
                                                    @else
                                                        <span style="color: #718096;">—</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="2" class="text-muted p-3"><i class="fas fa-info-circle mr-1"></i> Data Instrumen 2 belum diisi oleh Puskesmas.</td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Instrumen 3: Bangunan -->
                        <div class="card border mb-2 shadow-none">
                            <div class="card-header bg-light py-2 px-3" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link btn-block text-left font-weight-bold text-dark p-0 collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        <i class="fas fa-chevron-right mr-2 text-primary"></i> Instrumen 3: Pemenuhan Standar Bangunan
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionValidationRecap">
                                <div class="card-body p-0 recap-mode">
                                    <table class="table table-bordered mb-0" style="font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;" class="text-center font-weight-bold">No</th>
                                                <th>Pernyataan / Parameter Penilaian</th>
                                                <th style="width: 150px;" class="text-center font-weight-bold">Jawaban Puskesmas</th>
                                                <th style="width: 150px;" class="text-center font-weight-bold">Validasi Provinsi</th>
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
                                </div>
                            </div>
                        </div>

                        <!-- Instrumen 4: Prasarana -->
                        <div class="card border mb-2 shadow-none">
                            <div class="card-header bg-light py-2 px-3" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link btn-block text-left font-weight-bold text-dark p-0 collapsed" type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                        <i class="fas fa-chevron-right mr-2 text-primary"></i> Instrumen 4: Pemenuhan Standar Prasarana
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionValidationRecap">
                                <div class="card-body p-0 recap-mode">
                                    <table class="table table-bordered mb-0" style="font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;" class="text-center font-weight-bold">No</th>
                                                <th>Pernyataan / Parameter Penilaian</th>
                                                <th style="width: 150px;" class="text-center font-weight-bold">Jawaban Puskesmas</th>
                                                <th style="width: 150px;" class="text-center font-weight-bold">Validasi Provinsi</th>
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
                                </div>
                            </div>
                        </div>

                        <!-- Instrumen 5: Peralatan -->
                        <div class="card border mb-2 shadow-none">
                            <div class="card-header bg-light py-2 px-3" id="headingFive">
                                <h5 class="mb-0">
                                    <button class="btn btn-link btn-block text-left font-weight-bold text-dark p-0 collapsed" type="button" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                        <i class="fas fa-chevron-right mr-2 text-primary"></i> Instrumen 5: Pemenuhan Standar Peralatan
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordionValidationRecap">
                                <div class="card-body p-0 recap-mode" style="max-height: 600px; overflow-y: auto;">
                                    <table class="table table-bordered mb-0" style="font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;" class="text-center font-weight-bold">No</th>
                                                <th>Pernyataan / Parameter Penilaian</th>
                                                <th style="width: 150px;" class="text-center font-weight-bold">Jawaban Puskesmas</th>
                                                <th style="width: 150px;" class="text-center font-weight-bold">Validasi Provinsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php 
                                                $puskesmasData = $puskesmasDataPeralatan;
                                                $currentVal = isset($valRecords[5]) ? $valRecords[5]->validation_answers : [];
                                                $isRecapMode = true;
                                            @endphp
                                            @include('admin.dinkes.main.perizinan.partials.ba-instrumen-peralatan')
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Instrumen 6: Obat -->
                        <div class="card border mb-2 shadow-none">
                            <div class="card-header bg-light py-2 px-3" id="headingSix">
                                <h5 class="mb-0">
                                    <button class="btn btn-link btn-block text-left font-weight-bold text-dark p-0 collapsed" type="button" data-toggle="collapse" data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                        <i class="fas fa-chevron-right mr-2 text-primary"></i> Instrumen 6: Ketersediaan Obat
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseSix" class="collapse" aria-labelledby="headingSix" data-parent="#accordionValidationRecap">
                                <div class="card-body p-0 recap-mode">
                                    <table class="table table-bordered mb-0" style="font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;" class="text-center font-weight-bold">No</th>
                                                <th>Pernyataan / Parameter Penilaian</th>
                                                <th style="width: 150px;" class="text-center font-weight-bold">Jawaban Puskesmas</th>
                                                <th style="width: 150px;" class="text-center font-weight-bold">Validasi Provinsi</th>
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
                                </div>
                            </div>
                        </div>

                        <!-- Instrumen 7: SDM -->
                        <div class="card border mb-2 shadow-none">
                            <div class="card-header bg-light py-2 px-3" id="headingSeven">
                                <h5 class="mb-0">
                                    <button class="btn btn-link btn-block text-left font-weight-bold text-dark p-0 collapsed" type="button" data-toggle="collapse" data-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                        <i class="fas fa-chevron-right mr-2 text-primary"></i> Instrumen 7: Pemenuhan SDM
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseSeven" class="collapse" aria-labelledby="headingSeven" data-parent="#accordionValidationRecap">
                                <div class="card-body p-0">
                                    <table class="table table-bordered mb-0" style="font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;" class="text-center font-weight-bold">No</th>
                                                <th>Pernyataan / Parameter Penilaian</th>
                                                <th class="text-center" style="width: 200px;">Data Puskesmas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php 
                                                $puskesmasData = $puskesmasDataSdm; 
                                            @endphp
                                            @include('admin.dinkes.main.perizinan.partials.validation-instrumen-sdm')
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Side: Actions & Tracking -->
            <div class="col-lg-4 mt-4 mt-lg-0">
                
                <!-- Tracking Card -->
                @if(Auth::user()->hasRole('SuperAdmin'))
                <div class="card shadow border-0 mb-4">
                    <div class="card-header bg-white">
                        <h4 class="mb-0 text-primary"><i class="fas fa-tasks mr-2"></i> Status Approval Pihak</h4>
                    </div>
                    <div class="card-body">
                        <div class="timeline timeline-one-side" data-timeline-content="axis" data-timeline-axis-style="dashed">
                            <!-- Provinsi -->
                            <div class="timeline-block">
                                <span class="timeline-step {{ !empty($signatures['provinsi']['approved_at']) ? 'badge-success' : 'badge-warning' }}">
                                    <i class="fas {{ !empty($signatures['provinsi']['approved_at']) ? 'fa-check' : 'fa-clock' }}"></i>
                                </span>
                                <div class="timeline-content">
                                    <h5 class="font-weight-bold mb-0">Dinas Kesehatan Provinsi</h5>
                                    @if(!empty($signatures['provinsi']['approved_at']))
                                        <small class="text-success font-weight-bold">{{ $signatures['provinsi']['name'] }}</small>
                                        @if(!empty($signatures['provinsi']['name_2']))
                                            <small class="text-success font-weight-bold"> & {{ $signatures['provinsi']['name_2'] }}</small>
                                        @endif
                                        <span class="d-block text-sm text-muted">Disetujui pada: {{ \Carbon\Carbon::parse($signatures['provinsi']['approved_at'])->translatedFormat('d M Y, H:i') }}</span>
                                    @else
                                        <small class="text-muted">Menunggu persetujuan</small>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- PTSP -->
                            <div class="timeline-block mt-3">
                                <span class="timeline-step {{ !empty($signatures['ptsp']['approved_at']) ? 'badge-success' : 'badge-warning' }}">
                                    <i class="fas {{ !empty($signatures['ptsp']['approved_at']) ? 'fa-check' : 'fa-clock' }}"></i>
                                </span>
                                <div class="timeline-content">
                                    <h5 class="font-weight-bold mb-0">DPMPTSP Kabupaten/Kota</h5>
                                    @if(!empty($signatures['ptsp']['approved_at']))
                                        <small class="text-success font-weight-bold">{{ $signatures['ptsp']['name'] }}</small>
                                        @if(!empty($signatures['ptsp']['name_2']))
                                            <small class="text-success font-weight-bold"> & {{ $signatures['ptsp']['name_2'] }}</small>
                                        @endif
                                        <span class="d-block text-sm text-muted">Disetujui pada: {{ \Carbon\Carbon::parse($signatures['ptsp']['approved_at'])->translatedFormat('d M Y, H:i') }}</span>
                                    @else
                                        <small class="text-muted">Menunggu persetujuan</small>
                                    @endif
                                </div>
                            </div>

                            <!-- Kab/Kota -->
                            <div class="timeline-block mt-3">
                                <span class="timeline-step {{ !empty($signatures['kabkota']['approved_at']) ? 'badge-success' : 'badge-warning' }}">
                                    <i class="fas {{ !empty($signatures['kabkota']['approved_at']) ? 'fa-check' : 'fa-clock' }}"></i>
                                </span>
                                <div class="timeline-content">
                                    <h5 class="font-weight-bold mb-0">Dinas Kesehatan Kabupaten/Kota</h5>
                                    @if(!empty($signatures['kabkota']['approved_at']))
                                        <small class="text-success font-weight-bold">{{ $signatures['kabkota']['name'] }}</small>
                                        @if(!empty($signatures['kabkota']['name_2']))
                                            <small class="text-success font-weight-bold"> & {{ $signatures['kabkota']['name_2'] }}</small>
                                        @endif
                                        <span class="d-block text-sm text-muted">Disetujui pada: {{ \Carbon\Carbon::parse($signatures['kabkota']['approved_at'])->translatedFormat('d M Y, H:i') }}</span>
                                    @else
                                        <small class="text-muted">Menunggu persetujuan</small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">
                        <form action="{{ route('admin.main.perizinan.prov.ba-method.store', $identity->id) }}" method="POST" onsubmit="return confirm('PENTING: Apakah Anda yakin ingin memindahkan jalur ke BA Manual? Ini akan MEMBATALKAN semua persetujuan digital QR Code yang sudah masuk, dan memindahkan Puskesmas ke jalur tanda tangan fisik.')">
                            @csrf
                            <input type="hidden" name="ba_method" value="manual">
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-block font-weight-bold">
                                <i class="fas fa-exchange-alt mr-1"></i> Beralih ke Jalur BA Manual (Tanda Tangan Fisik)
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Approval Form Card (only if logged-in role has not signed yet) -->
                @if(!$hasSigned && $userRole !== 'unknown')
                        <div class="card shadow border-0 mb-4 bg-gradient-primary text-white" style="background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%) !important;">
                            <div class="card-header bg-transparent border-0">
                                <h4 class="mb-0 text-white"><i class="fas fa-file-signature mr-2"></i> Form Tanda Tangan Anda</h4>
                            </div>
                            <div class="card-body">
                                <p class="text-sm">Silakan isi identitas Anda untuk menyetujui dan menandatangani Berita Acara ini secara digital (QR Code).</p>
                                <form action="{{ route('admin.main.perizinan.prov.ba-approve', $identity->id) }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <!-- Signer 1 (Required) -->
                                        <div class="col-md-6 border-md-right">
                                            <h5 class="text-white font-weight-bold mb-3"><i class="fas fa-user mr-2 text-secondary"></i> Penandatangan 1 (Utama)</h5>
                                            <div class="form-group text-white">
                                                <label class="form-control-label text-white text-xs">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                                                <input type="text" name="signer_name" class="form-control text-dark" placeholder="Masukkan Nama Lengkap & Gelar (cth: Annisa Sani, S.KM)" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label text-white text-xs">Instansi / Jabatan <span class="text-danger">*</span></label>
                                                <input type="text" name="signer_instansi" class="form-control text-dark" placeholder="Masukkan Instansi / Jabatan (cth: Bidang SDK Dinas Kesehatan)" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label text-white text-xs">Nomor Telepon Seluler <span class="text-danger">*</span></label>
                                                <input type="text" name="signer_phone" class="form-control text-dark" placeholder="Masukkan Nomor Telepon Seluler (cth: 08123456789)" required>
                                            </div>
                                        </div>
                                        <!-- Signer 2 (Optional) -->
                                        <div class="col-md-6 pl-md-4">
                                            <h5 class="text-white font-weight-bold mb-3"><i class="fas fa-user-friends mr-2 text-secondary"></i> Penandatangan 2 (Pendamping / Opsional)</h5>
                                            <div class="form-group text-white">
                                                <label class="form-control-label text-white text-xs">Nama Lengkap & Gelar</label>
                                                <input type="text" name="signer_name_2" class="form-control text-dark" placeholder="Masukkan Nama Lengkap & Gelar (Bila ada)">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label text-white text-xs">Instansi / Jabatan</label>
                                                <input type="text" name="signer_instansi_2" class="form-control text-dark" placeholder="Masukkan Instansi / Jabatan (Bila ada)">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label text-white text-xs">Nomor Telepon Seluler</label>
                                                <input type="text" name="signer_phone_2" class="form-control text-dark" placeholder="Masukkan Nomor Telepon Seluler (Bila ada)">
                                            </div>
                                        </div>
                                        
                                        <!-- Signer 3 (Optional) -->
                                        <div class="col-md-6 border-md-right mt-4">
                                            <h5 class="text-white font-weight-bold mb-3"><i class="fas fa-user-friends mr-2 text-secondary"></i> Penandatangan 3 (Opsional)</h5>
                                            <div class="form-group text-white">
                                                <label class="form-control-label text-white text-xs">Nama Lengkap & Gelar</label>
                                                <input type="text" name="signer_name_3" class="form-control text-dark" placeholder="Masukkan Nama Lengkap & Gelar (Bila ada)">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label text-white text-xs">Instansi / Jabatan</label>
                                                <input type="text" name="signer_instansi_3" class="form-control text-dark" placeholder="Masukkan Instansi / Jabatan (Bila ada)">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label text-white text-xs">Nomor Telepon Seluler</label>
                                                <input type="text" name="signer_phone_3" class="form-control text-dark" placeholder="Masukkan Nomor Telepon Seluler (Bila ada)">
                                            </div>
                                        </div>
                                        <!-- Signer 4 (Optional) -->
                                        <div class="col-md-6 pl-md-4 mt-4">
                                            <h5 class="text-white font-weight-bold mb-3"><i class="fas fa-user-friends mr-2 text-secondary"></i> Penandatangan 4 (Opsional)</h5>
                                            <div class="form-group text-white">
                                                <label class="form-control-label text-white text-xs">Nama Lengkap & Gelar</label>
                                                <input type="text" name="signer_name_4" class="form-control text-dark" placeholder="Masukkan Nama Lengkap & Gelar (Bila ada)">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label text-white text-xs">Instansi / Jabatan</label>
                                                <input type="text" name="signer_instansi_4" class="form-control text-dark" placeholder="Masukkan Instansi / Jabatan (Bila ada)">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label text-white text-xs">Nomor Telepon Seluler</label>
                                                <input type="text" name="signer_phone_4" class="form-control text-dark" placeholder="Masukkan Nomor Telepon Seluler (Bila ada)">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-secondary btn-block mt-4 font-weight-bold text-primary">
                                        <i class="fas fa-check-circle mr-1"></i> Setujui & Tanda Tangani
                                    </button>
                                </form>
                            </div>
                        </div>
                @elseif($hasSigned)
                    <div class="card shadow border-0 mb-4 bg-gradient-success text-white text-center py-4">
                        <div class="card-body">
                            <i class="fas fa-check-circle fa-3x mb-3"></i>
                            <h4 class="text-white font-weight-bold">Anda Sudah Menyetujui</h4>
                            <p class="text-sm mb-0">Tanda tangan digital Anda (QR Code) telah tersemat di dokumen ini.</p>
                        </div>
                    </div>
                @endif

                <!-- Submit Final Card (for Provinsi only once all 3 approved) -->
                @if(Auth::user()->hasRole('SuperAdmin') && $allApproved && !$published)
                    <div class="card shadow border-0 mb-4 bg-gradient-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-upload fa-2x mb-3 text-white"></i>
                            <h4 class="text-white font-weight-bold">Kirim Berita Acara Final</h4>
                            <p class="text-sm mb-3">Seluruh pihak (3/3) telah menandatangani Berita Acara. Klik tombol di bawah untuk mempublikasikan dan mengirim hasil akhir ini ke Puskesmas.</p>
                            <form action="{{ route('admin.main.perizinan.prov.ba-publish', $identity->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-white btn-block font-weight-bold text-warning shadow-none">
                                    <i class="fas fa-share-square mr-1"></i> Submit Berita Acara Final
                                </button>
                            </form>
                        </div>
                    </div>
                @elseif($published)
                    <div class="card shadow border-0 mb-4 bg-gradient-info text-white text-center py-4">
                        <div class="card-body">
                            <i class="fas fa-paper-plane fa-3x mb-3"></i>
                            <h4 class="text-white font-weight-bold">Berita Acara Final Terkirim</h4>
                            <p class="text-sm mb-0">Berita Acara ini telah disubmit secara resmi and sudah dapat diakses oleh Puskesmas.</p>
                        </div>
                    </div>
                @endif

                <!-- Download PDF Button -->
                @if($published || Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('Kabupaten') || Auth::user()->hasRole('PTSP'))
                    <a href="{{ route('admin.main.perizinan.prov.ba-pdf', $identity->id) }}" class="btn btn-danger btn-block font-weight-bold shadow-none mb-2" target="_blank">
                        <i class="fas fa-file-pdf mr-1"></i> Unduh Berita Acara (PDF)
                    </a>
                @endif

                <!-- Back button -->
                <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-outline-primary btn-block shadow-none">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
@endsection
