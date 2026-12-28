@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-8 col-12">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Perizinan — Kab/Kota</li>
                    </ol>
                </nav>
                <h3 class="text-white mb-0">Perizinan Puskesmas di wilayah Anda</h3>
            </div>
        </div>

        @if(isset($suratDisetujuiNotif) && $suratDisetujuiNotif->count() > 0)
            <div class="row mt-3">
                <div class="col-12">
                    <div class="alert alert-success shadow-sm mb-0" role="alert">
                        <div class="d-flex flex-wrap align-items-start justify-content-between">
                            <div class="pr-3">
                                <strong><i class="fas fa-check-circle mr-1"></i> Surat permohonan disetujui Dinas Provinsi</strong>
                                <p class="mb-0 mt-2 text-sm">
                                    {{ $suratDisetujuiNotif->count() }} surat permohonan tertulis untuk tahun {{ $year }} telah disetujui.
                                </p>
                            </div>
                            <form method="post" action="{{ route('admin.main.perizinan.kab.surat-prov-notif-ack') }}" class="mt-2">
                                @csrf
                                <input type="hidden" name="year" value="{{ $year }}">
                                <button type="submit" class="btn btn-sm btn-outline-success">Tandai sudah dibaca</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($pendingBaCount) && $pendingBaCount > 0)
            <div class="row mt-3">
                <div class="col-12">
                    <div class="alert alert-info shadow-sm mb-0 d-flex align-items-center justify-content-between flex-wrap" role="alert"
                         style="background: linear-gradient(180deg, #f4f9ff 0%, #e8f3ff 100%); border-left: 4px solid #007bff; color: #004085; border-top: 1px solid #b8daff; border-right: 1px solid #b8daff; border-bottom: 1px solid #b8daff; border-radius: 8px;">
                        <div class="d-flex align-items-center pr-3 py-1">
                            <i class="fas fa-bell mr-3 text-primary" style="font-size: 20px;"></i>
                            <div>
                                <strong style="font-size: 15px;"><i class="fas fa-file-signature mr-1"></i> Persetujuan Berita Acara Menunggu Tindakan Anda</strong>
                                <div class="text-sm mt-1">Ada <strong>{{ $pendingBaCount }}</strong> Berita Acara Puskesmas yang telah selesai divalidasi lapangan dan siap Anda tanda tangani.</div>
                            </div>
                        </div>
                        <a href="#pengesahan-ba-section" class="btn btn-sm btn-primary my-1 font-weight-bold shadow-none" style="border-radius: 20px; padding: 5px 15px;">
                            Lihat Berita Acara <i class="fas fa-arrow-down ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-xl-12 mb-3">
                <div class="card shadow card-paginated-container">
                    <div class="card-header border-0 d-flex flex-wrap align-items-center justify-content-between">
                        <div>
                            <h3 class="mb-0">Daftar Puskesmas</h3>
                            <small class="text-muted"></small>
                        </div>
                        @include('admin.dinkes.main.perizinan.partials._card_table_toolbar')
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush card-paginated-table">
                            <thead class="thead-light">
                            <tr>
                                <th>Puskesmas</th>
                                <th class="text-center">Tahun</th>
                                <th class="text-center">Kelengkapan dokumen</th>
                                <th class="text-center">Tinjauan Kab/Kota</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($identities as $row)
                                @php
                                    $st = $row->kabkota_kel_status;
                                    $tinjauLabel = 'Belum ditinjau';
                                    $tinjauClass = 'badge-secondary';
                                    if ($st === 'lengkap') {
                                        $tinjauLabel = 'Ditandai lengkap';
                                        $tinjauClass = 'badge-success';
                                    } elseif ($st === 'perlu_perbaikan') {
                                        $tinjauLabel = 'Perlu perbaikan';
                                        $tinjauClass = 'badge-warning';
                                    } elseif ($st === 'menunggu_validasi_ulang') {
                                        $tinjauLabel = 'Menunggu validasi ulang';
                                        $tinjauClass = 'badge-info';
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <div class="font-weight-bold">{{ $row->nama_puskesmas }}</div>
                                        <small class="text-muted">{{ optional($row->admin)->name ?? '—' }}</small>
                                    </td>
                                    <td class="text-center">{{ $row->year }}</td>
                                    <td class="text-center">
                                        @if(!empty($row->kab_kelengkapan_lengkap_flag))
                                            <span class="badge badge-success">Lengkap</span>
                                        @else
                                            <span class="badge badge-warning">Belum lengkap</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $tinjauClass }}">{{ $tinjauLabel }}</span>
                                    </td>
                                    <td class="text-right">
                                        <a class="btn btn-sm btn-primary" href="{{ route('admin.main.perizinan.kab.detail', $row->id) }}">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-data-row">
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada data untuk tahun {{ $year }}.
                                        @if(isset($puskesmasTanpaIdentitas) && $puskesmasTanpaIdentitas->count() > 0)
                                            <div class="mt-3 text-left small d-inline-block" style="max-width: 28rem;">
                                                <div class="text-muted mb-1">Puskesmas wilayah sama, identitas tahun ini belum tersimpan:</div>
                                                <ul class="mb-0 pl-3">
                                                    @foreach($puskesmasTanpaIdentitas as $adm)
                                                        <li>{{ $adm->name }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('admin.dinkes.main.perizinan.partials._card_table_footer')
                </div>

                {{-- Section 4: Berita Acara --}}
                @php
                    $digitalBaIdentities = $baIdentities->filter(function($v) {
                        $method = $v->prov_validation_data['ba_method'] ?? null;
                        return empty($method) || $method === 'digital';
                    });
                    $manualBaIdentities = $baIdentities->filter(function($v) {
                        $method = $v->prov_validation_data['ba_method'] ?? null;
                        return $method === 'manual';
                    });
                @endphp

                <!-- Section 4.1: Pengesahan Berita Acara Manual (Tanda Tangan Offline) -->
                <div class="card shadow card-paginated-container mt-4" id="pengesahan-ba-manual-section">
                    <div class="card-header border-0 bg-transparent">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h3 class="mb-0 text-primary"><i class="fas fa-file-signature mr-2"></i> Pengesahan Berita Acara (Tanda Tangan Offline)</h3>
                                <small class="text-muted">Proses Berita Acara hasil akhir perizinan puskesmas dengan tanda tangan fisik/basah</small>
                            </div>
                            @include('admin.dinkes.main.perizinan.partials._card_table_toolbar')
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush card-paginated-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Puskesmas</th>
                                    <th class="text-center">Tahun</th>
                                    <th class="text-center">Unggahan Berkas</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($manualBaIdentities as $v)
                                    @php
                                        $hasFile = !empty($v->prov_validation_data['ba_manual_file_path']);
                                    @endphp
                                    <tr>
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
                                        <td class="text-right">
                                            @if($v->suratProvStatusEffective() === 'disetujui')
                                                <a class="btn btn-sm btn-success" href="{{ route('admin.main.perizinan.prov.ba-manual.view', $v->id) }}">
                                                    <i class="fas fa-file-signature mr-1"></i> Proses Berita Acara
                                                </a>
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled title="Permohonan tertulis belum disetujui">
                                                    <i class="fas fa-lock mr-1"></i> Proses Berita Acara
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-data-row">
                                        <td colspan="4" class="text-center text-muted py-4">Tidak ada data berita acara manual untuk tahun ini.</td>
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
                                <small class="text-muted">Tinjau dan setujui Berita Acara hasil akhir perizinan puskesmas dengan QR Code/Barcode</small>
                            </div>
                            @include('admin.dinkes.main.perizinan.partials._card_table_toolbar')
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush card-paginated-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Puskesmas</th>
                                    <th class="text-center">Tahun</th>
                                    <th class="text-center">Persetujuan Anda</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($digitalBaIdentities as $v)
                                    @php
                                        $baSignatures = $v->prov_validation_data['ba_signatures'] ?? [];
                                        $needsSign = empty($baSignatures['kabkota']['approved_at']) && $v->suratProvStatusEffective() === 'disetujui';
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold">
                                                @if($needsSign)
                                                    <i class="fas fa-pen-fancy text-warning mr-1" title="Perlu Tanda Tangan Anda"></i>
                                                @endif
                                                {{ $v->nama_puskesmas }}
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $v->year }}</td>
                                        <td class="text-center">
                                            @if($v->suratProvStatusEffective() !== 'disetujui')
                                                <span class="badge badge-secondary"><i class="fas fa-lock mr-1"></i> Belum Siap</span>
                                            @elseif(!empty($baSignatures['kabkota']['approved_at']))
                                                <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Sudah Ditandatangani</span>
                                            @else
                                                <span class="badge badge-warning"><i class="fas fa-pen-fancy mr-1"></i> Perlu Tanda Tangan Anda</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($v->suratProvStatusEffective() === 'disetujui')
                                                <a class="btn btn-sm btn-primary" href="{{ route('admin.main.perizinan.prov.ba-preview.view', $v->id) }}">
                                                    <i class="fas fa-file-pdf mr-1"></i> Proses Berita Acara
                                                </a>
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled title="Permohonan tertulis belum disetujui">
                                                    <i class="fas fa-lock mr-1"></i> Proses Berita Acara
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-data-row">
                                        <td colspan="4" class="text-center text-muted py-4">Tidak ada data berita acara digital untuk tahun ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('admin.dinkes.main.perizinan.partials._card_table_footer')
                </div>

                {{-- Monitoring & Validasi Perbaikan RTL (Dinkes Kab/Kota) --}}
                @php
                    $kabPublishedRtls = $baIdentities->filter(function($v) {
                        return !empty($v->prov_validation_data['ba_published_at']);
                    })->map(function($v) {
                        $rtlList = $v->prov_validation_data['rtls'] ?? [];
                        $rtlCount = count($rtlList);
                        $uploads = \App\Dinkes\PerizinanRtlUpload::where('identity_id', $v->id)->get();

                        $completedRtlsCount = 0;
                        $hasLateUpload = false;
                        $acceptedCount = 0;

                        for ($i = 0; $i < $rtlCount; $i++) {
                            $rtl = $rtlList[$i];
                            $rtlUploads = $uploads->where('rtl_index', $i);
                            if ($rtlUploads->count() > 0) {
                                $completedRtlsCount++;
                                if ($rtlUploads->where('is_accepted', true)->count() > 0) {
                                    $acceptedCount++;
                                }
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
                        $v->computedRtlAcceptedCount = $acceptedCount;
                        $v->computedRtlTotalCount = $rtlCount;

                        return $v;
                    });

                    $kabRtlStatusFilter = request('rtl_status', 'semua');
                    if ($kabRtlStatusFilter !== 'semua') {
                        $kabPublishedRtls = $kabPublishedRtls->filter(function($v) use ($kabRtlStatusFilter) {
                            return $v->computedRtlStatusKey === $kabRtlStatusFilter;
                        });
                    }
                @endphp

                <div class="card shadow card-paginated-container mt-4" id="kab-monitoring-rtl-section">
                    <div class="card-header border-0 bg-transparent">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h3 class="mb-0 text-primary"><i class="fas fa-tasks mr-2"></i> Monitoring &amp; Validasi Perbaikan RTL</h3>
                                <small class="text-muted">Pantau dan validasi bukti perbaikan rencana tindak lanjut (RTL) Puskesmas di wilayah Kab/Kota Anda</small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center mt-3 mt-lg-0">
                                <form method="get" action="{{ url()->current() }}" class="d-flex flex-wrap align-items-center mr-2">
                                    @foreach(request()->except(['rtl_status']) as $key => $val)
                                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                    @endforeach
                                    <div class="d-flex align-items-center">
                                        <label class="mb-0 mr-2 text-sm text-muted">Status RTL</label>
                                        <select name="rtl_status" class="form-control form-control-sm w-auto" onchange="this.form.submit()">
                                            <option value="semua" @if($kabRtlStatusFilter === 'semua') selected @endif>Semua</option>
                                            <option value="belum" @if($kabRtlStatusFilter === 'belum') selected @endif>Belum Upload</option>
                                            <option value="proses" @if($kabRtlStatusFilter === 'proses') selected @endif>Proses Perbaikan</option>
                                            <option value="lengkap_tepat" @if($kabRtlStatusFilter === 'lengkap_tepat') selected @endif>Lengkap (Tepat Waktu)</option>
                                            <option value="lengkap_lambat" @if($kabRtlStatusFilter === 'lengkap_lambat') selected @endif>Lengkap (Terlambat)</option>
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
                                    <th>Puskesmas</th>
                                    <th class="text-center">Tahun</th>
                                    <th class="text-center">Progres Validasi</th>
                                    <th class="text-center">Status RTL</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kabPublishedRtls as $v)
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold">{{ $v->nama_puskesmas }}</div>
                                            <small class="text-muted">{{ optional($v->admin)->name ?? '—' }}</small>
                                        </td>
                                        <td class="text-center">{{ $v->year }}</td>
                                        <td class="text-center">
                                            <span class="font-weight-bold text-sm">{{ $v->computedRtlAcceptedCount }}/{{ $v->computedRtlTotalCount }} diterima</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $v->computedRtlStatusClass }}">
                                                {{ $v->computedRtlStatusLabel }}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <a class="btn btn-sm btn-warning text-dark font-weight-bold" href="{{ route('admin.main.perizinan.prov.monitoring-rtl.detail', $v->id) }}">
                                                <i class="fas fa-clipboard-check mr-1"></i> Validasi RTL
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-data-row">
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada RTL Puskesmas yang dipublikasikan untuk tahun ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('admin.dinkes.main.perizinan.partials._card_table_footer')
                </div>

            </div>
        </div>
    </div>
    @include('admin.dinkes.main.perizinan.partials._card_table_pagination_script')
@endsection
