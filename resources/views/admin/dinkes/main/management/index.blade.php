@extends('admin.layouts.app')
@section('title')
    Cakupan {{$title}}
@endsection
@push('css')
    @include('admin.dinkes.main._cluster_list_scroll_styles')
    @include('admin.dinkes.main._page_back_nav_styles')
    <style>
        /* ===== Kolom Nama & Konten Tabel: Wrap normal & tidak meluber ===== */
        .indicator-name-cell {
            min-width: 165px;
            max-width: 220px;
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
        }
        .indicator-name-text {
            display: block;
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            font-weight: 600;
            font-size: 0.8rem;
            line-height: 1.4;
        }
        .btn-expand-name {
            display: none !important;
        }
        .table-break-line-small {
            min-width: 110px;
            max-width: 175px;
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            font-size: 0.76rem;
            line-height: 1.35;
        }
        .table-break-line-small input[type="file"],
        .table-break-line-small input[type="url"],
        .table-break-line-small input[type="text"] {
            max-width: 100%;
            font-size: 0.75rem !important;
        }
        .table-break-line-medium {
            min-width: 95px;
            max-width: 135px;
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            font-size: 0.76rem;
        }

        /* ===== Kolom Action: lebar tetap ===== */
        .col-action-fixed {
            min-width: 95px;
            width: 105px;
            white-space: nowrap;
        }

        @media (min-width: 768px) {
            .collapse > .table-responsive > #book-table th,
            .collapse > .table-responsive > #book-table td {
                padding: 0.7rem 0.5rem !important;
            }
        }

        /* ===== Collapse Toggle Strip ===== */
        .cluster-toggle-strip {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 8px 20px;
            background: #f8fafc;
            border-top: 1px solid #e9ecef;
            color: #5e72e4;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            transition: background 0.15s, color 0.15s;
            letter-spacing: 0.02em;
        }
        .cluster-toggle-strip:hover {
            background: #eef0fb;
            color: #3d55d4;
        }
        .cluster-toggle-strip .toggle-chevron {
            font-size: 0.72rem;
            transition: transform 0.25s ease;
        }

        /* Mobile Card View untuk Input Indikator Manajemen (Klaster 1) */
        @media (max-width: 767.98px) {
            .cluster-toggle-strip {
                padding: 10px 12px !important;
                font-size: 0.84rem !important;
            }
            .collapse > .table-responsive {
                overflow-x: visible !important;
            }
            .collapse > .table-responsive > #book-table,
            .collapse > .table-responsive > #book-table > tbody {
                display: block;
                width: 100% !important;
            }
            .collapse > .table-responsive > #book-table > thead {
                display: none !important;
            }
            .collapse > .table-responsive > #book-table > tbody {
                padding: 0.75rem;
                background: #f8fafc;
            }
            .collapse > .table-responsive > #book-table > tbody > tr {
                display: block;
                width: 100%;
                border: 1px solid #cbd5e1;
                border-radius: 14px;
                margin-bottom: 0.9rem;
                padding: 0.9rem;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
                text-align: left !important;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > th,
            .collapse > .table-responsive > #book-table > tbody > tr > td {
                display: block;
                width: 100% !important;
                min-width: 0 !important;
                max-width: 100% !important;
                padding: 0.45rem 0 !important;
                border: none !important;
                text-align: left !important;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > th:nth-child(1) {
                border-bottom: 1px solid rgba(15, 23, 42, 0.1) !important;
                padding-bottom: 0.6rem !important;
                margin-bottom: 0.35rem;
                font-size: 0.9rem;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(3),
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(4),
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(5),
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(6),
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(7) {
                background: rgba(255, 255, 255, 0.82);
                border-radius: 10px;
                padding: 0.6rem 0.75rem !important;
                margin-top: 0.45rem;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(3)::before {
                content: "Skala Nilai 0";
                display: block;
                font-size: 0.7rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #dc2626;
                margin-bottom: 4px;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(4)::before {
                content: "Skala Nilai 4";
                display: block;
                font-size: 0.7rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #d97706;
                margin-bottom: 4px;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(5)::before {
                content: "Skala Nilai 7";
                display: block;
                font-size: 0.7rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #0284c7;
                margin-bottom: 4px;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(6)::before {
                content: "Skala Nilai 10";
                display: block;
                font-size: 0.7rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #059669;
                margin-bottom: 4px;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(7)::before {
                content: "Dokumen Pendukung & Status";
                display: block;
                font-size: 0.7rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #475569;
                margin-bottom: 4px;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(8) {
                padding-top: 0.75rem !important;
                margin-top: 0.5rem;
                border-top: 1px dashed rgba(15, 23, 42, 0.15) !important;
                white-space: normal !important;
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                align-items: center;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(8) br {
                display: none;
            }
            .collapse > .table-responsive > #book-table > tbody > tr > td:nth-child(8) .btn {
                margin-top: 0 !important;
                flex: 1 1 auto;
                justify-content: center;
            }
        }
    </style>

@endpush
@section('content')
    @php
        $clusterListQuery = http_build_query(array_filter([
            'search' => request('search'),
            'status_filter' => request('status_filter'),
        ], function ($value) {
            return $value !== null && $value !== '';
        }));
    @endphp
    @include('admin.layouts.headers.without-card')
    @php
        $assYear = $subAssessment->assessment->year ?? null;
        $assType = $subAssessment->assessment->type ?? null;
        $twMonths = [1 => 'Jan – Mar', 2 => 'Apr – Jun', 3 => 'Jul – Sep', 4 => 'Okt – Des'];
        $navSubtitle = 'Cakupan ' . $title;
        if ($assYear && $assType) {
            $navSubtitle .= ' • Tahun ' . $assYear . ' (TW ' . $assType . ')';
        }
    @endphp
    <div class="container-fluid mt--9">
        @include('admin.dinkes.main._page_back_nav', [
            'backUrl' => route('admin.main.sub_assessment.index', Crypt::encryptString($a_id)),
            'breadcrumbTitle' => $navSubtitle,
        ])
        <div class="row mt-4">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12 col-lg-auto mb-3 mb-lg-0">
                                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                    <h3 class="mb-0 text-primary font-weight-bold" style="font-size: 1.25rem; letter-spacing: -0.01em;">KLASTER 1</h3>
                                    @if($assYear)
                                        <span class="badge badge-pill badge-primary px-3 py-1 font-weight-bold" style="font-size: 0.85rem; letter-spacing: 0.02em; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
                                            <i class="fas fa-calendar-alt mr-1"></i> Tahun {{ $assYear }}
                                        </span>
                                    @endif
                                    @if($assType)
                                        <span class="badge badge-pill badge-info px-3 py-1 font-weight-bold" style="font-size: 0.85rem; letter-spacing: 0.02em; background-color: #0284c7; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
                                            <i class="fas fa-calendar-check mr-1"></i> Triwulan {{ $assType }}
                                            @if(isset($twMonths[$assType]))
                                                <span class="font-weight-normal" style="font-size: 0.78rem;">({{ $twMonths[$assType] }})</span>
                                            @endif
                                        </span>
                                    @endif
                                </div>
                                <div class="text-muted mt-1" style="font-size: 0.84rem; font-weight: 500;">
                                    @if ($subAssessment->admins)
                                        <i class="fas fa-clinic-medical text-primary mr-1"></i>
                                        <strong>{{ $subAssessment->admins->name }}</strong>
                                        <span class="text-muted">({{ $subAssessment->admins->code }})</span>
                                        &bull; {{ optional($subAssessment->admins->region)->name }}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                            <div class="col">
                                <form action="" method="get" id="cluster-filter-form">
                                    <div class="d-flex align-items-center cluster-filter-bar flex-wrap flex-lg-nowrap">
                                        @include('admin.dinkes.main._search_input_with_clear', [
                                            'placeholder' => 'Cari Nama Indikator...',
                                            'type' => 'text',
                                            'wrapperClass' => 'flex-grow-1',
                                            'wrapperStyle' => 'min-width:200px;',
                                        ])
                                        <div class="cluster-filter-actions d-flex align-items-center">
                                            <div class="cluster-filter-status flex-shrink-0">
                                                <select class="form-control" name="status_filter">
                                                    <option value="">Semua Status</option>
                                                    <option value="belum_diinput" {{ request('status_filter') == 'belum_diinput' ? 'selected' : '' }}>Belum Diinput</option>
                                                    <option value="menunggu" {{ request('status_filter') == 'menunggu' ? 'selected' : '' }}>Menunggu Validasi</option>
                                                    <option value="divalidasi" {{ request('status_filter') == 'divalidasi' ? 'selected' : '' }}>Sudah Divalidasi</option>
                                                    <option value="dinonaktifkan" {{ request('status_filter') == 'dinonaktifkan' ? 'selected' : '' }}>Dinonaktifkan</option>
                                                </select>
                                            </div>
                                            @include('admin.dinkes.main._cluster_filter_reset_btn')
                                            <a href="{{ route('admin.main.management.export', Crypt::encryptString($sa_id)) }}"
                                                class="btn btn-info cluster-filter-export">
                                                <i class="fas fa-file-export mr-1"></i> Export
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="cluster-list-results" class="col-12 px-0">
                <div class="row mx-0 w-100">
            @if ($data->isEmpty())
                <div class="col-12">
                    <div class="alert alert-warning text-center py-4 mt-3" role="alert">
                        <i class="fas fa-search fa-2x mb-2 d-block"></i>
                        <strong>Data tidak ditemukan.</strong><br>
                        Data indikator dengan kriteria pencarian atau status tersebut tidak ditemukan.
                    </div>
                </div>
            @endif
            @foreach ($category as $key => $cat)
                @if ($data->where('c_id', $cat->id)->count() > 0)
                    @php $collapseId = 'mgmt-indicators-' . $cat->id; @endphp
                    <div class="col-xl-12 order-xl-2 mb-5 mb-xl-0 mt-3">
                        <div class="card card-profile shadow">
                            <div class="card-header bg-white border-0">
                                <div class="row align-items-center">
                                    <div class="col-md-6 col-sm-12">
                                        <h3 class="mb-0">
                                            <b>Klaster 1</b>
                                            <br>K1.{{$cat->orders}}. {{ $cat->name }}
                                        </h3>
                                        <small class="mb-0">TOTAL INDIKATOR
                                            PENILAIAN: {{ $data->where('c_id', $cat->id)->count() }}</small>
                                    </div>
                                    <div class="col-md-6 col-sm-12 text-md-right text-sm-left">
                                        <div class="row">
                                            <div class="col-8">
                                                <span class="font-weight-bold">Sub Total SA <a href="#modal-help"
                                                        data-toggle="modal" data-target="#modal-sa" class="text-info"><i
                                                            class="fas fa-question-circle"></i></a></span>
                                                @include('admin.dinkes.main.management.help_sub_total_not_verified')
                                                <br>
                                                <small class="mb-0 d-block d-sm-none">INDIKATOR {{ $cat->name }}</small>
                                            </div>
                                            <div class="col-4">
                                                <span class="font-weight-bold">Sub Total Tervalidasi <a href="#modal-help"
                                                        data-toggle="modal" data-target="#modal-verified" class="text-info"><i
                                                            class="fas fa-question-circle"></i></a></span>
                                                @include('admin.dinkes.main.management.help_sub_total_verified')
                                                <br>
                                                <small class="mb-0 d-block d-sm-none">INDIKATOR {{ $cat->name }}</small>
                                            </div>
                                            <div class="col-8 m-auto text-md-right text-sm-left font-weight-bold"
                                                style="font-size: 20px;">
                                                @php
                                                    $sum_sa = 0;
                                                @endphp
                                                @foreach ($data->where('c_id', $cat->id) as $item)
                                                    @if($item->management)
                                                        @php
                                                            $sum_sa += $item->management->value;
                                                        @endphp
                                                    @endif
                                                @endforeach
                                                @if($sum_sa != 0)
                                                    {{ $sum_sa / $data->where('c_id', $cat->id)->count() }}
                                                @else
                                                    0
                                                @endif
                                                <div class="mt-1" style="line-height: 1.2;">
                                                    <span class="text-muted" style="font-size: 0.8rem; font-weight: normal;" data-toggle="tooltip" title="{{ $catSummary[$cat->id]['filled'] }} dari total {{ $catSummary[$cat->id]['total'] }} indikator di klaster ini sudah diisi oleh Puskesmas">
                                                        <i class="fas fa-edit mr-1"></i> {{ $catSummary[$cat->id]['filled'] }}/{{ $catSummary[$cat->id]['total'] }} Terisi
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-4 m-auto text-md-right text-sm-left font-weight-bold"
                                                style="font-size: 20px;">
                                                @php
                                                    $sum = 0;
                                                @endphp
                                                @foreach ($data->where('c_id', $cat->id) as $item)
                                                    @if($item->management)
                                                        @if($item->management->status == 2)
                                                            @php
                                                                $sum += $item->management->value;
                                                            @endphp
                                                        @endif
                                                    @endif
                                                @endforeach
                                                @if($sum != 0)
                                                    {{ $sum / $data->where('c_id', $cat->id)->count() }}
                                                @else
                                                    0
                                                @endif
                                                <div class="mt-1" style="line-height: 1.2;">
                                                    <span class="text-muted" style="font-size: 0.8rem; font-weight: normal;" data-toggle="tooltip" title="{{ $catSummary[$cat->id]['validated'] }} dari total {{ $catSummary[$cat->id]['total'] }} indikator di klaster ini sudah divalidasi">
                                                        <i class="fas fa-check-circle mr-1"></i> {{ $catSummary[$cat->id]['validated'] }}/{{ $catSummary[$cat->id]['total'] }} Tervalidasi
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- ===== Toggle Strip ===== --}}
                            <div class="cluster-toggle-strip"
                                data-toggle="collapse"
                                data-target="#{{ $collapseId }}"
                                aria-expanded="false"
                                aria-controls="{{ $collapseId }}"
                                id="mgmt-toggle-strip-{{ $cat->id }}">
                                <i class="fas fa-chevron-down toggle-chevron" id="mgmt-toggle-icon-{{ $cat->id }}"></i>
                                <span id="mgmt-toggle-text-{{ $cat->id }}">Tampilkan {{ $data->where('c_id', $cat->id)->count() }} Indikator</span>
                                <i class="fas fa-chevron-down toggle-chevron" id="mgmt-toggle-icon2-{{ $cat->id }}"></i>
                            </div>
                            @foreach ($data->where('c_id', $cat->id) as $item_form)
                                <form action="{{route('admin.main.management.store')}}" method="post" id="save{{$item_form->id}}" enctype="multipart/form-data">
                                    @csrf
                                    @include('admin.dinkes.main._cluster_list_return_fields')
                                    <input type="hidden" name="value" id="hidden_value_{{$item_form->id}}">
                                </form>
                            @endforeach
                            <div class="collapse" id="{{ $collapseId }}">
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush" id="book-table">
                                    <thead class="thead-light text-center">
                                        <tr>
                                            <th rowspan="2">No</th>
                                            <th rowspan="2" class="text-left indicator-name-cell">Nama Indikator</th>
                                            <th colspan="4">Skala</th>
                                            <th rowspan="2">Dokumen<br>Pendukung<br>/ Status</th>

                                            <th rowspan="2" class="col-action-fixed text-center">Aksi</th>
                                        </tr>
                                        <tr class="text-center">
                                            <th scope="col">Nilai 0</th>
                                            <th scope="col">Nilai 4</th>
                                            <th scope="col">Nilai 7</th>
                                            <th scope="col">Nilai 10</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data->where('c_id', $cat->id) as $k => $item)
                                                <tr class="text-center" id="row{{$item->id}}" @if(!$item->management)
                                                style="background-color: rgb(255, 255, 182);" @else @if ($item->management->status == 2) style="background-color: #bdffe3;" @elseif ($item->management->status == 3) style="background-color: #ffdde4;" @endif @endif>
                                                    <th scope="row">
                                                        K1.{{ $cat->orders . '.' . ($item->subCategory ? $item->subCategory->orders : '') . '.' . $item->orders }}
                                                    </th>
                                                    <td class="text-left indicator-name-cell">
                                                        @if($item->subCategory)
                                                        <span class="badge badge-success mb-1" style="font-size:0.72rem;">{{$item->subCategory->name}}</span><br>
                                                        @endif
                                                        <div class="indicator-name-text" id="indname-{{$item->id}}">
                                                            {!!nl2br(e($item->name))!!}
                                                        </div>
                                                        @if(mb_strlen($item->name) > 120)
                                                        <button class="btn-expand-name" onclick="toggleIndName('indname-{{$item->id}}', this)">
                                                            <i class="fas fa-chevron-down" style="font-size:0.65rem;"></i> Lihat selengkapnya
                                                        </button>
                                                        @endif
                                                        @error('value')
                                                            <small class="text-danger d-block mt-1">{{ $errors->first('value') }}</small>
                                                        @enderror
                                                    </td>
                                                    <td class="table-break-line-small" @if($item->management)
                                                        @if($item->management->value == 0) style="background-color:#2dce89; color:white"
                                                    @endif @endif>
                                                        @if($item->value0)
                                                            <input id="value0{{$item->id}}" type="radio" value="{{Crypt::encryptString(0)}}"
                                                                name="radio_value_{{$item->id}}" onchange="document.getElementById('hidden_value_{{$item->id}}').value = this.value;"
                                                                class="@if($errors->any()) {{ $errors->has('year') ? 'is-invalid' : 'is-valid'}} @endif"
                                                                @if($item->management) @if($item->management->value == 0) checked @else
                                                                disabled @endif @endif><br>
                                                            <label for="value0{{$item->id}}">{{$item->value0}}</label>
                                                        @endif
                                                    </td>
                                                    <td class="table-break-line-small" @if($item->management)
                                                        @if($item->management->value == 4) style="background-color:#2dce89; color:white"
                                                    @endif @endif>
                                                        @if($item->value4)
                                                            <input id="value4{{$item->id}}" type="radio" value="{{Crypt::encryptString(4)}}"
                                                                name="radio_value_{{$item->id}}" onchange="document.getElementById('hidden_value_{{$item->id}}').value = this.value;"
                                                                class="@if($errors->any()) {{ $errors->has('year') ? 'is-invalid' : 'is-valid'}} @endif"
                                                                @if($item->management) @if($item->management->value == 4) checked @else
                                                                disabled @endif @endif><br>
                                                            <label for="value4{{$item->id}}">{{$item->value4}}</label>
                                                        @endif
                                                    </td>
                                                    <td class="table-break-line-small" @if($item->management)
                                                        @if($item->management->value == 7) style="background-color:#2dce89; color:white"
                                                    @endif @endif>
                                                        @if($item->value7)
                                                            <input id="value7{{$item->id}}" type="radio" value="{{Crypt::encryptString(7)}}"
                                                                name="radio_value_{{$item->id}}" onchange="document.getElementById('hidden_value_{{$item->id}}').value = this.value;"
                                                                class="@if($errors->any()) {{ $errors->has('year') ? 'is-invalid' : 'is-valid'}} @endif"
                                                                @if($item->management) @if($item->management->value == 7) checked @else
                                                                disabled @endif @endif><br>
                                                            <label for="value7{{$item->id}}">{{$item->value7}}</label>
                                                        @endif
                                                    </td>
                                                    <td class="table-break-line-small" @if($item->management)
                                                        @if($item->management->is_nonactive != 1) @if($item->management->value == 10)
                                                    style="background-color:#2dce89; color:white" @endif @endif @endif>
                                                        @if($item->value10)
                                                            <input id="value10{{$item->id}}" type="radio"
                                                                value="{{Crypt::encryptString(10)}}" name="radio_value_{{$item->id}}" onchange="document.getElementById('hidden_value_{{$item->id}}').value = this.value;"
                                                                class="@if($errors->any()) {{ $errors->has('year') ? 'is-invalid' : 'is-valid'}} @endif"
                                                                @if($item->management) @if($item->management->is_nonactive != 1)
                                                                    @if($item->management->value == 10) checked @else disabled @endif @else
                                                                disabled @endif @endif><br>
                                                            <label for="value10{{$item->id}}">{{$item->value10}}</label>
                                                        @endif
                                                    </td>
                                                    <td class="table-break-line-medium">
                                                        @if(!$item->management)
                                                            @if($item->document_need)
                                                                <h6>Upload/Link Dokumen<br><span
                                                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi salah
                                                                            satu</i></span>
                                                                </h6>

                                                                <input type="file" id="file_doc_{{$item->id}}" name="document"
                                                                    class="@if($errors->any()) {{ $errors->has('document') ? 'is-invalid' : ''}} @endif">
                                                                <h5 class="text-center fw-bolder mt-2">ATAU</h5>
                                                                <input type="text" id="doc_link_{{$item->id}}" name="document_link"
                                                                    class="form-control @if($errors->any()) {{ $errors->has('document_link') ? 'is-invalid' : ''}}
                                                                    @endif"
                                                                    placeholder="https://drive.google.com/file/d/xxxx">

                                                            @endif

                                                        @else
                                                            @if($item->management->is_nonactive == 1)
                                                                <span class="badge badge-danger">Dinonaktifkan</span>
                                                            @endif
                                                            @if($item->management->status == 1)
                                                                <span class="badge badge-info">Menunggu Validasi</span>
                                                            @elseif ($item->management->status == 2)
                                                                <span class="badge badge-success">Disetujui</span>
                                                            @else
                                                                <span class="badge badge-danger">Ditolak</span>
                                                            @endif
                                                            @if ($item->management->note)
                                                                <br>
                                                                <span class="font-weight-bold">Note:</span><br>
                                                                <div class="text-justify">
                                                                    {!! nl2br(e($item->management->note)) !!}
                                                                </div>
                                                            @endif
                                                        @endif
                                                    </td>

                                                    <td class="col-action-fixed text-center">
                                                        @if(!$item->management)
                                                            @if($subAssessment->assessment->is_open != 0)
                                                                <input type="hidden" name="i_id" value="{{Crypt::encryptString($item->id)}}" form="save{{$item->id}}">
                                                                <input type="hidden" name="sa_id" value="{{Crypt::encryptString($sa_id)}}" form="save{{$item->id}}">
                                                                <input type="hidden" name="tag" value="#row{{$item->id}}" form="save{{$item->id}}">
                                                                <a href="#" onclick="save{{ $item->id }}(event); return false;" class="btn btn-success mr-0"
                                                                    style="font-size: 10px!important;"><i class="fas fa-save"></i>
                                                                    Simpan</a><br>
                                                                <a href="javascript:void(0)" data-toggle="modal"
                                                                    data-target="#nonActive{{$item->id}}" class="btn btn-danger mr-0 mt-2"
                                                                    style="font-size: 10px!important;">
                                                                    <i class="fas fa-times"></i> Tidak Menerapkan</a>
                                                                <script>
                                                                    function save{{ $item->id }}(event) {
                                                                        if (event) event.preventDefault();

                                                                        // ── CAPTURE EVERYTHING BEFORE SWAL OPENS ──
                                                                        var selectedRadio = document.querySelector('input[name="radio_value_{{ $item->id }}"]:checked');
                                                                        if (!selectedRadio) {
                                                                            swal({
                                                                                title: "Opps!",
                                                                                text: "Harap pilih skala nilai terlebih dahulu!",
                                                                                icon: "error",
                                                                                button: "Ok",
                                                                            });
                                                                            return;
                                                                        }

                                                                        // Capture value NOW (before any possible DOM change)
                                                                        var capturedValue = selectedRadio.value;

                                                                        // Capture file NOW
                                                                        var capturedFile = null;
                                                                        var fileEl = document.getElementById('file_doc_{{ $item->id }}');
                                                                        if (fileEl && fileEl.files && fileEl.files.length > 0) {
                                                                            capturedFile = fileEl.files[0];
                                                                            if (capturedFile.size > 20 * 1024 * 1024) {
                                                                                swal({
                                                                                    title: "Ukuran File Terlalu Besar!",
                                                                                    text: "Maksimal ukuran file dokumen adalah 20 MB. File yang Anda pilih berukuran " + (capturedFile.size / (1024 * 1024)).toFixed(2) + " MB.",
                                                                                    icon: "error",
                                                                                    button: "Ok",
                                                                                });
                                                                                return;
                                                                            }
                                                                        }

                                                                        // Capture link NOW
                                                                        var capturedLink = '';
                                                                        var linkEl = document.getElementById('doc_link_{{ $item->id }}');
                                                                        if (linkEl) capturedLink = linkEl.value.trim();

                                                                        if (window.saveClusterListScrollPos) {
                                                                            window.saveClusterListScrollPos();
                                                                        }

                                                                        swal({
                                                                            title: "Apakah anda yakin?",
                                                                            text: "Akan menyimpan skala pada indikator {{ $cat->orders . '.' . ($item->subCategory ? $item->subCategory->orders : '') . '.' . $item->orders }}",
                                                                            icon: "warning",
                                                                            buttons: true,
                                                                            dangerMode: true,
                                                                        }).then(function(willDelete) {
                                                                            if (willDelete) {
                                                                                if (window.saveClusterListScrollPos) {
                                                                                    window.saveClusterListScrollPos();
                                                                                }
                                                                                // ── USE CAPTURED VALUES (not re-read from DOM) ──
                                                                                function sendSaveRequest(csrfToken, retried) {
                                                                                    var fd = new FormData();
                                                                                    fd.append('_token', csrfToken);
                                                                                    fd.append('value', capturedValue);
                                                                                    fd.append('i_id', '{{ Crypt::encryptString($item->id) }}');
                                                                                    fd.append('sa_id', '{{ Crypt::encryptString($sa_id) }}');
                                                                                    fd.append('tag', '#row{{ $item->id }}');
                                                                                    if (capturedFile) {
                                                                                        fd.append('document', capturedFile);
                                                                                    }
                                                                                    if (capturedLink) {
                                                                                        fd.append('document_link', capturedLink);
                                                                                    }
                                                                                    @if(request()->filled('search'))
                                                                                    fd.append('return_search', '{{ request("search") }}');
                                                                                    @endif
                                                                                    @if(request()->filled('status_filter'))
                                                                                    fd.append('return_status_filter', '{{ request("status_filter") }}');
                                                                                    @endif
                                                                                    return fetch('{{ route("admin.main.management.store") }}', {
                                                                                        method: 'POST',
                                                                                        body: fd,
                                                                                        credentials: 'same-origin',
                                                                                        headers: {
                                                                                            'X-Requested-With': 'XMLHttpRequest',
                                                                                            'Accept': 'application/json',
                                                                                            'X-CSRF-TOKEN': csrfToken
                                                                                        }
                                                                                    }).then(function(res) {
                                                                                        if (res.status === 419 && !retried && typeof window.refreshCsrfToken === 'function') {
                                                                                            return window.refreshCsrfToken().then(function(newToken) {
                                                                                                if (newToken) {
                                                                                                    return sendSaveRequest(newToken, true);
                                                                                                }
                                                                                                return res;
                                                                                            }).catch(function() {
                                                                                                return res;
                                                                                            });
                                                                                        }
                                                                                        return res;
                                                                                    });
                                                                                }

                                                                                var initialToken = (document.querySelector('meta[name="csrf-token"]') || {}).getAttribute
                                                                                    ? document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                                                                    : '{{ csrf_token() }}';

                                                                                sendSaveRequest(initialToken, false).then(function(res) {
                                                                                    return res.json().then(function(data) {
                                                                                        if (res.ok && data.success) {
                                                                                            swal({
                                                                                                title: "Berhasil!",
                                                                                                text: data.message || "Data berhasil tersimpan.",
                                                                                                icon: "success",
                                                                                                button: "Ok",
                                                                                            }).then(function() {
                                                                                                window.location.href = data.redirect || window.location.href;
                                                                                            });
                                                                                        } else if (res.status === 401) {
                                                                                            swal({
                                                                                                title: "Sesi Berakhir",
                                                                                                text: data.message || "Sesi login Anda telah berakhir. Silakan login kembali.",
                                                                                                icon: "warning",
                                                                                                button: "Login",
                                                                                            }).then(function() {
                                                                                                window.location.href = '{{ route("admin.login") }}';
                                                                                            });
                                                                                        } else if (res.status === 419) {
                                                                                            swal({
                                                                                                title: "Sesi Kedaluwarsa",
                                                                                                text: "Token keamanan halaman habis (atau ukuran file melebihi batas server). Halaman akan dimuat ulang.",
                                                                                                icon: "warning",
                                                                                                button: "Muat Ulang",
                                                                                            }).then(function() {
                                                                                                window.location.reload();
                                                                                            });
                                                                                        } else {
                                                                                            var errMsg = data.message || data.error || (data.errors ? Object.values(data.errors).flat().join("\n") : "Terjadi kesalahan (HTTP " + res.status + "). Coba lagi.");
                                                                                            swal({
                                                                                                title: "Opps!",
                                                                                                text: errMsg,
                                                                                                icon: "error",
                                                                                                button: "Ok",
                                                                                            });
                                                                                        }
                                                                                    }).catch(function() {
                                                                                        swal({
                                                                                            title: "Opps!",
                                                                                            text: "Gagal memproses respon server (" + res.status + ").",
                                                                                            icon: "error",
                                                                                            button: "Ok",
                                                                                        });
                                                                                    });
                                                                                }).catch(function() {
                                                                                    swal({
                                                                                        title: "Opps!",
                                                                                        text: "Terjadi kesalahan koneksi atau ukuran file melebihi batas. Silakan coba lagi.",
                                                                                        icon: "error",
                                                                                        button: "Ok",
                                                                                    });
                                                                                });
                                                                            } else {
                                                                                swal({
                                                                                    title: "Dibatalkan!",
                                                                                    text: "Penyimpanan data dibatalkan!",
                                                                                    icon: "success",
                                                                                    button: "Ok",
                                                                                });
                                                                            }
                                                                        });
                                                                    }
                                                                </script>
                                                            @else
                                                                <span class="badge badge-danger p-2" style="font-size: 13px;">CLOSED</span>
                                                            @endif
                                                            <br>
                                                        @else
                                                            @if($item->management->document)
                                                                @php
                                                                    $mgmtDocExt = strtolower(pathinfo($item->management->document, PATHINFO_EXTENSION));
                                                                    $mgmtPreviewUrl = route('admin.main.management.preview', Crypt::encryptString($item->management->id));
                                                                    $mgmtDownloadUrl = route('admin.main.management.download', Crypt::encryptString($item->management->id));
                                                                @endphp
                                                                <a href="#" class="btn btn-info mt-2 mr-0" data-toggle="modal"
                                                                    data-target="#docPreviewModal" data-preview-url="{{ $mgmtPreviewUrl }}"
                                                                    data-download-url="{{ $mgmtDownloadUrl }}"
                                                                    data-filename="{{ basename($item->management->document) }}"
                                                                    data-ext="{{ $mgmtDocExt }}">
                                                                    <i class="fas fa-eye"></i> Dokumen</a>
                                                                <br>
                                                            @endif
                                                            @if($item->management->document_link)
                                                                <a href="{{ $item->management->document_link }}" class="btn btn-info mt-2 mr-0"
                                                                    target="_blank"><i class="fas fa-file"></i>
                                                                    Link Dokumen</a>
                                                                <br>
                                                            @endif
                                                            @hasanyrole('SuperAdmin|Kabupaten')
                                                            @if($item->management->status == 1)
                                                                <a href="javascript:void(0)" class="btn btn-success mt-2 mr-0"
                                                                    onclick="validation{{ $item->management->id }}()">
                                                                    <i class="fas fa-check"></i> {{ __('Accept') }}
                                                                </a>
                                                                <script>
                                                                    function validation{{ $item->management->id }}() {
                                                                        var targetRowEl = document.getElementById('row{{ $item->id }}');
                                                                        if (window.saveClusterListScrollPos) {
                                                                            window.saveClusterListScrollPos(targetRowEl);
                                                                        }
                                                                        swal({
                                                                            title: "Are you sure?",
                                                                            text: "Indicator {{ $cat->orders . '.' . ($item->subCategory ? $item->subCategory->orders : '') . '.' . $item->orders }} will be accepted.",
                                                                            icon: "warning",
                                                                            buttons: true,
                                                                            dangerMode: true,
                                                                        }).then((willDelete) => {
                                                                            if (willDelete) {
                                                                                if (window.saveClusterListScrollPos) {
                                                                                    window.saveClusterListScrollPos(targetRowEl);
                                                                                }
                                                                                var f = document.createElement("form");
                                                                                f.setAttribute('method',"post");
                                                                                f.setAttribute('action',"{{ route('admin.main.management.validation', Crypt::encryptString($item->management->id)) }}");
                                                                                
                                                                                var i1 = document.createElement("input"); i1.setAttribute('type',"hidden"); i1.setAttribute('name',"_token"); i1.setAttribute('value',"{{ csrf_token() }}"); f.appendChild(i1);
                                                                                var i2 = document.createElement("input"); i2.setAttribute('type',"hidden"); i2.setAttribute('name',"_method"); i2.setAttribute('value',"PATCH"); f.appendChild(i2);
                                                                                var i3 = document.createElement("input"); i3.setAttribute('type',"hidden"); i3.setAttribute('name',"validation"); i3.setAttribute('value',"2"); f.appendChild(i3);
                                                                                var i4 = document.createElement("input"); i4.setAttribute('type',"hidden"); i4.setAttribute('name',"tag"); i4.setAttribute('value',"#row{{$item->id}}"); f.appendChild(i4);
                                                                                var i_sa = document.createElement("input"); i_sa.setAttribute('type',"hidden"); i_sa.setAttribute('name',"return_sa_id"); i_sa.setAttribute('value',"{{ Crypt::encryptString($sa_id) }}"); f.appendChild(i_sa);

                                                                                @if(request()->filled('search'))
                                                                                var i5 = document.createElement("input"); i5.setAttribute('type','hidden'); i5.setAttribute('name','return_search'); i5.setAttribute('value','{{ request("search") }}'); f.appendChild(i5);
                                                                                @endif
                                                                                @if(request()->filled('status_filter'))
                                                                                var i6 = document.createElement("input"); i6.setAttribute('type','hidden'); i6.setAttribute('name','return_status_filter'); i6.setAttribute('value','{{ request("status_filter") }}'); f.appendChild(i6);
                                                                                @endif

                                                                                document.body.appendChild(f);
                                                                                f.submit();
                                                                            } else {
                                                                                swal({
                                                                                    title: "Nothing Change!",
                                                                                    text: "Data still the same!",
                                                                                    icon: "success",
                                                                                    button: "Ok",
                                                                                });
                                                                            }
                                                                        });
                                                                    }
                                                                </script>
                                                                <br>
                                                                <a href="javascript:void(0)" data-toggle="modal" data-target="#reject{{$item->management->id}}"
                                                                    class="btn btn-info mt-2 mr-0"><i class="fas fa-times"></i>
                                                                    Reject</a>
                                                                <br>
                                                            @endif

                                                            @endhasanyrole
                                                            @if($item->management->status == 2 && !auth()->user()->hasAnyRole(['SuperAdmin', 'Kabupaten']))
                                                                <span class="badge badge-success mt-2 py-2 px-3 d-inline-block font-weight-bold" style="font-size: 11px;">
                                                                    <i class="fas fa-lock mr-1"></i> Tervalidasi
                                                                </span>
                                                            @elseif($subAssessment->assessment->is_open != 0)
                                                                <a onclick="hapus{{ $item->management->id }}()"
                                                                    class="btn btn-danger mt-2 text-white"><i class="fas fa-trash-alt"></i>
                                                                    Delete</a>
                                                                <script>
                                                                    function hapus{{ $item->management->id }}() {
                                                                        swal({
                                                                            title: "Apakah anda yakin?",
                                                                            text: "akan menghapus input {{ $cat->orders . '.' . ($item->subCategory ? $item->subCategory->orders : '') . '.' . $item->orders }}",
                                                                            icon: "warning",
                                                                            buttons: true,
                                                                            dangerMode: true,
                                                                        }).then((willDelete) => {
                                                                            if (willDelete) {
                                                                                window.saveClusterListScrollPos(document.getElementById('row{{ $item->id }}'));
                                                                                window.location.href = "{{ route('admin.main.management.delete', Crypt::encryptString($item->management->id)) }}{{ $clusterListQuery ? '?' . $clusterListQuery : '' }}"
                                                                            } else {
                                                                                swal({
                                                                                    title: "Dibatalkan!",
                                                                                    text: "Hapus data dibatalkan!",
                                                                                    icon: "success",
                                                                                    button: "Ok",
                                                                                });
                                                                            }
                                                                        });
                                                                    }
                                                                </script>
                                                            @endif
                                                        @endif
                                                    </td>
                                                </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                            @foreach ($data->where('c_id', $cat->id) as $item)
                                            <div class="modal fade text-left" id="nonActive{{$item->id}}" tabindex="-1" role="dialog"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                Non Aktifkan {{ $item->name }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <form action="{{route('admin.main.management.non_active')}}" method="post"
                                                            enctype="multipart/form-data">
                                                            <input type="hidden" name="i_id" value="{{$item->id}}">
                                                            <input type="hidden" name="i_id" value="{{$item->id}}">
                                                            <input type="hidden" name="value" value="10">
                                                            <input type="hidden" name="tag" value="#row{{$item->id}}">
                                                            <input type="hidden" name="sa_id" value="{{$sa_id}}">
                                                            <input type="hidden" name="return_sa_id" value="{{ Crypt::encryptString($sa_id) }}">
                                                            <input type="hidden" name="document_need"
                                                                value="{{$item->document_need ?? 1}}">
                                                            @csrf
                                                @include('admin.dinkes.main._cluster_list_return_fields')
                                                            <div class="modal-body">
                                                                <h5 class="text-justify">
                                                                    Dinas kesehatan akan melakukan validasi apakah memang benar
                                                                    puskesmas tidak menerapkan indikator ini. Indikator yang
                                                                    dinonaktifkan tidak akan mempengaruhi perhitungan akhir.
                                                                </h5>
                                                                <div class="form-group">
                                                                    <label class="form-control-label">Dokumen Pendukung
                                                                        <span class="font-weight-normal" style="font-size: 12px;">(Maks
                                                                            20MB, Format pdf, excel, word, jpg, png)</span>
                                                                        <span style="font-size: 8px; font-weight:normal;"><i> *Wajib
                                                                                Diisi</i></span></label>
                                                                    <input type="file" name="document"
                                                                        class="form-control form-control-alternative  @if($errors->any()) {{ $errors->has('document') ? 'is-invalid' : ''}} @endif">
                                                                    @error('document')
                                                                        <small class="text-danger">
                                                                            {{ $errors->first('document') }}
                                                                        </small>
                                                                    @enderror
                                                                    <h4 class="text-center fw-bolder mt-2">ATAU</h4>
                                                                    <label class="form-control-label">Link/URL Dokumen
                                                                        Pendukung
                                                                        <span style="font-size: 8px; font-weight:normal;"><i> *Wajib
                                                                                Diisi salah satu</i></span></label>
                                                                    <input type="text" name="document_link"
                                                                        class="form-control @if($errors->any()) {{ $errors->has('document_link') ? 'is-invalid' : ''}} @endif"
                                                                        placeholder="https://drive.google.com/file/d/xxxx">
                                                                    <span class="font-weight-normal" style="font-size: 12px;">Pastikan
                                                                        link yang anda masukkan dapat diakses oleh orang lain (sudah
                                                                        diberi akses)</span>
                                                                    @error('document_link')
                                                                        <small class="text-danger">
                                                                            {{ $errors->first('document_link') }}
                                                                        </small>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">Tutup
                                                                </button>
                                                                <button type="submit" class="btn btn-success">Simpan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            @if($item->management)
                                                <div class="modal fade text-left" id="reject{{$item->management->id}}" tabindex="-1"
                                                    role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">
                                                                    Reject
                                                                    {{ $cat->orders . '.' . ($item->subCategory ? $item->subCategory->orders : '') . '.' . $item->orders }}
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form
                                                                action="{{route('admin.main.management.validation', Crypt::encryptString($item->management->id))}}"
                                                                method="post">
                                                                @csrf
                                                @include('admin.dinkes.main._cluster_list_return_fields')
                                                                @method('patch')
                                                                <input type="hidden" name="validation" value=3>
                                                                <input type="hidden" name="tag" value="#row{{$item->id}}">
                                                                <input type="hidden" name="return_sa_id" value="{{ Crypt::encryptString($sa_id) }}">
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label class="form-control-label">Note <span
                                                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib
                                                                                    Diisi</i></span></label>
                                                                        <textarea name="note" id="" cols="30" rows="10"
                                                                            class="form-control " required></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal">Tutup
                                                                    </button>
                                                                    <button type="submit" class="btn btn-info">Reject</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @endforeach
                                {{-- <div class="card-footer py-4">
                                    <div class="pagination justify-content-end mb-0">
                                        {{ $data->links('pagination::bootstrap-4') }}
                                    </div>
                                </div> --}}
                            </div>{{-- end table-responsive --}}
                            </div>{{-- end .collapse --}}
                        </div>{{-- end .card --}}
                    </div>{{-- end .col-xl-12 --}}

                @endif
            @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Document Preview Modal ===== --}}
    <div class="modal fade" id="docPreviewModal" tabindex="-1" role="dialog" aria-labelledby="docPreviewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document" style="max-width:95vw;">
            <div class="modal-content">
                <div class="modal-header" style="display:flex; align-items:center; padding:12px 1rem;">
                    <div style="flex:1;"></div>
                    <h5 class="modal-title text-center" id="docPreviewModalLabel"
                        style="flex:0 0 auto; font-size:1.2rem; font-weight:600;">
                        <i class="fas fa-file-alt mr-2" style="font-size:1.05rem;"></i>Preview Dokumen Pendukung
                    </h5>
                    <div style="flex:1; display:flex; justify-content:flex-end; align-items:center;">
                        <button type="button" class="close m-0" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-0" id="docPreviewBody" style="min-height:75vh; max-height:75vh; overflow-y:auto;">
                    <div class="text-center py-5">
                        <i class="fas fa-spinner fa-spin fa-2x text-muted"></i>
                        <p class="mt-2 text-muted">Memuat dokumen...</p>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <div class="d-flex align-items-center w-100" style="min-width:0;">
                        <div style="flex:1 1 0; min-width:0; overflow:hidden;">
                            <small class="text-muted d-block text-truncate" id="docPreviewFilename"></small>
                        </div>
                        <div class="flex-shrink-0 ml-2">
                            <a href="#" id="docPreviewDownloadBtn" class="btn btn-primary mr-1"
                                style="font-size:0.95rem;padding:8px 18px;" target="_blank">
                                <i class="fas fa-download mr-1"></i>Download Dokumen
                            </a>
                            <button type="button" class="btn btn-secondary" style="font-size:0.95rem;padding:8px 18px;"
                                data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- ===== END Document Preview Modal ===== --}}

    @include('admin.dinkes.main._cluster_list_back_to_top')
@endsection

@push('js')
    {{-- Libraries for Office file preview (client-side, no server needed) --}}
    <script src="https://cdn.jsdelivr.net/npm/mammoth@1.6.0/mammoth.browser.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        // ── Toggle Expand / Collapse Nama Indikator ──
        function toggleIndName(id, btn) {
            var el = document.getElementById(id);
            var $btn = $(btn);
            if (!el) return;
            if (el.classList.contains('expanded')) {
                el.classList.remove('expanded');
                $btn.html('<i class="fas fa-chevron-down" style="font-size:0.65rem;"></i> Lihat selengkapnya');
            } else {
                el.classList.add('expanded');
                $btn.html('<i class="fas fa-chevron-up" style="font-size:0.65rem;"></i> Tutup');
            }
        }
        // Collapse toggle text/icon update for Klaster 1
        $(document).ready(function () {
            $('[id^="mgmt-indicators-"]').each(function () {
                var collapseEl = $(this);
                var catId = this.id.replace('mgmt-indicators-', '');
                var $strip  = $('#mgmt-toggle-strip-' + catId);
                var $textEl = $('#mgmt-toggle-text-' + catId);
                var $icon1  = $('#mgmt-toggle-icon-' + catId);
                var $icon2  = $('#mgmt-toggle-icon2-' + catId);
                var countMatch = $textEl.text().match(/\d+/);
                collapseEl.data('ind-count', countMatch ? countMatch[0] : '');

                collapseEl.on('show.bs.collapse', function () {
                    $strip.addClass('is-open');
                    $icon1.css('transform', 'rotate(180deg)');
                    $icon2.css('transform', 'rotate(180deg)');
                    $textEl.text('Sembunyikan Indikator');
                });
                collapseEl.on('hide.bs.collapse', function () {
                    $strip.removeClass('is-open');
                    $icon1.css('transform', 'rotate(0deg)');
                    $icon2.css('transform', 'rotate(0deg)');
                    $textEl.text('Tampilkan ' + collapseEl.data('ind-count') + ' Indikator');
                });
            });
        });

        // ===== Document Preview Modal Logic =====
        var LOADING_HTML = '<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-muted"></i><p class="mt-2 text-muted">Memuat dokumen...</p></div>';
        var NOT_FOUND_HTML = '<div class="text-center py-5">'
            + '<i class="fas fa-exclamation-triangle fa-3x text-warning mb-3 d-block"></i>'
            + '<h5 class="text-muted">Dokumen belum tersedia di local storage ini.</h5>'
            + '<p class="text-muted">File mungkin belum diunggah atau telah dihapus.</p>'
            + '</div>';

        function handleImgError(el) {
            el.parentElement.innerHTML = NOT_FOUND_HTML;
        }

        function renderDocPreview(ext, previewUrl) {
            if (ext === 'pdf') {
                // PDF: gunakan lebar A4-portrait (820px), tidak melebar penuh
                var pdfW = Math.min(820, window.innerWidth * 0.92);
                $('#docPreviewModal .modal-dialog').css('max-width', pdfW + 'px');
                $('#docPreviewBody').css({ 'min-height': '75vh', 'max-height': '75vh', 'overflow': 'hidden' });
                $('#docPreviewBody').html(LOADING_HTML);
                fetch(previewUrl)
                    .then(function (res) { return res.blob(); })
                    .then(function (blob) {
                        var blobUrl = URL.createObjectURL(blob);
                        $('#docPreviewBody').html('<embed src="' + blobUrl + '#toolbar=0" type="application/pdf" width="100%" height="100%" style="height:75vh; border:none; display:block;" />');
                    })
                    .catch(function () {
                        $('#docPreviewBody').html(NOT_FOUND_HTML);
                    });

            } else if (ext === 'jpg' || ext === 'jpeg' || ext === 'png') {
                var testImg = new Image();
                testImg.onload = function () {
                    var ratio = testImg.naturalWidth / testImg.naturalHeight;
                    var maxH = window.innerHeight * 0.72;
                    var maxW = window.innerWidth * 0.92;
                    var dispH = (ratio > maxW / maxH) ? maxW / ratio : Math.min(testImg.naturalHeight, maxH);
                    var dispW = dispH * ratio;
                    var mW = Math.min(dispW + 64, maxW);
                    $('#docPreviewModal .modal-dialog').css('max-width', mW + 'px');
                    $('#docPreviewBody').css({ 'min-height': (dispH + 32) + 'px', 'max-height': (dispH + 48) + 'px' });
                    $('#docPreviewBody').html('<div class="text-center p-3 bg-light" style="height:' + (dispH + 32) + 'px;display:flex;align-items:center;justify-content:center;"><img src="' + previewUrl + '" class="rounded shadow" style="max-height:' + dispH + 'px;max-width:100%;object-fit:contain;" onerror="handleImgError(this)" /></div>');
                };
                testImg.onerror = function () { $('#docPreviewBody').html(NOT_FOUND_HTML); };
                testImg.src = previewUrl;

            } else if (ext === 'docx') {
                $('#docPreviewBody').html(LOADING_HTML);
                fetch(previewUrl)
                    .then(function (r) { return r.arrayBuffer(); })
                    .then(function (buffer) {
                        mammoth.convertToHtml({ arrayBuffer: buffer }, { styleMap: ["p[style-name='Heading 1'] => h1:fresh", "p[style-name='Heading 2'] => h2:fresh", "p[style-name='Heading 3'] => h3:fresh", "p[style-name='Title'] => h1:fresh", "b => strong", "i => em"] })
                            .then(function (result) {
                                var html = result.value || '<p>Dokumen kosong.</p>';
                                $('#docPreviewBody').html('<div style="overflow-y:auto;max-height:75vh;background:#e0e0e0;padding:20px 0;"><div style="max-width:820px;margin:0 auto;background:#fff;padding:56px 72px;box-shadow:0 2px 12px rgba(0,0,0,0.2);"><style>#dxC{font-family:"Times New Roman",serif;font-size:12pt;color:#000}#dxC h1{font-size:18pt;font-weight:bold;margin:0 0 12px}#dxC h2{font-size:15pt;font-weight:bold;margin:12px 0 8px}#dxC h3{font-size:13pt;font-weight:bold;margin:10px 0 6px}#dxC p{margin:0 0 10px;line-height:1.8;text-align:justify}#dxC strong{font-weight:bold}#dxC em{font-style:italic}#dxC table{width:100%;border-collapse:collapse;margin-bottom:12px}#dxC td,#dxC th{border:1px solid #aaa;padding:5px 8px;font-size:11pt}#dxC img{max-width:100%}#dxC ul,#dxC ol{margin:0 0 10px 24px}#dxC li{margin-bottom:4px;line-height:1.6}</style><div id="dxC">' + html + '</div></div></div>');
                            })
                            .catch(function () { $('#docPreviewBody').html(NOT_FOUND_HTML); });
                    })
                    .catch(function () { $('#docPreviewBody').html(NOT_FOUND_HTML); });

            } else if (ext === 'xlsx' || ext === 'xls') {
                $('#docPreviewBody').html(LOADING_HTML);
                fetch(previewUrl)
                    .then(function (r) { return r.arrayBuffer(); })
                    .then(function (buffer) {
                        try {
                            var data = new Uint8Array(buffer);
                            var workbook = XLSX.read(data, { type: 'array' });
                            var sheetName = workbook.SheetNames[0];
                            var sheet = workbook.Sheets[sheetName];
                            var tableHtml = XLSX.utils.sheet_to_html(sheet, { editable: false });
                            $('#docPreviewBody').html(
                                '<div style="overflow:auto; max-height:75vh;">'
                                + '<div class="px-3 pt-2 pb-1 bg-light border-bottom"><small class="text-muted"><i class="fas fa-table mr-1"></i>Sheet: <strong>' + sheetName + '</strong></small></div>'
                                + '<div class="p-2" style="overflow-x:auto;">' + tableHtml + '</div>'
                                + '</div>'
                            );
                            $('#docPreviewBody table').addClass('table table-bordered table-sm').css('font-size', '11px');
                        } catch (e) {
                            $('#docPreviewBody').html(NOT_FOUND_HTML);
                        }
                    })
                    .catch(function () { $('#docPreviewBody').html(NOT_FOUND_HTML); });

            } else if (ext === 'doc') {
                $('#docPreviewBody').html(
                    '<div class="text-center py-5">'
                    + '<i class="fas fa-file-word fa-3x text-primary mb-3 d-block"></i>'
                    + '<h5>Format .doc (Word 97-2003) tidak mendukung preview langsung.</h5>'
                    + '<p class="text-muted">Gunakan tombol <strong>Download Dokumen</strong> untuk membuka file.</p>'
                    + '</div>'
                );
            } else {
                $('#docPreviewBody').html(
                    '<div class="text-center py-5">'
                    + '<i class="fas fa-file fa-3x text-muted mb-3 d-block"></i>'
                    + '<h5>Preview tidak tersedia untuk format ini</h5>'
                    + '<p class="text-muted">Gunakan tombol Download Dokumen di bawah.</p>'
                    + '</div>'
                );
            }
        }

        $('#docPreviewModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var previewUrl = button.data('preview-url');
            var downloadUrl = button.data('download-url');
            var filename = button.data('filename');
            var ext = String(button.data('ext')).toLowerCase();

            $('#docPreviewFilename').text(filename);
            $('#docPreviewDownloadBtn').attr('href', downloadUrl).removeClass('disabled').removeAttr('aria-disabled');
            $('#docPreviewBody').html(LOADING_HTML);

            fetch(previewUrl, { method: 'HEAD' })
                .then(function (response) {
                    if (response.ok) {
                        renderDocPreview(ext, previewUrl);
                    } else {
                        // File tidak ditemukan: tampilkan modal portrait sempit
                        $('#docPreviewModal .modal-dialog').css('max-width', '420px');
                        $('#docPreviewBody').css({ 'min-height': 'auto', 'max-height': '75vh' });
                        $('#docPreviewBody').html(NOT_FOUND_HTML);
                        $('#docPreviewDownloadBtn').addClass('disabled').attr('aria-disabled', 'true');
                    }
                })
                .catch(function () {
                    renderDocPreview(ext, previewUrl);
                });
        });

        $('#docPreviewModal').on('hidden.bs.modal', function () {
            $('#docPreviewModal .modal-dialog').css('max-width', '95vw');
            $('#docPreviewBody').css({ 'min-height': '75vh', 'max-height': '75vh' });
            $('#docPreviewBody').html(LOADING_HTML);
            $('#docPreviewDownloadBtn').attr('href', '#').removeClass('disabled').removeAttr('aria-disabled');
            $('#docPreviewFilename').text('');
        });

        @include('admin.dinkes.main._cluster_list_scroll_script')
    </script>
    <script>
        @include('admin.dinkes.main._cluster_list_filter_ajax_script')
    </script>
@endpush