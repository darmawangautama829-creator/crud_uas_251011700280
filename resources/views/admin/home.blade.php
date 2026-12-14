@extends('admin.template')
@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted mb-2"><i class="fa-solid fa-car me-1"></i> Total Kendaraan</div>
            <h2 class="fw-bold text-primary">{{ $totalParkir }}</h2>
            <a href="{{ route('admin.parkir.index') }}" class="small">Kelola data &rarr;</a>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted mb-2"><i class="fa-solid fa-hourglass-half me-1"></i> Sedang Parkir</div>
            <h2 class="fw-bold text-warning">{{ $sedangParkir }}</h2>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted mb-2"><i class="fa-solid fa-circle-check me-1"></i> Sudah Keluar</div>
            <h2 class="fw-bold text-success">{{ $selesai }}</h2>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted mb-2"><i class="fa-solid fa-users me-1"></i> Total User</div>
            <h2 class="fw-bold text-info">{{ $totalUsers }}</h2>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="fw-bold">Selamat Datang di Admin Smart Parking</h5>
        <p class="text-muted mb-0">
            Gunakan menu di samping untuk mengelola data kendaraan parkir. Pastikan data yang dimasukkan valid sebelum disimpan.
        </p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Data Terbaru</h5>
            <a href="{{ route('admin.parkir.create') }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus me-1"></i> Tambah Data
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>ID</th><th>Nomor Plat</th><th>Jenis</th><th>Pemilik</th><th>Jam Masuk</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($terbaru as $p)
                        <tr>
                            <td>{{ $p->kode }}</td>
                            <td class="fw-semibold">{{ $p->nomor_plat }}</td>
                            <td>{{ $p->jenis_kendaraan }}</td>
                            <td>{{ $p->nama_pemilik }}</td>
                            <td>{{ $p->jam_masuk->format('d-m-Y H:i') }}</td>
                            <td>
                                <span class="badge {{ $p->jam_keluar ? 'text-bg-success' : 'text-bg-warning' }}">{{ $p->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
