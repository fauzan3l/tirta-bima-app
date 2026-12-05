// public/js/dashboard-theme.js

(function applyDashboardThemeEarly() {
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
    initDashboardThemeToggle();
    initAccountPhotoPreview();
});

/**
 * Toggle Mode Gelap / Terang (tersimpan di localStorage tb-theme)
 */
function initDashboardThemeToggle() {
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
                // Abaikan
            }
            syncButtons(isDark);
        });
    });
}

/**
 * Modal Setting Akun (Upload Foto + Edit Profil + Ganti Password)
 */
function openAccountModal() {
    const modal = document.getElementById('modal-account-settings');
    if (modal) modal.classList.remove('hidden');
}

function closeAccountModal() {
    const modal = document.getElementById('modal-account-settings');
    if (modal) modal.classList.add('hidden');
}

function initAccountPhotoPreview() {
    const fileInput = document.getElementById('account_foto');
    const previewImg = document.getElementById('account-foto-preview');
    const previewInitial = document.getElementById('account-foto-initial');
    if (!fileInput) return;

    fileInput.addEventListener('change', () => {
        const file = fileInput.files && fileInput.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (ev) => {
            if (previewImg) {
                previewImg.src = ev.target.result;
                previewImg.classList.remove('hidden');
            }
            if (previewInitial) {
                previewInitial.classList.add('hidden');
            }
        };
        reader.readAsDataURL(file);
    });
}

function submitAccountSettings(e) {
    e.preventDefault();

    const form = e.target;
    const submitBtn = document.getElementById('btn-save-account');
    const msgBox = document.getElementById('account-settings-msg');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfInput = form.querySelector('input[name="_token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : (csrfInput ? csrfInput.value : '');

    if (msgBox) {
        msgBox.classList.add('hidden');
        msgBox.textContent = '';
    }

    const originalText = submitBtn ? submitBtn.textContent : 'Simpan Perubahan';
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
    }

    const formData = new FormData(form);

    fetch('/profile/update', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: formData
    })
    .then(async (res) => {
        const data = await res.json();
        if (!res.ok) {
            const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menyimpan pengaturan.');
            throw new Error(firstErr);
        }
        return data;
    })
    .then((data) => {
        // Perbarui nama & foto di sidebar secara langsung
        if (data.user && data.user.name) {
            document.querySelectorAll('[data-user-name]').forEach((el) => {
                el.textContent = data.user.name;
            });
        }
        if (data.foto_url) {
            document.querySelectorAll('[data-user-avatar-img]').forEach((img) => {
                img.src = data.foto_url + '?t=' + Date.now();
                img.classList.remove('hidden');
            });
            document.querySelectorAll('[data-user-avatar-fallback]').forEach((el) => {
                el.classList.add('hidden');
            });
        }

        // Kosongkan input password
        const passInput = form.querySelector('input[name="password"]');
        const passConfirm = form.querySelector('input[name="password_confirmation"]');
        if (passInput) passInput.value = '';
        if (passConfirm) passConfirm.value = '';

        closeAccountModal();
        alert(data.message || 'Pengaturan akun berhasil disimpan.');
    })
    .catch((err) => {
        if (msgBox) {
            msgBox.textContent = err.message;
            msgBox.classList.remove('hidden');
        } else {
            alert(err.message);
        }
    })
    .finally(() => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
}
