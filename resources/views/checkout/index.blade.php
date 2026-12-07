@extends('layouts.app')

@section('title', 'Checkout Pemesanan')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">Checkout Pemesanan Katering</h1>
            <p class="text-muted small mb-0">Lengkapi jadwal acara dan alamat pengantaran pesanan Anda.</p>
        </div>
        <a href="{{ route('keranjang.index') }}" class="btn btn-outline-secondary align-self-start">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Keranjang
        </a>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="row g-4">
            <!-- Form Data Pengantaran -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-truck text-danger me-2"></i>Informasi Pengantaran
                    </h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="customerName" class="form-label fw-semibold small">Nama Pemesan</label>
                            <input type="text" id="customerName" class="form-control bg-light" value="{{ Auth::guard('pelanggan')->user()->nama }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label for="checkoutPhone" class="form-label fw-semibold small">No. HP / WhatsApp Aktif <span class="text-danger">*</span></label>
                            <input type="text" id="checkoutPhone" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}"
                                   placeholder="Contoh: 081234567890" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="deliveryDate" class="form-label fw-semibold small">Tanggal & Jam Pengantaran <span class="text-danger">*</span></label>
                            <input type="datetime-local" id="deliveryDate" name="tanggal_pengantaran"
                                   class="form-control @error('tanggal_pengantaran') is-invalid @enderror"
                                   value="{{ old('tanggal_pengantaran') }}" required>
                            <small class="text-muted">Pilih jadwal tiba makanan di lokasi acara Anda.</small>
                            @error('tanggal_pengantaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="deliveryAddress" class="form-label fw-semibold small">Alamat Lengkap Pengantaran <span class="text-danger">*</span></label>
                            <textarea id="deliveryAddress" name="alamat_pengantaran" rows="3"
                                      class="form-control @error('alamat_pengantaran') is-invalid @enderror"
                                      placeholder="Masukkan nama jalan, nomor rumah/gedung, patokan, dan kecamatan..." required>{{ old('alamat_pengantaran', $pelanggan->alamat ?? '') }}</textarea>
                            @error('alamat_pengantaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Order -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-summary">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>

                    <ul class="list-group list-group-flush mb-3">
                        @foreach ($keranjang as $item)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold text-dark">{{ $item['nama_menu'] }}</div>
                                    <small class="text-muted">{{ $item['jumlah'] }} porsi x Rp {{ number_format($item['harga'], 0, ',', '.') }}</small>
                                </div>
                                <span class="fw-semibold">
                                    Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mb-4">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="fw-bold fs-4 text-danger tabular-nums">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>

                    <div class="alert alert-warning small border-0 mb-3">
                        <div class="fw-semibold mb-1"><i class="bi bi-bank me-1"></i> Rekening tujuan transfer</div>
                        <div>Bank BRI / BCA: <strong class="tabular-nums">1234-5678-9012</strong></div>
                        <div>Atas Nama: <strong>Dapur Ayam Geprek</strong></div>
                        <button type="button" class="btn btn-sm btn-outline-danger mt-2" data-copy-text="123456789012" aria-label="Salin nomor rekening">
                            <i class="bi bi-copy me-1"></i> Salin Rekening
                        </button>
                        <div class="mt-2"><i class="bi bi-info-circle-fill me-1"></i> Setelah membuat pesanan, unggah bukti transfer pada halaman detail pesanan.</div>
                    </div>

                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Buat Pesanan Sekarang
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
