<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TanggapanKomplainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(\App\Enums\StatusKomplain::class)],
            'tanggapan' => ['nullable', 'string', 'max:2000', 'required_if:status,selesai,ditolak'],
        ];
    }

}
