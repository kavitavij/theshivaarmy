<nav class="navbar navbar-light bg-light navbar-expand-xl">
    <a href="{{ url('/') }}" class="navbar-brand ms-3">
        <img src="{{ asset('assets/img/IMG-20250514-WA0010-removebg-preview.png') }}" alt="logo" class="img-fluid"
            style="max-width: 70px;">
    </a>
    <button class="navbar-toggler py-2 px-3 me-3" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarCollapse">
        <span class="fa fa-bars text-primary"></span>
    </button>

    <div class="collapse navbar-collapse bg-light" id="navbarCollapse">
        <div class="navbar-nav ms-auto align-items-center">
            <a href="/" class="nav-item nav-link active">Home</a>
            <a href="{{ route('frontend.about') }}" class="nav-item nav-link">About</a>
            <a href="{{route('frontend.teams')}}" class="nav-item nav-link">Our Teams</a>
            <a href="{{route('admin.achievements.index')}}" class="nav-item nav-link">Donation</a>
            <a href="{{route('organization.frontend.show')}}" class="nav-item nav-link">Contact</a>
            {{-- Authenticated/Guest Navigation --}}
            @if (!auth('admin')->check() && !auth('collector')->check())
            <a href="{{ route('admin.login') }}" class="btn-hover-bg btn btn-primary text-dark py-2 px-4 me-3">Admin Login</a>
            <a href="{{ route('collector.login') }}"
                class="btn-hover-bg btn btn-primary text-dark py-2 px-4 me-3">Collector Login</a>
           
            @elseif (auth('admin')->check())
            <a href="{{ route('collector.login') }}"class="nav-item nav-link">Collector Login</a>
            <a href="{{ route('admin.collectors.create') }}" class="nav-item nav-link">Collector Register</a>
            @endif

            {{-- Admin Dropdown --}}
            @auth('admin')
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <strong>Welcome!..</strong> {{ auth('admin')->user()->name }}
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </div>
            </div>
            @endauth

            {{-- Collector Dropdown --}}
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
            @endauth
        </div>

        {{-- <div class="d-flex align-items-center flex-nowrap pt-xl-0" style="margin-left: 15px;">
            <a href="{{route('uploader.login')}}"
                class="btn-hover-bg btn btn-primary text-dark py-2 px-4 me-3">Login</a>
        </div> --}}
    </div>
</nav>