<?php

namespace Database\Seeders;

use App\Models\Parkir;
use Illuminate\Database\Seeder;

class ParkirSeeder extends Seeder
{
    public function run(): void
    {
        $hariIni = now()->startOfDay();

        // [gambar, plat, jenis, pemilik, masuk (jam), keluar (jam atau null)]
        $data = [
            ['ferrari-sf90.jpg', 'B 1234 KLM', 'Mobil', 'Budi Santoso',   7.5,  11.0],
            ['beat-streat.jpg', 'B 5521 TXA', 'Motor', 'Siti Rahmawati', 8.0,  null],
            ['harley-nightster.jpg', 'B 9087 ZZA', 'Motor', 'Andi Prasetyo',  8.25, 16.5],
            ['bmw-m4.jpg', 'B 7788 UJK', 'Mobil', 'Rina Marlina',   9.0,  null],
            ['hino-dutro.jpg', 'F 3301 HB',  'Truk',  'CV Maju Jaya',   6.0,  9.5],
            ['harley-softail.jpg', 'B 4412 PQR', 'Motor', 'PO Sinar Kota',  10.0, null],
            ['supraX.jpg', 'D 6021 AAB', 'Motor', 'Dewi Lestari',   10.5, 14.0],
            ['vario125.jpg', 'B 2210 NMT', 'Motor', 'Agus Hermawan',  11.0, null],
        ];

        foreach ($data as [$gambar, $plat, $jenis, $pemilik, $masuk, $keluar]) {
            Parkir::updateOrCreate(
                ['nomor_plat' => $plat],
                [
                    'gambar' => $gambar,
                    'jenis_kendaraan' => $jenis,
                    'nama_pemilik' => $pemilik,
                    'jam_masuk' => $hariIni->copy()->addMinutes((int) ($masuk * 60)),
                    'jam_keluar' => $keluar !== null
                        ? $hariIni->copy()->addMinutes((int) ($keluar * 60))
                        : null,
                ]
            );
        }
    }
}
