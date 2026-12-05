@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\User> $athletes */
    /** @var \Illuminate\Support\Collection<int, \App\Models\User> $coaches */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Attendance> $athleteAttendances */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Attendance> $coachAttendances */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Event> $events */
    $todayCarbon = \Carbon\Carbon::now('Asia/Jakarta')->startOfDay();
    $logoUrl = asset('images/logo-tbsc.jpeg');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tirta Bima Swimming Club</title>
    <link rel="icon" type="image/jpeg" href="{{ $logoUrl }}">

    <!-- Tailwind CSS, Font Awesome & HTML5 QR Code Scanner -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/admin-dashboard.css">
    <link rel="stylesheet" href="/css/dashboard-theme.css">
    <script src="https://unpkg.com/html5-qrcode"></script>
</head>
<body class="bg-slate-100 min-h-[100dvh] font-sans antialiased text-slate-800 flex flex-col md:flex-row">

    <!-- OVERLAY MOBILE -->
    <div id="admin-sidebar-overlay" onclick="toggleAdminSidebar(false)"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-30 hidden md:hidden"></div>

    <!-- SIDEBAR ADMIN (DRAWER DI HP, STICKY DI DESKTOP) -->
    <aside id="admin-sidebar"
        class="fixed inset-y-0 left-0 w-72 bg-[#0b2447] text-white flex flex-col justify-between shrink-0 min-h-[100dvh] md:h-screen overflow-y-auto shadow-xl z-40 transform -translate-x-full transition-transform duration-200 md:translate-x-0 md:sticky md:top-0 md:z-20">
        <div>
            <div class="p-4 sm:p-5 border-b border-slate-700/60 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <img src="{{ $logoUrl }}" alt="Logo Tirta Bima"
                        class="w-9 h-9 rounded-xl object-contain bg-white p-1 shrink-0 shadow-sm">
                    <div>
                        <span class="text-sm sm:text-base font-bold tracking-wide block leading-tight">Tirta Bima</span>
                        <span class="text-[10px] uppercase font-semibold text-sky-400 tracking-wider">Admin Panel</span>
                    </div>
                </div>
                <button type="button" onclick="toggleAdminSidebar(false)" class="md:hidden text-slate-300 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Profil Admin -->
            @php $adminFoto = !empty(Auth::user()->foto) ? (str_starts_with(Auth::user()->foto, 'data:image/') ? Auth::user()->foto : asset(Auth::user()->foto)) : null; @endphp
            <div class="px-4 sm:px-5 py-3.5 border-b border-slate-700/40 bg-white/5">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-full overflow-hidden bg-sky-500/20 border border-sky-400 flex items-center justify-center text-sky-300 font-bold text-sm shrink-0">
                        <img data-user-avatar-img src="{{ $adminFoto ?? '' }}" alt="Foto Admin"
                            class="w-full h-full object-cover {{ $adminFoto ? '' : 'hidden' }}">
                        <span data-user-avatar-fallback class="{{ $adminFoto ? 'hidden' : '' }}">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                    </div>
                    <div class="overflow-hidden">
                        <p data-user-name class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wide bg-white/10 text-slate-200 border border-white/15">
                            Super Admin
                        </span>
                    </div>
                </div>
            </div>

            <!-- Menu Sidebar -->
            <nav class="p-3 sm:p-4 text-xs font-medium space-y-4">
                <div class="space-y-1">
                <p class="sidebar-group-label">Utama</p>
                <button onclick="switchAdminTab('beranda')" id="btn-admin-beranda" class="admin-nav-tab w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition bg-[#0275d8] text-white">
                    <i class="fa-solid fa-table-columns text-sm w-5 text-center"></i>
                    <span>Beranda Admin</span>
                </button>
                </div>

                <div class="space-y-1">
                <p class="sidebar-group-label">Presensi</p>
                <button onclick="switchAdminTab('scan-qr')" id="btn-admin-scan-qr" class="admin-nav-tab w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-qrcode text-sm w-5 text-center text-sky-400"></i>
                    <span>Scan QR Absensi</span>
                </button>
                <button onclick="switchAdminTab('kehadiran-atlet')" id="btn-admin-kehadiran-atlet" class="admin-nav-tab w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-person-swimming text-sm w-5 text-center"></i>
                    <span>Kehadiran Atlet</span>
                </button>
                <button onclick="switchAdminTab('kehadiran-pelatih')" id="btn-admin-kehadiran-pelatih" class="admin-nav-tab w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-chalkboard-user text-sm w-5 text-center"></i>
                    <span>Kehadiran Pelatih</span>
                </button>
                </div>

                <div class="space-y-1">
                <p class="sidebar-group-label">Konten Klub</p>
                <button onclick="switchAdminTab('berita')" id="btn-admin-berita" class="admin-nav-tab w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-regular fa-newspaper text-sm w-5 text-center text-sky-400"></i>
                    <span>Daftar Berita</span>
                </button>
                <button onclick="switchAdminTab('event')" id="btn-admin-event" class="admin-nav-tab w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-trophy text-sm w-5 text-center text-sky-400"></i>
                    <span>Daftar Event</span>
                </button>
                </div>

                <div class="space-y-1">
                <p class="sidebar-group-label">Manajemen Akun</p>
                <button onclick="switchAdminTab('akun-pelatih')" id="btn-admin-akun-pelatih" class="admin-nav-tab w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-user-tie text-sm w-5 text-center"></i>
                    <span>Akun Pelatih</span>
                </button>
                <button onclick="switchAdminTab('akun-atlet')" id="btn-admin-akun-atlet" class="admin-nav-tab w-full flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-users text-sm w-5 text-center"></i>
                    <span>Akun Atlet</span>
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

    <!-- KONTEN UTAMA ADMIN -->
    <div class="flex-1 flex flex-col min-h-[100dvh] min-w-0">
        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-10 gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar(true)"
                    class="md:hidden shrink-0 w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="min-w-0">
                    <h1 id="admin-page-title" class="text-lg font-bold text-slate-900 truncate">Beranda Admin</h1>
                    <p id="admin-page-subtitle" class="text-xs text-slate-500 truncate">Ringkasan operasional klub, kehadiran, dan manajemen akun</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" data-theme-toggle aria-label="Ganti mode gelap atau terang" aria-pressed="false"
                    class="dash-theme-btn inline-flex items-center gap-1.5 text-xs text-slate-600 bg-slate-50 hover:bg-slate-100 px-3 py-2 rounded-xl border border-slate-200 transition">
                    <i class="fa-solid fa-moon theme-icon text-xs"></i>
                    <span class="theme-label hidden sm:inline font-semibold">Gelap</span>
                </button>
                <div onclick="bukaKalenderAdmin()" title="Klik untuk ganti tanggal & lihat riwayat"
                    class="relative cursor-pointer select-none shrink-0 flex items-center space-x-2 text-xs text-slate-600 bg-slate-50 hover:bg-sky-50 hover:border-sky-300 px-3.5 py-2 rounded-xl border border-slate-200 transition">
                    <i class="fa-regular fa-calendar-check text-sky-600"></i>
                    <span class="font-semibold">{{ $formattedDate ?? date('d F Y') }}</span>
                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                    <input type="date" id="admin-filter-tanggal"
                        value="{{ $selectedDate ?? date('Y-m-d') }}"
                        onchange="gantiTanggalAdmin(this.value)"
                        class="sr-only">
                </div>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8 flex-1 space-y-6">
            <!-- TAB 1: BERANDA ADMIN -->
            <section id="tab-admin-beranda" class="space-y-6">
                <div class="bg-[#0b2447] text-white rounded-3xl p-8 relative overflow-hidden shadow-lg">
                    <div class="relative z-10 max-w-2xl">
                        <span class="text-xs font-bold uppercase tracking-widest text-sky-400">Pusat Kendali Tirta Bima</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold mt-1">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}!</h2>
                        <p class="text-slate-300 text-xs sm:text-sm mt-2 leading-relaxed">
                            Kelola akun pelatih beserta kelompok latihannya (Learn To Swim, Intermediate, Champions), pantau presensi harian atlet maupun pelatih, dan kelola jadwal event klub.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-[11px] font-semibold text-slate-500 uppercase">Total Atlet</p>
                        <h3 id="stat-admin-atlet" class="text-2xl font-bold text-slate-900 mt-1">{{ ($athletes ?? collect())->count() }} Atlet</h3>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-[11px] font-semibold text-slate-500 uppercase">Total Pelatih</p>
                        <h3 id="stat-admin-pelatih" class="text-2xl font-bold text-slate-900 mt-1">{{ ($coaches ?? collect())->count() }} Pelatih</h3>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-[11px] font-semibold text-slate-500 uppercase">
                            {{ ($selectedDate ?? date('Y-m-d')) === date('Y-m-d') ? 'Hadir Hari Ini' : 'Hadir (' . ($formattedDate ?? '') . ')' }}
                        </p>
                        <h3 id="stat-admin-hadir" class="text-2xl font-bold text-slate-900 mt-1">{{ $hadirHariIni ?? 0 }} Orang</h3>
                    </div>
                </div>
            </section>

            <!-- TAB 2: SCAN QR ABSENSI -->
            <section id="tab-admin-scan-qr" class="space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 max-w-xl mx-auto">
                    <div class="mb-4 text-center">
                        <h3 class="text-base font-bold text-slate-900">Scan QR / Barcode Kehadiran</h3>
                        <p class="text-xs text-slate-500 mt-1">Arahkan QR Code atlet atau pelatih ke kamera, atau gunakan scanner USB / input manual</p>
                    </div>

                    <div class="mb-4">
                        <div id="qr-reader" class="w-full rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 min-h-[260px]"></div>
                        <p id="camera-status" class="text-xs text-slate-500 mt-2 text-center">Tekan "Nyalakan Kamera" untuk memulai scan QR.</p>
                        <div class="flex items-center justify-center gap-2 mt-3">
                            <button type="button" onclick="startCameraScanner()"
                                class="inline-flex items-center space-x-1.5 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2 rounded-xl transition shadow-sm">
                                <i class="fa-solid fa-camera"></i>
                                <span>Nyalakan Kamera</span>
                            </button>
                            <button type="button" onclick="stopCameraScanner()"
                                class="inline-flex items-center space-x-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-4 py-2 rounded-xl transition">
                                <i class="fa-solid fa-stop"></i>
                                <span>Matikan</span>
                            </button>
                        </div>
                    </div>

                    <form onsubmit="handleAdminScanBarcode(event)" class="space-y-3 text-xs border-t border-slate-100 pt-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Atau Input Token Manual / Scanner USB</label>
                            <input type="text" id="admin_scan_token" required placeholder="Contoh: TB-M-XXXXXX"
                                class="w-full px-3 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 font-mono uppercase">
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">
                                Proses Token
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <!-- TAB 3: KEHADIRAN ATLET -->
            <section id="tab-admin-kehadiran-atlet" class="space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Kehadiran Atlet</h3>
                            <p class="text-xs text-slate-500">Rekap presensi atlet pada tanggal terpilih</p>
                        </div>
                        <button type="button" onclick="openAdminPresensiModal('murid')"
                            class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                            <i class="fa-solid fa-plus"></i>
                            <span>Input Presensi Atlet</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="border-b border-slate-100 text-slate-400 uppercase font-semibold">
                                    <th class="pb-3 px-3">Nama Atlet</th>
                                    <th class="pb-3 px-3 text-center">Kelompok</th>
                                    <th class="pb-3 px-3">Jam Masuk</th>
                                    <th class="pb-3 px-3">Sesi</th>
                                    <th class="pb-3 px-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-admin-atlet-att" class="divide-y divide-slate-100 text-slate-700">
                                @forelse($athleteAttendances ?? [] as $att)
                                    @php
                                        $st = strtoupper($att->status);
                                        $badgeClass = match($st) {
                                            'HADIR' => 'bg-slate-100 text-[#0275d8] border-slate-200',
                                            'TELAT', 'ALFA' => 'bg-slate-100 text-red-600 border-slate-200',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                        $kel = $att->user->kelompok ?? 'Learn To Swim';
                                        $kelClass = match($kel) {
                                            'Champions'    => 'bg-[#0b2447] text-white border-[#0b2447]',
                                            'Intermediate' => 'bg-slate-100 text-[#0275d8] border-slate-200',
                                            default        => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="py-3 px-3 font-semibold text-slate-900">{{ $att->user->name ?? '-' }}</td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold border whitespace-nowrap {{ $kelClass }}">{{ $kel }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-slate-500">{{ substr($att->time, 0, 5) }} WIB</td>
                                        <td class="py-3 px-3">{{ $att->session_name ?? 'Sesi Sore (15:30 WIB)' }}</td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-semibold border whitespace-nowrap {{ $badgeClass }}">{{ $st }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-admin-atlet-att">
                                        <td colspan="5" class="py-6 text-center text-slate-400">Belum ada presensi atlet pada tanggal ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- TAB 4: KEHADIRAN PELATIH -->
            <section id="tab-admin-kehadiran-pelatih" class="space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Kehadiran Pelatih</h3>
                            <p class="text-xs text-slate-500">Rekap presensi pelatih pada tanggal terpilih</p>
                        </div>
                        <button type="button" onclick="openAdminPresensiModal('pelatih')"
                            class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                            <i class="fa-solid fa-plus"></i>
                            <span>Input Presensi Pelatih</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="border-b border-slate-100 text-slate-400 uppercase font-semibold">
                                    <th class="pb-3 px-3">Nama Pelatih</th>
                                    <th class="pb-3 px-3 text-center">Kelompok</th>
                                    <th class="pb-3 px-3">Jam Masuk</th>
                                    <th class="pb-3 px-3">Sesi</th>
                                    <th class="pb-3 px-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-admin-pelatih-att" class="divide-y divide-slate-100 text-slate-700">
                                @forelse($coachAttendances ?? [] as $att)
                                    @php
                                        $st = strtoupper($att->status);
                                        $badgeClass = match($st) {
                                            'HADIR' => 'bg-slate-100 text-[#0275d8] border-slate-200',
                                            'TELAT', 'ALFA' => 'bg-slate-100 text-red-600 border-slate-200',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                        $kel = $att->user->kelompok ?? 'Learn To Swim';
                                        $kelClass = match($kel) {
                                            'Champions'    => 'bg-[#0b2447] text-white border-[#0b2447]',
                                            'Intermediate' => 'bg-slate-100 text-[#0275d8] border-slate-200',
                                            default        => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="py-3 px-3 font-semibold text-slate-900">{{ $att->user->name ?? '-' }}</td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold border whitespace-nowrap {{ $kelClass }}">{{ $kel }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-slate-500">{{ substr($att->time, 0, 5) }} WIB</td>
                                        <td class="py-3 px-3">{{ $att->session_name ?? 'Sesi Sore (15:30 WIB)' }}</td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-semibold border whitespace-nowrap {{ $badgeClass }}">{{ $st }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-admin-pelatih-att">
                                        <td colspan="5" class="py-6 text-center text-slate-400">Belum ada presensi pelatih pada tanggal ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- TAB 5: DAFTAR EVENT -->
            <section id="tab-admin-event" class="space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Daftar Event & Kejuaraan Renang</h3>
                        <p class="text-xs text-slate-500">Jadwal kompetisi dan kejuaraan renang mendatang</p>
                    </div>
                    <button type="button" onclick="openAdminModal('modal-admin-event')"
                        class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Event</span>
                    </button>
                </div>

                <div id="admin-daftar-event-container" class="space-y-3.5">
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
                        <div id="admin-card-event-{{ $ev->id }}" class="bg-white text-slate-800 rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-sky-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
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
                                <button type="button" onclick="hapusAdminEvent({{ $ev->id }}, '{{ addslashes($ev->nama_event) }}')"
                                    class="bg-white hover:bg-red-600 text-red-600 hover:text-white px-2.5 py-1.5 rounded-xl text-xs border border-slate-300 hover:border-red-600 transition" title="Hapus Event">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div id="admin-empty-event-card" class="bg-white rounded-3xl p-8 text-center text-slate-400 text-xs border border-slate-200">
                            Belum ada event kejuaraan yang terdaftar.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- TAB: DAFTAR BERITA KLUB -->
            <section id="tab-admin-berita" class="space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Daftar Berita &amp; Pengumuman Klub</h3>
                        <p class="text-xs text-slate-500">Berita yang dipublikasikan di sini akan langsung tampil di halaman Beranda dan Berita</p>
                    </div>
                    <button type="button" onclick="openAdminModal('modal-admin-berita')"
                        class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Berita</span>
                    </button>
                </div>

                <div id="admin-daftar-berita-container" class="space-y-3.5">
                    @forelse($beritas ?? [] as $br)
                        @php
                            $brDate = \Carbon\Carbon::parse($br->tanggal, 'Asia/Jakarta')->locale('id')->translatedFormat('d M Y');
                        @endphp
                        <div id="admin-card-berita-{{ $br->id }}" class="bg-white text-slate-800 rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-sky-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-4 min-w-0">
                                @if(!empty($br->foto))
                                    <img src="{{ str_starts_with($br->foto, 'data:image/') ? $br->foto : asset($br->foto) }}" alt="Foto {{ $br->judul }}"
                                        class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                                @endif
                                <div class="space-y-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-[#0275d8] border border-slate-200 font-bold uppercase">{{ $br->kategori }}</span>
                                        <span class="text-slate-400">{{ $brDate }}</span>
                                        <span class="text-slate-400">&middot; {{ $br->penulis ?? 'Admin' }}</span>
                                    </div>
                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">{{ $br->judul }}</h4>
                                    <p class="text-xs text-slate-500 line-clamp-2">{{ $br->isi }}</p>
                                </div>
                            </div>
                            <button type="button" onclick="hapusAdminBerita({{ $br->id }}, '{{ addslashes($br->judul) }}')"
                                class="self-end sm:self-center shrink-0 bg-white hover:bg-red-600 text-red-600 hover:text-white px-3 py-2 rounded-xl text-xs border border-slate-300 hover:border-red-600 transition" title="Hapus Berita">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    @empty
                        <div id="admin-empty-berita-card" class="bg-white rounded-3xl p-8 text-center text-slate-400 text-xs border border-slate-200">
                            Belum ada berita klub yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- TAB 6: AKUN PELATIH -->
            <section id="tab-admin-akun-pelatih" class="space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Daftar Akun Pelatih</h3>
                            <p class="text-xs text-slate-500">Pelatih hanya dapat mengakses fitur sesuai kelompok yang ditetapkan</p>
                        </div>
                        <button type="button" onclick="openTambahAkun('pelatih')"
                            class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Tambah Akun Pelatih</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="border-b border-slate-100 text-slate-400 uppercase font-semibold">
                                    <th class="pb-3 px-3">Nama Pelatih</th>
                                    <th class="pb-3 px-3">Email</th>
                                    <th class="pb-3 px-3">No HP</th>
                                    <th class="pb-3 px-3 text-center">Kelompok</th>
                                    <th class="pb-3 px-3 text-center">Token Barcode</th>
                                    <th class="pb-3 px-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-akun-pelatih" class="divide-y divide-slate-100 text-slate-700">
                                @forelse($coaches ?? [] as $c)
                                    @php
                                        $kel = $c->kelompok ?? 'Learn To Swim';
                                        $kelClass = match($kel) {
                                            'Champions'    => 'bg-[#0b2447] text-white border-[#0b2447]',
                                            'Intermediate' => 'bg-slate-100 text-[#0275d8] border-slate-200',
                                            default        => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        };
                                    @endphp
                                    <tr id="row-user-{{ $c->id }}">
                                        <td class="py-3 px-3 font-semibold text-slate-900">{{ $c->name }}</td>
                                        <td class="py-3 px-3 text-slate-600">{{ $c->email }}</td>
                                        <td class="py-3 px-3 text-slate-600">{{ $c->phone ?? '-' }}</td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold border whitespace-nowrap {{ $kelClass }}">{{ $kel }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-center font-mono text-slate-600">{{ $c->barcode_token ?? '-' }}</td>
                                        <td class="py-3 px-3 text-center space-x-1.5">
                                            <button type="button"
                                                onclick="editAkun({{ $c->id }}, '{{ addslashes($c->name) }}', '{{ addslashes($c->email) }}', '{{ addslashes($c->phone ?? '') }}', 'pelatih', '{{ addslashes($kel) }}')"
                                                class="bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                                                Edit
                                            </button>
                                            <button type="button"
                                                onclick="hapusAkun({{ $c->id }}, '{{ addslashes($c->name) }}')"
                                                class="bg-white hover:bg-red-600 text-red-600 hover:text-white border border-slate-300 hover:border-red-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-akun-pelatih">
                                        <td colspan="6" class="py-6 text-center text-slate-400">Belum ada akun pelatih terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- TAB 7: AKUN ATLET (MURID) -->
            <section id="tab-admin-akun-atlet" class="space-y-6 hidden">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Daftar Akun Atlet (Murid)</h3>
                            <p class="text-xs text-slate-500">Kelola akun atlet beserta kelompok latihannya</p>
                        </div>
                        <button type="button" onclick="openTambahAkun('murid')"
                            class="inline-flex items-center justify-center space-x-2 bg-[#0275d8] hover:bg-sky-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Tambah Akun Atlet</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="border-b border-slate-100 text-slate-400 uppercase font-semibold">
                                    <th class="pb-3 px-3">Nama Atlet</th>
                                    <th class="pb-3 px-3">Email</th>
                                    <th class="pb-3 px-3">No HP</th>
                                    <th class="pb-3 px-3 text-center">Kelompok</th>
                                    <th class="pb-3 px-3 text-center">Token Barcode</th>
                                    <th class="pb-3 px-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-akun-murid" class="divide-y divide-slate-100 text-slate-700">
                                @forelse($athletes ?? [] as $a)
                                    @php
                                        $kel = $a->kelompok ?? 'Learn To Swim';
                                        $kelClass = match($kel) {
                                            'Champions'    => 'bg-[#0b2447] text-white border-[#0b2447]',
                                            'Intermediate' => 'bg-slate-100 text-[#0275d8] border-slate-200',
                                            default        => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        };
                                    @endphp
                                    <tr id="row-user-{{ $a->id }}">
                                        <td class="py-3 px-3 font-semibold text-slate-900">{{ $a->name }}</td>
                                        <td class="py-3 px-3 text-slate-600">{{ $a->email }}</td>
                                        <td class="py-3 px-3 text-slate-600">{{ $a->phone ?? '-' }}</td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold border whitespace-nowrap {{ $kelClass }}">{{ $kel }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-center font-mono text-slate-600">{{ $a->barcode_token ?? '-' }}</td>
                                        <td class="py-3 px-3 text-center space-x-1.5">
                                            <button type="button"
                                                onclick="editAkun({{ $a->id }}, '{{ addslashes($a->name) }}', '{{ addslashes($a->email) }}', '{{ addslashes($a->phone ?? '') }}', 'murid', '{{ addslashes($kel) }}')"
                                                class="bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                                                Edit
                                            </button>
                                            <button type="button"
                                                onclick="hapusAkun({{ $a->id }}, '{{ addslashes($a->name) }}')"
                                                class="bg-white hover:bg-red-600 text-red-600 hover:text-white border border-slate-300 hover:border-red-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold transition">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-akun-murid">
                                        <td colspan="6" class="py-6 text-center text-slate-400">Belum ada akun atlet terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- MODAL 1: TAMBAH / EDIT AKUN -->
    <div id="modal-tambah-akun" onclick="if(event.target === this) closeAdminModal('modal-tambah-akun')" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl border border-slate-200 relative my-8">
            <button type="button" onclick="closeAdminModal('modal-tambah-akun')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <h3 id="modal-akun-title" class="text-base font-bold text-slate-900 mb-1">Tambah Akun Baru</h3>
            <p class="text-xs text-slate-500 mb-4">Daftarkan atau perbarui akun Pelatih / Atlet beserta kelompok latihannya</p>

            <form id="form-tambah-akun" onsubmit="handleSimpanAkun(event)" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                <input type="hidden" id="akun_id" value="">

                <div class="sm:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="akun_nama" required placeholder="Contoh: Coach Dimas"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" id="akun_email" required placeholder="nama@tirta.com"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">No HP</label>
                    <input type="text" id="akun_phone" placeholder="08xxxxxxxxxx"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Role</label>
                    <select id="akun_role" onchange="toggleFieldKelompok()" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                        <option value="pelatih">Pelatih</option>
                        <option value="murid">Atlet (Murid)</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div id="wrap_akun_kelompok">
                    <label class="block font-semibold text-slate-700 mb-1">Kelompok Latihan</label>
                    <select id="akun_kelompok" class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                        <option value="Learn To Swim">Learn To Swim</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Champions">Champions</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label id="label_akun_password" class="block font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" id="akun_password" required minlength="6" placeholder="Minimal 6 karakter"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>

                <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAdminModal('modal-tambah-akun')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" id="btn-simpan-akun" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                        Simpan Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: TAMBAH EVENT ADMIN -->
    <div id="modal-admin-event" onclick="if(event.target === this) closeAdminModal('modal-admin-event')" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl border border-slate-200 relative my-8">
            <button type="button" onclick="closeAdminModal('modal-admin-event')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <h3 class="text-base font-bold text-slate-900 mb-1">Tambah Event Kejuaraan</h3>
            <p class="text-xs text-slate-500 mb-4">Jadwal event akan tampil di dashboard seluruh pelatih, murid, dan admin</p>

            <form id="form-admin-event" onsubmit="handleAdminSimpanEvent(event)" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Nama Event</label>
                    <input type="text" id="admin_ev_nama" required placeholder="Contoh: IOAC (Indonesia Open Aquatic Championship) 2026 – Renang"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tingkat</label>
                    <select id="admin_ev_tingkat" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                        <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                        <option value="Provinsi">Provinsi</option>
                        <option value="Nasional">Nasional</option>
                        <option value="Internasional">Internasional</option>
                        <option value="Klub / Internal">Klub / Internal</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Lokasi</label>
                    <input type="text" id="admin_ev_lokasi" required placeholder="Contoh: Stadion Akuatik GBK, Jakarta"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tanggal Mulai</label>
                    <input type="date" id="admin_ev_tgl_mulai" required value="{{ date('Y-m-d') }}"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tanggal Selesai (Opsional)</label>
                    <input type="date" id="admin_ev_tgl_selesai"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>

                <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAdminModal('modal-admin-event')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                        Simpan Event
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: INPUT PRESENSI MANUAL ADMIN -->
    <div id="modal-admin-presensi" onclick="if(event.target === this) closeAdminModal('modal-admin-presensi')" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl border border-slate-200 relative">
            <button type="button" onclick="closeAdminModal('modal-admin-presensi')" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <h3 id="modal-presensi-title" class="text-base font-bold text-slate-900 mb-1">Input Presensi Manual</h3>
            <p id="modal-presensi-subtitle" class="text-xs text-slate-500 mb-4">Catat kehadiran secara manual ke database</p>

            <form onsubmit="handleAdminManualAbsen(event)" class="space-y-3 text-xs">
                <div>
                    <label id="label-admin-manual-nama" class="block font-semibold text-slate-700 mb-1">Nama</label>
                    <select id="admin_manual_nama" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                        @foreach($athletes ?? [] as $a)
                            <option value="{{ $a->name }}" data-role="murid">{{ $a->name }} ({{ $a->kelompok ?? 'Learn To Swim' }})</option>
                        @endforeach
                        @foreach($coaches ?? [] as $c)
                            <option value="{{ $c->name }}" data-role="pelatih">{{ $c->name }} ({{ $c->kelompok ?? 'Learn To Swim' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Sesi Latihan</label>
                    <select id="admin_manual_sesi" class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                        <option value="Sesi Sore (15:30 WIB)">Sesi Sore (15:30 WIB)</option>
                        <option value="Sesi Pagi (06:00 WIB)">Sesi Pagi (06:00 WIB)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status</label>
                    <select id="admin_manual_status" class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                        <option value="HADIR">Hadir</option>
                        <option value="TELAT">Telat</option>
                        <option value="IZIN">Izin</option>
                        <option value="SAKIT">Sakit</option>
                        <option value="ALFA">Alfa</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAdminModal('modal-admin-presensi')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                        Simpan Presensi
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

    <!-- MODAL TAMBAH BERITA ADMIN -->
    <div id="modal-admin-berita" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-900">Publikasikan Berita ke Beranda</h3>
                <button type="button" onclick="closeAdminModal('modal-admin-berita')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <form onsubmit="submitAdminBerita(event)" enctype="multipart/form-data" class="space-y-4 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Berita</label>
                    <input type="text" id="admin_berita_judul" required placeholder="Contoh: Jadwal Ujian Kenaikan Tingkat"
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kategori</label>
                        <select id="admin_berita_kategori" required class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                            <option value="Pembinaan">Pembinaan</option>
                            <option value="Kompetisi">Kompetisi</option>
                            <option value="Klub">Klub</option>
                            <option value="Pengumuman">Pengumuman</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" id="admin_berita_tanggal" required value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Foto Berita (Opsional)</label>
                    <input type="file" id="admin_berita_foto" name="foto" accept="image/png,image/jpeg,image/webp"
                        class="block w-full px-3 py-2 border border-dashed border-slate-300 rounded-xl bg-slate-50 text-[11px] text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#0275d8] file:text-white hover:file:bg-sky-600 cursor-pointer">
                    <p class="text-[10px] text-slate-400 mt-1">Format JPG, PNG, atau WEBP (maks. 2MB)</p>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Isi Berita</label>
                    <textarea id="admin_berita_isi" rows="4" required placeholder="Tulis informasi atau pengumuman lengkap..."
                        class="w-full px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAdminModal('modal-admin-berita')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                        Publikasikan Berita
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript Admin Terpisah -->
    <script src="/js/dashboard-theme.js"></script>
    <script src="/js/admin-dashboard.js"></script>
</body>
</html>