<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-PKP JABAR | Evaluasi Penilaian Kinerja Puskesmas Dinas Kesehatan Jawa Barat</title>
    <link rel="icon" href="{{ asset('assets/img/dinkes_logo.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --primary-light: #e0f2fe;
            --secondary: #10b981;
            --secondary-dark: #059669;
            --accent: #f59e0b;
            --dark: #0f172a;
            --dark-surface: #1e293b;
            --light-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --shadow-glow: 0 10px 30px -5px rgba(2, 132, 199, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--light-bg);
            color: var(--text-main);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s ease;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .brand-subtitle {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.92rem;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0.7rem 1.4rem;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: var(--shadow-glow);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(2, 132, 199, 0.4);
            color: white;
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-dark);
            border: 1.5px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        .btn-secondary {
            background: #ffffff;
            color: var(--dark);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
        }

        .btn-secondary:hover {
            background: #f1f5f9;
        }

        /* Hero Section */
        .hero {
            padding: 9rem 1.5rem 5rem 1.5rem;
            position: relative;
            background: radial-gradient(circle at 80% 20%, rgba(2, 132, 199, 0.08) 0%, transparent 50%),
                        radial-gradient(circle at 10% 80%, rgba(16, 185, 129, 0.08) 0%, transparent 40%);
        }

        .hero-container {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 3.5rem;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: var(--primary-light);
            color: var(--primary-dark);
            border-radius: 9999px;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(2, 132, 199, 0.2);
        }

        .hero-title {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.18;
            color: var(--dark);
            margin-bottom: 1.25rem;
            letter-spacing: -0.03em;
        }

        .hero-title span {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
            max-width: 580px;
            line-height: 1.7;
        }

        .hero-cta {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2.5rem;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .stat-item h3 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--dark);
        }

        .stat-item p {
            font-size: 0.82rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Hero Visual / Card */
        .hero-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-xl);
            position: relative;
        }

        .hero-card::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 22px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            z-index: -1;
            opacity: 0.3;
        }

        .card-header-badge {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .status-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            background-color: var(--secondary);
            border-radius: 50%;
            margin-right: 6px;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 12px;
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 10px;
            transition: all 0.2s ease;
        }

        .feature-item:hover {
            background: var(--primary-light);
            transform: translateX(4px);
        }

        .feature-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            box-shadow: var(--shadow-sm);
            flex-shrink: 0;
        }

        .feature-text h4 {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 2px;
        }

        .feature-text p {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        /* Section Features */
        .section {
            padding: 5rem 1.5rem;
        }

        .section-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 3.5rem auto;
        }

        .section-tag {
            color: var(--primary);
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.5rem;
            display: block;
        }

        .section-title {
            font-size: 2.3rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .section-desc {
            color: var(--text-muted);
            font-size: 1.02rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
        }

        .card-service {
            background: white;
            border-radius: 18px;
            padding: 2.2rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card-service:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
            border-color: rgba(2, 132, 199, 0.4);
        }

        .card-service .icon-wrapper {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 1.5rem;
        }

        .card-service h3 {
            font-size: 1.22rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.75rem;
        }

        .card-service p {
            color: var(--text-muted);
            font-size: 0.92rem;
            line-height: 1.65;
        }

        /* Steps Section */
        .steps-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .step-card {
            background: white;
            border-radius: 16px;
            padding: 1.8rem;
            border: 1px solid var(--border-color);
            position: relative;
        }

        .step-number {
            position: absolute;
            top: 1.2rem;
            right: 1.5rem;
            font-size: 2rem;
            font-weight: 800;
            color: rgba(2, 132, 199, 0.12);
        }

        .step-card h4 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--dark);
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }

        .step-card p {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* CTA Banner */
        .cta-banner {
            margin: 4rem 0 2rem 0;
            background: linear-gradient(135deg, #0f172a 0%, #0369a1 100%);
            border-radius: 24px;
            padding: 4rem 2rem;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-banner h2 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .cta-banner p {
            font-size: 1.05rem;
            color: #cbd5e1;
            max-width: 600px;
            margin: 0 auto 2rem auto;
        }

        /* Footer */
        .footer {
            background: white;
            border-top: 1px solid var(--border-color);
            padding: 3.5rem 1.5rem 2rem 1.5rem;
        }

        .footer-container {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 2.5rem;
        }

        .footer-brand p {
            color: var(--text-muted);
            font-size: 0.88rem;
            margin-top: 1rem;
            max-width: 380px;
        }

        .footer-col h5 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 1.2rem;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 0.6rem;
        }

        .footer-col ul li a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.88rem;
            transition: color 0.2s ease;
        }

        .footer-col ul li a:hover {
            color: var(--primary);
        }

        .footer-bottom {
            max-width: 1280px;
            margin: 0 auto;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        @media (max-width: 992px) {
            .hero-container {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }
            .hero-title {
                font-size: 2.5rem;
            }
            .footer-container {
                grid-template-columns: 1fr;
            }
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Top Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Dinkes Jabar">
                <div class="brand-text">
                    <span class="brand-title">E-PKP JABAR</span>
                    <span class="brand-subtitle">Dinas Kesehatan Jawa Barat</span>
                </div>
            </a>

            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#fitur">Fitur Utama</a></li>
                <li><a href="#alur">Alur Penilaian</a></li>
                <li><a href="#informasi">Informasi ILP</a></li>
            </ul>

            <div class="nav-actions">
                @auth('admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                        <i class="fa-solid fa-gauge-high"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('admin.login') }}" class="btn btn-primary">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Sistem
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="hero-container">
            <div>
                <div class="hero-badge">
                    <i class="fa-solid fa-shield-heart"></i> Sistem Penilaian Mutu & Kinerja Terpadu
                </div>
                <h1 class="hero-title">
                    Evaluasi Penilaian Kinerja Puskesmas <span>Jawa Barat</span>
                </h1>
                <p class="hero-desc">
                    Platform digital resmi Dinas Kesehatan Provinsi Jawa Barat untuk standardisasi self-assessment, verifikasi perizinan, dan pemantauan mutu Puskesmas berbasis Integrasi Layanan Primer (ILP).
                </p>
                <div class="hero-cta">
                    <a href="{{ route('admin.login') }}" class="btn btn-primary" style="padding: 0.85rem 1.8rem; font-size: 1rem;">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Masuk / Login E-PKP
                    </a>
                    <a href="#fitur" class="btn btn-secondary" style="padding: 0.85rem 1.8rem; font-size: 1rem;">
                        <i class="fa-solid fa-circle-info"></i> Pelajari Fitur
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <h3>27</h3>
                        <p>Kabupaten / Kota</p>
                    </div>
                    <div class="stat-item">
                        <h3>1.000+</h3>
                        <p>Puskesmas Terintegrasi</p>
                    </div>
                    <div class="stat-item">
                        <h3>100%</h3>
                        <p>Digital & Akuntabel</p>
                    </div>
                </div>
            </div>

            <!-- Hero Visual Card -->
            <div class="hero-card">
                <div class="card-header-badge">
                    <div>
                        <span class="status-dot"></span>
                        <strong style="font-size: 0.9rem; color: var(--dark);">Sistem Aktif & Terpantau</strong>
                    </div>
                    <span style="font-size: 0.78rem; font-weight: 700; background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 6px;">
                        Tahun 2026 / 2025
                    </span>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Self-Assessment Instrumen 1 - 6</h4>
                        <p>Pengisian capaian indikator kinerja dan manajemen Puskesmas.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon" style="color: var(--secondary);">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Validasi Tim Asesor Dinkes</h4>
                        <p>Pemeriksaan dan verifikasi dokumen oleh Dinkes Kab/Kota & Provinsi.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon" style="color: var(--accent);">
                        <i class="fa-solid fa-file-contract"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Berita Acara & RTL Otomatis</h4>
                        <p>Penerbitan BA digital dan rencana tindak lanjut perbaikan mutu.</p>
                    </div>
                </div>

                <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px dashed var(--border-color); text-align: center;">
                    <a href="{{ route('admin.login') }}" style="text-decoration: none; color: var(--primary); font-size: 0.88rem; font-weight: 700;">
                        Buka Portal Login Petugas <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" id="fitur" style="background: white;">
        <div class="section-container">
            <div class="section-header">
                <span class="section-tag">Keunggulan Sistem</span>
                <h2 class="section-title">Fitur Komprehensif untuk Penguatan Mutu Pelayanan</h2>
                <p class="section-desc">E-PKP dirancang untuk mempermudah evaluasi kinerja berjenjang dari Puskesmas hingga Provinsi Jawa Barat.</p>
            </div>

            <div class="features-grid">
                <div class="card-service">
                    <div class="icon-wrapper">
                        <i class="fa-solid fa-database"></i>
                    </div>
                    <h3>Multi-Database & Multi-Tahun</h3>
                    <p>Dukungan pengelolaan data multi-tahun (EPKP 2026 dan arsip 2025) yang dapat diakses secara instan dan fleksibel saat login.</p>
                </div>

                <div class="card-service">
                    <div class="icon-wrapper" style="background: #ecfdf5; color: #10b981;">
                        <i class="fa-solid fa-cubes"></i>
                    </div>
                    <h3>Integrasi Layanan Primer (ILP)</h3>
                    <p>Mendukung klasterisasi ILP: Manajemen, Ibu & Anak, Usia Dewasa-Lansia, Penanggulangan Penyakit Menular, dan Lintas Klaster.</p>
                </div>

                <div class="card-service">
                    <div class="icon-wrapper" style="background: #fef3c7; color: #f59e0b;">
                        <i class="fa-solid fa-stamp"></i>
                    </div>
                    <h3>Verifikasi Dokumen & Perizinan</h3>
                    <p>Checklist kelengkapan dokumen permohonan, verifikasi tim teknis, serta approval surat rekomendasi perizinan terpadu.</p>
                </div>

                <div class="card-service">
                    <div class="icon-wrapper" style="background: #f3e8ff; color: #a855f7;">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3>Skoring & Rekapitulasi Real-Time</h3>
                    <p>Kalkulasi nilai capaian secara otomatis dengan dashboard visualisasi performa dan manajemen Puskesmas se-Jawa Barat.</p>
                </div>

                <div class="card-service">
                    <div class="icon-wrapper" style="background: #fee2e2; color: #ef4444;">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <h3>Ekspor Berita Acara & Laporan</h3>
                    <p>Generasi otomatis Berita Acara (BA) format resmi, rekapitulasi Excel, dan laporan penilaian untuk arsip dan monitoring.</p>
                </div>

                <div class="card-service">
                    <div class="icon-wrapper" style="background: #e0e7ff; color: #6366f1;">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h3>Akses Berjenjang Aman</h3>
                    <p>Manajemen hak akses terstruktur untuk Petugas Puskesmas, Admin Dinkes Kab/Kota, Verifikator Provinsi, dan PTSP.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Kerja -->
    <section class="section" id="alur" style="background: var(--light-bg);">
        <div class="section-container">
            <div class="section-header">
                <span class="section-tag">Alur Kerja</span>
                <h2 class="section-title">Tahapan Penilaian Kinerja & Perizinan</h2>
                <p class="section-desc">Proses penilaian dilaksanakan secara transparan, berjenjang, dan terekam dengan akurat.</p>
            </div>

            <div class="steps-wrapper">
                <div class="step-card">
                    <span class="step-number">01</span>
                    <i class="fa-solid fa-file-pen" style="font-size: 1.6rem; color: var(--primary);"></i>
                    <h4>1. Pengisian Mandiri</h4>
                    <p>Puskesmas mengisi data identitas, instrumen penilaian, dan mengunggah dokumen bukti pendukung.</p>
                </div>

                <div class="step-card">
                    <span class="step-number">02</span>
                    <i class="fa-solid fa-list-check" style="font-size: 1.6rem; color: var(--secondary);"></i>
                    <h4>2. Verifikasi Kab/Kota</h4>
                    <p>Dinkes Kabupaten/Kota meninjau kelengkapan dokumen dan menerbitkan surat permohonan verifikasi ke Provinsi.</p>
                </div>

                <div class="step-card">
                    <span class="step-number">03</span>
                    <i class="fa-solid fa-user-check" style="font-size: 1.6rem; color: var(--accent);"></i>
                    <h4>3. Validasi Provinsi</h4>
                    <p>Tim asesor Dinkes Provinsi Jawa Barat memvalidasi hasil penilaian dan memberikan skor final serta catatan RTL.</p>
                </div>

                <div class="step-card">
                    <span class="step-number">04</span>
                    <i class="fa-solid fa-award" style="font-size: 1.6rem; color: #8b5cf6;"></i>
                    <h4>4. Penerbitan BA & RTL</h4>
                    <p>Penerbitan Berita Acara penilaian terverifikasi dan pemantauan rencana tindak lanjut perbaikan mutu.</p>
                </div>
            </div>

            <!-- CTA Banner -->
            <div class="cta-banner">
                <h2>Siap Mengakses Aplikasi E-PKP?</h2>
                <p>Silakan masuk menggunakan akun resmi yang telah terdaftar pada Dinas Kesehatan Provinsi Jawa Barat.</p>
                <a href="{{ route('admin.login') }}" class="btn btn-primary" style="background: white; color: var(--primary-dark); font-weight: 700; padding: 0.9rem 2.2rem; font-size: 1.05rem;">
                    <i class="fa-solid fa-lock-open"></i> Masuk ke Halaman Login
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="informasi">
        <div class="footer-container">
            <div class="footer-brand">
                <div class="brand">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Dinkes Jabar" style="height: 48px;">
                    <div class="brand-text">
                        <span class="brand-title">E-PKP JAWA BARAT</span>
                        <span class="brand-subtitle">Dinas Kesehatan Jawa Barat</span>
                    </div>
                </div>
                <p>
                    Sistem Evaluasi dan Penilaian Kinerja Puskesmas Pemerintah Daerah Provinsi Jawa Barat.
                    Jl. Pasteur No. 25, Kota Bandung, Jawa Barat.
                </p>
            </div>

            <div class="footer-col">
                <h5>Navigasi</h5>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#fitur">Fitur Sistem</a></li>
                    <li><a href="#alur">Alur Penilaian</a></li>
                    <li><a href="{{ route('admin.login') }}">Login Petugas</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Kontak & Bantuan</h5>
                <ul>
                    <li><a href="#"><i class="fa-solid fa-envelope"></i> dinkes@jabarprov.go.id</a></li>
                    <li><a href="#"><i class="fa-solid fa-globe"></i> diskes.jabarprov.go.id</a></li>
                    <li><a href="#"><i class="fa-solid fa-phone"></i> (022) 4203752</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Dinas Kesehatan Pemerintah Daerah Provinsi Jawa Barat. Hak Cipta Dilindungi.</p>
            <p>E-PKP ILP Versi Modern</p>
        </div>
    </footer>

</body>
</html>
