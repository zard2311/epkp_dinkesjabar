@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h3 class="mb-0">
                                @if(!empty($isKabupaten))
                                    Pengguna Puskesmas Sedang Online (15 Menit Terakhir)
                                @else
                                    Pengguna Sedang Online (15 Menit Terakhir)
                                @endif
                            </h3>
                            @if(!empty($isKabupaten) && !empty($regionName))
                                <div class="mt-1">
                                    <span class="badge badge-pill badge-primary px-3 py-1" style="font-size: 0.78rem;">
                                        <i class="fas fa-map-marker-alt mr-1"></i> Wilayah: {{ $regionName }}
                                    </span>
                                    <small class="text-muted ml-2 font-weight-500">
                                        <i class="fas fa-info-circle mr-1"></i> Dibatasi hanya menampilkan akun Puskesmas di wilayah Anda.
                                    </small>
                                </div>
                            @endif
                        </div>
                        <div class="mt-2 mt-md-0">
                            <span class="badge badge-success px-3 py-2 shadow-sm font-weight-bold" style="font-size: 0.85rem; border-radius: 8px;">
                                <i class="fas fa-signal mr-1"></i> Total Online: {{ $onlineUsers->count() }} Pengguna
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        @php
                            // Menggunakan filter manual untuk kompatibilitas maksimal
                            $onlineEpkp = $onlineUsers->filter(function($user) {
                                return isset($user->current_activity) && $user->current_activity === 'epkp';
                            });
                            
                            $onlinePerizinan = $onlineUsers->filter(function($user) {
                                return isset($user->current_activity) && $user->current_activity === 'perizinan';
                            });
                            
                            $onlineLainnya = $onlineUsers->filter(function($user) {
                                $activity = isset($user->current_activity) ? $user->current_activity : null;
                                return !in_array($activity, ['epkp', 'perizinan']);
                            });
                        @endphp
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <div style="border-top: 4px solid #2dce89; background-color: #f4fdf8; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); height: 100%;">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0" style="color: #2dce89;"><i class="fas fa-circle mr-1" style="font-size: 0.75rem;"></i> Mengerjakan EPKP</h5>
                                        <span class="badge badge-pill badge-success">{{ $onlineEpkp->count() }}</span>
                                    </div>
                                    <ul class="pl-0 mb-0" style="list-style: none; max-height: 600px; overflow-y: auto;">
                                        @forelse($onlineEpkp as $ou)
                                            <li class="mb-2 p-2 bg-white rounded shadow-sm border">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <span class="font-weight-600 text-dark d-block" style="font-size: 0.85rem;">{{ $ou->name ?? 'User ' . ($ou->id ?? 'Unknown') }}</span>
                                                        @if(!empty($ou->region_name))
                                                            <small class="text-muted d-block" style="font-size: 0.75rem;">
                                                                <i class="fas fa-map-marker-alt text-danger mr-1"></i>{{ $ou->region_name }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                    <div class="text-right">
                                                        @if(!empty($ou->active_db))
                                                            <span class="badge badge-light border text-muted" style="font-size: 0.65rem;">{{ $ou->active_db }}</span>
                                                        @endif
                                                        @if(!empty($ou->last_activity))
                                                            <small class="text-muted d-block" style="font-size: 0.68rem;">
                                                                {{ \Carbon\Carbon::parse($ou->last_activity)->diffForHumans() }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </li>
                                        @empty
                                            <li class="p-3 text-center bg-white rounded border"><small class="text-muted">Tidak ada pengguna online</small></li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div style="border-top: 4px solid #11cdef; background-color: #f4fcff; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); height: 100%;">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0" style="color: #11cdef;"><i class="fas fa-circle mr-1" style="font-size: 0.75rem;"></i> Mengerjakan Perizinan</h5>
                                        <span class="badge badge-pill badge-info">{{ $onlinePerizinan->count() }}</span>
                                    </div>
                                    <ul class="pl-0 mb-0" style="list-style: none; max-height: 600px; overflow-y: auto;">
                                        @forelse($onlinePerizinan as $ou)
                                            <li class="mb-2 p-2 bg-white rounded shadow-sm border">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <span class="font-weight-600 text-dark d-block" style="font-size: 0.85rem;">{{ $ou->name ?? 'User ' . ($ou->id ?? 'Unknown') }}</span>
                                                        @if(!empty($ou->region_name))
                                                            <small class="text-muted d-block" style="font-size: 0.75rem;">
                                                                <i class="fas fa-map-marker-alt text-danger mr-1"></i>{{ $ou->region_name }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                    <div class="text-right">
                                                        @if(!empty($ou->active_db))
                                                            <span class="badge badge-light border text-muted" style="font-size: 0.65rem;">{{ $ou->active_db }}</span>
                                                        @endif
                                                        @if(!empty($ou->last_activity))
                                                            <small class="text-muted d-block" style="font-size: 0.68rem;">
                                                                {{ \Carbon\Carbon::parse($ou->last_activity)->diffForHumans() }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </li>
                                        @empty
                                            <li class="p-3 text-center bg-white rounded border"><small class="text-muted">Tidak ada pengguna online</small></li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div style="border-top: 4px solid #8898aa; background-color: #f8f9fa; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); height: 100%;">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0" style="color: #525f7f;"><i class="fas fa-circle mr-1" style="font-size: 0.75rem; color: #8898aa;"></i> Aktivitas Lainnya</h5>
                                        <span class="badge badge-pill badge-secondary">{{ $onlineLainnya->count() }}</span>
                                    </div>
                                    <ul class="pl-0 mb-0" style="list-style: none; max-height: 600px; overflow-y: auto;">
                                        @forelse($onlineLainnya as $ou)
                                            <li class="mb-2 p-2 bg-white rounded shadow-sm border">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <span class="font-weight-600 text-dark d-block" style="font-size: 0.85rem;">{{ $ou->name ?? 'User ' . ($ou->id ?? 'Unknown') }}</span>
                                                        @if(!empty($ou->region_name))
                                                            <small class="text-muted d-block" style="font-size: 0.75rem;">
                                                                <i class="fas fa-map-marker-alt text-danger mr-1"></i>{{ $ou->region_name }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                    <div class="text-right">
                                                        @if(!empty($ou->active_db))
                                                            <span class="badge badge-light border text-muted" style="font-size: 0.65rem;">{{ $ou->active_db }}</span>
                                                        @endif
                                                        @if(!empty($ou->last_activity))
                                                            <small class="text-muted d-block" style="font-size: 0.68rem;">
                                                                {{ \Carbon\Carbon::parse($ou->last_activity)->diffForHumans() }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </li>
                                        @empty
                                            <li class="p-3 text-center bg-white rounded border"><small class="text-muted">Tidak ada pengguna online</small></li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
