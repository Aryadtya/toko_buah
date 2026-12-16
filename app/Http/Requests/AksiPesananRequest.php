<?php

namespace App\Http\Requests;

use App\Enums\StatusKirim;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AksiPesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'aksi' => ['required', Rule::in(['kirim', 'batal', 'kurir', 'lunas', 'konfirmasi', 'tolak'])],
            'status_kirim' => ['nullable', Rule::enum(StatusKirim::class)],
            'no_referensi' => ['nullable', 'string', 'max:100'],
            'catatan_kurir' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
