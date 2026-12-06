<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class KategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('sakubumi.max_upload_kb', 5120);
        $sedangBuat = $this->isMethod('post');

        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:' . $maxKb],
            'is_aktif' => ['nullable', 'boolean'],
            'hapus_gambar' => ['nullable', 'boolean'],
        ];

        if ($sedangBuat) {
            $rules['harga_per_kg'] = ['required', 'integer', 'min:0', 'max:100000000'];
            $rules['berlaku_mulai'] = ['nullable', 'date'];
        }

        return $rules;
    }
}
