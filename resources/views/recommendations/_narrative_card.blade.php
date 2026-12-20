@php
    $urgencyColor = match($urgency ?? null) {
        'TINGGI' => 'danger',
        'SEDANG' => 'warning',
        'RENDAH' => 'success',
        default => 'secondary',
    };
@endphp
<div class="card mb-3 border-{{ $urgencyColor }} border-start border-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h6 class="card-title mb-0">
                <span class="badge bg-{{ $urgencyColor }} me-2">#{{ $index }}</span>
                {{ $narrative['strategy_name'] ?? '' }}
            </h6>
            <small class="text-muted">rank {{ $narrative['rec_rank'] }} · {{ $narrative['subdomain'] ?? '' }}</small>
        </div>
        <p class="card-text">{!! nl2br(e($narrative['recommendation_text_full'] ?? $narrative['recommendation_text_short'] ?? '')) !!}</p>
        <details class="mt-2">
            <summary class="text-muted small">Detail strategi</summary>
            <dl class="row small mt-2 mb-0">
                <dt class="col-sm-3">Intervention family</dt><dd class="col-sm-9">{{ $narrative['intervention_family'] ?? '' }}</dd>
                <dt class="col-sm-3">Subdomain</dt><dd class="col-sm-9"><code>{{ $narrative['subdomain'] ?? '' }}</code></dd>
                <dt class="col-sm-3">Rank</dt><dd class="col-sm-9">{{ $narrative['rec_rank'] }}</dd>
            </dl>
        </details>
    </div>
</div>
