@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\User> $athletes */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Attendance> $athleteAttendances */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Attendance> $myAttendances */
    /** @var \Illuminate\Support\Collection<int, \App\Models\DataAtlet> $dataAtlet */
    /** @var \Illuminate\Support\Collection<int, \App\Models\ProgramLatihan> $programs */
    /** @var \Illuminate\Support\Collection<int, \App\Models\BestTime> $bestTimes */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Event> $events */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Berita> $beritas */
    $coachKelompok = $coachKelompok ?? (Auth::user()->kelompok ?? 'Learn To Swim');
    $todayCarbon   = \Carbon\Carbon::now('Asia/Jakarta')->startOfDay();
    $logoUrl       = asset('images/logo-tbsc.jpeg');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tirta Bima Swimming Club</title>
    <link rel="icon" type="image/jpeg" href="{{ $logoUrl }}">

    <!-- Tailwind CSS & Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS Terpisah -->
    <link rel="stylesheet" href="/css/pelatih-dashboard.css">
    <link rel="stylesheet" href="/css/dashboard-theme.css">
</head>
<body class="bg-slate-100 min-h-[100dvh] font-sans antialiased text-slate-800 flex flex-col md:flex-row">

    <!-- OVERLAY MOBILE -->
    <div id="pelatih-sidebar-overlay" onclick="togglePelatihSidebar(false)"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-30 hidden md:hidden"></div>

    <!-- SIDEBAR PELATIH (DRAWER DI HP, STICKY DI DESKTOP) -->
    <aside id="pelatih-sidebar"
        class="fixed inset-y-0 left-0 w-72 bg-[#0b2447] text-white flex flex-col justify-between shrink-0 min-h-[100dvh] md:h-screen overflow-y-auto shadow-xl z-40 transform -translate-x-full transition-transform duration-200 md:translate-x-0 md:sticky md:top-0 md:z-20">
        <div>
            <div class="p-4 sm:p-5 border-b border-slate-700/60 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <img src="{{ $logoUrl }}" alt="Logo Tirta Bima"
                        class="w-9 h-9 rounded-xl object-contain bg-white p-1 shrink-0 shadow-sm">
                    <div>
                        <span class="text-sm sm:text-base font-bold tracking-wide block leading-tight">Tirta Bima</span>
                        <span class="text-[10px] uppercase font-semibold text-sky-400 tracking-wider">Swimming Club</span>
                    </div>
                </div>
                <button type="button" onclick="togglePelatihSidebar(false)" class="md:hidden text-slate-300 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Profil User -->
            @php $pelatihFoto = !empty(Auth::user()->foto) ? (str_starts_with(Auth::user()->foto, 'data:image/') ? Auth::user()->foto : asset(Auth::user()->foto)) : null; @endphp
            <div class="px-4 sm:px-5 py-3.5 border-b border-slate-700/40 bg-white/5">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-full overflow-hidden bg-sky-500/20 border border-sky-400 flex items-center justify-center text-sky-300 font-bold text-sm shrink-0">
                        <img data-user-avatar-img src="{{ $pelatihFoto ?? '' }}" alt="Foto Pelatih"
                            class="w-full h-full object-cover {{ $pelatihFoto ? '' : 'hidden' }}">
                        <span data-user-avatar-fallback class="{{ $pelatihFoto ? 'hidden' : '' }}">{{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}</span>
                    </div>
                    <div class="overflow-hidden">
                        <p data-user-name class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? 'Coach' }}</p>
                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wide bg-white/10 text-slate-200 border border-white/15">
                            Kelompok {{ $coachKelompok }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Menu Sidebar -->
            <nav class="p-3 sm:p-4 text-xs font-medium space-y-4">
                <div class="space-y-1">
                <p class="sidebar-group-label">Utama</p>
                <button onclick="switchTab('beranda')" id="btn-beranda" class="nav-tab is-active w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition bg-[#0275d8] text-white">
                    <i class="fa-solid fa-table-columns text-sm w-5 text-center"></i>
                    <span>Beranda Pelatih</span>
                </button>
                <button onclick="switchTab('kartu-qr')" id="btn-kartu-qr" class="nav-tab is-inactive w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-qrcode text-sm w-5 text-center text-sky-400"></i>
                    <span>Kartu QR &amp; Riwayat</span>
                </button>
                </div>

                <div class="space-y-1">
                <p class="sidebar-group-label">Atlet Bimbingan</p>
                <button onclick="switchTab('kehadiran-atlet')" id="btn-kehadiran-atlet" class="nav-tab is-inactive w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-clipboard-user text-sm w-5 text-center"></i>
                    <span>Kehadiran Atlet</span>
                </button>
                <button onclick="switchTab('data-atlet')" id="btn-data-atlet" class="nav-tab is-inactive w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-id-card text-sm w-5 text-center"></i>
                    <span>Data Atlet</span>
                </button>
                </div>

                <div class="space-y-1">
                <p class="sidebar-group-label">Konten Klub</p>
                <button onclick="switchTab('event')" id="btn-event" class="nav-tab is-inactive w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-trophy text-sm w-5 text-center text-sky-400"></i>
                    <span>Daftar Event</span>
                </button>
                <button onclick="switchTab('berita')" id="btn-berita" class="nav-tab is-inactive w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-regular fa-newspaper text-sm w-5 text-center text-sky-400"></i>
                    <span>Berita Klub</span>
                </button>
                </div>

                <div class="space-y-1">
                <p class="sidebar-group-label">Pembinaan &amp; Performa</p>
                    <button onclick="switchTab('program-latihan')" id="btn-program-latihan" class="nav-tab is-inactive w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                        <i class="fa-solid fa-dumbbell text-sm w-5 text-center text-sky-400"></i>
                        <span>Program Latihan</span>
                    </button>
                    <button onclick="switchTab('stopwatch')" id="btn-stopwatch" class="nav-tab is-inactive w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                        <i class="fa-solid fa-stopwatch-20 text-sm w-5 text-center text-sky-400"></i>
                        <span>Pengambilan Waktu</span>
                    </button>
                    <button onclick="switchTab('best-time')" id="btn-best-time" class="nav-tab is-inactive w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                        <i class="fa-solid fa-stopwatch text-sm w-5 text-center text-sky-400"></i>
                        <span>Best Time</span>
                    </button>
                </div>
            </nav>
        </div>

        <div class="p-3 sm:p-4 border-t border-slate-700/60 shrink-0 space-y-2">
            <button type="button" onclick="openAccountModal()"
                class="w-full bg-white/10 hover:bg-white/20 text-white px-4 py-2.5 rounded-xl text-xs font-medium transition flex items-center justify-center space-x-2 border border-white/10">
                <i class="fa-solid fa-user-gear"></i>
                <span>Setting Akun</span>
            </button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-white/10 hover:bg-red-600/90 text-white px-4 py-2.5 rounded-xl text-xs font-medium transition flex items-center justify-center space-x-2 border border-white/10">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA PELATIH -->
    <div class="flex-1 flex flex-col min-h-[100dvh] min-w-0">
        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-10 gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="togglePelatihSidebar(true)"
                    class="md:hidden shrink-0 w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="min-w-0">
                    <h1 id="page-title" class="text-base sm:text-lg font-bold text-slate-900 truncate">Beranda Pelatih</h1>
                    <p id="page-subtitle" class="text-[11px] sm:text-xs text-slate-500 truncate">Monitoring atlet bimbingan & jadwal sesi renang</p>
                </div>
            </div>
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <button type="button" data-theme-toggle aria-label="Ganti mode gelap atau terang" aria-pressed="false"
                    class="dash-theme-btn inline-flex items-center gap-1.5 text-xs text-slate-600 bg-slate-50 hover:bg-slate-100 px-2.5 sm:px-3 py-2 rounded-xl border border-slate-200 transition">
                    <i class="fa-solid fa-moon theme-icon text-xs"></i>
                    <span class="theme-label hidden sm:inline font-semibold">Gelap</span>
                </button>
                <div onclick="bukaKalenderTanggal()" title="Klik untuk ganti tanggal & lihat riwayat"
                    class="relative cursor-pointer select-none shrink-0 flex items-center space-x-1.5 sm:space-x-2 text-xs text-slate-600 bg-slate-50 hover:bg-sky-50 hover:border-sky-300 px-2.5 sm:px-3.5 py-2 rounded-xl border border-slate-200 transition">
                    <i class="fa-regular fa-calendar-check text-sky-600"></i>
                    <span class="font-semibold sm:hidden">{{ \Carbon\Carbon::parse($selectedDate ?? date('Y-m-d'))->locale('id')->translatedFormat('d M') }}</span>
                    <span class="font-semibold hidden sm:inline">{{ $formattedDate ?? date('d F Y') }}</span>
                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                    <input type="date" id="filter-tanggal"
                        value="{{ $selectedDate ?? date('Y-m-d') }}"
                        onchange="gantiTanggalRiwayat(this.value)"
                        class="sr-only">
                </div>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8 flex-1 space-y-6">
            <!-- TAB 1: BERANDA PELATIH -->
            <section id="tab-beranda" class="dashboard-panel space-y-6">
                <div class="bg-[#0b2447] text-white rounded-3xl p-8 relative overflow-hidden shadow-lg">
                    <div class="relative z-10 max-w-2xl">
                        <span class="text-xs font-bold uppercase tracking-widest text-sky-400">Portal Instruktur & Pelatih</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold mt-1">Semangat Melatih, {{ Auth::user()->name ?? 'Coach' }}!</h2>
                        <p class="text-slate-300 text-xs sm:text-sm mt-2 leading-relaxed">
                            Kelompok bimbingan {{ $coachKelompok }}: pantau kehadiran, data atlet, daftar event, berita klub, program latihan, dan catatan best time.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-[11px] font-semibold text-slate-500 uppercase">Total Data Atlet ({{ $coachKelompok }})</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ ($dataAtlet ?? collect())->count() }} Atlet</h3>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-[11px] font-semibold text-slate-500 uppercase">
                            {{ ($selectedDate ?? date('Y-m-d')) === date('Y-m-d') ? 'Hadir Hari Ini' : 'Hadir (' . ($formattedDate ?? '') . ')' }}
                        </p>
                        <h3 id="stat-hadir-sore-ini" class="text-2xl font-bold text-slate-900 mt-1">{{ $hadirHariIni ?? 0 }} Atlet</h3>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-[11px] font-semibold text-slate-500 uppercase">Jadwal Sesi</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-1">15:30 WIB</h3>
                    </div>
                </div>
            </section>

            <!-- TAB: KARTU QR PELATIH -->
            @php
                $pelatihToken = Auth::user()->barcode_token ?? ('TB-P-' . Auth::id());
            @endphp
            <section id="tab-kartu-qr" class="dashboard-panel space-y-6 hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 text-center flex flex-col items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-sky-600 uppercase tracking-widest">Kartu Barcode Absensi</span>
                            <h4 data-user-name class="text-base font-bold text-slate-900 mt-1">{{ Auth::user()->name ?? 'Coach' }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Pelatih &middot; {{ $coachKelompok }}</p>
                            <p class="text-xs text-slate-400 mt-1 mb-4 font-mono">{{ $pelatihToken }}</p>

                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 inline-block mb-3">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($pelatihToken) }}"
                                     alt="QR Code Pelatih" class="w-44 h-44 mx-auto rounded-lg">
                            </div>
                        </div>
                        <div class="w-full space-y-3">
                            <button type="button" onclick="printMyBarcodeCard(this)"
                                data-card-name="{{ Auth::user()->name ?? 'Coach' }}"
                                data-card-role="PELATIH"
                                data-card-kelompok="{{ $coachKelompok }}"
                                data-card-token="{{ $pelatihToken }}"
                                data-card-photo="{{ $pelatihFoto ?? '' }}"
                                data-card-logo="{{ $logoUrl }}"
                                class="w-full inline-flex items-center justify-center gap-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                                <i class="fa-solid fa-print"></i>
                                <span>Print Kartu Barcode (A7)</span>
                            </button>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Tunjukkan kartu QR ini ke scanner Admin untuk mencatat kehadiran pelatih.
                            </p>
                        </div>
                    </div>

                    <!-- Riwayat Presensi Pelatih -->
                    <div class="lg:col-span-2 bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
                        <h3 class="text-base font-bold text-slate-900 mb-3">Riwayat Kehadiran Terakhir</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-100 text-slate-400 uppercase font-semibold">
                                        <th class="pb-3 px-3">Tanggal</th>
                                        <th class="pb-3 px-3">Waktu</th>
                                        <th class="pb-3 px-3">Sesi</th>
                                        <th class="pb-3 px-3 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @forelse($myAttendances ?? [] as $att)
                                        @php
                                            $st = strtoupper($att->status);
                                            $badgeClass = match($st) {
                                                'HADIR' => 'bg-slate-100 text-[#0275d8] border-slate-200',
                                                'TELAT', 'ALFA' => 'bg-slate-100 text-red-600 border-slate-200',
                                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                                            };
                                        @endphp
                                        <tr>
                                            <td class="py-3 px-3 font-semibold text-slate-900">{{ \Carbon\Carbon::parse($att->date)->locale('id')->translatedFormat('d M Y') }}</td>
                                            <td class="py-3 px-3 text-slate-500">{{ substr($att->time, 0, 5) }} WIB</td>
                                            <td class="py-3 px-3">{{ $att->session_name ?? 'Sesi Sore (15:30 WIB)' }}</td>
                                            <td class="py-3 px-3 text-center">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">{{ $st }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-6 text-center text-slate-400">Belum ada riwayat kehadiran tercatat.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB 2: KEHADIRAN ATLET -->
            <section id="tab-kehadiran-atlet" class="dashboard-panel space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Catatan Kehadiran Atlet</h3>
                            <p class="text-xs text-slate-500">Daftar presensi atlet bimbingan pada tanggal terpilih</p>
                        </div>
                        <button type="button" onclick="openModal('modal-kehadiran')"
                            class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                            <i class="fa-solid fa-plus"></i>
                            <span>Input Presensi</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 text-slate-400 uppercase font-semibold">
                                    <th class="pb-3 px-3">Nama Atlet</th>
                                    <th class="pb-3 px-3">Jam Masuk</th>
                                    <th class="pb-3 px-3">Sesi</th>
                                    <th class="pb-3 px-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-presensi-pelatih-murid-body" class="divide-y divide-slate-100 text-slate-700">
                                @forelse($athleteAttendances ?? [] as $att)
                                    @php
                                        $st = strtoupper($att->status);
                                        $badgeClass = match($st) {
                                            'HADIR' => 'bg-slate-100 text-[#0275d8] border-slate-200',
                                            'TELAT', 'ALFA' => 'bg-slate-100 text-red-600 border-slate-200',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="py-3 px-3 font-semibold text-slate-900">{{ $att->user->name ?? '-' }}</td>
                                        <td class="py-3 px-3 text-slate-500">{{ substr($att->time, 0, 5) }} WIB</td>
                                        <td class="py-3 px-3">{{ $att->session_name ?? 'Sesi Sore (15:30 WIB)' }}</td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">{{ $st }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-pelatih-murid-row">
                                        <td colspan="4" class="py-6 text-center text-slate-400">Belum ada catatan kehadiran atlet pada tanggal ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- TAB 3: DATA ATLET -->
            <section id="tab-data-atlet" class="dashboard-panel space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Daftar Data Atlet</h3>
                            <p class="text-xs text-slate-500">Biodata lengkap seluruh atlet — kelompok otomatis mengikuti akun email terdaftar</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select id="filter-kelompok-atlet" onchange="filterDataAtletKelompok()" aria-label="Filter kelompok atlet"
                                class="bg-white text-slate-700 border border-slate-300 text-xs font-semibold px-3 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 transition shadow-sm">
                                <option value="all">Semua Kelompok</option>
                                <option value="Learn To Swim">Learn To Swim</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Champions">Champions</option>
                            </select>
                            <button type="button" id="btn-export-data-atlet" onclick="exportDataAtletExcel()"
                                class="inline-flex items-center justify-center space-x-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                                <i class="fa-solid fa-file-excel text-[#0275d8]"></i>
                                <span>Export Excel</span>
                            </button>
                            <button type="button" onclick="openTambahDataAtlet()"
                                class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                                <i class="fa-solid fa-plus"></i>
                                <span>Input Data Atlet</span>
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="border-b border-slate-100 text-slate-400 uppercase font-semibold">
                                    <th class="pb-3 px-3">Nama</th>
                                    <th class="pb-3 px-3 text-center">Kelompok</th>
                                    <th class="pb-3 px-3">NIK</th>
                                    <th class="pb-3 px-3">NISNAS</th>
                                    <th class="pb-3 px-3">Tempat Tanggal Lahir</th>
                                    <th class="pb-3 px-3">No HP</th>
                                    <th class="pb-3 px-3">Gmail</th>
                                    <th class="pb-3 px-3 text-center">Tinggi Badan</th>
                                    <th class="pb-3 px-3 text-center">Berat Badan</th>
                                    <th class="pb-3 px-3">Sekolah</th>
                                    <th class="pb-3 px-3 text-center">Kelas</th>
                                    <th class="pb-3 px-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-data-atlet-body" class="divide-y divide-slate-100 text-slate-700">
                                @forelse($dataAtlet ?? [] as $d)
                                    @php
                                        /** @var \App\Models\DataAtlet $d */
                                        $atletFotoUrl = !empty($d->foto) ? (str_starts_with($d->foto, 'data:image/') ? $d->foto : asset($d->foto)) : null;
                                        $atletInitial = strtoupper(substr($d->name ?? 'A', 0, 1));
                                        $dKelompok = $d->resolved_kelompok ?? $d->kelompok ?? 'Learn To Swim';
                                        $dKelClass = match($dKelompok) {
                                            'Champions'    => 'bg-[#0b2447] text-white border-[#0b2447]',
                                            'Intermediate' => 'bg-slate-100 text-[#0275d8] border-slate-200',
                                            default        => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        };
                                    @endphp
                                    <tr id="row-data-atlet-{{ $d->id }}" data-kelompok="{{ $dKelompok }}">
                                        <td class="py-3 px-3 font-semibold text-slate-900">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-full overflow-hidden bg-slate-100 border border-slate-200 flex items-center justify-center text-[11px] font-bold text-[#0b2447] shrink-0">
                                                    @if($atletFotoUrl)
                                                        <img src="{{ $atletFotoUrl }}" alt="Foto {{ $d->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <span>{{ $atletInitial }}</span>
                                                    @endif
                                                </div>
                                                <span>{{ $d->name }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold border whitespace-nowrap {{ $dKelClass }}">{{ $dKelompok }}</span>
                                        </td>
                                        <td class="py-3 px-3 font-mono text-slate-600">{{ $d->nik ?? '-' }}</td>
                                        <td class="py-3 px-3 font-mono text-slate-600">{{ $d->nisnas ?? '-' }}</td>
                                        <td class="py-3 px-3 text-slate-600">{{ $d->ttl ?? '-' }}</td>
                                        <td class="py-3 px-3 text-slate-600">{{ $d->phone ?? '-' }}</td>
                                        <td class="py-3 px-3 text-slate-600">{{ $d->email ?? '-' }}</td>
                                        <td class="py-3 px-3 text-center text-slate-700">{{ $d->tinggi_badan ? $d->tinggi_badan . ' cm' : '-' }}</td>
                                        <td class="py-3 px-3 text-center text-slate-700">{{ $d->berat_badan ? $d->berat_badan . ' kg' : '-' }}</td>
                                        <td class="py-3 px-3 text-slate-700">{{ $d->sekolah ?? '-' }}</td>
                                        <td class="py-3 px-3 text-center text-slate-700">{{ $d->kelas ?? '-' }}</td>
                                        <td class="py-3 px-3 text-center space-x-1.5">
                                            <button type="button"
                                                onclick="editDataAtlet({{ $d->id }}, '{{ addslashes($d->name ?? '') }}', '{{ addslashes($d->nik ?? '') }}', '{{ addslashes($d->nisnas ?? '') }}', '{{ addslashes($d->ttl ?? '') }}', '{{ addslashes($d->phone ?? '') }}', '{{ addslashes($d->email ?? '') }}', '{{ $d->tinggi_badan ?? '' }}', '{{ $d->berat_badan ?? '' }}', '{{ addslashes($d->sekolah ?? '') }}', '{{ addslashes($d->kelas ?? '') }}')"
                                                class="bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                                                Edit
                                            </button>
                                            <button type="button"
                                                onclick="hapusDataAtlet({{ $d->id }}, '{{ addslashes($d->name ?? '') }}')"
                                                class="bg-white hover:bg-red-600 text-red-600 hover:text-white border border-slate-300 hover:border-red-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-data-atlet-row">
                                        <td colspan="12" class="py-6 text-center text-slate-400">Belum ada data atlet terdaftar.</td>
                                    </tr>
                                @endforelse
                                <tr id="empty-filter-data-atlet-row" class="hidden">
                                    <td colspan="12" class="py-6 text-center text-slate-400">Tidak ada data atlet pada kelompok yang dipilih.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- TAB 4: DAFTAR EVENT -->
            <section id="tab-event" class="dashboard-panel space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Daftar Event & Kejuaraan Renang</h3>
                        <p class="text-xs text-slate-500">Jadwal kompetisi dan kejuaraan renang mendatang</p>
                    </div>
                    <button type="button" onclick="openModal('modal-event')"
                        class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Event</span>
                    </button>
                </div>

                <div id="daftar-event-container" class="space-y-3.5">
                    @forelse($events ?? [] as $ev)
                        @php
                            $start = \Carbon\Carbon::parse($ev->tanggal_mulai, 'Asia/Jakarta')->startOfDay();
                            $end   = $ev->tanggal_selesai ? \Carbon\Carbon::parse($ev->tanggal_selesai, 'Asia/Jakarta')->startOfDay() : $start->copy();
                            $dayNum = $start->format('d');
                            $monthShort = strtoupper($start->locale('id')->translatedFormat('M'));

                            if ($todayCarbon->between($start, $end)) {
                                $statusText = 'Sedang berlangsung';
                                $statusClass = 'bg-slate-100 text-[#0275d8] border-slate-200';
                            } elseif ($todayCarbon->lt($start)) {
                                $diff = $todayCarbon->diffInDays($start);
                                $statusText = $diff . ' hari lagi';
                                $statusClass = 'bg-slate-100 text-[#0275d8] border-slate-200';
                            } else {
                                $statusText = 'Selesai';
                                $statusClass = 'bg-slate-100 text-slate-500 border-slate-200';
                            }
                        @endphp
                        <div id="card-event-{{ $ev->id }}" class="bg-white text-slate-800 rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-sky-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start sm:items-center gap-4">
                                <div class="w-14 h-14 rounded-xl bg-sky-50 border border-sky-200 flex flex-col items-center justify-center shrink-0">
                                    <span class="text-lg font-extrabold text-[#0275d8] leading-none">{{ $dayNum }}</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-sky-600 mt-1">{{ $monthShort }}</span>
                                </div>
                                <div>
                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">{{ $ev->nama_event }}</h4>
                                    <p class="text-xs text-slate-500 mt-1">{{ $ev->tingkat }} · {{ $ev->lokasi }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 self-end sm:self-center shrink-0">
                                <span class="px-3.5 py-1.5 rounded-full text-[11px] font-semibold border {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>
                                <button type="button" onclick="hapusEvent({{ $ev->id }}, '{{ addslashes($ev->nama_event) }}')"
                                    class="bg-white hover:bg-red-600 text-red-600 hover:text-white px-2.5 py-1.5 rounded-xl text-xs border border-slate-300 hover:border-red-600 transition" title="Hapus Event">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div id="empty-event-card" class="bg-white rounded-3xl p-8 text-center text-slate-400 text-xs border border-slate-200">
                            Belum ada event kejuaraan yang terdaftar.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- TAB: BERITA KLUB (Tampil di Beranda) -->
            <section id="tab-berita" class="dashboard-panel space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Berita &amp; Pengumuman Klub</h3>
                        <p class="text-xs text-slate-500">Berita yang dipublikasikan di sini akan langsung tampil di halaman Beranda dan Berita</p>
                    </div>
                    <button type="button" onclick="openModal('modal-berita')"
                        class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Berita</span>
                    </button>
                </div>

                <div id="daftar-berita-container" class="space-y-3.5">
                    @forelse($beritas ?? [] as $br)
                        @php
                            $brDate = \Carbon\Carbon::parse($br->tanggal, 'Asia/Jakarta')->locale('id')->translatedFormat('d M Y');
                        @endphp
                        <div id="card-berita-{{ $br->id }}" class="bg-white text-slate-800 rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-sky-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-4 min-w-0">
                                @if(!empty($br->foto))
                                    <img src="{{ str_starts_with($br->foto, 'data:image/') ? $br->foto : asset($br->foto) }}" alt="Foto {{ $br->judul }}"
                                        class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                                @endif
                                <div class="space-y-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-[#0275d8] border border-slate-200 font-bold uppercase">{{ $br->kategori }}</span>
                                        <span class="text-slate-400">{{ $brDate }}</span>
                                        <span class="text-slate-400">&middot; {{ $br->penulis ?? 'Pelatih' }}</span>
                                    </div>
                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">{{ $br->judul }}</h4>
                                    <p class="text-xs text-slate-500 line-clamp-2">{{ $br->isi }}</p>
                                </div>
                            </div>
                            <button type="button" onclick="hapusBerita({{ $br->id }}, '{{ addslashes($br->judul) }}')"
                                class="self-end sm:self-center shrink-0 bg-white hover:bg-red-600 text-red-600 hover:text-white px-3 py-2 rounded-xl text-xs border border-slate-300 hover:border-red-600 transition" title="Hapus Berita">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    @empty
                        <div id="empty-berita-msg" class="bg-white rounded-3xl p-8 border border-slate-200 text-center text-xs text-slate-400">
                            Belum ada berita klub yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </section>

                <!-- TAB 5: PROGRAM LATIHAN -->
                <section id="tab-program-latihan" class="dashboard-panel space-y-6 hidden">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Program Latihan</h3>
                            <p class="text-xs text-slate-500">Program latihan mingguan kelompok {{ $coachKelompok }} beserta file unduhan</p>
                        </div>
                        <button type="button" onclick="openModal('modal-program')"
                            class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>Upload Program</span>
                        </button>
                    </div>

                    <div id="daftar-program-container" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        @forelse($programs ?? [] as $p)
                            @php /** @var \App\Models\ProgramLatihan $p */ @endphp
                            <div id="card-program-{{ $p->id }}" class="bg-white text-slate-800 rounded-3xl p-6 shadow-sm border border-slate-200 hover:border-sky-300 transition flex flex-col justify-between space-y-4">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-[#0275d8] border border-slate-200">
                                            {{ $p->kelompok }}
                                        </span>
                                        <span class="text-[11px] text-slate-500">
                                            <i class="fa-regular fa-calendar mr-1 text-sky-600"></i>{{ $p->tanggal }}
                                        </span>
                                    </div>

                                    @if($p->fase)
                                        <div class="inline-block px-3 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-bold uppercase tracking-wider">
                                            {{ $p->fase }}
                                        </div>
                                    @endif

                                    <div>
                                        <h4 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">{{ $p->judul_minggu }}</h4>
                                        @if($p->target_event)
                                            <p class="text-xs text-slate-500 mt-1">{{ $p->target_event }}</p>
                                        @endif
                                    </div>

                                    @if($p->alat)
                                        <p class="text-xs text-slate-600 leading-relaxed">
                                            <span class="text-slate-800 font-semibold">Alat klub dipakai:</span> {{ $p->alat }}
                                        </p>
                                    @endif
                                </div>

                                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        @if($p->file_path || $p->file_name)
                                            <a href="{{ route('pelatih.downloadProgram', $p->id) }}" target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center space-x-1.5 bg-sky-50 hover:bg-[#0275d8] text-sky-700 hover:text-white text-xs font-semibold px-3.5 py-2 rounded-xl border border-sky-200 transition">
                                                <i class="fa-solid fa-file-arrow-down"></i>
                                                <span>Unduh / Lihat File</span>
                                            </a>
                                        @endif
                                    </div>
                                    <button type="button" onclick="hapusProgram({{ $p->id }}, '{{ addslashes($p->judul_minggu) }}')"
                                        class="inline-flex items-center space-x-1 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold px-3 py-2 rounded-xl border border-red-200 transition">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div id="empty-program-card" class="lg:col-span-2 bg-white rounded-3xl p-8 text-center text-slate-400 text-xs border border-slate-200">
                                Belum ada program latihan yang diupload.
                            </div>
                        @endforelse
                    </div>
                </section>

                <!-- TAB: PENGAMBILAN WAKTU (STOPWATCH + AUTO SAVE) -->
                @php
                    $presentAthletes = ($athleteAttendances ?? collect())
                        ->filter(fn ($a) => in_array(strtoupper((string) $a->status), ['HADIR', 'TELAT'], true) && $a->user)
                        ->pluck('user.name')
                        ->filter()
                        ->unique()
                        ->values();
                @endphp
                <section id="tab-stopwatch" class="dashboard-panel space-y-5 hidden">
                    <!-- Indikator 3 Langkah Pengambilan Waktu -->
                    <div class="bg-white rounded-2xl p-2 shadow-sm border border-slate-200 grid grid-cols-3 gap-1.5 text-center">
                        <button type="button" id="sw-step-pill-1" onclick="goStopwatchStep(1)"
                            class="sw-step-pill py-2 px-2 rounded-xl text-[11px] sm:text-xs font-bold bg-[#0275d8] text-white transition">
                            1. Pilih Atlet
                        </button>
                        <button type="button" id="sw-step-pill-2" onclick="goStopwatchStep(2)"
                            class="sw-step-pill py-2 px-2 rounded-xl text-[11px] sm:text-xs font-bold text-slate-500 hover:bg-slate-100 transition">
                            2. Stopwatch
                        </button>
                        <button type="button" id="sw-step-pill-3" onclick="goStopwatchStep(3)"
                            class="sw-step-pill py-2 px-2 rounded-xl text-[11px] sm:text-xs font-bold text-slate-500 hover:bg-slate-100 transition">
                            3. Hasil
                        </button>
                    </div>

                    <!-- LANGKAH 1: PILIH ATLET HADIR & PENGATURAN GAYA/JARAK -->
                    <div id="sw-step-1" class="bg-white rounded-3xl p-4 sm:p-6 shadow-sm border border-slate-200 space-y-5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="text-sm sm:text-base font-bold text-slate-900">1. Pilih Atlet Hadir &amp; Nomor Lomba</h3>
                                <p class="text-[11px] sm:text-xs text-slate-500">Pilih 1 atau lebih atlet yang hadir ({{ $formattedDate ?? date('d F Y') }})</p>
                            </div>
                            <span id="sw-present-count" class="whitespace-nowrap shrink-0 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-[#0275d8] border border-slate-200">
                                {{ $presentAthletes->count() }} Hadir
                            </span>
                        </div>

                        <!-- Pengaturan Gaya, Jarak, Keterangan -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3 text-xs">
                            <div>
                                <label for="sw_gaya" class="block font-semibold text-slate-700 mb-1">Gaya Renang</label>
                                <select id="sw_gaya" onchange="syncStopwatchStep2Meta()" class="w-full px-2.5 sm:px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                                    <option value="Gaya Bebas">Gaya Bebas</option>
                                    <option value="Gaya Dada">Gaya Dada</option>
                                    <option value="Gaya Punggung">Gaya Punggung</option>
                                    <option value="Gaya Kupu-kupu">Gaya Kupu-kupu</option>
                                    <option value="Gaya Ganti (IM)">Gaya Ganti (IM)</option>
                                </select>
                            </div>
                            <div>
                                <label for="sw_jarak" class="block font-semibold text-slate-700 mb-1">Jarak</label>
                                <select id="sw_jarak" onchange="syncStopwatchStep2Meta()" class="w-full px-2.5 sm:px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                                    <option value="25m">25m</option>
                                    <option value="50m" selected>50m</option>
                                    <option value="100m">100m</option>
                                    <option value="200m">200m</option>
                                    <option value="400m">400m</option>
                                </select>
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label for="sw_keterangan" class="block font-semibold text-slate-700 mb-1">Keterangan</label>
                                <input type="text" id="sw_keterangan" value="Pengambilan Waktu Latihan" placeholder="Latihan / Uji Waktu"
                                    class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                            </div>
                        </div>

                        <!-- Daftar Atlet Hadir -->
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span id="sw-selected-count" class="font-semibold text-[#0275d8]">0 atlet dipilih</span>
                                <button type="button" onclick="clearAllStopwatchAthletes()" class="text-slate-500 hover:text-red-600 font-semibold transition">
                                    Reset Pilihan
                                </button>
                            </div>

                            <div id="sw-athlete-list" class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-72 overflow-y-auto pr-0.5">
                                @forelse($presentAthletes as $namaHadir)
                                    <button type="button" onclick="pilihAtletStopwatch(this)" data-athlete-name="{{ $namaHadir }}"
                                        class="sw-athlete-btn w-full text-left px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 hover:border-[#0275d8] hover:bg-sky-50/50 transition flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-slate-800 truncate">{{ $namaHadir }}</span>
                                        <span class="text-[10px] font-semibold text-slate-400 whitespace-nowrap shrink-0">Pilih</span>
                                    </button>
                                @empty
                                    <div id="sw-empty-athletes" class="col-span-full p-5 rounded-2xl border border-dashed border-slate-300 text-center space-y-2">
                                        <p class="text-xs font-semibold text-slate-600">Belum ada atlet yang tercatat hadir hari ini.</p>
                                        <p class="text-[11px] text-slate-400">Catat presensi atlet terlebih dahulu di menu Kehadiran Atlet.</p>
                                        <button type="button" onclick="switchTab('kehadiran-atlet')"
                                            class="mt-1 inline-flex items-center gap-1.5 bg-[#0275d8] hover:bg-sky-600 text-white text-[11px] font-semibold px-3.5 py-2 rounded-xl transition">
                                            <i class="fa-solid fa-clipboard-user"></i>
                                            <span>Buka Kehadiran Atlet</span>
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="pt-1">
                            <button type="button" id="sw-btn-to-step2" onclick="goStopwatchStep(2)" disabled
                                class="w-full inline-flex items-center justify-center gap-2 bg-[#0275d8] hover:bg-sky-600 disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs sm:text-sm font-bold px-5 py-3 rounded-xl transition shadow-sm">
                                <span>Lanjut ke Stopwatch</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- LANGKAH 2: LAYAR STOPWATCH FOKUS + SPLIT -->
                    <div id="sw-step-2" class="hidden bg-white rounded-3xl p-4 sm:p-6 shadow-sm border border-slate-200 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" onclick="goStopwatchStep(1)"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-[#0275d8] transition">
                                <i class="fa-solid fa-arrow-left"></i>
                                <span>Ganti Atlet</span>
                            </button>
                            <span id="sw-step2-meta" class="px-3 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-[#0275d8] border border-slate-200 whitespace-nowrap">
                                Gaya Bebas &middot; 50m
                            </span>
                        </div>

                        <!-- Layar Master Stopwatch -->
                        <div id="sw-master-box" class="bg-[#0b2447] text-white rounded-2xl p-4 sm:p-5 text-center space-y-2.5 shadow-inner">
                            <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-sky-300">Waktu Utama</p>
                            <div id="sw-display" class="text-4xl sm:text-5xl font-mono font-extrabold tracking-wider text-sky-300 py-0.5">
                                00:00.00
                            </div>
                            <p id="sw-status-msg" class="text-[11px] sm:text-xs text-slate-300 min-h-[1rem]">
                                Tekan Start Semua untuk mulai, lalu tekan Split pada tiap atlet yang finis.
                            </p>

                            <div class="flex items-center justify-center gap-2.5 pt-1">
                                <button type="button" id="sw-btn-toggle" onclick="toggleStopwatch()" disabled
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-[#0275d8] hover:bg-sky-500 disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs sm:text-sm font-bold px-5 sm:px-6 py-2.5 rounded-xl transition shadow-md sm:min-w-[165px]">
                                    <i class="fa-solid fa-play"></i>
                                    <span>Start Semua</span>
                                </button>
                                <button type="button" id="sw-btn-reset" onclick="resetStopwatch()"
                                    class="inline-flex items-center justify-center gap-1.5 bg-white/10 hover:bg-white/20 text-white text-xs font-semibold px-4 py-2.5 rounded-xl border border-white/15 transition shrink-0">
                                    <i class="fa-solid fa-rotate-left"></i>
                                    <span>Reset</span>
                                </button>
                            </div>
                        </div>

                        <!-- Lintasan Atlet Terpilih -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold text-slate-700">Lintasan Atlet</p>
                                <button type="button" id="sw-btn-to-step3" onclick="goStopwatchStep(3)" class="hidden text-xs font-bold text-[#0275d8] hover:underline">
                                    Lihat Hasil &rarr;
                                </button>
                            </div>
                            <div id="sw-active-lanes" class="space-y-2">
                                <div class="p-4 rounded-xl border border-dashed border-slate-300 text-center text-xs text-slate-400">
                                    Belum ada atlet dipilih.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- LANGKAH 3: HASIL PENGAMBILAN WAKTU -->
                    <div id="sw-step-3" class="hidden bg-white rounded-3xl p-4 sm:p-6 shadow-sm border border-slate-200 space-y-4">
                        <div class="flex items-start sm:items-center justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="text-sm sm:text-base font-bold text-slate-900">3. Hasil Pengambilan Waktu</h3>
                                <p class="text-[11px] sm:text-xs text-slate-500">Tersimpan otomatis — rekor lama diganti jika waktu baru lebih cepat</p>
                            </div>
                            <button type="button" onclick="switchTab('best-time')"
                                class="whitespace-nowrap shrink-0 text-[11px] sm:text-xs font-semibold text-[#0275d8] hover:underline">
                                Best Time &rarr;
                            </button>
                        </div>

                        <div id="sw-results-list" class="space-y-2">
                            <div id="sw-empty-results" class="py-6 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-2xl">
                                Belum ada pengambilan waktu pada sesi ini.
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2">
                            <button type="button" onclick="startNewStopwatchHeat(true)"
                                class="w-full inline-flex items-center justify-center gap-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-bold px-4 py-3 rounded-xl transition shadow-sm">
                                <i class="fa-solid fa-users"></i>
                                <span>Pilih Atlet Baru (Heat Berikutnya)</span>
                            </button>
                            <button type="button" onclick="startNewStopwatchHeat(false)"
                                class="w-full inline-flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 text-xs font-bold px-4 py-3 rounded-xl transition">
                                <i class="fa-solid fa-rotate-right"></i>
                                <span>Ulangi Atlet yang Sama</span>
                            </button>
                        </div>
                    </div>
                </section>

                <!-- TAB 6: BEST TIME -->
                <section id="tab-best-time" class="dashboard-panel space-y-6 hidden">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Catatan Best Time</h3>
                                <p class="text-xs text-slate-500">Rekam jejak waktu terbaik atlet kelompok {{ $coachKelompok }} berdasarkan gaya dan jarak</p>
                            </div>
                            <button type="button" onclick="openModal('modal-best-time')"
                                class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                                <i class="fa-solid fa-plus"></i>
                                <span>Input Best Time</span>
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                                <thead>
                                    <tr class="border-b border-slate-100 text-slate-400 uppercase font-semibold">
                                        <th class="pb-3 px-3">Nama Atlet</th>
                                        <th class="pb-3 px-3">Gaya</th>
                                        <th class="pb-3 px-3 text-center">Jarak</th>
                                        <th class="pb-3 px-3 text-center">Best Time</th>
                                        <th class="pb-3 px-3">Tanggal</th>
                                        <th class="pb-3 px-3">Keterangan</th>
                                        <th class="pb-3 px-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tabel-best-time-body" class="divide-y divide-slate-100 text-slate-700">
                                    @forelse($bestTimes ?? [] as $bt)
                                        @php /** @var \App\Models\BestTime $bt */ @endphp
                                        <tr id="row-best-time-{{ $bt->id }}">
                                            <td class="py-3 px-3 font-semibold text-slate-900">{{ $bt->nama_atlet }}</td>
                                            <td class="py-3 px-3">{{ $bt->gaya }}</td>
                                            <td class="py-3 px-3 text-center">{{ $bt->jarak }}</td>
                                            <td class="py-3 px-3 text-center">
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-slate-100 text-[#0275d8] border border-slate-200">
                                                    {{ $bt->waktu }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-3 text-slate-500">{{ $bt->tanggal }}</td>
                                            <td class="py-3 px-3 text-slate-600">{{ $bt->keterangan ?? '-' }}</td>
                                            <td class="py-3 px-3 text-center">
                                                <button type="button" onclick="hapusBestTime({{ $bt->id }}, '{{ addslashes($bt->nama_atlet) }}')"
                                                    class="bg-white hover:bg-red-600 text-red-600 hover:text-white border border-slate-300 hover:border-red-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                                                    Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr id="empty-best-time-row">
                                            <td colspan="7" class="py-6 text-center text-slate-400">Belum ada catatan Best Time atlet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
        </main>
    </div>

    <!-- MODAL 1: INPUT PRESENSI MANUAL -->
    <div id="modal-kehadiran" onclick="if(event.target === this) closeModal('modal-kehadiran')" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl border border-slate-200 relative">
            <button type="button" onclick="closeModal('modal-kehadiran')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <h3 class="text-base font-bold text-slate-900 mb-1">Presensi Manual Atlet</h3>
            <p class="text-xs text-slate-500 mb-4">Catat kehadiran, telat, izin, atau sakit atlet</p>

            <form id="form-kehadiran" onsubmit="handleManualAbsenPelatihMurid(event)" class="space-y-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Atlet</label>
                    <select id="pelatih_manual_nama" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                        @forelse($athletes ?? [] as $a)
                            <option value="{{ $a->name }}">{{ $a->name }}</option>
                        @empty
                            <option value="" disabled selected>Belum ada atlet di kelompok ini</option>
                        @endforelse
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Sesi Latihan</label>
                    <select id="pelatih_manual_sesi" class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                        <option value="Sesi Sore (15:30 WIB)">Sesi Sore (15:30 WIB)</option>
                        <option value="Sesi Pagi (06:00 WIB)">Sesi Pagi (06:00 WIB)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status Kehadiran</label>
                    <select id="pelatih_manual_status" class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                        <option value="HADIR">Hadir</option>
                        <option value="TELAT">Telat</option>
                        <option value="IZIN">Izin</option>
                        <option value="SAKIT">Sakit</option>
                        <option value="ALFA">Alfa</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-kehadiran')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                        Simpan Presensi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: INPUT / EDIT DATA ATLET -->
    <div id="modal-data-atlet" onclick="if(event.target === this) closeModal('modal-data-atlet')" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl p-6 max-w-2xl w-full shadow-2xl border border-slate-200 relative my-8">
            <button type="button" onclick="closeModal('modal-data-atlet')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <h3 id="modal-data-atlet-title" class="text-base font-bold text-slate-900 mb-1">Input Data Atlet ({{ $coachKelompok }})</h3>
            <p class="text-xs text-slate-500 mb-4">Lengkapi biodata, data fisik, serta sekolah dan kelas atlet</p>

            <form id="form-data-atlet" onsubmit="handleSimpanDataAtlet(event)" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                <input type="hidden" id="data_atlet_id" value="">

                <div class="sm:col-span-2 flex items-center gap-4 p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="w-14 h-14 rounded-full overflow-hidden bg-[#0b2447] text-sky-300 flex items-center justify-center font-extrabold text-base shrink-0 border border-sky-400/40">
                        <img id="data-atlet-foto-preview" src="" alt="Preview Foto Atlet" class="w-full h-full object-cover hidden">
                        <span id="data-atlet-foto-initial">A</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <label for="data_atlet_foto" class="block font-semibold text-slate-700 mb-1">Foto Atlet (Opsional)</label>
                        <input type="file" id="data_atlet_foto" name="foto" accept="image/png,image/jpeg,image/webp"
                            class="block w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#0275d8] file:text-white hover:file:bg-sky-600 cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-1">Format JPG, PNG, atau WEBP (maks. 2MB)</p>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama</label>
                    <input type="text" id="data_atlet_nama" required placeholder="Nama lengkap atlet"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">NIK</label>
                    <input type="text" id="data_atlet_nik" required placeholder="16 digit NIK"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">NISNAS</label>
                    <input type="text" id="data_atlet_nisnas" required placeholder="Nomor NISNAS"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tempat Tanggal Lahir</label>
                    <input type="text" id="data_atlet_ttl" required placeholder="Contoh: Sleman, 14-05-2012"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">No HP</label>
                    <input type="text" id="data_atlet_hp" required placeholder="08xxxxxxxxxx"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Gmail</label>
                    <input type="email" id="data_atlet_gmail" required placeholder="nama@gmail.com"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tinggi Badan (cm)</label>
                    <input type="number" step="0.1" id="data_atlet_tinggi" required placeholder="Contoh: 158"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Berat Badan (kg)</label>
                    <input type="number" step="0.1" id="data_atlet_berat" required placeholder="Contoh: 46"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Sekolah</label>
                    <input type="text" id="data_atlet_sekolah" required placeholder="Nama sekolah"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kelas</label>
                    <input type="text" id="data_atlet_kelas" required placeholder="Contoh: VIII B"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>

                <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-data-atlet')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" id="btn-simpan-data-atlet" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                        Simpan Data Atlet
                    </button>
                </div>
            </form>
        </div>
    </div>

        <!-- MODAL 3: TAMBAH EVENT -->
        <div id="modal-event" onclick="if(event.target === this) closeModal('modal-event')" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl border border-slate-200 relative my-8">
                <button type="button" onclick="closeModal('modal-event')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
                <h3 class="text-base font-bold text-slate-900 mb-1">Tambah Event Kejuaraan</h3>
                <p class="text-xs text-slate-500 mb-4">Jadwal event akan tampil di dashboard seluruh pelatih, murid, dan admin</p>

                <form id="form-event" onsubmit="handleSimpanEvent(event)" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Nama Event</label>
                        <input type="text" id="ev_nama" required placeholder="Contoh: IOAC (Indonesia Open Aquatic Championship) 2026 – Renang"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tingkat</label>
                        <select id="ev_tingkat" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                            <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                            <option value="Klub / Internal">Klub / Internal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Lokasi</label>
                        <input type="text" id="ev_lokasi" required placeholder="Contoh: Stadion Akuatik GBK, Jakarta"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal Mulai</label>
                        <input type="date" id="ev_tgl_mulai" required value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal Selesai (Opsional)</label>
                        <input type="date" id="ev_tgl_selesai"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>

                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeModal('modal-event')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                            Simpan Event
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 4: UPLOAD PROGRAM LATIHAN -->
        <div id="modal-program" onclick="if(event.target === this) closeModal('modal-program')" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-3xl p-6 max-w-2xl w-full shadow-2xl border border-slate-200 relative my-8">
                <button type="button" onclick="closeModal('modal-program')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
                <h3 class="text-base font-bold text-slate-900 mb-1">Upload Program Latihan ({{ $coachKelompok }})</h3>
                <p class="text-xs text-slate-500 mb-4">Unggah file program beserta keterangan lintasan, target lomba, dan alat</p>

                <form id="form-program-latihan" onsubmit="handleSimpanProgram(event)" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kelompok / Lintasan</label>
                        <input type="text" id="prog_kelompok" required value="{{ $coachKelompok }}" placeholder="Contoh: {{ $coachKelompok }} - Lintasan 2"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal Mulai Minggu</label>
                        <input type="date" id="prog_tanggal" required value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Fase / Kategori Badge</label>
                        <input type="text" id="prog_fase" placeholder="Contoh: KU-III · PRA-KOMPETISI · MINGGU PEMULIHAN"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Judul Minggu & Total Jarak/Sesi</label>
                        <input type="text" id="prog_judul" required placeholder="Contoh: Minggu 17: 21.100 m dalam 5 sesi"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Target Event / Lomba</label>
                        <input type="text" id="prog_target_event" placeholder="Contoh: Menuju Kadisdik Sumedang (20 Des 26)"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Alat Klub Dipakai</label>
                        <input type="text" id="prog_alat" placeholder="Contoh: papan, pull buoy, fin, snorkel, paddle"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Upload File Program (PDF / Excel / Word / Gambar, maks 10MB)</label>
                        <input type="file" id="prog_file" required accept=".pdf,.xls,.xlsx,.doc,.docx,.jpg,.jpeg,.png"
                            class="w-full px-3 py-2 border border-dashed border-slate-300 rounded-xl bg-slate-50 text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                    </div>

                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeModal('modal-program')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" id="btn-simpan-program" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                            Upload & Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 5: INPUT BEST TIME -->
        <div id="modal-best-time" onclick="if(event.target === this) closeModal('modal-best-time')" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl border border-slate-200 relative my-8">
                <button type="button" onclick="closeModal('modal-best-time')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
                <h3 class="text-base font-bold text-slate-900 mb-1">Catat Best Time Atlet ({{ $coachKelompok }})</h3>
                <p class="text-xs text-slate-500 mb-4">Rekam catatan waktu terbaik atlet berdasarkan gaya dan jarak</p>

                <form id="form-best-time" onsubmit="handleSimpanBestTime(event)" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Nama Atlet</label>
                        <select id="bt_nama_atlet" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                            @forelse($athletes ?? [] as $a)
                                <option value="{{ $a->name }}">{{ $a->name }}</option>
                            @empty
                                <option value="" disabled selected>Belum ada atlet di kelompok ini</option>
                            @endforelse
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Gaya Renang</label>
                        <select id="bt_gaya" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                            <option value="Gaya Bebas">Gaya Bebas</option>
                            <option value="Gaya Dada">Gaya Dada</option>
                            <option value="Gaya Punggung">Gaya Punggung</option>
                            <option value="Gaya Kupu-kupu">Gaya Kupu-kupu</option>
                            <option value="Gaya Ganti (IM)">Gaya Ganti (IM)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Jarak</label>
                        <select id="bt_jarak" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                            <option value="25m">25m</option>
                            <option value="50m" selected>50m</option>
                            <option value="100m">100m</option>
                            <option value="200m">200m</option>
                            <option value="400m">400m</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Waktu (MM:SS.ms)</label>
                        <input type="text" id="bt_waktu" required placeholder="Contoh: 00:31.45"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 font-mono">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" id="bt_tanggal" required value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-slate-700 mb-1">Keterangan</label>
                        <input type="text" id="bt_keterangan" placeholder="Latihan / Kejurda"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>

                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeModal('modal-best-time')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                            Simpan Best Time
                        </button>
                    </div>
                </form>
            </div>
        </div>

    <!-- MODAL TAMBAH BERITA -->
    <div id="modal-berita" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-900">Publikasikan Berita ke Beranda</h3>
                <button type="button" onclick="closeModal('modal-berita')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <form onsubmit="submitBerita(event)" enctype="multipart/form-data" class="space-y-4 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Berita</label>
                    <input type="text" id="berita_judul" required placeholder="Contoh: Jadwal Ujian Kenaikan Tingkat"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kategori</label>
                        <select id="berita_kategori" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                            <option value="Pembinaan">Pembinaan</option>
                            <option value="Kompetisi">Kompetisi</option>
                            <option value="Klub">Klub</option>
                            <option value="Pengumuman">Pengumuman</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" id="berita_tanggal" required value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Foto Berita (Opsional)</label>
                    <input type="file" id="berita_foto" name="foto" accept="image/png,image/jpeg,image/webp"
                        class="block w-full px-3 py-2 border border-dashed border-slate-300 rounded-xl bg-slate-50 text-[11px] text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#0275d8] file:text-white hover:file:bg-sky-600 cursor-pointer">
                    <p class="text-[10px] text-slate-400 mt-1">Format JPG, PNG, atau WEBP (maks. 2MB)</p>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Isi Berita</label>
                    <textarea id="berita_isi" rows="4" required placeholder="Tulis informasi atau pengumuman lengkap untuk atlet dan orang tua..."
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-berita')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                        Publikasikan Berita
                    </button>
                </div>
            </form>
        </div>
    </div>

    @php
        $authUser = Auth::user();
        $userFotoUrl = !empty($authUser->foto) ? (str_starts_with($authUser->foto, 'data:image/') ? $authUser->foto : asset($authUser->foto)) : null;
        $userInitial = strtoupper(substr($authUser->name ?? 'U', 0, 1));
    @endphp
    <!-- MODAL SETTING AKUN -->
    <div id="modal-account-settings" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 max-h-[90dvh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Setting Akun</h3>
                    <p class="text-[11px] text-slate-500">Perbarui foto profil, data diri, atau kata sandi</p>
                </div>
                <button type="button" onclick="closeAccountModal()" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div id="account-settings-msg" class="hidden mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs"></div>

            <form onsubmit="submitAccountSettings(event)" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <!-- Upload Foto Profil -->
                <div class="flex items-center gap-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="w-16 h-16 rounded-full overflow-hidden bg-[#0b2447] text-sky-300 flex items-center justify-center font-extrabold text-xl shrink-0 border-2 border-sky-400/50">
                        <img id="account-foto-preview" src="{{ $userFotoUrl ?? '' }}" alt="Foto Profil"
                            class="w-full h-full object-cover {{ $userFotoUrl ? '' : 'hidden' }}">
                        <span id="account-foto-initial" class="{{ $userFotoUrl ? 'hidden' : '' }}">{{ $userInitial }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <label for="account_foto" class="block font-semibold text-slate-700 mb-1">Foto Profil</label>
                        <input type="file" id="account_foto" name="foto" accept="image/png,image/jpeg,image/webp"
                            class="block w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#0275d8] file:text-white hover:file:bg-sky-600 cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-1">JPG, PNG, atau WEBP (maks. 2MB)</p>
                    </div>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label for="account_name" class="block font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="account_name" name="name" required value="{{ $authUser->name ?? '' }}"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 text-xs">
                </div>

                <!-- No HP -->
                <div>
                    <label for="account_phone" class="block font-semibold text-slate-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" id="account_phone" name="phone" value="{{ $authUser->phone ?? '' }}" placeholder="08xxxxxxxxxx"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 text-xs">
                </div>

                <!-- Ganti Kata Sandi (Opsional) -->
                <div class="pt-2 border-t border-slate-100 space-y-3">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Ganti Kata Sandi (Opsional)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="account_password" class="block font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                            <input type="password" id="account_password" name="password" placeholder="Min. 8 karakter"
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 text-xs">
                        </div>
                        <div>
                            <label for="account_password_confirmation" class="block font-semibold text-slate-700 mb-1">Konfirmasi</label>
                            <input type="password" id="account_password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi"
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 text-xs">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeAccountModal()"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" id="btn-save-account"
                        class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ExcelJS untuk Export Data Atlet + Foto ke .xlsx (defer agar tidak menghambat render) -->
    <script defer src="https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js"></script>

    <!-- JavaScript Terpisah -->
    <script src="/js/dashboard-theme.js?v={{ filemtime(public_path('js/dashboard-theme.js')) }}"></script>
    <script src="/js/pelatih-dashboard.js?v={{ filemtime(public_path('js/pelatih-dashboard.js')) }}"></script>
</body>
</html>