<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UbahKeranjangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('keranjang')->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'jumlah' => ['required', 'integer', 'min:1', 'max:'.($this->route('keranjang')->buah->stok ?? 0)],
        ];
    }

    public function messages(): array
    {
        return ['jumlah.max' => 'Jumlah melebihi stok tersedia (maksimal :max).'];
    }
}
