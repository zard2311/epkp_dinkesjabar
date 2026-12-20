@extends('admin.layouts.app')
@section('title')
Activity Logs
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
                    <li class="breadcrumb-item active" aria-current="page">Activity Logs</li>
                </ol>
            </nav>
        </div>
        <div class="col-lg-6 col-5 text-right">
            <a href="{{ route('admin.activity_log') }}" class="btn btn-info">
                Clear Search</a>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-xl-12 mb-5 mb-xl-0">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-0">Activity Logs</h3><small class="mb-0">All of the Activity logs</small>
                        </div>
                        <div class="col text-right">
                            <!-- <a href="" class="btn btn-sm btn-primary">See all</a> -->
                            <form action="" method="get">
                                <div class="row">
                                    <div class="col-9">
                                        @include('admin.dinkes.main._search_input_with_clear', [
                                            'placeholder' => 'Search by Name or Email',
                                        ])
                                    </div>
                                    <div class="col-3">
                                        <button type="submit" class="btn btn-warning btn-block">
                                        Search
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <!-- Projects table -->
                    <table class="table align-items-center table-flush" id="book-table">
                        <thead class="thead-light text-center">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Datetime</th>
                                <th scope="col">IP Address</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach ($data as $item)
                            <tr class="text-center">
                                <th scope="row">
                                    {{$item->id}}
                                </th>
                                <td>
                                    {{$item->name}}
                                </td>
                                <td>
                                    {{$item->subject}}
                                </td>
                                <td>
                                    {{$item->created_at}}
                                </td>
                                <td>
                                    {{$item->ip}}
                                </td>
                                <td>
                                    <a href="#" data-toggle="modal"
                                        data-target="#modal{{$item->id}}"><i class="fas fa-search"></i>
                                        Detail</a>
                                </td>
                                @include('admin.layouts.partial.modal-activity-log')
                            </tr>
                            @endforeach
                            </tr>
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

</div>
@endsection

@push('js')
<script src="{{ asset('argon') }}/vendor/chart.js/dist/Chart.min.js"></script>
<script src="{{ asset('argon') }}/vendor/chart.js/dist/Chart.extension.js"></script>
@endpush
