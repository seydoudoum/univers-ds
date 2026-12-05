import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('#primary-navigation');
    const categoryMenu = document.querySelector('.mega-menu');
    const categoryTrigger = document.querySelector('.mega-menu__trigger');

    menuToggle?.addEventListener('click', () => {
        const isOpen = navigation?.classList.toggle('is-open') ?? false;
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Fermer le menu' : 'Ouvrir le menu');
    });

    categoryTrigger?.addEventListener('click', () => {
        const isOpen = categoryMenu?.classList.toggle('is-open') ?? false;
        categoryTrigger.setAttribute('aria-expanded', String(isOpen));
    });

    document.querySelectorAll('[data-tab-target]').forEach((tab) => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('[data-tab-target]').forEach((item) => {
                item.classList.remove('is-active');
                item.setAttribute('aria-selected', 'false');
            });
            document.querySelectorAll('.detail-tab-panel').forEach((panel) => {
                panel.classList.remove('is-active');
                panel.hidden = true;
            });

            tab.classList.add('is-active');
            tab.setAttribute('aria-selected', 'true');
            const panel = document.getElementById(tab.dataset.tabTarget);
            if (panel) {
                panel.hidden = false;
                panel.classList.add('is-active');
            }
        });
    });
});
