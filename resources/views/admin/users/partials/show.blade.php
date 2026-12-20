<!-- Modal 1 -->
<div class="modal fade" id="view{{$user->id}}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,.05);">
                <h5 class="modal-title" id="exampleModalLabel">
                    <h3 class="mb-0">Detail {{ $user->name }}</h3>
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
                                <small class="text-uppercase text-muted font-weight-bold">Name</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                {{ucwords($user->name)}}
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
                                {{$user->email}}
                            </div>
                        </div>
                        <div class="row py-2 align-items-center">
                            <div class="col-sm-3">
                                <small class="text-uppercase text-muted font-weight-bold">Role</small>
                            </div>
                            <div class="col-sm-1">
                                <small class="text-uppercase text-muted font-weight-bold">:</small>
                            </div>
                            <div class="col-sm-8">
                                @if(!empty($user->roles))
                                    @foreach($user->roles as $key => $v)
                                    @if($key != 0)|@endif {{ $v->name }}
                                    @endforeach
                                @endif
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
