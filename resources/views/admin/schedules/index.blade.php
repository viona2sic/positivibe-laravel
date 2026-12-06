@extends('layouts.admin.app')

@section('title', 'Jadwal & Blokir Slot – Admin PositiVibe')

@section('content')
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

  <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
    <div>
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Jadwal &amp; Blokir Slot Studio</h2>
      <p class="mb-0 text-sm text-muted">Buat slot jadwal harian dan blokir slot tertentu untuk perawatan (maintenance).</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-neutral">
      &larr; Kembali ke Dashboard
    </a>
  </div>

  <!-- Generate Jadwal Harian -->
  <div class="card mb-6">
    <div class="card-body">
      <h3 class="card-title mb-1">Generate Slot Jadwal</h3>
      <p class="card-subtitle mb-4">Buat slot per jam otomatis untuk studio dan tanggal tertentu (slot yang sudah ada tidak akan tertimpa).</p>

      @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 p-3 border border-red-200 text-red-800 text-xs">
          <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('admin.schedules.generate') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6 items-end">
        @csrf

        <div class="lg:col-span-2">
          <label for="gen_studio_id" class="block text-xs font-medium text-muted mb-1">Studio <span class="text-red-500">*</span></label>
          <select id="gen_studio_id" name="studio_id" class="form-control form-control-bordered" required>
            @foreach ($studios as $st)
              <option value="{{ $st->id }}" @selected((int) old('studio_id', $studioId) === $st->id)>
                {{ $st->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="gen_date" class="block text-xs font-medium text-muted mb-1">Tanggal <span class="text-red-500">*</span></label>
          <input type="date" id="gen_date" name="date" value="{{ old('date', $date ?: now()->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control form-control-bordered" required />
        </div>

        <div>
          <label for="start_hour" class="block text-xs font-medium text-muted mb-1">Dari Jam</label>
          <select id="start_hour" name="start_hour" class="form-control form-control-bordered" required>
            @for ($h = 8; $h <= 21; $h++)
              <option value="{{ $h }}" @selected((int) old('start_hour', 9) === $h)>{{ sprintf('%02d:00', $h) }}</option>
            @endfor
          </select>
        </div>

        <div>
          <label for="end_hour" class="block text-xs font-medium text-muted mb-1">Sampai Jam</label>
          <select id="end_hour" name="end_hour" class="form-control form-control-bordered" required>
            @for ($h = 9; $h <= 23; $h++)
              <option value="{{ $h }}" @selected((int) old('end_hour', 22) === $h)>{{ sprintf('%02d:00', $h) }}</option>
            @endfor
          </select>
        </div>

        <div>
          <label for="gen_status" class="block text-xs font-medium text-muted mb-1">Status Awal</label>
          <select id="gen_status" name="status" class="form-control form-control-bordered" required>
            <option value="available" @selected(old('status', 'available') === 'available')>Tersedia</option>
            <option value="maintenance" @selected(old('status') === 'maintenance')>Blokir (Maintenance)</option>
          </select>
        </div>

        <div class="sm:col-span-2 lg:col-span-6 flex justify-end mt-1">
          <button type="submit" class="btn btn-primary">+ Generate Slot</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Filter & Pencarian -->
  <div class="card mb-6">
    <div class="card-body">
      <div class="flex flex-wrap items-center gap-2 mb-4">
        <a href="{{ route('admin.schedules.index', array_filter(['studio_id' => $studioId, 'date' => $date, 'q' => $search])) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === '' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
          Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.schedules.index', array_filter(['status' => 'available', 'studio_id' => $studioId, 'date' => $date, 'q' => $search])) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === 'available' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
          Tersedia ({{ $counts['available'] }})
        </a>
        <a href="{{ route('admin.schedules.index', array_filter(['status' => 'booked', 'studio_id' => $studioId, 'date' => $date, 'q' => $search])) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === 'booked' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
          Terisi / Booked ({{ $counts['booked'] }})
        </a>
        <a href="{{ route('admin.schedules.index', array_filter(['status' => 'maintenance', 'studio_id' => $studioId, 'date' => $date, 'q' => $search])) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === 'maintenance' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
          Diblokir / Maintenance ({{ $counts['maintenance'] }})
        </a>
      </div>

      <form method="GET" action="{{ route('admin.schedules.index') }}" class="flex flex-wrap items-end gap-3">
        @if ($status !== '')
          <input type="hidden" name="status" value="{{ $status }}">
        @endif

        <div class="w-full sm:w-52">
          <label for="filter_studio" class="block text-xs font-medium text-muted mb-1">Filter Studio</label>
          <select id="filter_studio" name="studio_id" class="form-control form-control-bordered">
            <option value="">Semua Studio</option>
            @foreach ($studios as $st)
              <option value="{{ $st->id }}" @selected((string) $studioId === (string) $st->id)>{{ $st->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="w-full sm:w-44">
          <label for="filter_date" class="block text-xs font-medium text-muted mb-1">Filter Tanggal</label>
          <input type="date" id="filter_date" name="date" value="{{ $date }}" class="form-control form-control-bordered" />
        </div>

        <div class="grow min-w-[200px]">
          <label for="filter_q" class="block text-xs font-medium text-muted mb-1">Cari Studio / Jam</label>
          <div class="relative flex items-center">
            <span class="absolute left-3 text-muted">{!! $icon('search', 'text-muted', 16) !!}</span>
            <input type="text" id="filter_q" name="q" value="{{ $search }}" class="form-control form-control-bordered ps-9" placeholder="Contoh: Studio A atau 14:00..." />
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button type="submit" class="btn btn-primary min-w-0 px-4">Filter</button>
          @if ($studioId !== '' || $date !== '' || $status !== '' || $search !== '')
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-neutral min-w-0 px-4">Reset</a>
          @endif
        </div>
      </form>
    </div>
  </div>

  <!-- Tabel Jadwal -->
  <div class="card">
    <div class="card-body">
      <div class="overflow-x-auto">
        <table class="table table-striped-odd whitespace-nowrap">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Studio</th>
              <th>Jam Slot</th>
              <th>Harga</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($schedules as $schedule)
              <tr>
                <td class="font-medium text-default">{{ $schedule->date?->format('d M Y') ?? '-' }}</td>
                <td class="font-semibold text-default">{{ $schedule->studio?->name ?? '-' }}</td>
                <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }} WIB</td>
                <td>Rp {{ number_format($schedule->price ?? ($schedule->studio?->hourly_rate ?? 0), 0, ',', '.') }}</td>
                <td>
                  @php
                    $isBooked = $schedule->status === 'booked' || $schedule->reservation_slots_exists;
                    $badgeClass = match(true) {
                        $isBooked                         => 'bg-blue-50 border-blue-200 text-blue-700',
                        $schedule->status === 'available' => 'bg-green-50 border-green-200 text-green-700',
                        default                           => 'bg-amber-50 border-amber-200 text-amber-700',
                    };
                    $statusLabel = match(true) {
                        $isBooked                         => 'Terisi (Booked)',
                        $schedule->status === 'available' => 'Tersedia',
                        default                           => 'Diblokir (Maintenance)',
                    };
                  @endphp
                  <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badgeClass }}">
                    {{ $statusLabel }}
                  </span>
                </td>
                <td class="text-end">
                  @if ($isBooked)
                    <span class="text-xs text-muted">Sudah dipesan</span>
                  @else
                    <div class="inline-flex items-center gap-2">
                      <form method="POST" action="{{ route('admin.schedules.toggle-block', $schedule) }}" class="inline m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-neutral h-8 min-w-0 px-3 text-xs rounded-lg {{ $schedule->status === 'maintenance' ? 'text-green-700 border-green-200 hover:bg-green-50' : 'text-amber-700 border-amber-200 hover:bg-amber-50' }}">
                          {{ $schedule->status === 'maintenance' ? 'Buka Slot' : 'Blokir Slot' }}
                        </button>
                      </form>
                      <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" class="inline m-0" onsubmit="return confirm('Hapus slot jadwal ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-neutral h-8 min-w-0 px-3 text-xs rounded-lg text-red-600 border-red-200 hover:bg-red-50">
                          Hapus
                        </button>
                      </form>
                    </div>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-8 text-muted">
                  Tidak ada slot jadwal yang sesuai filter. Gunakan form <strong>Generate Slot Jadwal</strong> di atas untuk membuat jadwal.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($schedules->hasPages())
        <div class="mt-4 pt-4 border-t border-[#ececec]">
          {{ $schedules->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
