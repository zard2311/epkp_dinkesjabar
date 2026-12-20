@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
                    </ol>
                </nav>
            </div>
        </div>
        @php
            $showReminder = false;
            $reminderText = '';
            if ($identity && empty($identity->prov_validation_data['ba_published_at'])) {
                $isTerakreditasi = (int)($identity->is_terakreditasi ?? -1);

                if ($isTerakreditasi === 1 && !empty($identity->tanggal_berakhir_akreditasi)) {
                    $today = \Carbon\Carbon::today();
                    $tanggalBerakhir = \Carbon\Carbon::parse($identity->tanggal_berakhir_akreditasi);
                    $mulaiReminder = (clone $tanggalBerakhir)->subMonths(6);

                    if ($today->gt($tanggalBerakhir)) {
                        $showReminder = true;
                        $reminderText = 'Masa perizinan puskesmas Anda sudah berakhir pada '.$tanggalBerakhir->format('d-m-Y').'. Segera ajukan perizinan puskesmas.';
                    } elseif ($today->gte($mulaiReminder)) {
                        $showReminder = true;
                        $reminderText = 'Masa perizinan puskesmas akan berakhir pada '.$tanggalBerakhir->format('d-m-Y').'. Segera ajukan perizinan puskesmas sekarang (minimal 6 bulan sebelum tanggal berakhir).';
                    }
                }
            }
        @endphp

        @if($showReminder)
            <div class="row mt-4">
                <div class="col-xl-12">
                    <div class="alert alert-warning shadow-sm py-3 px-4 mb-0 d-flex align-items-start" role="alert"
                         style="background: linear-gradient(180deg, #fffcf0 0%, #fff4cf 100%); border-left: 4px solid #ffc107; color: #6f4e00; font-size: 14px; border-top: 1px solid #ffeeba; border-right: 1px solid #ffeeba; border-bottom: 1px solid #ffeeba;">
                        <i class="fas fa-exclamation-triangle mr-3 mt-1" style="font-size: 18px; color: #ffc107;"></i>
                        <div>
                            <div style="font-weight: 700; font-size: 15px; margin-bottom: 2px;">Pengingat Perizinan Puskesmas</div>
                            <div style="line-height: 1.5;">{{$reminderText}}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($identity && !empty($identity->prov_validation_data['ba_published_at']))
            <div class="row mt-4">
                <div class="col-xl-12">
                    <div class="card bg-gradient-success border-0 shadow text-white mb-2">
                        <div class="card-body d-flex align-items-center justify-content-between flex-wrap">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-check-double fa-2x mr-3 text-white mt-1"></i>
                                <div>
                                    <h4 class="text-white mb-1 font-weight-bold" style="font-size: 16px;">Berita Acara Kelulusan Izin Terbit!</h4>
                                    <p class="text-sm mb-0">Dinas Kesehatan Provinsi telah menerbitkan secara resmi Berita Acara & Rencana Tindak Lanjut (RTL) Anda. Harap segera melengkapi dan mengunggah bukti perbaikan RTL pada bagian di bawah.</p>
                                    <div class="mt-3">
                                        @php
                                            $baMethod = $identity->prov_validation_data['ba_method'] ?? 'digital';
                                            $downloadRoute = ($baMethod === 'manual') 
                                                ? route('admin.main.perizinan.prov.ba-manual.download', $identity->id) 
                                                : route('admin.main.perizinan.prov.ba-pdf', $identity->id);
                                        @endphp
                                        <a href="{{ $downloadRoute }}" target="_blank" class="btn btn-white text-danger font-weight-bold shadow-none btn-sm">
                                            <i class="fas fa-file-pdf mr-1"></i> Unduh Berita Acara (PDF)
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if(!empty($lateRtlReminder))
            <div class="row mt-4">
                <div class="col-xl-12">
                    <div class="alert alert-danger shadow-sm py-3 px-4 mb-2 d-flex align-items-start" role="alert"
                         style="background: linear-gradient(180deg, #fff5f5 0%, #ffebeb 100%); border-left: 4px solid #f5365c; color: #881c1c; font-size: 14px; border-top: 1px solid #fad2d2; border-right: 1px solid #fad2d2; border-bottom: 1px solid #fad2d2;">
                        <i class="fas fa-bell mr-3 mt-1" style="font-size: 18px; color: #f5365c;"></i>
                        <div>
                            <div style="font-weight: 700; font-size: 15px; margin-bottom: 2px;">Notifikasi</div>
                            <div style="line-height: 1.5;">{{ $lateRtlReminder }}</div>
                            <div class="mt-2">
                                <a href="{{ route('admin.main.perizinan.rtl-perbaikan.view', $identity->id) }}" class="btn btn-sm btn-danger font-weight-bold shadow-none text-white animate-pulse" style="border-radius: 4px; padding: 4px 12px; background-color: #f5365c; border-color: #f5365c;">
                                    <i class="fas fa-cloud-upload-alt mr-1"></i> Unggah Bukti Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="row mt-3">
            <div class="col-xl-12 mb-4">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Self Assesment Perizinan Puskesmas</h3>
                        <small class="mb-0 d-block text-muted">Instrumen 1 hingga 7 — Tahun {{ $year }}</small>
                        <div class="mt-3 mb-0">
                            <div class="alert alert-info py-2 px-3 mb-0 d-flex align-items-start" role="alert"
                                 style="background:#f2f8ff; border:1px solid #cfe7ff; color:#2d4f6c;">
                                <i class="fas fa-info-circle mr-2 mt-1" style="font-size:14px;"></i>
                                <small style="line-height:1.5; font-size:12px;">
                                    <b>Catatan penting:</b> Instrumen bertipe <b>Form Administratif</b> tidak menghasilkan nilai SA,
                                    sedangkan instrumen bertipe <b>Self Assessment</b> akan dinilai.
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light text-center">
                            <tr>
                                <th class="text-left">Nama</th>
                                <th>Tahun</th>
                                <th>Tipe</th>
                                <th>Nilai Self Assessment (SA)</th>
                                <th>Status</th>
                                <th>Nilai Validasi</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $instrument4ActionLabel = 'Mulai Isi';
                                $instrument5ActionLabel = 'Mulai Isi';
                                $instrument6ActionLabel = 'Mulai Isi';
                                $bangunanTargetTerisi = ($instrument1 && (int) ($instrument1->kategori_pelayanan ?? 0) === 2)
                                    ? 75
                                    : 72;

                                $val3 = $identity ? $identity->provValidations->where('instrumen_no', 3)->first() : null;
                                $val4 = $identity ? $identity->provValidations->where('instrumen_no', 4)->first() : null;
                                $val5 = $identity ? $identity->provValidations->where('instrumen_no', 5)->first() : null;
                                $val6 = $identity ? $identity->provValidations->where('instrumen_no', 6)->first() : null;

                                $instrumentRows = [
                                    [
                                        'name' => 'Instrumen 1 - Identitas Pengisi dan Puskesmas',
                                        'tipe' => 'Form Administratif',
                                        'progress' => $identity ? 'Sudah diisi' : 'Belum diisi',
                                        'nilai' => 'Tidak dinilai',
                                        'nilai_validasi' => 'Tidak dinilai',
                                        'status' => $identity ? 'Selesai' : 'Belum Selesai',
                                        'route' => route('admin.main.perizinan.identity.edit'),
                                        'disabled' => false,
                                        'action_label' => 'Mulai Isi',
                                    ],
                                    [
                                        'name' => 'Instrumen 2 - Data Umum dan Lokasi',
                                        'tipe' => 'Form Administratif',
                                        'progress' => $instrument1
                                            ? (
                                                (int)($instrument1->lokasi_total ?? 0) > 0
                                                    ? 'Sudah diisi'
                                                    : 'Sedang diisi'
                                            )
                                            : 'Belum diisi',
                                        'nilai' => 'Tidak dinilai',
                                        'nilai_validasi' => 'Tidak dinilai',
                                        'status' => $instrument1 ? 'Selesai' : 'Belum Selesai',
                                        'route' => $identity ? route('admin.main.perizinan.self-assessment', $identity->id) : route('admin.main.perizinan.identity.edit'),
                                        'disabled' => false,
                                        'action_label' => 'Mulai Isi',
                                    ],
                                    [
                                        'name' => 'Instrumen 3 - Bangunan Puskesmas',
                                        'tipe' => 'Self Assessment',
                                        'progress' => $instrument2
                                            ? (
                                                (int) ($instrument2->bangunan_total_terisi ?? 0) >= $bangunanTargetTerisi
                                                    ? 'Sudah diisi'
                                                    : 'Sedang diisi'
                                            )
                                            : 'Belum diisi',
                                        'nilai' => $instrument2 ? ($instrument2->bangunan_persentase.'%') : '-',
                                        'nilai_validasi' => $val3 ? (number_format($val3->percentage, 1).'%') : '-',
                                        'status' => ($instrument2 && (int) ($instrument2->bangunan_total_terisi ?? 0) >= $bangunanTargetTerisi)
                                            ? 'Selesai'
                                            : 'Belum Selesai',
                                        'route' => $identity ? route('admin.main.perizinan.self-assessment.instrumen2.view', $identity->id) : route('admin.main.perizinan.identity.edit'),
                                        'disabled' => $identity && empty($canOpenInstrumenBangunan),
                                        'disabled_title' => 'Lengkapi Instrumen 2 — Organisasi dan Lokasi terlebih dahulu.',
                                        'action_label' => 'Mulai Isi',
                                    ],
                                    [
                                        'name' => 'Instrumen 4 - Prasarana Puskesmas',
                                        'tipe' => 'Self Assessment',
                                        'progress' => $instrument3
                                            ? (
                                                (int) ($instrument3->prasarana_total_terisi ?? 0) >= ($prasaranaButirLengkap ?? 66)
                                                    ? 'Sudah diisi'
                                                    : 'Sedang diisi'
                                            )
                                            : 'Belum diisi',
                                        'nilai' => $instrument3 ? ($instrument3->prasarana_persentase.'%') : '-',
                                        'nilai_validasi' => $val4 ? (number_format($val4->percentage, 1).'%') : '-',
                                        'status' => ($instrument3 && (int) ($instrument3->prasarana_total_terisi ?? 0) >= ($prasaranaButirLengkap ?? 66))
                                            ? 'Selesai'
                                            : 'Belum Selesai',
                                        'route' => $identity ? route('admin.main.perizinan.self-assessment.instrumen3.view', $identity->id) : route('admin.main.perizinan.identity.edit'),
                                        'disabled' => $identity && empty($canOpenInstrumenPrasarana),
                                        'disabled_title' => 'Lengkapi Instrumen 3 — Bangunan Puskesmas terlebih dahulu.',
                                        'action_label' => 'Mulai Isi',
                                    ],
                                    [
                                        'name' => 'Instrumen 5 - Peralatan Puskesmas',
                                        'tipe' => 'Self Assessment',
                                        'progress' => $instrument4
                                            ? (
                                                $instrument4Complete
                                                    ? 'Sudah diisi'
                                                    : 'Sedang diisi'
                                            )
                                            : 'Belum diisi',
                                        'nilai' => $instrument4 ? ($instrument4->peralatan_persentase.'%') : '-',
                                        'nilai_validasi' => $val5 ? (number_format($val5->percentage, 1).'%') : '-',
                                        'status' => $instrument4
                                            ? ($instrument4Complete ? 'Selesai' : 'Belum Selesai')
                                            : 'Belum Selesai',
                                        'route' => $identity ? route('admin.main.perizinan.self-assessment.instrumen4.view', $identity->id) : route('admin.main.perizinan.identity.edit'),
                                        'disabled' => false,
                                        'action_label' => $instrument4ActionLabel,
                                    ],
                                    [
                                        'name' => 'Instrumen 6 - Obat Puskesmas',
                                        'tipe' => 'Self Assessment',
                                        'progress' => $instrument5
                                            ? (
                                                $instrument5Complete
                                                    ? 'Sudah diisi'
                                                    : 'Sedang diisi'
                                            )
                                            : 'Belum diisi',
                                        'nilai' => $instrument5
                                            ? (rtrim(rtrim(number_format((((float) ($instrument5->obat_skor ?? 0)) / 10.0) * 100.0, 2, '.', ''), '0'), '.').'%')
                                            : '-',
                                        'nilai_validasi' => $val6 ? (number_format($val6->percentage, 1).'%') : '-',
                                        'status' => $instrument5
                                            ? ($instrument5Complete ? 'Selesai' : 'Belum Selesai')
                                            : 'Belum Selesai',
                                        'route' => $identity ? route('admin.main.perizinan.self-assessment.instrumen5.view', $identity->id) : route('admin.main.perizinan.identity.edit'),
                                        'disabled' => $identity && empty($canOpenInstrumenObat),
                                        'disabled_title' => 'Lengkapi Instrumen 5 — Peralatan Puskesmas terlebih dahulu.',
                                        'action_label' => $instrument5ActionLabel,
                                    ],
                                    [
                                        'name' => 'Instrumen 7 - Sumber Daya Manusia',
                                        'tipe' => 'Self Assessment',
                                        'progress' => $instrument6
                                            ? (
                                                $instrument6Complete
                                                    ? 'Sudah diisi'
                                                    : 'Sedang diisi'
                                            )
                                            : 'Belum diisi',
                                        'nilai' => $instrument6 && $instrument6->sdm_persentase !== null
                                            ? (number_format((float) $instrument6->sdm_persentase, 2, '.', '').'%')
                                            : '-',
                                        'nilai_validasi' => ($instrument6 && $instrument6->sdm_persentase !== null) ? (number_format((float) $instrument6->sdm_persentase, 2, '.', '').'%') : '-',
                                        'status' => $instrument6
                                            ? ($instrument6Complete ? 'Selesai' : 'Belum Selesai')
                                            : 'Belum Selesai',
                                        'route' => $identity ? route('admin.main.perizinan.self-assessment.instrumen6.view', $identity->id) : route('admin.main.perizinan.identity.edit'),
                                        'disabled' => $identity && empty($canOpenInstrumenSdm),
                                        'disabled_title' => 'Lengkapi Instrumen 6 — Obat Puskesmas terlebih dahulu.',
                                        'action_label' => $instrument6ActionLabel,
                                    ],
                                ];
                                $kelengkapanRows = [
                                    [
                                        'name' => 'Dokumen Kelengkapan Perizinan',
                                        'tipe' => 'Form Administratif',
                                        'progress' => $kelengkapanComplete
                                            ? 'Sudah diunggah'
                                            : ($canOpenKelengkapanDokumen ? 'Belum diunggah' : 'Menunggu Instrumen 7'),
                                        'nilai' => 'Tidak dinilai',
                                        'nilai_validasi' => null,
                                        'status_validasi' => $kelengkapanValidasiStatus ?? '—',
                                        'status' => $kelengkapanComplete ? 'Selesai' : 'Belum Selesai',
                                        'route' => $identity
                                            ? route('admin.main.perizinan.kelengkapan.view', $identity->id)
                                            : route('admin.main.perizinan.identity.edit'),
                                        'disabled' => $identity && empty($canOpenKelengkapanDokumen),
                                        'disabled_title' => 'Selesaikan Instrumen 7 — Sumber Daya Manusia terlebih dahulu.',
                                        'action_label' => $kelengkapanDokumenActionLabel
                                            ?? ($kelengkapanComplete ? 'Kelola Unggahan' : 'Unggah Dokumen'),
                                        'repair_upload' => $identity && ($identity->kabkota_kel_status === 'perlu_perbaikan') && $kelengkapanComplete,
                                    ],
                                ];
                            @endphp

                            @foreach($instrumentRows as $row)
                                <tr class="text-center">
                                    <td class="text-left">{{$row['name']}}</td>
                                    <td>{{$year}}</td>
                                    <td>
                                        @if($row['tipe'] === 'Form Administratif')
                                            <span class="badge badge-secondary">{{$row['tipe']}}</span>
                                        @else
                                            <span class="badge badge-info">{{$row['tipe']}}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['tipe'] === 'Form Administratif')
                                            <span class="text-muted">Tidak dinilai</span>
                                        @else
                                            {{$row['nilai']}}
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['status'] === 'Selesai')
                                            <span class="badge badge-success">Selesai mengisi</span>
                                        @elseif($row['status'] === 'Tidak Berlaku')
                                            <span class="badge badge-secondary">{{$row['status']}}</span>
                                        @else
                                            <span class="badge badge-warning">{{$row['status']}}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['nilai_validasi'] !== null && $row['nilai_validasi'] !== '')
                                            {{$row['nilai_validasi']}}
                                        @else
                                            <span class="text-muted">Belum divalidasi</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['disabled'])
                                            <button type="button"
                                                    class="btn btn-secondary"
                                                    disabled
                                                    title="{{ $row['disabled_title'] ?? '' }}">
                                                <i class="fas fa-lock mr-1"></i> {{ $row['action_label'] ?? 'Mulai Isi' }}
                                            </button>
                                        @else
                                            <a href="{{$row['route']}}" class="btn btn-success">
                                                <i class="fas fa-edit"></i> {{ $row['action_label'] ?? 'Mulai Isi' }}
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

            <div class="col-xl-12">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <h3 class="mb-0">Dokumen Kelengkapan Perizinan</h3>
                        <small class="mb-0 d-block text-muted">
                            Persyaratan berkas sesuai jenis permohonan (Tahun {{ $year }})
                        </small>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light text-center">
                            <tr>
                                <th class="text-left">Nama</th>
                                <th>Tahun</th>
                                <th>Tipe</th>
                                <th>Status</th>
                                <th>Status validasi</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($kelengkapanRows as $row)
                                <tr class="text-center">
                                    <td class="text-left">{{$row['name']}}</td>
                                    <td>{{$year}}</td>
                                    <td>
                                        @if($row['tipe'] === 'Form Administratif')
                                            <span class="badge badge-secondary">{{$row['tipe']}}</span>
                                        @else
                                            <span class="badge badge-info">{{$row['tipe']}}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['status'] === 'Selesai')
                                            <span class="badge badge-success">Selesai upload</span>
                                        @elseif($row['status'] === 'Tidak Berlaku')
                                            <span class="badge badge-secondary">{{$row['status']}}</span>
                                        @else
                                            <span class="badge badge-warning">{{$row['status']}}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($row['status_validasi']))
                                            @php $sv = $row['status_validasi']; @endphp
                                            @if(strpos($sv, 'Perlu perbaikan') !== false)
                                                <span class="badge badge-warning text-dark">{{ $sv }}</span>
                                            @elseif(strpos($sv, 'Lengkap') !== false)
                                                <span class="badge badge-success">{{ $sv }}</span>
                                            @elseif($sv === '—')
                                                <span class="text-muted">{{ $sv }}</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $sv }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['disabled'])
                                            <button type="button"
                                                    class="btn btn-secondary"
                                                    disabled
                                                    title="{{ $row['disabled_title'] ?? '' }}">
                                                <i class="fas fa-lock mr-1"></i> {{ $row['action_label'] ?? 'Mulai Isi' }}
                                            </button>
                                        @else
                                            <a href="{{$row['route']}}" class="btn {{ !empty($row['repair_upload']) ? 'btn-warning text-dark' : 'btn-success' }}">
                                                <i class="fas {{ !empty($row['repair_upload']) ? 'fa-cloud-upload-alt' : 'fa-edit' }}"></i> {{ $row['action_label'] ?? 'Mulai Isi' }}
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

        @if($identity && !empty($identity->prov_validation_data['ba_published_at']))
            <div class="row mt-4">
                <div class="col-xl-12">
                    <div class="card shadow border-0">
                        <div class="card-header bg-white border-0 py-3">
                            <h3 class="mb-0 font-weight-bold">Perbaikan Rencana Tindak Lanjut (RTL)</h3>
                            <small class="mb-0 d-block text-muted">
                                Unggah berkas perbaikan untuk setiap item Rencana Tindak Lanjut dari Berita Acara yang diterbitkan oleh Provinsi.
                            </small>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush text-center">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-left" style="width: 5%;">No</th>
                                        <th class="text-left" style="width: 45%;">Tindakan Perbaikan (RTL)</th>
                                        <th style="width: 20%;">Batas Waktu</th>
                                        <th style="width: 15%;">Status Upload</th>
                                        <th style="width: 15%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $rtls = $identity->prov_validation_data['rtls'] ?? [];
                                        $uploadsGrouped = \App\Dinkes\PerizinanRtlUpload::where('identity_id', $identity->id)
                                            ->get()
                                            ->groupBy('rtl_index');
                                    @endphp
                                    @if(count($rtls) > 0)
                                        @foreach($rtls as $idx => $rtl)
                                            @php
                                                $rtlUploads = $uploadsGrouped->get($idx) ?? collect();
                                                $uploadedCount = $rtlUploads->count();
                                            @endphp
                                            <tr>
                                                <td class="text-left">{{ $idx + 1 }}</td>
                                                <td class="text-left font-weight-bold" style="white-space: normal; line-height: 1.5;">
                                                    {{ $rtl['action'] ?? '—' }}
                                                </td>
                                                <td>
                                                    @if(!empty($rtl['date']))
                                                        @php
                                                            $rawDate = $rtl['date'];
                                                            $parsed = null;
                                                            $isPast = false;
                                                            if (strtotime($rawDate) !== false) {
                                                                $parsed = \Carbon\Carbon::parse($rawDate);
                                                                $isPast = \Carbon\Carbon::today()->gt($parsed);
                                                            }
                                                        @endphp
                                                        @if($parsed)
                                                            <span class="badge {{ $isPast ? 'badge-danger' : 'badge-neutral text-primary' }} px-2 py-1">
                                                                <i class="far fa-calendar-alt mr-1"></i> {{ $parsed->translatedFormat('d M Y') }}
                                                            </span>
                                                        @else
                                                            <span class="badge badge-neutral text-primary px-2 py-1">
                                                                <i class="far fa-calendar-alt mr-1"></i> {{ $rawDate }}
                                                            </span>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($uploadedCount > 0)
                                                        @php
                                                            $acceptedCount = $rtlUploads->where('is_accepted', true)->count();
                                                        @endphp
                                                        <div class="d-flex flex-column align-items-center justify-content-center">
                                                            <span class="badge badge-success px-2 py-1 mb-1">
                                                                <i class="fas fa-check mr-1"></i> {{ $uploadedCount }} Berkas Terunggah
                                                            </span>
                                                            @if($acceptedCount === $uploadedCount)
                                                                <span class="badge badge-success px-2 py-1" style="font-size: 11px;">
                                                                    <i class="fas fa-check-circle mr-1"></i> Diterima
                                                                </span>
                                                            @elseif($acceptedCount > 0)
                                                                <span class="badge badge-info px-2 py-1" style="font-size: 11px;">
                                                                    <i class="fas fa-adjust mr-1"></i> Diterima Sebagian ({{ $acceptedCount }}/{{ $uploadedCount }})
                                                                </span>
                                                            @else
                                                                <span class="badge badge-secondary text-muted px-2 py-1" style="font-size: 11px; border: 1px dashed #ced4da; background-color: #f8f9fa;">
                                                                    <i class="fas fa-hourglass-half mr-1"></i> Belum Diterima
                                                                </span>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <span class="badge badge-warning text-dark px-2 py-1">
                                                            <i class="fas fa-exclamation-circle mr-1"></i> Belum Ada Berkas
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.main.perizinan.rtl-perbaikan.view', $identity->id) }}" class="btn btn-sm btn-primary shadow-none">
                                                        <i class="fas fa-cloud-upload-alt mr-1"></i> Upload Bukti
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="py-4 text-muted text-center">
                                                Tidak ada Rencana Tindak Lanjut (RTL) yang tercantum dalam Berita Acara Anda.
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if($identity && $identity->kabkota_kel_status === 'perlu_perbaikan')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                swal({
                    title: "Perbaikan Dokumen",
                    text: "Ada dokumen kelengkapan yang harus diperbaiki. Silakan periksa kolom Status Validasi dan unggah ulang dokumen yang diminta.",
                    icon: "warning",
                    button: "Ok",
                });
            });
        </script>
    @endif
@endsection

