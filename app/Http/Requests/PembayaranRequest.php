<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi dicek lewat Policy di controller
    }

    public function rules(): array
    {
        return [
            'bukti_transfer' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'tanggal_bayar'  => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.image'    => 'Bukti harus berupa gambar (JPG atau PNG), file lain tidak diterima.',
            'bukti_transfer.mimes'    => 'Bukti harus berupa gambar (JPG atau PNG), file lain tidak diterima.',
            'bukti_transfer.max'      => 'Ukuran bukti maksimal 2 MB.',
        ];
    }
}