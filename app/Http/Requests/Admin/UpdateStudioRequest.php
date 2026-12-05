<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'hourly_rate' => ['required', 'numeric', 'min:0'],
            'capacity'    => ['nullable', 'integer', 'min:1', 'max:100'],
            'status'      => ['required', 'in:active,maintenance,inactive'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Nama studio wajib diisi.',
            'name.max'             => 'Nama studio maksimal 255 karakter.',
            'hourly_rate.required' => 'Tarif per jam wajib diisi.',
            'hourly_rate.numeric'  => 'Tarif per jam harus berupa angka.',
            'hourly_rate.min'      => 'Tarif per jam tidak boleh negatif.',
            'capacity.integer'     => 'Kapasitas harus berupa bilangan bulat.',
            'capacity.min'         => 'Kapasitas minimal 1 orang.',
            'status.required'      => 'Status studio wajib dipilih.',
            'status.in'            => 'Status studio tidak valid.',
            'image.image'          => 'File yang diunggah harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max'            => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
