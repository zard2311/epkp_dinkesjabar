<div class="page-back-nav-section">
    <div class="row align-items-center">
        <div class="col-lg-{{ !empty($navRight) ? '6' : '12' }} col-7 d-flex align-items-center">
            <a href="{{ $backUrl }}"
               class="report-back-btn mr-3"
               aria-label="Kembali">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="report-top-nav">
                <nav aria-label="breadcrumb" class="d-none d-md-inline-block mb-0">
                    <ol class="breadcrumb breadcrumb-links breadcrumb-dark mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i></a>
                        </li>
                        @if(!empty($breadcrumbMiddle))
                            <li class="breadcrumb-item">{!! $breadcrumbMiddle !!}</li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumbTitle ?? $title ?? '' }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        @if(!empty($navRight))
            <div class="col-lg-6 col-5 text-right mt-5 mt-md-0">
                {!! $navRight !!}
            </div>
        @endif
    </div>
</div>
