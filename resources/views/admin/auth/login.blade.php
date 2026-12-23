@extends('admin.layouts.app', ['class' => 'bg-default'])

@section('title')
    Login Petugas | {{ strtoupper(config('app.name')) }} - Dinas Kesehatan Jawa Barat
@endsection

@section('style')
<style>
    body {
        background: #071426 !important;
        min-height: 100vh;
        overflow-x: hidden;
        position: relative;
    }

    /* Reset margin-left sidebar dari layout utama karena halaman login tidak memakai sidebar */
    .main-content,
    .main-content.smaller-nav {
        margin-left: 0 !important;
        width: 100% !important;
    }

    /* Ambient modern mesh background */
    .login-bg-canvas {
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background:
            radial-gradient(circle at 15% 20%, rgba(14, 165, 233, 0.28) 0%, transparent 45%),
            radial-gradient(circle at 85% 75%, rgba(20, 184, 166, 0.24) 0%, transparent 45%),
            radial-gradient(circle at 50% 50%, rgba(3, 105, 161, 0.18) 0%, transparent 60%),
            linear-gradient(135deg, #061224 0%, #0a2540 50%, #083344 100%);
    }

    .login-bg-grid {
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
        background-size: 26px 26px;
        mask-image: radial-gradient(ellipse at center, black 35%, transparent 80%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 35%, transparent 80%);
    }

    .login-orb {
        position: fixed;
        border-radius: 50%;
        filter: blur(70px);
        opacity: 0.45;
        z-index: 0;
        pointer-events: none;
        animation: floatOrb 12s ease-in-out infinite alternate;
    }

    .login-orb-1 {
        width: 320px;
        height: 320px;
        background: #0ea5e9;
        top: -60px;
        left: -60px;
    }

    .login-orb-2 {
        width: 280px;
        height: 280px;
        background: #14b8a6;
        bottom: -70px;
        right: -50px;
        animation-delay: -6s;
    }

    @keyframes floatOrb {
        0% { transform: translate(0, 0) scale(1); }
        100% { transform: translate(24px, 18px) scale(1.08); }
    }

    .login-container {
        position: relative;
        z-index: 2;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4.25rem 1.25rem 1.25rem 1.25rem;
    }

    .login-shell {
        width: 100%;
        max-width: 920px;
        border-radius: 24px;
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        background: rgba(255, 255, 255, 0.98);
        box-shadow:
            0 30px 70px -15px rgba(2, 8, 23, 0.65),
            0 0 0 1px rgba(255, 255, 255, 0.16);
        animation: cardEnter 0.45s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes cardEnter {
        from { opacity: 0; transform: translateY(14px) scale(0.985); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Left Showcase Panel */
    .login-showcase {
        position: relative;
        padding: 2.25rem 2rem;
        background: linear-gradient(155deg, #0b2239 0%, #0369a1 58%, #0f766e 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
    }

    .login-showcase::before {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.28) 0%, transparent 70%);
        top: -80px;
        right: -70px;
        pointer-events: none;
    }

    .login-showcase::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(45, 212, 191, 0.22) 0%, transparent 70%);
        bottom: -60px;
        left: -60px;
        pointer-events: none;
    }

    .showcase-top {
        position: relative;
        z-index: 1;
    }

    .showcase-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #e0f2fe;
        margin-bottom: 1.25rem;
    }

    .showcase-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 8px #34d399;
    }

    .showcase-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 1rem;
    }

    .showcase-logo-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.95);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        flex-shrink: 0;
    }

    .showcase-logo-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .showcase-brand-text h2 {
        font-size: 1.35rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.15;
    }

    .showcase-brand-text span {
        font-size: 0.74rem;
        color: #bae6fd;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .showcase-desc {
        font-size: 0.86rem;
        line-height: 1.55;
        color: rgba(241, 245, 249, 0.88);
        margin-bottom: 1.35rem;
    }

    .showcase-features {
        display: flex;
        flex-direction: column;
        gap: 9px;
        position: relative;
        z-index: 1;
    }

    .showcase-feature-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(8px);
    }

    .showcase-feature-icon {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: rgba(56, 189, 248, 0.22);
        color: #7dd3fc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    .showcase-feature-text strong {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.2;
    }

    .showcase-feature-text span {
        font-size: 0.71rem;
        color: #cbd5e1;
    }

    .showcase-footer {
        position: relative;
        z-index: 1;
        font-size: 0.72rem;
        color: rgba(226, 232, 240, 0.75);
        padding-top: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        margin-top: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Right Form Panel */
    .login-form-panel {
        padding: 2rem 2.25rem 1.75rem 2.25rem;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .mobile-brand-header {
        display: none;
        text-align: center;
        margin-bottom: 1rem;
    }

    .mobile-brand-header img {
        height: 44px;
        margin-bottom: 0.4rem;
    }

    .form-panel-head {
        margin-bottom: 1.15rem;
    }

    .form-panel-head h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0.2rem;
        letter-spacing: -0.02em;
    }

    .form-panel-head p {
        font-size: 0.82rem;
        color: #64748b;
        margin-bottom: 0;
    }

    /* Database Selector Cards */
    .db-selector-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 0.45rem;
        display: flex;
        align-items: center;
        gap: 6px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .db-options-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 9px;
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
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 9px 8px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 0;
    }

    .db-card-label:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .db-option-card input[type="radio"]:checked + .db-card-label {
        background: linear-gradient(135deg, #e0f2fe 0%, #f0fdfa 100%);
        border-color: #0284c7;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.16);
    }

    .db-year-badge {
        font-size: 0.92rem;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .db-option-card input[type="radio"]:checked + .db-card-label .db-year-badge {
        color: #0369a1;
    }

    .db-status-tag {
        font-size: 0.68rem;
        font-weight: 600;
        color: #64748b;
        margin-top: 2px;
    }

    .db-option-card input[type="radio"]:checked + .db-card-label .db-status-tag {
        color: #0f766e;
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
        transition: color 0.2s ease;
    }

    .input-modern {
        width: 100%;
        padding: 0.68rem 2.6rem 0.68rem 2.55rem;
        font-size: 0.88rem;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        color: #0f172a;
        transition: all 0.2s ease;
        outline: none;
    }

    .input-modern:focus {
        background: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.14);
    }

    .input-wrapper:focus-within .input-icon-left {
        color: #0284c7;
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
        transition: color 0.2s ease;
    }

    .btn-toggle-password:hover {
        color: #0284c7;
    }

    .btn-login-submit {
        width: 100%;
        padding: 0.78rem 1rem;
        border-radius: 12px;
        background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 50%, #0d9488 100%);
        background-size: 200% auto;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        box-shadow: 0 10px 24px -6px rgba(2, 132, 199, 0.5);
        transition: all 0.3s ease;
        margin-top: 0.35rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-login-submit:hover {
        background-position: right center;
        transform: translateY(-2px);
        box-shadow: 0 14px 28px -6px rgba(14, 165, 233, 0.55);
    }

    .btn-login-submit:active {
        transform: translateY(0);
    }

    .login-footer-link {
        text-align: center;
        margin-top: 0.95rem;
        font-size: 0.8rem;
    }

    .login-footer-link a {
        color: #0284c7;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s ease;
    }

    .login-footer-link a:hover {
        color: #0f766e;
        text-decoration: none;
    }

    /* Alert Banner */
    .alert-banner {
        padding: 0.72rem 0.95rem;
        border-radius: 10px;
        background: #fee2e2;
        border: 1px solid #fca5a5;
        color: #991b1b;
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 0.95rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    @media (max-width: 820px) {
        .login-shell {
            grid-template-columns: 1fr;
            max-width: 440px;
        }
        .login-showcase {
            display: none;
        }
        .mobile-brand-header {
            display: block;
        }
        .login-form-panel {
            padding: 1.5rem 1.4rem 1.35rem 1.4rem;
        }
    }

    @media (max-width: 575.98px) {
        .login-container {
            padding: 4.4rem 0.85rem 1.25rem 0.85rem;
        }
        .form-panel-head {
            text-align: center;
        }
        .form-panel-head h3 {
            font-size: 1.15rem;
        }
    }
</style>
@endsection

@section('content')
<div class="login-bg-canvas"></div>
<div class="login-bg-grid"></div>
<div class="login-orb login-orb-1"></div>
<div class="login-orb login-orb-2"></div>

<div class="login-container">
    <div class="login-shell">
        <!-- Left Showcase Panel -->
        <div class="login-showcase">
            <div class="showcase-top">
                <div class="showcase-pill">
                    <span class="showcase-pill-dot"></span>
                    Dinas Kesehatan Provinsi Jawa Barat
                </div>

                <div class="showcase-brand">
                    <div class="showcase-logo-box">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Dinas Kesehatan">
                    </div>
                    <div class="showcase-brand-text">
                        <h2>E-PKP JABAR</h2>
                        <span>Evaluasi Kinerja Puskesmas</span>
                    </div>
                </div>

                <p class="showcase-desc">
                    Platform terintegrasi untuk penilaian mandiri, validasi berjenjang, serta pemantauan capaian kinerja Puskesmas se-Jawa Barat.
                </p>

                <div class="showcase-features">
                    <div class="showcase-feature-item">
                        <div class="showcase-feature-icon"><i class="fa-solid fa-hospital"></i></div>
                        <div class="showcase-feature-text">
                            <strong>27 Kab/Kota Terintegrasi</strong>
                            <span>Pemantauan capaian Puskesmas tingkat Provinsi</span>
                        </div>
                    </div>
                    <div class="showcase-feature-item">
                        <div class="showcase-feature-icon"><i class="fa-solid fa-chart-pie"></i></div>
                        <div class="showcase-feature-text">
                            <strong>Klaster 1 s/d Lintas Klaster</strong>
                            <span>Penilaian Manajemen &amp; Upaya Kesehatan ILP</span>
                        </div>
                    </div>
                    <div class="showcase-feature-item">
                        <div class="showcase-feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="showcase-feature-text">
                            <strong>Validasi &amp; Laporan Real-Time</strong>
                            <span>Self-Assessment, Verifikasi Dinkes &amp; Ekspor PDF</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="showcase-footer">
                <span><i class="fa-solid fa-lock mr-1"></i> Akses Khusus Petugas Terdaftar</span>
                <span>v2.0 • Jabar</span>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="login-form-panel">
            <div class="mobile-brand-header">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Dinas Kesehatan">
            </div>

            <div class="form-panel-head">
                <h3>Selamat Datang</h3>
                <p>Pilih tahun data penilaian dan masuk dengan akun petugas Anda.</p>
            </div>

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

            <form role="form" method="POST" action="{{ route('admin.login.submit') }}" id="loginFormModern">
                @csrf

                <!-- Database Year Selector -->
                <div class="db-selector-label">
                    <i class="fa-solid fa-database text-primary"></i> Pilih Database / Tahun Penilaian
                </div>
                
                @php
                    $availableDatabases = \App\Services\PasswordSyncService::getAllowedDatabasesWithLabels();
                    $defaultSelected = array_key_first($availableDatabases) ?? 'dinkes_epkp2026';
                    $selectedDb = old('target_database', session('active_epkp_db', $defaultSelected));
                @endphp

                <div class="db-options-grid" style="{{ count($availableDatabases) > 2 ? 'grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));' : '' }}">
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
                        <span class="text-muted" style="font-size: 0.83rem;">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-login-submit" id="btnLoginSubmit">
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

    document.getElementById('loginFormModern')?.addEventListener('submit', function() {
        const btn = document.getElementById('btnLoginSubmit');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
        }
    });
</script>
@endsection
