// public/js/auth.js

(function applyInitialAuthTheme() {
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
    initAuthThemeToggle();
    initAuthModeSwitch();
});

// Cegah token CSRF basi saat kembali ke halaman login/register lewat tombol Back (bfcache)
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});

/**
 * Mode Gelap / Terang (Sinkron dengan tb-theme di Beranda)
 */
function initAuthThemeToggle() {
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
                label.textContent = isDark ? 'Terang' : 'Gelap';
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
 * Slide Switch antara Login (kiri) dan Daftar (kanan)
 */
function initAuthModeSwitch() {
    const card = document.getElementById('auth-card');
    if (!card) return;

    const photoKicker = document.getElementById('auth-photo-kicker');
    const photoTitle = document.getElementById('auth-photo-title');
    const photoDesc = document.getElementById('auth-photo-desc');
    const photoBtn = document.getElementById('auth-photo-switch-btn');
    const mobileTabs = document.querySelectorAll('.auth-mobile-tab');

    const applyMode = (mode, updateHistory = true) => {
        const isRegister = mode === 'register';
        card.classList.toggle('is-register', isRegister);

        mobileTabs.forEach((tab) => {
            tab.classList.toggle('is-active', tab.dataset.authSwitch === mode);
        });

        if (photoKicker && photoTitle && photoDesc && photoBtn) {
            if (isRegister) {
                photoKicker.textContent = 'Sudah Punya Akun?';
                photoTitle.textContent = 'Masuk ke Akun Tirta Bima';
                photoDesc.textContent = 'Jika akun Anda sudah terdaftar, silakan masuk untuk mengakses jadwal latihan dan data keanggotaan.';
                photoBtn.textContent = 'Masuk Sekarang';
                photoBtn.dataset.authSwitch = 'login';
            } else {
                photoKicker.textContent = 'Anggota Baru?';
                photoTitle.textContent = 'Bergabung dengan Tirta Bima';
                photoDesc.textContent = 'Buat akun terlebih dahulu untuk memilih kelas Learn To Swim, Intermediate, atau Champions.';
                photoBtn.textContent = 'Daftar Sekarang';
                photoBtn.dataset.authSwitch = 'register';
            }
        }

        if (updateHistory && window.history && window.history.replaceState) {
            const targetUrl = isRegister ? card.dataset.registerUrl : card.dataset.loginUrl;
            if (targetUrl) {
                window.history.replaceState(null, '', targetUrl);
            }
        }

        document.title = isRegister
            ? 'Daftar — Tirta Bima Swimming Club'
            : 'Masuk — Tirta Bima Swimming Club';
    };

    document.querySelectorAll('[data-auth-switch]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            applyMode(trigger.dataset.authSwitch, true);
        });
    });

    applyMode(card.classList.contains('is-register') ? 'register' : 'login', false);
}

/**
 * Tampilkan / Sembunyikan Password
 */
function toggleAuthPassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input || !btn) return;

    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.textContent = isHidden ? 'Tutup' : 'Lihat';
}
