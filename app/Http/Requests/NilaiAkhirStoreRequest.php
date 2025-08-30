<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NilaiAkhirStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin_hrga', 'admin_she']);
    }

    public function rules(): array
    {
        return [
            'lamaran_id' => 'required|exists:lamarans,id',
            'nilai_akhir' => 'required|numeric|min:0|max:100',
            'ket_interview' => 'nullable|string|max:1000'
        ];
    }

    public function messages(): array
    {
        return [
            'lamaran_id.required' => 'ID Lamaran wajib diisi.',
            'lamaran_id.exists' => 'Lamaran tidak ditemukan.',
            'nilai_akhir.required' => 'Nilai interview wajib diisi.',
            'nilai_akhir.numeric' => 'Nilai interview harus berupa angka.',
            'nilai_akhir.min' => 'Nilai interview minimal 0.',
            'nilai_akhir.max' => 'Nilai interview maksimal 100.',
            'ket_interview.string' => 'Keterangan harus berupa teks.',
            'ket_interview.max' => 'Keterangan maksimal 1000 karakter.'
        ];
    }
}