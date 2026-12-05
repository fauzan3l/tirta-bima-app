// public/js/beranda.js

(function applyInitialTheme() {
    try {
        const saved = localStorage.getItem('tb-theme');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (saved === 'dark' || (!saved && prefersDark)) {
            document.documentElement.classList.add('dark');
        }
    } catch (e) {
        // Abaikan jika localStorage tidak tersedia
    }
})();

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initBerandaDrawer();
    initMobileAccordions();
    initScrollReveal();
    initProgramTabs();
    initCompactCountdown();
    initFaqAccordion();
    initEventFilters();
});

/**
 * Accordion submenu di Mobile Drawer (Profil & Program)
 */
function initMobileAccordions() {
    document.querySelectorAll('[data-accordion-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-accordion-toggle');
            const panel = targetId ? document.getElementById(targetId) : null;
            const chevron = btn.querySelector('.accordion-chevron');
            if (!panel) return;

            const isHidden = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !isHidden);
            if (chevron) {
                chevron.classList.toggle('rotate-180', isHidden);
            }
        });
    });
}

/**
 * Mode Gelap / Terang (Tersimpan di localStorage)
 */
function initThemeToggle() {
    const buttons = document.querySelectorAll('[data-theme-toggle]');
    if (!buttons.length) return;

    const syncButtons = (isDark) => {
        buttons.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('title', isDark ? 'Ganti ke Mode Terang' : 'Ganti ke Mode Gelap');
            const icon = btn.querySelector('.theme-icon');
            const label = btn.querySelector('.theme-label');
            if (icon) {
                icon.classList.toggle('fa-sun', isDark);
                icon.classList.toggle('fa-moon', !isDark);
            }
            if (label) {
                label.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
            }
        });
    };

    syncButtons(document.documentElement.classList.contains('dark'));

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            try {
                localStorage.setItem('tb-theme', isDark ? 'dark' : 'light');
            } catch (e) {
                // Abaikan jika localStorage tidak tersedia
            }
            syncButtons(isDark);
        });
    });
}

/**
 * Mobile Bottom Sheet (naik dari bawah saat tombol Menu ditekan)
 */
function toggleBerandaSheet(open) {
    const sheet = document.getElementById('beranda-bottom-sheet');
    const overlay = document.getElementById('beranda-sheet-overlay');
    if (!sheet || !overlay) return;

    if (open) {
        sheet.classList.remove('translate-y-full');
        overlay.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    } else {
        sheet.classList.add('translate-y-full');
        overlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

function initBerandaDrawer() {
    const openBtn = document.getElementById('btn-open-sheet');
    const closeBtn = document.getElementById('btn-close-sheet');
    const overlay = document.getElementById('beranda-sheet-overlay');
    const sheet = document.getElementById('beranda-bottom-sheet');

    if (openBtn) {
        openBtn.addEventListener('click', () => {
            const isClosed = sheet && sheet.classList.contains('translate-y-full');
            toggleBerandaSheet(isClosed);
        });
    }
    if (closeBtn) closeBtn.addEventListener('click', () => toggleBerandaSheet(false));
    if (overlay) overlay.addEventListener('click', () => toggleBerandaSheet(false));

    if (sheet) {
        sheet.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => toggleBerandaSheet(false));
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') toggleBerandaSheet(false);
    });
}

/**
 * Scroll Reveal Animation via IntersectionObserver
 */
function initScrollReveal() {
    const elements = document.querySelectorAll('.reveal-up');
    if (!elements.length) return;

    if (!('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

/**
 * Tab Switcher Program Pembinaan (Learn To Swim / Intermediate / Champions)
 */
function initProgramTabs() {
    const buttons = document.querySelectorAll('[data-program-tab]');
    const panels = document.querySelectorAll('[data-program-panel]');
    if (!buttons.length || !panels.length) return;

    const activateTab = (tabKey) => {
        buttons.forEach((btn) => {
            const isMatch = btn.dataset.programTab === tabKey;
            btn.classList.toggle('is-active', isMatch);
            btn.setAttribute('aria-selected', String(isMatch));
        });

        panels.forEach((panel) => {
            const isMatch = panel.dataset.programPanel === tabKey;
            panel.classList.toggle('hidden', !isMatch);
        });
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => activateTab(btn.dataset.programTab));
    });
}

/**
 * Hitung Mundur Ringkas untuk Kartu Event di Bento Hero
 */
function initCompactCountdown() {
    const wrap = document.getElementById('bento-event-timer');
    if (!wrap) return;

    const targetIso = wrap.dataset.target;
    const elDays = document.getElementById('timer-days');
    const elHours = document.getElementById('timer-hours');
    const elMins = document.getElementById('timer-mins');
    const elSecs = document.getElementById('timer-secs');

    if (!targetIso || !elDays || !elHours || !elMins || !elSecs) return;

    const targetMs = new Date(targetIso).getTime();
    const pad = (val) => String(Math.max(0, Math.floor(val))).padStart(2, '0');

    const updateTimer = () => {
        const diff = targetMs - Date.now();
        if (isNaN(targetMs) || diff <= 0) {
            elDays.textContent = '00';
            elHours.textContent = '00';
            elMins.textContent = '00';
            elSecs.textContent = '00';
            return;
        }

        elDays.textContent = pad(diff / (1000 * 60 * 60 * 24));
        elHours.textContent = pad((diff / (1000 * 60 * 60)) % 24);
        elMins.textContent = pad((diff / (1000 * 60)) % 60);
        elSecs.textContent = pad((diff / 1000) % 60);
    };

    updateTimer();
    setInterval(updateTimer, 1000);
}

/**
 * Accordion FAQ
 */
function initFaqAccordion() {
    const triggers = document.querySelectorAll('.faq-btn');
    if (!triggers.length) return;

    triggers.forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('aria-controls');
            const content = targetId ? document.getElementById(targetId) : null;
            if (!content) return;

            const isExpanded = btn.getAttribute('aria-expanded') === 'true';

            triggers.forEach((other) => {
                if (other !== btn) {
                    other.setAttribute('aria-expanded', 'false');
                    const otherId = other.getAttribute('aria-controls');
                    const otherPanel = otherId ? document.getElementById(otherId) : null;
                    if (otherPanel) otherPanel.classList.add('hidden');
                }
            });

            btn.setAttribute('aria-expanded', String(!isExpanded));
            content.classList.toggle('hidden', isExpanded);
        });
    });
}

/**
 * Filter Tab Kalender Kompetisi pada Halaman Event
 */
function initEventFilters() {
    const filterBtns = document.querySelectorAll('[data-event-filter]');
    const eventGroups = document.querySelectorAll('[data-event-group]');
    if (!filterBtns.length || !eventGroups.length) return;

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.eventFilter;

            filterBtns.forEach((b) => {
                b.classList.toggle('is-active', b === btn);
            });

            eventGroups.forEach((group) => {
                if (filter === 'semua') {
                    group.classList.remove('hidden');
                } else {
                    group.classList.toggle('hidden', group.dataset.eventGroup !== filter);
                }
            });
        });
    });
}
