// public/js/pelatih-dashboard.js

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function escapeJsAttr(value) {
    return escapeHtml(
        String(value ?? '')
            .replace(/\\/g, '\\\\')
            .replace(/'/g, "\\'")
            .replace(/\r/g, '')
            .replace(/\n/g, ' ')
    );
}

let currentActiveTab = 'beranda';

const pelatihTabInfo = {
    'beranda': {
        title: 'Beranda Pelatih',
        subtitle: 'Monitoring atlet bimbingan & jadwal sesi renang'
    },
    'kartu-qr': {
        title: 'Kartu QR & Riwayat',
        subtitle: 'Kartu barcode absensi dan riwayat kehadiran pelatih'
    },
    'kehadiran-atlet': {
        title: 'Kehadiran Atlet',
        subtitle: 'Catat dan pantau presensi manual atlet bimbingan'
    },
    'data-atlet': {
        title: 'Data Atlet',
        subtitle: 'Biodata lengkap, fisik, dan informasi sekolah atlet'
    },
    'event': {
        title: 'Daftar Event',
        subtitle: 'Jadwal kompetisi dan kejuaraan renang mendatang'
    },
    'berita': {
        title: 'Berita Klub',
        subtitle: 'Publikasikan berita dan pengumuman yang tampil di halaman Beranda'
    },
    'program-latihan': {
        title: 'Program Latihan',
        subtitle: 'Upload file program & keterangan latihan mingguan atlet'
    },
    'stopwatch': {
        title: 'Pengambilan Waktu',
        subtitle: 'Stopwatch atlet hadir dengan penyimpanan otomatis ke Best Time'
    },
    'best-time': {
        title: 'Best Time Atlet',
        subtitle: 'Rekam dan pantau catatan waktu terbaik atlet bimbingan'
    }
};

function togglePelatihSidebar(open) {
    const sidebar = document.getElementById('pelatih-sidebar');
    const overlay = document.getElementById('pelatih-sidebar-overlay');
    if (!sidebar || !overlay) return;

    if (open) {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    } else {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }
}

function switchTab(target) {
    const targetSec = document.getElementById('tab-' + target);
    const targetBtn = document.getElementById('btn-' + target);

    if (!targetSec || !targetBtn) {
        target = document.getElementById('tab-beranda') ? 'beranda' : 'kehadiran-atlet';
    }

    currentActiveTab = target;

    document.querySelectorAll('.dashboard-panel').forEach(sec => {
        sec.classList.add('hidden');
    });

    document.querySelectorAll('.nav-tab').forEach(btn => {
        btn.classList.remove('is-active', 'bg-[#0275d8]', 'text-white');
        btn.classList.add('is-inactive', 'text-slate-300', 'hover:bg-white/10', 'hover:text-white');
    });

    const activeSec = document.getElementById('tab-' + target);
    const activeBtn = document.getElementById('btn-' + target);

    if (activeSec) activeSec.classList.remove('hidden');
    if (activeBtn) {
        activeBtn.classList.add('is-active', 'bg-[#0275d8]', 'text-white');
        activeBtn.classList.remove('is-inactive', 'text-slate-300', 'hover:bg-white/10', 'hover:text-white');
    }

    const pageTitle = document.getElementById('page-title');
    const pageSubtitle = document.getElementById('page-subtitle');
    if (pageTitle && pelatihTabInfo[target]) {
        pageTitle.textContent = pelatihTabInfo[target].title;
        pageSubtitle.textContent = pelatihTabInfo[target].subtitle;
    }

    togglePelatihSidebar(false);
}

function bukaKalenderTanggal() {
    const inputTanggal = document.getElementById('filter-tanggal');
    if (!inputTanggal) return;

    if (typeof inputTanggal.showPicker === 'function') {
        inputTanggal.showPicker();
    } else {
        inputTanggal.focus();
        inputTanggal.click();
    }
}

function gantiTanggalRiwayat(tanggalBaru) {
    if (!tanggalBaru) return;
    const url = new URL(window.location.href);
    url.searchParams.set('date', tanggalBaru);
    url.hash = currentActiveTab;
    window.location.href = url.toString();
}

function pilihOpsiPertama(selectId) {
    const select = document.getElementById(selectId);
    if (!select) return;
    const firstValid = Array.from(select.options).find(opt => !opt.disabled && opt.value !== '');
    if (firstValid) {
        select.value = firstValid.value;
    }
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;

    if (modalId === 'modal-kehadiran') {
        pilihOpsiPertama('pelatih_manual_nama');
    } else if (modalId === 'modal-best-time') {
        pilihOpsiPertama('bt_nama_atlet');
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openTambahDataAtlet() {
    resetFormDataAtlet();
    openModal('modal-data-atlet');
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function handleManualAbsenPelatihMurid(e) {
    e.preventDefault();
    const nama = document.getElementById('pelatih_manual_nama').value;
    const sesi = document.getElementById('pelatih_manual_sesi').value;
    const status = document.getElementById('pelatih_manual_status').value;

    if (!nama) {
        alert('Belum ada atlet terdaftar di kelompok ini.');
        return;
    }

    fetch('/admin/manual-attendance', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify({ name: nama, sesi: sesi, status: status })
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) {
            throw new Error(data.message || `Server error (${res.status})`);
        }
        return data;
    })
    .then(data => {
        tambahBarisKehadiranPelatih(data.user_name, data.time, data.sesi, data.status);
        if (data.status === 'HADIR' || data.status === 'TELAT') {
            tambahAtletHadirStopwatch(data.user_name);
        }
        closeModal('modal-kehadiran');
        e.target.reset();
        pilihOpsiPertama('pelatih_manual_nama');
        alert(`Presensi ${data.user_name} (${data.status}) berhasil tersimpan ke database!`);
    })
    .catch(err => {
        alert('Gagal menyimpan ke database: ' + err.message);
    });
}

function tambahBarisKehadiranPelatih(nama, waktu, sesi, status) {
    const tbody = document.getElementById('tabel-presensi-pelatih-murid-body');
    if (!tbody) return;

    const emptyRow = tbody.querySelector('#empty-pelatih-murid-row');
    if (emptyRow) emptyRow.remove();

    Array.from(tbody.querySelectorAll('tr')).forEach(row => {
        const firstCell = row.querySelector('td');
        if (firstCell && firstCell.textContent.trim() === nama.trim()) {
            row.remove();
        }
    });

    const badgeClass = (status === 'TELAT' || status === 'ALFA')
        ? 'bg-slate-100 text-red-600 border border-slate-200'
        : (status === 'IZIN' || status === 'SAKIT')
        ? 'bg-slate-100 text-slate-600 border border-slate-200'
        : 'bg-slate-100 text-[#0275d8] border border-slate-200';

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="py-3 px-3 font-semibold text-slate-900">${escapeHtml(nama)}</td>
        <td class="py-3 px-3 text-slate-500">${escapeHtml(waktu)}</td>
        <td class="py-3 px-3">${escapeHtml(sesi)}</td>
        <td class="py-3 px-3 text-center"><span class="px-2.5 py-1 rounded-full text-[10px] font-semibold border ${badgeClass}">${escapeHtml(status)}</span></td>
    `;
    tbody.prepend(tr);
}

function getPelatihKelompokBadgeClass(kel) {
    if (kel === 'Champions') return 'bg-[#0b2447] text-white border-[#0b2447]';
    if (kel === 'Intermediate') return 'bg-slate-100 text-[#0275d8] border-slate-200';
    return 'bg-indigo-50 text-indigo-700 border-indigo-200';
}

function filterDataAtletKelompok() {
    const select = document.getElementById('filter-kelompok-atlet');
    const tbody = document.getElementById('tabel-data-atlet-body');
    if (!select || !tbody) return;

    const selected = (select.value || 'all').toLowerCase();
    const dataRows = Array.from(tbody.querySelectorAll('tr[data-kelompok]'));
    let visibleCount = 0;

    dataRows.forEach((row) => {
        const rowKel = (row.getAttribute('data-kelompok') || '').toLowerCase();
        const show = selected === 'all' || rowKel === selected;
        row.classList.toggle('hidden', !show);
        if (show) visibleCount++;
    });

    const emptyFilterRow = document.getElementById('empty-filter-data-atlet-row');
    if (emptyFilterRow) {
        emptyFilterRow.classList.toggle('hidden', dataRows.length === 0 || visibleCount > 0);
    }
}

function renderRowDataAtlet(d, fotoUrl = null, kelompokOverride = null) {
    const idNum = Number(d.id) || 0;
    const kel = kelompokOverride || d.resolved_kelompok || d.kelompok || 'Learn To Swim';
    const kelClass = getPelatihKelompokBadgeClass(kel);
    const resolvedFoto = fotoUrl || (d.foto ? (String(d.foto).startsWith('data:image/') ? d.foto : '/' + String(d.foto).replace(/^\/+/, '')) : '');
    const initial = escapeHtml((d.name || 'A').trim().charAt(0).toUpperCase() || 'A');
    const safeName = escapeJsAttr(d.name || '');
    const safeNik = escapeJsAttr(d.nik || '');
    const safeNisnas = escapeJsAttr(d.nisnas || '');
    const safeTtl = escapeJsAttr(d.ttl || '');
    const safePhone = escapeJsAttr(d.phone || '');
    const safeEmail = escapeJsAttr(d.email || '');
    const safeTinggi = escapeJsAttr(d.tinggi_badan ?? '');
    const safeBerat = escapeJsAttr(d.berat_badan ?? '');
    const safeSekolah = escapeJsAttr(d.sekolah || '');
    const safeKelas = escapeJsAttr(d.kelas || '');

    const avatarHtml = resolvedFoto
        ? `<img src="${escapeHtml(resolvedFoto)}" alt="Foto ${escapeHtml(d.name || 'Atlet')}" class="w-full h-full object-cover">`
        : `<span>${initial}</span>`;

    return `
        <td class="py-3 px-3 font-semibold text-slate-900">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full overflow-hidden bg-slate-100 border border-slate-200 flex items-center justify-center text-[11px] font-bold text-[#0b2447] shrink-0">
                    ${avatarHtml}
                </div>
                <span>${escapeHtml(d.name || '-')}</span>
            </div>
        </td>
        <td class="py-3 px-3 text-center">
            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold border whitespace-nowrap ${kelClass}">${escapeHtml(kel)}</span>
        </td>
        <td class="py-3 px-3 font-mono text-slate-600">${escapeHtml(d.nik || '-')}</td>
        <td class="py-3 px-3 font-mono text-slate-600">${escapeHtml(d.nisnas || '-')}</td>
        <td class="py-3 px-3 text-slate-600">${escapeHtml(d.ttl || '-')}</td>
        <td class="py-3 px-3 text-slate-600">${escapeHtml(d.phone || '-')}</td>
        <td class="py-3 px-3 text-slate-600">${escapeHtml(d.email || '-')}</td>
        <td class="py-3 px-3 text-center text-slate-700">${d.tinggi_badan ? escapeHtml(d.tinggi_badan) + ' cm' : '-'}</td>
        <td class="py-3 px-3 text-center text-slate-700">${d.berat_badan ? escapeHtml(d.berat_badan) + ' kg' : '-'}</td>
        <td class="py-3 px-3 text-slate-700">${escapeHtml(d.sekolah || '-')}</td>
        <td class="py-3 px-3 text-center text-slate-700">${escapeHtml(d.kelas || '-')}</td>
        <td class="py-3 px-3 text-center space-x-1.5">
            <button type="button"
                onclick="editDataAtlet(${idNum}, '${safeName}', '${safeNik}', '${safeNisnas}', '${safeTtl}', '${safePhone}', '${safeEmail}', '${safeTinggi}', '${safeBerat}', '${safeSekolah}', '${safeKelas}')"
                class="bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                Edit
            </button>
            <button type="button"
                onclick="hapusDataAtlet(${idNum}, '${safeName}')"
                class="bg-white hover:bg-red-600 text-red-600 hover:text-white border border-slate-300 hover:border-red-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                Hapus
            </button>
        </td>
    `;
}

function setDataAtletFotoPreview(url, name = 'A') {
    const img = document.getElementById('data-atlet-foto-preview');
    const initialEl = document.getElementById('data-atlet-foto-initial');
    if (initialEl) {
        initialEl.textContent = (name || 'A').trim().charAt(0).toUpperCase() || 'A';
    }
    if (img && initialEl) {
        if (url) {
            img.src = url;
            img.classList.remove('hidden');
            initialEl.classList.add('hidden');
        } else {
            img.src = '';
            img.classList.add('hidden');
            initialEl.classList.remove('hidden');
        }
    }
}

function editDataAtlet(id, name, nik, nisnas, ttl, phone, email, tinggi, berat, sekolah, kelas, fotoUrl = '') {
    document.getElementById('data_atlet_id').value = id || '';
    document.getElementById('data_atlet_nama').value = name || '';
    document.getElementById('data_atlet_nik').value = nik || '';
    document.getElementById('data_atlet_nisnas').value = nisnas || '';
    document.getElementById('data_atlet_ttl').value = ttl || '';
    document.getElementById('data_atlet_hp').value = phone || '';
    document.getElementById('data_atlet_gmail').value = email || '';
    document.getElementById('data_atlet_tinggi').value = tinggi || '';
    document.getElementById('data_atlet_berat').value = berat || '';
    document.getElementById('data_atlet_sekolah').value = sekolah || '';
    document.getElementById('data_atlet_kelas').value = kelas || '';

    const fotoInput = document.getElementById('data_atlet_foto');
    if (fotoInput) fotoInput.value = '';
    const existingImgSrc = fotoUrl || document.querySelector('#row-data-atlet-' + id + ' img')?.getAttribute('src') || '';
    setDataAtletFotoPreview(existingImgSrc, name || 'A');

    const modalTitle = document.getElementById('modal-data-atlet-title');
    if (modalTitle) modalTitle.textContent = 'Edit Data Atlet';

    const btnSimpan = document.getElementById('btn-simpan-data-atlet');
    if (btnSimpan) btnSimpan.textContent = 'Update Data Atlet';

    openModal('modal-data-atlet');
}

function resetFormDataAtlet() {
    const form = document.getElementById('form-data-atlet');
    if (form) form.reset();

    const idInput = document.getElementById('data_atlet_id');
    if (idInput) idInput.value = '';

    setDataAtletFotoPreview('', 'A');

    const modalTitle = document.getElementById('modal-data-atlet-title');
    if (modalTitle) modalTitle.textContent = 'Input Data Atlet';

    const btnSimpan = document.getElementById('btn-simpan-data-atlet');
    if (btnSimpan) btnSimpan.textContent = 'Simpan Data Atlet';
}

function hapusDataAtlet(id, nama) {
    if (!confirm(`Yakin ingin menghapus data atlet "${nama}"?`)) return;

    fetch(`/pelatih/data-atlet/${id}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        }
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) {
            throw new Error(data.message || `Gagal menghapus (${res.status})`);
        }
        return data;
    })
    .then(data => {
        const row = document.getElementById('row-data-atlet-' + id);
        if (row) row.remove();

        const tbody = document.getElementById('tabel-data-atlet-body');
        if (tbody && tbody.querySelectorAll('tr[data-kelompok]').length === 0) {
            const emptyRow = document.createElement('tr');
            emptyRow.id = 'empty-data-atlet-row';
            emptyRow.innerHTML = `<td colspan="12" class="py-6 text-center text-slate-400">Belum ada data atlet terdaftar.</td>`;
            tbody.prepend(emptyRow);
        }
        filterDataAtletKelompok();

        alert(data.message || 'Data atlet berhasil dihapus.');
    })
    .catch(err => {
        alert('Gagal menghapus data atlet: ' + err.message);
    });
}

function handleSimpanDataAtlet(e) {
    e.preventDefault();

    const formData = new FormData();
    const idVal = document.getElementById('data_atlet_id').value;
    if (idVal) formData.append('id', idVal);
    formData.append('name', document.getElementById('data_atlet_nama').value.trim());
    formData.append('nik', document.getElementById('data_atlet_nik').value.trim());
    formData.append('nisnas', document.getElementById('data_atlet_nisnas').value.trim());
    formData.append('ttl', document.getElementById('data_atlet_ttl').value.trim());
    formData.append('phone', document.getElementById('data_atlet_hp').value.trim());
    formData.append('email', document.getElementById('data_atlet_gmail').value.trim());
    formData.append('tinggi_badan', document.getElementById('data_atlet_tinggi').value.trim());
    formData.append('berat_badan', document.getElementById('data_atlet_berat').value.trim());
    formData.append('sekolah', document.getElementById('data_atlet_sekolah').value.trim());
    formData.append('kelas', document.getElementById('data_atlet_kelas').value.trim());

    const fotoInput = document.getElementById('data_atlet_foto');
    if (fotoInput && fotoInput.files && fotoInput.files[0]) {
        formData.append('foto', fotoInput.files[0]);
    }

    const btn = document.getElementById('btn-simpan-data-atlet');
    if (btn) btn.disabled = true;

    fetch('/pelatih/store-data-atlet', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: formData
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) {
            throw new Error(data.message || `Server error (${res.status})`);
        }
        return data;
    })
    .then(data => {
        const d = data.data_atlet;
        const resolvedKel = data.kelompok || d.resolved_kelompok || d.kelompok || 'Learn To Swim';
        const tbody = document.getElementById('tabel-data-atlet-body');
        if (tbody) {
            const emptyRow = tbody.querySelector('#empty-data-atlet-row');
            if (emptyRow) emptyRow.remove();

            let tr = document.getElementById('row-data-atlet-' + d.id);
            if (tr) {
                tr.setAttribute('data-kelompok', resolvedKel);
                tr.innerHTML = renderRowDataAtlet(d, data.foto_url || null, resolvedKel);
            } else {
                tr = document.createElement('tr');
                tr.id = 'row-data-atlet-' + d.id;
                tr.setAttribute('data-kelompok', resolvedKel);
                tr.innerHTML = renderRowDataAtlet(d, data.foto_url || null, resolvedKel);
                tbody.prepend(tr);
            }
            filterDataAtletKelompok();
        }

        closeModal('modal-data-atlet');
        resetFormDataAtlet();
        alert(data.message || 'Data atlet berhasil disimpan ke database.');
    })
    .catch(err => {
        alert('Gagal menyimpan data atlet: ' + err.message);
    })
    .finally(() => {
        if (btn) btn.disabled = false;
    });
}

function hitungStatusEvent(tglMulai, tglSelesai) {
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const start = new Date(tglMulai + 'T00:00:00');
    const end = tglSelesai ? new Date(tglSelesai + 'T00:00:00') : new Date(start.getTime());

    const bulanNama = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
    const dayNum = String(start.getDate()).padStart(2, '0');
    const monthShort = bulanNama[start.getMonth()] || '';

    let statusText = 'Selesai';
    let statusClass = 'bg-slate-100 text-slate-500 border-slate-200';

    if (today >= start && today <= end) {
        statusText = 'Sedang berlangsung';
        statusClass = 'bg-slate-100 text-[#0275d8] border-slate-200';
    } else if (today < start) {
        const diffDays = Math.round((start - today) / (1000 * 60 * 60 * 24));
        statusText = `${diffDays} hari lagi`;
        statusClass = 'bg-slate-100 text-[#0275d8] border-slate-200';
    }

    return { dayNum, monthShort, statusText, statusClass };
}

function handleSimpanEvent(e) {
    e.preventDefault();

    const payload = {
        nama_event: document.getElementById('ev_nama').value.trim(),
        tingkat: document.getElementById('ev_tingkat').value,
        lokasi: document.getElementById('ev_lokasi').value.trim(),
        tanggal_mulai: document.getElementById('ev_tgl_mulai').value,
        tanggal_selesai: document.getElementById('ev_tgl_selesai').value || null
    };

    fetch('/pelatih/store-event', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify(payload)
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || `Server error (${res.status})`);
        return data;
    })
    .then(data => {
        const ev = data.event;
        const container = document.getElementById('daftar-event-container');
        if (container) {
            container.querySelector('#empty-event-card')?.remove();

            const info = hitungStatusEvent(ev.tanggal_mulai, ev.tanggal_selesai);
            const safeNama = escapeJsAttr(ev.nama_event || '');
            const evId = Number(ev.id) || 0;

            const card = document.createElement('div');
            card.id = 'card-event-' + evId;
            card.className = 'bg-white text-slate-800 rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-sky-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4';
            card.innerHTML = `
                <div class="flex items-start sm:items-center gap-4">
                    <div class="w-14 h-14 rounded-xl bg-sky-50 border border-sky-200 flex flex-col items-center justify-center shrink-0">
                        <span class="text-lg font-extrabold text-[#0275d8] leading-none">${escapeHtml(info.dayNum)}</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-sky-600 mt-1">${escapeHtml(info.monthShort)}</span>
                    </div>
                    <div>
                        <h4 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">${escapeHtml(ev.nama_event)}</h4>
                        <p class="text-xs text-slate-500 mt-1">${escapeHtml(ev.tingkat)} · ${escapeHtml(ev.lokasi)}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 self-end sm:self-center shrink-0">
                    <span class="px-3.5 py-1.5 rounded-full text-[11px] font-semibold border ${info.statusClass}">${escapeHtml(info.statusText)}</span>
                    <button type="button" onclick="hapusEvent(${evId}, '${safeNama}')"
                        class="bg-white hover:bg-red-600 text-red-600 hover:text-white px-2.5 py-1.5 rounded-xl text-xs border border-slate-300 hover:border-red-600 transition" title="Hapus Event">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            `;
            container.prepend(card);
        }

        closeModal('modal-event');
        e.target.reset();
        alert(data.message || 'Event berhasil ditambahkan.');
    })
    .catch(err => alert('Gagal menambah event: ' + err.message));
}

function hapusEvent(id, nama) {
    if (!confirm(`Yakin ingin menghapus event "${nama}"?`)) return;

    fetch(`/pelatih/event/${id}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        }
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || `Gagal menghapus (${res.status})`);
        return data;
    })
    .then(data => {
        document.getElementById('card-event-' + id)?.remove();

        const container = document.getElementById('daftar-event-container');
        if (container && container.children.length === 0) {
            container.innerHTML = `<div id="empty-event-card" class="bg-white rounded-3xl p-8 text-center text-slate-400 text-xs border border-slate-200">Belum ada event kejuaraan yang terdaftar.</div>`;
        }

        alert(data.message || 'Event berhasil dihapus.');
    })
    .catch(err => alert('Gagal menghapus event: ' + err.message));
}

function handleSimpanProgram(e) {
    e.preventDefault();

    const fileInput = document.getElementById('prog_file');
    if (!fileInput || !fileInput.files.length) {
        alert('Silakan pilih file program latihan terlebih dahulu.');
        return;
    }

    const formData = new FormData();
    formData.append('kelompok', document.getElementById('prog_kelompok').value.trim());
    formData.append('fase', document.getElementById('prog_fase').value.trim());
    formData.append('tanggal', document.getElementById('prog_tanggal').value);
    formData.append('judul_minggu', document.getElementById('prog_judul').value.trim());
    formData.append('target_event', document.getElementById('prog_target_event').value.trim());
    formData.append('alat', document.getElementById('prog_alat').value.trim());
    formData.append('file_program', fileInput.files[0]);

    const btn = document.getElementById('btn-simpan-program');
    if (btn) btn.disabled = true;

    fetch('/pelatih/store-program', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: formData
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || `Server error (${res.status})`);
        return data;
    })
    .then(data => {
        const p = data.program;
        const container = document.getElementById('daftar-program-container');
        if (container) {
            const emptyCard = container.querySelector('#empty-program-card');
            if (emptyCard) emptyCard.remove();

            const safeJudul = escapeJsAttr(p.judul_minggu || '');
            const pId = Number(p.id) || 0;
            const safeFilePath = p.file_path && (String(p.file_path).startsWith('/uploads/') || String(p.file_path).startsWith('/pelatih/program/')) ? encodeURI(p.file_path) : '';
            const card = document.createElement('div');
            card.id = 'card-program-' + pId;
            card.className = 'bg-white text-slate-800 rounded-3xl p-6 shadow-sm border border-slate-200 hover:border-sky-300 transition flex flex-col justify-between space-y-4';
            card.innerHTML = `
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-[#0275d8] border border-slate-200">${escapeHtml(p.kelompok)}</span>
                        <span class="text-[11px] text-slate-500"><i class="fa-regular fa-calendar mr-1 text-sky-600"></i>${escapeHtml(p.tanggal)}</span>
                    </div>
                    ${p.fase ? `<div class="inline-block px-3 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-bold uppercase tracking-wider">${escapeHtml(p.fase)}</div>` : ''}
                    <div>
                        <h4 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">${escapeHtml(p.judul_minggu)}</h4>
                        ${p.target_event ? `<p class="text-xs text-slate-500 mt-1">${escapeHtml(p.target_event)}</p>` : ''}
                    </div>
                    ${p.alat ? `<p class="text-xs text-slate-600 leading-relaxed"><span class="text-slate-800 font-semibold">Alat klub dipakai:</span> ${escapeHtml(p.alat)}</p>` : ''}
                </div>
                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        ${safeFilePath ? `<a href="${escapeHtml(safeFilePath)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center space-x-1.5 bg-sky-50 hover:bg-[#0275d8] text-sky-700 hover:text-white text-xs font-semibold px-3.5 py-2 rounded-xl border border-sky-200 transition"><i class="fa-solid fa-file-arrow-down"></i><span>Unduh / Lihat File</span></a>` : ''}
                    </div>
                    <button type="button" onclick="hapusProgram(${pId}, '${safeJudul}')"
                        class="inline-flex items-center space-x-1 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold px-3 py-2 rounded-xl border border-red-200 transition">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Hapus</span>
                    </button>
                </div>
            `;
            container.prepend(card);
        }

        closeModal('modal-program');
        e.target.reset();
        alert(data.message || 'Program latihan berhasil diupload.');
    })
    .catch(err => alert('Gagal upload program: ' + err.message))
    .finally(() => {
        if (btn) btn.disabled = false;
    });
}

function hapusProgram(id, judul) {
    if (!confirm(`Yakin ingin menghapus program "${judul}"?`)) return;

    fetch(`/pelatih/program/${id}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        }
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || `Gagal menghapus (${res.status})`);
        return data;
    })
    .then(data => {
        const card = document.getElementById('card-program-' + id);
        if (card) card.remove();

        const container = document.getElementById('daftar-program-container');
        if (container && container.children.length === 0) {
            container.innerHTML = `<div id="empty-program-card" class="lg:col-span-2 bg-white rounded-3xl p-8 text-center text-slate-400 text-xs border border-slate-200">Belum ada program latihan yang diupload.</div>`;
        }

        alert(data.message || 'Program berhasil dihapus.');
    })
    .catch(err => alert('Gagal menghapus program: ' + err.message));
}

function handleSimpanBestTime(e) {
    e.preventDefault();

    const namaAtlet = document.getElementById('bt_nama_atlet').value;
    if (!namaAtlet) {
        alert('Belum ada atlet terdaftar di kelompok ini.');
        return;
    }

    const payload = {
        nama_atlet: namaAtlet,
        gaya: document.getElementById('bt_gaya').value,
        jarak: document.getElementById('bt_jarak').value,
        waktu: document.getElementById('bt_waktu').value.trim(),
        tanggal: document.getElementById('bt_tanggal').value,
        keterangan: document.getElementById('bt_keterangan').value.trim()
    };

    fetch('/pelatih/store-best-time', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify(payload)
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || `Server error (${res.status})`);
        return data;
    })
    .then(data => {
        syncBestTimeTableFromResponse(data);

        closeModal('modal-best-time');
        e.target.reset();
        pilihOpsiPertama('bt_nama_atlet');
        alert(data.message || 'Best Time berhasil disimpan.');
    })
    .catch(err => alert('Gagal menyimpan Best Time: ' + err.message));
}

function hapusBestTime(id, nama) {
    if (!confirm(`Yakin ingin menghapus catatan Best Time milik "${nama}"?`)) return;

    fetch(`/pelatih/best-time/${id}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        }
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || `Gagal menghapus (${res.status})`);
        return data;
    })
    .then(data => {
        const row = document.getElementById('row-best-time-' + id);
        if (row) row.remove();

        const tbody = document.getElementById('tabel-best-time-body');
        if (tbody && tbody.querySelectorAll('tr').length === 0) {
            tbody.innerHTML = `<tr id="empty-best-time-row"><td colspan="7" class="py-6 text-center text-slate-400">Belum ada catatan Best Time atlet.</td></tr>`;
        }

        alert(data.message || 'Catatan Best Time berhasil dihapus.');
    })
    .catch(err => alert('Gagal menghapus Best Time: ' + err.message));
}

function submitBerita(e) {
    e.preventDefault();

    const formData = new FormData();
    formData.append('judul', document.getElementById('berita_judul').value.trim());
    formData.append('kategori', document.getElementById('berita_kategori').value);
    formData.append('tanggal', document.getElementById('berita_tanggal').value);
    formData.append('isi', document.getElementById('berita_isi').value.trim());

    const fotoInput = document.getElementById('berita_foto');
    if (fotoInput && fotoInput.files && fotoInput.files[0]) {
        formData.append('foto', fotoInput.files[0]);
    }

    fetch('/pelatih/store-berita', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: formData
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || `Server error (${res.status})`);
        return data;
    })
    .then(data => {
        const br = data.berita;
        const container = document.getElementById('daftar-berita-container');
        if (container && br) {
            const emptyMsg = document.getElementById('empty-berita-msg');
            if (emptyMsg) emptyMsg.remove();

            const safeJudul = escapeJsAttr(br.judul || '');
            const brId = Number(br.id) || 0;
            const fotoHtml = data.foto_url
                ? `<img src="${escapeHtml(data.foto_url)}" alt="Foto ${escapeHtml(br.judul)}" class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0">`
                : '';

            const card = document.createElement('div');
            card.id = 'card-berita-' + brId;
            card.className = 'bg-white text-slate-800 rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-sky-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4';
            card.innerHTML = `
                <div class="flex items-start gap-4 min-w-0">
                    ${fotoHtml}
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 text-[11px]">
                            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-[#0275d8] border border-slate-200 font-bold uppercase">${escapeHtml(br.kategori)}</span>
                            <span class="text-slate-400">${escapeHtml(br.tanggal)}</span>
                            <span class="text-slate-400">&middot; ${escapeHtml(br.penulis || 'Pelatih')}</span>
                        </div>
                        <h4 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">${escapeHtml(br.judul)}</h4>
                        <p class="text-xs text-slate-500 line-clamp-2">${escapeHtml(br.isi)}</p>
                    </div>
                </div>
                <button type="button" onclick="hapusBerita(${brId}, '${safeJudul}')"
                    class="self-end sm:self-center shrink-0 bg-white hover:bg-red-600 text-red-600 hover:text-white px-3 py-2 rounded-xl text-xs border border-slate-300 hover:border-red-600 transition" title="Hapus Berita">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            `;
            container.prepend(card);
        }

        closeModal('modal-berita');
        e.target.reset();
        alert(data.message || 'Berita berhasil dipublikasikan ke beranda.');
    })
    .catch(err => alert('Gagal menambah berita: ' + err.message));
}

function hapusBerita(id, judul) {
    if (!confirm(`Yakin ingin menghapus berita "${judul}"?`)) return;

    fetch(`/pelatih/berita/${id}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        }
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || `Gagal menghapus (${res.status})`);
        return data;
    })
    .then(data => {
        const card = document.getElementById('card-berita-' + id);
        if (card) card.remove();

        const container = document.getElementById('daftar-berita-container');
        if (container && container.children.length === 0) {
            container.innerHTML = `<div id="empty-berita-msg" class="bg-white rounded-3xl p-8 border border-slate-200 text-center text-xs text-slate-400">Belum ada berita klub yang dipublikasikan.</div>`;
        }

        alert(data.message || 'Berita berhasil dihapus.');
    })
    .catch(err => alert('Gagal menghapus berita: ' + err.message));
}

function prepareExcelImage(url) {
    return new Promise((resolve) => {
        if (!url) return resolve(null);
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => {
            const w = img.naturalWidth || img.width || 160;
            const h = img.naturalHeight || img.height || 160;

            // Jika sudah data URI JPEG/PNG, pakai langsung resolusi & file aslinya tanpa resize/kompresi ulang
            if (url.startsWith('data:image/jpeg;base64,') || url.startsWith('data:image/jpg;base64,')) {
                return resolve({ base64: url, extension: 'jpeg', width: w, height: h });
            }
            if (url.startsWith('data:image/png;base64,')) {
                return resolve({ base64: url, extension: 'png', width: w, height: h });
            }

            // Untuk format lain (mis. WEBP atau URL file), konversi ke PNG pada resolusi asli penuh
            try {
                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);
                resolve({ base64: canvas.toDataURL('image/png'), extension: 'png', width: w, height: h });
            } catch (err) {
                resolve(null);
            }
        };
        img.onerror = () => resolve(null);
        img.src = url;
    });
}

async function exportDataAtletExcel() {
    if (typeof ExcelJS === 'undefined') {
        alert('Library ExcelJS belum termuat. Pastikan koneksi internet aktif lalu coba lagi.');
        return;
    }

    const btn = document.getElementById('btn-export-data-atlet');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-[#0275d8]"></i><span>Menyiapkan Excel...</span>';
    }

    try {
        const selectedKelompok = document.getElementById('filter-kelompok-atlet')?.value || 'all';
        const res = await fetch('/pelatih/export-data-atlet?kelompok=' + encodeURIComponent(selectedKelompok), {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            }
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
            throw new Error(json.message || 'Gagal mengambil data atlet.');
        }

        const rows = json.data || [];
        if (rows.length === 0) {
            alert('Belum ada data atlet pada kelompok yang dipilih untuk di-export.');
            return;
        }

        const kelompok = json.kelompok || 'Semua Kelompok';
        const workbook = new ExcelJS.Workbook();
        workbook.creator = 'Tirta Bima Swimming Club';
        workbook.created = new Date();

        const sheet = workbook.addWorksheet('Data Atlet', {
            views: [{ state: 'frozen', ySplit: 3 }]
        });

        // Judul Dokumen (Row 1-2)
        sheet.mergeCells('A1:M1');
        const titleCell = sheet.getCell('A1');
        titleCell.value = `DATA ATLET TIRTA BIMA SWIMMING CLUB — ${String(kelompok).toUpperCase()}`;
        titleCell.font = { name: 'Calibri', size: 13, bold: true, color: { argb: 'FFFFFFFF' } };
        titleCell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF0B2447' } };
        titleCell.alignment = { vertical: 'middle', horizontal: 'center' };
        sheet.getRow(1).height = 28;

        sheet.mergeCells('A2:M2');
        const subCell = sheet.getCell('A2');
        subCell.value = `Diekspor pada: ${new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })} · Total: ${rows.length} Atlet`;
        subCell.font = { name: 'Calibri', size: 10, italic: true, color: { argb: 'FF475569' } };
        subCell.alignment = { vertical: 'middle', horizontal: 'center' };
        sheet.getRow(2).height = 20;

        // Definisi Kolom
        const headers = [
            'No',
            'Foto',
            'Nama Lengkap',
            'Kelompok',
            'NIK',
            'NISNAS',
            'Tempat Tanggal Lahir',
            'No HP',
            'Gmail',
            'Tinggi Badan (cm)',
            'Berat Badan (kg)',
            'Sekolah',
            'Kelas'
        ];

        const colWidths = [6, 13, 24, 16, 20, 16, 24, 16, 26, 17, 16, 22, 12];
        colWidths.forEach((w, idx) => {
            sheet.getColumn(idx + 1).width = w;
        });

        const headerRow = sheet.getRow(3);
        headerRow.values = headers;
        headerRow.height = 24;
        headerRow.eachCell((cell) => {
            cell.font = { name: 'Calibri', size: 10, bold: true, color: { argb: 'FFFFFFFF' } };
            cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF0275D8' } };
            cell.alignment = { vertical: 'middle', horizontal: 'center', wrapText: true };
            cell.border = {
                top: { style: 'thin', color: { argb: 'FFCBD5E1' } },
                left: { style: 'thin', color: { argb: 'FFCBD5E1' } },
                bottom: { style: 'thin', color: { argb: 'FFCBD5E1' } },
                right: { style: 'thin', color: { argb: 'FFCBD5E1' } }
            };
        });

        const thinBorder = {
            top: { style: 'thin', color: { argb: 'FFE2E8F0' } },
            left: { style: 'thin', color: { argb: 'FFE2E8F0' } },
            bottom: { style: 'thin', color: { argb: 'FFE2E8F0' } },
            right: { style: 'thin', color: { argb: 'FFE2E8F0' } }
        };

        for (let i = 0; i < rows.length; i++) {
            const d = rows[i];
            const rowNum = 4 + i;
            const row = sheet.getRow(rowNum);
            row.values = [
                i + 1,
                d.foto_url ? '' : '-',
                d.name || '-',
                d.kelompok || 'Learn To Swim',
                d.nik ? String(d.nik) : '-',
                d.nisnas ? String(d.nisnas) : '-',
                d.ttl || '-',
                d.phone ? String(d.phone) : '-',
                d.email || '-',
                d.tinggi_badan !== null && d.tinggi_badan !== '' ? Number(d.tinggi_badan) : '-',
                d.berat_badan !== null && d.berat_badan !== '' ? Number(d.berat_badan) : '-',
                d.sekolah || '-',
                d.kelas || '-'
            ];

            row.height = d.foto_url ? 56 : 24;

            row.eachCell((cell, colNumber) => {
                cell.font = { name: 'Calibri', size: 10, color: { argb: 'FF0F172A' } };
                cell.border = thinBorder;
                const isCentered = [1, 2, 4, 10, 11, 13].includes(colNumber);
                cell.alignment = {
                    vertical: 'middle',
                    horizontal: isCentered ? 'center' : 'left',
                    wrapText: true
                };
                if ([5, 6, 8].includes(colNumber)) {
                    cell.numFmt = '@';
                }
                if (i % 2 === 1) {
                    cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFF8FAFC' } };
                }
            });

            if (d.foto_url) {
                const imgData = await prepareExcelImage(d.foto_url);
                if (imgData && imgData.base64) {
                    const imageId = workbook.addImage({
                        base64: imgData.base64,
                        extension: imgData.extension || 'png'
                    });
                    const maxDim = 62;
                    const ratio = Math.min(maxDim / imgData.width, maxDim / imgData.height);
                    const drawW = Math.round(imgData.width * ratio);
                    const drawH = Math.round(imgData.height * ratio);

                    sheet.addImage(imageId, {
                        tl: { col: 1.18, row: (rowNum - 1) + 0.1 },
                        ext: { width: drawW, height: drawH },
                        editAs: 'oneCell'
                    });
                }
            }
        }

        const buffer = await workbook.xlsx.writeBuffer();
        const blob = new Blob([buffer], {
            type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        });
        const safeKel = String(kelompok).replace(/[^A-Za-z0-9_-]+/g, '_');
        const dateStr = new Date().toISOString().slice(0, 10);
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `Data_Atlet_${safeKel}_${dateStr}.xlsx`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(link.href);
    } catch (err) {
        alert('Gagal export Excel: ' + err.message);
    } finally {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }
    }
}

// =========================================================
// PENGAMBILAN WAKTU MULTI-ATLET (SPLIT + AUTO-REPLACE BEST TIME)
// =========================================================
let swLanes = [];
let swRunning = false;
let swStartPerf = 0;
let swElapsedMs = 0;
let swRafId = null;
let swCurrentStep = 1;

function syncStopwatchStep2Meta() {
    const metaEl = document.getElementById('sw-step2-meta');
    if (!metaEl) return;
    const gaya = document.getElementById('sw_gaya')?.value || 'Gaya Bebas';
    const jarak = document.getElementById('sw_jarak')?.value || '50m';
    metaEl.textContent = `${gaya} · ${jarak}`;
}

function goStopwatchStep(step) {
    if (swRunning && step !== 2) {
        alert('Hentikan stopwatch yang sedang berjalan terlebih dahulu.');
        return;
    }
    if (step === 2 && swLanes.length === 0) {
        alert('Pilih minimal 1 atlet hadir terlebih dahulu.');
        return;
    }

    swCurrentStep = step;
    [1, 2, 3].forEach((n) => {
        const panel = document.getElementById('sw-step-' + n);
        const pill = document.getElementById('sw-step-pill-' + n);
        const active = n === step;
        if (panel) panel.classList.toggle('hidden', !active);
        if (pill) {
            pill.classList.toggle('bg-[#0275d8]', active);
            pill.classList.toggle('text-white', active);
            pill.classList.toggle('text-slate-500', !active);
            pill.classList.toggle('hover:bg-slate-100', !active);
        }
    });

    if (step === 2) {
        syncStopwatchStep2Meta();
        renderStopwatchLanes();
    }

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function startNewStopwatchHeat(clearSelection) {
    resetStopwatch();
    if (clearSelection) {
        clearAllStopwatchAthletes();
        goStopwatchStep(1);
    } else {
        goStopwatchStep(2);
    }
}

function syncBestTimeTableFromResponse(data) {
    const tbody = document.getElementById('tabel-best-time-body');
    if (!tbody || !data) return;

    if (Array.isArray(data.replaced_ids)) {
        data.replaced_ids.forEach((oldId) => {
            document.getElementById('row-best-time-' + oldId)?.remove();
        });
    }

    if (data.status_best_time === 'kept_faster') {
        return;
    }

    const bt = data.best_time;
    if (!bt) return;

    tbody.querySelector('#empty-best-time-row')?.remove();
    const btId = Number(bt.id) || 0;
    document.getElementById('row-best-time-' + btId)?.remove();

    const safeNama = escapeJsAttr(bt.nama_atlet || '');
    const tr = document.createElement('tr');
    tr.id = 'row-best-time-' + btId;
    tr.innerHTML = `
        <td class="py-3 px-3 font-semibold text-slate-900">${escapeHtml(bt.nama_atlet)}</td>
        <td class="py-3 px-3">${escapeHtml(bt.gaya)}</td>
        <td class="py-3 px-3 text-center">${escapeHtml(bt.jarak)}</td>
        <td class="py-3 px-3 text-center">
            <span class="px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-slate-100 text-[#0275d8] border border-slate-200">${escapeHtml(bt.waktu)}</span>
        </td>
        <td class="py-3 px-3 text-slate-500">${escapeHtml(bt.tanggal)}</td>
        <td class="py-3 px-3 text-slate-600">${escapeHtml(bt.keterangan || '-')}</td>
        <td class="py-3 px-3 text-center">
            <button type="button" onclick="hapusBestTime(${btId}, '${safeNama}')"
                class="bg-white hover:bg-red-600 text-red-600 hover:text-white border border-slate-300 hover:border-red-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                Hapus
            </button>
        </td>
    `;
    tbody.prepend(tr);
}

function formatStopwatchMs(ms) {
    const totalCs = Math.max(0, Math.floor(ms / 10));
    const cs = totalCs % 100;
    const totalSec = Math.floor(totalCs / 100);
    const sec = totalSec % 60;
    const min = Math.floor(totalSec / 60);
    return (
        String(min).padStart(2, '0') + ':' +
        String(sec).padStart(2, '0') + '.' +
        String(cs).padStart(2, '0')
    );
}

function tambahAtletHadirStopwatch(nama) {
    const list = document.getElementById('sw-athlete-list');
    if (!list || !nama) return;

    const existing = Array.from(list.querySelectorAll('.sw-athlete-btn'))
        .some((b) => (b.getAttribute('data-athlete-name') || '').trim().toLowerCase() === nama.trim().toLowerCase());
    if (existing) return;

    document.getElementById('sw-empty-athletes')?.remove();

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.setAttribute('data-athlete-name', nama);
    btn.className = 'sw-athlete-btn w-full text-left px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 hover:border-[#0275d8] hover:bg-sky-50/50 transition flex items-center justify-between gap-2';
    btn.innerHTML = `<span class="text-xs font-bold text-slate-800 truncate">${escapeHtml(nama)}</span><span class="text-[10px] font-semibold text-slate-400 shrink-0">Pilih</span>`;
    btn.addEventListener('click', () => pilihAtletStopwatch(btn));
    list.prepend(btn);

    const countEl = document.getElementById('sw-present-count');
    if (countEl) {
        const total = list.querySelectorAll('.sw-athlete-btn').length;
        countEl.textContent = total + ' Hadir';
    }
}

function syncStopwatchAthleteButtons() {
    const selectedOrder = new Map();
    swLanes.forEach((lane, idx) => selectedOrder.set(lane.name, idx + 1));

    document.querySelectorAll('.sw-athlete-btn').forEach((el) => {
        const nama = el.getAttribute('data-athlete-name') || '';
        const order = selectedOrder.get(nama);
        const isActive = Boolean(order);

        el.classList.toggle('border-[#0275d8]', isActive);
        el.classList.toggle('bg-[#0275d8]', isActive);
        el.classList.toggle('text-white', isActive);
        el.classList.toggle('border-slate-200', !isActive);
        el.classList.toggle('bg-slate-50', !isActive);

        const spans = el.querySelectorAll('span');
        if (spans[0]) {
            spans[0].classList.toggle('text-white', isActive);
            spans[0].classList.toggle('text-slate-800', !isActive);
        }
        if (spans[1]) {
            spans[1].textContent = isActive ? ('Lintasan #' + order) : 'Pilih';
            spans[1].classList.toggle('text-sky-100', isActive);
            spans[1].classList.toggle('text-slate-400', !isActive);
        }
    });

    const countEl = document.getElementById('sw-selected-count');
    if (countEl) {
        countEl.textContent = swLanes.length + ' atlet dipilih';
    }

    const toggleBtn = document.getElementById('sw-btn-toggle');
    if (toggleBtn && !swRunning) {
        toggleBtn.disabled = swLanes.length === 0;
    }

    const toStep2Btn = document.getElementById('sw-btn-to-step2');
    if (toStep2Btn) {
        toStep2Btn.disabled = swLanes.length === 0;
        const label = toStep2Btn.querySelector('span');
        if (label) {
            label.textContent = swLanes.length
                ? `Lanjut ke Stopwatch (${swLanes.length} Atlet)`
                : 'Lanjut ke Stopwatch';
        }
    }
}

function renderStopwatchLanes() {
    const container = document.getElementById('sw-active-lanes');
    if (!container) return;

    if (swLanes.length === 0) {
        container.innerHTML = `<div class="p-4 rounded-xl border border-dashed border-slate-300 text-center text-xs text-slate-400">Belum ada atlet dipilih. Tap nama atlet pada daftar hadir di atas.</div>`;
        return;
    }

    container.innerHTML = swLanes.map((lane, idx) => {
        const statusHtml = lane.saveNote
            ? `<p class="text-[11px] font-semibold mt-1 ${lane.saveError ? 'text-red-600' : 'text-[#0275d8]'}">${escapeHtml(lane.saveNote)}</p>`
            : '';

        const timeDisplay = lane.finished && lane.finalTime
            ? `<span class="px-2.5 py-0.5 rounded-lg bg-[#0b2447] text-sky-300 font-mono text-xs font-bold shrink-0">${escapeHtml(lane.finalTime)}</span>`
            : `<span class="sw-lane-live-time font-mono text-xs font-bold text-slate-500 shrink-0">${swRunning ? formatStopwatchMs(swElapsedMs) : '00:00.00'}</span>`;

        const actionsHtml = lane.finished
            ? `<span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-semibold whitespace-nowrap">Tercatat</span>`
            : `
                <button type="button" onclick="finishAthleteStopwatch(${idx})" ${!swRunning ? 'disabled' : ''}
                    class="px-4 py-2 rounded-xl text-xs font-bold bg-[#0275d8] hover:bg-sky-600 text-white disabled:opacity-40 disabled:cursor-not-allowed transition shadow-sm whitespace-nowrap">
                    Split
                </button>
            `;

        return `
            <div class="p-3 sm:p-3.5 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-2.5">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                        <span class="px-2 py-0.5 rounded-md bg-[#0b2447] text-white text-[10px] font-bold shrink-0">#${idx + 1}</span>
                        <span class="text-xs font-bold text-slate-900 truncate">${escapeHtml(lane.name)}</span>
                        ${timeDisplay}
                    </div>
                    ${statusHtml}
                </div>
                <div class="shrink-0">
                    ${actionsHtml}
                </div>
            </div>
        `;
    }).join('');
}

function pilihAtletStopwatch(btn) {
    if (swRunning) {
        alert('Hentikan stopwatch yang sedang berjalan terlebih dahulu sebelum mengubah daftar atlet.');
        return;
    }

    const nama = btn.getAttribute('data-athlete-name') || '';
    if (!nama) return;

    const existingIdx = swLanes.findIndex((l) => l.name === nama);
    if (existingIdx !== -1) {
        swLanes.splice(existingIdx, 1);
    } else {
        swLanes.push({
            name: nama,
            splits: [],
            finished: false,
            finalTime: null,
            saveNote: '',
            saveError: false
        });
    }

    const statusEl = document.getElementById('sw-status-msg');
    if (statusEl) {
        statusEl.textContent = swLanes.length
            ? `${swLanes.length} atlet siap diambil waktunya bersamaan. Tekan Start Semua.`
            : 'Pilih atlet hadir di daftar, lalu tekan Start Semua.';
    }

    syncStopwatchAthleteButtons();
    renderStopwatchLanes();
}

function clearAllStopwatchAthletes() {
    if (swRunning) {
        alert('Hentikan stopwatch terlebih dahulu sebelum mereset pilihan atlet.');
        return;
    }
    swLanes = [];
    swElapsedMs = 0;
    const displayEl = document.getElementById('sw-display');
    const statusEl = document.getElementById('sw-status-msg');
    document.getElementById('sw-btn-to-step3')?.classList.add('hidden');
    if (displayEl) displayEl.textContent = '00:00.00';
    if (statusEl) statusEl.textContent = 'Pilihan dikosongkan. Pilih atlet hadir di daftar untuk mulai.';
    syncStopwatchAthleteButtons();
    renderStopwatchLanes();
}

function tickStopwatch() {
    if (!swRunning) return;
    swElapsedMs = performance.now() - swStartPerf;
    const formatted = formatStopwatchMs(swElapsedMs);

    const displayEl = document.getElementById('sw-display');
    if (displayEl) displayEl.textContent = formatted;

    document.querySelectorAll('.sw-lane-live-time').forEach((el) => {
        el.textContent = formatted;
    });

    swRafId = requestAnimationFrame(tickStopwatch);
}

function stopMasterClockUi() {
    swRunning = false;
    if (swRafId) cancelAnimationFrame(swRafId);
    const toggleBtn = document.getElementById('sw-btn-toggle');
    if (toggleBtn) {
        toggleBtn.disabled = swLanes.length === 0;
        toggleBtn.innerHTML = '<i class="fa-solid fa-play"></i><span>Start Semua</span>';
        toggleBtn.classList.remove('bg-red-600', 'hover:bg-red-700');
        toggleBtn.classList.add('bg-[#0275d8]', 'hover:bg-sky-500');
    }
}

function toggleStopwatch() {
    if (swLanes.length === 0) {
        alert('Pilih minimal 1 atlet yang hadir terlebih dahulu.');
        return;
    }

    const toggleBtn = document.getElementById('sw-btn-toggle');
    const statusEl = document.getElementById('sw-status-msg');

    if (!swRunning) {
        // Reset status finish/split tiap lane agar bisa mulai heat baru
        swLanes.forEach((l) => {
            l.splits = [];
            l.finished = false;
            l.finalTime = null;
            l.saveNote = '';
            l.saveError = false;
        });

        swRunning = true;
        swElapsedMs = 0;
        swStartPerf = performance.now();

        if (toggleBtn) {
            toggleBtn.innerHTML = '<i class="fa-solid fa-stop"></i><span>Stop &amp; Simpan Sisa</span>';
            toggleBtn.classList.remove('bg-[#0275d8]', 'hover:bg-sky-500');
            toggleBtn.classList.add('bg-red-600', 'hover:bg-red-700');
        }
        if (statusEl) {
            statusEl.textContent = `Stopwatch berjalan untuk ${swLanes.length} atlet — tekan Split pada atlet yang sudah finis.`;
        }
        renderStopwatchLanes();
        swRafId = requestAnimationFrame(tickStopwatch);

        if (window.innerWidth < 1024) {
            document.getElementById('sw-master-box')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    } else {
        // Stop semua atlet yang belum finish sekaligus
        const finalWaktu = formatStopwatchMs(performance.now() - swStartPerf);
        const displayEl = document.getElementById('sw-display');
        if (displayEl) displayEl.textContent = finalWaktu;

        stopMasterClockUi();

        swLanes.forEach((lane) => {
            if (!lane.finished) {
                lane.finished = true;
                lane.finalTime = finalWaktu;
                lane.saveNote = 'Menyimpan otomatis...';
                autoSaveStopwatchResult(lane, finalWaktu);
            }
        });

        if (statusEl) {
            statusEl.textContent = 'Semua lintasan selesai. Hasil tersimpan otomatis.';
        }
        document.getElementById('sw-btn-to-step3')?.classList.remove('hidden');
        renderStopwatchLanes();
        setTimeout(() => {
            if (!swRunning && swCurrentStep === 2) {
                goStopwatchStep(3);
            }
        }, 800);
    }
}

function recordAthleteSplit(idx) {
    if (!swRunning || !swLanes[idx] || swLanes[idx].finished) return;
    const splitWaktu = formatStopwatchMs(performance.now() - swStartPerf);
    swLanes[idx].splits.push(splitWaktu);
    renderStopwatchLanes();
}

function finishAthleteStopwatch(idx) {
    if (!swRunning || !swLanes[idx] || swLanes[idx].finished) return;
    const finalWaktu = formatStopwatchMs(performance.now() - swStartPerf);
    const lane = swLanes[idx];
    lane.finished = true;
    lane.finalTime = finalWaktu;
    lane.saveNote = 'Menyimpan otomatis...';

    const allDone = swLanes.every((l) => l.finished);
    if (allDone) {
        const displayEl = document.getElementById('sw-display');
        if (displayEl) displayEl.textContent = finalWaktu;
        stopMasterClockUi();
        const statusEl = document.getElementById('sw-status-msg');
        if (statusEl) statusEl.textContent = 'Semua atlet di heat ini telah finish & otomatis disimpan.';
        document.getElementById('sw-btn-to-step3')?.classList.remove('hidden');
        setTimeout(() => {
            if (!swRunning && swCurrentStep === 2) {
                goStopwatchStep(3);
            }
        }, 800);
    }

    renderStopwatchLanes();
    autoSaveStopwatchResult(lane, finalWaktu);
}

function resetStopwatch() {
    stopMasterClockUi();
    swElapsedMs = 0;
    swLanes.forEach((l) => {
        l.splits = [];
        l.finished = false;
        l.finalTime = null;
        l.saveNote = '';
        l.saveError = false;
    });

    const displayEl = document.getElementById('sw-display');
    const statusEl = document.getElementById('sw-status-msg');
    document.getElementById('sw-btn-to-step3')?.classList.add('hidden');
    if (displayEl) displayEl.textContent = '00:00.00';
    if (statusEl) {
        statusEl.textContent = swLanes.length
            ? `Stopwatch direset. ${swLanes.length} atlet siap mulai lagi.`
            : 'Pilih atlet hadir di daftar, lalu tekan Start Semua.';
    }
    renderStopwatchLanes();
}

function autoSaveStopwatchResult(lane, waktuStr) {
    const namaAtlet = lane.name;
    const gaya = document.getElementById('sw_gaya')?.value || 'Gaya Bebas';
    const jarak = document.getElementById('sw_jarak')?.value || '50m';
    const keterangan = document.getElementById('sw_keterangan')?.value.trim() || 'Pengambilan Waktu Latihan';
    const tanggal = document.getElementById('filter-tanggal')?.value || new Date().toISOString().slice(0, 10);

    const resList = document.getElementById('sw-results-list');
    let tempRow = null;
    if (resList) {
        document.getElementById('sw-empty-results')?.remove();
        tempRow = document.createElement('div');
        tempRow.className = 'p-3.5 rounded-2xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-3';
        tempRow.innerHTML = `
            <div class="min-w-0">
                <p class="text-xs font-bold text-slate-900 truncate">${escapeHtml(namaAtlet)}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">${escapeHtml(gaya)} &middot; ${escapeHtml(jarak)}</p>
            </div>
            <div class="flex flex-col sm:flex-row items-end sm:items-center gap-1.5 shrink-0">
                <span class="px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-white text-[#0275d8] border border-slate-200">${escapeHtml(waktuStr)}</span>
                <span class="sw-save-cell text-[10px] text-slate-500">Menyimpan...</span>
            </div>
        `;
        resList.prepend(tempRow);
    }

    fetch('/pelatih/store-best-time', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify({
            nama_atlet: namaAtlet,
            gaya: gaya,
            jarak: jarak,
            waktu: waktuStr,
            tanggal: tanggal,
            keterangan: keterangan
        })
    })
    .then(async (res) => {
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || `Server error (${res.status})`);
        return data;
    })
    .then((data) => {
        let badgeText = 'Tersimpan';
        let noteText = 'Tersimpan ke Best Time';

        if (data.status_best_time === 'updated') {
            badgeText = data.previous_waktu ? `Rekor Baru (← ${data.previous_waktu})` : 'Rekor Baru!';
            noteText = data.message || 'Rekor baru! Best Time diperbarui.';
        } else if (data.status_best_time === 'kept_faster') {
            badgeText = `Tetap ${data.best_time?.waktu || ''}`;
            noteText = data.message || 'Best Time lama lebih cepat (dipertahankan).';
        }

        lane.saveNote = noteText;
        lane.saveError = false;
        renderStopwatchLanes();

        if (tempRow) {
            const cell = tempRow.querySelector('.sw-save-cell');
            if (cell) {
                const badgeClass = data.status_best_time === 'kept_faster'
                    ? 'bg-slate-100 text-slate-600 border-slate-200'
                    : 'bg-slate-100 text-[#0275d8] border-slate-200';
                cell.innerHTML = `<span class="px-2.5 py-1 rounded-full text-[10px] font-semibold border ${badgeClass}">${escapeHtml(badgeText)}</span>`;
            }
        }

        syncBestTimeTableFromResponse(data);
    })
    .catch((err) => {
        lane.saveNote = 'Gagal simpan: ' + err.message;
        lane.saveError = true;
        renderStopwatchLanes();

        if (tempRow) {
            const cell = tempRow.querySelector('.sw-save-cell');
            if (cell) {
                cell.innerHTML = '<span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-100 text-red-600 border border-slate-200">Gagal</span>';
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const fotoAtletInput = document.getElementById('data_atlet_foto');
    if (fotoAtletInput) {
        fotoAtletInput.addEventListener('change', (ev) => {
            const file = ev.target.files && ev.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (loadEv) => {
                    setDataAtletFotoPreview(loadEv.target.result, document.getElementById('data_atlet_nama')?.value || 'A');
                };
                reader.readAsDataURL(file);
            }
        });
    }

    const hash = window.location.hash.replace('#', '');
    if (hash && document.getElementById('tab-' + hash)) {
        switchTab(hash);
    } else {
        switchTab(document.getElementById('tab-beranda') ? 'beranda' : 'kehadiran-atlet');
    }
});