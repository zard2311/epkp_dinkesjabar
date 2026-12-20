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

        /* Sub-bab (1. Penghawaan, 2. Pencahayaan, …): bar biru selaras Instrumen 2 Bangunan (#EBF2FF pada baris induk/klaster) */
        #form-instrumen3 h5.section-title {
            margin-top: 1.25rem;
            margin-bottom: 0.65rem;
            padding: 0.55rem 0.95rem;
            background-color: #EBF2FF;
            border-radius: 0.35rem;
            border-bottom: none;
            font-weight: 700;
            font-size: 0.8125rem;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #32325d;
            line-height: 1.35;
        }

        #form-instrumen3 h5.section-title:first-of-type {
            margin-top: 0.35rem;
        }

        #form-instrumen3 .form-group {
            padding: .85rem 1rem;
            border: 1px solid #edf2f7;
            border-radius: .45rem;
            background: #fff;
            margin-bottom: .75rem;
        }

        #form-instrumen3 .form-control-label {
            display: block;
            margin-bottom: .55rem;
            line-height: 1.45;
            color: #32325d;
        }

        #form-instrumen3 .custom-control.custom-radio.d-inline-block {
            margin-bottom: .25rem;
        }

        #form-instrumen3 .custom-control-label {
            color: #525f7f;
        }

        #form-instrumen3 .form-control {
            margin-top: .35rem;
        }

        #form-instrumen3 .instrument-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: .75rem;
        }

        #form-instrumen3 .instrument-table thead tr {
            background-color: #f6f9fc;
        }

        #form-instrumen3 .instrument-table tbody tr td {
            vertical-align: middle;
        }

        #form-instrumen3 .instrument-table th,
        #form-instrumen3 .instrument-table td {
            border-top: 1px solid #e9ecef;
            padding: .9rem .75rem;
        }

        #form-instrumen3 .instrument-table th {
            font-size: 0.8125rem;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: #8898aa;
            font-weight: 600;
        }

        #form-instrumen3 .instrument-table td.col-no,
        #form-instrumen3 .instrument-table td.col-question {
            font-size: 0.8125rem;
            font-weight: 400;
            color: #525f7f;
        }

        #form-instrumen3 .instrument-table td.col-no {
            width: 52px;
            text-align: center;
        }

        #form-instrumen3 .instrument-table td.col-question {
            width: auto;
        }

        #form-instrumen3 .instrument-table td.col-answer .custom-control-label {
            font-size: 0.8125rem;
        }

        #form-instrumen3 .instrument-table td.col-answer {
            width: 230px;
            text-align: right;
            white-space: nowrap;
        }

        #form-instrumen3 .instrument-table.listrik-table td.col-answer {
            width: auto;
            min-width: 260px;
            white-space: normal;
        }

        /* Opsi multi (no. 20 air, no. 30 listrik utama): jajar vertikal, lingkaran radio sejajar kiri */
        #form-instrumen3 .instrument-table td.col-answer-stack-left {
            text-align: left !important;
            vertical-align: top;
        }

        #form-instrumen3 .prasarana-q20-answers {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            width: 100%;
        }

        /* No. 30: blok opsi rapat kanan (selaras header), isi tetap rata kiri agar radio sejajar */
        #form-instrumen3 .listrik-table td.listrik-utama-answer {
            text-align: right;
            vertical-align: top;
        }

        #form-instrumen3 .listrik-table td.listrik-utama-answer .listrik-utama-options-inner {
            display: inline-block;
            text-align: left;
            max-width: 28rem;
        }

        #form-instrumen3 .listrik-table td.listrik-utama-answer .listrik-utama-options-inner .custom-control.custom-radio {
            width: 100%;
        }

        #form-instrumen3 .instrument-table td.col-answer .custom-control {
            margin-bottom: 0;
        }

        #form-instrumen3 .btn-instrumen3-foot {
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

        #form-instrumen3 .btn-instrumen3-foot:hover,
        #form-instrumen3 .btn-instrumen3-foot:focus {
            background-color: #24a06d;
            color: #fff !important;
            box-shadow: 0 6px 16px rgba(45, 206, 137, 0.45);
        }

        #form-instrumen3 a.btn-instrumen3-foot {
            line-height: 1.5;
            text-decoration: none;
        }

    </style>

    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">{{$title}}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Self Assessment - Instrumen 3</li>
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
                                <h3 class="mb-0">{{$title}} - (Prasarana Puskesmas)</h3>
                                <small class="mb-0">Puskesmas: {{$identity->nama_puskesmas}} (Tahun {{$identity->year}})</small>
                            </div>
                            <div class="col text-right">
                                <a href="{{ route('admin.main.perizinan.self-assessment.instrumen2.view', $identity->id) }}"
                                   class="btn btn-sm btn-outline-secondary shadow-sm mr-2">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                                <button type="button" id="btn-edit-instrumen3" class="btn btn-sm btn-outline-secondary shadow-sm">
                                    <i class="fas fa-pen mr-1"></i> Edit Jawaban
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <style>
                            .prasarana-rs-header-minimal {
                                color: #32325d;
                            }
                            .prasarana-rs-header-minimal .prasarana-rs-val {
                                font-size: 1.125rem;
                                font-weight: 600;
                                color: #32325d;
                            }
                        </style>

                        @php
                            $pctRing = ($instrument3 && $instrument3->prasarana_persentase !== null)
                                ? (float) $instrument3->prasarana_persentase
                                : null;
                            $memenuhi3 = $instrument3 ? (int) $instrument3->prasarana_total_ya : 0;
                            $terisi3 = $instrument3 ? (int) $instrument3->prasarana_total_terisi : 0;
                        @endphp

                        @if($instrument3)
                            <div class="alert alert-perizinan-saved mb-3 py-2 px-3 shadow-sm d-flex align-items-start small">
                                <i class="fas fa-check-circle mr-2 mt-1" style="font-size: 1em;"></i>
                                <span class="mb-0">
                                    Instrumen 3 sudah tersimpan. Untuk mengubah jawaban, klik <strong>Edit Jawaban</strong> lalu <strong>Simpan</strong>.
                                </span>
                            </div>
                        @endif

                        <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-start mb-2">
                            <h4 class="mb-2 mb-lg-0">III.D PRASARANA PUSKESMAS</h4>
                            <div class="d-flex flex-wrap justify-content-lg-end prasarana-rs-header-minimal ml-lg-3">
                                <div class="text-left text-lg-right mr-4 mb-2 mb-lg-0">
                                    <div class="small mb-0 d-flex align-items-center justify-content-lg-end">
                                        <span>Memenuhi</span>
                                        <i class="fas fa-chart-line ml-2 text-success" style="font-size: 0.7rem; opacity: 0.9;" title="Jumlah butir yang memenuhi (Ya/Ada/Sesuai, pilihan lengkap, atau isian sesuai aturan; maks. 1 poin per butir)"></i>
                                    </div>
                                    <div class="prasarana-rs-val">{{ $memenuhi3 }}</div>
                                </div>
                                <div class="text-left text-lg-right mr-4 mb-2 mb-lg-0">
                                    <div class="small mb-0 d-flex align-items-center justify-content-lg-end">
                                        <span>Data terisi</span>
                                        <i class="fas fa-clipboard-list ml-2 text-success" style="font-size: 0.7rem; opacity: 0.9;" title="Jumlah butir yang sudah dijawab (termasuk jawaban Tidak/Tidak sesuai)"></i>
                                    </div>
                                    <div class="prasarana-rs-val">{{ $terisi3 }}</div>
                                </div>
                                <div class="text-left text-lg-right mb-2 mb-lg-0">
                                    <div class="small mb-0 d-flex align-items-center justify-content-lg-end">
                                        <span>Hasil akhir</span>
                                        <i class="fas fa-percent ml-2 text-success" style="font-size: 0.7rem; opacity: 0.9;" title="Memenuhi ÷ Data terisi × 100%"></i>
                                    </div>
                                    <div class="prasarana-rs-val">{{ number_format($pctRing !== null ? $pctRing : 0, 2, ',', '.') }}%</div>
                                </div>
                            </div>
                        </div>

                        @if(isset($lainnyaColumnsReady) && !$lainnyaColumnsReady)
                            <div class="alert alert-warning mb-3 py-2 px-3 shadow-sm">
                                <strong>Penyimpanan teks &quot;Lainnya&quot; (sumber air &amp; listrik utama).</strong>
                                Kolom database untuk teks ini belum ada — isian tidak akan tersimpan permanen sampai migrasi/SQL dijalankan.
                                Tambahkan kolom dengan <code>php artisan migrate</code> atau jalankan skrip SQL di
                                <code>database/sql/add_perizinan_instrument3_lainnya_columns.sql</code>.
                                Tombol <strong>Simpan</strong> di bawah sudah mencakup field ini (tidak perlu tombol simpan terpisah di samping field).
                            </div>
                        @endif

                        <form id="form-instrumen3" action="{{ route('admin.main.perizinan.self-assessment.instrumen3.store', $identity->id) }}" method="post">
                            @csrf

                            @include('admin.dinkes.main.perizinan.partials.perizinan-missing-butir-panel', ['jumpLinks' => $prasaranaJumpLinks ?? []])
                            @if($instrument3 && !empty($prasaranaJumpLinks ?? []))
                                @php
                                    $isRawatInapHelp = (($instrument1->kategori_pelayanan ?? 0) == 2);
                                    $airNo = $isRawatInapHelp ? 20 : 19;
                                    $listrikStart = $isRawatInapHelp ? 31 : 29;
                                    $listrikEnd = $isRawatInapHelp ? 34 : 32;
                                @endphp
                                <p class="small text-muted mb-3" style="line-height:1.45;">
                                    Butir <strong>{{ $airNo }}</strong>: sumber air bersih (pilih salah satu; jika &quot;Lainnya&quot; isi teksnya).
                                    Butir <strong>{{ $listrikStart }}–{{ $listrikEnd }}</strong>: bagian listrik pada tabel di bawah (sumber utama, daya PLN jika PLN, cadangan, daya cadangan jika perlu).
                                </p>
                            @endif

                            <h5 class="section-title">1. SISTEM PENGHAWAAN</h5>
                            @foreach(range(1, 11) as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                @endphp
                                <div class="form-group perizinan-jump-scroll" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 1) Bila menggunakan ventilasi alami pada ruangan, minimal 15% dari luas lantai ruangan tersebut
                                        @elseif($n === 2) Terdapat pendingin ruangan/AC pada ruang farmasi yang terawat dan bersih
                                        @elseif($n === 3) Terdapat pendingin ruangan/AC pada ruang tindakan yang terawat dan bersih
                                        @elseif($n === 4) Terdapat pendingin ruangan/AC pada ruang persalinan yang terawat dan bersih
                                        @elseif($n === 5) Terdapat pendingin ruangan/AC pada ruang laboratorium yang terawat dan bersih
                                        @elseif($n === 6) Di Laboratorium dan ruang pemeriksaan, penempatan kipas angin/AC membuat arah aliran udara bergerak dari petugas kesehatan ke arah pasien
                                        @elseif($n === 7) Ventilasi ruang tunggu dan pemeriksaan membuat nyaman dan aman pasien dan petugas Puskesmas serta dalam kondisi baik, rapi dan bersih
                                        @elseif($n === 8) Udara di dalam Puskesmas tidak pengap/terasa nyaman
                                        @elseif($n === 9) Udara di dalam Puskesmas tidak berbau
                                        @elseif($n === 10) Kelembapan berkisar 40-70% RH
                                        @elseif($n === 11) Laju ventilasi udara 0,15 - 0,50 meter/detik
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                    </div>
                                </div>
                                @error($field)
                                <small class="text-danger d-block mb-2">{{ $errors->first($field) }}</small>
                                @enderror
                            @endforeach

                            <h5 class="section-title">2. SISTEM PENCAHAYAAN</h5>
                            @foreach(range(12, 15) as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                @endphp
                                <div class="form-group perizinan-jump-scroll" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 12) Pencahayaan dalam ruangan Puskesmas terdistribusi merata
                                        @elseif($n === 13) Ruang kantor, Ruang rapat, Ruang Kepala Puskesmas, Ruang pendaftaran dan rekam medis, Ruang klaster kesehatan ibu dan anak, Ruang klaster kesehatan dewasa dan penyakit usia, Ruang klaster penanggulangan penyakit menular dan kesehatan lingkungan, Ruang infeksius, Ruang kesehatan gigi dan mulut, Ruang KIE, Ruang laktasi, Ruang farmasi, Ruang fisioterapi, Ruang Pelayanan Kesehatan tradisional, Ruang rawat inap, Ruang rawat pasca persalinan; mempunyai tingkat pencahayaan rata-rata 200 Lux
                                        @elseif($n === 14) Ruang laboratorium, Ruang tindakan, Ruang gawat darurat, Ruang persalinan; mempunyai tingkat pencahayaan rata-rata 300 Lux
                                        @elseif($n === 15) Dapur, Ruang tunggu, Gudang umum, KM/WC, Ruang sterilisasi, Ruang cuci linen, koridor; mempunyai tingkat pencahayaan rata-rata 100 Lux
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                    </div>
                                </div>
                                @error($field)
                                <small class="text-danger d-block mb-2">{{ $errors->first($field) }}</small>
                                @enderror
                            @endforeach

                            <h5 class="section-title">3. SISTEM PENGELOLAAN AIR BERSIH, SANITASI DAN HIGIENE</h5>
                            @foreach(range(17, 19) as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                    $isItemRawatInap = ($n === 19);
                                @endphp
                                <div class="form-group perizinan-jump-scroll {{ $isItemRawatInap ? 'prasarana-rawat-inap-only' : '' }}" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 17) Ketersediaan air untuk hygiene dan sanitasi di Puskesmas dalam keadaan baik dan bersih serta mengalir 24 jam
                                        @elseif($n === 18) Ketersediaan air untuk keperluan hygiene dan sanitasi untuk pasien rawat jalan 15-20 liter/orang/hari
                                        @elseif($n === 19) Ketersediaan air untuk keperluan hygiene dan sanitasi untuk pasien rawat inap 40-60 liter/orang/hari <span class="text-danger font-weight-bold">*</span>
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                    </div>
                                </div>
                            @endforeach

                            @php
                                $field = 'prasarana_q21';
                                $val = old($field, $instrument3 ? $instrument3->$field : null);
                            @endphp
                            <div class="form-group perizinan-jump-scroll" id="prasarana-q-21">
                                <label class="form-control-label">
                                    Ketersediaan air untuk keperluan hygiene dan sanitasi untuk ruang bersalin 100 liter/orang/hari
                                </label>
                                <div class="custom-control custom-radio mr-3 d-inline-block">
                                    <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                </div>
                                <div class="custom-control custom-radio d-inline-block">
                                    <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                </div>
                                @error($field)
                                <small class="text-danger d-block mb-2">{{ $errors->first($field) }}</small>
                                @enderror
                            </div>

                            @php
                                $airVal = old('sumber_air_bersih');
                                if ($airVal === null && $instrument3) {
                                    if ($instrument3->prasarana_sumber_air_bersih !== null && $instrument3->prasarana_sumber_air_bersih !== '') {
                                        $airVal = (string) $instrument3->prasarana_sumber_air_bersih;
                                    } else {
                                        $airVal = '';
                                    }
                                }
                                $airVal = ($airVal !== null && $airVal !== '') ? (string) $airVal : '';
                                $airLainnyaVal = old('sumber_air_bersih_lainnya', $instrument3->prasarana_sumber_air_lainnya ?? '');
                                $lainnyaSelected = ($airVal === '3');
                            @endphp
                            <div class="form-group prasarana-q20-multi perizinan-jump-scroll" id="prasarana-q-20">
                                <label class="form-control-label mb-2">Sumber Air Bersih</label>
                                <div class="prasarana-q20-answers">
                                    <div class="custom-control custom-radio d-block mb-2">
                                        <input type="radio" name="sumber_air_bersih" value="1" id="sab_1" class="custom-control-input js-sab-radio"
                                            {{ $airVal === '1' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="sab_1" style="font-size:0.8125rem;">1. Perusahaan Air Minum</label>
                                    </div>
                                    <div class="custom-control custom-radio d-block mb-2">
                                        <input type="radio" name="sumber_air_bersih" value="2" id="sab_2" class="custom-control-input js-sab-radio"
                                            {{ $airVal === '2' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="sab_2" style="font-size:0.8125rem;">2. Sumber Air Tanah</label>
                                    </div>
                                    <div class="custom-control custom-radio d-block mb-2">
                                        <input type="radio" name="sumber_air_bersih" value="3" id="sab_3" class="custom-control-input js-sab-radio js-sab-lainnya-trigger"
                                            {{ $airVal === '3' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="sab_3" style="font-size:0.8125rem;">3. Lainnya</label>
                                    </div>
                                    <input type="text" name="sumber_air_bersih_lainnya" id="sab_lainnya_text" autocomplete="off"
                                           class="form-control form-control-sm js-sab-lainnya-text mt-1 align-self-stretch"
                                           style="font-size:0.8125rem;max-width:min(100%, 28rem);{{ $lainnyaSelected ? '' : ' display:none;' }}"
                                           value="{{ $airLainnyaVal }}"
                                           placeholder="Sebutkan jika memilih Lainnya">
                                    @error('sumber_air_bersih')
                                    <small class="text-danger d-block">{{ $errors->first('sumber_air_bersih') }}</small>
                                    @enderror
                                    @error('sumber_air_bersih_lainnya')
                                    <small class="text-danger d-block">{{ $errors->first('sumber_air_bersih_lainnya') }}</small>
                                    @enderror
                                </div>
                            </div>

                            @foreach(range(22, 30) as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                    // Item 29: rawat inap & pasca persalinan
                                    $isItemRawatInap = ($n === 29);
                                @endphp
                                <div class="form-group perizinan-jump-scroll {{ $isItemRawatInap ? 'prasarana-rawat-inap-only' : '' }}" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 22) Saluran air limbah kedap air, bersih dari sampah dan dilengkapi penutup dengan bak kontrol untuk menjaga kemiringan saluran minimal 1%
                                        @elseif($n === 23) Terdapat IPAL Puskesmas
                                        @elseif($n === 24) Tersedia tempat sampah minimal 2 buah per ruangan
                                        @elseif($n === 25) Puskesmas melakukan pemilahan sampah infeksius, benda tajam, dan sampah non infeksius
                                        @elseif($n === 26) Terdapat tempat penampungan sementara (TPS) limbah B3 Puskesmas dengan kapasitas yang cukup dalam kondisi baik, rapi dan bersih, dan berizin
                                        @elseif($n === 27) Tersedia wastafel pada ruang persalinan, ruang pemeriksaan umum, ruang gigi dan mulut, ruang farmasi, ruang laboratorium, toilet pengunjung, sputum booth dalam kondisi baik, rapi dan bersih
                                        @elseif($n === 28) Tidak ada serbet/lap handuk/lap kain untuk mengeringkan tangan di tempat wastafel
                                        @elseif($n === 29) Tersedia handrub di ruang rawat inap dan pasca persalinan, koridor Puskesmas, dan pintu keluar Puskesmas <span class="text-danger font-weight-bold">*</span>
                                        @elseif($n === 30) Tersedia septic tank yang tersambung ke IPAL. Jika dengan resapan maka harus secara rutin dilakukan penyedotan
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                    </div>
                                </div>
                                @error($field)
                                <small class="text-danger d-block mb-2">{{ $errors->first($field) }}</small>
                                @enderror
                            @endforeach

                            <h5 class="section-title">4. SISTEM KELISTRIKAN</h5>
                            @php
                                $listrikUtama = old('sumber_listrik_utama', $instrument3 ? $instrument3->prasarana_sumber_listrik_utama : null);
                                $listrikUtamaLainnya = old('sumber_listrik_utama_lainnya', $instrument3 ? ($instrument3->prasarana_sumber_listrik_utama_lainnya ?? '') : '');
                                $dayaPln = old('kekuatan_daya_pln', $instrument3 ? $instrument3->prasarana_kekuatan_daya_pln : null);
                                $listrikCadangan = old('sumber_listrik_cadangan', $instrument3 ? $instrument3->prasarana_sumber_listrik_cadangan : null);
                                $dayaCadangan = old('kekuatan_daya_cadangan', $instrument3 ? $instrument3->prasarana_kekuatan_daya_cadangan : null);
                                $listrikUtamaVal = ($listrikUtama !== null && $listrikUtama !== '') ? (string) $listrikUtama : '';
                                // Baris listrik nomor 29–36: ++ mulai dari 28 agar baris pertama = 29 (lanjut setelah nomor 28 di bagian 3)
                                $listrikNomorUrut = 29;
                            @endphp
                            <div class="table-responsive mb-3">
                                <table class="instrument-table align-items-center table-flush listrik-table w-100">
                                    <thead>
                                        <tr>
                                            <th style="width:52px;">No</th>
                                            <th class="text-left">Pernyataan</th>
                                            <th class="text-right" style="min-width: 260px;">Self Assessment Puskesmas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="perizinan-jump-scroll" id="prasarana-q-31">
                                            <td class="col-no">{{ ++$listrikNomorUrut }}</td>
                                            <td class="col-question text-left">Sumber daya listrik utama Puskesmas</td>
                                            <td class="col-answer listrik-utama-answer">
                                                <div class="listrik-utama-options-inner">
                                                    @foreach(range(1, 6) as $opt)
                                                        <div class="custom-control custom-radio d-block mb-1">
                                                            <input type="radio" id="sumber_listrik_utama_{{ $opt }}" name="sumber_listrik_utama" value="{{ $opt }}" class="custom-control-input js-listrik-utama-opt"
                                                                {{ ($listrikUtamaVal === (string) $opt) ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="sumber_listrik_utama_{{ $opt }}">
                                                                @if($opt === 1)1. PLN
                                                                @elseif($opt === 2)2. Tenaga Surya/Solarsel
                                                                @elseif($opt === 3)3. Generator listrik dengan bahan bakar cair atau gas elpiji
                                                                @elseif($opt === 4)4. Tenaga Angin
                                                                @elseif($opt === 5)5. Tenaga Air
                                                                @elseif($opt === 6)6. Lainnya
                                                                @endif
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                    <input type="text" name="sumber_listrik_utama_lainnya" id="listrik_utama_lainnya_text" autocomplete="off"
                                                           class="form-control form-control-sm mt-1 js-listrik-utama-lainnya-text w-100"
                                                           style="font-size:0.8125rem;{{ $listrikUtamaVal === '6' ? '' : ' display:none;' }}"
                                                           value="{{ $listrikUtamaLainnya }}"
                                                           placeholder="Sebutkan jika memilih Lainnya">
                                                    @error('sumber_listrik_utama')
                                                    <small class="text-danger d-block">{{ $errors->first('sumber_listrik_utama') }}</small>
                                                    @enderror
                                                    @error('sumber_listrik_utama_lainnya')
                                                    <small class="text-danger d-block">{{ $errors->first('sumber_listrik_utama_lainnya') }}</small>
                                                    @enderror
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="perizinan-jump-scroll" id="prasarana-q-32">
                                            <td class="col-no">{{ ++$listrikNomorUrut }}</td>
                                            <td class="col-question text-left">Kekuatan daya listrik PLN</td>
                                            <td class="col-answer text-right">
                                                <div class="d-inline-flex align-items-center justify-content-end flex-wrap">
                                                    <input type="number" name="kekuatan_daya_pln" class="form-control form-control-sm d-inline-block text-right" style="font-size:0.8125rem;max-width:140px;min-width:100px;" min="0"
                                                           value="{{ $dayaPln !== null && $dayaPln !== '' ? $dayaPln : '' }}" placeholder="">
                                                    <span class="ml-2" style="font-size:0.8125rem;">VA</span>
                                                </div>
                                                @error('kekuatan_daya_pln')
                                                <small class="text-danger d-block">{{ $errors->first('kekuatan_daya_pln') }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                        <tr class="perizinan-jump-scroll" id="prasarana-q-33">
                                            <td class="col-no">{{ ++$listrikNomorUrut }}</td>
                                            <td class="col-question text-left">Sumber daya listrik cadangan/darurat</td>
                                            <td class="col-answer text-right">
                                                <div class="custom-control custom-radio d-block mb-1 text-right">
                                                    <input type="radio" id="sumber_listrik_cadangan_1" name="sumber_listrik_cadangan" value="1" class="custom-control-input"
                                                        {{ ($listrikCadangan == 1 || $listrikCadangan === '1') ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="sumber_listrik_cadangan_1">1. Generator listrik</label>
                                                </div>
                                                <div class="custom-control custom-radio d-block text-right">
                                                    <input type="radio" id="sumber_listrik_cadangan_2" name="sumber_listrik_cadangan" value="2" class="custom-control-input"
                                                        {{ ($listrikCadangan == 2 || $listrikCadangan === '2') ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="sumber_listrik_cadangan_2">2. Uninterruptible Power Supply (UPS)</label>
                                                </div>
                                                @error('sumber_listrik_cadangan')
                                                <small class="text-danger d-block">{{ $errors->first('sumber_listrik_cadangan') }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                        <tr class="perizinan-jump-scroll" id="prasarana-q-34">
                                            <td class="col-no">{{ ++$listrikNomorUrut }}</td>
                                            <td class="col-question text-left">Kekuatan daya listrik cadangan</td>
                                            <td class="col-answer text-right">
                                                <div class="d-inline-flex align-items-center justify-content-end flex-wrap">
                                                    <input type="number" name="kekuatan_daya_cadangan" class="form-control form-control-sm d-inline-block text-right" style="font-size:0.8125rem;max-width:140px;min-width:100px;" min="0"
                                                           value="{{ $dayaCadangan !== null && $dayaCadangan !== '' ? $dayaCadangan : '' }}" placeholder="">
                                                    <span class="ml-2" style="font-size:0.8125rem;">VA</span>
                                                </div>
                                                @error('kekuatan_daya_cadangan')
                                                <small class="text-danger d-block">{{ $errors->first('kekuatan_daya_cadangan') }}</small>
                                                @enderror
                                            </td>
                                        </tr>
                                        @foreach([35, 36, 37, 38] as $n)
                                            @php
                                                $field = 'prasarana_q'.$n;
                                                $val = old($field, $instrument3 ? $instrument3->$field : null);
                                            @endphp
                                            <tr class="perizinan-jump-scroll" id="prasarana-q-{{ $n }}">
                                                <td class="col-no">{{ ++$listrikNomorUrut }}</td>
                                                <td class="col-question text-left">
                                                    @if($n === 35) Listrik tersedia 24 jam dalam sehari
                                                    @elseif($n === 36) Ketersediaan listrik mencukupi untuk kebutuhan pelayanan Puskesmas
                                                    @elseif($n === 37) Tersedia sumber daya listrik cadangan/darurat minimal 75% dari daya listrik normal
                                                    @elseif($n === 38) Peletakan/penataan kabel listrik Puskesmas dalam kondisi yang aman, baik dan rapi
                                                    @endif
                                                </td>
                                                <td class="col-answer text-right">
                                                    <div class="custom-control custom-radio d-inline-block mr-3">
                                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                                    </div>
                                                    <div class="custom-control custom-radio d-inline-block">
                                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                                    </div>
                                                    @error($field)
                                                    <small class="text-danger d-block">{{ $errors->first($field) }}</small>
                                                    @enderror
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="section-title">5. TEKNOLOGI KOMUNIKASI DAN SISTEM INFORMASI</h5>
                            @foreach(range(39, 47) as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                @endphp
                                <div class="form-group perizinan-jump-scroll" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 39) Tersedia saluran telepon kabel Puskesmas
                                        @elseif($n === 40) Tersedia telepon seluler khusus Puskesmas
                                        @elseif($n === 41) Tersedia telepon khusus di Unit Gawat Darurat
                                        @elseif($n === 42) Tersedia jaringan internet berfungsi
                                        @elseif($n === 43) Penerangan pasien dengan jelas di area ruang tunggu
                                        @elseif($n === 44) Terdapat sistem antrian menggunakan nomor yang jelas
                                        @elseif($n === 45) Terdapat mesin nomor antrian bagi pasien yang mendaftar
                                        @elseif($n === 46) Terdapat monitor/TV yang menginformasikan nomor urut antrian pasien yang sedang dipanggil
                                        @elseif($n === 47) Terdapat perkiraan waktu pelayanan untuk range nomor antrian tertentu
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">{{ ($n >= 43 && $n <= 47) ? 'Ya' : 'Ada' }}</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">{{ ($n >= 43 && $n <= 47) ? 'Tidak' : 'Tidak ada' }}</label>
                                    </div>
                                </div>
                            @endforeach

                            <h5 class="section-title">6. SISTEM GAS MEDIK</h5>
                            @foreach(range(48, 50) as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                @endphp
                                <div class="form-group perizinan-jump-scroll" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 48) Tabung gas medik (Oksigen) Puskesmas cat warna putih dan lambang identitas baik dan bersih
                                        @elseif($n === 49) Saat digunakan tabung gas medik harus menggunakan pengaman seperti troli tabung atau dirantai dan dalam kondisi rapi
                                        @elseif($n === 50) Saat tabung tidak digunakan tabung harus menggunakan tutup pelindung/katup yang dipasang erat dan dirantai
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                    </div>
                                </div>
                            @endforeach

                            <h5 class="section-title">7. SISTEM PROTEKSI PETIR</h5>
                            @php $field = 'prasarana_q51'; $val = old($field, $instrument3 ? $instrument3->$field : null); @endphp
                            <div class="form-group perizinan-jump-scroll" id="prasarana-q-51">
                                <label class="form-control-label">Puskesmas mempunyai sistem proteksi petir terstandar</label>
                                <div class="custom-control custom-radio mr-3 d-inline-block">
                                    <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="{{ $field }}_1">Ada</label>
                                </div>
                                <div class="custom-control custom-radio d-inline-block">
                                    <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="{{ $field }}_0">Tidak ada</label>
                                </div>
                            </div>

                            <h5 class="section-title">8. SISTEM PROTEKSI KEBAKARAN</h5>
                            @foreach(range(52, 55) as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                @endphp
                                <div class="form-group perizinan-jump-scroll" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 52) Puskesmas mempunyai Alat Pemadam Api Ringan (APAR) dalam kondisi baik, rapi dan bersih
                                        @elseif($n === 53) APAR berkapasitas 2 kg, terpasang minimal satu buah, antara satu dan lainnya tidak boleh melebihi 15 m, dalam kondisi baik, rapi dan bersih
                                        @elseif($n === 54) APAR diletakkan pada dinding dengan ketinggian antara 15 - 120 cm dari daril lantai, dalam kondisi baik, rapi dan bersih
                                        @elseif($n === 55) Di Ruang Genset tersedia APAR CO2
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                    </div>
                                </div>
                            @endforeach

                            <h5 class="section-title">9. SISTEM EVAKUASI</h5>
                            @php $field = 'prasarana_q56'; $val = old($field, $instrument3 ? $instrument3->$field : null); @endphp
                            <div class="form-group perizinan-jump-scroll" id="prasarana-q-56">
                                <label class="form-control-label">Puskesmas harus menyediakan tanda/arah/petunjuk evakuasi yang jelas ke arah titik kumpul jika terjadi keadaan emergensi</label>
                                <div class="custom-control custom-radio mr-3 d-inline-block">
                                    <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                </div>
                                <div class="custom-control custom-radio d-inline-block">
                                    <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                </div>
                            </div>

                            <h5 class="section-title">10. SISTEM PENGENDALIAN KEBISINGAN</h5>
                            @foreach([57, 58] as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                @endphp
                                <div class="form-group perizinan-jump-scroll" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 57) Intensitas kebisingan equivalen di luar bangunan Puskesmas tidak lebih dari 75 dBA
                                        @else Intensitas kebisingan equivalen di dalam bangunan Puskesmas tidak lebih dari 65 dBA
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                    </div>
                                </div>
                            @endforeach

                            <h5 class="section-title">11. SISTEM TRANSPORTASI VERTIKAL DALAM PUSKESMAS</h5>
                            @foreach([59, 60] as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                @endphp
                                <div class="form-group perizinan-jump-scroll" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 59) Bila Tangga, 
                                        maka: Ukuran Tinggi Pijakan (15-17) cm; Kemiringan30 cm dari batas tangga, ujung berbelok sesuai ketentuan
                                        @else Bila Ram, 
                                        Apakah itu: Landaian Menerus, Berbelok, Berbalik Arah, atau Kearah Pintu, maka: Sudut Kemiringan Pijakan (≤70 dan panjang mendatar Ram Maksimal (9 m), Lebar Pijakan Minimal 120 cm, Lebar Bordes minimal 180 cm (Bila di lantai atas untuk pelayanan), sesuai ketentuan
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">Sesuai</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak sesuai</label>
                                    </div>
                                </div>
                            @endforeach

                            <h5 class="section-title">12. KENDARAAN OPERASIONAL, AMBULANS DAN MOBIL JENAZAH</h5>

                            @php
                                $q61 = old('prasarana_q61', $instrument3 ? $instrument3->prasarana_q61 : null);
                                $q62 = old('prasarana_q62', $instrument3 ? $instrument3->prasarana_q62 : null);
                                $q63 = old('prasarana_q63', $instrument3 ? $instrument3->prasarana_q63 : null);
                                $q64 = old('prasarana_q64', $instrument3 ? $instrument3->prasarana_q64 : null);
                            @endphp

                            <div class="form-group perizinan-jump-scroll" id="prasarana-q-61">
                                <label class="form-control-label">Kendaraan operasional (Roda 4/4WD/Perahu bermotor/Lainnya)</label>
                                <div class="custom-control custom-radio mr-3 d-inline-block">
                                    <input type="radio" id="prasarana_q61_1" name="prasarana_q61" value="1" class="custom-control-input" {{ ($q61 === 1 || $q61 === '1') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="prasarana_q61_1">Ada</label>
                                </div>
                                <div class="custom-control custom-radio d-inline-block">
                                    <input type="radio" id="prasarana_q61_0" name="prasarana_q61" value="0" class="custom-control-input" {{ ($q61 === 0 || $q61 === '0') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="prasarana_q61_0">Tidak Ada</label>
                                </div>
                            </div>

                            <div class="form-group perizinan-jump-scroll" id="prasarana-q-62">
                                <label class="form-control-label">Kendaraan Ambulans (Roda 4/4WD/Perahu bermotor/Lainnya)</label>
                                <div class="custom-control custom-radio mr-3 d-inline-block">
                                    <input type="radio" id="prasarana_q62_1" name="prasarana_q62" value="1" class="custom-control-input" {{ ($q62 === 1 || $q62 === '1') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="prasarana_q62_1">Ada</label>
                                </div>
                                <div class="custom-control custom-radio d-inline-block">
                                    <input type="radio" id="prasarana_q62_0" name="prasarana_q62" value="0" class="custom-control-input" {{ ($q62 === 0 || $q62 === '0') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="prasarana_q62_0">Tidak Ada</label>
                                </div>
                            </div>

                            <div class="form-group perizinan-jump-scroll" id="prasarana-q-63">
                                <label class="form-control-label">Mobil jenazah</label>
                                <div class="custom-control custom-radio mr-3 d-inline-block">
                                    <input type="radio" id="prasarana_q63_1" name="prasarana_q63" value="1" class="custom-control-input" {{ ($q63 === 1 || $q63 === '1') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="prasarana_q63_1">Ada</label>
                                </div>
                                <div class="custom-control custom-radio d-inline-block">
                                    <input type="radio" id="prasarana_q63_0" name="prasarana_q63" value="0" class="custom-control-input" {{ ($q63 === 0 || $q63 === '0') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="prasarana_q63_0">Tidak Ada</label>
                                </div>
                                @php
                                    $jumlahMobilJenazah = old('prasarana_mobil_jenazah_jumlah', $instrument3 ? $instrument3->prasarana_mobil_jenazah_jumlah : null);
                                @endphp
                                <input type="number" name="prasarana_mobil_jenazah_jumlah" class="form-control mt-2"
                                       min="1" placeholder="Jumlah Unit"
                                       value="{{ $jumlahMobilJenazah !== null && $jumlahMobilJenazah !== '' ? $jumlahMobilJenazah : '' }}">
                            </div>

                            <div class="form-group perizinan-jump-scroll" id="prasarana-q-64">
                                <label class="form-control-label">Roda-2: Standar/Trail</label>
                                <div class="custom-control custom-radio mr-3 d-inline-block">
                                    <input type="radio" id="prasarana_q64_1" name="prasarana_q64" value="1" class="custom-control-input" {{ ($q64 === 1 || $q64 === '1') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="prasarana_q64_1">Ada</label>
                                </div>
                                <div class="custom-control custom-radio d-inline-block">
                                    <input type="radio" id="prasarana_q64_0" name="prasarana_q64" value="0" class="custom-control-input" {{ ($q64 === 0 || $q64 === '0') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="prasarana_q64_0">Tidak Ada</label>
                                </div>
                                @php
                                    $jumlahRoda2 = old('prasarana_roda2_jumlah', $instrument3 ? $instrument3->prasarana_roda2_jumlah : null);
                                @endphp
                                <input type="number" name="prasarana_roda2_jumlah" class="form-control mt-2"
                                       min="1" placeholder="Jumlah Unit"
                                       value="{{ $jumlahRoda2 !== null && $jumlahRoda2 !== '' ? $jumlahRoda2 : '' }}">
                            </div>

                            @foreach([65, 66, 67] as $n)
                                @php
                                    $field = 'prasarana_q'.$n;
                                    $val = old($field, $instrument3 ? $instrument3->$field : null);
                                @endphp
                                <div class="form-group perizinan-jump-scroll" id="prasarana-q-{{ $n }}">
                                    <label class="form-control-label">
                                        @if($n === 65) Kendaraan operasional dalam kondisi baik, bersih dan berfungsi serta mempunyai perlengkapan/alat yang lengkap sebagai bagian kendaraan operasional
                                        @elseif($n === 66) Ambulans Puskesmas dalam kondisi baik, bersih dan berfungsi serta mempunyai alat kesehatan yang lengkap sebagai ambulan
                                        @elseif($n === 67) Puskesmas mempunyai daftar rujukan RS yang jelas dan sesuai dengan kebutuhan pasien
                                        @endif
                                    </label>
                                    <div class="custom-control custom-radio mr-3 d-inline-block">
                                        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_1">Ya</label>
                                    </div>
                                    <div class="custom-control custom-radio d-inline-block">
                                        <input type="radio" id="{{ $field }}_0" name="{{ $field }}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="{{ $field }}_0">Tidak</label>
                                    </div>
                                </div>
                            @endforeach

                            <div class="d-flex justify-content-end flex-wrap instrumen3-form-actions">
                                <button type="submit" class="btn btn-instrumen3-foot">Simpan</button>
                                @if(!empty($canLanjutKePeralatan))
                                    <a href="{{ route('admin.main.perizinan.self-assessment.instrumen4.view', $identity->id) }}"
                                       class="btn btn-instrumen3-foot ml-2">
                                        Lanjut
                                    </a>
                                @else
                                    <span class="btn btn-secondary ml-2 disabled"
                                          style="opacity:0.65;cursor:not-allowed;"
                                          title="Lengkapi semua butir Prasarana ({{ (int) ($prasaranaButirLengkap ?? 66) }} butir terhitung, termasuk isian khusus sumber air &amp; listrik), lalu klik Simpan.">
                                        Lanjut
                                    </span>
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
            var isRawatInap = @json((bool) (($instrument1->kategori_pelayanan ?? 0) == 2));
            if (!isRawatInap) {
                document.querySelectorAll('#form-instrumen3 .prasarana-rawat-inap-only').forEach(function (el) {
                    el.style.display = 'none';
                    el.classList.add('sa-hidden-ri'); // Mark as hidden for numbering
                });
            }

            var groups = document.querySelectorAll('#form-instrumen3 .form-group');
            groups.forEach(function (group) {
                if (group.style.display === 'none') return;
                var radios = group.querySelectorAll(':scope > .custom-control.custom-radio.d-inline-block');
                var label = group.querySelector(':scope > .form-control-label');
                if (!label || radios.length < 2) return;

                var firstText = (radios[0].innerText || '').trim().toLowerCase();
                var secondText = (radios[1].innerText || '').trim().toLowerCase();
                var validPair = (
                    (firstText === 'ya' && secondText === 'tidak') ||
                    (firstText === 'ada' && secondText === 'tidak ada') ||
                    (firstText === 'sesuai' && secondText === 'tidak sesuai')
                );
                if (!validPair) return;

                var rowMeta = document.createElement('div');
                rowMeta.className = 'sa-row-meta';
                rowMeta.style.display = 'none';
                rowMeta.setAttribute('data-role', 'binary-row');
                group.appendChild(rowMeta);
            });

            document.querySelectorAll('#form-instrumen3 .prasarana-q20-multi').forEach(function (group) {
                if (group.querySelector('.sa-row-meta[data-role="multi-air-row"]')) {
                    return;
                }
                var meta = document.createElement('div');
                meta.className = 'sa-row-meta';
                meta.style.display = 'none';
                meta.setAttribute('data-role', 'multi-air-row');
                group.appendChild(meta);
            });

            var sectionTitles = document.querySelectorAll('#form-instrumen3 h5.section-title');
            var globalQuestionNo = 0;
            sectionTitles.forEach(function (titleEl) {
                var tableWrapper = document.createElement('div');
                tableWrapper.className = 'table-responsive mb-3';
                var table = document.createElement('table');
                table.className = 'instrument-table align-items-center table-flush';

                table.innerHTML = '<thead><tr><th style="width:52px;">No</th><th class="text-left">Pernyataan</th><th style="width:230px;" class="text-right">Self Assessment Puskesmas</th></tr></thead><tbody></tbody>';
                var tbody = table.querySelector('tbody');

                var next = titleEl.nextElementSibling;
                var foundRow = false;
                while (next && !next.classList.contains('section-title')) {
                    var current = next;
                    next = next.nextElementSibling;

                    if (!current.classList.contains('form-group')) continue;

                    var markerMulti = current.querySelector('.sa-row-meta[data-role="multi-air-row"]');
                    if (markerMulti) {
                        var labelM = current.querySelector(':scope > .form-control-label');
                        var answerEl = current.querySelector(':scope > .prasarana-q20-answers');
                        if (!labelM || !answerEl) {
                            continue;
                        }

                        globalQuestionNo += 1;

                        var rowM = document.createElement('tr');
                        if (current.id) {
                            rowM.id = current.id;
                            current.removeAttribute('id');
                        }
                        rowM.className = (current.className || '') + ' perizinan-jump-scroll';
                        var colNoM = document.createElement('td');
                        colNoM.className = 'col-no';
                        colNoM.textContent = String(globalQuestionNo);

                        var colQuestionM = document.createElement('td');
                        colQuestionM.className = 'col-question text-left';
                        colQuestionM.textContent = labelM.innerText.trim();

                        var colAnswerM = document.createElement('td');
                        colAnswerM.className = 'col-answer col-answer-stack-left';
                        colAnswerM.style.whiteSpace = 'normal';
                        colAnswerM.appendChild(answerEl);

                        rowM.appendChild(colNoM);
                        rowM.appendChild(colQuestionM);
                        rowM.appendChild(colAnswerM);
                        tbody.appendChild(rowM);
                        current.style.display = 'none';
                        foundRow = true;
                        continue;
                    }

                    var marker = current.querySelector('.sa-row-meta[data-role="binary-row"]');
                    if (!marker) continue;

                    var label = current.querySelector(':scope > .form-control-label');
                    var radios = current.querySelectorAll(':scope > .custom-control.custom-radio.d-inline-block');
                    if (!label || radios.length < 2) continue;

                    globalQuestionNo += 1;

                    var row = document.createElement('tr');
                    if (current.id) {
                        row.id = current.id;
                        current.removeAttribute('id');
                    }
                    row.className = (current.className || '') + ' perizinan-jump-scroll';
                    var colNo = document.createElement('td');
                    colNo.className = 'col-no';
                    colNo.textContent = String(globalQuestionNo);

                    var colQuestion = document.createElement('td');
                    colQuestion.className = 'col-question text-left';
                    colQuestion.textContent = label.innerText.trim();

                    var colAnswer = document.createElement('td');
                    colAnswer.className = 'col-answer';
                    radios.forEach(function (radio) {
                        colAnswer.appendChild(radio);
                    });
                    var err = current.querySelector(':scope > small.text-danger');
                    if (err) {
                        colAnswer.appendChild(document.createElement('br'));
                        colAnswer.appendChild(err);
                    }

                    row.appendChild(colNo);
                    row.appendChild(colQuestion);
                    row.appendChild(colAnswer);
                    tbody.appendChild(row);
                    current.style.display = 'none';
                    foundRow = true;
                }

                if (foundRow) {
                    tableWrapper.appendChild(table);
                    titleEl.insertAdjacentElement('afterend', tableWrapper);
                }
            });

            // Recalculate ALL numbering visually to be 100% sequential across all tables
            var seq = 1;
            document.querySelectorAll('#form-instrumen3 tr.perizinan-jump-scroll').forEach(function(tr) {
                var col = tr.querySelector('.col-no');
                if (col && window.getComputedStyle(tr).display !== 'none' && !tr.classList.contains('sa-hidden-ri')) {
                    col.textContent = seq++;
                }
            });

            var sabRadios = document.querySelectorAll('#form-instrumen3 input.js-sab-radio');
            var sabInp = document.querySelector('#form-instrumen3 .js-sab-lainnya-text');
            if (sabRadios.length && sabInp) {
                function sabSyncLainnya() {
                    var sel = document.querySelector('#form-instrumen3 input[name="sumber_air_bersih"]:checked');
                    if (sel && sel.value === '3') {
                        sabInp.style.display = 'block';
                    } else {
                        sabInp.style.display = 'none';
                        sabInp.value = '';
                    }
                }
                sabRadios.forEach(function (r) {
                    r.addEventListener('change', sabSyncLainnya);
                });
                sabSyncLainnya();
            }

            var listrikUtamaRadios = document.querySelectorAll('#form-instrumen3 input.js-listrik-utama-opt');
            var listrikUtamaLainnyaInp = document.querySelector('#form-instrumen3 .js-listrik-utama-lainnya-text');
            if (listrikUtamaRadios.length && listrikUtamaLainnyaInp) {
                function syncListrikUtamaLainnya() {
                    var sel = document.querySelector('#form-instrumen3 input.js-listrik-utama-opt:checked');
                    if (sel && sel.value === '6') {
                        listrikUtamaLainnyaInp.style.display = 'block';
                    } else {
                        listrikUtamaLainnyaInp.style.display = 'none';
                        listrikUtamaLainnyaInp.value = '';
                    }
                }
                listrikUtamaRadios.forEach(function (r) {
                    r.addEventListener('change', syncListrikUtamaLainnya);
                });
                syncListrikUtamaLainnya();
            }

            var form = document.getElementById('form-instrumen3');
            var editBtn = document.getElementById('btn-edit-instrumen3');
            if (!form || !editBtn) return;

            var controls = form.querySelectorAll('input, select, textarea, button[type="submit"], input[type="submit"]');

            function setViewMode(disabled) {
                controls.forEach(function (el) {
                    if (el.type === 'hidden') return;
                    el.disabled = disabled;
                });
            }

            @if($instrument3)
            setViewMode(true);
            @endif

            editBtn.addEventListener('click', function () {
                setViewMode(false);
                form.scrollIntoView({behavior: 'smooth'});
            });

            form.addEventListener('submit', function () {
                setViewMode(false);
            });
        });
    </script>
    @if(!empty($prasaranaJumpLinks ?? []))
        @include('admin.dinkes.main.perizinan.partials.perizinan-missing-butir-jump-script', ['formId' => 'form-instrumen3'])
    @endif
@endsection

