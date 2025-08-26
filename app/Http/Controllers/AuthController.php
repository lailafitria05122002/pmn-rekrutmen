<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\StatusVerifikasiMail;

class AuthController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('pelamar.dashboard');
        }
        return view('auth.register');
    }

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
            'role' => 'pelamar', 
            'email_verified_at' => null, 
        ]);

  
        try {
            Mail::to($user->email)->send(new StatusVerifikasiMail($user));
            
            return redirect('/login')->with('success', 
                'Registrasi berhasil! Kami telah mengirim email verifikasi ke ' . $user->email . '. Silakan cek email Anda dan klik link untuk mengaktifkan akun.'
            );
        } catch (\Exception $e) {

            $user->delete();
            
            return back()->with('error', 
                'Terjadi kesalahan saat mengirim email verifikasi. Silakan coba lagi.'
            )->withInput();
        }
    }

    public function verifyEmail($encodedEmail, $hash)
    {
        $email = base64_decode($encodedEmail);
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'Link verifikasi tidak valid atau sudah kadaluarsa.');
        }

        $expectedHash = md5($user->email . $user->created_at);
        if ($hash !== $expectedHash) {
            return redirect('/login')->with('error', 'Link verifikasi tidak valid.');
        }

        if ($user->email_verified_at) {
            return redirect('/login')->with('info', 
                'Email sudah diverifikasi sebelumnya. Anda dapat login menggunakan email dan password Anda.'
            );
        }

        if ($user->created_at->addHours(48)->isPast()) {
            return redirect('/login')->with('error', 
                'Link verifikasi sudah kadaluarsa. Silakan daftar ulang atau hubungi administrator.'
            );
        }

        $user->email_verified_at = now();
        $user->save();

        return redirect('/login')->with('success', 
            'Selamat! Email Anda berhasil diverifikasi. Akun Anda sudah aktif dan siap digunakan. Silakan login dengan email dan password Anda.'
        );
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('pelamar.dashboard');
        }
        return view('auth.login');
    }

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

            if (is_null($user->email_verified_at)) {
                Auth::logout();
                return back()->with('error', 
                    'Email Anda belum diverifikasi. Silakan cek email dan klik link verifikasi yang telah kami kirim.'
                );
            }

            $welcomeMessage = 'Selamat datang, ' . $user->name . '!';
            
            return match ($user->role) {
                'admin_hrga' => redirect()->route('admin.hrga.dashboard')->with('success', $welcomeMessage),
                'admin_she' => redirect()->route('admin.she.dashboard')->with('success', $welcomeMessage),
                'admin_maintenance' => redirect()->route('admin.maintenance.dashboard')->with('success', $welcomeMessage),
                'admin_produksi' => redirect()->route('admin.produksi.dashboard')->with('success', $welcomeMessage),
                default => redirect()->route('pelamar.dashboard')->with('success', $welcomeMessage),
            };
        }

        return back()->with('error', 'Email atau password yang Anda masukkan salah. Silakan coba lagi.');
    }

    public function resendVerification(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->email_verified_at) {
            return back()->with('info', 'Email sudah diverifikasi. Anda dapat login sekarang.');
        }

        try {
            Mail::to($user->email)->send(new StatusVerifikasiMail($user));
            
            return back()->with('success', 
                'Email verifikasi berhasil dikirim ulang ke ' . $user->email . '. Silakan cek email Anda.'
            );
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email verifikasi. Silakan coba lagi dalam beberapa saat.');
        }
    }

    public function logout(Request $request)
    {
        $userName = Auth::user()->name;
        
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Sampai jumpa, ' . $userName . '! Anda telah berhasil logout.');
    }
}