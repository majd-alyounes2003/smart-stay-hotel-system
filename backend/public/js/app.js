/* ==========================================================================
   Smart Stay — front-end behaviour
   - Instant AR / EN / FA switching (no reload) using lang/*.json dictionaries
   - Sticky header, hero slider, reveal-on-scroll, gallery lightbox
   - Client-side form validation (the server validates everything again)
   ========================================================================== */
(function () {
    'use strict';

    const cfg = window.SS_CONFIG || { locale: document.documentElement.lang, locales: {} };
    const root = document.documentElement;
    const STORAGE_KEY = 'ss_locale';
    const dicts = {};

    /* ---------------- i18n ---------------- */

    function loadDict(locale) {
        if (!dicts[locale]) {
            dicts[locale] = fetch(cfg.dict.replace('{locale}', locale), { credentials: 'same-origin' })
                .then((r) => { if (!r.ok) throw new Error('dict ' + r.status); return r.json(); })
                .catch((e) => { delete dicts[locale]; throw e; });
        }
        return dicts[locale];
    }

    function pick(value, locale) {
        return value && typeof value === 'object' ? (value[locale] ?? Object.values(value)[0]) : value;
    }

    // Laravel-style ":name" placeholders; longest names first so ":room" never eats ":room_type".
    function format(text, params, locale) {
        if (!params) return text;
        return Object.keys(params).sort((a, b) => b.length - a.length)
            .reduce((s, k) => s.split(':' + k).join(String(pick(params[k], locale))), text);
    }

    function parseParams(el) {
        try { return el.dataset.i18nParams ? JSON.parse(el.dataset.i18nParams) : null; } catch (e) { return null; }
    }

    let current = cfg.locale;
    let currentDict = null;

    /** Translate a key with the active dictionary (used by page scripts such as the kitchen screen). */
    function t(key, params) {
        const text = currentDict && currentDict[key] !== undefined ? currentDict[key] : key;
        return format(text, params, current);
    }

    function translateTree(scope, dict, locale) {
        scope.querySelectorAll('[data-i18n]').forEach((el) => {
            const text = dict[el.dataset.i18n];
            if (text !== undefined) el.textContent = format(text, parseParams(el), locale);
        });
        // Attributes: data-i18n-placeholder="key", data-i18n-aria-label="key", data-i18n-content="key"…
        scope.querySelectorAll('*').forEach((el) => {
            for (const attr of el.attributes) {
                if (!attr.name.startsWith('data-i18n-') || attr.name === 'data-i18n-params') continue;
                const target = attr.name.slice(10);
                const text = dict[attr.value];
                if (text !== undefined) el.setAttribute(target, format(text, parseParams(el), locale));
            }
        });
        // Database content carries every language: data-tr='{"ar":"..","en":"..","fa":".."}'
        scope.querySelectorAll('[data-tr]').forEach((el) => {
            try { const v = JSON.parse(el.dataset.tr)[locale]; if (v !== undefined) el.textContent = v; } catch (e) { /* ignore */ }
        });
        scope.querySelectorAll('*').forEach((el) => {
            for (const attr of el.attributes) {
                if (!attr.name.startsWith('data-tr-')) continue;
                try { const v = JSON.parse(attr.value)[locale]; if (v !== undefined) el.setAttribute(attr.name.slice(8), v); } catch (e) { /* ignore */ }
            }
        });
    }

    function ensureFont(locale) {
        const id = 'font-' + locale;
        if (!document.getElementById(id) && cfg.fonts && cfg.fonts[locale]) {
            const link = document.createElement('link');
            link.rel = 'stylesheet'; link.id = id; link.href = cfg.fonts[locale];
            document.head.appendChild(link);
        }
    }

    function swapBootstrap(dir) {
        const css = document.getElementById('bs-css');
        if (!css || !cfg.css) return Promise.resolve();
        const href = cfg.css[dir];
        if (css.getAttribute('href') === href) return Promise.resolve();
        // Load the new stylesheet first, then drop the old one: no unstyled flash.
        return new Promise((resolve) => {
            const next = css.cloneNode();
            next.href = href;
            next.onload = () => { css.remove(); next.id = 'bs-css'; resolve(); };
            next.onerror = () => resolve();
            next.removeAttribute('id');
            css.after(next);
        });
    }

    function persist(locale) {
        try { localStorage.setItem(STORAGE_KEY, locale); } catch (e) { /* private mode */ }
        document.cookie = 'locale=' + locale + ';path=/;max-age=31536000;samesite=lax';
    }

    async function setLocale(locale, opts = {}) {
        if (!cfg.locales[locale]) return;
        persist(locale);
        if (locale === current && !opts.force) return;

        root.classList.add('is-switching');
        try {
            const dict = await loadDict(locale);
            const dir = cfg.locales[locale].dir;
            ensureFont(locale);
            await swapBootstrap(dir);

            root.lang = locale;
            root.dir = dir;
            current = locale;
            currentDict = dict;
            translateTree(document, dict, locale);

            document.querySelectorAll('[data-locale]').forEach((a) => {
                const on = a.dataset.locale === locale;
                a.classList.toggle('active', on);
                if (a.classList.contains('lang-btn')) on ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current');
            });
            // Keep a ?lang= in the address bar in step, so reloading or sharing keeps the language.
            const url = new URL(window.location.href);
            if (url.searchParams.has('lang')) { url.searchParams.set('lang', locale); history.replaceState(history.state, '', url); }
            document.dispatchEvent(new CustomEvent('ss:locale', { detail: { locale, dir } }));
        } catch (e) {
            // Dictionary unavailable (offline?): fall back to a normal page load in the new language.
            window.location.href = '/lang/' + locale;
        } finally {
            root.classList.remove('is-switching');
        }
    }

    function initI18n() {
        document.addEventListener('click', (e) => {
            const a = e.target.closest('a[data-locale]');
            if (!a) return;
            e.preventDefault();
            setLocale(a.dataset.locale);
        });

        // The server already honoured ?lang= and the cookie. The saved browser choice only
        // matters when neither exists (e.g. cookies were cleared since the last visit).
        let stored = null;
        try { stored = localStorage.getItem(STORAGE_KEY); } catch (e) { /* ignore */ }
        const explicit = new URLSearchParams(window.location.search).has('lang') || /(?:^|;\s*)locale=/.test(document.cookie);
        if (!explicit && stored && stored !== current && cfg.locales[stored]) {
            setLocale(stored);
        } else {
            persist(current);
        }

        loadDict(current).then((d) => { if (root.lang === current) currentDict = d; document.dispatchEvent(new CustomEvent('ss:ready')); }).catch(() => {});
        // Warm the other dictionaries so switching is instant.
        const warm = () => Object.keys(cfg.locales).forEach((l) => l !== current && loadDict(l).catch(() => {}));
        ('requestIdleCallback' in window) ? requestIdleCallback(warm, { timeout: 3000 }) : setTimeout(warm, 1500);
    }

    /* ---------------- Header ---------------- */

    function initHeader() {
        const header = document.getElementById('siteHeader');
        const toTop = document.getElementById('backToTop');
        if (!header) return;
        const onScroll = () => {
            const y = window.scrollY;
            header.classList.toggle('is-scrolled', y > 40);
            if (toTop) toTop.classList.toggle('is-visible', y > 700);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        if (toTop) toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

        const nav = document.getElementById('mainNav');
        if (nav) {
            nav.addEventListener('show.bs.collapse', () => header.classList.add('menu-open'));
            nav.addEventListener('hidden.bs.collapse', () => header.classList.remove('menu-open'));
        }
    }

    /* ---------------- Hero slider ---------------- */

    function initHero() {
        const slides = Array.from(document.querySelectorAll('.hero-slide'));
        const dots = Array.from(document.querySelectorAll('.hero-dot'));
        if (slides.length < 2) return;
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let i = 0, timer = null;
        const go = (n) => {
            slides[i].classList.remove('is-active'); dots[i] && dots[i].classList.remove('is-active');
            i = (n + slides.length) % slides.length;
            const img = slides[i].querySelector('img[data-src]');
            if (img) { img.src = img.dataset.src; img.srcset = img.dataset.srcset || ''; img.removeAttribute('data-src'); }
            slides[i].classList.add('is-active'); dots[i] && dots[i].classList.add('is-active');
        };
        const play = () => { if (!reduce) timer = setInterval(() => go(i + 1), 7000); };
        dots.forEach((d, n) => d.addEventListener('click', () => { clearInterval(timer); go(n); play(); }));
        document.addEventListener('visibilitychange', () => { clearInterval(timer); if (!document.hidden) play(); });
        play();
    }

    /* ---------------- Reveal on scroll ---------------- */

    function initReveal() {
        const items = document.querySelectorAll('[data-reveal]');
        if (!('IntersectionObserver' in window)) { items.forEach((el) => el.classList.add('is-visible')); return; }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); } });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
        items.forEach((el) => io.observe(el));
    }

    /* ---------------- Images: graceful fallback ---------------- */

    function initImageFallback() {
        const fail = (img) => {
            img.classList.add('img-failed');
            if (img.parentElement) img.parentElement.classList.add('has-img-fallback');
        };
        document.addEventListener('error', (e) => { if (e.target.tagName === 'IMG') fail(e.target); }, true);
        document.querySelectorAll('img').forEach((img) => { if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) fail(img); });
    }

    /* ---------------- Flash toasts ---------------- */

    function initFlash() {
        document.querySelectorAll('[data-autohide]').forEach((el) => {
            const hide = () => { el.classList.add('is-hiding'); setTimeout(() => el.remove(), 400); };
            const timer = setTimeout(hide, 7000);
            const btn = el.querySelector('[data-dismiss-flash]');
            if (btn) btn.addEventListener('click', () => { clearTimeout(timer); hide(); });
        });
    }

    /* ---------------- Gallery: filters + lightbox ---------------- */

    function initGallery() {
        const items = Array.from(document.querySelectorAll('[data-lightbox]'));
        const box = document.getElementById('lightbox');
        if (!items.length || !box) return;

        document.querySelectorAll('[data-filter]').forEach((btn) => btn.addEventListener('click', () => {
            document.querySelectorAll('[data-filter]').forEach((b) => { b.classList.toggle('active', b === btn); b.setAttribute('aria-pressed', b === btn); });
            const f = btn.dataset.filter;
            items.forEach((it) => it.classList.toggle('is-hidden', f !== 'all' && it.dataset.category !== f));
        }));

        const img = box.querySelector('img');
        const cap = box.querySelector('figcaption');
        const count = box.querySelector('.lightbox-count');
        let list = [], idx = 0, lastFocus = null;

        const show = (n) => {
            idx = (n + list.length) % list.length;
            const it = list[idx];
            img.src = it.dataset.full;
            const caption = it.querySelector('.gallery-caption');
            img.alt = caption ? caption.textContent.trim() : '';
            cap.textContent = img.alt;
            count.textContent = (idx + 1) + ' / ' + list.length;
        };
        const open = (it) => {
            list = items.filter((x) => !x.classList.contains('is-hidden'));
            lastFocus = document.activeElement;
            show(list.indexOf(it));
            box.classList.add('is-open');
            box.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            box.querySelector('.lightbox-close').focus();
        };
        const close = () => {
            box.classList.remove('is-open');
            box.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (lastFocus) lastFocus.focus();
        };
        const rtl = () => root.dir === 'rtl';

        items.forEach((it) => it.addEventListener('click', () => open(it)));
        box.querySelector('.lightbox-close').addEventListener('click', close);
        box.querySelector('.lightbox-prev').addEventListener('click', () => show(idx - 1));
        box.querySelector('.lightbox-next').addEventListener('click', () => show(idx + 1));
        box.addEventListener('click', (e) => { if (e.target === box) close(); });
        document.addEventListener('keydown', (e) => {
            if (!box.classList.contains('is-open')) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowRight') show(idx + (rtl() ? -1 : 1));
            if (e.key === 'ArrowLeft') show(idx + (rtl() ? 1 : -1));
            if (e.key === 'Tab') { // keep focus inside the dialog
                const f = Array.from(box.querySelectorAll('button'));
                const first = f[0], last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        });
        let startX = null;
        box.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
        box.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 50) show(idx + ((dx < 0) !== rtl() ? 1 : -1));
            startX = null;
        });
    }

    /* ---------------- Forms ---------------- */

    const iso = (d) => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');

    function initDateRanges() {
        // <input data-checkin> + <input data-checkout> in the same form
        document.querySelectorAll('form').forEach((form) => {
            const ci = form.querySelector('[data-checkin]');
            const co = form.querySelector('[data-checkout]');
            if (!ci || !co) return;
            const sync = () => {
                if (!ci.value) return;
                const next = new Date(ci.value + 'T00:00:00'); next.setDate(next.getDate() + 1);
                co.min = iso(next);
                if (!co.value || co.value <= ci.value) co.value = iso(next);
            };
            ci.addEventListener('change', sync);
            sync();
        });
    }

    function initCapacity() {
        // Room select options carry data-capacity; the guests field follows it.
        document.querySelectorAll('[data-room-select]').forEach((sel) => {
            const form = sel.form;
            const guests = form && form.querySelector('[data-guests]');
            if (!guests) return;
            const apply = () => {
                const opt = sel.selectedOptions[0];
                const cap = opt && opt.dataset.capacity ? parseInt(opt.dataset.capacity, 10) : 10;
                guests.max = cap;
                if (parseInt(guests.value, 10) > cap) guests.value = cap;
                const hint = form.querySelector('[data-capacity-hint]');
                if (hint) {
                    hint.dataset.i18nParams = JSON.stringify({ count: cap });
                    if (currentDict) hint.textContent = t(hint.dataset.i18n, { count: cap });
                    else hint.textContent = hint.textContent.replace(/\d+/, cap);
                }
            };
            sel.addEventListener('change', apply);
            document.addEventListener('ss:ready', apply);
            apply();
        });
    }

    function initValidation() {
        document.querySelectorAll('form.needs-validation').forEach((form) => {
            form.addEventListener('submit', (e) => {
                const co = form.querySelector('[data-checkout]');
                const ci = form.querySelector('[data-checkin]');
                if (co && ci) co.setCustomValidity(co.value && ci.value && co.value <= ci.value ? 'after' : '');
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                    const bad = form.querySelector(':invalid');
                    if (bad) bad.focus({ preventScroll: false });
                } else {
                    const btn = form.querySelector('[type="submit"]');
                    if (btn) { btn.disabled = true; setTimeout(() => { btn.disabled = false; }, 8000); }
                }
                form.classList.add('was-validated');
            });
        });
    }

    function initConfirm() {
        // <form data-confirm="translation.key"> asks before submitting (cancel booking, check-out…)
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!form.dataset.confirm) return;
            let params = null;
            try { params = form.dataset.confirmParams ? JSON.parse(form.dataset.confirmParams) : null; } catch (x) { /* ignore */ }
            const key = form.dataset.confirm;
            const msg = currentDict && currentDict[key] !== undefined ? t(key, params) : (form.dataset.confirmText || key);
            if (!window.confirm(msg)) e.preventDefault();
        }, true);
    }

    function initTabsFromHash() {
        const hash = window.location.hash;
        if (!hash || !window.bootstrap) return;
        const trigger = document.querySelector('[data-bs-toggle="pill"][data-bs-target="' + hash + '"], [data-bs-toggle="tab"][data-bs-target="' + hash + '"]');
        if (trigger) window.bootstrap.Tab.getOrCreateInstance(trigger).show();
    }

    /* ---------------- Boot ---------------- */

    window.SS = { t, setLocale, get locale() { return current; }, loadDict };

    document.addEventListener('DOMContentLoaded', () => {
        initI18n();
        initHeader();
        initHero();
        initReveal();
        initImageFallback();
        initFlash();
        initGallery();
        initDateRanges();
        initCapacity();
        initValidation();
        initConfirm();
        initTabsFromHash();
    });
})();
