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
                        <li class="breadcrumb-item active" aria-current="page">Berita Acara Manual</li>
                    </ol>
                </nav>
            </div>
        </div>

        @php
            $published = !empty($identity->prov_validation_data['ba_published_at']);
            
            $baDate = !empty($identity->prov_validation_data['ba_published_at'])
                ? \Carbon\Carbon::parse($identity->prov_validation_data['ba_published_at'])
                : \Carbon\Carbon::now();

            $baMethod = $identity->prov_validation_data['ba_method'] ?? 'manual';
            $baManualFilePath = $identity->prov_validation_data['ba_manual_file_path'] ?? '';
            $hasFile = !empty($baManualFilePath);

            $assessors = $identity->prov_validation_data['assessors'] ?? [];
            $tanggal_pembinaan = $assessors['tanggal_pembinaan'] ?? null;
            $pembinaanDate = $tanggal_pembinaan ? \Carbon\Carbon::parse($tanggal_pembinaan) : $baDate;
        @endphp

        <div class="row">
            <!-- Left Side: Draft BA Preview (So they can download draft and print it) -->
            <div class="col-lg-8">
                <!-- Summary Document Sheet -->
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

                    <!-- D. SIGNATURES SECTION (Manual Signature Blocks) -->
                    @php
                        $baData = $identity->prov_validation_data['ba_signatures'] ?? [];
                        $assessors = $identity->prov_validation_data['assessors'] ?? [];

                        // Collect all assessors per group (up to 4 each)
                        $provAssessors = $assessors['dinkes_prov'] ?? [];
                        $ptspAssessors = $assessors['dpmptsp'] ?? [];
                        $kabAssessors  = $assessors['dinkes_kab'] ?? [];

                        // Filter out empty entries
                        $provAssessors = array_filter($provAssessors, fn($a) => !empty($a['name']));
                        $ptspAssessors = array_filter($ptspAssessors, fn($a) => !empty($a['name']));
                        $kabAssessors  = array_filter($kabAssessors,  fn($a) => !empty($a['name']));

                        // Fallback to ba_signatures for backward compatibility (first slot only)
                        if (empty($provAssessors)) {
                            $provAssessors = [['name' => $baData['provinsi']['name'] ?? '(Nama Gelar)', 'jabatan' => $baData['provinsi']['instansi'] ?? 'Dinas Kesehatan Provinsi Jawa Barat']];
                        }
                        if (empty($ptspAssessors)) {
                            $ptspAssessors = [['name' => $baData['ptsp']['name'] ?? '(Nama Gelar)', 'jabatan' => $baData['ptsp']['instansi'] ?? 'DPMPTSP']];
                        }
                        if (empty($kabAssessors)) {
                            $kabAssessors = [['name' => $baData['kabkota']['name'] ?? '(Nama Gelar)', 'jabatan' => $baData['kabkota']['instansi'] ?? 'Dinas Kesehatan Kabupaten/Kota']];
                        }
                    @endphp

                    {{-- Signature Header Row --}}
                    <div class="mt-5 pt-4">
                        <div class="row text-center notranslate" style="font-size: 13px;">
                            <!-- Dinkes Provinsi Header -->
                            <div class="col-4">
                                <p class="mb-3" style="font-weight: bold; border-bottom: 1px solid #ccc; padding-bottom: 6px;">
                                    Tim Penilai<br>Dinas Kesehatan Provinsi
                                </p>
                                @foreach(array_values($provAssessors) as $i => $assessor)
                                    <div class="{{ $i > 0 ? 'mt-4' : '' }}">
                                        <div style="height: 80px;"></div>
                                        <p class="mb-0" style="text-decoration: underline; font-weight: bold;">
                                            {{ $assessor['name'] }}
                                        </p>
                                        <p class="text-muted small mb-0">{{ $assessor['jabatan'] ?? 'Dinas Kesehatan Provinsi' }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <!-- DPMPTSP Header -->
                            <div class="col-4">
                                <p class="mb-3" style="font-weight: bold; border-bottom: 1px solid #ccc; padding-bottom: 6px;">
                                    Tim Penilai<br>DPMPTSP / PTSP
                                </p>
                                @foreach(array_values($ptspAssessors) as $i => $assessor)
                                    <div class="{{ $i > 0 ? 'mt-4' : '' }}">
                                        <div style="height: 80px;"></div>
                                        <p class="mb-0" style="text-decoration: underline; font-weight: bold;">
                                            {{ $assessor['name'] }}
                                        </p>
                                        <p class="text-muted small mb-0">{{ $assessor['jabatan'] ?? 'DPMPTSP' }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Dinkes Kab/Kota Header -->
                            <div class="col-4">
                                <p class="mb-3" style="font-weight: bold; border-bottom: 1px solid #ccc; padding-bottom: 6px;">
                                    Tim Penilai<br>Dinas Kesehatan Kab/Kota
                                </p>
                                @foreach(array_values($kabAssessors) as $i => $assessor)
                                    <div class="{{ $i > 0 ? 'mt-4' : '' }}">
                                        <div style="height: 80px;"></div>
                                        <p class="mb-0" style="text-decoration: underline; font-weight: bold;">
                                            {{ $assessor['name'] }}
                                        </p>
                                        <p class="text-muted small mb-0">{{ $assessor['jabatan'] ?? 'Dinas Kesehatan Kab/Kota' }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 text-center">
                        <p class="font-italic text-muted" style="font-size: 11px; margin-top: 30px; margin-bottom: 0;">
                            *Berita Acara ini diproses secara manual dengan tanda tangan basah/offline. Halaman ini menyajikan preview draft hasil akhir.
                        </p>
                    </div>
                </div>

                <!-- PAGE BREAK / SEPARATOR FOR ACCORDION RECAP -->
                <hr style="border-top: 2px dashed #000; margin-top: 50px; margin-bottom: 30px;">

                <!-- Instrument Accordion -->
                <h4 class="mb-2 mt-4 text-center text-uppercase text-primary font-weight-bold" style="font-size: 16px; font-family: sans-serif;">
                    REKAPAN PENILAIAN DAN VALIDASI LAPANGAN (INSTRUMEN 1 - 7)
                </h4>
                <p class="text-muted text-center mb-4" style="font-family: sans-serif; font-size: 12px;">
                    Berikut adalah rincian data pengisian self-assessment Puskesmas dan hasil validasi lapangan oleh Dinas Kesehatan Provinsi Jawa Barat.
                </p>

                <div class="accordion notranslate mb-4" id="accordionValidationRecap">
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


            <!-- Right Side: Manual Action Card (Upload/Delete File) -->
            <div class="col-lg-4">
                <!-- Status Card -->
                <div class="card shadow border-0 mb-4">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h4 class="mb-0 text-primary font-weight-bold"><i class="fas fa-info-circle mr-2"></i> Status Berita Acara Manual</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="avatar avatar-sm bg-gradient-info rounded-circle mr-3">
                                <i class="fas fa-file-signature text-white"></i>
                            </span>
                            <div>
                                <small class="text-muted d-block">Metode Penandatanganan</small>
                                <span class="font-weight-bold text-dark text-sm">Offline (Tanda Tangan Manual)</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            @if($hasFile)
                                <span class="avatar avatar-sm bg-gradient-success rounded-circle mr-3">
                                    <i class="fas fa-check text-white"></i>
                                </span>
                                <div>
                                    <small class="text-muted d-block">Status Berkas</small>
                                    <span class="font-weight-bold text-success text-sm">Berkas Terbit & Dikirim</span>
                                </div>
                            @else
                                <span class="avatar avatar-sm bg-gradient-warning rounded-circle mr-3">
                                    <i class="fas fa-exclamation-triangle text-white"></i>
                                </span>
                                <div>
                                    <small class="text-muted d-block">Status Berkas</small>
                                    <span class="font-weight-bold text-warning text-sm">Belum Diunggah</span>
                                </div>
                            @endif
                        </div>

                        @if(Auth::user()->hasRole('SuperAdmin'))
                        <hr class="my-3">
                        <form action="{{ route('admin.main.perizinan.prov.ba-method.store', $identity->id) }}" method="POST" onsubmit="return confirm('PENTING: Apakah Anda yakin ingin memindahkan jalur ke BA Digital? Ini akan MENGHAPUS riwayat berkas scan manual (jika ada) dan membuka sistem untuk persetujuan QR Code.')">
                            @csrf
                            <input type="hidden" name="ba_method" value="digital">
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-block font-weight-bold">
                                <i class="fas fa-exchange-alt mr-1"></i> Beralih ke Jalur BA Digital
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

                <!-- Download Draft PDF Card (So they can sign it) -->
                <div class="card shadow border-0 mb-4 bg-gradient-primary text-white" style="background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%) !important;">
                    <div class="card-body text-center">
                        <i class="fas fa-file-pdf fa-3x mb-3 text-white"></i>
                        <h4 class="text-white font-weight-bold">1. Unduh Draft Berita Acara</h4>
                        <p class="text-sm">Silakan unduh draft dokumen berita acara ini, cetak fisik, lalu mintalah tanda tangan basah asli dari dinas dan tim penilai terkait.</p>
                        <a href="{{ route('admin.main.perizinan.prov.ba-pdf', [$identity->id, 'template' => 1]) }}" class="btn btn-white btn-block font-weight-bold text-primary shadow-none mb-2" target="_blank">
                            <i class="fas fa-download mr-1"></i> Unduh Full Berita Acara (PDF)
                        </a>
                        <a href="{{ route('admin.main.perizinan.prov.ba-pdf', [$identity->id, 'signature_only' => 1]) }}" class="btn btn-block font-weight-bold shadow-none text-white" style="background-color: rgba(255, 255, 255, 0.2); border: 1px dashed rgba(255, 255, 255, 0.4);" target="_blank">
                            <i class="fas fa-file-signature mr-1"></i> Unduh Lembar Pengesahan Saja (PDF)
                        </a>
                    </div>
                </div>

                <!-- Upload Card (Only for SuperAdmin) -->
                @if(Auth::user()->hasRole('SuperAdmin'))
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-transparent border-0 pb-0">
                            <h4 class="mb-0 text-primary font-weight-bold"><i class="fas fa-upload mr-2"></i> 2. Unggah Hasil Tanda Tangan</h4>
                        </div>
                        <div class="card-body">
                            @if($hasFile)
                                <div class="alert alert-success text-sm py-2 mb-3">
                                    <i class="fas fa-check-circle mr-1"></i> Berkas berita acara bertanda tangan fisik sudah diunggah ke server.
                                </div>
                                <a href="{{ route('admin.main.perizinan.prov.ba-manual.download', $identity->id) }}" class="btn btn-success btn-block mb-3 font-weight-bold" target="_blank">
                                    <i class="fas fa-eye mr-1"></i> Lihat / Unduh Berkas Unggahan
                                </a>
                                <form action="{{ route('admin.main.perizinan.prov.ba-manual.delete', $identity->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas Berita Acara manual yang sudah diunggah?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-block font-weight-bold">
                                        <i class="fas fa-trash-alt mr-1"></i> Hapus Berkas Unggahan
                                    </button>
                                </form>
                            @else
                                <p class="text-xs text-muted mb-3">Silakan pindai (scan) dokumen berita acara fisik yang sudah ditandatangani basah oleh ketiga pihak (dalam format PDF/Gambar), lalu unggah di bawah ini.</p>
                                <form action="{{ route('admin.main.perizinan.prov.ba-manual.upload', $identity->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label class="form-control-label text-xs font-weight-bold">Pilih Berkas Scan (PDF/JPG/PNG, Max 20MB) <span class="text-danger">*</span></label>
                                        <input type="file" name="ba_manual_file" class="form-control" accept="application/pdf,image/*" required>
                                    </div>
                                    <div class="custom-control custom-checkbox mb-3">
                                        <input type="checkbox" class="custom-control-input" id="merge_lampiran" name="merge_lampiran" value="1" checked>
                                        <label class="custom-control-label text-xs font-weight-bold text-dark" for="merge_lampiran">
                                            <i class="fas fa-magic mr-1 text-primary"></i> Gabungkan Lembar Pengesahan dengan Lampiran
                                        </label>
                                        <small class="text-muted d-block mt-1 pl-4" style="line-height: 1.4;">Jika dicentang, sistem akan otomatis menggabungkan lembar pengesahan bertanda tangan ini dengan lampiran hasil validasi.</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                                        <i class="fas fa-cloud-upload-alt mr-1"></i> Unggah & Terbitkan BA
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @else
                    <!-- For other roles (PTSP, Kabupaten, Puskesmas) -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-transparent border-0 pb-0">
                            <h4 class="mb-0 text-primary font-weight-bold"><i class="fas fa-file-signature mr-2"></i> Hasil Berita Acara Basah</h4>
                        </div>
                        <div class="card-body">
                            @if($hasFile)
                                <p class="text-sm">Dokumen Berita Acara bertanda tangan basah telah selesai diunggah dan disahkan oleh Dinas Kesehatan Provinsi Jawa Barat.</p>
                                <a href="{{ route('admin.main.perizinan.prov.ba-manual.download', $identity->id) }}" class="btn btn-success btn-block font-weight-bold" target="_blank">
                                    <i class="fas fa-download mr-1"></i> Unduh Berita Acara Scan (PDF)
                                </a>
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-hourglass-half fa-2x text-warning mb-2"></i>
                                    <p class="text-sm mb-0">Berkas pindaian Berita Acara bertanda tangan basah belum diunggah oleh Dinas Kesehatan Provinsi.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Back button -->
                <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-outline-primary btn-block shadow-none">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
@endsection
