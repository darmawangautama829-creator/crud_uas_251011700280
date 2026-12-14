@extends('layouts.app')
@section('title', 'Detail ' . $parkir->nomor_plat . ' - Smart Parking')

@section('content')
<section class="container py-5">
    <a href="{{ route('parkir.index') }}" class="btn btn-sm btn-outline-secondary mb-4">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                @if ($parkir->gambar_url)
                    <img src="{{ $parkir->gambar_url }}" alt="{{ $parkir->nomor_plat }}" class="w-100 h-100" style="object-fit: cover; min-height: 280px;">
                @else
                    <div class="no-image h-100" style="min-height: 280px;"><i class="fa-solid fa-car-side"></i></div>
                @endif
            </div>

            <div class="col-md-7">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="plat-badge fs-4">{{ $parkir->nomor_plat }}</span>
                        @if ($parkir->jam_keluar)
                            <span class="badge text-bg-success fs-6">Selesai</span>
                        @else
                            <span class="badge text-bg-warning fs-6">Sedang Parkir</span>
                        @endif
                    </div>

                    <h3 class="fw-bold mb-1">{{ $parkir->nama_pemilik }}</h3>
                    <p class="text-muted mb-4">{{ $parkir->kode }} &bull; {{ $parkir->jenis_kendaraan }}</p>

                    <table class="table table-borderless mb-0">
                        <tr><th style="width: 40%;">Nomor Plat</th><td>{{ $parkir->nomor_plat }}</td></tr>
                        <tr><th>Jenis Kendaraan</th><td>{{ $parkir->jenis_kendaraan }}</td></tr>
                        <tr><th>Nama Pemilik</th><td>{{ $parkir->nama_pemilik }}</td></tr>
                        <tr><th>Jam Masuk</th><td>{{ $parkir->jam_masuk->translatedFormat('l, d F Y H:i') }} WIB</td></tr>
                        <tr><th>Jam Keluar</th><td>{{ $parkir->jam_keluar ? $parkir->jam_keluar->translatedFormat('l, d F Y H:i') . ' WIB' : 'Belum keluar' }}</td></tr>
                        <tr><th>Durasi Parkir</th><td>{{ $parkir->durasi }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
