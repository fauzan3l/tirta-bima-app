<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Menampilkan halaman Blade (tanpa cache browser agar token CSRF selalu segar)
    public function showLoginForm()
    {
        return response()
            ->view('login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function showRegisterForm()
    {
        return response()
            ->view('register')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    // 1. Logika Register (Insert ke Database)
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms'    => ['accepted'],
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'phone.required'    => 'No. HP / WhatsApp wajib diisi.',
            'phone.min'         => 'No. HP / WhatsApp minimal 9 digit.',
            'phone.regex'       => 'Format No. HP / WhatsApp tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal 8 karakter.',
            'password.confirmed'=> 'Konfirmasi kata sandi tidak cocok.',
            'terms.accepted'    => 'Anda harus menyetujui Syarat & Ketentuan.',
        ]);

        // Menyimpan data ke tabel users (otomatis sebagai atlet/murid + QR token)
        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'phone'             => trim($validated['phone']),
            'password'          => Hash::make($validated['password']),
            'role'              => 'murid',
            'kelompok'          => 'Learn To Swim',
            'barcode_token'     => 'TB-M-' . strtoupper(Str::random(6)),
            'terms_accepted_at' => now(),
        ]);

        // Otomatis login setelah registrasi berhasil
        Auth::login($user);

        return redirect()->intended('/dashboard');
    }

    // 2. Logika Login (Verifikasi data ke Database)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        // Pengecekan data email dan hash password ke tabel users
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ])->onlyInput('email');
    }

    // 3. Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}