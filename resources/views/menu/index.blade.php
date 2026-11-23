@extends('layouts.app')

@section('title', 'Katalog Menu')

@section('content')
<div class="container py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Katalog Menu Katering</h2>
        <p class="text-muted">Pilih paket ayam geprek, lauk tambahan, dan minuman segar sesuai kebutuhan acara Anda.</p>
    </div>

    <!-- Search & Filter Kategori -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('menu.katalog') }}" method="GET" class="row g-2 align-items-center mb-3">
                @if (request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Cari nama menu atau deskripsi..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-danger w-100 fw-semibold">Cari Menu</button>
                    @if (request('search') || request('kategori'))
                        <a href="{{ route('menu.katalog') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Tombol Filter Kategori Cepat -->
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('menu.katalog', request()->only('search')) }}"
                   class="btn btn-sm rounded-pill px-3 {{ !request('kategori') ? 'btn-dark' : 'btn-outline-dark' }}">
                    Semua Kategori
                </a>
                @foreach ($kategoriList as $kat)
                    <a href="{{ route('menu.katalog', array_merge(request()->only('search'), ['kategori' => $kat])) }}"
                       class="btn btn-sm rounded-pill px-3 {{ request('kategori') === $kat ? 'btn-danger' : 'btn-outline-danger' }}">
                        {{ $kat }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Grid Kartu Menu -->
    <div class="row g-4">
        @forelse ($menus as $item)
            <x-menu-card :menu="$item" />
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 py-5 text-center text-muted">
                    <i class="bi bi-search fs-1 mb-2"></i>
                    <p class="mb-2">Menu yang Anda cari tidak ditemukan.</p>
                    <div>
                        <a href="{{ route('menu.katalog') }}" class="btn btn-sm btn-danger">Tampilkan Semua Menu</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($menus->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $menus->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
