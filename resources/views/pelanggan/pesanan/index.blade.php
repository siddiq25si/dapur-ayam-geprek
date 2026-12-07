@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">Riwayat Pesanan Saya</h1>
            <p class="text-muted small mb-0">Pantau status verifikasi pembayaran dan proses pengantaran pesanan katering Anda.</p>
        </div>
        <a href="{{ route('menu.katalog') }}" class="btn btn-danger">
            <i class="bi bi-plus-circle me-1"></i> Pesan Menu Lagi
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Pesanan</th>
                        <th>Jadwal Pengantaran</th>
                        <th>Ringkasan Menu</th>
                        <th>Total Bayar</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanans as $item)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">#{{ $item->id_pesanan }}</td>
                            <td>
                                <div class="fw-semibold">{{ \Carbon\Carbon::parse($item->tanggal_pengantaran)->locale('id')->translatedFormat('d M Y, H:i') }}</div>
                                <small class="text-muted">Dipesan: {{ \Carbon\Carbon::parse($item->tanggal_pesan)->locale('id')->translatedFormat('d M Y') }}</small>
                            </td>
                            <td>
                                @foreach ($item->detailPesanan->take(2) as $detail)
                                    <div class="small">
                                        {{ $detail->menu->nama_menu ?? 'Menu' }} <span class="text-muted">({{ $detail->jumlah }}x)</span>
                                    </div>
                                @endforeach
                                @if ($item->detailPesanan->count() > 2)
                                    <small class="text-danger">+{{ $item->detailPesanan->count() - 2 }} menu lainnya</small>
                                @endif
                            </td>
                            <td class="fw-bold text-danger tabular-nums">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if ($item->pembayaran)
                                    <x-status-badge :status="$item->pembayaran->status_verifikasi" />
                                @else
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Belum Upload Bukti</span>
                                @endif
                            </td>
                            <td>
                                <x-status-badge :status="$item->status_pesanan" />
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('pelanggan.pesanan.show', $item->id_pesanan) }}" class="btn btn-sm btn-outline-danger fw-semibold">
                                    Detail & Bayar <i class="bi bi-chevron-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-3">
                                <div class="empty-state">
                                    <i class="bi bi-bag-x"></i>
                                    <h3 class="h5 fw-bold mt-3">Belum ada riwayat pesanan</h3>
                                    <p class="text-secondary">Pesanan katering Anda akan muncul di sini setelah checkout.</p>
                                    <a href="{{ route('menu.katalog') }}" class="btn btn-danger rounded-pill px-4">Jelajahi Menu</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($pesanans, 'hasPages') && $pesanans->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $pesanans->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
