@extends('layouts.admin.app')

@section('title', 'Dashboard Admin – PositiVibe Studio')

@section('content')
  {{-- Flash Alerts --}}
  @if (session('success'))
    <div class="mb-6 rounded-lg bg-green-50 p-4 border border-green-200 text-green-800 text-sm flex items-center gap-2">
      <svg class="size-5 shrink-0 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @if (session('error'))
    <div class="mb-6 rounded-lg bg-red-50 p-4 border border-red-200 text-red-800 text-sm flex items-center gap-2">
      <svg class="size-5 shrink-0 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
      <span>{{ session('error') }}</span>
    </div>
  @endif

  <!-- Header / Greeting -->
  <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
    <div>
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Halo, {{ Auth::guard('admin')->user()->name ?? 'Admin' }}</h2>
      <p class="mb-0 text-sm text-muted">
        Ringkasan operasional harian PositiVibe Studio — {{ $today->translatedFormat('l, d F Y') }}
      </p>
    </div>
    <div class="flex flex-wrap gap-3">
      <a href="{{ route('admin.studios.index') }}" class="btn btn-outline-neutral flex items-center gap-2">
        {!! $icon('business', 'text-muted', 18) !!} Kelola Studio
      </a>
      <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-neutral flex items-center gap-2">
        {!! $icon('account-box', 'text-muted', 18) !!} Daftar Pelanggan
      </a>
      <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary flex items-center gap-2">
        + Buat Pengumuman
      </a>
    </div>
  </div>

  <!-- Ringkasan Angka Harian -->
  @php
    $checkinRate = $summary['today_reservations'] > 0
        ? (int) round(($summary['checked_in_today'] / $summary['today_reservations']) * 100)
        : 0;
  @endphp
  <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <!-- Card 1: Jadwal Hari Ini -->
    <div class="card">
      <div class="card-body">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="mb-1 text-2xl font-bold text-default">{{ $summary['today_reservations'] }}</p>
            <p class="mb-0 text-xs text-muted">Reservasi Hari Ini</p>
          </div>
          <span style="color: var(--color-primary);">
            {!! $icon('event-note', 'shrink-0', 26) !!}
          </span>
        </div>
        <div class="mt-5 flex items-center gap-3">
          <div class="progress grow" role="progressbar" aria-valuenow="{{ $checkinRate }}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar" style="width: {{ $checkinRate }}%; background-color: var(--color-primary);"></div>
          </div>
          <span class="text-xs text-muted whitespace-nowrap">{{ $summary['checked_in_today'] }}/{{ $summary['today_reservations'] }} check-in</span>
        </div>
      </div>
    </div>

    <!-- Card 2: Sudah Check-in -->
    <div class="card">
      <div class="card-body">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="mb-1 text-2xl font-bold text-default">{{ $summary['checked_in_today'] }}</p>
            <p class="mb-0 text-xs text-muted">Sudah Check-in Hari Ini</p>
          </div>
          <span style="color: var(--color-info);">
            {!! $icon('briefcase-check', 'shrink-0', 26) !!}
          </span>
        </div>
        <div class="mt-5 flex items-center justify-between text-xs text-muted">
          <span>Tingkat kedatangan</span>
          <span class="font-semibold text-default">{{ $checkinRate }}%</span>
        </div>
      </div>
    </div>

    <!-- Card 3: Pembayaran Menunggu Verifikasi -->
    <div class="card">
      <div class="card-body">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="mb-1 text-2xl font-bold text-default">{{ $summary['pending_payments'] }}</p>
            <p class="mb-0 text-xs text-muted">Menunggu Verifikasi Bayar</p>
          </div>
          <span style="color: var(--color-secondary);">
            {!! $icon('account-balance-wallet', 'shrink-0', 26) !!}
          </span>
        </div>
        <div class="mt-5 flex items-center justify-between text-xs">
          <span class="text-muted">Status pending</span>
          @if ($summary['pending_payments'] > 0)
            <a href="#pending-payments" class="font-semibold no-underline" style="color: var(--color-secondary-dark);">Perlu ditinjau &rarr;</a>
          @else
            <span class="text-green-600 font-medium">Semua terverifikasi</span>
          @endif
        </div>
      </div>
    </div>

    <!-- Card 4: Pendapatan Hari Ini -->
    <div class="card">
      <div class="card-body">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="mb-1 text-2xl font-bold text-default">Rp {{ number_format($summary['today_revenue'], 0, ',', '.') }}</p>
            <p class="mb-0 text-xs text-muted">Pendapatan Lunas Hari Ini</p>
          </div>
          <span style="color: var(--color-warning-dark);">
            {!! $icon('trending-up', 'shrink-0', 26) !!}
          </span>
        </div>
        <div class="mt-5 flex items-center justify-between text-xs text-muted">
          <span>Pelanggan aktif: <strong class="text-default">{{ $summary['total_pelanggan'] }}</strong></span>
          <span>Terbit: <strong class="text-default">{{ $summary['published_announcements'] }}</strong> info</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Jadwal Hari Ini & Tombol Check-in -->
  <div class="mt-6 card">
    <div class="card-body">
      <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <div>
          <h3 class="card-title mb-0">Jadwal Studio Hari Ini</h3>
          <p class="card-subtitle mb-0">Daftar reservasi yang dijadwalkan hari ini beserta status check-in pelanggan.</p>
        </div>
        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium bg-[#efecf4] text-[#775da6]">
          {{ $todayReservations->count() }} Jadwal
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="table table-striped-odd whitespace-nowrap">
          <thead>
            <tr>
              <th>Kode Booking</th>
              <th>Pelanggan</th>
              <th>Studio</th>
              <th>Jam Sesi</th>
              <th>Status</th>
              <th>Check-in</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($todayReservations as $reservation)
              @php
                $slots = $reservation->reservationSlots->sortBy(fn($s) => $s->studioSchedule?->start_time);
                $firstSlot = $slots->first()?->studioSchedule;
                $lastSlot  = $slots->last()?->studioSchedule;
                $timeRange = ($firstSlot && $lastSlot)
                    ? substr($firstSlot->start_time, 0, 5) . ' - ' . substr($lastSlot->end_time, 0, 5) . ' WIB'
                    : '-';
              @endphp
              <tr>
                <td class="font-semibold text-default">{{ $reservation->booking_code }}</td>
                <td>
                  @if ($reservation->userPelanggan)
                    <a href="{{ route('admin.pelanggan.show', $reservation->userPelanggan) }}" class="font-medium text-default hover:underline no-underline">
                      {{ $reservation->userPelanggan->name }}
                    </a>
                    <div class="text-xs text-muted">{{ $reservation->userPelanggan->phone ?? $reservation->userPelanggan->email }}</div>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>{{ $reservation->studio?->name ?? '-' }}</td>
                <td class="font-medium text-default">{{ $timeRange }}</td>
                <td>
                  @php
                    $statusClasses = match($reservation->status) {
                        'paid', 'confirmed' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'checked_in'        => 'bg-green-50 text-green-700 border-green-200',
                        'completed'         => 'bg-gray-100 text-gray-700 border-gray-200',
                        default             => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                  @endphp
                  <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $statusClasses }}">
                    {{ strtoupper(str_replace('_', ' ', $reservation->status)) }}
                  </span>
                </td>
                <td>
                  @if ($reservation->checked_in_at)
                    <span class="text-xs font-medium text-green-700">
                      {{ $reservation->checked_in_at->format('H:i') }} WIB
                    </span>
                    @if ($reservation->checkedInByAdmin)
                      <div class="text-[11px] text-muted">oleh {{ $reservation->checkedInByAdmin->name }}</div>
                    @endif
                  @else
                    <span class="text-xs text-muted">Belum check-in</span>
                  @endif
                </td>
                <td class="text-end">
                  @if ($reservation->checked_in_at)
                    <span class="inline-flex items-center gap-1 rounded-lg bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 border border-green-200">
                      ✓ Sudah Check-in
                    </span>
                  @else
                    <form method="POST" action="{{ route('admin.reservations.check-in', $reservation) }}" class="inline m-0">
                      @csrf
                      <button type="submit" class="btn btn-primary h-8 min-w-0 px-3 text-xs rounded-lg">
                        Check-in
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-8 text-muted">
                  Belum ada jadwal reservasi studio untuk hari ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Pembayaran Menunggu Verifikasi -->
  <div id="pending-payments" class="mt-6 card">
    <div class="card-body">
      <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <div>
          <h3 class="card-title mb-0">Pembayaran Menunggu Verifikasi</h3>
          <p class="card-subtitle mb-0">Daftar transaksi pembayaran berstatus pending yang perlu diverifikasi admin.</p>
        </div>
        <span class="badge-secondary font-medium">
          {{ $pendingPayments->count() }} Menunggu
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="table table-striped-odd whitespace-nowrap">
          <thead>
            <tr>
              <th>Kode Bayar</th>
              <th>Booking &amp; Studio</th>
              <th>Pelanggan</th>
              <th>Metode</th>
              <th>Nominal</th>
              <th>Bukti</th>
              <th class="text-end">Verifikasi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($pendingPayments as $payment)
              <tr>
                <td>
                  <span class="font-semibold text-default">{{ $payment->payment_code }}</span>
                  <div class="text-xs text-muted">{{ $payment->created_at?->format('d M Y H:i') }}</div>
                </td>
                <td>
                  <span class="font-medium text-default">{{ $payment->reservation?->booking_code ?? '-' }}</span>
                  <div class="text-xs text-muted">{{ $payment->reservation?->studio?->name ?? '-' }}</div>
                </td>
                <td>
                  @if ($payment->reservation?->userPelanggan)
                    <a href="{{ route('admin.pelanggan.show', $payment->reservation->userPelanggan) }}" class="font-medium text-default no-underline hover:underline">
                      {{ $payment->reservation->userPelanggan->name }}
                    </a>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>
                  <span class="text-default">{{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</span>
                  @if ($payment->payment_channel)
                    <div class="text-xs text-muted">{{ $payment->payment_channel }}</div>
                  @endif
                </td>
                <td class="font-semibold text-default">
                  Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </td>
                <td>
                  @if ($payment->payment_proof)
                    <a href="{{ asset($payment->payment_proof) }}" target="_blank" class="text-xs font-medium underline" style="color: var(--color-primary);">
                      Lihat Bukti
                    </a>
                  @else
                    <span class="text-xs text-muted">Tidak ada</span>
                  @endif
                </td>
                <td class="text-end">
                  <div class="inline-flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="inline m-0">
                      @csrf
                      <input type="hidden" name="action" value="approve">
                      <button type="submit" class="btn btn-primary h-8 min-w-0 px-3 text-xs rounded-lg">
                        Verifikasi
                      </button>
                    </form>
                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="inline m-0" onsubmit="return confirm('Tolak pembayaran {{ $payment->payment_code }}?');">
                      @csrf
                      <input type="hidden" name="action" value="reject">
                      <button type="submit" class="btn btn-outline-neutral h-8 min-w-0 px-3 text-xs rounded-lg text-red-600 border-red-200 hover:bg-red-50">
                        Tolak
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-8 text-muted">
                  Tidak ada pembayaran yang menunggu verifikasi saat ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
