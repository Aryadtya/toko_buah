<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlamatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ! $this->route('alamat') || $this->route('alamat')->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'penerima' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'alamat_lengkap' => ['required', 'string', 'max:1000'],
            'kota' => ['required', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'is_utama' => ['boolean'],
        ];
    }

}
