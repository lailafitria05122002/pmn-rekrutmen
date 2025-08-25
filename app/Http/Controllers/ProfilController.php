<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Profil;

class ProfilController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $profil = $user->profil;

        return match ($user->role) {
            'admin_hrga' => view('admin.hrga.profilehrga', compact('user', 'profil')),
            'admin_she' => view('admin.she.profilshe', compact('user', 'profil')),
            'admin_maintenance' => view('admin.maintenance.profilemaintenance', compact('user', 'profil')),
            'admin_produksi' => view('admin.produksi.profileproduksi', compact('user', 'profil')),
            default => view('profil', compact('user', 'profil')),
        };
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'dob' => 'nullable|date',
            'education' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'social' => 'nullable|string|max:255',
            'cv' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'dokumen_tambahan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        // Update data user
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Ambil atau buat profil baru
        $profil = Profil::firstOrNew(['user_id' => $user->id]);
        $profil->dob = $request->dob;
        $profil->education = $request->education;
        $profil->address = $request->address;
        $profil->phone = $request->phone;
        $profil->social = $request->social;

        // Buat folder uploads kalau belum ada
        $uploadPath = public_path('uploads');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Upload file
        foreach (['cv', 'ijazah', 'sertifikat', 'dokumen_tambahan'] as $field) {
            if ($request->hasFile($field)) {
                // Hapus file lama jika ada
                if ($profil->$field && file_exists(public_path('uploads/' . $profil->$field))) {
                    unlink(public_path('uploads/' . $profil->$field));
                }

                $file = $request->file($field);
                $filename = $field . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move($uploadPath, $filename);
                $profil->$field = $filename;
            }
        }

        $profil->save();

        return redirect('/profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
