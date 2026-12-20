@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <style>
        .perizinan-metric-cell {
            min-width: 245px;
            text-align: left !important;
        }
        .perizinan-metric-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 4px;
            font-size: 0.82rem;
        }
        .perizinan-metric-row:last-child {
            margin-bottom: 0;
        }
        .perizinan-metric-label {
            color: #475569;
            white-space: nowrap;
        }
        .perizinan-metric-val {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
            text-align: right;
        }
        .perizinan-metric-val .badge,
        .badge-kelompok-wrap {
            white-space: normal !important;
            text-align: center;
            line-height: 1.3;
        }

        @media (max-width: 767.98px) {
            .perizinan-list-card .table-responsive {
                overflow-x: visible !important;
            }
            .perizinan-list-card #book-table,
            .perizinan-list-card #book-table tbody,
            .perizinan-list-card #book-table tr,
            .perizinan-list-card #book-table td,
            .perizinan-list-card #book-table th {
                display: block;
                width: 100% !important;
            }
            .perizinan-list-card #book-table thead {
                display: none !important;
            }
            .perizinan-list-card #book-table tbody {
                padding: 0 0.75rem 0.75rem 0.75rem;
            }
            .perizinan-list-card #book-table tbody tr {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                margin-bottom: 0.9rem;
                padding: 0.9rem;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
                text-align: left !important;
            }
            .perizinan-list-card #book-table tbody tr > th,
            .perizinan-list-card #book-table tbody tr > td {
                padding: 0.45rem 0 !important;
                border: none !important;
                min-width: 0 !important;
            }
            .perizinan-list-card #book-table tbody tr > th {
                border-bottom: 1px solid #f1f5f9 !important;
                padding-bottom: 0.65rem !important;
                margin-bottom: 0.4rem;
            }
            .perizinan-list-card #book-table tbody td.td-mobile-status {
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-bottom: 1px dashed #e2e8f0 !important;
                padding-bottom: 0.55rem !important;
                margin-bottom: 0.25rem;
            }
            .perizinan-list-card #book-table tbody td.td-mobile-status::before {
                content: "Status Pengisian";
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #64748b;
            }
            .perizinan-list-card #book-table tbody td.td-mobile-section::before {
                content: attr(data-label);
                display: block;
                font-size: 0.72rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                color: #0284c7;
                margin-bottom: 0.35rem;
            }
            .perizinan-list-card #book-table tbody td.td-mobile-section {
                background: #f8fafc;
                border-radius: 10px;
                padding: 0.65rem 0.75rem !important;
                margin-bottom: 0.5rem;
            }
            .perizinan-list-card #book-table tbody td.td-mobile-action {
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
                            <div class="col-12 col-lg-8">
                                <!-- <a href="" class="btn btn-sm btn-primary">See all</a> -->
                                <form action="" method="get">
                                    <div class="row">
                                        <div class="col-12 col-sm-8 mb-2 mb-sm-0">
                                            <input class="form-control" id="search" value="{{ request('search') }}"
                                                   placeholder="Search by Puskesmas Name or ID Lembar Kerja"
                                                   name="search" type="text"/>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <button type="submit" class="btn btn-warning btn-block">
                                                Search
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 order-xl-2 mb-5 mb-xl-0 mt-3">
                <div class="card card-profile shadow perizinan-list-card">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h3 class="mb-0">List</h3><small class="mb-0">Hasil Penilaian</small>
                            </div>
                            <div class="col-6 text-right">
                                @hasanyrole('SuperAdmin|Kabupaten')
                                    <a href="" class="btn btn-sm btn-primary" data-toggle="modal"
                                       data-target="#create">+Lembar Kerja</a>
                                @endhasanyrole
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush" id="book-table">
                            <thead class="thead-light text-center">
                            <tr>
                                <th scope="col" class="text-left">ID-TH Lembar Kerja - <br>Puskesmas - <br>Daerah</th>
                                <th scope="col">Status <br> Pengisian</th>
                                <th scope="col">Tervalidasi</th>
                                <th scope="col">Self Assessment</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                            @include('admin.dinkes.main.perizinan.help_index_performance')
                            @include('admin.dinkes.main.perizinan.help_index_management')
                            @include('admin.dinkes.main.perizinan.help_index_puskesmas')
                            @foreach ($data as $key => $item)
                                <tr class="text-center">
                                    <th scope="row" class="text-left">
                                        <b>{{$item->type == 1 ? 'Laporan Triwulan 1' : 'Laporan Triwulan 2' }}</b><br>
                                        ID {{$item->id}} - Tahun {{$item->year}}<br>
                                        {{ $item->admins->code }} <br>
                                        {{ $item->admins->name }} <br>
                                        <span class="font-weight-normal">{{ $item->admins->region->name }}</span>
                                    </th>
                                    <td class="td-mobile-status">
                                        @if($item->is_open == 1)
                                            <span class="badge badge-success p-2" style="font-size: 13px;">OPEN</span>
                                        @else
                                            <span class="badge badge-danger p-2" style="font-size: 13px;">CLOSED</span>
                                        @endif
                                    </td>
                                    @php
                                        $result = 4;
                                    @endphp
                                    <td class="perizinan-metric-cell td-mobile-section" data-label="Tervalidasi">
                                        <div class="perizinan-metric-row">
                                            <span class="perizinan-metric-label">
                                                Nilai Cakupan Kegiatan <a href="#modal-performance" data-toggle="modal"
                                                                          data-target="#modal-performance"
                                                                          class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="perizinan-metric-val">
                                                    @php
                                                        $temp_penilaian = 0;
                                                        $temp_penilaian_sa = 0;
                                                        $nilai_sa = null;
                                                    @endphp
                                                    @php
                                                        $waiting_to_verified_penilaian = false;
                                                    @endphp
                                                    @if($item->subAssessment->isNotEmpty())
                                                        @foreach ($item->subAssessment as $i)
                                                            @if($i->name != 'MANAGEMENT')
                                                                @if($i->performance)
                                                                    @foreach ($i->performance as $p)
                                                                        @if($p->status == 1)
                                                                            @php
                                                                                $waiting_to_verified_penilaian = true;
                                                                            @endphp
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                                {{--                                                                @if($i->status == 1)--}}
                                                                {{ $i->sub_total_result }}%
                                                                @if($i->sub_total_result >= 91)
                                                                    @php
                                                                        $temp_penilaian = 1;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-success ml-1">Baik</span>
                                                                @elseif($i->sub_total_result >= 81 || $i->sub_total_result >= 90)
                                                                    @php
                                                                        $temp_penilaian = 2;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-warning ml-1">Sedang</span>
                                                                @else
                                                                    @php
                                                                        $temp_penilaian = 3;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-danger ml-1">Kurang</span>
                                                                @endif
                                                                {{--                                                                @else--}}
                                                                {{--                                                                    <span--}}
                                                                {{--                                                                        class="badge badge-warning ml-1">Belum Selesai</span>--}}
                                                                {{--                                                                @endif--}}
                                                                {{--                                                                @if($i->status_sa == 1)--}}
                                                                @php
                                                                    $nilai_sa = $i->sub_total_sa;
                                                                @endphp
                                                                @if($i->sub_total_sa >= 91)
                                                                    @php
                                                                        $temp_penilaian_sa = 1;
                                                                    @endphp
                                                                @elseif($i->sub_total_sa >= 81 || $i->sub_total_sa >= 90)
                                                                    @php
                                                                        $temp_penilaian_sa = 2;
                                                                    @endphp
                                                                @else
                                                                    @php
                                                                        $temp_penilaian_sa = 3;
                                                                    @endphp
                                                                @endif
                                                                {{--                                                                @endif--}}

                                                            @endif
                                                        @endforeach
                                                    @endif
                                            </span>
                                        </div>
                                        <div class="perizinan-metric-row">
                                            <span class="perizinan-metric-label">
                                                Nilai Management <a href="#modal-management"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-management"
                                                                    class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="perizinan-metric-val">
                                                    @php
                                                        $temp_management = 0;
                                                        $temp_management_sa = 0;
                                                        $nilai_management_sa = null;
                                                    @endphp
                                                    @php
                                                        $waiting_to_verified_management = false;
                                                    @endphp
                                                    @if($item->subAssessment->isNotEmpty())
                                                        @foreach ($item->subAssessment as $i)
                                                            @if($i->name == 'MANAGEMENT')
                                                                @if($i->management)
                                                                    @foreach ($i->management as $m)
                                                                        @if($m->status == 1)
                                                                            @php
                                                                                $waiting_to_verified_management = true;
                                                                            @endphp
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                                {{--                                                                @if($i->status == 1)--}}
                                                                {{ $i->sub_total_result }}
                                                                @if($i->sub_total_result >= 8.5)
                                                                    @php
                                                                        $temp_management = 1;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-success ml-1">Baik</span>
                                                                @elseif($i->sub_total_result >= 5.5 || $i->sub_total_result >= 8.4)
                                                                    @php
                                                                        $temp_management = 2;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-warning ml-1">Sedang</span>
                                                                @else
                                                                    @php
                                                                        $temp_management = 3;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-danger ml-1">Kurang</span>
                                                                @endif
                                                                {{--                                                                @else--}}
                                                                {{--                                                                    <span--}}
                                                                {{--                                                                        class="badge badge-warning ml-1">Belum Selesai</span>--}}
                                                                {{--                                                                @endif--}}
                                                                {{--                                                                @if($i->status_sa == 1)--}}
                                                                @php
                                                                    $nilai_management_sa = $i->sub_total_sa;
                                                                @endphp
                                                                @if($i->sub_total_sa >= 8.5)
                                                                    @php
                                                                        $temp_management_sa = 1;
                                                                    @endphp
                                                                @elseif($i->sub_total_sa >= 5.5 || $i->sub_total_sa >= 8.4)
                                                                    @php
                                                                        $temp_management_sa = 2;
                                                                    @endphp
                                                                @else
                                                                    @php
                                                                        $temp_management_sa = 3;
                                                                    @endphp
                                                                @endif
                                                                {{--                                                                @endif--}}

                                                            @endif
                                                        @endforeach
                                                    @endif
                                            </span>
                                        </div>
                                        <div class="perizinan-metric-row">
                                            <span class="perizinan-metric-label">
                                                Kelompok Puskesmas <a href="#modal-puskesmas"
                                                                      data-toggle="modal"
                                                                      data-target="#modal-puskesmas"
                                                                      class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="perizinan-metric-val">
                                                    @php
                                                        $highest = max($temp_penilaian, $temp_management);
                                                        if($temp_penilaian == 0 || $temp_management == 0){
                                                            echo '<span class="badge badge-warning badge-kelompok-wrap">Belum Selesai</span>';
                                                        }else{
                                                            if($highest == 1){
                                                                echo '<span class="badge badge-success badge-kelompok-wrap">Puskesmas Kelompok 1: Baik</span>';
                                                            }elseif($highest == 2){
                                                                echo '<span class="badge badge-warning badge-kelompok-wrap">Puskesmas Kelompok 2: Cukup</span>';
                                                            }elseif($highest == 3){
                                                                echo '<span class="badge badge-danger badge-kelompok-wrap">Puskesmas Kelompok 3: Kurang</span>';
                                                            }else{
                                                                echo '<span class="badge badge-warning badge-kelompok-wrap">Belum Selesai</span>';
                                                            }
                                                        }
                                                    @endphp
                                            </span>
                                        </div>
                                        @hasanyrole('SuperAdmin|Kabupaten')
                                        @if($waiting_to_verified_management || $waiting_to_verified_penilaian)
                                            <span class="badge badge-danger mt-1">Butuh Validasi segera</span>
                                        @endif
                                        @endhasanyrole
                                    </td>
                                    <td class="perizinan-metric-cell td-mobile-section" data-label="Self Assessment">
                                        <div class="perizinan-metric-row">
                                            <span class="perizinan-metric-label">
                                                Nilai Cakupan Kegiatan <a href="#modal-performance" data-toggle="modal"
                                                                          data-target="#modal-performance"
                                                                          class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="perizinan-metric-val">
                                                    {{--                                                    @if($nilai_sa)--}}
                                                    {{ $nilai_sa }}%
                                                    @if($temp_penilaian_sa == 1)
                                                        <span class="badge badge-success ml-1">Baik</span>
                                                    @elseif($temp_penilaian_sa == 2)
                                                        <span class="badge badge-warning ml-1">Sedang</span>
                                                    @else
                                                        <span class="badge badge-danger ml-1">Kurang</span>
                                                    @endif
                                                    {{--                                                    @else--}}
                                                    {{--                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>--}}
                                                    {{--                                                    @endif--}}
                                            </span>
                                        </div>
                                        <div class="perizinan-metric-row">
                                            <span class="perizinan-metric-label">
                                                Nilai Management <a href="#modal-management"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-management"
                                                                    class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="perizinan-metric-val">
                                                    {{--                                                    @if($nilai_management_sa)--}}
                                                    {{ $nilai_management_sa }}
                                                    @if($temp_management_sa == 1)
                                                        <span class="badge badge-success ml-1">Baik</span>
                                                    @elseif($temp_management_sa == 2)
                                                        <span class="badge badge-warning ml-1">Sedang</span>
                                                    @else
                                                        <span class="badge badge-danger ml-1">Kurang</span>
                                                    @endif
                                                    {{--                                                    @else--}}
                                                    {{--                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>--}}
                                                    {{--                                                    @endif--}}
                                            </span>
                                        </div>
                                        <div class="perizinan-metric-row">
                                            <span class="perizinan-metric-label">
                                                Kelompok Puskesmas <a href="#modal-puskesmas"
                                                                      data-toggle="modal"
                                                                      data-target="#modal-puskesmas"
                                                                      class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="perizinan-metric-val">
                                                    @php
                                                        $highest_sa = max($temp_penilaian_sa, $temp_management_sa);
                                                        if($temp_penilaian_sa == 0 || $temp_management_sa == 0){
                                                            echo '<span class="badge badge-warning badge-kelompok-wrap">Belum Selesai</span>';
                                                        }else{
                                                            if($highest_sa == 1){
                                                                echo '<span class="badge badge-success badge-kelompok-wrap">Puskesmas Kelompok 1: Baik</span>';
                                                            }elseif($highest_sa == 2){
                                                                echo '<span class="badge badge-warning badge-kelompok-wrap">Puskesmas Kelompok 2: Cukup</span>';
                                                            }elseif($highest_sa == 3){
                                                                echo '<span class="badge badge-danger badge-kelompok-wrap">Puskesmas Kelompok 3: Kurang</span>';
                                                            }else{
                                                                echo '<span class="badge badge-warning badge-kelompok-wrap">Belum Selesai</span>';
                                                            }
                                                        }
                                                    @endphp
                                            </span>
                                        </div>
                                    </td>
                                    <td class="td-mobile-action">
                                        <div class="d-flex d-md-none align-items-center" style="gap: 8px;">
                                            <a href="{{route('admin.main.sub_assessment.index',Crypt::encryptString($item->id))}}?source=perizinan"
                                               class="btn btn-sm btn-success flex-fill">
                                                <i class="fas fa-eye mr-1"></i> Input Penilaian
                                            </a>
                                            <div class="dropdown">
                                                <a class="btn btn-sm btn-outline-secondary" href="#"
                                                   role="button"
                                                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                   data-boundary="viewport">
                                                    <i class="fas fa-ellipsis-v"></i> Lainnya
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                    @if($temp_penilaian != 0 && $temp_management != 0)
                                                        <a href="{{route('admin.main.perizinan.report',Crypt::encryptString($item->id))}}"
                                                           class="dropdown-item"><i class="fas fa-file"></i>
                                                            Report</a>
                                                    @else
                                                        <a href="" class="dropdown-item text-muted"><i class="fas fa-file"></i>
                                                            Report</a>
                                                    @endif
                                                    @hasanyrole('SuperAdmin|Kabupaten')
                                                    @if($item->is_open == 1)
                                                        <a href="{{route('admin.main.perizinan.status',Crypt::encryptString($item->id))}}"
                                                           class="dropdown-item"><i class="fas fa-edit"></i>
                                                            Close Penginputan</a>
                                                    @else
                                                        <a href="{{route('admin.main.perizinan.status',Crypt::encryptString($item->id))}}"
                                                           class="dropdown-item"><i class="fas fa-edit"></i>
                                                            Open Penginputan</a>
                                                    @endif
                                                    @endhasanyrole
                                                </div>
                                            </div>
                                        </div>
                                        <div class="dropdown d-none d-md-inline-block">
                                            <a class="btn btn-sm btn-icon-only text-white bg-success" href="#"
                                               role="button"
                                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                               data-boundary="viewport">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                <a href="{{route('admin.main.sub_assessment.index',Crypt::encryptString($item->id))}}?source=perizinan"
                                                   class="dropdown-item"><i class="fas fa-eye"></i>
                                                    Input Penilaian</a>
                                                @if($temp_penilaian != 0 && $temp_management != 0)
                                                    <a href="{{route('admin.main.perizinan.report',Crypt::encryptString($item->id))}}"
                                                       class="dropdown-item"><i class="fas fa-file"></i>
                                                        Report</a>
                                                @else
                                                    <a href="" class="dropdown-item text-muted"><i
                                                            class="fas fa-file"></i>
                                                        Report</a>
                                                @endif
                                                @hasanyrole('SuperAdmin|Kabupaten')
                                                @if($item->is_open == 1)
                                                    <a href="{{route('admin.main.perizinan.status',Crypt::encryptString($item->id))}}"
                                                       class="dropdown-item"><i class="fas fa-edit"></i>
                                                        Close Penginputan</a>
                                                @else
                                                    <a href="{{route('admin.main.perizinan.status',Crypt::encryptString($item->id))}}"
                                                       class="dropdown-item"><i class="fas fa-edit"></i>
                                                        Open Penginputan</a>
                                                @endif
                                                @endhasanyrole
                                                @hasanyrole('SuperAdmin|Kabupaten')

                                                <a href="{{route('admin.main.perizinan.edit',Crypt::encryptString($item->id))}}"
                                                   class="dropdown-item"><i class="fas fa-edit"></i>
                                                    Edit</a>
                                                <a onclick="hapus{{ $item->id }}()" class="dropdown-item"><i
                                                        class="fas fa-trash-alt"></i> Delete</a>
                                                <script>
                                                    function hapus{{ $item->id }}() {
                                                        swal({
                                                            title: "Apakah anda yakin?",
                                                            text: "akan menghapus penilaian {{$item->name}}",
                                                            icon: "warning",
                                                            buttons: true,
                                                            dangerMode: true,
                                                        }).then((willDelete) => {
                                                            if (willDelete) {
                                                                window.location.href = "{{route('admin.main.perizinan.delete',[Crypt::encryptString($item->id)])}}"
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
                                                @endhasanyrole
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="card-footer py-4">
                            <div class="pagination justify-content-end mb-0">
                                {{ $data->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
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
                    <form action="{{route('admin.main.perizinan.store')}}" method="post">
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
    </div>

@endsection
