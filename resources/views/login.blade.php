<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Smart Parking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
        background-image: url("{{ asset('uploads/parkir/parking.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        }

        .btn-dark-blue {
            background-color: #003366;
            border-color: #003366;
            color: white;
        }

        .btn-dark-blue:hover {
            background-color: #002244;
            border-color: #002244;
            color: white;
        }

        .judul { color: #003366; }
    </style>
</head>
<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-lg p-4 border-0" style="width: 410px; background: rgba(255, 255, 255, 0.95);"> 
            <div class="text-center mb-3">
                <i class="fa-solid fa-square-parking fa-3x text-primary"></i>
            </div>
            <h3 class="text-center judul fw-bold mb-1">Login Admin</h3>
            <p class="text-center text-muted small mb-4">Smart Parking &bull; GALASUS IT SUPPORT</p>

            @if (session('error'))
                <div class="alert alert-danger py-2">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            <form action="{{ route('action.Login') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror" autofocus>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark-blue w-100 py-2">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                </button>
                <div class="text-center">
                    <p>username : darmawan</p>
                    <p>Password : darmawan123</p>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="small text-decoration-none">&larr; Kembali ke Beranda</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
