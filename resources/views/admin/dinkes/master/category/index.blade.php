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
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 order-xl-2 mb-5 mb-xl-0 mt-3">
                <div class="card card-profile shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0">Kategori</h3><small class="mb-0">Kategori Indikator Penilaian</small>
                            </div>
                            <div class="col text-right">
                                <form action="" method="get">
                                    <div class="row">
                                        <div class="col-12">
                                            <a href="{{ route('admin.master.category.create') }}"
                                               class="btn btn-sm btn-primary">
                                                +Add Kategori</a>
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
                                <th scope="col">Order</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Jumlah Sub Kategori</th>
                                <th scope="col">Jumlah Indikator</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                            @foreach ($data as $key => $item)
                                <tr class="text-center">
                                    <th scope="row">
                                        Klaster {{$item->cluster}}: {{ $item->orders }}
                                    </th>
                                    <th scope="row">
                                        {{ $item->name }}
                                    </th>
                                    <td>
                                        {{$item->subCategoryWhere($item->id)->count()}}
                                    </td>
                                    <td>
                                        {{$item->indikatorWhere($item->id)->count()}}
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <a class="btn btn-sm btn-icon-only text-light" href="#" role="button"
                                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                <a href="{{route('admin.master.category.edit',Crypt::encryptString($item->id))}}"
                                                   class="dropdown-item"><i class="fas fa-edit"></i>
                                                    Edit</a>
                                                <a onclick="hapusKategori{{ $item->id }}()" class="dropdown-item"><i
                                                        class="fas fa-trash-alt"></i> Delete</a>
                                                <script>
                                                    function hapusKategori{{ $item->id }}() {
                                                        swal({
                                                            title: "Apakah anda yakin?",
                                                            text: "akan menghapus kategori {{$item->name}}",
                                                            icon: "warning",
                                                            buttons: true,
                                                            dangerMode: true,
                                                        }).then((willDelete) => {
                                                            if (willDelete) {
                                                                window.location.href = "{{route('admin.master.category.delete',[Crypt::encryptString($item->id)])}}"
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
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 order-xl-2 mb-5 mb-xl-0 mt-3">
                <div class="card card-profile shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0">Sub Kategori</h3><small class="mb-0">Sub Kategori Indikator
                                    Penilaian</small>
                            </div>
                            <div class="col text-right">
                                <form action="" method="get">
                                    <div class="row">
                                        <div class="col-12">
                                            <a href="{{ route('admin.master.sub_category.create') }}"
                                               class="btn btn-sm btn-primary">
                                                +Add Sub Kategori</a>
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
                                <th scope="col">Order</th>
                                <th scope="col">Nama Sub Kategori - Kategori</th>
                                <th scope="col">Jumlah Indikator</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                            @foreach ($dataSub as $key => $item)
                                <tr class="text-center">
                                    <th scope="row">
                                        @if($item->category)
                                            Klaster {{$item->category->cluster }}<br>{{ $item->category->orders }}.{{ $item->orders }}
                                        @else
                                            {{ $item->orders }}
                                        @endif
                                    </th>
                                    <td>
                                        <span class="font-weight-bold">{{ $item->name }}</span> <br>
                                        <span style="font-size: 10px;">{{ $item->category ? $item->category->name : '-' }}</span>
                                    </td>
                                    <td>
                                        {{$item->indikatorWhere($item->id)->count()}}
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <a class="btn btn-sm btn-icon-only text-light" href="#" role="button"
                                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                               data-boundary="viewport">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                <a href="{{route('admin.master.sub_category.edit',Crypt::encryptString($item->id))}}"
                                                   class="dropdown-item"><i class="fas fa-edit"></i>
                                                    Edit</a>
                                                <a onclick="hapus{{ $item->id }}()" class="dropdown-item"><i
                                                        class="fas fa-trash-alt"></i> Delete</a>
                                                <script>
                                                    function hapus{{ $item->id }}() {
                                                        swal({
                                                            title: "Apakah anda yakin?",
                                                            text: "akan menghapus kategori {{$item->name}}",
                                                            icon: "warning",
                                                            buttons: true,
                                                            dangerMode: true,
                                                        }).then((willDelete) => {
                                                            if (willDelete) {
                                                                window.location.href = "{{route('admin.master.sub_category.delete',[Crypt::encryptString($item->id)])}}"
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
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
