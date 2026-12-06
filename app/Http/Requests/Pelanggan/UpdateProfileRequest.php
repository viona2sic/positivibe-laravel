<?php

namespace App\Http\Requests\Pelanggan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('pelanggan')->check();
    }

    public function rules(): array
    {
        $pelangganId = auth('pelanggan')->id();

        return [
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('users_pelanggan', 'email')->ignore($pelangganId)],
            'phone'     => ['nullable', 'string', 'max:20'],
            'address'   => ['nullable', 'string', 'max:500'],
            'band_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'name.max'       => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Alamat email sudah digunakan akun lain.',
            'phone.max'      => 'Nomor telepon maksimal 20 karakter.',
            'address.max'    => 'Alamat maksimal 500 karakter.',
            'band_name.max'  => 'Nama band maksimal 255 karakter.',
        ];
    }
}
