@include('adminlayouts.app')

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="#">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar"
        aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.carousels.create') }}">Carousels</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.about.create') }}">About Us</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.teams.create') }}">Teams</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.achievements.create') }}">Achievements</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.organization.create') }}">Organization Info</a>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <form action="{{ route('uploader.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>

            </li>
        </ul>
    </div>
</nav>