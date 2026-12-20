<div class="header bg-green pb-8 pt-3 pt-md-8">

    <div class="container-fluid">

        <div class="header-body">
            <!-- Card stats -->
            <div class="row">
            <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.book_status', 'success')}}">
                    <div class="card card-stats mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <h5 class="card-title text-uppercase text-muted mb-0">Success Booked</h5>
                                    <span class="h3 font-weight-bold mb-0">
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
                    <a href="{{ route('admin.participant')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Participant</h5>
                                        <span class="h3 font-weight-bold mb-0">
                                            {{ $participant }}
                                        </span>
                                        <a href="{{ route('admin.participant')}}">
                                            <h5 class="card-title text-uppercase text-muted mb-0">more info..</h5>
                                        </a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-success text-white rounded-circle shadow">
                                            <i class="fas fa-users"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.income')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Gross Income</h5>
                                        <span class="h3 font-weight-bold mb-0">
                                            Rp.{{number_format(($i['income_midtrans']+$i['income_manual']+$i['ongkir_manual']+$i['ongkir_midtrans']), 0, ',', '.')}}
                                        </span>
                                        <a href="{{ route('admin.income')}}">
                                            <h5 class="card-title text-uppercase text-muted mb-0">more info..</h5>
                                        </a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-success text-white rounded-circle shadow">
                                            <i class="fas fa-money-bill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.income')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Fee & Tax</h5>
                                        <span class="h3 font-weight-bold mb-0">
                                            Rp.{{number_format($i['fee']+($i['ongkir_midtrans']*2/100), 0, ',', '.')}}
                                        </span>
                                        <br>
                                        <a href="{{ route('admin.income')}}">
                                            <h5 class="card-title text-uppercase text-muted mb-0">more info..</h5>
                                        </a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-danger text-white rounded-circle shadow">
                                            <i class="fas fa-hand-holding-usd"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.donation')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Gross Donation</h5>
                                        <span class="h3 font-weight-bold mb-0">
                                            Rp.{{number_format($donation, 0, ',', '.')}}
                                        </span>
                                        <br>
                                        <a href="{{ route('admin.donation')}}">
                                            <h5 class="card-title text-uppercase text-muted mb-0">more info..</h5>
                                        </a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-success text-white rounded-circle shadow">
                                            <i class="fas fa-money-bill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-lg-6">
                    <a href="{{ route('admin.donation')}}">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Tax Donation</h5>
                                        <span class="h3 font-weight-bold mb-0">
                                            Rp.{{number_format($i['fee_donation'], 0, ',', '.')}}
                                        </span>
                                        <br>
                                        <a href="{{ route('admin.donation')}}">
                                            <h5 class="card-title text-uppercase text-muted mb-0">more info..</h5>
                                        </a>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-danger text-white rounded-circle shadow">
                                            <i class="fas fa-hand-holding-usd"></i>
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
