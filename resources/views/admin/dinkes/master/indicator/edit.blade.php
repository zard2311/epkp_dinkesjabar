@extends('admin.layouts.app')
@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.1/css/lightbox.min.css"
          integrity="sha256-tBxlolRHP9uMsEFKVk+hk//ekOlXOixLKvye5W2WR5c=" crossorigin="anonymous"/>
@endpush
@section('title')
    {{$title}}
@endsection
@section('content')
    @include('admin.layouts.partial.header', ['title' => $title])
    <div class="container-fluid mt--7">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.master.indicator.index') }}">{{$title}}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
            <div class="col-lg-6 col-5 text-right mb-2">
                <a href="{{ route('admin.master.indicator.index') }}" class="btn btn-warning"><i
                        class="fas fa-chevron-left"></i>
                    Back</a>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card shadow">
                    <div class="card-header bg-white border-1">
                        <div class="row align-items-center">
                            <h3 class="col-12 mb-0">{{ $title }}</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.master.indicator.update', Crypt::encryptString($data->id)) }}"
                              method="POST" role="form" class="contactForm">
                            @csrf
                            @method('patch')
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Kategori <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <select name="c_id"
                                                class="form-control input-md{{ $errors->has('c_id') ? ' is-invalid' : '' }}"
                                                oninvalid="this.setCustomValidity('Pilih Kategori')"
                                                oninput="setCustomValidity('')" required="">
                                            <option value="">-- Pilih --</option>
                                            @foreach ($category as $item)
                                                <option value="{{ $item->id }}"
                                                        @if($data->c_id == $item->id) selected @endif>{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('c_id'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('c_id') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Sub Kategori <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <select name="sc_id"
                                                class="form-control input-md{{ $errors->has('sc_id') ? ' is-invalid' : '' }}"
                                                oninvalid="this.setCustomValidity('Pilih Sub Kategori')"
                                                oninput="setCustomValidity('')" required="">
                                            <option value="">-- Pilih --</option>
                                            @foreach ($subCategory as $item)
                                                <option value="{{ $item->id }}"
                                                        @if($data->sc_id == $item->id) selected @endif>{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('sc_id'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('sc_id') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-12">
                                    <div class="form-group">
                                        <label class="form-control-label">Nama <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <input type="text" name="name" id="name" placeholder="Masukkan Nama Indikator"
                                               value="{{ $data->name }}"
                                               class="form-control input-md{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                               oninvalid="this.setCustomValidity('Masukkan Nama Indikator')"
                                               oninput="setCustomValidity('')" required="">
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-control-label">Deskripsi</label>
                                        <textarea name="desc"
                                                  class="form-control input-md{{ $errors->has('desc') ? ' is-invalid' : '' }}"
                                                  rows="10">{{ $data->desc }}</textarea>
                                        @if ($errors->has('desc'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('desc') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">No Urut Indikator <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <input type="number" name="orders" id="orders" placeholder="80"
                                               value="{{ $data->orders }}"
                                               class="form-control input-md{{ $errors->has('orders') ? ' is-invalid' : '' }}"
                                               oninvalid="this.setCustomValidity('Masukkan No Urut (Ex:1)')"
                                               oninput="setCustomValidity('')" required="">
                                        @if ($errors->has('orders'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('orders') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">Tipe Target Pencapaian <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <select name="target_type"
                                                class="form-control input-md{{ $errors->has('target_type') ? ' is-invalid' : '' }}"
                                                oninvalid="this.setCustomValidity('Pilih Tipe Target')"
                                                oninput="setCustomValidity('')" required="">
                                            <option value="1" @if($data->target_type == 1) selected @endif>>= (Lebih
                                                dari sama dengan)
                                            </option>
                                            <option value="2" @if($data->target_type == 2) selected @endif>< (Kurang
                                                dari)
                                            </option>
                                        </select>
                                        @if ($errors->has('target_type'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('target_type') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">Unit / Satuan</label>
                                        <input type="text" name="unit" id="unit" placeholder="Masukkan Unit / Satuan"
                                               value="{{ $data->unit }}"
                                               class="form-control input-md{{ $errors->has('unit') ? ' is-invalid' : '' }}"
                                               oninvalid="this.setCustomValidity('Masukkan Unit / Satuan')"
                                               oninput="setCustomValidity('')">
                                        @if ($errors->has('unit'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('unit') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">Target Pencapaian <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <input type="number" step=".01" name="target" id="target" placeholder="80"
                                               value="{{ $data->target }}"
                                               class="form-control input-md{{ $errors->has('target') ? ' is-invalid' : '' }}"
                                               oninvalid="this.setCustomValidity('Masukkan Target Pencapaian (Ex:80)')"
                                               oninput="setCustomValidity('')" required="">
                                        @if ($errors->has('target'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('target') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">Butuh Upload Dokumen Pendukung?<span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <br>
                                        <input type="radio" name="document_need" id="document_need"
                                               class="{{ $errors->has('document_need') ? ' is-invalid' : '' }}"
                                               required="" value=1
                                               @if($data->document_need  == 1) checked="checked" @endif> Ya
                                        <input type="radio" name="document_need" id="document_need"
                                               class="{{ $errors->has('document_need') ? ' is-invalid' : '' }}"
                                               required="" value=0
                                               @if($data->document_need  == 0) checked="checked" @endif> Tidak
                                        @if ($errors->has('document_need'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('document_need') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">Dikalikan 100%?<span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <br>
                                        <input type="radio" name="is_times" id="is_times"
                                               class="{{ $errors->has('is_times') ? ' is-invalid' : '' }}"
                                               required="" value=1
                                               @if($data->is_times == 1) checked="checked" @endif
                                        > Ya
                                        <input type="radio" name="is_times" id="is_times"
                                               class="{{ $errors->has('is_times') ? ' is-invalid' : '' }}"
                                               required="" value=0
                                               @if($data->is_times == 0) checked="checked" @endif
                                        > Tidak
                                        @if ($errors->has('is_times'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('is_times') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">Numerator Kumulatif per Triwulan?<span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <br>
                                        <input type="radio" name="is_cumulative_numerator" id="is_cumulative_numerator_1"
                                               class="{{ $errors->has('is_cumulative_numerator') ? ' is-invalid' : '' }}"
                                               required="" value="1"
                                               @if(old('is_cumulative_numerator', $data->is_cumulative_numerator ?? 0) == 1) checked="checked" @endif> Ya
                                        <input type="radio" name="is_cumulative_numerator" id="is_cumulative_numerator_0"
                                               class="{{ $errors->has('is_cumulative_numerator') ? ' is-invalid' : '' }}"
                                               required="" value="0"
                                               @if(old('is_cumulative_numerator', $data->is_cumulative_numerator ?? 0) == 0) checked="checked" @endif> Tidak
                                        @if ($errors->has('is_cumulative_numerator'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                                <strong>{{ $errors->first('is_cumulative_numerator') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Deskripsi Numerator <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <textarea name="desc_numerator" id="desc_numerator"
                                               placeholder="Masukkan Deskripsi Numerator"
                                               class="form-control input-md{{ $errors->has('desc_numerator') ? ' is-invalid' : '' }}"
                                               oninvalid="this.setCustomValidity('Masukkan Deskripsi Numerator')"
                                               oninput="setCustomValidity('')" required="" rows="3">{{ $data->desc_numerator }}</textarea>
                                        @if ($errors->has('desc_numerator'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('desc_numerator') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Deskripsi Denominator <span
                                                style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                        <textarea name="desc_denominator" id="desc_denominator"
                                               placeholder="Masukkan Deskripsi Denominator"
                                               class="form-control input-md{{ $errors->has('desc_denominator') ? ' is-invalid' : '' }}"
                                               oninvalid="this.setCustomValidity('Masukkan Deskripsi Denominator')"
                                               oninput="setCustomValidity('')" required="" rows="3">{{ $data->desc_denominator }}</textarea>
                                        @if ($errors->has('desc_denominator'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('desc_denominator') }}</strong>
                                        </span>
                                        @endif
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
