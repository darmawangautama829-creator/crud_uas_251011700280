<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Kategori NIM akhir 0: Data Kendaraan Parkir
    // Kolom wajib: ID Parkir, Gambar, Nomor Plat, Jenis Kendaraan, Nama Pemilik, Jam Masuk, Jam Keluar
    public function up(): void
    {
        Schema::create('parkir', function (Blueprint $table) {
            $table->id('id_parkir');
            $table->string('gambar');
            $table->string('nomor_plat', 15)->unique();
            $table->string('jenis_kendaraan', 30);
            $table->string('nama_pemilik', 100);
            $table->dateTime('jam_masuk');
            $table->dateTime('jam_keluar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parkir');
    }
};
