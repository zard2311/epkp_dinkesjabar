@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@push('css')
<style>
    .navbar-top {
        z-index: 1050 !important;
    }
</style>
@endpush
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-8 col-12">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">Perizinan Puskesmas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Identitas Penandatangan BA</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-xl-12">
                <div class="card shadow border-0">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-0 text-primary"><i class="fas fa-users mr-2"></i> Identitas Tim Penilai & Peninjauan Lapangan</h3>
                                <p class="text-sm text-muted mt-1 mb-0">Lengkapi data nama, instansi, dan nomor telepon tim penilai sebelum men-generate Berita Acara.</p>
                            </div>
                        </div>
                    </div>
                    @php
                        $baData = $identity->prov_validation_data['ba_signatures'] ?? [];
                    @endphp
                    <form action="{{ route('admin.main.perizinan.prov.ba-identitas.store', $identity->id) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <!-- PROVINSI -->
                                <div class="col-md-4 mb-4">
                                    <div class="card bg-secondary border-0 shadow-none h-100">
                                        <div class="card-body">
                                            <h4 class="text-uppercase text-muted mb-4"><i class="fas fa-building mr-2"></i> Provinsi</h4>
                                            <div class="form-group">
                                                <label class="form-control-label">Nama Lengkap & Gelar</label>
                                                <input type="text" name="provinsi_name" class="form-control" placeholder="Contoh: Annisa Sani, S.KM" required value="{{ old('provinsi_name', $baData['provinsi']['name'] ?? '') }}">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Instansi / Jabatan</label>
                                                <input type="text" name="provinsi_instansi" class="form-control" placeholder="Contoh: Dinas Kesehatan Provinsi Jawa Barat" required value="{{ old('provinsi_instansi', $baData['provinsi']['instansi'] ?? 'Dinas Kesehatan Provinsi Jawa Barat') }}">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label class="form-control-label">Nomor Telepon Seluler</label>
                                                <input type="text" name="provinsi_phone" class="form-control" placeholder="Contoh: 08123456789" required value="{{ old('provinsi_phone', $baData['provinsi']['phone'] ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- PTSP -->
                                <div class="col-md-4 mb-4">
                                    <div class="card bg-secondary border-0 shadow-none h-100">
                                        <div class="card-body">
                                            <h4 class="text-uppercase text-muted mb-4"><i class="fas fa-handshake mr-2"></i> PTSP</h4>
                                            <div class="form-group">
                                                <label class="form-control-label">Nama Lengkap & Gelar</label>
                                                <input type="text" name="ptsp_name" class="form-control" placeholder="Contoh: Euis Teti Herawati, S.Kom., M.M" required value="{{ old('ptsp_name', $baData['ptsp']['name'] ?? '') }}">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Instansi / Jabatan</label>
                                                <input type="text" name="ptsp_instansi" class="form-control" placeholder="Contoh: DPMPTSP Kabupaten Sumedang" required value="{{ old('ptsp_instansi', $baData['ptsp']['instansi'] ?? '') }}">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label class="form-control-label">Nomor Telepon Seluler</label>
                                                <input type="text" name="ptsp_phone" class="form-control" placeholder="Contoh: 08123456789" required value="{{ old('ptsp_phone', $baData['ptsp']['phone'] ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- KABUPATEN/KOTA -->
                                <div class="col-md-4 mb-4">
                                    <div class="card bg-secondary border-0 shadow-none h-100">
                                        <div class="card-body">
                                            <h4 class="text-uppercase text-muted mb-4"><i class="fas fa-map-marker-alt mr-2"></i> Kabupaten / Kota</h4>
                                            <div class="form-group">
                                                <label class="form-control-label">Nama Lengkap & Gelar</label>
                                                <input type="text" name="kabkota_name" class="form-control" placeholder="Contoh: Tatang Cuyaman, S.Kep., Ners" required value="{{ old('kabkota_name', $baData['kabkota']['name'] ?? '') }}">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Instansi / Jabatan</label>
                                                <input type="text" name="kabkota_instansi" class="form-control" placeholder="Contoh: Dinas Kesehatan Kabupaten Sumedang" required value="{{ old('kabkota_instansi', $baData['kabkota']['instansi'] ?? '') }}">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label class="form-control-label">Nomor Telepon Seluler</label>
                                                <input type="text" name="kabkota_phone" class="form-control" placeholder="Contoh: 08123456789" required value="{{ old('kabkota_phone', $baData['kabkota']['phone'] ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 text-right">
                            <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary shadow-sm">
                                <i class="fas fa-save mr-1"></i> Simpan & Lanjutkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
