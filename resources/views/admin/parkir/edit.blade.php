@extends('admin.template')
@section('title', 'Edit Data Parkir')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Edit Data Kendaraan Parkir ({{ $parkir->kode }})</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.parkir.update', $parkir->id_parkir) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('admin.parkir._form')

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Perbarui</button>
                <a href="{{ route('admin.parkir.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
