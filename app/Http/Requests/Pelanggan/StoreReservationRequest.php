<?php

namespace App\Http\Requests\Pelanggan;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('pelanggan')->check();
    }

    public function rules(): array
    {
        return [
            'studio_id'      => ['required', 'integer', 'exists:studios,id'],
            'date'           => ['required', 'date', 'after_or_equal:today'],
            'duration'       => ['required', 'integer', 'min:1', 'max:8'],
            'schedule_ids'   => ['required', 'array', 'min:1'],
            'schedule_ids.*' => ['required', 'integer', 'distinct', 'exists:studio_schedules,id'],
            'equipment'      => ['nullable', 'array'],
            'equipment.*'    => ['nullable', 'integer', 'min:0', 'max:20'],
            'notes'          => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'studio_id.required'      => 'Silakan pilih studio terlebih dahulu.',
            'studio_id.exists'        => 'Studio yang dipilih tidak ditemukan.',
            'date.required'           => 'Tanggal reservasi wajib diisi.',
            'date.date'               => 'Format tanggal tidak valid.',
            'date.after_or_equal'     => 'Tanggal reservasi minimal hari ini.',
            'duration.required'       => 'Durasi sewa wajib dipilih.',
            'duration.min'            => 'Durasi minimal 1 jam.',
            'duration.max'            => 'Durasi maksimal 8 jam per reservasi.',
            'schedule_ids.required'   => 'Silakan pilih slot jam terlebih dahulu.',
            'schedule_ids.min'        => 'Minimal pilih 1 slot jam.',
            'schedule_ids.*.exists'   => 'Slot jadwal yang dipilih tidak valid.',
            'schedule_ids.*.distinct' => 'Slot jadwal tidak boleh duplikat.',
            'equipment.*.integer'     => 'Jumlah alat harus berupa angka.',
            'equipment.*.min'         => 'Jumlah alat tidak boleh negatif.',
            'notes.max'               => 'Catatan maksimal 500 karakter.',
        ];
    }
}
