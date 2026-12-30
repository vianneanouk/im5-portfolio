document.querySelectorAll('[data-slider]').forEach((slider) => {
    const track = slider.querySelector('.slider__track');
    const prev  = slider.querySelector('.slider__btn--prev');
    const next  = slider.querySelector('.slider__btn--next');

    const update = () => {
        const max = track.scrollWidth - track.clientWidth;
        prev.hidden = next.hidden = max <= 2; // nichts zu scrollen: keine Pfeile
        prev.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= max - 2;
    };

    prev.addEventListener('click', () => track.scrollBy({ left: -track.clientWidth, behavior: 'smooth' }));
    next.addEventListener('click', () => track.scrollBy({ left: track.clientWidth, behavior: 'smooth' }));
    track.addEventListener('scroll', update, { passive: true });

    new ResizeObserver(update).observe(track);
    track.querySelectorAll('img').forEach((img) => img.addEventListener('load', update));
    update();
});