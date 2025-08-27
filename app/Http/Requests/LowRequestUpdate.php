<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LowRequestUpdate extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'posisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'departement' => 'required|string|max:255',
            'batas_akhir' => 'required|date|after_or_equal:today',
            'status' => 'required|in:aktif,tidak_aktif',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'posisi.required' => 'Posisi harus diisi.',
            'posisi.max' => 'Posisi maksimal 255 karakter.',
            'deskripsi.required' => 'Deskripsi harus diisi.',
            'departement.required' => 'Departement harus diisi.',
            'departement.max' => 'Departement maksimal 255 karakter.',
            'batas_akhir.required' => 'Batas akhir harus diisi.',
            'batas_akhir.date' => 'Batas akhir harus berupa tanggal yang valid.',
            'batas_akhir.after_or_equal' => 'Batas akhir tidak boleh kurang dari hari ini.',
            'status.required' => 'Status harus dipilih.',
            'status.in' => 'Status harus aktif atau tidak aktif.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.'
        ];
    }
}