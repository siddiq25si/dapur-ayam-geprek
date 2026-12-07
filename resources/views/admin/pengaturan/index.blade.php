@extends('layouts.admin.app')

@section('title', 'Pengaturan Toko')
@section('page-title', 'Pengaturan Profil & Galeri Katering')

@section('content')
<div class="row g-4">
    {{-- Kolom Kiri: Pengaturan Operasional Toko --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-shop me-2 text-danger" aria-hidden="true"></i>Informasi Operasional Katering</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pengaturan.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="jam_buka" class="form-label fw-semibold">Jam Operasional Buka</label>
                        <input type="text" id="jam_buka" name="jam_buka" class="form-control @error('jam_buka') is-invalid @enderror"
                               value="{{ old('jam_buka', $pengaturan->jam_buka) }}" placeholder="Contoh: 08:00 - 21:00 WIB" required>
                        @error('jam_buka')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="no_whatsapp" class="form-label fw-semibold">Nomor WhatsApp Admin (Format 62...)</label>
                        <input type="tel" id="no_whatsapp" name="no_whatsapp" class="form-control @error('no_whatsapp') is-invalid @enderror"
                               value="{{ old('no_whatsapp', $pengaturan->no_whatsapp) }}" placeholder="Contoh: 6281234567890" required>
                        <div class="form-text">Digunakan untuk tombol konsultasi katering WhatsApp di halaman pelanggan.</div>
                        @error('no_whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status_halal" class="form-label fw-semibold">Status Sertifikasi Halal</label>
                        <select id="status_halal" name="status_halal" class="form-select @error('status_halal') is-invalid @enderror">
                            <option value="Tersertifikasi Halal MUI" {{ old('status_halal', $pengaturan->status_halal) === 'Tersertifikasi Halal MUI' ? 'selected' : '' }}>
                                Tersertifikasi Halal MUI
                            </option>
                            <option value="100% Bahan Halal" {{ old('status_halal', $pengaturan->status_halal) === '100% Bahan Halal' ? 'selected' : '' }}>
                                100% Bahan Halal
                            </option>
                            <option value="Dalam Proses Sertifikasi" {{ old('status_halal', $pengaturan->status_halal) === 'Dalam Proses Sertifikasi' ? 'selected' : '' }}>
                                Dalam Proses Sertifikasi
                            </option>
                        </select>
                        @error('status_halal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Multiple File Upload Galeri Katering --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-images me-2 text-danger" aria-hidden="true"></i>Galeri Dokumentasi Katering</h2>
                <span class="badge bg-secondary">{{ $galeris->count() }} Foto</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pengaturan.galeri.upload') }}" method="POST" enctype="multipart/form-data" class="mb-4 pb-3 border-bottom">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="judul_foto" class="form-label fw-semibold small">Keterangan / Judul Acara (Opsional)</label>
                            <input type="text" id="judul_foto" name="judul_foto" class="form-control @error('judul_foto') is-invalid @enderror"
                                   value="{{ old('judul_foto') }}" placeholder="Contoh: Pesanan Rapat Kantor 100 Box">
                            @error('judul_foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="foto_galeri" class="form-label fw-semibold small">Pilih Banyak Foto Sekaligus <span class="text-danger">*</span></label>
                            <input type="file" id="foto_galeri" name="foto_galeri[]" accept="image/jpeg,image/png,image/webp" multiple required
                                   data-gallery-preview="galleryUploadPreview" data-gallery-count="#galleryUploadCount"
                                   class="form-control @error('foto_galeri') is-invalid @enderror @error('foto_galeri.*') is-invalid @enderror">
                            <div class="form-text">Tahan tombol <strong>Ctrl</strong> untuk memilih banyak gambar (JPG/PNG/WEBP, maks. 2 MB/foto).</div>
                            @error('foto_galeri')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @error('foto_galeri.*')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-3 mb-2">
                        <span class="small fw-semibold text-muted">Pratinjau pilihan</span>
                        <span id="galleryUploadCount" class="badge rounded-pill bg-danger-subtle text-danger-emphasis">0 foto dipilih</span>
                    </div>
                    <div id="galleryUploadPreview" class="row g-2 mb-3" aria-live="polite"></div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-dark px-4">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Banyak Foto
                        </button>
                    </div>
                </form>

                {{-- Grid Daftar Foto Galeri --}}
                @if ($galeris->count() > 0)
                    <div class="row g-3">
                        @foreach ($galeris as $item)
                            <div class="col-6 col-md-4">
                                <div class="border rounded-3 overflow-hidden bg-light h-100 d-flex flex-column">
                                    <img src="{{ asset('storage/' . $item->file_foto) }}"
                                         alt="{{ $item->judul_foto }}" width="600" height="450"
                                         class="w-100 object-fit-cover" style="height: 130px;">
                                    <div class="p-2 d-flex justify-content-between align-items-center gap-1 mt-auto bg-white">
                                        <small class="text-truncate fw-semibold text-dark" title="{{ $item->judul_foto }}">
                                            {{ $item->judul_foto }}
                                        </small>
                                        <form action="{{ route('admin.pengaturan.galeri.hapus', $item->id_galeri) }}"
                                              method="POST"
                                              data-confirm="Hapus foto dokumentasi {{ $item->judul_foto }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" aria-label="Hapus foto {{ $item->judul_foto }}">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-camera fs-2 d-block mb-1"></i>
                        <small>Belum ada foto dokumentasi katering yang diunggah.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection