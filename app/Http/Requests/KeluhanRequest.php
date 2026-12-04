<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KeluhanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role:penghuni
    }

    public function rules(): array
    {
        return [
            'judul'     => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'foto'      => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.required' => 'Foto keluhan wajib diunggah.',
            'foto.image'    => 'Foto harus berupa gambar (JPG atau PNG), file lain tidak diterima.',
            'foto.mimes'    => 'Foto harus berupa gambar (JPG atau PNG), file lain tidak diterima.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}