<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parkir extends Model
{
    protected $table = 'parkir';

    // Primary key sesuai kolom wajib: ID Parkir
    protected $primaryKey = 'id_parkir';

    protected $fillable = [
        'gambar',
        'nomor_plat',
        'jenis_kendaraan',
        'nama_pemilik',
        'jam_masuk',
        'jam_keluar',
    ];

    protected function casts(): array
    {
        return [
            'jam_masuk' => 'datetime',
            'jam_keluar' => 'datetime',
        ];
    }

    // Pilihan jenis kendaraan (dipakai di form, filter & validasi)
    public const JENIS = ['Motor', 'Mobil', 'Truk', 'Bus', 'Sepeda'];

    // Kode ID tampilan, contoh: PRK-0007
    public function getKodeAttribute(): string
    {
        return 'PRK-' . str_pad((string) $this->id_parkir, 4, '0', STR_PAD_LEFT);
    }

    // Status: masih parkir atau sudah keluar
    public function getStatusAttribute(): string
    {
        return $this->jam_keluar ? 'Selesai' : 'Sedang Parkir';
    }

    // Durasi parkir (teks). Jika belum keluar, dihitung sampai sekarang.
    public function getDurasiAttribute(): string
    {
        $akhir = $this->jam_keluar ?? now();
        $menit = (int) $this->jam_masuk->diffInMinutes($akhir);
        $menit = max($menit, 0);

        $hari = intdiv($menit, 1440);
        $jam = intdiv($menit % 1440, 60);
        $sisa = $menit % 60;

        $teks = [];
        if ($hari > 0) {
            $teks[] = $hari . ' hari';
        }
        if ($jam > 0) {
            $teks[] = $jam . ' jam';
        }
        if ($sisa > 0 || empty($teks)) {
            $teks[] = $sisa . ' menit';
        }

        return implode(' ', $teks);
    }

    // URL gambar (atau null bila tidak ada file)
    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar && file_exists(public_path('uploads/parkir/' . $this->gambar))) {
            return asset('uploads/parkir/' . $this->gambar);
        }

        return null;
    }

    // Path absolut gambar untuk PDF (atau null)
    public function getGambarPathAttribute(): ?string
    {
        $path = public_path('uploads/parkir/' . $this->gambar);

        return ($this->gambar && file_exists($path)) ? $path : null;
    }
}
