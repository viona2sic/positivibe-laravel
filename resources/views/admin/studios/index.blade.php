@extends('layouts.admin.app')

@section('title', 'Kelola Studio – Admin PositiVibe')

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
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Kelola Studio (Card Guest)</h2>
      <p class="mb-0 text-sm text-muted">Tambah, edit, atau hapus studio yang tampil pada card halaman beranda guest.</p>
    </div>
    <a href="{{ route('admin.studios.create') }}" class="btn btn-primary">
      + Tambah Studio
    </a>
  </div>

  <!-- Filter & Pencarian -->
  <div class="card mb-6">
    <div class="card-body">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
          <a href="{{ route('admin.studios.index', array_filter(['q' => $search])) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === '' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
            Semua ({{ $counts['all'] }})
          </a>
          <a href="{{ route('admin.studios.index', array_filter(['status' => 'active', 'q' => $search])) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === 'active' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
            Aktif ({{ $counts['active'] }})
          </a>
          <a href="{{ route('admin.studios.index', array_filter(['status' => 'maintenance', 'q' => $search])) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === 'maintenance' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
            Maintenance ({{ $counts['maintenance'] }})
          </a>
          <a href="{{ route('admin.studios.index', array_filter(['status' => 'inactive', 'q' => $search])) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === 'inactive' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
            Nonaktif ({{ $counts['inactive'] }})
          </a>
        </div>

        <form method="GET" action="{{ route('admin.studios.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
          @if ($status !== '')
            <input type="hidden" name="status" value="{{ $status }}">
          @endif
          <div class="relative flex items-center grow sm:w-64">
            <span class="absolute left-3 text-muted">
              {!! $icon('search', 'text-muted', 16) !!}
            </span>
            <input
              type="text"
              name="q"
              value="{{ $search }}"
              class="form-control form-control-bordered ps-9"
              placeholder="Cari nama atau fasilitas..."
            />
          </div>
          <button type="submit" class="btn btn-outline-neutral min-w-0 px-3">Cari</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Tabel Studio -->
  <div class="card">
    <div class="card-body">
      <div class="overflow-x-auto">
        <table class="table table-striped-odd whitespace-nowrap">
          <thead>
            <tr>
              <th>Studio</th>
              <th>Tarif / Jam</th>
              <th>Kapasitas</th>
              <th>Status</th>
              <th>Reservasi</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($studios as $studio)
              <tr>
                <td class="whitespace-normal max-w-md">
                  <div class="flex items-center gap-3">
                    @php
                      $thumb = $studio->image
                          ? asset($studio->image)
                          : asset('assets-guest/images/resources/resources-' . (($loop->index % 3) + 1) . '.jpg');
                    @endphp
                    <img src="{{ $thumb }}" alt="{{ $studio->name }}" class="size-12 shrink-0 rounded-lg object-cover border border-[#ececec]" />
                    <div>
                      <div class="font-semibold text-default">{{ $studio->name }}</div>
                      <div class="text-xs text-muted mt-0.5">{{ Str::limit($studio->description ?? '-', 80) }}</div>
                    </div>
                  </div>
                </td>
                <td class="font-semibold text-default">
                  Rp {{ number_format($studio->hourly_rate, 0, ',', '.') }}
                </td>
                <td>{{ $studio->capacity ? $studio->capacity . ' Orang' : '-' }}</td>
                <td>
                  @php
                    $badgeClass = match($studio->status) {
                        'active'      => 'bg-green-50 border-green-200 text-green-700',
                        'maintenance' => 'bg-amber-50 border-amber-200 text-amber-700',
                        default       => 'bg-red-50 border-red-200 text-red-700',
                    };
                    $statusLabel = match($studio->status) {
                        'active'      => 'Aktif',
                        'maintenance' => 'Maintenance',
                        default       => 'Nonaktif',
                    };
                  @endphp
                  <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badgeClass }}">
                    {{ $statusLabel }}
                  </span>
                </td>
                <td>
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-[#efecf4] text-[#775da6]">
                    {{ $studio->reservations_count }}
                  </span>
                </td>
                <td class="text-end">
                  <div class="inline-flex items-center gap-2">
                    <a href="{{ route('admin.studios.edit', $studio) }}" class="btn btn-outline-neutral h-8 min-w-0 px-3 text-xs rounded-lg">
                      Edit
                    </a>
                    <form method="POST" action="{{ route('admin.studios.destroy', $studio) }}" class="inline m-0" onsubmit="return confirm('Yakin ingin menghapus studio {{ addslashes($studio->name) }}?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-neutral h-8 min-w-0 px-3 text-xs rounded-lg text-red-600 border-red-200 hover:bg-red-50">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-8 text-muted">
                  Belum ada data studio. Klik <strong>+ Tambah Studio</strong> untuk menambahkan.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($studios->hasPages())
        <div class="mt-4 pt-4 border-t border-[#ececec]">
          {{ $studios->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
