<div class="header pb-8 pt-5 pt-lg-8 d-flex align-items-center"
    style="background-size: cover; background-position: center top;">
    <!-- Mask -->
    <span class="mask bg-green opacity-8"></span>
    <!-- Header container -->
    <div class="container-fluid d-flex align-items-center">
        <div class="row">
            <div class="col-md-12 {{ $class ?? '' }}">
                <div class="d-block d-sm-none">
                    <h5 class="display-4 text-white text-center">{{ $title }}</h5>
                </div>
                <div class="d-none d-sm-block">
                    <h1 class="display-2 text-white">{{ $title }}</h1>
                </div>
                @if (isset($description) && $description)
                <p class="text-white mt-0 mb-5">{{ $description }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
