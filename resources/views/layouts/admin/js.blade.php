<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('adminSidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const closeBtn = document.getElementById('closeSidebar');
    const backdrop = document.getElementById('adminSidebarBackdrop');

    const setSidebarOpen = (isOpen) => {
        if (!sidebar || !backdrop || !toggleBtn) return;

        sidebar.classList.toggle('show', isOpen);
        backdrop.classList.toggle('show', isOpen);
        toggleBtn.setAttribute('aria-expanded', String(isOpen));

        if (isOpen) {
            closeBtn?.focus();
        } else {
            toggleBtn.focus();
        }
    };

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            setSidebarOpen(!sidebar.classList.contains('show'));
        });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', () => setSidebarOpen(false));
    }
    if (backdrop) {
        backdrop.addEventListener('click', () => setSidebarOpen(false));
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar?.classList.contains('show')) {
            setSidebarOpen(false);
        }
    });
</script>
@include('layouts.partials.ui-scripts')