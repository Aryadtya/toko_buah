<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimpanKeranjangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['buah_id' => ['required', 'integer', 'exists:buah,id'], 'jumlah' => ['required', 'integer', 'min:1']];
    }
}
