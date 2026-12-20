<div class="header bg-green pb-8 pt-3 pt-md-8">

    <div class="container-fluid">

        <div class="header-body d-none d-sm-block">
            <!-- Card stats -->
            <div class="row">
                <div class="col-xl-3 col-lg-6">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Total Anak</h5>
                                    <span class="h2 font-weight-bold mb-0">
                                    {{ $b['total'] }}
                                    </span>
                                    <a href="{{ route('admin.anak')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                </div>
                                <div class="col-auto">
                                    <div class="icon icon-shape bg-primary text-white rounded-circle shadow">
                                    <i class="fas fa-users"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.anak_status', 1)}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Galala</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                        {{ $b['galala'] }}
                                        </span>
                                        <a href="{{ route('admin.anak_status', 1)}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-success text-white rounded-circle shadow">
                                            <i class="fas fa-check-double"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.anak_status', 2)}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Hative Kecil</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                        {{ $b['hative_kecil'] }}
                                        </span>
                                        <a href="{{ route('admin.anak_status', 2)}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-success text-white rounded-circle shadow">
                                            <i class="fas fa-check-double"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.anak_status', 3)}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Desa Lainnya</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                        {{ $b['lainnya'] }}
                                        </span>
                                        <br>
                                        <a href="{{ route('admin.anak_status', 3)}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-success text-white rounded-circle shadow">
                                            <i class="fas fa-check-double"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>