<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ProfilPLMRequestStore extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'dob' => 'required|date|before:today',
            'education' => 'required|string|in:SMA/SMK,D3,S1,S2',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'social' => 'required|string|max:255',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'ijazah' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'dokumen_tambahan' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh user lain.',
            
            'dob.required' => 'Tanggal lahir wajib diisi.',
            'dob.date' => 'Format tanggal lahir tidak valid.',
            'dob.before' => 'Tanggal lahir harus sebelum hari ini.',
            
            'education.required' => 'Pendidikan terakhir wajib dipilih.',
            'education.in' => 'Pilihan pendidikan tidak valid.',
            
            'address.required' => 'Alamat wajib diisi.',
            'address.max' => 'Alamat maksimal 500 karakter.',
            
            'phone.required' => 'Nomor handphone wajib diisi.',
            'phone.max' => 'Nomor handphone maksimal 20 karakter.',
            
            'social.required' => 'Media sosial wajib diisi.',
            'social.max' => 'Media sosial maksimal 255 karakter.',
            
            'cv.required' => 'CV wajib diunggah.',
            'cv.file' => 'CV harus berupa file.',
            'cv.mimes' => 'CV harus berformat PDF, DOC, atau DOCX.',
            'cv.max' => 'Ukuran CV maksimal 10MB.',
            
            'ijazah.required' => 'Ijazah wajib diunggah.',
            'ijazah.file' => 'Ijazah harus berupa file.',
            'ijazah.mimes' => 'Ijazah harus berformat PDF, JPG, JPEG, atau PNG.',
            'ijazah.max' => 'Ukuran Ijazah maksimal 10MB.',
            
            'sertifikat.file' => 'Sertifikat harus berupa file.',
            'sertifikat.mimes' => 'Sertifikat harus berformat PDF, JPG, JPEG, atau PNG.',
            'sertifikat.max' => 'Ukuran Sertifikat maksimal 10MB.',
            
            'dokumen_tambahan.required' => 'Dokumen tambahan wajib diunggah.',
            'dokumen_tambahan.file' => 'Dokumen tambahan harus berupa file.',
            'dokumen_tambahan.mimes' => 'Dokumen tambahan harus berformat PDF, JPG, JPEG, atau PNG.',
            'dokumen_tambahan.max' => 'Ukuran Dokumen Tambahan maksimal 10MB.',
        ];
    }
}