<nav class="navbar navbar-vertical fixed-left navbar-expand-md navbar-light bg-white expand" id="sidenav-main">
    <div class="container-fluid">
        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#sidenav-collapse-main"
                aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Brand -->
        <div class="d-flex justify-content-between align-items-center flex-grow-1 flex-md-grow-0 w-md-100 py-1 py-md-2 brand-header-wrapper">
            <a class="navbar-brand navbar-brand-full pt-0 pb-0 d-flex align-items-center text-decoration-none mx-auto mx-md-0" href="{{ route('admin.main.assessment.index') }}">
                <img src="{{ asset('images/logo.png') }}" class="navbar-brand-img mr-2" alt="Logo" style="max-height: 40px; width: auto; object-fit: contain;">
                <div class="brand-text-wrapper text-left">
                    <span class="font-weight-800 brand-name" style="font-size: 1.05rem; color: #0f172a; letter-spacing: -0.02em; display: block; line-height: 1.1;">E-PKP JABAR</span>
                    <span class="text-xs text-primary font-weight-700 brand-sub" style="letter-spacing: 0.04em;">DINKES PROVINSI</span>
                </div>
            </a>
            <!-- Mini Brand (Visible when sidebar collapsed) -->
            <a class="navbar-brand-mini text-decoration-none pt-1 pb-1" href="{{ route('admin.main.assessment.index') }}" style="display: none;" title="E-PKP JABAR">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="max-height: 32px; width: auto; object-fit: contain;">
            </a>
            <i class="fa-solid fa-bars toggle-btn d-none d-md-block text-muted" style="cursor: pointer; font-size: 1.1rem; padding: 6px;" title="Perlebar / Ciutkan Sidebar"></i>
        </div>

        <!-- User (Mobile) -->
        <ul class="nav align-items-center d-md-none">
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                   aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle bg-primary text-white">
                            @if(auth('admin')->check() && auth('admin')->user()->img)
                                <img alt="Image placeholder" src="{{ asset(auth('admin')->user()->img) }}">
                            @else
                                <i class="fa-solid fa-user"></i>
                            @endif
                        </span>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">{{ __('Selamat Datang!') }}</h6>
                    </div>
                    <a href="{{ route('admin.profile') }}" class="dropdown-item">
                        <i class="fa-solid fa-user-gear text-primary"></i>
                        <span>{{ __('Profil Saya') }}</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('admin.logout') }}" class="dropdown-item">
                        <i class="fa-solid fa-arrow-right-from-bracket text-danger"></i>
                        <span>{{ __('Keluar') }}</span>
                    </a>
                </div>
            </li>
        </ul>

        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="sidenav-collapse-main">
            <!-- Collapse header -->
            <div class="navbar-collapse-header d-md-none">
                <div class="row align-items-center">
                    <div class="col-8 collapse-brand">
                        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                            <img src="{{ asset('images/logo.png') }}" style="max-height: 35px;" class="mr-2">
                            <span class="font-weight-bold text-dark">E-PKP JABAR</span>
                        </a>
                    </div>
                    <div class="col-4 collapse-close text-right">
                        <button type="button" class="navbar-toggler" data-toggle="collapse"
                                data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false"
                                aria-label="Toggle sidenav">
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Navigation Heading -->
            <h6 class="navbar-heading text-muted hide-smaller mt-3 mb-2" style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8;">Menu Utama</h6>

            <!-- Navigation -->
            <ul class="navbar-nav">
                @hasanyrole('SuperAdmin')
                <li class="nav-item {{ Request::routeIs('admin.main.dashboard.prov') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.main.dashboard.prov')}}" title="{{ __('Dashboard Provinsi') }}">
                        <i class="fa-solid fa-chart-line text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Dashboard Provinsi') }}</span>
                    </a>
                </li>
                @endhasanyrole

                @hasanyrole('SuperAdmin|Kabupaten')
                <li class="nav-item {{ Request::routeIs('admin.main.dashboard.online-users') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.main.dashboard.online-users')}}" title="{{ __('Pengguna Online') }}">
                        <i class="fa-solid fa-users text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Pengguna Online') }}</span>
                    </a>
                </li>
                @endhasanyrole

                @hasanyrole('SuperAdmin|Kabupaten')
                <li class="nav-item {{ Request::routeIs('admin.main.dashboard.dinkes') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.main.dashboard.dinkes')}}" title="{{ __('Dashboard Kab/Kota') }}">
                        <i class="fa-solid fa-city text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Dashboard Kab/Kota') }}</span>
                    </a>
                </li>
                @endhasanyrole

                @hasanyrole('SuperAdmin|Kabupaten|Puskesmas')
                <li class="nav-item {{ Request::routeIs('admin.main.dashboard.all') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.main.dashboard.all')}}" title="{{ __('Dashboard Puskesmas') }}">
                        <i class="fa-solid fa-hospital text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Dashboard Puskesmas') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::routeIs('admin.main.assessment.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.main.assessment.index')}}" title="{{ __('Penilaian Kinerja Puskesmas') }}">
                        <i class="fa-solid fa-clipboard-check text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Penilaian Kinerja Puskesmas') }}</span>
                    </a>
                </li>
                @endhasanyrole

                @hasanyrole('SuperAdmin|Kabupaten|Puskesmas|PTSP')
                <li class="nav-item {{ Request::routeIs('admin.main.perizinan.index', 'admin.main.perizinan.kab.detail', 'admin.main.perizinan.prov.surat.detail', 'admin.main.perizinan.prov.ba-preview.view', 'admin.main.perizinan.prov.ba-manual.view') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.main.perizinan.index')}}" title="{{ __('Perizinan Puskesmas') }}">
                        <i class="fa-solid fa-file-signature text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Perizinan Puskesmas') }}</span>
                    </a>
                </li>
                @endhasanyrole

                @unless(auth('admin')->user()->hasRole('PTSP'))
                <li class="nav-item">
                    <a class="nav-link" href="https://api.whatsapp.com/send?phone=6285721508649" target="_blank" rel="noopener noreferrer" title="{{ __('Kontak Aduan') }}">
                        <i class="fa-brands fa-whatsapp text-success mr-2" style="font-size: 1.1rem;"></i>
                        <span class="sidebar-text">{{ __('Kontak Aduan') }}</span>
                    </a>
                </li>
                @endunless
            </ul>

            @unless(auth('admin')->user()->hasRole('PTSP'))
            <!-- Divider -->
            <hr class="my-3 hide-smaller" style="border-color: #f1f5f9;">
            <h6 class="navbar-heading text-muted hide-smaller mb-2" style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8;">Pengaturan & Master</h6>
            <h6 class="navbar-heading text-muted show-smaller text-center" title="Pengaturan & Master"><i class="fa-solid fa-gear"></i></h6>
            
            <ul class="navbar-nav mb-md-3">
                @hasanyrole('SuperAdmin|Kabupaten')
                <li class="nav-item {{ Request::routeIs('admin.admin_account') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.admin_account')}}" title="Admin Account">
                        <i class="fa-solid fa-users-gear text-primary mr-2"></i>
                        <span class="sidebar-text">Admin Account</span>
                    </a>
                </li>
                @endhasanyrole

                @role('SuperAdmin')
                <li class="nav-item {{ Request::routeIs('admin.role.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.role.index')}}" title="Roles">
                        <i class="fa-solid fa-user-shield text-primary mr-2"></i>
                        <span class="sidebar-text">Roles</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::routeIs('admin.permission.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.permission.index')}}" title="Permissions">
                        <i class="fa-solid fa-key text-primary mr-2"></i>
                        <span class="sidebar-text">Permissions</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::routeIs('admin.master.category.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.master.category.index')}}" title="{{ __('Kategori Penilaian') }}">
                        <i class="fa-solid fa-folder-tree text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Kategori Penilaian') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::routeIs('admin.master.indicator.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.master.indicator.index')}}" title="{{ __('Indikator Penilaian') }}">
                        <i class="fa-solid fa-sliders text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Indikator Penilaian') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::routeIs('admin.master.category_management.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.master.category_management.index')}}" title="{{ __('Kategori Management') }}">
                        <i class="fa-solid fa-folder-open text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Kategori Management') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::routeIs('admin.master.indicator_management.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.master.indicator_management.index')}}" title="{{ __('Indikator Management') }}">
                        <i class="fa-solid fa-gauge-high text-primary mr-2"></i>
                        <span class="sidebar-text">{{ __('Indikator Management') }}</span>
                    </a>
                </li>
                @endrole

                @hasanyrole('SuperAdmin|Kabupaten|Puskesmas')
                <li class="nav-item {{ Request::routeIs('admin.activity_log') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.activity_log')}}" title="Activity Logs">
                        <i class="fa-solid fa-clock-rotate-left text-primary mr-2"></i>
                        <span class="sidebar-text">Activity Logs</span>
                    </a>
                </li>
                <li class="nav-item {{ Request::routeIs('admin.profile') ? 'active' : '' }}">
                    <a class="nav-link" href="{{route('admin.profile')}}" title="Account Settings">
                        <i class="fa-solid fa-user-gear text-primary mr-2"></i>
                        <span class="sidebar-text">Account Settings</span>
                    </a>
                </li>
                @endhasanyrole
            </ul>
            @endunless
        </div>
    </div>
</nav>
