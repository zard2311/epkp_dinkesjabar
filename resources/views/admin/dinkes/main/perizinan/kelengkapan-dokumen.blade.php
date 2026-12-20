@extends('admin.layouts.app')
@section('title')
    {{ $title }}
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
        .alert-perizinan-saved .fa-check-circle,
        .alert-perizinan-saved .fa-info-circle { color: #fff !important; }
        .kelengkapan-intro {
            background: #f2f8ff;
            border: 1px solid #cfe7ff;
            color: #2d4f6c;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            line-height: 1.5;
        }
        #form-kelengkapan .btn-instrumen3-foot {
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
        #form-kelengkapan .btn-instrumen3-foot:hover,
        #form-kelengkapan .btn-instrumen3-foot:focus {
            background-color: #24a06d;
            color: #fff !important;
            box-shadow: 0 6px 16px rgba(45, 206, 137, 0.45);
        }
        /* Tombol Browse (Bootstrap 4 custom-file ::after) — sama tema hijau dengan Simpan */
        #form-kelengkapan .custom-file-label {
            border-color: #c5ebd9;
        }
        #form-kelengkapan .custom-file-label::after {
            background-color: #2dce89 !important;
            color: #fff !important;
            font-weight: 600;
            border-left: 1px solid #24a06d;
        }
        #form-kelengkapan .custom-file:hover .custom-file-label::after {
            background-color: #24a06d !important;
        }
        #form-kelengkapan .custom-file-input:focus ~ .custom-file-label {
            border-color: #2dce89;
            box-shadow: 0 0 0 0.2rem rgba(45, 206, 137, 0.2);
        }
        #form-kelengkapan .custom-file-input:focus ~ .custom-file-label::after {
            background-color: #24a06d !important;
        }
        .kel-doc-ulang-wajib {
            border: 2px solid #f5365c;
            border-radius: 0.5rem;
            padding: 1rem 1rem 0.75rem;
            margin-bottom: 1rem !important;
            background: linear-gradient(180deg, #fff5f7 0%, #fff0f2 100%);
            box-shadow: 0 0.125rem 0.5rem rgba(245, 54, 92, 0.12);
        }
        .kel-doc-ulang-wajib .kel-doc-ulang-badge {
            font-size: 0.7rem;
            vertical-align: middle;
        }
        .kel-doc-ulang-wajib .custom-file-label {
            border-color: #f5b0bc;
        }
    </style>
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">Perizinan Puskesmas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Dokumen</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <h3 class="mb-0">Dokumen Kelengkapan Perizinan</h3>
                                <small class="mb-0 d-block text-muted">
                                    Puskesmas: {{ $identity->nama_puskesmas }} (Tahun {{ (int) ($identity->year ?? date('Y')) }})
                                </small>
                                <small class="d-block text-muted mt-1">
                                    @if($isPerpanjangan)
                                        Kategori permohonan: <strong>Perpanjangan izin</strong>.
                                    @else
                                        Kategori permohonan: <strong>Puskesmas baru / relokasi / perubahan kategori</strong>.
                                    @endif
                                </small>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-sm btn-outline-secondary shadow-sm mr-2">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke daftar
                                </a>
                                <a href="{{ route('admin.main.perizinan.self-assessment.instrumen6.view', $identity->id) }}" class="btn btn-sm btn-outline-secondary shadow-sm">
                                    <i class="fas fa-clipboard-list mr-1"></i> Instrumen SDM
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($identity->suratProvStatusEffective() === 'disetujui')
                            <div class="alert alert-info mb-3 py-2 px-3 shadow-sm d-flex align-items-start small">
                                <i class="fas fa-info-circle mr-2 mt-1"></i>
                                <span class="mb-0">
                                    <strong>Info:</strong> Pengajuan perizinan Anda telah disetujui oleh Dinas Kesehatan Provinsi dan sedang dalam tahap validasi lapangan. Pembaruan dokumen di sini tetap tersimpan tanpa mengunci proses validasi Provinsi.
                                </span>
                            </div>
                        @endif
                        @if($kelengkapanComplete)
                            <div class="alert alert-perizinan-saved mb-3 py-2 px-3 shadow-sm d-flex align-items-start small">
                                <i class="fas fa-check-circle mr-2 mt-1"></i>
                                <span class="mb-0">
                                    Semua dokumen wajib untuk kategori Anda sudah terunggah. Unggah ulang berkas jika perlu mengganti dokumen.
                                </span>
                            </div>
                        @endif

                        <div class="kelengkapan-intro py-3 px-3 mb-4">
                            <div class="font-weight-bold mb-1"><i class="fas fa-info-circle mr-1"></i> Ketentuan unggah</div>
                            <p class="mb-0">
                                Format berkas: PDF, JPG, JPEG, atau PNG (maks. 15 MB per berkas).
                            </p>
                        </div>

                        <form id="form-kelengkapan" method="POST" action="{{ route('admin.main.perizinan.kelengkapan.store', $identity->id) }}" enctype="multipart/form-data">
                            @csrf

                            @php
                                $perluUlangSet = array_fill_keys($kembalikanDocNums ?? [], true);
                                $highlightAllKembalikan = !empty($kabKembalikanCatatan) && empty($kembalikanDocNums);
                            @endphp
                            @foreach($docSlots as $i => $slot)
                                @php
                                    $n = (int) $slot['num'];
                                    $displayNo = $i + 1;
                                    $field = 'doc_'.$n;
                                    $perluUlang = !empty($perluUlangSet[$n]) || $highlightAllKembalikan;
                                @endphp
                                <div class="form-group pb-3 mb-3 {{ $perluUlang ? 'kel-doc-ulang-wajib' : 'border-bottom' }}">
                                    <label class="form-control-label font-weight-bold d-block" for="{{ $field }}">
                                        {{ $displayNo }}. {{ $slot['label'] }}
                                        <span class="text-danger">*</span>
                                        @if($perluUlang)
                                            <span class="badge badge-danger kel-doc-ulang-badge ml-1">Wajib unggah ulang</span>
                                        @endif
                                    </label>

                                    @if(!empty($slot['path']))
                                        <div class="mb-2 d-flex flex-wrap align-items-center">
                                            <span class="text-muted small mr-2">Berkas saat ini:</span>
                                            <a href="{{ route('admin.main.perizinan.kelengkapan.inline', [$identity->id, $n]) }}?v={{ optional($record->updated_at)->timestamp ?? time() }}"
                                               target="_blank" rel="noopener"
                                               class="btn btn-sm btn-outline-success mr-2 mb-1">
                                                <i class="fas fa-eye mr-1"></i>Lihat
                                            </a>
                                            <a href="{{ route('admin.main.perizinan.kelengkapan.download', [$identity->id, $n]) }}?v={{ optional($record->updated_at)->timestamp ?? time() }}"
                                               class="btn btn-sm btn-outline-secondary mb-1">
                                                <i class="fas fa-download mr-1"></i>Unduh
                                            </a>
                                            <span class="small text-truncate ml-md-2 mb-1" style="max-width: 16rem;" title="{{ $slot['original'] ?: basename($slot['path']) }}">
                                                {{ $slot['original'] ?: basename($slot['path']) }}
                                            </span>
                                        </div>
                                    @endif

                                    <div class="custom-file" style="max-width: 28rem;">
                                        <input type="file"
                                               class="custom-file-input @error($field) is-invalid @enderror"
                                               id="{{ $field }}"
                                               name="{{ $field }}"
                                               accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png">
                                        <label class="custom-file-label" for="{{ $field }}">Pilih berkas…</label>
                                    </div>
                                    @error($field)
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="d-flex justify-content-end flex-wrap instrumen3-form-actions mt-4">
                                <button type="submit" class="btn btn-instrumen3-foot">Simpan</button>
                            </div>
                        </form>

                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                document.querySelectorAll('#form-kelengkapan .custom-file-input').forEach(function (inp) {
                                    inp.addEventListener('change', function () {
                                        var name = '';
                                        if (this.files && this.files.length) {
                                            name = this.files[0].name;
                                        }
                                        var lbl = this.nextElementSibling;
                                        if (lbl && lbl.classList.contains('custom-file-label')) {
                                            lbl.textContent = name || 'Pilih berkas…';
                                        }
                                    });
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>

@if(!empty($kabKembalikanCatatan))
@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof swal !== 'function') {
            return;
        }
        var prefix = @json($kabKembalikanCatatanPrefix ?? '');
        var pesan = @json($kabKembalikanCatatanPesan ?? '');
        var text = '';
        if (prefix) {
            text += prefix;
        }
        if (pesan) {
            if (text) {
                text += '\n\n';
            }
            text += 'Catatan dari Kab/Kota:\n"' + pesan + '"';
        }
        if (!text) {
            text = @json($kabKembalikanCatatan);
        }
        text += '\n\n' + 'Kab/Kota meminta perbaikan berkas. Unggah ulang dokumen yang ditandai di bawah (bertanda merah), lalu klik Simpan.';
        swal({
            title: 'Dokumen dikembalikan — segera unggah ulang',
            text: text,
            icon: 'warning',
            dangerMode: true,
            button: 'Mengerti, lanjut perbaiki dokumen',
            className: 'swal-kel-kembali-pkm',
        });
    });
</script>
@endpush
@endif
@endsection
