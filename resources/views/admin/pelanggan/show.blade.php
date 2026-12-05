@extends('layouts.admin.app')

@section('title', 'Detail Pelanggan: ' . $pelanggan->name . ' – Admin PositiVibe')

@section('content')
  <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
    <div>
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">{{ $pelanggan->name }}</h2>
      <p class="mb-0 text-sm text-muted">Informasi profil dan riwayat reservasi pelanggan PositiVibe Studio.</p>
    </div>
    <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-neutral">
      &larr; Kembali ke Daftar Pelanggan
    </a>
  </div>

  <!-- Profil & Ringkasan -->
  <div class="grid gap-4 lg:grid-cols-3 mb-6">
    <div class="card lg:col-span-2">
      <div class="card-body">
        <div class="flex items-center justify-between mb-4">
          <h3 class="card-title mb-0">Profil Pelanggan</h3>
          @if ($pelanggan->is_active)
            <span class="inline-flex items-center rounded-full bg-green-50 border border-green-200 px-3 py-1 text-xs font-medium text-green-700">
              Akun Aktif
            </span>
          @else
            <span class="inline-flex items-center rounded-full bg-red-50 border border-red-200 px-3 py-1 text-xs font-medium text-red-700">
              Akun Nonaktif
            </span>
          @endif
        </div>

        <div class="grid gap-4 sm:grid-cols-2 text-sm">
          <div>
            <p class="text-xs text-muted mb-1">Nama Lengkap</p>
            <p class="font-semibold text-default mb-0">{{ $pelanggan->name }}</p>
          </div>
          <div>
            <p class="text-xs text-muted mb-1">Email</p>
            <p class="font-semibold text-default mb-0">{{ $pelanggan->email }}</p>
          </div>
          <div>
            <p class="text-xs text-muted mb-1">Nomor Telepon / WhatsApp</p>
            <p class="font-semibold text-default mb-0">{{ $pelanggan->phone ?? '-' }}</p>
          </div>
          <div>
            <p class="text-xs text-muted mb-1">Tanggal Bergabung</p>
            <p class="font-semibold text-default mb-0">{{ $pelanggan->created_at?->format('d F Y, H:i') ?? '-' }}</p>
          </div>
          <div class="sm:col-span-2">
            <p class="text-xs text-muted mb-1">Alamat</p>
            <p class="text-default mb-0">{{ $pelanggan->address ?? '-' }}</p>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body justify-between">
        <div>
          <h3 class="card-title mb-1">Ringkasan Aktivitas</h3>
          <p class="card-subtitle mb-5">Statistik transaksi pelanggan</p>
        </div>

        <div class="flex flex-col gap-4">
          <div class="rounded-lg bg-[#f9f9f9] p-4 border border-[#ececec]">
            <p class="text-xs text-muted mb-1">Total Reservasi</p>
            <p class="text-2xl font-bold text-default mb-0">{{ $pelanggan->reservations_count }}</p>
          </div>
          <div class="rounded-lg bg-[#efecf4] p-4">
            <p class="text-xs text-[#775da6] mb-1">Total Pembayaran Lunas</p>
            <p class="text-2xl font-bold text-[#3d2f57] mb-0">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Riwayat Reservasi Pelanggan -->
  <div class="card">
    <div class="card-body">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="card-title mb-0">Riwayat Reservasi</h3>
          <p class="card-subtitle mb-0">Seluruh pesanan studio yang pernah dibuat oleh pelanggan ini.</p>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="table table-striped-odd whitespace-nowrap">
          <thead>
            <tr>
              <th>Kode Booking</th>
              <th>Studio</th>
              <th>Jadwal Slot</th>
              <th>Total</th>
              <th>Status</th>
              <th>Check-in</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($reservations as $reservation)
              @php
                $slots = $reservation->reservationSlots->sortBy(fn($s) => $s->studioSchedule?->start_time);
                $firstSchedule = $slots->first()?->studioSchedule;
                $lastSchedule  = $slots->last()?->studioSchedule;
              @endphp
              <tr>
                <td class="font-semibold text-default">{{ $reservation->booking_code }}</td>
                <td>{{ $reservation->studio?->name ?? '-' }}</td>
                <td>
                  @if ($firstSchedule && $lastSchedule)
                    <div class="font-medium text-default">{{ $firstSchedule->date?->format('d M Y') }}</div>
                    <div class="text-xs text-muted">{{ substr($firstSchedule->start_time, 0, 5) }} - {{ substr($lastSchedule->end_time, 0, 5) }} WIB</div>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td class="font-semibold text-default">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
                <td>
                  <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                    {{ strtoupper(str_replace('_', ' ', $reservation->status)) }}
                  </span>
                </td>
                <td>
                  @if ($reservation->checked_in_at)
                    <span class="text-xs font-medium text-green-700">{{ $reservation->checked_in_at->format('d M Y H:i') }}</span>
                  @else
                    <span class="text-xs text-muted">-</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-8 text-muted">
                  Pelanggan ini belum memiliki riwayat reservasi.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($reservations->hasPages())
        <div class="mt-4 pt-4 border-t border-[#ececec]">
          {{ $reservations->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
