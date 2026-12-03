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
            'foto'      => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.image' => 'File harus berupa gambar (jpg, png, dll).',
            'foto.max'   => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}