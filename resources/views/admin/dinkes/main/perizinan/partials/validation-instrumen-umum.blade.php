@php
    $umumSections = [
        'III.A ORGANISASI MANAJEMEN' => [
            'nomor_sertifikat_standar' => 'Nomor Sertifikat Standar',
            'tanggal_terbit_sertifikat_standar' => 'Tanggal Terbit Sertifikat Standar',
            'kategori_wilayah' => 'Kategori Puskesmas (berdasarkan karakteristik wilayah kerja)',
            'kategori_pelayanan' => 'Kategori Puskesmas (berdasarkan kemampuan pelayanan)',
        ],
        'III.B LOKASI PUSKESMAS' => [
            'lokasi_q1' => '1. Puskesmas mempunyai sertifikat tanah',
            'lokasi_q2' => '2. Puskesmas mempunyai Sertifikat Laik Fungsi',
            'lokasi_q3' => '3. Puskesmas tidak di tepi lereng',
            'lokasi_q4' => '4. Puskesmas tidak dekat kaki gunung yang rawan terhadap tanah longsor',
            'lokasi_q5' => '5. Puskesmas tidak dekat anak sungai, sungai atau badan air yang dapat mengikis',
            'lokasi_q6' => '6. Puskesmas tidak di atas atau dekat dengan jalur patahan aktif',
            'lokasi_q7' => '7. Puskesmas tidak di daerah rawan tsunami',
            'lokasi_q8' => '8. Puskesmas tidak di daerah rawan banjir',
            'lokasi_q9' => '9. Puskesmas tidak dalam zona topan',
            'lokasi_q10' => '10. Puskesmas tidak di daerah rawan badai',
            'lokasi_q11' => '11. Puskesmas mudah dijangkau oleh masyarakat',
            'lokasi_q12' => '12. Puskesmas memiliki akses transportasi',
            'lokasi_q13' => '13. Tersedia jalur yang aksesibel untuk penyandang disabilitas yang rapi dan bersih',
            'lokasi_q14' => '14. Fasilitas parkir Puskesmas memadai, rapi dan bersih',
            'lokasi_q15' => '15. Tersedia pagar keliling untuk pengamanan Puskesmas dalam kondisi baik, rapi dan bersih',
            'lokasi_q16' => '16. Puskesmas tidak berdiri di area sekitar Saluran Udara Tegangan Tinggi (SUTT) dan Saluran Udara Tegangan Ekstra Tinggi (SUTET)',
        ]
    ];
@endphp

@foreach($umumSections as $sectionTitle => $fields)
    <tr class="section-row" style="page-break-inside: avoid !important; break-inside: avoid !important; page-break-after: avoid !important; break-after: avoid !important;">
        <td colspan="2" class="bg-secondary text-dark font-weight-bold py-2 section-header-td" style="page-break-after: avoid !important; break-after: avoid !important;">{{ $sectionTitle }}</td>
    </tr>
    @foreach($fields as $field => $label)
        @php
            $puskesmasVal = null;
            if (isset($puskesmasData) && is_object($puskesmasData)) {
                $puskesmasVal = $puskesmasData->$field;
            } elseif (isset($puskesmasDataUmum) && is_object($puskesmasDataUmum)) {
                $puskesmasVal = $puskesmasDataUmum->$field;
            }
            
            $displayVal = $puskesmasVal;
            if($field === 'tanggal_terbit_sertifikat_standar') {
                $displayVal = $puskesmasVal ? \Carbon\Carbon::parse($puskesmasVal)->format('d-m-Y') : '—';
            } elseif($field === 'kategori_wilayah') {
                $wilayahs = [
                    1 => 'Tidak Terpencil',
                    2 => 'Kawasan Tidak Terpencil (Kawasan Pedesaan)',
                    3 => 'Kawasan Tidak Terpencil (Kawasan Perkotaan)',
                    4 => 'Kawasan Terpencil',
                    5 => 'Kawasan Sangat Terpencil'
                ];
                $displayVal = $wilayahs[$puskesmasVal] ?? '—';
            } elseif($field === 'kategori_pelayanan') {
                $pelayanans = [1 => 'Puskesmas Non Rawat Inap', 2 => 'Puskesmas Rawat Inap'];
                $displayVal = $pelayanans[$puskesmasVal] ?? '—';
            } elseif(strpos($field, 'lokasi_q') === 0) {
                // Keep as null for the colored span logic below
            }
            
            if ($displayVal === null || $displayVal === '') {
                $displayVal = '—';
            }
        @endphp
    <tr>
        <td class="font-weight-bold" style="width: 350px; background-color: #f8f9fe; color: #212529 !important; font-size: 13px;">{{ $label }}</td>
        <td class="text-left py-3">
            @if(strpos($field, 'lokasi_q') === 0)
                <span class="font-weight-bold {{ $puskesmasVal === 1 ? 'text-success' : ($puskesmasVal === 0 ? 'text-danger' : 'text-muted') }}" style="font-size: 1rem;">
                    @if($puskesmasVal === 1) <i class="fas fa-check-circle mr-1"></i> Ya @elseif($puskesmasVal === 0) <i class="fas fa-times-circle mr-1"></i> Tidak @else — @endif
                </span>
            @else
                <span style="color: #212529 !important; font-size: 14px !important; font-weight: normal !important; white-space: normal; word-break: break-word; display: inline-block !important;">{{ $displayVal }}</span>
            @endif
        </td>
    </tr>
    @endforeach
@endforeach
