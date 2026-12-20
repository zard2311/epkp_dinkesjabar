@php
    $obatQuestions = [
        'obat_ketersediaan' => 'Ketersediaan obat 40 (empat puluh) jenis obat esensial untuk Sediaan Farmasi.',
    ];
    $obatLabels = [
        1 => 'Seluruh obat',
        2 => '80% - <100%',
        3 => '<80%'
    ];
@endphp

@foreach($obatQuestions as $field => $label)
    @php
        $puskesmasVal = $puskesmasData ? $puskesmasData->$field : null;
        $provVal = $currentVal[$field] ?? null;
        $displayVal = $obatLabels[$puskesmasVal] ?? '—';
    @endphp
    <tr>
        <td class="text-center font-weight-bold">1</td>
        <td style="white-space: normal;">{{ $label }}</td>
        <td class="text-center">
            <div class="answer-box {{ $puskesmasVal == 1 ? 'answer-ya' : ($puskesmasVal == 2 ? 'answer-ya' : 'answer-tidak') }}">
                {{ $displayVal }}
            </div>
        </td>
        <td class="validation-col">
            <div class="d-flex flex-column align-items-start pl-3">
                @foreach($obatLabels as $val => $optLabel)
                <div class="custom-control custom-radio mb-1">
                    <input type="radio" id="{{$field}}_{{$val}}" name="{{$field}}" value="{{$val}}" class="custom-control-input" {{ ($provVal !== null && (int)$provVal === $val) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="{{$field}}_{{$val}}">{{ $optLabel }}</label>
                </div>
                @endforeach
            </div>
        </td>
    </tr>
@endforeach
