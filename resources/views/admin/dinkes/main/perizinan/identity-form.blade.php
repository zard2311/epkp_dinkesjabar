@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection
@section('content')
    <style>
        .alert-perizinan-saved {
            background-color: #59d59b !important;
            border: none !important;
            color: #fff !important;
            border-radius: 0.5rem;
            font-size: 80%;
            font-weight: 400;
            line-height: 1.5;
        }

        .alert-perizinan-saved .fa-check-circle {
            color: #fff !important;
        }

        .alert-perizinan-saved strong {
            color: #fff !important;
        }

        /* Sama dengan Instrumen 3: footer Simpan / Lanjut */
        #form-identity .btn-instrumen3-foot {
            background-color: #2dce89;
            border: none;
            color: #fff !important;
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 0.65rem 1.75rem;
            border-radius: 0.65rem;
            box-shadow: 0 4px 12px rgba(45, 206, 137, 0.38);
            min-width: 6.5rem;
        }

        #form-identity .btn-instrumen3-foot:hover,
        #form-identity .btn-instrumen3-foot:focus {
            background-color: #24a06d;
            color: #fff !important;
            box-shadow: 0 6px 16px rgba(45, 206, 137, 0.45);
        }

        #form-identity a.btn-instrumen3-foot {
            line-height: 1.5;
            text-decoration: none;
        }
    </style>
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <div class="row align-items-center">
            <div class="col-lg-6 col-7">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-xl-12 mb-3 mb-xl-0">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row">
                            <div class="col">
                                <h3 class="mb-0">{{$title}} - Self Assessment (Identitas Pengisi dan Puskesmas)</h3>
                                <small class="mb-0">
                                    Puskesmas: {{ $identity->nama_puskesmas ?? (auth('admin')->user()->name ?? '-') }} (Tahun {{$year}})
                                </small>
                            </div>
                            @if(!empty($identity))
                                <div class="col text-right">
                                    <a href="{{ route('admin.main.perizinan.index') }}" class="btn btn-sm btn-outline-secondary shadow-sm mr-2">
                                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                                    </a>
                                    <button type="button" id="btn-edit-identity" class="btn btn-sm btn-outline-secondary shadow-sm">
                                        <i class="fas fa-pen mr-1"></i> Edit Jawaban
                                    </button>
                                    <button type="button" id="btn-cancel-edit-identity" class="btn btn-sm btn-outline-secondary ml-2" style="display:none;">
                                        Batal
                                    </button>
                                    <button type="button" id="btn-clear-identity" class="btn btn-sm btn-outline-secondary shadow-sm ml-2" data-toggle="modal" data-target="#modal-clear-identity" disabled>
                                        <i class="fas fa-trash-alt mr-1"></i> Clear Jawaban
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        @if(!empty($identity))
                            <div class="alert alert-perizinan-saved mb-3 py-2 px-3 shadow-sm d-flex align-items-start">
                                <i class="fas fa-check-circle mr-2 mt-1" style="font-size: 1em;"></i>
                                <span class="mb-0">
                                    Identitas sudah tersimpan. Untuk mengubah jawaban, klik <strong>Edit Jawaban</strong> lalu <strong>Simpan</strong>.
                                </span>
                            </div>
                        @endif

                        <form id="form-identity" action="{{route('admin.main.perizinan.identity.store')}}" method="post">
                            @csrf

                            <h4 class="mb-3">A. IDENTITAS PENGISI</h4>

                            <div class="form-group">
                                <label class="form-control-label">Nama Kepala Puskesmas/ Yang Mengisi <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('nama_pengisi') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="nama_pengisi" id="nama_pengisi"
                                       value="{{ old('nama_pengisi', $identity->nama_pengisi ?? '') }}">
                                @error('nama_pengisi')
                                <small class="text-danger">
                                    {{ $errors->first('nama_pengisi') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Nomor telepon seluler</label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('no_hp_pengisi') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="no_hp_pengisi" id="no_hp_pengisi" value="{{ old('no_hp_pengisi', $identity->no_hp_pengisi ?? '') }}">
                                @error('no_hp_pengisi')
                                <small class="text-danger">
                                    {{ $errors->first('no_hp_pengisi') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Tanggal Pengisian <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                <input type="date"
                                       class="form-control @if($errors->any()) {{ $errors->has('tanggal_pengisian') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="tanggal_pengisian" id="tanggal_pengisian"
                                       value="{{ old('tanggal_pengisian', $identity->tanggal_pengisian ?? '') }}">
                                @error('tanggal_pengisian')
                                <small class="text-danger">
                                    {{ $errors->first('tanggal_pengisian') }}
                                </small>
                                @enderror
                            </div>

                            <hr class="my-4">

                            <h4 class="mb-3">B. IDENTITAS PUSKESMAS</h4>

                            <div class="form-group">
                                <label class="form-control-label">Nama Puskesmas <span
                                        style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span></label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('nama_puskesmas') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="nama_puskesmas" id="nama_puskesmas"
                                       value="{{ old('nama_puskesmas', $identity->nama_puskesmas ?? (auth('admin')->user()->name ?? '')) }}">
                                @error('nama_puskesmas')
                                <small class="text-danger">
                                    {{ $errors->first('nama_puskesmas') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Nomor Registrasi</label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('nomor_registrasi') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="nomor_registrasi" id="nomor_registrasi"
                                       value="{{ old('nomor_registrasi', $identity->nomor_registrasi ?? '') }}">
                                @error('nomor_registrasi')
                                <small class="text-danger">
                                    {{ $errors->first('nomor_registrasi') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Tanggal Pendirian</label>
                                <input type="date"
                                       class="form-control @if($errors->any()) {{ $errors->has('tanggal_pendirian') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="tanggal_pendirian" id="tanggal_pendirian"
                                       value="{{ old('tanggal_pendirian', $identity->tanggal_pendirian ?? '') }}">
                                @error('tanggal_pendirian')
                                <small class="text-danger">
                                    {{ $errors->first('tanggal_pendirian') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Alamat</label>
                                <textarea
                                    class="form-control @if($errors->any()) {{ $errors->has('alamat') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                    name="alamat" id="alamat" rows="3">{{ old('alamat', $identity->alamat ?? '') }}</textarea>
                                @error('alamat')
                                <small class="text-danger">
                                    {{ $errors->first('alamat') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Kecamatan</label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('kecamatan') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="kecamatan" id="kecamatan"
                                       value="{{ old('kecamatan', $identity->kecamatan ?? '') }}">
                                @error('kecamatan')
                                <small class="text-danger">
                                    {{ $errors->first('kecamatan') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Kabupaten/Kota</label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('kabupaten_kota') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="kabupaten_kota" id="kabupaten_kota"
                                       value="{{ old('kabupaten_kota', $identity->kabupaten_kota ?? '') }}">
                                @error('kabupaten_kota')
                                <small class="text-danger">
                                    {{ $errors->first('kabupaten_kota') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Provinsi</label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('provinsi') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="provinsi" id="provinsi"
                                       value="{{ old('provinsi', $identity->provinsi ?? '') }}">
                                @error('provinsi')
                                <small class="text-danger">
                                    {{ $errors->first('provinsi') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Nomor Telepon Puskesmas</label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('telepon_puskesmas') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="telepon_puskesmas" id="telepon_puskesmas"
                                       value="{{ old('telepon_puskesmas', $identity->telepon_puskesmas ?? '') }}">
                                @error('telepon_puskesmas')
                                <small class="text-danger">
                                    {{ $errors->first('telepon_puskesmas') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Alamat e-mail</label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('email') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="email" id="email"
                                       value="{{ old('email', $identity->email ?? (auth('admin')->user()->email ?? '')) }}">
                                @error('email')
                                <small class="text-danger">
                                    {{ $errors->first('email') }}
                                </small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Website</label>
                                <input type="text"
                                       class="form-control @if($errors->any()) {{ $errors->has('website') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="website" id="website" value="{{ old('website', $identity->website ?? '') }}">
                                @error('website')
                                <small class="text-danger">
                                    {{ $errors->first('website') }}
                                </small>
                                @enderror
                            </div>

                            <hr class="my-4">
                            <h4 class="mb-3">C. RIWAYAT PERIZINAN PUSKESMAS</h4>

                            @php
                                $isTerakreditasi = old('is_terakreditasi', isset($identity) ? (string) $identity->is_terakreditasi : '');
                            @endphp
                            <div class="form-group">
                                <label class="form-control-label d-block">
                                    1. Apakah Puskesmas sudah memiliki izin sebelumnya?
                                    <span style="font-size: 8px; font-weight:normal;"><i>*Wajib Diisi</i></span>
                                </label>
                                <small class="d-block mb-2 text-muted">
                                    Catatan: Untuk Puskesmas Baru, pilih "Tidak".
                                </small>
                                <div class="custom-control custom-radio d-inline-block mr-3">
                                    <input type="radio" id="is_terakreditasi_ya" name="is_terakreditasi" value="1"
                                           class="custom-control-input" {{ $isTerakreditasi === '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_terakreditasi_ya">Ya</label>
                                </div>
                                <div class="custom-control custom-radio d-inline-block">
                                    <input type="radio" id="is_terakreditasi_tidak" name="is_terakreditasi" value="0"
                                           class="custom-control-input" {{ $isTerakreditasi === '0' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_terakreditasi_tidak">Tidak</label>
                                </div>
                                @error('is_terakreditasi')
                                <small class="text-danger d-block">{{ $errors->first('is_terakreditasi') }}</small>
                                @enderror
                            </div>

                            <div class="form-group accreditation-detail">
                                <label class="form-control-label">2. Tanggal Perizinan Puskesmas</label>
                                <input type="date"
                                       class="form-control @if($errors->any()) {{ $errors->has('tanggal_akreditasi') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="tanggal_akreditasi" id="tanggal_akreditasi"
                                       value="{{ old('tanggal_akreditasi', $identity->tanggal_akreditasi ?? '') }}">
                                @error('tanggal_akreditasi')
                                <small class="text-danger">{{ $errors->first('tanggal_akreditasi') }}</small>
                                @enderror
                            </div>

                            <div class="form-group accreditation-detail">
                                <label class="form-control-label">3. Tanggal Berakhir Perizinan Puskesmas</label>
                                <input type="date"
                                       class="form-control @if($errors->any()) {{ $errors->has('tanggal_berakhir_akreditasi') ? 'is-invalid' :  'is-valid'}} @endif mb-0"
                                       name="tanggal_berakhir_akreditasi" id="tanggal_berakhir_akreditasi"
                                       value="{{ old('tanggal_berakhir_akreditasi', $identity->tanggal_berakhir_akreditasi ?? '') }}">
                                @error('tanggal_berakhir_akreditasi')
                                <small class="text-danger">{{ $errors->first('tanggal_berakhir_akreditasi') }}</small>
                                @enderror
                            </div>

                            @php
                                $strataAkreditasi = old('strata_akreditasi', $identity->strata_akreditasi ?? '');
                            @endphp
                            <div class="form-group accreditation-detail">
                                <label class="form-control-label d-block">4. Strata Akreditasi Puskesmas</label>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="strata_dasar" name="strata_akreditasi" value="Dasar"
                                           class="custom-control-input" {{ $strataAkreditasi === 'Dasar' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="strata_dasar">Dasar</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="strata_madya" name="strata_akreditasi" value="Madya"
                                           class="custom-control-input" {{ $strataAkreditasi === 'Madya' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="strata_madya">Madya</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="strata_utama" name="strata_akreditasi" value="Utama"
                                           class="custom-control-input" {{ $strataAkreditasi === 'Utama' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="strata_utama">Utama</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="strata_paripurna" name="strata_akreditasi" value="Paripurna"
                                           class="custom-control-input" {{ $strataAkreditasi === 'Paripurna' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="strata_paripurna">Paripurna</label>
                                </div>
                                @error('strata_akreditasi')
                                <small class="text-danger d-block">{{ $errors->first('strata_akreditasi') }}</small>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end flex-wrap instrumen3-form-actions">
                                <button type="submit" class="btn btn-instrumen3-foot">Simpan</button>
                                @if(!empty($identity))
                                <a href="{{ route('admin.main.perizinan.self-assessment', $identity->id) }}"
                                   class="btn btn-instrumen3-foot ml-2">
                                    Lanjut
                                </a>
                                @endif
                            </div>
                        </form>

                        @if(!empty($identity))
                            <div class="modal fade" id="modal-clear-identity" tabindex="-1" role="dialog" aria-labelledby="modal-clear-identity-label" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modal-clear-identity-label">Hapus semua jawaban?</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            Isian pada form identitas ini akan dikosongkan. Perubahan berlaku setelah Anda klik tombol Simpan.
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                                            <button type="button" id="btn-confirm-clear-identity" class="btn btn-danger btn-sm">Ya, Clear Jawaban</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var radioYa = document.getElementById('is_terakreditasi_ya');
            var radioTidak = document.getElementById('is_terakreditasi_tidak');
            var detailGroups = document.querySelectorAll('.accreditation-detail');

            function toggleAkreditasiDetails() {
                var isYa = radioYa && radioYa.checked;
                detailGroups.forEach(function (group) {
                    var fields = group.querySelectorAll('input');
                    fields.forEach(function (field) {
                        if (field.type === 'radio') {
                            if (!isYa) {
                                field.checked = false;
                            }
                            field.disabled = !isYa;
                        } else {
                            if (!isYa) {
                                field.value = '';
                            }
                            field.disabled = !isYa;
                        }
                    });
                });
            }

            if (radioYa) radioYa.addEventListener('change', toggleAkreditasiDetails);
            if (radioTidak) radioTidak.addEventListener('change', toggleAkreditasiDetails);
            toggleAkreditasiDetails();
        });
    </script>

    @if(!empty($identity))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var form = document.getElementById('form-identity');
                var editBtn = document.getElementById('btn-edit-identity');
                var cancelEditBtn = document.getElementById('btn-cancel-edit-identity');
                var clearBtn = document.getElementById('btn-clear-identity');
                var clearConfirmBtn = document.getElementById('btn-confirm-clear-identity');
                var clearHint = document.getElementById('clear-identity-hint');
                var autofillDefaults = {
                    nama_puskesmas: {!! json_encode(auth('admin')->user()->name ?? '') !!},
                    email: {!! json_encode(auth('admin')->user()->email ?? '') !!}
                };
                if (!form) return;

                // Jika identitas sudah tersimpan dan tidak ada error validasi, langsung kunci field.
                var shouldLock = {!! json_encode(!$errors->any()) !!};
                var hasIdentity = {!! json_encode(!empty($identity)) !!};
                var lockNow = hasIdentity && shouldLock;

                var controls = form.querySelectorAll('input, select, textarea, button[type="submit"]');

                controls.forEach(function (el) {
                    if (el.type === 'hidden') return;
                    el.disabled = lockNow;
                });

                if (clearBtn) {
                    clearBtn.disabled = false;
                }
                if (clearHint) {
                    clearHint.style.display = lockNow ? 'none' : 'block';
                }
                if (cancelEditBtn) {
                    cancelEditBtn.style.display = lockNow ? 'none' : 'inline-block';
                }

                function enableEditMode() {
                    controls.forEach(function (el) {
                        if (el.type === 'hidden') return;
                        el.disabled = false;
                    });
                    if (clearBtn) {
                        clearBtn.disabled = false;
                    }
                    if (clearHint) {
                        clearHint.style.display = 'block';
                    }
                    if (cancelEditBtn) {
                        cancelEditBtn.style.display = 'inline-block';
                    }
                }

                function clearIdentityForm() {
                    enableEditMode();
                    controls.forEach(function (el) {
                        if (el.type === 'hidden') return;
                        if (el.type === 'radio' || el.type === 'checkbox') {
                            el.checked = false;
                        } else if (el.tagName === 'SELECT') {
                            el.selectedIndex = 0;
                        } else if (el.type !== 'submit' && el.type !== 'button') {
                            el.value = '';
                        }
                    });

                    Object.keys(autofillDefaults).forEach(function (key) {
                        var input = form.querySelector('[name="' + key + '"]');
                        if (input && !input.disabled) {
                            input.value = autofillDefaults[key];
                        }
                    });

                    var radioYa = document.getElementById('is_terakreditasi_ya');
                    if (radioYa) {
                        radioYa.dispatchEvent(new Event('change'));
                    }
                }

                if (editBtn) {
                    editBtn.addEventListener('click', function () {
                        enableEditMode();
                        var event = new Event('change');
                        var radioYa = document.getElementById('is_terakreditasi_ya');
                        var radioTidak = document.getElementById('is_terakreditasi_tidak');
                        if (radioYa && radioYa.checked) radioYa.dispatchEvent(event);
                        if (radioTidak && radioTidak.checked) radioTidak.dispatchEvent(event);
                        form.scrollIntoView({behavior: 'smooth'});
                    });
                }

                if (cancelEditBtn) {
                    cancelEditBtn.addEventListener('click', function () {
                        window.location.reload();
                    });
                }

                if (clearConfirmBtn) {
                    clearConfirmBtn.addEventListener('click', function () {
                        clearIdentityForm();
                        if (window.jQuery) {
                            window.jQuery('#modal-clear-identity').modal('hide');
                        }
                    });
                }
            });
        </script>
    @endif
@endsection

