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
            'bukti_transfer' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'tanggal_bayar'  => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.mimes'    => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti_transfer.max'      => 'Ukuran bukti maksimal 2 MB.',
        ];
    }
}