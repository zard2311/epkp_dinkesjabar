@extends('layouts.app')

@section('title', 'Dashboard Rekomendasi — ' . ($puskesmas->name ?? 'Puskesmas'))

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="mb-1">{{ $puskesmas->name ?? 'Puskesmas' }}</h3>
            <small class="text-muted">Rekomendasi Intervensi · {{ $year }} · Triwulan {{ $triwulan }}</small>
        </div>
        <form method="GET" class="d-flex gap-2">
            <select name="cluster" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Cluster</option>
                <option value="2" @selected($clusterFilter == 2)>2 - UKM Esensial</option>
                <option value="3" @selected($clusterFilter == 3)>3 - UKM Pengembangan</option>
                <option value="4" @selected($clusterFilter == 4)>4 - UKP</option>
                <option value="5" @selected($clusterFilter == 5)>5 - Mutu</option>
            </select>
            <select name="triwulan" class="form-select form-select-sm" onchange="this.form.submit()">
                @for($t = 1; $t <= 4; $t++)
                    <option value="{{ $t }}" @selected($triwulan == $t)>TW {{ $t }}</option>
                @endfor
            </select>
            <input type="number" name="year" value="{{ $year }}" class="form-control form-control-sm" style="width: 90px">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-center"><div class="card-body">
                <small class="text-muted">Total Indikator</small>
                <h4 class="mb-0">{{ $stats['total'] }}</h4>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success"><div class="card-body">
                <small class="text-muted">Ada Rekomendasi</small>
                <h4 class="mb-0 text-success">{{ $stats['with_narrative'] }}</h4>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-danger"><div class="card-body">
                <small class="text-muted">Urgensi TINGGI</small>
                <h4 class="mb-0 text-danger">{{ $stats['by_urgency']['TINGGI'] }}</h4>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-warning"><div class="card-body">
                <small class="text-muted">Urgensi SEDANG</small>
                <h4 class="mb-0 text-warning">{{ $stats['by_urgency']['SEDANG'] }}</h4>
            </div></div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr>
                <th width="60">ID</th>
                <th>Indikator</th>
                <th width="100">Cluster</th>
                <th width="100">Capaian</th>
                <th width="100">Target</th>
                <th width="100">Urgensi</th>
                <th width="80">Narasi</th>
                <th width="80"></th>
            </tr></thead>
            <tbody>
                @foreach($indicators as $ind)
                    @php $r = $recommendations[$ind->id] ?? ['skipped' => true, 'reason' => 'NOT_LOADED']; @endphp
                    <tr>
                        <td>{{ $ind->id }}</td>
                        <td><small>{{ \Illuminate\Support\Str::limit($ind->name, 80) }}</small></td>
                        <td><span class="badge bg-secondary">{{ $ind->cluster }}</span></td>
                        <td>
                            @if(!$r['skipped'])
                                {{ number_format($r['capaian'] ?? 0, 2, ',', '.') }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ number_format($ind->target, 2, ',', '.') }}</td>
                        <td>
                            @if(!$r['skipped'])
                                @php
                                    $c = match($r['urgency']) {
                                        'TINGGI' => 'danger',
                                        'SEDANG' => 'warning',
                                        'RENDAH' => 'success',
                                        default => 'secondary',
                                    };
                                @endphp
                                <span class="badge bg-{{ $c }}">{{ $r['urgency'] }}</span>
                            @else
                                <span class="badge bg-light text-dark" title="{{ $r['reason'] }}">SKIP</span>
                            @endif
                        </td>
                        <td>{{ !$r['skipped'] ? count($r['narratives']) : 0 }}</td>
                        <td>
                            <a href="{{ route('recommendations.indicator', ['puskesmasId' => $puskesmas->id, 'indicatorId' => $ind->id]) . '?year=' . $year . '&triwulan=' . $triwulan }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
