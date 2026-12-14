<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalParkir = Parkir::count();
        $sedangParkir = Parkir::whereNull('jam_keluar')->count();
        $selesai = $totalParkir - $sedangParkir;
        $totalUsers = User::count();
        $terbaru = Parkir::orderByDesc('id_parkir')->take(5)->get();

        return view('admin.home', compact(
            'totalParkir', 'sedangParkir', 'selesai', 'totalUsers', 'terbaru'
        ));
    }
}
