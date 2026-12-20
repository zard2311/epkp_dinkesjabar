@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@push('css')
<style>
    .prov-surat-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }
    .prov-surat-actions .btn,
    .prov-surat-actions form {
        margin: 0;
    }
    .prov-surat-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 2.125rem;
        padding: 0.375rem 0.85rem;
        line-height: 1.25;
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
                        <li class="breadcrumb-item active" aria-current="page">Tinjauan Dokumen</li>
                    </ol>
                </nav>
                <h3 class="text-white mb-0">Tinjauan Dokumen — {{ $identity->nama_puskesmas }}</h3>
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
                            <div class="mt-2">
                                @if($suratProvStatus === 'disetujui')
                                    <span class="badge badge-success">Surat disetujui Dinas Provinsi</span>
                                @else
                                    <span class="badge badge-warning text-dark">Menunggu persetujuan Dinas Provinsi</span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-sm btn-outline-secondary mt-2 mt-md-0">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                    <div class="card-body">
                        <p class="text-sm text-muted mb-3">
                            Diunggah Kab/Kota: {{ optional($identity->kabkota_surat_permohonan_at)->format('d-m-Y H:i') ?? '—' }}
                            @if($suratProvStatus === 'disetujui' && $identity->kabkota_surat_prov_reviewed_at)
                                <span class="d-block mt-1">
                                    Disetujui: {{ $identity->kabkota_surat_prov_reviewed_at->format('d-m-Y H:i') }}
                                </span>
                            @endif
                        </p>

                        <div class="prov-surat-actions mb-3">
                            <a class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener"
                               href="{{ route('admin.main.perizinan.kab.surat.inline', $identity->id) }}">
                                <i class="fas fa-eye mr-1"></i> Lihat surat
                            </a>
                            <a class="btn btn-sm btn-outline-primary"
                               href="{{ route('admin.main.perizinan.kab.surat.download', $identity->id) }}">
                                <i class="fas fa-download mr-1"></i> Unduh surat
                            </a>
                            @if($suratProvStatus !== 'disetujui')
                                <form method="post" action="{{ route('admin.main.perizinan.prov.surat.approve', $identity->id) }}" id="form-approve-surat">
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-success" onclick="confirmApprove()">
                                        <i class="fas fa-check mr-1"></i> Setujui surat permohonan
                                    </button>
                                </form>
                            @endif
                        </div>

                        @if($suratProvStatus === 'disetujui')
                            <p class="text-success mb-0"><i class="fas fa-check-circle mr-1"></i> Surat ini sudah disetujui. Kab/Kota telah diberi notifikasi.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection


@push('js')
<script>
function confirmApprove() {
    if (typeof swal !== 'function') {
        if(confirm('Setujui surat permohonan tertulis dari Kab/Kota untuk puskesmas ini? Kab/Kota akan mendapat notifikasi.')) {
            document.getElementById('form-approve-surat').submit();
        }
        return;
    }
    
    swal({
        title: 'Setujui Surat Permohonan?',
        text: 'Setujui surat permohonan tertulis dari Kab/Kota untuk puskesmas ini? Kab/Kota akan mendapat notifikasi.',
        icon: 'warning',
        buttons: ['Batal', 'Ya, Setujui'],
        dangerMode: false,
    }).then(function (confirmed) {
        if (confirmed) {
            document.getElementById('form-approve-surat').submit();
        }
    });
}
</script>
@endpush
