<?php

namespace App\Http\Requests;

use App\Models\Kamar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware role:admin
    }

    public function rules(): array
    {
        return [
            'nomor'     => [
                'required',
                'string',
                'max:10',
                Rule::unique('kamars', 'nomor')->ignore($this->route('kamar'))
            ],
            'tipe'      => ['required', 'string', 'max:50'],
            'harga'     => ['required', 'integer', 'min:0'],
            'fasilitas' => ['nullable', 'string'],
            'status'    => ['required', Rule::in(Kamar::STATUS)],
            'foto' => [
                $this->route('kamar') ? 'nullable' : 'required',
                'image',
                'max:2048',
            ],
        ];
    }
}
