@extends('layouts.admin.app')

@section('title', 'Pengumuman & Agenda – Admin PositiVibe')

@section('content')
  @if (session('success'))
    <div class="mb-6 rounded-lg bg-green-50 p-4 border border-green-200 text-green-800 text-sm flex items-center gap-2">
      <svg class="size-5 shrink-0 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
    <div>
      <h2 class="mb-1 text-2xl sm:text-3xl font-bold text-default">Pengumuman &amp; Agenda</h2>
      <p class="mb-0 text-sm text-muted">Kelola pengumuman, promo, dan agenda studio dengan status draft atau terbit.</p>
    </div>
    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
      + Tambah Pengumuman
    </a>
  </div>

  <!-- Filter & Pencarian -->
  <div class="card mb-6">
    <div class="card-body">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
          <a href="{{ route('admin.announcements.index', array_filter(['q' => $search])) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === '' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
            Semua ({{ $counts['all'] }})
          </a>
          <a href="{{ route('admin.announcements.index', array_filter(['status' => 'published', 'q' => $search])) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === 'published' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
            Terbit ({{ $counts['published'] }})
          </a>
          <a href="{{ route('admin.announcements.index', array_filter(['status' => 'draft', 'q' => $search])) }}"
             class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline transition {{ $status === 'draft' ? 'bg-[#775da6] text-white' : 'bg-[#f3f3f3] text-default hover:bg-[#e8e8e8]' }}">
            Draft ({{ $counts['draft'] }})
          </a>
        </div>

        <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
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
              placeholder="Cari judul atau isi..."
            />
          </div>
          <button type="submit" class="btn btn-outline-neutral min-w-0 px-3">Cari</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Tabel Pengumuman -->
  <div class="card">
    <div class="card-body">
      <div class="overflow-x-auto">
        <table class="table table-striped-odd whitespace-nowrap">
          <thead>
            <tr>
              <th>Judul</th>
              <th>Target</th>
              <th>Status</th>
              <th>Tanggal Terbit</th>
              <th>Penulis</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($announcements as $announcement)
              <tr>
                <td class="whitespace-normal max-w-md">
                  <div class="font-semibold text-default">{{ $announcement->title }}</div>
                  <div class="text-xs text-muted mt-0.5">{{ Str::limit(strip_tags($announcement->content), 90) }}</div>
                </td>
                <td>
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-[#efecf4] text-[#775da6]">
                    {{ strtoupper($announcement->target) }}
                  </span>
                </td>
                <td>
                  @if ($announcement->is_published)
                    <span class="inline-flex items-center rounded-full bg-green-50 border border-green-200 px-2.5 py-0.5 text-xs font-medium text-green-700">
                      Terbit
                    </span>
                  @else
                    <span class="inline-flex items-center rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-xs font-medium text-amber-700">
                      Draft
                    </span>
                  @endif
                </td>
                <td class="text-muted">
                  {{ $announcement->published_at ? $announcement->published_at->format('d M Y H:i') : '-' }}
                </td>
                <td class="text-muted">{{ $announcement->author?->name ?? 'Admin' }}</td>
                <td class="text-end">
                  <div class="inline-flex items-center gap-2">
                    <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-outline-neutral h-8 min-w-0 px-3 text-xs rounded-lg">
                      Edit
                    </a>
                    <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" class="inline m-0" onsubmit="return confirm('Hapus pengumuman ini?');">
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
                  Belum ada pengumuman atau agenda.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($announcements->hasPages())
        <div class="mt-4 pt-4 border-t border-[#ececec]">
          {{ $announcements->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
