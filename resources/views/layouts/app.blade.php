<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart Parking')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --biru-tua: #194a87;
            --biru-gelap: #12345e;
            --kuning: #ffc107;
        }

        html, body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background-color: #f6f8fc;
        }

        main { flex: 1 0 auto; }
        footer { flex-shrink: 0; }

        .section-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            color: var(--biru-gelap);
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            margin-top: 8px;
            border-radius: 4px;
            background: var(--kuning);
        }

        .section-title.text-center::after { margin-left: auto; margin-right: auto; }

        .card-hover { transition: transform .2s ease, box-shadow .2s ease; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 .9rem 1.8rem rgba(25, 74, 135, .18) !important; }

        .vehicle-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #e9eef6;
        }

        .no-image {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9eef6;
            color: #8a99b3;
            font-size: 3rem;
        }

        .plat-badge {
            display: inline-block;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 2px 12px;
            border: 2px solid #1a1a1a;
            border-radius: 6px;
            background: #fff;
            color: #1a1a1a;
        }
    </style>
    @stack('styles')
</head>
<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
