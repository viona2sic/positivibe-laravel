@extends('layouts.admin.app')

@section('title', 'Tambah Alat Sewa – Admin PositiVibe')

@section('content')
  <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
    <div>
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Tambah Alat Sewa</h2>
      <p class="mb-0 text-sm text-muted">Tambahkan instrumen atau perlengkapan musik tambahan untuk disewakan.</p>
    </div>
    <a href="{{ route('admin.equipment.index') }}" class="btn btn-outline-neutral">
      &larr; Kembali
    </a>
  </div>

  <div class="card max-w-3xl">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.equipment.store') }}" enctype="multipart/form-data" class="flex flex-col gap-5">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="name" class="block text-sm font-medium text-default mb-1.5">
              Nama Alat <span class="text-red-500">*</span>
            </label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control form-control-bordered @error('name') border-red-500 @enderror" placeholder="Contoh: Gitar Elektrik Fender" required />
            @error('name')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="category" class="block text-sm font-medium text-default mb-1.5">
              Kategori <span class="text-red-500">*</span>
            </label>
            <select id="category" name="category" class="form-control form-control-bordered @error('category') border-red-500 @enderror" required>
              <option value="guitar" @selected(old('category') === 'guitar')>Gitar</option>
              <option value="bass" @selected(old('category') === 'bass')>Bass</option>
              <option value="drum" @selected(old('category') === 'drum')>Drum</option>
              <option value="keyboard" @selected(old('category') === 'keyboard')>Keyboard</option>
              <option value="microphone" @selected(old('category') === 'microphone')>Mikrofon</option>
              <option value="amplifier" @selected(old('category') === 'amplifier')>Amplifier</option>
              <option value="accessories" @selected(old('category') === 'accessories')>Aksesoris</option>
              <option value="general" @selected(old('category', 'general') === 'general')>Umum</option>
            </select>
            @error('category')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
          <div>
            <label for="rental_price" class="block text-sm font-medium text-default mb-1.5">
              Harga Sewa (Rp) <span class="text-red-500">*</span>
            </label>
            <input type="number" id="rental_price" name="rental_price" value="{{ old('rental_price', 0) }}" min="0" step="1000" class="form-control form-control-bordered @error('rental_price') border-red-500 @enderror" required />
            @error('rental_price')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="stock" class="block text-sm font-medium text-default mb-1.5">
              Stok Unit <span class="text-red-500">*</span>
            </label>
            <input type="number" id="stock" name="stock" value="{{ old('stock', 1) }}" min="0" class="form-control form-control-bordered @error('stock') border-red-500 @enderror" required />
            @error('stock')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="condition" class="block text-sm font-medium text-default mb-1.5">
              Kondisi <span class="text-red-500">*</span>
            </label>
            <select id="condition" name="condition" class="form-control form-control-bordered @error('condition') border-red-500 @enderror" required>
              <option value="good" @selected(old('condition', 'good') === 'good')>Baik (Good)</option>
              <option value="fair" @selected(old('condition') === 'fair')>Cukup (Fair)</option>
              <option value="maintenance" @selected(old('condition') === 'maintenance')>Perawatan (Maintenance)</option>
            </select>
            @error('condition')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div>
          <label for="description" class="block text-sm font-medium text-default mb-1.5">Deskripsi</label>
          <textarea id="description" name="description" rows="3" class="form-control form-control-bordered @error('description') border-red-500 @enderror" placeholder="Keterangan spesifikasi alat...">{{ old('description') }}</textarea>
          @error('description')
            <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="image" class="block text-sm font-medium text-default mb-1.5">Foto Alat <span class="text-xs text-muted font-normal">(opsional, maks. 2 MB)</span></label>
          <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control form-control-bordered @error('image') border-red-500 @enderror" />
          @error('image')
            <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="inline-flex items-center gap-2 text-sm text-default cursor-pointer">
            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', true)) class="rounded border-gray-300" />
            Tersedia untuk disewa pelanggan
          </label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#ececec]">
          <a href="{{ route('admin.equipment.index') }}" class="btn btn-outline-neutral">Batal</a>
          <button type="submit" class="btn btn-primary">Simpan Alat</button>
        </div>
      </form>
    </div>
  </div>
@endsection
