<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckProfileComplete
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'pelamar') {
            $user = Auth::user();
            $profil = $user->profil;

            // Cek apakah profil ada dan lengkap
            if (!$profil || !$this->isProfileComplete($profil)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => 'Profil belum lengkap',
                        'message' => 'Silakan lengkapi profil Anda terlebih dahulu sebelum melamar.',
                        'redirect_url' => route('pelamar.profil')
                    ], 400);
                }

                return redirect()->route('pelamar.profil')
                    ->with('warning', 'Silakan lengkapi profil Anda terlebih dahulu sebelum melamar lowongan.');
            }
        }

        return $next($request);
    }

    /**
     * Check if profile is complete
     */
    private function isProfileComplete($profil): bool
    {
        if (!$profil) {
            return false;
        }

        // Required fields yang harus diisi
        $requiredFields = [
            'dob',
            'education', 
            'address',
            'phone'
        ];

        // Cek field wajib
        foreach ($requiredFields as $field) {
            if (empty($profil->$field)) {
                return false;
            }
        }

        // Cek minimal ada CV
        if (empty($profil->cv)) {
            return false;
        }

        return true;
    }
}