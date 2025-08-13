<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Om Mahadev Kawad Sewa Dal</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Icon Font Stylesheet -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Libraries Stylesheet -->
  <link href="{{asset('assets/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
  <link href="{{asset('assets/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">

  <link href="{{asset('assets/lib/lightbox/css/lightbox.min.css')}}" rel="stylesheet">


  <!-- Customized Bootstrap Stylesheet -->
  <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet">


  <!-- Template Stylesheet -->
  <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">
  <link href="{{asset('assets/css/app.css')}}" rel="stylesheet">
  <style>
    /* … (your CSS from previously, unchanged) … */
    @import url("https://fonts.googleapis.com/css?family=Poppins");

    html,
    body {
      padding: 0;
      margin: 0;
    }

    .h1,
    .h2,
    .h3,
    .h4,
    .h5,
    .h6 {
      margin: 0;
      padding: 0;
    }

    .h1 {
      font-weight: 700;
      margin-bottom: 100px;
      letter-spacing: 2px;
    }

    #wrapper {
      padding-left: 0;
      -webkit-transition: all 0.5s ease;
      transition: all 0.5s ease;
    }

    #wrapper.toggled {
      padding-left: 250px;
    }

    #sidebar-wrapper {
      z-index: 1000;
      position: fixed;
      left: 250px;
      width: 0;
      height: 100%;
      margin-left: -250px;
      overflow-y: auto;
      background: #000;
      -webkit-transition: all 0.5s ease;
      transition: all 0.5s ease;
      overflow-x: hidden;
    }

    #wrapper.toggled #sidebar-wrapper {
      width: 250px;
    }

    #page-content-wrapper {
      position: relative;
      padding: 15px;
    }

    #wrapper.toggled #page-content-wrapper {
      position: relative;
    }

    .sidebar-nav {
      position: absolute;
      top: 0;
      width: 250px;
      height: 100%;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .sidebar-nav a {
      display: block;
      text-decoration: none;
      padding-left: 32px;
      color: #f5f3f3fa;
      -webkit-transition: 0.3s;
      transition: 0.3s;
      margin: 20px auto;
      font-size: 18px;
      font-weight: 700;
    }

    .sidebar-nav a:first-child {
      margin: 120px auto;
    }

    .sidebar-nav a:hover {
      color: #e08030;
    }

    @media only screen and (min-width: 768px) {
      #wrapper {
        padding-left: 250px;
      }

      #wrapper.toggled {
        padding-left: 0;
      }

      #sidebar-wrapper {
        width: 250px;
      }

      #wrapper.toggled #sidebar-wrapper {
        width: 0;
      }

      #page-content-wrapper {
        padding: 60px 40px;
        position: relative;
      }

      #wrapper.toggled #page-content-wrapper {
        position: relative;
        margin-right: 0;
      }
    }

    #page-content-wrapper #menu-toggle {
      cursor: pointer;
      font-size: 30px;
    }
  </style>
</head>

<body>


  {{-- @include('navbar')
  <div id="page-content-wrapper">
    <span id="menu-toggle">&#9776;</span>
    <div class="main-wrapper">
      @include('layouts.sidebar')
      <div class="content">

        @yield('content')
      </div>

    </div>

  </div>

  --}}

  <body>
    @include('navbar')

    <div id="wrapper">
      <!-- Sidebar -->
      <div id="sidebar-wrapper">
        <div class="sidebar-nav">
          <!-- Put your links here -->
          @auth('admin')
          <h5 class="text-white text-center mt-4">Admin Panel</h5><hr>
          <a href="{{ route('admin.dashboard') }}"><i class="bi bi-house me-2"></i>Dashboard</a><hr>
          <a href="{{ route('admin.users') }}"><i class="bi bi-person me-2"></i>Manage Users</a><hr>
          <a href="{{ route('admin.donations.index') }}"><i class="bi bi-currency-dollar me-2"></i>View Donations</a><hr>
          <a href="{{ route('admin.donation.form') }}"><i class="bi bi-file-earmark-plus me-2"></i>New Donation</a><hr>
          <a href="{{ route('admin.donations.today') }}"><i class="bi bi-file-earmark-plus me-2"></i>Today's
            Donations</a><hr>
          <a href="{{ route('admin.collectors.index') }}"><i class="bi bi-person me-2"></i>Manage Collectors</a><hr>
          {{-- <a href="">Settings</a> --}}
          @endauth

          @auth('collector')
          <h1>Panal</h1> <br>
          <h5 class="text-white text-center">Collector Panel</h5><hr>
          <a href="{{ route('collector.dashboard') }}"><i class="bi bi-house me-2"></i>Dashboard</a><hr>
          <a href="{{ route('collector.donations.index') }}"><i class="bi bi-currency-dollar me-2"></i>My Donations</a>
          @endauth
        </div>
      </div>

      <!-- Page Content -->
      <div id="page-content-wrapper">
        <div class="main-wrapper">
          <div class="content">
            @yield('content')
          </div>
        </div>
      </div><!-- /#page-content-wrapper -->
    </div><!-- /#wrapper -->

    <script>
      document.getElementById("menu-toggle").addEventListener("click", function (e) {
        e.preventDefault();
        document.getElementById("wrapper").classList.toggle("toggled");

      });
    </script>

    <!-- Bootstrap JS CDN -->
    @yield('scripts')
    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('assets/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset('assets/lib/counterup/counterup.min.js')}}"></script>
    <script src="{{asset('assets/lib/owlcarousel/owl.carousel.min.js')}}"></script>
    <script src="{{asset('assets/lib/lightbox/js/lightbox.min.js')}}"></script>


    <!-- Template Javascript -->
    <script src=" {{asset('assets/js/main.js') }}"></script>



  </body>


</html>