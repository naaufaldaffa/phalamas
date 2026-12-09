export function initCargoCards() {
    const desktopHover = window.matchMedia('(min-width: 64rem) and (hover: hover) and (pointer: fine)');

    document.querySelectorAll('[data-cargo-card]').forEach((card) => {
        const details = card.querySelector('details');
        const summary = details.querySelector('summary');
        let preview = false;

        const dismissPreview = () => {
            if (!preview) return;

            preview = false;
            details.open = false;
        };

        card.addEventListener('pointerenter', (event) => {
            if (!desktopHover.matches || event.pointerType !== 'mouse' || details.open) return;

            preview = true;
            details.open = true;
        });

        card.addEventListener('pointerleave', dismissPreview);
        desktopHover.addEventListener('change', dismissPreview);

        summary.addEventListener('click', () => {
            preview = false;
        });

        card.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') dismissPreview();
        });
    });
}
