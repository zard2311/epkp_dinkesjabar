@extends('admin.layouts.app')
@section('title')
Role Management
@endsection
@section('content')
@include('admin.layouts.headers.without-card')

<div class="container-fluid mt--7">
    <div class="row align-items-center">
        <div class="col-lg-6 col-7">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Role Management</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">{{ __('Role Management') }}</h3>
                        </div>
                        {{-- @canany(['role-create', 'role-edit']) --}}
                        <div class="col-4 text-right">
                            <a href="{{ route('admin.role.create') }}"
                                class="btn btn-sm btn-primary">{{ __('Add Role') }}</a>
                        </div>
                        {{-- @endcanany --}}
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
                                <th scope="col">{{ __('Name') }}</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($data != null)
                                @foreach ($data as $user)
                                @include('admin.pkm.roles.partials.show')
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-icon-only text-light" href="#" role="button"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                            <a class="dropdown-item" data-toggle="modal"
                                                data-target="#view{{$user->id}}">View</a>
                                            <a href="{{ route('admin.role.edit',$user->id) }}" class="dropdown-item">Edit</a>
                                            <form action="{{ route('admin.role.destroy', $user->id) }}" method="post" id="delete{{ $user->id }}">
                                                @csrf
                                                @method('delete')
                                                <button type="button" class="dropdown-item" onclick="delete{{ $user->id }}()">
                                                    {{ __('Delete') }}
                                                </button>
                                            <script>
                                                function delete{{ $user->id }}() {
                                                    swal({
                                                        title: "Are you sure?",
                                                        text: "Role {{$user->name}} will be deleted.",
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
