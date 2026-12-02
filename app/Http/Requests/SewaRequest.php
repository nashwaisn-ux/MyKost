<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SewaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // dijaga middleware role:admin
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'penghuni'),
                Rule::unique('sewas', 'user_id')->where('status', 'aktif'),
            ],
            'kamar_id' => [
                'required',
                Rule::exists('kamars', 'id')->where('status', 'kosong'),
            ],
            'tanggal_masuk' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.unique'  => 'Penghuni ini masih punya sewa aktif.',
            'user_id.exists'  => 'Penghuni tidak valid.',
            'kamar_id.exists' => 'Kamar tidak tersedia (harus berstatus kosong).',
        ];
    }
}