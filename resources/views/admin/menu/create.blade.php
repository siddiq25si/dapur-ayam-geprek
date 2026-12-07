@extends('layouts.admin.app')

@section('title', 'Tambah Menu Baru')
@section('page-title', 'Tambah Menu Katering')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Menu
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0 fw-bold">Form Tambah Menu Baru</h2>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_menu" class="form-label fw-semibold">Nama Menu <span class="text-danger">*</span></label>
                    <input type="text" id="nama_menu" name="nama_menu"
                           class="form-control @error('nama_menu') is-invalid @enderror"
                           placeholder="Contoh: Paket 1 (Nasi, Ayam Geprek Original, Es Teh Manis)"
                           value="{{ old('nama_menu') }}" required>
                    @error('nama_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="kategori_menu" class="form-label fw-semibold">Kategori Menu <span class="text-danger">*</span></label>
                    <select id="kategori_menu" name="kategori_menu" class="form-select @error('kategori_menu') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori_menu') == $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" id="harga" name="harga" min="0"
                           class="form-control @error('harga') is-invalid @enderror"
                           placeholder="18000"
                           value="{{ old('harga') }}" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="stok_porsi" class="form-label fw-semibold">Stok Porsi <span class="text-danger">*</span></label>
                    <input type="number" id="stok_porsi" name="stok_porsi" min="0"
                           class="form-control @error('stok_porsi') is-invalid @enderror"
                           placeholder="50"
                           value="{{ old('stok_porsi', 25) }}" required>
                    @error('stok_porsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status_menu" class="form-label fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                    <select id="status_menu" name="status_menu" class="form-select @error('status_menu') is-invalid @enderror" required>
                        <option value="Tersedia" {{ old('status_menu') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Habis" {{ old('status_menu') == 'Habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                    @error('status_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Menu</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Jelaskan isi paket, tingkat kepedasan, atau kelengkapan lauk...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <input type="hidden" name="is_active" value="0">
                    <div class="form-check">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                               class="form-check-input @error('is_active') is-invalid @enderror"
                               {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                        <label for="is_active" class="form-check-label fw-semibold">Tampilkan di katalog pelanggan</label>
                        <div class="form-text">Nonaktifkan untuk menyimpan menu sebagai arsip tanpa menghapus datanya.</div>
                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="foto" class="form-label fw-semibold">Foto Makanan (JPG, PNG, WEBP, maksimal 5 MB)</label>
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" data-image-preview="menuImagePreview"
                           class="form-control @error('foto') is-invalid @enderror">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <img id="menuImagePreview" class="d-none mt-3 rounded-3 border object-fit-cover" src="" alt="Pratinjau foto menu" width="360" height="280" style="width: 180px; height: 140px; aspect-ratio: 9 / 7;">
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.menu.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-danger px-4">
                    <i class="bi bi-save me-1"></i> Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection