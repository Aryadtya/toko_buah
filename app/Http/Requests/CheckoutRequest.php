<?php

namespace App\Http\Requests;

use App\Enums\LayananKurir;
use App\Enums\MetodeBayar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alamat_id' => ['required', 'integer', Rule::exists('alamat', 'id')->where('user_id', $this->user()->id)->whereNull('deleted_at')],
            'layanan' => ['required', Rule::enum(LayananKurir::class)],
            'metode' => ['required', Rule::enum(MetodeBayar::class)],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
