@extends('admin.layouts.app')
@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.1/css/lightbox.min.css"
    integrity="sha256-tBxlolRHP9uMsEFKVk+hk//ekOlXOixLKvye5W2WR5c=" crossorigin="anonymous" />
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
                    <li class="breadcrumb-item"><a href="{{ route('admin.master.indicator_management.index') }}">{{$title}}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
        </div>
        <div class="col-lg-6 col-5 text-right mb-2">
            <a href="{{ route('admin.master.indicator_management.index') }}" class="btn btn-warning"><i class="fas fa-chevron-left"></i>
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
                    <form action="{{ route('admin.master.indicator_management.update', Crypt::encryptString($data->id)) }}" method="POST" role="form" class="contactForm">
                        @csrf
                        @method('patch')
                        <div class="row">
                            <div class="col-12 col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label" >Kategori <span style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                    <select name="c_id" class="form-control input-md{{ $errors->has('c_id') ? ' is-invalid' : '' }}"
                                        oninvalid="this.setCustomValidity('Pilih Kategori')"
                                        oninput="setCustomValidity('')" required="">
                                        <option value="">-- Pilih --</option>
                                        @foreach ($category as $item)
                                        <option value="{{ $item->id }}" @if($data->c_id == $item->id) selected @endif>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('c_id'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('c_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="form-group">
                                    <label class="form-control-label" >Sub Kategori <span style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                    <select name="sc_id" class="form-control input-md{{ $errors->has('sc_id') ? ' is-invalid' : '' }}"
                                        oninvalid="this.setCustomValidity('Pilih Sub Kategori')"
                                        oninput="setCustomValidity('')" required="">
                                        <option value="">-- Pilih --</option>
                                        @foreach ($subCategory as $item)
                                        <option value="{{ $item->id }}" @if($data->sc_id == $item->id) selected @endif>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('sc_id'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('sc_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-2">
                                <div class="form-group">
                                    <label class="form-control-label" >No Urut Indikator <span style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                    <input type="number" name="orders" id="orders" placeholder="80" value="{{ $data->orders }}"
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
                            <div class="col-12 col-md-2">
                                <div class="form-group">
                                    <label class="form-control-label" >Butuh Upload Dokumen Pendukung?<span style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                    <input type="radio" name="document_need" id="document_need"
                                        class="{{ $errors->has('document_need') ? ' is-invalid' : '' }}"
                                        required="" value=1 @if($data->document_need  == 1) checked="checked" @endif> Ya
                                    <input type="radio" name="document_need" id="document_need"
                                        class="{{ $errors->has('document_need') ? ' is-invalid' : '' }}"
                                        required="" value=0 @if($data->document_need  == 0) checked="checked" @endif> Tidak
                                    @if ($errors->has('document_need'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('document_need') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-control-label" >Nama</label>
                                    <textarea name="name" class="form-control input-md{{ $errors->has('name') ? ' is-invalid' : '' }}" rows="10">{{ $data->name }}</textarea>
                                    @if ($errors->has('name'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label" >Keterangan Nilai 0 </label>
                                    <textarea name="value0" id="value0" placeholder="Masukkan Keterangan Nilai 0" rows="3"
                                        class="form-control input-md{{ $errors->has('value0') ? ' is-invalid' : '' }}"
                                        oninvalid="this.setCustomValidity('Masukkan Keterangan Nilai 0')"
                                        oninput="setCustomValidity('')">{{ $data->value0 }}</textarea>
                                    @if ($errors->has('value0'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('value0') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label" >Keterangan Nilai 4 </label>
                                    <textarea name="value4" id="value4" placeholder="Masukkan Keterangan Nilai 4" rows="3"
                                        class="form-control input-md{{ $errors->has('value4') ? ' is-invalid' : '' }}"
                                        oninvalid="this.setCustomValidity('Masukkan Keterangan Nilai 4')"
                                        oninput="setCustomValidity('')">{{ $data->value4 }}</textarea>
                                    @if ($errors->has('value4'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('value4') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label" >Keterangan Nilai 7 </label>
                                    <textarea name="value7" id="value7" placeholder="Masukkan Keterangan Nilai 7" rows="3"
                                        class="form-control input-md{{ $errors->has('value7') ? ' is-invalid' : '' }}"
                                        oninvalid="this.setCustomValidity('Masukkan Keterangan Nilai 7')"
                                        oninput="setCustomValidity('')">{{ $data->value7 }}</textarea>
                                    @if ($errors->has('value7'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('value7') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label" >Keterangan Nilai 10 </label>
                                    <textarea name="value10" id="value10" placeholder="Masukkan Keterangan Nilai 10" rows="3"
                                        class="form-control input-md{{ $errors->has('value10') ? ' is-invalid' : '' }}"
                                        oninvalid="this.setCustomValidity('Masukkan Keterangan Nilai 10')"
                                        oninput="setCustomValidity('')">{{ $data->value10 }}</textarea>
                                    @if ($errors->has('value10'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('value10') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <input name="submit" type="submit" value="Simpan" style="width: 100%!important;" class="btn btn-primary btn-block btn-lg">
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
