@props(['menu'])

<div class="col-md-6 col-lg-4">
    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden menu-card">
        <div class="position-relative bg-light" style="height: 210px;">
            @if ($menu->foto)
                <img src="{{ asset('storage/' . $menu->foto) }}"
                     alt="{{ $menu->nama_menu }}"
                     class="w-100 h-100 object-fit-cover">
            @else
                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted bg-danger-subtle">
                    <i class="bi bi-egg-fried fs-1 text-danger"></i>
                    <small class="fw-semibold text-danger mt-1">Dapur Ayam Geprek</small>
                </div>
            @endif

            <span class="badge bg-dark position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                {{ $menu->kategori_menu }}
            </span>
        </div>

        <div class="card-body d-flex flex-column p-4">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <h5 class="card-title fw-bold mb-0 text-dark">{{ $menu->nama_menu }}</h5>
            </div>

            <p class="card-text text-muted small flex-grow-1 mb-3">
                {{ \Illuminate\Support\Str::limit($menu->deskripsi ?? 'Paket katering ayam geprek lezat dan higienis.', 95) }}
            </p>

            <div class="d-flex justify-content-between align-items-center mb-3 pt-2 border-top">
                <div>
                    <small class="text-muted d-block">Harga / Porsi</small>
                    <span class="fs-5 fw-bold text-danger">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                </div>
                <span class="badge {{ $menu->stok_porsi > 10 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark' }}">
                    Stok: {{ $menu->stok_porsi }} porsi
                </span>
            </div>

            @if ($menu->status_menu === 'Tersedia' && $menu->stok_porsi > 0)
                <form action="{{ route('keranjang.tambah', $menu->id_menu) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="number" name="jumlah" value="1" min="1" max="{{ $menu->stok_porsi }}"
                           class="form-control text-center" style="width: 75px;" aria-label="Jumlah porsi">
                    <button type="submit" class="btn btn-danger w-100 fw-semibold">
                        <i class="bi bi-cart-plus me-1"></i> Tambah
                    </button>
                </form>
            @else
                <button type="button" class="btn btn-secondary w-100" disabled>Stok Habis</button>
            @endif
        </div>
    </div>
</div>
