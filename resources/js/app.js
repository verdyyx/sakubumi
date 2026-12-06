import './bootstrap';
import Chart from 'chart.js/auto';

window.Chart = Chart;

document.addEventListener('DOMContentLoaded', () => {
    // 1. Toggle navigasi publik di layar kecil
    const navToggle = document.querySelector('[data-nav-toggle]');
    const siteNav = document.querySelector('[data-site-nav]');
    if (navToggle && siteNav) {
        navToggle.addEventListener('click', () => {
            const terbuka = siteNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        });
    }

    // 2. Toggle sidebar geser di dashboard
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const openBtn = document.querySelector('[data-sidebar-open]');
    const closeBtn = document.querySelector('[data-sidebar-close]');

    const toggleSidebar = (buka) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('is-open', buka);
        backdrop.classList.toggle('is-open', buka);
    };

    if (openBtn) openBtn.addEventListener('click', () => toggleSidebar(true));
    if (closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
    if (backdrop) backdrop.addEventListener('click', () => toggleSidebar(false));

    // 3. Loading state pada form submit
    document.querySelectorAll('form[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) return;
            btn.disabled = true;
            btn.classList.add('is-loading');
            const label = btn.getAttribute('data-loading-text') || 'Memproses...';
            btn.innerHTML = `<span class="btn-spinner" aria-hidden="true"></span><span>${label}</span>`;
        });
    });

    // 4. Modal konfirmasi sebelum aksi destruktif
    const modal = document.querySelector('[data-confirm-modal]');
    const modalMessage = document.querySelector('[data-confirm-message]');
    const modalCancel = document.querySelector('[data-confirm-cancel]');
    const modalOk = document.querySelector('[data-confirm-ok]');
    let pendingForm = null;

    if (modal && modalMessage && modalCancel && modalOk) {
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (form.dataset.confirmed === 'true') {
                    return;
                }
                event.preventDefault();
                pendingForm = form;
                modalMessage.textContent = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan tindakan ini?';
                modal.classList.add('is-open');
                modalOk.focus();
            });
        });

        const tutupModal = () => {
            modal.classList.remove('is-open');
            pendingForm = null;
        };

        modalCancel.addEventListener('click', tutupModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) tutupModal();
        });

        modalOk.addEventListener('click', () => {
            if (!pendingForm) return;
            const formToSubmit = pendingForm;
            formToSubmit.dataset.confirmed = 'true';
            tutupModal();
            formToSubmit.requestSubmit();
        });
    }
});

function initHargaSlider() {
    const root = document.getElementById('katalog-ringkas');
    if (!root) return;

    const track = root.querySelector('.harga-slider__track');
    const prev = root.querySelector('[data-slider-prev]');
    const next = root.querySelector('[data-slider-next]');
    if (!track || !prev || !next) return;

    const update = () => {
        prev.disabled = track.scrollLeft <= 4;
        next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    };
    const geser = (arah) =>
        track.scrollBy({ left: arah * track.clientWidth * 0.9, behavior: 'smooth' });

    prev.addEventListener('click', () => geser(-1));
    next.addEventListener('click', () => geser(1));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
}

document.addEventListener('DOMContentLoaded', initHargaSlider);