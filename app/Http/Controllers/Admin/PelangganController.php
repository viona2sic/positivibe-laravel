<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\UserPelanggan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');

        $pelanggans = UserPelanggan::withCount('reservations')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggans', 'search', 'status'));
    }

    public function show(UserPelanggan $pelanggan): View
    {
        $pelanggan->loadCount('reservations');

        $reservations = $pelanggan->reservations()
            ->with(['studio', 'reservationSlots.studioSchedule', 'payments'])
            ->latest()
            ->paginate(10);

        $totalSpent = (float) Payment::whereHas('reservation', function ($q) use ($pelanggan) {
            $q->where('user_pelanggan_id', $pelanggan->id);
        })
            ->where('payment_status', 'paid')
            ->sum('amount');

        return view('admin.pelanggan.show', compact('pelanggan', 'reservations', 'totalSpent'));
    }
}
