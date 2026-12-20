<!-- Modal 1 -->
<div class="modal fade" id="modal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,.05);">
                <h5 class="modal-title" id="exampleModalLabel">
                    <h3 class="mb-0">Detail Logs {{$item->id}}</h3>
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
                                <small class="text-uppercase text-muted font-weight-bold">ID</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->id}}
                            </div>
                        </div>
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
                                <small class="text-uppercase text-muted font-weight-bold">Subject</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->subject}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">URL</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->url}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">method</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->method}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">ip</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->ip}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Agent</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->agent}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Datetime</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{$item->created_at}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
