const lifestyleGalleries = document.querySelectorAll('[data-lifestyle-gallery]');

lifestyleGalleries.forEach((gallery) => {
    const panels = [...gallery.querySelectorAll('.product-lifestyle__panel')];
    const featuredPanel = gallery.querySelector('.product-lifestyle__panel--featured');

    const activatePanel = (panel) => {
        panels.forEach((item) => item.classList.toggle('is-active', item === panel));
    };

    panels.forEach((panel) => {
        panel.addEventListener('pointerenter', () => activatePanel(panel));
        panel.addEventListener('focus', () => activatePanel(panel));
        panel.addEventListener('click', () => activatePanel(panel));
    });

    gallery.addEventListener('pointerleave', () => {
        if (featuredPanel) activatePanel(featuredPanel);
    });

    if (!('IntersectionObserver' in window)) {
        gallery.classList.add('is-visible');
        return;
    }

    const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        gallery.classList.add('is-visible');
        observer.disconnect();
    }, { threshold: 0.18 });

    observer.observe(gallery);
});
