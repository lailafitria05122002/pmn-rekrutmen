<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NilaiAkhirStoreRequest extends FormRequest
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
            'wawancara' => 'required|numeric|min:0|max:100',
            'psikotes' => 'required|numeric|min:0|max:100',
            'medical_checkup' => 'required|numeric|min:0|max:100',
            'referensi' => 'required|numeric|min:0|max:100',
            'keterangan' => 'nullable|string|max:1000'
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
            
            'wawancara.required' => 'Nilai wawancara wajib diisi.',
            'wawancara.numeric' => 'Nilai wawancara harus berupa angka.',
            'wawancara.min' => 'Nilai wawancara minimal 0.',
            'wawancara.max' => 'Nilai wawancara maksimal 100.',
            
            'psikotes.required' => 'Nilai psikotes wajib diisi.',
            'psikotes.numeric' => 'Nilai psikotes harus berupa angka.',
            'psikotes.min' => 'Nilai psikotes minimal 0.',
            'psikotes.max' => 'Nilai psikotes maksimal 100.',
            
            'medical_checkup.required' => 'Nilai medical checkup wajib diisi.',
            'medical_checkup.numeric' => 'Nilai medical checkup harus berupa angka.',
            'medical_checkup.min' => 'Nilai medical checkup minimal 0.',
            'medical_checkup.max' => 'Nilai medical checkup maksimal 100.',
            
            'referensi.required' => 'Nilai referensi wajib diisi.',
            'referensi.numeric' => 'Nilai referensi harus berupa angka.',
            'referensi.min' => 'Nilai referensi minimal 0.',
            'referensi.max' => 'Nilai referensi maksimal 100.',
            
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 1000 karakter.'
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
            'wawancara' => 'Wawancara',
            'psikotes' => 'Psikotes',
            'medical_checkup' => 'Medical Checkup',
            'referensi' => 'Referensi',
            'keterangan' => 'Keterangan'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Pastikan nilai numerik dalam range yang benar
        $numericFields = ['wawancara', 'psikotes', 'medical_checkup', 'referensi'];
        
        foreach ($numericFields as $field) {
            if ($this->has($field)) {
                $value = $this->input($field);
                // Konversi ke float dan batasi range
                $this->merge([
                    $field => max(0, min(100, (float) $value))
                ]);
            }
        }
    }
}