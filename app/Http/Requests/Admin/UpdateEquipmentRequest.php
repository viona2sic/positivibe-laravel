<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'category'     => ['required', 'in:guitar,bass,drum,keyboard,microphone,amplifier,accessories,general'],
            'description'  => ['nullable', 'string'],
            'rental_price' => ['required', 'numeric', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0', 'max:1000'],
            'condition'    => ['required', 'in:good,fair,maintenance'],
            'is_available' => ['nullable', 'boolean'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'Nama alat wajib diisi.',
            'name.max'              => 'Nama alat maksimal 255 karakter.',
            'category.required'     => 'Kategori alat wajib dipilih.',
            'category.in'           => 'Kategori alat tidak valid.',
            'rental_price.required' => 'Harga sewa wajib diisi.',
            'rental_price.numeric'  => 'Harga sewa harus berupa angka.',
            'rental_price.min'      => 'Harga sewa tidak boleh negatif.',
            'stock.required'        => 'Stok alat wajib diisi.',
            'stock.integer'         => 'Stok harus berupa bilangan bulat.',
            'stock.min'             => 'Stok minimal 0.',
            'condition.required'    => 'Kondisi alat wajib dipilih.',
            'condition.in'          => 'Kondisi alat tidak valid.',
            'image.image'           => 'File yang diunggah harus berupa gambar.',
            'image.mimes'           => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max'             => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
