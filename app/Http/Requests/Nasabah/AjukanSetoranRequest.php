<?php

namespace App\Http\Requests\Nasabah;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AjukanSetoranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isNasabah() ?? false;
    }

    public function rules(): array
    {
        return [
            'catatan_nasabah' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.kategori_sampah_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('kategori_sampah', 'id')->where('is_aktif', true),
            ],
            'items.*.berat_perkiraan' => ['required', 'numeric', 'min:0.01', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Pilih minimal satu jenis sampah yang akan disetor.',
            'items.*.kategori_sampah_id.required' => 'Jenis sampah wajib dipilih.',
            'items.*.kategori_sampah_id.distinct' => 'Jenis sampah yang sama tidak boleh dipilih dua kali dalam satu setoran.',
            'items.*.kategori_sampah_id.exists' => 'Kategori sampah tidak tersedia atau sedang nonaktif.',
            'items.*.berat_perkiraan.required' => 'Perkiraan berat wajib diisi.',
            'items.*.berat_perkiraan.min' => 'Perkiraan berat minimal 0,01 kg.',
        ];
    }
}
