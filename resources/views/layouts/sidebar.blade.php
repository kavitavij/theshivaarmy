{{-- <nav class="navbar navbar-expand-lg navbar-light navbarcss" id="sidebar">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sideNav"
            aria-controls="sideNav" aria-expanded="false" aria-label="Toggle side panel">
            <span class="navbar-toggler-icon togglercss"></span>
        </button>

        <div class="collapse navbar-collapse" id="sideNav">
            <ul class="navbar-nav flex-column">
                @auth('admin')
                <h5 class="px-3 mt-3">Admin Panel</h5>

                <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link"><i
                            class="bi bi-house me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('admin.users') }}" class="nav-link"><i
                            class="bi bi-person me-2"></i> Manage Users</a></li>
                <li class="nav-item"><a href="{{ route('admin.donations.index') }}" class="nav-link"><i
                            class="bi bi-currency-dollar me-2"></i> View Donations</a></li>
                <li class="nav-item"><a href="{{ route('admin.donation.form') }}" class="nav-link"><i
                            class="bi bi-file-earmark-plus me-2"></i> New Donation</a></li>
                <li class="nav-item"><a href="{{ route('admin.donations.today') }}" class="nav-link"><i
                            class="bi bi-file-earmark-plus me-2"></i> Today's Donations</a></li>
                <li class="nav-item"><a href="{{ route('admin.collectors.index') }}" class="nav-link"><i
                            class="bi bi-person me-2"></i> Manage Collectors</a></li>
                <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
                @endauth

                @auth('collector')
                <h5 class="px-3 mt-3">Collector Panel</h5>

                <li class="nav-item"><a href="{{ route('collector.dashboard') }}" class="nav-link"><i
                            class="bi bi-house me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('collector.donations.index') }}" class="nav-link"><i
                            class="bi bi-currency-dollar me-2"></i> My Donations</a></li>
                <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

--}}


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins">
    <link rel="stylesheet" href=""> <!-- Your custom css if any -->
    <title>Your Dashboard</title>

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
            color: #818181;
            -webkit-transition: 0.3s;
            transition: 0.3s;
            margin: 20px auto;
            font-size: 18px;
        }

        .sidebar-nav a:first-child {
            margin: 120px auto;
        }

        .sidebar-nav a:hover {
            color: #f1f1f1;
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

    <div id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper">
            <div class="sidebar-nav">
                <ul class="navbar-nav flex-column">
                    @auth('admin')
                    <h5 class="px-3 mt-3">Admin Panel</h5>

                    <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link"><i
                                class="bi bi-house me-2"></i> Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('admin.users') }}" class="nav-link"><i
                                class="bi bi-person me-2"></i> Manage Users</a></li>
                    <li class="nav-item"><a href="{{ route('admin.donations.index') }}" class="nav-link"><i
                                class="bi bi-currency-dollar me-2"></i> View Donations</a></li>
                    <li class="nav-item"><a href="{{ route('admin.donation.form') }}" class="nav-link"><i
                                class="bi bi-file-earmark-plus me-2"></i> New Donation</a></li>
                    <li class="nav-item"><a href="{{ route('admin.donations.today') }}" class="nav-link"><i
                                class="bi bi-file-earmark-plus me-2"></i> Today's Donations</a></li>
                    <li class="nav-item"><a href="{{ route('admin.collectors.index') }}" class="nav-link"><i
                                class="bi bi-person me-2"></i> Manage Collectors</a></li>
                    {{-- <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li> --}}
                    @endauth

                    @auth('collector')
                    <h5 class="px-3 mt-3">Collector Panel</h5>

                    <li class="nav-item"><a href="{{ route('collector.dashboard') }}" class="nav-link"><i
                                class="bi bi-house me-2"></i> Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('collector.donations.index') }}" class="nav-link"><i
                                class="bi bi-currency-dollar me-2"></i> My Donations</a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
                    @endauth
                </ul>

            </div>
        </div>


        <script>
            document.getElementById("menu-toggle").addEventListener("click", function (e) {
        e.preventDefault();
        document.getElementById("wrapper").classList.toggle("toggled");

      });
        </script>
</body>

</html>