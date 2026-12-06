@php
    $logoUrl = asset('images/logo-tbsc.jpeg');
    $fotoKolam = 'https://images.unsplash.com/photo-1530549387789-4c1017266635?auto=format&fit=crop&w=1400&q=80';

    $startRegister = ($initialMode ?? 'login') === 'register'
        || $errors->has('name')
        || $errors->has('terms')
        || old('name') !== null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $startRegister ? 'Daftar' : 'Masuk' }} — Tirta Bima Swimming Club</title>
    <link rel="icon" type="image/jpeg" href="{{ $logoUrl }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/auth.css">
</head>
<body class="bg-slate-100 min-h-[100dvh] flex flex-col justify-between px-4 py-6 sm:px-6 sm:py-8 font-sans antialiased text-slate-800">

    {{-- Top Bar Tunggal (Logo + Mode Gelap + Kembali ke Beranda) --}}
    <header class="w-full max-w-5xl mx-auto flex items-center justify-between gap-3">
        <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
            <img src="{{ $logoUrl }}" alt="Logo Tirta Bima Swimming Club"
                class="w-9 h-9 rounded-lg object-contain bg-white p-0.5 border border-slate-200 shrink-0">
            <div class="leading-tight">
                <span class="block text-sm font-extrabold text-[#0b2447]">Tirta Bima</span>
                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#0275d8]">Swimming Club</span>
            </div>
        </a>

        <div class="flex items-center gap-2">
            <button type="button" data-theme-toggle aria-label="Ganti mode gelap atau terang" aria-pressed="false"
                class="auth-theme-btn inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-[#0b2447] hover:border-[#0275d8] transition">
                <i class="fa-solid fa-moon theme-icon text-xs"></i>
                <span class="theme-label hidden sm:inline">Gelap</span>
            </button>
            <a href="{{ route('beranda') }}"
                class="auth-back-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 hover:text-[#0b2447] hover:border-[#0275d8] transition">
                <span>&larr; Beranda</span>
            </a>
        </div>
    </header>

    {{-- Card Utama Sliding (Login Kiri, Daftar Kanan, Foto Bergeser) --}}
    <main class="w-full max-w-5xl mx-auto my-6">
        <div id="auth-card"
            data-login-url="{{ route('login') }}"
            data-register-url="{{ route('register') }}"
            class="auth-card bg-white rounded-2xl border border-slate-200 shadow-xl grid grid-cols-1 lg:grid-cols-2 lg:min-h-[580px] {{ $startRegister ? 'is-register' : '' }}">

            {{-- SISI KIRI: FORM MASUK --}}
            <div class="auth-form-col auth-login-col p-6 sm:p-10 lg:p-12 flex flex-col justify-center">
                <div class="w-full max-w-sm mx-auto">
                    <div class="mb-6">
                        <p class="text-[11px] font-bold uppercase tracking-widest text-[#0275d8]">Portal Anggota</p>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0b2447] tracking-tight mt-1">Masuk ke Akun</h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1.5">
                            Gunakan email dan kata sandi yang terdaftar.
                        </p>
                    </div>

                    @if ($errors->any() && !$startRegister)
                        <div class="auth-error-box mb-5 p-3.5 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl">
                            <ul class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="login_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                            <input type="email" id="login_email" name="email" value="{{ !$startRegister ? old('email') : '' }}" required
                                placeholder="nama@email.com"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0275d8] focus:ring-2 focus:ring-[#0275d8]/20 transition">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="login_password" class="block text-xs font-semibold text-slate-700">Kata sandi</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#0275d8] hover:underline">
                                        Lupa kata sandi?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <input type="password" id="login_password" name="password" required
                                    placeholder="Masukkan kata sandi"
                                    class="w-full px-3.5 py-2.5 pr-16 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0275d8] focus:ring-2 focus:ring-[#0275d8]/20 transition">
                                <button type="button" onclick="toggleAuthPassword('login_password', this)"
                                    class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-slate-500 hover:text-[#0b2447] transition">
                                    Lihat
                                </button>
                            </div>
                        </div>

                        <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer pt-0.5">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#0275d8] focus:ring-[#0275d8]">
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <button type="submit"
                            class="auth-submit-btn w-full bg-[#0b2447] hover:bg-[#0275d8] text-white font-bold text-sm py-3 rounded-xl transition">
                            Masuk
                        </button>
                    </form>

                    <p class="text-xs text-slate-500 text-center mt-6">
                        Belum punya akun?
                        <a href="{{ route('register') }}" data-auth-switch="register" class="font-bold text-[#0275d8] hover:underline">
                            Daftar di sini
                        </a>
                    </p>
                </div>
            </div>

            {{-- SISI KANAN: FORM DAFTAR --}}
            <div class="auth-form-col auth-register-col p-6 sm:p-10 lg:p-12 flex flex-col justify-center">
                <div class="w-full max-w-sm mx-auto">
                    <div class="mb-5">
                        <p class="text-[11px] font-bold uppercase tracking-widest text-[#0275d8]">Pendaftaran</p>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0b2447] tracking-tight mt-1">Buat Akun Baru</h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1.5">
                            Isi data di bawah untuk bergabung di Tirta Bima.
                        </p>
                    </div>

                    @if ($errors->any() && $startRegister)
                        <div class="auth-error-box mb-4 p-3.5 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl">
                            <ul class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST" class="space-y-3.5">
                        @csrf

                        <div>
                            <label for="reg_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama lengkap</label>
                            <input type="text" id="reg_name" name="name" value="{{ $startRegister ? old('name') : '' }}" required
                                placeholder="Nama lengkap Anda"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0275d8] focus:ring-2 focus:ring-[#0275d8]/20 transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="reg_email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                                <input type="email" id="reg_email" name="email" value="{{ $startRegister ? old('email') : '' }}" required
                                    placeholder="nama@email.com"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0275d8] focus:ring-2 focus:ring-[#0275d8]/20 transition">
                            </div>
                            <div>
                                <label for="reg_phone" class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp</label>
                                <input type="tel" id="reg_phone" name="phone" value="{{ $startRegister ? old('phone') : '' }}" required
                                    placeholder="08xxxxxxxxxx"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0275d8] focus:ring-2 focus:ring-[#0275d8]/20 transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="reg_password" class="block text-xs font-semibold text-slate-700 mb-1">Kata sandi</label>
                                <div class="relative">
                                    <input type="password" id="reg_password" name="password" required
                                        placeholder="Min. 8 karakter"
                                        class="w-full px-3.5 py-2.5 pr-14 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0275d8] focus:ring-2 focus:ring-[#0275d8]/20 transition">
                                    <button type="button" onclick="toggleAuthPassword('reg_password', this)"
                                        class="absolute inset-y-0 right-0 px-3 text-[11px] font-semibold text-slate-500 hover:text-[#0b2447]">
                                        Lihat
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="reg_password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi</label>
                                <div class="relative">
                                    <input type="password" id="reg_password_confirmation" name="password_confirmation" required
                                        placeholder="Ulangi sandi"
                                        class="w-full px-3.5 py-2.5 pr-14 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0275d8] focus:ring-2 focus:ring-[#0275d8]/20 transition">
                                    <button type="button" onclick="toggleAuthPassword('reg_password_confirmation', this)"
                                        class="absolute inset-y-0 right-0 px-3 text-[11px] font-semibold text-slate-500 hover:text-[#0b2447]">
                                        Lihat
                                    </button>
                                </div>
                            </div>
                        </div>

                        <label class="inline-flex items-start gap-2 text-xs text-slate-600 cursor-pointer pt-0.5">
                            <input type="checkbox" name="terms" value="1" required {{ old('terms') ? 'checked' : '' }}
                                class="mt-0.5 rounded border-slate-300 text-[#0275d8] focus:ring-[#0275d8]">
                            <span>Saya menyetujui ketentuan keanggotaan Tirta Bima Swimming Club.</span>
                        </label>

                        <button type="submit"
                            class="auth-submit-btn w-full bg-[#0b2447] hover:bg-[#0275d8] text-white font-bold text-sm py-3 rounded-xl transition">
                            Daftar Akun
                        </button>
                    </form>

                    <p class="text-xs text-slate-500 text-center mt-5">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" data-auth-switch="login" class="font-bold text-[#0275d8] hover:underline">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>

            {{-- PANEL FOTO SLIDING (Kanan saat Login, Kiri saat Daftar) --}}
            <div class="auth-photo-panel hidden lg:flex flex-col justify-between absolute inset-y-0 left-0 w-1/2 z-20 bg-[#0b2447] p-10 text-white overflow-hidden">
                <img src="{{ $fotoKolam }}" alt="Latihan Tirta Bima Swimming Club"
                    class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0b2447]/95 via-[#0b2447]/55 to-[#0b2447]/35"></div>

                <div class="relative flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-widest text-sky-300">Sejak 2018</span>
                    <span class="text-xs text-slate-200">Majalengka</span>
                </div>

                <div class="relative space-y-4">
                    <p id="auth-photo-kicker" class="text-xs font-bold uppercase tracking-widest text-sky-300">Anggota Baru?</p>
                    <h2 id="auth-photo-title" class="text-2xl sm:text-3xl font-extrabold leading-tight">
                        Bergabung dengan Tirta Bima
                    </h2>
                    <p id="auth-photo-desc" class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                        Buat akun terlebih dahulu untuk memilih kelas Learn To Swim, Intermediate, atau Champions.
                    </p>
                    <div class="pt-1">
                        <button type="button" id="auth-photo-switch-btn" data-auth-switch="register"
                            class="px-5 py-2.5 rounded-xl border border-white/50 hover:bg-white hover:text-[#0b2447] text-white text-xs font-bold transition">
                            Daftar Sekarang
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </main>

    {{-- Footer Ringkas --}}
    <footer class="w-full max-w-5xl mx-auto text-center text-[11px] text-slate-400">
        &copy; {{ date('Y') }} Tirta Bima Swimming Club · Kolam Renang Tirta Bima, Majalengka
    </footer>

    <script src="/js/auth.js"></script>
</body>
</html>
