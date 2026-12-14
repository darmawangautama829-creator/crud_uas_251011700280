@extends('admin.template')
@section('title', 'Data Parkir')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h5 class="mb-0 fw-bold">Data Kendaraan Parkir</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.parkir.pdf') }}" class="btn btn-danger" target="_blank">
                    <i class="fa-solid fa-file-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('admin.parkir.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Data
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle w-100" id="tb_parkir">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID Parkir</th>
                        <th>Gambar</th>
                        <th>Nomor Plat</th>
                        <th>Jenis Kendaraan</th>
                        <th>Nama Pemilik</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Status</th>
                        <th class="text-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($parkir as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $p->kode }}</td>
                            <td>
                                @if ($p->gambar_url)
                                    <img src="{{ $p->gambar_url }}" alt="{{ $p->nomor_plat }}" class="img-thumbnail"
                                         style="width: 80px; height: 55px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $p->nomor_plat }}</td>
                            <td>{{ $p->jenis_kendaraan }}</td>
                            <td>{{ $p->nama_pemilik }}</td>
                            <td>{{ $p->jam_masuk->format('d-m-Y H:i') }}</td>
                            <td>{{ $p->jam_keluar ? $p->jam_keluar->format('d-m-Y H:i') : '-' }}</td>
                            <td>
                                <span class="badge {{ $p->jam_keluar ? 'text-bg-success' : 'text-bg-warning' }}">{{ $p->status }}</span>
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.parkir.show', $p->id_parkir) }}" class="btn btn-secondary btn-sm" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.parkir.pdfSingle', $p->id_parkir) }}" class="btn btn-info btn-sm text-white" target="_blank" title="PDF">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </a>
                                <a href="{{ route('admin.parkir.edit', $p->id_parkir) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.parkir.destroy', $p->id_parkir) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah data {{ $p->nomor_plat }} akan dihapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tb_parkir').DataTable({
            pageLength: 10,
            columnDefs: [{ orderable: false, targets: [2, 9] }],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(disaring dari _MAX_ data)',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
            }
        });
    });
</script>
@endpush
