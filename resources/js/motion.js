export function initEntranceAnimations() {
    if (!('IntersectionObserver' in window) || !Element.prototype.animate) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reducedMotion.matches) return;

    const wideScreen = window.matchMedia('(min-width: 768px)');
    const starts = {
        hero: { opacity: 0.25, translate: '0 28px' },
        image: { opacity: 0.5, translate: '0 22px', scale: 0.97 },
        card: { opacity: 0.3, translate: '0 28px', scale: 0.98 },
        left: { opacity: 0.3, translate: '-24px 12px' },
        right: { opacity: 0.3, translate: '24px 12px' },
        rise: { opacity: 0.3, translate: '0 26px' },
    };

    const active = new Map();
    const observer = new IntersectionObserver((entries) => {
        for (const { target, isIntersecting } of entries) {
            if (!isIntersecting) continue;

            observer.unobserve(target);
            if (target.contains(document.activeElement)) continue;

            const effect = target.dataset.reveal;
            const canSlideSideways = wideScreen.matches || !['left', 'right'].includes(effect);
            const start = (canSlideSideways && starts[effect]) || starts.rise;
            const animation = target.animate([
                start,
                { opacity: 1, translate: '0 0', scale: 1 },
            ], {
                duration: effect === 'hero' ? 850 : 690,
                delay: Number(target.dataset.revealDelay || 0),
                easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                fill: 'backwards',
            });

            active.set(target, animation);
            const cleanup = () => {
                active.delete(target);
                target.removeEventListener('focusin', skipAnimation);
            };
            const skipAnimation = () => animation.finish();

            target.addEventListener('focusin', skipAnimation, { once: true });
            animation.addEventListener('finish', cleanup, { once: true });
            animation.addEventListener('cancel', cleanup, { once: true });
        }
    }, { threshold: 0.08 });

    document.querySelectorAll('[data-reveal]').forEach((element) => {
        observer.observe(element);
    });

    reducedMotion.addEventListener('change', ({ matches }) => {
        if (!matches) return;

        observer.disconnect();
        active.forEach((animation) => animation.cancel());
        active.clear();
    });
}
