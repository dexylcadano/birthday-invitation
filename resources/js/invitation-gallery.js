const gallery = document.querySelector('[data-gallery]');

if (gallery) {
    const track = gallery.querySelector('.gallery-track');
    const slides = [...track.querySelectorAll('.gallery-slide')];
    const previous = gallery.querySelector('[data-gallery-prev]');
    const next = gallery.querySelector('[data-gallery-next]');
    const current = gallery.querySelector('[data-gallery-current]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeIndex = 0;
    let scrollFrame = 0;

    function select(index, scroll = false) {
        activeIndex = Math.max(0, Math.min(slides.length - 1, index));
        current.textContent = String(activeIndex + 1).padStart(2, '0');
        previous.disabled = activeIndex === 0;
        next.disabled = activeIndex === slides.length - 1;
        if (scroll) {
            slides[activeIndex].scrollIntoView({
                behavior: reducedMotion.matches ? 'instant' : 'smooth',
                block: 'nearest',
                inline: 'start',
            });
        }
    }

    previous.addEventListener('click', () => select(activeIndex - 1, true));
    next.addEventListener('click', () => select(activeIndex + 1, true));
    track.addEventListener('keydown', event => {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
        event.preventDefault();
        select(activeIndex + (event.key === 'ArrowRight' ? 1 : -1), true);
    });
    track.addEventListener('scroll', () => {
        cancelAnimationFrame(scrollFrame);
        scrollFrame = requestAnimationFrame(() => {
            const index = Math.round(track.scrollLeft / track.clientWidth);
            select(index);
        });
    }, { passive: true });
    select(0);
}
