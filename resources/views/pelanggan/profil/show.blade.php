@extends('layouts.guest.app')

@section('title', 'Profil Saya – PositiVibe Studio')

@section('content')
<section class="py-11 bg-light-gray" style="min-height: 85vh;">
    <div class="container">

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-6">
            <div>
                <span class="badge text-bg-dark mb-2">Pengaturan Akun</span>
                <h2 class="fw-bold text-dark mb-1">Profil Pelanggan</h2>
                <p class="text-muted mb-0">Kelola data pribadi, nama band, dan keamanan kata sandi akun Anda.</p>
            </div>
            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-outline-dark rounded-pill px-4">
                <iconify-icon icon="lucide:arrow-left" class="me-1"></iconify-icon> Kembali ke Dashboard
            </a>
        </div>

        <div class="row g-4">
            {{-- Kolom Kiri: Data Pribadi & Profil Band --}}
            <div class="col-lg-7">
                <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                    <h5 class="fw-bold text-dark mb-1">Data Pribadi &amp; Profil Band</h5>
                    <p class="text-muted fs-7 mb-4">Informasi ini digunakan untuk keperluan booking dan konfirmasi jadwal studio.</p>

                    @if (session('success'))
                        <div class="alert alert-success rounded-3 border-0 shadow-sm mb-4 p-3 fs-7">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pelanggan.profil.update') }}" class="d-flex flex-column gap-4">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold fs-7 text-dark">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $pelanggan->name) }}"
                                    class="form-control rounded-3 @error('name') is-invalid @enderror"
                                    required
                                />
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="band_name" class="form-label fw-semibold fs-7 text-dark">
                                    Nama Band / Grup Musik <span class="text-muted fw-normal">(Opsional)</span>
                                </label>
                                <input
                                    type="text"
                                    id="band_name"
                                    name="band_name"
                                    value="{{ old('band_name', $pelanggan->band_name) }}"
                                    class="form-control rounded-3 @error('band_name') is-invalid @enderror"
                                    placeholder="Contoh: The Midnight Echo"
                                />
                                @error('band_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold fs-7 text-dark">
                                    Alamat Email <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $pelanggan->email) }}"
                                    class="form-control rounded-3 @error('email') is-invalid @enderror"
                                    required
                                />
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold fs-7 text-dark">
                                    Nomor Telepon / WhatsApp
                                </label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $pelanggan->phone) }}"
                                    class="form-control rounded-3 @error('phone') is-invalid @enderror"
                                    placeholder="0812xxxxxxxx"
                                />
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="address" class="form-label fw-semibold fs-7 text-dark">Alamat</label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                class="form-control rounded-3 @error('address') is-invalid @enderror"
                                placeholder="Masukkan alamat lengkap Anda..."
                            >{{ old('address', $pelanggan->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn btn-primary px-5 py-3 rounded-pill fw-semibold">
                                Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Kolom Kanan: Ubah Kata Sandi --}}
            <div class="col-lg-5">
                <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                    <h5 class="fw-bold text-dark mb-1">Ubah Kata Sandi</h5>
                    <p class="text-muted fs-7 mb-4">Gunakan kata sandi minimal 6 karakter untuk menjaga keamanan akun.</p>

                    @if (session('success_password'))
                        <div class="alert alert-success rounded-3 border-0 shadow-sm mb-4 p-3 fs-7">
                            {{ session('success_password') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pelanggan.profil.password') }}" class="d-flex flex-column gap-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="form-label fw-semibold fs-7 text-dark">
                                Kata Sandi Saat Ini <span class="text-danger">*</span>
                            </label>
                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                class="form-control rounded-3 @error('current_password') is-invalid @enderror"
                                required
                            />
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="form-label fw-semibold fs-7 text-dark">
                                Kata Sandi Baru <span class="text-danger">*</span>
                            </label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control rounded-3 @error('password') is-invalid @enderror"
                                required
                            />
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="form-label fw-semibold fs-7 text-dark">
                                Konfirmasi Kata Sandi Baru <span class="text-danger">*</span>
                            </label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control rounded-3"
                                required
                            />
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn btn-dark w-100 justify-content-center py-3 rounded-pill fw-semibold">
                                Perbarui Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
