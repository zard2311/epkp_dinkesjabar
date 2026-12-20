@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--7">
        <div class="row align-items-center">
            <div class="col-lg-8 col-12">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">Perizinan Puskesmas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Perbaikan RTL</li>
                    </ol>
                </nav>
            </div>
        </div>

        @if($reminder)
            <div class="row mt-3">
                <div class="col-12">
                    <div class="alert alert-warning shadow-sm border-0 d-flex align-items-center" role="alert" style="background: linear-gradient(135deg, #fff3cd 0%, #ffeeba 100%); color: #856404;">
                        <div class="alert-icon-container mr-3">
                            <i class="fas fa-bell fa-2x"></i>
                        </div>
                        <div>
                            <span class="alert-inner--text"><strong>Notifikasi ({{ \Carbon\Carbon::parse($reminder['sent_at'])->diffForHumans() }}):</strong></span>
                            <p class="mb-0 text-sm mt-1">{{ $reminder['message'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-xl-12">
                <div class="card shadow border-0 mb-4">
                    <div class="card-body py-3">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-auto">
                                <h4 class="mb-0 text-primary font-weight-bold"><i class="fas fa-tasks mr-2"></i> Perbaikan Rencana Tindak Lanjut (RTL)</h4>
                                <small class="text-muted">Daftar RTL dari Berita Acara yang harus dipenuhi oleh Puskesmas.</small>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-neutral btn-sm shadow-none">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                @if(count($rtls) > 0)
                    @foreach($rtls as $idx => $rtl)
                        @php
                            $rtlUploads = $uploads->get($idx) ?? collect();
                            $deadline = $rtl['date'] ?? null;
                            $isLate = false;
                            $deadlineFormatted = '—';
                            
                            if ($deadline && strtotime($deadline) !== false) {
                                $deadlineTime = strtotime($deadline . ' 23:59:59');
                                $deadlineFormatted = \Carbon\Carbon::parse($deadline)->translatedFormat('d F Y');
                                if (time() > $deadlineTime && $rtlUploads->count() === 0) {
                                    $isLate = true;
                                }
                            }
                            
                            $docs = $rtlUploads->where('type', 'dokumen');
                            $photos = $rtlUploads->where('type', 'foto');
                            $attachments = $rtlUploads->where('type', 'lampiran');
                        @endphp
                        
                        <div class="card shadow border-0 mb-4 card-rtl-item">
                            <div class="card-header bg-white py-3 border-bottom">
                                <div class="row align-items-center justify-content-between">
                                    <div class="col">
                                        <h5 class="mb-0 text-dark font-weight-bold" style="font-size: 15px;">
                                            <span class="badge badge-primary px-3 py-2 mr-2">RTL {{ $idx + 1 }}</span>
                                            Rencana Tindak Lanjut Perbaikan {{ $idx + 1 }}
                                        </h5>
                                    </div>
                                    <div class="col-auto text-right">
                                        <small class="d-block text-muted">Batas Waktu Pelaksanaan:</small>
                                        <span class="badge {{ $isLate ? 'badge-danger' : 'badge-info' }} font-weight-bold">
                                            <i class="far fa-calendar-alt mr-1"></i> {{ $deadlineFormatted }}
                                        </span>
                                        @if($isLate)
                                            <span class="badge badge-warning text-dark ml-1 font-weight-bold">
                                                <i class="fas fa-exclamation-triangle"></i> Terlambat Upload
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body bg-white">
                                <div class="mb-4 p-3 bg-light rounded text-dark text-wrap" style="line-height: 1.6; border-left: 4px solid #5e72e4;">
                                    <h6 class="text-uppercase text-muted ls-1 mb-1" style="font-size: 11px;">Tindakan Perbaikan yang Harus Dilakukan:</h6>
                                    <p class="mb-0 font-weight-bold text-sm" style="white-space: normal;">
                                        {{ $rtl['action'] }}
                                    </p>
                                </div>
                                <div class="row">
                                    <!-- Upload Tabs section -->
                                    <div class="col-lg-7 border-right">
                                        <h6 class="heading-small text-muted mb-3">Berkas Bukti Perbaikan Terunggah (Maksimal 5 Berkas)</h6>
                                        @include('admin.dinkes.main.perizinan.partials.rtl-file-list', ['files' => $rtlUploads, 'idx' => $idx, 'deadline' => $deadline, 'showStatus' => true])
                                    </div>
                                    
                                    <!-- Form Upload Section -->
                                    <div class="col-lg-5">
                                        <h6 class="heading-small text-muted mb-3">Unggah Bukti Baru</h6>
                                        <form action="{{ route('admin.main.perizinan.rtl-perbaikan.upload', $identity->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="rtl_index" value="{{ $idx }}">
                                            
                                            <div class="form-group mb-3">
                                                <label class="form-control-label">Pilih Berkas <span class="text-danger">*</span></label>
                                                <div class="custom-file">
                                                    <input type="file" name="file" class="custom-file-input" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.zip,.rar,.txt" required>
                                                    <label class="custom-file-label">Pilih file...</label>
                                                </div>
                                                <small class="text-muted mt-1 d-block" style="font-size: 11px;">
                                                    Maksimal ukuran file: 15 MB.<br>Format yang didukung: pdf, doc, docx, jpg, jpeg, png, xls, xlsx, csv, zip, rar, txt.
                                                </small>
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label class="form-control-label">Keterangan / Catatan Singkat <small class="text-muted">(Opsional)</small></label>
                                                <textarea name="description" class="form-control form-control-alternative" rows="2" placeholder="Tuliskan keterangan perbaikan..."></textarea>
                                            </div>
                                            
                                            <button type="submit" class="btn btn-primary btn-block shadow-none">
                                                <i class="fas fa-upload mr-1"></i> Unggah Bukti
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="card shadow border-0">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-clipboard-check fa-4x text-muted mb-3"></i>
                            <h3 class="text-muted">Tidak Ada Rencana Tindak Lanjut</h3>
                            <p class="text-sm mb-0">Selamat! Tidak ada rencana tindak lanjut yang diberikan Dinas Kesehatan Provinsi pada Berita Acara Anda.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('css')
<style>
    .custom-file-label::after {
        background-color: #5e72e4 !important;
        color: #fff !important;
        border-left: 1px solid #5e72e4 !important;
    }
</style>
@endpush

@push('js')
<script>
    $(document).ready(function() {
        // Handle input file label changes
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
    });
</script>
@endpush
