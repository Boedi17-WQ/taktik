import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ============================================================
// Sidebar Toggle
// ============================================================
Alpine.data('appShell', () => ({
    sidebarOpen: false,

    toggleSidebar() {
        this.sidebarOpen = !this.sidebarOpen;
        const sidebar = document.getElementById('app-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar)  sidebar.classList.toggle('is-open', this.sidebarOpen);
        if (overlay)  overlay.classList.toggle('is-open', this.sidebarOpen);
    },

    closeSidebar() {
        this.sidebarOpen = false;
        const sidebar = document.getElementById('app-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar)  sidebar.classList.remove('is-open');
        if (overlay)  overlay.classList.remove('is-open');
    },
}));

// ============================================================
// Number Ticker Animation
// ============================================================
Alpine.data('numberTicker', ({ target = 0, prefix = '', suffix = '', locale = 'id-ID', duration = 700 }) => ({
    display: prefix + '0' + suffix,

    start() {
        if (typeof target !== 'number' || isNaN(target)) {
            this.display = prefix + '0' + suffix;
            return;
        }
        const startTime = performance.now();
        const tick = (now) => {
            const elapsed  = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased    = 1 - Math.pow(1 - progress, 3); // ease-out cubic
            const current  = Math.round(eased * target);
            this.display = prefix + current.toLocaleString(locale) + suffix;
            if (progress < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    },
}));

// ============================================================
// Toast Notifications
// ============================================================
Alpine.data('toastManager', () => ({
    toasts: [],

    add(message, type = 'success', duration = 3500) {
        const id = Date.now();
        this.toasts.push({ id, message, type });
        setTimeout(() => this.remove(id), duration);
    },

    remove(id) {
        this.toasts = this.toasts.filter(t => t.id !== id);
    },
}));

// ============================================================
// Confirm Dialog (for destructive actions)
// ============================================================
Alpine.data('confirmDialog', ({ message = 'Apakah Anda yakin?', onConfirm = null } = {}) => ({
    open: false,
    message,
    onConfirm,

    show() { this.open = true; },
    cancel() { this.open = false; },
    confirm() {
        this.open = false;
        if (typeof this.onConfirm === 'function') this.onConfirm();
    },
}));

// ============================================================
// Magic Card Mouse Tracking
// ============================================================
document.addEventListener('mousemove', e => {
    for (const card of document.querySelectorAll('.magic-card')) {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        card.style.setProperty('--mouse-x', `${x}px`);
        card.style.setProperty('--mouse-y', `${y}px`);
    }
});

// ============================================================
// Auto-Select Form Input on Focus / Click
// ============================================================
const isAutoSelectable = (el) => {
    if (!el || typeof el.select !== 'function') return false;
    const type = (el.getAttribute('type') || '').toLowerCase();
    return (
        type === 'number' ||
        el.hasAttribute('data-auto-select') ||
        (el.classList && el.classList.contains('form-input') && !['date', 'datetime-local', 'checkbox', 'radio', 'file', 'color'].includes(type))
    );
};

document.addEventListener('focusin', (e) => {
    if (isAutoSelectable(e.target)) {
        setTimeout(() => {
            if (document.activeElement === e.target) {
                e.target.select();
            }
        }, 30);
    }
});

document.addEventListener('click', (e) => {
    if (isAutoSelectable(e.target)) {
        e.target.select();
    }
});

Alpine.start();
