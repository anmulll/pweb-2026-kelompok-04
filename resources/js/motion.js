import { animate, inView, scroll, stagger, hover, press } from 'motion';

const EASE_APPLE = [0.22, 1, 0.36, 1];

export function initMotion() {
    const prefersReduced =
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    window.iStoreMotion = { animate, stagger, ease: EASE_APPLE };

    // 1. Global Quick-Search Command Palette (Ctrl+K / Cmd+K)
    initQuickSearch(prefersReduced);

    // 2. Smooth Floating Back-to-Top Button
    initBackToTop(prefersReduced);

    // 3. Auto-Submit Feedback on Non-External Forms
    document.querySelectorAll('form').forEach((form) => {
        if (form.getAttribute('target') === '_blank') return;
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.style.opacity = '0.75';
            }
        });
    });

    if (prefersReduced) {
        return;
    }

    // 4. Hairline Scroll Progress Bar under Sticky Header
    const header = document.querySelector('header');
    if (header) {
        const progressBar = document.createElement('div');
        progressBar.setAttribute('aria-hidden', 'true');
        progressBar.style.cssText = [
            'position: absolute',
            'left: 0',
            'bottom: 0',
            'height: 1.5px',
            'width: 100%',
            'background: linear-gradient(90deg, rgba(255,255,255,0.25), rgba(255,255,255,0.85))',
            'transform-origin: 0% 50%',
            'transform: scaleX(0)',
            'pointer-events: none',
        ].join(';');
        header.appendChild(progressBar);

        scroll(animate(progressBar, { scaleX: [0, 1] }, { ease: 'linear' }));
    }

    // 5. Smooth Page Entry
    const main = document.querySelector('main');
    if (main) {
        animate(main, { opacity: [0.01, 1], y: [8, 0] }, { duration: 0.42, ease: EASE_APPLE });
    }

    // 6. Staggered Scroll-Reveal for Card Grids
    document.querySelectorAll('.grid').forEach((grid) => {
        const cards = Array.from(grid.children).filter(
            (el) => el.classList.contains('glass-card') || el.classList.contains('product-card')
        );
        if (cards.length < 2) return;

        cards.forEach((card) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(14px)';
        });

        inView(
            grid,
            () => {
                animate(
                    cards,
                    { opacity: [0, 1], y: [14, 0] },
                    {
                        duration: 0.45,
                        delay: stagger(0.045, { startDelay: 0.03 }),
                        ease: EASE_APPLE,
                    }
                );
            },
            { amount: 0.08 }
        );
    });

    // 7. Scroll-Reveal for Standalone Sections
    document.querySelectorAll('main section, main .glass-surface').forEach((el, index) => {
        if (index === 0 || el.closest('.grid')) return;

        inView(
            el,
            () => {
                animate(el, { opacity: [0.25, 1], y: [12, 0] }, { duration: 0.45, ease: EASE_APPLE });
            },
            { amount: 0.1 }
        );
    });

    // 8. Monochrome Cursor Spotlight + Spring Hover on Cards
    document.querySelectorAll('.glass-card').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
            card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
        });

        hover(card, () => {
            animate(card, { y: -3 }, { type: 'spring', stiffness: 420, damping: 28 });
            return () => {
                animate(card, { y: 0 }, { type: 'spring', stiffness: 420, damping: 28 });
            };
        });
    });

    // 9. Tactile Spring Press on Buttons & Interactive Controls
    const interactiveSelectors = [
        'button[type="submit"]',
        '.btn-primary-gradient',
        '.stage-tab',
        '.product-filter-btn',
        '#quick-search-trigger',
    ].join(', ');

    document.querySelectorAll(interactiveSelectors).forEach((btn) => {
        press(btn, () => {
            animate(btn, { scale: 0.97 }, { type: 'spring', stiffness: 550, damping: 24 });
            return () => {
                animate(btn, { scale: 1 }, { type: 'spring', stiffness: 500, damping: 22 });
            };
        });
    });

    // 10. Animated Filter Transitions on Home Page
    document.querySelectorAll('.product-filter-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            requestAnimationFrame(() => {
                const visibleCards = Array.from(
                    document.querySelectorAll('#featured-product-grid .product-card:not(.hidden)')
                );
                if (visibleCards.length > 0) {
                    animate(
                        visibleCards,
                        { opacity: [0, 1], scale: [0.97, 1], y: [8, 0] },
                        { duration: 0.32, delay: stagger(0.03), ease: EASE_APPLE }
                    );
                }
            });
        });
    });
}

function initQuickSearch(prefersReduced) {
    const modal = document.getElementById('quick-search-modal');
    const panel = document.getElementById('quick-search-panel');
    const input = document.getElementById('quick-search-input');
    const triggers = document.querySelectorAll('[data-open-quick-search]');
    const closeBtns = document.querySelectorAll('[data-close-quick-search]');

    if (!modal || !panel || !input) return;

    function openModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        if (!prefersReduced) {
            animate(modal, { opacity: [0, 1] }, { duration: 0.18 });
            animate(panel, { opacity: [0, 1], scale: [0.96, 1], y: [-8, 0] }, { duration: 0.22, ease: EASE_APPLE });
        }
        requestAnimationFrame(() => input.focus());
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    triggers.forEach((btn) => btn.addEventListener('click', openModal));
    closeBtns.forEach((btn) => btn.addEventListener('click', closeModal));

    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (modal.classList.contains('hidden')) {
                openModal();
            } else {
                closeModal();
            }
        } else if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

function initBackToTop(prefersReduced) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.setAttribute('aria-label', 'Kembali ke atas');
    btn.className =
        'fixed bottom-6 right-6 z-40 hidden h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-black/85 text-white shadow-lg backdrop-blur-md transition-colors hover:bg-white hover:text-black';
    btn.innerHTML =
        '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>';
    document.body.appendChild(btn);

    let visible = false;
    window.addEventListener(
        'scroll',
        () => {
            const shouldShow = window.scrollY > 420;
            if (shouldShow === visible) return;
            visible = shouldShow;
            if (visible) {
                btn.classList.remove('hidden');
                btn.classList.add('inline-flex');
                if (!prefersReduced) {
                    animate(btn, { opacity: [0, 1], y: [10, 0], scale: [0.9, 1] }, { duration: 0.22, ease: EASE_APPLE });
                }
            } else {
                btn.classList.add('hidden');
                btn.classList.remove('inline-flex');
            }
        },
        { passive: true }
    );

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMotion);
} else {
    initMotion();
}
