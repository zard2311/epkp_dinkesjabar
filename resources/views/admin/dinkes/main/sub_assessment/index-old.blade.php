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
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
                    </ol>
                </nav>
            </div>
            <div class="col-lg-6 col-5 text-right mt-5 mt-md-0">
                <a href="{{route('admin.main.assessment.index')}}" class="btn btn-warning"><i
                        class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0">{{$title}}</h3><small class="mb-0">List {{$title}}
                                    tahun {{$data->year}}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 order-xl-2 mb-5 mb-xl-0 mt-3">
                <div class="card card-profile shadow">
                    <div class="card-header bg-white border-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="mb-0">
                                    <b>{{($data->type == 1) ? 'Laporan Semester' : 'Laporan Tahunan' }}</b><br>
                                    ID {{$data->id}} - Tahun {{$data->year}}<br>
                                    @if ($data->admins)
                                        {{ $data->admins->name }} - {{ $data->admins->code }}
                                    @else
                                        -
                                    @endif</h5>
                                @if ($data->admins)
                                    <small class="mb-0">{{ $data->admins->region->name }}</small>
                                @else
                                @endif
                            </div>
                            <div>
                                @if($data->is_open == 1)
                                    <span class="badge badge-success p-2" style="font-size: 13px;">OPEN</span>
                                @else
                                    <span class="badge badge-danger p-2" style="font-size: 13px;">CLOSED</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush" id="book-table">
                            <thead class="thead-light text-center">
                            <tr>
                                <th scope="col">Nama</th>
                                <th scope="col" class="text-left">Tahun</th>
                                <th scope="col" class="text-left">Progress</th>
                                <th scope="col" class="text-left">Nilai Tervalidasi</th>
                                <th scope="col" class="text-left">Nilai Self Assessment (SA)</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                            @foreach ($data->subAssessmentManagement as $key => $item)
                                <tr class="text-center">
                                    <th scope="row">
                                        Klaster 1
                                    </th>
                                    <td class="text-left">
                                        {{ $data->year }}
                                    </td>
                                    <td class="text-left">
                                        Terinput: {{ $item->total_filled }}/@if($item->name != 'MANAGEMENT')
                                            {{ $indicator }}
                                        @else
                                            {{ $management }}
                                        @endif<br>
                                        Tervalidasi: {{ $item->total_verified }}/@if($item->name != 'MANAGEMENT')
                                            {{ $indicator }}
                                        @else
                                            {{ $management }}
                                        @endif <br>
                                    </td>
                                    <td class="text-left">
                                        @if($item->sub_total_result)
                                            Nilai: {{ $item->sub_total_result }}@if($item->name != 'MANAGEMENT')
                                                %
                                                <br>
                                                Indeks:
                                                @if($item->sub_total_result >= 91)
                                                    <span class="badge badge-success">Baik</span>
                                                @elseif($item->sub_total_result >= 81 || $item->sub_total_result >= 90)
                                                    <span class="badge badge-warning">Sedang</span>
                                                @else
                                                    <span class="badge badge-danger">Kurang</span>
                                                @endif
                                            @else
                                                <br>
                                                Indeks:
                                                @if($item->sub_total_result >= 8.5)
                                                    <span class="badge badge-success">Baik</span>
                                                @elseif($item->sub_total_result >= 5.5 || $item->sub_total_result >= 8.4)
                                                    <span class="badge badge-warning">Sedang</span>
                                                @else
                                                    <span class="badge badge-danger">Kurang</span>
                                                @endif
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-left">
                                        @if($item->sub_total_sa)
                                            Nilai SA: {{ $item->sub_total_sa }}@if($item->name != 'MANAGEMENT')
                                                %
                                                <br>
                                                Indeks SA:
                                                @if($item->sub_total_sa >= 91)
                                                    <span class="badge badge-success">Baik</span>
                                                @elseif($item->sub_total_sa >= 81 || $item->sub_total_sa >= 90)
                                                    <span class="badge badge-warning">Sedang</span>
                                                @else
                                                    <span class="badge badge-danger">Kurang</span>
                                                @endif
                                            @else
                                                <br>
                                                Indeks SA:
                                                @if($item->sub_total_sa >= 8.5)
                                                    <span class="badge badge-success">Baik</span>
                                                @elseif($item->sub_total_sa >= 5.5 || $item->sub_total_sa >= 8.4)
                                                    <span class="badge badge-warning">Sedang</span>
                                                @else
                                                    <span class="badge badge-danger">Kurang</span>
                                                @endif
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @php
                                            $waiting_to_verified = false;
                                        @endphp
                                        @if($item->name != 'MANAGEMENT')
                                            @if($item->performance)
                                                @foreach ($item->performance as $p)
                                                    @if($p->status == 1)
                                                        @php
                                                            $waiting_to_verified = true;
                                                        @endphp
                                                    @endif
                                                @endforeach
                                            @endif
                                        @else
                                            @if($item->management)
                                                @foreach ($item->management as $m)
                                                    @if($m->status == 1)
                                                        @php
                                                            $waiting_to_verified = true;
                                                        @endphp
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endif
                                        @if($item->status == 1)
                                            <span class="badge badge-success">Selesai</span>
                                        @else
                                            @if($item->status_sa == 1)
                                                <span class="badge badge-info">Selesai Self Assessment</span>
                                                <br>
                                                <span class="badge badge-info">Menunggu Validasi</span>
                                            @else
                                                <span class="badge badge-warning">Belum Selesai</span>
                                            @endif
                                        @endif
                                        @hasanyrole('SuperAdmin|Kabupaten')
                                        @if($waiting_to_verified)
                                            <br>
                                            <span class="badge badge-danger">Butuh Validasi segera</span>
                                        @endif
                                        @endhasanyrole
                                    </td>
                                    <td>
                                        @if($item->name == 'MANAGEMENT')
                                            <a href="{{route('admin.main.management.index',Crypt::encryptString($item->id))}}"
                                               class="btn btn-success"><i class="fas fa-edit"></i>
                                                Penilaian</a>
                                            <a href="{{ route('admin.main.management.export',Crypt::encryptString($item->id)) }}"
                                               class="btn btn-info mt-2 mt-md-0"><i class="fas fa-file-export"></i>
                                                Export</a>
                                        @else
                                            <a href="{{route('admin.main.performance.index',Crypt::encryptString($item->id))}}"
                                               class="btn btn-success"><i class="fas fa-edit"></i>
                                                Penilaian</a>
                                            <a href="{{ route('admin.main.performance.export',Crypt::encryptString($item->id)) }}"
                                               class="btn btn-info mt-2 mt-md-0"><i class="fas fa-file-export"></i>
                                                Export</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @if ($part->subAssessmentPerformance)
                                @foreach($part->subAssessmentPerformance->partSubAssessment as $item)
                                    <tr class="text-center">
                                        <th scope="row">
                                            {{$item->cluster_name}}
                                        </th>
                                        <td class="text-left">
                                            {{ $data->year }}
                                        </td>
                                        <td class="text-left">
                                            Terinput: {{ $item->total_filled }}
                                            /{{ $indicator->where('cluster',$item->cluster_type)->count() }}<br>
                                            Tervalidasi: {{ $item->total_verified }}
                                            /{{ $indicator->where('cluster',$item->cluster_type)->count() }}<br>
                                        </td>
                                        <td class="text-left">
                                            @if($item->sub_total_result)
                                                Nilai: {{ $item->sub_total_result }}%<br>
                                                Indeks:
                                                @if($item->sub_total_result >= 91)
                                                    <span class="badge badge-success">Baik</span>
                                                @elseif($item->sub_total_result >= 81 || $item->sub_total_result >= 90)
                                                    <span class="badge badge-warning">Sedang</span>
                                                @else
                                                    <span class="badge badge-danger">Kurang</span>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-left">
                                            @if($item->sub_total_sa)
                                                Nilai SA: {{ $item->sub_total_sa }}%<br>
                                                Indeks SA:
                                                @if($item->sub_total_sa >= 91)
                                                    <span class="badge badge-success">Baik</span>
                                                @elseif($item->sub_total_sa >= 81 || $item->sub_total_sa >= 90)
                                                    <span class="badge badge-warning">Sedang</span>
                                                @else
                                                    <span class="badge badge-danger">Kurang</span>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            @php
                                                $waiting_to_verified = false;
                                            @endphp
                                            @if($item->performance)
                                                @foreach ($item->performance as $p)
                                                    @if($p->status == 1)
                                                        @php
                                                            $waiting_to_verified = true;
                                                        @endphp
                                                    @endif
                                                @endforeach
                                            @endif
                                            @if($item->status == 1)
                                                <span class="badge badge-success">Selesai</span>
                                            @else
                                                @if($item->status_sa == 1)
                                                    <span class="badge badge-info">Selesai Self Assessment</span>
                                                    <br>
                                                    <span class="badge badge-info">Menunggu Validasi</span>
                                                @else
                                                    <span class="badge badge-warning">Belum Selesai</span>
                                                @endif
                                            @endif
                                            @hasanyrole('SuperAdmin|Kabupaten')
                                            @if($waiting_to_verified)
                                                <br>
                                                <span class="badge badge-danger">Butuh Validasi segera</span>
                                            @endif
                                            @endhasanyrole
                                        </td>
                                        <td>
                                            <a href="{{route('admin.main.performance.index',Crypt::encryptString($item->id))}}"
                                               class="btn btn-success"><i class="fas fa-edit"></i>
                                                Penilaian</a>
                                            <a href="{{ route('admin.main.performance.export',Crypt::encryptString($item->id)) }}"
                                               class="btn btn-info mt-2 mt-md-0"><i class="fas fa-file-export"></i>
                                                Export</a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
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
