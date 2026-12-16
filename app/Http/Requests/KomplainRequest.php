<?php

namespace App\Http\Requests;

use App\Enums\JenisKomplain;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KomplainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('pesanan'));
    }

    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::enum(JenisKomplain::class)],
            'deskripsi' => ['required', 'string', 'min:10', 'max:2000'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
