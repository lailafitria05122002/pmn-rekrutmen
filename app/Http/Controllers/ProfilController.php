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

        // Data tambahan untuk pelamar
        $additionalData = [];
        if ($user->isPelamar()) {
            $additionalData = [
                'profileComplete' => $user->hasCompleteProfile(),
                'completionPercentage' => $user->getProfileCompletionPercentage(),
                'missingFields' => $user->getMissingProfileFields()
            ];
        }

        return match ($user->role) {
            'admin_hrga' => view('admin.hrga.profilehrga', compact('user', 'profil')),
            'admin_she' => view('admin.she.profilshe', compact('user', 'profil')),
            'admin_maintenance' => view('admin.maintenance.profilemaintenance', compact('user', 'profil')),
            'admin_produksi' => view('admin.produksi.profileproduksi', compact('user', 'profil')),
            default => view('profil', array_merge(compact('user', 'profil'), $additionalData)),
        };
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'dob' => 'nullable|date|before:today',
            'education' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'social' => 'nullable|string|max:255',
            'cv' => 'nullable|file|max:10240',
            'ijazah' => 'nullable|file|max:10240',
            'sertifikat' => 'nullable|file|max:10240',
            'dokumen_tambahan' => 'nullable|file|max:10240',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh user lain.',
            'dob.date' => 'Format tanggal lahir tidak valid.',
            'dob.before' => 'Tanggal lahir harus sebelum hari ini.',
            'cv.max' => 'Ukuran CV maksimal 10MB.',
            'ijazah.max' => 'Ukuran Ijazah maksimal 10MB.',
            'sertifikat.max' => 'Ukuran Sertifikat maksimal 10MB.',
            'dokumen_tambahan.max' => 'Ukuran Dokumen Tambahan maksimal 10MB.',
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

        // Handle file uploads
        $this->handleFileUploads($request, $profil);

        $profil->save();

        // Success message dengan info kelengkapan profil untuk pelamar
        $message = 'Profil berhasil diperbarui.';
        if ($user->isPelamar()) {
            $completionPercentage = $user->getProfileCompletionPercentage();
            if ($completionPercentage == 100) {
                $message .= ' Profil Anda sudah lengkap dan siap untuk melamar lowongan!';
            } else {
                $message .= " Profil Anda {$completionPercentage}% lengkap.";
            }
        }

        return redirect('/profil')->with('success', $message);
    }

    private function handleFileUploads(Request $request, Profil $profil)
    {
        // Buat folder uploads kalau belum ada
        $uploadPath = public_path('uploads');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Handle file uploads dengan validasi manual
        foreach (['cv', 'ijazah', 'sertifikat', 'dokumen_tambahan'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                
                // Skip jika file tidak valid
                if (!$file->isValid()) {
                    continue;
                }

                // Validasi ekstensi file
                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
                $fileExtension = strtolower($file->getClientOriginalExtension());
                
                if (!in_array($fileExtension, $allowedExtensions)) {
                    continue;
                }

                // Hapus file lama jika ada
                if ($profil->$field && file_exists(public_path('uploads/' . $profil->$field))) {
                    unlink(public_path('uploads/' . $profil->$field));
                }

                // Generate nama file yang aman - gunakan user_id dari profil
                $filename = $field . '_' . $profil->user_id . '_' . time() . '.' . $fileExtension;
                
                try {
                    $file->move($uploadPath, $filename);
                    $profil->$field = $filename;
                } catch (\Exception $e) {
                    // Skip jika gagal upload
                    continue;
                }
            }
        }
    }
}