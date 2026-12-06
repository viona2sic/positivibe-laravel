@extends('layouts.guest.app')

@section('title', 'Riwayat Reservasi – PositiVibe Studio')

@section('content')
<section class="py-11 bg-light-gray" style="min-height: 85vh;">
    <div class="container">

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-6">
            <div>
                <span class="badge text-bg-dark mb-2">Riwayat Transaksi</span>
                <h2 class="fw-bold text-dark mb-1">Riwayat Reservasi Saya</h2>
                <p class="text-muted mb-0">Pantau status pembayaran, detail pesanan, dan unggah bukti bayar Anda.</p>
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

        @if (session('error'))
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 p-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filter Status --}}
        <div class="card border-0 rounded-4 shadow-sm bg-white p-3 mb-5">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('pelanggan.riwayat.index') }}"
                   class="btn btn-sm rounded-pill px-3 fw-semibold {{ $statusFilter === '' ? 'btn-primary text-white' : 'btn-outline-dark' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('pelanggan.riwayat.index', ['status' => 'menunggu_bayar']) }}"
                   class="btn btn-sm rounded-pill px-3 fw-semibold {{ $statusFilter === 'menunggu_bayar' ? 'btn-primary text-white' : 'btn-outline-dark' }}">
                    Menunggu Bayar ({{ $counts['menunggu_bayar'] }})
                </a>
                <a href="{{ route('pelanggan.riwayat.index', ['status' => 'verifikasi']) }}"
                   class="btn btn-sm rounded-pill px-3 fw-semibold {{ $statusFilter === 'verifikasi' ? 'btn-primary text-white' : 'btn-outline-dark' }}">
                    Verifikasi ({{ $counts['verifikasi'] }})
                </a>
                <a href="{{ route('pelanggan.riwayat.index', ['status' => 'lunas']) }}"
                   class="btn btn-sm rounded-pill px-3 fw-semibold {{ $statusFilter === 'lunas' ? 'btn-primary text-white' : 'btn-outline-dark' }}">
                    Lunas ({{ $counts['lunas'] }})
                </a>
                <a href="{{ route('pelanggan.riwayat.index', ['status' => 'kedaluwarsa']) }}"
                   class="btn btn-sm rounded-pill px-3 fw-semibold {{ $statusFilter === 'kedaluwarsa' ? 'btn-primary text-white' : 'btn-outline-dark' }}">
                    Kedaluwarsa ({{ $counts['kedaluwarsa'] }})
                </a>
            </div>
        </div>

        {{-- Tabel Riwayat Reservasi --}}
        <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">Kode Booking</th>
                            <th class="py-3">Studio</th>
                            <th class="py-3">Jadwal Sesi</th>
                            <th class="py-3">Total Biaya</th>
                            <th class="py-3">Status</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservations as $reservation)
                            @php
                                $display = $reservation->getDisplayStatus();
                                $slots   = $reservation->reservationSlots->sortBy(fn($s) => $s->studioSchedule?->start_time);
                                $first   = $slots->first()?->studioSchedule;
                                $last    = $slots->last()?->studioSchedule;
                            @endphp
                            <tr>
                                <td class="px-4">
                                    <div class="fw-bold text-dark">{{ $reservation->booking_code }}</div>
                                    <div class="text-muted fs-8">{{ $reservation->created_at?->format('d M Y, H:i') }}</div>
                                </td>
                                <td>{{ $reservation->studio?->name ?? '-' }}</td>
                                <td>
                                    @if ($first && $last)
                                        <div class="fw-medium text-dark">{{ $first->date?->format('d M Y') }}</div>
                                        <div class="text-muted fs-8">{{ substr($first->start_time, 0, 5) }} - {{ substr($last->end_time, 0, 5) }} WIB</div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="fw-bold text-primary">
                                    Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-1 fs-8 {{ $display['badge'] }}">
                                        {{ $display['label'] }}
                                    </span>
                                    @if ($display['key'] === 'menunggu_bayar' && $reservation->expires_at)
                                        <div class="text-danger fs-8 mt-1">
                                            Batas: {{ $reservation->expires_at->format('H:i') }} WIB
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 text-end">
                                    <a href="{{ route('pelanggan.reservasi.show', $reservation) }}"
                                       class="btn btn-sm {{ $display['key'] === 'menunggu_bayar' ? 'btn-primary text-white' : 'btn-outline-dark' }} rounded-pill px-3">
                                        {{ $display['key'] === 'menunggu_bayar' ? 'Bayar / Detail' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-muted">
                                    Belum ada riwayat reservasi pada kategori ini.
                                    <a href="{{ route('pelanggan.reservasi.create') }}" class="text-primary fw-semibold">Booking studio sekarang</a>.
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
