<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Cetak Laporan</title>
    <!-- Favicon -->
    <link href="{{ asset('assets/img/dinkes_logo.ico') }}" rel="icon">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <!-- Icons -->
    <link href="{{ asset('argon') }}/vendor/nucleo/css/nucleo.css" rel="stylesheet">
    <link href="{{ asset('argon') }}/vendor/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
    <!-- Argon CSS -->
    <link type="text/css" href="{{ asset('argon') }}/css/argon.css?v=1.0.1" rel="stylesheet">
    <style>
        .swal-modal .swal-text {
            text-align: center;
        }

        .table-break-line {
            white-space: normal !important;
            word-wrap: break-word !important;
            min-width: 300px;
            max-width: 300px;
        }

        .table-break-line-medium {
            white-space: normal !important;
            word-wrap: break-word !important;
            min-width: 200px;
            max-width: 200px;
        }

        .table-break-line-small {
            white-space: normal !important;
            word-wrap: break-word !important;
            min-width: 150px;
            max-width: 150px;
        }

        .toggler-item {
            display: none !important;
        }

        #sidenav-main:not(.expand) .navbar-brand {
            display: none !important;
        }

        #sidenav-main:not(.expand) .hide-smaller {
            display: none !important;
        }

        #sidenav-main:not(.expand) .sidebar-text {
            display: none !important;
        }

        #sidenav-main:is(.expand) .show-smaller {
            display: none !important;
        }

        .navbar-width {
            width: 65px !important;
        }

        .smaller-nav {
            margin-left: 65px !important;
        }

        @media only screen and (max-width: 768px) {
            .navbar-width {
                width: auto !important;
            }

            .smaller-nav {
                margin-left: auto !important;
            }
        }
    </style>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1/jquery.js"></script>
</head>

<body class="{{ $class ?? '' }}">
<div class="main-content" id="mainContent">
    <div class="row">
        <form action="{{ route('admin.main.perizinan.report.store',Crypt::encryptString($data->id))}}" method="post">
            <div class="col-xl-12 order-xl-2 p-0"
                 style="font-family: 'Times New Roman', Times, serif; font-size: 16px;">
                <div class="card card-profile">
                    <div class="row m-3">
                        <div class="col-12 text-center mt-3 mb-3">
                            <h1 class="mb-0">Laporan Penilaian Kinerja Tahun {{$data->year}}</h1>
                            <h2 class="mb-0">{{ $data->admins->name }} ({{ $data->admins->code }})</h2>
                            <h3 class="font-weight-normal">Wilayah {{ $data->admins->region->name }}</h3>
                        </div>
                        <div class="col-12 px-2 px-md-5 mb-2">
                            @hasanyrole('SuperAdmin|Kabupaten')
                            <div class="row">
                                <div class="col-2 col-md-1 font-weight-bold">
                                    Nomor
                                </div>
                                <div class="col-8 col-md-8 text-left only-print">
                                    : {{ $data->letter_number }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-2 col-md-1 font-weight-bold">
                                    Lampiran
                                </div>
                                <div class="col-8 col-md-8 text-left only-print">
                                    : {{ $data->lampiran }}
                                </div>
                            </div>
                            @else
                                <div class="row">
                                    <div class="col-2 col-md-1 font-weight-bold">
                                        Nomor
                                    </div>
                                    <div class="col-8 col-md-8 text-left">
                                        : {{ $data->letter_number }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-2 col-md-1 font-weight-bold">
                                        Lampiran
                                    </div>
                                    <div class="col-8 col-md-8 text-left">
                                        : {{ $data->lampiran }}
                                    </div>
                                </div>
                                @endhasanyrole
                                <div class="row">
                                    <div class="col-2 col-md-1 font-weight-bold">
                                        Perihal
                                    </div>
                                    <div class="col-8 col-md-8 text-left">
                                        : Hasil Verifikasi Penilaian Kinerja Puskesmas {{ $data->admins->name }}
                                        ({{ $data->admins->code }})
                                    </div>
                                </div>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <p>Sehubungan dengan laporan Penilaian Kinerja Puskesmas {{ $data->admins->name }}
                                ({{ $data->admins->code }}) tahun {{$data->year}}, kami sampaikan hasil verifikasi
                                sebagai berikut:</p>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <table class="table table-responsive-sm align-items-center">
                                <thead class="thead-light text-center">
                                <tr>
                                    <th scope="col">&nbsp;</th>
                                    <th scope="col">{{ $data->admins->name }} <br>({{ $data->admins->code }})</th>
                                    <th scope="col">Nilai Rata-rata</th>
                                    <th scope="col">Nilai min</th>
                                    <th scope="col">Nilai max</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php
                                    $temp_management = null;
                                    $temp_performance = null;
                                @endphp
                                @foreach ($data->subAssessment as $key => $item)
                                    <tr class="text-center">
                                        <th scope="row">
                                            {{ $item->name }}
                                        </th>
                                        <td>
                                            @if($item->name != 'MANAGEMENT')
                                                {{ $item->sub_total_result }}%
                                            @else
                                                {{ $item->sub_total_result }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->name != 'MANAGEMENT')
                                                @php
                                                    $rata = 0;
                                                    $count = 0;
                                                    $p_arr = [];
                                                @endphp
                                                @foreach ($item->performance as $p)
                                                    @php
                                                        if($p->status == 2){
                                                            $rata += $p->result;
                                                            $p_arr[] = $p->result;
                                                        }
                                                        $count += 1;
                                                    @endphp
                                                @endforeach
                                                @if($count != 0)
                                                    {{ $rata/$count }}%
                                                @else
                                                    0
                                                @endif
                                                @if($item->sub_total_result >= 91)
                                                    @php
                                                        $temp_performance = 1;
                                                    @endphp
                                                @elseif($item->sub_total_result >= 81 || $item->sub_total_result >= 90)
                                                    @php
                                                        $temp_performance = 2;
                                                    @endphp
                                                @else
                                                    @php
                                                        $temp_performance = 3;
                                                    @endphp
                                                @endif

                                            @else
                                                @php
                                                    $rata = 0;
                                                    $count = 0;
                                                    $p_arr = [];
                                                @endphp
                                                @foreach ($item->management as $p)
                                                    @php
                                                        if($p->status == 2){
                                                            $rata += $p->value;
                                                            $p_arr[] = $p->value;
                                                        }
                                                        $count += 1;
                                                    @endphp
                                                @endforeach
                                                @if($count != 0)
                                                    {{ $rata/$count }}
                                                @else
                                                    0
                                                @endif


                                                @if($item->sub_total_result >= 8.5)
                                                    @php
                                                        $temp_management = 1;
                                                    @endphp
                                                @elseif($item->sub_total_result >= 5.5 || $item->sub_total_result >= 8.4)
                                                    @php
                                                        $temp_management = 2;
                                                    @endphp
                                                @else
                                                    @php
                                                        $temp_management = 3;
                                                    @endphp
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            {{ $p_arr ? min($p_arr) : '-' }}
                                        </td>
                                        <td>
                                            {{ $p_arr ? max($p_arr) : '-' }}
                                        </td>
                                    </tr>
                                @endforeach


                                </tbody>
                            </table>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <p>Maka hasil penilaian kinerja {{ $data->admins->name }} ({{ $data->admins->code }})
                                tahun {{$data->year}},
                                masuk dalam kategori puskesma dengan tingkat kinerja
                                <b><u>
                                        @php
                                            $highest = max($temp_performance, $temp_management);
                                            if($temp_performance == 0 || $temp_management == 0){
                                                echo '<span class="badge badge-warning">Belum Selesai</span>';
                                            }else{
                                                if($highest == 1){
                                                    echo 'BAIK';
                                                }elseif($highest == 2){
                                                    echo 'CUKUP';
                                                }elseif($highest == 3){
                                                    echo 'KURANG';
                                                }else{
                                                    echo '<span class="badge badge-warning">Belum Selesai</span>';
                                                }
                                            }
                                        @endphp
                                    </u></b>
                            </p>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <p>Kami sampaikan ucapan selamat untuk Puskesmas {{ $data->admins->name }}
                                ({{ $data->admins->code }}) atas kinerjanya selama tahun {{$data->year}}. Untuk
                                pencapaian yang lebih baik di tahun berikutnya,
                                ada beberapa rekomendasi yang ingin kami sampaikan sebagai berikut:
                            </p>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <table class="table table-responsive-sm align-items-center">
                                <thead class="thead-light text-center">
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col" class="text-left">Kategori -<br>Sub Kategori</th>
                                    <th scope="col" class="text-left">Hasil verifikasi</th>
                                    <th scope="col" class="text-left">Rekomendasi</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($data->subAssessment as $k => $item)
                                    @if($item->name != 'MANAGEMENT')
                                        @php
                                            $loop = $item->performance;
                                            $type = 'performance';
                                        @endphp
                                    @else
                                        @php
                                            $loop = $item->management;
                                            $type = 'management';
                                        @endphp
                                    @endif
                                    @foreach ($loop as $key => $p)
                                        @php
                                            $show = false;
                                        @endphp
                                        @if($type == 'performance')
                                            @if($p->result < 91)
                                                @php
                                                    $show = true;
                                                @endphp
                                            @endif
                                        @else
                                            @if($p->value < 8.5)
                                                @php
                                                    $show = true;
                                                @endphp
                                            @endif
                                        @endif
                                        @if($show)
                                            @if($p->indicator)
                                                <tr>
                                                    <td class="text-center">{{$k+1}}.{{$key+1}}</td>
                                                    <td class="text-left table-break-line-small">{{$p->indicator ? $p->indicator->category ? $p->indicator->category->name : '-' : '-'}}
                                                        <br>
                                                        <small>{{$p->indicator? $p->indicator->subCategory ? $p->indicator->subCategory->name : '-' : '-'}}</small>
                                                    </td>
                                                    <td class="table-break-line">
                                                        Persentase {{ $p->indicator? $p->indicator->name: '-' }} masih
                                                        rendah ({{ $p->result ? $p->result : $p->value }}@if($p->result)
                                                            %
                                                        @endif</td>
                                                    <td class="text-wrap"
                                                        style="white-space: normal; word-wrap: break-word;">
                                                        @hasanyrole('SuperAdmin|Kabupaten')
                                                        <input type="hidden" name="type[]" value="{{$type}}">
                                                        <input type="hidden" name="id[]" value="{{$p->id}}">
                                                        <textarea name="recomendation[]" id="" cols="30" rows="10"
                                                                  class="form-control only-screen">{{ $p->recomendation }}</textarea>
                                                        <span class="only-print">{!! nl2br(e($p->recomendation)) !!}</span>
                                                        @else
                                                            <span
                                                                class="only-print">{!! nl2br(e($p->recomendation)) !!}</span>
                                                            @endhasanyrole
                                                    </td>
                                                </tr>
                                            @endif
                                        @endif
                                    @endforeach

                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-12 px-2 px-md-5 mt-2">
                            <p>Demikian kami sampaikan, atas perhatiannya diucapkan terimakasih.</p>
                        </div>
                        <div class="col-12 px-2 px-md-5 text-right">
                            <p>{{Auth::user()->region->name}}, {{Carbon\Carbon::now()->format('d F Y')}}.</p>
                            <br>
                            <br>
                            <br>
                            <p>_____________________________</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script src="{{ asset('argon') }}/vendor/jquery/dist/jquery.min.js"></script>
<script src="{{ asset('argon') }}/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{asset('assets/js/jspdf.min.js')}}"></script>
<script src="{{asset('assets/js/jspdf.plugin.autotable.js')}}"></script>
<script>
    $(document).ready(function () {
        window.print();
    });
</script>

<!-- Argon JS -->
<script src="{{ asset('argon') }}/js/argon.js?v=1.0.0"></script>
</body>

</html>
