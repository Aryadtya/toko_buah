<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return ['nama' => ['required', 'string', 'max:100', Rule::unique('kategori', 'nama')->ignore($this->route('kategori'))]];
    }

}
