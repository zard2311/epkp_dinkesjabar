@php
    $name = $name ?? 'search';
    $bindValue = $bindValue ?? true;
    $value = $bindValue ? ($value ?? request($name)) : '';
    $placeholder = $placeholder ?? 'Search...';
    $id = $id ?? ($name !== '' ? $name : 'search');
    $type = $type ?? 'search';
    $inputClass = $inputClass ?? 'form-control';
    $wrapperClass = $wrapperClass ?? '';
    $wrapperStyle = $wrapperStyle ?? '';
    $inputStyle = $inputStyle ?? '';
    $inputAttrs = $inputAttrs ?? '';
    $hasValue = $bindValue && filled($value);
@endphp
<div class="cluster-filter-search {{ $hasValue ? 'has-clear' : '' }} {{ $wrapperClass }}"@if($wrapperStyle) style="{{ $wrapperStyle }}"@endif>
    <div class="input-group" style="flex-wrap: nowrap;">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
        </div>
        <input class="{{ $inputClass }} px-2"
               id="{{ $id }}"
               @if($name !== '') name="{{ $name }}" @endif
               type="{{ $type }}"
               @if($bindValue) value="{{ $value }}" @endif
               placeholder="{{ $placeholder }}"
               autocomplete="off"
               @if($inputStyle) style="{{ $inputStyle }}" @endif
               {!! $inputAttrs !!}>
        <div class="input-group-append">
            <button type="button"
                class="input-group-text cluster-search-clear {{ $hasValue ? '' : 'd-none' }}"
                aria-label="Hapus pencarian">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
</div>
