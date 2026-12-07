<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dapur Ayam Geprek') - Katering Ayam Geprek</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-red: #B91C1C;
            --brand-deep: #991B1B;
            --brand-orange: #D97706;
            --ink: #1C1917;
            --muted: #57534E;
            --surface: #FFFFFF;
            --page: #FFFBF7;
            --ease-out: cubic-bezier(.2, .75, .25, 1);
        }
        html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
        body {
            font-family: 'Inter', sans-serif;
            color: var(--ink);
            background: var(--page);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5, h6, .btn, .navbar-brand { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        ::selection { color: #7f1d1d; background: #ffe1d4; }
        * { scrollbar-width: thin; scrollbar-color: #d7b8a9 transparent; }
        *::-webkit-scrollbar { width: 8px; height: 8px; }
        *::-webkit-scrollbar-thumb { border-radius: 99px; background: #d7b8a9; }
        *::-webkit-scrollbar-track { background: transparent; }
        main { flex: 1; }
        img { max-width: 100%; }
        .min-vh-75 { min-height: 75vh; }
        .py-lg-6 { padding-top: 5.5rem !important; padding-bottom: 5.5rem !important; }
        .btn { transition: transform .25s var(--ease-out), box-shadow .25s var(--ease-out), background-color .25s ease, color .25s ease; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 .6rem 1.4rem rgba(32, 35, 43, .12); }
        .btn-danger { --bs-btn-bg: var(--brand-red); --bs-btn-border-color: var(--brand-red); --bs-btn-hover-bg: var(--brand-deep); --bs-btn-hover-border-color: var(--brand-deep); }
        .form-control, .form-select, .input-group-text { border-color: #F1E8DF; border-radius: .65rem; min-height: 46px; }
        .form-control:focus, .form-select:focus { border-color: #D97706; box-shadow: 0 0 0 .22rem rgba(217, 119, 6, .16); }
        .card, .feature-card, .order-step, .gallery-tile {
            transition: transform .35s var(--ease-out), box-shadow .35s var(--ease-out), border-color .35s ease;
        }
        .menu-card:hover, .feature-card:hover, .order-step:hover { transform: translateY(-6px); box-shadow: 0 1rem 2.5rem rgba(47, 31, 25, .12) !important; }
        .menu-card-image { aspect-ratio: 4 / 3; overflow: hidden; }
        .menu-card-image > img { transition: transform .6s var(--ease-out); }
        .menu-card:hover .menu-card-image > img { transform: scale(1.055); }
        .table { font-variant-numeric: tabular-nums; }
        .table > :not(caption) > * > * { padding-top: .9rem; padding-bottom: .9rem; }
        .empty-state { text-align: center; padding: 3.5rem 1.5rem; border: 1px dashed #ded9d3; border-radius: 1.25rem; background: #fff; }
        .empty-state > i { color: var(--brand-red); font-size: 2.7rem; }
        .public-navbar { background: rgba(255,251,247,.92); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid #F1E8DF; transition: box-shadow .25s ease, background-color .25s ease; }
        .public-navbar.is-scrolled { background: rgba(255,251,247,.97); box-shadow: 0 .35rem 1rem rgba(41,25,18,.08); }
        .brand-mark { width: 38px; height: 38px; background: var(--brand-red); color: #fff; }
        .brand-name { letter-spacing: -.035em; }
        .public-navbar .nav-link { position: relative; color: #50535c; }
        .public-navbar .navbar-brand { color: var(--brand-red); }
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
        .site-footer { background: #29231f; }
        .footer-brand-mark { display: grid; width: 2rem; height: 2rem; place-items: center; border-radius: .65rem; background: var(--brand-red); color: #fff; }
        .footer-copy { max-width: 430px; line-height: 1.8; }
        .footer-links a { color: rgba(255,255,255,.62); text-decoration: none; transition: color .2s ease; }
        .footer-links a:hover { color: #fff; }
        #readingProgress { position: fixed; z-index: 1200; top: 0; left: 0; width: 100%; height: 3px; transform: scaleX(0); transform-origin: left center; background: var(--brand-red); pointer-events: none; }
        .floating-action { position: fixed; z-index: 1030; right: 1.25rem; bottom: 1.25rem; display: grid; width: 3.25rem; height: 3.25rem; place-items: center; border: 0; border-radius: 50%; color: #fff; box-shadow: 0 .75rem 1.8rem rgba(20,30,20,.24); }
        .floating-whatsapp { right: 1.25rem; bottom: 1.25rem; background: #19a85a; text-decoration: none; font-size: 1.65rem; }
        .floating-whatsapp::before { content: none; }
        .floating-whatsapp::after { content: attr(data-tooltip); position: absolute; right: calc(100% + .8rem); padding: .5rem .75rem; border-radius: .65rem; background: #20232b; color: #fff; font: 600 .75rem 'Inter',sans-serif; white-space: nowrap; opacity: 0; transform: translateX(5px); transition: opacity .2s ease, transform .2s ease; pointer-events: none; }
        .floating-whatsapp:hover::after, .floating-whatsapp:focus-visible::after { opacity: 1; transform: none; }
        .back-to-top { right: 1.25rem; bottom: 5.2rem; background: #fff; color: var(--brand-red); opacity: 0; visibility: hidden; transform: translateY(8px); transition: opacity .2s ease, visibility .2s ease, transform .2s ease; }
        .back-to-top.is-visible { opacity: 1; visibility: visible; transform: none; }
        .qty-stepper { display: inline-flex; align-items: center; gap: .25rem; padding: .2rem; border: 1px solid #e8e2dd; border-radius: .7rem; background: #fff; }
        .qty-stepper button { width: 2.75rem; height: 2.75rem; border: 0; border-radius: .5rem; background: #fff1eb; color: var(--brand-red); transition: background .18s ease; }
        .qty-stepper button:active { transform: scale(.9); background: #ffe2d6; }
        .qty-stepper input { width: 2.4rem; min-height: 2rem; padding: 0; border: 0; text-align: center; font-weight: 700; font-variant-numeric: tabular-nums; }
        .qty-stepper input:focus { box-shadow: none; }
        .qty-stepper input::-webkit-inner-spin-button, .qty-stepper input::-webkit-outer-spin-button { appearance: none; margin: 0; }
        .qty-stepper input { -moz-appearance: textfield; }
        .sticky-summary { position: sticky; top: 90px; }
        .app-swal-popup { border-radius: 1.25rem !important; font-family: 'Inter', sans-serif; }
        .app-swal-popup .swal2-title { font-family: 'Plus Jakarta Sans', sans-serif; }
        .swal2-timer-progress-bar { background: var(--brand-orange) !important; }
        .order-timeline { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); padding: 0; list-style: none; }
        .order-timeline-step { position: relative; display: flex; flex-direction: column; align-items: center; gap: .55rem; text-align: center; }
        .order-timeline-step:not(:last-child)::after { content: ''; position: absolute; z-index: 0; top: 1rem; left: calc(50% + 1rem); width: calc(100% - 2rem); height: 2px; background: #e6e2de; }
        .order-timeline-marker { z-index: 1; display: grid; width: 2rem; height: 2rem; place-items: center; border: 2px solid #e6e2de; border-radius: 50%; background: #fff; color: #57534E; font-size: .75rem; font-weight: 700; }
        .order-timeline-label { max-width: 8rem; color: #57534E; font-size: .7rem; font-weight: 600; line-height: 1.35; }
        .order-timeline-step.is-complete .order-timeline-marker, .order-timeline-step.is-current .order-timeline-marker { border-color: var(--brand-red); background: var(--brand-red); color: #fff; }
        .order-timeline-step.is-complete:not(:last-child)::after { background: var(--brand-red); }
        .order-timeline-step.is-current .order-timeline-label { color: var(--brand-red); }
        .order-cancelled { padding: .85rem 1rem; border-radius: .85rem; background: #fff0ef; color: #a61f1f; font-weight: 600; }
        .gallery-lightbox-image { max-height: 72vh; transform: scale(1); transition: transform .28s var(--ease-out), opacity .28s ease; }
        .gallery-lightbox-image.is-zooming { transform: scale(.96); opacity: .65; }
        .gallery-lightbox-nav { position: absolute; z-index: 2; top: 50%; transform: translateY(-50%); }
        .gallery-lightbox-prev { left: .75rem; }
        .gallery-lightbox-next { right: .75rem; }
        .preview-tile { height: 100%; overflow: hidden; border: 1px solid #e8e2dd; border-radius: .8rem; background: #fff; }
        .preview-tile img { display: block; width: 100%; height: 110px; object-fit: cover; }
        .preview-tile-caption { padding: .5rem; overflow-wrap: anywhere; color: #626672; font-size: .7rem; }
        .status-pill { display: inline-flex; align-items: center; gap: .4rem; border-radius: 999px; }
        .status-pill::before { content: ''; width: .42rem; height: .42rem; border-radius: 50%; background: currentColor; }
        .customer-avatar { display: inline-grid; flex: 0 0 2.25rem; width: 2.25rem; height: 2.25rem; place-items: center; border-radius: 50%; background: #fff0e8; color: #a82721; font-size: .76rem; font-weight: 800; }
        @media print {
            body { background: #fff !important; color: #111 !important; font: 12pt 'Inter', sans-serif !important; }
            nav, footer, .site-footer, .floating-action, #readingProgress, .no-print, .btn, .alert { display: none !important; }
            main, .container, .card, .card-body { width: 100% !important; max-width: none !important; margin: 0 !important; padding: .4rem !important; border: 0 !important; box-shadow: none !important; }
            .row { display: block !important; }
            .col-lg-7, .col-lg-5 { width: 100% !important; }
            .table-responsive { overflow: visible !important; }
            .table { min-width: 0 !important; }
            a { color: #111 !important; text-decoration: none !important; }
        }

        /* Landing page */
        .hero-section { position: relative; color: #fff; background: var(--brand-red); }
        .hero-section::before, .hero-section::after { display: none; }
        .hero-section::before, .hero-section::after { content: ''; position: absolute; pointer-events: none; border: 1px solid rgba(255,255,255,.09); border-radius: 50%; }
        .hero-section::before { width: 580px; height: 580px; right: -200px; top: -250px; box-shadow: 0 0 0 42px rgba(255,255,255,.025), 0 0 0 84px rgba(255,255,255,.02); }
        .hero-section::after { width: 320px; height: 320px; left: -190px; bottom: -180px; }
        .hero-section .container { z-index: 1; }
        .hero-eyebrow { display: inline-flex; align-items: center; color: #fff4e8; font-size: .92rem; font-weight: 700; }
        .hero-section .display-3 { line-height: 1.09; letter-spacing: -.055em; }
        .hero-highlight { color: #ffd48a; }
        .text-white-75 { color: rgba(255,255,255,.9) !important; }
        .hero-promises { color: rgba(255,255,255,.88); font-size: .82rem; font-weight: 600; }
        .hero-promises i { color: #ffd48a; font-size: 1.05rem; }
        .hero-showcase { width: min(100%, 540px); position: relative; margin-inline: auto; }
        .hero-image-frame { height: min(64vw, 540px); min-height: 330px; position: relative; overflow: hidden; border: 1px solid rgba(255,255,255,.36); border-radius: 1.4rem; background: #991B1B; box-shadow: 0 1.25rem 2.5rem rgba(41, 12, 12, .2); }
        .hero-food-image { width: 100%; height: 100%; display: block; object-fit: cover; aspect-ratio: 9 / 10; transition: transform .35s var(--ease-out); }
        .hero-showcase:hover .hero-food-image { transform: scale(1.04); }
        .hero-food-fallback { width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 1rem; color: #fff8eb; background: #991B1B; font-weight: 700; font-size: 1rem; }
        .hero-food-fallback > i { font-size: 5rem; }
        /* The dark lower overlay keeps real menu names readable over varied food photography. */
        .hero-image-shade { position: absolute; inset: 45% 0 0; background: linear-gradient(transparent, rgba(22,9,7,.82)); }
        .hero-image-caption { position: absolute; bottom: 1.5rem; left: 1.5rem; right: 1.5rem; }
        .hero-float-card { display: flex; align-items: center; gap: .75rem; position: absolute; z-index: 2; padding: .85rem 1rem; border: 1px solid rgba(255,255,255,.7); border-radius: 1rem; background: rgba(255,255,255,.94); color: var(--ink); box-shadow: 0 1rem 2rem rgba(27,10,7,.2); }
        .hero-float-card > i { display: grid; place-items: center; width: 2.6rem; height: 2.6rem; border-radius: .8rem; background: #fff0e8; color: var(--brand-red); font-size: 1.25rem; }
        .hero-float-card span { display: flex; flex-direction: column; line-height: 1.35; }
        .hero-float-card small { color: var(--muted); font-size: .72rem; }
        .hero-float-top { top: 3rem; left: -1.5rem; }
        .hero-float-bottom { right: -.5rem; bottom: 3rem; }
        .hero-decor { position: absolute; border-radius: 50%; background: #ffc96e; opacity: .8; }
        .hero-decor-one { width: 12px; height: 12px; top: 8%; right: 8%; }
        .hero-decor-two { width: 7px; height: 7px; bottom: 11%; left: 6%; }
        .operation-card { display: flex; align-items: flex-start; gap: .8rem; width: fit-content; max-width: 100%; margin: 1rem 0 0 auto; padding: .9rem 1rem; border: 1px solid #F1E8DF; border-radius: .9rem; background: #fff; color: var(--ink); }
        .operation-card > i { color: var(--brand-red); font-size: 1.1rem; }
        .operation-card strong { display: block; overflow-wrap: anywhere; }
        .hero-menu-category { display: inline-block; margin-bottom: .4rem; color: #FFE0B2; font-size: .82rem; font-weight: 700; }
        .hero-intro { max-width: 38rem; color: rgba(255,255,255,.9); font-size: 1.12rem; line-height: 1.65; }
        .section-heading { max-width: 720px; margin-inline: auto; }
        .section-kicker { display: block; margin-bottom: .6rem; color: var(--brand-red); font-size: .88rem; font-weight: 700; letter-spacing: .01em; }
        .section-title { margin-bottom: .75rem; font-size: clamp(1.75rem, 3vw, 2.5rem); font-weight: 800; letter-spacing: -.04em; }
        .feature-card { height: 100%; padding: 1.6rem; border: 1px solid #F1E8DF; border-radius: 1rem; background: #fff; }
        .feature-icon { display: grid; place-items: center; width: 3.25rem; height: 3.25rem; margin-bottom: 1.2rem; border-radius: 1rem; background: #fff0e8; color: var(--brand-red); font-size: 1.4rem; }
        .favorites-section, .gallery-section { background: #F7F1EA; }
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
            .sticky-summary { position: static; }
            .floating-action { right: .85rem; }
            .order-timeline-label { font-size: .62rem; }
            .order-timeline-step:not(:last-child)::after { left: calc(50% + .85rem); width: calc(100% - 1.7rem); }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .has-reveal [data-reveal] { opacity: 1; transform: none; }
        }
        /* Warm food tones identify the kitchen; Jakarta Sans gives headings a firm editorial voice while Inter keeps forms easy to scan. */
        a[href], button, select, label[for], input[type="checkbox"], input[type="radio"], summary { cursor: pointer; }
        button:disabled, input:disabled, select:disabled { cursor: not-allowed; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible, [tabindex]:focus-visible {
            outline: 3px solid #D97706;
            outline-offset: 3px;
        }
        .btn { min-height: 44px; }
        .dropdown-item { min-height: 44px; display: flex; align-items: center; }
        .qty-stepper input:focus-visible { outline: 2px solid #D97706; outline-offset: 2px; }
        .menu-card { border-color: #F1E8DF !important; border-radius: 1rem !important; box-shadow: none !important; }
        .menu-card:hover { transform: none !important; box-shadow: 0 .65rem 1.5rem rgba(41,25,18,.1) !important; }
        .menu-card-image { background: #F7F1EA !important; }
        .menu-image-placeholder { gap: .5rem; background: #F7F1EA; color: #57534E; }
        .menu-image-placeholder i { color: var(--brand-red); font-size: 2.5rem; }
        .menu-image-placeholder span { font-size: .82rem; }
        .category-badge { background: #fff; color: #1C1917; border: 1px solid #F1E8DF; font-weight: 600; }
        .stock-badge { background: #7F1D1D; color: #fff; font-weight: 700; }
        .menu-card-price { border-color: #F1E8DF !important; }
        .gallery-tile:focus-visible { outline: 3px solid #D97706; outline-offset: 3px; }
        .gallery-lightbox-nav { width: 44px; min-height: 44px; padding: 0; display: grid; place-items: center; }
        .benefit-heading { max-width: 44rem; }
        .benefit-list { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.5rem; }
        .benefit-list li { display: flex; align-items: flex-start; gap: .8rem; padding: 1rem 0; border-top: 1px solid #E8DED4; }
        .benefit-list li > i { flex: 0 0 auto; color: var(--brand-red); font-size: 1.25rem; }
        @media (max-width: 767.98px) {
            .benefit-list { grid-template-columns: 1fr; gap: .2rem; }
            .hero-image-frame { height: min(90vw, 430px); min-height: 280px; }
            .hero-image-caption { bottom: 1rem; left: 1rem; right: 1rem; }
            .operation-card { margin-left: 0; }
            .floating-action { width: 3rem; height: 3rem; }
        }
        @media (max-width: 375px) {
            .brand-name { font-size: .93rem; }
            .hero-section .display-3 { font-size: 2.35rem; }
            .menu-card .card-body { padding: 1.1rem !important; }
            .qty-stepper { max-width: 100%; }
        }
    </style>
</head>
<body>
    @php
        $layoutSettings = $pengaturan ?? null;
        $supportNumber = preg_replace('/\D+/', '', $layoutSettings->no_whatsapp ?? '6281234567890');
    @endphp
    <div id="readingProgress" aria-hidden="true"></div>
    @include('layouts.partials.navbar')

    <main>
        @if ($errors->any())
            <div class="container pt-3">
                <x-alert />
            </div>
        @endif

        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <a class="floating-action floating-whatsapp" href="https://wa.me/{{ $supportNumber }}?text={{ rawurlencode('Halo, saya ingin konsultasi katering.') }}" target="_blank" rel="noopener noreferrer" data-tooltip="Konsultasi Katering?" aria-label="Konsultasi katering melalui WhatsApp">
        <i class="bi bi-whatsapp" aria-hidden="true"></i>
    </a>
    <button class="floating-action back-to-top" id="backToTop" type="button" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('layouts.partials.ui-scripts')
</body>
</html>