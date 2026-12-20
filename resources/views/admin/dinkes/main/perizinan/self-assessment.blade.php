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
            font-size: 80%;
            font-weight: 400;
            line-height: 1.5;
        }

        .alert-perizinan-saved .fa-check-circle {
            color: #fff !important;
        }

        .alert-perizinan-saved strong {
            color: #fff !important;
        }

        #form-instrumen1 .btn-instrumen3-foot {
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

        #form-instrumen1 .btn-instrumen3-foot:hover,
        #form-instrumen1 .btn-instrumen3-foot:focus {
            background-color: #24a06d;
            color: #fff !important;
            box-shadow: 0 6px 16px rgba(45, 206, 137, 0.45);
        }

        #form-instrumen1 a.btn-instrumen3-foot {
            line-height: 1.5;
            text-decoration: none;
        }

        /* Styling Penanda Pernyataan Negatif */
        .callout-negatif {
            background: linear-gradient(135deg, #fffcf5 0%, #fff9e6 100%);
            border-left: 5px solid #f6c23e;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(246, 194, 62, 0.12);
            padding: 16px 20px;
            margin-bottom: 22px;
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
            padding: 0.25rem 0.55rem;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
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
                        <li class="breadcrumb-item active" aria-current="page">Self Assessment</li>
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
                                <h3 class="mb-0">{{$title}} (Data Umum dan Lokasi)</h3>
                                <small class="mb-0">Puskesmas: {{$identity->nama_puskesmas}} (Tahun {{$identity->year}})</small>
                            </div>
                            <div class="col text-right d-flex align-items-center justify-content-end flex-wrap">
                                <a href="{{ route('admin.main.perizinan.identity.edit') }}"
                                   class="btn btn-sm btn-outline-secondary shadow-sm mr-2"
                                   title="Kembali ke Form Identitas"
                                   aria-label="Kembali ke Form Identitas">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                                @if($instrument1)
                                    <button type="button" id="btn-edit-instrumen1" class="btn btn-sm btn-outline-secondary shadow-sm">
                                        <i class="fas fa-pen mr-1"></i> Edit Jawaban
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(!$instrument1)
                            <div class="alert alert-info">
                                Silakan isi Instrumen 1. Untuk pertanyaan Ya/Tidak, <b>Ya = 1</b> dan <b>Tidak = 0</b>.
                            </div>
                        @elseif($instrument1)
                            <div class="alert alert-perizinan-saved mb-3 py-2 px-3 shadow-sm d-flex align-items-start">
                                <i class="fas fa-check-circle mr-2 mt-1" style="font-size: 1em;"></i>
                                <span class="mb-0">
                                    Instrumen 1 sudah tersimpan. Untuk mengubah jawaban, klik <strong>Edit Jawaban</strong> lalu <strong>Simpan</strong>.
                                </span>
                            </div>
                        @endif

                        <form id="form-instrumen1" action="{{ route('admin.main.perizinan.self-assessment.instrumen1.store', $identity->id) }}" method="post">
                            @csrf

                            @include('admin.dinkes.main.perizinan.partials.perizinan-missing-butir-panel', ['jumpLinks' => $organisasiLokasiJumpLinks ?? []])

                            <h4 class="mb-3">III.A ORGANISASI MANAJEMEN</h4>

                            <div class="form-group">
                                <label class="form-control-label">Nomor Sertifikat Standar</label>
                                <input type="text" name="nomor_sertifikat_standar" class="form-control mb-0"
                                       value="{{ old('nomor_sertifikat_standar', $instrument1->nomor_sertifikat_standar ?? '') }}">
                                @error('nomor_sertifikat_standar')
                                <small class="text-danger">{{ $errors->first('nomor_sertifikat_standar') }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Tanggal terbit Sertifikat Standar</label>
                                <input type="date" name="tanggal_terbit_sertifikat_standar" class="form-control mb-0"
                                       value="{{ old('tanggal_terbit_sertifikat_standar', $instrument1->tanggal_terbit_sertifikat_standar ?? '') }}">
                                @error('tanggal_terbit_sertifikat_standar')
                                <small class="text-danger">{{ $errors->first('tanggal_terbit_sertifikat_standar') }}</small>
                                @enderror
                            </div>

                            <div class="form-group perizinan-jump-scroll" id="instrumen1-jump-wilayah">
                                <label class="form-control-label d-block">Kategori Puskesmas (berdasarkan karakteristik wilayah kerja) <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib</i></span></label>
                                @php
                                    $kw = old('kategori_wilayah', $instrument1->kategori_wilayah ?? '');
                                @endphp

                                <div class="custom-control custom-radio">
                                    <input type="radio" id="kw2" name="kategori_wilayah" value="2" class="custom-control-input" {{ ($kw == 2) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="kw2">1. Puskesmas Kawasan Tidak Terpencil (Kawasan Pedesaan)</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="kw3" name="kategori_wilayah" value="3" class="custom-control-input" {{ ($kw == 3) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="kw3">2. Puskesmas Kawasan Tidak Terpencil (Kawasan Perkotaan)</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="kw4" name="kategori_wilayah" value="4" class="custom-control-input" {{ ($kw == 4) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="kw4">3. Puskesmas Kawasan Terpencil</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="kw5" name="kategori_wilayah" value="5" class="custom-control-input" {{ ($kw == 5) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="kw5">4. Puskesmas Kawasan Sangat Terpencil</label>
                                </div>
                                @if($kw == 1)
                                    <small class="text-warning d-block mt-2">
                                        Data lama tersimpan sebagai "Tidak Terpencil". Silakan pilih opsi (1) atau (2).
                                    </small>
                                @endif
                                @error('kategori_wilayah')
                                <small class="text-danger d-block">{{ $errors->first('kategori_wilayah') }}</small>
                                @enderror
                            </div>

                            <div class="form-group perizinan-jump-scroll" id="instrumen1-jump-pelayanan">
                                <label class="form-control-label d-block">Kategori Puskesmas (berdasarkan kemampuan pelayanan) <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib</i></span></label>
                                @php
                                    $kp = old('kategori_pelayanan', $instrument1->kategori_pelayanan ?? '');
                                @endphp
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="kp1" name="kategori_pelayanan" value="1" class="custom-control-input" {{ ($kp == 1) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="kp1">Puskesmas Non Rawat Inap</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="kp2" name="kategori_pelayanan" value="2" class="custom-control-input" {{ ($kp == 2) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="kp2">Puskesmas Rawat Inap</label>
                                </div>
                                @error('kategori_pelayanan')
                                <small class="text-danger d-block">{{ $errors->first('kategori_pelayanan') }}</small>
                                @enderror
                            </div>

                            <hr class="my-4">

                            <h4 class="mb-3">III.B LOKASI PUSKESMAS</h4>

                            @php
                                $lokasiQuestions = [
                                    1 => 'Puskesmas mempunyai sertifikat tanah',
                                    2 => 'Puskesmas mempunyai Sertifikat Laik Fungsi',
                                    3 => 'Puskesmas tidak di tepi lereng',
                                    4 => 'Puskesmas tidak dekat kaki gunung yang rawan terhadap tanah longsor',
                                    5 => 'Puskesmas tidak dekat anak sungai, sungai atau badan air yang dapat mengikis',
                                    6 => 'Puskesmas tidak di atas atau dekat dengan jalur patahan aktif',
                                    7 => 'Puskesmas tidak di daerah rawan tsunami',
                                    8 => 'Puskesmas tidak di daerah rawan banjir',
                                    9 => 'Puskesmas tidak dalam zona topan',
                                    10 => 'Puskesmas tidak di daerah rawan badai',
                                    11 => 'Puskesmas mudah dijangkau oleh masyarakat',
                                    12 => 'Puskesmas memiliki akses transportasi',
                                    13 => 'Tersedia jalur yang aksesibel untuk penyandang disabilitas yang rapi dan bersih',
                                    14 => 'Fasilitas parkir Puskesmas memadai, rapi dan bersih',
                                    15 => 'Tersedia pagar keliling untuk pengamanan Puskesmas dalam kondisi baik, rapi dan bersih',
                                    16 => 'Puskesmas tidak berdiri di area sekitar Saluran Udara Tegangan Tinggi (SUTT) dan Saluran Udara Tegangan Ekstra Tinggi (SUTET)',
                                ];
                                $negatifNos = [3, 4, 5, 6, 7, 8, 9, 10, 16];
                                $negatifHints = [
                                    3 => 'Pilih "Ya" jika lokasi Puskesmas AMAN (tidak berada di tepi lereng).',
                                    4 => 'Pilih "Ya" jika lokasi Puskesmas AMAN (tidak dekat kaki gunung yang rawan longsor).',
                                    5 => 'Pilih "Ya" jika lokasi Puskesmas AMAN (tidak dekat sungai yang mengikis pondasi).',
                                    6 => 'Pilih "Ya" jika lokasi Puskesmas AMAN (tidak di atas/dekat jalur patahan aktif).',
                                    7 => 'Pilih "Ya" jika lokasi Puskesmas AMAN (tidak di daerah rawan tsunami).',
                                    8 => 'Pilih "Ya" jika lokasi Puskesmas AMAN (tidak di daerah rawan banjir).',
                                    9 => 'Pilih "Ya" jika lokasi Puskesmas AMAN (tidak dalam zona topan).',
                                    10 => 'Pilih "Ya" jika lokasi Puskesmas AMAN (tidak di daerah rawan badai).',
                                    16 => 'Pilih "Ya" jika lokasi Puskesmas AMAN (tidak berdiri di sekitar SUTT/SUTET).',
                                ];
                            @endphp

                            {{-- Disclaimer Box Petunjuk Pernyataan Negatif --}}
                            <div class="callout-negatif">
                                <div class="d-flex align-items-start">
                                    <div class="mr-3 mt-1" style="font-size: 1.35rem; color: #f6c23e;">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="w-100">
                                        <h5 class="mb-1 font-weight-bold" style="color: #856404;">
                                            Panduan Pengisian Pernyataan Negatif (Butir No. 3 s/d 10 &amp; 16)
                                        </h5>
                                        <p class="mb-2 text-sm text-dark" style="line-height: 1.5;">
                                            Pada butir berlatar <strong>kuning muda</strong> dengan penanda <span class="badge-negatif"><i class="fas fa-exclamation-triangle mr-1"></i>Pernyataan Negatif</span>, pernyataan memuat kata <strong class="text-danger">"tidak"</strong>. Mohon perhatikan ketentuan jawaban agar tidak terbalik:
                                        </p>
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <div class="p-2 rounded h-100" style="background-color: #f6ffed; border: 1px solid #b7eb8f;">
                                                    <span class="badge badge-success px-2 py-1 mb-1 font-weight-bold">
                                                        <i class="fas fa-check mr-1"></i>Pilih "Ya" (Aman / Sesuai Standar)
                                                    </span>
                                                    <div class="text-xs text-muted" style="line-height: 1.4;">
                                                        Pilih opsi ini jika Puskesmas Anda <strong>memang TIDAK berada / TIDAK mengalami</strong> kondisi bahaya tersebut (lokasi aman dan memenuhi standar perizinan).
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="p-2 rounded h-100" style="background-color: #fff2f0; border: 1px solid #ffccc7;">
                                                    <span class="badge badge-danger px-2 py-1 mb-1 font-weight-bold">
                                                        <i class="fas fa-times mr-1"></i>Pilih "Tidak" (Berisiko / Tidak Memenuhi)
                                                    </span>
                                                    <div class="text-xs text-muted" style="line-height: 1.4;">
                                                        Pilih opsi ini jika Puskesmas Anda <strong>berada / terdampak</strong> pada area rawan/bahaya tersebut (kondisi berisiko dan tidak memenuhi standar).
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:60px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th style="width:260px;">Jawaban Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($lokasiQuestions as $no => $text)
                                        @php
                                            $field = 'lokasi_q'.$no;
                                            $val = old($field, $instrument1 ? $instrument1->$field : '');
                                            $isNegatif = in_array($no, $negatifNos, true);
                                        @endphp
                                        <tr class="perizinan-jump-scroll {{ $isNegatif ? 'perizinan-row-negatif' : '' }}" id="instrumen1-jump-lokasi-{{$no}}">
                                            <td class="text-center font-weight-bold">{{$no}}</td>
                                            <td class="text-left" style="white-space: normal; line-height: 1.5;">
                                                @if($isNegatif)
                                                    <div>
                                                        <span>{!! preg_replace('/\btidak\b/i', '<strong class="text-danger"><u>tidak</u></strong>', e($text)) !!}</span>
                                                        <span class="badge-negatif ml-2">
                                                            <i class="fas fa-exclamation-triangle mr-1 text-warning"></i>Pernyataan Negatif
                                                        </span>
                                                    </div>
                                                    @if(isset($negatifHints[$no]))
                                                        <small class="text-muted d-block mt-1 font-italic" style="font-size: 0.8rem;">
                                                            <i class="fas fa-info-circle text-info mr-1"></i>{{ $negatifHints[$no] }}
                                                        </small>
                                                    @endif
                                                @else
                                                    <span>{{$text}}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <div class="custom-control custom-radio mr-3 text-left">
                                                        <input type="radio" id="{{$field}}_1" name="{{$field}}" value="1" class="custom-control-input" {{ ($val === 1 || $val === '1') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="{{$field}}_1">
                                                            <span class="font-weight-bold">Ya</span>
                                                            @if($isNegatif)
                                                                <small class="text-success font-weight-bold d-block" style="font-size: 0.72rem; line-height: 1.1;">(Aman / Sesuai)</small>
                                                            @endif
                                                        </label>
                                                    </div>
                                                    <div class="custom-control custom-radio text-left">
                                                        <input type="radio" id="{{$field}}_0" name="{{$field}}" value="0" class="custom-control-input" {{ ($val === 0 || $val === '0') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="{{$field}}_0">
                                                            <span class="font-weight-bold">Tidak</span>
                                                            @if($isNegatif)
                                                                <small class="text-danger font-weight-bold d-block" style="font-size: 0.72rem; line-height: 1.1;">(Berisiko)</small>
                                                            @endif
                                                        </label>
                                                    </div>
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

                            <div class="d-flex justify-content-end flex-wrap instrumen3-form-actions">
                                <button type="submit" class="btn btn-instrumen3-foot">Simpan</button>
                                @if(!empty($canLanjutKeBangunan))
                                    <a href="{{ route('admin.main.perizinan.self-assessment.instrumen2.view', $identity->id) }}"
                                       class="btn btn-instrumen3-foot ml-2">
                                        Lanjut
                                    </a>
                                @else
                                    <span class="btn btn-secondary ml-2 disabled"
                                          style="opacity:0.65;cursor:not-allowed;"
                                          title="Lengkapi semua isian Organisasi dan Lokasi (termasuk III.B), lalu klik Simpan.">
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

    @if($instrument1)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var form = document.getElementById('form-instrumen1');
                var editBtn = document.getElementById('btn-edit-instrumen1');
                if (!form || !editBtn) return;

                var controls = form.querySelectorAll('input, select, textarea, button[type="submit"]');

                controls.forEach(function (el) {
                    if (el.type === 'hidden') return;
                    el.disabled = true;
                });

                editBtn.addEventListener('click', function () {
                    controls.forEach(function (el) {
                        if (el.type === 'hidden') return;
                        el.disabled = false;
                    });
                    form.scrollIntoView({behavior: 'smooth'});
                });
            });
        </script>
    @endif
    @if(!empty($organisasiLokasiJumpLinks ?? []))
        @include('admin.dinkes.main.perizinan.partials.perizinan-missing-butir-jump-script', ['formId' => 'form-instrumen1'])
    @endif
@endsection

