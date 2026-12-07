<header class="admin-topbar bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center sticky-top">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-secondary d-lg-none" id="toggleSidebar" type="button" aria-label="Buka navigasi admin" aria-controls="adminSidebar" aria-expanded="false">
            <i class="bi bi-list fs-5" aria-hidden="true"></i>
        </button>
        <h1 class="h5 mb-0 fw-bold text-dark">@yield('page-title', 'Dashboard')</h1>
    </div>

    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle px-3 py-2">
            <i class="bi bi-shield-lock-fill me-1" aria-hidden="true"></i> {{ Auth::guard('admin')->user()->nama }}
        </span>
    </div>
</header>