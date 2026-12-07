@extends('layouts.admin.app')

@section('title', 'Detail Pesanan #' . $pesanan->id_pesanan)
@section('page-title', 'Detail Pesanan #' . $pesanan->id_pesanan)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary btn-sm no-print">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pesanan
    </a>
    <button type="button" class="btn btn-outline-dark btn-sm ms-2 no-print" onclick="window.print()" aria-label="Cetak nota pesanan">
        <i class="bi bi-printer me-1"></i> Cetak Nota
    </button>
</div>

<div class="row g-4">
    <div class="col-12 d-none d-print-block">
        <h1 class="h3 fw-bold">Dapur Ayam Geprek</h1>
        <p class="mb-1">Nota Pesanan #{{ $pesanan->id_pesanan }} · {{ \Carbon\Carbon::parse($pesanan->tanggal_pengantaran)->locale('id')->translatedFormat('d M Y, H:i') }} WIB</p>
        <hr>
    </div>
    <div class="col-12">
        <x-order-timeline :status="$pesanan->status_pesanan" />
    </div>
    {{-- Kolom Kiri: Info Pesanan & Rincian Item --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Informasi Pengantaran</h2>
                <x-status-badge :status="$pesanan->status_pesanan" />
            </div>
            <div class="card-body">
                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <div class="text-muted">Nama Pelanggan</div>
                        <div class="fw-semibold fs-6">{{ $pesanan->pelanggan->user->nama ?? '-' }}</div>
                        <div class="text-muted">{{ $pesanan->pelanggan->no_hp ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Jadwal Pengantaran</div>
                        <div class="fw-semibold fs-6">{{ \Carbon\Carbon::parse($pesanan->tanggal_pengantaran)->locale('id')->translatedFormat('d M Y, H:i') }} WIB</div>
                        <div class="text-muted">Dipesan: {{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->locale('id')->translatedFormat('d M Y, H:i') }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted">Alamat Pengantaran</div>
                        <div class="fw-semibold">{{ $pesanan->alamat_pengantaran }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Rincian Menu Dipesan</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Menu</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->detailPesanan as $detail)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $detail->menu->nama_menu ?? 'Menu Dihapus' }}</td>
                                    <td class="text-center">{{ $detail->jumlah }} porsi</td>
                                    <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="text-end pe-4 fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total Pembayaran</th>
                                <th class="text-end pe-4 text-danger fs-6">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Update Status & Verifikasi Bukti Transfer --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4 no-print">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Update Status Pesanan</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pesanan.update-status', $pesanan->id_pesanan) }}" method="POST" data-confirm-cancel>
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="orderStatus" class="form-label small fw-semibold">Status Produksi / Pengiriman</label>
                        <select id="orderStatus" name="status_pesanan" class="form-select">
                            @foreach (['Menunggu Konfirmasi', 'Sedang Dimasak', 'Dalam Pengiriman', 'Selesai', 'Dibatalkan'] as $st)
                                <option value="{{ $st }}" {{ $pesanan->status_pesanan === $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Status
                    </button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm no-print">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Bukti Pembayaran</h2>
                @if ($pesanan->pembayaran)
                    <x-status-badge :status="$pesanan->pembayaran->status_verifikasi" />
                @endif
            </div>
            <div class="card-body">
                @if ($pesanan->pembayaran)
                    <div class="small mb-2">
                        <span class="text-muted">Nominal Transfer:</span>
                        <strong class="text-dark">Rp {{ number_format($pesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</strong>
                    </div>
                    <div class="small mb-3">
                        <span class="text-muted">Waktu Unggah:</span>
                        <span>{{ \Carbon\Carbon::parse($pesanan->pembayaran->tanggal_bayar)->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                    </div>

                    <button type="button" class="btn p-0 border-0 bg-transparent d-block mb-3 w-100 no-print" data-bs-toggle="modal" data-bs-target="#paymentProofModal" aria-label="Perbesar bukti pembayaran">
                        <img src="{{ asset('storage/' . $pesanan->pembayaran->bukti_transfer) }}"
                             alt="Bukti transfer pesanan {{ $pesanan->id_pesanan }}" width="800" height="600"
                             class="img-fluid rounded border w-100" style="max-height: 260px; object-fit: cover; aspect-ratio: 4 / 3;">
                    </button>

                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.pembayaran.verifikasi', $pesanan->pembayaran->id_pembayaran) }}" method="POST" class="w-50" data-confirm="Terima bukti pembayaran ini?">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status_verifikasi" value="Terverifikasi">
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="bi bi-check-lg me-1"></i> Terima
                            </button>
                        </form>
                        <form action="{{ route('admin.pembayaran.verifikasi', $pesanan->pembayaran->id_pembayaran) }}" method="POST" class="w-50" data-confirm="Tolak bukti pembayaran ini?">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status_verifikasi" value="Ditolak">
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-x-lg me-1"></i> Tolak
                            </button>
                        </form>
                    </div>
                @else
                    <div class="text-center text-muted py-4 small">
                        <i class="bi bi-receipt fs-3 d-block mb-1"></i>
                        Pelanggan belum mengunggah bukti transfer.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($pesanan->pembayaran)
    <div class="modal fade no-print" id="paymentProofModal" tabindex="-1" aria-labelledby="paymentProofModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 overflow-hidden">
                <div class="modal-header">
                    <h2 class="modal-title fs-6 fw-bold" id="paymentProofModalTitle">Pratinjau Bukti Pembayaran</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center bg-light">
                    <img src="{{ asset('storage/' . $pesanan->pembayaran->bukti_transfer) }}" alt="Bukti pembayaran pesanan {{ $pesanan->id_pesanan }}" width="1200" height="900" class="img-fluid rounded-3">
                </div>
                <div class="modal-footer">
                    <a href="{{ asset('storage/' . $pesanan->pembayaran->bukti_transfer) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-danger">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka di Tab Baru
                    </a>
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
