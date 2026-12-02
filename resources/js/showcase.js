// Halaman produk (showcase): parallax latar, melayangnya foto produk, dan animasi muncul saat scroll.
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
const desktop = matchMedia('(min-width: 821px)');
const sections = [...document.querySelectorAll('[data-parallax]')];
const reveals = [...document.querySelectorAll('[data-reveal]')];

if (reducedMotion.matches || !('IntersectionObserver' in window)) {
    reveals.forEach(element => element.classList.add('is-in'));
} else {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
        if (entry.isIntersecting) { entry.target.classList.add('is-in'); observer.unobserve(entry.target); }
    }), { threshold: 0.2 });
    reveals.forEach(element => observer.observe(element));
}

if (sections.length && !reducedMotion.matches) {
    let queued = false;
    const update = () => {
        queued = false;
        if (!desktop.matches) return;
        const height = innerHeight;
        sections.forEach(section => {
            const rect = section.getBoundingClientRect();
            if (rect.bottom < -height || rect.top > height * 2) return;
            const progress = (rect.top + rect.height / 2 - height / 2) / height; // -1..1 di sekitar layar
            section.querySelector('[data-parallax-bg]')?.style.setProperty('--shift', `${(-progress * 120).toFixed(1)}px`);
            section.querySelector('[data-parallax-float]')?.style.setProperty('--float', `${(progress * 40).toFixed(1)}px`);
        });
    };
    const schedule = () => { if (!queued) { queued = true; requestAnimationFrame(update); } };
    addEventListener('scroll', schedule, { passive: true });
    addEventListener('resize', schedule);
    update();
}
