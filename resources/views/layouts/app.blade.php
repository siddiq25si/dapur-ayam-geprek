<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dapur Ayam Geprek') - Katering Ayam Geprek</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-red: #c62828;
            --brand-deep: #7f1d1d;
            --brand-orange: #f47721;
            --ink: #20232b;
            --muted: #727783;
            --surface: #fff;
            --page: #faf9f7;
            --ease-out: cubic-bezier(.2, .75, .25, 1);
        }
        html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            background: var(--page);
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main { flex: 1; }
        img { max-width: 100%; }
        .min-vh-75 { min-height: 75vh; }
        .py-lg-6 { padding-top: 5.5rem !important; padding-bottom: 5.5rem !important; }
        .btn { transition: transform .25s var(--ease-out), box-shadow .25s var(--ease-out), background-color .25s ease, color .25s ease; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 .6rem 1.4rem rgba(32, 35, 43, .12); }
        .btn-danger { --bs-btn-bg: var(--brand-red); --bs-btn-border-color: var(--brand-red); --bs-btn-hover-bg: #a91f1f; --bs-btn-hover-border-color: #a91f1f; }
        .form-control, .form-select, .input-group-text { border-color: #e4e6eb; border-radius: .75rem; min-height: 46px; }
        .form-control:focus, .form-select:focus { border-color: #e89783; box-shadow: 0 0 0 .22rem rgba(198, 40, 40, .12); }
        .card, .feature-card, .order-step, .gallery-tile {
            transition: transform .35s var(--ease-out), box-shadow .35s var(--ease-out), border-color .35s ease;
        }
        .menu-card:hover, .feature-card:hover, .order-step:hover { transform: translateY(-6px); box-shadow: 0 1rem 2.5rem rgba(47, 31, 25, .12) !important; }
        .menu-card-image { aspect-ratio: 4 / 3; overflow: hidden; }
        .menu-card-image > img { transition: transform .6s var(--ease-out); }
        .menu-card:hover .menu-card-image > img { transform: scale(1.055); }
        .table > :not(caption) > * > * { padding-top: .9rem; padding-bottom: .9rem; }
        .empty-state { text-align: center; padding: 3.5rem 1.5rem; border: 1px dashed #ded9d3; border-radius: 1.25rem; background: #fff; }
        .empty-state > i { color: var(--brand-red); font-size: 2.7rem; }
        .public-navbar { background: rgba(255,255,255,.92); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-bottom: 1px solid rgba(32,35,43,.06); transition: box-shadow .25s ease, background-color .25s ease; }
        .public-navbar.is-scrolled { background: rgba(255,255,255,.97); box-shadow: 0 .6rem 1.5rem rgba(35,25,20,.08); }
        .brand-mark { width: 38px; height: 38px; background: linear-gradient(135deg, var(--brand-red), #ef762e); color: #fff; }
        .brand-name { letter-spacing: -.035em; }
        .public-navbar .nav-link { position: relative; color: #50535c; }
        .public-navbar .nav-link.active, .public-navbar .nav-link:hover { color: var(--brand-red); }
        .public-navbar .nav-link.active::after { content: ''; position: absolute; right: .5rem; bottom: .1rem; left: .5rem; height: 2px; border-radius: 5px; background: var(--brand-red); }
        .btn-cart { border: 1px solid #f1d9d4; color: var(--brand-red); border-radius: .75rem; font-weight: 700; }
        .btn-cart:hover { background: #fff3f0; color: var(--brand-deep); }
        .cart-count { display: inline-flex; min-width: 1.25rem; height: 1.25rem; align-items: center; justify-content: center; margin-left: .35rem; padding: 0 .3rem; border-radius: 99px; background: var(--brand-red); color: #fff; font-size: .68rem; font-weight: 800; vertical-align: middle; }
        .btn-user { padding: .25rem .55rem; border: 1px solid #ece8e4; border-radius: .8rem; color: var(--ink); }
        .btn-user small { font-size: .65rem; line-height: 1.2; }
        .btn-user strong { font-size: .8rem; }
        .user-avatar { display: grid; width: 2.25rem; height: 2.25rem; place-items: center; border-radius: 50%; background: #fff0e8; color: var(--brand-red); }
        .public-navbar .dropdown-item { padding: .55rem .7rem; }
        .site-footer { background: #191b20; }
        .footer-brand-mark { display: grid; width: 2rem; height: 2rem; place-items: center; border-radius: .65rem; background: linear-gradient(135deg, var(--brand-red), #ef762e); color: #fff; }
        .footer-copy { max-width: 430px; line-height: 1.8; }
        .footer-links a { color: rgba(255,255,255,.62); text-decoration: none; transition: color .2s ease; }
        .footer-links a:hover { color: #fff; }

        /* Landing page */
        .hero-section {
            position: relative; overflow: hidden; color: #fff;
            background: radial-gradient(circle at 80% 16%, rgba(255, 164, 67, .32), transparent 30%),
                radial-gradient(circle at 10% 100%, rgba(218, 48, 36, .44), transparent 38%),
                linear-gradient(120deg, #481414 0%, #7e1d1c 47%, #c93c25 100%);
        }
        .hero-section::before, .hero-section::after { content: ''; position: absolute; pointer-events: none; border: 1px solid rgba(255,255,255,.09); border-radius: 50%; }
        .hero-section::before { width: 580px; height: 580px; right: -200px; top: -250px; box-shadow: 0 0 0 42px rgba(255,255,255,.025), 0 0 0 84px rgba(255,255,255,.02); }
        .hero-section::after { width: 320px; height: 320px; left: -190px; bottom: -180px; }
        .hero-section .container { z-index: 1; }
        .hero-eyebrow { display: inline-flex; align-items: center; border: 1px solid rgba(255,255,255,.28); background: rgba(255,255,255,.1); border-radius: 99px; padding: .6rem 1rem; color: #fff4e8; font-size: .82rem; font-weight: 700; }
        .hero-section .display-3 { line-height: 1.09; letter-spacing: -.055em; }
        .hero-highlight { color: #ffd48a; }
        .text-white-75 { color: rgba(255,255,255,.78) !important; }
        .hero-promises { color: rgba(255,255,255,.88); font-size: .82rem; font-weight: 600; }
        .hero-promises i { color: #ffd48a; font-size: 1.05rem; }
        .hero-showcase { width: min(100%, 500px); position: relative; padding: 1.5rem 1.25rem; }
        .hero-image-frame { height: min(64vw, 510px); min-height: 330px; position: relative; overflow: hidden; border: 8px solid rgba(255,255,255,.18); border-radius: 2rem; background: linear-gradient(145deg, #f8b86a, #9d271c); box-shadow: 0 2rem 5rem rgba(21, 6, 6, .35); transform: rotate(2deg); }
        .hero-food-image { width: 100%; height: 100%; display: block; object-fit: cover; transition: transform .7s var(--ease-out); }
        .hero-showcase:hover .hero-food-image { transform: scale(1.055); }
        .hero-food-fallback { width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 1rem; color: #fff8eb; background: radial-gradient(circle at center, rgba(255,203,119,.85), transparent 30%), linear-gradient(145deg, #f28a36, #7d1719 75%); font-weight: 700; font-size: 1.1rem; }
        .hero-food-fallback > i { font-size: 8rem; filter: drop-shadow(0 1rem 1rem rgba(0,0,0,.2)); }
        .hero-fallback-glow { position: absolute; width: 55%; aspect-ratio: 1; border-radius: 50%; background: rgba(255,232,174,.22); filter: blur(25px); }
        .hero-image-shade { position: absolute; inset: 45% 0 0; background: linear-gradient(transparent, rgba(22,9,7,.82)); }
        .hero-image-caption { position: absolute; bottom: 1.5rem; left: 1.5rem; right: 1.5rem; }
        .hero-float-card { display: flex; align-items: center; gap: .75rem; position: absolute; z-index: 2; padding: .85rem 1rem; border: 1px solid rgba(255,255,255,.7); border-radius: 1rem; background: rgba(255,255,255,.94); color: var(--ink); box-shadow: 0 1rem 2rem rgba(27,10,7,.2); animation: float-soft 4.5s ease-in-out infinite; }
        .hero-float-card > i { display: grid; place-items: center; width: 2.6rem; height: 2.6rem; border-radius: .8rem; background: #fff0e8; color: var(--brand-red); font-size: 1.25rem; }
        .hero-float-card span { display: flex; flex-direction: column; line-height: 1.35; }
        .hero-float-card small { color: var(--muted); font-size: .72rem; }
        .hero-float-top { top: 3rem; left: -1.5rem; }
        .hero-float-bottom { right: -.5rem; bottom: 3rem; animation-delay: -2s; }
        .hero-decor { position: absolute; border-radius: 50%; background: #ffc96e; opacity: .8; }
        .hero-decor-one { width: 12px; height: 12px; top: 8%; right: 8%; }
        .hero-decor-two { width: 7px; height: 7px; bottom: 11%; left: 6%; }
        @keyframes float-soft { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-9px); } }
        .section-heading { max-width: 720px; margin-inline: auto; }
        .section-kicker { display: block; margin-bottom: .6rem; color: var(--brand-red); font-size: .76rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .section-title { margin-bottom: .75rem; font-size: clamp(1.75rem, 3vw, 2.5rem); font-weight: 800; letter-spacing: -.04em; }
        .feature-card { height: 100%; padding: 1.6rem; border: 1px solid #f0ece8; border-radius: 1.25rem; background: #fff; }
        .feature-icon { display: grid; place-items: center; width: 3.25rem; height: 3.25rem; margin-bottom: 1.2rem; border-radius: 1rem; background: #fff0e8; color: var(--brand-red); font-size: 1.4rem; }
        .favorites-section, .gallery-section { background: #f3f0ec; }
        .order-step { height: 100%; min-height: 190px; position: relative; padding: 1.5rem; border: 1px solid #eee9e4; border-radius: 1.2rem; background: #fff; }
        .order-step > i { color: var(--brand-red); font-size: 1.8rem; }
        .step-number { position: absolute; top: 1rem; right: 1rem; color: #e8e4df; font-size: 1.5rem; font-weight: 800; }
        .gallery-tile { width: 100%; aspect-ratio: 4 / 3; position: relative; display: block; padding: 0; overflow: hidden; border: 0; border-radius: 1rem; background: #e8e2dc; text-align: left; }
        .gallery-tile img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s var(--ease-out); }
        .gallery-tile:hover img, .gallery-tile:focus-visible img { transform: scale(1.07); }
        .gallery-overlay { position: absolute; inset: 35% 0 0; display: flex; flex-direction: column; justify-content: end; gap: .2rem; padding: 1rem; color: #fff; background: linear-gradient(transparent, rgba(0,0,0,.75)); opacity: 0; transition: opacity .3s ease; }
        .gallery-tile:hover .gallery-overlay, .gallery-tile:focus-visible .gallery-overlay { opacity: 1; }

        /* Scroll reveal is enabled only after JavaScript initializes. */
        .has-reveal [data-reveal] { opacity: 0; transform: translateY(18px); transition: opacity .65s var(--ease-out), transform .65s var(--ease-out); }
        .has-reveal [data-reveal].is-visible { opacity: 1; transform: none; }
        @media (max-width: 767.98px) {
            .min-vh-75 { min-height: auto; }
            .hero-section .display-3 { font-size: clamp(2.4rem, 11vw, 3.5rem); }
            .hero-showcase { padding: 1rem .75rem; }
            .hero-image-frame { min-height: 290px; border-width: 5px; border-radius: 1.5rem; }
            .hero-float-top { left: -.2rem; top: 2rem; }
            .hero-float-bottom { right: -.25rem; bottom: 2rem; }
            .hero-float-card { padding: .65rem .75rem; }
            .gallery-overlay { opacity: 1; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .has-reveal [data-reveal] { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>
    @include('layouts.partials.navbar')

    <main>
        @if (session('success') || session('error') || $errors->any())
            <div class="container pt-3">
                <x-alert />
            </div>
        @endif

        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const revealItems = document.querySelectorAll('[data-reveal]');
            if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                document.documentElement.classList.add('has-reveal');
                const observer = new IntersectionObserver((entries, currentObserver) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            currentObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                revealItems.forEach((item) => observer.observe(item));
            }

            const navbar = document.querySelector('.public-navbar');
            if (navbar) {
                const updateNavbar = () => navbar.classList.toggle('is-scrolled', window.scrollY > 12);
                updateNavbar();
                window.addEventListener('scroll', updateNavbar, { passive: true });
            }

            const lightbox = document.getElementById('galleryLightbox');
            if (lightbox) {
                document.querySelectorAll('[data-gallery-image]').forEach((trigger) => {
                    trigger.addEventListener('click', () => {
                        const image = document.getElementById('galleryLightboxImage');
                        const title = document.getElementById('galleryLightboxTitle');
                        image.src = trigger.dataset.galleryImage;
                        image.alt = trigger.dataset.galleryTitle;
                        title.textContent = trigger.dataset.galleryTitle;
                    });
                });
            }

            document.querySelectorAll('[data-confirm]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
                });
            });
        })();
    </script>
</body>
</html>