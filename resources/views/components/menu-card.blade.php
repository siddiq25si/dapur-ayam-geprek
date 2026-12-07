@props(['menu', 'bento' => false, 'featured' => false])

@php
    $tersedia = $menu->status_menu === 'Tersedia' && $menu->stok_porsi > 0;
    $statusTidakTersedia = $menu->stok_porsi <= 0 ? 'Stok Habis' : 'Tidak Tersedia';
@endphp

<div class="{{ $bento ? 'menu-bento-item' : 'col-md-6 col-lg-4' }} {{ $featured ? 'menu-bento-item--featured' : '' }}">
    <article class="card h-100 border menu-card {{ $featured ? 'menu-card--featured' : '' }}">
        <div class="menu-card-image position-relative bg-light">
            @if ($menu->foto)
                <img src="{{ asset('storage/' . $menu->foto) }}"
                     alt="Foto {{ $menu->nama_menu }}"
                     width="600" height="450"
                     class="w-100 h-100 object-fit-cover"
                     loading="lazy">
            @else
                <div class="menu-image-placeholder w-100 h-100 d-flex flex-column align-items-center justify-content-center" role="img" aria-label="Foto {{ $menu->nama_menu }} belum tersedia">
                    <i class="bi bi-egg-fried" aria-hidden="true"></i>
                    <span>Foto menu belum tersedia</span>
                </div>
            @endif

            <span class="badge category-badge position-absolute top-0 start-0 m-3">
                {{ $menu->kategori_menu }}
            </span>
            @unless ($tersedia)
                <span class="badge stock-badge position-absolute top-0 end-0 m-3">
                    {{ $statusTidakTersedia }}
                </span>
            @endunless
        </div>

        <div class="card-body d-flex flex-column p-4">
            <h3 class="h5 card-title fw-bold mb-2">{{ $menu->nama_menu }}</h3>
            <p class="card-text text-secondary small flex-grow-1 mb-3">
                {{ \Illuminate\Support\Str::limit($menu->deskripsi ?: 'Informasi menu belum ditambahkan.', 100) }}
            </p>

            <div class="menu-card-price mb-3 pt-3 border-top">
                <small class="text-secondary d-block">Harga per porsi</small>
                <span class="fs-5 fw-bold text-danger tabular-nums">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
            </div>

            @if ($tersedia)
                <form action="{{ route('keranjang.tambah', $menu->id_menu) }}" method="POST" class="d-flex flex-wrap gap-2 mt-auto align-items-end">
                    @csrf
                    <div class="menu-quantity">
                        <label for="menu-quantity-{{ $menu->id_menu }}" class="form-label small fw-semibold mb-1">Jumlah porsi</label>
                        <div class="qty-stepper" role="group" aria-label="Pilih jumlah porsi">
                            <button type="button" data-step="down" aria-label="Kurangi jumlah porsi">−</button>
                            <input type="number" id="menu-quantity-{{ $menu->id_menu }}" name="jumlah" value="1" min="1" max="{{ $menu->stok_porsi }}"
                                   data-quantity-input class="form-control" aria-label="Jumlah porsi">
                            <button type="button" data-step="up" aria-label="Tambah jumlah porsi">+</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger flex-grow-1 fw-semibold">
                        <i class="bi bi-cart-plus me-1" aria-hidden="true"></i> Tambah ke Keranjang
                    </button>
                </form>
            @else
                <button type="button" class="btn btn-outline-secondary w-100 mt-auto" disabled>
                    {{ $statusTidakTersedia }}
                </button>
            @endif
        </div>
    </article>
</div>
