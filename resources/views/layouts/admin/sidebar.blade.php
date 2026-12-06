<aside
  class="w-[15.625rem] border-r border-[#dcdcdc] bg-white lg:sticky lg:top-0 lg:h-dvh flex flex-col"
  tabindex="-1"
  id="sidebar"
  aria-label="Main navigation"
>
  <div class="flex h-full flex-col">
    <!-- Logo & Hamburger for mobile close -->
    <div class="flex h-[4.5rem] shrink-0 items-center gap-3 ps-6 border-b border-[#dcdcdc] lg:border-b-0">
      <button
        type="button"
        class="btn btn-icon size-auto p-0 text-muted lg:hidden"
        data-bs-dismiss="offcanvas"
        data-bs-target="#sidebar"
        aria-label="Close navigation"
      >
        {!! $icon('menu', 'text-muted') !!}
      </button>
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1.5 text-[1.3125rem] leading-none font-bold text-default no-underline">
        <img src="{{ asset('assets-admin/images/Logo.svg') }}" width="24" height="24" alt="" />
        PositiVibe
      </a>
    </div>

    <!-- Nav Items -->
    <nav class="grow overflow-y-auto px-3 pt-3">
      <div class="flex flex-col gap-1">
        <a
          href="{{ route('admin.dashboard') }}"
          class="flex h-12 items-center gap-2.5 rounded-[10px] ps-[15px] pe-3 text-sm font-medium no-underline transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#efecf4] text-[#775da6]' : 'text-muted hover:bg-gray-100 hover:text-default' }}"
        >
          {!! $icon('dashboard', request()->routeIs('admin.dashboard') ? 'text-primary shrink-0' : 'text-muted shrink-0', 20) !!}
          <span class="grow font-medium">Dashboard</span>
        </a>

        <a
          href="{{ route('admin.studios.index') }}"
          class="flex h-12 items-center gap-2.5 rounded-[10px] ps-[15px] pe-3 text-sm font-medium no-underline transition {{ request()->routeIs('admin.studios.*') ? 'bg-[#efecf4] text-[#775da6]' : 'text-muted hover:bg-gray-100 hover:text-default' }}"
        >
          {!! $icon('business', request()->routeIs('admin.studios.*') ? 'text-primary shrink-0' : 'text-muted shrink-0', 20) !!}
          <span class="grow font-medium">Kelola Studio</span>
        </a>

        <a
          href="{{ route('admin.schedules.index') }}"
          class="flex h-12 items-center gap-2.5 rounded-[10px] ps-[15px] pe-3 text-sm font-medium no-underline transition {{ request()->routeIs('admin.schedules.*') ? 'bg-[#efecf4] text-[#775da6]' : 'text-muted hover:bg-gray-100 hover:text-default' }}"
        >
          {!! $icon('assignment', request()->routeIs('admin.schedules.*') ? 'text-primary shrink-0' : 'text-muted shrink-0', 20) !!}
          <span class="grow font-medium">Jadwal &amp; Blokir Slot</span>
        </a>

        <a
          href="{{ route('admin.equipment.index') }}"
          class="flex h-12 items-center gap-2.5 rounded-[10px] ps-[15px] pe-3 text-sm font-medium no-underline transition {{ request()->routeIs('admin.equipment.*') ? 'bg-[#efecf4] text-[#775da6]' : 'text-muted hover:bg-gray-100 hover:text-default' }}"
        >
          {!! $icon('briefcase-check', request()->routeIs('admin.equipment.*') ? 'text-primary shrink-0' : 'text-muted shrink-0', 20) !!}
          <span class="grow font-medium">Alat Sewa (Equipment)</span>
        </a>

        <a
          href="{{ route('admin.pelanggan.index') }}"
          class="flex h-12 items-center gap-2.5 rounded-[10px] ps-[15px] pe-3 text-sm font-medium no-underline transition {{ request()->routeIs('admin.pelanggan.*') ? 'bg-[#efecf4] text-[#775da6]' : 'text-muted hover:bg-gray-100 hover:text-default' }}"
        >
          {!! $icon('account-box', request()->routeIs('admin.pelanggan.*') ? 'text-primary shrink-0' : 'text-muted shrink-0', 20) !!}
          <span class="grow font-medium">Pelanggan</span>
        </a>

        <a
          href="{{ route('admin.announcements.index') }}"
          class="flex h-12 items-center gap-2.5 rounded-[10px] ps-[15px] pe-3 text-sm font-medium no-underline transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#efecf4] text-[#775da6]' : 'text-muted hover:bg-gray-100 hover:text-default' }}"
        >
          {!! $icon('event-note', request()->routeIs('admin.announcements.*') ? 'text-primary shrink-0' : 'text-muted shrink-0', 20) !!}
          <span class="grow font-medium">Pengumuman &amp; Agenda</span>
        </a>

        <div class="my-2 border-t border-[#ececec]"></div>

        <a
          href="{{ route('home') }}"
          target="_blank"
          class="flex h-11 items-center gap-2.5 rounded-[10px] ps-[15px] pe-3 text-sm font-medium text-muted no-underline hover:bg-gray-100 hover:text-default transition"
        >
          {!! $icon('business', 'text-muted shrink-0', 20) !!}
          <span class="grow font-medium">Lihat Halaman Guest</span>
        </a>
      </div>
    </nav>

    <div class="px-6 pt-6 pb-5 border-t border-[#ececec]">
      <p class="mb-1 text-sm font-semibold text-default">PositiVibe Admin</p>
      <p class="mb-0 text-xs leading-[1.6] text-muted">
        Panel operasional Studio Musik Positif.
      </p>
    </div>
  </div>
</aside>
