@php
    $sections = [
        'A. IDENTITAS PENGISI' => [
            'nama_pengisi' => 'Nama Kepala Puskesmas / Yang Mengisi',
            'no_hp_pengisi' => 'Nomor Telepon Seluler',
            'tanggal_pengisian' => 'Tanggal Pengisian',
        ],
        'B. IDENTITAS PUSKESMAS' => [
            'nama_puskesmas' => 'Nama Puskesmas',
            'nomor_registrasi' => 'Nomor Registrasi Puskesmas',
            'tanggal_pendirian' => 'Tanggal Pendirian Puskesmas',
            'alamat' => 'Alamat Puskesmas',
            'kecamatan' => 'Kecamatan',
            'kabupaten_kota' => 'Kabupaten / Kota',
            'provinsi' => 'Provinsi',
            'telepon_puskesmas' => 'Nomor Telepon Puskesmas',
            'email' => 'Email Puskesmas',
            'website' => 'Website Puskesmas',
        ],
        'C. RIWAYAT PERIZINAN PUSKESMAS' => [
            'is_terakreditasi' => '1. Apakah Puskesmas sudah memiliki izin sebelumnya?',
            'tanggal_akreditasi' => '2. Tanggal Perizinan Puskesmas',
            'tanggal_berakhir_akreditasi' => '3. Tanggal Berakhir Perizinan Puskesmas',
            'strata_akreditasi' => '4. Strata Akreditasi Puskesmas',
        ]
    ];
@endphp

@foreach($sections as $sectionTitle => $fields)
    <tr>
        <td colspan="2" class="bg-secondary text-white font-weight-bold py-2">{{ $sectionTitle }}</td>
    </tr>
    @foreach($fields as $field => $label)
        @php
            $puskesmasVal = $puskesmasData ? $puskesmasData->$field : null;
            
            // Formatting display value
            $displayVal = $puskesmasVal;
            if($field === 'is_terakreditasi') {
                $displayVal = ($puskesmasVal == 1) ? 'Ya' : (($puskesmasVal == 0) ? 'Tidak' : '—');
            } elseif($field === 'tanggal_pengisian' || $field === 'tanggal_pendirian' || $field === 'tanggal_akreditasi' || $field === 'tanggal_berakhir_akreditasi') {
                $displayVal = $puskesmasVal ? \Carbon\Carbon::parse($puskesmasVal)->format('d-m-Y') : '—';
            } elseif(empty($displayVal)) {
                $displayVal = '—';
            }
        @endphp
    <tr>
        <td class="font-weight-bold text-dark" style="width: 300px; background-color: #f8f9fe;">{{ $label }}</td>
        <td class="text-left py-3">
            <span class="text-dark" style="font-size: 1rem; white-space: normal; word-break: break-word; display: block;">{{ $displayVal }}</span>
        </td>
    </tr>
    @endforeach
@endforeach
