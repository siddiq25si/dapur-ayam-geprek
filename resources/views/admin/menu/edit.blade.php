@extends('layouts.admin.app')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu Katering')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Menu
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0 fw-bold">Edit Menu: {{ $menu->nama_menu }}</h2>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.menu.update', $menu->id_menu) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_menu" class="form-label fw-semibold">Nama Menu <span class="text-danger">*</span></label>
                    <input type="text" id="nama_menu" name="nama_menu"
                           class="form-control @error('nama_menu') is-invalid @enderror"
                           value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                    @error('nama_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="kategori_menu" class="form-label fw-semibold">Kategori Menu <span class="text-danger">*</span></label>
                    <select id="kategori_menu" name="kategori_menu" class="form-select @error('kategori_menu') is-invalid @enderror" required>
                        @if (!in_array(old('kategori_menu', $menu->kategori_menu), $kategoriList, true))
                            <option value="" selected disabled>-- Pilih kategori resmi --</option>
                        @endif
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori_menu', $menu->kategori_menu) == $kat ? 'selected' : '' }}>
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
                           value="{{ old('harga', $menu->harga) }}" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="stok_porsi" class="form-label fw-semibold">Stok Porsi <span class="text-danger">*</span></label>
                    <input type="number" id="stok_porsi" name="stok_porsi" min="0"
                           class="form-control @error('stok_porsi') is-invalid @enderror"
                           value="{{ old('stok_porsi', $menu->stok_porsi) }}" required>
                    @error('stok_porsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status_menu" class="form-label fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                    <select id="status_menu" name="status_menu" class="form-select @error('status_menu') is-invalid @enderror" required>
                        <option value="Tersedia" {{ old('status_menu', $menu->status_menu) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Habis" {{ old('status_menu', $menu->status_menu) == 'Habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                    @error('status_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Menu</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <input type="hidden" name="is_active" value="0">
                    <div class="form-check">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                               class="form-check-input @error('is_active') is-invalid @enderror"
                               {{ old('is_active', $menu->is_active ? '1' : '0') == '1' ? 'checked' : '' }}>
                        <label for="is_active" class="form-check-label fw-semibold">Tampilkan di katalog pelanggan</label>
                        <div class="form-text">Nonaktifkan untuk mengarsipkan menu dan mempertahankan riwayat pesanan.</div>
                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="foto" class="form-label fw-semibold">Ganti Foto Makanan (Opsional)</label>
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" data-image-preview="menuImagePreview"
                           class="form-control @error('foto') is-invalid @enderror">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto saat ini. Ukuran maksimal 5 MB.</small>
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($menu->foto)
                        <div class="mt-2">
                            <span class="d-block small text-muted mb-1">Foto Saat Ini:</span>
                            <img src="{{ asset('storage/' . $menu->foto) }}" alt="Foto {{ $menu->nama_menu }}"
                                 id="menuImagePreview" width="360" height="280" class="rounded border object-fit-cover" style="width: 180px; height: 140px; aspect-ratio: 9 / 7;">
                        </div>
                    @else
                        <img id="menuImagePreview" class="d-none mt-3 rounded-3 border object-fit-cover" src="" alt="Pratinjau foto menu" width="360" height="280" style="width: 180px; height: 140px; aspect-ratio: 9 / 7;">
                    @endif
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.menu.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-warning px-4 fw-semibold">
                    <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection