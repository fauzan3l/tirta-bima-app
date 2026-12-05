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
    <link rel="stylesheet" href="/css/beranda.css">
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

    {{-- Mobile Navbar 1: Full-Width Navy Top Bar + Sidebar Drawer (< lg) --}}
    <header class="lg:hidden fixed top-0 inset-x-0 z-40 w-full bg-[#0b2447] text-white border-b border-slate-700/60 shadow-md">
        <div class="px-4 h-16 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <button type="button" id="btn-open-drawer" aria-label="Buka menu samping"
                    class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center shrink-0 transition">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <a href="{{ route('beranda') }}" class="flex items-center gap-2 min-w-0">
                    <img src="{{ $logoUrl }}" alt="Logo Tirta Bima"
                        class="w-9 h-9 rounded-xl object-contain bg-white p-0.5 shrink-0">
                    <div class="leading-tight truncate">
                        <span class="block text-sm font-bold tracking-wide text-white truncate">Tirta Bima</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-sky-300 truncate">Swimming Club</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" data-theme-toggle aria-label="Ganti mode gelap atau terang" aria-pressed="false"
                    class="theme-toggle-btn w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-sky-300 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-moon theme-icon text-xs"></i>
                </button>
                <a href="{{ route('register') }}"
                    class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/15 transition">
                    Daftar
                </a>
                <a href="{{ route('login') }}"
                    class="px-3.5 py-2 rounded-xl bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-bold transition">
                    Masuk
                </a>
            </div>
        </div>
    </header>

    {{-- Overlay & Left Slide-In Drawer Mobile --}}
    <div id="beranda-mobile-overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden lg:hidden"></div>
    <aside id="beranda-mobile-drawer"
        class="fixed inset-y-0 left-0 w-72 max-w-[84vw] bg-[#0b2447] text-white z-50 transform -translate-x-full transition-transform duration-200 flex flex-col justify-between overflow-y-auto shadow-2xl lg:hidden">
        <div>
            <div class="p-4 border-b border-slate-700/60 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ $logoUrl }}" alt="Logo Tirta Bima"
                        class="w-9 h-9 rounded-xl object-contain bg-white p-1 shrink-0">
                    <div>
                        <span class="text-sm font-bold block leading-tight">Tirta Bima</span>
                        <span class="text-[10px] uppercase font-semibold text-sky-300 tracking-wider">Sejak 2018</span>
                    </div>
                </div>
                <button type="button" id="btn-close-drawer" aria-label="Tutup menu"
                    class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-slate-200 flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <nav class="p-3.5 space-y-1 text-xs font-medium">
                <a href="{{ route('beranda') }}"
                    class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('beranda') ? 'bg-[#0275d8] text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    Beranda
                </a>

                {{-- Accordion Profil --}}
                <div>
                    <button type="button" data-accordion-toggle="mob-acc-profil"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('beranda.tentang', 'beranda.kontak') ? 'bg-[#0275d8] text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <span>Profil</span>
                        <i class="fa-solid fa-chevron-down text-[10px] accordion-chevron transition-transform"></i>
                    </button>
                    <div id="mob-acc-profil" class="{{ request()->routeIs('beranda.tentang', 'beranda.kontak') ? '' : 'hidden' }} pl-6 pr-3 py-1 space-y-1 text-xs text-slate-300">
                        <a href="{{ route('beranda.tentang') }}" class="block py-1.5 hover:text-white {{ request()->routeIs('beranda.tentang') ? 'text-sky-300 font-bold' : '' }}">Tentang Klub</a>
                        <a href="{{ route('beranda.kontak') }}" class="block py-1.5 hover:text-white {{ request()->routeIs('beranda.kontak') ? 'text-sky-300 font-bold' : '' }}">Kontak</a>
                    </div>
                </div>

                {{-- Accordion Program --}}
                <div>
                    <button type="button" data-accordion-toggle="mob-acc-program"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('beranda.program', 'beranda.pelatih') ? 'bg-[#0275d8] text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <span>Program</span>
                        <i class="fa-solid fa-chevron-down text-[10px] accordion-chevron transition-transform"></i>
                    </button>
                    <div id="mob-acc-program" class="{{ request()->routeIs('beranda.program', 'beranda.pelatih') ? '' : 'hidden' }} pl-6 pr-3 py-1 space-y-1 text-xs text-slate-300">
                        <a href="{{ route('beranda.program') }}" class="block py-1.5 hover:text-white {{ request()->routeIs('beranda.program') ? 'text-sky-300 font-bold' : '' }}">Program Latihan</a>
                        <a href="{{ route('beranda.pelatih') }}" class="block py-1.5 hover:text-white {{ request()->routeIs('beranda.pelatih') ? 'text-sky-300 font-bold' : '' }}">Pelatih</a>
                    </div>
                </div>

                <a href="{{ route('beranda.prestasi') }}"
                    class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('beranda.prestasi') ? 'bg-[#0275d8] text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    Timeline Prestasi
                </a>
                <a href="{{ route('beranda.event') }}"
                    class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('beranda.event') ? 'bg-[#0275d8] text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    Event &amp; Kalender
                </a>
                <a href="{{ route('beranda.berita') }}"
                    class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('beranda.berita') ? 'bg-[#0275d8] text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    Berita Klub
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-700/60 space-y-2">
            <a href="{{ route('register') }}"
                class="w-full py-2.5 px-4 rounded-xl bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-bold block text-center transition">
                Daftar Akun Baru
            </a>
            <a href="{{ route('login') }}"
                class="w-full py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold border border-white/15 block text-center transition">
                Masuk Akun
            </a>
        </div>
    </aside>

    {{-- Mobile Navbar 2: Full-Width Bottom Bar (< lg) --}}
    <nav aria-label="Navigasi bawah mobile" class="lg:hidden fixed bottom-0 inset-x-0 z-40 w-full mobile-bottom-bar border-t border-slate-200">
        <div class="grid grid-cols-5 h-16 max-w-md mx-auto">
            <a href="{{ route('beranda') }}"
                class="mobile-dock-item {{ request()->routeIs('beranda') ? 'is-active' : 'text-slate-500' }} flex flex-col items-center justify-center gap-0.5">
                <i class="fa-solid fa-house text-sm"></i>
                <span class="text-[10px] font-bold">Beranda</span>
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
            <a href="{{ route('beranda.prestasi') }}"
                class="mobile-dock-item {{ request()->routeIs('beranda.prestasi') ? 'is-active' : 'text-slate-500' }} flex flex-col items-center justify-center gap-0.5">
                <i class="fa-solid fa-award text-sm"></i>
                <span class="text-[10px] font-bold">Prestasi</span>
            </a>
            <a href="{{ route('login') }}"
                class="mobile-dock-item flex flex-col items-center justify-center gap-0.5 text-[#0275d8]">
                <i class="fa-solid fa-right-to-bracket text-sm"></i>
                <span class="text-[10px] font-bold">Masuk</span>
            </a>
        </div>
    </nav>

    <main class="flex-1">
        {{-- Header Halaman --}}
        <section class="hero-canvas pt-10 pb-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 reveal-up is-visible">
                <p class="text-xs font-bold uppercase tracking-widest text-[#0275d8]">Hubungi Kami</p>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0b2447] mt-1">
                    Kontak Tirta Bima Swimming Club
                </h1>
                <p class="text-sm text-slate-600 mt-2 max-w-2xl">
                    Informasi lokasi latihan, jadwal operasional, serta kontak resmi Tirta Bima Swimming Club.
                </p>
            </div>
        </section>

        {{-- Grid Kontak --}}
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 reveal-up">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 tb-card-lift">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">Lokasi</span>
                        <h2 class="text-sm font-extrabold text-[#0b2447] mt-1">Kolam Renang Tirta Bima</h2>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            5689+C44, Jl. Raya K H Abdul Halim, Majalengka Kulon, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45418
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 tb-card-lift">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">Jadwal Latihan</span>
                        <h2 class="text-sm font-extrabold text-[#0b2447] mt-1">15.30 – 17.30 WIB</h2>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Champions: Senin – Jumat<br>
                            Learn To Swim &amp; Intermediate: Senin, Rabu &amp; Jumat
                        </p>
                    </div>

                    <a href="tel:+6281234567890"
                        class="bg-white rounded-2xl p-6 border border-slate-200 tb-card-lift group">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">Nomor Telepon</span>
                        <h2 class="text-sm font-extrabold text-[#0b2447] group-hover:text-[#0275d8] transition mt-1">+62 812-3456-7890</h2>
                        <p class="text-[11px] text-slate-500 mt-1">Klik untuk menelepon</p>
                    </a>

                    <a href="mailto:tirtabimaswimmingclub@gmail.com"
                        class="bg-white rounded-2xl p-6 border border-slate-200 tb-card-lift group">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">Email</span>
                        <h2 class="text-sm font-extrabold text-[#0b2447] group-hover:text-[#0275d8] transition mt-1 break-all">tirtabimaswimmingclub@gmail.com</h2>
                        <p class="text-[11px] text-slate-500 mt-1">Kirim pesan email</p>
                    </a>
                </div>

                <div class="lg:col-span-5 reveal-up">
                    <div class="bg-[#0b2447] text-white rounded-2xl p-7 sm:p-8 h-full flex flex-col justify-between gap-6">
                        <div class="space-y-3">
                            <span class="text-[11px] font-bold uppercase tracking-widest text-sky-300">WhatsApp Resmi</span>
                            <h2 class="text-2xl font-extrabold leading-tight">
                                Chat Langsung via WhatsApp
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                Ada pertanyaan seputar jadwal latihan atau pilihan kelas renang? Hubungi admin Tirta Bima langsung melalui WhatsApp.
                            </p>
                            <div class="rounded-xl bg-white/10 border border-white/15 px-4 py-3">
                                <p class="text-[11px] text-slate-300">Nomor WhatsApp</p>
                                <p class="text-sm font-extrabold text-white mt-0.5">+62 812-3456-7890</p>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-white/10">
                            <a href="https://wa.me/6281234567890?text=Halo%20Tirta%20Bima%20Swimming%20Club%2C%20saya%20ingin%20bertanya%20mengenai%20latihan%20renang."
                                target="_blank" rel="noopener noreferrer"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold transition">
                                <i class="fa-brands fa-whatsapp text-base"></i>
                                <span>Chat WhatsApp Sekarang</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Peta Lokasi Kolam --}}
        <section class="max-w-6xl mx-auto px-4 sm:px-6 pb-10 reveal-up">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#0275d8]">Peta Lokasi</p>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#0b2447] mt-0.5">Lokasi Kolam Renang Tirta Bima</h2>
                        <p class="text-xs text-slate-500 mt-1">
                            5689+C44, Jl. Raya K H Abdul Halim, Majalengka Kulon, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45418
                        </p>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query=Kolam+Renang+Tirta+Bima%2C+Majalengka"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-bold transition shrink-0 self-start sm:self-auto">
                        <span>Buka di Google Maps &rarr;</span>
                    </a>
                </div>
                <div class="rounded-xl overflow-hidden border border-slate-200 h-72 sm:h-96 bg-slate-100">
                    <iframe
                        title="Peta Lokasi Kolam Renang Tirta Bima Majalengka"
                        src="https://maps.google.com/maps?q=Kolam%20Renang%20Tirta%20Bima%2C%20Majalengka&t=&z=17&ie=UTF8&iwloc=&output=embed"
                        class="w-full h-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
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

    <script src="/js/beranda.js"></script>
</body>
</html>
