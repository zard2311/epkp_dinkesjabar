@php
    $jsonPath = resource_path('views/admin/dinkes/main/perizinan/partials/peralatan_structure.json');
    $structure = [];
    if (file_exists($jsonPath)) {
        $structure = json_decode(file_get_contents($jsonPath), true);
    }
    
    $puskesmasAnswers = collect($puskesmasData ? ($puskesmasData->answers_list ?? []) : []);
    $isRawatInapVal = isset($isRawatInap) ? $isRawatInap : (($identity->kategori_pelayanan ?? null) == 2);
    $peralatanRiOnlyIndexes = array_merge([832, 835, 910, 911, 912, 913, 914, 915], range(1097, 1191), [1192]);
@endphp

@if(empty($structure))
    <tbody>
        <tr>
            <td colspan="4" class="text-center text-muted">Struktur data peralatan tidak ditemukan.</td>
        </tr>
    </tbody>
@else
    @php
        $lastMainSection = null;
        $rowNo = 1;
        $isPdfMode = isset($isPdfBa) && $isPdfBa;
        $groupIndexInSection = 0; // tracks position of group within its section
    @endphp

    @foreach($structure as $group)
        @php
            $mainSection = $group['main_section'];

            // Calculate status for Puskesmas and Provinsi
            $totalPuskesmasAda = 0;
            $totalPuskesmasTidak = 0;
            $totalPuskesmasUnanswered = 0;

            $totalProvAda = 0;
            $totalProvTidak = 0;
            $totalProvUnanswered = 0;

            $applicableQuestions = [];
            foreach ($group['questions'] as $q) {
                if (in_array($q['q_num'], $peralatanRiOnlyIndexes) && !$isRawatInapVal) {
                    continue;
                }
                $applicableQuestions[] = $q;
            }

            $applicableCount = count($applicableQuestions);

            foreach ($applicableQuestions as $q) {
                $qNum = $q['q_num'];
                $qKey = $q['key'];

                // Puskesmas
                $pVal = $puskesmasAnswers->get($qNum);
                if ($pVal !== null && $pVal !== '') {
                    if ($pVal == 1 || $pVal == 2) {
                        $totalPuskesmasAda++;
                    } elseif ($pVal == 3 || $pVal === 0 || $pVal === '0') {
                        $totalPuskesmasTidak++;
                    } else {
                        $totalPuskesmasUnanswered++;
                    }
                } else {
                    $totalPuskesmasUnanswered++;
                }

                // Provinsi
                $provVal = $currentVal[$qKey] ?? null;
                if ($provVal !== null && $provVal !== '') {
                    if ($provVal == 1 || $provVal == "1") {
                        $totalProvAda++;
                    } elseif ($provVal == 3 || $provVal == "3" || $provVal === 0 || $provVal === '0') {
                        $totalProvTidak++;
                    } else {
                        $totalProvUnanswered++;
                    }
                } else {
                    $totalProvUnanswered++;
                }
            }

            // Calculate categories
            if ($applicableCount === 0) {
                $puskesmasCat = 'N/A';
                $provinsiCat = 'N/A';
            } else {
                // Puskesmas
                if ($totalPuskesmasAda === $applicableCount) {
                    $puskesmasCat = 'Ada, Lengkap';
                } elseif ($totalPuskesmasAda === 0) {
                    $puskesmasCat = 'Tidak ada';
                } else {
                    $puskesmasCat = 'Ada, Tidak Lengkap';
                }

                // Provinsi
                if ($totalProvAda === $applicableCount) {
                    $provinsiCat = 'Ada, Lengkap';
                } elseif ($totalProvAda === 0) {
                    $provinsiCat = 'Tidak ada';
                } else {
                    $provinsiCat = 'Ada, Tidak Lengkap';
                }
            }

            // Map categories to classes
            $classMap = [
                'Ada, Lengkap'      => 'answer-ya',
                'Ada, Tidak Lengkap'=> 'answer-warning',
                'Tidak ada'         => 'answer-tidak',
                'N/A'               => 'answer-na',
            ];

            $pClass   = $classMap[$puskesmasCat] ?? 'answer-na';
            $provClass = $classMap[$provinsiCat] ?? 'answer-na';
        @endphp

        @if($mainSection !== $lastMainSection)
            @php
                $isFirstSection     = ($lastMainSection === null);
                $lastMainSection    = $mainSection;
                $rowNo              = 1;
                $groupIndexInSection = 0;
            @endphp

            @if($isPdfMode)
                {{--
                    PDF mode: use multiple <tbody> within the single <table>.
                    Close the previous tbody (unless this is the very first section).
                    Then open a new tbody with page-break-inside:avoid so the section
                    header row stays attached to the first data row that follows.
                --}}
                @if(!$isFirstSection)
                    </tbody>
                @endif
                <tbody style="page-break-inside: avoid;">
                    <tr class="section-row">
                        <td colspan="4" class="font-weight-bold py-2 px-3 section-header-td"
                            style="background-color: #e2e8f0; color: #1a202c; font-size: 13px;
                                   text-align: left; border: 1px solid #000;">
                            {{ $mainSection }}
                        </td>
                    </tr>
            @else
                {{-- Non-PDF mode: keep the original single-tr approach (preview / manual) --}}
                <tr class="section-row"
                    style="page-break-inside:avoid !important; break-inside:avoid !important;
                           page-break-after:avoid !important; break-after:avoid !important;">
                    <td colspan="4" class="font-weight-bold py-2 px-3 section-header-td"
                        style="background-color: #e2e8f0; color: #1a202c; font-size: 13px;
                               text-align: left; border: 1px solid #000;
                               page-break-after:avoid !important; break-after:avoid !important;">
                        {{ $mainSection }}
                    </td>
                </tr>
            @endif
        @else
            @php $groupIndexInSection++; @endphp

            @if($isPdfMode && $groupIndexInSection === 1)
                {{--
                    After the first group in this section has been rendered (it is already
                    inside the "avoid" tbody), close that tbody and open a plain one for the
                    remaining groups.  This keeps the header + first group together without
                    forcing ALL groups in a section onto one page.
                --}}
                </tbody>
                <tbody>
            @endif
        @endif

        {{-- ── Render the group rows ─────────────────────────────────────────── --}}
        @if($group['group_type'] === 'individual_questions')
            @foreach($applicableQuestions as $q)
                @php
                    $qNum    = $q['q_num'];
                    $qKey    = $q['key'];
                    $pVal    = $puskesmasAnswers->get($qNum);
                    $provVal = $currentVal[$qKey] ?? null;

                    if ($qNum == 1460) {
                        $map      = [1 => '&ge; 80%', 2 => '70 - 79%', 3 => '61 - 69%', 4 => '&le; 60%'];
                        $pText    = isset($map[$pVal])    ? $map[$pVal]    : '—';
                        $provText = isset($map[$provVal]) ? $map[$provVal] : '—';
                        $pClass   = $pVal == 1    ? 'answer-ya'   : ($pVal == 2 || $pVal == 3    ? 'answer-warning' : ($pVal == 4    ? 'answer-tidak' : 'answer-na'));
                        $provClass = $provVal == 1 ? 'answer-ya'  : ($provVal == 2 || $provVal == 3 ? 'answer-warning' : ($provVal == 4 ? 'answer-tidak' : 'answer-na'));
                    } else {
                        $pText    = $pVal == 1 ? 'Ya'    : ($pVal    === 0 || $pVal    === '0' ? 'Tidak' : '—');
                        $provText = $provVal == 1 ? 'Ya' : ($provVal === 0 || $provVal === '0' ? 'Tidak' : '—');
                        $pClass   = $pVal == 1    ? 'answer-ya'  : ($pVal    === 0 || $pVal    === '0' ? 'answer-tidak' : 'answer-na');
                        $provClass = $provVal == 1 ? 'answer-ya' : ($provVal === 0 || $provVal === '0' ? 'answer-tidak' : 'answer-na');
                    }
                @endphp
                <tr>
                    <td class="text-center font-weight-bold" style="width: 50px; border: 1px solid #000;">{{ $rowNo++ }}</td>
                    <td style="white-space: normal; vertical-align: top; text-align: left; border: 1px solid #000; padding: 8px;">
                        {{ $q['label'] }}
                    </td>
                    <td class="text-center" style="width: 150px; vertical-align: middle; padding: 10px; border: 1px solid #000;">
                        <div class="answer-box {{ $pClass }}">{!! $pText !!}</div>
                    </td>
                    <td class="text-center validation-col" style="width: 150px; vertical-align: middle; padding: 10px; border: 1px solid #000;">
                        <div class="answer-box {{ $provClass }}">{!! $provText !!}</div>
                    </td>
                </tr>
            @endforeach
        @else
            @php
                $isAlatTunggal = $group['group_type'] === 'alat_tunggal';
                $chunks        = $isAlatTunggal ? array_chunk($applicableQuestions, 30) : [$applicableQuestions];
                $numChunks     = count($chunks);
            @endphp
            @foreach($chunks as $chunkIndex => $chunk)
                @php
                    $bTop          = $chunkIndex === 0              ? '1px solid #000' : 'none';
                    $bBottom       = $chunkIndex === ($numChunks-1) ? '1px solid #000' : 'none';
                    $mergedBorder  = "border-left: 1px solid #000; border-right: 1px solid #000; border-top: {$bTop}; border-bottom: {$bBottom};";
                @endphp
                <tr>
                    <td class="text-center font-weight-bold" style="width: 50px; {{ $mergedBorder }}">
                        @if($chunkIndex === 0) {{ $rowNo++ }} @endif
                    </td>
                    <td style="white-space: normal; vertical-align: top; text-align: left; border: 1px solid #000; padding: 8px;">
                        @if($isAlatTunggal)
                            @if($chunkIndex === 0)
                                <div style="font-weight: bold; margin-bottom: 5px;">{{ $group['group_name'] }}</div>
                            @endif
                            <ol start="{{ ($chunkIndex * 30) + 1 }}"
                                style="margin: 5px 0 0 0; padding-left: 20px; font-size: 11px; line-height: 1.3; list-style-type: decimal;">
                                @foreach($chunk as $q)
                                    <li style="margin-bottom: 2px;">{{ $q['label'] }}</li>
                                @endforeach
                            </ol>
                        @else
                            <div style="font-weight: bold;">{{ $group['group_name'] }}</div>
                        @endif
                    </td>
                    <td class="text-center" style="width: 150px; vertical-align: top; padding-top: 10px; {{ $mergedBorder }}">
                        @if($chunkIndex === 0)
                            <div class="answer-box {{ $pClass }}">{{ $puskesmasCat }}</div>
                        @endif
                    </td>
                    <td class="text-center validation-col" style="width: 150px; vertical-align: top; padding-top: 10px; {{ $mergedBorder }}">
                        @if($chunkIndex === 0)
                            <div class="answer-box {{ $provClass }}">{{ $provinsiCat }}</div>
                        @endif
                    </td>
                </tr>
            @endforeach
        @endif
        {{-- ── End of group rendering ────────────────────────────────────────── --}}

    @endforeach

    @if($isPdfMode)
        </tbody>{{-- close the last open tbody --}}
    @endif
@endif
