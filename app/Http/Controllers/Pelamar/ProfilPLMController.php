<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfilPLMRequestStore;
use App\Http\Requests\ProfilPLMRequestUpdate;
use App\Models\Profil;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilPLMController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $profil = $user->profil;

        $additionalData = [
            'profileComplete' => $user->hasCompleteProfile(),
            'completionPercentage' => $user->getProfileCompletionPercentage(),
            'missingFields' => $user->getMissingProfileFields()
        ];

        return view('pelamar.profilPLM', array_merge(compact('user', 'profil'), $additionalData));
    }

    public function store(ProfilPLMRequestStore $request)
    {
        $user = Auth::user();

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $profil = Profil::firstOrNew(['user_id' => $user->id]);
        $profil->fill($request->only([
            'dob', 'education', 'address', 'phone', 'social'
        ]));

        $this->handleFileUploads($request, $profil);
        $profil->save();

        $message = $this->generateSuccessMessage($user);

        return redirect()->route('pelamar.profil')->with('success', $message);
    }

    public function update(ProfilPLMRequestUpdate $request)
    {
        $user = Auth::user();

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $profil = Profil::firstOrNew(['user_id' => $user->id]);
        $profil->fill($request->only([
            'dob', 'education', 'address', 'phone', 'social'
        ]));

        $this->handleFileUploads($request, $profil);
        $profil->save();

        $message = $this->generateSuccessMessage($user);

        return redirect()->route('pelamar.profil')->with('success', $message);
    }

    private function handleFileUploads($request, Profil $profil)
    {
        $uploadPath = public_path('uploads');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $fileFields = ['cv', 'ijazah', 'sertifikat', 'dokumen_tambahan'];
        $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                
                if (!$file->isValid()) {
                    continue;
                }

                $fileExtension = strtolower($file->getClientOriginalExtension());
                
                if (!in_array($fileExtension, $allowedExtensions)) {
                    continue;
                }

                if ($profil->$field && file_exists(public_path('uploads/' . $profil->$field))) {
                    unlink(public_path('uploads/' . $profil->$field));
                }

                $filename = $field . '_' . $profil->user_id . '_' . time() . '.' . $fileExtension;
                
                try {
                    $file->move($uploadPath, $filename);
                    $profil->$field = $filename;
                } catch (\Exception $e) {
                    continue;
                }
            }
        }
    }

    private function generateSuccessMessage($user)
    {
        $message = 'Profil berhasil diperbarui.';
        
        if ($user->isPelamar()) {
            $completionPercentage = $user->getProfileCompletionPercentage();
            if ($completionPercentage == 100) {
                $message .= ' Profil Anda sudah lengkap dan siap untuk melamar lowongan!';
            } else {
                $message .= " Profil Anda {$completionPercentage}% lengkap.";
            }
        }

        return $message;
    }
}