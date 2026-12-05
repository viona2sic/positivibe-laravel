<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifyPaymentRequest;
use App\Models\Announcement;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\UserPelanggan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        // Jadwal reservasi hari ini (berdasarkan tanggal pada studio_schedules)
        $todayReservations = Reservation::with([
            'userPelanggan',
            'studio',
            'checkedInByAdmin',
            'reservationSlots' => function ($query) use ($today) {
                $query->whereHas('studioSchedule', function ($q) use ($today) {
                    $q->whereDate('date', $today);
                })->with('studioSchedule');
            },
        ])
            ->whereHas('reservationSlots.studioSchedule', function ($q) use ($today) {
                $q->whereDate('date', $today);
            })
            ->whereNotIn('status', ['cancelled', 'expired'])
            ->get()
            ->sortBy(function ($reservation) {
                $firstSlot = $reservation->reservationSlots
                    ->sortBy(fn ($slot) => $slot->studioSchedule?->start_time)
                    ->first();

                return $firstSlot?->studioSchedule?->start_time ?? '23:59:59';
            })
            ->values();

        // Pembayaran yang menunggu verifikasi admin
        $pendingPayments = Payment::with(['reservation.userPelanggan', 'reservation.studio'])
            ->where('payment_status', 'pending')
            ->latest()
            ->get();

        // Ringkasan angka harian
        $summary = [
            'today_reservations' => $todayReservations->count(),
            'checked_in_today'   => $todayReservations->whereNotNull('checked_in_at')->count(),
            'pending_payments'   => $pendingPayments->count(),
            'today_revenue'      => (float) Payment::where('payment_status', 'paid')
                ->whereDate('paid_at', $today)
                ->sum('amount'),
            'total_pelanggan'    => UserPelanggan::where('is_active', true)->count(),
            'published_announcements' => Announcement::where('is_published', true)->count(),
        ];

        return view('admin.dashboard', compact('summary', 'todayReservations', 'pendingPayments', 'today'));
    }

    public function checkIn(Reservation $reservation): RedirectResponse
    {
        if (in_array($reservation->status, ['cancelled', 'expired'], true)) {
            return back()->with('error', "Reservasi {$reservation->booking_code} sudah dibatalkan atau kedaluwarsa.");
        }

        if ($reservation->checked_in_at !== null) {
            return back()->with('error', "Reservasi {$reservation->booking_code} sudah melakukan check-in sebelumnya.");
        }

        $reservation->update([
            'checked_in_at' => now(),
            'checked_in_by' => Auth::guard('admin')->id(),
            'status'        => 'checked_in',
        ]);

        return back()->with('success', "Check-in berhasil untuk kode booking {$reservation->booking_code}.");
    }

    public function verifyPayment(VerifyPaymentRequest $request, Payment $payment): RedirectResponse
    {
        if ($payment->payment_status !== 'pending') {
            return back()->with('error', "Pembayaran {$payment->payment_code} sudah diproses sebelumnya.");
        }

        $action = $request->validated('action');
        $notes  = $request->validated('notes');

        DB::transaction(function () use ($payment, $action, $notes) {
            if ($action === 'approve') {
                $payment->update([
                    'payment_status' => 'paid',
                    'paid_at'        => $payment->paid_at ?? now(),
                    'verified_at'    => now(),
                    'verified_by'    => Auth::guard('admin')->id(),
                    'notes'          => $notes ?: $payment->notes,
                ]);

                if ($payment->reservation && in_array($payment->reservation->status, ['pending', 'confirmed'], true)) {
                    $payment->reservation->update(['status' => 'paid']);
                }
            } else {
                $payment->update([
                    'payment_status' => 'failed',
                    'verified_at'    => now(),
                    'verified_by'    => Auth::guard('admin')->id(),
                    'notes'          => $notes ?: $payment->notes,
                ]);
            }
        });

        $message = $action === 'approve'
            ? "Pembayaran {$payment->payment_code} berhasil diverifikasi (Lunas)."
            : "Pembayaran {$payment->payment_code} telah ditolak.";

        return back()->with('success', $message);
    }
}
