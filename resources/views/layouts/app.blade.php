<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Puskesmas Hative Kecil</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <link href="{{ asset('assets/img/dinkes_logo.ico') }}" rel="icon">

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1/jquery.js"></script>
  <style>
    .swal-modal .swal-text {
        text-align: center;
    }
  </style>
</head>

<body>
  @include('sweet::alert')
  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex align-items-center">

      <div class="logo me-auto">
        <h1><a href="{{route('landingpage') }}">Puskesmas Hative Kecil</a></h1>
      </div>

      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="{{ route('landingpage') }}">Home</a></li>
          {{-- <li class="dropdown"><a href="#"><span>About</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a class="nav-link scrollto" href="#about">About Us</a></li>
            </ul>
          </li> --}}

          @guest
            <li><a href="{{ route('login') }}" class="nav-link"><button class="btn-get-started btn-block">Login</button></a></li>
          @else
            <li><a class="nav-link scrollto" href="{{ route('dashboard') }}"><span class="color-green"><b>Anak</b></span></a></li>
            <li class="nav-item dropdown">
                <li class="dropdown"><a href="#"><b><span class="color-green">Hi, {{ strtok(Auth::user()->name, " ") }}</span> <i class="bi bi-chevron-down"></i></b></a>
                  <ul>
                    <li>
                      <a class="dropdown-item" href="{{ route('account') }}">Account</a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="{{ route('logout') }}"
                      onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                      {{ __('Logout') }}
                      </a>
                      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                          @csrf
                      </form>
                    </li>
                  </ul>
                </li>
            </li>
          @endguest

        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->
  @yield('content')
  <!-- ======= Footer ======= -->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row text-center">

          <div class="col-lg-3 col-md-6">
            <div class="footer-info">
              <div class="row">
                <div class="col-6">
                  <img src="{{ asset('assets/img/ambon.png') }}" alt="" class="img-fluid" height="30px;">
                </div>
                <div class="col-6">
                  <img src="{{ asset('assets/img/puskesmas.png') }}" alt="" class="img-fluid" height="30px;">
                </div>
                <div class="col-6">
                  <img src="{{ asset('assets/img/logo.png') }}" alt="" class="img-fluid">
                </div>
                <div class="col-6">
                  <img src="{{ asset('assets/img/germas.png') }}" alt="" class="img-fluid">
                </div>
              </div>
              {{-- <h3>Puskesmas Hative Kecil</h3> --}}
            </div>
          </div>

          <div class="col-lg-3 col-md-6 footer-links">
            <h4>Sosial Media Kami</h4>
            <div class="social-links mt-3">
              <a href="https://www.facebook.com/Puskesmas-Hative-Kecil-Kota-Ambon-494414201366013" class="facebook"><i class="bx bxl-facebook"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 footer-links">
            <h4>Kontak Kami</h4>
              <strong>Phone:</strong> 0813-4014-4354 (Lesty Muriany)<br>
              <strong>Email:</strong> pkmhtvkecil@gmail.com
          </div>

          <div class="col-lg-3 col-md-6 footer-newsletter">
            <h4>Alamat Kami</h4>
            <p>
              Jl. Kapten Pierre Tendean, <br>
              Desa Galala, Kecamatan Sirimau <br>
              Ambon
            </p>

          </div>

        </div>
      </div>
    </div>

    <div class="container nempel">
      <div class="copyright">
        &copy; Copyright <strong><span>Puskesmas Hative Kecil</span></strong>. All Rights Reserved
      </div>
      <div class="credits">
        Collaboration With <a href="https://coredinatelab.id/">Coredinate Lab</a>
      </div>
    </div>
  </footer>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="https://kit.fontawesome.com/5ead0f5da2.js" crossorigin="anonymous"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
