{{-- Panel + gaya loncat butir (sama Instrumen 4 Peralatan) — dipakai lintas instrumen --}}
@php
    $jumpLinks = $jumpLinks ?? [];
    $maxChips = (int) ($maxChips ?? 80);
    $sliceMissing = array_slice($jumpLinks, 0, $maxChips);
@endphp

@if(!empty($jumpLinks))
    <style>
        .instrumen4-missing-panel {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 0.65rem;
            border-left: 4px solid #5e72e4;
            box-shadow: 0 2px 12px rgba(50, 50, 93, 0.06);
            padding: 0.9rem 1.1rem;
            margin-bottom: 1rem;
        }

        .instrumen4-missing-panel .instrumen4-missing-title {
            font-weight: 700;
            font-size: 0.875rem;
            color: #32325d;
            margin: 0 0 0.35rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .instrumen4-missing-panel .instrumen4-missing-title i {
            color: #5e72e4;
            font-size: 1rem;
        }

        .instrumen4-missing-panel .instrumen4-missing-desc {
            font-size: 0.8125rem;
            color: #525f7f;
            line-height: 1.45;
            margin: 0;
        }

        .instrumen4-missing-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem 0.5rem;
            margin-top: 0.65rem;
            position: relative;
            z-index: 2;
        }

        .instrumen4-jump-butir {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            padding: 0.28rem 0.55rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #5e72e4;
            background: #f6f9fc;
            border: 1px solid #d1d9e6;
            border-radius: 0.4rem;
            text-decoration: none;
            cursor: pointer;
            pointer-events: auto;
            position: relative;
            z-index: 3;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .instrumen4-jump-butir:hover,
        .instrumen4-jump-butir:focus {
            color: #324cdd;
            background: #eef2ff;
            border-color: #5e72e4;
            text-decoration: none;
        }

        .perizinan-jump-scroll {
            scroll-margin-top: 5.5rem;
        }

        @keyframes perizinan-jump-row-flash {
            0% { background-color: rgba(94, 114, 228, 0.22); }
            100% { background-color: transparent; }
        }

        tr.perizinan-jump-flash td {
            animation: perizinan-jump-row-flash 1.1s ease-out;
        }

        @keyframes perizinan-jump-box-flash {
            0% { box-shadow: 0 0 0 2px rgba(94, 114, 228, 0.45); }
            100% { box-shadow: none; }
        }

        .form-group.perizinan-jump-flash {
            animation: perizinan-jump-box-flash 1.1s ease-out;
        }
    </style>

    <div class="instrumen4-missing-panel" role="region" aria-label="Butir yang belum terisi">
        <p class="instrumen4-missing-title">
            <i class="fas fa-location-arrow" aria-hidden="true"></i>
            Butir yang masih perlu diisi
        </p>
        <p class="instrumen4-missing-desc">
            Sistem mencatat <strong>{{ count($jumpLinks) }}</strong> nomor butir belum ada jawaban tersimpan.
            Klik nomor di bawah untuk langsung melompat ke baris soal tersebut, lalu isi dan klik <strong>Simpan</strong>.
        </p>
        <div class="instrumen4-missing-chips">
            @foreach($sliceMissing as $link)
                <a href="{{ $link['href'] }}" class="instrumen4-jump-butir">{{ $link['label'] }}</a>
            @endforeach
            @if(count($jumpLinks) > count($sliceMissing))
                <span class="small text-muted align-self-center">+ {{ count($jumpLinks) - count($sliceMissing) }} lainnya (scroll form dan simpan bertahap)</span>
            @endif
        </div>
    </div>
@endif
