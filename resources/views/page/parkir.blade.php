@extends('layouts.app')
@section('title', 'Data Parkir - Smart Parking')

@section('content')
<section class="container py-5">
    <h2 class="section-title mb-4">Data Kendaraan Parkir</h2>

    {{-- Filter & pencarian --}}
    <form method="GET" action="{{ route('parkir.index') }}" class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="Cari nomor plat atau nama pemilik...">
                </div>
                <div class="col-md-3">
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        @foreach ($jenisList as $j)
                            <option value="{{ $j }}" @selected(request('jenis') === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="parkir" @selected(request('status') === 'parkir')>Sedang Parkir</option>
                        <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary"><i class="fa-solid fa-magnifying-glass me-1"></i> Cari</button>
                </div>
            </div>
        </div>
    </form>

    @if ($parkir->isEmpty())
        <div class="alert alert-warning">Data tidak ditemukan.</div>
    @else
        <div class="row g-4">
            @foreach ($parkir as $p)
                <div class="col-md-6 col-lg-4">
                    @include('partials.kartu-parkir', ['p' => $p])
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $parkir->links() }}
        </div>
    @endif
</section>
@endsection
