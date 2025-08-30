<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileStoreHrgaRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20|regex:/^[\d\-\+\(\)\s]*$/',
            'tanggal_lahir' => 'nullable|date|before:today|after:1950-01-01',
            'sosmed' => 'nullable|string|max:100',
        ];
    }


    public function messages(): array
    {
        return [
            'address.max' => 'Alamat tidak boleh lebih dari 500 karakter.',
            'phone.max' => 'Nomor telepon tidak boleh lebih dari 20 karakter.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa tanggal yang valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'tanggal_lahir.after' => 'Tanggal lahir tidak valid.',
            'sosmed.max' => 'Social media tidak boleh lebih dari 100 karakter.',
        ];
    }


    public function attributes(): array
    {
        return [
            'address' => 'alamat',
            'phone' => 'nomor telepon',
            'tanggal_lahir' => 'tanggal lahir',
            'sosmed' => 'social media',
        ];
    }
}