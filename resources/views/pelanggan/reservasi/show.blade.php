@extends('layouts.guest.app')

@section('title', 'Detail Reservasi ' . $reservation->booking_code . ' – PositiVibe Studio')

@section('content')
<section class="py-11 bg-light-gray" style="min-height: 80vh;">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-6">
            <div>
                <span class="badge text-bg-dark mb-2">{{ strtoupper(str_replace('_', ' ', $reservation->status)) }}</span>
                <h2 class="fw-bold text-dark mb-1">Kode Booking: {{ $reservation->booking_code }}</h2>
                <p class="text-muted mb-0">
                    @if ($reservation->status === 'pending' && $reservation->expires_at)
                        Batas waktu pembayaran hingga: <strong class="text-danger">{{ $reservation->expires_at->format('d M Y, H:i') }} WIB</strong>
                    @else
                        Detail lengkap pemesanan studio Anda.
                    @endif
                </p>
            </div>
            <a href="{{ route('pelanggan.reservasi.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                &larr; Daftar Reservasi
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-5 p-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8 d-flex flex-column gap-4">
                <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                    <h5 class="fw-bold text-dark mb-4">Informasi Studio &amp; Jadwal Slot</h5>
                    <div class="mb-3">
                        <span class="text-muted fs-7">Studio:</span>
                        <div class="fw-bold text-dark fs-5">{{ $reservation->studio?->name ?? '-' }}</div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-2 px-3">Tanggal</th>
                                    <th class="py-2">Jam Slot</th>
                                    <th class="py-2 px-3 text-end">Harga Slot</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservation->reservationSlots as $slot)
                                    <tr>
                                        <td class="px-3">{{ $slot->studioSchedule?->date?->format('d M Y') ?? '-' }}</td>
                                        <td>
                                            @if ($slot->studioSchedule)
                                                {{ substr($slot->studioSchedule->start_time, 0, 5) }} - {{ substr($slot->studioSchedule->end_time, 0, 5) }} WIB
                                            @endif
                                        </td>
                                        <td class="px-3 text-end fw-semibold">Rp {{ number_format($slot->price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($reservation->reservationEquipment->isNotEmpty())
                    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                        <h5 class="fw-bold text-dark mb-4">Alat Tambahan</h5>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-2 px-3">Nama Alat</th>
                                        <th class="py-2">Qty</th>
                                        <th class="py-2">Harga Satuan</th>
                                        <th class="py-2 px-3 text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reservation->reservationEquipment as $item)
                                        <tr>
                                            <td class="px-3">{{ $item->equipment?->name ?? '-' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}</td>
                                            <td class="px-3 text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                    <h5 class="fw-bold text-dark mb-4">Ringkasan Tagihan</h5>
                    <div class="d-flex justify-content-between mb-3 fs-7">
                        <span class="text-muted">Sewa Studio:</span>
                        <span class="fw-semibold">Rp {{ number_format($reservation->reservationSlots->sum('price'), 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom fs-7">
                        <span class="text-muted">Alat Tambahan:</span>
                        <span class="fw-semibold">Rp {{ number_format($reservation->reservationEquipment->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-dark">Total Bayar</span>
                        <span class="fw-bold text-primary fs-4">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</span>
                    </div>
                    @if ($reservation->notes)
                        <div class="mt-3 p-3 rounded-3 bg-light fs-8 text-muted">
                            <strong>Catatan:</strong> {{ $reservation->notes }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
