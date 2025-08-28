<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin_hrga';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'lamaran_id' => 'required|exists:lamarans,id',
            'keputusan' => 'required|in:diterima,ditolak',
            'alasan' => 'required_if:keputusan,ditolak|nullable|string|max:1000'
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
            'lamaran_id.required' => 'ID Lamaran wajib diisi.',
            'lamaran_id.exists' => 'Lamaran tidak ditemukan.',
            
            'keputusan.required' => 'Keputusan approval wajib dipilih.',
            'keputusan.in' => 'Keputusan hanya boleh diterima atau ditolak.',
            
            'alasan.required_if' => 'Alasan penolakan wajib diisi jika keputusan ditolak.',
            'alasan.string' => 'Alasan harus berupa teks.',
            'alasan.max' => 'Alasan maksimal 1000 karakter.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'lamaran_id' => 'ID Lamaran',
            'keputusan' => 'Keputusan Approval',
            'alasan' => 'Alasan Penolakan'
        ];
    }
}