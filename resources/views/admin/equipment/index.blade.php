@extends('layouts.admin.app')

@section('title', 'Alat Sewa (Equipment) – Admin PositiVibe')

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
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Alat Sewa (Equipment)</h2>
      <p class="mb-0 text-sm text-muted">Kelola instrumen dan perlengkapan tambahan yang dapat disewa pelanggan saat reservasi.</p>
    </div>
    <a href="{{ route('admin.equipment.create') }}" class="btn btn-primary">
      + Tambah Alat
    </a>
  </div>

  <!-- Pencarian & Filter -->
  <div class="card mb-6">
    <div class="card-body">
      <form method="GET" action="{{ route('admin.equipment.index') }}" class="flex flex-wrap items-end gap-3">
        <div class="grow min-w-[200px]">
          <label for="q" class="block text-xs font-medium text-muted mb-1">Cari Alat</label>
          <div class="relative flex items-center">
            <span class="absolute left-3 text-muted">{!! $icon('search', 'text-muted', 16) !!}</span>
            <input type="text" id="q" name="q" value="{{ $search }}" class="form-control form-control-bordered ps-9" placeholder="Nama alat, kategori, atau deskripsi..." />
          </div>
        </div>

        <div class="w-full sm:w-44">
          <label for="category" class="block text-xs font-medium text-muted mb-1">Kategori</label>
          <select id="category" name="category" class="form-control form-control-bordered">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $key => $label)
              <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <div class="w-full sm:w-44">
          <label for="available" class="block text-xs font-medium text-muted mb-1">Ketersediaan</label>
          <select id="available" name="available" class="form-control form-control-bordered">
            <option value="">Semua Status</option>
            <option value="1" @selected($available === '1')>Tersedia</option>
            <option value="0" @selected($available === '0')>Tidak Tersedia</option>
          </select>
        </div>

        <div class="flex items-center gap-2">
          <button type="submit" class="btn btn-primary min-w-0 px-4">Cari</button>
          @if ($search !== '' || $category !== '' || $available !== '')
            <a href="{{ route('admin.equipment.index') }}" class="btn btn-outline-neutral min-w-0 px-4">Reset</a>
          @endif
        </div>
      </form>
    </div>
  </div>

  <!-- Tabel Equipment -->
  <div class="card">
    <div class="card-body">
      <div class="overflow-x-auto">
        <table class="table table-striped-odd whitespace-nowrap">
          <thead>
            <tr>
              <th>Alat</th>
              <th>Kategori</th>
              <th>Harga Sewa</th>
              <th>Stok</th>
              <th>Kondisi</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($equipments as $eq)
              <tr>
                <td class="whitespace-normal max-w-md">
                  <div class="flex items-center gap-3">
                    @if ($eq->image)
                      <img src="{{ asset($eq->image) }}" alt="{{ $eq->name }}" class="size-11 shrink-0 rounded-lg object-cover border border-[#ececec]" />
                    @else
                      <div class="size-11 shrink-0 rounded-lg bg-[#efecf4] text-[#775da6] flex items-center justify-center font-bold text-xs">
                        {{ strtoupper(substr($eq->category, 0, 2)) }}
                      </div>
                    @endif
                    <div>
                      <div class="font-semibold text-default">{{ $eq->name }}</div>
                      <div class="text-xs text-muted mt-0.5">{{ Str::limit($eq->description ?? '-', 70) }}</div>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-[#efecf4] text-[#775da6]">
                    {{ $categories[$eq->category] ?? ucfirst($eq->category) }}
                  </span>
                </td>
                <td class="font-semibold text-default">Rp {{ number_format($eq->rental_price, 0, ',', '.') }}</td>
                <td>{{ $eq->stock }} unit</td>
                <td>{{ ucfirst($eq->condition) }}</td>
                <td>
                  @if ($eq->is_available)
                    <span class="inline-flex items-center rounded-full bg-green-50 border border-green-200 px-2.5 py-0.5 text-xs font-medium text-green-700">
                      Tersedia
                    </span>
                  @else
                    <span class="inline-flex items-center rounded-full bg-red-50 border border-red-200 px-2.5 py-0.5 text-xs font-medium text-red-700">
                      Nonaktif
                    </span>
                  @endif
                </td>
                <td class="text-end">
                  <div class="inline-flex items-center gap-2">
                    <a href="{{ route('admin.equipment.edit', $eq) }}" class="btn btn-outline-neutral h-8 min-w-0 px-3 text-xs rounded-lg">
                      Edit
                    </a>
                    <form method="POST" action="{{ route('admin.equipment.destroy', $eq) }}" class="inline m-0" onsubmit="return confirm('Hapus alat {{ addslashes($eq->name) }}?');">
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
                <td colspan="7" class="text-center py-8 text-muted">
                  Belum ada data alat sewa.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($equipments->hasPages())
        <div class="mt-4 pt-4 border-t border-[#ececec]">
          {{ $equipments->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
