(() => {
    const defaults = {
        theme: 'light', position: 'top-right', duration: 4500, maxToasts: 5,
        newestOnTop: true, closeButton: true, progressBar: true, pauseOnHover: true,
        dismissible: true, gap: 12, offset: 24, zIndex: 99999, animations: true,
        icons: true
    };
    const containers = new Map();
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }[c]));
    const positions = ['top-left','top-center','top-right','bottom-left','bottom-center','bottom-right'];

    function container(position, options) {
        if (containers.has(position)) return containers.get(position);
        const el = document.createElement('div');
        el.className = `sn-container sn-${positions.includes(position) ? position : 'top-right'}`;
        el.setAttribute('aria-live', 'polite');
        el.style.setProperty('--sn-gap', `${options.gap ?? defaults.gap}px`);
        el.style.setProperty('--sn-offset', `${options.offset ?? defaults.offset}px`);
        el.style.setProperty('--sn-z', options.zIndex ?? defaults.zIndex);
        document.body.appendChild(el);
        containers.set(position, el);
        return el;
    }

    function show(type, message, opts = {}) {
        const o = {...defaults, ...opts, type, message};
        const host = container(o.position, o);
        const toast = document.createElement('article');
        toast.className = `sn-toast sn-${esc(type)} sn-theme-${o.theme}`;
        toast.style.setProperty('--sn-accent', o.accent || accent(type));
        toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
        const icon = o.icons === false ? '' : `<span class="sn-icon">${esc(o.icon || symbol(type))}</span>`;
        const close = o.dismissible === false ? '' : `<button class="sn-close" type="button" aria-label="Dismiss">×</button>`;
        const title = o.title ? `<strong class="sn-title">${esc(o.title)}</strong>` : '';
        const action = o.action?.label ? `<button class="sn-action" type="button">${esc(o.action.label)}</button>` : '';
        toast.innerHTML = `${icon}<div class="sn-content">${title}<div class="sn-message">${esc(message)}</div>${action}</div>${close}${o.progressBar !== false && o.progress !== false && Number(o.duration) > 0 ? '<div class="sn-progress"></div>' : ''}`;
        host.prepend(toast);
        requestAnimationFrame(() => toast.classList.add('sn-visible'));
        const remove = () => {
            if (!toast.isConnected) return;
            toast.classList.remove('sn-visible');
            setTimeout(() => toast.remove(), 220);
        };
        toast.querySelector('.sn-close')?.addEventListener('click', remove);
        toast.querySelector('.sn-action')?.addEventListener('click', () => {
            try { o.action?.onClick?.(); } finally { if (o.action?.dismiss !== false) remove(); }
        });
        let timer;
        const start = () => {
            if (Number(o.duration) <= 0) return;
            const bar = toast.querySelector('.sn-progress');
            if (bar) {
                bar.style.transitionDuration = `${o.duration}ms`;
                requestAnimationFrame(() => { bar.style.transform = 'scaleX(0)'; });
            }
            timer = setTimeout(remove, o.duration);
        };
        if (o.pauseOnHover !== false) {
            toast.addEventListener('mouseenter', () => { clearTimeout(timer); const bar = toast.querySelector('.sn-progress'); if (bar) { const width = getComputedStyle(bar).transform; bar.style.transitionDuration = '0ms'; bar.style.transform = width; } });
            toast.addEventListener('mouseleave', start);
        }
        start();
        const limit = Number(o.maxToasts || defaults.maxToasts);
        while (host.children.length > limit) host.lastElementChild?.remove();
        return { id: o.id || null, dismiss: remove, element: toast };
    }

    function accent(type) { return ({success:'#16a34a',info:'#2563eb',warning:'#d97706',error:'#dc2626',loading:'#6366f1'})[type] || '#2563eb'; }
    function symbol(type) { return ({success:'✓',info:'i',warning:'!',error:'×',loading:'…'})[type] || '•'; }

    const api = {
        show,
        success: (m,o={}) => show('success',m,o),
        info: (m,o={}) => show('info',m,o),
        warning: (m,o={}) => show('warning',m,o),
        error: (m,o={}) => show('error',m,o),
        loading: (m,o={}) => show('loading',m,{duration:0,...o}),
        custom: (t,m,o={}) => show(t,m,o),
        clear: () => document.querySelectorAll('.sn-toast').forEach(el => el.remove())
    };
    window.SamaunNotify = api;
    window.notify = api;

    function boot() {
        (window.__SAMAUN_NOTIFY_QUEUE__ || []).forEach(item => show(item.type, item.message, item));
        window.__SAMAUN_NOTIFY_QUEUE__ = [];
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
    else boot();

    document.addEventListener('livewire:init', () => {
        if (window.Livewire) Livewire.on('samaun-notify', event => {
            const item = event.toast || event;
            show(item.type || 'info', item.message || '', item);
        });
    });
    document.addEventListener('samaun-notify', e => {
        const item = e.detail || {};
        show(item.type || 'info', item.message || '', item);
    });
})();