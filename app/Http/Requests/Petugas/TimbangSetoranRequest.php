<?php

namespace App\Http\Requests\Petugas;

use Illuminate\Foundation\Http\FormRequest;

class TimbangSetoranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPetugas() ?? false;
    }

    public function rules(): array
    {
        return [
            'berat_aktual' => ['required', 'array', 'min:1'],
            'berat_aktual.*' => ['required', 'numeric', 'min:0.01', 'max:10000'],
            'catatan_petugas' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'berat_aktual.*.required' => 'Berat aktual untuk setiap item wajib diisi.',
            'berat_aktual.*.numeric' => 'Berat aktual harus berupa angka.',
            'berat_aktual.*.min' => 'Berat aktual minimal 0,01 kg.',
        ];
    }
}
