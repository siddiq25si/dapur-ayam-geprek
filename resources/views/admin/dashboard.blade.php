@extends('layouts.admin.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Ringkasan Operasional Dapur')

@section('content')
<!-- Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 admin-stat-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Katalog Menu</div>
                    <h2 class="h3 fw-bold mb-0 mt-1 tabular-nums">{{ $totalMenu }}</h2>
                </div>
                <div class="bg-danger-subtle text-danger-emphasis rounded-3 p-3 fs-4">
                    <i class="bi bi-book"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 admin-stat-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Pelanggan</div>
                    <h2 class="h3 fw-bold mb-0 mt-1 tabular-nums">{{ $totalPelanggan }}</h2>
                </div>
                <div class="bg-primary-subtle text-primary-emphasis rounded-3 p-3 fs-4">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 admin-stat-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Perlu Verifikasi Bayar</div>
                    <h2 class="h3 fw-bold mb-0 mt-1 text-warning-emphasis tabular-nums">{{ $menungguVerifikasi }}</h2>
                </div>
                <div class="bg-warning-subtle text-warning-emphasis rounded-3 p-3 fs-4">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 admin-stat-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Pendapatan Selesai</div>
                    <h2 class="h4 fw-bold mb-0 mt-1 text-success tabular-nums">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
                </div>
                <div class="bg-success-subtle text-success-emphasis rounded-3 p-3 fs-4">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Pesanan Terbaru -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0 fw-bold"><i class="bi bi-clock-history me-1 text-danger" aria-hidden="true"></i> 5 Pesanan Masuk Terbaru</h2>
        <span class="badge bg-secondary">Total Pesanan: {{ $totalPesanan }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Menu</th>
                        <th>Jadwal Antar</th>
                        <th>Total Harga</th>
                        <th>Status Dapur</th>
                        <th>Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesananTerbaru as $pesanan)
                        <tr>
                            <td class="ps-4 fw-semibold">#ORD-{{ $pesanan->id_pesanan }}</td>
                            <td>{{ $pesanan->pelanggan->user->nama ?? '-' }}</td>
                            <td>
                                @php($menuPesanan = $pesanan->detailPesanan->first()?->menu)
                                @if ($menuPesanan?->foto)
                                    <img src="{{ asset('storage/' . $menuPesanan->foto) }}"
                                         alt="Foto {{ $menuPesanan->nama_menu }}" width="48" height="48"
                                         class="admin-thumbnail">
                                @else
                                    <span class="admin-thumbnail-placeholder" aria-label="Foto menu tidak tersedia">
                                        <i class="bi bi-egg-fried" aria-hidden="true"></i>
                                    </span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($pesanan->tanggal_pengantaran)->locale('id')->translatedFormat('d M Y H:i') }}</td>
                            <td class="fw-semibold tabular-nums">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                            <td><x-status-badge :status="$pesanan->status_pesanan" /></td>
                            <td>
                                @if ($pesanan->pembayaran)
                                    <x-status-badge :status="$pesanan->pembayaran->status_verifikasi" />
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Belum Bayar</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada transaksi pesanan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection