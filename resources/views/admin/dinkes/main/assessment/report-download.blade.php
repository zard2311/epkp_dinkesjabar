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

        .only-print {
            display: none;
        }

        @media print {
            .only-screen, .no-print {
                display: none !important;
            }

            .only-print {
                display: block;
            }
        }
    </style>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1/jquery.js"></script>
</head>

<body class="{{ $class ?? '' }}">
<div class="main-content" id="mainContent">
    <div class="row">
        <form action="{{ route('admin.main.assessment.report.store',Crypt::encryptString($data->id))}}" method="post">
            <div class="col-xl-12 order-xl-2 p-0"
                 style="font-family: 'Times New Roman', Times, serif; font-size: 16px;">
                <div class="card card-profile">
                    <div class="row m-3">
                        <div class="col-12 text-center mt-3 mb-3">
                            <h2 class="mb-2" style="font-family: 'Times New Roman', Times, serif; font-weight: bold;">LAPORAN PENILAIAN KINERJA TAHUN {{ $data->year }}</h2>
                            <div class="mb-2" style="font-weight: bold; font-size: 1.1rem;">PERIODE: TRIWULAN {{ $data->type }}</div>
                            <div class="mb-2" style="font-weight: bold; font-size: 1.1rem;">{{ $data->admins->name }} ({{ $data->admins->code }})</div>
                            <div class="mb-3" style="font-size: 1.1rem;">Wilayah {{ $data->admins->region->name }}</div>
                        </div>
                        <div class="col-12 px-2 px-md-5 mb-2">
                            @hasanyrole('SuperAdmin|Kabupaten')
                            <div class="row">
                                <div class="col-3 col-md-2 font-weight-bold">
                                    Nomor
                                </div>
                                <div class="col-8 col-md-10 text-left only-print">
                                    : {{ $data->letter_number }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3 col-md-2 font-weight-bold">
                                    Lampiran
                                </div>
                                <div class="col-8 col-md-10 text-left only-print">
                                    : {{ $data->lampiran }}
                                </div>
                            </div>
                            @else
                                <div class="row">
                                    <div class="col-3 col-md-2 font-weight-bold">
                                        Nomor
                                    </div>
                                    <div class="col-8 col-md-10 text-left">
                                        : {{ $data->letter_number }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3 col-md-2 font-weight-bold">
                                        Lampiran
                                    </div>
                                    <div class="col-8 col-md-10 text-left">
                                        : {{ $data->lampiran }}
                                    </div>
                                </div>
                            @endhasanyrole
                            <div class="row">
                                <div class="col-3 col-md-2 font-weight-bold">
                                    Perihal
                                </div>
                                <div class="col-8 col-md-10 text-left">
                                    : Hasil Verifikasi Penilaian Kinerja Puskesmas {{ $data->admins->name }} ({{ $data->admins->code }})
                                </div>
                            </div>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <p>Sehubungan dengan laporan Penilaian Kinerja Puskesmas {{ $data->admins->name }} ({{ $data->admins->code }}) tahun {{$data->year}}, kami sampaikan hasil verifikasi sebagai berikut:</p>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <table class="table table-responsive-sm align-items-center">
                                <thead class="thead-light text-center">
                                <tr>
                                    <th scope="col">&nbsp;</th>
                                    <th scope="col">{{ $data->admins->name }} <br>({{ $data->admins->code }})</th>
                                    <th scope="col">Nilai Rata-rata</th>
                                    <th scope="col">Nilai Konversi</th>
                                    <th scope="col">Nilai min</th>
                                    <th scope="col">Nilai max</th>
                                </tr>
                                </thead>
                                <tbody>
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
                                            @php
                                                $rata = 0;
                                                $count = 0;
                                                $p_arr = [];
                                            @endphp
                                            @if($item->name != 'MANAGEMENT')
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
                                                    {{ number_format($rata / $count, 2, '.', '') }}%
                                                @else
                                                    0
                                                @endif

                                                @if($item->sub_total_result >= 91)
                                                    @php $temp_performance = 1; @endphp
                                                @elseif($item->sub_total_result >= 81 || $item->sub_total_result >= 90)
                                                    @php $temp_performance = 2; @endphp
                                                @else
                                                    @php $temp_performance = 3; @endphp
                                                @endif
                                            @else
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
                                                    {{ number_format($rata / $count, 2, '.', '') }}
                                                @else
                                                    0
                                                @endif
                                                @if($item->sub_total_result >= 8.5)
                                                    @php $temp_management = 1; @endphp
                                                @elseif($item->sub_total_result >= 5.5 || $item->sub_total_result >= 8.4)
                                                    @php $temp_management = 2; @endphp
                                                @else
                                                    @php $temp_management = 3; @endphp
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $nilaiKonversi = $item->name === 'MANAGEMENT'
                                                    ? round((float) $item->sub_total_result * 2.5, 2)
                                                    : round((float) $item->sub_total_result * 0.25, 2);
                                            @endphp
                                            {{ $nilaiKonversi }}%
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
                            <p>Maka hasil penilaian kinerja {{ $data->admins->name }} ({{ $data->admins->code }}) tahun {{$data->year}},
                                masuk dalam kategori puskesma dengan tingkat kinerja
                                <b><u>
                                        @if(!($reportKonversiSummary['complete'] ?? false))
                                            <span class="badge badge-warning">Belum Selesai</span>
                                        @else
                                            {{ $reportKonversiSummary['kategori_label'] }}
                                        @endif
                                    </u></b>
                            </p>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <p>Kami sampaikan ucapan selamat untuk Puskesmas {{ $data->admins->name }} ({{ $data->admins->code }}) atas kinerjanya selama tahun {{$data->year}}. Untuk pencapaian yang lebih baik di tahun berikutnya,
                                ada beberapa rekomendasi yang ingin kami sampaikan sebagai berikut:
                            </p>
                        </div>
                        <div class="col-12 px-2 px-md-5">
                            <table class="table table-responsive-sm align-items-center">
                                <thead class="thead-light text-center">
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Klaster</th>
                                    <th scope="col" class="text-left">Kategori -<br>Sub Kategori</th>
                                    <th scope="col" class="text-left">Hasil verifikasi</th>
                                    <th scope="col" class="text-left">Rekomendasi</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach (($reportRecommendationRows ?? collect()) as $idx => $row)
                                    @php
                                        /** @var \App\Dinkes\Performance|\App\Dinkes\Management $p */
                                        $p = $row['p'];
                                        $type = $row['type'];
                                        $p->recomendation = str_replace(["ΓÇó", "\u{0393}\u{00C7}\u{00F3}", "â€¢"], "•", $p->recomendation ?? '');
                                    @endphp
                                    <tr>
                                        @php
                                            $noStr = $row['indicator_number'] ?? ($idx + 1);
                                        @endphp
                                        <td class="text-center">{{ $noStr }}</td>
                                        <td class="text-center">{{ $row['cluster_label'] }}</td>
                                        <td class="text-left table-break-line-small">{{ $p->indicator && $p->indicator->category ? $p->indicator->category->name : '-' }}
                                            <br>
                                            <small>{{ $p->indicator && $p->indicator->subCategory ? $p->indicator->subCategory->name : '-' }}</small>
                                        </td>
                                        <td class="table-break-line">
                                            @if ($type === 'performance')
                                                @php
                                                    $tw         = (int) $data->type;
                                                    $indNm      = $p->indicator ? $p->indicator->name : '-';
                                                    $tgtTahunan = $p->indicator->target ?? null;
                                                    $targetType = (int)($p->indicator->target_type ?? 1);
                                                    $tgtProp    = ($tgtTahunan !== null)
                                                        ? round((float)$tgtTahunan * $tw / 4, 2)
                                                        : (float)($tgtTahunan ?? 0);
                                                    $capaian    = $p->result_old !== null
                                                        ? round((float)$p->result_old, 2)
                                                        : round((float)$p->result, 2);
                                                    $sameTgt    = ($tgtTahunan !== null && abs($tgtProp - (float)$tgtTahunan) < 0.01);
                                                @endphp
                                                @if($targetType === 1)
                                                    <div style="margin-bottom: 6px;">{{ $indNm }}</div>
                                                    <span style="color:#555;">
                                                        Capaian: <strong>{{ $capaian }}%</strong>
                                                        &nbsp;&middot;&nbsp;
                                                        @if($sameTgt)
                                                            Target: <strong>{{ $tgtTahunan }}%</strong>
                                                        @else
                                                            Target Tw-{{ $tw }}: <strong>{{ $tgtProp }}%</strong>
                                                            &nbsp;&middot;&nbsp;
                                                            Target Tahunan: <strong>{{ $tgtTahunan }}%</strong>
                                                        @endif
                                                    </span>
                                                @else
                                                    <div style="margin-bottom: 6px;">{{ $indNm }}</div>
                                                    <span style="color:#555;">
                                                        Capaian: <strong>{{ $capaian }}%</strong>
                                                        &nbsp;&middot;&nbsp;
                                                        @if($sameTgt)
                                                            Batas Maks: <strong>{{ $tgtTahunan }}%</strong>
                                                        @else
                                                            Batas Maks Tw-{{ $tw }}: <strong>{{ $tgtProp }}%</strong>
                                                            &nbsp;&middot;&nbsp;
                                                            Batas Maks Tahunan: <strong>{{ $tgtTahunan }}%</strong>
                                                        @endif
                                                    </span>
                                                @endif
                                            @else
                                                <div style="margin-bottom: 6px;">{{ $p->indicator ? $p->indicator->name : '-' }}</div>
                                                <span style="color:#555;">
                                                    Capaian Manajemen: <strong>{{ $p->value }}</strong>
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-wrap"
                                            style="white-space: normal; word-wrap: break-word;">
                                            @hasanyrole('SuperAdmin|Kabupaten')
                                            @if($data->isInputOpen())
                                            <input type="hidden" name="type[]" value="{{ $type }}">
                                            <input type="hidden" name="id[]" value="{{ $p->id }}">
                                            <textarea name="recomendation[]" id="" cols="30" rows="10"
                                                      class="form-control only-screen">{{ $p->recomendation }}</textarea>
                                            @else
                                            <span class="only-screen">{!! nl2br(e($p->recomendation)) !!}</span>
                                            @endif
                                            <span class="only-print">{!! nl2br($p->recomendation) !!}</span>
                                            @else
                                            <span class="only-print">{!! nl2br($p->recomendation) !!}</span>
                                            @endhasanyrole
                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                        <div class="col-12 px-2 px-md-5 mt-2">
                            <p>Demikian kami sampaikan, atas perhatiannya diucapkan terimakasih.</p>
                        </div>
                        <div class="col-12 px-2 px-md-5 text-right">
                            <p>{{Auth::user()->region->name}}, {{Carbon\Carbon::now()->format('d F Y')}}.</p>
                            <br><br><br>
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