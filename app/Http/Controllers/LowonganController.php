<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Lowongan;
use App\Models\Lamaran;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::where('is_aktif', true)->latest()->get();
        return view('lowongan', compact('lowongans'));
    }

    public function show($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        return view('detail-lowongan', compact('lowongan'));
    }

    public function apply($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        $userId = Auth::id();

        $sudahAda = Lamaran::where('user_id', $userId)
                           ->where('lowongan_id', $lowongan->id)
                           ->first();

        if ($sudahAda) {
            return redirect()->route('pelamar.lamaran')
                             ->with('warning', 'Kamu sudah melamar pada lowongan ini.');
        }

        Lamaran::create([
            'user_id'     => $userId,
            'lowongan_id' => $lowongan->id,
            'status'      => 'diproses',
        ]);

        return redirect()->route('pelamar.lamaran')
                         ->with('success', 'Lamaran berhasil dikirim.');
    }

    public function adminIndex()
    {
        $lowongans = Lowongan::latest()->get();
        return view('admin.hrga.lowonganhrga', compact('lowongans'));
    }

    public function create()
    {
        return view('admin.hrga.create-lowongan-hrga');
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'judul'       => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'departemen'  => 'required|string|max:100',
            'batas_akhir' => 'required|date',
            'is_aktif'    => 'nullable',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'judul'       => $request->judul,
            'slug'        => Str::slug($request->judul),
            'deskripsi'   => $request->deskripsi,
            'departemen'  => $request->departemen,
            'batas_akhir' => $request->batas_akhir,
            'is_aktif'    => $request->has('is_aktif'),
        ];

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/lowongan', $filename);
            $data['foto'] = $filename;
        }

        Lowongan::create($data);

        return redirect()->route('admin.hrga.lowongan.index')
                         ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function adminShow($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        return view('admin.hrga.detail-lowongan-hrga', compact('lowongan'));
    }

    public function edit($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();
        return view('admin.hrga.edit-lowongan-hrga', compact('lowongan'));
    }

    public function update(Request $request, $slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();

        $request->validate([
            'judul'       => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'departemen'  => 'required|string|max:100',
            'batas_akhir' => 'required|date',
            'is_aktif'    => 'nullable',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'judul'       => $request->judul,
            'slug'        => Str::slug($request->judul),
            'deskripsi'   => $request->deskripsi,
            'departemen'  => $request->departemen,
            'batas_akhir' => $request->batas_akhir,
            'is_aktif'    => $request->has('is_aktif'),
        ];

        if ($request->hasFile('foto')) {
            if ($lowongan->foto && Storage::exists('public/lowongan/' . $lowongan->foto)) {
                Storage::delete('public/lowongan/' . $lowongan->foto);
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/lowongan', $filename);
            $data['foto'] = $filename;
        } else {
            // 🛠️ Tetap gunakan foto lama jika tidak upload foto baru
            $data['foto'] = $lowongan->foto;
        }

        $lowongan->update($data);

        return redirect()->route('admin.hrga.lowongan.edit', $lowongan->slug)
                         ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy($slug)
    {
        $lowongan = Lowongan::where('slug', $slug)->firstOrFail();

        if ($lowongan->foto && Storage::exists('public/lowongan/' . $lowongan->foto)) {
            Storage::delete('public/lowongan/' . $lowongan->foto);
        }

        $lowongan->delete();

        return redirect()->route('admin.hrga.lowongan.index')
                         ->with('success', 'Lowongan berhasil dihapus.');
    }
}
