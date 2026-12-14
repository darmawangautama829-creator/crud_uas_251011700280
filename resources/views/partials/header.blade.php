<style>
    .navbar-brand {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        line-height: 1.1;
        color: #12345e !important;
    }

    .navbar-brand small {
        display: block;
        font-size: .62rem;
        letter-spacing: 3px;
        font-weight: 600;
        color: #6c7a92;
    }

    .navbar .nav-link { font-weight: 500; }
    .navbar .nav-link.active { color: #194a87 !important; font-weight: 600; border-bottom: 2px solid #ffc107; }
</style>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fa-solid fa-square-parking text-primary me-1"></i> SMART PARKING
            <small>GALASUS IT SUPPORT</small>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('parkir.index') }}" class="nav-link {{ request()->routeIs('parkir.*') ? 'active' : '' }}">Data Parkir</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
                </li>

                @guest
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-3">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                        </a>
                    </li>
                @else
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('admin.home') }}" class="btn btn-outline-primary btn-sm px-3 me-1">
                            <i class="fa-solid fa-gauge me-1"></i> Admin
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('actionLogout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm px-3">Logout</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
