@php
    $sdmQuestions = [
        'sdm_kepala_jenis' => 'Kepala Puskesmas (1. Dokter Umum, 2. Dokter Gigi, 3. Sarjana Kesehatan Masyarakat, 4. Lain-lain)',
        'sdm_pelatihan_manajemen' => 'Apakah kepala Puskesmas telah mengikuti pelatihan Manajemen Puskesmas',
        'sdm_update_aplikasi' => 'Melaksanakan pengisian dan update berkala Aplikasi',
    ];

    $kepalaLabels = [
        1 => '1. Dokter Umum',
        2 => '2. Dokter Gigi',
        3 => '3. Sarjana Kesehatan Masyarakat',
        4 => '4. Lain-lain'
    ];

    $matrixFields = [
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

    // SDM scoring summary from Puskesmas
    $sdmTotalTerisi = $puskesmasData ? (int) ($puskesmasData->sdm_total_terisi ?? 0) : 0;
    $sdmTotalYa = $puskesmasData ? (int) ($puskesmasData->sdm_total_ya ?? 0) : 0;
    $sdmPersentase = $puskesmasData ? (float) ($puskesmasData->sdm_persentase ?? 0) : 0;
@endphp

{{-- Scoring Summary --}}
@if($sdmTotalTerisi > 0)
<tr>
    <td colspan="3" class="bg-light py-3">
        <div class="d-flex align-items-center justify-content-center">
            <div class="mr-4 text-center">
                <small class="d-block text-uppercase font-weight-bold text-muted">Jenis Terpenuhi</small>
                <span class="h3 mb-0 text-success">{{ $sdmTotalYa }}/{{ $sdmTotalTerisi }}</span>
            </div>
            <div class="text-center">
                <small class="d-block text-uppercase font-weight-bold text-muted">Persentase SDM</small>
                <span class="h3 mb-0 text-primary">{{ number_format($sdmPersentase, 2) }}%</span>
            </div>
        </div>
        <div class="text-center mt-1">
            <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Skor validasi provinsi mengikuti hasil self assessment Puskesmas</small>
        </div>
    </td>
</tr>
@endif

@foreach($sdmQuestions as $field => $label)
    @php
        $puskesmasVal = $puskesmasData ? $puskesmasData->$field : null;
    @endphp
    <tr>
        <td class="text-center font-weight-bold">{{ $loop->iteration }}</td>
        <td style="white-space: normal;">{{ $label }}</td>
        <td class="text-center">
            @if($field === 'sdm_kepala_jenis')
                @php
                    $kj = (int) $puskesmasVal;
                    $displayKj = $kepalaLabels[$kj] ?? '—';
                    if ($kj === 4 && $puskesmasData->sdm_kepala_lainnya) {
                        $displayKj .= ' (' . $puskesmasData->sdm_kepala_lainnya . ')';
                    }
                @endphp
                <div class="answer-box bg-light text-dark p-1 rounded">{{ $displayKj }}</div>
            @elseif($puskesmasVal === 1)
                <div class="answer-box answer-ya">Ya</div>
            @elseif($puskesmasVal === 0)
                <div class="answer-box answer-tidak">Tidak</div>
            @else
                <div class="answer-box answer-na">—</div>
            @endif
        </td>
    </tr>
@endforeach

<tr>
    <td colspan="3" class="bg-secondary text-dark font-weight-bold py-2">Jumlah SDM berdasarkan jenis tenaga dan status kepegawaian</td>
</tr>

@php
    $matrixStored = ($puskesmasData && is_array($puskesmasData->sdm_tenaga_matrix)) ? $puskesmasData->sdm_tenaga_matrix : [];
@endphp

@foreach($matrixFields as $rowKey => $label)
    @php
        $rowStored = $matrixStored[$rowKey] ?? [];
        $totalRow = 0;
        foreach(['pns', 'pppk', 'non_pns', 'pensiun'] as $ck) {
            $totalRow += (int) ($rowStored[$ck] ?? 0);
        }
    @endphp
    <tr>
        <td class="text-center font-weight-bold">M{{ $loop->iteration }}</td>
        <td style="white-space: normal;">{{ $label }}</td>
        <td class="text-center">
            <div class="answer-box {{ $totalRow > 0 ? 'answer-ya' : 'answer-tidak' }}">
                Total: {{ $totalRow }}
            </div>
            <div class="small text-muted mt-1">
                (PNS: {{ (int)($rowStored['pns'] ?? 0) }}, PPPK: {{ (int)($rowStored['pppk'] ?? 0) }}, Non: {{ (int)($rowStored['non_pns'] ?? 0) }}, Pensiun: {{ (int)($rowStored['pensiun'] ?? 0) }})
            </div>
        </td>
    </tr>
@endforeach

{{-- Grand Total Row --}}
@php
    $grandPns = 0; $grandPppk = 0; $grandNon = 0; $grandPensiun = 0; $grandTotal = 0;
    foreach($matrixFields as $rk => $rl) {
        $rs = $matrixStored[$rk] ?? [];
        $grandPns += (int)($rs['pns'] ?? 0);
        $grandPppk += (int)($rs['pppk'] ?? 0);
        $grandNon += (int)($rs['non_pns'] ?? 0);
        $grandPensiun += (int)($rs['pensiun'] ?? 0);
    }
    $grandTotal = $grandPns + $grandPppk + $grandNon + $grandPensiun;
@endphp
<tr class="bg-light">
    <td class="text-center font-weight-bold" colspan="2"><strong>JUMLAH</strong></td>
    <td class="text-center">
        <div class="answer-box bg-primary text-white font-weight-bold">
            Total: {{ $grandTotal }}
        </div>
        <div class="small text-muted mt-1">
            (PNS: {{ $grandPns }}, PPPK: {{ $grandPppk }}, Non: {{ $grandNon }}, Pensiun: {{ $grandPensiun }})
        </div>
    </td>
</tr>
