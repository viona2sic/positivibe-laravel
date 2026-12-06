<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelanggan\StoreReservationRequest;
use App\Http\Requests\Pelanggan\UploadPaymentProofRequest;
use App\Models\Equipment;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\ReservationEquipment;
use App\Models\ReservationSlot;
use App\Models\Studio;
use App\Models\StudioSchedule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $reservations = Reservation::with(['studio', 'reservationSlots.studioSchedule', 'payments'])
            ->where('user_pelanggan_id', $pelanggan->id)
            ->latest()
            ->paginate(10);

        return view('pelanggan.reservasi.index', compact('reservations'));
    }

    public function create(Request $request): View
    {
        $studios = Studio::where('status', 'active')
            ->orderBy('id', 'asc')
            ->get();

        $selectedStudioId = (int) $request->input('studio', $studios->first()?->id ?? 0);
        $selectedStudio   = $studios->firstWhere('id', $selectedStudioId) ?? $studios->first();

        $selectedDate = $request->input('date', Carbon::tomorrow()->toDateString());
        if (Carbon::parse($selectedDate)->lt(Carbon::today())) {
            $selectedDate = Carbon::today()->toDateString();
        }

        $slots = collect();
        if ($selectedStudio) {
            $slots = $this->getOrGenerateSlots($selectedStudio, $selectedDate);
        }

        $equipments = Equipment::where('is_available', true)
            ->where('stock', '>', 0)
            ->orderBy('name', 'asc')
            ->get();

        return view('pelanggan.reservasi.create', compact(
            'studios',
            'selectedStudio',
            'selectedDate',
            'slots',
            'equipments'
        ));
    }

    public function slots(Request $request): JsonResponse
    {
        $request->validate([
            'studio_id' => ['required', 'integer', 'exists:studios,id'],
            'date'      => ['required', 'date', 'after_or_equal:today'],
        ]);

        $studio = Studio::where('status', 'active')->findOrFail($request->integer('studio_id'));
        $date   = Carbon::parse($request->input('date'))->toDateString();

        $slots = $this->getOrGenerateSlots($studio, $date);

        return response()->json([
            'studio' => [
                'id'          => $studio->id,
                'name'        => $studio->name,
                'hourly_rate' => (float) $studio->hourly_rate,
            ],
            'date'  => $date,
            'slots' => $slots->map(fn ($slot) => [
                'id'         => $slot['id'],
                'start_time' => $slot['start_time'],
                'end_time'   => $slot['end_time'],
                'label'      => $slot['label'],
                'price'      => (float) $slot['price'],
                'available'  => $slot['available'],
                'status'     => $slot['status'],
            ])->values(),
        ]);
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $validated   = $request->validated();
        $studio      = Studio::where('status', 'active')->findOrFail($validated['studio_id']);
        $date        = Carbon::parse($validated['date'])->toDateString();
        $duration    = (int) $validated['duration'];
        $scheduleIds = array_map('intval', $validated['schedule_ids']);

        if (count($scheduleIds) !== $duration) {
            return back()
                ->withInput()
                ->withErrors(['schedule_ids' => "Jumlah slot yang dipilih harus sesuai dengan durasi ({$duration} jam)."]);
        }

        $equipmentInput = $validated['equipment'] ?? [];
        $selectedEquipmentQuantities = [];
        foreach ($equipmentInput as $eqId => $qty) {
            $qtyInt = (int) $qty;
            if ($qtyInt > 0) {
                $selectedEquipmentQuantities[(int) $eqId] = $qtyInt;
            }
        }

        try {
            $reservation = DB::transaction(function () use ($studio, $date, $scheduleIds, $selectedEquipmentQuantities, $validated) {
                // 1. Kunci baris jadwal studio untuk mencegah race condition / double booking
                $schedules = StudioSchedule::whereIn('id', $scheduleIds)
                    ->where('studio_id', $studio->id)
                    ->whereDate('date', $date)
                    ->orderBy('start_time', 'asc')
                    ->lockForUpdate()
                    ->get();

                if ($schedules->count() !== count($scheduleIds)) {
                    throw ValidationException::withMessages([
                        'schedule_ids' => 'Sebagian slot yang dipilih tidak ditemukan untuk studio dan tanggal tersebut.',
                    ]);
                }

                // 2. Pastikan semua slot masih berstatus available & belum ada di reservation_slots
                $unavailable = $schedules->first(fn ($s) => $s->status !== 'available');
                if ($unavailable) {
                    throw ValidationException::withMessages([
                        'schedule_ids' => 'Maaf, salah satu slot yang Anda pilih baru saja terisi. Silakan pilih slot lain.',
                    ]);
                }

                $alreadyBooked = ReservationSlot::whereIn('studio_schedule_id', $scheduleIds)
                    ->lockForUpdate()
                    ->exists();

                if ($alreadyBooked) {
                    throw ValidationException::withMessages([
                        'schedule_ids' => 'Maaf, slot tersebut sudah dipesan oleh pelanggan lain. Silakan pilih slot lain.',
                    ]);
                }

                // 3. Hitung biaya sewa studio
                $studioTotal = (float) $schedules->sum(function ($schedule) use ($studio) {
                    return (float) ($schedule->price ?? $studio->hourly_rate);
                });

                // 4. Validasi & hitung biaya alat tambahan
                $equipmentTotal = 0.0;
                $equipmentItems = [];

                if (! empty($selectedEquipmentQuantities)) {
                    $equipments = Equipment::whereIn('id', array_keys($selectedEquipmentQuantities))
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    foreach ($selectedEquipmentQuantities as $eqId => $qty) {
                        $eq = $equipments->get($eqId);
                        if (! $eq || ! $eq->is_available || $eq->stock < $qty) {
                            $name = $eq?->name ?? 'Alat tambahan';
                            throw ValidationException::withMessages([
                                'equipment' => "Stok {$name} tidak mencukupi atau sedang tidak tersedia.",
                            ]);
                        }

                        $unitPrice       = (float) $eq->rental_price;
                        $subtotal        = $unitPrice * $qty;
                        $equipmentTotal += $subtotal;

                        $equipmentItems[] = [
                            'equipment_id'   => $eq->id,
                            'quantity'       => $qty,
                            'price_per_unit' => $unitPrice,
                            'subtotal'       => $subtotal,
                        ];
                    }
                }

                $totalAmount = $studioTotal + $equipmentTotal;

                // 5. Buat booking_code unik & expires_at (+1 jam)
                $bookingCode = $this->generateUniqueBookingCode();

                $reservation = Reservation::create([
                    'booking_code'      => $bookingCode,
                    'user_pelanggan_id' => Auth::guard('pelanggan')->id(),
                    'studio_id'         => $studio->id,
                    'total_amount'      => $totalAmount,
                    'status'            => 'pending',
                    'notes'             => $validated['notes'] ?? null,
                    'expires_at'        => now()->addHour(),
                ]);

                // 6. Simpan ke reservation_slots & ubah status studio_schedules menjadi booked
                foreach ($schedules as $schedule) {
                    ReservationSlot::create([
                        'reservation_id'     => $reservation->id,
                        'studio_schedule_id' => $schedule->id,
                        'price'              => $schedule->price ?? $studio->hourly_rate,
                    ]);

                    $schedule->update(['status' => 'booked']);
                }

                // 7. Simpan alat tambahan ke reservation_equipment
                foreach ($equipmentItems as $item) {
                    ReservationEquipment::create([
                        'reservation_id' => $reservation->id,
                        'equipment_id'   => $item['equipment_id'],
                        'quantity'       => $item['quantity'],
                        'price_per_unit' => $item['price_per_unit'],
                        'subtotal'       => $item['subtotal'],
                    ]);
                }

                return $reservation;
            });
        } catch (ValidationException $e) {
            return back()->withInput()->withErrors($e->errors());
        }

        return redirect()
            ->route('pelanggan.reservasi.show', $reservation)
            ->with('success', "Reservasi berhasil dibuat dengan kode booking {$reservation->booking_code}. Segera lakukan pembayaran sebelum batas waktu habis.");
    }

    public function show(Reservation $reservation): View
    {
        $pelangganId = Auth::guard('pelanggan')->id();
        abort_if($reservation->user_pelanggan_id !== $pelangganId, 403);

        $reservation->load([
            'studio',
            'reservationSlots.studioSchedule',
            'reservationEquipment.equipment',
            'payments',
        ]);

        return view('pelanggan.reservasi.show', compact('reservation'));
    }

    public function uploadPayment(UploadPaymentProofRequest $request, Reservation $reservation): RedirectResponse
    {
        $pelangganId = Auth::guard('pelanggan')->id();
        abort_if($reservation->user_pelanggan_id !== $pelangganId, 403);

        $displayStatus = $reservation->getDisplayStatus();
        if ($displayStatus['key'] !== 'menunggu_bayar') {
            return back()->with('error', 'Bukti pembayaran hanya dapat diunggah untuk reservasi berstatus Menunggu Bayar.');
        }

        $validated = $request->validated();
        $file      = $request->file('payment_proof');

        $directory = public_path('uploads/payments');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);
        $proofPath = 'uploads/payments/' . $filename;

        Payment::create([
            'reservation_id'  => $reservation->id,
            'payment_code'    => $this->generateUniquePaymentCode(),
            'amount'          => $reservation->total_amount,
            'payment_method'  => $validated['payment_method'],
            'payment_channel' => $validated['payment_channel'] ?? null,
            'payment_status'  => 'pending',
            'payment_proof'   => $proofPath,
            'paid_at'         => now(),
            'notes'           => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('pelanggan.reservasi.show', $reservation)
            ->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi admin.');
    }

    private function generateUniquePaymentCode(): string
    {
        do {
            $code = 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Payment::where('payment_code', $code)->exists());

        return $code;
    }

    private function getOrGenerateSlots(Studio $studio, string $date)
    {
        $existing = StudioSchedule::withExists('reservationSlots')
            ->where('studio_id', $studio->id)
            ->whereDate('date', $date)
            ->orderBy('start_time', 'asc')
            ->get();

        if ($existing->isEmpty() && Carbon::parse($date)->gte(Carbon::today())) {
            for ($hour = 9; $hour < 22; $hour++) {
                StudioSchedule::create([
                    'studio_id'  => $studio->id,
                    'date'       => $date,
                    'start_time' => sprintf('%02d:00:00', $hour),
                    'end_time'   => sprintf('%02d:00:00', $hour + 1),
                    'price'      => $studio->hourly_rate,
                    'status'     => 'available',
                ]);
            }

            $existing = StudioSchedule::withExists('reservationSlots')
                ->where('studio_id', $studio->id)
                ->whereDate('date', $date)
                ->orderBy('start_time', 'asc')
                ->get();
        }

        return $existing->map(function ($schedule) {
            $isAvailable = $schedule->status === 'available' && ! $schedule->reservation_slots_exists;

            return [
                'id'         => $schedule->id,
                'start_time' => substr($schedule->start_time, 0, 5),
                'end_time'   => substr($schedule->end_time, 0, 5),
                'label'      => substr($schedule->start_time, 0, 5) . ' - ' . substr($schedule->end_time, 0, 5),
                'price'      => (float) ($schedule->price ?? 0),
                'available'  => $isAvailable,
                'status'     => $isAvailable ? 'tersedia' : 'terisi',
            ];
        });
    }

    private function generateUniqueBookingCode(): string
    {
        do {
            $code = 'PV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Reservation::where('booking_code', $code)->exists());

        return $code;
    }
}
