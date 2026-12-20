@extends('admin.layouts.app')
@section('title')
    Pengaturan {{$title}}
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
                        <li class="breadcrumb-item active" aria-current="page">Pengaturan {{$title}}</li>
                    </ol>
                </nav>
            </div>
            <div class="col-lg-6 col-5 text-right mt-5 mt-md-0">
                <a href="{{ route('admin.master.indicator.index') }}" class="btn btn-info">
                    Clear Search</a>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0">Pengaturan {{$title}}</h3><small class="mb-0">Pengaturan {{$title}}
                                    Kegiatan Puskesmas</small>
                            </div>
                            <div class="col text-right">
                                <form action="" method="get">
                                    <div class="row">
                                        <div class="col-12 col-md-8">
                                            @include('admin.dinkes.main._search_input_with_clear', [
                                                'placeholder' => 'Search by Nama Indikator',
                                            ])
                                        </div>
                                        <div class="col-12 col-md-4 mt-3 mt-md-0">
                                            <button type="submit" class="btn btn-warning btn-block">
                                                <i class="fas fa-search d-block d-sm-none"></i> <span
                                                    class="d-none d-sm-block">Search</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @foreach ($category as $cat)
                <div class="col-xl-12 order-xl-2 mb-5 mb-xl-0 mt-3">
                    <div class="card card-profile shadow">
                        <div class="card-header bg-white border-0">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h3 class="mb-0">Klaster {{ $cat->cluster }}: {{ $cat->orders }}
                                        .{{ $cat->name }}</h3>
                                    <small class="mb-0">INDIKATOR
                                        PENILAIAN {{ $cat->name }}</small>
                                </div>
                                <div class="col text-right">
                                    <form action="" method="get">
                                        <div class="row">
                                            <div class="col-12">
                                                <a href="{{ route('admin.master.indicator.create') }}"
                                                   class="btn btn-sm btn-primary">
                                                    +Add Indikator</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush" id="book-table">
                                <thead class="thead-light text-center">
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col" class="text-left">Nama - Sub Kategori</th>
                                    <th scope="col" class="text-left">Deskripsi</th>
                                    <th scope="col">Perhitungan</th>
                                    <th scope="col">Target</th>
                                    <th scope="col">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                @foreach ($data->where('c_id',$cat->id) as $key => $item)
                                    <tr class="text-center">
                                        <th scope="row">
                                            {{ $cat->orders.'.'.($item->subCategory ? $item->subCategory->orders : '').'.'.$item->orders }}
                                        </th>
                                        <td class="text-left table-break-line">
                                            @if($item->subCategory)
                                                <b>{{ $item->subCategory->name }}</b><br>
                                            @endif
                                            {{$item->name}}
                                        </td>
                                        <td class="text-justify table-break-line">
                                            @if($item->document_need == 1)
                                                <span class="badge badge-warning">Perlu Dokumen Pendukung</span>
                                            @else
                                                <span class="badge badge-success">Tidak Ada Dokumen Pendukung</span>
                                            @endif
                                            <br>
                                            {!!nl2br($item->desc)!!}
                                        </td>
                                        <td class="table-break-line">
                                            <div class="row">
                                                <div class="@if($item->is_times) col-9 @else col-12 @endif pr-0">
                                                <span class="text-center">
                                                    {{ $item->desc_numerator }}
                                                    <hr class="m-1">
                                                    {{ $item->desc_denominator }}
                                                </span>
                                                </div>
                                                @if($item->is_times)
                                                    <div class="col-3 pl-0 m-auto">
                                                        x 100%
                                                    </div>
                                                @endif
                                            </div>
                                            @if($item->is_cumulative_numerator == 1)
                                                <div class="mt-1">
                                                    <span class="badge badge-info" style="font-size: 10px;">Num Kumulatif (TW)</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->target_type == Config::get('dinkes.targetType.lessThan'))
                                                <span class="text-warning">Pernyataan Negatif <br></span>
                                                < {{ $item->target }}%
                                            @else
                                                {{ $item->target }}%
                                            @endif
                                            @if($item->subCategory)
                                                <br><small class="mb-0">{{ $item->unit }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a class="btn btn-sm btn-icon-only text-light" href="#" role="button"
                                                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                   data-boundary="viewport">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                    <a href="{{route('admin.master.indicator.edit',Crypt::encryptString($item->id))}}"
                                                       class="dropdown-item"><i class="fas fa-edit"></i>
                                                        Edit</a>
                                                    <a onclick="hapusIndikator{{ $item->id }}()"
                                                       class="dropdown-item"><i class="fas fa-trash-alt"></i> Delete</a>
                                                    <script>
                                                        function hapusIndikator{{ $item->id }}() {
                                                            swal({
                                                                title: "Apakah anda yakin?",
                                                                text: "akan menghapus indikator {{$item->name}}",
                                                                icon: "warning",
                                                                buttons: true,
                                                                dangerMode: true,
                                                            }).then((willDelete) => {
                                                                if (willDelete) {
                                                                    window.location.href = "{{route('admin.master.indicator.delete',[Crypt::encryptString($item->id)])}}"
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
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            {{-- <div class="card-footer py-4">
                                <div class="pagination justify-content-end mb-0">
                                    {{ $data->links('pagination::bootstrap-4') }}
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

@endsection
