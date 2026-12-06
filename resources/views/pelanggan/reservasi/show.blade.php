@extends('layouts.guest.app')

@section('title', 'Detail Reservasi ' . $reservation->booking_code . ' – PositiVibe Studio')

@section('content')
@php
    $display = $reservation->getDisplayStatus();
@endphp
<section class="py-11 bg-light-gray" style="min-height: 85vh;">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-6">
            <div>
                <span class="badge rounded-pill px-3 py-2 mb-2 {{ $display['badge'] }}">{{ $display['label'] }}</span>
                <h2 class="fw-bold text-dark mb-1">Kode Booking: {{ $reservation->booking_code }}</h2>
                <p class="text-muted mb-0">
                    @if ($display['key'] === 'menunggu_bayar' && $reservation->expires_at)
                        Batas waktu unggah bukti pembayaran hingga: <strong class="text-danger">{{ $reservation->expires_at->format('d M Y, H:i') }} WIB</strong>
                    @elseif ($display['key'] === 'verifikasi')
                        Bukti pembayaran sudah diterima dan sedang menunggu verifikasi admin.
                    @elseif ($display['key'] === 'lunas')
                        Pembayaran telah lunas. Tunjukkan kode booking saat tiba di studio.
                    @elseif ($display['key'] === 'kedaluwarsa')
                        Batas waktu pembayaran telah berakhir (kedaluwarsa).
                    @else
                        Detail lengkap pemesanan studio Anda.
                    @endif
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('pelanggan.riwayat.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                    &larr; Riwayat Reservasi
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-5 p-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-5 p-4">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-5 p-4">
                <div class="fw-bold mb-1">Gagal mengunggah bukti pembayaran:</div>
                <ul class="mb-0 ps-4 fs-7">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            {{-- Kolom Kiri --}}
            <div class="col-lg-7 d-flex flex-column gap-4">
                {{-- Info Studio & Slot --}}
                <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                    <h5 class="fw-bold text-dark mb-4">Informasi Studio &amp; Jadwal Slot</h5>
                    <div class="mb-3">
                        <span class="text-muted fs-7">Studio:</span>
                        <div class="fw-bold text-dark fs-5">{{ $reservation->studio?->name ?? '-' }}</div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-2 px-3">Tanggal</th>
                                    <th class="py-2">Jam Slot</th>
                                    <th class="py-2 px-3 text-end">Harga Slot</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservation->reservationSlots as $slot)
                                    <tr>
                                        <td class="px-3">{{ $slot->studioSchedule?->date?->format('d M Y') ?? '-' }}</td>
                                        <td>
                                            @if ($slot->studioSchedule)
                                                {{ substr($slot->studioSchedule->start_time, 0, 5) }} - {{ substr($slot->studioSchedule->end_time, 0, 5) }} WIB
                                            @endif
                                        </td>
                                        <td class="px-3 text-end fw-semibold">Rp {{ number_format($slot->price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Alat Tambahan --}}
                @if ($reservation->reservationEquipment->isNotEmpty())
                    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                        <h5 class="fw-bold text-dark mb-4">Alat Tambahan</h5>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-2 px-3">Nama Alat</th>
                                        <th class="py-2">Qty</th>
                                        <th class="py-2">Harga Satuan</th>
                                        <th class="py-2 px-3 text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reservation->reservationEquipment as $item)
                                        <tr>
                                            <td class="px-3">{{ $item->equipment?->name ?? '-' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}</td>
                                            <td class="px-3 text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                {{-- Riwayat Pembayaran untuk Reservasi Ini --}}
                @if ($reservation->payments->isNotEmpty())
                    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                        <h5 class="fw-bold text-dark mb-4">Riwayat Pembayaran</h5>
                        <div class="d-flex flex-column gap-3">
                            @foreach ($reservation->payments as $payment)
                                @php
                                    $payBadge = match($payment->payment_status) {
                                        'paid'   => 'bg-success text-white',
                                        'failed' => 'bg-danger text-white',
                                        default  => 'bg-info text-dark',
                                    };
                                    $payLabel = match($payment->payment_status) {
                                        'paid'   => 'Terverifikasi (Lunas)',
                                        'failed' => 'Ditolak',
                                        default  => 'Menunggu Verifikasi',
                                    };
                                @endphp
                                <div class="p-3 rounded-3 border">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                        <span class="fw-bold text-dark">{{ $payment->payment_code }}</span>
                                        <span class="badge rounded-pill px-3 py-1 fs-8 {{ $payBadge }}">{{ $payLabel }}</span>
                                    </div>
                                    <div class="fs-7 text-muted">
                                        Metode: <strong class="text-dark">{{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</strong>
                                        @if ($payment->payment_channel)
                                            ({{ $payment->payment_channel }})
                                        @endif
                                        • Nominal: <strong class="text-dark">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                                    </div>
                                    @if ($payment->payment_proof)
                                        <div class="mt-2">
                                            <a href="{{ asset($payment->payment_proof) }}" target="_blank" class="fs-8 fw-semibold text-primary text-decoration-underline">
                                                Lihat Bukti Pembayaran &rarr;
                                            </a>
                                        </div>
                                    @endif
                                    @if ($payment->notes)
                                        <div class="mt-2 fs-8 text-muted">Catatan: {{ $payment->notes }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan: Ringkasan Tagihan & Form Unggah Bukti Bayar --}}
            <div class="col-lg-5 d-flex flex-column gap-4">
                <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                    <h5 class="fw-bold text-dark mb-4">Ringkasan Tagihan</h5>
                    <div class="d-flex justify-content-between mb-3 fs-7">
                        <span class="text-muted">Sewa Studio:</span>
                        <span class="fw-semibold">Rp {{ number_format($reservation->reservationSlots->sum('price'), 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom fs-7">
                        <span class="text-muted">Alat Tambahan:</span>
                        <span class="fw-semibold">Rp {{ number_format($reservation->reservationEquipment->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-dark">Total Bayar</span>
                        <span class="fw-bold text-primary fs-4">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</span>
                    </div>
                    @if ($reservation->notes)
                        <div class="mt-2 p-3 rounded-3 bg-light fs-8 text-muted">
                            <strong>Catatan Pesanan:</strong> {{ $reservation->notes }}
                        </div>
                    @endif
                </div>

                @if ($display['key'] === 'menunggu_bayar')
                    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                        <h5 class="fw-bold text-dark mb-2">Unggah Bukti Pembayaran</h5>
                        <p class="text-muted fs-7 mb-4">
                            Transfer ke rekening <strong>BCA 1234567890 (a.n. PositiVibe Studio)</strong> atau QRIS, lalu unggah bukti bayar di bawah ini.
                        </p>

                        <form method="POST" action="{{ route('pelanggan.reservasi.payment.upload', $reservation) }}" enctype="multipart/form-data" class="d-flex flex-column gap-3">
                            @csrf

                            <div>
                                <label for="payment_method" class="form-label fw-semibold fs-7 text-dark">Metode Pembayaran <span class="text-danger">*</span></label>
                                <select id="payment_method" name="payment_method" class="form-select rounded-3" required>
                                    <option value="transfer_bank" @selected(old('payment_method') === 'transfer_bank')>Transfer Bank</option>
                                    <option value="qris" @selected(old('payment_method') === 'qris')>QRIS</option>
                                </select>
                            </div>

                            <div>
                                <label for="payment_channel" class="form-label fw-semibold fs-7 text-dark">Bank / E-Wallet</label>
                                <input type="text" id="payment_channel" name="payment_channel" value="{{ old('payment_channel') }}"
                                       class="form-control rounded-3" placeholder="Contoh: BCA, Mandiri, GoPay, QRIS" />
                            </div>

                            <div>
                                <label for="payment_proof" class="form-label fw-semibold fs-7 text-dark">
                                    File Bukti Bayar <span class="text-danger">*</span>
                                </label>
                                <input type="file" id="payment_proof" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf"
                                       class="form-control rounded-3 @error('payment_proof') is-invalid @enderror" required />
                                <div class="form-text fs-8">Format: JPG, PNG, atau PDF. Maksimal ukuran 5 MB.</div>
                            </div>

                            <div>
                                <label for="notes" class="form-label fw-semibold fs-7 text-dark">Catatan / Nama Pengirim</label>
                                <textarea id="notes" name="notes" rows="2" class="form-control rounded-3"
                                          placeholder="Contoh: Transfer a.n. Budi Santoso">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 justify-content-center py-3 rounded-pill fw-semibold mt-2">
                                <iconify-icon icon="lucide:upload" class="me-2 fs-6"></iconify-icon>
                                Unggah Bukti Bayar
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
