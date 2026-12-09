function initNewsSliders() {
    document.querySelectorAll('[data-news-carousel]').forEach((carousel) => {
        if (carousel.dataset.carouselReady === 'true') return;
        carousel.dataset.carouselReady = 'true';

        const slides = [...carousel.querySelectorAll('[data-news-slide]')];
        const previous = carousel.querySelector('[data-slide-prev]');
        const next = carousel.querySelector('[data-slide-next]');
        const status = carousel.querySelector('[data-slide-status]');
        const toggle = carousel.querySelector('[data-carousel-toggle]');
        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        if (!slides.length) return;

        let index = 0;
        let timer = null;
        let animation = null;
        let paused = reducedMotion.matches;
        let hovered = false;
        let focused = carousel.contains(document.activeElement);

        function showSlide(position) {
            const nextIndex = (position + slides.length) % slides.length;
            const changed = nextIndex !== index;

            index = nextIndex;
            animation?.cancel();

            slides.forEach((slide, number) => {
                const hidden = number !== index;

                slide.hidden = hidden;
                slide.classList.toggle('hidden', hidden);
                slide.setAttribute('aria-hidden', String(hidden));
            });

            if (status) {
                status.textContent = `${index + 1} dari ${slides.length}`;
            }

            if (changed && !reducedMotion.matches && slides[index].animate) {
                animation = slides[index].animate(
                    [{ opacity: 0 }, { opacity: 1 }],
                    { duration: 450, easing: 'ease-out' }
                );
            }
        }

        function updateAutoplay() {
            window.clearInterval(timer);
            timer = null;

            const running = slides.length > 1
                && !paused
                && !hovered
                && !focused
                && !document.hidden;

            if (status) {
                status.setAttribute(
                    'aria-live',
                    running ? 'off' : 'polite'
                );
            }

            if (toggle) {
                toggle.textContent = paused ? 'Putar' : 'Jeda';

                toggle.setAttribute(
                    'aria-label',
                    paused
                        ? 'Putar pergantian berita otomatis'
                        : 'Jeda pergantian berita otomatis'
                );
            }

            if (running) {
                timer = window.setInterval(
                    () => showSlide(index + 1),
                    5000
                );
            }
        }

        function navigate(position) {
            showSlide(position);
            updateAutoplay();
        }

        previous?.addEventListener('click', () => {
            navigate(index - 1);
        });

        next?.addEventListener('click', () => {
            navigate(index + 1);
        });

        toggle?.addEventListener('click', () => {
            paused = !paused;

            if (!paused) {
                hovered = false;
                focused = false;
            }

            updateAutoplay();
        });

        carousel.addEventListener('mouseenter', () => {
            hovered = true;
            updateAutoplay();
        });

        carousel.addEventListener('mouseleave', () => {
            hovered = false;
            updateAutoplay();
        });

        carousel.addEventListener('focusin', () => {
            focused = true;
            updateAutoplay();
        });

        carousel.addEventListener('focusout', (event) => {
            focused = carousel.contains(event.relatedTarget);
            updateAutoplay();
        });

        carousel.addEventListener('keydown', (event) => {
            if (
                event.target.closest(
                    'input, textarea, select, [contenteditable]:not([contenteditable="false"])'
                )
            ) return;

            if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;

            event.preventDefault();

            navigate(
                index + (event.key === 'ArrowRight' ? 1 : -1)
            );
        });

        document.addEventListener(
            'visibilitychange',
            updateAutoplay
        );

        reducedMotion.addEventListener('change', (event) => {
            if (event.matches) {
                paused = true;
                animation?.cancel();
            }

            updateAutoplay();
        });

        [previous, next, toggle].forEach((button) => {
            if (button) {
                button.disabled = slides.length < 2;
            }
        });

        showSlide(0);
        updateAutoplay();
    });
}

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initNewsSliders,
        { once: true }
    );
} else {
    initNewsSliders();
}