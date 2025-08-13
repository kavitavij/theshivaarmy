@php
$carousels = \App\Models\Carousel::all();
@endphp
@include('adminlayouts.app')


<div class="container-fluid fixed-top px-0">
    <div class="container px-0">

        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-xl">
            <a href="{{ url('/') }}" class="navbar-brand ms-3">
                <img src="{{ asset('assets/img/IMG-20250514-WA0010-removebg-preview.png') }}" alt="logo"
                    class="img-fluid" style="max-width: 70px;">
            </a>
            <button class="navbar-toggler py-2 px-3 me-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
                <span class="fa fa-bars text-primary"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto align-items-center">
                    <a href="/" class="nav-item nav-link active">Home</a>
                    <a href="{{ route('frontend.about') }}" class="nav-item nav-link">About</a>
                    <a href="{{route('frontend.teams')}}" class="nav-item nav-link">Our Teams</a>
                    <a href="{{route('admin.achievements.index')}}" class="nav-item nav-link">Donation</a>
                    <a href="{{route('organization.frontend.show')}}" class="nav-item nav-link">Contact</a>


                    @if (!auth('admin')->check() && !auth('collector')->check())
                    <a href="{{ route('admin.login') }}"
                        class="btn-hover-bg btn btn-primary text-dark py-2 px-4 me-3">Admin Login</a>

                    <a href="{{ route('collector.login') }}"
                        class="btn-hover-bg btn btn-primary text-dark py-2 px-4 me-3">Collector Login</a>

                    @elseif (auth('admin')->check())
                    <a href="{{ route('collector.login') }}" class="nav-item nav-link">Collector Login</a>
                    <a href="{{ route('admin.collectors.create') }}" class="nav-item nav-link">Collector Register</a>
                    @endif


                    @auth('admin')
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <strong>Welcome!..</strong> {{ auth('admin')->user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </div>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link">Dashboard</a>
                    @endauth

                    @auth('collector')
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="collectorDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <strong>Welcome!..</strong> {{ auth('collector')->user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </div>
                    </div>
                    <a href="{{ route('collector.dashboard') }}" class="nav-item nav-link">Dashboard</a>
                    @endauth
                </div>

                <div class="d-flex align-items-center flex-nowrap pt-xl-0" style="margin-left: 15px;">
                    <a href="{{route('uploader.login')}}"
                        class="btn-hover-bg btn btn-primary text-dark py-2 px-4 me-3">Login</a>
                </div>
            </div>
        </nav>
        <!-- Navbar End -->
    </div>
</div>

<div class="container-fluid carousel-header vh-100 px-0">
    <div id="carouselExample" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <!-- Indicators -->
        <ol class="carousel-indicators">
            @foreach ($carousels as $key => $carousel)
            <li data-bs-target="#carouselExample" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}">
            </li>
            @endforeach
        </ol>

        <!-- Slides -->
        <div class="carousel-inner">
            @foreach ($carousels as $key => $carousel)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/' . $carousel->image) }}" class="d-block w-100" alt="Slide">
                <div class="carousel-caption d-none d-md-block animated-caption">
                    <h5>{{ $carousel->title }}</h5>
                    <p>{{ $carousel->subtitle }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    {{--
    <!-- VIDEO POPUP -->
    <div id="videoOverlay" style="display: flex; position: fixed; top: 0; left: 0; z-index: 9999; width: 100%; height: 100%;
        background: rgba(0,0,0,0.85); justify-content: center; align-items: center;">
        <div class="position-relative w-75">
            <video id="popupVideo" class="w-100" autoplay muted controls>
                <source src="{{ asset('assets/videos/13436603_3840_2160_60fps.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <button onclick="hideVideoPopup()"
                class="btn btn-danger position-absolute top-0 end-0 m-2 fs-4">&times;</button>
        </div>
    </div>
</div> --}}


{{-- <script>
    function hideVideoPopup() {
        const video = document.getElementById('popupVideo');
        video.pause();
        video.currentTime = 0;
        document.getElementById('videoOverlay').style.display = 'none';
    }
</script> --}}