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
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{$title}}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
        </div>
        <div class="col-lg-6 col-5 text-right mb-2">
            <a href="{{ route('admin.master.category_management.index') }}" class="btn btn-warning"><i class="fas fa-chevron-left"></i>
                Back</a>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow">
                <div class="card-header bg-white border-1">
                    <div class="row align-items-center">
                        <h3 class="col-12 mb-0">{{ __('Edit Kategori') }}</h3>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.master.sub_category_management.update', Crypt::encryptString($data->id)) }}" method="POST" role="form" class="contactForm">
                        @csrf
                        @method('patch')
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-control-label" >Nama <span style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                    <input type="text" name="name" id="name" placeholder="Masukkan Nama Kategori" value="{{ $data->name }}"
                                        class="form-control input-md{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                        oninvalid="this.setCustomValidity('Masukkan Nama Kategori')"
                                        oninput="setCustomValidity('')" required="">
                                    @if ($errors->has('name'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-control-label" >Order <span style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                    <input type="number" name="orders" id="orders" value={{ $data->orders }}
                                        class="form-control input-md{{ $errors->has('orders') ? ' is-invalid' : '' }}"
                                        required="">
                                    @if ($errors->has('orders'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('orders') }}</strong>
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
