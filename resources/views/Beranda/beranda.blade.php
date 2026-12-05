@php
    $logoUrl = asset('images/logo-tbsc.jpeg');

    $stats = $stats ?? [
        'atlet' => 0,
        'pelatih' => 0,
        'event' => 0,
    ];

    $nextEvent = $nextEvent ?? null;
    $upcomingEvents = $upcomingEvents ?? collect();
    $beritas = $beritas ?? collect();

    $eventTitle = $nextEvent->nama_event ?? 'Uji Waktu & Kejuaraan Tirta Bima';
    $eventLocation = $nextEvent->lokasi ?? 'Kolam Renang Tirta Bima';

    if ($nextEvent && !empty($nextEvent->tanggal_mulai)) {
        $eventCarbon = \Carbon\Carbon::parse($nextEvent->tanggal_mulai, 'Asia/Jakarta')->setTime(8, 0, 0);
    } else {
        $eventCarbon = \Carbon\Carbon::now('Asia/Jakarta')->addDays(21)->setTime(8, 0, 0);
    }

    $eventDay = $eventCarbon->format('d');
    $eventMonth = strtoupper($eventCarbon->locale('id')->translatedFormat('M'));
    $eventFullDate = $eventCarbon->locale('id')->translatedFormat('j F Y') . ' · 08.00 WIB';
    $eventTingkat = $nextEvent->tingkat ?? 'Pertandingan';
    $eventTargetIso = $eventCarbon->toIso8601String();

    if ($beritas->isNotEmpty()) {
        $leadBerita = $beritas->first();
        $beritaUtama = [
            'kategori' => $leadBerita->kategori ?? 'Berita',
            'tanggal' => \Carbon\Carbon::parse($leadBerita->tanggal, 'Asia/Jakarta')->locale('id')->translatedFormat('d F Y'),
            'judul' => $leadBerita->judul,
            'ringkasan' => \Illuminate\Support\Str::limit($leadBerita->isi, 200),
            'foto' => !empty($leadBerita->foto) ? (str_starts_with($leadBerita->foto, 'data:image/') ? $leadBerita->foto : asset($leadBerita->foto)) : null,
        ];

        $beritaTerbaru = $beritas->skip(1)->take(3)->map(function ($b) {
            return [
                'kategori' => $b->kategori ?? 'Klub',
                'tanggal' => \Carbon\Carbon::parse($b->tanggal, 'Asia/Jakarta')->locale('id')->translatedFormat('d F Y'),
                'judul' => $b->judul,
                'foto' => !empty($b->foto) ? (str_starts_with($b->foto, 'data:image/') ? $b->foto : asset($b->foto)) : null,
            ];
        })->values()->all();
    } else {
        $beritaUtama = [
            'kategori' => 'Pembinaan',
            'tanggal' => '02 Desember 2026',
            'judul' => 'Latihan Terarah untuk Perkembangan Teknik & Stamina Perenang Muda',
            'ringkasan' => 'Setiap sesi latihan di Tirta Bima dirancang bertahap sesuai kelompok Learn To Swim, Intermediate, dan Champions agar atlet berkembang konsisten.',
        ];

        $beritaTerbaru = [
            [
                'kategori' => 'Pembinaan',
                'tanggal' => '02 Desember 2026',
                'judul' => 'Pembukaan Kelas Baru Learn To Swim & Intermediate',
            ],
            [
                'kategori' => 'Kompetisi',
                'tanggal' => '25 November 2026',
                'judul' => 'Persiapan Tim Champions Menuju Kejuaraan Antar Klub',
            ],
            [
                'kategori' => 'Klub',
                'tanggal' => '14 November 2026',
                'judul' => 'Jadwal Latihan Rutin Senin, Rabu & Jumat Pukul 15.30 WIB',
            ],
        ];
    }

    $prestasiRingkas = [
        [
            'tahun' => '2026',
            'badge' => 'Terbaru',
            'judul' => 'Ekspansi Program 3 Jenjang & Sistem Absensi Digital',
            'deskripsi' => 'Tirta Bima menerapkan kurikulum terstruktur Learn To Swim, Intermediate, dan Champions beserta pemantauan kehadiran berbasis QR Code.',
                    ],
        [
            'tahun' => '2024',
            'badge' => 'Kejuaraan Daerah',
            'judul' => 'Partisipasi Aktif Atlet Champions di Kejuaraan Antar Klub',
            'deskripsi' => 'Kontingen Tirta Bima menurunkan atlet kelompok umur di berbagai nomor gaya bebas, gaya dada, gaya punggung, dan gaya kupu-kupu.',
                    ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tirta Bima Swimming Club</title>
    <link rel="icon" type="image/jpeg" href="{{ $logoUrl }}">

    {{-- Tailwind CSS & Font Awesome --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Custom CSS Terpisah --}}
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
        @php
            $fotoHero = 'https://images.unsplash.com/photo-1530549387789-4c1017266635?auto=format&fit=crop&w=1920&q=80';
            $fotoAnak = 'https://images.unsplash.com/photo-1519315901367-f34ff9154487?auto=format&fit=crop&w=900&q=80';
            $fotoKolam = 'https://images.unsplash.com/photo-1560089000-7433a4ebbd64?auto=format&fit=crop&w=900&q=80';
            $fotoLintasan = 'https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?auto=format&fit=crop&w=900&q=80';
            $fotoBerita = [$fotoKolam, $fotoLintasan, $fotoAnak];
        @endphp

        {{-- HERO FOTO RENANG --}}
        <section class="relative overflow-hidden bg-[#0b2447]">
            <img src="{{ $fotoHero }}" alt="Atlet Tirta Bima berenang di lintasan kolam"
                class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 hero-photo-overlay"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 py-20 sm:py-28 lg:py-32">
                <div class="max-w-2xl text-white reveal-up is-visible">
                    <p class="text-xs sm:text-sm font-semibold text-sky-300">
                        Kolam Renang Tirta Bima, Majalengka
                    </p>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.08] tracking-tight mt-3">
                        Belajar berenang dengan benar, berlatih untuk bertanding.
                    </h1>
                    <p class="text-sm sm:text-base text-slate-200 leading-relaxed mt-5 max-w-xl">
                        Kelas Learn To Swim, Intermediate, dan Champions. Latihan setiap Senin, Rabu, dan Jumat pukul 15.30–17.30 WIB.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 mt-8">
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white text-[#0b2447] hover:bg-sky-50 text-sm font-bold transition">
                            <span>Daftar Anggota</span>
                            &rarr;
                        </a>
                        <a href="{{ route('beranda.program') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border border-white/40 hover:bg-white/10 text-white text-sm font-bold transition">
                            Lihat Program
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- STRIP INFO: ANGKA + EVENT TERDEKAT --}}
        <section class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 -mt-10">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-lg grid grid-cols-1 lg:grid-cols-12 overflow-hidden">
                <div class="lg:col-span-5 grid grid-cols-3 divide-x divide-slate-100 border-b lg:border-b-0 lg:border-r border-slate-100">
                    <div class="p-5 text-center">
                        <span class="block text-2xl sm:text-3xl font-extrabold text-[#0b2447]">{{ $stats['atlet'] }}</span>
                        <span class="text-xs text-slate-500">Atlet</span>
                    </div>
                    <div class="p-5 text-center">
                        <span class="block text-2xl sm:text-3xl font-extrabold text-[#0b2447]">{{ $stats['pelatih'] }}</span>
                        <span class="text-xs text-slate-500">Pelatih</span>
                    </div>
                    <div class="p-5 text-center">
                        <span class="block text-2xl sm:text-3xl font-extrabold text-[#0b2447]">{{ $stats['event'] }}</span>
                        <span class="text-xs text-slate-500">Event</span>
                    </div>
                </div>

                <div class="lg:col-span-7 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <span class="text-xs font-semibold text-slate-500">Event terdekat</span>
                        <h2 class="text-base font-extrabold text-[#0b2447] truncate">{{ $eventTitle }}</h2>
                        <p class="text-xs text-slate-500 truncate">{{ $eventFullDate }} · {{ $eventLocation }}</p>
                    </div>
                    <div id="bento-event-timer" data-target="{{ $eventTargetIso }}"
                        class="grid grid-cols-4 gap-2 text-center shrink-0">
                        <div class="w-14 py-2 rounded-xl bg-slate-100">
                            <span id="timer-days" class="block text-base font-extrabold text-[#0b2447] leading-none">00</span>
                            <span class="text-[10px] text-slate-500">hari</span>
                        </div>
                        <div class="w-14 py-2 rounded-xl bg-slate-100">
                            <span id="timer-hours" class="block text-base font-extrabold text-[#0b2447] leading-none">00</span>
                            <span class="text-[10px] text-slate-500">jam</span>
                        </div>
                        <div class="w-14 py-2 rounded-xl bg-slate-100">
                            <span id="timer-mins" class="block text-base font-extrabold text-[#0b2447] leading-none">00</span>
                            <span class="text-[10px] text-slate-500">menit</span>
                        </div>
                        <div class="w-14 py-2 rounded-xl bg-slate-100">
                            <span id="timer-secs" class="block text-base font-extrabold text-[#0b2447] leading-none">00</span>
                            <span class="text-[10px] text-slate-500">detik</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- PROGRAM DENGAN FOTO --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-16 reveal-up">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0b2447]">Pilih kelas sesuai kemampuan</h2>
                <a href="{{ route('beranda.program') }}" class="text-sm font-bold text-[#0275d8] hover:text-[#0b2447] transition">
                    Detail program &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <a href="{{ route('beranda.program') }}" class="group relative h-72 rounded-2xl overflow-hidden bg-slate-300">
                    <img src="{{ $fotoAnak }}" alt="Kelas Learn To Swim" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 photo-card-overlay"></div>
                    <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                        <span class="text-xs font-semibold text-sky-300">Pemula</span>
                        <h3 class="text-xl font-extrabold mt-0.5">Learn To Swim</h3>
                        <p class="text-xs text-slate-200 mt-1">Adaptasi air, pernapasan, dan gerakan dasar.</p>
                    </div>
                </a>
                <a href="{{ route('beranda.program') }}" class="group relative h-72 rounded-2xl overflow-hidden bg-slate-300">
                    <img src="{{ $fotoLintasan }}" alt="Kelas Intermediate" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 photo-card-overlay"></div>
                    <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                        <span class="text-xs font-semibold text-sky-300">Menengah</span>
                        <h3 class="text-xl font-extrabold mt-0.5">Intermediate</h3>
                        <p class="text-xs text-slate-200 mt-1">Pemantapan empat gaya dan daya tahan.</p>
                    </div>
                </a>
                <a href="{{ route('beranda.program') }}" class="group relative h-72 rounded-2xl overflow-hidden bg-slate-300">
                    <img src="{{ $fotoHero }}" alt="Kelas Champions" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 photo-card-overlay"></div>
                    <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                        <span class="text-xs font-semibold text-sky-300">Prestasi</span>
                        <h3 class="text-xl font-extrabold mt-0.5">Champions</h3>
                        <p class="text-xs text-slate-200 mt-1">Latihan kompetitif untuk kejuaraan resmi.</p>
                    </div>
                </a>
            </div>
        </section>

        {{-- EVENT MENDATANG --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-16 reveal-up">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0b2447]">Event mendatang</h2>
                <a href="{{ route('beranda.event') }}" class="text-sm font-bold text-[#0275d8] hover:text-[#0b2447] transition">
                    Kalender lengkap &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @forelse ($upcomingEvents as $ev)
                    @php
                        $evCarbon = \Carbon\Carbon::parse($ev->tanggal_mulai, 'Asia/Jakarta');
                    @endphp
                    <a href="{{ route('beranda.event') }}"
                        class="bg-white rounded-2xl border border-slate-200 p-5 flex gap-4 hover:border-[#0275d8] transition group">
                        <div class="w-16 shrink-0 text-center">
                            <span class="block text-3xl font-extrabold text-[#0b2447] leading-none">{{ $evCarbon->format('d') }}</span>
                            <span class="block text-xs font-semibold text-slate-500 mt-1">{{ $evCarbon->locale('id')->translatedFormat('M Y') }}</span>
                        </div>
                        <div class="min-w-0 border-l border-slate-100 pl-4">
                            <span class="text-[11px] font-semibold text-slate-500">{{ $ev->tingkat ?? 'Kejuaraan' }}</span>
                            <h3 class="text-sm sm:text-base font-extrabold text-[#0b2447] group-hover:text-[#0275d8] transition leading-snug">
                                {{ $ev->nama_event }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $ev->lokasi ?? 'Kolam Renang' }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="md:col-span-3 bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                        <p class="text-sm font-bold text-[#0b2447]">Belum ada event terjadwal</p>
                        <p class="text-xs text-slate-500 mt-1">Event yang ditambahkan pelatih di dashboard akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- BERITA DENGAN FOTO --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-16 reveal-up">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0b2447]">Berita klub</h2>
                <a href="{{ route('beranda.berita') }}" class="text-sm font-bold text-[#0275d8] hover:text-[#0b2447] transition">
                    Semua berita &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Berita utama dengan foto besar --}}
                <a href="{{ route('beranda.berita') }}" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-[#0275d8] transition">
                    <div class="h-60 sm:h-72 overflow-hidden bg-slate-300">
                        <img src="{{ $beritaUtama['foto'] ?? $fotoAnak }}" alt="{{ $beritaUtama['judul'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-500">
                            <span class="font-semibold text-[#0275d8]">{{ $beritaUtama['kategori'] }}</span> · {{ $beritaUtama['tanggal'] }}
                        </p>
                        <h3 class="text-xl font-extrabold text-[#0b2447] group-hover:text-[#0275d8] transition leading-snug mt-2">
                            {{ $beritaUtama['judul'] }}
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed mt-2">{{ $beritaUtama['ringkasan'] }}</p>
                    </div>
                </a>

                {{-- Berita lain dengan thumbnail --}}
                <div class="space-y-4">
                    @forelse ($beritaTerbaru as $i => $item)
                        <a href="{{ route('beranda.berita') }}" class="group flex gap-4 bg-white rounded-2xl border border-slate-200 p-3 hover:border-[#0275d8] transition">
                            <div class="w-28 sm:w-36 h-24 rounded-xl overflow-hidden bg-slate-300 shrink-0">
                                <img src="{{ $item['foto'] ?? $fotoBerita[$i % 3] }}" alt="{{ $item['judul'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </div>
                            <div class="min-w-0 py-1">
                                <p class="text-[11px] text-slate-500">
                                    <span class="font-semibold text-[#0275d8]">{{ $item['kategori'] }}</span> · {{ $item['tanggal'] }}
                                </p>
                                <h4 class="text-sm sm:text-base font-extrabold text-[#0b2447] group-hover:text-[#0275d8] transition leading-snug mt-1 line-clamp-2">
                                    {{ $item['judul'] }}
                                </h4>
                            </div>
                        </a>
                    @empty
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-6 text-xs text-slate-500">
                            Berita lain dari pelatih akan tampil di sini.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- BANNER FOTO JADWAL --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-16 reveal-up">
            <div class="relative rounded-2xl overflow-hidden bg-[#0b2447]">
                <img src="{{ $fotoKolam }}" alt="Kolam Renang Tirta Bima" class="absolute inset-0 w-full h-full object-cover opacity-40">
                <div class="relative p-8 sm:p-12 grid grid-cols-1 md:grid-cols-2 gap-6 items-center text-white">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold">Jadwal latihan rutin</h2>
                        <p class="text-sm text-slate-200 mt-2">Kolam Renang Tirta Bima, Jl. Raya K H Abdul Halim, Majalengka.</p>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach (['Senin', 'Rabu', 'Jumat'] as $hari)
                            <div class="rounded-xl bg-white/10 border border-white/20 backdrop-blur-sm p-4 text-center">
                                <span class="block text-base font-extrabold">{{ $hari }}</span>
                                <span class="block text-xs text-sky-200 mt-1">15.30–17.30</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- TIMELINE PRESTASI --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-16 reveal-up">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0b2447]">Perjalanan klub</h2>
                <a href="{{ route('beranda.prestasi') }}" class="text-sm font-bold text-[#0275d8] hover:text-[#0b2447] transition">
                    Selengkapnya &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($prestasiRingkas as $item)
                    <a href="{{ route('beranda.prestasi') }}" class="bg-white rounded-2xl border border-slate-200 p-6 flex gap-5 hover:border-[#0275d8] transition group">
                        <span class="text-3xl font-extrabold text-[#0b2447] shrink-0 leading-none">{{ $item['tahun'] }}</span>
                        <div>
                            <span class="text-[11px] font-semibold text-slate-500">{{ $item['badge'] }}</span>
                            <h3 class="text-base font-extrabold text-[#0b2447] group-hover:text-[#0275d8] transition leading-snug">
                                {{ $item['judul'] }}
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">{{ $item['deskripsi'] }}</p>
                        </div>
                    </a>
                @endforeach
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
