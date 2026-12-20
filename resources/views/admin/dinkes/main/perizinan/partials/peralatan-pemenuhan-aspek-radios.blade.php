{{-- Empat rentang pemenuhan (Instrumen Peralatan / ASPAK). Nilai 1–4. Opsional: disabled (butir rawat inap terkunci). --}}
@php
    $peralatanRadioDisabled = !empty($disabled);
@endphp
<div class="peralatan-pemenuhan-aspek-grid">
    @foreach ([
        1 => '≥ 80%',
        2 => '70 - 79%',
        3 => '61 – 69%',
        4 => '≤ 60%',
    ] as $optVal => $optLabel)
        <div class="custom-control custom-radio peralatan-pemenuhan-aspek-item">
            <input type="radio" id="{{ $field }}_{{ $optVal }}" name="{{ $field }}" value="{{ $optVal }}" class="custom-control-input" {{ ($val === $optVal || $val === (string) $optVal) ? 'checked' : '' }} @if($peralatanRadioDisabled) disabled @endif>
            <label class="custom-control-label" for="{{ $field }}_{{ $optVal }}">{{ $optLabel }}</label>
        </div>
    @endforeach
</div>
