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
            const safeSrc = String(data.foto_url).startsWith('data:image/')
                ? data.foto_url
                : (data.foto_url + '?t=' + Date.now());
            document.querySelectorAll('[data-user-avatar-img]').forEach((img) => {
                img.src = safeSrc;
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

function escapeCardHtml(val) {
    return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function printMyBarcodeCard(btn) {
    if (!btn) return;

    const liveNameEl = document.querySelector('[data-user-name]');
    const liveAvatarImg = document.querySelector('[data-user-avatar-img]:not(.hidden)');

    const name = (liveNameEl && liveNameEl.textContent.trim()) || btn.getAttribute('data-card-name') || 'Anggota Tirta Bima';
    const roleLabel = btn.getAttribute('data-card-role') || 'ATLET';
    const kelompok = btn.getAttribute('data-card-kelompok') || 'Learn To Swim';
    const token = btn.getAttribute('data-card-token') || 'TB-MEMBER';
    const logoUrl = btn.getAttribute('data-card-logo') || '/images/logo-tbsc.jpeg';
    const photoUrl = (liveAvatarImg && liveAvatarImg.getAttribute('src')) || btn.getAttribute('data-card-photo') || '';
    const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=6&data=' + encodeURIComponent(token);
    const initial = name.trim().charAt(0).toUpperCase() || 'T';

    const photoHtml = photoUrl
        ? `<img class="photo-img" src="${escapeCardHtml(photoUrl)}" alt="Foto ${escapeCardHtml(name)}">`
        : `<div class="photo-fallback">${escapeCardHtml(initial)}</div>`;

    const html = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kartu Presensi - ${escapeCardHtml(name)}</title>
<style>
    @page {
        size: 74mm 105mm;
        margin: 0;
    }
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    html, body {
        width: 100%;
        height: 100%;
        font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .id-card {
        width: 74mm;
        height: 105mm;
        background: #ffffff;
        border-radius: 3.5mm;
        overflow: hidden;
        border: 0.4mm solid #cbd5e1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        box-shadow: 0 8px 24px rgba(11, 36, 71, 0.14);
    }
    .card-header {
        background: #0b2447;
        color: #ffffff;
        padding: 4.5mm 4mm 4mm;
        display: flex;
        align-items: center;
        gap: 2.5mm;
        border-bottom: 1.2mm solid #0275d8;
    }
    .brand-logo {
        width: 9.5mm;
        height: 9.5mm;
        border-radius: 2mm;
        background: #ffffff;
        padding: 0.8mm;
        object-fit: contain;
        flex-shrink: 0;
    }
    .brand-text {
        line-height: 1.15;
    }
    .brand-title {
        font-size: 9.5pt;
        font-weight: 800;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }
    .brand-sub {
        font-size: 6.5pt;
        font-weight: 700;
        color: #7dd3fc;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-top: 0.5mm;
    }
    .card-body {
        flex: 1;
        padding: 3.2mm 4.5mm 4.5mm;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2mm;
        text-align: center;
    }
    .photo-frame {
        width: 24mm;
        height: 24mm;
        border-radius: 50%;
        overflow: hidden;
        border: 0.9mm solid #0275d8;
        background: #0b2447;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(11, 36, 71, 0.15);
    }
    .photo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .photo-fallback {
        color: #7dd3fc;
        font-size: 22pt;
        font-weight: 800;
    }
    .identity {
        width: 100%;
        margin-top: 0.5mm;
    }
    .person-name {
        font-size: 11pt;
        font-weight: 800;
        color: #0b2447;
        line-height: 1.2;
        word-break: break-word;
    }
    .person-meta {
        margin-top: 1.2mm;
        display: inline-block;
        padding: 0.9mm 3mm;
        border-radius: 999px;
        background: #eff6ff;
        border: 0.3mm solid #bfdbfe;
        color: #0275d8;
        font-size: 7pt;
        font-weight: 800;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .qr-section {
        margin-top: 0.5mm;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .qr-box {
        padding: 1.8mm;
        border-radius: 2.5mm;
        border: 0.35mm solid #cbd5e1;
        background: #ffffff;
    }
    .qr-img {
        width: 28.5mm;
        height: 28.5mm;
        display: block;
    }
    .qr-token {
        margin-top: 1.2mm;
        font-family: 'Consolas', 'Courier New', monospace;
        font-size: 7.5pt;
        font-weight: 700;
        color: #334155;
        letter-spacing: 0.8px;
    }
    .card-footer {
        background: #f8fafc;
        border-top: 0.3mm solid #e2e8f0;
        padding: 2mm 4mm;
        text-align: center;
        font-size: 6pt;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    @media print {
        html, body {
            width: 74mm;
            height: 105mm;
            background: #ffffff;
            display: block;
        }
        .id-card {
            border: none;
            border-radius: 0;
            box-shadow: none;
        }
    }
</style>
</head>
<body>
    <div class="id-card">
        <div class="card-header">
            <img class="brand-logo" src="${escapeCardHtml(logoUrl)}" alt="Logo Tirta Bima">
            <div class="brand-text">
                <div class="brand-title">Tirta Bima</div>
                <div class="brand-sub">Swimming Club · Kartu Presensi</div>
            </div>
        </div>
        <div class="card-body">
            <div class="photo-frame">${photoHtml}</div>
            <div class="identity">
                <div class="person-name">${escapeCardHtml(name)}</div>
                <div class="person-meta">${escapeCardHtml(roleLabel)} &middot; ${escapeCardHtml(kelompok)}</div>
            </div>
            <div class="qr-section">
                <div class="qr-box">
                    <img class="qr-img" src="${escapeCardHtml(qrUrl)}" alt="QR Code">
                </div>
                <div class="qr-token">${escapeCardHtml(token)}</div>
            </div>
        </div>
        <div class="card-footer">Scan QR saat hadir latihan &middot; Tirta Bima</div>
    </div>
    <script>
        (function () {
            const imgs = Array.from(document.images);
            let done = false;
            function triggerPrint() {
                if (done) return;
                done = true;
                setTimeout(function () {
                    window.focus();
                    window.print();
                }, 150);
            }
            if (!imgs.length) {
                triggerPrint();
                return;
            }
            let loaded = 0;
            imgs.forEach(function (im) {
                if (im.complete) {
                    loaded++;
                } else {
                    im.addEventListener('load', check);
                    im.addEventListener('error', check);
                }
            });
            function check() {
                loaded++;
                if (loaded >= imgs.length) triggerPrint();
            }
            if (loaded >= imgs.length) triggerPrint();
            setTimeout(triggerPrint, 2500);
        })();
    <\/script>
</body>
</html>`;

    const printWin = window.open('', '_blank', 'width=420,height=620');
    if (!printWin) {
        alert('Popup print diblokir browser. Izinkan popup untuk situs ini lalu coba lagi.');
        return;
    }
    printWin.document.open();
    printWin.document.write(html);
    printWin.document.close();
}
