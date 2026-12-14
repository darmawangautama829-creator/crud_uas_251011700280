@extends('admin.template')
@section('title', 'Tambah Data Parkir')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Tambah Data Kendaraan Parkir</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.parkir.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.parkir._form')

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan</button>
                <a href="{{ route('admin.parkir.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
