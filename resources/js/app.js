import './bootstrap';
import * as Turbo from '@hotwired/turbo';

document.documentElement.classList.add('js');

/* ─── SPA lifecycle registry ─────────────────────────────────
   Turbo swaps the body on every navigation — timers, observers
   and document-level listeners from the previous page must be
   torn down before the snapshot is cached, then everything is
   re-initialized fresh on turbo:load. */
const pageObservers = [];
const pageCleanups = [];

function trackObserver(observer) {
    pageObservers.push(observer);
    return observer;
}

function onPageCleanup(fn) {
    pageCleanups.push(fn);
}

/* ─── Scroll reveal engine ─────────────────────────────────── */
function initReveals() {
    const observer = trackObserver(new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    ));

    // Stagger siblings sharing a reveal-group parent
    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        group.querySelectorAll('[data-reveal]').forEach((el, i) => {
            el.style.setProperty('--reveal-delay', `${Math.min(i * 110, 660)}ms`);
        });
    });

    document.querySelectorAll('[data-reveal]').forEach((el) => observer.observe(el));
}

/* ─── Animated counters ────────────────────────────────────── */
function initCounters() {
    const easeOut = (t) => 1 - Math.pow(1 - t, 4);

    const observer = trackObserver(new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                const el = entry.target;
                observer.unobserve(el);

                const target = parseInt(el.dataset.count, 10);
                const duration = 2200;
                const start = performance.now();

                function tick(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    el.textContent = Math.round(easeOut(progress) * target).toLocaleString();

                    if (progress < 1) requestAnimationFrame(tick);
                }

                requestAnimationFrame(tick);
            });
        },
        { threshold: 0.4 }
    ));

    document.querySelectorAll('[data-count]').forEach((el) => observer.observe(el));
}

/* ─── Progress bars ────────────────────────────────────────── */
function initProgressBars() {
    const observer = trackObserver(new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const fill = entry.target;
                    fill.style.width = fill.dataset.progress + '%';
                    observer.unobserve(fill);
                }
            });
        },
        { threshold: 0.4 }
    ));

    document.querySelectorAll('.progress-fill').forEach((el) => observer.observe(el));
}

/* ─── Header scroll state ──────────────────────────────────── */
function initHeader() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    const update = () => header.classList.toggle('scrolled', window.scrollY > 30);
    update();
    window.addEventListener('scroll', update, { passive: true });
}

/* ─── Mobile drawer ────────────────────────────────────────── */
function initDrawer() {
    const drawer = document.querySelector('.mobile-drawer');
    const overlay = document.querySelector('.drawer-overlay');
    const openBtn = document.querySelector('[data-drawer-open]');
    const closeBtn = document.querySelector('[data-drawer-close]');
    if (!drawer || !openBtn) return;

    const open = () => {
        drawer.classList.add('open');
        overlay?.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const close = () => {
        drawer.classList.remove('open');
        overlay?.classList.add('hidden');
        document.body.style.overflow = '';
    };

    openBtn.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    overlay?.addEventListener('click', close);
    drawer.querySelectorAll('a').forEach((a) => a.addEventListener('click', close));
}

/* ─── Hero slider ──────────────────────────────────────────── */
function initHeroSlider() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;

    const slides = [...hero.querySelectorAll('.hero-slide')];
    const dots = [...hero.querySelectorAll('[data-slide-dot]')];
    if (slides.length === 0) return;

    let current = 0;
    let timer = null;
    const interval = 7000;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function activate(index) {
        slides.forEach((slide, i) => {
            const img = slide.querySelector('.hero-img');
            const video = slide.querySelector('[data-hero-video]');
            slide.classList.toggle('active', i === index);
            slide.style.opacity = i === index ? '1' : '0';
            slide.style.zIndex = i === index ? '2' : '1';

            if (video) {
                if (i === index && !reducedMotion) {
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            } else if (img) {
                img.style.animation = 'none';
                if (i === index) {
                    void img.offsetWidth; // restart ken burns
                    img.style.animation = '';
                }
            }
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-white', i === index);
            dot.classList.toggle('w-8', i === index);
            dot.classList.toggle('bg-white/40', i !== index);
            dot.classList.toggle('w-3', i !== index);
        });

        current = index;
    }

    function next() {
        activate((current + 1) % slides.length);
    }

    function start() {
        stop();
        timer = setInterval(next, interval);
    }

    function stop() {
        if (timer) clearInterval(timer);
    }

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            activate(i);
            start();
        });
    });

    hero.querySelector('[data-slide-prev]')?.addEventListener('click', () => {
        activate((current - 1 + slides.length) % slides.length);
        start();
    });

    hero.querySelector('[data-slide-next]')?.addEventListener('click', () => {
        activate((current + 1) % slides.length);
        start();
    });

    hero.addEventListener('mouseenter', stop);
    hero.addEventListener('mouseleave', start);

    // Touch swipe — arrows are hidden on mobile, so swiping is the
    // primary slide navigation on touch devices
    let touchX = null;
    let touchY = null;
    hero.addEventListener('touchstart', (e) => {
        touchX = e.touches[0].clientX;
        touchY = e.touches[0].clientY;
    }, { passive: true });
    hero.addEventListener('touchend', (e) => {
        if (touchX === null) return;
        const dx = e.changedTouches[0].clientX - touchX;
        const dy = e.changedTouches[0].clientY - touchY;
        touchX = null;
        touchY = null;
        // Horizontal swipes only, and decisive enough not to fight scrolling
        if (Math.abs(dx) < 50 || Math.abs(dx) < Math.abs(dy)) return;
        activate(dx < 0
            ? (current + 1) % slides.length
            : (current - 1 + slides.length) % slides.length);
        start();
    }, { passive: true });

    activate(0);
    start();

    // The interval survives a Turbo body swap unless cleared
    onPageCleanup(stop);
}

/* ─── Gallery filter + lightbox ────────────────────────────── */
function initGallery() {
    const grid = document.querySelector('[data-gallery-grid]');
    if (!grid) return;

    const items = [...grid.querySelectorAll('.gallery-item')];
    const chips = [...document.querySelectorAll('[data-filter]')];

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            const filter = chip.dataset.filter;

            chips.forEach((c) => {
                c.classList.toggle('bg-brand', c === chip);
                c.classList.toggle('text-white', c === chip);
                c.classList.toggle('border-brand', c === chip);
            });

            items.forEach((item) => {
                const show = filter === 'all' || item.dataset.category === filter;
                item.classList.toggle('filtered-out', !show);
            });
        });
    });

    // Lightbox
    const lightbox = document.querySelector('.lightbox');
    if (!lightbox) return;

    const lbImg = lightbox.querySelector('img');
    const lbCaption = lightbox.querySelector('.lightbox-caption');
    let visibleItems = [];
    let index = 0;

    function showAt(i) {
        const item = visibleItems[i];
        if (!item) return;
        index = i;
        lbImg.src = item.dataset.full;
        lbImg.alt = item.dataset.caption || '';
        lbCaption.textContent = item.dataset.caption || '';
    }

    function openLb(item) {
        visibleItems = items.filter((it) => !it.classList.contains('filtered-out'));
        showAt(visibleItems.indexOf(item));
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeLb() {
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
    }

    items.forEach((item) => item.addEventListener('click', () => openLb(item)));

    lightbox.querySelector('[data-lb-close]')?.addEventListener('click', closeLb);
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLb();
    });

    lightbox.querySelector('[data-lb-prev]')?.addEventListener('click', (e) => {
        e.stopPropagation();
        showAt((index - 1 + visibleItems.length) % visibleItems.length);
    });

    lightbox.querySelector('[data-lb-next]')?.addEventListener('click', (e) => {
        e.stopPropagation();
        showAt((index + 1) % visibleItems.length);
    });

    const onKeydown = (e) => {
        if (!lightbox.classList.contains('open')) return;
        if (e.key === 'Escape') closeLb();
        if (e.key === 'ArrowLeft') showAt((index - 1 + visibleItems.length) % visibleItems.length);
        if (e.key === 'ArrowRight') showAt((index + 1) % visibleItems.length);
    };

    document.addEventListener('keydown', onKeydown);

    // Document-level listeners survive the body swap — remove them
    onPageCleanup(() => {
        document.removeEventListener('keydown', onKeydown);
        document.body.style.overflow = '';
    });
}

/* ─── Copy to clipboard ────────────────────────────────────── */
function initClipboard() {
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.dataset.copy;
            try {
                await navigator.clipboard.writeText(text);
            } catch {
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
            }

            const original = btn.innerHTML;
            btn.innerHTML = btn.dataset.copiedLabel || 'Copied!';
            btn.classList.add('copied');
            setTimeout(() => {
                btn.innerHTML = original;
                btn.classList.remove('copied');
            }, 2000);
        });
    });
}

/* ─── GSAP-enhanced parallax (progressive enhancement) ─────── */
function initGsap() {
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    gsap.registerPlugin(ScrollTrigger);

    document.querySelectorAll('[data-parallax]').forEach((el) => {
        const speed = parseFloat(el.dataset.parallax || '0.15');
        gsap.to(el, {
            yPercent: speed * 100,
            ease: 'none',
            scrollTrigger: {
                trigger: el.closest('[data-parallax-section]') || el,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 1.2,
            },
        });
    });
}

/* ─── Donation modal ─────────────────────────────────────────
   Every link to /donate opens the modal instead of navigating
   (progressive enhancement — without JS the page still works). */
function initDonateModal() {
    const modal = document.querySelector('[data-donate-modal]');
    if (!modal) return;

    const dialog = modal.querySelector('.donate-modal-dialog');
    const formView = modal.querySelector('[data-modal-form-view]');
    const successView = modal.querySelector('[data-modal-success-view]');
    const form = modal.querySelector('[data-pledge-form]');
    const onDonatePage = window.location.pathname.replace(/\/$/, '') === '/donate';

    function open() {
        // Always reopen on the form view
        formView.classList.remove('hidden');
        successView.classList.add('hidden');
        modal.classList.remove('invisible', 'opacity-0');
        modal.setAttribute('aria-hidden', 'false');
        requestAnimationFrame(() => {
            dialog.classList.remove('translate-y-6', 'scale-[0.97]');
            // Apply scroll-lock after all click handlers settle (e.g. the
            // mobile drawer resets overflow when its own link closes it)
            document.body.style.overflow = 'hidden';
        });
        modal.querySelector('input[name="name"]')?.focus({ preventScroll: true });
    }

    function close() {
        modal.classList.add('invisible', 'opacity-0');
        modal.setAttribute('aria-hidden', 'true');
        dialog.classList.add('translate-y-6', 'scale-[0.97]');
        document.body.style.overflow = '';
    }

    // Intercept every /donate link site-wide (unless opted out or already there)
    const onClick = (e) => {
        const link = e.target.closest('a[href]');
        if (!link) return;
        if (link.hasAttribute('data-no-donate-modal')) return;
        if (onDonatePage) return;

        let url;
        try {
            url = new URL(link.href);
        } catch {
            return;
        }
        if (url.origin !== window.location.origin) return;
        if (url.pathname.replace(/\/$/, '') !== '/donate') return;

        e.preventDefault();
        e.stopPropagation();
        open();
    };
    document.addEventListener('click', onClick, true);

    modal.querySelectorAll('[data-donate-close]').forEach((el) => {
        el.addEventListener('click', close);
    });

    // Backdrop close — the overlay sits beneath the full-size scroll
    // container, so listen there and close only outside the dialog
    const scrollContainer = modal.querySelector('[data-modal-scroll]')?.closest('.absolute.inset-0');
    scrollContainer?.addEventListener('click', (e) => {
        if (!e.target.closest('.donate-modal-dialog')) close();
    });

    const onKeydown = (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('invisible')) close();
    };
    document.addEventListener('keydown', onKeydown);

    // Quick-amount chips
    modal.querySelectorAll('[data-amount-chip]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const input = form.querySelector('input[name="amount"]');
            if (input) {
                input.value = chip.dataset.amountChip;
                input.focus();
            }
        });
    });

    // AJAX pledge submission — success stays inside the modal
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Native validation first
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const submitBtn = form.querySelector('[data-pledge-submit]');
        const label = submitBtn.querySelector('[data-submit-label]');
        const original = label.textContent;
        submitBtn.disabled = true;
        label.textContent = 'Sending…';

        // Clear previous errors
        form.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
            el.classList.add('hidden');
        });

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'application/json',
                },
            });

            if (res.status === 422) {
                const json = await res.json();
                const errors = json.errors || {};
                Object.entries(errors).forEach(([field, msgs]) => {
                    const slot = form.querySelector(`[data-error-for="${field}"]`) || form.querySelector('[data-error-for="general"]');
                    if (slot) {
                        slot.textContent = msgs[0];
                        slot.classList.remove('hidden');
                    }
                });
                return;
            }

            if (!res.ok) throw new Error('Unexpected response');

            const json = await res.json();
            const nameSlot = successView.querySelector('[data-success-name]');
            if (nameSlot && json.name) nameSlot.textContent = ', ' + json.name.split(' ')[0];

            form.reset();
            formView.classList.add('hidden');
            successView.classList.remove('hidden');
            modal.querySelector('[data-modal-scroll]').scrollTop = 0;
        } catch {
            const general = form.querySelector('[data-error-for="general"]');
            if (general) {
                general.textContent = 'Something went wrong — please try again.';
                general.classList.remove('hidden');
            }
        } finally {
            submitBtn.disabled = false;
            label.textContent = original;
        }
    });

    // Document listeners survive the Turbo body swap — clean them up
    onPageCleanup(() => {
        document.removeEventListener('click', onClick, true);
        document.removeEventListener('keydown', onKeydown);
        document.body.style.overflow = '';
    });
}

/* ─── Boot — fires on first load AND every Turbo navigation ── */
function bootPage() {
    initReveals();
    initCounters();
    initProgressBars();
    initHeader();
    initDrawer();
    initHeroSlider();
    initGallery();
    initClipboard();
    initDonateModal();
    initGsap();
}

document.addEventListener('turbo:load', bootPage);

/* ─── Teardown — runs before Turbo snapshots the page ──────── */
document.addEventListener('turbo:before-cache', () => {
    // Run registered cleanups (slider timers, document listeners)
    pageCleanups.splice(0).forEach((fn) => {
        try {
            fn();
        } catch {
            /* never block navigation */
        }
    });

    // Disconnect observers watching soon-to-be-detached elements
    pageObservers.splice(0).forEach((observer) => observer.disconnect());

    // Kill GSAP scroll triggers bound to outgoing elements
    if (typeof ScrollTrigger !== 'undefined') {
        ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
    }

    // Reset animation state so the cached snapshot re-plays fresh
    document.querySelectorAll('[data-reveal].revealed').forEach((el) => {
        el.classList.remove('revealed');
        el.style.removeProperty('--reveal-delay');
    });
    document.querySelectorAll('[data-count]').forEach((el) => (el.textContent = '0'));
    document.querySelectorAll('.progress-fill').forEach((el) => (el.style.width = '0'));

    // Reset hero slides to pre-boot state
    document.querySelectorAll('.hero-slide').forEach((slide) => {
        slide.classList.remove('active');
        slide.style.opacity = '0';
    });

    // Close anything that leaves the body scroll-locked
    document.querySelector('.mobile-drawer')?.classList.remove('open');
    document.querySelector('.drawer-overlay')?.classList.add('hidden');
    document.querySelector('.lightbox')?.classList.remove('open');
    const modal = document.querySelector('[data-donate-modal]');
    if (modal) {
        modal.classList.add('invisible', 'opacity-0');
        modal.setAttribute('aria-hidden', 'true');
    }
    document.body.style.overflow = '';
});
