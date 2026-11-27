<!-- Galeri Dokumentasi Katering -->
<section class="container py-5">
    <div class="text-center mb-4">
        <span class="text-danger fw-bold small text-uppercase">Portofolio & Acara</span>
        <h2 class="fw-bold mb-1">Galeri Dokumentasi Katering</h2>
        <p class="text-muted">Dokumentasi pesanan nasi kotak, tumpeng mini, dan acara katering Dapur Ayam Geprek.</p>
    </div>

    @if ($galeris->count() > 0)
        <div class="row g-4">
            @foreach ($galeris as $item)
                <div class="col-sm-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 menu-card">
                        <div class="bg-light" style="height: 220px;">
                            <img src="{{ asset('storage/' . $item->file_foto) }}"
                                 alt="{{ $item->judul_foto }}"
                                 class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="card-body py-3 px-4 bg-white">
                            <h6 class="fw-bold mb-1 text-dark">{{ $item->judul_foto }}</h6>
                            <small class="text-muted">
                                <i class="bi bi-calendar-check me-1 text-danger"></i>
                                Diunggah {{ $item->created_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 py-5 text-center text-muted">
            <i class="bi bi-images fs-1 mb-2"></i>
            <p class="mb-0">Belum ada foto dokumentasi katering yang ditampilkan.</p>
        </div>
    @endif
</section>