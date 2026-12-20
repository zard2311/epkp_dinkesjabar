@extends('admin.layouts.app')
@section('title')
Admin Management
@endsection
@section('content')
@include('admin.layouts.headers.without-card')

<style>
    .card .table-responsive {
        overflow-x: auto;
        overflow-y: visible;
    }
</style>



<div class="container-fluid mt--7">
    <div class="row align-items-center mb-2">
        <div class="col-12 col-lg-6 mb-2 mb-lg-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Admin Management</li>
                </ol>
            </nav>
        </div>
        <div class="col-12 col-lg-6 text-left text-lg-right">
            <a href="{{ route('admin.admin_create') }}" class="btn btn-primary w-100 w-sm-auto">
            + Add Account</a>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-0">Admin Management</h3><small class="mb-0">List Admin yang telah melakukan registrasi akun</small>
                        </div>
                        <div class="col text-right">
                            <!-- <a href="" class="btn btn-sm btn-primary">See all</a> -->
                            <form action="" method="get">
                            <div class="row">
                                    <div class="col-md-9 col-12">
                                        @include('admin.dinkes.main._search_input_with_clear', [
                                            'placeholder' => 'Search by Name or Email',
                                        ])
                                    </div>
                                    <div class="col-md-3 col-12 mt-md-0 mt-2">
                                        <button type="submit" class="btn btn-warning btn-block">
                                        Search
                                        </button>
                                    </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    @if (session('status'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">{{ __('ID') }}</th>
                                <th scope="col">{{ __('Code') }}</th>
                                <th scope="col">{{ __('Name') }}</th>
                                <th scope="col">{{ __('Email') }}</th>
                                <th scope="col">{{ __('Daerah') }}</th>
                                <th scope="col">{{ __('Creation Date') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($data != null)
                                @foreach ($data as $user)
                                @include('admin.users.partials.show')
                                @include('admin.users.partials.reset_password')
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td class="font-weight-bold">{{ $user->code }}</td>
                                    <td class="font-weight-bold">{{ $user->name }} <br>
                                    <span class="font-weight-light">{{ $user->roles[0]->name ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                    </td>
                                    <td>{{ $user->region ? $user->region->name : '-' }}</td>
                                    <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($user->status == 1)
                                        <span class="badge badge-success">Active</span>
                                        @else
                                        <span class="badge badge-danger">Blocked</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <div class="dropdown">
                                            <a class="btn btn-sm btn-icon-only text-light" href="#" role="button"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                <a class="dropdown-item" data-toggle="modal"
                                                    data-target="#view{{$user->id}}">View</a>
                                                <a href="{{ route('admin.admin_edit',$user->id) }}" class="dropdown-item">Edit</a>
                                                @if($user->status ==1)
                                                <form action="{{ route('admin.admin_blokir', $user->id) }}" method="post" id="blokir{{ $user->id }}">
                                                    @csrf
                                                    <button type="button" class="dropdown-item" onclick="blokir{{ $user->id }}()">
                                                        {{ __('Blokir') }}
                                                    </button>
                                                    <script>
                                                        function blokir{{ $user->id }}() {
                                                            swal({
                                                                title: "Are you sure?",
                                                                text: "Account {{$user->name}} will be blocked.",
                                                                icon: "warning",
                                                                buttons: true,
                                                                dangerMode: true,
                                                            }).then((willDelete) => {
                                                                if (willDelete) {
                                                                    $("#blokir{{ $user->id }}").submit();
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
                                                </form>
                                                @else
                                                <form action="{{ route('admin.admin_unblokir', $user->id) }}" method="post" id="unblokir{{ $user->id }}">
                                                    @csrf
                                                    <button type="button" class="dropdown-item" onclick="unblokir{{ $user->id }}()">
                                                        {{ __('Unblokir') }}
                                                    </button>
                                                    <script>
                                                        function unblokir{{ $user->id }}() {
                                                            swal({
                                                                title: "Are you sure?",
                                                                text: "Account {{$user->name}} will be activated.",
                                                                icon: "warning",
                                                                buttons: true,
                                                                dangerMode: true,
                                                            }).then((willDelete) => {
                                                                if (willDelete) {
                                                                    $("#unblokir{{ $user->id }}").submit();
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
                                                </form>
                                                @endif
                                                <a class="dropdown-item" data-toggle="modal" data-target="#admin{{$user->id}}">Reset Password</a>
                                                <form action="{{ route('admin.admin_delete', $user->id) }}" method="post" id="delete{{ $user->id }}">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="button" class="dropdown-item" onclick="delete{{ $user->id }}()">
                                                        {{ __('Delete') }}
                                                    </button>
                                                    <script>
                                                        function delete{{ $user->id }}() {
                                                            swal({
                                                                title: "Are you sure?",
                                                                text: "Account {{$user->name}} will be deleted.",
                                                                icon: "warning",
                                                                buttons: true,
                                                                dangerMode: true,
                                                            }).then((willDelete) => {
                                                                if (willDelete) {
                                                                    $("#delete{{ $user->id }}").submit();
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
                                                </form>

                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="card-footer py-4">
                    <nav class="d-flex justify-content-end" aria-label="...">
                        @if($data != null)
                        {{ $data->links('pagination::bootstrap-4') }}
                        @endif
                    </nav>
                </div>
            </div>
        </div>
    </div>

    @include('admin.layouts.footers.auth')
</div>
@endsection
