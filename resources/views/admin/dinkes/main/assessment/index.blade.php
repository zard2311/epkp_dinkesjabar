@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <style>
        /* Efek highlight pada baris yang dituju via anchor tag */
        [id^="puskesmas-"]:target {
            animation: highlightFlash 2s ease-out;
            border: 2px solid #ffa726;
        }
        @keyframes highlightFlash {
            0%   { background-color: #fff9c4; }
            100% { background-color: transparent; }
        }

        #assessment-list-results {
            transition: opacity 0.15s ease;
        }

        #assessment-list-results.is-loading {
            opacity: 0.55;
            pointer-events: none;
        }

        /* Perbaikan wrap badge agar tidak pernah menabrak kolom sebelahnya */
        .assessment-metric-cell {
            min-width: 245px;
            text-align: left !important;
        }
        .assessment-metric-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 4px;
            font-size: 0.82rem;
        }
        .assessment-metric-row:last-child {
            margin-bottom: 0;
        }
        .assessment-metric-label {
            color: #475569;
            white-space: nowrap;
        }
        .assessment-metric-val {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
            text-align: right;
        }
        .assessment-metric-val .badge,
        .badge-kelompok-wrap {
            white-space: normal !important;
            text-align: center;
            line-height: 1.3;
        }

        /* Mobile Card View untuk List Penilaian Kinerja Puskesmas */
        @media (max-width: 767.98px) {
            #assessment-list-results .table-responsive {
                overflow-x: visible !important;
            }
            #assessment-list-results #book-table,
            #assessment-list-results #book-table tbody,
            #assessment-list-results #book-table tr,
            #assessment-list-results #book-table td,
            #assessment-list-results #book-table th {
                display: block;
                width: 100% !important;
            }
            #assessment-list-results #book-table thead {
                display: none !important;
            }
            #assessment-list-results #book-table tbody {
                padding: 0 0.75rem 0.75rem 0.75rem;
            }
            #assessment-list-results #book-table tbody tr {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                margin-bottom: 0.9rem;
                padding: 0.9rem;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
                text-align: left !important;
            }
            #assessment-list-results #book-table tbody tr > th,
            #assessment-list-results #book-table tbody tr > td {
                padding: 0.45rem 0 !important;
                border: none !important;
                min-width: 0 !important;
            }
            #assessment-list-results #book-table tbody tr > th {
                border-bottom: 1px solid #f1f5f9 !important;
                padding-bottom: 0.65rem !important;
                margin-bottom: 0.4rem;
            }
            #assessment-list-results #book-table tbody td.td-mobile-status {
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-bottom: 1px dashed #e2e8f0 !important;
                padding-bottom: 0.55rem !important;
                margin-bottom: 0.25rem;
            }
            #assessment-list-results #book-table tbody td.td-mobile-status::before {
                content: "Status Pengisian";
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #64748b;
            }
            #assessment-list-results #book-table tbody td.td-mobile-section::before {
                content: attr(data-label);
                display: block;
                font-size: 0.72rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                color: #0284c7;
                margin-bottom: 0.35rem;
            }
            #assessment-list-results #book-table tbody td.td-mobile-section {
                background: #f8fafc;
                border-radius: 10px;
                padding: 0.65rem 0.75rem !important;
                margin-bottom: 0.5rem;
            }
            #assessment-list-results #book-table tbody td.td-mobile-action {
                padding-top: 0.4rem !important;
                text-align: right !important;
            }
        }
    </style>
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
                    </ol>
                </nav>
            </div>

        </div>
        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12 col-lg-4 mb-3 mb-lg-0">
                                <h3 class="mb-0">{{$title}}</h3><small class="mb-0">List {{$title}} per Tahun</small>
                            </div>
                            <div class="col-12 col-lg-8 text-right">
                                <form action="" method="get" id="assessment-filter-form">
                                    <div class="row align-items-center justify-content-start justify-content-lg-end">
                                        <div class="col-12 col-md-auto mb-2 mb-md-0 px-1">
                                            <select name="type" class="form-control px-2" style="width: 160px; max-width: 100%;">
                                                <option value="">Semua Triwulan</option>
                                                <option value="1" {{ $selectedType == '1' ? 'selected' : '' }}>Triwulan 1</option>
                                                <option value="2" {{ $selectedType == '2' ? 'selected' : '' }}>Triwulan 2</option>
                                                <option value="3" {{ $selectedType == '3' ? 'selected' : '' }}>Triwulan 3</option>
                                                <option value="4" {{ $selectedType == '4' ? 'selected' : '' }}>Triwulan 4</option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-auto px-1">
                                            @include('admin.dinkes.main._search_input_with_clear', [
                                                'placeholder' => 'Search by Puskesmas Name or ID',
                                                'wrapperStyle' => 'min-width: 220px; max-width: 100%;',
                                                'inputStyle' => 'min-width: 0; width: 35ch; max-width: 100%; text-overflow: ellipsis;',
                                            ])
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 order-xl-2 mb-5 mb-xl-0 mt-3">
                <div class="card card-profile shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <h3 class="mb-0">List</h3><small class="mb-0">Hasil Penilaian</small>
                            </div>
                            @hasanyrole('SuperAdmin|Kabupaten')
                            <div class="col-12 col-md-8 text-left text-md-right">
                                <div class="d-flex flex-wrap justify-content-start justify-content-md-end" style="gap: 8px;">
                                    <a href="" class="btn btn-sm btn-primary" data-toggle="modal"
                                       data-target="#create">+Lembar Kerja</a>
                                    <a href="" class="btn btn-sm btn-info" data-toggle="modal"
                                       data-target="#generate-all">Generate Semua Lembar Kerja</a>
                                </div>
                            </div>
                            @endhasanyrole
                        </div>
                    </div>
                    @include('admin.dinkes.main.assessment.help_index_performance')
                    @include('admin.dinkes.main.assessment.help_index_management')
                    @include('admin.dinkes.main.assessment.help_index_puskesmas')
                    <div id="assessment-list-results">
                        @include('admin.dinkes.main.assessment._list_results')
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade text-left" id="create" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah {{ $title }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{route('admin.main.assessment.store')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label">ID Admin <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('admin_id') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="admin_id" id="admin_id"
                                       max="5">
                                @error('admin_id')
                                <small class="text-danger">
                                    {{ $errors->first('admin_id') }}
                                </small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Tahun Penilaian <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('year') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="year" id="year" value="{{ \Carbon\Carbon::now()->format('Y') }}" max="5">
                                @error('year')
                                <small class="text-danger">
                                    {{ $errors->first('year') }}
                                </small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Jenis Laporan <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                <select name="type" id="type"
                                        class="form-control @if($errors->any()) {{ $errors->has('type') ? 'is-invalid' :  'is-valid'}} @endif">
                                    <option value="1">Laporan Triwulan 1</option>
                                    <option value="2">Laporan Triwulan 2</option>
                                    <option value="3">Laporan Triwulan 3</option>
                                    <option value="4">Laporan Triwulan 4</option>
                                </select>
                                @error('type')
                                <small class="text-danger">
                                    {{ $errors->first('type') }}
                                </small>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Modal Import Excel -->
        <div class="modal fade text-left" id="importExcelModal" tabindex="-1" role="dialog" aria-labelledby="importExcelModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importExcelModalLabel">Import Excel Penilaian</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="" method="post" id="formImportExcel" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label">Pilih File Excel (.xlsx)</label>
                                <input type="file" name="file" class="form-control" accept=".xlsx, .xls" required>
                                <small class="text-muted">Gunakan format yang telah disediakan.</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-success">Import Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Generate All -->
        <div class="modal fade text-left" id="generate-all" tabindex="-1" role="dialog" aria-labelledby="generateAllModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="generateAllModalLabel">Generate Semua {{ $title }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{route('admin.main.assessment.generate_all')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            @if(Auth::user()->hasPermissionTo('assessment-admin') && isset($regions))
                            <div class="form-group">
                                <label class="form-control-label">Wilayah Kab/Kota (Opsional) <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Kosongkan untuk generate semua wilayah</i></span></label>
                                <select name="region_id" class="form-control">
                                    <option value="">Semua Kab/Kota</option>
                                    @foreach($regions as $region)
                                        <option value="{{ $region->id }}">{{ $region->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div class="form-group">
                                <label class="form-control-label">Tahun Penilaian <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('year') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="year" value="{{ \Carbon\Carbon::now()->format('Y') }}" max="5" required>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Jenis Laporan <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                <select name="type"
                                        class="form-control @if($errors->any()) {{ $errors->has('type') ? 'is-invalid' :  'is-valid'}} @endif" required>
                                    <option value="1">Laporan Triwulan 1</option>
                                    <option value="2">Laporan Triwulan 2</option>
                                    <option value="3">Laporan Triwulan 3</option>
                                    <option value="4">Laporan Triwulan 4</option>
                                </select>
                            </div>
                            <div class="alert alert-warning p-2 mb-0 mt-3" style="font-size: 0.85rem">
                                <strong>Perhatian:</strong> Aksi ini akan membuat lembar kerja secara otomatis untuk semua puskesmas di wilayah yang dipilih (jika belum ada). Proses ini mungkin memakan waktu beberapa saat.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-success">Generate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('js')
    <script>
        @include('admin.dinkes.main.assessment._filter_ajax_script')
        
        function openImportModal(id) {
            var baseUrl = "{{ Route::has('admin.main.assessment.import-excel') ? route('admin.main.assessment.import-excel', '') : url('/admin/main/assessment/import-excel') }}";
            var url = baseUrl + '/' + id;
            $('#formImportExcel').attr('action', url);
            $('#importExcelModal').modal('show');
        }

        // Delegated handler untuk tombol Delete lembar kerja.
        // Menggunakan event delegation agar tetap bekerja setelah konten di-reload via AJAX
        // (innerHTML tidak mengeksekusi <script> tag, sehingga fungsi inline tidak pernah terdaftar).
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-hapus-assessment');
            if (!btn) return;
            e.preventDefault();
            var deleteUrl  = btn.getAttribute('data-delete-url');
            var deleteName = btn.getAttribute('data-delete-name') || '';
            swal({
                title: "Apakah anda yakin?",
                text: "Akan menghapus penilaian " + deleteName,
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then(function (willDelete) {
                if (willDelete) {
                    window.location.href = deleteUrl;
                } else {
                    swal({
                        title: "Dibatalkan!",
                        text: "Hapus data dibatalkan!",
                        icon: "success",
                        button: "Ok",
                    });
                }
            });
        });
    </script>
@endpush
