@extends('admin.layouts.app')
@section('title')
    {{ $title }}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.perizinan.index') }}">Perizinan Puskesmas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Monitoring RTL</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-xl-12">
                <div class="card shadow border-0">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="row align-items-center justify-content-between">
                            <div class="col">
                                <h3 class="mb-0 font-weight-bold">Monitoring Perbaikan RTL Puskesmas</h3>
                                <p class="text-sm text-muted mt-1 mb-0">Pantau progres pengunggahan bukti perbaikan RTL oleh masing-masing Puskesmas setelah terbitnya Berita Acara.</p>
                            </div>
                            <div class="col-auto text-right">
                                <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-neutral btn-sm shadow-none">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush table-hover text-center">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-left" style="width: 25%;">Nama Puskesmas</th>
                                    <th>Kabupaten / Kota</th>
                                    <th>Tahun</th>
                                    <th>Total Item RTL</th>
                                    <th>RTL Diperbaiki</th>
                                    <th>Status RTL</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($identities->count() > 0)
                                    @foreach($identities as $item)
                                        <tr>
                                            <td class="text-left font-weight-bold">
                                                {{ $item->nama_puskesmas }}
                                            </td>
                                            <td>
                                                {{ optional(optional($item->admin)->region)->name ?? ($item->kabupaten_kota ?? '—') }}
                                            </td>
                                            <td>
                                                {{ $item->year }}
                                            </td>
                                            <td class="font-weight-bold">
                                                {{ $item->total_rtls }}
                                            </td>
                                            <td>
                                                <span class="badge badge-pill badge-secondary font-weight-bold">
                                                    {{ $item->completed_rtls }} / {{ $item->total_rtls }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $item->rtl_status_class }} px-3 py-2 font-weight-bold" style="font-size: 11px;">
                                                    {{ $item->rtl_status_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.main.perizinan.prov.monitoring-rtl.detail', $item->id) }}" class="btn btn-sm btn-info shadow-none">
                                                    <i class="fas fa-eye mr-1"></i> Detail Progres
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" class="py-5 text-center text-muted">
                                            <i class="fas fa-folder-open fa-3x mb-3 text-muted"></i>
                                            <h4 class="text-muted">Tidak Ada Data Puskesmas Ber-BA Terbit</h4>
                                            <p class="text-sm mb-0">Belum ada Puskesmas yang memiliki Berita Acara terpublikasi.</p>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
