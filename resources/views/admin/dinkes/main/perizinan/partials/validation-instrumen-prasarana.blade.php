@php
    // $isRawatInap is passed from the controller (based on Instrument1 kategori_pelayanan === 2)

    // Sequence of questions to match the re-numbered display on the Puskesmas side
    $prasaranaSequence = [
        '1. SISTEM PENGHAWAAN' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
        '2. SISTEM PENCAHAYAAN' => [12, 13, 14, 15],
        '3. SISTEM PENGELOLAAN AIR BERSIH, SANITASI DAN HIGIENE' => [17, 18, 19, 21, 20, 22, 23, 24, 25, 26, 27, 28, 29, 30],
        '4. SISTEM KELISTRIKAN' => [31, 32, 33, 34, 35, 36, 37, 38],
        '5. TEKNOLOGI KOMUNIKASI DAN SISTEM INFORMASI' => [39, 40, 41, 42, 43, 44, 45, 46, 47],
        '6. SISTEM GAS MEDIK' => [48, 49, 50],
        '7. SISTEM PROTEKSI PETIR' => [51],
        '8. SISTEM PROTEKSI KEBAKARAN' => [52, 53, 54, 55],
        '9. SISTEM EVAKUASI' => [56],
        '10. SISTEM PENGENDALIAN KEBISINGAN' => [57, 58],
        '11. SISTEM TRANSPORTASI VERTIKAL DALAM PUSKESMAS' => [59, 60],
        '12. KENDARAAN OPERASIONAL, AMBULANS DAN MOBIL JENAZAH' => [61, 62, 63, 64, 65, 66, 67],
    ];

    $questionTexts = [
        1 => 'Bila menggunakan ventilasi alami pada ruangan, minimal 15% dari luas lantai ruangan tersebut',
        2 => 'Terdapat pendingin ruangan/AC pada ruang farmasi yang terawat and bersih',
        3 => 'Terdapat pendingin ruangan/AC pada ruang tindakan yang terawat and bersih',
        4 => 'Terdapat pendingin ruangan/AC pada ruang persalinan yang terawat and bersih',
        5 => 'Terdapat pendingin ruangan/AC pada ruang laboratorium yang terawat and bersih',
        6 => 'Di Laboratorium and ruang pemeriksaan, penempatan kipas angin/AC membuat arah aliran udara bergerak dari petugas kesehatan ke arah pasien',
        7 => 'Ventilasi ruang tunggu and pemeriksaan membuat nyaman and aman pasien and petugas Puskesmas serta dalam kondisi baik, rapi and bersih',
        8 => 'Udara di dalam Puskesmas tidak pengap/terasa nyaman',
        9 => 'Udara di dalam Puskesmas tidak berbau',
        10 => 'Kelembapan berkisar 40-70% RH',
        11 => 'Laju ventilasi udara 0,15 - 0,50 meter/detik',
        12 => 'Pencahayaan dalam ruangan Puskesmas terdistribusi merata',
        13 => 'Ruang kantor, Ruang rapat, Ruang Kepala Puskesmas, Ruang pendaftaran and rekam medis, Ruang klaster kesehatan ibu and anak, Ruang klaster kesehatan dewasa and penyakit usia, Ruang klaster penanggulangan penyakit menular and kesehatan lingkungan, Ruang infeksius, Ruang kesehatan gigi and mulut, Ruang KIE, Ruang laktasi, Ruang farmasi, Ruang fisioterapi, Ruang Pelayanan Kesehatan tradisional, Ruang rawat inap, Ruang rawat pasca persalinan; mempunyai tingkat pencahayaan rata-rata 200 Lux',
        14 => 'Ruang laboratorium, Ruang tindakan, Ruang gawat darurat, Ruang persalinan; mempunyai tingkat pencahayaan rata-rata 300 Lux',
        15 => 'Dapur, Ruang tunggu, Gudang umum, KM/WC, Ruang sterilisasi, Ruang cuci linen, koridor; mempunyai tingkat pencahayaan rata-rata 100 Lux',
        17 => 'Ketersediaan air untuk hygiene and sanitasi di Puskesmas dalam keadaan baik and bersih serta mengalir 24 jam',
        18 => 'Ketersediaan air untuk keperluan hygiene and sanitasi untuk pasien rawat jalan 15-20 liter/orang/hari',
        19 => 'Ketersediaan air untuk keperluan hygiene and sanitasi untuk pasien rawat inap 40-60 liter/orang/hari',
        21 => 'Ketersediaan air untuk keperluan hygiene and sanitasi untuk ruang bersalin 100 liter/orang/hari',
        20 => 'Sumber Air Bersih',
        22 => 'Saluran air limbah kedap air, bersih dari sampah and dilengkapi penutup dengan bak kontrol untuk menjaga kemiringan saluran minimal 1%',
        23 => 'Terdapat IPAL Puskesmas',
        24 => 'Tersedia tempat sampah minimal 2 buah per ruangan',
        25 => 'Puskesmas melakukan pemilahan sampah infeksius, benda tajam, and sampah non infeksius',
        26 => 'Terdapat tempat penampungan sementara (TPS) limbah B3 Puskesmas dengan kapasitas yang cukup dalam kondisi baik, rapi and bersih, and berizin',
        27 => 'Tersedia wastafel pada ruang persalinan, ruang pemeriksaan umum, ruang gigi and mulut, ruang farmasi, ruang laboratorium, toilet pengunjung, sputum booth dalam kondisi baik, rapi and bersih',
        28 => 'Tidak ada serbet/lap handuk/lap kain untuk mengeringkan tangan di tempat wastafel',
        29 => 'Tersedia handrub di ruang rawat inap and pasca persalinan, koridor Puskesmas, and pintu keluar Puskesmas',
        30 => 'Tersedia septic tank yang tersambung ke IPAL. Jika dengan resapan maka harus secara rutin dilakukan penyedotan',
        31 => 'Sumber daya listrik utama Puskesmas',
        32 => 'Kekuatan daya listrik PLN',
        33 => 'Sumber daya listrik cadangan/darurat',
        34 => 'Kekuatan daya listrik cadangan',
        35 => 'Listrik tersedia 24 jam dalam sehari',
        36 => 'Ketersediaan listrik mencukupi untuk kebutuhan pelayanan Puskesmas',
        37 => 'Tersedia sumber daya listrik cadangan/darurat minimal 75% dari daya listrik normal',
        38 => 'Peletakan/penataan kabel listrik Puskesmas dalam kondisi yang aman, baik and rapi',
        39 => 'Tersedia saluran telepon kabel Puskesmas',
        40 => 'Tersedia telepon seluler khusus Puskesmas',
        41 => 'Tersedia telepon khusus di Unit Gawat Darurat',
        42 => 'Tersedia jaringan internet berfungsi',
        43 => 'Penerangan pasien dengan jelas di area ruang tunggu',
        44 => 'Terdapat sistem antrian menggunakan nomor yang jelas',
        45 => 'Terdapat mesin nomor antrian bagi pasien yang mendaftar',
        46 => 'Terdapat monitor/TV yang menginformasikan nomor urut antrian pasien yang sedang dipanggil',
        47 => 'Terdapat perkiraan waktu pelayanan untuk range nomor antrian tertentu',
        48 => 'Tabung gas medik (Oksigen) Puskesmas cat warna putih and lambang identitas baik and bersih',
        49 => 'Saat digunakan tabung gas medik harus menggunakan pengaman seperti troli tabung atau dirantai and dalam kondisi rapi',
        50 => 'Saat tabung tidak digunakan tabung harus menggunakan tutup pelindung/katup yang dipasang erat and dirantai',
        51 => 'Puskesmas mempunyai sistem proteksi petir terstandar',
        52 => 'Puskesmas mempunyai Alat Pemadam Api Ringan (APAR) dalam kondisi baik, rapi and bersih',
        53 => 'APAR berkapasitas 2 kg, terpasang minimal satu buah, antara satu and lainnya tidak boleh melebihi 15 m, dalam kondisi baik, rapi and bersih',
        54 => 'APAR diletakkan pada dinding dengan ketinggian antara 15 - 120 cm dari daril lantai, dalam kondisi baik, rapi and bersih',
        55 => 'Di Ruang Genset tersedia APAR CO2',
        56 => 'Puskesmas harus menyediakan tanda/arah/petunjuk evakuasi yang jelas ke arah titik kumpul jika terjadi keadaan emergensi',
        57 => 'Intensitas kebisingan equivalen di luar bangunan Puskesmas tidak lebih dari 75 dBA',
        58 => 'Intensitas kebisingan equivalen di dalam bangunan Puskesmas tidak lebih dari 65 dBA',
        59 => 'Bila Tangga, maka: Ukuran Tinggi Pijakan (15-17) cm; Kemiringan30 cm dari batas tangga, ujung berbelok sesuai ketentuan',
        60 => 'Bila Ram, Apakah itu: Landaian Menerus, Berbelok, Berbalik Arah, atau Kearah Pintu, maka: Sudut Kemiringan Pijakan (≤70 and panjang mendatar Ram Maksimal (9 m), Lebar Pijakan Minimal 120 cm, Lebar Bordes minimal 180 cm (Bila di lantai atas untuk pelayanan), sesuai ketentuan',
        61 => 'Kendaraan operasional (Roda 4/4WD/Perahu bermotor/Lainnya)',
        62 => 'Kendaraan Ambulans (Roda 4/4WD/Perahu bermotor/Lainnya)',
        63 => 'Mobil jenazah',
        64 => 'Roda-2: Standar/Trail',
        65 => 'Kendaraan operasional dalam kondisi baik, bersih and berfungsi serta mempunyai perlengkapan/alat yang lengkap sebagai bagian kendaraan operasional',
        66 => 'Ambulans Puskesmas dalam kondisi baik, bersih dan berfungsi serta mempunyai alat kesehatan yang lengkap sebagai ambulan',
        67 => 'Puskesmas mempunyai daftar rujukan RS yang jelas dan sesuai dengan kebutuhan pasien',
    ];

    $labelMapAir = [1 => '1. Perusahaan Air Minum', 2 => '2. Sumber Air Tanah', 3 => '3. Lainnya'];
    $labelMapListrik = [
        1 => '1. PLN', 2 => '2. Tenaga Surya/Solarsel', 3 => '3. Generator listrik', 4 => '4. Tenaga Angin', 5 => '5. Tenaga Air', 6 => '6. Lainnya'
    ];
    $labelMapCadangan = [1 => '1. Generator listrik', 2 => '2. UPS'];

    $yesNoList = [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,18,19,21,22,23,24,25,26,27,28,29,30,35,36,37,38,43,44,45,46,47,48,49,50,52,53,54,55,56,57,58,65,66,67];
    $adaTidakList = [39,40,41,42,51,61,62,63,64];
    $sesuaiTidakList = [59,60];

    $displayCounter = 0;
@endphp

@foreach($prasaranaSequence as $sectionTitle => $questions)
    <tr class="section-row" style="page-break-inside: avoid !important; break-inside: avoid !important; page-break-after: avoid !important; break-after: avoid !important;">
        <td colspan="4" class="bg-secondary text-dark font-weight-bold py-2 section-header-td" style="page-break-after: avoid !important; break-after: avoid !important;">{{ $sectionTitle }}</td>
    </tr>
    @foreach($questions as $dbNo)
        @php
            $field = 'prasarana_q'.$dbNo;
            $isRowRawatInapOnly = in_array($dbNo, [19, 29]);
            $isDisabled = $isRowRawatInapOnly && !$isRawatInap;

            // Sync jumps to match JS logic on Puskesmas side exactly
            if ($dbNo === 20) {
                $displayCounter = 19;
            } elseif ($dbNo === 31) {
                $displayCounter = 29;
            } elseif ($dbNo === 39) {
                $displayCounter = 37;
            }

            if ($isDisabled) {
                // If it's hidden in Puskesmas view, it shouldn't have a number or be shown.
                continue; 
            }

            $displayCounter++;
            $currentNumber = $displayCounter;

            $text = $questionTexts[$dbNo] ?? 'Unknown Question';
            $puskesmasVal = $puskesmasData ? $puskesmasData->$field : null;
            $provVal = $currentVal[$field] ?? null;

            $displayAnswer = '—';
            if ($puskesmasVal !== null) {
                if ($dbNo === 20) {
                    $airId = $puskesmasData->prasarana_sumber_air_bersih;
                    $displayAnswer = $labelMapAir[$airId] ?? '—';
                    if ($airId == 3 && $puskesmasData->prasarana_sumber_air_lainnya) {
                        $displayAnswer .= ' (' . $puskesmasData->prasarana_sumber_air_lainnya . ')';
                    }
                } elseif ($dbNo === 31) {
                    $utamaId = $puskesmasData->prasarana_sumber_listrik_utama;
                    $displayAnswer = $labelMapListrik[$utamaId] ?? '—';
                    if ($utamaId == 6 && $puskesmasData->prasarana_sumber_listrik_utama_lainnya) {
                        $displayAnswer .= ' (' . $puskesmasData->prasarana_sumber_listrik_utama_lainnya . ')';
                    }
                } elseif ($dbNo === 32) {
                    $displayAnswer = ($puskesmasData->prasarana_kekuatan_daya_pln ?? 0) . ' VA';
                } elseif ($dbNo === 33) {
                    $cadId = $puskesmasData->prasarana_sumber_listrik_cadangan;
                    $displayAnswer = $labelMapCadangan[$cadId] ?? '—';
                } elseif ($dbNo === 34) {
                    $displayAnswer = ($puskesmasData->prasarana_kekuatan_daya_cadangan ?? 0) . ' VA';
                } elseif (in_array($dbNo, $yesNoList)) {
                    $displayAnswer = ($puskesmasVal == 1) ? 'Ya' : 'Tidak';
                } elseif (in_array($dbNo, $adaTidakList)) {
                    $displayAnswer = ($puskesmasVal == 1) ? 'Ada' : 'Tidak Ada';
                    if ($dbNo === 63 && $puskesmasVal == 1) {
                        $jumlah = (int)($puskesmasData->prasarana_mobil_jenazah_jumlah ?? 0);
                        if ($jumlah > 0) $displayAnswer .= ' (' . $jumlah . ')';
                    } elseif ($dbNo === 64 && $puskesmasVal == 1) {
                        $jumlah = (int)($puskesmasData->prasarana_roda2_jumlah ?? 0);
                        if ($jumlah > 0) $displayAnswer .= ' (' . $jumlah . ')';
                    }
                } elseif (in_array($dbNo, $sesuaiTidakList)) {
                    $displayAnswer = ($puskesmasVal == 1) ? 'Sesuai' : 'Tidak Sesuai';
                }
            }

            $provDisplayAnswer = '—';
            if ($provVal !== null || in_array($dbNo, [20, 31, 32, 33, 34])) {
                if ($dbNo === 20) {
                    $airId = $currentVal['prasarana_sumber_air_bersih'] ?? null;
                    if ($airId) {
                        $provDisplayAnswer = $labelMapAir[$airId] ?? '—';
                        if ($airId == 3 && !empty($currentVal['prasarana_sumber_air_lainnya'])) {
                            $provDisplayAnswer .= ' (' . $currentVal['prasarana_sumber_air_lainnya'] . ')';
                        }
                    }
                } elseif ($dbNo === 31) {
                    $utamaId = $currentVal['prasarana_sumber_listrik_utama'] ?? null;
                    if ($utamaId) {
                        $provDisplayAnswer = $labelMapListrik[$utamaId] ?? '—';
                        if ($utamaId == 6 && !empty($currentVal['prasarana_sumber_listrik_utama_lainnya'])) {
                            $provDisplayAnswer .= ' (' . $currentVal['prasarana_sumber_listrik_utama_lainnya'] . ')';
                        }
                    }
                } elseif ($dbNo === 32) {
                    if (isset($currentVal['prasarana_kekuatan_daya_pln']) && $currentVal['prasarana_kekuatan_daya_pln'] !== '') {
                        $provDisplayAnswer = $currentVal['prasarana_kekuatan_daya_pln'] . ' VA';
                    }
                } elseif ($dbNo === 33) {
                    $cadId = $currentVal['prasarana_sumber_listrik_cadangan'] ?? null;
                    if ($cadId) {
                        $provDisplayAnswer = $labelMapCadangan[$cadId] ?? '—';
                    }
                } elseif ($dbNo === 34) {
                    if (isset($currentVal['prasarana_kekuatan_daya_cadangan']) && $currentVal['prasarana_kekuatan_daya_cadangan'] !== '') {
                        $provDisplayAnswer = $currentVal['prasarana_kekuatan_daya_cadangan'] . ' VA';
                    }
                } elseif (in_array($dbNo, $yesNoList)) {
                    if ($provVal !== null) $provDisplayAnswer = ($provVal == 1) ? 'Ya' : 'Tidak';
                } elseif (in_array($dbNo, $adaTidakList)) {
                    if ($provVal !== null) $provDisplayAnswer = ($provVal == 1) ? 'Ada' : 'Tidak Ada';
                } elseif (in_array($dbNo, $sesuaiTidakList)) {
                    if ($provVal !== null) $provDisplayAnswer = ($provVal == 1) ? 'Sesuai' : 'Tidak Sesuai';
                }
            }
        @endphp
        <tr>
            <td class="text-center font-weight-bold">{{ $currentNumber }}</td>
            <td style="white-space: normal;">
                {{ $text }}
                @if($isRowRawatInapOnly)
                    <span class="text-danger font-weight-bold">*</span>
                @endif
            </td>
            <td class="text-center">
                <div class="answer-box {{ ($puskesmasVal == 1 || in_array($dbNo, [20,31,32,33,34])) ? 'answer-ya' : 'answer-tidak' }}">
                    {{ $displayAnswer }}
                </div>
            </td>
            <td class="validation-col">
                @if(isset($isRecapMode) && $isRecapMode)
                    @if(in_array($dbNo, [20, 31, 32, 33, 34]))
                        <div class="text-center w-100">
                            <div class="answer-box {{ $provDisplayAnswer !== '—' ? 'answer-ya' : 'answer-tidak' }}">
                                {{ $provDisplayAnswer }}
                            </div>
                        </div>
                    @else
                        <div class="d-flex justify-content-center">
                            @php
                                $provLabel1 = 'Ya';
                                $provLabel0 = 'Tidak';
                                if (in_array($dbNo, $adaTidakList)) {
                                    $provLabel1 = 'Ada';
                                    $provLabel0 = 'Tidak Ada';
                                } elseif (in_array($dbNo, $sesuaiTidakList)) {
                                    $provLabel1 = 'Sesuai';
                                    $provLabel0 = 'Tidak Sesuai';
                                }
                            @endphp
                            <div class="custom-control custom-radio mr-3">
                                <input type="radio" id="{{$field}}_1_recap" name="{{$field}}_recap" value="1" class="custom-control-input" {{ ($provVal === "1" || $provVal === 1) ? 'checked' : '' }} disabled>
                                <label class="custom-control-label" for="{{$field}}_1_recap">{{ $provLabel1 }}</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="{{$field}}_0_recap" name="{{$field}}_recap" value="0" class="custom-control-input" {{ ($provVal === "0" || $provVal === 0) ? 'checked' : '' }} disabled>
                                <label class="custom-control-label" for="{{$field}}_0_recap">{{ $provLabel0 }}</label>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="d-flex justify-content-center">
                        @if ($dbNo === 20)
                        <!-- Sumber Air Bersih -->
                        <div class="w-100">
                            <select name="prasarana_sumber_air_bersih" class="form-control form-control-sm mb-1" style="width: 100%;" onchange="this.nextElementSibling.style.display = this.value == '3' ? '' : 'none';">
                                <option value="">- Pilih Sumber Air -</option>
                                <option value="1" {{ ($currentVal['prasarana_sumber_air_bersih'] ?? '') == '1' ? 'selected' : '' }}>1. Perusahaan Air Minum</option>
                                <option value="2" {{ ($currentVal['prasarana_sumber_air_bersih'] ?? '') == '2' ? 'selected' : '' }}>2. Sumber Air Tanah</option>
                                <option value="3" {{ ($currentVal['prasarana_sumber_air_bersih'] ?? '') == '3' ? 'selected' : '' }}>3. Lainnya</option>
                            </select>
                            <input type="text" name="prasarana_sumber_air_lainnya" class="form-control form-control-sm mt-1" placeholder="Lainnya..." value="{{ $currentVal['prasarana_sumber_air_lainnya'] ?? '' }}" {{ ($currentVal['prasarana_sumber_air_bersih'] ?? '') == '3' ? '' : 'style="display:none;"' }}>
                        </div>
                    @elseif ($dbNo === 31)
                        <!-- Sumber Daya Listrik Utama -->
                        <div class="w-100">
                            <select name="prasarana_sumber_listrik_utama" class="form-control form-control-sm mb-1" style="width: 100%;" onchange="this.nextElementSibling.style.display = this.value == '6' ? '' : 'none';">
                                <option value="">- Pilih Sumber Listrik -</option>
                                <option value="1" {{ ($currentVal['prasarana_sumber_listrik_utama'] ?? '') == '1' ? 'selected' : '' }}>1. PLN</option>
                                <option value="2" {{ ($currentVal['prasarana_sumber_listrik_utama'] ?? '') == '2' ? 'selected' : '' }}>2. Tenaga Surya/Solarsel</option>
                                <option value="3" {{ ($currentVal['prasarana_sumber_listrik_utama'] ?? '') == '3' ? 'selected' : '' }}>3. Generator listrik</option>
                                <option value="4" {{ ($currentVal['prasarana_sumber_listrik_utama'] ?? '') == '4' ? 'selected' : '' }}>4. Tenaga Angin</option>
                                <option value="5" {{ ($currentVal['prasarana_sumber_listrik_utama'] ?? '') == '5' ? 'selected' : '' }}>5. Tenaga Air</option>
                                <option value="6" {{ ($currentVal['prasarana_sumber_listrik_utama'] ?? '') == '6' ? 'selected' : '' }}>6. Lainnya</option>
                            </select>
                            <input type="text" name="prasarana_sumber_listrik_utama_lainnya" class="form-control form-control-sm mt-1" placeholder="Lainnya..." value="{{ $currentVal['prasarana_sumber_listrik_utama_lainnya'] ?? '' }}" {{ ($currentVal['prasarana_sumber_listrik_utama'] ?? '') == '6' ? '' : 'style="display:none;"' }}>
                        </div>
                    @elseif ($dbNo === 32)
                        <div class="input-group input-group-sm w-100">
                            <input type="number" name="prasarana_kekuatan_daya_pln" class="form-control" value="{{ $currentVal['prasarana_kekuatan_daya_pln'] ?? '' }}">
                            <div class="input-group-append"><span class="input-group-text">VA</span></div>
                        </div>
                    @elseif ($dbNo === 33)
                        <!-- Sumber Listrik Cadangan -->
                        <div class="w-100">
                            <select name="prasarana_sumber_listrik_cadangan" class="form-control form-control-sm" style="width: 100%;">
                                <option value="">- Pilih -</option>
                                <option value="1" {{ ($currentVal['prasarana_sumber_listrik_cadangan'] ?? '') == '1' ? 'selected' : '' }}>1. Generator listrik</option>
                                <option value="2" {{ ($currentVal['prasarana_sumber_listrik_cadangan'] ?? '') == '2' ? 'selected' : '' }}>2. UPS</option>
                            </select>
                        </div>
                    @elseif ($dbNo === 34)
                        <div class="input-group input-group-sm w-100">
                            <input type="number" name="prasarana_kekuatan_daya_cadangan" class="form-control" value="{{ $currentVal['prasarana_kekuatan_daya_cadangan'] ?? '' }}">
                            <div class="input-group-append"><span class="input-group-text">VA</span></div>
                        </div>
                    @else
                        @php
                            $provLabel1 = 'Ya';
                            $provLabel0 = 'Tidak';
                            if (in_array($dbNo, $adaTidakList)) {
                                $provLabel1 = 'Ada';
                                $provLabel0 = 'Tidak Ada';
                            } elseif (in_array($dbNo, $sesuaiTidakList)) {
                                $provLabel1 = 'Sesuai';
                                $provLabel0 = 'Tidak Sesuai';
                            }
                        @endphp
                        <div class="custom-control custom-radio mr-3">
                            <input type="radio" id="{{$field}}_1" name="{{$field}}" value="1" class="custom-control-input" {{ ($provVal === "1" || $provVal === 1) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="{{$field}}_1">{{ $provLabel1 }}</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="{{$field}}_0" name="{{$field}}" value="0" class="custom-control-input" {{ ($provVal === "0" || $provVal === 0) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="{{$field}}_0">{{ $provLabel0 }}</label>
                        </div>
                        @endif
                    </div>
                @endif
            </td>
        </tr>
    @endforeach
@endforeach
