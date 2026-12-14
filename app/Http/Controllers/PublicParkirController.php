<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use Illuminate\Http\Request;

class PublicParkirController extends Controller
{
    // Daftar data parkir (publik) + pencarian & filter
    public function index(Request $request)
    {
        $query = Parkir::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nomor_plat', 'like', "%{$q}%")
                    ->orWhere('nama_pemilik', 'like', "%{$q}%");
            });
        }

        if ($request->filled('jenis') && in_array($request->jenis, Parkir::JENIS, true)) {
            $query->where('jenis_kendaraan', $request->jenis);
        }

        if ($request->status === 'parkir') {
            $query->whereNull('jam_keluar');
        } elseif ($request->status === 'selesai') {
            $query->whereNotNull('jam_keluar');
        }

        $parkir = $query->orderByDesc('jam_masuk')->paginate(6)->withQueryString();
        $jenisList = Parkir::JENIS;

        return view('page.parkir', compact('parkir', 'jenisList'));
    }

    // Detail satu kendaraan
    public function show($id)
    {
        $parkir = Parkir::findOrFail($id);

        return view('page.parkir-detail', compact('parkir'));
    }
}
