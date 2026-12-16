<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UbahUlasanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return ['tampil' => ['required', 'boolean']];
    }
}
