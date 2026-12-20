@extends('admin.layouts.app')
@section('title')
    {{$title}}
@endsection
@section('content')
    @include('admin.layouts.headers.without-card')
    <div class="container-fluid mt--9">
        <style>
            .alert-perizinan-saved {
                background-color: #59d59b !important;
                border: none !important;
                color: #fff !important;
                border-radius: 0.5rem;
                font-weight: 400;
                line-height: 1.5;
            }

            .alert-perizinan-saved .fa-check-circle {
                color: #fff !important;
            }

            .alert-perizinan-saved strong {
                color: #fff !important;
            }

            #form-instrumen5 .btn-instrumen3-foot {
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

            #form-instrumen5 .btn-instrumen3-foot:hover,
            #form-instrumen5 .btn-instrumen3-foot:focus {
                background-color: #24a06d;
                color: #fff !important;
                box-shadow: 0 6px 16px rgba(45, 206, 137, 0.45);
            }

            #form-instrumen5 a.btn-instrumen3-foot {
                line-height: 1.5;
                text-decoration: none;
            }
        </style>
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <h3 class="mb-0">Perizinan Puskesmas - Self Assessment - (Obat)</h3>
                                <small class="mb-0 d-block text-muted">Puskesmas: {{ $identity->nama_puskesmas }} (Tahun {{ (int) ($identity->year ?? date('Y')) }})</small>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="{{ route('admin.main.perizinan.self-assessment.instrumen4.view', $identity->id) }}"
                                   class="btn btn-sm btn-outline-secondary shadow-sm mr-2">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                                @if($instrument5)
                                    <button type="button" id="btn-edit-instrumen5" class="btn btn-sm btn-outline-secondary shadow-sm">
                                        <i class="fas fa-pen mr-1"></i> Edit Jawaban
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        @if($instrument5)
                            <div class="alert alert-perizinan-saved mb-3 py-2 px-3 shadow-sm d-flex align-items-start small">
                                <i class="fas fa-check-circle mr-2 mt-1" style="font-size: 1em;"></i>
                                <span class="mb-0">
                                    Instrumen Obat sudah tersimpan. Untuk mengubah jawaban, klik <strong>Edit Jawaban</strong> lalu <strong>Simpan</strong>.
                                </span>
                            </div>
                        @else
                            <div class="alert alert-info mb-3 small">
                                Silakan isi Instrumen Obat. Skor mengikuti parameter: <strong>Seluruh obat = 10</strong>, <strong>80%–&lt;100% = 5</strong>, <strong>&lt;80% = 0</strong>.
                            </div>
                        @endif

                        @php
                            $val = old('obat_ketersediaan', $instrument5 ? $instrument5->obat_ketersediaan : null);
                            $val = ($val !== null && $val !== '') ? (int) $val : null;
                        @endphp

                        <form method="POST" action="{{ route('admin.main.perizinan.self-assessment.instrumen5.store', $identity->id) }}" id="form-instrumen5">
                            @csrf
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush instrument-table w-100">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:52px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th class="text-left" style="min-width: 320px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td class="text-center">1</td>
                                        <td class="text-left">
                                            Ketersediaan obat 40 (empat puluh) jenis obat esensial untuk Sediaan Farmasi.
                                        </td>
                                        <td class="text-left">
                                            <div class="custom-control custom-radio mb-2">
                                                <input type="radio" id="obat_ketersediaan_1" name="obat_ketersediaan" value="1"
                                                       class="custom-control-input" {{ $val === 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="obat_ketersediaan_1">Seluruh obat</label>
                                            </div>
                                            <div class="custom-control custom-radio mb-2">
                                                <input type="radio" id="obat_ketersediaan_2" name="obat_ketersediaan" value="2"
                                                       class="custom-control-input" {{ $val === 2 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="obat_ketersediaan_2">80% - &lt;100%</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="obat_ketersediaan_3" name="obat_ketersediaan" value="3"
                                                       class="custom-control-input" {{ $val === 3 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="obat_ketersediaan_3">&lt;80%</label>
                                            </div>
                                            @error('obat_ketersediaan')
                                            <small class="text-danger d-block mt-2">{{ $errors->first('obat_ketersediaan') }}</small>
                                            @enderror
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-end flex-wrap instrumen3-form-actions">
                                <button type="submit" class="btn btn-instrumen3-foot">Simpan</button>
                                @if(!empty($instrument5Complete))
                                    <a href="{{ route('admin.main.perizinan.self-assessment.instrumen6.view', $identity->id) }}" class="btn btn-instrumen3-foot ml-2">
                                        Lanjut
                                    </a>
                                @else
                                    <span class="btn btn-instrumen3-foot ml-2 disabled"
                                          style="opacity:0.65;cursor:not-allowed;pointer-events:none;"
                                          title="Setelah butir terisi dan disimpan, tombol «Lanjut» akan tampil menggantikan tombol ini.">
                                        Lanjut
                                    </span>
                                @endif
                            </div>
                        </form>

                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                var form = document.getElementById('form-instrumen5');
                                if (!form) return;

                                var editBtn = document.getElementById('btn-edit-instrumen5');
                                var controls = form.querySelectorAll('input, select, textarea, button[type="submit"], input[type="submit"]');

                                function setViewMode(disabled) {
                                    controls.forEach(function (el) {
                                        if (el.type === 'hidden') return;
                                        el.disabled = disabled;
                                    });
                                }

                                @if($instrument5)
                                setViewMode(true);
                                @endif

                                if (editBtn) {
                                    editBtn.addEventListener('click', function () {
                                        setViewMode(false);
                                        form.scrollIntoView({behavior: 'smooth'});
                                    });
                                }

                                form.addEventListener('submit', function () {
                                    setViewMode(false);
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

