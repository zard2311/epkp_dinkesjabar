<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>
    <!-- Favicon -->
    <link href="{{ asset('assets/img/dinkes_logo.ico') }}" rel="icon">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <!-- Icons -->
    <link href="{{ asset('argon') }}/vendor/nucleo/css/nucleo.css" rel="stylesheet">
    <link href="{{ asset('argon') }}/vendor/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Argon CSS -->
    <link type="text/css" href="{{ asset('argon') }}/css/argon.css?v=1.0.1" rel="stylesheet">
    <!-- Modern Admin Theme (Harmonized with Landing Page) -->
    <link type="text/css" href="{{ asset('css/admin-modern-theme.css') }}?v={{ time() }}" rel="stylesheet">
    <style>
        .swal-modal .swal-text {
            text-align: center;
        }

        .table-break-line {
            white-space: normal !important;
            word-wrap: break-word !important;
            max-width: 300px;
        }

        .table-break-line-medium {
            white-space: normal !important;
            word-wrap: break-word !important;
            max-width: 200px;
        }

        .table-break-line-small {
            white-space: normal !important;
            word-wrap: break-word !important;
            max-width: 150px;
        }

        /* Sidenav Base & Transition */
        #sidenav-main {
            z-index: 1050 !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .main-content {
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Desktop Layout (min-width: 768px) */
        @media (min-width: 768px) {
            #sidenav-main {
                position: fixed !important;
                top: 0;
                bottom: 0;
                left: 0;
                overflow-y: auto;
                width: 250px !important;
                max-width: 250px !important;
            }

            .main-content {
                margin-left: 250px !important;
            }

            /* Saat Sidebar Ditutup / Collapsed (navbar-width / not .expand) */
            #sidenav-main.navbar-width,
            #sidenav-main:not(.expand) {
                width: 76px !important;
                max-width: 76px !important;
                overflow-x: hidden !important;
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }

            .main-content.smaller-nav {
                margin-left: 76px !important;
            }

            #sidenav-main.navbar-width .navbar-brand-full,
            #sidenav-main:not(.expand) .navbar-brand-full,
            #sidenav-main.navbar-width .hide-smaller,
            #sidenav-main:not(.expand) .hide-smaller,
            #sidenav-main.navbar-width .sidebar-text,
            #sidenav-main:not(.expand) .sidebar-text {
                display: none !important;
            }

            #sidenav-main.navbar-width .navbar-brand-mini,
            #sidenav-main:not(.expand) .navbar-brand-mini {
                display: flex !important;
                justify-content: center;
                align-items: center;
            }

            #sidenav-main.navbar-width .brand-header-wrapper,
            #sidenav-main:not(.expand) .brand-header-wrapper {
                flex-direction: column !important;
                justify-content: center !important;
                align-items: center !important;
                gap: 8px;
            }

            #sidenav-main.navbar-width .toggle-btn,
            #sidenav-main:not(.expand) .toggle-btn {
                margin: 4px auto 0 !important;
                padding: 6px !important;
            }

            /* Icon Styling saat collapsed: centered, rounded pill background */
            #sidenav-main.navbar-width .navbar-nav,
            #sidenav-main:not(.expand) .navbar-nav {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            #sidenav-main.navbar-width .navbar-nav .nav-item,
            #sidenav-main:not(.expand) .navbar-nav .nav-item {
                margin: 6px 0 !important;
                display: flex;
                justify-content: center;
            }

            #sidenav-main.navbar-width .navbar-nav .nav-link,
            #sidenav-main:not(.expand) .navbar-nav .nav-link {
                width: 46px !important;
                height: 46px !important;
                padding: 0 !important;
                margin: 0 auto !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                border-radius: 12px !important;
                position: relative;
            }

            #sidenav-main.navbar-width .navbar-nav .nav-link i,
            #sidenav-main:not(.expand) .navbar-nav .nav-link i {
                margin-right: 0 !important;
                font-size: 1.15rem !important;
                width: auto !important;
                min-width: 0 !important;
            }

            #sidenav-main.navbar-width .navbar-nav .nav-link.active,
            #sidenav-main:not(.expand) .navbar-nav .nav-link.active,
            #sidenav-main.navbar-width .navbar-nav .nav-item.active .nav-link,
            #sidenav-main:not(.expand) .navbar-nav .nav-item.active .nav-link {
                box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35) !important;
            }

            #sidenav-main.navbar-width .navbar-nav .nav-link:before,
            #sidenav-main:not(.expand) .navbar-nav .nav-link:before {
                display: none !important;
            }
        }

        /* Mobile & Tablet Styles (max-width: 767.98px) */
        @media (max-width: 767.98px) {
            #sidenav-main {
                position: relative !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0.75rem 1rem !important;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
            }

            .main-content,
            .main-content.smaller-nav {
                margin-left: 0 !important;
                width: 100% !important;
            }

            #sidenav-main .navbar-collapse {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                bottom: 0 !important;
                width: 100vw !important;
                height: 100vh !important;
                max-height: 100vh !important;
                margin: 0 !important;
                padding: 1.25rem 1.5rem !important;
                background: #ffffff !important;
                z-index: 1060 !important;
                overflow-y: auto !important;
                border-radius: 0 !important;
            }

            #sidenav-main .navbar-collapse:not(.show) {
                display: none !important;
            }

            #sidenav-main .navbar-brand-full {
                display: flex !important;
            }

            #sidenav-main .navbar-brand-mini {
                display: none !important;
            }

            #sidenav-main .hide-smaller {
                display: block !important;
            }

            #sidenav-main .sidebar-text {
                display: inline !important;
            }

            /* Adjust top nav and container padding on mobile */
            .main-content .container-fluid {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            #navbar-main {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            /* Make top navbar items wrap gracefully on small screens */
            #navbar-main .navbar-nav {
                flex-direction: row !important;
                flex-wrap: wrap !important;
                gap: 6px;
            }

            #navbar-main .navbar-nav .nav-item {
                margin-right: 0 !important;
            }

            /* Responsive tables prevent overflow blowout */
            .table-responsive {
                border-radius: 12px;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            /* Negative margin adjustments on mobile */
            .container-fluid.mt--8,
            .container-fluid.mt--9,
            .container-fluid.mt--7 {
                margin-top: -3.5rem !important;
            }

            .header.pb-8 {
                padding-bottom: 5rem !important;
            }
        }
    </style>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>window.__swal1 = window.swal;</script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1/jquery.js"></script>
    @yield('style')
    @stack('css')
    <link rel="stylesheet" href="{{ asset('css/recommendation-widget.css') }}">
    @include('admin.dinkes.main._cluster_filter_compact_styles')
</head>

<body class="{{ $class ?? '' }}">
@include('sweetalert::alert')
<script>
    if (window.__swal1) {
        window.swal = window.__swal1;
    }
</script>
@auth('admin')
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    @include('admin.layouts.navbars.sidebar')
@endauth

<div class="main-content" id="mainContent">
    @include('admin.layouts.navbars.navbar')
    @yield('content')
</div>

@guest()
    @include('admin.layouts.footers.guest')
@endguest
<script src="{{ asset('argon') }}/vendor/jquery/dist/jquery.min.js"></script>
<script src="{{ asset('argon') }}/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{asset('assets/js/jspdf.min.js')}}"></script>
<script src="{{asset('assets/js/jspdf.plugin.autotable.js')}}"></script>
<script>
    $(document).ready(function () {
        // Hanya terapkan collapsed state pada desktop (lebar > 768px)
        if (window.innerWidth >= 768 && window.localStorage.getItem("toggle-btn") != null) {
            if (+window.localStorage.getItem("toggle-btn")) {
                var sidenav = document.querySelector("#sidenav-main");
                var mainContent = document.querySelector("#mainContent");
                if (sidenav) {
                    sidenav.classList.remove("expand");
                    sidenav.classList.add("navbar-width");
                }
                if (mainContent) {
                    mainContent.classList.add("smaller-nav");
                }
            }
        }
    });

    const hamBurger = document.querySelector(".toggle-btn");
    if (hamBurger) {
        hamBurger.addEventListener("click", function () {
            var sidenav = document.querySelector("#sidenav-main");
            var mainContent = document.querySelector("#mainContent");
            if (sidenav) {
                sidenav.classList.toggle("expand");
                sidenav.classList.toggle("navbar-width");
            }
            if (mainContent) {
                mainContent.classList.toggle("smaller-nav");
            }
            if (sidenav && !sidenav.classList.contains("expand")) {
                window.localStorage.setItem("toggle-btn", 1);
            } else {
                window.localStorage.setItem("toggle-btn", 0);
            }
        });
    }

    // Otomatis aktifkan Mobile Card Table untuk tabel Admin/Master (selain tabel yang punya layout custom sendiri)
    $(document).ready(function () {
        $('table.table.align-items-center.table-flush').each(function () {
            var $table = $(this);
            if (
                $table.hasClass('sub-assessment-table') ||
                $table.hasClass('val-table') ||
                $table.hasClass('unified-modal-table') ||
                $table.hasClass('card-paginated-table') ||
                $table.hasClass('no-mobile-card') ||
                $table.closest('#assessment-list-results, .perizinan-list-card, .collapse, .dashboard-table-scroll, #rtl-form').length > 0
            ) {
                return;
            }

            $table.addClass('mobile-card-table');
            $table.closest('.table-responsive').addClass('has-mobile-cards');

            var headers = [];
            $table.find('thead tr:first th').each(function () {
                headers.push($(this).text().replace(/\s+/g, ' ').trim());
            });

            $table.find('tbody tr').each(function () {
                var $tr = $(this);
                var $cells = $tr.children('th, td');
                if ($cells.length === 0) {
                    $tr.addClass('mobile-empty-tr');
                    return;
                }
                if ($cells.length === 1 && $cells.first().attr('colspan')) {
                    return;
                }
                $cells.each(function (idx) {
                    var $cell = $(this);
                    if (!$cell.attr('data-label')) {
                        var label = headers[idx] || (idx === $cells.length - 1 ? 'Action' : '');
                        $cell.attr('data-label', label);
                    }
                });
            });
        });
    });

    // Global CSRF Token Refresh & Keep-Alive (mencegah error 419 CSRF token mismatch)
    window.refreshCsrfToken = function () {
        @auth('admin')
        return fetch('{{ route("admin.csrf.token") }}', {
            method: 'GET',
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        }).then(function (res) {
            if (!res.ok) throw new Error('CSRF refresh failed: ' + res.status);
            return res.json();
        }).then(function (data) {
            if (data && data.token) {
                var meta = document.querySelector('meta[name="csrf-token"]');
                if (meta) meta.setAttribute('content', data.token);
                document.querySelectorAll('input[name="_token"]').forEach(function (inp) {
                    inp.value = data.token;
                });
                return data.token;
            }
            return null;
        });
        @else
        return Promise.resolve(null);
        @endauth
    };

    @auth('admin')
    setInterval(function () {
        window.refreshCsrfToken().catch(function () {});
    }, 15 * 60 * 1000);

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            window.refreshCsrfToken().catch(function () {});
        }
    });
    @endauth
</script>
<script defer src="{{ asset('js/recommendation-widget.js') }}"></script>
@stack('js')
<script>
    @include('admin.dinkes.main._cluster_filter_compact_script')
</script>

<!-- Argon JS -->
<script src="{{ asset('argon') }}/js/argon.js?v=1.0.0"></script>
</body>

</html>
