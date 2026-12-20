<!-- Top navbar -->
<nav class="navbar navbar-top navbar-expand-md navbar-dark" id="navbar-main">
    <div class="container-fluid">
        <!-- Brand / Title -->
        <div class="d-none d-lg-inline-block text-white font-weight-bold" style="font-size: 0.95rem;">
            <i class="fa-solid fa-hospital-user mr-2 text-info"></i> {{ config('app.name', 'E-PKP JABAR') }}
        </div>

        <ul class="navbar-nav align-items-center ml-auto d-flex">
            <!-- Database Switcher Dropdown -->
            <li class="nav-item dropdown mr-0 mr-md-3">
                <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @php
                        $isArsip = str_contains($activeEpkpDbLabel ?? '', 'Arsip');
                    @endphp
                    <span class="badge badge-pill badge-lg {{ $isArsip ? 'badge-warning' : 'badge-success' }} py-2 px-3 db-switcher-badge" style="font-size: 0.85rem; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <i class="fa-solid fa-database mr-1"></i> 
                        <strong>{{ $activeEpkpDbLabel ?? 'Database EPKP' }}</strong>
                        <i class="fa-solid fa-chevron-down ml-1" style="font-size: 0.7rem;"></i>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right" style="min-width: 250px;">
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0"><i class="fa-solid fa-server mr-1"></i> Pilih Database Aktif</h6>
                    </div>
                    @if(!empty($availableEpkpDatabases))
                        @foreach($availableEpkpDatabases as $dbName => $label)
                            @php
                                $isActive = ($activeEpkpDb ?? '') == $dbName;
                                $isItemArsip = str_contains($label, 'Arsip');
                            @endphp
                            <a href="{{ route('admin.switch.db', ['db' => $dbName]) }}" class="dropdown-item {{ $isActive ? 'active font-weight-bold' : '' }}">
                                <i class="fa-solid {{ $isItemArsip ? 'fa-box-archive text-warning' : 'fa-calendar-check text-success' }}"></i>
                                <span>{{ $label }}</span>
                                @if($isActive)
                                    <span class="badge {{ $isItemArsip ? 'badge-warning' : 'badge-success' }} ml-auto float-right">Aktif</span>
                                @endif
                            </a>
                        @endforeach
                    @endif
                </div>
            </li>

            <!-- User Menu (Hidden on mobile because sidebar top bar already has mobile user menu) -->
            <li class="nav-item dropdown d-none d-md-block">
                <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle bg-white text-primary font-weight-bold">
                            @if(auth('admin')->check() && auth('admin')->user()->img)
                                <img alt="User avatar" src="{{ asset(auth('admin')->user()->img) }}">
                            @else
                                <i class="fa-solid fa-user"></i>
                            @endif
                        </span>
                        <div class="media-body ml-2 d-none d-lg-block">
                            <span class="mb-0 text-sm font-weight-bold text-white">{{ auth('admin')->check() ? auth('admin')->user()->name : 'User' }}</span> <br>
                            <span class="mb-0 text-xs text-light">{{ auth('admin')->check() && auth('admin')->user()->roles->isNotEmpty() ? auth('admin')->user()->getRoleNames()->first() : 'Petugas' }}</span>
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">{{ __('Selamat Datang!') }}</h6>
                    </div>
                    <a href="{{ route('admin.profile') }}" class="dropdown-item">
                        <i class="ni ni-single-02 text-primary"></i>
                        <span>{{ __('Profil Saya') }}</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('admin.logout') }}" class="dropdown-item">
                        <i class="ni ni-user-run text-danger"></i>
                        <span>{{ __('Keluar (Logout)') }}</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>
