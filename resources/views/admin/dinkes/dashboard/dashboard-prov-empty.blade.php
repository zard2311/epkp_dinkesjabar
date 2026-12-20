@extends('admin.layouts.app')
@section('title')
    Dashboard
@endsection
@section('style')
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/highcharts-more.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"/>
    <style>
        .select2-selection__rendered {
            line-height: 40px !important;
        }

        .select2-container .select2-selection--single {
            height: 45px !important;
        }

        .select2-selection__arrow {
            height: 37px !important;
        }
    </style>
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    @include('admin.dinkes.main.assessment.help_index_performance')
    @include('admin.dinkes.main.assessment.help_index_management')
    @include('admin.dinkes.main.assessment.help_index_puskesmas')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row d-flex align-items-center">
                            <div class="col">
                                <h3 class="mb-0">Laporan Tidak Ditemukan</h3>
                            </div>
                            <div class="col text-right">
                                <!-- <a href="" class="btn btn-sm btn-primary">See all</a> -->
                                <form action="" method="get">
                                    <div class="row">
                                        <div class="col-12 col-md-8 mb-3">
                                            <select name="type_filter" class="form-control" id="">
                                                <option value="1" @if($type == 1) selected @endif>Laporan Triwulan 1</option>
                                                <option value="2" @if($type == 2) selected @endif>Laporan Triwulan 2</option>
                                                <option value="3" @if($type == 3) selected @endif>Laporan Triwulan 3</option>
                                                <option value="4" @if($type == 4) selected @endif>Laporan Triwulan 4</option>
                                                <option value="5" @if($type == 5) selected @endif>Laporan Tahunan</option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-4">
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
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>
@endsection
