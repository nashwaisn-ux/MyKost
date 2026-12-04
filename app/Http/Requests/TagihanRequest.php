<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // dijaga middleware role:admin
    }

    // input <input type="month"> menghasilkan "2026-12", simpan sebagai tanggal 1
    protected function prepareForValidation(): void
    {
        if (preg_match('/^\d{4}-\d{2}$/', (string) $this->periode)) {
            $this->merge(['periode' => $this->periode . '-01']);
        }
    }

    public function rules(): array
    {
        return [
            'sewa_id' => ['required', Rule::exists('sewas', 'id')->where('status', 'aktif')],
            'periode' => [
                'required', 'date_format:Y-m-d',
                Rule::unique('tagihans', 'periode')->where('sewa_id', $this->sewa_id),
            ],
            'jumlah'      => ['required', 'integer', 'min:0'],
            'jatuh_tempo' => ['required', 'date', 'after_or_equal:periode'],
        ];
    }

    public function messages(): array
    {
        return [
            'sewa_id.exists' => 'Sewa tidak valid atau sudah selesai.',
            'periode.unique' => 'Tagihan untuk periode ini sudah ada.',
            'jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh sebelum periode tagihan.',
        ];
    }
}