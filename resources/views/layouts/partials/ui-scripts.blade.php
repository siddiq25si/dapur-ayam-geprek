<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (() => {
        const Swal = window.Swal;
        if (!Swal) return;

        const toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3600,
            timerProgressBar: true,
            didOpen: (element) => {
                element.addEventListener('mouseenter', Swal.stopTimer);
                element.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        window.showAppToast = (icon, title) => toast.fire({ icon, title });

        const flash = {
            success: @json(session('success')),
            error: @json(session('error')),
            warning: @json(session('warning'))
        };
        ['success', 'error', 'warning'].some((type) => {
            if (flash[type]) {
                window.showAppToast(type, flash[type]);
                return true;
            }
            return false;
        });

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;

            const status = form.querySelector('[name="status_pesanan"]');
            const message = form.dataset.confirm || (
                form.hasAttribute('data-confirm-cancel') && status?.value === 'Dibatalkan'
                    ? 'Batalkan pesanan ini? Tindakan ini akan mengubah status pesanan.'
                    : ''
            );

            if (message && form.dataset.confirmed !== 'true') {
                event.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi tindakan',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    buttonsStyling: false,
                    customClass: {
                        popup: 'app-swal-popup',
                        confirmButton: 'btn btn-danger px-4',
                        cancelButton: 'btn btn-light border px-4 me-2'
                    }
                }).then((result) => {
                    if (!result.isConfirmed) return;
                    form.dataset.confirmed = 'true';
                    if (typeof form.requestSubmit === 'function') {
                        if (event.submitter) {
                            form.requestSubmit(event.submitter);
                        } else {
                            form.requestSubmit();
                        }
                    } else {
                        form.submit();
                    }
                });
                return;
            }

            if (form.dataset.confirmed === 'true') delete form.dataset.confirmed;
            form.setAttribute('aria-busy', 'true');
            const button = event.submitter || form.querySelector('button[type="submit"], button:not([type])');
            if (button && !button.disabled) {
                button.dataset.originalHtml = button.innerHTML;
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Memproses...';
            }
        });

        document.querySelectorAll('[data-image-preview]').forEach((input) => {
            const preview = document.getElementById(input.dataset.imagePreview);
            if (!preview) return;
            let currentUrl = null;
            input.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file || !file.type.startsWith('image/')) {
                    if (currentUrl) URL.revokeObjectURL(currentUrl);
                    currentUrl = null;
                    preview.classList.add('d-none');
                    return;
                }
                if (currentUrl) URL.revokeObjectURL(currentUrl);
                currentUrl = URL.createObjectURL(file);
                preview.src = currentUrl;
                preview.classList.remove('d-none');
            });
        });

        document.querySelectorAll('[data-gallery-preview]').forEach((input) => {
            const grid = document.getElementById(input.dataset.galleryPreview);
            const count = input.dataset.galleryCount ? document.querySelector(input.dataset.galleryCount) : null;
            if (!grid) return;
            let previewUrls = [];
            input.addEventListener('change', () => {
                previewUrls.forEach((url) => URL.revokeObjectURL(url));
                previewUrls = [];
                grid.replaceChildren();
                const files = Array.from(input.files || []);
                if (count) count.textContent = `${files.length} foto dipilih`;
                files.forEach((file) => {
                    if (!file.type.startsWith('image/')) return;
                    const tile = document.createElement('div');
                    tile.className = 'col-6 col-sm-4 col-xl-3';
                    const card = document.createElement('div');
                    card.className = 'preview-tile';
                    const image = document.createElement('img');
                    const previewUrl = URL.createObjectURL(file);
                    previewUrls.push(previewUrl);
                    image.src = previewUrl;
                    image.alt = file.name;
                    const caption = document.createElement('div');
                    caption.className = 'preview-tile-caption';
                    caption.textContent = `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB`;
                    card.append(image, caption);
                    tile.append(card);
                    grid.append(tile);
                });
            });
        });

        document.addEventListener('click', (event) => {
            const stepButton = event.target.closest('[data-step]');
            if (stepButton) {
                const stepper = stepButton.closest('.qty-stepper');
                const input = stepper?.querySelector('[data-quantity-input]');
                if (input) {
                    const min = Number(input.min || 1);
                    const max = input.max ? Number(input.max) : Infinity;
                    const change = stepButton.dataset.step === 'up' ? 1 : -1;
                    input.value = Math.min(max, Math.max(min, Number(input.value || min) + change));
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }

            const copyButton = event.target.closest('[data-copy-text]');
            if (copyButton) {
                const value = copyButton.dataset.copyText || '';
                let copy;
                if (navigator.clipboard?.writeText) {
                    copy = navigator.clipboard.writeText(value);
                } else {
                    const temporaryInput = document.createElement('textarea');
                    temporaryInput.value = value;
                    temporaryInput.setAttribute('readonly', '');
                    temporaryInput.style.position = 'fixed';
                    temporaryInput.style.opacity = '0';
                    document.body.append(temporaryInput);
                    temporaryInput.select();
                    const copied = document.execCommand('copy');
                    temporaryInput.remove();
                    copy = copied ? Promise.resolve() : Promise.reject(new Error('Clipboard API tidak tersedia.'));
                }
                copy.then(
                    () => window.showAppToast('success', 'Nomor rekening berhasil disalin!'),
                    () => window.showAppToast('error', 'Nomor rekening gagal disalin. Silakan salin secara manual.')
                );
            }
        });

        const progress = document.getElementById('readingProgress');
        const backToTop = document.getElementById('backToTop');
        const updateScrollControls = () => {
            const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
            if (progress) progress.style.transform = `scaleX(${maxScroll > 0 ? window.scrollY / maxScroll : 0})`;
            if (backToTop) backToTop.classList.toggle('is-visible', window.scrollY > 420);
        };
        if (progress || backToTop) {
            updateScrollControls();
            window.addEventListener('scroll', updateScrollControls, { passive: true });
            window.addEventListener('resize', updateScrollControls);
        }
        backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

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

        const heroCarousel = document.querySelector('[data-hero-carousel]');
        if (heroCarousel) {
            const slidesElement = heroCarousel.querySelector('[data-hero-slides]');
            const image = heroCarousel.querySelector('[data-hero-image]');
            const fallback = heroCarousel.querySelector('[data-hero-fallback]');
            const controls = heroCarousel.querySelector('[data-hero-controls]');
            const previousButton = heroCarousel.querySelector('[data-hero-previous]');
            const nextButton = heroCarousel.querySelector('[data-hero-next]');
            const category = heroCarousel.querySelector('[data-hero-category]');
            const title = heroCarousel.querySelector('[data-hero-title]');
            const price = heroCarousel.querySelector('[data-hero-price]');
            const stockStatus = heroCarousel.querySelector('[data-hero-status]');
            const count = heroCarousel.querySelector('[data-hero-count]');
            const announcement = heroCarousel.querySelector('[data-hero-announcement]');
            const slides = JSON.parse(slidesElement.textContent);

            if (Array.isArray(slides) && slides.length > 1 && image && fallback && controls) {
                let activeIndex = 0;
                let requestId = 0;
                let animationFrame = 0;

                const preloadImage = (source) => new Promise((resolve) => {
                    const preloadedImage = new Image();
                    let isResolved = false;
                    const finish = (loaded) => {
                        if (isResolved) return;
                        isResolved = true;
                        resolve(loaded ? preloadedImage : null);
                    };
                    preloadedImage.onload = () => finish(true);
                    preloadedImage.onerror = () => finish(false);
                    preloadedImage.src = source;
                    if (preloadedImage.complete) finish(preloadedImage.naturalWidth > 0);
                });

                const showSlide = async (direction) => {
                    activeIndex = (activeIndex + direction + slides.length) % slides.length;
                    const currentRequestId = ++requestId;
                    const slide = slides[activeIndex];

                    heroCarousel.setAttribute('aria-busy', 'true');
                    count.textContent = 'Memuat...';
                    announcement.textContent = `Memuat foto menu ${activeIndex + 1} dari ${slides.length}.`;

                    const preloadedImage = await preloadImage(slide.src);
                    if (currentRequestId !== requestId) return;

                    heroCarousel.removeAttribute('aria-busy');
                    category.textContent = slide.category;
                    title.textContent = slide.name;
                    price.textContent = slide.price;
                    stockStatus.textContent = slide.status || '';
                    stockStatus.hidden = !slide.status;
                    count.textContent = `${activeIndex + 1} / ${slides.length}`;

                    image.classList.remove('is-entering-next', 'is-entering-previous');
                    if (preloadedImage) {
                        image.src = preloadedImage.src;
                        image.alt = slide.alt;
                        image.hidden = false;
                        fallback.hidden = true;
                        cancelAnimationFrame(animationFrame);
                        animationFrame = requestAnimationFrame(() => {
                            image.classList.add(direction > 0 ? 'is-entering-next' : 'is-entering-previous');
                        });
                        announcement.textContent = `Foto menu ${activeIndex + 1} dari ${slides.length}: ${slide.name}.`;
                    } else {
                        image.hidden = true;
                        fallback.hidden = false;
                        fallback.setAttribute('aria-label', `Foto menu ${slide.name} belum tersedia.`);
                        announcement.textContent = `Foto menu ${slide.name} tidak dapat dimuat.`;
                    }
                };

                const showImageFallback = () => {
                    image.hidden = true;
                    fallback.hidden = false;
                    fallback.setAttribute('aria-label', `Foto menu ${title.textContent} belum tersedia.`);
                };

                image.addEventListener('error', showImageFallback);
                if (image.complete && image.naturalWidth === 0) showImageFallback();
                previousButton.addEventListener('click', () => showSlide(-1));
                nextButton.addEventListener('click', () => showSlide(1));
                heroCarousel.addEventListener('keydown', (event) => {
                    if (event.key === 'ArrowLeft') {
                        event.preventDefault();
                        showSlide(-1);
                    } else if (event.key === 'ArrowRight') {
                        event.preventDefault();
                        showSlide(1);
                    }
                });
                image.addEventListener('animationend', () => {
                    image.classList.remove('is-entering-next', 'is-entering-previous');
                });
                controls.hidden = false;
            }
        }

        const lightbox = document.getElementById('galleryLightbox');
        if (lightbox) {
            const triggers = Array.from(document.querySelectorAll('[data-gallery-image]'));
            const image = document.getElementById('galleryLightboxImage');
            const title = document.getElementById('galleryLightboxTitle');
            let activeIndex = 0;
            const showImage = (index) => {
                if (!triggers.length) return;
                activeIndex = (index + triggers.length) % triggers.length;
                const trigger = triggers[activeIndex];
                image.classList.add('is-zooming');
                image.src = trigger.dataset.galleryImage;
                image.alt = trigger.dataset.galleryTitle || '';
                title.textContent = trigger.dataset.galleryTitle || '';
                requestAnimationFrame(() => image.classList.remove('is-zooming'));
            };
            triggers.forEach((trigger, index) => {
                trigger.addEventListener('click', () => showImage(index));
            });
            lightbox.querySelector('[data-gallery-prev]')?.addEventListener('click', () => showImage(activeIndex - 1));
            lightbox.querySelector('[data-gallery-next]')?.addEventListener('click', () => showImage(activeIndex + 1));
            document.addEventListener('keydown', (event) => {
                if (!lightbox.classList.contains('show')) return;
                if (event.key === 'ArrowLeft') showImage(activeIndex - 1);
                if (event.key === 'ArrowRight') showImage(activeIndex + 1);
            });
        }
    })();
</script>
