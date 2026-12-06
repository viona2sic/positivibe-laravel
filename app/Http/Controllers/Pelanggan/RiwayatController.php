<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(Request $request): View
    {
        $pelangganId = Auth::guard('pelanggan')->id();
        $statusFilter = (string) $request->input('status', '');

        $allReservations = Reservation::with(['studio', 'reservationSlots.studioSchedule', 'payments'])
            ->where('user_pelanggan_id', $pelangganId)
            ->latest()
            ->get();

        $counts = [
            'all'            => $allReservations->count(),
            'menunggu_bayar' => 0,
            'verifikasi'     => 0,
            'lunas'          => 0,
            'kedaluwarsa'    => 0,
        ];

        foreach ($allReservations as $res) {
            $key = $res->getDisplayStatus()['key'];
            if (array_key_exists($key, $counts)) {
                $counts[$key]++;
            }
        }

        $filtered = $statusFilter !== ''
            ? $allReservations->filter(fn ($res) => $res->getDisplayStatus()['key'] === $statusFilter)->values()
            : $allReservations;

        $perPage = 10;
        $page    = max(1, (int) $request->input('page', 1));
        $items   = $filtered->slice(($page - 1) * $perPage, $perPage)->values();

        $reservations = new LengthAwarePaginator(
            $items,
            $filtered->count(),
            $perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('pelanggan.riwayat.index', compact('reservations', 'statusFilter', 'counts'));
    }
}
