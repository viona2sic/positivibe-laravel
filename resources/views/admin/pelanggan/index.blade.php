@extends('layouts.admin.app')

@section('title', 'Daftar Pelanggan – Admin PositiVibe')

@section('content')
  <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
    <div>
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Daftar Pelanggan</h2>
      <p class="mb-0 text-sm text-muted">Kelola dan cari data pelanggan terdaftar di PositiVibe Studio.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-neutral">
      &larr; Kembali ke Dashboard
    </a>
  </div>

  <!-- Pencarian & Filter -->
  <div class="card mb-6">
    <div class="card-body">
      <form method="GET" action="{{ route('admin.pelanggan.index') }}" class="flex flex-wrap items-end gap-3">
        <div class="grow min-w-[220px]">
          <label for="q" class="block text-xs font-medium text-muted mb-1">Cari Pelanggan</label>
          <div class="relative flex items-center">
            <span class="absolute left-3 text-muted">
              {!! $icon('search', 'text-muted', 18) !!}
            </span>
            <input
              type="text"
              id="q"
              name="q"
              value="{{ $search }}"
              class="form-control form-control-bordered ps-9"
              placeholder="Nama, email, no. HP, atau alamat..."
            />
          </div>
        </div>

        <div class="w-full sm:w-44">
          <label for="status" class="block text-xs font-medium text-muted mb-1">Status Akun</label>
          <select id="status" name="status" class="form-control form-control-bordered">
            <option value="">Semua Status</option>
            <option value="active" @selected($status === 'active')>Aktif</option>
            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
          </select>
        </div>

        <div class="flex items-center gap-2">
          <button type="submit" class="btn btn-primary min-w-0 px-4">Cari</button>
          @if ($search !== '' || $status !== '')
            <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-neutral min-w-0 px-4">Reset</a>
          @endif
        </div>
      </form>
    </div>
  </div>

  <!-- Tabel Pelanggan -->
  <div class="card">
    <div class="card-body">
      <div class="flex items-center justify-between mb-4">
        <h3 class="card-title mb-0">Data Pelanggan</h3>
        <span class="text-xs text-muted">Menampilkan {{ $pelanggans->count() }} dari {{ $pelanggans->total() }} pelanggan</span>
      </div>

      <div class="overflow-x-auto">
        <table class="table table-striped-odd whitespace-nowrap">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>No. Telepon</th>
              <th>Total Reservasi</th>
              <th>Status</th>
              <th>Terdaftar</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($pelanggans as $pelanggan)
              <tr>
                <td>
                  <div class="font-semibold text-default">{{ $pelanggan->name }}</div>
                  @if ($pelanggan->address)
                    <div class="text-xs text-muted truncate max-w-[220px]">{{ $pelanggan->address }}</div>
                  @endif
                </td>
                <td>{{ $pelanggan->email }}</td>
                <td>{{ $pelanggan->phone ?? '-' }}</td>
                <td>
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-[#efecf4] text-[#775da6]">
                    {{ $pelanggan->reservations_count }} Reservasi
                  </span>
                </td>
                <td>
                  @if ($pelanggan->is_active)
                    <span class="inline-flex items-center rounded-full bg-green-50 border border-green-200 px-2.5 py-0.5 text-xs font-medium text-green-700">
                      Aktif
                    </span>
                  @else
                    <span class="inline-flex items-center rounded-full bg-red-50 border border-red-200 px-2.5 py-0.5 text-xs font-medium text-red-700">
                      Nonaktif
                    </span>
                  @endif
                </td>
                <td class="text-muted">{{ $pelanggan->created_at?->format('d M Y') }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.pelanggan.show', $pelanggan) }}" class="btn btn-outline-neutral h-8 min-w-0 px-3 text-xs rounded-lg">
                    Detail
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-8 text-muted">
                  @if ($search !== '' || $status !== '')
                    Tidak ada pelanggan yang sesuai dengan pencarian Anda.
                  @else
                    Belum ada pelanggan yang terdaftar.
                  @endif
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($pelanggans->hasPages())
        <div class="mt-4 pt-4 border-t border-[#ececec]">
          {{ $pelanggans->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
