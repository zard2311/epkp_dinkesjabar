<!-- Modal 1 -->
<div class="modal fade" id="modal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,.05);">
                <h5 class="modal-title" id="exampleModalLabel">
                    <h3 class="mb-0">View Participant {{$item->id}}</h3>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">UID</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->uid}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">E-BIB</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->bib}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Identity</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->identity}}
                            </div>
                        </div>
                        @if($item->books->tickets->kategori == 3)
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">NIM</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->community}}
                            </div>
                        </div>
                        @endif
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Name</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->name}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Gender</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->gender}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Birthdate</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->birthdate}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Email</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->email}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Telp</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->tel}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Emergency
                                    Number</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->emergency}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Address</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->address}}, {{$item->post}}</p>
                            </div>
                        </div>
                        @if($item->courier)
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Kurir Antar</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->courier}}-{{ $item->service }} (Rp.{{ number_format($item->service_cost, 0, ',', '.') }})
                            </div>
                        </div>
                        @else
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Kurir Antar</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                Disatukan dengan participant list pertama
                            </div>
                        </div>
                        @endif
                        @if($item->books->tickets->kategori != 2)
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Size
                                    Tshirt</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->size}}
                            </div>
                        </div>
                        @endif
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Medical</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->medical}}
                            </div>
                        </div>
                        @if($item->absensi == 1)
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Status</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                <span class="badge badge-success">Sudah Diambil</span>
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Waktu Pengambilan</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->absensi_at}}
                            </div>
                        </div>
                        @endif
                        @if($item->books->tickets->kategori == 3)
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">KTM/ID Lainnya</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                <img src="{{ asset('civitas_telkom/'.$item->img) }}" alt="Image" class="img-fluid">
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
