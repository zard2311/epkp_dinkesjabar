@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">{{$title}}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Self Assessment - Instrumen 2</li>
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
                                <h3 class="mb-0">{{$title}} - (Bangunan Puskesmas)</h3>
                                <small class="mb-0">Puskesmas: {{$identity->nama_puskesmas}} (Tahun {{$identity->year}})</small>
                            </div>
                            <div class="col text-right">
                                <a href="{{ route('admin.main.perizinan.self-assessment', $identity->id) }}" class="btn btn-sm btn-outline-secondary shadow-sm mr-2">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                                <button type="button" id="btn-edit-instrumen2" class="btn btn-sm btn-outline-secondary shadow-sm">
                                    <i class="fas fa-pen mr-1"></i> Edit Jawaban
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        {{-- Biru + bold: hanya soal induk yg punya turunan (40/41/42 + klaster 41.b/c/m). Soal tunggal 1–39 putih, normal. --}}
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

                            .bangunan-hierarchy-table tbody tr td { vertical-align: middle; }
                            .bangunan-hierarchy-table thead th {
                                font-size: 0.8125rem;
                            }
                            .bangunan-hierarchy-table tbody tr td:nth-child(1),
                            .bangunan-hierarchy-table tbody tr td:nth-child(2) {
                                font-size: 0.8125rem;
                                font-weight: 400;
                                color: #525f7f;
                            }
                            .bangunan-hierarchy-table tbody tr td:nth-child(3) .custom-control-label {
                                font-size: 0.8125rem;
                            }
                            .bangunan-hierarchy-table tbody tr.bangunan-l-parent td,
                            .bangunan-hierarchy-table tbody tr.bangunan-l-cluster td {
                                background-color: #EBF2FF;
                            }
                            .bangunan-hierarchy-table tbody tr.bangunan-l-parent td:nth-child(1),
                            .bangunan-hierarchy-table tbody tr.bangunan-l-parent td:nth-child(2),
                            .bangunan-hierarchy-table tbody tr.bangunan-l-cluster td:nth-child(1),
                            .bangunan-hierarchy-table tbody tr.bangunan-l-cluster td:nth-child(2) {
                                font-weight: 700;
                                text-transform: uppercase;
                                letter-spacing: 0.02em;
                            }
                            /* Turunan (40.a, 41.m.1, dll.): kolom Pernyataan sejajar induk, tanpa indent tambahan */
                            .bangunan-rs-header-minimal {
                                color: #32325d;
                            }
                            .bangunan-rs-header-minimal .bangunan-rs-val {
                                font-size: 1.125rem;
                                font-weight: 600;
                                color: #32325d;
                            }
                            tr.bangunan-rawat-inap-only td {
                                opacity: 0.95;
                            }
                            tr.bangunan-rawat-inap-only input:disabled + label {
                                cursor: not-allowed;
                                color: #8898aa;
                            }
                            .perizinan-row-negatif {
                                background-color: #fffdf5 !important;
                                border-left: 4px solid #f6c23e !important;
                                transition: background-color 0.2s ease;
                            }
                            .perizinan-row-negatif:hover {
                                background-color: #fef8e2 !important;
                            }
                            .badge-negatif {
                                background-color: #ffeeba;
                                color: #856404;
                                border: 1px solid #ffd875;
                                font-size: 0.72rem;
                                font-weight: 700;
                                padding: 0.2rem 0.5rem;
                                border-radius: 4px;
                                display: inline-flex;
                                align-items: center;
                                box-shadow: 0 1px 2px rgba(0,0,0,0.05);
                            }
                        </style>

                        @php
                            $pctRing = $instrument2 && $instrument2->bangunan_persentase !== null
                                ? (float) $instrument2->bangunan_persentase
                                : null;
                            $memenuhi2 = $instrument2 ? (int) $instrument2->bangunan_total_ya : 0;
                            $terisi2 = $instrument2 ? (int) $instrument2->bangunan_total_terisi : 0;
                            $isRawatInapBangunan = $instrument1 && (int) ($instrument1->kategori_pelayanan ?? 0) === 2;
                        @endphp

                        @if($instrument2)
                            <div class="alert alert-perizinan-saved mb-3 py-2 px-3 shadow-sm d-flex align-items-start small">
                                <i class="fas fa-check-circle mr-2 mt-1" style="font-size: 1em;"></i>
                                <span class="mb-0">
                                    Instrumen 2 sudah tersimpan. Untuk mengubah jawaban, klik <strong>Edit Jawaban</strong> lalu <strong>Simpan</strong>.
                                </span>
                            </div>
                        @endif

                        @if(!$isRawatInapBangunan)
                            <div class="alert alert-light border mb-3 py-2 px-3 small">
                                Butir bertanda <strong>*</strong> hanya wajib diisi untuk Puskesmas Rawat Inap. Untuk Puskesmas Non Rawat Inap baris tersebut dinonaktifkan dan tidak dihitung dalam skor.
                            </div>
                        @endif

                        <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-start mb-2">
                            <h4 class="mb-2 mb-lg-0">III.C BANGUNAN PUSKESMAS</h4>
                            <div class="d-flex flex-wrap justify-content-lg-end bangunan-rs-header-minimal ml-lg-3">
                                <div class="text-left text-lg-right mr-4 mb-2 mb-lg-0">
                                    <div class="small mb-0 d-flex align-items-center justify-content-lg-end">
                                        <span>Memenuhi</span>
                                        <i class="fas fa-chart-line ml-2 text-success" style="font-size: 0.7rem; opacity: 0.9;" title="Jumlah butir yang memenuhi (jawaban Ya/Ada)"></i>
                                    </div>
                                    <div class="bangunan-rs-val">{{ $memenuhi2 }}</div>
                                </div>
                                <div class="text-left text-lg-right mr-4 mb-2 mb-lg-0">
                                    <div class="small mb-0 d-flex align-items-center justify-content-lg-end">
                                        <span>Data terisi</span>
                                        <i class="fas fa-clipboard-list ml-2 text-success" style="font-size: 0.7rem; opacity: 0.9;" title="Jumlah butir yang sudah dijawab"></i>
                                    </div>
                                    <div class="bangunan-rs-val">{{ $terisi2 }}</div>
                                </div>
                                <div class="text-left text-lg-right mb-2 mb-lg-0">
                                    <div class="small mb-0 d-flex align-items-center justify-content-lg-end">
                                        <span>Hasil akhir</span>
                                        <i class="fas fa-percent ml-2 text-success" style="font-size: 0.7rem; opacity: 0.9;" title="Memenuhi ÷ Data terisi × 100%"></i>
                                    </div>
                                    <div class="bangunan-rs-val">{{ number_format($pctRing !== null ? $pctRing : 0, 2, ',', '.') }}%</div>
                                </div>
                            </div>
                        </div>

                        <form id="form-instrumen2" action="{{ route('admin.main.perizinan.self-assessment.instrumen2.store', $identity->id) }}" method="post">
                            @csrf

                            @php
                                $bangunanQuestions = [
                                    1 => 'Koefisien Dasar Bangunan (KDB) Puskesmas maksimal 60%',
                                    2 => 'Koefisien Lantai Bangunan (KLB) Puskesmas maksimal 1,8%',
                                    3 => 'Koefisien Daerah Hijau (KDH) Puskesmas minimal 15%',
                                    4 => 'Tata letak ruang pelayanan pada bangunan Puskesmas diatur berdasarkan zona privasi kegiatan dan zona infeksius atau zona non infeksius serta zona pelayanan',
                                    5 => 'Pencahayaan dan penghawaan Puskesmas nyaman dan aman di semua bagian',
                                    6 => 'Lebar koridor Puskesmas minimal 2,4 meter, rapi dan bersih',
                                    7 => 'Tinggi langit-langit Puskesmas minimal 2,8 meter, rapi dan bersih',
                                    8 => 'Bila antar bangunan/ruangan di dalam Puskesmas menggunakan RAM, kemiringan tidak melebihi 7o',
                                    9 => 'Bangunan Puskesmas permanen, rapi, bersih, tidak pengap dan tidak berbau',
                                    10 => 'Lambang Puskesmas sesuai dengan Permenkes yang mengatur tentang penyelenggaraan Puskesmas dalam kondisi baik, rapi dan bersih',
                                    11 => 'Lambang Puskesmas diletakkan di depan bangunan yang mudah terlihat dari jarak jauh',
                                    12 => 'Papan nama Puskesmas dalam kondisi baik, rapi dan bersih',
                                    13 => 'Posisi bangunan terpisah dari bangunan lain',
                                    14 => 'Atap Puskesmas kuat, tidak bocor, tahan lama, dalam kondisi baik, rapi dan bersih',
                                    15 => 'Langit-langit Puskesmas kuat, berwarna terang, tidak menyebabkan silau, dalam kondisi baik, rapi dan bersih',
                                    16 => 'Material dinding Puskesmas keras, rata, tidak berpori, tidak menyebabkan silau, kedap air, dan dalam kondisi baik, rapi dan bersih',
                                    17 => 'Dinding KM/WC Puskesmas kedap air, dilapisi keramik minimal setinggi 150 cm dan dalam kondisi baik, rapi dan bersih',
                                    18 => 'Dinding laboratorium Puskesmas tahan bahan kimia, tidak berpori, dan dalam kondisi baik, rapi dan bersih',
                                    19 => 'Material lantai Puskesmas kuat, kedap air, permukaan rata, tidak licin, berwarna terang, dan dalam kondisi baik, rapi dan bersih',
                                    20 => 'Lantai KM/WC Puskesmas dari bahan yang tidak licin, air buangan tidak menggenang, dan dalam kondisi baik, rapi dan bersih',
                                    21 => 'Lebar bukaan pintu utama Puskesmas minimal 120 cm dan dalam kondisi baik, rapi dan bersih',
                                    22 => 'Lebar bukaan pintu ruang gawat darurat Puskesmas minimal 120 cm dan dalam kondisi baik, rapi dan bersih',
                                    23 => 'Pintu KM/WC pasien terbuka keluar dan lebar daun pintu minimal 90 cm serta mudah untuk dibuka dan ditutup serta dalam kondisi baik, rapi dan bersih',
                                    24 => 'Material pintu untuk KM/WC kedap air',
                                    25 => 'Mempunyai KM/WC untuk penyandang disabilitas dilengkapi dengan handrail yang memiliki posisi dan ketinggian disesuaikan dengan pengguna kursi roda dan penyandang disabilitas lain dan simbol penyandang disabilitas dalam kondisi baik, rapi dan bersih',
                                    26 => 'Halaman Puskesmas tidak banjir/ tergenang air saat hujan, dalam kondisi baik, rapi dan bersih',
                                    27 => 'Tersedia drainase yang baik sehingga tidak membuat banjir saat hujan turun',
                                    28 => 'Kursi ruang tunggu cukup/memadai untuk jumlah pasien yang datang, tidak sempit dan tidak mengganggu alur pelayanan/koridor serta rapi dan bersih',
                                    29 => 'Meubelar Puskesmas dalam kondisi baik, rapi dan bersih',
                                    30 => 'Terdapat tempat poster penyuluhan yang rapi dan tertata di bangunan Puskesmas',
                                    31 => 'Terdapat tempat khusus pemasangan spanduk atau baliho penyuluhan yang rapi dan di halaman Puskesmas',
                                    32 => 'Terdapat taman obat yang tertata rapi di area Puskesmas',
                                    33 => 'Puskesmas bebas dari asap rokok',
                                    34 => 'Semua ruang Puskesmas bebas dari tanda keberadaan kecoa',
                                    35 => 'Semua ruang Puskesmas bebas dari tanda keberadaan tikus',
                                    36 => 'Semua ruang Puskesmas bebas dari kucing',
                                    37 => 'Angka Bebas Jentik 100%',
                                    38 => 'Angka rata-rata populasi lalat < 2 ekor',
                                    39 => 'Terdapat Kartu Inventaris Ruangan (KIR) pada setiap ruangan Puskesmas yang telah diisi lengkap',
                                    40 => 'Ketersediaan ruang kantor sesuai kebutuhan.',
                                    41 => 'Ketersediaan ruang pelayanan sesuai kebutuhan.',
                                    42 => 'Ketersediaan ruang penunjang sesuai kebutuhan.',
                                ];
                                $bangunan40Sub = [
                                    'a' => 'Ruang Administrasi Kantor',
                                    'b' => 'Ruang Kepala Puskesmas',
                                    'c' => 'Ruang Rapat/Diskusi',
                                    'd' => 'Ruang MOOC',
                                    'e' => 'Ruang KIE',
                                ];
                                $bangunan41Sub = [
                                    'a' => 'Ruang Pendaftaran dan Rekam Medis',
                                    'b' => 'Ruang Klaster Kesehatan Ibu dan Anak',
                                    'b1' => 'Ruang Pelayanan Kesehatan Ibu',
                                    'b2' => 'Ruang Pelayanan Kesehatan Anak dan Remaja',
                                    'c' => 'Ruang Klaster Kesehatan Dewasa dan Lanjut Usia',
                                    'c1' => 'Ruang Skrining',
                                    'c2' => 'Ruang Pemeriksaan',
                                    'd' => 'Ruang Klaster Penanggulangan Penyakit Menular dan Kesehatan Lingkungan',
                                    'e' => 'Ruang Infeksius',
                                    'f' => 'Ruang tindakan',
                                    'g' => 'Ruang gawat darurat',
                                    'h' => 'Ruang Pelayanan Kesehatan gigi dan mulut',
                                    'i' => 'Ruang persalinan',
                                    'j' => 'Ruang rawat pasca persalinan',
                                    'k' => 'Ruang Komunikasi Informasi dan Edukasi (KIE)',
                                    'l' => 'Ruang farmasi',
                                    'm' => 'Ruang Laboratorium',
                                    'm1' => 'Ruang Laboratorium Medis',
                                    'm2' => 'Ruang Laboratorium Lingkungan',
                                    'n' => 'Ruang Fisioterapi',
                                    'o' => 'Ruang Pelayanan Kesehatan Tradisional',
                                    'p' => 'Ruang Rawat Inap',
                                    'q' => 'Ruang Laktasi',
                                ];
                                $bangunan41Rows = [
                                    ['key' => 'a',  'no' => '41.a',   'label' => $bangunan41Sub['a']],
                                    ['key' => 'b',  'no' => '41.b',   'label' => $bangunan41Sub['b']],
                                    ['key' => 'b1', 'no' => '41.b.1', 'label' => $bangunan41Sub['b1']],
                                    ['key' => 'b2', 'no' => '41.b.2', 'label' => $bangunan41Sub['b2']],
                                    ['key' => 'c',  'no' => '41.c',   'label' => $bangunan41Sub['c']],
                                    ['key' => 'c1', 'no' => '41.c.1', 'label' => $bangunan41Sub['c1']],
                                    ['key' => 'c2', 'no' => '41.c.2', 'label' => $bangunan41Sub['c2']],
                                    ['key' => 'd',  'no' => '41.d',   'label' => $bangunan41Sub['d']],
                                    ['key' => 'e',  'no' => '41.e',   'label' => $bangunan41Sub['e']],
                                    ['key' => 'f',  'no' => '41.f',   'label' => $bangunan41Sub['f']],
                                    ['key' => 'g',  'no' => '41.g',   'label' => $bangunan41Sub['g']],
                                    ['key' => 'h',  'no' => '41.h',   'label' => $bangunan41Sub['h']],
                                    ['key' => 'i',  'no' => '41.i',   'label' => $bangunan41Sub['i']],
                                    ['key' => 'j',  'no' => '41.j',   'label' => $bangunan41Sub['j']],
                                    ['key' => 'k',  'no' => '41.k',   'label' => $bangunan41Sub['k']],
                                    ['key' => 'l',  'no' => '41.l',   'label' => $bangunan41Sub['l']],
                                    ['key' => 'm',  'no' => '41.m',   'label' => $bangunan41Sub['m']],
                                    ['key' => 'm1', 'no' => '41.m.1', 'label' => $bangunan41Sub['m1']],
                                    ['key' => 'm2', 'no' => '41.m.2', 'label' => $bangunan41Sub['m2']],
                                    ['key' => 'n',  'no' => '41.n',   'label' => $bangunan41Sub['n']],
                                    ['key' => 'o',  'no' => '41.o',   'label' => $bangunan41Sub['o']],
                                    ['key' => 'p',  'no' => '41.p',   'label' => $bangunan41Sub['p']],
                                    ['key' => 'q',  'no' => '41.q',   'label' => $bangunan41Sub['q']],
                                ];

                                $bangunan42Sub = [
                                    'a' => 'Ruang Tunggu',
                                    'b' => 'Ruang Cuci Linen',
                                    'c' => 'Ruang Sterilisasi dan Dekontaminasi',
                                    'd' => 'Ruang Penyelenggaraan makanan (dapur/pantry)',
                                    'e' => 'Ruang Jaga Petugas Rawat Inap/Nurse Station',
                                    'f' => 'Ruang Jaga Dokter/Perawat',
                                    'g' => 'Gudang Umum',
                                    'h' => 'Gudang Obat',
                                    'i' => 'Kamar mandi/Toilet (laki-laki dan perempuan terpisah)',
                                    'j' => 'Rumah dinas tenaga kesehatan',
                                    'k' => 'Parkir kendaraan roda 2 dan 4 serta garasi untuk ambulans, Kendaraan operasional, dan mobil jenazah',
                                ];
                                $bangunan42Rows = [
                                    ['key' => 'a', 'no' => '42.a', 'label' => $bangunan42Sub['a']],
                                    ['key' => 'b', 'no' => '42.b', 'label' => $bangunan42Sub['b']],
                                    ['key' => 'c', 'no' => '42.c', 'label' => $bangunan42Sub['c']],
                                    ['key' => 'd', 'no' => '42.d', 'label' => $bangunan42Sub['d']],
                                    ['key' => 'e', 'no' => '42.e', 'label' => $bangunan42Sub['e']],
                                    ['key' => 'f', 'no' => '42.f', 'label' => $bangunan42Sub['f']],
                                    ['key' => 'g', 'no' => '42.g', 'label' => $bangunan42Sub['g']],
                                    ['key' => 'h', 'no' => '42.h', 'label' => $bangunan42Sub['h']],
                                    ['key' => 'i', 'no' => '42.i', 'label' => $bangunan42Sub['i']],
                                    ['key' => 'j', 'no' => '42.j', 'label' => $bangunan42Sub['j']],
                                    ['key' => 'k', 'no' => '42.k', 'label' => $bangunan42Sub['k']],
                                ];
                                $bangunanRawatInapOnlyKeys41 = ['p'];
                                $bangunanRawatInapOnlyKeys42 = ['e', 'f'];
                                $bangunanNegatifNos = [8, 26];
                                $bangunanNegatifHints = [
                                    8 => 'Pilih "Ya" jika kemiringan RAM memenuhi standar (kemiringan tidak melebihi 7°).',
                                    26 => 'Pilih "Ya" jika halaman Puskesmas AMAN (tidak banjir / tergenang air saat hujan).',
                                ];
                            @endphp

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush bangunan-hierarchy-table">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:60px;">No</th>
                                        <th class="text-left" style="max-width: 520px; white-space: normal;">Pernyataan</th>
                                        <th style="width:220px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($bangunanQuestions as $no => $text)
                                        @php
                                            $field = 'bangunan_q'.$no;
                                            $val = old($field, $instrument2 ? $instrument2->$field : '');
                                        @endphp
                                        @if($no === 40)
                                            {{-- Header nomor 40 --}}
                                            <tr class="bangunan-l-parent perizinan-jump-scroll" id="bangunan-q-40">
                                                <td class="text-center">40</td>
                                                <td class="text-left" style="white-space: normal; max-width: 520px;">
                                                    {{$text}}
                                                </td>
                                                <td></td>
                                            </tr>
                                            {{-- Sub-item 40 a–e sebagai baris sendiri --}}
                                            @foreach($bangunan40Sub as $code => $label)
                                                @php
                                                    $subField = 'bangunan_q40_'.$code;
                                                    $defaultSub = ($val === 1 || $val === '1') ? '1' : (($val === 0 || $val === '0') ? '0' : '');
                                                    $subVal = old($subField, $defaultSub);
                                                @endphp
                                                <tr class="bangunan-l1 perizinan-jump-scroll" id="bangunan-q-40-{{ $code }}">
                                                    <td class="text-center">40.{{$code}}</td>
                                                    <td class="text-left" style="white-space: normal; max-width: 520px;">
                                                        {{$label}}
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center">
                                                            <div class="custom-control custom-radio mr-3">
                                                                <input type="radio" id="{{$subField}}_1" name="{{$subField}}" value="1" class="custom-control-input" {{ ($subVal === 1 || $subVal === '1') ? 'checked' : '' }}>
                                                                <label class="custom-control-label" for="{{$subField}}_1">Ada</label>
                                                            </div>
                                                            <div class="custom-control custom-radio">
                                                                <input type="radio" id="{{$subField}}_0" name="{{$subField}}" value="0" class="custom-control-input" {{ ($subVal === 0 || $subVal === '0') ? 'checked' : '' }}>
                                                                <label class="custom-control-label" for="{{$subField}}_0">Tidak Ada</label>
                                                            </div>
                                                        </div>
                                                        @error($subField)
                                                        <small class="text-danger d-block">{{ $errors->first($subField) }}</small>
                                                        @enderror
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @continue
                                        @endif
                                        @if($no === 41)
                                            {{-- Header nomor 41 --}}
                                            <tr class="bangunan-l-parent perizinan-jump-scroll" id="bangunan-q-41">
                                                <td class="text-center">41</td>
                                                <td class="text-left" style="white-space: normal; max-width: 520px;">
                                                    {{$text}}
                                                </td>
                                                <td></td>
                                            </tr>
                                            {{-- Sub-item 41 sebagai baris sendiri --}}
                                            @foreach($bangunan41Rows as $row)
                                                @php
                                                    $subField = 'bangunan_q41_'.$row['key'];
                                                    $defaultSub = ($val === 1 || $val === '1') ? '1' : (($val === 0 || $val === '0') ? '0' : '');
                                                    $subVal = old($subField, ($instrument2 && array_key_exists($subField, $instrument2->getAttributes())) ? $instrument2->$subField : $defaultSub);
                                                    $is41ClusterHeaderOnly = in_array($row['key'], ['b', 'c', 'm'], true);
                                                    $is41Level2 = !$is41ClusterHeaderOnly && substr_count($row['no'], '.') >= 2;
                                                    $row41Class = $is41ClusterHeaderOnly ? 'bangunan-l-cluster' : ($is41Level2 ? 'bangunan-l2' : 'bangunan-l1');
                                                    $is41RawatInapOnly = !$is41ClusterHeaderOnly && in_array($row['key'], $bangunanRawatInapOnlyKeys41, true);
                                                    $rawatInapRowDisabled = !$isRawatInapBangunan && $is41RawatInapOnly;
                                                    if ($is41RawatInapOnly) {
                                                        $row41Class .= ' bangunan-rawat-inap-only';
                                                    }
                                                @endphp
                                                <tr class="{{ $row41Class }} perizinan-jump-scroll" id="bangunan-q-41-{{ $row['key'] }}">
                                                    <td class="text-center">{{$row['no']}}</td>
                                                    <td class="text-left" style="white-space: normal; max-width: 520px;">
                                                        {{$row['label']}}@if($is41RawatInapOnly)<sup class="text-primary ml-1" title="Khusus Puskesmas Rawat Inap">*</sup>@endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if($is41ClusterHeaderOnly)
                                                            {{-- 41.b / 41.c / 41.m hanya judul klaster; sub-ruang di baris .1 / .2 --}}
                                                        @else
                                                            <div class="d-flex justify-content-center">
                                                                <div class="custom-control custom-radio mr-3">
                                                                    <input type="radio" id="{{$subField}}_1" name="{{$subField}}" value="1" class="custom-control-input" {{ ($subVal === 1 || $subVal === '1') ? 'checked' : '' }} @if($rawatInapRowDisabled) disabled @endif>
                                                                    <label class="custom-control-label" for="{{$subField}}_1">Ada</label>
                                                                </div>
                                                                <div class="custom-control custom-radio">
                                                                    <input type="radio" id="{{$subField}}_0" name="{{$subField}}" value="0" class="custom-control-input" {{ ($subVal === 0 || $subVal === '0') ? 'checked' : '' }} @if($rawatInapRowDisabled) disabled @endif>
                                                                    <label class="custom-control-label" for="{{$subField}}_0">Tidak Ada</label>
                                                                </div>
                                                            </div>
                                                            @error($subField)
                                                            <small class="text-danger d-block">{{ $errors->first($subField) }}</small>
                                                            @enderror
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @continue
                                        @endif
                                        @if($no === 42)
                                            {{-- Header nomor 42 --}}
                                            <tr class="bangunan-l-parent perizinan-jump-scroll" id="bangunan-q-42">
                                                <td class="text-center">42</td>
                                                <td class="text-left" style="white-space: normal; max-width: 520px;">
                                                    {{$text}}
                                                </td>
                                                <td></td>
                                            </tr>
                                            {{-- Sub-item 42 sebagai baris sendiri --}}
                                            @foreach($bangunan42Rows as $row)
                                                @php
                                                    $subField = 'bangunan_q42_'.$row['key'];
                                                    $defaultSub = ($val === 1 || $val === '1') ? '1' : (($val === 0 || $val === '0') ? '0' : '');
                                                    $subVal = old($subField, ($instrument2 && array_key_exists($subField, $instrument2->getAttributes())) ? $instrument2->$subField : $defaultSub);
                                                    $is42RawatInapOnly = in_array($row['key'], $bangunanRawatInapOnlyKeys42, true);
                                                    $rawatInap42Disabled = !$isRawatInapBangunan && $is42RawatInapOnly;
                                                    $row42Class = 'bangunan-l1'.($is42RawatInapOnly ? ' bangunan-rawat-inap-only' : '');
                                                @endphp
                                                <tr class="{{ $row42Class }} perizinan-jump-scroll" id="bangunan-q-42-{{ $row['key'] }}">
                                                    <td class="text-center">{{$row['no']}}</td>
                                                    <td class="text-left" style="white-space: normal; max-width: 520px;">
                                                        {{$row['label']}}@if($is42RawatInapOnly)<sup class="text-primary ml-1" title="Khusus Puskesmas Rawat Inap">*</sup>@endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center">
                                                            <div class="custom-control custom-radio mr-3">
                                                                <input type="radio" id="{{$subField}}_1" name="{{$subField}}" value="1" class="custom-control-input" {{ ($subVal === 1 || $subVal === '1') ? 'checked' : '' }} @if($rawatInap42Disabled) disabled @endif>
                                                                <label class="custom-control-label" for="{{$subField}}_1">Ada</label>
                                                            </div>
                                                            <div class="custom-control custom-radio">
                                                                <input type="radio" id="{{$subField}}_0" name="{{$subField}}" value="0" class="custom-control-input" {{ ($subVal === 0 || $subVal === '0') ? 'checked' : '' }} @if($rawatInap42Disabled) disabled @endif>
                                                                <label class="custom-control-label" for="{{$subField}}_0">Tidak Ada</label>
                                                            </div>
                                                        </div>
                                                        @error($subField)
                                                        <small class="text-danger d-block">{{ $errors->first($subField) }}</small>
                                                        @enderror
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @continue
                                        @endif
                                        @php
                                            $isBangunanNegatif = in_array($no, $bangunanNegatifNos, true);
                                        @endphp
                                        <tr class="perizinan-jump-scroll {{ $isBangunanNegatif ? 'perizinan-row-negatif' : '' }}" id="bangunan-q-{{$no}}">
                                            <td class="text-center font-weight-bold">{{$no}}</td>
                                            <td class="text-left" style="white-space: normal; max-width: 520px; line-height: 1.5;">
                                                @if($isBangunanNegatif)
                                                    <div>
                                                        <span>{!! preg_replace('/\btidak\b/i', '<strong class="text-danger"><u>tidak</u></strong>', e($text)) !!}</span>
                                                        <span class="badge-negatif ml-2">
                                                            <i class="fas fa-exclamation-triangle mr-1 text-warning"></i>Pernyataan Negatif
                                                        </span>
                                                    </div>
                                                    @if(isset($bangunanNegatifHints[$no]))
                                                        <small class="text-muted d-block mt-1 font-italic" style="font-size: 0.8rem;">
                                                            <i class="fas fa-info-circle text-info mr-1"></i>{{ $bangunanNegatifHints[$no] }}
                                                        </small>
                                                    @endif
                                                @else
                                                    {{$text}}
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if(true)
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        <div class="custom-control custom-radio mr-3 text-left">
                                                            <input type="radio" id="{{$field}}_1" name="{{$field}}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="{{$field}}_1">
                                                                <span class="font-weight-bold">Ya</span>
                                                                @if($isBangunanNegatif)
                                                                    <small class="text-success font-weight-bold d-block" style="font-size: 0.72rem; line-height: 1.1;">(Aman / Sesuai)</small>
                                                                @endif
                                                            </label>
                                                        </div>
                                                        <div class="custom-control custom-radio text-left">
                                                            <input type="radio" id="{{$field}}_0" name="{{$field}}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="{{$field}}_0">
                                                                <span class="font-weight-bold">Tidak</span>
                                                                @if($isBangunanNegatif)
                                                                    <small class="text-danger font-weight-bold d-block" style="font-size: 0.72rem; line-height: 1.1;">(Tidak Sesuai)</small>
                                                                @endif
                                                            </label>
                                                        </div>
                                                    </div>
                                                    @error($field)
                                                    <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                    @enderror
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="text-right">
                                @if($instrument1)
                                    <button type="submit" name="instrumen2_aksi" value="simpan" class="btn btn-success">
                                        Simpan
                                    </button>
                                    <button type="submit" name="instrumen2_aksi" value="lanjut" id="btn-instrumen2-lanjut" class="btn btn-success ml-2">
                                        Lanjut
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-success">Simpan Instrumen 2</button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('form-instrumen2');
            var editBtn = document.getElementById('btn-edit-instrumen2');
            if (!form || !editBtn) return;

            var isRawatInapBangunan = @json((bool) $isRawatInapBangunan);
            var controls = form.querySelectorAll('input, select, textarea, button[type="submit"], input[type="submit"]');
            var lanjutBtn = document.getElementById('btn-instrumen2-lanjut');

            function lockBangunanRawatInapOnly() {
                if (isRawatInapBangunan) return;
                form.querySelectorAll('tr.bangunan-rawat-inap-only input[type="radio"]').forEach(function (inp) {
                    inp.disabled = true;
                });
            }

            function setViewMode(disabled) {
                controls.forEach(function (el) {
                    if (el.type === 'hidden') return;
                    if (lanjutBtn && el === lanjutBtn) return;
                    el.disabled = disabled;
                });
                lockBangunanRawatInapOnly();
            }

            @if($instrument2)
            setViewMode(true);
            @else
            lockBangunanRawatInapOnly();
            @endif

            editBtn.addEventListener('click', function () {
                setViewMode(false);
                form.scrollIntoView({behavior: 'smooth'});
            });

            form.addEventListener('submit', function () {
                setViewMode(false);
                lockBangunanRawatInapOnly();
            });
        });
    </script>
    @if(!empty($bangunanJumpLinks ?? []))
        @include('admin.dinkes.main.perizinan.partials.perizinan-missing-butir-jump-script', ['formId' => 'form-instrumen2'])
    @endif
@endsection


