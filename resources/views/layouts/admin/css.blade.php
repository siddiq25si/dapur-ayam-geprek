<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f4f6f9;
        overflow-x: hidden;
    }
    .sidebar-admin {
        width: 260px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #1e293b;
        color: #fff;
        z-index: 1040;
        transition: all 0.3s ease;
    }
    .sidebar-admin .nav-link {
        color: #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.65rem 1rem;
        margin-bottom: 0.25rem;
        font-weight: 500;
    }
    .sidebar-admin .nav-link:hover,
    .sidebar-admin .nav-link.active {
        background-color: #dc3545;
        color: #fff;
    }
    .main-wrapper {
        margin-left: 260px;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
    }
    @media (max-width: 991.98px) {
        .sidebar-admin {
            left: -260px;
        }
        .sidebar-admin.show {
            left: 0;
        }
        .main-wrapper {
            margin-left: 0;
        }
    }
</style>