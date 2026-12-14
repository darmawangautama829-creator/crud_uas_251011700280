@php
    $isEdit = isset($parkir);
    $fmt = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('Y-m-d\TH:i') : '';
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Nomor Plat <span class="text-danger">*</span></label>
        <input type="text" name="nomor_plat" maxlength="15" placeholder="Contoh: B 1234 ABC"
               value="{{ old('nomor_plat', $isEdit ? $parkir->nomor_plat : '') }}"
               class="form-control text-uppercase @error('nomor_plat') is-invalid @enderror">
        @error('nomor_plat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Jenis Kendaraan <span class="text-danger">*</span></label>
        <select name="jenis_kendaraan" class="form-select @error('jenis_kendaraan') is-invalid @enderror">
            <option value="">-- Pilih Jenis --</option>
            @foreach ($jenisList as $j)
                <option value="{{ $j }}" @selected(old('jenis_kendaraan', $isEdit ? $parkir->jenis_kendaraan : '') === $j)>{{ $j }}</option>
            @endforeach
        </select>
        @error('jenis_kendaraan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Nama Pemilik <span class="text-danger">*</span></label>
        <input type="text" name="nama_pemilik" maxlength="100" placeholder="Nama lengkap pemilik kendaraan"
               value="{{ old('nama_pemilik', $isEdit ? $parkir->nama_pemilik : '') }}"
               class="form-control @error('nama_pemilik') is-invalid @enderror">
        @error('nama_pemilik') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Jam Masuk <span class="text-danger">*</span></label>
        <input type="datetime-local" name="jam_masuk"
               value="{{ old('jam_masuk', $isEdit ? $fmt($parkir->jam_masuk) : now()->format('Y-m-d\TH:i')) }}"
               class="form-control @error('jam_masuk') is-invalid @enderror">
        @error('jam_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Jam Keluar</label>
        <input type="datetime-local" name="jam_keluar"
               value="{{ old('jam_keluar', $isEdit ? $fmt($parkir->jam_keluar) : '') }}"
               class="form-control @error('jam_keluar') is-invalid @enderror">
        <div class="form-text">Kosongkan jika kendaraan masih parkir.</div>
        @error('jam_keluar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">
            Gambar Kendaraan @unless ($isEdit)<span class="text-danger">*</span>@endunless
        </label>
        <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png"
               class="form-control @error('gambar') is-invalid @enderror">
        <div class="form-text">Format JPG/JPEG/PNG, maksimal 2 MB.{{ $isEdit ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="mt-3">
            <img id="preview" alt="Preview"
                 src="{{ $isEdit && $parkir->gambar_url ? $parkir->gambar_url : '' }}"
                 class="img-thumbnail {{ $isEdit && $parkir->gambar_url ? '' : 'd-none' }}"
                 style="max-height: 180px;">
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('gambar').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const img = document.getElementById('preview');
        if (file) {
            img.src = URL.createObjectURL(file);
            img.classList.remove('d-none');
        }
    });
</script>
@endpush
