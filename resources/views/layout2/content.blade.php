<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>PrimeX PC Bang</title>

  <!-- Fonts and Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Bootstrap core CSS -->
  <link href="client/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="client/css/fontawesome.css">
  <link rel="stylesheet" href="client/css/templatemo-lugx-gaming.css">
  <link rel="stylesheet" href="client/css/owl.css">
  <link rel="stylesheet" href="client/css/animate.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
</head>

<body>
  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="index.html" class="logo">
              <img src="assets/images/logo.png" alt="PrimeX Logo" style="width: 158px;">
            </a>
            <!-- ***** Logo End ***** -->

            <!-- Navigation Menu -->
            <ul class="nav ms-auto">
              <li><a class="{{ Request::is('/') ? 'active' : ''}}" href="/">Home</a></li>
              <li><a class="{{ Request::is('game') ? 'active' : ''}}" href="game">Game List</a></li>
              <li><a class="{{ Request::is('paket') ? 'active' : ''}}" href="paket">Paket List</a></li>
              <li><a class="{{ Request::is('contact') ? 'active' : ''}}" href="contact">About Us</a></li>
  @guest
@endguest

<li>
  <a class="btn-login {{ Request::is('login') ? 'active' : '' }}" href="@auth logout @else login @endauth">
    @auth
      Logout
    @else
      Log In
    @endauth
  </a>
</li>


              @auth
                @if(in_array(session('role'), ['Administrator']))
                @endif
                @csrf
              @else
              @endauth
            </ul>

            <!-- Menu Trigger -->
            <a class="menu-trigger">
              <span>Menu</span>
            </a>
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <!-- Main Content -->
  @yield("prime")

  <!-- ***** Footer Start ***** -->
  <footer>
    <div class="container">
      <div class="col-lg-12">
        <p>
          Copyright © 2048 LUGX Gaming Company. All rights reserved. &nbsp;&nbsp;
          <a rel="nofollow" href="https://templatemo.com" target="_blank">Design: TemplateMo</a>
        </p>
      </div>
    </div>
  </footer>
  <!-- ***** Footer End ***** -->

  <!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="client/bootstrap/js/bootstrap.min.js"></script>
<script src="client/js/isotope.min.js"></script>
<script src="client/js/owl-carousel.js"></script>
<script src="client/js/counter.js"></script>
<script src="client/js/custom.js"></script> <!-- custom.js setelah jQuery -->
<!-- Load Plugin imagesLoaded -->
<script src="https://unpkg.com/imagesloaded@4.1.4/imagesloaded.pkgd.min.js"></script>


  </body>

</html>
