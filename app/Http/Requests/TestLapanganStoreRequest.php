<?php
// TestLapanganStoreRequest.php (Simplified)
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestLapanganStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin_hrga';
    }

    public function rules(): array
    {
        return [
            'lamaran_id' => 'required|exists:lamarans,id',
            'nilai_teslapangan' => 'required|numeric|min:0|max:100',
            'ket_lapangan' => 'nullable|string|max:1000'
        ];
    }

    public function messages(): array
    {
        return [
            'lamaran_id.required' => 'ID Lamaran wajib diisi.',
            'lamaran_id.exists' => 'Lamaran tidak ditemukan.',
            'nilai_teslapangan.required' => 'Nilai tes lapangan wajib diisi.',
            'nilai_teslapangan.numeric' => 'Nilai tes lapangan harus berupa angka.',
            'nilai_teslapangan.min' => 'Nilai tes lapangan minimal 0.',
            'nilai_teslapangan.max' => 'Nilai tes lapangan maksimal 100.',
            'ket_lapangan.string' => 'Keterangan harus berupa teks.',
            'ket_lapangan.max' => 'Keterangan maksimal 1000 karakter.'
        ];
    }
}

