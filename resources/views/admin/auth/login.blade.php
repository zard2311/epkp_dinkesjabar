@extends('admin.layouts.app', ['class' => 'bg-default'])

@section('title')
    Login Petugas | {{ strtoupper(config('app.name')) }} - Dinas Kesehatan Jawa Barat
@endsection

@section('style')
<style>
    body {
        background: linear-gradient(135deg, #0f172a 0%, #0369a1 50%, #0284c7 100%) !important;
        min-height: 100vh;
    }

    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4.25rem 1rem 1.25rem 1rem;
    }

    @media (max-width: 767.98px) {
        .login-container {
            min-height: 100vh;
            align-items: center;
            padding: 4.5rem 0.9rem 1.5rem 0.9rem;
        }
        .login-header {
            padding: 1.15rem 1.25rem 0.95rem 1.25rem !important;
        }
        .login-header img {
            height: 42px !important;
        }
        .login-header h2 {
            font-size: 1.1rem !important;
        }
        .login-body {
            padding: 1.15rem 1.25rem !important;
        }
    }

    .login-card {
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.65);
        border-radius: 20px;
        box-shadow: 0 22px 45px -12px rgba(0, 0, 0, 0.28);
        overflow: hidden;
        width: 100%;
        max-width: 440px;
        margin: 0 auto;
    }

    .login-header {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 1.25rem 1.75rem 1rem 1.75rem;
        text-align: center;
        border-bottom: 1px solid #e2e8f0;
    }

    .login-header img {
        height: 46px;
        width: auto;
        object-fit: contain;
        margin-bottom: 0.45rem;
    }

    .login-header h2 {
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0.15rem;
        letter-spacing: -0.02em;
    }

    .login-header p {
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0;
    }

    .login-body {
        padding: 1.35rem 1.75rem 1.25rem 1.75rem;
    }

    /* Database Selector Cards */
    .db-selector-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 0.45rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .db-options-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-bottom: 1rem;
    }

    .db-option-card {
        position: relative;
    }

    .db-option-card input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .db-card-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 8px 6px;
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 0;
    }

    .db-card-label:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .db-option-card input[type="radio"]:checked + .db-card-label {
        background: #e0f2fe;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    .db-year-badge {
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .db-option-card input[type="radio"]:checked + .db-card-label .db-year-badge {
        color: #0284c7;
    }

    .db-status-tag {
        font-size: 0.68rem;
        font-weight: 600;
        color: #64748b;
        margin-top: 2px;
    }

    .db-option-card input[type="radio"]:checked + .db-card-label .db-status-tag {
        color: #0369a1;
        font-weight: 700;
    }

    /* Form Inputs */
    .form-group-modern {
        margin-bottom: 0.9rem;
    }

    .form-label-modern {
        font-size: 0.8rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 0.35rem;
        display: block;
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon-left {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 0.9rem;
        pointer-events: none;
    }

    .input-modern {
        width: 100%;
        padding: 0.62rem 1rem 0.62rem 2.5rem;
        font-size: 0.88rem;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        transition: all 0.2s ease;
        outline: none;
    }

    .input-modern:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.15);
    }

    .btn-toggle-password {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        font-size: 0.9rem;
    }

    .btn-toggle-password:hover {
        color: #0284c7;
    }

    .btn-login-submit {
        width: 100%;
        padding: 0.72rem;
        border-radius: 10px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: white;
        font-size: 0.95rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        box-shadow: 0 10px 20px -5px rgba(2, 132, 199, 0.4);
        transition: all 0.25s ease;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-login-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 24px -5px rgba(2, 132, 199, 0.5);
    }

    .login-footer-link {
        text-align: center;
        margin-top: 0.9rem;
        font-size: 0.8rem;
    }

    .login-footer-link a {
        color: #0284c7;
        font-weight: 600;
        text-decoration: none;
    }

    .login-footer-link a:hover {
        text-decoration: underline;
    }

    /* Alert Banner */
    .alert-banner {
        padding: 0.8rem 1rem;
        border-radius: 10px;
        background: #fee2e2;
        border: 1px solid #fca5a5;
        color: #991b1b;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1.2rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>
@endsection

@section('content')
<div class="login-container">
    <div class="login-card">
        <!-- Header -->
        <div class="login-header">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Dinas Kesehatan">
            <h2>E-PKP JAWA BARAT</h2>
            <p>Evaluasi Penilaian Kinerja Puskesmas</p>
        </div>

        <!-- Body -->
        <div class="login-body">
            @if (session('error-google'))
                <div class="alert-banner">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error-google') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert-banner" style="background:#fff3cd;border-color:#ffc107;color:#856404;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-banner">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form role="form" method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <!-- Database Year Selector -->
                <div class="db-selector-label">
                    <i class="fa-solid fa-database text-primary"></i> Pilih Database / Tahun Penilaian:
                </div>
                
                @php
                    $availableDatabases = \App\Services\PasswordSyncService::getAllowedDatabasesWithLabels();
                    $defaultSelected = array_key_first($availableDatabases) ?? 'dinkes_epkp2026';
                    $selectedDb = old('target_database', session('active_epkp_db', $defaultSelected));
                @endphp

                <div class="db-options-grid" style="{{ count($availableDatabases) > 2 ? 'grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));' : '' }}">
                    @foreach($availableDatabases as $dbName => $label)
                        @php
                            $year = str_replace(\App\Services\PasswordSyncService::DB_PREFIX, '', $dbName);
                            $isArsip = str_contains($label, 'Arsip');
                        @endphp
                        <div class="db-option-card">
                            <input type="radio" name="target_database" id="db_{{ $year }}" value="{{ $dbName }}" {{ $selectedDb == $dbName ? 'checked' : '' }}>
                            <label for="db_{{ $year }}" class="db-card-label">
                                <div class="db-year-badge">
                                    <i class="fa-solid {{ $isArsip ? 'fa-box-archive' : 'fa-calendar-check' }}"></i> EPKP {{ $year }}
                                </div>
                                <span class="db-status-tag">{{ $isArsip ? 'Data Arsip' : 'Data Terkini' }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                <!-- Email Input -->
                <div class="form-group-modern">
                    <label class="form-label-modern" for="email">Alamat Email</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope input-icon-left"></i>
                        <input class="input-modern" id="email" type="email" name="email" 
                               placeholder="nama@dinkes.jabarprov.go.id" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <!-- Password Input -->
                <div class="form-group-modern">
                    <label class="form-label-modern" for="password">Kata Sandi (Password)</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon-left"></i>
                        <input class="input-modern" id="password" type="password" name="password" 
                               placeholder="Masukkan kata sandi anda" required>
                        <button type="button" class="btn-toggle-password" id="togglePasswordBtn" onclick="togglePasswordVisibility()">
                            <i class="fa-regular fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="custom-control custom-control-alternative custom-checkbox mb-2">
                    <input class="custom-control-input" name="remember" id="customCheckLogin" type="checkbox" {{ old('remember') ? 'checked' : '' }}>
                    <label class="custom-control-label" for="customCheckLogin">
                        <span class="text-muted" style="font-size: 0.85rem;">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-login-submit">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Masuk ke Aplikasi
                </button>
            </form>

            <div class="login-footer-link">
                <a href="{{ url('/') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Landing Page</a>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>
@endsection
