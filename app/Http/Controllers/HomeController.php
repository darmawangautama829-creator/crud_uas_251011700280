<?php

namespace App\Http\Controllers;

use App\Models\Parkir;

class HomeController extends Controller
{
    // Halaman depan (publik, tanpa login)
    public function index()
    {
        $total = Parkir::count();
        $sedangParkir = Parkir::whereNull('jam_keluar')->count();
        $selesai = $total - $sedangParkir;
        $hariIni = Parkir::whereDate('jam_masuk', today())->count();

        // Jumlah kendaraan per jenis
        $perJenis = Parkir::selectRaw('jenis_kendaraan, COUNT(*) as jumlah')
            ->groupBy('jenis_kendaraan')
            ->pluck('jumlah', 'jenis_kendaraan');

        $terbaru = Parkir::orderByDesc('jam_masuk')->take(6)->get();

        return view('page.home', compact(
            'total', 'sedangParkir', 'selesai', 'hariIni', 'perJenis', 'terbaru'
        ));
    }

    public function about()
    {
        return view('page.about');
    }
}
