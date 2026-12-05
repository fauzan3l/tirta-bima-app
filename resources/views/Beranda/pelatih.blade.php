@php
    $logoUrl = asset('images/logo-tbsc.jpeg');
    $coaches = $coaches ?? collect();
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
            <div class="max-w-6xl mx-auto px-4 sm:px-6 reveal-up is-visible">
                <p class="text-xs font-bold uppercase tracking-widest text-[#0275d8]">Tim Pembina</p>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0b2447] mt-1">
                    Pelatih Tirta Bima Swimming Club
                </h1>
                <p class="text-sm text-slate-600 mt-2 max-w-2xl">
                    Para pelatih berdedikasi yang membimbing atlet pada kelompok Learn To Swim, Intermediate, dan Champions.
                </p>
            </div>
        </section>

        {{-- Daftar Pelatih --}}
        @php
            $fotoPelatihDefault = [
                'https://images.unsplash.com/photo-1519315901367-f34ff9154487?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1530549387789-4c1017266635?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1560089000-7433a4ebbd64?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?auto=format&fit=crop&w=800&q=80',
            ];
        @endphp
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
            @if ($coaches->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($coaches as $idx => $coach)
                        @php
                            $kelompok = $coach->kelompok ?? 'Learn To Swim';
                            $foto = !empty($coach->foto)
                                ? (str_starts_with($coach->foto, 'data:image/') ? $coach->foto : asset($coach->foto))
                                : $fotoPelatihDefault[$idx % count($fotoPelatihDefault)];
                        @endphp
                        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden tb-card-lift reveal-up group flex flex-col justify-between">
                            <div>
                                <div class="h-56 sm:h-60 overflow-hidden bg-slate-200 relative">
                                    <img src="{{ $foto }}" alt="Pelatih {{ $coach->name }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                </div>
                                <div class="p-5">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">
                                        Pelatih {{ $kelompok }}
                                    </span>
                                    <h2 class="text-lg font-extrabold text-[#0b2447] truncate mt-1">
                                        {{ $coach->name }}
                                    </h2>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Pembina kelompok {{ $kelompok }} Tirta Bima Swimming Club.
                                    </p>
                                </div>
                            </div>

                            <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span>Pembina Aktif</span>
                                <a href="{{ route('beranda.program') }}" class="font-bold text-[#0275d8] hover:text-[#0b2447] transition">
                                    Lihat Program &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden tb-card-lift reveal-up group">
                        <div class="h-56 overflow-hidden bg-slate-200">
                            <img src="{{ $fotoPelatihDefault[0] }}" alt="Pelatih Learn To Swim"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">Learn To Swim</span>
                            <h2 class="text-base font-extrabold text-[#0b2447] mt-1">Pelatih Kelompok Dasar</h2>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Fokus pada adaptasi air, pernapasan, dan teknik dasar renang pemula.</p>
                        </div>
                    </article>

                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden tb-card-lift reveal-up group">
                        <div class="h-56 overflow-hidden bg-slate-200">
                            <img src="{{ $fotoPelatihDefault[1] }}" alt="Pelatih Intermediate"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">Intermediate</span>
                            <h2 class="text-base font-extrabold text-[#0b2447] mt-1">Pelatih Kelompok Menengah</h2>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Membimbing pemantapan 4 gaya renang, stamina, dan teknik start-turn.</p>
                        </div>
                    </article>

                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden tb-card-lift reveal-up group">
                        <div class="h-56 overflow-hidden bg-slate-200">
                            <img src="{{ $fotoPelatihDefault[2] }}" alt="Pelatih Champions"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="p-5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#0275d8]">Champions</span>
                            <h2 class="text-base font-extrabold text-[#0b2447] mt-1">Pelatih Kelompok Prestasi</h2>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Mengawal program intensif atlet kompetitif dan persiapan kejuaraan resmi.</p>
                        </div>
                    </article>
                </div>
            @endif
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
