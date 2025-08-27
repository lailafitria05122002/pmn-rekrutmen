<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  ...$roles
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Cek apakah user memiliki role yang diizinkan
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Jika akses ditolak, redirect ke dashboard sesuai role
        $redirectRoute = match ($user->role) {
            'admin_hrga' => 'admin.hrga.dashboard',
            'admin_she' => 'admin.she.dashboard',
            'admin_maintenance' => 'admin.maintenance.dashboard',
            'admin_produksi' => 'admin.produksi.dashboard',
            default => 'pelamar.dashboard',
        };

        return redirect()->route($redirectRoute)->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
    }
}