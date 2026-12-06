@extends('layouts.guest.app')

@section('title', 'PositiVibe – Studio Musik Positif | Sewa & Recording Studio')

@section('content')

    <!-- ==================== HERO SECTION ==================== -->
    <section class="banner-section position-relative d-flex align-items-center min-vh-100" id="hero">
        <video class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" autoplay muted loop playsinline>
            <source src="{{ asset('assets-guest') }}/images/backgrounds/background.mp4" type="video/mp4" />
        </video>

        {{-- Overlay gelap agar teks kontras dan terbaca jelas --}}
        <div class="position-absolute top-0 start-0 w-100 h-100"
             style="background: linear-gradient(180deg, rgba(25,15,29,0.85) 0%, rgba(48,27,53,0.92) 100%); z-index: 1;"></div>

        <div class="container position-relative py-12" style="z-index: 2;">
            {{-- Flash Alerts untuk Pelanggan yang Sudah Login --}}
            @if (session('success'))
                <div class="alert d-flex align-items-center gap-2 mb-5 border-0 shadow-sm"
                     style="background: rgba(34, 197, 94, 0.18); border: 1px solid rgba(34, 197, 94, 0.35) !important; color: #86efac; border-radius: 12px; padding: 14px 18px;">
                    <iconify-icon icon="lucide:check-circle" class="fs-5 flex-shrink-0"></iconify-icon>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('info'))
                <div class="alert d-flex align-items-center gap-2 mb-5 border-0 shadow-sm"
                     style="background: rgba(56, 189, 248, 0.18); border: 1px solid rgba(56, 189, 248, 0.35) !important; color: #bae6fd; border-radius: 12px; padding: 14px 18px;">
                    <iconify-icon icon="lucide:info" class="fs-5 flex-shrink-0"></iconify-icon>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert d-flex align-items-center gap-2 mb-5 border-0 shadow-sm"
                     style="background: rgba(239, 68, 68, 0.18); border: 1px solid rgba(239, 68, 68, 0.35) !important; color: #fca5a5; border-radius: 12px; padding: 14px 18px;">
                    <iconify-icon icon="lucide:alert-circle" class="fs-5 flex-shrink-0"></iconify-icon>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="row align-items-center">
                <div class="col-lg-9 col-xl-8">
                    {{-- Badge status / sambutan --}}
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4"
                         style="background: rgba(199, 125, 206, 0.15); border: 1px solid rgba(199, 125, 206, 0.35);"
                         data-aos="fade-down" data-aos-duration="800">
                        <span class="rounded-circle bg-primary" style="width: 8px; height: 8px;"></span>
                        <span class="fs-7 fw-semibold text-primary text-uppercase" style="letter-spacing: 1px;">
                            @auth('pelanggan')
                                Halo, {{ Auth::guard('pelanggan')->user()->name }} • PositiVibe Studio
                            @else
                                Studio Musik Positif • PositiVibe
                            @endauth
                        </span>
                    </div>

                    {{-- Headline utama --}}
                    <h1 class="text-white display-4 fw-bold lh-sm mb-4" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                        Ruang Musik Impian dengan <span class="text-primary">Akustik Sempurna</span> & Instrumen Lengkap.
                    </h1>

                    {{-- Deskripsi --}}
                    <p class="text-white text-opacity-75 fs-5 mb-5 pe-lg-5" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                        Fasilitas latihan band, jamming, hingga recording profesional dengan sistem peredam suara berstandar industri. Reservasi jadwal studio favoritmu secara instan tanpa ribet.
                    </p>

                    {{-- Tombol Aksi (CTA) --}}
                    <div class="d-flex flex-wrap align-items-center gap-3" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                        @auth('pelanggan')
                            <a href="{{ route('pelanggan.reservasi.create') }}" class="btn px-4 py-3 rounded-pill hstack gap-3 shadow-lg"
                               style="background: var(--bs-primary, #C77DCE); color: #ffffff; font-weight: 700; font-size: 1rem;">
                                <span>Booking Studio Sekarang</span>
                                <span class="bg-white rounded-circle d-flex align-items-center justify-content-center"
                                      style="width: 32px; height: 32px;">
                                    <iconify-icon icon="lucide:calendar-plus" class="fs-6 text-dark"></iconify-icon>
                                </span>
                            </a>

                            <a href="{{ route('pelanggan.reservasi.index') }}" class="btn btn-outline-light px-4 py-3 rounded-pill fs-6 fw-semibold">
                                <iconify-icon icon="lucide:calendar-check" class="me-2"></iconify-icon>
                                Reservasi Saya
                            </a>

                            <a href="#studios" class="btn btn-outline-light px-4 py-3 rounded-pill fs-6 fw-semibold">
                                <iconify-icon icon="lucide:music" class="me-2"></iconify-icon>
                                Cek Studio
                            </a>
                        @else
                            {{-- Tombol Cek Jadwal yang diminta --}}
                            <a href="#studios" class="btn px-4 py-3 rounded-pill hstack gap-3 shadow-lg"
                               style="background: var(--bs-primary, #C77DCE); color: #ffffff; font-weight: 700; font-size: 1rem;">
                                <span>Cek Jadwal & Studio</span>
                                <span class="bg-white rounded-circle d-flex align-items-center justify-content-center"
                                      style="width: 32px; height: 32px;">
                                    <iconify-icon icon="lucide:calendar" class="fs-6 text-dark"></iconify-icon>
                                </span>
                            </a>

                            <a href="{{ route('pelanggan.login') }}" class="btn btn-outline-light px-4 py-3 rounded-pill fs-6 fw-semibold">
                                <iconify-icon icon="lucide:log-in" class="me-2"></iconify-icon>
                                Masuk untuk Booking
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            {{-- Stat Cards Mini di bawah Hero --}}
            <div class="row g-4 mt-6 pt-6 border-top border-secondary border-opacity-25" data-aos="fade-up" data-aos-delay="400">
                <div class="col-6 col-md-3">
                    <div class="text-white">
                        <h3 class="fw-bold mb-1 text-primary">{{ $studios->count() }} Pilihan</h3>
                        <p class="text-white text-opacity-60 fs-7 mb-0">Studio Akustik Khusus</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-white">
                        <h3 class="fw-bold mb-1 text-primary">09:00 - 22:00</h3>
                        <p class="text-white text-opacity-60 fs-7 mb-0">Buka Setiap Hari</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-white">
                        <h3 class="fw-bold mb-1 text-primary">100% Anti Double</h3>
                        <p class="text-white text-opacity-60 fs-7 mb-0">Sistem Slot Otomatis</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-white">
                        <h3 class="fw-bold mb-1 text-primary">Full Gear</h3>
                        <p class="text-white text-opacity-60 fs-7 mb-0">Instrumen Siap Pakai</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ==================== DAFTAR STUDIO SECTION ==================== -->
    <section class="py-5 py-lg-11 py-xl-12 position-relative bg-light-gray" id="studios">
        <div class="container">
            {{-- Header Bagian Studio --}}
            <div class="row justify-content-between align-items-end mb-8 gap-4">
                <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="round-36 flex-shrink-0 text-dark rounded-circle bg-primary hstack justify-content-center fw-bold">01</span>
                        <span class="badge text-bg-dark px-3 py-2 fs-7">Pilihan Studio</span>
                    </div>
                    <h2 class="display-6 fw-bold mb-2">Daftar Studio Musik Positif</h2>
                    <p class="text-muted fs-5 mb-0">
                        Pilih studio yang paling sesuai dengan kebutuhan sesi latihan, jamming band, maupun rekaman karya musikmu.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end" data-aos="fade-left" data-aos-duration="1000">
                    <span class="text-muted fs-7 d-inline-block">
                        <iconify-icon icon="lucide:check-circle" class="text-primary me-1"></iconify-icon>
                        Semua studio dilengkapi AC & Soundproofing
                    </span>
                </div>
            </div>

            {{-- Grid Kartu Studio dari Database --}}
            <div class="row g-4">
                @forelse ($studios as $studio)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 150 }}" data-aos-duration="1000">
                        <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden d-flex flex-column"
                             style="background: #ffffff; transition: transform .3s ease, box-shadow .3s ease;">

                            {{-- Foto Studio --}}
                            <div class="position-relative overflow-hidden" style="height: 230px;">
                                @php
                                    // Fallback visual aesthetic image
                                    $defaultImages = [
                                        asset('assets-guest') . '/images/resources/resources-1.jpg',
                                        asset('assets-guest') . '/images/resources/resources-2.jpg',
                                        asset('assets-guest') . '/images/resources/resources-3.jpg',
                                    ];
                                    $studioImage = $studio->image ? asset($studio->image) : $defaultImages[$loop->index % count($defaultImages)];
                                @endphp
                                <img src="{{ $studioImage }}" alt="{{ $studio->name }}"
                                     class="w-100 h-100 object-fit-cover" style="transition: transform .4s ease;">

                                {{-- Badge Status --}}
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge bg-success text-white px-3 py-2 rounded-pill fs-8 shadow-sm">
                                        <iconify-icon icon="solar:check-circle-bold" class="me-1"></iconify-icon>
                                        {{ ucfirst($studio->status) }}
                                    </span>
                                </div>

                                {{-- Badge Kapasitas --}}
                                <div class="position-absolute bottom-0 end-0 m-3">
                                    <span class="badge text-bg-dark px-3 py-2 rounded-pill fs-8 shadow-sm d-flex align-items-center gap-1">
                                        <iconify-icon icon="solar:users-group-two-rounded-bold" class="text-primary"></iconify-icon>
                                        Kapasitas: {{ $studio->capacity ?? '-' }} Orang
                                    </span>
                                </div>
                            </div>

                            {{-- Konten Card --}}
                            <div class="card-body p-4 d-flex flex-column justify-content-between flex-grow-1">
                                <div>
                                    {{-- Nama Studio --}}
                                    <h4 class="fw-bold mb-2 text-dark">{{ $studio->name }}</h4>

                                    {{-- Harga Sewa --}}
                                    <div class="d-flex align-items-baseline gap-2 mb-3 pb-3 border-bottom">
                                        <span class="fs-4 fw-bold text-primary">
                                            Rp {{ number_format($studio->hourly_rate, 0, ',', '.') }}
                                        </span>
                                        <span class="text-muted fs-7">/ jam</span>
                                    </div>

                                    {{-- Fasilitas Studio --}}
                                    <div class="mb-4">
                                        <div class="d-flex align-items-center gap-2 mb-2 text-dark fw-semibold fs-7">
                                            <iconify-icon icon="solar:music-note-2-bold" class="text-primary fs-6"></iconify-icon>
                                            Fasilitas & Karakteristik:
                                        </div>
                                        <p class="text-muted fs-7 mb-3" style="line-height: 1.6;">
                                            {{ $studio->description ?? 'Dilengkapi sound system mutakhir, AC dingin, peredam suara ganda, dan instrumen lengkap.' }}
                                        </p>

                                        {{-- Fitur / Tags Fasilitas --}}
                                        <div class="d-flex flex-wrap gap-2">
                                            <span class="badge bg-light text-dark border fs-8 fw-medium">
                                                <iconify-icon icon="lucide:volume-x" class="text-primary me-1"></iconify-icon> Soundproof
                                            </span>
                                            <span class="badge bg-light text-dark border fs-8 fw-medium">
                                                <iconify-icon icon="lucide:wind" class="text-primary me-1"></iconify-icon> Full AC
                                            </span>
                                            <span class="badge bg-light text-dark border fs-8 fw-medium">
                                                <iconify-icon icon="lucide:mic" class="text-primary me-1"></iconify-icon> Recording Ready
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Tombol Booking --}}
                                <div class="pt-3 border-top mt-auto">
                                    @auth('pelanggan')
                                        <a href="{{ route('pelanggan.reservasi.create') }}?studio={{ $studio->id }}"
                                           class="btn w-100 justify-content-center py-3 rounded-pill fw-semibold shadow-sm"
                                           style="background: var(--bs-primary, #C77DCE); color: #ffffff;">
                                            <span>Booking Studio Ini</span>
                                            <iconify-icon icon="lucide:arrow-right" class="ms-2 fs-6"></iconify-icon>
                                        </a>
                                    @else
                                        <a href="{{ route('pelanggan.login') }}"
                                           class="btn btn-dark w-100 justify-content-center py-3 rounded-pill fw-semibold shadow-sm">
                                            <span>Login untuk Booking</span>
                                            <iconify-icon icon="lucide:arrow-right" class="ms-2 fs-6"></iconify-icon>
                                        </a>
                                    @endauth
                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-7">
                        <div class="p-5 bg-white rounded-4 shadow-sm d-inline-block">
                            <iconify-icon icon="solar:music-library-2-broken" class="fs-1 text-muted mb-3"></iconify-icon>
                            <h4 class="text-dark fw-bold">Belum ada studio yang aktif</h4>
                            <p class="text-muted mb-0">Silakan kembali beberapa saat lagi atau hubungi manajemen studio.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    <!-- ==================== PENGUMUMAN TERBIT SECTION ==================== -->
    <section class="py-5 py-lg-11 py-xl-12 position-relative bg-white" id="announcements">
        <div class="container">
            {{-- Header Bagian Pengumuman --}}
            <div class="row justify-content-between align-items-end mb-8 gap-4">
                <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="round-36 flex-shrink-0 text-dark rounded-circle bg-primary hstack justify-content-center fw-bold">02</span>
                        <span class="badge text-bg-dark px-3 py-2 fs-7">Info & Pengumuman</span>
                    </div>
                    <h2 class="display-6 fw-bold mb-2">Pengumuman & Promo Terkini</h2>
                    <p class="text-muted fs-5 mb-0">
                        Ikuti perkembangan kabar studio, jadwal perawatan berkala, serta penawaran spesial untuk para musisi.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end" data-aos="fade-left" data-aos-duration="1000">
                    <span class="badge bg-primary bg-opacity-10 border border-primary border-opacity-25 px-3 py-2 fs-7 rounded-pill text-primary" style="font-weight: 600;">
                        <iconify-icon icon="solar:bell-bing-bold" class="me-1"></iconify-icon>
                        {{ $announcements->count() }} Pengumuman Aktif
                    </span>
                </div>
            </div>

            {{-- Grid Kartu Pengumuman --}}
            <div class="row g-4">
                @forelse ($announcements as $announcement)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 150 }}" data-aos-duration="1000">
                        <div class="card h-100 border rounded-4 p-4 shadow-sm d-flex flex-column justify-content-between"
                             style="background: #ffffff; border-color: #e5e7eb !important; transition: all .3s ease;">
                            <div>
                                {{-- Tanggal Terbit & Target Badge --}}
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted fs-8 d-flex align-items-center gap-1">
                                        <iconify-icon icon="lucide:calendar" class="text-primary"></iconify-icon>
                                        {{ $announcement->published_at ? $announcement->published_at->format('d M Y') : $announcement->created_at->format('d M Y') }}
                                    </span>
                                    <span class="badge rounded-pill bg-dark text-white px-3 py-1 fs-8">
                                        {{ strtoupper($announcement->target ?? 'Semua') }}
                                    </span>
                                </div>

                                {{-- Judul Pengumuman --}}
                                <h4 class="fw-bold mb-3 text-dark fs-5" style="line-height: 1.4;">
                                    {{ $announcement->title }}
                                </h4>

                                {{-- Isi Pengumuman --}}
                                <p class="text-muted fs-7 mb-4" style="line-height: 1.6;">
                                    {{ Str::limit($announcement->content, 180) }}
                                </p>
                            </div>

                            {{-- Footer Card Pengumuman --}}
                            <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="round-32 rounded-circle bg-light d-flex align-items-center justify-content-center text-dark fw-bold fs-8">
                                        PV
                                    </div>
                                    <span class="fs-8 text-muted">Admin PositiVibe</span>
                                </div>

                                <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 fs-8"
                                        data-bs-toggle="modal" data-bs-target="#announcementModal{{ $announcement->id }}">
                                    Baca Lengkap
                                </button>
                            </div>
                        </div>

                        {{-- Modal Baca Pengumuman Lengkap --}}
                        <div class="modal fade" id="announcementModal{{ $announcement->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $announcement->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <div class="modal-header border-bottom p-4">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <span class="badge bg-primary text-dark rounded-pill px-3 py-1 fs-8">
                                                    {{ strtoupper($announcement->target ?? 'Semua') }}
                                                </span>
                                                <span class="text-muted fs-8">
                                                    {{ $announcement->published_at ? $announcement->published_at->format('d F Y, H:i') : $announcement->created_at->format('d F Y') }} WIB
                                                </span>
                                            </div>
                                            <h4 class="modal-title fw-bold text-dark" id="modalLabel{{ $announcement->id }}">
                                                {{ $announcement->title }}
                                            </h4>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4 fs-6 text-dark" style="line-height: 1.8; white-space: pre-line;">
                                        {{ $announcement->content }}
                                    </div>
                                    <div class="modal-footer border-top p-3 bg-light rounded-bottom-4">
                                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="col-12 text-center py-7">
                        <div class="p-5 bg-light rounded-4 d-inline-block">
                            <iconify-icon icon="solar:bell-broken" class="fs-1 text-muted mb-3"></iconify-icon>
                            <h4 class="text-dark fw-bold">Belum ada pengumuman baru</h4>
                            <p class="text-muted mb-0">Semua info terbaru dari studio akan muncul di halaman ini.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    <!-- ==================== KEUNGGULAN / KENAPA KAMI ==================== -->
    <section class="py-5 py-lg-11 py-xl-12 bg-dark text-white position-relative" id="features">
        <div class="container">
            <div class="row justify-content-between align-items-center mb-9">
                <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="round-36 flex-shrink-0 text-dark rounded-circle bg-primary hstack justify-content-center fw-bold">03</span>
                        <span class="badge bg-secondary text-white px-3 py-2 fs-7">Keunggulan</span>
                    </div>
                    <h2 class="display-6 fw-bold text-white mb-3">Kenapa Bermusik di PositiVibe?</h2>
                    <p class="text-white text-opacity-70 fs-5 mb-0">
                        Kami berkomitmen memberikan ruang kreasi yang bebas distorsi, nyaman, dan terawat bagi setiap insan musik.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                        <div class="round-52 rounded-circle bg-primary text-dark d-flex align-items-center justify-content-center mb-4 fs-4">
                            <iconify-icon icon="lucide:volume-2"></iconify-icon>
                        </div>
                        <h4 class="text-white fw-bold mb-2">Akustik Presisi</h4>
                        <p class="text-white text-opacity-60 fs-7 mb-0">Treatment dinding dan sudut ruang dioptimasi untuk respons audio jernih tanpa gema liar.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                        <div class="round-52 rounded-circle bg-primary text-dark d-flex align-items-center justify-content-center mb-4 fs-4">
                            <iconify-icon icon="lucide:guitar"></iconify-icon>
                        </div>
                        <h4 class="text-white fw-bold mb-2">Gear Original</h4>
                        <p class="text-white text-opacity-60 fs-7 mb-0">Peralatan instrumen dari brand terpercaya: Marshall, Pearl, Fender, Yamaha, dan Shure.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                        <div class="round-52 rounded-circle bg-primary text-dark d-flex align-items-center justify-content-center mb-4 fs-4">
                            <iconify-icon icon="lucide:clock"></iconify-icon>
                        </div>
                        <h4 class="text-white fw-bold mb-2">Jadwal Real-Time</h4>
                        <p class="text-white text-opacity-60 fs-7 mb-0">Sistem reservasi slot terkunci otomatis. Bebas rasa cemas dari bentrok jam latihan.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                        <div class="round-52 rounded-circle bg-primary text-dark d-flex align-items-center justify-content-center mb-4 fs-4">
                            <iconify-icon icon="lucide:headphones"></iconify-icon>
                        </div>
                        <h4 class="text-white fw-bold mb-2">Operator Standby</h4>
                        <p class="text-white text-opacity-60 fs-7 mb-0">Kru sound engineer ramah siap membantu setting mixer dan instrumen dari awal sesi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
