<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GenerateScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        return [
            'studio_id'  => ['required', 'integer', 'exists:studios,id'],
            'date'       => ['required', 'date', 'after_or_equal:today'],
            'start_hour' => ['required', 'integer', 'min:0', 'max:22'],
            'end_hour'   => ['required', 'integer', 'gt:start_hour', 'max:23'],
            'price'      => ['nullable', 'numeric', 'min:0'],
            'status'     => ['required', 'in:available,maintenance'],
        ];
    }

    public function messages(): array
    {
        return [
            'studio_id.required'   => 'Studio wajib dipilih.',
            'studio_id.exists'     => 'Studio tidak ditemukan.',
            'date.required'        => 'Tanggal wajib diisi.',
            'date.date'            => 'Format tanggal tidak valid.',
            'date.after_or_equal'  => 'Tanggal minimal hari ini.',
            'start_hour.required'  => 'Jam mulai wajib dipilih.',
            'end_hour.required'    => 'Jam selesai wajib dipilih.',
            'end_hour.gt'          => 'Jam selesai harus lebih besar dari jam mulai.',
            'price.numeric'        => 'Harga slot harus berupa angka.',
            'price.min'            => 'Harga slot tidak boleh negatif.',
            'status.required'      => 'Status awal slot wajib dipilih.',
            'status.in'            => 'Status slot harus available atau maintenance.',
        ];
    }
}
