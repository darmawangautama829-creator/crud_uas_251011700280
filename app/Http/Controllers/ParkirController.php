<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ParkirController extends Controller
{
    // Menampilkan semua data parkir (DataTables)
    public function index()
    {
        $parkir = Parkir::orderByDesc('id_parkir')->get();

        return view('admin.parkir.index', compact('parkir'));
    }

    // Form tambah data
    public function create()
    {
        return view('admin.parkir.create', ['jenisList' => Parkir::JENIS]);
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $this->normalisasi($request);

        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        $validated['gambar'] = $this->simpanGambar($request);

        Parkir::create($validated);

        return redirect()->route('admin.parkir.index')
            ->with('success', 'Data parkir berhasil ditambahkan!');
    }

    // Detail satu data
    public function show(string $id)
    {
        $parkir = Parkir::findOrFail($id);

        return view('admin.parkir.show', compact('parkir'));
    }

    // Form edit
    public function edit(string $id)
    {
        $parkir = Parkir::findOrFail($id);

        return view('admin.parkir.edit', [
            'parkir' => $parkir,
            'jenisList' => Parkir::JENIS,
        ]);
    }

    // Perbarui data
    public function update(Request $request, string $id)
    {
        $parkir = Parkir::findOrFail($id);

        $this->normalisasi($request);

        $validated = $request->validate(
            $this->rules($parkir->id_parkir),
            $this->messages(),
            $this->attributes()
        );

        // Ganti gambar bila ada file baru
        if ($request->hasFile('gambar')) {
            $this->hapusGambar($parkir->gambar);
            $validated['gambar'] = $this->simpanGambar($request);
        } else {
            unset($validated['gambar']);
        }

        $parkir->update($validated);

        return redirect()->route('admin.parkir.index')
            ->with('success', 'Data parkir berhasil diperbarui!');
    }

    // Hapus data
    public function destroy(string $id)
    {
        $parkir = Parkir::findOrFail($id);

        $this->hapusGambar($parkir->gambar);
        $parkir->delete();

        return redirect()->route('admin.parkir.index')
            ->with('success', 'Data parkir berhasil dihapus!');
    }

    // Export PDF seluruh data
    public function exportPdf()
    {
        $parkir = Parkir::orderBy('id_parkir')->get();

        $pdf = Pdf::loadView('admin.parkir.pdf', [
            'parkir' => $parkir,
            'dicetakOleh' => Auth::user()->name,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-parkir.pdf');
    }

    // Export PDF satu data
    public function exportPdfById(string $id)
    {
        $parkir = Parkir::findOrFail($id);

        $pdf = Pdf::loadView('admin.parkir.pdf_single', [
            'parkir' => $parkir,
            'dicetakOleh' => Auth::user()->name,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-parkir-' . $parkir->kode . '.pdf');
    }

    /* ---------------------------- Helper ---------------------------- */

    // Rapikan nomor plat: huruf besar & spasi tunggal
    private function normalisasi(Request $request): void
    {
        if ($request->has('nomor_plat')) {
            $request->merge([
                'nomor_plat' => strtoupper(trim(preg_replace('/\s+/', ' ', (string) $request->nomor_plat))),
            ]);
        }
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            // Gambar wajib saat tambah, opsional saat edit
            'gambar' => [$ignoreId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nomor_plat' => [
                'required',
                'string',
                'max:15',
                'regex:/^[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{0,3}$/',
                Rule::unique('parkir', 'nomor_plat')->ignore($ignoreId, 'id_parkir'),
            ],
            'jenis_kendaraan' => ['required', Rule::in(Parkir::JENIS)],
            'nama_pemilik' => ['required', 'string', 'min:3', 'max:100', "regex:/^[\pL\s.,'\-]+$/u"],
            'jam_masuk' => ['required', 'date'],
            'jam_keluar' => ['nullable', 'date', 'after_or_equal:jam_masuk'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
            'image' => ':attribute harus berupa file gambar.',
            'mimes' => ':attribute harus berformat JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'date' => ':attribute bukan tanggal/waktu yang valid.',
            'unique' => ':attribute sudah terdaftar.',
            'in' => ':attribute yang dipilih tidak valid.',
            'nomor_plat.regex' => 'Format nomor plat tidak valid (contoh: B 1234 ABC).',
            'nama_pemilik.regex' => 'Nama pemilik hanya boleh berisi huruf, spasi, titik, koma, apostrof, dan tanda hubung.',
            'jam_keluar.after_or_equal' => 'Jam keluar tidak boleh lebih awal dari jam masuk.',
        ];
    }

    private function attributes(): array
    {
        return [
            'gambar' => 'Gambar',
            'nomor_plat' => 'Nomor plat',
            'jenis_kendaraan' => 'Jenis kendaraan',
            'nama_pemilik' => 'Nama pemilik',
            'jam_masuk' => 'Jam masuk',
            'jam_keluar' => 'Jam keluar',
        ];
    }

    private function simpanGambar(Request $request): string
    {
        $file = $request->file('gambar');
        $namaFile = $file->hashName();

        $file->move(public_path('uploads/parkir'), $namaFile);

        return $namaFile;
    }

    private function hapusGambar(?string $namaFile): void
    {
        if (!$namaFile) {
            return;
        }

        // Jangan hapus gambar contoh bawaan seeder
        if (str_starts_with($namaFile, 'sample-')) {
            return;
        }

        $path = public_path('uploads/parkir/' . $namaFile);

        if (file_exists($path)) {
            @unlink($path);
        }
    }
}
