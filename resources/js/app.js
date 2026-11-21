import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

document.documentElement.classList.remove('no-js');

/* ───────── Medición (GA4 / Meta Pixel) con consentimiento ───────── */

const cfg = window.AM || {};
const CONSENT_KEY = 'am-consent';

function loadScript(src) {
    const s = document.createElement('script');
    s.async = true;
    s.src = src;
    document.head.appendChild(s);
}

function startAnalytics() {
    if (window.__amAnalytics) return;
    window.__amAnalytics = true;

    if (cfg.ga4) {
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('js', new Date());
        window.gtag('config', cfg.ga4, { anonymize_ip: true });
        loadScript(`https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(cfg.ga4)}`);
    }

    if (cfg.pixel) {
        /* eslint-disable */
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
        /* eslint-enable */
        window.fbq('init', cfg.pixel);
        window.fbq('track', 'PageView');
    }
}

/** Evento de embudo: va a GA4 y a Meta si están activos. */
window.amTrack = function (event, params = {}) {
    if (window.gtag) window.gtag('event', event, params);
    if (window.fbq) {
        const map = { generate_lead: 'Lead', schedule_meeting: 'Schedule', contact_whatsapp: 'Contact', cta_meeting: 'ViewContent' };
        if (map[event]) window.fbq('track', map[event], params);
        else window.fbq('trackCustom', event, params);
    }
};

const consent = localStorage.getItem(CONSENT_KEY);
if (!cfg.consentRequired || consent === 'yes') startAnalytics();

/* ───────── Campañas: guarda UTM de la primera visita para el formulario ───────── */

(function captureAttribution() {
    const params = new URLSearchParams(location.search);
    const keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'];
    const found = {};
    keys.forEach((k) => params.get(k) && (found[k] = params.get(k).slice(0, 150)));

    try {
        if (Object.keys(found).length) {
            localStorage.setItem('am-attr', JSON.stringify({ ...found, landing_page: location.pathname, t: Date.now() }));
        } else if (!localStorage.getItem('am-landing')) {
            localStorage.setItem('am-landing', location.pathname);
        }
    } catch (e) { /* modo privado */ }
})();

/* ───────── Componentes Alpine ───────── */

document.addEventListener('alpine:init', () => {
    Alpine.data('siteHeader', () => ({
        scrolled: false,
        open: false,
        init() {
            const onScroll = () => (this.scrolled = window.scrollY > 24);
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
            this.$watch('open', (v) => document.documentElement.classList.toggle('overflow-hidden', v));
        },
    }));

    Alpine.data('heroMedia', (videoOnMobile = false) => ({
        init() {
            const video = this.$refs.video;
            if (!video) return;
            const desktop = window.matchMedia('(min-width: 768px)').matches;
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if ((desktop || videoOnMobile) && !reduce) {
                video.querySelectorAll('source[data-src]').forEach((s) => (s.src = s.dataset.src));
                video.load();
                video.play().catch(() => {});
                video.addEventListener('playing', () => (video.style.opacity = 1), { once: true });
            }
        },
    }));

    Alpine.data('slider', (count, interval = 6) => ({
        current: 0,
        count,
        timer: null,
        init() {
            if (count > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.play();
        },
        play() {
            clearInterval(this.timer);
            this.timer = setInterval(() => this.next(), interval * 1000);
        },
        next() { this.current = (this.current + 1) % this.count; },
        prev() { this.current = (this.current - 1 + this.count) % this.count; },
        go(i) { this.current = i; this.play(); },
    }));

    /* Visor de fotos y videos (galería, obras) */
    Alpine.store('lightbox', {
        items: [],
        index: 0,
        open: false,
        show(items, index = 0) {
            this.items = items;
            this.index = index;
            this.open = true;
            document.documentElement.classList.add('overflow-hidden');
        },
        close() {
            this.open = false;
            document.documentElement.classList.remove('overflow-hidden');
        },
        next() { this.index = (this.index + 1) % this.items.length; },
        prev() { this.index = (this.index - 1 + this.items.length) % this.items.length; },
        get item() { return this.items[this.index] || {}; },
    });

    Alpine.data('filterGrid', () => ({
        active: 'all',
        set(key) {
            this.active = key;
            window.amTrack?.('filter_works', { filter: key });
        },
        visible(keys) {
            return this.active === 'all' || keys.split(' ').includes(this.active);
        },
    }));

    Alpine.data('consentBanner', () => ({
        show: false,
        init() {
            this.show = !!cfg.consentRequired && !localStorage.getItem(CONSENT_KEY) && (cfg.ga4 || cfg.pixel);
        },
        accept() {
            localStorage.setItem(CONSENT_KEY, 'yes');
            this.show = false;
            startAnalytics();
        },
        reject() {
            localStorage.setItem(CONSENT_KEY, 'no');
            this.show = false;
        },
    }));

    Alpine.data('leadForm', () => ({
        sending: false,
        init() {
            try {
                const attr = JSON.parse(localStorage.getItem('am-attr') || '{}');
                Object.entries(attr).forEach(([k, v]) => {
                    const input = this.$el.querySelector(`input[name="${k}"]`);
                    if (input) input.value = v;
                });
                const landing = this.$el.querySelector('input[name="landing_page"]');
                if (landing && !landing.value) landing.value = attr.landing_page || localStorage.getItem('am-landing') || '';
            } catch (e) { /* nada */ }
        },
        submit() {
            this.sending = true;
        },
    }));

    /* Calendly: se carga recién cuando la sección está cerca (página más rápida) */
    Alpine.data('calendly', (url) => ({
        loaded: false,
        init() {
            const io = new IntersectionObserver((entries) => {
                if (entries.some((e) => e.isIntersecting)) {
                    io.disconnect();
                    this.load();
                }
            }, { rootMargin: '400px' });
            io.observe(this.$el);
        },
        load() {
            if (window.Calendly) return this.render();
            const css = document.createElement('link');
            css.rel = 'stylesheet';
            css.href = 'https://assets.calendly.com/assets/external/widget.css';
            document.head.appendChild(css);
            const s = document.createElement('script');
            s.src = 'https://assets.calendly.com/assets/external/widget.js';
            s.async = true;
            s.onload = () => this.render();
            document.head.appendChild(s);
        },
        render() {
            window.Calendly.initInlineWidget({ url, parentElement: this.$refs.widget });
            this.loaded = true;
        },
    }));
});

/* Evento de Calendly: reunión agendada = conversión principal del embudo */
window.addEventListener('message', (e) => {
    if (e.origin === 'https://calendly.com' && e.data?.event === 'calendly.event_scheduled') {
        window.amTrack('schedule_meeting');
    }
});

/* Clics en botones con data-track */
document.addEventListener('click', (e) => {
    const el = e.target.closest('[data-track]');
    if (el) window.amTrack(el.dataset.track, { location: el.dataset.trackLocation || location.pathname });
});

/* Aparición suave al hacer scroll */
const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-in');
            io.unobserve(entry.target);
        }
    });
}, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });

function observeReveals() {
    document.querySelectorAll('.reveal:not(.is-in)').forEach((el) => io.observe(el));
}
observeReveals();

window.Alpine = Alpine;
Alpine.plugin(collapse);
Alpine.start();
