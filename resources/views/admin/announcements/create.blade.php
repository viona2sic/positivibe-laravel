@extends('layouts.admin.app')

@section('title', 'Tambah Pengumuman & Agenda – Admin PositiVibe')

@section('content')
  <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
    <div>
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Tambah Pengumuman / Agenda</h2>
      <p class="mb-0 text-sm text-muted">Buat pengumuman baru dan pilih apakah disimpan sebagai draft atau langsung diterbitkan.</p>
    </div>
    <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-neutral">
      &larr; Kembali
    </a>
  </div>

  <div class="card max-w-3xl">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.announcements.store') }}" class="flex flex-col gap-5">
        @csrf

        <div>
          <label for="title" class="block text-sm font-medium text-default mb-1.5">
            Judul Pengumuman / Agenda <span class="text-red-500">*</span>
          </label>
          <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title') }}"
            class="form-control form-control-bordered @error('title') border-red-500 @enderror"
            placeholder="Contoh: Promo Akhir Tahun – Diskon 20%"
            required
          />
          @error('title')
            <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
          @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
          <div>
            <label for="target" class="block text-sm font-medium text-default mb-1.5">
              Target Audiens <span class="text-red-500">*</span>
            </label>
            <select id="target" name="target" class="form-control form-control-bordered @error('target') border-red-500 @enderror" required>
              <option value="all" @selected(old('target', 'all') === 'all')>Semua (All)</option>
              <option value="pelanggan" @selected(old('target') === 'pelanggan')>Pelanggan</option>
              <option value="public" @selected(old('target') === 'public')>Publik (Guest)</option>
            </select>
            @error('target')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="status" class="block text-sm font-medium text-default mb-1.5">
              Status Publikasi <span class="text-red-500">*</span>
            </label>
            <select id="status" name="status" class="form-control form-control-bordered @error('status') border-red-500 @enderror" required>
              <option value="draft" @selected(old('status') === 'draft')>Draft</option>
              <option value="published" @selected(old('status', 'published') === 'published')>Terbit</option>
            </select>
            @error('status')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="published_at" class="block text-sm font-medium text-default mb-1.5">
              Tanggal Terbit <span class="text-xs text-muted font-normal">(opsional)</span>
            </label>
            <input
              type="datetime-local"
              id="published_at"
              name="published_at"
              value="{{ old('published_at') }}"
              class="form-control form-control-bordered @error('published_at') border-red-500 @enderror"
            />
            @error('published_at')
              <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div>
          <label for="content" class="block text-sm font-medium text-default mb-1.5">
            Isi Pengumuman / Agenda <span class="text-red-500">*</span>
          </label>
          <textarea
            id="content"
            name="content"
            rows="6"
            class="form-control form-control-bordered @error('content') border-red-500 @enderror"
            placeholder="Tulis detail pengumuman, promo, atau jadwal agenda studio..."
            required
          >{{ old('content') }}</textarea>
          @error('content')
            <p class="mt-1 text-xs text-red-600 mb-0">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#ececec]">
          <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-neutral">Batal</a>
          <button type="submit" class="btn btn-primary">Simpan Pengumuman</button>
        </div>
      </form>
    </div>
  </div>
@endsection
