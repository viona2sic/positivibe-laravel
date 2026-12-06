<?php

namespace App\Http\Requests\Pelanggan;

use Illuminate\Foundation\Http\FormRequest;

class UploadPaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('pelanggan')->check();
    }

    public function rules(): array
    {
        return [
            'payment_method'  => ['required', 'in:transfer_bank,qris'],
            'payment_channel' => ['nullable', 'string', 'max:50'],
            'payment_proof'   => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes'           => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'       => 'Metode pembayaran harus Transfer Bank atau QRIS.',
            'payment_channel.max'     => 'Channel pembayaran maksimal 50 karakter.',
            'payment_proof.required'  => 'File bukti pembayaran wajib diunggah.',
            'payment_proof.file'      => 'Bukti pembayaran harus berupa file yang valid.',
            'payment_proof.mimes'     => 'Format bukti pembayaran harus JPG, PNG, atau PDF.',
            'payment_proof.max'       => 'Ukuran file bukti pembayaran maksimal 5 MB.',
            'notes.max'               => 'Catatan maksimal 500 karakter.',
        ];
    }
}
