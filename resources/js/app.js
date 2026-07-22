import './bootstrap';

import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// ─── Number Counter Animation ─────────────────────────────────────────────────
function animateCounter(el) {
    const target = parseInt(el.dataset.target, 10);
    if (isNaN(target)) return;

    const duration = 1400;
    const frameDuration = 1000 / 60;
    const totalFrames = Math.round(duration / frameDuration);
    let frame = 0;

    const easeOutQuad = (t) => t * (2 - t);

    const counter = setInterval(() => {
        frame++;
        const progress = easeOutQuad(frame / totalFrames);
        const current = Math.round(target * progress);
        el.textContent = current.toLocaleString('id-ID');

        if (frame === totalFrames) {
            clearInterval(counter);
            el.textContent = target.toLocaleString('id-ID');
        }
    }, frameDuration);
}

// ─── Scroll Reveal ────────────────────────────────────────────────────────────
function initScrollReveal() {
    const elements = document.querySelectorAll('.reveal');
    if (!elements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    elements.forEach(el => observer.observe(el));
}

// ─── Counter Init via IntersectionObserver ────────────────────────────────────
function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    counters.forEach(el => {
        const val = el.getAttribute('data-counter') || el.textContent.replace(/\D/g, '') || '0';
        el.dataset.target = val;
        el.textContent = '0';
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                animateCounter(el);
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.1 });

    counters.forEach(el => observer.observe(el));
}

// ─── Progress Bar Animate on View ────────────────────────────────────────────
function initProgressBars() {
    const bars = document.querySelectorAll('.progress-bar');
    if (!bars.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const bar = entry.target;
                const target = bar.style.width;
                bar.style.width = '0%';
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        bar.style.width = target;
                    });
                });
                observer.unobserve(bar);
            }
        });
    }, { threshold: 0.3 });

    bars.forEach(bar => observer.observe(bar));
}

// ─── Sidebar Active Highlight (Mobile) ───────────────────────────────────────
function initSidebarToggle() {
    const toggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.getElementById('appSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    if (!toggle || !sidebar) return;

    window.toggleSidebar = function () {
        sidebar.classList.toggle('sidebar-open');
        if (overlay) overlay.classList.toggle('active');
    };

    window.closeSidebar = function () {
        sidebar.classList.remove('sidebar-open');
        if (overlay) overlay.classList.remove('active');
    };
}

// ─── Delete Modal Handler ─────────────────────────────────────────────────────
function initDeleteModal() {
    const deleteModal = document.getElementById('deleteModal');
    if (!deleteModal) return;

    deleteModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        if (!button) return;
        const url = button.getAttribute('data-url');
        const form = deleteModal.querySelector('form');
        if (form && url) form.setAttribute('action', url);
    });
}

// ─── Auto-dismiss Flash Alerts ────────────────────────────────────────────────
function initAutoDismissAlerts() {
    const alerts = document.querySelectorAll('.alert.fade.show');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });
}

// ─── Init Everything on DOM Ready ────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
    initCounters();
    initProgressBars();
    initSidebarToggle();
    initDeleteModal();
    initAutoDismissAlerts();
});
