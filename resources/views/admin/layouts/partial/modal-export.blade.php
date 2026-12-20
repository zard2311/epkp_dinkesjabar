<!-- Modal -->
<div class="modal fade text-left" id="export" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Export To Excel</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('admin.penilaian.export')}}" method="post">
                @csrf
                <div class="modal-body">
                    <h4 class="mb-1 text-center">TENTUKAN BULAN/TAHUN EXPORT DATA</h4>
                    <input type="hidden" name="id" value="{{ $indikator->id }}">
                    <div class="form-group">
                        <label for="date">
                            <h5>Bulan/Tahun</h5>
                        </label>
                        @if($indikator->pengumpulan_data == 1)
                            <input type="month"
                            class="form-control @if($errors->any()) {{ $errors->has('date') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                            name="date" id="date" value="{{ \Carbon\Carbon::now()->format('Y-m') }}" max="5">
                        @else
                            <select name="search" class="form-control {{ $errors->has('search') ? ' is-invalid' : '' }}"
                                oninvalid="this.setCustomValidity('Pilih Tahun')"
                                oninput="setCustomValidity('')" required="">
                                <option value="">-- Pilih Tahun --</option>
                                @foreach ($year as $item)
                                <option value="{{ $item->id }}" @if(request('search') == $item->id) selected @endif>{{ $item->year }}</option>
                                @endforeach
                            </select>
                        @endif
                        @error('date')
                        <small class="text-danger">
                            {{ $errors->first('date') }}
                        </small>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Export to Excel</button>
                </div>
            </form>
        </div>
    </div>
</div>