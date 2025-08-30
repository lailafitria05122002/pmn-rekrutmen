<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiBerkasShStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin_she';
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:diterima,ditolak',
            'catatan' => 'nullable|string|max:500'
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status verifikasi wajib diisi.',
            'status.in' => 'Status verifikasi hanya boleh diterima atau ditolak.',
            'catatan.string' => 'Catatan harus berupa teks.',
            'catatan.max' => 'Catatan maksimal 500 karakter.'
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'Status Verifikasi',
            'catatan' => 'Catatan Admin'
        ];
    }
}