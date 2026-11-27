<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --admin-red: #c62828;
        --admin-ink: #20232b;
        --admin-muted: #747986;
        --admin-bg: #f5f6f8;
        --admin-ease: cubic-bezier(.2, .75, .25, 1);
    }
    html { scroll-behavior: smooth; }
    body {
        background-color: var(--admin-bg);
        color: var(--admin-ink);
        font-family: 'Plus Jakarta Sans', sans-serif;
        overflow-x: hidden;
    }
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
    }
</style>