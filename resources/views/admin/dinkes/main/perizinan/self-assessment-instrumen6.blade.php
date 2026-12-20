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
            .alert-perizinan-saved .fa-check-circle,
            .alert-perizinan-saved .fa-info-circle { color: #fff !important; }
            .alert-perizinan-saved strong { color: #fff !important; }
            #form-instrumen6 .btn-instrumen3-foot {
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
            #form-instrumen6 .btn-instrumen3-foot:hover,
            #form-instrumen6 .btn-instrumen3-foot:focus {
                background-color: #24a06d;
                color: #fff !important;
                box-shadow: 0 6px 16px rgba(45, 206, 137, 0.45);
            }
            #form-instrumen6 a.btn-instrumen3-foot {
                line-height: 1.5;
                text-decoration: none;
            }
            .instrumen6-section-title {
                margin: 1rem 0 0.75rem;
                padding: 0.55rem 0.95rem;
                background-color: #EBF2FF;
                border-radius: 0.35rem;
                font-weight: 700;
                font-size: 0.875rem;
                letter-spacing: 0.02em;
                text-transform: uppercase;
                color: #32325d;
            }
            .instrumen6-section-title .instrumen6-section-inline-note {
                font-weight: 400;
                text-transform: none;
                font-size: 0.92em;
                letter-spacing: 0;
                opacity: 0.95;
            }
            /* Header kedua tabel SDM: ukuran sama + tebal */
            #form-instrumen6 table.instrumen6-table-primary thead th,
            .instrumen6-tenaga-wrap .table-instrumen6-tenaga thead th {
                font-size: 0.8125rem !important;
                font-weight: 700 !important;
                text-transform: uppercase;
                letter-spacing: 0.02em;
                color: #32325d !important;
                vertical-align: middle;
            }
            .instrumen6-tenaga-wrap .table-instrumen6-tenaga tbody td {
                font-size: 0.8125rem;
                vertical-align: middle;
            }
            .instrumen6-tenaga-wrap .table-instrumen6-tenaga .sdm-tenaga-in {
                max-width: 5.5rem;
                min-width: 4.25rem;
                width: 100%;
                text-align: center;
                padding-left: 0.25rem;
                padding-right: 0.25rem;
            }
            .instrumen6-tenaga-wrap .table-instrumen6-tenaga .sdm-tenaga-total-cell {
                background-color: #f6f9fc;
            }
            .instrumen6-tenaga-section-row td {
                background-color: #e8f0fe !important;
                font-weight: 700;
                font-size: 0.8125rem;
                letter-spacing: 0.02em;
                text-transform: uppercase;
                color: #32325d;
                padding: 0.5rem 0.75rem;
            }
            .instrumen6-tenaga-footer-row td {
                background-color: #f6f9fc;
                vertical-align: middle;
            }
        </style>
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <h3 class="mb-0">Perizinan Puskesmas - Self Assessment - (Sumber Daya Manusia)</h3>
                                <small class="mb-0 d-block text-muted">Puskesmas: {{ $identity->nama_puskesmas }} (Tahun {{ (int) ($identity->year ?? date('Y')) }})</small>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="{{ route('admin.main.perizinan.self-assessment.instrumen5.view', $identity->id) }}"
                                   class="btn btn-sm btn-outline-secondary shadow-sm mr-2">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                                <button type="button" id="btn-edit-instrumen6" class="btn btn-sm btn-outline-secondary shadow-sm">
                                    <i class="fas fa-pen mr-1"></i> Edit Jawaban
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($instrument6)
                            <div class="alert alert-perizinan-saved mb-3 py-2 px-3 shadow-sm d-flex align-items-start small">
                                <i class="fas fa-check-circle mr-2 mt-1" style="font-size: 1em;"></i>
                                <span class="mb-0">
                                    Instrumen Sumber Daya Manusia sudah tersimpan. Untuk mengubah jawaban, klik <strong>Edit Jawaban</strong> lalu <strong>Simpan</strong>.
                                </span>
                            </div>
                            @if((int) $instrument6->sdm_total_terisi === 13)
                                <div class="alert alert-secondary mb-3 py-2 px-3 small border-0" style="background:#f6f9fc;">
                                    <strong>Ringkasan penilaian jenis tenaga (Permenkes):</strong>
                                    {{ (int) $instrument6->sdm_total_ya }} dari {{ (int) $instrument6->sdm_total_terisi }} jenis terpenuhi standar minimal
                                    @if($instrument6->sdm_persentase !== null)
                                        <strong>({{ number_format((float) $instrument6->sdm_persentase, 2, '.', '') }}%)</strong>
                                    @endif
                                </div>
                            @endif
                        @else
                            <div class="alert alert-perizinan-saved mb-3 py-2 px-3 shadow-sm d-flex align-items-start small">
                                <i class="fas fa-info-circle mr-2 mt-1" style="font-size: 1em;"></i>
                                <span class="mb-0">
                                    Silakan isi Instrumen Sumber Daya Manusia (III.G). Jawaban akan dinilai seperti instrumen self assessment lainnya (ringkasan persentase di daftar).
                                </span>
                            </div>
                        @endif

                        @php
                            $kj = old('sdm_kepala_jenis', $instrument6 ? $instrument6->sdm_kepala_jenis : null);
                            $kj = ($kj !== null && $kj !== '') ? (int) $kj : null;
                            $kl = old('sdm_kepala_lainnya', $instrument6 ? ($instrument6->sdm_kepala_lainnya ?? '') : '');
                            $pm = old('sdm_pelatihan_manajemen', $instrument6 ? $instrument6->sdm_pelatihan_manajemen : null);
                            $pm = ($pm !== null && $pm !== '') ? (int) $pm : null;
                            $ua = old('sdm_update_aplikasi', $instrument6 ? $instrument6->sdm_update_aplikasi : null);
                            $ua = ($ua !== null && $ua !== '') ? (int) $ua : null;

                            $sdmTenagaOrder = ['_kes', 'a1', 'a2', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', '_non_kes', 'n', 'o', 'p', 'q'];
                            $sdmTenagaCols = ['pns', 'pppk', 'non_pns', 'pensiun'];
                            $sdmTenagaRows = [
                                'a1' => 'Dokter dengan kompetensi kedokteran keluarga layanan primer',
                                'a2' => 'Dokter',
                                'b' => 'Dokter Gigi',
                                'c' => 'Perawat vokasi dan/atau ners',
                                'd' => 'Bidan vokasi dan/atau bidan profesi',
                                'e' => 'Tenaga promosi kesehatan dan ilmu perilaku',
                                'f' => 'Epidemiolog kesehatan',
                                'g' => 'Tenaga sanitasi lingkungan',
                                'h' => 'Nutrisionis',
                                'i' => 'Apoteker / Asisten Apoteker',
                                'j' => 'Tenaga teknologi laboratorium medik',
                                'k' => 'Psikolog klinis',
                                'l' => 'Fisioterapis',
                                'm' => 'Terapis gigi dan mulut',
                                'n' => 'Tenaga sistem informasi kesehatan',
                                'o' => 'Tenaga administrasi keuangan',
                                'p' => 'Tenaga ketatausahaan (kepegawaian, barang, registrasi)',
                                'q' => 'Pekarya (tenaga kebersihan, tenaga keamanan, sopir)',
                            ];
                            $sdmMatrixStored = ($instrument6 && is_array($instrument6->sdm_tenaga_matrix)) ? $instrument6->sdm_tenaga_matrix : [];
                        @endphp

                        <form method="POST" action="{{ route('admin.main.perizinan.self-assessment.instrumen6.store', $identity->id) }}" id="form-instrumen6">
                            @csrf
                            <h5 class="instrumen6-section-title mb-3">III.G Sumber Daya Manusia</h5>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush instrument-table instrumen6-table-primary w-100">
                                    <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width:52px;">No</th>
                                        <th class="text-left">Pernyataan</th>
                                        <th class="text-left" style="min-width: 280px;">Self Assessment Puskesmas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td class="text-center">1</td>
                                        <td class="text-left">Kepala Puskesmas</td>
                                        <td class="text-left">
                                            @foreach([
                                                1 => 'Dokter Umum',
                                                2 => 'Dokter Gigi',
                                                3 => 'Sarjana Kesehatan Masyarakat',
                                            ] as $v => $lbl)
                                                <div class="custom-control custom-radio mb-2">
                                                    <input type="radio" id="sdm_kepala_jenis_{{ $v }}" name="sdm_kepala_jenis" value="{{ $v }}"
                                                           class="custom-control-input js-sdm-kepala-jenis" {{ $kj === $v ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="sdm_kepala_jenis_{{ $v }}">{{ $loop->iteration }}. {{ $lbl }}</label>
                                                </div>
                                            @endforeach
                                            <div class="custom-control custom-radio mb-2">
                                                <input type="radio" id="sdm_kepala_jenis_4" name="sdm_kepala_jenis" value="4"
                                                       class="custom-control-input js-sdm-kepala-jenis js-sdm-kepala-lainnya-trigger" {{ $kj === 4 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="sdm_kepala_jenis_4">4. Lain-lain</label>
                                            </div>
                                            <input type="text" name="sdm_kepala_lainnya" id="sdm_kepala_lainnya_text" autocomplete="off"
                                                   class="form-control form-control-sm mt-1"
                                                   style="max-width: min(100%, 28rem); {{ $kj === 4 ? '' : 'display:none;' }}"
                                                   value="{{ $kl }}"
                                                   placeholder="Sebutkan jika memilih Lain-lain">
                                            @error('sdm_kepala_jenis')
                                            <small class="text-danger d-block">{{ $errors->first('sdm_kepala_jenis') }}</small>
                                            @enderror
                                            @error('sdm_kepala_lainnya')
                                            <small class="text-danger d-block">{{ $errors->first('sdm_kepala_lainnya') }}</small>
                                            @enderror
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">2</td>
                                        <td class="text-left">Apakah kepala Puskesmas telah mengikuti pelatihan Manajemen Puskesmas</td>
                                        <td class="text-left">
                                            <div class="custom-control custom-radio mr-3 d-inline-block">
                                                <input type="radio" id="sdm_pelatihan_1" name="sdm_pelatihan_manajemen" value="1" class="custom-control-input" {{ $pm === 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="sdm_pelatihan_1">Ya</label>
                                            </div>
                                            <div class="custom-control custom-radio d-inline-block">
                                                <input type="radio" id="sdm_pelatihan_0" name="sdm_pelatihan_manajemen" value="0" class="custom-control-input" {{ $pm === 0 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="sdm_pelatihan_0">Tidak</label>
                                            </div>
                                            @error('sdm_pelatihan_manajemen')
                                            <small class="text-danger d-block">{{ $errors->first('sdm_pelatihan_manajemen') }}</small>
                                            @enderror
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">3</td>
                                        <td class="text-left">Melaksanakan pengisian dan update berkala Aplikasi</td>
                                        <td class="text-left">
                                            <div class="custom-control custom-radio mr-3 d-inline-block">
                                                <input type="radio" id="sdm_update_1" name="sdm_update_aplikasi" value="1" class="custom-control-input" {{ $ua === 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="sdm_update_1">Ya</label>
                                            </div>
                                            <div class="custom-control custom-radio d-inline-block">
                                                <input type="radio" id="sdm_update_0" name="sdm_update_aplikasi" value="0" class="custom-control-input" {{ $ua === 0 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="sdm_update_0">Tidak</label>
                                            </div>
                                            @error('sdm_update_aplikasi')
                                            <small class="text-danger d-block">{{ $errors->first('sdm_update_aplikasi') }}</small>
                                            @enderror
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="instrumen6-section-title mt-4 mb-3">Jumlah SDM berdasarkan jenis tenaga dan status kepegawaian <span class="instrumen6-section-inline-note">(Isi jumlah dengan angka satuan, bukan rupiah)</span></h5>

                            <div class="row instrumen6-tenaga-wrap">
                                <div class="col-12">
                                    <div class="table-responsive mb-3">
                                        <table class="table table-bordered table-flush instrument-table table-instrumen6-tenaga w-100 mb-0">
                                            <thead class="thead-light text-center">
                                            <tr>
                                                <th style="width:2.5rem;" class="align-middle">No</th>
                                                <th class="text-left align-middle" style="min-width:220px;">Jenis tenaga dan status kepegawaian</th>
                                                <th class="align-middle" style="width:5.5rem;">PNS</th>
                                                <th class="align-middle" style="width:5.5rem;">PPPK</th>
                                                <th class="align-middle" style="width:5.5rem;">NON PNS</th>
                                                <th class="align-middle" style="min-width:7rem;">PNS sampai pensiun tahun depan</th>
                                                <th class="align-middle" style="width:5.5rem;">Jumlah</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @php $sdmTenagaRowNo = 0; @endphp
                                            @foreach($sdmTenagaOrder as $token)
                                                @if($token === '_kes')
                                                    <tr class="instrumen6-tenaga-section-row">
                                                        <td colspan="7" class="text-left">Tenaga Kesehatan</td>
                                                    </tr>
                                                @elseif($token === '_non_kes')
                                                    <tr class="instrumen6-tenaga-section-row">
                                                        <td colspan="7" class="text-left">Non Kesehatan</td>
                                                    </tr>
                                                @else
                                                    @php
                                                        $rowKey = $token;
                                                        $sdmTenagaRowNo++;
                                                        $rowStored = $sdmMatrixStored[$rowKey] ?? [];
                                                    @endphp
                                                    <tr data-sdm-row="{{ $rowKey }}">
                                                        <td class="text-center">{{ $sdmTenagaRowNo }}</td>
                                                        <td class="text-left">{{ $sdmTenagaRows[$rowKey] }}</td>
                                                        @foreach($sdmTenagaCols as $colKey)
                                                            @php
                                                                if ($colKey === 'non_pns') {
                                                                    $defaultCell = array_key_exists('non_pns', $rowStored)
                                                                        ? (int) $rowStored['non_pns']
                                                                        : (int) ($rowStored['ns'] ?? 0) + (int) ($rowStored['ppt_daerah'] ?? 0) + (int) ($rowStored['lain'] ?? 0);
                                                                } else {
                                                                    $defaultCell = (int) ($rowStored[$colKey] ?? 0);
                                                                }
                                                                $cellVal = old('tenaga.'.$rowKey.'.'.$colKey, $defaultCell);
                                                                $cellVal = ($cellVal === '' || $cellVal === null) ? 0 : (int) $cellVal;
                                                                $tenagaInputPlaceholderZero = ($cellVal === 0);
                                                            @endphp
                                                            <td class="text-center p-1">
                                                                <input type="number" min="0" max="99999" step="1"
                                                                       name="tenaga[{{ $rowKey }}][{{ $colKey }}]"
                                                                       class="form-control form-control-sm sdm-tenaga-in mx-auto js-sdm-tenaga-in"
                                                                       data-row="{{ $rowKey }}"
                                                                       data-sdm-col="{{ $colKey }}"
                                                                       @if($tenagaInputPlaceholderZero)
                                                                       value=""
                                                                       placeholder="0"
                                                                       @else
                                                                       value="{{ $cellVal }}"
                                                                       @endif>
                                                            </td>
                                                        @endforeach
                                                        <td class="text-center p-1 sdm-tenaga-total-cell">
                                                            <input type="text" readonly tabindex="-1"
                                                                   class="form-control form-control-sm mx-auto js-sdm-row-total text-center"
                                                                   data-row="{{ $rowKey }}"
                                                                   value="0"
                                                                   title="Jumlah per baris">
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                            <tr class="instrumen6-tenaga-footer-row font-weight-bold text-center">
                                                <td colspan="2" class="text-right pr-3">JUMLAH</td>
                                                @foreach($sdmTenagaCols as $colKey)
                                                    <td class="p-1">
                                                        <input type="text" readonly tabindex="-1"
                                                               class="form-control form-control-sm mx-auto js-sdm-col-total text-center"
                                                               data-col="{{ $colKey }}"
                                                               value="0"
                                                               title="Jumlah per kolom">
                                                    </td>
                                                @endforeach
                                                <td class="p-1 sdm-tenaga-total-cell">
                                                    <input type="text" readonly tabindex="-1"
                                                           class="form-control form-control-sm mx-auto js-sdm-grand-total-footer text-center"
                                                           value="0"
                                                           title="Jumlah total">
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end flex-wrap instrumen3-form-actions">
                                <button type="submit" class="btn btn-instrumen3-foot">Simpan</button>
                                @if(!empty($instrument6Complete))
                                    <a href="{{ route('admin.main.perizinan.kelengkapan.view', $identity->id) }}" class="btn btn-instrumen3-foot ml-2">
                                        Lanjut
                                    </a>
                                @else
                                    <span class="btn btn-instrumen3-foot ml-2 disabled"
                                          style="opacity:0.65;cursor:not-allowed;pointer-events:none;"
                                          title="Setelah semua butir terisi dan disimpan, tombol «Lanjut» akan tampil.">
                                        Lanjut
                                    </span>
                                @endif
                            </div>
                        </form>

                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                var form = document.getElementById('form-instrumen6');
                                if (!form) return;

                                var editBtn = document.getElementById('btn-edit-instrumen6');
                                var controls = form.querySelectorAll('input, select, textarea, button[type="submit"], input[type="submit"]');

                                function setViewMode(disabled) {
                                    controls.forEach(function (el) {
                                        if (el.type === 'hidden') return;
                                        if (el.classList.contains('js-sdm-row-total')
                                            || el.classList.contains('js-sdm-col-total')
                                            || el.classList.contains('js-sdm-grand-total-footer')) {
                                            return;
                                        }
                                        el.disabled = disabled;
                                    });
                                }

                                function syncLainnya() {
                                    var sel = form.querySelector('input.js-sdm-kepala-lainnya-trigger:checked');
                                    var inp = document.getElementById('sdm_kepala_lainnya_text');
                                    if (!inp) return;
                                    if (sel) {
                                        inp.style.display = 'block';
                                    } else {
                                        inp.style.display = 'none';
                                        inp.value = '';
                                    }
                                }
                                form.querySelectorAll('input.js-sdm-kepala-jenis').forEach(function (r) {
                                    r.addEventListener('change', syncLainnya);
                                });
                                syncLainnya();

                                @if($instrument6)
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

                                function parseTenagaInt(v) {
                                    var n = parseInt(String(v).replace(/\D/g, ''), 10);
                                    return isNaN(n) ? 0 : n;
                                }

                                function recalcSdmTenagaTotals() {
                                    var grand = 0;
                                    form.querySelectorAll('tr[data-sdm-row]').forEach(function (tr) {
                                        var rowSum = 0;
                                        tr.querySelectorAll('.js-sdm-tenaga-in').forEach(function (inp) {
                                            rowSum += parseTenagaInt(inp.value);
                                        });
                                        grand += rowSum;
                                        var out = tr.querySelector('.js-sdm-row-total');
                                        if (out) {
                                            out.value = String(rowSum);
                                        }
                                    });
                                    ['pns', 'pppk', 'non_pns', 'pensiun'].forEach(function (ck) {
                                        var colSum = 0;
                                        form.querySelectorAll('.js-sdm-tenaga-in[data-sdm-col="' + ck + '"]').forEach(function (inp) {
                                            colSum += parseTenagaInt(inp.value);
                                        });
                                        var colOut = form.querySelector('.js-sdm-col-total[data-col="' + ck + '"]');
                                        if (colOut) {
                                            colOut.value = String(colSum);
                                        }
                                    });
                                    var fg = form.querySelector('.js-sdm-grand-total-footer');
                                    if (fg) {
                                        fg.value = String(grand);
                                    }
                                }

                                form.querySelectorAll('.js-sdm-tenaga-in').forEach(function (inp) {
                                    inp.addEventListener('input', recalcSdmTenagaTotals);
                                    inp.addEventListener('change', recalcSdmTenagaTotals);
                                });
                                recalcSdmTenagaTotals();
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
