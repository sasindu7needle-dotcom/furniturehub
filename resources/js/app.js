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

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const input = document.getElementById(toggle.getAttribute('aria-controls'));

    if (!input) return;

    toggle.addEventListener('click', () => {
        const shouldShow = input.type === 'password';
        input.type = shouldShow ? 'text' : 'password';
        toggle.textContent = shouldShow ? 'Hide password' : 'Show password';
        toggle.setAttribute('aria-pressed', String(shouldShow));
    });
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

document.querySelectorAll('[data-open-details]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const details = document.getElementById(trigger.dataset.openDetails);

        if (details?.tagName === 'DETAILS') details.open = true;
    });
});

document.querySelectorAll('[data-color-swatches]').forEach((editor) => {
    const list = editor.querySelector('[data-color-list]');
    const template = editor.querySelector('[data-color-template]');
    const addButton = editor.querySelector('[data-add-color]');
    const countLabel = editor.querySelector('[data-color-count]');
    const emptyMessage = editor.querySelector('[data-no-colors]');
    const maximum = Number(editor.dataset.maxColors || 8);

    if (!list || !template || !addButton) return;

    const synchronize = () => {
        const items = [...list.querySelectorAll('[data-color-item]')];

        items.forEach((item, index) => {
            item.querySelector('input[type="color"]')?.setAttribute('aria-label', `Colour ${index + 1}`);
            item.querySelector('[data-remove-color]')?.setAttribute('aria-label', `Remove colour ${index + 1}`);
        });

        addButton.disabled = items.length >= maximum;
        if (countLabel) countLabel.textContent = `${items.length} of ${maximum} colours`;
        emptyMessage?.classList.toggle('hidden', items.length !== 0);
    };

    addButton.addEventListener('click', () => {
        if (list.querySelectorAll('[data-color-item]').length >= maximum) return;

        const fragment = template.content.cloneNode(true);
        const input = fragment.querySelector('input[type="color"]');
        list.append(fragment);
        synchronize();
        input?.focus();
    });

    list.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-color]');
        if (!removeButton) return;

        removeButton.closest('[data-color-item]')?.remove();
        synchronize();
    });

    synchronize();
});
