@extends('admin.layouts.app', ['title' => __('Admin')])

@section('content')
@include('admin.users.partials.header', ['title' => __('Add Admin')])
<style>
    .input-lg {
    height: 46px;
    padding: 10px 16px;
    font-size: 14px;
    line-height: 1.33;
    border-radius: 6px;
    }
    .select2-container--default .select2-selection--single {
        height: 46px;
        padding: 10px 16px;
        font-size: 14px;
        line-height: 1.33;
        border-radius: 6px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        top: 85%;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 22px;
    }
    .select2-container--default .select2-selection--single {
        border: 1px solid #CCC;
    box-shadow: 0px 1px 1px rgba(0, 0, 0, 0.075) inset;
    transition: border-color 0.15s ease-in-out 0s, box-shadow 0.15s ease-in-out 0s;
    }
</style>
<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12 order-xl-1">
            <div class="card bg-secondary shadow">
                <div class="card-header bg-white border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">{{ __('Admin') }}</h3>
                        </div>
                        <div class="col-4 text-right">
                            <a href="{{ route('admin.admin_account') }}"
                                class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form id="user_create" method="post" action="{{ route('admin.admin_store') }}" autocomplete="off">
                        @csrf
                        <h6 class="heading-small text-muted mb-4">{{ __('Account information') }}</h6>
                        <div class="pl-lg-4">
                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group{{ $errors->has('code') ? ' has-danger' : '' }}">
                                        <label class="form-control-label" for="input-code">{{ __('Kode Instansi') }}</label> <span style="font-size: 10px;color:red;">*Wajib Diisi</span>
                                        <input type="text" name="code" id="input-code"
                                            class="form-control form-control-alternative{{ $errors->has('code') ? ' is-invalid' : '' }}"
                                            placeholder="{{ __('Nama Instansi') }}" value="{{ old('code') }}" required autofocus>

                                        @if ($errors->has('code'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('code') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                        <label class="form-control-label" for="input-name">{{ __('Nama Instansi') }}</label> <span style="font-size: 10px;color:red;">*Wajib Diisi</span>
                                        <input type="text" name="name" id="input-name"
                                            class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                            placeholder="{{ __('Nama Instansi') }}" value="{{ old('name') }}" required autofocus>

                                        @if ($errors->has('name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group{{ $errors->has('region_id') ? ' has-danger' : '' }}">
                                        <label class="form-control-label" for="input-name">{{ __('Daerah Instansi') }}</label> <span style="font-size: 10px;color:red;">*Wajib Diisi</span>
                                        <select name="region_id" class="form-control input-md{{ $errors->has('region_id') ? ' is-invalid' : '' }}"
                                            oninvalid="this.setCustomValidity('Pilih Daerah')"
                                            oninput="setCustomValidity('')" required="">
                                            <option value="">-- Pilih --</option>
                                            @foreach ($region as $item)
                                            <option value="{{ $item->id }}" @if(old('region_id') == $item->id) selected @endif>{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('region_id'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('region_id') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="form-group{{ $errors->has('email') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="input-email">{{ __('Email') }}</label> <span style="font-size: 10px;color:red;">*Wajib Diisi</span>
                                <input type="email" name="email" id="input-email"
                                    class="form-control form-control-alternative{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                    placeholder="{{ __('Email') }}" value="{{ old('email') }}" required>

                                @if ($errors->has('email'))
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                                @endif
                            </div>
                            <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="input-password">{{ __('Password') }}</label> <span style="font-size: 10px;color:red;">*Wajib Diisi</span>
                                <div class="input-group input-group-alternative">
                                    <input type="password" name="password" id="input-password"
                                        class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                        placeholder="{{ __('Password') }}" value="" required minlength="12"
                                        pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s]).{12,}"
                                        title="Minimal 12 karakter, mengandung huruf kapital, huruf nonkapital, angka, dan karakter spesial">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary px-3" type="button" onclick="toggleCreatePassword('input-password', 'icon-create-password')" title="Lihat/Sembunyikan Password">
                                            <i class="fa fa-eye" id="icon-create-password"></i>
                                        </button>
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    Minimal <strong>12 karakter</strong>, mengandung <strong>1 huruf kapital</strong>, <strong>1 huruf nonkapital</strong>, <strong>1 angka</strong>, dan <strong>1 karakter spesial</strong>.
                                </small>

                                @if ($errors->has('password'))
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                                @endif
                            </div>
                            <div class="form-group">
                                <label class="form-control-label"
                                    for="input-password-confirmation">{{ __('Confirm Password') }}</label> <span style="font-size: 10px;color:red;">*Wajib Diisi</span>
                                <div class="input-group input-group-alternative">
                                    <input type="password" name="password_confirmation" id="input-password-confirmation"
                                        class="form-control"
                                        placeholder="{{ __('Confirm Password') }}" value="" required minlength="12">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary px-3" type="button" onclick="toggleCreatePassword('input-password-confirmation', 'icon-create-confirm')" title="Lihat/Sembunyikan Password">
                                            <i class="fa fa-eye" id="icon-create-confirm"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <script>
                            function toggleCreatePassword(inputId, iconId) {
                                var input = document.getElementById(inputId);
                                var icon = document.getElementById(iconId);
                                if (!input) return;
                                if (input.type === 'password') {
                                    input.type = 'text';
                                    if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
                                } else {
                                    input.type = 'password';
                                    if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
                                }
                            }
                            </script>
                            <div class="form-group{{ $errors->has('roles') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="input-roles">{{ __('Role') }}</label>
                                {{-- <a href="#modal-help" data-toggle="modal" data-target="#modal-help" class="text-primary" style="font-size: 10px;">Butuh Bantuan?</a>  --}}
                                <span style="font-size: 10px;color:red;">*Wajib Diisi</span>
                                {{-- @include('admin.users.partials.help') --}}
                                {!! Form::select('roles[]', $roles,[], array('class' => 'form-control',$errors->has('roles') ? ' is-invalid' : '' )) !!}

                                @if ($errors->has('roles'))
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $errors->first('roles') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-success btn-block mt-4">{{ __('Save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('admin.layouts.footers.auth')

</div>

@endsection
