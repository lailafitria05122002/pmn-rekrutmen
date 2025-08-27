<?php

namespace App\Http\Controllers\Admin\Hrga;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Http\Requests\LowRequestStore;
use App\Http\Requests\LowRequestUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class LowControllerAdmHrga extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::latest()->paginate(10);
        return view('admin.hrga.lowongan.V_lowonganAdm', compact('lowongans'));
    }

    public function create()
    {
        return view('admin.hrga.lowongan.Add_low');
    }

    public function store(LowRequestStore $request)
    {
        try {
            $data = $request->validated();
            
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $fotoName = time() . '_' . Str::random(10) . '.' . $foto->getClientOriginalExtension();
                
                $uploadPath = public_path('storage/lowongans');
                if (!File::exists($uploadPath)) {
                    File::makeDirectory($uploadPath, 0777, true);
                }
                
                $foto->move($uploadPath, $fotoName);
                $data['foto'] = $fotoName;
            }

            Lowongan::create($data);

            return redirect()->route('admin.hrga.lowongan.index')
                           ->with('success', 'Lowongan berhasil ditambahkan.');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Lowongan $lowongan)
    {
        return view('admin.hrga.lowongan.Low_detail', compact('lowongan'));
    }

    public function edit(Lowongan $lowongan)
    {
        return view('admin.hrga.lowongan.Update_low', compact('lowongan'));
    }

    public function update(LowRequestUpdate $request, Lowongan $lowongan)
    {
        try {
            $data = $request->validated();
            
            if ($request->hasFile('foto')) {
                if ($lowongan->foto) {
                    $oldFotoPath = public_path('storage/lowongans/' . $lowongan->foto);
                    if (File::exists($oldFotoPath)) {
                        File::delete($oldFotoPath);
                    }
                }
                
                $foto = $request->file('foto');
                $fotoName = time() . '_' . Str::random(10) . '.' . $foto->getClientOriginalExtension();
                
                $uploadPath = public_path('storage/lowongans');
                if (!File::exists($uploadPath)) {
                    File::makeDirectory($uploadPath, 0777, true);
                }
                
                $foto->move($uploadPath, $fotoName);
                $data['foto'] = $fotoName;
            }

            $lowongan->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Lowongan berhasil diperbarui.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Lowongan $lowongan)
    {
        try {
            if ($lowongan->foto) {
                $fotoPath = public_path('storage/lowongans/' . $lowongan->foto);
                if (File::exists($fotoPath)) {
                    File::delete($fotoPath);
                }
            }
            
            $lowongan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Lowongan berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function toggleStatus(Lowongan $lowongan)
    {
        try {
            $lowongan->update([
                'status' => $lowongan->status === 'aktif' ? 'tidak_aktif' : 'aktif'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status lowongan berhasil diubah.',
                'status' => $lowongan->status
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}