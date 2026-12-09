export function initEntranceAnimations() {
    if (!('IntersectionObserver' in window) || !Element.prototype.animate) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (reducedMotion.matches) return;

    const activeAnimations = new Set();
    const observer = new IntersectionObserver((entries) => {
        for (const { target, isIntersecting } of entries) {
            if (!isIntersecting) continue;

            observer.unobserve(target);
            if (target.contains(document.activeElement)) continue;

            const animation = target.animate([
                { opacity: 0.45, transform: 'translateY(20px)' },
                { opacity: 1, transform: 'translateY(0)' },
            ], {
                duration: 560,
                delay: Number(target.dataset.revealDelay || 0),
                easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                fill: 'backwards',
            });

            activeAnimations.add(animation);

            const cleanup = () => activeAnimations.delete(animation);
            animation.addEventListener('finish', cleanup, { once: true });
            animation.addEventListener('cancel', cleanup, { once: true });
        }
    }, { threshold: 0.12 });

    document.querySelectorAll('[data-reveal]').forEach((element) => {
        observer.observe(element);
    });

    reducedMotion.addEventListener('change', ({ matches }) => {
        if (!matches) return;

        observer.disconnect();
        activeAnimations.forEach((animation) => animation.cancel());
        activeAnimations.clear();
    });
}

export function initServiceStrip() {
    const strip = document.querySelector('[data-service-strip]');
    const toggle = strip?.querySelector('[data-service-strip-toggle]');
    if (!toggle) return;

    toggle.addEventListener('click', () => {
        const paused = strip.toggleAttribute('data-paused');
        const action = paused ? 'Putar' : 'Jeda';

        toggle.textContent = action;
        toggle.setAttribute('aria-label', `${action} animasi strip layanan`);
    });

    strip.setAttribute('data-motion-ready', '');
}
