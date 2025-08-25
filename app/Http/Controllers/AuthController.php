<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // ✅ Tampilkan form register
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('pelamar.dashboard');
        }
        return view('auth.register');
    }

    // ✅ Proses register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelamar', // default role
            'email_verified_at' => now(), // auto-verifikasi sementara
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pelamar.dashboard');
    }

    // ✅ Tampilkan form login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('pelamar.dashboard');
        }
        return view('auth.login');
    }

    // ✅ Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // ✅ Cek hanya jika memang kolom email_verified_at NULL
            if (is_null($user->email_verified_at)) {
                Auth::logout();
                return back()->with('error', 'Email belum diverifikasi.');
            }

            // ✅ Redirect sesuai role
            return match ($user->role) {
                'admin_hrga' => redirect()->route('admin.hrga.dashboard'),
                'admin_she' => redirect()->route('admin.she.dashboard'),
                'admin_maintenance' => redirect()->route('admin.maintenance.dashboard'),
                'admin_produksi' => redirect()->route('admin.produksi.dashboard'),
                default => redirect()->route('pelamar.dashboard'),
            };
        }

        return back()->with('error', 'Email atau password salah.');
    }

    // ✅ Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}
