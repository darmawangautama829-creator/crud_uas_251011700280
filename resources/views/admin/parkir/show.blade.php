@extends('admin.template')
@section('title', 'Detail Data Parkir')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-4">
                @if ($parkir->gambar_url)
                    <img src="{{ $parkir->gambar_url }}" alt="{{ $parkir->nomor_plat }}" class="img-fluid rounded border">
                @else
                    <div class="text-muted">Tidak ada gambar.</div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-borderless">
                    <tr><th style="width: 35%;">ID Parkir</th><td>{{ $parkir->kode }}</td></tr>
                    <tr><th>Nomor Plat</th><td class="fw-semibold">{{ $parkir->nomor_plat }}</td></tr>
                    <tr><th>Jenis Kendaraan</th><td>{{ $parkir->jenis_kendaraan }}</td></tr>
                    <tr><th>Nama Pemilik</th><td>{{ $parkir->nama_pemilik }}</td></tr>
                    <tr><th>Jam Masuk</th><td>{{ $parkir->jam_masuk->format('d-m-Y H:i') }}</td></tr>
                    <tr><th>Jam Keluar</th><td>{{ $parkir->jam_keluar ? $parkir->jam_keluar->format('d-m-Y H:i') : '-' }}</td></tr>
                    <tr><th>Durasi</th><td>{{ $parkir->durasi }}</td></tr>
                    <tr><th>Status</th><td><span class="badge {{ $parkir->jam_keluar ? 'text-bg-success' : 'text-bg-warning' }}">{{ $parkir->status }}</span></td></tr>
                </table>
                <a href="{{ route('admin.parkir.edit', $parkir->id_parkir) }}" class="btn btn-warning"><i class="fa-solid fa-pen me-1"></i> Edit</a>
                <a href="{{ route('admin.parkir.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
