<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProsesPencairanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $wajibCatatan = $this->routeIs('admin.pencairan.tolak');

        return [
            'catatan_admin' => [$wajibCatatan ? 'required' : 'nullable', 'string', 'min:' . ($wajibCatatan ? 5 : 0), 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi agar nasabah mengetahui penyebabnya.',
            'catatan_admin.min' => 'Alasan penolakan minimal 5 karakter.',
        ];
    }
}
