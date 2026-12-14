@extends('layouts.app')
@section('title', 'Beranda - Smart Parking')

@push('styles')
<style>
    .hero {
        background: linear-gradient(135deg, #12345e 0%, #194a87 55%, #2f7bd6 100%);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        right: -120px; top: -120px;
        width: 420px; height: 420px;
        border-radius: 50%;
        background: rgba(255, 193, 7, .18);
    }

    .hero::after {
        content: '';
        position: absolute;
        left: -80px; bottom: -160px;
        width: 360px; height: 360px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .07);
    }

    .hero h1 { font-family: 'Playfair Display', Georgia, serif; font-weight: 800; }
    .hero-icon { font-size: 9rem; color: rgba(255, 255, 255, .92); }

    .stat-card .icon {
        width: 56px; height: 56px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 14px;
        font-size: 1.5rem;
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero py-5">
    <div class="container py-4 position-relative" style="z-index: 1;">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge text-bg-warning mb-3 px-3 py-2">GALASUS IT SUPPORT</span>
                <h1 class="display-5 mb-3">Data Kendaraan Parkir<br>Tertata &amp; Terpantau</h1>
                <p class="lead mb-4 text-white-50">
                    Lihat informasi kendaraan yang masuk dan keluar area parkir: nomor plat, jenis kendaraan,
                    nama pemilik, hingga durasi parkir secara real-time.
                </p>
                <a href="{{ route('parkir.index') }}" class="btn btn-warning btn-lg fw-semibold px-4 me-2">
                    <i class="fa-solid fa-list me-1"></i> Lihat Data Parkir
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                    <i class="fa-solid fa-lock me-1"></i> Login Admin
                </a>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <i class="fa-solid fa-square-parking hero-icon"></i>
            </div>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
<section class="container" style="margin-top: -40px; position: relative; z-index: 2;">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-primary-subtle text-primary"><i class="fa-solid fa-car-on"></i></div>
                <div><div class="text-muted small">Total Kendaraan</div><h3 class="fw-bold mb-0">{{ $total }}</h3></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-warning-subtle text-warning"><i class="fa-solid fa-hourglass-half"></i></div>
                <div><div class="text-muted small">Sedang Parkir</div><h3 class="fw-bold mb-0">{{ $sedangParkir }}</h3></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-success-subtle text-success"><i class="fa-solid fa-circle-check"></i></div>
                <div><div class="text-muted small">Sudah Keluar</div><h3 class="fw-bold mb-0">{{ $selesai }}</h3></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-danger-subtle text-danger"><i class="fa-solid fa-calendar-day"></i></div>
                <div><div class="text-muted small">Masuk Hari Ini</div><h3 class="fw-bold mb-0">{{ $hariIni }}</h3></div>
            </div></div>
        </div>
    </div>
</section>

{{-- JENIS KENDARAAN --}}
<section class="container py-5">
    <h2 class="section-title mb-4">Berdasarkan Jenis Kendaraan</h2>
    <div class="row g-3">
        @php
            $ikon = ['Motor' => 'fa-motorcycle', 'Mobil' => 'fa-car', 'Truk' => 'fa-truck', 'Bus' => 'fa-bus', 'Sepeda' => 'fa-bicycle'];
        @endphp
        @foreach (\App\Models\Parkir::JENIS as $jenis)
            <div class="col-6 col-md-4 col-lg">
                <a href="{{ route('parkir.index', ['jenis' => $jenis]) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm text-center card-hover h-100">
                        <div class="card-body py-4">
                            <i class="fa-solid {{ $ikon[$jenis] ?? 'fa-car' }} fs-1 text-primary mb-2"></i>
                            <h6 class="fw-bold text-dark mb-0">{{ $jenis }}</h6>
                            <small class="text-muted">{{ $perJenis[$jenis] ?? 0 }} kendaraan</small>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- KENDARAAN TERBARU --}}
<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h2 class="section-title mb-0">Kendaraan Terbaru</h2>
        <a href="{{ route('parkir.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua &rarr;</a>
    </div>

    @if ($terbaru->isEmpty())
        <div class="alert alert-info">Belum ada data parkir. Silakan login sebagai admin untuk menambahkan data.</div>
    @else
        <div class="row g-4">
            @foreach ($terbaru as $p)
                <div class="col-md-6 col-lg-4">
                    @include('partials.kartu-parkir', ['p' => $p])
                </div>
            @endforeach
        </div>
    @endif
</section>

@endsection
