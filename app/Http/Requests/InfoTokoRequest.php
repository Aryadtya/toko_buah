<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InfoTokoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'alamat' => ['required', 'string', 'max:255'],
            'jam_buka' => ['nullable', 'string', 'max:100'],
            'whatsapp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'instagram' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9._]+$/'],
            'facebook' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9._\-]+$/'],
            'tiktok' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9._]+$/'],
        ];
    }
}
