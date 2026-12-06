@extends('layouts.admin.app')

@section('title', 'Edit Alat Sewa – Admin PositiVibe')

@section('content')
  <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
    <div>
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Edit Alat Sewa</h2>
      <p class="mb-0 text-sm text-muted">Perbarui informasi, harga sewa, stok, atau status ketersediaan alat.</p>
    </div>
    <a href="{{ route('admin.equipment.index') }}" class="btn btn-outline-neutral">
      &larr; Kembali
    </a>
  </div>

  <div class="card max-w-3xl">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.equipment.update', $equipment) }}" enctype="multipart/form-data" class="flex flex-col gap-5">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="name" class="block text-sm font-medium text-default mb-1.5">
              Nama Alat <span class="text-red-500">*</span>
            </label>
            <input type="text" id="name" name="name" value="{{ old('name', $equipment->name) }}" class="form-control form-control-bordered @error('name') border-red-500 @enderror" required />
            @error('name')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="category" class="block text-sm font-medium text-default mb-1.5">
              Kategori <span class="text-red-500">*</span>
            </label>
            <select id="category" name="category" class="form-control form-control-bordered @error('category') border-red-500 @enderror" required>
              @php $cat = old('category', $equipment->category); @endphp
              <option value="guitar" @selected($cat === 'guitar')>Gitar</option>
              <option value="bass" @selected($cat === 'bass')>Bass</option>
              <option value="drum" @selected($cat === 'drum')>Drum</option>
              <option value="keyboard" @selected($cat === 'keyboard')>Keyboard</option>
              <option value="microphone" @selected($cat === 'microphone')>Mikrofon</option>
              <option value="amplifier" @selected($cat === 'amplifier')>Amplifier</option>
              <option value="accessories" @selected($cat === 'accessories')>Aksesoris</option>
              <option value="general" @selected($cat === 'general')>Umum</option>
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
            <input type="number" id="rental_price" name="rental_price" value="{{ old('rental_price', (int) $equipment->rental_price) }}" min="0" step="1000" class="form-control form-control-bordered @error('rental_price') border-red-500 @enderror" required />
            @error('rental_price')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="stock" class="block text-sm font-medium text-default mb-1.5">
              Stok Unit <span class="text-red-500">*</span>
            </label>
            <input type="number" id="stock" name="stock" value="{{ old('stock', $equipment->stock) }}" min="0" class="form-control form-control-bordered @error('stock') border-red-500 @enderror" required />
            @error('stock')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="condition" class="block text-sm font-medium text-default mb-1.5">
              Kondisi <span class="text-red-500">*</span>
            </label>
            @php $cond = old('condition', $equipment->condition); @endphp
            <select id="condition" name="condition" class="form-control form-control-bordered @error('condition') border-red-500 @enderror" required>
              <option value="good" @selected($cond === 'good')>Baik (Good)</option>
              <option value="fair" @selected($cond === 'fair')>Cukup (Fair)</option>
              <option value="maintenance" @selected($cond === 'maintenance')>Perawatan (Maintenance)</option>
            </select>
            @error('condition')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div>
          <label for="description" class="block text-sm font-medium text-default mb-1.5">Deskripsi</label>
          <textarea id="description" name="description" rows="3" class="form-control form-control-bordered @error('description') border-red-500 @enderror">{{ old('description', $equipment->description) }}</textarea>
          @error('description')
            <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="image" class="block text-sm font-medium text-default mb-1.5">Foto Alat <span class="text-xs text-muted font-normal">(opsional, maks. 2 MB)</span></label>
          @if ($equipment->image)
            <div class="mb-3 flex items-center gap-4">
              <img src="{{ asset($equipment->image) }}" alt="{{ $equipment->name }}" class="h-20 w-28 rounded-lg object-cover border border-[#ececec]" />
              <label class="inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300" />
                Hapus foto saat ini
              </label>
            </div>
          @endif
          <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control form-control-bordered @error('image') border-red-500 @enderror" />
          @error('image')
            <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="inline-flex items-center gap-2 text-sm text-default cursor-pointer">
            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $equipment->is_available)) class="rounded border-gray-300" />
            Tersedia untuk disewa pelanggan
          </label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#ececec]">
          <a href="{{ route('admin.equipment.index') }}" class="btn btn-outline-neutral">Batal</a>
          <button type="submit" class="btn btn-primary">Perbarui Alat</button>
        </div>
      </form>
    </div>
  </div>
@endsection
