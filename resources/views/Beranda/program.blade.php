@php
    $logoUrl = asset('images/logo-tbsc.jpeg');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tirta Bima Swimming Club</title>
    <link rel="icon" type="image/jpeg" href="{{ $logoUrl }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/beranda.css?v={{ filemtime(public_path('css/beranda.css')) }}">
</head>
<body class="bg-slate-100 min-h-[100dvh] flex flex-col font-sans antialiased text-slate-800 pt-16 lg:pt-20 pb-20 lg:pb-0">

    {{-- Desktop Full-Width Navbar (>= lg) --}}
    <header class="hidden lg:block fixed top-0 inset-x-0 z-40 w-full desktop-full-nav border-b border-slate-200/90">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between gap-4">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ $logoUrl }}" alt="Logo Tirta Bima Swimming Club"
                    class="w-10 h-10 rounded-xl object-contain bg-white p-1 border border-slate-200 shrink-0">
                <div class="leading-tight">
                    <span class="block text-sm font-extrabold text-[#0b2447] tracking-wide">Tirta Bima</span>
                    <span class="block text-[10px] font-bold uppercase tracking-widest text-[#0275d8]">Swimming Club</span>
                </div>
            </a>

            <nav aria-label="Navigasi desktop" class="flex items-center gap-1.5">
                <a href="{{ route('beranda') }}"
                    class="desktop-nav-link {{ request()->routeIs('beranda') ? 'is-active' : 'text-slate-600' }} px-3.5 py-2 rounded-xl text-xs font-semibold">
                    Beranda
                </a>

                {{-- Dropdown Profil (Tentang & Kontak) --}}
                <div class="relative nav-dropdown py-2">
                    <button type="button"
                        class="desktop-nav-link {{ request()->routeIs('beranda.tentang', 'beranda.kontak') ? 'is-active' : 'text-slate-600' }} px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5">
                        <span>Profil</span>
                        <i class="fa-solid fa-chevron-down text-[10px] opacity-70"></i>
                    </button>
                    <div class="nav-dropdown-panel absolute left-0 top-full mt-1 w-44 bg-white rounded-xl shadow-lg border border-slate-200 p-1.5 z-50">
                        <a href="{{ route('beranda.tentang') }}"
                            class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-100 hover:text-[#0275d8] transition">
                            Tentang Klub
                        </a>
                        <a href="{{ route('beranda.kontak') }}"
                            class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-100 hover:text-[#0275d8] transition">
                            Kontak
                        </a>
                    </div>
                </div>

                {{-- Dropdown Program (Program & Pelatih) --}}
                <div class="relative nav-dropdown py-2">
                    <button type="button"
                        class="desktop-nav-link {{ request()->routeIs('beranda.program', 'beranda.pelatih') ? 'is-active' : 'text-slate-600' }} px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5">
                        <span>Program</span>
                        <i class="fa-solid fa-chevron-down text-[10px] opacity-70"></i>
                    </button>
                    <div class="nav-dropdown-panel absolute left-0 top-full mt-1 w-44 bg-white rounded-xl shadow-lg border border-slate-200 p-1.5 z-50">
                        <a href="{{ route('beranda.program') }}"
                            class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-100 hover:text-[#0275d8] transition">
                            Program Latihan
                        </a>
                        <a href="{{ route('beranda.pelatih') }}"
                            class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-100 hover:text-[#0275d8] transition">
                            Pelatih
                        </a>
                    </div>
                </div>

                <a href="{{ route('beranda.prestasi') }}"
                    class="desktop-nav-link {{ request()->routeIs('beranda.prestasi') ? 'is-active' : 'text-slate-600' }} px-3.5 py-2 rounded-xl text-xs font-semibold">
                    Timeline Prestasi
                </a>
                <a href="{{ route('beranda.event') }}"
                    class="desktop-nav-link {{ request()->routeIs('beranda.event') ? 'is-active' : 'text-slate-600' }} px-3.5 py-2 rounded-xl text-xs font-semibold">
                    Event
                </a>
                <a href="{{ route('beranda.berita') }}"
                    class="desktop-nav-link {{ request()->routeIs('beranda.berita') ? 'is-active' : 'text-slate-600' }} px-3.5 py-2 rounded-xl text-xs font-semibold">
                    Berita
                </a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <button type="button" data-theme-toggle aria-label="Ganti mode gelap atau terang" aria-pressed="false"
                    class="theme-toggle-btn w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-[#0b2447] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-moon theme-icon text-sm"></i>
                </button>
                <a href="{{ route('register') }}"
                    class="px-4 py-2.5 rounded-xl bg-[#0b2447] hover:bg-[#0275d8] text-white text-xs font-bold transition">
                    Daftar
                </a>
                <a href="{{ route('login') }}"
                    class="px-4 py-2.5 rounded-xl border border-[#0275d8] text-[#0275d8] hover:bg-sky-50 text-xs font-bold transition">
                    Masuk
                </a>
            </div>
        </div>
    </header>

    {{-- Mobile Header Bersih (Hanya Brand + Mode Gelap, tanpa hamburger) --}}
    <header class="lg:hidden fixed top-0 inset-x-0 z-40 w-full bg-[#0b2447] text-white border-b border-slate-700/60 shadow-md">
        <div class="px-4 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 min-w-0">
                <img src="{{ $logoUrl }}" alt="Logo Tirta Bima"
                    class="w-9 h-9 rounded-xl object-contain bg-white p-0.5 shrink-0">
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-wide text-white">Tirta Bima</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-sky-300">Swimming Club</span>
                </div>
            </a>

            <button type="button" data-theme-toggle aria-label="Ganti mode gelap atau terang" aria-pressed="false"
                class="theme-toggle-btn w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-sky-300 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-moon theme-icon text-xs"></i>
            </button>
        </div>
    </header>

    {{-- Overlay & Mobile Bottom Sheet (Naik dari Bawah saat Menu ditekan) --}}
    <div id="beranda-sheet-overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[45] hidden lg:hidden"></div>
    <div id="beranda-bottom-sheet"
        class="lg:hidden fixed inset-x-0 bottom-0 z-50 bg-white rounded-t-3xl border-t border-slate-200 shadow-2xl transform translate-y-full pointer-events-none transition-transform duration-200 max-h-[82dvh] overflow-y-auto pb-6">
        <div class="px-5 pt-3 pb-4 border-b border-slate-100">
            <div class="w-10 h-1 rounded-full bg-slate-300 mx-auto mb-3"></div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-extrabold text-[#0b2447]">Menu Lainnya</span>
                <button type="button" id="btn-close-sheet" aria-label="Tutup menu"
                    class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        </div>

        <div class="p-5 space-y-5 text-xs">
            {{-- Grup Profil --}}
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Profil Klub</p>
                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('beranda.tentang') }}"
                        class="sheet-link {{ request()->routeIs('beranda.tentang') ? 'is-active bg-[#0275d8] text-white border-[#0275d8]' : 'bg-slate-50 text-[#0b2447] border-slate-200' }} px-3.5 py-3 rounded-xl border font-bold text-center transition">
                        Tentang Klub
                    </a>
                    <a href="{{ route('beranda.kontak') }}"
                        class="sheet-link {{ request()->routeIs('beranda.kontak') ? 'is-active bg-[#0275d8] text-white border-[#0275d8]' : 'bg-slate-50 text-[#0b2447] border-slate-200' }} px-3.5 py-3 rounded-xl border font-bold text-center transition">
                        Kontak &amp; Peta
                    </a>
                </div>
            </div>

            {{-- Grup Pelatih & Prestasi --}}
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Pelatih &amp; Prestasi</p>
                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('beranda.pelatih') }}"
                        class="sheet-link {{ request()->routeIs('beranda.pelatih') ? 'is-active bg-[#0275d8] text-white border-[#0275d8]' : 'bg-slate-50 text-[#0b2447] border-slate-200' }} px-3.5 py-3 rounded-xl border font-bold text-center transition">
                        Daftar Pelatih
                    </a>
                    <a href="{{ route('beranda.prestasi') }}"
                        class="sheet-link {{ request()->routeIs('beranda.prestasi') ? 'is-active bg-[#0275d8] text-white border-[#0275d8]' : 'bg-slate-50 text-[#0b2447] border-slate-200' }} px-3.5 py-3 rounded-xl border font-bold text-center transition">
                        Timeline Prestasi
                    </a>
                </div>
            </div>

            {{-- Grup Akun --}}
            <div class="pt-4 border-t border-slate-100 grid grid-cols-2 gap-2.5">
                <a href="{{ route('register') }}"
                    class="py-3 px-4 rounded-xl bg-[#0275d8] hover:bg-sky-600 text-white font-bold text-center transition">
                    Daftar Akun
                </a>
                <a href="{{ route('login') }}"
                    class="py-3 px-4 rounded-xl border border-[#0275d8] text-[#0275d8] font-bold text-center transition">
                    Masuk
                </a>
            </div>
        </div>
    </div>

    {{-- Mobile Bottom Navigation Bar (< lg) --}}
    <nav aria-label="Navigasi bawah mobile" class="lg:hidden fixed bottom-0 inset-x-0 z-40 w-full mobile-bottom-bar border-t border-slate-200">
        <div class="grid grid-cols-5 h-16 max-w-md mx-auto">
            <a href="{{ route('beranda') }}"
                class="mobile-dock-item {{ request()->routeIs('beranda') ? 'is-active' : 'text-slate-500' }} flex flex-col items-center justify-center gap-0.5">
                <i class="fa-solid fa-house text-sm"></i>
                <span class="text-[10px] font-bold">Beranda</span>
            </a>
            <a href="{{ route('beranda.program') }}"
                class="mobile-dock-item {{ request()->routeIs('beranda.program') ? 'is-active' : 'text-slate-500' }} flex flex-col items-center justify-center gap-0.5">
                <i class="fa-solid fa-person-swimming text-sm"></i>
                <span class="text-[10px] font-bold">Program</span>
            </a>
            <a href="{{ route('beranda.event') }}"
                class="mobile-dock-item {{ request()->routeIs('beranda.event') ? 'is-active' : 'text-slate-500' }} flex flex-col items-center justify-center gap-0.5">
                <i class="fa-regular fa-calendar text-sm"></i>
                <span class="text-[10px] font-bold">Event</span>
            </a>
            <a href="{{ route('beranda.berita') }}"
                class="mobile-dock-item {{ request()->routeIs('beranda.berita') ? 'is-active' : 'text-slate-500' }} flex flex-col items-center justify-center gap-0.5">
                <i class="fa-regular fa-newspaper text-sm"></i>
                <span class="text-[10px] font-bold">Berita</span>
            </a>
            <button type="button" id="btn-open-sheet"
                class="mobile-dock-item {{ request()->routeIs('beranda.tentang', 'beranda.kontak', 'beranda.pelatih', 'beranda.prestasi') ? 'is-active' : 'text-slate-500' }} flex flex-col items-center justify-center gap-0.5">
                <i class="fa-solid fa-ellipsis text-base"></i>
                <span class="text-[10px] font-bold">Menu</span>
            </button>
        </div>
    </nav>



    <main class="flex-1">
        {{-- Header Halaman --}}
        <section class="hero-canvas pt-10 pb-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row md:items-end justify-between gap-5 reveal-up is-visible">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-[#0275d8]">Program Latihan</p>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0b2447] mt-1">
                        3 Jenjang Program Pembinaan
                    </h1>
                    <p class="text-sm text-slate-600 mt-2 max-w-xl">
                        Pilih jenjang yang sesuai dengan kemampuan renang saat ini: mulai dari pengenalan dasar, pemantapan teknik, hingga kelas prestasi.
                    </p>
                </div>

                <div role="tablist" aria-label="Pilih program pembinaan"
                    class="grid grid-cols-3 w-full md:w-auto md:inline-flex bg-slate-100 p-1 rounded-xl border border-slate-200 gap-1">
                    <button type="button" role="tab" aria-selected="true" data-program-tab="lts"
                        class="program-tab-btn is-active px-2.5 sm:px-4 py-2 rounded-lg text-[11px] sm:text-xs font-bold text-center whitespace-nowrap">
                        Learn To Swim
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-program-tab="intermediate"
                        class="program-tab-btn px-2.5 sm:px-4 py-2 rounded-lg text-[11px] sm:text-xs font-bold text-center whitespace-nowrap">
                        Intermediate
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-program-tab="champions"
                        class="program-tab-btn px-2.5 sm:px-4 py-2 rounded-lg text-[11px] sm:text-xs font-bold text-center whitespace-nowrap">
                        Champions
                    </button>
                </div>
            </div>
        </section>

        {{-- Panel Program Interaktif --}}
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 reveal-up">
            {{-- Panel 1: Learn To Swim --}}
            <div data-program-panel="lts" class="program-panel bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0275d8]">Jenjang 01 · Dasar</span>
                    <h2 class="text-2xl font-extrabold text-[#0b2447]">Learn To Swim</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Program awal untuk membangun keberanian dan kenyamanan di air, teknik pernapasan yang benar, posisi tubuh mengapung, meluncur, hingga pengenalan gerakan dasar renang secara aman.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-xs font-bold text-[#0b2447]">Adaptasi &amp; Pernapasan</p>
                            <p class="text-[11px] text-slate-500 mt-1">Melatih kontrol napas dan keseimbangan di kolam.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-xs font-bold text-[#0b2447]">Koordinasi Dasar</p>
                            <p class="text-[11px] text-slate-500 mt-1">Gerakan kaki, tangan, dan luncuran gaya bebas &amp; dada.</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-5 bg-slate-50 rounded-xl p-6 border border-slate-200 space-y-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Ringkasan Learn To Swim</p>
                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between py-2 border-b border-slate-200">
                            <span class="text-slate-500">Sasaran</span>
                            <span class="font-bold text-[#0b2447]">Pemula &amp; Pengenalan Air</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-200">
                            <span class="text-slate-500">Jadwal</span>
                            <span class="font-bold text-[#0b2447]">Senin, Rabu, Jumat (15.30–17.30)</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-500">Tahap Berikutnya</span>
                            <span class="font-bold text-[#0275d8]">Naik ke Intermediate</span>
                        </div>
                    </div>
                    <p class="pt-2 border-t border-slate-200 text-[11px] text-slate-500 leading-relaxed">
                        Jenjang awal bagi pendaftar baru sebelum naik tingkat ke kelas Intermediate berdasarkan evaluasi pelatih.
                    </p>
                </div>
            </div>

            {{-- Panel 2: Intermediate --}}
            <div data-program-panel="intermediate" class="program-panel hidden bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0275d8]">Jenjang 02 · Menengah</span>
                    <h2 class="text-2xl font-extrabold text-[#0b2447]">Intermediate</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Jembatan antara kelas pemula dan prestasi. Perenang difokuskan pada penyempurnaan teknik 4 gaya renang (bebas, punggung, dada, kupu-kupu), peningkatan daya tahan jarak, serta efisiensi pembalikan dan start.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-xs font-bold text-[#0b2447]">Penguasaan 4 Gaya</p>
                            <p class="text-[11px] text-slate-500 mt-1">Koreksi detail kayuhan, tendangan, dan ritme napas.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-xs font-bold text-[#0b2447]">Daya Tahan &amp; Jarak</p>
                            <p class="text-[11px] text-slate-500 mt-1">Peningkatan stamina dan persiapan uji teknik lanjutan.</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-5 bg-slate-50 rounded-xl p-6 border border-slate-200 space-y-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Ringkasan Intermediate</p>
                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between py-2 border-b border-slate-200">
                            <span class="text-slate-500">Sasaran</span>
                            <span class="font-bold text-[#0b2447]">Perenang Lanjutan Dasar</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-200">
                            <span class="text-slate-500">Jadwal</span>
                            <span class="font-bold text-[#0b2447]">Senin, Rabu, Jumat (15.30–17.30)</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-500">Tahap Berikutnya</span>
                            <span class="font-bold text-[#0275d8]">Promosi ke Champions</span>
                        </div>
                    </div>
                    <p class="pt-2 border-t border-slate-200 text-[11px] text-slate-500 leading-relaxed">
                        Penempatan atau kenaikan ke jenjang Intermediate ditentukan melalui evaluasi teknik oleh pelatih.
                    </p>
                </div>
            </div>

            {{-- Panel 3: Champions --}}
            <div data-program-panel="champions" class="program-panel hidden bg-[#0b2447] text-white rounded-2xl p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-sky-300">Jenjang 03 · Prestasi</span>
                    <h2 class="text-2xl font-extrabold">Champions</h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Program intensif bagi atlet kompetitif dengan kurikulum program latihan harian, penguatan kecepatan dan daya tahan lomba, serta persiapan menghadapi kejuaraan tingkat daerah hingga nasional.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <div class="p-4 rounded-xl bg-white/10 border border-white/15">
                            <p class="text-xs font-bold text-white">Latihan Kompetitif</p>
                            <p class="text-[11px] text-slate-300 mt-1">Peningkatan kecepatan, start, dan turn lomba.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-white/10 border border-white/15">
                            <p class="text-xs font-bold text-white">Program Latihan Khusus</p>
                            <p class="text-[11px] text-slate-300 mt-1">Materi latihan terstruktur langsung dari pelatih.</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-5 bg-white/10 rounded-xl p-6 border border-white/15 space-y-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-sky-300">Ringkasan Champions</p>
                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between py-2 border-b border-white/10">
                            <span class="text-slate-300">Sasaran</span>
                            <span class="font-bold text-white">Atlet Kompetitif</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-white/10">
                            <span class="text-slate-300">Jadwal</span>
                            <span class="font-bold text-sky-300">Senin – Jumat (15.30–17.30)</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-300">Target</span>
                            <span class="font-bold text-white">Kejuaraan Resmi</span>
                        </div>
                    </div>
                    <p class="pt-2 border-t border-white/10 text-[11px] text-slate-300 leading-relaxed">
                        Promosi ke kelas Champions ditentukan melalui evaluasi teknik, kedisiplinan, dan catatan waktu oleh pelatih.
                    </p>
                </div>
            </div>

            {{-- Ringkasan 3 Kartu Program Sejajar (Klik untuk ganti jenjang) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-6">
                <button type="button" data-program-card="lts"
                    class="program-summary-card text-left bg-white rounded-2xl p-5 border border-[#0275d8] ring-2 ring-[#0275d8]/20 tb-card-lift cursor-pointer transition">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">01 · Dasar</span>
                    <h3 class="text-base font-extrabold text-[#0b2447] mt-1.5">Learn To Swim</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Pengenalan air, pernapasan, dan teknik dasar renang bagi pemula.</p>
                </button>
                <button type="button" data-program-card="intermediate"
                    class="program-summary-card text-left bg-white rounded-2xl p-5 border border-slate-200 hover:border-[#0275d8] tb-card-lift cursor-pointer transition">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">02 · Menengah</span>
                    <h3 class="text-base font-extrabold text-[#0b2447] mt-1.5">Intermediate</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Pemantapan 4 gaya renang, daya tahan jarak, dan teknik start-turn.</p>
                </button>
                <button type="button" data-program-card="champions"
                    class="program-summary-card text-left bg-white rounded-2xl p-5 border border-slate-200 hover:border-[#0275d8] tb-card-lift cursor-pointer transition">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">03 · Prestasi</span>
                    <h3 class="text-base font-extrabold text-[#0b2447] mt-1.5">Champions</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Latihan kompetitif terprogram dan kesiapan menghadapi kejuaraan resmi.</p>
                </button>
            </div>
        </section>

        {{-- FAQ Program --}}
        <section class="max-w-4xl mx-auto px-4 sm:px-6 pb-12 pt-4 reveal-up">
            <div class="mb-5">
                <p class="text-xs font-bold uppercase tracking-widest text-[#0275d8]">Informasi Program</p>
                <h2 class="text-2xl font-extrabold text-[#0b2447] mt-1">Pertanyaan Seputar Kelas</h2>
            </div>

            <div class="space-y-3">
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <button type="button" class="faq-btn w-full px-5 py-4 text-left flex items-center justify-between gap-4"
                        aria-expanded="true" aria-controls="faq-p1">
                        <span class="text-sm font-bold text-[#0b2447]">Apakah pemula yang belum bisa berenang boleh bergabung?</span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 faq-chevron shrink-0"></i>
                    </button>
                    <div id="faq-p1" class="px-5 pb-4 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Tentu. Kelas <strong>Learn To Swim</strong> disiapkan khusus untuk pemula dari tahap pengenalan air hingga mampu berenang dengan teknik yang benar.
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <button type="button" class="faq-btn w-full px-5 py-4 text-left flex items-center justify-between gap-4"
                        aria-expanded="false" aria-controls="faq-p2">
                        <span class="text-sm font-bold text-[#0b2447]">Bagaimana cara naik tingkat dari Learn To Swim ke Intermediate atau Champions?</span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 faq-chevron shrink-0"></i>
                    </button>
                    <div id="faq-p2" class="hidden px-5 pb-4 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Pelatih melakukan evaluasi teknik dan kesiapan fisik secara berkala. Jika memenuhi standar kelompok berikutnya, atlet akan direkomendasikan naik ke jenjang Intermediate maupun Champions.
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-white border-t border-slate-200 text-slate-600 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3">
                <img src="{{ $logoUrl }}" alt="Logo Tirta Bima"
                    class="w-9 h-9 rounded-xl object-contain bg-white p-1 border border-slate-200 shrink-0">
                <div>
                    <p class="font-extrabold text-[#0b2447]">Tirta Bima Swimming Club</p>
                    <p class="text-[11px] text-slate-500">Pembinaan Atlet Renang · Sejak 2018</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-4 text-slate-500 font-semibold">
                <a href="{{ route('beranda') }}" class="hover:text-[#0275d8] transition">Beranda</a>
                <a href="{{ route('beranda.tentang') }}" class="hover:text-[#0275d8] transition">Tentang</a>
                <a href="{{ route('beranda.kontak') }}" class="hover:text-[#0275d8] transition">Kontak</a>
                <a href="{{ route('beranda.program') }}" class="hover:text-[#0275d8] transition">Program</a>
                <a href="{{ route('beranda.pelatih') }}" class="hover:text-[#0275d8] transition">Pelatih</a>
                <a href="{{ route('beranda.prestasi') }}" class="hover:text-[#0275d8] transition">Prestasi</a>
                <a href="{{ route('beranda.event') }}" class="hover:text-[#0275d8] transition">Event</a>
                <a href="{{ route('beranda.berita') }}" class="hover:text-[#0275d8] transition">Berita</a>
            </div>

            <p class="text-slate-400">
                &copy; {{ date('Y') }} Tirta Bima Swimming Club.
            </p>
        </div>
    </footer>

    <script src="/js/beranda.js?v={{ filemtime(public_path('js/beranda.js')) }}"></script>
</body>
</html>
