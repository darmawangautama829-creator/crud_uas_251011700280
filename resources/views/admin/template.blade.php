<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Smart Parking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    <style>
        body { background-color: #f8f8f8; }

        .admin-sidebar {
            width: 250px;
            background-color: #194a87;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            z-index: 100;
        }

        .admin-sidebar .nav-link {
            color: #fff;
            padding: 10px 20px;
            display: block;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background-color: #12345e;
            text-decoration: none;
        }

        .admin-sidebar .nav-link.active { border-left: 4px solid #ffc107; }

        .admin-content {
            margin-left: 250px;
            padding: 30px;
        }

        @media (max-width: 768px) {
            .admin-sidebar { width: 100%; position: relative; min-height: auto; padding-bottom: 10px; }
            .admin-content { margin-left: 0; padding: 15px; }
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="admin-sidebar shadow">
        <h5 class="text-center fw-bold text-white pb-3 border-bottom border-secondary">
            <i class="fa-solid fa-square-parking me-1"></i> SMART PARKING
        </h5>
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}" href="{{ route('admin.home') }}">
                    <i class="fa-solid fa-gauge me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.parkir.*') ? 'active' : '' }}" href="{{ route('admin.parkir.index') }}">
                    <i class="fa-solid fa-car me-2"></i> Data Parkir
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="fa-solid fa-globe me-2"></i> Lihat Website
                </a>
            </li>
        </ul>

        <div class="p-3 mt-4 border-top border-secondary">
            <form action="{{ route('actionLogout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger px-4">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom bg-white p-3 rounded shadow-sm">
            <h4 class="fw-bold mb-0">@yield('title', 'Dashboard')</h4>
            <span class="text-muted fw-semibold"><i class="fa-regular fa-user me-1"></i> Halo, {{ Auth::user()->name }}</span>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')
</body>
</html>
