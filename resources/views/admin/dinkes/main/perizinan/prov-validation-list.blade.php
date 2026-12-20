@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9 pb-5">
        <div class="row align-items-center mb-3">
            <div class="col-12">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">Perizinan Puskesmas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Validasi Penilaian</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 mb-3">
                <div class="card shadow">
                    <div class="card-header border-0 d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <h3 class="mb-0">{{ $identity->nama_puskesmas }}</h3>
                            <small class="text-muted d-block">
                                Tahun {{ $identity->year }} —
                                {{ optional(optional($identity->admin)->region)->name ?? ($identity->kabupaten_kota ?? '—') }}
                            </small>
                        </div>
                        <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-sm" style="color: #5e72e4; font-weight: 500; background: transparent; border: none; box-shadow: none;">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @php
            $assessors = $identity->prov_validation_data['assessors'] ?? [];
            
            $prov1_name = $assessors['dinkes_prov'][0]['name'] ?? '';
            $prov1_phone = $assessors['dinkes_prov'][0]['phone'] ?? '';
            $prov1_jabatan = $assessors['dinkes_prov'][0]['jabatan'] ?? '';
            $prov2_name = $assessors['dinkes_prov'][1]['name'] ?? '';
            $prov2_phone = $assessors['dinkes_prov'][1]['phone'] ?? '';
            $prov2_jabatan = $assessors['dinkes_prov'][1]['jabatan'] ?? '';
            $prov3_name = $assessors['dinkes_prov'][2]['name'] ?? '';
            $prov3_phone = $assessors['dinkes_prov'][2]['phone'] ?? '';
            $prov3_jabatan = $assessors['dinkes_prov'][2]['jabatan'] ?? '';
            $prov4_name = $assessors['dinkes_prov'][3]['name'] ?? '';
            $prov4_phone = $assessors['dinkes_prov'][3]['phone'] ?? '';
            $prov4_jabatan = $assessors['dinkes_prov'][3]['jabatan'] ?? '';

            $kab1_name = $assessors['dinkes_kab'][0]['name'] ?? '';
            $kab1_phone = $assessors['dinkes_kab'][0]['phone'] ?? '';
            $kab1_jabatan = $assessors['dinkes_kab'][0]['jabatan'] ?? '';
            $kab2_name = $assessors['dinkes_kab'][1]['name'] ?? '';
            $kab2_phone = $assessors['dinkes_kab'][1]['phone'] ?? '';
            $kab2_jabatan = $assessors['dinkes_kab'][1]['jabatan'] ?? '';
            $kab3_name = $assessors['dinkes_kab'][2]['name'] ?? '';
            $kab3_phone = $assessors['dinkes_kab'][2]['phone'] ?? '';
            $kab3_jabatan = $assessors['dinkes_kab'][2]['jabatan'] ?? '';
            $kab4_name = $assessors['dinkes_kab'][3]['name'] ?? '';
            $kab4_phone = $assessors['dinkes_kab'][3]['phone'] ?? '';
            $kab4_jabatan = $assessors['dinkes_kab'][3]['jabatan'] ?? '';

            $ptsp1_name = $assessors['dpmptsp'][0]['name'] ?? '';
            $ptsp1_phone = $assessors['dpmptsp'][0]['phone'] ?? '';
            $ptsp1_jabatan = $assessors['dpmptsp'][0]['jabatan'] ?? '';
            $ptsp2_name = $assessors['dpmptsp'][1]['name'] ?? '';
            $ptsp2_phone = $assessors['dpmptsp'][1]['phone'] ?? '';
            $ptsp2_jabatan = $assessors['dpmptsp'][1]['jabatan'] ?? '';
            $ptsp3_name = $assessors['dpmptsp'][2]['name'] ?? '';
            $ptsp3_phone = $assessors['dpmptsp'][2]['phone'] ?? '';
            $ptsp3_jabatan = $assessors['dpmptsp'][2]['jabatan'] ?? '';
            $ptsp4_name = $assessors['dpmptsp'][3]['name'] ?? '';
            $ptsp4_phone = $assessors['dpmptsp'][3]['phone'] ?? '';
            $ptsp4_jabatan = $assessors['dpmptsp'][3]['jabatan'] ?? '';

            $tanggal_pembinaan = $assessors['tanggal_pembinaan'] ?? '';

            $hasAssessors = !empty($prov1_name) || !empty($prov2_name) || !empty($kab1_name) || !empty($kab2_name) || !empty($ptsp1_name) || !empty($ptsp2_name) || !empty($tanggal_pembinaan);
        @endphp

        <div class="row mb-3">
            <div class="col-xl-12">
                <div class="card shadow border-0">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-users-cog text-primary mr-3" style="font-size: 1.5rem;"></i>
                            <div>
                                <h3 class="mb-0">Tim Penilai Lapangan</h3>
                                <small class="text-muted">Nama-nama petugas yang turun ke lapangan dan tanggal pembinaan untuk BA fisik.</small>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#collapseAssessors" aria-expanded="false" aria-controls="collapseAssessors">
                            <i class="fas fa-edit mr-1"></i> Kelola Tim Penilai
                        </button>
                    </div>
                    
                    {{-- Summary Panel (Shown if assessors are already filled) --}}
                    @if($hasAssessors)
                        <div class="card-body bg-light py-3 border-bottom">
                            <div class="row">
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <span class="d-block text-xs font-weight-bold text-muted text-uppercase">Dinkes Provinsi</span>
                                    <div class="text-sm font-weight-bold text-dark text-wrap" style="white-space: normal;">
                                        @if($prov1_name) 1. {{ $prov1_name }} @if($prov1_jabatan) ({{ $prov1_jabatan }}) @endif @if($prov1_phone) <br><small class="text-muted">Telp: {{ $prov1_phone }}</small> @endif @endif
                                        @if($prov2_name) <br>2. {{ $prov2_name }} @if($prov2_jabatan) ({{ $prov2_jabatan }}) @endif @if($prov2_phone) <br><small class="text-muted">Telp: {{ $prov2_phone }}</small> @endif @endif
                                        @if($prov3_name) <br>3. {{ $prov3_name }} @if($prov3_jabatan) ({{ $prov3_jabatan }}) @endif @if($prov3_phone) <br><small class="text-muted">Telp: {{ $prov3_phone }}</small> @endif @endif
                                        @if($prov4_name) <br>4. {{ $prov4_name }} @if($prov4_jabatan) ({{ $prov4_jabatan }}) @endif @if($prov4_phone) <br><small class="text-muted">Telp: {{ $prov4_phone }}</small> @endif @endif
                                        @if(!$prov1_name && !$prov2_name) <span class="text-muted font-weight-normal">—</span> @endif
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <span class="d-block text-xs font-weight-bold text-muted text-uppercase">Dinkes Kabupaten/Kota</span>
                                    <div class="text-sm font-weight-bold text-dark text-wrap" style="white-space: normal;">
                                        @if($kab1_name) 1. {{ $kab1_name }} @if($kab1_jabatan) ({{ $kab1_jabatan }}) @endif @if($kab1_phone) <br><small class="text-muted">Telp: {{ $kab1_phone }}</small> @endif @endif
                                        @if($kab2_name) <br>2. {{ $kab2_name }} @if($kab2_jabatan) ({{ $kab2_jabatan }}) @endif @if($kab2_phone) <br><small class="text-muted">Telp: {{ $kab2_phone }}</small> @endif @endif
                                        @if($kab3_name) <br>3. {{ $kab3_name }} @if($kab3_jabatan) ({{ $kab3_jabatan }}) @endif @if($kab3_phone) <br><small class="text-muted">Telp: {{ $kab3_phone }}</small> @endif @endif
                                        @if($kab4_name) <br>4. {{ $kab4_name }} @if($kab4_jabatan) ({{ $kab4_jabatan }}) @endif @if($kab4_phone) <br><small class="text-muted">Telp: {{ $kab4_phone }}</small> @endif @endif
                                        @if(!$kab1_name && !$kab2_name) <span class="text-muted font-weight-normal">—</span> @endif
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <span class="d-block text-xs font-weight-bold text-muted text-uppercase">DPMPTSP / PTSP</span>
                                    <div class="text-sm font-weight-bold text-dark text-wrap" style="white-space: normal;">
                                        @if($ptsp1_name) 1. {{ $ptsp1_name }} @if($ptsp1_jabatan) ({{ $ptsp1_jabatan }}) @endif @if($ptsp1_phone) <br><small class="text-muted">Telp: {{ $ptsp1_phone }}</small> @endif @endif
                                        @if($ptsp2_name) <br>2. {{ $ptsp2_name }} @if($ptsp2_jabatan) ({{ $ptsp2_jabatan }}) @endif @if($ptsp2_phone) <br><small class="text-muted">Telp: {{ $ptsp2_phone }}</small> @endif @endif
                                        @if($ptsp3_name) <br>3. {{ $ptsp3_name }} @if($ptsp3_jabatan) ({{ $ptsp3_jabatan }}) @endif @if($ptsp3_phone) <br><small class="text-muted">Telp: {{ $ptsp3_phone }}</small> @endif @endif
                                        @if($ptsp4_name) <br>4. {{ $ptsp4_name }} @if($ptsp4_jabatan) ({{ $ptsp4_jabatan }}) @endif @if($ptsp4_phone) <br><small class="text-muted">Telp: {{ $ptsp4_phone }}</small> @endif @endif
                                        @if(!$ptsp1_name && !$ptsp2_name) <span class="text-muted font-weight-normal">—</span> @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <span class="d-block text-xs font-weight-bold text-muted text-uppercase">Tanggal Pembinaan</span>
                                    <div class="text-sm font-weight-bold text-dark text-wrap" style="white-space: normal;">
                                        @if($tanggal_pembinaan)
                                            <i class="fas fa-calendar-alt text-primary mr-1"></i> {{ \Carbon\Carbon::parse($tanggal_pembinaan)->translatedFormat('d F Y') }}
                                        @else
                                            <span class="text-muted font-weight-normal">—</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card-body bg-light py-3 border-bottom text-center">
                            <span class="badge badge-warning text-uppercase px-3 py-2"><i class="fas fa-exclamation-triangle mr-1"></i> Tim Penilai Belum Diinput</span>
                            <p class="text-sm text-muted mb-0 mt-2">Harap isi nama tim penilai lapangan dan tanggal pembinaan agar tercantum pada lembar tanda tangan Berita Acara.</p>
                        </div>
                    @endif

                    <div class="collapse" id="collapseAssessors">
                        <div class="card-body">
                            <form action="{{ route('admin.main.perizinan.prov.validate.assessors.store', $identity->id) }}" method="POST">
                                @csrf
                                
                                {{-- Tanggal Pembinaan Row --}}
                                <div class="row mb-4 border-bottom pb-3">
                                    <div class="col-md-4">
                                        <div class="form-group mb-0">
                                            <label class="form-control-label text-sm text-primary font-weight-bold"><i class="fas fa-calendar-alt mr-1"></i> Tanggal Pembinaan</label>
                                            <input type="date" name="tanggal_pembinaan" value="{{ $tanggal_pembinaan }}" class="form-control form-control-sm" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    {{-- Dinkes Provinsi --}}
                                    <div class="col-md-4 border-right">
                                        <h4 class="heading-small text-primary mb-3"><i class="fas fa-building mr-1"></i> Dinkes Provinsi (Max 4)</h4>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 1 - Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" name="prov_name_1" value="{{ $prov1_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 1" required>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 1 - Jabatan / Bidang <span class="text-danger">*</span></label>
                                            <input type="text" name="prov_jabatan_1" value="{{ $prov1_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Kabid Pelayanan Kesehatan" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-control-label text-xs">Petugas 1 - Nomor Telepon Seluler <span class="text-danger">*</span></label>
                                            <input type="text" name="prov_phone_1" value="{{ $prov1_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890" required>
                                        </div>
                                        <hr class="my-2">
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 2 - Nama Lengkap</label>
                                            <input type="text" name="prov_name_2" value="{{ $prov2_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 2">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 2 - Jabatan / Bidang</label>
                                            <input type="text" name="prov_jabatan_2" value="{{ $prov2_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Pengawas Rumah Sakit">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 2 - Nomor Telepon Seluler</label>
                                            <input type="text" name="prov_phone_2" value="{{ $prov2_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890">
                                        </div>
                                        <hr class="my-2">
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 3 - Nama Lengkap</label>
                                            <input type="text" name="prov_name_3" value="{{ $prov3_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 3">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 3 - Jabatan / Bidang</label>
                                            <input type="text" name="prov_jabatan_3" value="{{ $prov3_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Jabatan Petugas 3">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 3 - Nomor Telepon Seluler</label>
                                            <input type="text" name="prov_phone_3" value="{{ $prov3_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890">
                                        </div>
                                        <hr class="my-2">
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 4 - Nama Lengkap</label>
                                            <input type="text" name="prov_name_4" value="{{ $prov4_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 4">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 4 - Jabatan / Bidang</label>
                                            <input type="text" name="prov_jabatan_4" value="{{ $prov4_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Jabatan Petugas 4">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="form-control-label text-xs">Petugas 4 - Nomor Telepon Seluler</label>
                                            <input type="text" name="prov_phone_4" value="{{ $prov4_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890">
                                        </div>
                                    </div>
                                    
                                    {{-- Dinkes Kab/Kota --}}
                                    <div class="col-md-4 border-right">
                                        <h4 class="heading-small text-info mb-3"><i class="fas fa-city mr-1"></i> Dinkes Kab/Kota (Max 4)</h4>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 1 - Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" name="kab_name_1" value="{{ $kab1_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 1" required>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 1 - Jabatan / Bidang <span class="text-danger">*</span></label>
                                            <input type="text" name="kab_jabatan_1" value="{{ $kab1_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Kasi Perizinan Faskes" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-control-label text-xs">Petugas 1 - Nomor Telepon Seluler <span class="text-danger">*</span></label>
                                            <input type="text" name="kab_phone_1" value="{{ $kab1_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890" required>
                                        </div>
                                        <hr class="my-2">
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 2 - Nama Lengkap</label>
                                            <input type="text" name="kab_name_2" value="{{ $kab2_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 2">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 2 - Jabatan / Bidang</label>
                                            <input type="text" name="kab_jabatan_2" value="{{ $kab2_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Staf SDK">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 2 - Nomor Telepon Seluler</label>
                                            <input type="text" name="kab_phone_2" value="{{ $kab2_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890">
                                        </div>
                                        <hr class="my-2">
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 3 - Nama Lengkap</label>
                                            <input type="text" name="kab_name_3" value="{{ $kab3_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 3">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 3 - Jabatan / Bidang</label>
                                            <input type="text" name="kab_jabatan_3" value="{{ $kab3_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Jabatan Petugas 3">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 3 - Nomor Telepon Seluler</label>
                                            <input type="text" name="kab_phone_3" value="{{ $kab3_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890">
                                        </div>
                                        <hr class="my-2">
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 4 - Nama Lengkap</label>
                                            <input type="text" name="kab_name_4" value="{{ $kab4_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 4">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 4 - Jabatan / Bidang</label>
                                            <input type="text" name="kab_jabatan_4" value="{{ $kab4_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Jabatan Petugas 4">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="form-control-label text-xs">Petugas 4 - Nomor Telepon Seluler</label>
                                            <input type="text" name="kab_phone_4" value="{{ $kab4_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890">
                                        </div>
                                    </div>
                                    
                                    {{-- DPMPTSP --}}
                                    <div class="col-md-4">
                                        <h4 class="heading-small text-success mb-3"><i class="fas fa-file-signature mr-1"></i> DPMPTSP / PTSP (Max 4)</h4>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 1 - Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" name="ptsp_name_1" value="{{ $ptsp1_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 1" required>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 1 - Jabatan / Bidang <span class="text-danger">*</span></label>
                                            <input type="text" name="ptsp_jabatan_1" value="{{ $ptsp1_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Penata Perizinan Ahli Muda" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-control-label text-xs">Petugas 1 - Nomor Telepon Seluler <span class="text-danger">*</span></label>
                                            <input type="text" name="ptsp_phone_1" value="{{ $ptsp1_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890" required>
                                        </div>
                                        <hr class="my-2">
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 2 - Nama Lengkap</label>
                                            <input type="text" name="ptsp_name_2" value="{{ $ptsp2_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 2">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 2 - Jabatan / Bidang</label>
                                            <input type="text" name="ptsp_jabatan_2" value="{{ $ptsp2_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Staf Verifikasi">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 2 - Nomor Telepon Seluler</label>
                                            <input type="text" name="ptsp_phone_2" value="{{ $ptsp2_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890">
                                        </div>
                                        <hr class="my-2">
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 3 - Nama Lengkap</label>
                                            <input type="text" name="ptsp_name_3" value="{{ $ptsp3_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 3">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 3 - Jabatan / Bidang</label>
                                            <input type="text" name="ptsp_jabatan_3" value="{{ $ptsp3_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Jabatan Petugas 3">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 3 - Nomor Telepon Seluler</label>
                                            <input type="text" name="ptsp_phone_3" value="{{ $ptsp3_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890">
                                        </div>
                                        <hr class="my-2">
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 4 - Nama Lengkap</label>
                                            <input type="text" name="ptsp_name_4" value="{{ $ptsp4_name }}" class="form-control form-control-sm" placeholder="Nama Lengkap Petugas 4">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-control-label text-xs">Petugas 4 - Jabatan / Bidang</label>
                                            <input type="text" name="ptsp_jabatan_4" value="{{ $ptsp4_jabatan }}" class="form-control form-control-sm" placeholder="Contoh: Jabatan Petugas 4">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="form-control-label text-xs">Petugas 4 - Nomor Telepon Seluler</label>
                                            <input type="text" name="ptsp_phone_4" value="{{ $ptsp4_phone }}" class="form-control form-control-sm" placeholder="Contoh: 081234567890">
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right mt-4">
                                    <button type="button" class="btn btn-sm btn-link text-muted" data-toggle="collapse" data-target="#collapseAssessors">Batal</button>
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save mr-1"></i> Simpan Tim Penilai</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card shadow border-0">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">Daftar Instrumen Validasi Lapangan</h3>
                            <span class="badge badge-primary">Dinas Kesehatan Provinsi</span>
                        </div>
                        <p class="text-sm text-muted mt-1 mb-0">Tinjau hasil self assessment puskesmas dan lakukan validasi berdasarkan kondisi di lapangan.</p>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>Instrumen Penilaian</th>
                                    <th class="text-center">Skor Puskesmas</th>
                                    <th class="text-center">Skor Validasi Provinsi</th>
                                    <th class="text-center">Status Validasi</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $valItems = [
                                        ['no' => 1, 'name' => 'Instrumen 1 - Identitas Pengisi dan Puskesmas'],
                                        ['no' => 2, 'name' => 'Instrumen 2 - Data Umum dan Lokasi'],
                                        ['no' => 3, 'name' => 'Instrumen 3 - Bangunan Puskesmas'],
                                        ['no' => 4, 'name' => 'Instrumen 4 - Prasarana Puskesmas'],
                                        ['no' => 5, 'name' => 'Instrumen 5 - Peralatan Puskesmas'],
                                        ['no' => 6, 'name' => 'Instrumen 6 - Obat Puskesmas'],
                                        ['no' => 7, 'name' => 'Instrumen 7 - Sumber Daya Manusia'],
                                    ];
                                @endphp
                                @foreach($valItems as $item)
                                    @php
                                        $instrumenNo = $item['no'];
                                        $valRecord = $identity->provValidations->where('instrumen_no', $instrumenNo)->first();
                                        $provScore = $valRecord ? [
                                            'percentage' => $valRecord->percentage,
                                            'total_ya' => $valRecord->total_ya,
                                            'total_terisi' => $valRecord->total_terisi,
                                        ] : null;
                                        
                                        $puskesmasScore = null;
                                        $isAdmin = in_array($instrumenNo, [1, 2]);
                                        $isReviewOnly = ($instrumenNo === 7); // SDM: review only, score follows Puskesmas
                                        
                                        if($instrumenNo === 3) $puskesmasScore = optional(\App\Dinkes\PerizinanInstrument2::where('identity_id', $identity->id)->first())->bangunan_persentase;
                                        elseif($instrumenNo === 4) $puskesmasScore = optional(\App\Dinkes\PerizinanInstrument3::where('identity_id', $identity->id)->first())->prasarana_persentase;
                                        elseif($instrumenNo === 5) $puskesmasScore = optional(\App\Dinkes\PerizinanInstrument4::where('identity_id', $identity->id)->first())->peralatan_persentase;
                                        elseif($instrumenNo === 6) {
                                            $instr5 = \App\Dinkes\PerizinanInstrument5::where('identity_id', $identity->id)->first();
                                            $puskesmasScore = $instr5 ? (((float) ($instr5->obat_skor ?? 0)) / 10.0) * 100.0 : null;
                                        }
                                        elseif($instrumenNo === 7) $puskesmasScore = optional(\App\Dinkes\PerizinanInstrument6::where('identity_id', $identity->id)->first())->sdm_persentase;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold text-dark">{{ $item['name'] }}</div>
                                        </td>
                                        <td class="text-center font-weight-bold">
                                            @if($isAdmin)
                                                <span class="text-muted small">Tinjauan</span>
                                            @elseif($puskesmasScore !== null)
                                                {{ number_format($puskesmasScore, 2) }}%
                                            @else
                                                <span class="text-muted small">N/A</span>
                                            @endif
                                        </td>
                                        <td class="text-center font-weight-bold text-primary">
                                            @if($isAdmin)
                                                <span class="text-muted small">Tinjauan</span>
                                            @elseif($isReviewOnly)
                                                @if($puskesmasScore !== null)
                                                    {{ number_format($puskesmasScore, 2) }}%
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            @elseif($provScore !== null)
                                                {{ number_format($provScore['percentage'], 2) }}%
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($isAdmin || $isReviewOnly)
                                                <span class="badge badge-info"><i class="fas fa-eye mr-1"></i> Tinjauan</span>
                                            @elseif($provScore)
                                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Teruji Lapangan</span>
                                            @else
                                                <span class="badge badge-secondary">Belum divalidasi</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($isAdmin || $isReviewOnly)
                                                <a href="{{ route('admin.main.perizinan.prov.validate.view', [$identity->id, $instrumenNo]) }}" 
                                                   class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-eye mr-1"></i> Tinjau Data
                                                </a>
                                            @else
                                                <a href="{{ route('admin.main.perizinan.prov.validate.view', [$identity->id, $instrumenNo]) }}" 
                                                   class="btn btn-sm {{ $provScore ? 'btn-outline-primary' : 'btn-primary' }}">
                                                    <i class="fas fa-pen mr-1"></i> {{ $provScore ? 'Re-validasi' : 'Mulai Validasi' }}
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
