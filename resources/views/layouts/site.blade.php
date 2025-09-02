<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('logo.png') }}">

    <title>@yield('title')</title>
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-villa-agency.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>

    
  </head>

<body>

  <!-- ***** Preloader Start ***** -->
    @include('partials.preloader')
  <!-- ***** Preloader End ***** -->

    @include('partials.subheader',[
      'email'=>$email ?? "email",
      'location'=>$location ?? "#",
      'social_linkedin'=>$social_linkedin ?? "#" ,
      'social_x'=>$social_x ?? "#" ,
      'social_facebook'=>$social_facebook ?? "#" ,
      'social_instagram'=>$social_instagram ?? "#",
      'setting'=>$setting

      ])

  <!-- ***** Header Area Start ***** -->
    @include('partials.header',[
      'logo'=>$logo ?? "#"])
  <!-- ***** Header Area End ***** -->


  <!-- Contetnt -->
    <main>
        @yield('content')
    </main>

  <!-- End Contetnt -->

  <!-- start foorter -->
   @include('partials.footer')
  <!-- End foorter -->

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/isotope.min.js') }}"></script>
  <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
  <script src="{{ asset('assets/js/counter.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}"></script>
<!-- SweetAlert2 CSS and JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  </body>