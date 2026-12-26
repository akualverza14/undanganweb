import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { animate, inView, hover } from 'motion';

gsap.registerPlugin(ScrollTrigger);

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const isDesktop = () => window.matchMedia('(min-width: 900px)').matches;

if (!reduceMotion) {
    document.documentElement.classList.add('js-motion');
}

/* 1. Menu: pil yang mengikuti kursor di desktop, panel di HP ------------- */

function initNav() {
    const nav = document.getElementById('desktop-nav');
    const pill = document.getElementById('nav-pill');
    const items = [...document.querySelectorAll('.nav-item')];

    if (nav && pill) {
        const showOn = (item) => {
            items.forEach((el) => el.classList.toggle('is-active', el === item));
            pill.style.width = `${item.offsetWidth}px`;
            pill.style.transform = `translate(${item.offsetLeft}px, -50%)`;
            pill.style.opacity = '1';
        };

        items.forEach((item) => {
            item.addEventListener('mouseenter', () => showOn(item));
            item.addEventListener('focus', () => showOn(item));
        });

        const hide = () => {
            items.forEach((el) => el.classList.remove('is-active'));
            pill.style.opacity = '0';
        };

        nav.addEventListener('mouseleave', hide);
        nav.addEventListener('focusout', (event) => {
            if (!nav.contains(event.relatedTarget)) hide();
        });
    }

    const button = document.getElementById('menu-btn');
    const panel = document.getElementById('mobile-menu');

    if (button && panel) {
        const setOpen = (open) => {
            panel.hidden = !open;
            button.setAttribute('aria-expanded', String(open));
        };

        button.addEventListener('click', () => setOpen(panel.hidden));
        panel.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
    }
}

/* 2. Hero: nama tamu di undangan ikut berubah saat diketik -------------- */

function initGuestDemo() {
    const input = document.getElementById('guest-input');
    const name = document.getElementById('guest-name');
    const url = document.getElementById('guest-url');

    if (!input || !name || !url) return;

    const slug = url.dataset.slug || 'julian-clara';
    const fallback = input.getAttribute('placeholder') || 'Tamu Undangan';

    const update = () => {
        const value = input.value.trim() || fallback;
        name.textContent = value;
        url.textContent = `/${slug}?to=${encodeURIComponent(value).replace(/%20/g, '+')}`;
    };

    input.addEventListener('input', update);
    update();
}

/* 3. Judul muncul per kata (GSAP + ScrollTrigger) ----------------------- */

function splitWords(el) {
    const text = el.textContent.trim().replace(/\s+/g, ' ');
    el.setAttribute('aria-label', text);
    el.innerHTML = text
        .split(' ')
        .map((word) => `<span class="w" aria-hidden="true"><span class="w-in">${word}</span></span>`)
        .join(' ');
    return el.querySelectorAll('.w-in');
}

function initHeadings() {
    const heroTitle = document.querySelector('[data-split="load"]');
    const titles = [...document.querySelectorAll('[data-split="scroll"]')];

    // Kata disiapkan tetap, supaya pembaca layar dan mode gerak-dikurangi tetap utuh.
    const heroWords = heroTitle ? splitWords(heroTitle) : null;
    const titleWords = titles.map((title) => ({ title, words: splitWords(title) }));

    if (reduceMotion) return;

    if (heroWords) {
        gsap.fromTo(
            heroWords,
            { yPercent: 110 },
            { yPercent: 0, duration: 0.9, ease: 'power4.out', stagger: 0.07, delay: 0.1 },
        );
    }

    const mm = gsap.matchMedia();

    mm.add({ desktop: '(min-width: 900px)', mobile: '(max-width: 899px)' }, (context) => {
        const { desktop } = context.conditions;

        titleWords.forEach(({ title, words }) => {
            gsap.fromTo(
                words,
                { yPercent: desktop ? 120 : 100 },
                {
                    yPercent: 0,
                    duration: desktop ? 0.9 : 0.7,
                    ease: 'power4.out',
                    stagger: desktop ? 0.06 : 0.04,
                    scrollTrigger: { trigger: title, start: desktop ? 'top 85%' : 'top 92%', once: true },
                },
            );
        });
    });
}

/* 4. Kartu tema: masuk saat terlihat, naik sedikit saat disentuh (Motion) */

function initThemeCards() {
    if (reduceMotion) return;

    const cards = [...document.querySelectorAll('.theme')];

    cards.forEach((card, index) => {
        inView(
            card,
            () => {
                const column = isDesktop() ? index % 4 : index % 2;
                animate(
                    card,
                    { opacity: [0, 1], y: [28, 0] },
                    { duration: 0.7, delay: column * 0.08, ease: [0.16, 1, 0.3, 1] },
                );
            },
            { amount: 0.2 },
        );

        const cover = card.querySelector('.theme-cover');

        if (cover) {
            hover(card, () => {
                animate(cover, { y: -6 }, { duration: 0.25, ease: 'easeOut' });
                return () => animate(cover, { y: 0 }, { duration: 0.25, ease: 'easeOut' });
            });
        }
    });
}

/* 5. Scroll halus (Lenis) + tautan jangkar ------------------------------- */

function initSmoothScroll() {
    if (reduceMotion) return;

    const lenis = new Lenis({ duration: 1.15, smoothWheel: true });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const id = link.getAttribute('href');
            const target = id.length > 1 ? document.querySelector(id) : null;
            if (!target) return;
            event.preventDefault();
            lenis.scrollTo(target);
        });
    });
}

initNav();
initGuestDemo();
initHeadings();
initThemeCards();
initSmoothScroll();
