import './bootstrap';
import './navbar';
import './prediction';
import './charts-dataset';
import './charts-analysis';
import './charts-model';

document.addEventListener('DOMContentLoaded', () => {
    // Konfigurasi animasi & tema default Chart.js
    if (window.Chart) {
        Chart.defaults.color = '#6B7280';
        Chart.defaults.borderColor = '#E5E7EB';
        Chart.defaults.font.family = "'Space Grotesk', system-ui, sans-serif";
        Chart.defaults.animation = {
            duration: 650,
            easing: 'easeOutQuart',
        };
        Chart.defaults.plugins.tooltip.backgroundColor = '#191A23';
        Chart.defaults.plugins.tooltip.titleColor = '#FFFFFF';
        Chart.defaults.plugins.tooltip.bodyColor = '#FFFFFF';
        Chart.defaults.plugins.tooltip.padding = 10;
        Chart.defaults.plugins.tooltip.cornerRadius = 8;
    }

    // Sistem Scroll Reveal berbasis IntersectionObserver
    const revealTargets = document.querySelectorAll('.reveal, .fade-up, .fade-in, .stagger-item');
    if (revealTargets.length === 0) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealTargets.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    // Terapkan stagger delay ringan pada elemen .stagger-item dalam parent yang sama
    const parentGroups = new Map();
    document.querySelectorAll('.stagger-item').forEach((el) => {
        const parent = el.parentElement;
        const idx = parentGroups.get(parent) || 0;
        el.style.transitionDelay = `${Math.min(idx * 65, 390)}ms`;
        parentGroups.set(parent, idx + 1);
    });

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.08,
            rootMargin: '0px 0px -30px 0px',
        }
    );

    revealTargets.forEach((el) => observer.observe(el));
});
