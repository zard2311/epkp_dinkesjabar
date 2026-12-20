@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection
@section('content')
    <style>
        .alert-perizinan-saved {
            background-color: #59d59b !important;
            border: none !important;
            color: #fff !important;
            border-radius: 0.5rem;
            font-weight: 400;
            line-height: 1.5;
        }

        .alert-perizinan-saved .fa-check-circle {
            color: #fff !important;
        }

        .alert-perizinan-saved strong {
            color: #fff !important;
        }

        /* Sama dengan Instrumen 2: blok ringkasan skor */
        .bangunan-rs-header-minimal {
            color: #32325d;
        }

        .bangunan-rs-header-minimal .bangunan-rs-val {
            font-size: 1.125rem;
            font-weight: 600;
            color: #32325d;
        }

        #form-instrumen4 .btn-instrumen3-foot {
            background-color: #2dce89;
            border: none;
            color: #fff !important;
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 0.65rem 1.75rem;
            border-radius: 0.65rem;
            box-shadow: 0 4px 12px rgba(45, 206, 137, 0.38);
            min-width: 6.5rem;
        }

        #form-instrumen4 .btn-instrumen3-foot:hover,
        #form-instrumen4 .btn-instrumen3-foot:focus {
            background-color: #24a06d;
            color: #fff !important;
            box-shadow: 0 6px 16px rgba(45, 206, 137, 0.45);
        }

        #form-instrumen4 a.btn-instrumen3-foot {
            line-height: 1.5;
            text-decoration: none;
        }

        /* Subjudul Peralatan: bar biru #EBF2FF — selaras Instrumen 3 Prasarana & induk/klaster Bangunan */
        .instrumen4-card-body h5.section-title,
        #form-instrumen4 h5.section-title {
            margin-top: 1.1rem;
            margin-bottom: 0.55rem;
            padding: 0.55rem 0.95rem;
            background-color: #EBF2FF;
            border-radius: 0.35rem;
            border-bottom: none;
            font-weight: 700;
            font-size: 0.875rem;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            color: #32325d;
            line-height: 1.35;
        }

        .instrumen4-card-body > h5.section-title:first-of-type {
            margin-top: 0.4rem;
            font-weight: 800;
        }

        .instrumen4-card-body .section-title + .section-title,
        #form-instrumen4 .section-title + .section-title {
            margin-top: 0.45rem;
        }

        #form-instrumen4 h5.section-title:first-of-type {
            margin-top: 0.5rem;
        }

        .instrumen4-card-body h6.section-subtitle,
        #form-instrumen4 h6.section-subtitle {
            margin-top: 0.55rem;
            margin-bottom: 0.45rem;
            padding: 0.45rem 0.85rem;
            background-color: #EBF2FF;
            border-radius: 0.35rem;
            font-weight: 600;
            font-size: 0.8125rem;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            color: #32325d;
            line-height: 1.4;
        }

        #form-instrumen4 h6.section-subtitle.mt-4 {
            margin-top: 0.85rem;
        }

        /* Hanya ASPAK q1460 (baris 2): empat rentang % — satu baris; kolom sempit bisa geser horizontal */
        #form-instrumen4 .peralatan-pemenuhan-aspek-grid {
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
            align-items: center;
            gap: 0.5rem 1rem;
            width: 100%;
            margin-left: auto;
            margin-right: auto;
            overflow-x: auto;
            overflow-y: visible;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 2px;
        }

        #form-instrumen4 .peralatan-pemenuhan-aspek-grid .peralatan-pemenuhan-aspek-item {
            margin: 0;
            flex: 0 0 auto;
            width: auto;
            white-space: nowrap;
        }

        /* Tabel: selaras font & ukuran dengan Instrumen 3 (header uppercase, isi 0.8125rem) */
        #form-instrumen4 .table thead.thead-light th {
            background-color: #f6f9fc !important;
            font-size: 0.8125rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #8898aa !important;
            font-weight: 600;
            border-top: 1px solid #e9ecef;
            border-bottom: 1px solid #e9ecef;
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
            vertical-align: middle;
        }

        #form-instrumen4 .table tbody td {
            font-size: 0.8125rem;
            font-weight: 400;
            color: #525f7f;
            vertical-align: middle;
        }

        #form-instrumen4 .table tbody td .custom-control-label {
            font-size: 0.8125rem;
        }

        #form-instrumen4 tr.peralatan-rawat-inap-only input:disabled + .custom-control-label {
            cursor: not-allowed;
            color: #8898aa;
        }

    </style>
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">{{$title}}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Self Assessment - Instrumen 4</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row">
                            <div class="col">
                                <h3 class="mb-0">{{$title}} - (Peralatan Puskesmas)</h3>
                                <small class="mb-0">Puskesmas: {{$identity->nama_puskesmas}} (Tahun {{$identity->year}})</small>
                            </div>
                            <div class="col text-right d-flex align-items-center justify-content-end flex-wrap">
                                <a href="{{ route('admin.main.perizinan.self-assessment.instrumen3.view', $identity->id) }}"
                                   class="btn btn-sm btn-outline-secondary shadow-sm mr-2">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                                @if($instrument4 && $instrument4Complete)
                                    <button type="button" id="btn-edit-instrumen4" class="btn btn-sm btn-outline-secondary shadow-sm">
                                        <i class="fas fa-pen mr-1"></i> Edit Jawaban
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body instrumen4-card-body">
                        @php
                            $pctPeralatan = ($instrument4 && $instrument4->peralatan_persentase !== null)
                                ? (float) $instrument4->peralatan_persentase
                                : null;
                            $bobotTampil = $instrument4
                                ? number_format((float) $instrument4->peralatan_total_bobot, 0, ',', '.')
                                : number_format(0, 0, ',', '.');
                            $terisiTampil = $instrument4 ? (int) $instrument4->peralatan_total_terisi : 0;
                            $isRawatInapPeralatan = $instrument1 && (int) ($instrument1->kategori_pelayanan ?? 0) === 2;
                            $peralatanRawatInapOnlyIndexes = array_merge([832, 835, 910, 911, 912, 913, 914, 915], range(1097, 1191), [1192]);
                        @endphp

                        @if($instrument4 && $instrument4Complete)
                            <div class="alert alert-perizinan-saved mb-3 py-2 px-3 shadow-sm d-flex align-items-start small">
                                <i class="fas fa-check-circle mr-2 mt-1" style="font-size: 1em;"></i>
                                <span class="mb-0">
                                    Semua butir sudah terisi dan tersimpan. Untuk mengubah jawaban, klik <strong>Edit Jawaban</strong> lalu <strong>Simpan</strong>.
                                </span>
                            </div>
                        @elseif($instrument4)
                            <div class="alert alert-info mb-3 py-2 px-3 shadow-sm d-flex align-items-start small" style="background:#f2f8ff; border:1px solid #cfe7ff; color:#2d4f6c;">
                                <i class="fas fa-info-circle mr-2 mt-1"></i>
                                <span class="mb-0">
                                    Progres tersimpan — lanjutkan mengisi soal yang belum, lalu klik <strong>Simpan</strong> kapan saja.
                                </span>
                            </div>
                        @endif

                        @if(!$isRawatInapPeralatan)
                            <div class="alert alert-light border mb-3 py-2 px-3 small">
                                Butir bertanda <strong>*</strong> hanya wajib diisi untuk Puskesmas Rawat Inap. Untuk non rawat inap baris tersebut dinonaktifkan dan tidak dihitung dalam skor.
                            </div>
                        @endif

                        <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-start mb-2">
                            <h4 class="mb-2 mb-lg-0">III.E PERALATAN PUSKESMAS</h4>
                            <div class="d-flex flex-wrap justify-content-lg-end bangunan-rs-header-minimal ml-lg-3">
                                <div class="text-left text-lg-right mr-4 mb-2 mb-lg-0">
                                    <div class="small mb-0 d-flex align-items-center justify-content-lg-end">
                                        <span>Memenuhi</span>
                                        <i class="fas fa-chart-line ml-2 text-success" style="font-size: 0.7rem; opacity: 0.9;" title="Total bobot memenuhi (Ada=1, Tidak ada=0)"></i>
                                    </div>
                                    <div class="bangunan-rs-val">{{ $bobotTampil }}</div>
                                </div>
                                <div class="text-left text-lg-right mr-4 mb-2 mb-lg-0">
                                    <div class="small mb-0 d-flex align-items-center justify-content-lg-end">
                                        <span>Data terisi</span>
                                        <i class="fas fa-clipboard-list ml-2 text-success" style="font-size: 0.7rem; opacity: 0.9;" title="Jumlah butir yang sudah dijawab"></i>
                                    </div>
                                    <div class="bangunan-rs-val">{{ $terisiTampil }}</div>
                                </div>
                                <div class="text-left text-lg-right mb-2 mb-lg-0">
                                    <div class="small mb-0 d-flex align-items-center justify-content-lg-end">
                                        <span>Hasil akhir</span>
                                        <i class="fas fa-percent ml-2 text-success" style="font-size: 0.7rem; opacity: 0.9;" title="Memenuhi ÷ Data terisi × 100%. Skor peralatan: ≥60%→10, 50–&lt;60%→5, &lt;50%→0"></i>
                                    </div>
                                    <div class="bangunan-rs-val">
                                        {{ number_format($pctPeralatan !== null ? $pctPeralatan : 0, 2, ',', '.') }}%
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="section-title">I. Ruang Klaster Pelayanan Kesehatan Ibu dan Anak</h5>
                        <h5 class="section-title">1. Ruang Pelayanan Kesehatan Ibu</h5>

                        <form id="form-instrumen4" action="{{ route('admin.main.perizinan.self-assessment.instrumen4.store', $identity->id) }}" method="post">
                            @csrf
                            {{-- Satu field JSON menghindari batas PHP max_input_vars (~1000) saat ribuan radio dikirim sekaligus --}}
                            <input type="hidden" name="peralatan_answers_json" id="peralatan_answers_json" value="">

                            @include('admin.dinkes.main.perizinan.partials.perizinan-missing-butir-panel', ['jumpLinks' => $peralatanJumpLinks ?? []])

                            @php
                                $questionsA = [
                                    1 => 'Doppler untuk jantung janin',
                                    2 => 'Doppler ultrasonografi/USG Diagnostik/Ultrasound Scanner',
                                    3 => 'Gel pelicin/Pelumas untuk pasien/Lubricant gel',
                                    4 => 'Tempat tidur periksa/Examination bed',
                                    5 => 'Meja instrumen',
                                    6 => 'Tabung oksigen 1 meterkubik',
                                    7 => 'Klep pengatur oksigen (Regulator oksigen) dengan humidifer',
                                    8 => 'Dorongan tabung oksigen dengan tali pengaman',
                                    9 => 'Kanula hidung/Kanula oksigen untuk hidung atau nasal/Nasal oxygen cannula',
                                    10 => 'Lemari alat',
                                    11 => 'Sekat',
                                ];

                                $questionsB = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter dewasa',
                                    3 => 'Termometer digital',
                                    4 => 'Stetoskop',
                                    5 => 'Stetoskop Janin',
                                    6 => 'Palu refleks',
                                    7 => 'Penahan Lidah',
                                    8 => 'Lampu periksa dengan baterai',
                                    9 => 'Emesis basin (Nierbekken, Kidney bowl manual surgical instrument)',
                                    10 => 'Klem kasa (Korentang)',
                                    11 => 'Klem kelly',
                                    12 => 'Silinder korentang',
                                    13 => 'Kom dengan tutup',
                                    14 => 'Tromol kasa/linen',
                                    15 => 'Kasa',
                                    16 => 'Kasa hidrofil steril',
                                    17 => 'Masker medis, masker bedah',
                                    18 => 'Sarung tangan non steril',
                                    19 => 'Alkohol',
                                    20 => 'Kapas alkohol',
                                    21 => 'Cairan desinfektan atau Povidone Iodine',
                                    22 => 'Cairan antiseptik tangan',
                                    23 => 'Baskom',
                                    24 => 'Bantal',
                                    25 => 'Sarung bantal',
                                    26 => 'Selimut',
                                    27 => 'Buku Kesehatan Ibu dan Anak (KIA)',
                                    28 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsC = [
                                    1 => 'Timbangan badan',
                                    2 => 'Alat ukur tinggi badan',
                                    3 => 'Meteran',
                                    4 => 'Pita pengukur LILA',
                                ];

                                $questionsD = [
                                    1 => 'Tempat tidur periksa/Examination bed',
                                    2 => 'Meja instrumen',
                                    3 => 'CO analyzer',
                                    4 => 'X-ray viewing box',
                                    5 => 'Lemari alat',
                                    6 => 'Sekat',
                                ];

                                $questionsE = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter bayi / neonatus',
                                    3 => 'Manset tensimeter anak',
                                    4 => 'Manset tensimeter dewasa',
                                    5 => 'Termometer digital',
                                    6 => 'Stetoskop neonatus',
                                    7 => 'Stetoskop bayi',
                                    8 => 'Stetoskop',
                                    9 => 'Palu refleks',
                                    10 => 'Penahan Lidah',
                                    11 => 'Pulse Oxymetri bayi / neonatus',
                                    12 => 'Pulse oxymetri dewasa',
                                    13 => 'Acute Respiratory Infection (ARI) timer',
                                    14 => 'Emesis basin (Nierbekken, Kidney bowl manual surgical instrument)',
                                    15 => 'Kom dengan tutup',
                                    16 => 'Kasa',
                                    17 => 'Kasa hidrofil steril',
                                    18 => 'Alkohol',
                                    19 => 'Kapas Alkohol',
                                    20 => 'Cairan desinfektan atau povidone iodine',
                                    21 => 'Cairan antiseptik tangan',
                                    22 => 'Masker medis , masker bedah',
                                    23 => 'Sarung tangan non steril',
                                    24 => 'Baskom',
                                    25 => 'Bantal',
                                    26 => 'Sarung bantal',
                                    27 => 'Selimut',
                                    28 => 'Buku Kesehatan Ibu dan Anak (KIA)',
                                    29 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsF = [
                                    1 => 'Timbangan bayi dan digital',
                                    2 => 'Alat ukur panjang badan',
                                    3 => 'Timbangan badan',
                                    4 => 'Alat ukur tinggi badan',
                                    5 => 'Meteran',
                                ];

                                $questionsG = [
                                    1 => 'Doppler untuk jantung janin',
                                    2 => 'Infant T piece resuscitator dengan katup peep',
                                    3 => 'Inkubator bayi/Inkubator neonatus/ Neonatal incubator',
                                    4 => 'Lampu periksa (Stand lamp)',
                                    5 => 'Laringoskop neonatus bilah lurus',
                                    6 => 'Meja resusitasi dengan pemanas/Infant radiant warmer',
                                    7 => 'Meja instrumen',
                                    8 => 'Suction pump portable',
                                    9 => 'Pompa infus/Infusion pump',
                                    10 => 'Tabung oksigen 6 meterkubik',
                                    11 => 'Klep pengatur oksigen (Regulator oksigen) dengan humidifer',
                                    12 => 'Dorongan tabung oksigen dengan tali pengaman',
                                    13 => 'Kanula hidung/Kanula oksigen untuk hidung atau nasal/Nasal oxygen cannula',
                                    14 => 'Masker oksigen/Oxygen mask dan kanula hidung/Kanula oksigen untuk hidung atau nasal/Nasal oxygen cannula',
                                    15 => 'Tempat tidur manual untuk persalinan',
                                    16 => 'Tiang infus standar/Infusion stand',
                                    17 => 'Troli emergency/Emergency trolley',
                                    18 => 'Lemari alat',
                                    19 => 'Sekat',
                                ];

                                $questionsH = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Gunting benang',
                                    3 => 'Gunting episiotomi',
                                    4 => 'Gunting pembalut / verban',
                                    5 => 'Klem atau pemegang jarum jahit (Mayo hegar, Needle holder matheiu)',
                                    6 => 'Klem pean (klem tali pusar)',
                                    7 => 'Gunting tali pusat',
                                    8 => 'Penjepit tali pusat',
                                    9 => 'Klem pemecah selaput ketuban (1/2 kocher )',
                                    10 => 'Klem kasa (Korentang) bengkok',
                                    11 => 'Silinder korentang',
                                    12 => 'Pinset anatomis panjang',
                                    13 => 'Pinset bedah panjang',
                                    14 => 'Pinset bedah pendek',
                                    15 => 'Pinset alat, bengkok (Remky)',
                                    16 => 'Tromol kasa / Linen',
                                    17 => 'Kapas / Kapas serap medis',
                                    18 => 'Kasa',
                                    19 => 'Kasa Hidrofil steril',
                                    20 => 'Toples kapas / kasa steril',
                                    21 => 'Apron / celemek plastik',
                                    22 => 'Mangkok antiseptik',
                                    23 => 'Benang chromic catgut',
                                    24 => 'Benang Silk',
                                    25 => 'Jarum dan benang jahit non traumatik, lengkung, 1/2 lingkaran penampang bulat',
                                    26 => 'Jarum jahit meruncing',
                                    27 => 'Jarum jahit Tumpul',
                                    28 => 'Gel pelicin',
                                    29 => 'Kantong urine',
                                    30 => 'Bisturi (Mata pisau bedah )',
                                    31 => 'Cairan infus',
                                    32 => 'Infus set bayi dan anak',
                                    33 => 'Infus set dewasa',
                                    34 => 'Kateter intravaskuler 14G',
                                    35 => 'Kateter intravaskuler 16G',
                                    36 => 'Kateter intravaskuler 18G',
                                    37 => 'Kateter intravaskuler 20G',
                                    38 => 'Kateter intravskuler 22G',
                                    39 => 'Kateter intravskuler 24G',
                                    40 => 'Kateter intravaskuler 26G',
                                    41 => 'Plester dan pad',
                                    42 => 'Plester perekat non pad',
                                    43 => 'Aqua for injection / water for injection',
                                    44 => 'Doek (Drape)',
                                    45 => 'Doek bolong ( Drape)',
                                    46 => 'Emesis basin (Nierbekken, kidney bowl manual surgical instrumen )',
                                    47 => 'Kom tertutup tempat plasenta',
                                    48 => 'Baskom',
                                    49 => 'Apron (Celemek)',
                                    50 => 'Gaggle / Medical gagges',
                                    51 => 'Masker medis, Masker bedah',
                                    52 => 'Sarung tangan non steril',
                                    53 => 'Sarung tangan panjang',
                                    54 => 'Sarung tangan steril',
                                    55 => 'Perlak penyerap',
                                    56 => 'Pispot',
                                    57 => 'Gelang bayi',
                                    58 => 'Kain Bedong',
                                    59 => 'Baju kanguru / Kain panjang',
                                    60 => 'Kimono atau baju berkancing depan',
                                    61 => 'Pisau pencukur',
                                    62 => 'Pembalut wanita',
                                    63 => 'Sepatu boot',
                                    64 => 'Obat obatan ( oksitosin, metergin, Ca glukonas, MgSO4, sulfas atrropin)',
                                    65 => 'Spuit ukuran 1 ml',
                                    66 => 'Spuit ukuran 2,5 - 3 ml',
                                    67 => 'Spuit ukuran 5 ml',
                                    68 => 'Kotak penyimpanan jarum atau pisau bekas ( safety box)',
                                    69 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                    70 => 'Bantal',
                                    71 => 'Sarung bantal',
                                    72 => 'Alkohol',
                                    73 => 'Kapas Alkohol',
                                    74 => 'Cairan antiseptik tangan',
                                    75 => 'Cairan desinfektan atau povidone Iodine',
                                ];

                                $questionsI = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter dewasa',
                                    3 => 'Termometer digital',
                                    4 => 'Stetoskop',
                                    5 => 'Stetoskop Neonatus',
                                    6 => 'Palu refleks',
                                ];

                                $questionsJ = [
                                    1 => 'Timbangan bayi digital',
                                    2 => 'Alat ukur panjang badan',
                                    3 => 'Meteran',
                                ];

                                $questionsK = [
                                    1 => 'Bag valve mask dengan PEEP untuk neonatus (Balon sungkup dengan katup PEEP)',
                                    2 => 'Bag valve mask (Tabung sungkup dengan katup untuk resusitasi) untuk dewasa',
                                    3 => 'Bak instrumen tertutup',
                                    4 => 'Klem atau Pemegang jarum jahit (Mayo Hegar, Needle holder matheiu)',
                                    5 => 'Klem atau penjepit porsio, 25 cm ( Schroder)',
                                    6 => 'Klem fenster (Klem ovum)',
                                    7 => 'Klem kasa (Korentang) bengkok',
                                    8 => 'Klem linen Backhauss',
                                    9 => 'Penghisap lendir neonatus',
                                    10 => 'Pinset anatomis panjang',
                                    11 => 'Pinset anatomis pendek',
                                    12 => 'Pinset bedah panjang',
                                    13 => 'Pinset bedah pendek',
                                    14 => 'Pulse oximetri bayi/neonatus',
                                    15 => 'Pulse oximetri dewasa',
                                    16 => 'Skalpel handle',
                                    17 => 'Stilet untuk pemasangan Endotracheal Tube (ETT)',
                                    18 => 'Endotracheal Tube Tanpa Cuff (ETT) 2.5',
                                    19 => 'Endotracheal Tube Tanpa Cuff (ETT) 3',
                                    20 => 'Endotracheal Tube Tanpa Cuff (ETT) 3.5',
                                    21 => 'Endotracheal Tube Tanpa Cuff (ETT) 4',
                                    22 => 'Endotracheal Tube Tanpa Cuff (ETT) 6',
                                    23 => 'Endotracheal Tube Tanpa Cuff (ETT) 7',
                                    24 => 'Endotracheal Tube Tanpa Cuff (ETT) 8',
                                    25 => 'Tang tampon',
                                ];

                                $questionsL = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Doek bolong (Drape)',
                                    3 => 'Gunting benang',
                                    4 => 'Gunting lengkung, ujung tajam (Metzenbaum)',
                                    5 => 'Klem arteri jaringan bengkok',
                                    6 => 'Klem arteri jaringan lurus',
                                    7 => 'Klem atau pemegang jarum jahit (Mayo hegar, Needle holder matheiu)',
                                    8 => 'Kom dengan tutup',
                                    9 => 'Meteran',
                                    10 => 'Pinset anatomis pendek',
                                    11 => 'Pinset bedah pendek',
                                    12 => 'Skalpel handle',
                                    13 => 'Kateter umbilikal',
                                ];

                                $questionsM = [
                                    1 => 'Bak Instrumen tertutup',
                                    2 => 'Gunting bedah jaringan lengkung ujung tajam',
                                    3 => 'Gunting bedah jaringan lengkung ujung tumpul',
                                    4 => 'Klem long kelly/Klem fenster bengkok panjang (Kelly placenta sponge forceps)',
                                    5 => 'Kom dengan tutup',
                                    6 => 'Sonde uterus sims (Penduga)',
                                    7 => 'Spekulum cocor bebek grave (ukuran kecil)',
                                    8 => 'Spekulum cocor bebek grave (ukuran sedang)',
                                    9 => 'Spekulum cocor bebek grave (ukuran besar)',
                                    10 => 'Spekulum sims (ukuran kecil)',
                                    11 => 'Spekulum sims (ukuran sedang)',
                                    12 => 'Spekulum sims (ukuran besar)',
                                    13 => 'Tenakulum schroeder',
                                    14 => 'Alat Kontrasepsi Dalam Rahim (AKDR)',
                                ];

                                $questionsN = [
                                    1 => 'Boks bayi',
                                    2 => 'Tempat tidur manual',
                                    3 => 'Tiang infus standar/Infusion stand',
                                    4 => 'Tabung oksigen 6 meterkubik',
                                    5 => 'Klep pengatur oksigen (Regulator oksigen) dengan humidifer',
                                    6 => 'Dorongan tabung oksigen dengan tali pengaman',
                                    7 => 'Kanula hidung/Kanula oksigen untuk hidung atau nasal/Nasal oxygen cannula',
                                    8 => 'Lemari alat',
                                    9 => 'Lemari kecil pasien',
                                    10 => 'Sekat',
                                ];

                                $questionsO = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter bayi/neonatus',
                                    3 => 'Manset tensimeter dewasa',
                                    4 => 'Termometer digital',
                                    5 => 'Stetoskop',
                                    6 => 'Stetoskop neonatus',
                                    7 => 'Acute Respiratory Infections (ARI) timer',
                                    8 => 'Timbangan bayi digital',
                                    9 => 'Alat ukur panjang badan',
                                    10 => 'Meteran',
                                ];

                                $questionsP = [
                                    1 => 'Troli emergency',
                                    2 => 'Baju kanguru/kain panjang',
                                    3 => 'Kimono atau baju berkancing depan',
                                    4 => 'Pembalut wanita',
                                    5 => 'Pembalut wanita',
                                    6 => 'Baskom Kecil',
                                    7 => 'Handuk pembungkus neonatus',
                                    8 => 'Tromol kasa/linen',
                                    9 => 'Toples kapas/ kasa steril',
                                    10 => 'Kapas/Kapas serap medis',
                                    11 => 'Kasa',
                                    12 => 'Kasa hidrofil steril',
                                    13 => 'Infus set dewasa',
                                    14 => 'Aqua for injection/Water for injection',
                                    15 => 'Kateter intravaskuler 16G',
                                    16 => 'Kateter intravaskuler 18G',
                                    17 => 'Kateter intravaskuler 20G',
                                    18 => 'Plester dengan pad',
                                    19 => 'Plester perekat non pad',
                                    20 => 'Kotak penyimpanan jarum atau pisau bekas (Safety box)',
                                    21 => 'Pispot',
                                    22 => 'Kateter urine',
                                    23 => 'Kantong urine',
                                    24 => 'Masker medis, Masker bedah',
                                    25 => 'Sarung tangan non steril',
                                    26 => 'Sarung tangan steril',
                                    27 => 'Spuit ukuran 1 ml',
                                    28 => 'Spuit ukuran 10 ml',
                                    29 => 'Spuit ukuran 2,5 - 3 ml',
                                    30 => 'Spuit ukuran 20 ml',
                                    31 => 'Spuit ukuran 5 ml',
                                    32 => 'Obat-obatan ( Vit.K, B12, vaksin Hb0)',
                                    33 => 'Alkohol',
                                    34 => 'Kapas alkohol',
                                    35 => 'Cairan antiseptik tangan',
                                    36 => 'Cairan desinfektan atau Povidone Iodine',
                                    37 => 'Bantal',
                                    38 => 'Sarung bantal',
                                    39 => 'Selimut bayi dan dewasa',
                                    40 => 'Seprei',
                                    41 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsQ = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter dewasa',
                                    3 => 'Termometer digital',
                                    4 => 'Timbangan badan',
                                    5 => 'Alat ukur tinggi badan',
                                    6 => 'Meteran',
                                    7 => 'Buku saku monitoring FR PTM',
                                    8 => 'Form skrining layak hamil bagi PUS perempuan',
                                    9 => 'Form skrining TBC',
                                    10 => 'Instrumen P3G: Abbreviated Mental Test (AMT)',
                                    11 => 'Instrumen P3G: Instrumen Activity of Daily Living (ADL)',
                                    12 => 'Instrumen P3G: Instrumen Frail/Rapuh',
                                    13 => 'Instrumen P3G: Instrumen Geriatri Depression Scale (GDS)',
                                    14 => 'Instrumen P3G: Instrumen Mini Nutritional Assessment (MNA)',
                                    15 => 'Instrumen SRQ-20',
                                    16 => 'Kartu baca untuk presbiopi',
                                    17 => 'Kartu dan form deteksi dini kanker payudara, kanker paru, kanker leher rahimr',
                                    18 => 'Kuesioner PUMA',
                                    19 => 'Masker medis, Masker bedah',
                                    20 => 'Sarung tangan non steril',
                                    21 => 'Cairan antiseptik tangan',
                                    22 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsR = [
                                    1 => 'Alat dermoscopy',
                                    2 => 'CO analyzer',
                                    3 => 'Spirometer',
                                    4 => 'Tempat tidur periksa/ Examination bed',
                                    5 => 'X-ray viewing box',
                                    6 => 'Meja instrumen',
                                ];

                                $questionsS = [
                                    1 => 'Stetoskop',
                                    2 => 'Pulse oximetri dewasa',
                                    3 => 'Palu reflex',
                                    4 => 'Penahan lidah',
                                    5 => 'Bak instrumen tertutup',
                                    6 => 'Emesis basin (Nierbekken, Kidney Bowl Manual Surgical Instrument)',
                                    7 => 'Kom dengan tutup',
                                    8 => 'Klem kasa (korentang) bengkok',
                                    9 => 'Silinder korentang',
                                    10 => 'Spekulum anus',
                                    11 => 'Tromol kasa/linen',
                                    12 => 'Toples kapas/kasa steril',
                                    13 => 'Kapas/Kapas serap medis',
                                    14 => 'Kasa',
                                    15 => 'Kasa hidrofil steril',
                                    16 => 'Masker medis, Masker bedah',
                                    17 => 'Sarung tangan non steril',
                                    18 => 'Sarung tangan steril',
                                    19 => 'Baskom',
                                    20 => 'Alkohol',
                                    21 => 'Kapas alkohol',
                                    22 => 'Cairan antiseptik tangan',
                                    23 => 'Cairan desinfektan atau Povidone Iodine',
                                ];

                                $questionsT = [
                                    1 => 'Tempat tidur periksa/ examination bed',
                                    2 => 'Meja Instrumen',
                                    3 => 'Tabung oksigen 1 meterkubik',
                                    4 => 'Klep pengatur oksigen (Regulator oksigen) dengan humidifer',
                                    5 => 'Dorongan tabung oksigen dengan tali pengaman',
                                    6 => 'Lemari alat',
                                    7 => 'Sekat',
                                ];

                                $questionsU = [
                                    1 => 'Timbangan badan',
                                    2 => 'Alat ukur tinggi badan',
                                    3 => 'Meteran',
                                ];

                                $questionsV = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter anak',
                                    3 => 'Manset tensimeter dewasa',
                                    4 => 'Termometer digital',
                                    5 => 'Stetoskop',
                                    6 => 'Stetoskop bayi',
                                    7 => 'Pulse oximetri bayi / neonatus',
                                    8 => 'Pulse oximetri dewasa',
                                    9 => 'Palu reflex',
                                    10 => 'Penahan lidah',
                                    11 => 'Acute Respiratory Infections (ARI) timer',
                                    12 => 'Emesis basin (Nierbekken, Kidney bowl manual surgical instrument)',
                                    13 => 'Klem kasa (Korentang) bengkok',
                                    14 => 'Silinder korentang',
                                    15 => 'Handle kaca laring',
                                    16 => 'Kaca laring',
                                    17 => 'Tromol kasa/linen',
                                    18 => 'Kasa',
                                    19 => 'Kasa hidrofil steril',
                                    20 => 'Kom dengan tutup',
                                    21 => 'Apron (Celemek)',
                                    22 => 'Goggle/Medical goggles',
                                    23 => 'Masker medis, Masker bedah',
                                    24 => 'Sarung tangan non steril',
                                    25 => 'Bantal',
                                    26 => 'Sarung bantal',
                                    27 => 'Baskom',
                                    28 => 'Alkohol',
                                    29 => 'Kapas alkohol',
                                    30 => 'Cairan antiseptik tangan',
                                    31 => 'Cairan desinfektan atau Povidone Iodine',
                                    32 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsW = [
                                    1 => 'Bor Intan/Instrumen bor gigi intan/Diamond bur assorted',
                                    2 => '2 Dental hand piece',
                                    3 => '3 Kursi gigi',
                                    4 => '4 Skeler ultrasonik/ Ultrasound scaller',
                                    5 => '5 Meja instrumen',
                                    6 => 'Lemari alat',
                                ];

                                $questionsX = [
                                    1 => 'Batu Asah',
                                    2 => 'Double ended applier and carver',
                                    3 => 'Ekskavator berbentuk sendok ukuran kecil',
                                    4 => 'Ekskavator berbentuk sendok ukuran sedang',
                                    5 => 'Ekskavator berbentuk sendok ukuran besar',
                                    6 => 'Enamel acces cutter',
                                    7 => 'Hatchet',
                                    8 => 'Spatula Plastik',
                                    9 => 'Toples kapas/kasa steril',
                                    10 => 'Kapas/Kapas serap medis',
                                    11 => 'Kasa',
                                    12 => 'Hazmat',
                                    13 => 'Masker medis, Masker bedah',
                                    14 => 'Alkohol',
                                    15 => 'Tempat alkohol',
                                    16 => 'Cairan desinfektan atau Povidone Iodine',
                                    17 => 'Sabun tangan atau antiseptic',
                                ];

                                $questionsY = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Emesis basin (Nierbekken, Kidney bowl manual surgical instrument)',
                                    3 => 'Kaca mulut datar tanpa tangkai',
                                    4 => 'Tangkai kaca mulut',
                                    5 => 'Penahan lidah',
                                    6 => 'Klem kasa (Korentang) bengkok',
                                    7 => 'Silinder korentang',
                                    8 => 'Pinset gigi',
                                    9 => 'Sonde bengkok/lengkung',
                                    10 => 'Sonde lurus',
                                    11 => 'Anestesi lokal',
                                ];

                                $questionsZ = [
                                    1 => 'Bein lurus kecil',
                                    2 => 'Bein lurus besar',
                                    3 => 'Cartridge syringe',
                                    4 => 'Jarum K-file (15-40)',
                                    5 => 'Jarum K-File (45-80)',
                                    6 => 'Light curing',
                                    7 => 'Pemegang matriks',
                                    8 => 'Penumpat plastis',
                                    9 => 'Penumpat semen berujung dua',
                                    10 => 'Lempeng kaca pengaduk semen',
                                    11 => 'Mixing pad',
                                    12 => 'Semen glass ionomer',
                                    13 => 'Periodontal probe',
                                    14 => 'Polishing bur',
                                    15 => 'Reamer set',
                                    16 => 'Skeler standar, bentuk bulan sabit (Tipe sickle)',
                                    17 => 'Skeler standar, bentuk cangkul kanan (Tipe chisel/mesial)',
                                    18 => 'Skeler standar, bentuk tombak (Tipe hoe)',
                                    19 => 'Skeler standar, black kiri dan kanan (Tipe hoe)',
                                    20 => 'Spatula pengaduk semen gigi',
                                    21 => 'Spatula pengaduk semen Ionomer',
                                    22 => 'Goggle/Medical goggles',
                                    23 => 'Hazmat',
                                    24 => 'Masker medis, Masker bedah',
                                    25 => 'Anestesi lokal',
                                    26 => 'Spuit ukuran 0,5 ml',
                                    27 => 'Spuit ukuran (steril) 1 ml',
                                    28 => 'Toples kapas/kasa steril',
                                    29 => 'Kapas/Kapas serap medis',
                                    30 => 'Kasa',
                                    31 => 'Sabun tangan atau antiseptic',
                                    32 => 'Alkohol',
                                    33 => 'Tempat alkohol',
                                    34 => 'Cairan desinfektan atau Povidone Iodine',
                                    35 => 'Benang chromic catgut',
                                    36 => 'Benang silk',
                                    37 => 'Pengungkit akar gigi distal/Cryer distal',
                                    38 => 'Pengungkit akar gigi mesial/Cryer mesial',
                                    39 => 'Skalpel handle',
                                    40 => 'Bisturi (Mata pisau bedah)',
                                    41 => 'Klem atau Pemegang jarum jahit (Mayo hegar, Needle holder mathieu)',
                                ];

                                $questionsAA = [
                                    1 => 'Tang gigi anterior rahang bawah anak',
                                    2 => 'Tang gigi anterior rahang atas anak',
                                    3 => 'Tang gigi molar rahang atas anak',
                                    4 => 'Tang gigi molar rahang bawah anak',
                                    5 => 'Tang gigi molar susu rahang atas anak',
                                    6 => 'Tang sisa akar gigi rahang atas anak',
                                    7 => 'Tang sisa akar gigi rahang bawah anak',
                                ];

                                $questionsAB = [
                                    1 => 'Tang gigi anterior dan premolar rahang bawah dewasa',
                                    2 => 'Tang gigi anterior rahang atas dewasa',
                                    3 => 'Tang gigi molar 3 rahang atas dewasa',
                                    4 => 'Tang gigi molar 3 rahang bawah dewasa',
                                    5 => 'Tang gigi molar kanan rahang atas dewasa',
                                    6 => 'Tang gigi molar kiri rahang atas dewasa',
                                    7 => 'Tang gigi molar rahang bawah kanan atau kiri dewasa',
                                    8 => 'Tang sisa akar gigi anterior rahang atas',
                                    9 => 'Tang sisa akar gigi premolar rahang atas dewasa',
                                    10 => 'Tang sisa akar gigi posterior rahang atas dewasa',
                                    11 => 'Tang bayonet/Tang pencabut akar gigi atas bentuk bayonet',
                                ];

                                $questionsAC = [
                                    1 => 'Alat hematologi otomatis penghitung sel/Hematologi Analyzer/Automated cell counter',
                                    2 => 'Alat Pemeriksaan HB (Point Of Care Testing, POCT)/Hemoglobin meter analyzer',
                                    3 => 'Alat test darah portable (Rapid diagnostic test) untuk gula darah',
                                    4 => 'Alat test darah portable (Rapid diagnostic test) untuk asam urat',
                                    5 => 'Alat test darah portable (Rapid diagnostic test) untuk kolesterol',
                                    6 => 'Alat uji Analisa urin otomatis/Urine analyzer/Automated urinalysis system',
                                    7 => 'Alat uji kimia klinik multiparameter/Clinical chemistry analyzer/Multi parameter clinical chemistry test system',
                                    8 => 'Lemari pendingin penyimpan reagen (Refrigerator)',
                                    9 => 'Mikroskop binokuler',
                                    10 => 'Pipet mikro/Micropipette',
                                    11 => 'Rotator plate',
                                    12 => 'Sentrifus',
                                ];

                                $questionsAD = [
                                    1 => 'Bisturi (Mata pisau bedah )',
                                    2 => 'Box specimen - vektor dan reservoir',
                                    3 => 'Cool box sample',
                                    4 => 'Deck glass',
                                    5 => 'Kaca objek',
                                    6 => 'Tabung reaksi',
                                    7 => 'Dehumidifier',
                                    8 => 'Pewarna gram',
                                    9 => 'Rak dan bak pewarnaan',
                                    10 => 'Kato katz kit',
                                    11 => 'Kit golongan darah',
                                    12 => 'Kit reagen alat dan bahan kontrol berat jenis',
                                    13 => 'Kit reagen alat dan bahan kontrol bilirubin',
                                    14 => 'Kit reagen alat dan bahan kontrol eritrosit',
                                    15 => 'Kit reagen alat dan bahan kontrol glukosa',
                                    16 => 'Kit reagen alat dan bahan kontrol hematokrit',
                                    17 => 'Kit reagen alat dan bahan kontrol hemoglobin',
                                    18 => 'Kit reagen alat dan bahan kontrol indeks eritrosit (MCV, MCH, CHC)',
                                    19 => 'Kit reagen alat dan bahan kontrol keton',
                                    20 => 'Kit reagen alat dan bahan kontrol kolesterol total',
                                    21 => 'Kit reagen alat dan bahan kontrol kreatinin',
                                    22 => 'Kit reagen alat dan bahan kontrol laju endap darah',
                                    23 => 'Kit reagen alat dan bahan kontrol leukosit',
                                    24 => 'Kit reagen alat dan bahan kontrol nitrit',
                                    25 => 'Kit reagen alat dan bahan kontrol pH',
                                    26 => 'Kit reagen alat dan bahan kontrol protein',
                                    27 => 'Kit reagen alat dan bahan kontrol SGOT',
                                    28 => 'Kit reagen alat dan bahan kontrol Trigliserida',
                                    29 => 'Kit reagen alat dan bahan kontrol Trombosit',
                                    30 => 'Kit reagen alat dan bahan kontrol Ureum / BUN',
                                    31 => 'Kit reagen alat dan bahan kontrol Urobilinogen',
                                    32 => 'Kit reagen alat dan bahan kontrol VDRL / RPR',
                                    33 => 'Kit reagen pemeriksaan darah samar',
                                    34 => 'Reagen test HbA1c',
                                    35 => 'RDT anti HCV',
                                    36 => 'RDT anti HIV',
                                    37 => 'RDT anti HIV - Sifilis Combo',
                                    38 => 'RDT anti Leptospira IgG IgM',
                                    39 => 'RDT Antigen Rotavirus',
                                    40 => 'RDT Antigen SARS Cov-2',
                                    41 => 'RDT antigen IgG IgM',
                                    42 => 'RDT HBsAg',
                                    43 => 'RDT Malaria',
                                    44 => 'RDT NS1 Dengue',
                                    45 => 'RDT Salmonella Typhi IgG - IgM',
                                    46 => 'RDT Sifilis',
                                    47 => 'Strip test asam urat',
                                    48 => 'Strip test glukosa',
                                    49 => 'Strip test kolesterol',
                                    50 => 'Asam asetat',
                                    51 => 'Eosin 2%',
                                    52 => 'Buffer pH 7,2',
                                    53 => 'Imersi oil',
                                    54 => 'GPS',
                                    55 => 'KOH 10%',
                                    56 => 'Pen Lancet',
                                    57 => 'Lugol',
                                    58 => 'Methanol',
                                    59 => 'NaCl 0,9%',
                                    60 => 'Sudan III',
                                    61 => 'Tes Celup hCG (tes kehamilan)',
                                    62 => 'Urine tube',
                                    63 => 'Wright / Giemsa',
                                    64 => 'Ziehl Neelsen',
                                ];

                                $questionsAE = [
                                    1 => 'Anemometer (kecepatan aliran udara )',
                                    2 => 'Botol sampel',
                                    3 => 'Colony counter',
                                    4 => 'Compact dry EC',
                                    5 => 'Compact dry EC / TC',
                                    6 => 'Membran Filter system',
                                    7 => 'Coolbox',
                                    8 => 'Corong kaca',
                                    9 => 'Fotometer',
                                    10 => 'Ice pack gel',
                                    11 => 'Inkubator portabel',
                                    12 => 'Lampu spirtus',
                                    13 => 'Luxmeter ( Pencahayaan )',
                                    14 => 'pH meter',
                                    15 => 'Pengukuran partikular di udara ( low cost sensor)',
                                    16 => 'Pinset dan gunting',
                                    17 => 'Rak tabung',
                                    18 => 'Sound level meter (kebisingan)',
                                    19 => 'tabung erlenmeyer',
                                    20 => 'Tabung reaksi',
                                    21 => 'TDS meter',
                                    22 => 'Thermometer pangan',
                                    23 => 'Turbiditymeter',
                                    24 => 'Pencacah sampel (blender)',
                                    25 => 'Mortar dan pestel',
                                    26 => 'Timbangan digital',
                                    27 => 'Kapas alkohol',
                                    28 => 'Aquadest',
                                    29 => 'Baterai fotometer / spektrofotometer',
                                    30 => 'Baterai pH-meter',
                                    31 => 'baterai TDS- meter',
                                    32 => 'Kertas saring berabu',
                                    33 => 'Kontainer limbah cair / detergen',
                                    34 => 'Larutan standar untuk kompa',
                                    35 => 'Masker medis, Masker bedah',
                                    36 => 'Plastik limbah medis',
                                    37 => 'Plastik steril',
                                    38 => 'Plastik wadah steril',
                                    39 => 'Reagensia kimia air',
                                    40 => 'Reagensia kimia pangan',
                                    41 => 'Salin steril',
                                    42 => 'Sarung tangan',
                                    43 => 'Syringe steril',
                                    44 => 'Pipet transfer /spuit',
                                    45 => 'Tips Mikropipet disposeble',
                                    46 => 'Tisu',
                                    47 => 'Wadah sampel',
                                    48 => 'Wadah steril untuk sampel',
                                ];

                                $questionsAF = [
                                    1 => 'Alat Pengukur suhu min - max',
                                    2 => 'Aspirator',
                                    3 => 'Botol jentik / vial larva',
                                    4 => 'Botol plastik ( penyimpanan spesimen )',
                                    5 => 'Cidukan Larva',
                                    6 => 'Deck glass',
                                    7 => 'Entelan new',
                                    8 => 'Gunting',
                                    9 => 'Hand counter',
                                    10 => 'Handuk cotton',
                                    11 => 'Hygrometer (alat pengukur suhu dan kelembaban udara )',
                                    12 => 'Jaring serangga',
                                    13 => 'Jarum seksi',
                                    14 => 'Jarum serangga stainless steel',
                                    15 => 'Kain Kasa',
                                    16 => 'Kandang nyamuk',
                                    17 => 'Kantong plastik sampah',
                                    18 => 'Kantong sampah medis',
                                    19 => 'Kantong tikus',
                                    20 => 'Kapas',
                                    21 => 'Karet gelang',
                                    22 => 'Kertas label / stiker label',
                                    23 => 'Kertas tisu roll',
                                    24 => 'Kerrtas tisu motif serat',
                                    25 => 'Kobokan plastik',
                                    26 => 'Liver powder',
                                    27 => 'Mosquito box',
                                    28 => 'Naptalen kristal / kamper',
                                    29 => 'Nuct vial Elisa',
                                    30 => 'Paper cup',
                                    31 => 'Perangkap tikus (trap tikus)',
                                    32 => 'Perlak /taplak (underpads)',
                                    33 => 'Petridish ( cawan )',
                                    34 => 'Pinset ujung runcing',
                                    35 => 'Pipet Plastik',
                                    36 => 'Refractometer',
                                    37 => 'sarung tangan medis',
                                    38 => 'Senter swat ( led tactical )',
                                    39 => 'Silika gel',
                                    40 => 'Slide box',
                                    41 => 'Slide glass prosted (dapat ditulis)',
                                    42 => 'Spidol permanen',
                                    43 => 'Termometer untuk air',
                                    44 => 'Tray plastik',
                                    45 => 'ABT (Animal Bait Trap ) / Kelambu',
                                    46 => 'Alkohol',
                                    47 => 'Kapas Alkohol',
                                    48 => 'Batang Pengaduk',
                                    49 => 'Cawan Porselen',
                                    50 => 'Corong Kaca',
                                    51 => 'Cryotube',
                                    52 => 'Erlenmeyer',
                                    53 => 'Ethanol Absolut',
                                    54 => 'Gelas Ukur',
                                    55 => 'Masker medis, masker bedah',
                                    56 => 'Masker N95',
                                    57 => 'Ovi trap/ lavi trap',
                                    58 => 'Alat pengambil sample pinjal',
                                ];

                                $questionsAG = [
                                    1 => 'Lemari pendingin vaksin (Vaccine refrigerator)',
                                    2 => 'Voltage stabilizer',
                                    3 => 'Meja peracikan',
                                    4 => 'Lemari dan rak untuk menyimpan obat',
                                    5 => 'Penanda label high alert',
                                    6 => 'Penanda label LASA',
                                    7 => 'Lemari untuk penyimpanan narkotika',
                                    8 => 'Rak tempat pengeringan alat',
                                ];

                                $questionsAH = [
                                    1 => 'Alat pemantau dan perekam suhu kontinyu 30 hari/Temperature logger',
                                    2 => 'Higro termometer',
                                    3 => 'Timbangan analitik',
                                    4 => 'Mortir',
                                    5 => 'Gelas Piala / gelas pengukur',
                                    6 => 'Vaccine carrier',
                                    7 => 'Cool Pack ( kotak dingin cair )',
                                    8 => 'Batang penduduk',
                                    9 => 'Corong',
                                    10 => 'Shaker',
                                    11 => 'Etiket',
                                    12 => 'Kertas perkamen',
                                    13 => 'Wadah pengemas untuk penyerahan obat',
                                    14 => 'Obat obatan dan vitamin',
                                    15 => 'Psikotropika dan bahan obat berbahaya lainnya',
                                    16 => 'Alat kontrasepsi',
                                    17 => 'Vaksin BCG',
                                    18 => 'Pelarut vaksin BCG',
                                    19 => 'Vaksin bOP ( Polio Tetes)',
                                    20 => 'Dropper bOPV',
                                    21 => 'Vaksin Campak Rubela ( MR )',
                                    22 => 'Pelarut vaksin campak rubela, dan japanese encephalitis (JE)',
                                    23 => 'Vaksin DPT-HB_Hib ( Pentabio)',
                                    24 => 'Vaksin HepB Uniject',
                                    25 => 'Vaksin IPV',
                                    26 => 'Vaksin japanese Encephalitis (JE)',
                                    27 => 'Vaksin PCV ( Pneumococcal Conjugate Vaccine )',
                                    28 => 'Vaksin penyakit menular lainnya ( rabies, covid-19, influenza, dll)',
                                    29 => 'Vaksin Rotarius',
                                    30 => 'Vaksin Td, DT dan HPV ( Human Papiloma Virus )',
                                    31 => 'Lembar distribusi',
                                    32 => 'Lembar penerimaan',
                                    33 => 'Lembar pengeluaran obat bebas',
                                ];

                                $questionsAI = [
                                    1 => 'Elektrokardigraf (EKG)',
                                    2 => 'Kertas EKG',
                                    3 => 'Tempat tidur periksa/examination bed',
                                    4 => 'Tiang infus standar/infusion stand',
                                    5 => 'Lampu periksa (Stand lamp)',
                                    6 => 'Meja instrumen',
                                    7 => 'X-ray viewing box',
                                    8 => 'Kursi roda standar',
                                    9 => 'Direct Current Counter Shock (DC Shock)',
                                    10 => 'Laringoskop dewasa',
                                    11 => 'Laringoskop anak',
                                    12 => 'Laringoskop neonatus bilah lurus',
                                    13 => 'Tabung oksigen 1 meterkubik',
                                    14 => 'Klep pengatur oksigen (Regulator oksigen) dengan humidifer',
                                    15 => 'Dorongan tabung oksigen dengan tali pengaman',
                                    16 => 'Brankar (stretcher, manual patient transfer device)',
                                    17 => 'Nebulizer',
                                    18 => 'Lemari alat',
                                    19 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsAJ = [
                                    1 => 'Bak instrumen tutup',
                                    2 => 'Emesis basin ( Nierbekken Kidney Bowl Manual Surgical Instrumen )',
                                    3 => 'Kom dengan tutup',
                                    4 => 'Klem kasa ( korentang ) bengkok',
                                    5 => 'Silinder korentang',
                                    6 => 'Tang tampon',
                                    7 => 'Lampu kepala',
                                    8 => 'Torniket, pembendung pembuluh darah vena / torniquet',
                                    9 => 'Pispot',
                                    10 => 'Infus set anak',
                                    11 => 'Infus set dewasa',
                                    12 => 'Kateter intravaskuler 16G',
                                    13 => 'Kateter intravaskuler 18G',
                                    14 => 'kateter intravaskuler 20G',
                                    15 => 'Kateter Intravaskuler 22G',
                                    16 => 'Kateter intravaskuler 24G',
                                    17 => 'Kateter intravaskuler 26G',
                                    18 => 'Kotak penyimpanan jarum atau pisau bekas (safety box)',
                                    19 => 'Plester dengan pad',
                                    20 => 'Plester perekat non pad',
                                    21 => 'Tromol kasa / linen',
                                    22 => 'Toples kapas / Kasa steril',
                                    23 => 'Kapas / Kapas serap medis',
                                    24 => 'Kasa hidrofil steril',
                                    25 => 'Kasa',
                                    26 => 'Gogle / medical gaggles',
                                    27 => 'Masker medis, Masker bedah',
                                    28 => 'Sarung tangan non steril',
                                    29 => 'Sarung tangan steril',
                                    30 => 'Bantal',
                                    31 => 'Sarung bantal',
                                ];

                                $questionsAK = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Gunting bedah jaringan lurus ujung tajam',
                                    3 => 'Gunting bedah jaringan lurus ujung tumpul',
                                    4 => 'Gunting bedah jaringan lengkung ujung tajam',
                                    5 => 'Gunting bedah jaringan lengkung ujung tumpul',
                                    6 => 'Gunting benang',
                                    7 => 'Gunting benang angkat jahitan',
                                    8 => 'Gunting pembalut / verband',
                                    9 => 'Klem arteri jaringan bengkok',
                                    10 => 'Klem arteri jaringan lurus',
                                    11 => 'Klem atau pemegang jarum jahit ( Mayo Hegar, Needle holder mathieu)',
                                    12 => 'Jarum dan benang jahit non traumatik, lengkung, 1/2 ligkaran penampang bulat',
                                    13 => 'Jarum dan benang jahit non traumatik, lengkung, 1/2 ligkaran penampang bulat',
                                    14 => 'Jarum dan benang jahit non traumatik, lengkung, 1/2 ligkaran penampang bulat',
                                    15 => 'Jarum dan benang jahit non traumatik, lengkung, 3/8 ligkaran penampang bulat',
                                    16 => 'Jarum jahit untuk operasi mata, 1/2 lingkaran',
                                    17 => 'Benang chromic catgut',
                                    18 => 'Benang silk',
                                    19 => 'Pinset anatomis panjang',
                                    20 => 'Pinset anatomis pendek',
                                    21 => 'Pinset bedah panjang',
                                    22 => 'Pinset bedah pendek',
                                    23 => 'Pinset epilepsi',
                                    24 => 'Pinset alat, bengkok (Remky)',
                                    25 => 'Skalpel handle',
                                    26 => 'Bisturi (Mata pisau bedah )',
                                    27 => 'Spuit irigasi',
                                    28 => 'Aqua for injection / water for injection',
                                    29 => 'Doek (Drape)',
                                    30 => 'Doek bolong ( Drape)',
                                    31 => 'Perlak penyerap',
                                    32 => 'Perban elastis',
                                    33 => 'Kom dengan tutup',
                                    34 => 'Tromol kasa / linen',
                                    35 => 'Toples kapas / Kasa steril',
                                    36 => 'Kapas / Kapas serap medis',
                                    37 => 'Kasa',
                                    38 => 'Kasa hidrofil steril',
                                    39 => 'Spuit ukuran 1 ml',
                                    40 => 'Spuit ukuran 2,5 – 3 ml',
                                    41 => 'Spuit ukuran 5 ml',
                                    42 => 'Spuit ukuran 10 ml',
                                    43 => 'Spuit ukuran 20 ml',
                                    44 => 'Spuit ukuran 30 ml',
                                    45 => 'Spuit ukuran 50 ml',
                                    46 => 'Plester dengan pad',
                                    47 => 'Plester perekat non pad',
                                    48 => 'Surgical tape',
                                    49 => 'Apron / Celemek plastik',
                                    50 => 'Masker medis, Masker bedah',
                                    51 => 'Sarung tangan non steril',
                                    52 => 'Sarung tangan steril',
                                    53 => 'Sikat tangan',
                                    54 => 'Baskam',
                                    55 => 'Alkohol',
                                    56 => 'Kapas Alkohol',
                                    57 => 'Cairan antiseptik tangan',
                                    58 => 'Cairan desinfektan atau Povidone Iodine',
                                ];

                                $questionsAL = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter anak',
                                    3 => 'Manset tensimeter bayi / neonatus',
                                    4 => 'Manset tensimeter dewasa',
                                    5 => 'Termometer digital',
                                    6 => 'Stetoskop',
                                    7 => 'Stetoskop bayi',
                                    8 => 'Stetoskop janin / Laennec ,Pinard',
                                    9 => 'Palu refleks',
                                    10 => 'Penahan lidah',
                                    11 => 'Acute Respiratory Infection (ARI) timer',
                                    12 => 'Lampu periksa dengan baterai',
                                ];

                                $questionsAM = [
                                    1 => 'Bag valve mask dengan peep untuk neonatus ( balon sungkup dengan katup',
                                    2 => 'Bag valve mask dengan sungkup katup untuk resusitasi ) untuk anak',
                                    3 => 'Bag valve mask ( tabung sungkup dengan katup untuk resusitasi ) untuk dewasa',
                                    4 => 'laringel Mask Airway (LMA)*',
                                    5 => 'Saluran udara orofaring',
                                    6 => 'Selang lambung / Nasogastric tube, NGT / Orogastric tube',
                                    7 => 'Water seal drainage / Tabung thorakostomi / Tabung WSD*',
                                    8 => 'Stilet untuk pemasangan Endotracheal Tube ( ETT)',
                                    9 => 'Endotracheal tube tanpa cuff (ETT) 2.5',
                                    10 => 'Endotracheal tube tanpa cuff (ETT) 3',
                                    11 => 'Endotracheal tube tanpa cuff (ETT) 3.5',
                                    12 => 'Endotracheal tube tanpa cuff (ETT) 4',
                                    13 => 'Endotracheal tube tanpa cuff (ETT) 6',
                                    14 => 'Endotracheal tube tanpa cuff (ETT) 7',
                                    15 => 'Endotracheal tube tanpa cuff (ETT) 8',
                                    16 => 'Kain balut segitiga ( Mitella )',
                                    17 => 'Kateter urine anak',
                                    18 => 'Kateter urine dewasa',
                                    19 => 'Kateter nelaton no 10',
                                    20 => 'Kateter nelaton no 12',
                                    21 => 'Kateter nelaton no 14',
                                    22 => 'Gel pelicin',
                                    23 => 'Penyangga leher anak',
                                    24 => 'Penyangga leher dewasa',
                                    25 => 'Spalk',
                                    26 => 'Set anafilaktik',
                                ];

                                $questionsAN = [
                                    1 => 'Timbangan bayi digital',
                                    2 => 'Alat ukur panjang badan',
                                    3 => 'Timbangan badan',
                                    4 => 'Alat ukur tinggi badan',
                                ];

                                $questionsAO = [
                                    1 => 'Amplop minimal ukuran A3',
                                    2 => 'Amplop ukuran minimal A4',
                                    3 => 'Amplop ukuran minimal11 cm x 23 cm',
                                    4 => 'Amplop ukuran minimal 11 cm x 7 cm',
                                    5 => 'Aquabides minimal 25 ml',
                                    6 => 'Celana dalam sekali pakai atau disposable',
                                    7 => 'Cotton bud',
                                    8 => 'Form alur pelayanan korban kekerasan terhadap perempuan dan anak',
                                    9 => 'Form informed consent / surat persetujuan pemeriksaan kedokteran untuk kepentingan penyedikan',
                                    10 => 'Form riwayat kasus atau hasil anamnesis',
                                    11 => 'Form tata cara pemeriksaan dan pengumpulan barang bukti kasus perkosaan',
                                    12 => 'Gunting kecil',
                                    13 => 'Gunting kuku',
                                    14 => 'Kaca objek',
                                    15 => 'Lidi kapas steril',
                                    16 => 'Kertas flip chart atau kain putih ukuran minimal 60 cm x 85 cm',
                                    17 => 'Kertas label / stiker label',
                                    18 => 'Kota kardus ukuran minimal 45 cm x 35 cm x 30 cm',
                                    19 => 'Masker medis, Masker bedah',
                                    20 => 'Plastik klip ukuran 15 cm x 10 cm',
                                    21 => 'Plastik klip ukuran 7 cm x 10 cm',
                                    22 => 'Pot spesimen urin',
                                    23 => 'Sarung tangan steril',
                                    24 => 'Sarung serit / sisir yang rapat',
                                    25 => 'Spuit ukuran 20 ml',
                                    26 => 'Spuit ukuran 5 ml',
                                    27 => 'Tusuk gigi',
                                    28 => 'Vacutainer EDTA',
                                    29 => 'Kertas flip chart atau kain putih ukuran minimal 60 cm x 42 cm',
                                ];

                                $questionsAP = [
                                    1 => 'Tempat tidur manual untuk persalinan',
                                    2 => 'Tempat tidur periksa/Examination bed',
                                    3 => 'Lampu periksa (Stand lamp)',
                                    4 => 'Meja instrumen',
                                    5 => 'Electrosurgery/Electro cauterisasi',
                                    6 => 'Thermal ablation (Cervical Cold Coagulation)',
                                    7 => 'Tongometer non kontak',
                                    8 => 'X-ray viewing box',
                                    9 => 'Tabung oksigen 1 meterkubik',
                                    10 => 'Klep pengatur oksigen (Regulator oksigen) dengan humidifer',
                                    11 => 'Dorongan tabung oksigen dengan tali pengaman',
                                    12 => 'Kanula hidung/Kanula oksigen untuk hidung',
                                    13 => 'Suction pump portable',
                                    14 => 'Kateter penghisap lendir/Mucous suction no 8',
                                    15 => 'Kateter penghisap lendir/Mucous suction no 10',
                                    16 => 'Kateter penghisap lendir/Mucous suction no 12',
                                    17 => 'Kateter penghisap lendir/Mucous suction no 14',
                                    18 => 'Kateter penghisap lendir/Mucous suction no 16',
                                    19 => 'Adaptor telinga/Suction tubes',
                                    20 => 'Kanula suction telinga (Ear Suction Cannula)',
                                    21 => 'Kanula suction hidung (Nose suction',
                                    22 => 'Alat electrodessication*',
                                    23 => 'Alat punch biopsi*',
                                    24 => 'Colposcope*',
                                    25 => 'Spatula Ayre & Aylesbury*',
                                    26 => 'Tabung EDTA*',
                                    27 => 'Vibrator cervical dilators*',
                                    28 => 'Lemari alat',
                                    29 => 'Sekat',
                                    30 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsAQ = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Klem halsted mosquito lengkung',
                                    3 => 'Klem halsted mosquito lurus',
                                    4 => 'Klem pemegang batang implan / klem U',
                                    5 => 'Kom dengan tutup',
                                    6 => 'Pinset anatomis pendek',
                                    7 => 'Skalpel handle',
                                    8 => 'Implan',
                                ];

                                $questionsAR = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Emesis basin ( Nierbekken, kidney bowl manual surgical instrumen)',
                                    3 => 'Forceps aligator AKDR',
                                    4 => 'Gunting benang',
                                    5 => 'Klem kasa ( Korentang ) bengkok',
                                    6 => 'Klem Long Kelly / Klem Fenster bengkok panjang ( Kelly placenta sponge forcep)',
                                    7 => 'Kom dengan tutup',
                                    8 => 'pengait AKDR',
                                    9 => 'Sonde uterus sims ( Penduga )',
                                    10 => 'Spekulum sims ( ukuran kecil )',
                                    11 => 'Spekulum sims (ukuran sedang )',
                                    12 => 'Spekulum sims ( ukuran besar )',
                                    13 => 'Spekulum cocor bebek grave ( ukuran kecil )',
                                    14 => 'Spekulum cocor bebek grave (ukuran sedang)',
                                    15 => 'Spekulum cocor bebek grave ( ukuran besar )',
                                    16 => 'Tenakulum schroeder',
                                    17 => 'Alat Kontrasepsi dalam rahim (AKDR)',
                                ];

                                $questionsAS = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Emesis basin ( Nierbekken, kidney bowl manual surgical instrument)',
                                    3 => 'Kotak penyimpanan jarum atau pisau bekas ( safety box)',
                                    4 => 'Spuit 0,05 cc',
                                    5 => 'Spuit 0,5 cc',
                                ];

                                $questionsAT = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Emesis basin ( Nierbekken, Kidney bowl manual surgical instrumen)',
                                    3 => 'Hooked ( Retraktor)',
                                    4 => 'Klem kasa ( Korentang ) bengkok',
                                    5 => 'Lampu kepala',
                                    6 => 'Silinder korentang',
                                    7 => 'Tang tampon',
                                    8 => 'Benang silk',
                                    9 => 'Benang chromic catgut',
                                    10 => 'Jarum dan benang jahit non traumatik, lengkung 1/2 lingkaran penampang bulat',
                                    11 => 'Jarum dan benang jahit non traumatik, lengkung 1/2 lingkaran penampang segitiga',
                                    12 => 'Jarum dan benang jahit non traumatik, lengkung 3/8 lingkaran penampang bulat',
                                    13 => 'Jarum dan benang jahit non traumatik, lengkung 3/8 lingkaran penampang segitiga',
                                    14 => 'Jarum jahit untuk operasi mata, 1/2 lingkaran',
                                    15 => 'Klem atau pemegang jarum jahit ( Mayo hegar, Needle holder mathieu)',
                                    16 => 'Gunting benang',
                                    17 => 'Bisturi ( mata pisau bedah ) besar',
                                    18 => 'Bisturi (mata pisau bedah ) kecil',
                                    19 => 'Doek (Drape)',
                                    20 => 'Doek bolong (Drape)',
                                    21 => 'Perlak penyerap',
                                    22 => 'Probe doyen lengkung / Curved doyen probe',
                                    23 => 'Kapas / Kapas serap medis',
                                    24 => 'Kom dengan tutup',
                                    25 => 'Tromol',
                                    26 => 'Toples kapas / Kasa steril',
                                    27 => 'Kasa',
                                    28 => 'Kasa hidrofil steril',
                                    29 => 'Perban elastis',
                                    30 => 'Anestesi lokal',
                                    31 => 'Aqua for injection / water for injection',
                                    32 => 'Spuit ukuran 1 ml',
                                    33 => 'Spuit ukuran 2,5 - 3 ml',
                                    34 => 'Spuit ukuran 5 ml',
                                    35 => 'Spuit ukuran 10 ml',
                                    36 => 'Spuit ukuran 20 ml',
                                    37 => 'Spuit ukuran 30 ml',
                                    38 => 'Spuit ukuran 50 ml',
                                    39 => 'Plester perekat non pad',
                                    40 => 'Plester dengan pad',
                                    41 => 'Micropore surgical tape',
                                    42 => 'Baskom',
                                    43 => 'Sikat tangan',
                                    44 => 'Goggle / medical goggles',
                                    45 => 'Apron ( celemek)',
                                    46 => 'Masker medis, masker bedah',
                                    47 => 'Sarung tangan non steril',
                                    48 => 'Sarung tangan steril',
                                    49 => 'Bantal',
                                    50 => 'Sarung bantal',
                                    51 => 'Selimut',
                                    52 => 'Alkohol',
                                    53 => 'Kapas Alkohol',
                                    54 => 'Cairan antiseptik tangan',
                                ];

                                $questionsAU = [
                                    1 => 'Bingkai uji coba untuk pemeriksaan refraksi (trial frame)',
                                    2 => 'Buku tes Ishihara',
                                    3 => 'Lensa uji coba untuk pemeriksaan refraksi/ Ophthalmic trial lens set',
                                    4 => 'Lup Binokuler (lensa pembesar) 3-5 dioptri',
                                    5 => 'Oftalmoskop',
                                    6 => 'Pinhole',
                                    7 => 'Snellen',
                                    8 => 'Spekulum mata',
                                ];

                                $questionsAV = [
                                    1 => 'Corong telinga (Spekulum telinga) kecil',
                                    2 => 'Corong telinga (Spekulum telinga) sedang',
                                    3 => 'Corong telinga (Spekulum telinga) besar',
                                    4 => 'Garputala 512 Hz',
                                    5 => 'Garputala 1024 Hz',
                                    6 => 'Garputala 2048 Hz',
                                    7 => 'Lampu kepala',
                                    8 => 'Otoendoskop',
                                ];

                                $questionsAW = [
                                    1 => 'Handle kaca laring',
                                    2 => 'Kaca laring',
                                    3 => 'Kait dan kuret serumen',
                                    4 => 'Pinset bayonet',
                                    5 => 'Pinset telinga',
                                    6 => 'Spekulum hidung',
                                    7 => 'H2O2 3% (cuci telinga)',
                                    8 => 'Spuit irigasi liang telinga',
                                ];

                                $questionsAX = [
                                    1 => 'Kateter urine anak',
                                    2 => 'Kateter urine dewasa',
                                    3 => 'Kantong urine',
                                    4 => 'Kateter Nelaton No. 10',
                                    5 => 'Kateter Nelaton No. 12',
                                    6 => 'Kateter Nelaton No. 14',
                                    7 => 'Gel pelicin',
                                    8 => 'Asam asetat 3-5%',
                                    9 => 'Asam asetat 25%',
                                    10 => 'Lidi kapas steril',
                                    11 => 'Peluit kapas',
                                    12 => 'Semprit gliserin',
                                    13 => 'Cairan infus',
                                    14 => 'Infus set anak',
                                    15 => 'Infus set dewasa',
                                    16 => 'Kateter intravaskuler 16G',
                                    17 => 'Kateter intravaskuler 14G',
                                    18 => 'Kateter intravaskuler 18G',
                                    19 => 'Kateter intravaskuler 20G',
                                    20 => 'Kateter intravaskuler 22G',
                                    21 => 'Kateter intravaskuler 24G',
                                    22 => 'Kateter intravaskuler 26G',
                                    23 => 'Plester perekat non pad',
                                    24 => 'Plester dengan pad',
                                    25 => 'Selang lambung',
                                    26 => 'Masker medis, Masker bedah',
                                    27 => 'Sarung tangan non steril',
                                    28 => 'Sarung tangan steril',
                                    29 => 'Alkohol',
                                    30 => 'Kapas alkohol',
                                    31 => 'Cairan antiseptik tangan',
                                    32 => 'Cairan desinfektan atau Povidone Iodine',
                                ];

                                $questionsAY = [
                                    1 => 'Klem fiksasi “Li”',
                                    2 => 'Klem pungi “Li”',
                                    3 => 'Klem arteri jaringan lurus',
                                    4 => 'Gunting runcing',
                                    5 => 'Mangkok antiseptik',
                                    6 => 'Doek bolong (Drape)',
                                    7 => 'Taplak alas instrumen 50x60 cm',
                                    8 => 'Sarung tangan operator & asisten',
                                    9 => 'Larutan anestesi lokal (tanpa adrenalin)',
                                    10 => 'Larutan antiseptik (tidak merangsang)',
                                    11 => 'Benang Silk',
                                    12 => 'Semprit disposible 5 cc',
                                    13 => 'Kasa hidrofil steril',
                                    14 => 'Plester obat',
                                    15 => 'Plester gulung',
                                    16 => 'Obat analgetika',
                                    17 => 'Obat dan alat untuk keadaan darurat',
                                    18 => 'Adrenalin injeksi',
                                    19 => 'Diazepam injeksi',
                                    20 => 'Kortison injeksi',
                                    21 => 'Aquabidest',
                                    22 => 'Semprit 1 cc dan 10 cc',
                                    23 => 'Infus set',
                                    24 => 'Cairan infus',
                                    25 => 'Ambubag',
                                    26 => 'Set bedah minor steril',
                                ];

                                $questionsAZ = [
                                    1 => 'Autoklaf (Sterilisator Uap Bertekanan Tinggi, Autoclave)',
                                    2 => 'Lemari alat untuk alat yang sudah steril',
                                ];

                                $questionsBA = [
                                    1 => 'Dressing forceps',
                                    2 => 'Apron/Celemek karet',
                                    3 => 'Masker medis, Masker bedah',
                                    4 => 'Duk pembungkus alat',
                                    5 => 'Ember plastik untuk merendam alat',
                                    6 => 'Larutan Klorin 0,5%',
                                    7 => 'Sarung tangan rumah tangga dari lateks',
                                    8 => 'Sikat pembersih alat',
                                    9 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsBB = [
                                    1 => 'Tempat tidur manual',
                                    2 => 'Tiang infus standar/infusion stand',
                                    3 => 'Lampu periksa (Stand lamp)',
                                    4 => 'Meja instrumen',
                                    5 => 'Kursi roda standar',
                                    6 => 'Nebulizer',
                                    7 => 'Suction pump portable',
                                    8 => 'Kateter penghisap lendir/Mucous suction',
                                    9 => 'Tabung oksigen 6 meterkubik',
                                    10 => 'Klep pengatur oksigen (Regulator oksigen) dengan humidifer',
                                    11 => 'Dorongan tabung oksigen dengan tali pengaman',
                                    12 => 'Kanula suction hidung (Nose suction cannula)',
                                ];

                                $questionsBC = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Gunting bedah jaringan lengkung ujung tajam',
                                    3 => 'Gunting bedah jaringan lengkung ujung tumpul',
                                    4 => 'Gunting bedah jaringan lurus ujung tumpul',
                                    5 => 'Gunting bedah jaringan lurus ujung tajam',
                                    6 => 'Gunting benang',
                                    7 => 'Benang chromic catgut',
                                    8 => 'Bisturi (Mata pisau bedah)',
                                    9 => 'Termometer digital',
                                    10 => 'Klem arteri jaringan bengkok',
                                    11 => 'Klem arteri jaringan lurus',
                                    12 => 'Emesis basin (Nierbekken, Kidney bowl manual surgical instrument)',
                                    13 => 'Klem atau Pemegang jarum jahit (Mayo hegar, Needle holder matheiu)',
                                    14 => 'Klem kasa (Korentang) bengkok',
                                    15 => 'Skalpel handle',
                                    16 => 'Jarum dan benang jahit non traumatik, lengkung, 1/2 lingkaran penampang bulat',
                                    17 => 'Jarum dan benang jahit non traumatik, lengkung, 1/2 lingkaran penampang segitiga',
                                    18 => 'Jarum dan benang jahit non traumatik, lengkung, 3/8 lingkaran penampang bulat',
                                    19 => 'Jarum dan benang jahit non traumatik, lengkung, 3/8 lingkaran penampang segitiga',
                                    20 => 'Kotak penyimpanan jarum atau pisau bekas (Safety box)',
                                    21 => 'Pinset anatomis panjang',
                                    22 => 'Pinset anatomis pendek',
                                    23 => 'Pinset bedah panjang',
                                    24 => 'Pinset bedah pendek',
                                    25 => 'Klem linen Backhauss',
                                    26 => 'Bag valve mask dengan peep untuk neonatus (balon sungkup dengan katup peep)',
                                    27 => 'Bag valve mask (tabung sungkup dengan katup untuk resusitasi) untuk anak',
                                    28 => 'Bag valve mask (tabung sungkup dengan katup untuk resusitasi) untuk dewasa',
                                    29 => 'Tromol kasa/linen',
                                    30 => 'Kapas/Kapas serap medis',
                                    31 => 'Kasa hidrofil steril',
                                    32 => 'Kasa non steril',
                                    33 => 'Masker medis, Masker bedah',
                                    34 => 'Pispot anak',
                                    35 => 'Pispot dewasa',
                                    36 => 'Pispot fraktur',
                                    37 => 'Pispot pria/urinal',
                                    38 => 'Torniket, Pembendung pembuluh darah vena/Tourniquet',
                                    39 => 'Alkohol',
                                    40 => 'Bantal',
                                    41 => 'Baskom',
                                    42 => 'Cairan antiseptik tangan',
                                    43 => 'Handuk Kecil',
                                    44 => 'Doek (Drape) kecil',
                                    45 => 'Doek (Drape) sedang',
                                    46 => 'Doek (Drape) besar',
                                    47 => 'Doek bolong (Drape) kecil',
                                    48 => 'Doek bolong (Drape) sedang',
                                    49 => 'Doek bolong (Drape) besar',
                                    50 => 'Handuk Bayi',
                                    51 => 'Kaca pembesar',
                                    52 => 'Kain penutup meja mayo',
                                    53 => 'Lap untuk mandi pasien',
                                    54 => 'Lemari kecil pasien',
                                    55 => 'Perlak penyerap',
                                    56 => 'Plester dengan pad',
                                    57 => 'Plester perekat non pad',
                                    58 => 'Sarung bantal',
                                    59 => 'Sarung tangan non steril',
                                    60 => 'Sarung tangan steril',
                                    61 => 'Selimut',
                                    62 => 'Selimut bayi',
                                    63 => 'Sikat tangan',
                                    64 => 'Spalk',
                                    65 => 'Sprei',
                                    66 => 'Sprei kecil',
                                    67 => 'Spuit ukuran 1 cc',
                                    68 => 'Spuit ukuran 3 cc',
                                    69 => 'Spuit ukuran 5 cc',
                                    70 => 'Spuit ukuran 10 cc',
                                    71 => 'Spuit ukuran 20 cc',
                                    72 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                    73 => 'Wing needle',
                                ];

                                $questionsBD = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter anak',
                                    3 => 'Manset tensimeter bayi/neonatus',
                                    4 => 'Manset tensimeter dewasa',
                                    5 => 'Termometer digital',
                                    6 => 'Stetoskop',
                                    7 => 'Stetoskop bayi',
                                    8 => 'Stetoskop neonatus',
                                    9 => 'Acute Respiratory Infection (ARI)',
                                    10 => 'Lampu periksa dengan baterai',
                                ];

                                $questionsBE = [
                                    1 => 'Spray Can*',
                                    2 => 'Goggle/Medical goggles',
                                    3 => 'Hazmat',
                                    4 => 'Masker medis, Masker bedah',
                                    5 => 'Sarung tangan non steril',
                                    6 => 'Sarung tangan steril/Surgical glove',
                                    7 => 'Sepatu boot',
                                    8 => 'Cairan antiseptik tangan (Hand hygiene, Handsrub antiseptic)',
                                    9 => 'Cairan desinfektan atau Povidone Iodine',
                                    10 => 'Buku pedoman PE/Buku saku tracing',
                                    11 => 'Form WASH',
                                    12 => 'Alat tulis',
                                ];

                                $questionsBF = [
                                    1 => 'Tensimeter',
                                    2 => 'Stetoskop',
                                    3 => 'Timbangan kursi roda',
                                    4 => 'Palu refleks',
                                    5 => 'Skinfold calliper',
                                    6 => 'Goniometer',
                                    7 => 'Termometer digital',
                                    8 => 'Torniket, Pembendung pembuluh darah vena/Tourniquet',
                                    9 => 'Alat ukur tinggi badan',
                                    10 => 'Cermin Sikap',
                                    11 => 'Meteran',
                                    12 => 'Snorboard',
                                    13 => 'Pulse oximetri dewasa',
                                    14 => 'Timbangan badan',
                                ];

                                $questionsBG = [
                                    1 => 'Kruk',
                                    2 => 'Tripod',
                                    3 => 'Walker Anak',
                                    4 => 'Walker Dewasa',
                                    5 => 'Kursi Roda',
                                    6 => 'Bosu/Wobble Board',
                                    7 => 'Finger Ladder',
                                    8 => 'Sand Bag',
                                    9 => 'Gym ball',
                                    10 => 'Matras',
                                    11 => 'Flash card',
                                    12 => 'Model Konsep Bentuk, Warna dan Ukuran, buah, hewan, alat transportasi, tumbuhan',
                                    13 => 'Hot/Cold Pack',
                                    14 => 'Infra red',
                                    15 => 'TENS Portable',
                                ];

                                $questionsBH = [
                                    1 => 'Emesis basin (Nierbekken, Kidney bowl manual surgical instrument)',
                                    2 => 'Kotak penyimpanan jarum atau pisau bekas (Safety box)',
                                    3 => 'Jarum Akupunktur 0.5 cun',
                                    4 => 'Jarum akupunktur 1 cun',
                                    5 => 'Jarum akupunktur 1.5 cun',
                                    6 => 'Kapas alkohol',
                                    7 => 'Elektrostimulator',
                                    8 => 'Minyak Atsiri (Essential Oil)',
                                    9 => 'Minyak zaitun (Extra virgin olive oil)',
                                    10 => 'Sarung tangan non steril',
                                    11 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsBI = [
                                    1 => 'Pompa ASI',
                                    2 => 'Alat deteksi dini perkembangan/SDIDTK',
                                    3 => 'Alat peraga cara menyusui yang benar (boneka dan fantom payudara)',
                                    4 => 'Konseling menyusui Kit (PP33 tahun 2012) (boneka, model payudara, cup feeder, gelas, NGT, Spuit 20 cc sebanyak 2 buah)',
                                    5 => 'Baju kangguru/Kain panjang',
                                    6 => 'Kain bedong',
                                    7 => 'Alat Permainan Edukatif (APE)',
                                    8 => 'Bagan dan Form HEEADSSS (Home, Education&Employement, Eating&Exercise, Activities&Peer Relationship, Drug Used, Sexuality, Suicide&Depression, Safety)',
                                    9 => 'Boneka bayi',
                                    10 => 'Boneka kespro',
                                    11 => 'Celemek kespro perempuan dan lakilaki',
                                    12 => 'Fantom panggul pria',
                                    13 => 'Fantom panggul wanita',
                                    14 => 'Gambar panggul laki-laki dan perempuan',
                                    15 => 'Gambar anatomi gigi',
                                    16 => 'Fantom gigi anak',
                                    17 => 'Fantom gigi dewasa',
                                    18 => 'Gambar anatomi mata',
                                    19 => 'Fantom mata ukuran asli',
                                    20 => 'Fantom mata ukuran besar (Fiberglass)',
                                    21 => 'Kartu catin sehat',
                                    22 => 'Kartu KB',
                                    23 => 'KLOP KB',
                                    24 => 'Food model',
                                    25 => 'Model Isi Piringku',
                                    26 => 'Home economic set (gelas ukur, termos, sendok, piring, gelas dengan penutup, panci, kompor, spuit 10 cc)',
                                    27 => 'Biblioterapi',
                                    28 => 'Papan tulis Putih',
                                    29 => 'FlipChart dan Stand',
                                    30 => 'Laptop',
                                    31 => 'Proyektor/LCD Proyektor',
                                    32 => 'Screen/Layar',
                                    33 => 'Kabel tambahan 20 meter',
                                    34 => 'Megaphone/Public address system',
                                    35 => 'Kamera',
                                    36 => 'Lemari alat',
                                    37 => 'Banner',
                                    38 => 'Brosur',
                                    39 => 'Leaflet',
                                    40 => 'Lembar balik terkait program',
                                    41 => 'Media KIE terkait program',
                                    42 => 'Buku pedoman terkait program',
                                    43 => 'Papan informasi',
                                    44 => 'Media audiovisual',
                                    45 => 'Poster',
                                    46 => 'Portable generator',
                                    47 => 'Cairan antiseptik tangan',
                                    48 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsBJ = [
                                    1 => 'Pompa ASI',
                                    2 => 'Lemari pendingin',
                                    3 => 'Sterilisator botol',
                                    4 => 'Cairan antiseptik tangan',
                                    5 => 'Cairan desinfektan atau Povidone Iodine',
                                    6 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsBK = [
                                    1 => 'Kursi gigi lapangan',
                                ];

                                $questionsBL = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter anak',
                                    3 => 'Manset tensimeter bayi/neonatus',
                                    4 => 'Manset tensimeter dewasa',
                                    5 => 'Termometer digital',
                                    6 => 'Stetoskop bayi',
                                    7 => 'Stetoskop',
                                    8 => 'Penahan lidah',
                                    9 => 'Timbangan bayi digital',
                                    10 => 'Alat ukur panjang badan',
                                    11 => 'Timbangan badan',
                                    12 => 'Alat ukur tinggi badan',
                                    13 => 'Meteran',
                                    14 => 'Lampu periksa dengan baterai',
                                    15 => 'Generator set mini',
                                    16 => 'Laptop',
                                    17 => 'LCD Projector',
                                    18 => 'Microphone tanpa kabel',
                                    19 => 'Pemutar VCD/DVD dan karaoke yang kompatibel dengan berbagai media',
                                ];

                                $questionsBM = [
                                    1 => 'Bak instrumen tertutup',
                                    2 => 'Emesis basin (Nierbekken, Kidney Bowl Manual Surgical Instrument)',
                                    3 => 'Benang Silk',
                                    4 => 'Benang chromic catgut',
                                    5 => 'Gunting bedah jaringan lengkung ujung tajam',
                                    6 => 'Gunting bedah jaringan lengkung ujung tumpul',
                                    7 => 'Gunting pembalut/Verband',
                                    8 => 'Skalpel handle',
                                    9 => 'Klem atau Pemegang jarum jahit (Mayo Hegar, Needle holder Matheiu)',
                                    10 => 'Klem kasa (Korentang) bengkok',
                                    11 => 'Silinder korentang',
                                    12 => 'Pinset anatomis Panjang',
                                    13 => 'Pinset anatomis pendek',
                                    14 => 'Kom dengan tutup',
                                    15 => 'Pen lancet',
                                    16 => 'Kotak penyimpan jarum atau pisau bekas (Safety box)',
                                    17 => 'Semprit gliserin',
                                    18 => 'Torniket, Pembendung pembuluh darah vena/Tourniquet',
                                    19 => 'Baskom',
                                    20 => 'Kain balut segitiga (Mitella)',
                                    21 => 'Kateter urine',
                                    22 => 'Lidi kapas steril',
                                    23 => 'Pot spesimen',
                                    24 => 'Spalk',
                                    25 => 'Spuit',
                                    26 => 'Tromol kasa/linen',
                                    27 => 'Toples kapas/Kasa steril',
                                    28 => 'Kapas/Kapas serap medis',
                                    29 => 'Kasa hidrofil steril',
                                    30 => 'Kasa',
                                    31 => 'Tandu Lipat',
                                    32 => 'Botol mulut lebar',
                                    33 => 'Botol mulut semprit dengan tutup ulir',
                                    34 => 'Gelas pengukur',
                                    35 => 'Apron (Celemek)',
                                    36 => 'Masker medis, Masker bedah',
                                    37 => 'Sarung tangan non steril',
                                    38 => 'Sarung tangan steril',
                                    39 => 'Alkohol',
                                    40 => 'Kapas alkohol',
                                    41 => 'Cairan desinfektan atau Povidone Iodine',
                                    42 => 'Cairan antiseptik tangan',
                                    43 => 'Mangkuk untuk larutan (Dappen glas)',
                                    44 => 'Sabun tangan atau antiseptic',
                                    45 => 'Tempat sampah tertutup yang dilengkapi dengan injakan pembuka tutup',
                                ];

                                $questionsBN = [
                                    1 => 'Batu Asah',
                                    2 => 'Double ended applier and carver',
                                    3 => 'Ekskavator berbentuk sendok ukuran kecil (Spoon Excavator Small)',
                                    4 => 'Ekskavator berbentuk sendok ukuran sedang (Spoon Excavator Medium)',
                                    5 => 'Ekskavator berbentuk sendok ukuran besar (Spoon Excavator Large)',
                                    6 => 'Enamel acces cutter',
                                    7 => 'Hatchet',
                                    8 => 'Spatula Plastik',
                                ];

                                $questionsBO = [
                                    1 => 'Bein lurus besar',
                                    2 => 'Bein lurus kecil',
                                    3 => 'Kaca mulut datar tanpa tangkai',
                                    4 => 'Pinset gigi',
                                    5 => 'Skeler standar, bentuk bulan sabit (Tipe sickle)',
                                    6 => 'Skeler standar, bentuk cangkul kanan (Tipe chisel/mesial)',
                                    7 => 'Skeler standar, bentuk cangkul kiri (Tipe chisel/distal)',
                                    8 => 'Skeler standar, bentuk tombak (Tipe hoe)',
                                    9 => 'Skeler standar, black kiri dan kanan (Tipe hoe)',
                                    10 => 'Sonde bengkok/lengkung',
                                ];

                                $questionsBP = [
                                    1 => 'Tensimeter',
                                    2 => 'Manset tensimeter anak',
                                    3 => 'Manset tensimeter dewasa',
                                    4 => 'Termometer digital',
                                    5 => 'Stetoskop',
                                    6 => 'Palu refleks',
                                    7 => 'Penahan lidah',
                                    8 => 'Timbangan badan',
                                    9 => 'Alat ukur tinggi badan',
                                    10 => 'Meteran',
                                    11 => 'Lampu Periksa dengan baterai',
                                    12 => 'Toples Kapas/Kasa Steril',
                                    13 => 'Bak instrumen tertutup',
                                    14 => 'Corong telinga (Spekulum telinga) kecil',
                                    15 => 'Corong telinga (Spekulum telinga) sedang',
                                    16 => 'Corong telinga (Spekulum telinga) besar',
                                    17 => 'Garputala 512 Hz',
                                    18 => 'Garputala 1024 Hz',
                                    19 => 'Garputala 2048 Hz',
                                    20 => 'Kait dan kuret serumen',
                                    21 => 'Pinhole',
                                    22 => 'Otoskop',
                                    23 => 'Spekulum hidung',
                                    24 => 'Lembar Snellen',
                                    25 => 'Buku tes Ishihara',
                                    26 => 'Mortir',
                                    27 => 'Buku Rapor Kesehatanku',
                                    28 => 'Kuesioner SDQ',
                                    29 => 'Tes tempat kit',
                                ];

                                $questionsBQ = [
                                    1 => 'Ekskavator berbentuk sendok ukuran kecil',
                                    2 => 'Ekskavator berbentuk sendok ukuran sedang',
                                    3 => 'Ekskavator berbentuk sendok ukuran besar',
                                    4 => 'Hatchet',
                                    5 => 'Spatula Plastik',
                                    6 => 'Batu asah',
                                    7 => 'Double ended applier and carver',
                                    8 => 'Enamel acces cutter',
                                    9 => 'Bak instrumen tertutup',
                                    10 => 'Emesis basin (Nierbekken, Kidney bowl manual surgical instrument)',
                                    11 => 'Kaca mulut datar tanpa tangkai',
                                    12 => 'Tangkai kaca mulut',
                                    13 => 'Pinset gigi',
                                    14 => 'Skeler standar, bentuk bulan sabit (Tipe sickle)',
                                    15 => 'Skeler standar, bentuk cangkul kanan (Tipe chisel/mesial)',
                                    16 => 'Skeler standar, bentuk cangkul kiri (Tipe chisel/distal)',
                                    17 => 'Skeler standar, bentuk tombak (Tipe hoe)',
                                    18 => 'Skeler standar, bentuk black kiri dan kanan',
                                    19 => 'Sonde bengkok/lengkung',
                                    20 => 'Sonde lurus',
                                    21 => 'Fantom gigi anak',
                                    22 => 'Fantom gigi dewasa',
                                    23 => 'Gambar anatomi gigi',
                                    24 => 'Mangkuk untuk larutan (Dappen glas)',
                                    25 => 'Tas tempat kit',
                                ];

                                $questionsBR = [
                                    1 => 'Benang wol merah',
                                    2 => 'Bola sepak',
                                    3 => 'Bola tenis',
                                    4 => 'Boneka plastik berbaju',
                                    5 => 'Botol ulir',
                                    6 => 'Cangkir plastik',
                                    7 => 'Kartu bergambar MDF',
                                    8 => 'Kartu E 6/12 ukuran huruf E 17,6 mm, 16,8 mm, 3,52 mm',
                                    9 => 'Kartu E 6/60 ukuran huruf E 88 mm, 84 mm, 17,6 mm',
                                    10 => 'Kartu warna MDF',
                                    11 => 'Kertas gambar HVS',
                                    12 => 'Kismis/butiran kacang/uang logam kecil, atau benda kecil lainnya',
                                    13 => 'Kubus ukuran 2,5×2,5×2,5 cm berwarna (kuning, hijau, putih, biru dan merah)',
                                    14 => 'Lonceng warna bertangkai',
                                    15 => 'Pensil warna',
                                    16 => 'Rattles atau kerincingan',
                                    17 => 'Sapu tangan',
                                    18 => 'Senter',
                                    19 => 'Tas tempat kit',
                                ];

                                $questionsBSUmum = [
                                    1 => 'Puskesmas sudah tidak menggunakan alat kesehatan yang mengandung air raksa (Hg) untuk tensimeter, termometer, amalgam gigi.',
                                    2 => 'Puskesmas menggunakan alat kesehatan yang mempunyai izin edar.',
                                    3 => 'Alat kesehatan Puskesmas yang telah selesai digunakan diletakan pada tempatnya dalam kondisi rapi dan bersih.',
                                    4 => 'Puskesmas telah menggunakan alat kesehatan produk dalam negeri.',
                                ];
                                $questionsBSAspak = [
                                    1 => 'Melaksanakan pengisian dan update berkala Aplikasi Sarana, Prasarana, dan Peralatan Kesehatan (ASPAK).',
                                    2 => 'Jika Ya, Berapa pemenuhan Standar ASPAK  ',
                                ];
                            @endphp

                            <h5 class="section-title">1. Ruang Pelayanan Kesehatan Ibu</h5>
                            <h5 class="section-title">A. Alat Tunggal</h5>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:70px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th style="width:360px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($questionsA as $no => $text)
                                        @php
                                            $field = 'peralatan_q'.$no;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                                @error($field)
                                                <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">B. Set Pemeriksaan Umum (Kesehatan Ibu)</h5>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:70px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th style="width:360px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($questionsB as $no => $text)
                                        @php
                                            $index = $no + 11;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                                @error($field)
                                                <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">C. Set Antropometri Ibu</h5>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:70px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th style="width:360px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($questionsC as $no => $text)
                                        @php
                                            $index = $no + 39;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                                @error($field)
                                                <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">2. Ruang Pelayanan Kesehatan Anak dan Remaja</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:70px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th style="width:360px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($questionsD as $no => $text)
                                        @php
                                            $index = $no + 43;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                                @error($field)
                                                <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Pemeriksaan Umum (Kesehatan Anak dan Remaja)</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:70px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th style="width:360px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($questionsE as $no => $text)
                                        @php
                                            $index = $no + 49;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                                @error($field)
                                                <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Set Antropometri Anak dan Remaja</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:70px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th style="width:360px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($questionsF as $no => $text)
                                        @php
                                            $index = $no + 78;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                                @error($field)
                                                <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">II. Ruang Persalinan</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:70px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th style="width:360px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($questionsG as $no => $text)
                                        @php
                                            $index = $no + 83;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                                @error($field)
                                                <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Persalinan</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:70px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th style="width:360px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($questionsH as $no => $text)
                                        @php
                                            $index = $no + 102;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                                @error($field)
                                                <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Set Pemeriksaan di Ruang Persalinan</h6>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsI as $no => $text)
                                        @php $index = $no + 177; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">D. Set Antropometri di Ruang Persalinan</h6>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsJ as $no => $text)
                                        @php $index = $no + 183; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">E. Set Kegawatdaruratan Maternal dan Neonatal</h6>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsK as $no => $text)
                                        @php $index = $no + 186; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">F. Set Akses Umbilical Emergency</h6>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsL as $no => $text)
                                        @php $index = $no + 211; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">G. Set Alat Kontrasepsi Dalam Rahim (AKDR) Pasca Plasenta</h6>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsM as $no => $text)
                                        @php $index = $no + 224; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">III. Ruang Rawat Pasca Persalinan</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsN as $no => $text)
                                        @php $index = $no + 238; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Pemeriksaan di Ruang Pasca Persalinan</h6>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsO as $no => $text)
                                        @php $index = $no + 248; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Set Tindakan Pasca Persalinan</h6>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsP as $no => $text)
                                        @php $index = $no + 258; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title"> IV. Ruang Klaster Pelayanan Kesehatan usia Dewasa dan Lanjut Usia</h5>
                            <h6 class="section-subtitle">1. Ruang Skrining</h6>
                            <h6 class="section-subtitle">A. Set Skrining Dewasa dan Lanjut Usia</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsQ as $no => $text)
                                        @php $index = $no + 299; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">2. Ruang Pemeriksaan</h6>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsR as $no => $text)
                                        @php $index = $no + 321; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Pemeriksaan Umum di Ruang Pelayanan Dewasa dan Lanjut Usia</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsS as $no => $text)
                                        @php $index = $no + 327; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">V. Ruang Infeksius</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsT as $no => $text)
                                        @php $index = $no + 350; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Antropometri</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsU as $no => $text)
                                        @php $index = $no + 357; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Set Pemeriksaan Umum Ruang Infeksius</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsV as $no => $text)
                                        @php $index = $no + 360; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">VI.Ruang Pelayanan Kesehatan Gigi dan Mulut</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsW as $no => $text)
                                        @php $index = $no + 392; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Pemeriksaan Gigi 1 (Atraumatic Restorative Treatment/ART)</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsX as $no => $text)
                                        @php $index = $no + 398; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Set Pemeriksaan Gigi 2</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsY as $no => $text)
                                        @php $index = $no + 415; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">D. Set Perawatan Gigi</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsZ as $no => $text)
                                        @php $index = $no + 426; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">E. Set Tang Gigi Anak</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAA as $no => $text)
                                        @php $index = $no + 467; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">F. Set Tang Gigi Dewasa</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAB as $no => $text)
                                        @php $index = $no + 474; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">3. Ruang Laboratorium</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAC as $no => $text)
                                        @php $index = $no + 485; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Laboratorium</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAD as $no => $text)
                                        @php $index = $no + 497; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Sanitarian Kit</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAE as $no => $text)
                                        @php $index = $no + 561; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">D. Entomologi Kit</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAF as $no => $text)
                                        @php $index = $no + 609; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">4. Ruang Farmasi</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAG as $no => $text)
                                        @php $index = $no + 667; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Farmasi</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAH as $no => $text)
                                        @php $index = $no + 675; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">IX. Ruang Gawat Darurat</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAI as $no => $text)
                                        @php $index = $no + 708; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Tindakan Medis</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAJ as $no => $text)
                                        @php $index = $no + 727; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Set Tindakan Minor Surgery di Ruang Gawat Darurat</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAK as $no => $text)
                                        @php $index = $no + 758; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">D. Set Pemeriksaan Umum</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAL as $no => $text)
                                        @php $index = $no + 816; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">E. Set Emergency</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAM as $no => $text)
                                        @php
                                            $index = $no + 828;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                            $peralatanRiLocked = !$isRawatInapPeralatan && in_array($index, $peralatanRawatInapOnlyIndexes, true);
                                        @endphp
                                        <tr id="peralatan-q-{{ (int) substr($field, 11) }}" class="{{ $peralatanRiLocked ? 'peralatan-rawat-inap-only' : '' }} perizinan-jump-scroll">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val, 'disabled' => $peralatanRiLocked])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">F. Set Antropometri di Ruang Gawat Darurat</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAN as $no => $text)
                                        @php $index = $no + 854; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">G. Rape Kit</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAO as $no => $text)
                                        @php $index = $no + 858; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">5. Ruang Tindakan</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAP as $no => $text)
                                        @php
                                            $index = $no + 888;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                            $peralatanRiLocked = !$isRawatInapPeralatan && in_array($index, $peralatanRawatInapOnlyIndexes, true);
                                        @endphp
                                        <tr id="peralatan-q-{{ (int) substr($field, 11) }}" class="{{ $peralatanRiLocked ? 'peralatan-rawat-inap-only' : '' }} perizinan-jump-scroll">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val, 'disabled' => $peralatanRiLocked])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Implan</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAQ as $no => $text)
                                        @php $index = $no + 918; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Set Alat Kontrasepsi Dalam Rahim (AKDR)</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAR as $no => $text)
                                        @php $index = $no + 926; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">D. Set Imunisasi</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAS as $no => $text)
                                        @php $index = $no + 943; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">E. Set Tindakan Untuk Merawat Luka</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAT as $no => $text)
                                        @php $index = $no + 949; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">F. Set Gangguan Indera Penglihatan</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAU as $no => $text)
                                        @php $index = $no + 1003; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">G. Set Gangguan Indera Pendengaran</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAV as $no => $text)
                                        @php $index = $no + 1011; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">H. Set Pemeriksaan THT</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAW as $no => $text)
                                        @php $index = $no + 1019; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">I. Set Tindakan Lainnya</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAX as $no => $text)
                                        @php $index = $no + 1027; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">J. Set Vasektomi Tanpa Pisau (VTP)</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAY as $no => $text)
                                        @php $index = $no + 1059; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">6. Ruang Sterilisasi</h5>
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsAZ as $no => $text)
                                        @php $index = $no + 1085; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Sterilisasi</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBA as $no => $text)
                                        @php $index = $no + 1087; $field = 'peralatan_q'.$index; $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">7. Ruang Rawat Inap*</h5>
                            @if(!$isRawatInapPeralatan)
                                <div class="alert alert-light border py-2 px-3 small my-2">
                                    <span class="badge badge-secondary mr-1">N/A</span> Peralatan di Ruang Rawat Inap dinonaktifkan untuk Puskesmas Non Rawat Inap dan tidak dihitung dalam penilaian.
                                </div>
                            @endif
                            <h6 class="section-subtitle">A. Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBB as $no => $text)
                                        @php
                                            $index = $no + 1096;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                            $peralatanRiLocked = !$isRawatInapPeralatan && in_array($index, $peralatanRawatInapOnlyIndexes, true);
                                        @endphp
                                        <tr class="perizinan-jump-scroll {{ $peralatanRiLocked ? 'peralatan-rawat-inap-only' : '' }}" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">
                                                {{$text}}<span class="text-danger">*</span>
                                                @if($peralatanRiLocked)
                                                    <span class="badge badge-secondary ml-2">N/A (Non Rawat Inap)</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val, 'disabled' => $peralatanRiLocked])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Kegawatdaruratan</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBC as $no => $text)
                                        @php
                                            $index = $no + 1108;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, $answersMap[(int) substr($field, strlen('peralatan_q'))] ?? null);
                                            $peralatanRiLocked = !$isRawatInapPeralatan && in_array($index, $peralatanRawatInapOnlyIndexes, true);
                                        @endphp
                                        <tr class="perizinan-jump-scroll {{ $peralatanRiLocked ? 'peralatan-rawat-inap-only' : '' }}" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">
                                                {{$text}}<span class="text-danger">*</span>
                                                @if($peralatanRiLocked)
                                                    <span class="badge badge-secondary ml-2">N/A (Non Rawat Inap)</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val, 'disabled' => $peralatanRiLocked])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Set Pemeriksaan</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBD as $no => $text)
                                        @php
                                            $index = $no + 1181;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null);
                                            $peralatanRiLocked = !$isRawatInapPeralatan && in_array($index, $peralatanRawatInapOnlyIndexes, true);
                                        @endphp
                                        <tr class="perizinan-jump-scroll {{ $peralatanRiLocked ? 'peralatan-rawat-inap-only' : '' }}" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td>
                                            <td class="text-left">
                                                {{$text}}<span class="text-danger">*</span>
                                                @if($peralatanRiLocked)
                                                    <span class="badge badge-secondary ml-2">N/A (Non Rawat Inap)</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val, 'disabled' => $peralatanRiLocked])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">8. Ruang Klaster Penanggulangan Penyakit Menular</h5>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBE as $no => $text)
                                        @php
                                            $index = $no + 1191;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null);
                                            $peralatanRiLocked = !$isRawatInapPeralatan && in_array($index, $peralatanRawatInapOnlyIndexes, true);
                                        @endphp
                                        <tr id="peralatan-q-{{ (int) substr($field, 11) }}" class="{{ $peralatanRiLocked ? 'peralatan-rawat-inap-only' : '' }} perizinan-jump-scroll">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val, 'disabled' => $peralatanRiLocked])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">9. Ruang Fisioterapi**</h5>
                            <h6 class="section-subtitle">A. Set Pengkajian Fisik Dasar Penyandang Disabilitas</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBF as $no => $text)
                                        @php $index = $no + 1203; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Set Terapi Latih/Modalitas Penyandang Disabilitas</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBG as $no => $text)
                                        @php $index = $no + 1217; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">10. Ruang Pelayanan Kesehatan Tradisional**</h5>
                            <h6 class="section-subtitle">A. Set Kesehatan Tradisional</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBH as $no => $text)
                                        @php $index = $no + 1232; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">11. Ruang Komunikasi, Informasi dan Edukasi (KIE)</h5>
                            <h6 class="section-subtitle">A. Set KIE</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBI as $no => $text)
                                        @php $index = $no + 1243; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">12. Ruang ASI / Laktasi</h5>
                            <h6 class="section-subtitle">A. Set ASI</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBJ as $no => $text)
                                        @php $index = $no + 1291; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">13. Luar Gedung</h5>
                            <h6 class="section-subtitle">A. Kit Puskesmas Keliling</h6>
                            <h6 class="section-subtitle">Alat Tunggal</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBK as $no => $text)
                                        @php $index = $no + 1297; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">Set Pemeriksaan Luar Gedung</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBL as $no => $text)
                                        @php $index = $no + 1298; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">Set Kegawatdaruratan Luar Gedung</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBM as $no => $text)
                                        @php $index = $no + 1318; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">Set Peralatan Gigi dan Mulut di Luar Gedung</h6>
                            <h6 class="section-subtitle">1. Atraumatic Restorative Treatment (ART)</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBN as $no => $text)
                                        @php $index = $no + 1363; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">2. Pembersihan karang gigi (Scaling)</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBO as $no => $text)
                                        @php $index = $no + 1371; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">B. Kit Usaha Kesehatan Sekolah (UKS)</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBP as $no => $text)
                                        @php $index = $no + 1381; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">C. Kit Usaha Kesehatan Gigi Sekolah (UKGS)</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBQ as $no => $text)
                                        @php $index = $no + 1410; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">D. Kit Stimulasi Deteksi dan Intervensi Dini Tumbuh Kembang (SDIDTK)</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBR as $no => $text)
                                        @php $index = $no + 1435; $field = 'peralatan_q'.$index; $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null); @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @include('admin.dinkes.main.perizinan.partials.peralatan-tiga-aspek-radios', ['field' => $field, 'val' => $val])
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="table-responsive mt-4">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBSUmum as $no => $text)
                                        @php
                                            $index = $no + 1454;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center flex-wrap">
                                                    <div class="custom-control custom-radio mr-3">
                                                        <input type="radio" id="{{$field}}_1" name="{{$field}}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="{{$field}}_1">Ya</label>
                                                    </div>
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="{{$field}}_3" name="{{$field}}" value="3" class="custom-control-input" {{ ($val === 3 || $val === '3') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="{{$field}}_3">Tidak</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="section-subtitle mt-4">III.F PENGISIAN ASPAK</h6>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center"><tr><th style="width:70px;">No</th><th class="text-left">Pernyataan</th><th style="width:360px;">Self Assessment Puskesmas</th></tr></thead>
                                    <tbody>
                                    @foreach($questionsBSAspak as $no => $text)
                                        @php
                                            // No. tampilan 1–2 → field q1459 / q1460 (satu blok dengan BS Umum 1–4 di q1455–q1458)
                                            $index = 1458 + (int) $no;
                                            $field = 'peralatan_q'.$index;
                                            $val = old($field, isset($answersMap[$index]) ? $answersMap[$index] : null);
                                        @endphp
                                        <tr class="perizinan-jump-scroll" id="peralatan-q-{{ (int) substr($field, 11) }}">
                                            <td class="text-center">{{$no}}</td><td class="text-left">{{$text}}</td>
                                            <td class="text-center">
                                                @if($no === 2)
                                                    @include('admin.dinkes.main.perizinan.partials.peralatan-pemenuhan-aspek-radios', ['field' => $field, 'val' => $val])
                                                @else
                                                    <div class="d-flex justify-content-center flex-wrap">
                                                        <div class="custom-control custom-radio mr-3">
                                                            <input type="radio" id="{{$field}}_1" name="{{$field}}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="{{$field}}_1">Ya</label>
                                                        </div>
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio" id="{{$field}}_3" name="{{$field}}" value="3" class="custom-control-input" {{ ($val === 3 || $val === '3') ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="{{$field}}_3">Tidak</label>
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-end flex-wrap instrumen4-form-actions">
                                <button type="submit" class="btn btn-instrumen3-foot">Simpan</button>
                                @if(!empty($instrument4Complete))
                                    <a href="{{ route('admin.main.perizinan.self-assessment.instrumen5.view', $identity->id) }}"
                                       class="btn btn-instrumen3-foot ml-2">
                                        Lanjut
                                    </a>
                                @else
                                    <span class="btn btn-secondary ml-2 disabled"
                                          style="opacity:0.65;cursor:not-allowed;"
                                          title="Setelah semua butir yang berlaku terisi dan disimpan, tombol «Lanjut» akan tampil menggantikan tombol ini.">
                                        Selesai
                                    </span>
                                @endif
                            </div>
                            @if(empty($instrument4Complete))
                                <p class="small text-muted text-right mt-2 mb-0" style="max-width: 40rem; margin-left: auto;">
                                    Tombol abu-abu di atas hanya penanda: tidak membuka halaman baru. Lengkapi semua butir → <strong>Simpan</strong> → tombol <strong>Lanjut</strong> akan menggantikannya.
                                </p>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('form-instrumen4');
            if (!form) return;

            (function assignPeralatanRowAnchors() {
                form.querySelectorAll('input[type="radio"][name^="peralatan_q"]').forEach(function (inp) {
                    var m = inp.name.match(/^peralatan_q(\d+)$/);
                    if (!m) return;
                    var tr = inp.closest('tr');
                    if (!tr || tr.id) return;
                    tr.id = 'peralatan-q-' + m[1];
                    tr.classList.add('perizinan-jump-scroll');
                });
            })();

            var isRawatInapPeralatan = @json((bool) $isRawatInapPeralatan);

            var ASPAK_Q1 = 'peralatan_q1459';
            var ASPAK_Q2 = 'peralatan_q1460';

            function lockPeralatanRawatInapOnly() {
                if (isRawatInapPeralatan) return;
                form.querySelectorAll('tr.peralatan-rawat-inap-only input[type="radio"]').forEach(function (inp) {
                    inp.disabled = true;
                });
            }

            function syncAspakNo2() {
                var q2Inputs = form.querySelectorAll('input[type="radio"][name="' + ASPAK_Q2 + '"]');
                var checked1 = form.querySelector('input[type="radio"][name="' + ASPAK_Q1 + '"]:checked');
                var v1 = checked1 ? checked1.value : null;
                var enable2 = v1 === '1';

                q2Inputs.forEach(function (r) {
                    r.disabled = !enable2;
                    if (!enable2) {
                        r.checked = false;
                    }
                });
            }

            form.querySelectorAll('input[type="radio"][name="' + ASPAK_Q1 + '"]').forEach(function (el) {
                el.addEventListener('change', syncAspakNo2);
            });
            syncAspakNo2();

            var controls = form.querySelectorAll('input, select, textarea, button[type="submit"], input[type="submit"]');

            function setViewMode(disabled) {
                controls.forEach(function (el) {
                    if (el.type === 'hidden') return;
                    el.disabled = disabled;
                });
            }

            function prepareInstrument4ForSave() {
                setViewMode(false);
                syncAspakNo2();
                lockPeralatanRawatInapOnly();
            }

            /*
             * Input disabled tidak ikut POST — backend merge jadi kosong dan menghapus semua jawaban.
             * Wajib aktifkan dulu. Jawaban dikumpulkan ke satu JSON (hindari max_input_vars ~1000 untuk ~1460 radio),
             * lalu radio dinonaktifkan agar tidak ikut POST, submit native (tidak memicu event submit lagi).
             */
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                prepareInstrument4ForSave();
                var bulk = {};
                form.querySelectorAll('input[type="radio"][name^="peralatan_q"]:checked').forEach(function (inp) {
                    var m = inp.name.match(/^peralatan_q(\d+)$/);
                    if (m) {
                        bulk[m[1]] = parseInt(inp.value, 10);
                    }
                });
                var jsonEl = document.getElementById('peralatan_answers_json');
                if (jsonEl) {
                    jsonEl.value = JSON.stringify(bulk);
                }
                form.querySelectorAll('input[type="radio"][name^="peralatan_q"]').forEach(function (r) {
                    r.disabled = true;
                });
                HTMLFormElement.prototype.submit.call(form);
            });

            var editBtn = document.getElementById('btn-edit-instrumen4');
            if (editBtn) {
                editBtn.addEventListener('click', function () {
                    setViewMode(false);
                    syncAspakNo2();
                    lockPeralatanRawatInapOnly();
                    form.scrollIntoView({behavior: 'smooth'});
                });
            }

            lockPeralatanRawatInapOnly();

            @if($instrument4 && $instrument4Complete)
            setViewMode(true);
            @endif
        });
    </script>
    @if(!empty($peralatanJumpLinks ?? []))
        @include('admin.dinkes.main.perizinan.partials.perizinan-missing-butir-jump-script', ['formId' => 'form-instrumen4'])
    @endif
@endsection
