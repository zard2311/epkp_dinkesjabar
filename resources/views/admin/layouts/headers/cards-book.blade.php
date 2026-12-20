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
                                    <h5 class="card-title text-uppercase text-muted mb-0">Total Booking</h5>
                                    <span class="h2 font-weight-bold mb-0">
                                    {{ $b['total'] }}
                                    </span>
                                    <a href="{{ route('admin.book_status', 'success')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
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
                    <a href="{{ route('admin.book_status', 'booked')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Booked</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                        {{ $b['booked'] }}
                                        </span>
                                        <a href="{{ route('admin.book_status', 'booked')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-info text-white rounded-circle shadow">
                                            <i class="fas fa-ticket-alt"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.book_status', 'waiting confirmation')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Need Confirmation</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                        {{ $b['confirmation'] }}
                                        </span>
                                        <a href="{{ route('admin.book_status', 'waiting confirmation')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-warning text-white rounded-circle shadow">
                                            <i class="fas fa-clipboard-check"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.book_status', 'payment method')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Waiting Payment</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                        {{ $b['payment'] }}
                                        </span>
                                        <br>
                                        <a href="{{ route('admin.book_status', 'payment method')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-danger text-white rounded-circle shadow">
                                            <i class="fab fa-cc-visa"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </a>
                </div>
                
            </div>
            <div class="row mt-3">
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.book_status', 'success')}}">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Success Booked</h5>
                                    <span class="h2 font-weight-bold mb-0">
                                    {{ $b['success'] }}
                                    </span>
                                    <a href="{{ route('admin.book_status', 'success')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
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
                    <a href="{{ route('admin.book_status', 'pending')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Pending</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                        {{ $b['pending'] }}
                                        </span>
                                        <a href="{{ route('admin.book_status', 'pending')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-info text-white rounded-circle shadow">
                                            <i class="fas fa-hourglass-half"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.book_status', 'failed')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Failed</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                        {{ $b['failed'] }}
                                        </span>
                                        <br>
                                        <a href="{{ route('admin.book_status', 'failed')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-danger text-white rounded-circle shadow">
                                            <i class="fas fa-user-times"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.book_status', 'expired')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Expired / Declined</h5>
                                        <span class="h2 font-weight-bold mb-0">
                                        {{ $b['expired'] }}
                                        </span>
                                        <a href="{{ route('admin.book_status', 'expired')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-gray text-white rounded-circle shadow">
                                            <i class="fas fa-ban"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="header-body d-block d-sm-none">
            <!-- Card stats -->
            <div class="row">
                <div class="col-12">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Total Booking</h5>
                                    <span class="h2 font-weight-bold mb-0">
                                    {{ $b['total'] }}
                                    </span>
                                    <a href="{{ route('admin.book_status', 'success')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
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
                <div class="col-12">
                    <a href="{{ route('admin.book_status', 'success')}}">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Success Booked</h5>
                                    <span class="h2 font-weight-bold mb-0">
                                    {{ $b['success'] }}
                                    </span>
                                    <a href="{{ route('admin.book_status', 'success')}}"><h5 class="card-title text-uppercase text-muted mb-0">more info..</h5></a>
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