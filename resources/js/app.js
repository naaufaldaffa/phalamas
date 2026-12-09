import './news-slider';

(() => {
    const init = () => {
        if (document.documentElement.dataset.companyUiReady) return;

        document.documentElement.dataset.companyUiReady = 'true';

        const setHidden = (element, hidden) => {
            if (!element) return;

            element.hidden = hidden;
            element.classList.toggle('hidden', hidden);
        };

        const anchorTarget = (link) => {
            const url = new URL(link.href, window.location.href);

            const samePage =
                url.origin === location.origin &&
                url.pathname === location.pathname &&
                url.search === location.search;

            if (!samePage || !url.hash) return null;

            try {
                return document.getElementById(
                    decodeURIComponent(url.hash.slice(1))
                );
            } catch {
                return null;
            }
        };

        // NAVBAR
        const header = document.getElementById('company-header');
        const menuButton = document.getElementById('menu-button');
        const menu = document.getElementById('mobile-menu');

        if (header && menuButton && menu) {
            const toggleMenu = (open) => {
                setHidden(menu, !open);
                menu.classList.toggle('grid', open);

                menuButton.setAttribute('aria-expanded', String(open));
                menuButton.setAttribute(
                    'aria-label',
                    open ? 'Tutup menu' : 'Buka menu'
                );
            };

            toggleMenu(false);

            menuButton.addEventListener('click', () => {
                const open =
                    menuButton.getAttribute('aria-expanded') !== 'true';

                toggleMenu(open);
            });

            menu.addEventListener('click', (event) => {
                const link = event.target.closest('a');
                if (!link) return;

                toggleMenu(false);

                const target = anchorTarget(link);

                if (target) {
                    if (!target.hasAttribute('tabindex')) {
                        target.setAttribute('tabindex', '-1');
                    }

                    target.focus({ preventScroll: true });
                }
            });

            document.addEventListener('keydown', (event) => {
                const open =
                    menuButton.getAttribute('aria-expanded') === 'true';

                if (event.key !== 'Escape' || !open) return;

                toggleMenu(false);
                menuButton.focus();
            });

            document.addEventListener('click', (event) => {
                if (!header.contains(event.target)) {
                    toggleMenu(false);
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    toggleMenu(false);
                }
            });
        }

        // ANIMASI SAAT SCROLL
        const revealElements = [
            ...document.querySelectorAll('[data-reveal]'),
        ];

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        if (
            !reducedMotion.matches &&
            'IntersectionObserver' in window
        ) {
            const reveal = (element) => {
                element.classList.remove('opacity-0', 'translate-y-5');
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(({ target, isIntersecting }) => {
                    if (!isIntersecting) return;

                    reveal(target);
                    observer.unobserve(target);
                });
            }, {
                threshold: 0.08,
            });

            revealElements.forEach((element) => {
                if (
                    element.getBoundingClientRect().top <
                    window.innerHeight
                ) {
                    return;
                }

                element.classList.add(
                    'motion-safe:transition',
                    'motion-safe:duration-700',
                    'motion-safe:ease-out',
                    'opacity-0',
                    'translate-y-5'
                );

                observer.observe(element);
            });

            reducedMotion.addEventListener('change', (event) => {
                if (!event.matches) return;

                observer.disconnect();
                revealElements.forEach(reveal);
            });
        }

        // SLIDER NEWS
        document.querySelectorAll('[data-news-slider]')
            .forEach((slider) => {
                const slides = [
                    ...slider.querySelectorAll('[data-news-slide]'),
                ];

                const previous = slider.querySelector(
                    '[data-slide-prev]'
                );

                const next = slider.querySelector(
                    '[data-slide-next]'
                );

                const status = slider.querySelector(
                    '[data-slide-status]'
                );

                if (!slides.length) return;

                let index = 0;

                const showSlide = (position) => {
                    index =
                        (position + slides.length) % slides.length;

                    slides.forEach((slide, number) => {
                        const hidden = number !== index;

                        setHidden(slide, hidden);
                        slide.setAttribute(
                            'aria-hidden',
                            String(hidden)
                        );
                    });

                    if (status) {
                        status.textContent =
                            `${index + 1} dari ${slides.length}`;
                    }
                };

                previous?.addEventListener('click', () => {
                    showSlide(index - 1);
                });

                next?.addEventListener('click', () => {
                    showSlide(index + 1);
                });

                slider.addEventListener('keydown', (event) => {
                    const typing = event.target.closest(
                        'input, textarea, select, [contenteditable]:not([contenteditable="false"])'
                    );

                    if (typing) return;

                    if (
                        !['ArrowLeft', 'ArrowRight'].includes(event.key)
                    ) {
                        return;
                    }

                    event.preventDefault();

                    showSlide(
                        index + (event.key === 'ArrowRight' ? 1 : -1)
                    );
                });

                [previous, next].forEach((button) => {
                    if (button) {
                        button.disabled = slides.length < 2;
                    }
                });

                showSlide(0);
            });

        // FILTER DAN PENCARIAN NEWS
        const catalog = document.querySelector(
            '[data-news-catalog]'
        );

        if (!catalog) return;

        const cards = [
            ...catalog.querySelectorAll('[data-news-card]'),
        ];

        const filters = [
            ...document.querySelectorAll(
                '[data-news-filters] [data-news-filter]'
            ),
        ];

        const search = document.querySelector('[data-news-search]');
        const count = document.querySelector('[data-news-count]');
        const empty = document.querySelector('[data-news-empty]');

        const normalize = (value) => value
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();

        const activeClasses = [
            'bg-[#075056]',
            'text-white',
            'border-[#075056]',
        ];

        const inactiveClasses = [
            'bg-white',
            'text-[#075056]',
            'border-[#075056]/20',
        ];

        let category = 'all';

        const filterCards = () => {
            const query = normalize(search?.value ?? '');
            let matches = 0;

            cards.forEach((card) => {
                const categoryMatches =
                    category === 'all' ||
                    card.dataset.category === category;

                const textMatches = normalize(
                    card.dataset.search ?? card.textContent
                ).includes(query);

                const visible = categoryMatches && textMatches;

                setHidden(card, !visible);

                if (visible) matches++;
            });

            filters.forEach((button) => {
                const selected =
                    button.dataset.newsFilter === category;

                button.setAttribute(
                    'aria-pressed',
                    String(selected)
                );

                button.classList.remove(
                    ...activeClasses,
                    ...inactiveClasses
                );

                button.classList.add(
                    ...(selected ? activeClasses : inactiveClasses)
                );
            });

            if (count) {
                count.textContent = `${matches} artikel`;
            }

            setHidden(empty, matches > 0);
        };

        filters.forEach((button) => {
            button.addEventListener('click', () => {
                category = button.dataset.newsFilter;
                filterCards();
            });
        });

        search?.addEventListener('input', filterCards);

        // Link slider membuka kartu tujuan meski sebelumnya terfilter.
        document.querySelectorAll('[data-news-slider] a[href]')
            .forEach((link) => {
                link.addEventListener('click', () => {
                    const target = anchorTarget(link);

                    if (
                        !target?.matches('[data-news-card]') ||
                        !catalog.contains(target)
                    ) {
                        return;
                    }

                    category = 'all';

                    if (search) search.value = '';

                    filterCards();

                    const details = target.querySelector('details');

                    if (details) details.open = true;
                });
            });

        filterCards();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, {
            once: true,
        });
    } else {
        init();
    }
})();

