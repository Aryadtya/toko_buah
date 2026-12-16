<?php

namespace App\Http\Requests;

use App\Models\MetodePembayaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MetodePembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::in(array_keys(MetodePembayaran::JENIS))],
            'nama' => ['required', 'string', 'max:50'],
            'nomor' => ['required', 'string', 'max:50', 'regex:/^[0-9A-Za-z\-\s]+$/'],
            'atas_nama' => ['required', 'string', 'max:100'],
            'aktif' => ['boolean'],
        ];
    }
}
