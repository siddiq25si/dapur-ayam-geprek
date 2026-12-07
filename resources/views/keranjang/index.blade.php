@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">Keranjang Belanja</h1>
            <p class="text-muted small mb-0">Periksa kembali daftar menu dan jumlah porsi sebelum melakukan checkout.</p>
        </div>
        <a href="{{ route('menu.katalog') }}" class="btn btn-outline-secondary align-self-start">
            <i class="bi bi-arrow-left me-1"></i> Lanjut Belanja
        </a>
    </div>

    @if (count($keranjang) > 0)
        <div class="row g-4">
            <!-- Tabel Item Keranjang -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Menu</th>
                                    <th>Harga</th>
                                    <th width="160">Jumlah Porsi</th>
                                    <th>Subtotal</th>
                                    <th class="text-end pe-4">Hapus</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($keranjang as $id => $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                @if (!empty($item['foto']))
                                                    <img src="{{ asset('storage/' . $item['foto']) }}"
                                                         alt="{{ $item['nama_menu'] }}"
                                                         width="56" height="56" class="rounded border object-fit-cover"
                                                         style="width: 56px; height: 56px;">
                                                @else
                                                    <div class="rounded border bg-danger-subtle text-danger d-flex align-items-center justify-content-center"
                                                         style="width: 56px; height: 56px;">
                                                        <i class="bi bi-egg-fried fs-4"></i>
                                                    </div>
                                                @endif
                                                <div class="fw-semibold text-dark">{{ $item['nama_menu'] }}</div>
                                            </div>
                                        </td>
                                        <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('keranjang.update', $id) }}" method="POST" class="d-flex gap-2 align-items-center">
                                                @csrf
                                                @method('PATCH')
                                                <div class="qty-stepper" aria-label="Pilih jumlah porsi">
                                                    <button type="button" data-step="down" aria-label="Kurangi jumlah porsi">−</button>
                                                    <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1"
                                                           data-quantity-input class="form-control form-control-sm" aria-label="Jumlah porsi">
                                                    <button type="button" data-step="up" aria-label="Tambah jumlah porsi">+</button>
                                                </div>
                                                <button type="submit" class="btn btn-sm btn-outline-dark" aria-label="Simpan jumlah {{ $item['nama_menu'] }}">
                                                    <i class="bi bi-check-lg" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="fw-bold text-danger">
                                            Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-end pe-4">
                                            <form action="{{ route('keranjang.hapus', $id) }}" method="POST" data-confirm="Hapus {{ $item['nama_menu'] }} dari keranjang?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $item['nama_menu'] }} dari keranjang">
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Pesanan -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-summary">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Jenis Menu</span>
                        <span class="fw-semibold">{{ count($keranjang) }} item</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total Porsi</span>
                        <span class="fw-semibold">{{ array_sum(array_column($keranjang, 'jumlah')) }} porsi</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold fs-6">Total Pembayaran</span>
                        <span class="fw-bold fs-4 text-danger tabular-nums">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn btn-danger btn-lg w-100 fw-bold">
                        Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    @unless (Auth::guard('pelanggan')->check())
                        <small class="text-muted text-center d-block mt-2">
                            Anda akan diminta masuk sebagai pelanggan sebelum menyelesaikan checkout.
                        </small>
                    @endguest
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 py-5 text-center">
            <div class="card-body">
                <i class="bi bi-cart-x text-muted" style="font-size: 3.5rem;"></i>
                <h5 class="fw-bold mt-3">Keranjang Belanja Masih Kosong</h5>
                <p class="text-muted mb-4">Silakan pilih paket katering favorit Anda terlebih dahulu di katalog menu.</p>
                <a href="{{ route('menu.katalog') }}" class="btn btn-danger px-4">
                    <i class="bi bi-grid-fill me-1"></i> Jelajahi Katalog Menu
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
