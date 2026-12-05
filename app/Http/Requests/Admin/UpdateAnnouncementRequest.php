<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:255'],
            'content'      => ['required', 'string'],
            'target'       => ['required', 'in:all,pelanggan,public'],
            'status'       => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'   => 'Judul pengumuman wajib diisi.',
            'title.max'        => 'Judul pengumuman maksimal 255 karakter.',
            'content.required' => 'Isi pengumuman/agenda wajib diisi.',
            'target.required'  => 'Target audiens wajib dipilih.',
            'target.in'        => 'Target audiens tidak valid.',
            'status.required'  => 'Status publikasi wajib dipilih.',
            'status.in'        => 'Status publikasi harus draft atau terbit.',
            'published_at.date' => 'Format tanggal terbit tidak valid.',
        ];
    }
}
