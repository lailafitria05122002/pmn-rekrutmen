<?php

namespace App\Http\Controllers\Admin\maintenance;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileStoreHrgaRequest;
use App\Models\ProfilAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class C_profileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $profil = ProfilAdmin::where('user_id', $user->id)->first() ?? new ProfilAdmin();
        
        return view('admin.maintenance.V_Profilemaintenance', compact('user', 'profil'));
    }

    public function store(ProfileStoreHrgaRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $user = Auth::user();
            
            ProfilAdmin::updateOrCreate(
                ['user_id' => $user->id],
                $request->validated()
            );
            
            DB::commit();
            
            return redirect()
                ->route('admin.maintenance.profil')
                ->with('success', 'Profil berhasil disimpan!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan profil: ' . $e->getMessage());
        }
    }

    public function update(ProfileStoreHrgaRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $user = Auth::user();
            
            $profil = ProfilAdmin::where('user_id', $user->id)->first();
            
            if ($profil) {
                $profil->update($request->validated());
            } else {
                ProfilAdmin::create(array_merge(
                    ['user_id' => $user->id],
                    $request->validated()
                ));
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.maintenance.profil')
                ->with('success', 'Profil berhasil diperbarui!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui profil: ' . $e->getMessage());
        }
    }

    public function getProfileData()
    {
        $user = Auth::user();
        $profil = ProfilAdmin::where('user_id', $user->id)->first();
        
        return response()->json([
            'success' => true,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'profil' => $profil ? [
                'address' => $profil->address,
                'phone' => $profil->phone,
                'tanggal_lahir' => $profil->tanggal_lahir ? $profil->tanggal_lahir->format('Y-m-d') : null,
                'sosmed' => $profil->sosmed,
            ] : null
        ]);
    }
}