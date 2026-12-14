<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Parkir</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 10px; }
        h2 { text-align: center; margin: 0 0 4px 0; }
        .subtitle { text-align: center; margin-bottom: 14px; color: #444; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; vertical-align: middle; }
        th { background-color: #e9eef6; text-align: center; }
        .center { text-align: center; }
        img { width: 70px; height: 48px; }
        .ttd { margin-top: 30px; width: 100%; }
        .ttd td { border: none; text-align: right; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA KENDARAAN PARKIR</h2>
    <div class="subtitle">Tanggal Cetak: {{ now()->format('d-m-Y H:i') }} WIB &nbsp;|&nbsp; Total Data: {{ $parkir->count() }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Parkir</th>
                <th>Gambar</th>
                <th>Nomor Plat</th>
                <th>Jenis Kendaraan</th>
                <th>Nama Pemilik</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Durasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($parkir as $i => $p)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td class="center">{{ $p->kode }}</td>
                    <td class="center">
                        @if ($p->gambar_path)
                            <img src="{{ $p->gambar_path }}" alt="{{ $p->nomor_plat }}">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $p->nomor_plat }}</td>
                    <td>{{ $p->jenis_kendaraan }}</td>
                    <td>{{ $p->nama_pemilik }}</td>
                    <td>{{ $p->jam_masuk->format('d-m-Y H:i') }}</td>
                    <td>{{ $p->jam_keluar ? $p->jam_keluar->format('d-m-Y H:i') : '-' }}</td>
                    <td>{{ $p->durasi }}</td>
                    <td>{{ $p->status }}</td>
                </tr>
            @empty
                <tr><td colspan="10" class="center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr><td>Dicetak oleh: {{ $dicetakOleh }}</td></tr>
    </table>
</body>
</html>
