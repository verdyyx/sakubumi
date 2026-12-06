<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TolakSetoranRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user ? ($user->isAdmin() || $user->isPetugas()) : false;
    }

    public function rules(): array
    {
        return [
            'alasan_penolakan' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }
}
