{{-- Kartu satu kendaraan (dipakai di Home & Data Parkir) --}}
<div class="card border-0 shadow-sm h-100 card-hover">
    @if ($p->gambar_url)
        <img src="{{ $p->gambar_url }}" class="vehicle-img card-img-top" alt="{{ $p->nomor_plat }}">
    @else
        <div class="no-image card-img-top"><i class="fa-solid fa-car-side"></i></div>
    @endif

    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="plat-badge">{{ $p->nomor_plat }}</span>
            @if ($p->jam_keluar)
                <span class="badge text-bg-success">Selesai</span>
            @else
                <span class="badge text-bg-warning">Sedang Parkir</span>
            @endif
        </div>

        <h6 class="fw-bold mb-1">{{ $p->nama_pemilik }}</h6>
        <p class="text-muted small mb-2">
            @switch($p->jenis_kendaraan)
                @case('Motor') <i class="fa-solid fa-motorcycle me-1"></i> @break
                @case('Truk') <i class="fa-solid fa-truck me-1"></i> @break
                @case('Bus') <i class="fa-solid fa-bus me-1"></i> @break
                @case('Sepeda') <i class="fa-solid fa-bicycle me-1"></i> @break
                @default <i class="fa-solid fa-car me-1"></i>
            @endswitch
            {{ $p->jenis_kendaraan }}
        </p>

        <ul class="list-unstyled small text-muted mb-3">
            <li><i class="fa-regular fa-clock me-1 text-primary"></i> Masuk: {{ $p->jam_masuk->format('d M Y, H:i') }}</li>
            <li><i class="fa-regular fa-clock me-1 text-danger"></i> Keluar: {{ $p->jam_keluar ? $p->jam_keluar->format('d M Y, H:i') : '-' }}</li>
        </ul>

        <a href="{{ route('parkir.show', $p->id_parkir) }}" class="btn btn-outline-primary btn-sm w-100">Lihat Detail</a>
    </div>
</div>
