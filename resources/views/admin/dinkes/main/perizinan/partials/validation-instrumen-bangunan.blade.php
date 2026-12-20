@php
    // Logic to check if the Puskesmas is Rawat Inap (KP=2)
    $isRawatInapBangunan = $puskesmasDataUmum && (int) ($puskesmasDataUmum->kategori_pelayanan ?? 0) === 2;
    
    $bangunanQuestions = [
        1 => 'Koefisien Dasar Bangunan (KDB) Puskesmas maksimal 60%',
        2 => 'Koefisien Lantai Bangunan (KLB) Puskesmas maksimal 1,8%',
        3 => 'Koefisien Daerah Hijau (KDH) Puskesmas minimal 15%',
        4 => 'Tata letak ruang pelayanan pada bangunan Puskesmas diatur berdasarkan zona privasi kegiatan dan zona infeksius atau zona non infeksius serta zona pelayanan',
        5 => 'Pencahayaan dan penghawaan Puskesmas nyaman dan aman di semua bagian',
        6 => 'Lebar koridor Puskesmas minimal 2,4 meter, rapi dan bersih',
        7 => 'Tinggi langit-langit Puskesmas minimal 2,8 meter, rapi dan bersih',
        8 => 'Bila antar bangunan/ruangan di dalam Puskesmas menggunakan RAM, kemiringan tidak melebihi 7o',
        9 => 'Bangunan Puskesmas permanen, rapi, bersih, tidak pengap dan tidak berbau',
        10 => 'Lambang Puskesmas sesuai dengan Permenkes yang mengatur tentang penyelenggaraan Puskesmas dalam kondisi baik, rapi dan bersih',
        11 => 'Lambang Puskesmas diletakkan di depan bangunan yang mudah terlihat dari jarak jauh',
        12 => 'Papan nama Puskesmas dalam kondisi baik, rapi dan bersih',
        13 => 'Posisi bangunan terpisah dari bangunan lain',
        14 => 'Atap Puskesmas kuat, tidak bocor, tahan lama, dalam kondisi baik, rapi dan bersih',
        15 => 'Langit-langit Puskesmas kuat, berwarna terang, tidak menyebabkan silau, dalam kondisi baik, rapi dan bersih',
        16 => 'Material dinding Puskesmas keras, rata, tidak berpori, tidak menyebabkan silau, kedap air, dan dalam kondisi baik, rapi dan bersih',
        17 => 'Dinding KM/WC Puskesmas kedap air, dilapisi keramik minimal setinggi 150 cm dan dalam kondisi baik, rapi dan bersih',
        18 => 'Dinding laboratorium Puskesmas tahan bahan kimia, tidak berpori, dan dalam kondisi baik, rapi dan bersih',
        19 => 'Material lantai Puskesmas kuat, kedap air, permukaan rata, tidak licin, berwarna terang, dan dalam kondisi baik, rapi dan bersih',
        20 => 'Lantai KM/WC Puskesmas dari bahan yang tidak licin, air buangan tidak menggenang, dan dalam kondisi baik, rapi dan bersih',
        21 => 'Lebar bukaan pintu utama Puskesmas minimal 120 cm dan dalam kondisi baik, rapi dan bersih',
        22 => 'Lebar bukaan pintu ruang gawat darurat Puskesmas minimal 120 cm dan dalam kondisi baik, rapi dan bersih',
        23 => 'Pintu KM/WC pasien terbuka keluar dan lebar daun pintu minimal 90 cm serta mudah untuk dibuka dan ditutup serta dalam kondisi baik, rapi dan bersih',
        24 => 'Material pintu untuk KM/WC kedap air',
        25 => 'Mempunyai KM/WC untuk penyandang disabilitas dilengkapi dengan handrail yang memiliki posisi dan ketinggian disesuaikan dengan pengguna kursi roda dan penyandang disabilitas lain dan simbol penyandang disabilitas dalam kondisi baik, rapi dan bersih',
        26 => 'Halaman Puskesmas tidak banjir/ tergenang air saat hujan, dalam kondisi baik, rapi dan bersih',
        27 => 'Tersedia drainase yang baik sehingga tidak membuat banjir saat hujan turun',
        28 => 'Kursi ruang tunggu cukup/memadai untuk jumlah pasien yang datang, tidak sempit dan tidak mengganggu alur pelayanan/koridor serta rapi dan bersih',
        29 => 'Meubelar Puskesmas dalam kondisi baik, rapi dan bersih',
        30 => 'Terdapat tempat poster penyuluhan yang rapi dan tertata di bangunan Puskesmas',
        31 => 'Terdapat tempat khusus pemasangan spanduk atau baliho penyuluhan yang rapi dan di halaman Puskesmas',
        32 => 'Terdapat taman obat yang tertata rapi di area Puskesmas',
        33 => 'Puskesmas bebas dari asap rokok',
        34 => 'Semua ruang Puskesmas bebas dari tanda keberadaan kecoa',
        35 => 'Semua ruang Puskesmas bebas dari tanda keberadaan tikus',
        36 => 'Semua ruang Puskesmas bebas dari kucing',
        37 => 'Angka Bebas Jentik 100%',
        38 => 'Angka rata-rata populasi lalat < 2 ekor',
        39 => 'Terdapat Kartu Inventaris Ruangan (KIR) pada setiap ruangan Puskesmas yang telah diisi lengkap',
        40 => 'Ketersediaan ruang kantor sesuai kebutuhan.',
        41 => 'Ketersediaan ruang pelayanan sesuai kebutuhan.',
        42 => 'Ketersediaan ruang penunjang sesuai kebutuhan.',
    ];
    $bangunan40Sub = ['a' => 'Ruang Administrasi Kantor', 'b' => 'Ruang Kepala Puskesmas', 'c' => 'Ruang Rapat/Diskusi', 'd' => 'Ruang MOOC', 'e' => 'Ruang KIE'];
    $bangunan41Sub = [
        'a' => 'Ruang Pendaftaran dan Rekam Medis',
        'b' => 'Ruang Klaster Kesehatan Ibu dan Anak',
        'b1' => 'Ruang Pelayanan Kesehatan Ibu',
        'b2' => 'Ruang Pelayanan Kesehatan Anak dan Remaja',
        'c' => 'Ruang Klaster Kesehatan Dewasa dan Lanjut Usia',
        'c1' => 'Ruang Skrining',
        'c2' => 'Ruang Pemeriksaan',
        'd' => 'Ruang Klaster Penanggulangan Penyakit Menular dan Kesehatan Lingkungan',
        'e' => 'Ruang Infeksius', 'f' => 'Ruang tindakan', 'g' => 'Ruang gawat darurat', 'h' => 'Ruang Pelayanan Kesehatan gigi dan mulut',
        'i' => 'Ruang persalinan', 'j' => 'Ruang rawat pasca persalinan', 'k' => 'Ruang Komunikasi Informasi dan Edukasi (KIE)', 'l' => 'Ruang farmasi',
        'm' => 'Ruang Laboratorium', 'm1' => 'Ruang Laboratorium Medis', 'm2' => 'Ruang Laboratorium Lingkungan', 'n' => 'Ruang Fisioterapi',
        'o' => 'Ruang Pelayanan Kesehatan Tradisional', 'p' => '(*) Ruang Rawat Inap', 'q' => 'Ruang Laktasi'
    ];
    $bangunan42Sub = [
        'a' => 'Ruang Tunggu', 'b' => 'Ruang Cuci Linen', 'c' => 'Ruang Sterilisasi dan Dekontaminasi', 'd' => 'Ruang Penyelenggaraan makanan (dapur/pantry)',
        'e' => '(*) Ruang Jaga Petugas Rawat Inap/Nurse Station', 'f' => '(*) Ruang Jaga Dokter/Perawat', 'g' => 'Gudang Umum', 'h' => 'Gudang Obat',
        'i' => 'Kamar mandi/Toilet (laki-laki dan perempuan terpisah)', 'j' => 'Rumah dinas tenaga kesehatan', 'k' => 'Parkir kendaraan roda 2 dan 4 serta garasi untuk ambulans, Kendaraan operasional, dan mobil jenazah'
    ];

    $riOnly41 = ['p'];
    $riOnly42 = ['e', 'f'];
@endphp

@foreach($bangunanQuestions as $no => $text)
    @php
        $fields = [];
        if($no <= 39) {
            $fields['bangunan_q'.$no] = ['label' => $text, 'ri' => false, 'type' => 'ya_tidak'];
        } elseif($no == 40) {
            foreach($bangunan40Sub as $code => $t) $fields['bangunan_q40_'.$code] = ['label' => $t, 'ri' => false, 'type' => 'ada_tidak'];
        } elseif($no == 41) {
            foreach($bangunan41Sub as $code => $t) {
                if(in_array($code, ['b','c','m'])) continue;
                $fields['bangunan_q41_'.$code] = ['label' => $t, 'ri' => in_array($code, $riOnly41), 'type' => 'ada_tidak'];
            }
        } elseif($no == 42) {
            foreach($bangunan42Sub as $code => $t) {
                $fields['bangunan_q42_'.$code] = ['label' => $t, 'ri' => in_array($code, $riOnly42), 'type' => 'ada_tidak'];
            }
        }
    @endphp

    @foreach($fields as $field => $info)
        @php
            $puskesmasVal = $puskesmasData ? $puskesmasData->$field : null;
            $provVal = $currentVal[$field] ?? null;
            $isRiOnly = $info['ri'];
            $isDisabled = !$isRawatInapBangunan && $isRiOnly;
            $isAdaTidak = ($info['type'] === 'ada_tidak');
        @endphp
        <tr class="{{ $isDisabled ? 'bg-light' : '' }}">
            <td class="text-center font-weight-bold">{{ str_replace(['bangunan_q', '_'], ['', '.'], $field) }}</td>
            <td style="white-space: normal;">
                {{ $info['label'] }}
                @if($isDisabled)
                    <span class="badge badge-secondary ml-2">N/A (Non Rawat Inap)</span>
                @endif
            </td>
            <td class="text-center">
                @if($isDisabled)
                    <div class="answer-box answer-na">N/A</div>
                @elseif($puskesmasVal === 1)
                    <div class="answer-box answer-ya">{{ $isAdaTidak ? 'Ada' : 'Ya' }}</div>
                @elseif($puskesmasVal === 0)
                    <div class="answer-box answer-tidak">{{ $isAdaTidak ? 'Tidak Ada' : 'Tidak' }}</div>
                @else
                    <div class="answer-box answer-na">—</div>
                @endif
            </td>
            <td class="validation-col">
                <div class="d-flex justify-content-center">
                    @if($isDisabled)
                        <span class="text-muted small">Auto-N/A</span>
                        <input type="hidden" name="{{$field}}" value="">
                    @else
                        <div class="custom-control custom-radio mr-3">
                            <input type="radio" id="{{$field}}_1" name="{{$field}}" value="1" class="custom-control-input" {{ ($provVal === "1" || $provVal === 1) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="{{$field}}_1">{{ $isAdaTidak ? 'Ada' : 'Ya' }}</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="{{$field}}_0" name="{{$field}}" value="0" class="custom-control-input" {{ ($provVal === "0" || $provVal === 0) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="{{$field}}_0">{{ $isAdaTidak ? 'Tidak Ada' : 'Tidak' }}</label>
                        </div>
                    @endif
                </div>
            </td>
        </tr>
    @endforeach
@endforeach
