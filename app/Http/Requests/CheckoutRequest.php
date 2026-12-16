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

    /** Daftar pembayaran mengirim satu nilai "bayar": cod, midtrans, atau rek-{id}. */
    protected function prepareForValidation(): void
    {
        $bayar = $this->input('bayar');
        if (! is_string($bayar)) {
            return;
        }

        $this->merge(str_starts_with($bayar, 'rek-')
            ? ['metode' => 'online', 'rekening_id' => substr($bayar, 4)]
            : ['metode' => $bayar === 'midtrans' ? 'online' : $bayar, 'rekening_id' => null]);
    }

    public function rules(): array
    {
        $tanpaMidtrans = ! config('services.midtrans.server_key');

        return [
            'alamat_id' => ['required', 'integer', Rule::exists('alamat', 'id')->where('user_id', $this->user()->id)->whereNull('deleted_at')],
            'layanan' => ['required', Rule::enum(LayananKurir::class)],
            'metode' => ['required', Rule::enum(MetodeBayar::class)],
            'rekening_id' => [
                'nullable', 'integer',
                Rule::requiredIf(fn () => $tanpaMidtrans && $this->has('bayar') && $this->input('metode') === 'online'),
                Rule::exists('metode_pembayaran', 'id')->where('aktif', true),
            ],
            'beli_buah_id' => ['nullable', 'integer', 'exists:buah,id'],
            'beli_jumlah' => ['nullable', 'required_with:beli_buah_id', 'integer', 'min:1', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
