@extends('layouts.guest.app')

@section('title', 'Reservasi Saya – PositiVibe Studio')

@section('content')
<section class="py-11 bg-light-gray" style="min-height: 80vh;">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-6">
            <div>
                <h2 class="fw-bold text-dark mb-1">Reservasi Saya</h2>
                <p class="text-muted mb-0">Daftar pemesanan studio musik Anda beserta status pembayarannya.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-outline-dark rounded-pill px-4">Dashboard</a>
                <a href="{{ route('pelanggan.reservasi.create') }}" class="btn btn-primary rounded-pill px-4">+ Booking Baru</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4 p-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">Kode Booking</th>
                            <th class="py-3">Studio</th>
                            <th class="py-3">Jadwal</th>
                            <th class="py-3">Total Biaya</th>
                            <th class="py-3">Status</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservations as $reservation)
                            @php
                                $display = $reservation->getDisplayStatus();
                                $slots = $reservation->reservationSlots->sortBy(fn($s) => $s->studioSchedule?->start_time);
                                $first = $slots->first()?->studioSchedule;
                                $last  = $slots->last()?->studioSchedule;
                            @endphp
                            <tr>
                                <td class="px-4 fw-bold text-dark">{{ $reservation->booking_code }}</td>
                                <td>{{ $reservation->studio?->name ?? '-' }}</td>
                                <td>
                                    @if ($first && $last)
                                        <div class="fw-medium text-dark">{{ $first->date?->format('d M Y') }}</div>
                                        <div class="text-muted fs-8">{{ substr($first->start_time, 0, 5) }} - {{ substr($last->end_time, 0, 5) }} WIB</div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="fw-bold text-primary">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-1 fs-8 {{ $display['badge'] }}">
                                        {{ $display['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 text-end">
                                    <a href="{{ route('pelanggan.reservasi.show', $reservation) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-muted">
                                    Anda belum memiliki reservasi. <a href="{{ route('pelanggan.reservasi.create') }}" class="text-primary fw-semibold">Booking sekarang</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($reservations->hasPages())
            <div class="mt-4">
                {{ $reservations->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
