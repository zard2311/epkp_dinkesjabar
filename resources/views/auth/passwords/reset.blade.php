@extends('layouts.auth')

@section('content')

<section class="h-100">
    <div class="container h-100">
        <div class="row justify-content-md-center h-100">
            <div class="card-wrapper my-auto">
                <div class="card fat">
                    <div class="card-body">
                        <h4 class="card-title text-center">Reset Password</h4>
                        @if (session('status'))
                            <script>
                                $(document).ready(function () {
                                    swal("Success!", "{{ session('status') }}", "success");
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
                        <form method="POST" class="my-login-validation" action="{{ route('password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input id="email" type="email"
                                class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                                @error('email')
                                    <div class="invalid-feedback mt-1" role="alert" style="color:red">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Password</label>
                                <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password"
                                required autocomplete="new-password">
                                @error('password')
                                    <div class="invalid-feedback mt-1" role="alert" style="color:red">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Ketik Ulang Password</label>
                                <input id="password-confirm" type="password" class="form-control"
                                    name="password_confirmation" required autocomplete="new-password">
                                <div class="invalid-feedback">
                                    Password is required
                                </div>
                            </div>

                            <div class="form-group pt-2">
                                <button id="submit" type="submit" class="btn btn-primary btn-block">
                                    Reset Password
                                </button>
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
