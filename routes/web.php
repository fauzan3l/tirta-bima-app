<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Models\User;
use App\Models\Event;
use App\Models\Berita;
use Carbon\Carbon;

Route::get('/', function () {
    return redirect()->route('beranda');
});

Route::get('/beranda', function () {
    $stats = [
        'atlet' => 0,
        'pelatih' => 0,
        'event' => 0,
    ];
    $nextEvent = null;
    $upcomingEvents = collect();
    $beritas = collect();

    try {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $stats = [
            'atlet' => User::where('role', 'murid')->count(),
            'pelatih' => User::where('role', 'pelatih')->count(),
            'event' => Event::count(),
        ];

        $upcomingEvents = Event::whereDate('tanggal_mulai', '>=', $today)
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->take(3)
            ->get();

        $nextEvent = $upcomingEvents->first()
            ?? Event::orderByDesc('tanggal_mulai')->orderByDesc('id')->first();

        $beritas = Berita::orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(4)
            ->get();
    } catch (\Throwable $e) {
        // Fallback aman jika database belum tersedia atau belum dimigrasi
    }

    return view('Beranda.beranda', compact('stats', 'nextEvent', 'upcomingEvents', 'beritas'));
})->name('beranda');

Route::get('/beranda/tentang', function () {
    return view('Beranda.tentang');
})->name('beranda.tentang');

Route::get('/beranda/kontak', function () {
    return view('Beranda.kontak');
})->name('beranda.kontak');

Route::get('/beranda/program', function () {
    return view('Beranda.program');
})->name('beranda.program');

Route::get('/beranda/pelatih', function () {
    $coaches = collect();
    try {
        $coaches = User::where('role', 'pelatih')->orderBy('name')->get();
    } catch (\Throwable $e) {
        // Fallback aman
    }

    return view('Beranda.pelatih', compact('coaches'));
})->name('beranda.pelatih');

Route::get('/beranda/prestasi', function () {
    return view('Beranda.prestasi');
})->name('beranda.prestasi');

Route::get('/beranda/event', function () {
    $upcomingEvents = collect();
    $pastEvents = collect();

    try {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $upcomingEvents = Event::whereDate('tanggal_mulai', '>=', $today)
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->get();

        $pastEvents = Event::whereDate('tanggal_mulai', '<', $today)
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->get();
    } catch (\Throwable $e) {
        // Fallback aman
    }

    return view('Beranda.event', compact('upcomingEvents', 'pastEvents'));
})->name('beranda.event');

Route::get('/beranda/berita', function () {
    $beritas = collect();
    try {
        $beritas = Berita::orderByDesc('tanggal')->orderByDesc('id')->get();
    } catch (\Throwable $e) {
        // Fallback aman
    }

    return view('Beranda.berita', compact('beritas'));
})->name('beranda.berita');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Endpoint Admin
    Route::post('/admin/store-user', [AdminController::class, 'storeUser'])->name('admin.storeUser');
    Route::put('/admin/user/{id}', [AdminController::class, 'updateUser'])->name('admin.updateUser');
    Route::delete('/admin/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.deleteUser');
    Route::post('/admin/scan-attendance', [AdminController::class, 'scanAttendance'])->name('admin.scanAttendance');
    Route::post('/admin/manual-attendance', [AdminController::class, 'manualAttendance'])->name('admin.manualAttendance');

    // Endpoint Pelatih (Data Atlet)
    Route::post('/pelatih/store-data-atlet', [DashboardController::class, 'storeDataAtlet'])->name('pelatih.storeDataAtlet');
    Route::get('/pelatih/export-data-atlet', [DashboardController::class, 'exportDataAtlet'])->name('pelatih.exportDataAtlet');
    Route::delete('/pelatih/data-atlet/{id}', [DashboardController::class, 'deleteDataAtlet'])->name('pelatih.deleteDataAtlet');

    // Endpoint Pelatih & Admin (Program Latihan, Best Time, Event & Berita)
    Route::post('/pelatih/store-program', [DashboardController::class, 'storeProgram'])->name('pelatih.storeProgram');
    Route::get('/pelatih/program/{id}/download', [DashboardController::class, 'downloadProgram'])->name('pelatih.downloadProgram');
    Route::delete('/pelatih/program/{id}', [DashboardController::class, 'deleteProgram'])->name('pelatih.deleteProgram');

    Route::post('/pelatih/store-best-time', [DashboardController::class, 'storeBestTime'])->name('pelatih.storeBestTime');
    Route::delete('/pelatih/best-time/{id}', [DashboardController::class, 'deleteBestTime'])->name('pelatih.deleteBestTime');

    Route::post('/pelatih/store-event', [DashboardController::class, 'storeEvent'])->name('pelatih.storeEvent');
    Route::delete('/pelatih/event/{id}', [DashboardController::class, 'deleteEvent'])->name('pelatih.deleteEvent');

    Route::post('/pelatih/store-berita', [DashboardController::class, 'storeBerita'])->name('pelatih.storeBerita');
    Route::delete('/pelatih/berita/{id}', [DashboardController::class, 'deleteBerita'])->name('pelatih.deleteBerita');
});