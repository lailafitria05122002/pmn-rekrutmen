<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestPengalamanStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin_hrga', 'admin_she', 'admin_produksi']);
    }

    public function rules(): array
    {
        return [
            'lamaran_id' => 'required|exists:lamarans,id',
            'nilai_tespengalaman' => 'required|numeric|min:0|max:100',
            'ket_pengalaman' => 'nullable|string|max:1000'
        ];
    }

    public function messages(): array
    {
        return [
            'lamaran_id.required' => 'ID Lamaran wajib diisi.',
            'lamaran_id.exists' => 'Lamaran tidak ditemukan.',
            'nilai_tespengalaman.required' => 'Nilai tes pengalaman wajib diisi.',
            'nilai_tespengalaman.numeric' => 'Nilai tes pengalaman harus berupa angka.',
            'nilai_tespengalaman.min' => 'Nilai tes pengalaman minimal 0.',
            'nilai_tespengalaman.max' => 'Nilai tes pengalaman maksimal 100.',
            'ket_pengalaman.string' => 'Keterangan harus berupa teks.',
            'ket_pengalaman.max' => 'Keterangan maksimal 1000 karakter.'
        ];
    }
}