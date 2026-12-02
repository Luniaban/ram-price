document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('site-navbar');

    // Efek bayangan halus pada navbar saat halaman digulir
    if (header) {
        const syncHeaderShadow = () => {
            const scrolled = window.scrollY > 12;
            header.classList.toggle('border-gray-200/80', scrolled);
            header.classList.toggle('shadow-xs', scrolled);
            header.classList.toggle('border-transparent', !scrolled);
        };
        window.addEventListener('scroll', syncHeaderShadow, { passive: true });
        syncHeaderShadow();
    }

    // Desktop Dynamic Dropdown (Dataset / Analisis Pasar / Performa Model / Dokumentasi)
    const wrapper = document.getElementById('dataset-dropdown-wrapper');
    const btn = document.getElementById('dataset-dropdown-btn');
    const menu = document.getElementById('dataset-dropdown-menu');
    const chevron = document.getElementById('dataset-chevron');

    function openDropdown() {
        if (!menu || !btn) return;
        menu.classList.remove('hidden', 'is-closing');
        requestAnimationFrame(() => {
            menu.classList.add('is-open');
        });
        btn.setAttribute('aria-expanded', 'true');
        if (chevron) chevron.classList.add('rotate-180');
    }

    function closeDropdown(restoreFocus = false) {
        if (!menu || !btn || menu.classList.contains('hidden')) return;
        menu.classList.remove('is-open');
        menu.classList.add('is-closing');
        btn.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.classList.remove('rotate-180');
        setTimeout(() => {
            if (!menu.classList.contains('is-open')) {
                menu.classList.add('hidden');
            }
        }, 150);
        if (restoreFocus) btn.focus();
    }

    if (btn && menu && wrapper) {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = btn.getAttribute('aria-expanded') === 'true';
            if (isOpen) {
                closeDropdown();
            } else {
                openDropdown();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                closeDropdown(true);
            }
        });

        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) {
                closeDropdown();
            }
        });
    }

    // Mobile Menu Toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            const isOpen = !mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden');
            mobileBtn.setAttribute('aria-expanded', String(!isOpen));
        });
    }

    // Mobile Dataset Submenu Toggle
    const mobileDsBtn = document.getElementById('mobile-dataset-btn');
    const mobileDsSub = document.getElementById('mobile-dataset-submenu');
    const mobileDsChev = document.getElementById('mobile-dataset-chevron');
    if (mobileDsBtn && mobileDsSub) {
        mobileDsBtn.addEventListener('click', () => {
            const isOpen = !mobileDsSub.classList.contains('hidden');
            mobileDsSub.classList.toggle('hidden');
            mobileDsBtn.setAttribute('aria-expanded', String(!isOpen));
            if (mobileDsChev) mobileDsChev.classList.toggle('rotate-180', !isOpen);
        });
    }
});
