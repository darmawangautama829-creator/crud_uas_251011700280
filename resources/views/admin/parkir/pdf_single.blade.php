<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Parkir {{ $parkir->kode }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; margin: 20px; }
        h2 { text-align: center; margin: 0 0 4px 0; }
        .subtitle { text-align: center; margin-bottom: 20px; color: #444; }
        table.detail { width: 100%; border-collapse: collapse; }
        table.detail th, table.detail td { border: 1px solid #000; padding: 8px; text-align: left; }
        table.detail th { width: 30%; background: #e9eef6; }
        .foto { text-align: center; margin-bottom: 18px; }
        .foto img { width: 320px; height: auto; border: 1px solid #000; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA KENDARAAN PARKIR</h2>
    <div class="subtitle">{{ $parkir->kode }} &mdash; Tanggal Cetak: {{ now()->format('d-m-Y H:i') }} WIB</div>

    @if ($parkir->gambar_path)
        <div class="foto"><img src="{{ $parkir->gambar_path }}" alt="{{ $parkir->nomor_plat }}"></div>
    @endif

    <table class="detail">
        <tr><th>ID Parkir</th><td>{{ $parkir->kode }}</td></tr>
        <tr><th>Nomor Plat</th><td>{{ $parkir->nomor_plat }}</td></tr>
        <tr><th>Jenis Kendaraan</th><td>{{ $parkir->jenis_kendaraan }}</td></tr>
        <tr><th>Nama Pemilik</th><td>{{ $parkir->nama_pemilik }}</td></tr>
        <tr><th>Jam Masuk</th><td>{{ $parkir->jam_masuk->format('d-m-Y H:i') }} WIB</td></tr>
        <tr><th>Jam Keluar</th><td>{{ $parkir->jam_keluar ? $parkir->jam_keluar->format('d-m-Y H:i') . ' WIB' : 'Belum keluar' }}</td></tr>
        <tr><th>Durasi Parkir</th><td>{{ $parkir->durasi }}</td></tr>
        <tr><th>Status</th><td>{{ $parkir->status }}</td></tr>
    </table>

    <div class="footer">Dicetak oleh: {{ $dicetakOleh }}</div>
</body>
</html>
