@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $pesanan->id_pesanan)

@section('content')
@php
    $waNumber = $pengaturan->no_whatsapp ?? '6281234567890';
    $jadwal = \Carbon\Carbon::parse($pesanan->tanggal_pengantaran)->locale('id')->translatedFormat('d M Y, H:i');
    $pesanWa = "Halo Dapur Ayam Geprek, saya *{$pesanan->pelanggan->user->nama}* ingin mengonfirmasi pesanan *#{$pesanan->id_pesanan}*.\n"
             . "• Jadwal Antar: {$jadwal} WIB\n"
             . "• Total Pembayaran: Rp " . number_format($pesanan->total_harga, 0, ',', '.') . "\n"
             . "• Status Pembayaran: " . ($pesanan->pembayaran->status_verifikasi ?? 'Belum Upload Bukti');
    $waUrl = "https://wa.me/{$waNumber}?text=" . urlencode($pesanWa);
@endphp

<div class="container py-4">
    <h1 class="h2 fw-bold mb-3">Detail Pesanan #{{ $pesanan->id_pesanan }}</h1>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="{{ route('pelanggan.pesanan.index') }}" class="btn btn-outline-secondary btn-sm no-print">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Pesanan
        </a>
        <div class="d-flex gap-2 no-print">
            <button type="button" class="btn btn-outline-dark btn-sm" onclick="window.print()" aria-label="Cetak nota pesanan">
                <i class="bi bi-printer me-1"></i> Cetak Nota
            </button>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm px-3 fw-semibold">
                <i class="bi bi-whatsapp me-1"></i> Konfirmasi ke Admin via WhatsApp
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 d-none d-print-block">
            <h1 class="h3 fw-bold">Dapur Ayam Geprek</h1>
            <p class="mb-1">Nota Pesanan #{{ $pesanan->id_pesanan }} · {{ $jadwal }} WIB</p>
            <hr>
        </div>
        <div class="col-12">
            <x-order-timeline :status="$pesanan->status_pesanan" />
        </div>
        <!-- Kolom Kiri: Info & Rincian Menu -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Pesanan #{{ $pesanan->id_pesanan }}</h5>
                    <x-status-badge :status="$pesanan->status_pesanan" />
                </div>
                <div class="card-body">
                    <div class="row g-3 small">
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Nama Pemesan</span>
                            <strong class="fs-6">{{ $pesanan->pelanggan->user->nama }}</strong>
                            <div class="text-muted">{{ $pesanan->pelanggan->no_hp }}</div>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Jadwal Pengantaran</span>
                            <strong class="fs-6 text-danger">{{ $jadwal }} WIB</strong>
                            <div class="text-muted">Dipesan: {{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->locale('id')->translatedFormat('d M Y, H:i') }}</div>
                        </div>
                        <div class="col-12">
                            <span class="text-muted d-block">Alamat Pengantaran</span>
                            <strong>{{ $pesanan->alamat_pengantaran }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Rincian Item Pesanan</h6>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Menu</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->detailPesanan as $detail)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $detail->menu->nama_menu ?? 'Menu' }}</td>
                                    <td class="text-center">{{ $detail->jumlah }} porsi</td>
                                    <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="text-end pe-4 fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total Pembayaran</th>
                                <th class="text-end pe-4 text-danger fs-5 tabular-nums">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Instruksi Transfer & Upload Bukti -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Pembayaran Transfer</h5>
                    @if ($pesanan->pembayaran)
                        <x-status-badge :status="$pesanan->pembayaran->status_verifikasi" />
                    @endif
                </div>

                <div class="bg-light rounded-3 p-3 mb-3 small">
                    <div class="fw-bold text-dark mb-1">Rekening Tujuan Transfer:</div>
                    <div>Bank BRI / BCA: <strong class="tabular-nums">1234-5678-9012</strong></div>
                    <div>Atas Nama: <strong>Dapur Ayam Geprek</strong></div>
                    <button type="button" class="btn btn-sm btn-outline-danger mt-2 no-print" data-copy-text="123456789012">
                        <i class="bi bi-copy me-1"></i> Salin Rekening
                    </button>
                    <div class="mt-2 text-danger fw-bold">
                        Nominal Transfer: Rp <span class="tabular-nums">{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if ($pesanan->pembayaran)
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Bukti Transfer yang Diunggah:</small>
                        <a href="{{ asset('storage/' . $pesanan->pembayaran->bukti_transfer) }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ asset('storage/' . $pesanan->pembayaran->bukti_transfer) }}"
                                 alt="Bukti transfer pesanan {{ $pesanan->id_pesanan }}" width="800" height="600"
                                 class="img-fluid rounded-3 border w-100" style="max-height: 240px; object-fit: cover; aspect-ratio: 4 / 3;">
                        </a>
                        <small class="text-muted d-block mt-1">
                            Diunggah pada: {{ \Carbon\Carbon::parse($pesanan->pembayaran->tanggal_bayar)->locale('id')->translatedFormat('d M Y, H:i') }}
                        </small>
                    </div>
                @endif

                @if ($pesanan->status_pesanan !== 'Dibatalkan' && (!$pesanan->pembayaran || $pesanan->pembayaran->status_verifikasi !== 'Terverifikasi'))
                    <form action="{{ route('pelanggan.pembayaran.upload', $pesanan->id_pesanan) }}" method="POST" enctype="multipart/form-data" class="no-print">
                        @csrf
                        <div class="mb-3">
                            <label for="bukti_transfer" class="form-label fw-semibold small">
                                {{ $pesanan->pembayaran ? 'Unggah Ulang Bukti Transfer' : 'Unggah Bukti Transfer' }} <span class="text-danger">*</span>
                            </label>
                            <input type="file" id="bukti_transfer" name="bukti_transfer" accept="image/jpeg,image/png,image/webp" data-image-preview="paymentProofPreview"
                                   class="form-control @error('bukti_transfer') is-invalid @enderror" required>
                            <img id="paymentProofPreview" class="d-none mt-3 rounded-3 border object-fit-cover w-100" src="" alt="Pratinjau bukti transfer" width="800" height="600" style="max-height: 220px; aspect-ratio: 4 / 3;">
                            <small class="text-muted">Format JPG/PNG/WEBP, maksimal 2 MB.</small>
                            @error('bukti_transfer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-semibold">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
