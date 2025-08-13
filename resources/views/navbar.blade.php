<nav class="navbar navbar-expand-lg navbar-light fixed-top navtop">
    <div class="container-fluid p-0">
        <img src="{{ asset('assets/img/IMG-20250514-WA0010-removebg-preview.png') }}" alt="logo" class="img-fluid"
            style="max-width: 70px;" >
        <span id="menu-toggle">&#9776;</span>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

         <div class="collapse navbar-collapse" id="navbarNav">
             <ul class="navbar-nav ms-auto align-items-center">
                @if (!auth('admin')->check() && !auth('collector')->check())
                <li class="nav-item"><a href="{{ route('admin.login') }}" class="nav-link">Admin Login</a></li>
                <li class="nav-item"><a href="{{ route('admin.register') }}" class="nav-link">Admin Register</a></li>
                <li class="nav-item"><a href="{{ route('collector.login') }}" class="nav-link">Collector Login</a></li>
                <li class="nav-item"><a href="{{ route('admin.collectors.create') }}" class="nav-link">Collector
                        Register</a></li>
                @elseif (auth('admin')->check())
                <li class="nav-item"><a href="{{ route('collector.login') }}" class="nav-link">Collector Login</a></li>
                <li class="nav-item"><a href="{{ route('admin.collectors.create') }}" class="nav-link">Collector
                        Register</a></li>
                @endif

                @auth('admin')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false"><strong>Welcome!..</strong>
                        {{ auth('admin')->user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endauth

                @auth('collector')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="collectorDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false"><strong>Welcome!..</strong>
                        {{ auth('collector')->user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="collectorDropdown">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endauth

            </ul>
        </div>


    </div>
</nav>

