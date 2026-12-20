@extends('layouts.auth')

@section('content')
<section class="h-100">
    <div class="container h-100">
        <div class="row justify-content-md-center h-100">
            <div class="card-wrapper my-auto">
                <div class="card fat">
                    <div class="card-body">
                        <h4 class="card-title text-center">Register</h4>
                        @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

                @endif
                        <form method="POST" class="my-login-validation" novalidate=""  action="{{ route('register') }}">
                            @csrf
                            <div class="form-group">
                                <label for="name">Nama</label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                            value="{{ old('name') }}" placeholder="Ketikkan nama anda" required autocomplete="name"
                            autofocus>
                                <div class="invalid-feedback">
                                    What's your name?
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email">Alamat Email</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" placeholder="Ketikkan email anda" required
                            autocomplete="email">
                                <div class="invalid-feedback">
                                    Your email is invalid
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="password">Password</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                            name="password" placeholder="Ketikkan password anda" required autocomplete="new-password">
                                <div class="invalid-feedback">
                                    Password is required
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="password">Ketik Ulang Password</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                        placeholder="Ketikkan kembali password anda" required autocomplete="new-password">
                                <div class="invalid-feedback">
                                    Password is required
                                </div>
                            </div>

                            <div class="form-group pt-2">
                                <button type="submit" class="btn btn-primary btn-block">
                                    Register
                                </button>
                            </div>
                            <div class="mt-4 text-center">
                                Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                            </div>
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
