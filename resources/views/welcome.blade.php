<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <title>ICT Extension</title>
  <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900' type='text/css'>
  <link rel="stylesheet" type="text/css" href="{{ asset('welcome_page/vendor/bootstrap/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('welcome_page/vendor/font-awesome/css/all.min.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('welcome_page/vendor/magnific-popup/magnific-popup.min.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('welcome_page/css/stylesheet.css') }}" />
  <link id="color-switcher" rel="stylesheet" type="text/css" href="{{ asset('welcome_page/css/color-purple.css') }}" />
</head>

<body>

  <!-- Preloader -->
  <div class="preloader">
    <div class="lds-ellipsis">
      <div></div>
      <div></div>
      <div></div>
      <div></div>
    </div>
  </div>
  <!-- Preloader End -->

  <div id="main-wrapper" style="background: #f4f7fe!important;">
    <!-- Header -->
    <header id="header">
      <nav class="primary-menu navbar navbar-expand-md navbar-text-light bg-transparent border-bottom-0">
        <div class="container position-relative pt-2">
          <div class="col-auto col-lg-12">
            <!-- Logo -->
            <a class="logo" href="#"> 
              <img src="{{ asset('welcome_page/images/ictlogo.png') }}" style="width: 80px;" /> 
            </a>
            <!-- Logo End -->
          </div>
        </div>
      </nav>
    </header>

    <section class="min-vh-100 d-flex flex-column">
      <div class="container my-auto">
        <div class="row">
          <div class="col-12 text-center mx-auto">
            <h1 class="text-9 bg-success text-white d-inline-block fw-700 rounded px-3 py-2 mb-4">Welcome To</h1>
            <h4 class="text-9 text-dark fw-600 mb-4">ICT AGRICULTURAL EXTENSION CALL CENTER </h4>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-2"></div>
          <!-- <div class="col-lg-4 col-md-6 pt-1 pb-1">
            <div class="single-feature">
              <div class="icon">
                <img src="{{ asset('welcome_page/images/Extension_logo.png') }}" style="width: 120px;">
              </div>
              <div class="content">
                <h4 class="title">Extension Complain</h4>
                <a href="{{ route('complaints-extension')  }}" target="_blank" class="link">read more <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div> -->
          <!-- <div class="col-lg-4 col-md-6 pt-1 pb-1">
            <div class="single-feature">
              <div class="icon">
                <img src="{{ asset('welcome_page/images/bhc_logo.png') }}" style="width: 120px;">
              </div>
              <div class="content">
                <h4 class="title">BHC Complain</h4>
                <a href="{{ route('complaints-bhc') }}" target="_blank" class="link">read more <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div> -->
          <div class="col-lg-2"></div>
        </div>
      </div>

      <!-- Footer -->
      <footer class="container text-center">
        <p class="text-dark text-2 mb-2">Copyright © 2025 
          <a class="fw-600 text-dark" href="#">XCL Technologies</a>. All Rights Reserved.</p>
      </footer>
    </section>
  </div>

  <!-- Scripts -->
  <script src="{{ asset('welcome_page/vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('welcome_page/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('welcome_page/vendor/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('welcome_page/vendor/jquery-form/jquery.form.min.js') }}"></script>
  <script src="{{ asset('welcome_page/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('welcome_page/js/theme.js') }}"></script>
  <script src="{{ asset('welcome_page/js/switcher.min.js') }}"></script>
</body>

</html>
