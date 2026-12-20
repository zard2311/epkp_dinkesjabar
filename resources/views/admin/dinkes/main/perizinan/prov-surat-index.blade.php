@extends('admin.layouts.app')
@section('title')
    Perizinan Puskesmas
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-8 col-12">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">Perizinan Puskesmas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Penilaian Self Assesment</li>
                    </ol>
                </nav>
                <h3 class="text-white mb-0">Perizinan Puskesmas — Penilaian Self Assesment</h3>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-xl-12">
                @if(Auth::user()->hasRole('SuperAdmin'))
                    @if($menungguCount > 0)
                        <div class="alert alert-warning shadow-sm mb-4" role="alert">
                            <span class="alert-icon"><i class="fas fa-bell mr-1"></i></span>
                            <span class="alert-text"><strong>{{ $menungguCount }}</strong> pengajuan menunggu persetujuan Dinas Kesehatan Provinsi.</span>
                        </div>
                    @endif

                    @if(isset($pendingMySignCount) && $pendingMySignCount > 0)
                        <div class="alert alert-info shadow-sm mb-4 d-flex align-items-center justify-content-between flex-wrap" role="alert"
                             style="background: linear-gradient(180deg, #f4f9ff 0%, #e8f3ff 100%); border-left: 4px solid #007bff; color: #004085; border-top: 1px solid #b8daff; border-right: 1px solid #b8daff; border-bottom: 1px solid #b8daff; border-radius: 8px;">
                            <div class="d-flex align-items-center pr-3 py-1">
                                <i class="fas fa-bell mr-3 text-primary" style="font-size: 20px;"></i>
                                <div>
                                    <strong style="font-size: 15px;"><i class="fas fa-file-signature mr-1"></i> Tanda Tangan Berita Acara Siap Di-proses</strong>
                                    <div class="text-sm mt-1">Ada <strong>{{ $pendingMySignCount }}</strong> Berita Acara Puskesmas yang telah disetujui oleh DPMPTSP dan Kab/Kota, dan siap Anda tandatangani selaku penanggung jawab akhir.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center flex-wrap my-1">
                                @if(!empty($firstPendingMySignId))
                                    <a href="{{ route('admin.main.perizinan.prov.ba-preview.view', $firstPendingMySignId) }}" class="btn btn-sm btn-primary my-1 font-weight-bold shadow-sm" style="border-radius: 20px; padding: 6px 16px;">
                                        <i class="fas fa-file-signature mr-1"></i> Tinjau & Tanda Tangani
                                    </a>
                                @endif
                                <a href="#pengesahan-ba-digital-section" class="btn btn-sm {{ !empty($firstPendingMySignId) ? 'btn-outline-primary ml-2' : 'btn-primary' }} my-1 font-weight-bold shadow-none btn-scroll-ba" onclick="scrollToBaSection('pengesahan-ba-digital-section'); return false;" data-target="pengesahan-ba-digital-section" style="border-radius: 20px; padding: 5px 15px;">
                                    Lihat di Tabel <i class="fas fa-arrow-down ml-1"></i>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if(isset($pendingOthersSignCount) && $pendingOthersSignCount > 0)
                        <div class="alert alert-warning shadow-sm mb-4 d-flex align-items-center justify-content-between flex-wrap" role="alert"
                             style="background: #ffffff; border-left: 4px solid #ffc107; color: #856404; border-top: 1px solid #ffeeba; border-right: 1px solid #ffeeba; border-bottom: 1px solid #ffeeba; border-radius: 8px;">
                            <div class="d-flex align-items-center pr-3 py-1">
                                <i class="fas fa-clock mr-3 text-warning" style="font-size: 20px;"></i>
                                <div>
                                    <strong style="font-size: 15px;"><i class="fas fa-hourglass-half mr-1"></i> Menunggu Tanda Tangan Pihak Lain</strong>
                                    <div class="text-sm mt-1">Ada <strong>{{ $pendingOthersSignCount }}</strong> Berita Acara Puskesmas yang sedang menunggu persetujuan dan tanda tangan dari pihak DPMPTSP dan/atau Dinas Kesehatan Kabupaten/Kota.</div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif

                @if(Auth::user()->hasRole('PTSP') && isset($pendingPtspSignCount) && $pendingPtspSignCount > 0)
                    <div class="alert alert-info shadow-sm mb-4 d-flex align-items-center justify-content-between flex-wrap" role="alert"
                         style="background: linear-gradient(180deg, #f4f9ff 0%, #e8f3ff 100%); border-left: 4px solid #007bff; color: #004085; border-top: 1px solid #b8daff; border-right: 1px solid #b8daff; border-bottom: 1px solid #b8daff; border-radius: 8px;">
                        <div class="d-flex align-items-center pr-3 py-1">
                            <i class="fas fa-bell mr-3 text-primary" style="font-size: 20px;"></i>
                            <div>
                                <strong style="font-size: 15px;"><i class="fas fa-file-signature mr-1"></i> Persetujuan Berita Acara Menunggu Tindakan Anda</strong>
                                <div class="text-sm mt-1">Ada <strong>{{ $pendingPtspSignCount }}</strong> Berita Acara Puskesmas yang telah divalidasi lapangan dan siap Anda tanda tangani selaku perwakilan DPMPTSP.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center flex-wrap my-1">
                            @if(!empty($firstPendingPtspId))
                                <a href="{{ route('admin.main.perizinan.prov.ba-preview.view', $firstPendingPtspId) }}" class="btn btn-sm btn-primary my-1 font-weight-bold shadow-sm mr-2" style="border-radius: 20px; padding: 6px 16px;">
                                    <i class="fas fa-file-signature mr-1"></i> Tinjau & Tanda Tangani
                                </a>
                            @endif
                            <a href="#pengesahan-ba-digital-section" class="btn btn-sm {{ !empty($firstPendingPtspId) ? 'btn-outline-primary' : 'btn-primary' }} my-1 font-weight-bold shadow-none btn-scroll-ba" onclick="scrollToBaSection('pengesahan-ba-digital-section'); return false;" data-target="pengesahan-ba-digital-section" style="border-radius: 20px; padding: 5px 15px;">
                                Lihat di Tabel <i class="fas fa-arrow-down ml-1"></i>
                            </a>
                        </div>
                    </div>
                @endif

                @if(Auth::user()->hasRole('SuperAdmin'))
                <div class="card shadow card-paginated-container">
                    <div class="card-header border-0 d-flex flex-wrap align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-0 text-primary"><i class="fas fa-file-alt mr-2"></i> Daftar Pengajuan Dokumen</h3>
                            <small class="text-muted">Kab/Kota mengunggah setelah validasi kelengkapan dokumen puskesmas</small>
                        </div>
                        <div class="d-flex flex-wrap align-items-center mt-2 mt-md-0">
                            <form method="get" action="{{ route('admin.main.perizinan.index') }}" class="d-flex flex-wrap align-items-center mr-2">
                                <div class="d-flex align-items-center mb-2 mb-sm-0">
                                    <label class="mb-0 mr-2 text-sm text-muted" for="filter-status">Status</label>
                                    <select name="status" id="filter-status" class="form-control form-control-sm w-auto" style="min-width: 8rem;" onchange="this.form.submit()">
                                        <option value="semua" @if($statusFilter === 'semua') selected @endif>Semua</option>
                                        <option value="menunggu" @if($statusFilter === 'menunggu') selected @endif>Menunggu</option>
                                        <option value="disetujui" @if($statusFilter === 'disetujui') selected @endif>Disetujui</option>
                                    </select>
                                </div>
                            </form>
                            @include('admin.dinkes.main.perizinan.partials._card_table_toolbar')
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush card-paginated-table">
                            <thead class="thead-light">
                            <tr>
                                <th>Kab/Kota</th>
                                <th>Puskesmas</th>
                                <th class="text-center">Tahun</th>
                                <th class="text-center">Diunggah</th>
                                <th class="text-center">Status Provinsi</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($rows as $row)
                                @php
                                    $provSt = $row->suratProvStatusEffective();
                                @endphp
                                <tr>
                                    <td>
                                        <div class="font-weight-bold">{{ optional(optional($row->admin)->region)->name ?? ($row->kabupaten_kota ?? '—') }}</div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $row->nama_puskesmas }}</div>
                                    </td>
                                    <td class="text-center">{{ $row->year }}</td>
                                    <td class="text-center text-sm">
                                        {{ optional($row->kabkota_surat_permohonan_at)->format('d-m-Y H:i') ?? '—' }}
                                    </td>
                                    <td class="text-center">
                                        @if($provSt === 'disetujui')
                                            <span class="badge badge-success">Disetujui</span>
                                        @else
                                            <span class="badge badge-warning text-dark">Menunggu persetujuan</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <a class="btn btn-sm btn-primary" href="{{ route('admin.main.perizinan.prov.surat.detail', $row->id) }}">
                                            <i class="fas fa-eye mr-1"></i> Tinjau
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-data-row">
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan untuk filter ini.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('admin.dinkes.main.perizinan.partials._card_table_footer')
                </div>

                <div class="card shadow card-paginated-container mt-5">
                    <div class="card-header border-0 bg-transparent">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h3 class="mb-0 text-primary"><i class="fas fa-tasks mr-2"></i> Daftar Penilaian Self Assesment Puskesmas</h3>
                                <small class="text-muted">Status validasi langsung oleh Dinas Kesehatan Provinsi, Dinas Kab Kota dan PTSP terhadap instrumen puskesmas</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center mt-3 mt-lg-0">
                                <form method="get" action="{{ route('admin.main.perizinan.index') }}" class="d-flex flex-wrap align-items-center mr-2">
                                    <div class="d-flex align-items-center">
                                        <label class="mb-0 mr-2 text-sm text-muted">Status</label>
                                        <select name="val_status" class="form-control form-control-sm w-auto" onchange="this.form.submit()">
                                            <option value="semua">Semua Status</option>
                                            <option value="belum" {{ request('val_status') == 'belum' ? 'selected' : '' }}>Belum Divalidasi</option>
                                            <option value="proses" {{ request('val_status') == 'proses' ? 'selected' : '' }}>Proses Validasi</option>
                                            <option value="selesai" {{ request('val_status') == 'selesai' ? 'selected' : '' }}>Sudah Divaliasi</option>
                                        </select>
                                    </div>
                                </form>
                                @include('admin.dinkes.main.perizinan.partials._card_table_toolbar')
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush card-paginated-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kab/Kota</th>
                                    <th>Puskesmas</th>
                                    <th class="text-center">Tahun</th>
                                    <th class="text-center">Status Validasi</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($validations as $v)
                                    @php
                                        // provValidations count only includes instrumen 3-6 (the ones with radio buttons)
                                        // Instrumen 1, 2 (Administratif) and 7 (SDM) are review-only = always considered done
                                        $vCount = $v->provValidations->count(); // instruments that have validation records (3-6)
                                        $autoComplete = 3; // Instrumen 1, 2, 7 are review-only
                                        $totalDone = $vCount + $autoComplete;
                                        $totalInstrumen = 7;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold">{{ optional(optional($v->admin)->region)->name ?? ($v->kabupaten_kota ?? '—') }}</div>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold">{{ $v->nama_puskesmas }}</div>
                                        </td>
                                        <td class="text-center">{{ $v->year }}</td>
                                        <td class="text-center">
                                            @if($vCount >= 4)
                                                <span class="badge badge-success">Selesai</span>
                                            @elseif($vCount > 0)
                                                <span class="badge badge-info text-dark">Proses ({{ $totalDone }}/{{ $totalInstrumen }})</span>
                                            @else
                                                <span class="badge badge-secondary">Belum Dimulai</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($v->suratProvStatusEffective() === 'disetujui')
                                                <a class="btn btn-sm btn-primary" href="{{ route('admin.main.perizinan.prov.validate.index', $v->id) }}">
                                                    <i class="fas fa-clipboard-check mr-1"></i> Validasi Lapangan
                                                </a>
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled title="Permohonan tertulis belum disetujui">
                                                    <i class="fas fa-lock mr-1"></i> Validasi Lapangan
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-data-row">
                                        <td colspan="5" class="text-center text-muted py-4">Tidak ada data puskesmas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('admin.dinkes.main.perizinan.partials._card_table_footer')
                </div>

                {{-- Section 3: Rencana Tindak Lanjut --}}
                <div class="card shadow card-paginated-container mt-5">
                    <div class="card-header border-0 bg-transparent">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h3 class="mb-0 text-primary"><i class="fas fa-clipboard-list mr-2"></i> Rencana Tindak Lanjut (RTL)</h3>
                                <small class="text-muted">Catatan rencana tindak lanjut perbaikan berdasarkan hasil validasi lapangan per puskesmas</small>
                            </div>
                            @include('admin.dinkes.main.perizinan.partials._card_table_toolbar')
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush card-paginated-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kab/Kota</th>
                                    <th>Puskesmas</th>
                                    <th class="text-center">Tahun</th>
                                    <th class="text-center">Jumlah RTL</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($validations as $v)
                                    @php
                                        $rtlList = $v->prov_validation_data['rtls'] ?? [];
                                        $rtlCount = count($rtlList);
                                        $vCountForRtl = $v->provValidations->count();
                                        $validasiSelesaiForRtl = $vCountForRtl >= 4;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold">{{ optional(optional($v->admin)->region)->name ?? ($v->kabupaten_kota ?? '—') }}</div>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold">{{ $v->nama_puskesmas }}</div>
                                        </td>
                                        <td class="text-center">{{ $v->year }}</td>
                                        <td class="text-center">
                                            @if($rtlCount > 0)
                                                <span class="badge badge-success">{{ $rtlCount }} Rencana</span>
                                            @else
                                                <span class="badge badge-secondary">Belum ada</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($v->suratProvStatusEffective() === 'disetujui' && $validasiSelesaiForRtl)
                                                <a class="btn btn-sm btn-primary" href="{{ route('admin.main.perizinan.prov.rtl.view', $v->id) }}">
                                                    <i class="fas fa-edit mr-1"></i> Isi RTL
                                                </a>
                                            @elseif($v->suratProvStatusEffective() !== 'disetujui')
                                                <button class="btn btn-sm btn-secondary" disabled title="Permohonan tertulis belum disetujui">
                                                    <i class="fas fa-lock mr-1"></i> Isi RTL
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled title="Validasi lapangan belum selesai ({{ $vCountForRtl }}/4 instrumen)">
                                                    <i class="fas fa-lock mr-1"></i> Isi RTL
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-data-row">
                                        <td colspan="5" class="text-center text-muted py-4">Tidak ada data puskesmas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('admin.dinkes.main.perizinan.partials._card_table_footer')
                </div>
            @endif

                {{-- Section 4: Berita Acara --}}
                @php
                    $baStatusFilter = request('ba_status', 'semua');
                    
                    $baValidations = $validations->map(function($v) {
                        $baSignatures = $v->prov_validation_data['ba_signatures'] ?? [];
                        $hasIdentitas = count($baSignatures) > 0;
                        
                        $approvedCount = 0;
                        if($hasIdentitas) {
                            if(!empty($baSignatures['provinsi']['approved_at'])) $approvedCount++;
                            if(!empty($baSignatures['ptsp']['approved_at'])) $approvedCount++;
                            if(!empty($baSignatures['kabkota']['approved_at'])) $approvedCount++;
                        }
                        $hasRtl = !empty($v->prov_validation_data['rtls']);
                        $vCountForBa = $v->provValidations->count();
                        $validasiSelesaiForBa = $vCountForBa >= 4;
                        $isReadyForBa = $v->suratProvStatusEffective() === 'disetujui' && $validasiSelesaiForBa && $hasRtl;

                        $needsAction = false;
                        $statusAndaText = '—';
                        $statusAndaClass = 'badge-secondary';
                        $statusAndaKey = 'belum_siap';
                        
                        if (Auth::user()->hasRole('SuperAdmin')) {
                            if (!$isReadyForBa) {
                                $statusAndaText = 'Belum Siap';
                                $statusAndaClass = 'badge-secondary';
                                $statusAndaKey = 'belum_siap';
                            } elseif (!empty($baSignatures['provinsi']['approved_at'])) {
                                $statusAndaText = 'Sudah Ditandatangani';
                                $statusAndaClass = 'badge-success';
                                $statusAndaKey = 'sudah_ditandatangani';
                            } else {
                                $ptspOk = !empty($baSignatures['ptsp']['approved_at']);
                                $kabkotaOk = !empty($baSignatures['kabkota']['approved_at']);
                                if ($ptspOk && $kabkotaOk) {
                                    $statusAndaText = 'Perlu Tanda Tangan Anda';
                                    $statusAndaClass = 'badge-warning';
                                    $needsAction = true;
                                    $statusAndaKey = 'perlu_tanda_tangan';
                                } else {
                                    $statusAndaText = 'Menunggu Pihak Lain';
                                    $statusAndaClass = 'badge-info';
                                    $statusAndaKey = 'menunggu_lain';
                                }
                            }
                        } elseif (Auth::user()->hasRole('PTSP')) {
                            if (!$isReadyForBa) {
                                $statusAndaText = 'Belum Siap';
                                $statusAndaClass = 'badge-secondary';
                                $statusAndaKey = 'belum_siap';
                            } elseif (!empty($baSignatures['ptsp']['approved_at'])) {
                                $statusAndaText = 'Sudah Ditandatangani';
                                $statusAndaClass = 'badge-success';
                                $statusAndaKey = 'sudah_ditandatangani';
                            } else {
                                $statusAndaText = 'Perlu Tanda Tangan Anda';
                                $statusAndaClass = 'badge-warning';
                                $needsAction = true;
                                $statusAndaKey = 'perlu_tanda_tangan';
                            }
                        }

                        $v->computedBaNeedsAction = $needsAction;
                        $v->computedBaStatusAndaText = $statusAndaText;
                        $v->computedBaStatusAndaClass = $statusAndaClass;
                        $v->computedBaStatusAndaKey = $statusAndaKey;
                        $v->computedBaApprovedCount = $approvedCount;
                        $v->computedBaHasIdentitas = $hasIdentitas;
                        $v->computedBaHasRtl = $hasRtl;
                        $v->computedBaValidasiSelesai = $validasiSelesaiForBa;
                        $v->computedBaVCount = $vCountForBa;
                        $v->computedBaIsReady = $isReadyForBa;

                        return $v;
                    });

                    if ($baStatusFilter !== 'semua') {
                        $baValidations = $baValidations->filter(function($v) use ($baStatusFilter) {
                            return $v->computedBaStatusAndaKey === $baStatusFilter;
                        });
                    }

                    // Semua puskesmas muncul di kedua tabel BA Manual dan BA Digital
                    $digitalBaValidations = $baValidations;
                    $manualBaValidations = $baValidations;
                @endphp

                <!-- Container Wrapper Pengesahan Berita Acara -->
                <div id="pengesahan-ba-section"></div>

                <!-- Section 4.1: Pengesahan Berita Acara (Tanda Tangan Offline) -->
                <div class="card shadow card-paginated-container mt-5" id="pengesahan-ba-manual-section">
                    <div class="card-header border-0 bg-transparent">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h3 class="mb-0 text-primary"><i class="fas fa-file-signature mr-2"></i> Pengesahan Berita Acara (Tanda Tangan Offline)</h3>
                                <small class="text-muted">Proses Berita Acara dengan tanda tangan basah offline dan unggah berkas fisik</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center mt-3 mt-lg-0">
                                <form method="get" action="{{ url()->current() }}" class="d-flex flex-wrap align-items-center mr-2">
                                    @foreach(request()->except(['year', 'ba_status']) as $key => $val)
                                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                    @endforeach
                                    <div class="d-flex align-items-center">
                                        <label class="mb-0 mr-2 text-sm text-muted">Status</label>
                                        <select name="ba_status" class="form-control form-control-sm w-auto" onchange="this.form.submit()">
                                            <option value="semua" @if($baStatusFilter === 'semua') selected @endif>Semua</option>
                                            <option value="belum_siap" @if($baStatusFilter === 'belum_siap') selected @endif>Belum Siap</option>
                                            <option value="perlu_tanda_tangan" @if($baStatusFilter === 'perlu_tanda_tangan') selected @endif>Perlu Tanda Tangan Anda</option>
                                            <option value="menunggu_lain" @if($baStatusFilter === 'menunggu_lain') selected @endif>Menunggu Pihak Lain</option>
                                            <option value="sudah_ditandatangani" @if($baStatusFilter === 'sudah_ditandatangani') selected @endif>Sudah Ditandatangani</option>
                                        </select>
                                    </div>
                                </form>
                                @include('admin.dinkes.main.perizinan.partials._card_table_toolbar')
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush card-paginated-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kab/Kota</th>
                                    <th>Puskesmas</th>
                                    <th class="text-center">Tahun</th>
                                    <th class="text-center">Unggahan Berkas</th>
                                    @if(Auth::user()->hasRole('SuperAdmin'))
                                        <th class="text-center">Status Final</th>
                                    @endif
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($manualBaValidations as $v)
                                    @php
                                        $method = $v->prov_validation_data['ba_method'] ?? null;
                                        $hasFile = !empty($v->prov_validation_data['ba_manual_file_path']);
                                        $isPublished = !empty($v->prov_validation_data['ba_published_at']);
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold">{{ optional(optional($v->admin)->region)->name ?? ($v->kabupaten_kota ?? '—') }}</div>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold">
                                                {{ $v->nama_puskesmas }}
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $v->year }}</td>
                                        <td class="text-center">
                                            @if($hasFile)
                                                <span class="badge badge-success"><i class="fas fa-file-pdf mr-1"></i> Berkas Sudah Diunggah</span>
                                            @else
                                                <span class="badge badge-danger"><i class="fas fa-exclamation-triangle mr-1"></i> Berkas Belum Ada</span>
                                            @endif
                                        </td>
                                        @if(Auth::user()->hasRole('SuperAdmin'))
                                            <td class="text-center">
                                                @if($isPublished)
                                                    <span class="badge badge-success"><i class="fas fa-check-double mr-1"></i> Sudah Dikirim ke PKM</span>
                                                @elseif($hasFile)
                                                    <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i> Siap Dikirim</span>
                                                @else
                                                    <span class="badge badge-secondary"><i class="fas fa-hourglass-start mr-1"></i> Belum Selesai</span>
                                                @endif
                                            </td>
                                        @endif
                                        <td class="text-right">
                                            @if($v->computedBaIsReady)
                                                @if(empty($method))
                                                    @if(Auth::user()->hasRole('SuperAdmin'))
                                                        <form action="{{ route('admin.main.perizinan.prov.ba-method.store', $v->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="ba_method" value="manual">
                                                            <button type="submit" class="btn btn-sm btn-success">
                                                                <i class="fas fa-file-signature mr-1"></i> Proses BA Manual
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button class="btn btn-sm btn-secondary" disabled title="Menunggu Dinas Kesehatan Provinsi menentukan metode BA">
                                                            <i class="fas fa-clock mr-1"></i> Proses BA Manual
                                                        </button>
                                                    @endif
                                                @else
                                                    <a class="btn btn-sm btn-success" href="{{ route('admin.main.perizinan.prov.ba-manual.view', $v->id) }}">
                                                        <i class="fas fa-eye mr-1"></i> Tinjau BA Manual
                                                    </a>
                                                @endif
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled title="Validasi lapangan belum selesai atau RTL belum diisi">
                                                    <i class="fas fa-lock mr-1"></i> Proses BA Manual
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-data-row">
                                        <td colspan="{{ Auth::user()->hasRole('SuperAdmin') ? 6 : 5 }}" class="text-center text-muted py-4">Tidak ada data berita acara manual.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('admin.dinkes.main.perizinan.partials._card_table_footer')
                </div>

                <!-- Section 4.2: Pengesahan Berita Acara Digital (Barcode) -->
                <div class="card shadow card-paginated-container mt-4" id="pengesahan-ba-digital-section">
                    <div class="card-header border-0 bg-transparent">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h3 class="mb-0 text-primary"><i class="fas fa-barcode mr-2"></i> Pengesahan Berita Acara Digital (Barcode)</h3>
                                <small class="text-muted">Tinjau dan setujui Berita Acara dengan tanda tangan digital (QR Code/Barcode)</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center mt-3 mt-lg-0">
                                <form method="get" action="{{ url()->current() }}" class="d-flex flex-wrap align-items-center mr-2">
                                    @foreach(request()->except(['year', 'ba_status']) as $key => $val)
                                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                    @endforeach
                                    <div class="d-flex align-items-center">
                                        <label class="mb-0 mr-2 text-sm text-muted">Status</label>
                                        <select name="ba_status" class="form-control form-control-sm w-auto" onchange="this.form.submit()">
                                            <option value="semua" @if($baStatusFilter === 'semua') selected @endif>Semua</option>
                                            <option value="belum_siap" @if($baStatusFilter === 'belum_siap') selected @endif>Belum Siap</option>
                                            <option value="perlu_tanda_tangan" @if($baStatusFilter === 'perlu_tanda_tangan') selected @endif>Perlu Tanda Tangan Anda</option>
                                            <option value="menunggu_lain" @if($baStatusFilter === 'menunggu_lain') selected @endif>Menunggu Pihak Lain</option>
                                            <option value="sudah_ditandatangani" @if($baStatusFilter === 'sudah_ditandatangani') selected @endif>Sudah Ditandatangani</option>
                                        </select>
                                    </div>
                                </form>
                                @include('admin.dinkes.main.perizinan.partials._card_table_toolbar')
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush card-paginated-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kab/Kota</th>
                                    <th>Puskesmas</th>
                                    <th class="text-center">Tahun</th>
                                    <th class="text-center">Persetujuan Anda</th>
                                    @if(Auth::user()->hasRole('SuperAdmin'))
                                        <th class="text-center">Status Approval</th>
                                    @endif
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($digitalBaValidations as $v)
                                    @php
                                        $method = $v->prov_validation_data['ba_method'] ?? null;
                                    @endphp
                                    <tr id="ba-digital-row-{{ $v->id }}" data-needs-action="{{ ($v->computedBaNeedsAction && $method === 'digital') ? 'true' : 'false' }}" @if($v->computedBaNeedsAction && $method === 'digital') style="background-color: #fffdf5; border-left: 3px solid #fb6340;" @endif>
                                        <td>
                                            <div class="font-weight-bold">{{ optional(optional($v->admin)->region)->name ?? ($v->kabupaten_kota ?? '—') }}</div>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold">
                                                @if($v->computedBaNeedsAction && $method === 'digital')
                                                    <i class="fas fa-pen-fancy text-warning mr-1" title="Perlu Tanda Tangan Anda"></i>
                                                @endif
                                                {{ $v->nama_puskesmas }}
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $v->year }}</td>
                                        <td class="text-center">
                                            @if(empty($method))
                                                <span class="badge badge-secondary">Menunggu Diproses</span>
                                            @else
                                                <span class="badge {{ $v->computedBaStatusAndaClass }}">
                                                    @if($v->computedBaNeedsAction)
                                                        <i class="fas fa-pen-fancy mr-1"></i>
                                                    @elseif($v->computedBaStatusAndaText === 'Sudah Ditandatangani')
                                                        <i class="fas fa-check-circle mr-1"></i>
                                                    @endif
                                                    {{ $v->computedBaStatusAndaText }}
                                                </span>
                                            @endif
                                        </td>
                                        @if(Auth::user()->hasRole('SuperAdmin'))
                                            <td class="text-center">
                                                @if(!$v->computedBaValidasiSelesai)
                                                    <span class="badge badge-secondary">Validasi Belum Selesai</span>
                                                @elseif(!$v->computedBaHasRtl)
                                                    <span class="badge badge-warning">Belum Isi RTL</span>
                                                @elseif(!$v->computedBaHasIdentitas)
                                                    <span class="badge badge-warning">Menunggu Input Identitas</span>
                                                @elseif($v->computedBaApprovedCount < 3)
                                                    <span class="badge badge-info">Proses Approval ({{ $v->computedBaApprovedCount }}/3)</span>
                                                @else
                                                    <span class="badge badge-success">Selesai (3/3)</span>
                                                @endif
                                            </td>
                                        @endif
                                        <td class="text-right">
                                            @if($v->computedBaIsReady)
                                                @if(empty($method))
                                                    @if(Auth::user()->hasRole('SuperAdmin'))
                                                        <form action="{{ route('admin.main.perizinan.prov.ba-method.store', $v->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="ba_method" value="digital">
                                                            <button type="submit" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-barcode mr-1"></i> Proses BA Digital
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button class="btn btn-sm btn-secondary" disabled title="Menunggu Dinas Kesehatan Provinsi menentukan metode BA">
                                                            <i class="fas fa-clock mr-1"></i> Proses BA Digital
                                                        </button>
                                                    @endif
                                                @else
                                                    @if($v->computedBaNeedsAction)
                                                        <a class="btn btn-sm btn-warning text-dark font-weight-bold shadow-sm" href="{{ route('admin.main.perizinan.prov.ba-preview.view', $v->id) }}">
                                                            <i class="fas fa-file-signature mr-1"></i> Tanda Tangani BA
                                                        </a>
                                                    @else
                                                        <a class="btn btn-sm btn-primary" href="{{ route('admin.main.perizinan.prov.ba-preview.view', $v->id) }}">
                                                            <i class="fas fa-eye mr-1"></i> Tinjau BA Digital
                                                        </a>
                                                    @endif
                                                @endif
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled title="Validasi lapangan belum selesai atau RTL belum diisi">
                                                    <i class="fas fa-lock mr-1"></i> Proses BA Digital
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-data-row">
                                        <td colspan="{{ Auth::user()->hasRole('SuperAdmin') ? 6 : 5 }}" class="text-center text-muted py-4">Tidak ada data berita acara digital.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('admin.dinkes.main.perizinan.partials._card_table_footer')
                </div>
                @if(Auth::user()->hasRole('SuperAdmin'))
                {{-- Section 5: Monitoring Perbaikan RTL --}}
                @php
                    $publishedValidations = $validations->filter(function($v) {
                        return !empty($v->prov_validation_data['ba_published_at']);
                    });

                    // Map validations to compute status first
                    $publishedValidations = $publishedValidations->map(function($v) {
                        $rtlList = $v->prov_validation_data['rtls'] ?? [];
                        $rtlCount = count($rtlList);
                        $uploads = \App\Dinkes\PerizinanRtlUpload::where('identity_id', $v->id)->get();
                        
                        $completedRtlsCount = 0;
                        $hasLateUpload = false;
                        
                        for ($i = 0; $i < $rtlCount; $i++) {
                            $rtl = $rtlList[$i];
                            $rtlUploads = $uploads->where('rtl_index', $i);
                            if ($rtlUploads->count() > 0) {
                                $completedRtlsCount++;
                                $deadline = $rtl['date'] ?? null;
                                if ($deadline && strtotime($deadline) !== false) {
                                    $deadlineTime = strtotime($deadline . ' 23:59:59');
                                    foreach ($rtlUploads as $up) {
                                        if ($up->created_at->timestamp > $deadlineTime) {
                                            $hasLateUpload = true;
                                        }
                                    }
                                }
                            }
                        }
                        
                        if ($rtlCount === 0) {
                            $statusLabel = 'Tidak Ada RTL';
                            $statusClass = 'badge-secondary';
                            $statusKey = 'tidak_ada';
                        } elseif ($completedRtlsCount === $rtlCount) {
                            $statusLabel = $hasLateUpload ? 'Lengkap (Terlambat)' : 'Lengkap (Tepat Waktu)';
                            $statusClass = $hasLateUpload ? 'badge-warning text-dark' : 'badge-success';
                            $statusKey = $hasLateUpload ? 'lengkap_lambat' : 'lengkap_tepat';
                        } elseif ($completedRtlsCount > 0) {
                            $statusLabel = 'Proses Perbaikan';
                            $statusClass = 'badge-info';
                            $statusKey = 'proses';
                        } else {
                            $statusLabel = 'Belum Upload';
                            $statusClass = 'badge-danger';
                            $statusKey = 'belum';
                        }

                        $v->computedRtlStatusLabel = $statusLabel;
                        $v->computedRtlStatusClass = $statusClass;
                        $v->computedRtlStatusKey = $statusKey;
                        
                        return $v;
                    });

                    // Apply filter by status
                    $rtlStatusFilter = request('rtl_status', 'semua');
                    if ($rtlStatusFilter !== 'semua') {
                        $publishedValidations = $publishedValidations->filter(function($v) use ($rtlStatusFilter) {
                            return $v->computedRtlStatusKey === $rtlStatusFilter;
                        });
                    }
                @endphp
                <div class="card shadow card-paginated-container mt-5" id="monitoring-rtl-section">
                    <div class="card-header border-0 bg-transparent">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h3 class="mb-0 text-primary"><i class="fas fa-tasks mr-2"></i> Monitoring Perbaikan RTL</h3>
                                <small class="text-muted">Pantau progres unggahan bukti perbaikan rencana tindak lanjut dari Puskesmas</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center mt-3 mt-lg-0">
                                <form method="get" action="{{ url()->current() }}" class="d-flex flex-wrap align-items-center mr-2">
                                    @foreach(request()->except(['year', 'rtl_status']) as $key => $val)
                                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                    @endforeach
                                    <div class="d-flex align-items-center">
                                        <label class="mb-0 mr-2 text-sm text-muted">Status RTL</label>
                                        <select name="rtl_status" class="form-control form-control-sm w-auto" onchange="this.form.submit()">
                                            <option value="semua" @if($rtlStatusFilter === 'semua') selected @endif>Semua</option>
                                            <option value="belum" @if($rtlStatusFilter === 'belum') selected @endif>Belum Upload</option>
                                            <option value="proses" @if($rtlStatusFilter === 'proses') selected @endif>Proses Perbaikan</option>
                                            <option value="lengkap_tepat" @if($rtlStatusFilter === 'lengkap_tepat') selected @endif>Lengkap (Tepat Waktu)</option>
                                            <option value="lengkap_lambat" @if($rtlStatusFilter === 'lengkap_lambat') selected @endif>Lengkap (Terlambat)</option>
                                        </select>
                                    </div>
                                </form>
                                @include('admin.dinkes.main.perizinan.partials._card_table_toolbar')
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush card-paginated-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kab/Kota</th>
                                    <th>Puskesmas</th>
                                    <th class="text-center">Tahun</th>
                                    <th class="text-center">Status RTL</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($publishedValidations as $v)
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold">{{ optional(optional($v->admin)->region)->name ?? ($v->kabupaten_kota ?? '—') }}</div>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold">{{ $v->nama_puskesmas }}</div>
                                        </td>
                                        <td class="text-center">{{ $v->year }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $v->computedRtlStatusClass }}">
                                                {{ $v->computedRtlStatusLabel }}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <a class="btn btn-sm btn-warning text-dark font-weight-bold" href="{{ route('admin.main.perizinan.prov.monitoring-rtl.detail', $v->id) }}">
                                                <i class="fas fa-tasks mr-1"></i> Monitor Progres
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-data-row">
                                        <td colspan="5" class="text-center text-muted py-4">Tidak ada data puskesmas dengan status ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('admin.dinkes.main.perizinan.partials._card_table_footer')
                </div>
                @endif

            </div>
        </div>
    </div>
    @include('admin.dinkes.main.perizinan.partials._card_table_pagination_script')
    <script>
        function scrollToBaSection(targetId) {
            var target = (targetId ? document.getElementById(targetId) : null) ||
                         document.getElementById('pengesahan-ba-digital-section') ||
                         document.getElementById('pengesahan-ba-manual-section') ||
                         document.getElementById('pengesahan-ba-section');
            if (target) {
                var navHeight = 90;
                var rect = target.getBoundingClientRect();
                var targetPosition = rect.top + window.pageYOffset - navHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });

                // Add an elegant highlight glow to the target section
                target.style.transition = 'box-shadow 0.4s ease, border-color 0.4s ease';
                target.style.boxShadow = '0 0 0 4px rgba(94, 114, 228, 0.4), 0 10px 25px rgba(0,0,0,0.1)';
                target.style.borderRadius = '10px';
                
                // Highlight action-needed row if present
                var neededRow = target.querySelector('tr[data-needs-action="true"]');
                if (neededRow) {
                    neededRow.style.transition = 'background-color 0.4s ease';
                    neededRow.style.backgroundColor = '#fff3cd';
                    setTimeout(function() {
                        neededRow.style.backgroundColor = '#fffdf5';
                    }, 3500);
                }

                setTimeout(function() {
                    target.style.boxShadow = '';
                }, 3500);
            }
        }

        function initBaScrollButtons() {
            document.querySelectorAll('.btn-scroll-ba').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    var targetId = btn.getAttribute('data-target') || 'pengesahan-ba-digital-section';
                    scrollToBaSection(targetId);
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initBaScrollButtons);
        } else {
            initBaScrollButtons();
        }
    </script>
@endsection
