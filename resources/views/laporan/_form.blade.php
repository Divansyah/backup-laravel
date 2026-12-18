{{--
    Form laporan yang dipakai bersama oleh halaman "Buat Laporan" (create)
    dan "Edit Laporan" (edit). Variabel yang dibutuhkan: $laporan
--}}
<form action="{{ $laporan->exists ? route('laporan.update', $laporan) : route('laporan.store') }}"
      method="POST"
      enctype="multipart/form-data"
      novalidate>
    @csrf
    {{-- Method PUT diperlukan Laravel untuk proses update --}}
    @if ($laporan->exists)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="judul" class="form-label fw-semibold">Judul Laporan <span class="text-danger">*</span></label>
        <input type="text"
               id="judul"
               name="judul"
               value="{{ old('judul', $laporan->judul) }}"
               class="form-control @error('judul') is-invalid @enderror"
               placeholder="Contoh: Lampu ruang kelas A201 mati"
               required>
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
            <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                <option value="">-- Pilih kategori --</option>
                @foreach (config('laporan.kategori') as $kategori)
                    <option value="{{ $kategori }}" {{ old('kategori', $laporan->kategori) === $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="lokasi" class="form-label fw-semibold">Lokasi Kerusakan <span class="text-danger">*</span></label>
            <input type="text"
                   id="lokasi"
                   name="lokasi"
                   value="{{ old('lokasi', $laporan->lokasi) }}"
                   class="form-control @error('lokasi') is-invalid @enderror"
                   placeholder="Contoh: Gedung A, Lantai 2, Ruang A201"
                   required>
            @error('lokasi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Kerusakan <span class="text-danger">*</span></label>
        <textarea id="deskripsi"
                  name="deskripsi"
                  rows="5"
                  class="form-control @error('deskripsi') is-invalid @enderror"
                  placeholder="Ceritakan kerusakan yang terjadi, sejak kapan, dan kondisi terkininya."
                  required>{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="foto" class="form-label fw-semibold">
            Foto Kerusakan <span class="text-muted fw-normal">(opsional)</span>
        </label>
        <input type="file"
               id="foto"
               name="foto"
               accept="image/jpeg,image/png,image/webp"
               class="form-control @error('foto') is-invalid @enderror">
        <div class="form-text">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</div>
        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($laporan->foto)
            <div class="mt-3">
                <div class="small text-muted mb-1">Foto saat ini:</div>
                <img src="{{ $laporan->fotoUrl() }}" alt="Foto laporan" class="img-fluid rounded-3 border" style="max-height: 180px;">
                <div class="form-text">Pilih file baru hanya jika ingin mengganti foto.</div>
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-primary px-4">
            {{ $laporan->exists ? 'Simpan Perubahan' : 'Kirim Laporan' }}
        </button>
        <a href="{{ $laporan->exists ? route('laporan.show', $laporan) : route('laporan.index') }}"
           class="btn btn-light border px-4">Batal</a>
    </div>
</form>
