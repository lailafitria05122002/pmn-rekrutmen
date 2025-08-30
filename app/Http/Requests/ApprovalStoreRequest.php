<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin_hrga', 'admin_she']);
    }

    public function rules(): array
    {
        return [
            'keputusan' => 'required|in:diterima,ditolak',
            'alasan' => 'required_if:keputusan,ditolak|nullable|string|max:1000',
            'tgl_checkin' => 'required_if:keputusan,diterima|nullable|date|after:today'
            
        ];
    }

    public function messages(): array
    {
        return [
            'keputusan.required' => 'Keputusan approval wajib dipilih.',
            'keputusan.in' => 'Keputusan hanya boleh diterima atau ditolak.',
            
            'alasan.required_if' => 'Alasan penolakan wajib diisi jika keputusan ditolak.',
            'alasan.string' => 'Alasan harus berupa teks.',
            'alasan.max' => 'Alasan maksimal 1000 karakter.',

            'tgl_checkin.required_if' => 'Tanggal masuk kerja wajib diisi jika pelamar diterima.',
            'tgl_checkin.date' => 'Format tanggal masuk kerja tidak valid.',
            'tgl_checkin.after' => 'Tanggal masuk kerja harus setelah hari ini.'
        ];
    }

    public function attributes(): array
    {
        return [
            'keputusan' => 'Keputusan Approval',
            'alasan' => 'Alasan Penolakan',
            'tgl_checkin' => 'Tanggal Masuk Kerja'
        ];
    }
}