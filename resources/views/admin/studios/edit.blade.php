@extends('layouts.admin.app')

@section('title', 'Edit Studio – Admin PositiVibe')

@section('content')
  <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
    <div>
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Edit Studio</h2>
      <p class="mb-0 text-sm text-muted">Perbarui informasi, tarif, kapasitas, foto, atau status card studio.</p>
    </div>
    <a href="{{ route('admin.studios.index') }}" class="btn btn-outline-neutral">
      &larr; Kembali
    </a>
  </div>

  <div class="card max-w-3xl">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.studios.update', $studio) }}" enctype="multipart/form-data" class="flex flex-col gap-5">
        @csrf
        @method('PUT')

        <div>
          <label for="name" class="block text-sm font-medium text-default mb-1.5">
            Nama Studio <span class="text-red-500">*</span>
          </label>
          <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $studio->name) }}"
            class="form-control form-control-bordered @error('name') border-red-500 @enderror"
            required
          />
          @error('name')
            <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
          @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
          <div>
            <label for="hourly_rate" class="block text-sm font-medium text-default mb-1.5">
              Tarif per Jam (Rp) <span class="text-red-500">*</span>
            </label>
            <input
              type="number"
              id="hourly_rate"
              name="hourly_rate"
              value="{{ old('hourly_rate', (int) $studio->hourly_rate) }}"
              min="0"
              step="1000"
              class="form-control form-control-bordered @error('hourly_rate') border-red-500 @enderror"
              required
            />
            @error('hourly_rate')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="capacity" class="block text-sm font-medium text-default mb-1.5">
              Kapasitas (Orang)
            </label>
            <input
              type="number"
              id="capacity"
              name="capacity"
              value="{{ old('capacity', $studio->capacity) }}"
              min="1"
              max="100"
              class="form-control form-control-bordered @error('capacity') border-red-500 @enderror"
            />
            @error('capacity')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="status" class="block text-sm font-medium text-default mb-1.5">
              Status Studio <span class="text-red-500">*</span>
            </label>
            <select id="status" name="status" class="form-control form-control-bordered @error('status') border-red-500 @enderror" required>
              <option value="active" @selected(old('status', $studio->status) === 'active')>Aktif (Tampil di Guest)</option>
              <option value="maintenance" @selected(old('status', $studio->status) === 'maintenance')>Maintenance</option>
              <option value="inactive" @selected(old('status', $studio->status) === 'inactive')>Nonaktif</option>
            </select>
            @error('status')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div>
          <label for="description" class="block text-sm font-medium text-default mb-1.5">
            Deskripsi &amp; Fasilitas Studio
          </label>
          <textarea
            id="description"
            name="description"
            rows="4"
            class="form-control form-control-bordered @error('description') border-red-500 @enderror"
          >{{ old('description', $studio->description) }}</textarea>
          @error('description')
            <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="image" class="block text-sm font-medium text-default mb-1.5">
            Foto Studio <span class="text-xs text-muted font-normal">(opsional, maks. 2 MB)</span>
          </label>

          @if ($studio->image)
            <div class="mb-3 flex items-center gap-4">
              <img src="{{ asset($studio->image) }}" alt="{{ $studio->name }}" class="h-20 w-32 rounded-lg object-cover border border-[#ececec]" />
              <label class="inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300" />
                Hapus foto saat ini
              </label>
            </div>
          @endif

          <input
            type="file"
            id="image"
            name="image"
            accept="image/jpeg,image/png,image/webp"
            class="form-control form-control-bordered @error('image') border-red-500 @enderror"
          />
          @error('image')
            <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#ececec]">
          <a href="{{ route('admin.studios.index') }}" class="btn btn-outline-neutral">Batal</a>
          <button type="submit" class="btn btn-primary">Perbarui Studio</button>
        </div>
      </form>
    </div>
  </div>
@endsection
