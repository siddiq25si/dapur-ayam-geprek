<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --admin-red: #c62828;
        --admin-ink: #20232b;
        --admin-muted: #747986;
        --admin-bg: #f6f7fb;
        --admin-ease: cubic-bezier(.2, .75, .25, 1);
    }
    html { scroll-behavior: smooth; }
    body {
        background-color: var(--admin-bg);
        color: var(--admin-ink);
        font-family: 'Inter', sans-serif;
        overflow-x: hidden;
    }
    h1, h2, h3, h4, h5, h6, .btn, .sidebar-admin .nav-link { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; }
    .tabular-nums { font-variant-numeric: tabular-nums; }
    ::selection { color: #7f1d1d; background: #ffe1d4; }
    * { scrollbar-width: thin; scrollbar-color: #cbd0dc transparent; }
    *::-webkit-scrollbar { width: 8px; height: 8px; }
    *::-webkit-scrollbar-thumb { border-radius: 99px; background: #cbd0dc; }
    *::-webkit-scrollbar-track { background: transparent; }
    .sidebar-admin {
        box-sizing: border-box;
        width: 260px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: linear-gradient(165deg, #202535, #151a25 75%);
        color: #fff;
        z-index: 1050;
        transition: transform .3s var(--admin-ease);
        overflow-y: auto;
    }
    .sidebar-admin .nav-link {
        color: #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.72rem 1rem;
        margin-bottom: 0.25rem;
        font-weight: 500;
        transition: color .2s ease, background-color .2s ease, transform .2s ease;
    }
    .sidebar-admin .nav-link:hover,
    .sidebar-admin .nav-link.active {
        background: linear-gradient(110deg, #c62828, #e34a32);
        color: #fff;
        transform: translateX(2px);
    }
    .sidebar-admin .nav-link i { display: inline-block; width: 1.5rem; }
    .main-wrapper {
        width: calc(100% - 260px);
        min-width: 0;
        margin-left: 260px;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        transition: margin .3s var(--admin-ease), width .3s var(--admin-ease);
    }
    .main-wrapper > main { min-width: 0; }
    .admin-topbar { z-index: 1020; min-height: 68px; backdrop-filter: blur(14px); }
    .admin-content { padding: clamp(1rem, 2.4vw, 2rem) !important; }
    .main-wrapper .card { border-radius: 1rem; box-shadow: 0 .35rem 1.25rem rgba(30, 38, 55, .045) !important; transition: transform .3s var(--admin-ease), box-shadow .3s var(--admin-ease); }
    .main-wrapper .card-header, .main-wrapper .card-footer { border-color: #eef0f3; }
    .main-wrapper .form-control, .main-wrapper .form-select { min-height: 44px; border-radius: .7rem; border-color: #e2e5eb; }
    .main-wrapper .form-control:focus, .main-wrapper .form-select:focus { border-color: #e89783; box-shadow: 0 0 0 .22rem rgba(198, 40, 40, .12); }
    .main-wrapper .btn { border-radius: .7rem; transition: transform .2s ease, box-shadow .2s ease; }
    .main-wrapper .btn:hover { transform: translateY(-1px); }
    .main-wrapper table { min-width: 680px; }
    .main-wrapper .table > :not(caption) > * > * { padding-top: .82rem; padding-bottom: .82rem; }
    .main-wrapper .table { font-variant-numeric: tabular-nums; }
    .main-wrapper .table thead th { color: #69707d; font-size: .75rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
    .main-wrapper .table-hover tbody tr { transition: background-color .2s ease; }
    .main-wrapper .table-hover tbody tr:hover { --bs-table-hover-bg: #fff8f5; }
    .admin-stat-card { border-top: 3px solid transparent !important; }
    .admin-stat-card:hover { transform: translateY(-4px); box-shadow: 0 .8rem 1.8rem rgba(30, 38, 55, .1) !important; }
    .row.g-3.mb-4 > div:nth-child(1) .admin-stat-card { border-top-color: #c62828 !important; }
    .row.g-3.mb-4 > div:nth-child(2) .admin-stat-card { border-top-color: #3478c8 !important; }
    .row.g-3.mb-4 > div:nth-child(3) .admin-stat-card { border-top-color: #efa627 !important; }
    .row.g-3.mb-4 > div:nth-child(4) .admin-stat-card { border-top-color: #27945e !important; }
    .admin-thumbnail { width: 3.75rem; height: 3.75rem; object-fit: cover; border-radius: .7rem; }
    .status-pill { display: inline-flex; align-items: center; gap: .4rem; border-radius: 999px; }
    .status-pill::before { content: ''; width: .42rem; height: .42rem; border-radius: 50%; background: currentColor; }
    .customer-avatar { display: inline-grid; flex: 0 0 2.25rem; width: 2.25rem; height: 2.25rem; place-items: center; border-radius: 50%; background: #fff0e8; color: #a82721; font-size: .76rem; font-weight: 800; }
    .preview-tile { height: 100%; overflow: hidden; border: 1px solid #e8e2dd; border-radius: .8rem; background: #fff; }
    .preview-tile img { display: block; width: 100%; height: 110px; object-fit: cover; }
    .preview-tile-caption { padding: .5rem; overflow-wrap: anywhere; color: #626672; font-size: .7rem; }
    .app-swal-popup { border-radius: 1.25rem !important; font-family: 'Inter', sans-serif; }
    .app-swal-popup .swal2-title { font-family: 'Plus Jakarta Sans', sans-serif; }
    .app-swal-popup .btn-danger { background: var(--admin-red); border-color: var(--admin-red); }
    .app-swal-popup .btn-danger:hover { background: #a91f1f; border-color: #a91f1f; }
    .swal2-timer-progress-bar { background: #f47721 !important; }
    .order-timeline { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); padding: 0; list-style: none; }
    .order-timeline-step { position: relative; display: flex; flex-direction: column; align-items: center; gap: .55rem; text-align: center; }
    .order-timeline-step:not(:last-child)::after { content: ''; position: absolute; z-index: 0; top: 1rem; left: calc(50% + 1rem); width: calc(100% - 2rem); height: 2px; background: #e6e2de; }
    .order-timeline-marker { z-index: 1; display: grid; width: 2rem; height: 2rem; place-items: center; border: 2px solid #e6e2de; border-radius: 50%; background: #fff; color: #858994; font-size: .75rem; font-weight: 700; }
    .order-timeline-label { max-width: 8rem; color: #858994; font-size: .7rem; font-weight: 600; line-height: 1.35; }
    .order-timeline-step.is-complete .order-timeline-marker, .order-timeline-step.is-current .order-timeline-marker { border-color: var(--admin-red); background: var(--admin-red); color: #fff; }
    .order-timeline-step.is-complete:not(:last-child)::after { background: var(--admin-red); }
    .order-timeline-step.is-current .order-timeline-label { color: var(--admin-red); }
    .order-cancelled { padding: .85rem 1rem; border-radius: .85rem; background: #fff0ef; color: #a61f1f; font-weight: 600; }
    @media print {
        body { background: #fff !important; color: #111 !important; font: 12pt 'Inter', sans-serif !important; }
        .sidebar-admin, .admin-topbar, .admin-footer, .sidebar-backdrop, .no-print, .btn, .alert { display: none !important; }
        .main-wrapper { width: 100% !important; margin: 0 !important; }
        .admin-content, .card, .card-body { width: 100% !important; margin: 0 !important; padding: .4rem !important; border: 0 !important; box-shadow: none !important; }
        .row { display: block !important; }
        .col-lg-8, .col-lg-4 { width: 100% !important; }
        .table-responsive { overflow: visible !important; }
        .main-wrapper table { min-width: 0 !important; }
    }
    .sidebar-backdrop { display: none; }
    @media (max-width: 991.98px) {
        .sidebar-admin {
            transform: translateX(-100%);
        }
        .sidebar-admin.show {
            transform: translateX(0);
        }
        .main-wrapper {
            width: 100%;
            margin-left: 0;
        }
        .sidebar-backdrop.show {
            display: block;
            position: fixed;
            z-index: 1040;
            inset: 0;
            background: rgba(15, 20, 30, .48);
            backdrop-filter: blur(2px);
        }
    }
    @media (max-width: 575.98px) {
        .admin-topbar { padding-inline: 1rem !important; }
        .admin-topbar .badge { max-width: 45vw; overflow: hidden; text-overflow: ellipsis; }
        .admin-content { padding: 1rem !important; }
        .order-timeline-label { font-size: .62rem; }
        .order-timeline-step:not(:last-child)::after { left: calc(50% + .85rem); width: calc(100% - 1.7rem); }
    }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
</style>