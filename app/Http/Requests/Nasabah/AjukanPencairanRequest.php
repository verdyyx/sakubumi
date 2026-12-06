<?php

namespace App\Http\Requests\Nasabah;

use App\Models\Pencairan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AjukanPencairanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isNasabah() ?? false;
    }

    public function rules(): array
    {
        $minimum = (int) config('sakubumi.minimum_pencairan', 10000);
        $wajibTujuan = in_array($this->input('metode'), [
            Pencairan::METODE_TRANSFER_BANK,
            Pencairan::METODE_E_WALLET,
        ], true);

        return [
            'jumlah' => ['required', 'integer', 'min:' . $minimum, 'max:1000000000'],
            'metode' => [
                'required',
                Rule::in([
                    Pencairan::METODE_TRANSFER_BANK,
                    Pencairan::METODE_E_WALLET,
                    Pencairan::METODE_TUNAI,
                ]),
            ],
            'nama_penyedia' => [$wajibTujuan ? 'required' : 'nullable', 'string', 'max:100'],
            'nomor_tujuan' => [$wajibTujuan ? 'required' : 'nullable', 'string', 'max:100'],
            'atas_nama' => [$wajibTujuan ? 'required' : 'nullable', 'string', 'max:120'],
        ];
    }

    public function messages(): array
    {
        $minimum = number_format((int) config('sakubumi.minimum_pencairan', 10000), 0, ',', '.');

        return [
            'jumlah.min' => 'Nominal pencairan minimal Rp' . $minimum . '.',
            'nama_penyedia.required' => 'Nama bank atau penyedia e-wallet wajib diisi.',
            'nomor_tujuan.required' => 'Nomor rekening atau nomor e-wallet tujuan wajib diisi.',
            'atas_nama.required' => 'Nama pemilik rekening / akun tujuan wajib diisi.',
        ];
    }
}
