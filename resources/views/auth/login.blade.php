@extends('layouts.auth')

@section('content')

<section class="h-100">
    <div class="container h-100">
        <div class="row justify-content-md-center h-100">
            <div class="card-wrapper my-auto">
                <div class="card fat">
                    <div class="card-body">
                        <h4 class="card-title text-center">Login</h4>
                        @if (session('error-google'))
                            <script>
                                $(document).ready(function () {
                                    swal("Error!", "{{ session('error-google') }}", "error");
                                });

                            </script>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form method="POST" class="my-login-validation" action="{{ route('login') }}">
                            @csrf
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror "
                            name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                @error('email')
                                    <div class="invalid-feedback mt-1" role="alert" style="color:red">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Password
                                    <a href="{{ url('/password/reset') }}" class="float-right">
                                        Lupa Password?
                                    </a>
                                </label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror @error('email') is-invalid @enderror "
                                name="password" required autocomplete="current-password">
                                @error('password')
                                    <div class="invalid-feedback mt-1" role="alert" style="color:red">
                                        {{ $message }}
                                    </div>
                                @enderror
                                @error('email')
                                    <div class="invalid-feedback mt-1" role="alert" style="color:red">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group pt-2">
                                <button type="submit" class="btn btn-primary btn-block">
                                    Login
                                </button>
                            </div>
                            @if (Route::has('register'))
                            <div class="mt-4 text-center">
                                Belum punya akun? <a href="{{ route('register') }}">Registrasi Akun</a>
                            </div>
                            @endif
                            <div class="text-center">
                                atau terhubung dengan
                            </div>
                            <div class="text-center mt-3">
                                <a href="login/facebook"><img src="assets/img/facebook.svg" width="8%" alt=""></a>
                                <a href="login/google"><img src="assets/img/google.png" width="8%" alt=""></a>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="footer">
                    &copy; Copyright <strong><span>PKM Hative Kecil</span></strong>. All Rights Reserved
                    <div class="credits">
                        Collaboration With <a href="https://coredinatelab.id/">Coredinate Lab</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
