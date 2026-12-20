@extends('admin.layouts.app')
@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.1/css/lightbox.min.css"
          integrity="sha256-tBxlolRHP9uMsEFKVk+hk//ekOlXOixLKvye5W2WR5c=" crossorigin="anonymous"/>
    @include('admin.dinkes.main._page_back_nav_styles')
@endpush
@section('title')
    {{$title}}
@endsection
@section('content')
    @include('admin.layouts.partial.header', ['title' => $title])
    <div class="container-fluid mt--7">
        @include('admin.dinkes.main._page_back_nav', [
            'backUrl' => route('admin.main.assessment.index'),
            'breadcrumbTitle' => 'Edit',
            'breadcrumbMiddle' => '<a href="' . route('admin.main.assessment.index') . '">' . e($title) . '</a>',
        ])
        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <h3 class="mb-0">{{ __('Edit Penilaian Kinerja') }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 order-xl-2 mb-5 mb-xl-0 mt-3">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ route('admin.main.assessment.update', Crypt::encryptString($data->id)) }}"
                              method="POST" role="form" class="contactForm">
                            @csrf
                            @method('patch')
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-control-label">Tahun <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <input type="text" name="year" id="year" placeholder="Masukkan Nama Kategori"
                                               value="{{ $data->year }}"
                                               class="form-control input-md{{ $errors->has('year') ? ' is-invalid' : '' }}"
                                               oninvalid="this.setCustomValidity('Masukkan Nama Kategori')"
                                               oninput="setCustomValidity('')" required="">
                                        @if ($errors->has('year'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('year') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <label class="form-control-label">Jenis Laporan <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <select name="type" id="type"
                                                class="form-control @if($errors->any()) {{ $errors->has('type') ? 'is-invalid' :  'is-valid'}} @endif">
                                            <option value="1" @if($data->type == 1) selected @endif>Laporan Triwulan 1
                                            </option>
                                            <option value="2" @if($data->type == 2) selected @endif>Laporan Triwulan 2
                                            </option>
                                            <option value="3" @if($data->type == 3) selected @endif>Laporan Triwulan 3
                                            </option>
                                            <option value="4" @if($data->type == 4) selected @endif>Laporan Triwulan 4
                                            </option>
                                        </select>
                                        @error('type')
                                        <small class="text-danger">
                                            {{ $errors->first('type') }}
                                        </small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <input name="submit" type="submit" value="Simpan" style="width: 100%!important;"
                                   class="btn btn-primary btn-block btn-lg">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.layouts.footers.auth')
    </div>
@endsection
@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.1/js/lightbox.min.js"
            integrity="sha256-CtKylYan+AJuoH8jrMht1+1PMhMqrKnB8K5g012WN5I=" crossorigin="anonymous"></script>
@endpush
