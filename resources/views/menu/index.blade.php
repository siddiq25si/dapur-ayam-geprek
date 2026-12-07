@extends('layouts.app')

@section('title', 'Katalog Menu')

@section('content')
<div class="container py-4">
    <header class="catalog-page-header">
        <span class="section-kicker">Dapur Ayam Geprek</span>
        <h1 class="mb-2">Katalog Menu Katering</h1>
        <p class="mb-0">Pilih paket ayam geprek, lauk tambahan, dan minuman segar sesuai kebutuhan acara Anda.</p>
    </header>

    <div class="card catalog-filter-card rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('menu.katalog') }}" method="GET" class="row g-2 align-items-center mb-3">
                @if (request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <div class="col-md-9">
                    <label for="menuSearch" class="form-label fw-semibold">Cari menu</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted" aria-hidden="true"><i class="bi bi-search"></i></span>
                        <input type="text" id="menuSearch" name="search" class="form-control"
                               placeholder="Cari nama menu atau deskripsi..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-danger w-100 fw-semibold">Cari Menu</button>
                    @if (request('search') || request('kategori'))
                        <a href="{{ route('menu.katalog') }}" class="btn btn-outline-secondary" aria-label="Hapus pencarian dan filter">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </form>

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

    <h2 class="h4 mb-3">Pilihan menu</h2>
    <div class="row g-4">
        @forelse ($menus as $item)
            <x-menu-card :menu="$item" />
        @empty
            <div class="col-12">
                <div class="catalog-empty py-5 text-center text-muted">
                    <i class="bi bi-search fs-1 mb-2"></i>
                    <p class="mb-2">Menu yang Anda cari tidak ditemukan.</p>
                    <div>
                        <a href="{{ route('menu.katalog') }}" class="btn btn-danger">Tampilkan Semua Menu</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($menus->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $menus->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
