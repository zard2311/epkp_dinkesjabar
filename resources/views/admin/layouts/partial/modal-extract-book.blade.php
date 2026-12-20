<!-- Modal -->
<div class="modal fade text-left" id="extract" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Extract To Excel</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('admin.book_excel')}}" method="post">
                @csrf
                <div class="modal-body">
                    <h4 class="mb-1 text-center">TENTUKAN RANGE TANGGAL EXTRACT</h4>
                    <input type="hidden" name="id" value="2">
                    <div class="form-group">
                        <label for="date_awal">
                            <h5>Dari Tanggal</h5>
                        </label>
                        <input type="date"
                            class="form-control @if($errors->any()) {{ $errors->has('date_awal') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                            name="date_awal" id="date_awal" value="{{ Carbon\Carbon::now()->format('m/d/Y') }}" max="5">
                        @error('number')
                        <small class="text-danger">
                            {{ $errors->first('date_awal') }}
                        </small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="date_akhir">
                            <h5>Sampai Tanggal</h5>
                        </label>
                        <input type="date"
                            class="form-control @if($errors->any()) {{ $errors->has('date_akhir') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                            name="date_akhir" id="date_akhir" value="{{old('date_akhir')}}" max="5">
                        @error('date_akhir')
                        <small class="text-danger">
                            {{ $errors->first('date_akhir') }}
                        </small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="status">
                            <h5>Status</h5>
                        </label>
                        <select name="status" value="" style="height:auto;"
                            class="form-control @if($errors->any()) {{$errors->has('status') ? 'is-invalid' :  'is-valid'}} @endif">
                            <option value="all" selected>All</option>
                            <option value="booked">Booked</option>
                            <option value="payment method">Waiting Payment</option>
                            <option value="pending">Pending</option>
                            <option value="failed">Failed</option>
                            <option value="expired">Expired</option>
                            <option value="success">Success</option>
                        </select>
                        @error('status')
                        <small class="text-danger">
                            {{ $errors->first('status') }}
                        </small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="payment">
                            <h5>Payment</h5>
                        </label>
                        <select name="payment" value="" style="height:auto;"
                            class="form-control @if($errors->any()) {{$errors->has('payment') ? 'is-invalid' :  'is-valid'}} @endif">
                            <option value="all" selected>All</option>
                            <option value="midtrans">Midtrans</option>
                            <option value="manual">Manual</option>
                        </select>
                        @error('payment')
                        <small class="text-danger">
                            {{ $errors->first('payment') }}
                        </small>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Extract to Excel</button>
                </div>
            </form>
        </div>
    </div>
</div>
