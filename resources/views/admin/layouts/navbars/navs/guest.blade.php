<nav class="navbar navbar-top navbar-horizontal navbar-expand-md navbar-dark" style="z-index: 1030;">
    <div class="container px-3 px-md-4">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" style="height: 34px; margin-right: 10px;" alt="Logo">
            <span class="font-weight-bold text-white" style="letter-spacing: 0.5px; font-size: 0.95rem;">{{ config('app.name', 'E-PKP JABAR') }}</span>
        </a>
        <div class="ml-auto">
            <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary text-white border-white px-3">
                <i class="fa-solid fa-house mr-1"></i> Beranda
            </a>
        </div>
    </div>
</nav>