@extends('layouts.app')

@section('title', 'Rekomendasi Indikator')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('recommendations.puskesmas', $puskesmas->id ?? 0) }}">{{ $puskesmas->name ?? 'Puskesmas' }}</a></li>
            <li class="breadcrumb-item active">Rekomendasi Indikator</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3 class="mb-1">{{ $result['indicator']['name'] ?? 'Indikator' }}</h3>
            <small class="text-muted">
                Periode: Triwulan {{ $triwulan }} · Tahun {{ $year }} · Versi: <code>{{ $versionLabel }}</code>
            </small>
        </div>
        @if(!$result['skipped'])
            <span class="badge fs-6"
                @switch($result['urgency'])
                    @case('TINGGI') bg-danger @break
                    @case('SEDANG') bg-warning text-dark @break
                    @case('RENDAH') bg-success @break
                    @default bg-secondary
                @endswitch>
                Urgensi: {{ $result['urgency'] }}
            </span>
        @endif
    </div>

    @if(!$result['skipped'])
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-primary"><div class="card-body">
                <small class="text-muted">Capaian</small>
                <h4 class="mb-0">{{ number_format($result['capaian'], 2, ',', '.') }}</h4>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-secondary"><div class="card-body">
                <small class="text-muted">Target</small>
                <h4 class="mb-0">{{ number_format($result['target'], 2, ',', '.') }}</h4>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-info"><div class="card-body">
                <small class="text-muted">Gap (% dari target)</small>
                @php
                    $gap = $result['target'] > 0 ? abs($result['target'] - $result['capaian']) / $result['target'] * 100 : 0;
                @endphp
                <h4 class="mb-0">{{ number_format($gap, 1, ',', '.') }}%</h4>
            </div></div>
        </div>
    </div>
    @endif

    @if($result['skipped'])
        <div class="alert alert-warning">
            <strong>Tidak ada rekomendasi.</strong>
            <br>Alasan: <code>{{ $result['reason'] }}</code>
            @switch($result['reason'])
                @case('NO_PERFORMANCE_DATA')
                    <p class="mb-0 mt-2">Belum ada data capaian untuk Triwulan {{ $triwulan }} {{ $year }}. Mohon input performance dulu.</p>
                    @break
                @case('TARGET_DENOMINATOR_ZERO')
                    <p class="mb-0 mt-2">Target indikator ini 0 — tidak dapat dihitung urgensi.</p>
                    @break
                @case('CLUSTER_MANAJEMEN_EXCLUDED')
                    <p class="mb-0 mt-2">Cluster Manajemen di luar scope rekomendasi.</p>
                    @break
                @case('NO_NARRATIVES_FOR_URGENCY')
                    <p class="mb-0 mt-2">Indikator ini belum punya narasi untuk urgensi <strong>{{ $result['urgency'] ?? '-' }}</strong> di versi <code>{{ $versionLabel }}</code>.</p>
                    @break
                @case('INDICATOR_NOT_FOUND')
                    <p class="mb-0 mt-2">ID indikator tidak ditemukan atau sudah di-archive.</p>
                    @break
            @endswitch
        </div>
    @else
        <h5 class="mb-3">Rekomendasi Intervensi (3 dari {{ count($result['selected_ranks']) > 0 ? max($result['selected_ranks']) : 5 }} strategi)</h5>
        <p class="text-muted small">Rotasi deterministik: pemilihan strategi konsisten untuk (puskesmas, indikator, tahun) ini. Tahun berbeda → strategi berbeda.</p>
        @foreach($result['narratives'] as $i => $narrative)
            @include('recommendations._narrative_card', [
                'narrative' => $narrative,
                'index' => $i + 1,
                'urgency' => $result['urgency'],
            ])
        @endforeach
    @endif
</div>
@endsection
