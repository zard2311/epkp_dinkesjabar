@extends('dashboard.layouts.app', ['class' => 'bg-default'])

@section('content')
@include('dashboard.layouts.headers.guest')

<div class="container mt--8 pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="card bg-secondary shadow border-0">
                <div class="card-body px-lg-5 py-lg-5">
                    <div class="text-center text-muted mb-4">
                        <small>{{ __('Reset Password') }}</small>
                    </div>
                    <form role="form" method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group{{ $errors->has('email') ? ' has-danger' : '' }} mb-3">
                            <div class="input-group input-group-alternative">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="ni ni-email-83"></i></span>
                                </div>
                                <input class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                    placeholder="{{ __('Email') }}" type="email" name="email"
                                    value="{{ $email ?? old('email') }}" required autofocus>
                            </div>
                            @if ($errors->has('email'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('email') }}</strong>
                            </span>
                            @endif
                        </div>
                        <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                            <div class="input-group input-group-alternative">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="ni ni-lock-circle-open"></i></span>
                                </div>
                                <input class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                <input id="reset-password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                    name="password" placeholder="{{ __('Password') }}" type="password" required
                                    minlength="12" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s]).{12,}"
                                    title="Minimal 12 karakter, mengandung huruf kapital, huruf nonkapital, angka, dan karakter spesial">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary px-3" type="button" onclick="toggleResetPassword('reset-password', 'icon-reset-pw')" title="Lihat/Sembunyikan Password">
                                        <i class="fa fa-eye" id="icon-reset-pw"></i>
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-1">
                                Minimal 12 karakter, mengandung 1 huruf kapital, 1 huruf nonkapital, 1 angka, dan 1 karakter spesial.
                            </small>
                            @if ($errors->has('password'))
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $errors->first('password') }}</strong>
                            </span>
                            @endif
                        </div>
                        <div class="form-group">
                            <div class="input-group input-group-alternative">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="ni ni-lock-circle-open"></i></span>
                                </div>
                                <input id="reset-password-confirm" class="form-control" placeholder="{{ __('Confirm Password') }}" type="password"
                                    name="password_confirmation" required minlength="12">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary px-3" type="button" onclick="toggleResetPassword('reset-password-confirm', 'icon-reset-pw-confirm')" title="Lihat/Sembunyikan Password">
                                        <i class="fa fa-eye" id="icon-reset-pw-confirm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <script>
                        function toggleResetPassword(inputId, iconId) {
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
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary my-4">{{ __('Reset Password') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection