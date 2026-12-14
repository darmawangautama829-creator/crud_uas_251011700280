@extends('layouts.app')
@section('title', 'Tentang - Smart Parking')

@section('content')
<section class="container py-5">
    <h2 class="section-title mb-4">Tentang Aplikasi</h2>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100"><div class="card-body p-4">
                <h5 class="fw-bold">Smart Parking</h5>
                <p class="text-muted">
                    Smart Parking adalah aplikasi web berbasis Laravel untuk mengelola data kendaraan parkir.
                    Halaman publik menampilkan data kendaraan secara informatif, sedangkan pengelolaan data
                    (tambah, ubah, hapus, dan export laporan PDF) hanya dapat dilakukan oleh admin setelah login.
                </p>
               <! <h6 class="fw-bold mt-4">Fitur Utama</h6>
                <ul class="text-muted mb-0">
                    <li>CRUD lengkap data kendaraan parkir dengan validasi input</li>
                    <li>Upload gambar kendaraan</li>
                    <li>Tabel interaktif (DataTables) dengan pencarian dan pengurutan</li>
                    <li>Export laporan PDF (seluruh data maupun per kendaraan)</li>
                    <li>Login admin dengan username dan password</li>
                </ul>
            </div></div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100"><div class="card-body p-4">
                <h5 class="fw-bold">Identitas Pembuat</h5>
                <table class="table table-borderless mb-0">
                    <tr><th style="width: 35%;">Nama</th><td>Darmawan Gautama</td></tr>
                    <tr><th>NIM</th><td>251011700280</td></tr>
                    <tr><th>Mata Kuliah</th><td>Rekayasa Web</td></tr>
                    <tr><th>Program Studi</th><td>Sistem Informasi S-1</td></tr>
                    <tr><th>Kampus</th><td>Universitas Pamulang</td></tr>
                    <tr><th>Kategori</th><td>Data Kendaraan Parkir (NIM akhir 0)</td></tr>
                </table>
            </div></div>
        </div>
    </div>
</section>
@endsection
