{{-- Dua opsi peralatan: Ada / Tidak Ada (nilai 1, 3). Opsional: disabled (butir rawat inap terkunci). --}}
@php
    $peralatanRadioDisabled = !empty($disabled);
    // Backward-compat: old value 2 (Ada, Tidak Lengkap) diperlakukan sebagai Ada (1)
    $effectiveVal = ($val === 2 || $val === '2') ? 1 : $val;
@endphp
<div class="d-flex justify-content-center flex-wrap">
    <div class="custom-control custom-radio mr-3">
        <input type="radio" id="{{ $field }}_1" name="{{ $field }}" value="1" class="custom-control-input" {{ ($effectiveVal === 1 || $effectiveVal === '1') ? 'checked' : '' }} @if($peralatanRadioDisabled) disabled @endif>
        <label class="custom-control-label" for="{{ $field }}_1">Ada</label>
    </div>
    <div class="custom-control custom-radio">
        <input type="radio" id="{{ $field }}_3" name="{{ $field }}" value="3" class="custom-control-input" {{ ($effectiveVal === 3 || $effectiveVal === '3') ? 'checked' : '' }} @if($peralatanRadioDisabled) disabled @endif>
        <label class="custom-control-label" for="{{ $field }}_3">Tidak Ada</label>
    </div>
</div>
