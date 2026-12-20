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
                        <li class="breadcrumb-item active" aria-current="page">Detail Progres RTL</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-xl-12">
                <!-- Puskesmas Information Card -->
                <div class="card shadow border-0 mb-4">
                    <div class="card-body py-3">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-auto">
                                <h4 class="mb-0 text-dark font-weight-bold"><i class="fas fa-hospital mr-2"></i> {{ $identity->nama_puskesmas }}</h4>
                                <small class="text-muted">{{ optional(optional($identity->admin)->region)->name ?? ($identity->kabupaten_kota ?? '—') }} — Tahun {{ $identity->year }}</small>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-neutral btn-sm shadow-none">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- RTL Items and Uploads -->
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
                        
                        <div class="card shadow border-0 mb-4">
                            <div class="card-header bg-white py-3 border-bottom">
                                <div class="row align-items-center justify-content-between">
                                    <div class="col">
                                        <h5 class="mb-0 text-dark font-weight-bold" style="font-size: 15px;">
                                            <span class="badge badge-primary px-3 py-2 mr-2">RTL {{ $idx + 1 }}</span>
                                            Rencana Tindak Lanjut Perbaikan {{ $idx + 1 }}
                                        </h5>
                                    </div>
                                    <div class="col-auto text-right">
                                        <small class="d-block text-muted">Batas Waktu:</small>
                                        <span class="badge {{ $isLate ? 'badge-danger' : 'badge-info' }} font-weight-bold">
                                            <i class="far fa-calendar-alt mr-1"></i> {{ $deadlineFormatted }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body bg-white py-3">
                                <div class="mb-3 p-3 bg-light rounded text-dark text-wrap" style="line-height: 1.6; border-left: 4px solid #5e72e4;">
                                    <h6 class="text-uppercase text-muted ls-1 mb-1" style="font-size: 11px;">Tindakan Perbaikan yang Harus Dilakukan:</h6>
                                    <p class="mb-0 font-weight-bold text-sm" style="white-space: normal;">
                                        {{ $rtl['action'] }}
                                    </p>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <h6 class="heading-small text-muted mb-3">Berkas Bukti Perbaikan Terunggah (Maksimal 5 Berkas)</h6>
                                        @include('admin.dinkes.main.perizinan.partials.rtl-file-list', ['files' => $rtlUploads, 'idx' => $idx, 'deadline' => $deadline, 'showStatus' => true])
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
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
