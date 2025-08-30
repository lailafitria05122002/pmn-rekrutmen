<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Lamaran;

class RekrutmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $lamarans = Lamaran::with(['lowongan', 'user'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('pelamar.rekrutment', compact('lamarans'));
    }
}
?>
