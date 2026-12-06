    <!-- Header -->
    <header class="header border-4 border-primary border-top position-fixed start-0 top-0 w-100">
        <div class="container">
            <div class="header-wrapper d-flex align-items-center justify-content-between">
                <div class="logo">
                    <a href="{{ route('home') }}" class="logo-white text-decoration-none d-flex align-items-center gap-2">
                        {{-- <img src="{{ asset('assets-guest') }}/images/logos/logo-white.svg" alt="PositiVibe" class="img-fluid" style="height: 32px;"> --}}
                        <span class="text-white fw-bold fs-5 tracking-wide">PositiVibe</span>
                    </a>
                    {{-- <a href="{{ route('home') }}" class="logo-dark text-decoration-none d-flex align-items-center gap-2">
                        <img src="{{ asset('assets-guest') }}/images/logos/logo-dark.svg" alt="PositiVibe" class="img-fluid" style="height: 32px;">
                        <span class="text-dark fw-bold fs-5 tracking-wide">PositiVibe</span>
                    </a> --}}
                </div>
                <div class="d-flex align-items-center gap-4">

                    <div class="btn-group">
                        <button
                            class="btn btn-secondary toggle-menu round-45 p-2 d-flex align-items-center justify-content-center bg-white rounded-circle"
                            type="button" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                            <iconify-icon icon="solar:hamburger-menu-line-duotone"
                                class="menu-icon fs-8 text-dark"></iconify-icon>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end p-4">
                            <div class="d-flex flex-column gap-6">
                                <div class="hstack justify-content-between border-bottom pb-6">
                                    <p class="mb-0 fs-5 text-dark">Menu</p>
                                    <button type="button" class="btn-close opacity-75" aria-label="Close"></button>
                                </div>
                                <div class="d-flex flex-column gap-3">
                                    <ul class="header-menu list-unstyled mb-0 d-flex flex-column gap-2">
                                        <li class="header-item">
                                            <a href="{{ route('home') }}"
                                                class="header-link active hstack gap-2 fs-7 fw-bold text-dark">
                                                <iconify-icon icon="solar:home-2-bold" class="fs-6 text-primary"></iconify-icon>
                                                Beranda
                                            </a>
                                        </li>
                                        <li class="header-item">
                                            <a href="{{ route('home') }}#studios"
                                                class="header-link hstack gap-2 fs-7 fw-bold text-dark">
                                                <iconify-icon icon="solar:music-note-2-bold" class="fs-6 text-primary"></iconify-icon>
                                                Daftar Studio
                                            </a>
                                        </li>
                                        <li class="header-item">
                                            <a href="{{ route('home') }}#announcements"
                                                class="header-link hstack gap-2 fs-7 fw-bold text-dark">
                                                <iconify-icon icon="solar:bell-bing-bold" class="fs-6 text-primary"></iconify-icon>
                                                Pengumuman & Promo
                                            </a>
                                        </li>
                                        <li class="header-item">
                                            <a href="{{ route('home') }}#features"
                                                class="header-link hstack gap-2 fs-7 fw-bold text-dark">
                                                <iconify-icon icon="solar:star-fall-bold" class="fs-6 text-primary"></iconify-icon>
                                                Keunggulan
                                            </a>
                                        </li>
                                    </ul>
                                    @if(Auth::guard('pelanggan')->check())
                                        <div class="border-top pt-3 d-flex flex-column gap-2">
                                            <div class="fs-8 text-muted mb-1">
                                                Masuk sebagai <strong class="text-dark">{{ Auth::guard('pelanggan')->user()->name }}</strong>
                                            </div>
                                            <a href="{{ route('pelanggan.reservasi.create') }}"
                                                class="btn btn-primary fs-6 px-3 py-2 text-white w-100 hstack justify-content-center">Booking Studio</a>
                                            <a href="{{ route('pelanggan.reservasi.index') }}"
                                                class="btn btn-outline-dark fs-6 px-3 py-2 text-dark w-100 hstack justify-content-center">Reservasi Saya</a>
                                            <div class="hstack gap-2">
                                                <a href="{{ route('pelanggan.riwayat.index') }}"
                                                    class="btn btn-outline-dark fs-7 px-2 py-2 text-dark w-50 hstack justify-content-center">Riwayat</a>
                                                <a href="{{ route('pelanggan.profil.show') }}"
                                                    class="btn btn-outline-dark fs-7 px-2 py-2 text-dark w-50 hstack justify-content-center">Profil</a>
                                            </div>
                                            <form method="POST" action="{{ route('pelanggan.logout') }}" class="m-0">
                                                @csrf
                                                <button type="submit"
                                                    class="btn btn-outline-danger fs-7 px-3 py-2 w-100 hstack justify-content-center">Keluar</button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="hstack gap-3">
                                            <a href="{{ route('pelanggan.login') }}"
                                                class="btn btn-outline-light fs-6 bg-white px-3 py-2 text-dark w-50 hstack justify-content-center">Sign
                                                In</a>
                                            <a href="{{ route('pelanggan.register') }}"
                                                class="btn btn-dark text-white fs-6 bg-dark px-3 py-2 w-50 hstack justify-content-center">Sign
                                                Up</a>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <a class="text-dark" href="tel:+1-212-456-7890">+1-212-456-7890</a>
                                    <a class="fs-8 text-dark fw-bold"
                                        href="mailto:info@wrappixel.com">info@wrappixel.com</a>
                                </div>
                            </div>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>
