@extends('layouts.guest.app')

@section('title', 'Buat Reservasi Studio – PositiVibe Studio')

@push('css')
<style>
    .slot-btn {
        border: 1.5px solid #e2d4e6;
        background: #ffffff;
        color: #301B35;
        border-radius: 12px;
        padding: 12px 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .slot-btn.slot-tersedia:hover {
        border-color: #C77DCE;
        background: #F9EFFA;
        transform: translateY(-1px);
    }
    .slot-btn.slot-dipilih {
        border-color: #713C75;
        background: #C77DCE;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(199, 125, 206, 0.35);
    }
    .slot-btn.slot-dipilih .slot-status-text,
    .slot-btn.slot-dipilih .slot-price-text {
        color: rgba(255, 255, 255, 0.9) !important;
    }
    .slot-btn.slot-terisi {
        border-color: #e5e7eb;
        background: #f3f4f6;
        color: #9ca3af;
        cursor: not-allowed;
        opacity: 0.75;
    }
</style>
@endpush

@section('content')
<section class="py-11 bg-light-gray" style="min-height: 85vh;">
    <div class="container">

        {{-- Header --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-6">
            <div>
                <span class="badge text-bg-dark mb-2">Booking Online</span>
                <h2 class="fw-bold mb-1 text-dark">Reservasi Studio Musik</h2>
                <p class="text-muted mb-0">Pilih studio, tanggal, durasi, dan slot jam yang tersedia.</p>
            </div>
            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-outline-dark rounded-pill px-4">
                <iconify-icon icon="lucide:arrow-left" class="me-1"></iconify-icon> Kembali ke Dashboard
            </a>
        </div>

        {{-- Alert Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-4 mb-5 border-0 shadow-sm p-4">
                <div class="d-flex align-items-center gap-2 fw-bold mb-2">
                    <iconify-icon icon="lucide:alert-circle" class="fs-5"></iconify-icon>
                    <span>Mohon periksa kembali pesanan Anda:</span>
                </div>
                <ul class="mb-0 ps-4 fs-7">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($studios->isEmpty())
            <div class="card border-0 rounded-4 shadow-sm p-5 text-center">
                <h4 class="fw-bold text-dark">Belum ada studio aktif</h4>
                <p class="text-muted mb-0">Silakan coba lagi nanti atau hubungi admin PositiVibe Studio.</p>
            </div>
        @else
            <form method="POST" action="{{ route('pelanggan.reservasi.store') }}" id="reservationForm">
                @csrf

                <div class="row g-4 align-items-start">
                    {{-- Kolom Kiri: Pilihan Studio, Tanggal, Durasi, Slot & Alat --}}
                    <div class="col-lg-8 d-flex flex-column gap-4">

                        {{-- Step 1: Pilih Studio, Tanggal & Durasi --}}
                        <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                            <h5 class="fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                                <span class="round-32 rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fs-7 fw-bold">1</span>
                                Pilih Studio, Tanggal &amp; Durasi
                            </h5>

                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label for="studio_id" class="form-label fw-semibold fs-7 text-dark">Studio</label>
                                    <select id="studio_id" name="studio_id" class="form-select py-2 rounded-3" required>
                                        @foreach ($studios as $studio)
                                            <option value="{{ $studio->id }}"
                                                    data-rate="{{ (float) $studio->hourly_rate }}"
                                                    data-name="{{ $studio->name }}"
                                                    @selected((int) old('studio_id', $selectedStudio?->id) === $studio->id)>
                                                {{ $studio->name }} (Rp {{ number_format($studio->hourly_rate, 0, ',', '.') }}/jam)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="date" class="form-label fw-semibold fs-7 text-dark">Tanggal Main</label>
                                    <input
                                        type="date"
                                        id="date"
                                        name="date"
                                        value="{{ old('date', $selectedDate) }}"
                                        min="{{ now()->toDateString() }}"
                                        class="form-control py-2 rounded-3"
                                        required
                                    />
                                </div>

                                <div class="col-md-3">
                                    <label for="duration" class="form-label fw-semibold fs-7 text-dark">Durasi</label>
                                    <select id="duration" name="duration" class="form-select py-2 rounded-3" required>
                                        @for ($d = 1; $d <= 6; $d++)
                                            <option value="{{ $d }}" @selected((int) old('duration', 1) === $d)>
                                                {{ $d }} Jam
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Step 2: Pilih Slot Jam --}}
                        <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                                <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                    <span class="round-32 rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fs-7 fw-bold">2</span>
                                    Pilih Slot Jam Mulai
                                </h5>

                                {{-- Legenda Status Slot --}}
                                <div class="d-flex flex-wrap align-items-center gap-3 fs-8">
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <span class="d-inline-block rounded-circle border" style="width:12px;height:12px;background:#fff;border-color:#C77DCE!important;"></span>
                                        Tersedia
                                    </span>
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <span class="d-inline-block rounded-circle" style="width:12px;height:12px;background:#C77DCE;"></span>
                                        Dipilih
                                    </span>
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <span class="d-inline-block rounded-circle" style="width:12px;height:12px;background:#d1d5db;"></span>
                                        Terisi
                                    </span>
                                </div>
                            </div>

                            <p class="text-muted fs-7 mb-3">
                                Klik jam mulai yang tersedia. Sistem akan otomatis memilih slot berurutan sesuai durasi (<strong id="durationHint">{{ old('duration', 1) }}</strong> jam).
                            </p>

                            <div id="slotAlert" class="alert alert-warning rounded-3 py-2 px-3 fs-7 d-none mb-3"></div>

                            <div id="slotsGrid" class="row g-2">
                                @foreach ($slots as $slot)
                                    <div class="col-6 col-sm-4 col-md-3">
                                        <button
                                            type="button"
                                            class="slot-btn w-100 {{ $slot['available'] ? 'slot-tersedia' : 'slot-terisi' }}"
                                            data-id="{{ $slot['id'] }}"
                                            data-label="{{ $slot['label'] }}"
                                            data-price="{{ $slot['price'] }}"
                                            data-available="{{ $slot['available'] ? '1' : '0' }}"
                                            {{ $slot['available'] ? '' : 'disabled' }}
                                        >
                                            <div class="fw-bold fs-7">{{ $slot['label'] }}</div>
                                            <div class="slot-status-text fs-8 mt-1 {{ $slot['available'] ? 'text-success' : 'text-muted' }}">
                                                {{ $slot['available'] ? 'Tersedia' : 'Terisi' }}
                                            </div>
                                            <div class="slot-price-text fs-8 text-muted">
                                                Rp {{ number_format($slot['price'], 0, ',', '.') }}
                                            </div>
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Hidden inputs untuk schedule_ids[] --}}
                            <div id="selectedSlotInputs"></div>
                        </div>

                        {{-- Step 3: Alat Tambahan (Opsional) --}}
                        <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white">
                            <h5 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2">
                                <span class="round-32 rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fs-7 fw-bold">3</span>
                                Sewa Alat Tambahan <span class="fs-7 fw-normal text-muted">(Opsional)</span>
                            </h5>
                            <p class="text-muted fs-7 mb-4">Tambahkan instrumen atau perlengkapan ekstra jika diperlukan.</p>

                            @if ($equipments->isEmpty())
                                <p class="text-muted fs-7 mb-0">Tidak ada alat tambahan yang tersedia saat ini.</p>
                            @else
                                <div class="d-flex flex-column gap-3">
                                    @foreach ($equipments as $eq)
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 rounded-3 border">
                                            <div>
                                                <div class="fw-bold text-dark fs-7">{{ $eq->name }}</div>
                                                <div class="text-muted fs-8">
                                                    Rp {{ number_format($eq->rental_price, 0, ',', '.') }} / unit • Stok tersedia: {{ $eq->stock }}
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2" style="width: 130px;">
                                                <label for="eq_{{ $eq->id }}" class="fs-8 text-muted mb-0">Qty:</label>
                                                <input
                                                    type="number"
                                                    id="eq_{{ $eq->id }}"
                                                    name="equipment[{{ $eq->id }}]"
                                                    value="{{ old("equipment.{$eq->id}", 0) }}"
                                                    min="0"
                                                    max="{{ $eq->stock }}"
                                                    data-price="{{ (float) $eq->rental_price }}"
                                                    data-name="{{ $eq->name }}"
                                                    class="form-control form-control-sm text-center equipment-qty"
                                                />
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-4">
                                <label for="notes" class="form-label fw-semibold fs-7 text-dark">Catatan Tambahan <span class="text-muted fw-normal">(Opsional)</span></label>
                                <textarea id="notes" name="notes" rows="2" class="form-control rounded-3" placeholder="Contoh: Butuh setting ampli gitar untuk musik rock...">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                    </div>

                    {{-- Kolom Kanan: Ringkasan Biaya & Submit --}}
                    <div class="col-lg-4">
                        <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white sticky-top" style="top: 90px;">
                            <h5 class="fw-bold text-dark mb-4">Ringkasan Reservasi</h5>

                            <div class="d-flex flex-column gap-2 fs-7 mb-4 pb-4 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Studio:</span>
                                    <span class="fw-semibold text-dark text-end" id="summaryStudio">{{ $selectedStudio?->name ?? '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Tanggal:</span>
                                    <span class="fw-semibold text-dark" id="summaryDate">{{ $selectedDate }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Durasi:</span>
                                    <span class="fw-semibold text-dark" id="summaryDuration">{{ old('duration', 1) }} Jam</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-start">
                                    <span class="text-muted">Slot Dipilih:</span>
                                    <span class="fw-semibold text-primary text-end" id="summarySlots">Belum dipilih</span>
                                </div>
                            </div>

                            <div class="d-flex flex-column gap-2 fs-7 mb-4 pb-4 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Biaya Sewa Studio:</span>
                                    <span class="fw-semibold text-dark" id="summaryStudioCost">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Biaya Alat Tambahan:</span>
                                    <span class="fw-semibold text-dark" id="summaryEquipmentCost">Rp 0</span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-bold text-dark fs-6">Total Biaya</span>
                                <span class="fw-bold text-primary fs-4" id="summaryTotal">Rp 0</span>
                            </div>

                            <button type="submit" id="submitBtn" class="btn btn-primary w-100 justify-content-center py-3 rounded-pill fw-semibold" disabled>
                                <span>Konfirmasi Reservasi</span>
                                <iconify-icon icon="lucide:check-circle" class="ms-2 fs-6"></iconify-icon>
                            </button>

                            <p class="text-muted fs-8 text-center mt-3 mb-0">
                                Slot akan dikunci selama 1 jam (<code>expires_at</code>) menunggu pembayaran.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        @endif

    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const studioSelect = document.getElementById('studio_id');
    const dateInput = document.getElementById('date');
    const durationSelect = document.getElementById('duration');
    const slotsGrid = document.getElementById('slotsGrid');
    const slotAlert = document.getElementById('slotAlert');
    const selectedInputsContainer = document.getElementById('selectedSlotInputs');
    const submitBtn = document.getElementById('submitBtn');

    if (!studioSelect || !slotsGrid) return;

    let selectedIds = @json(array_map('intval', old('schedule_ids', [])));

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function showAlert(msg) {
        if (!msg) {
            slotAlert.classList.add('d-none');
            slotAlert.textContent = '';
            return;
        }
        slotAlert.textContent = msg;
        slotAlert.classList.remove('d-none');
    }

    function getSlotButtons() {
        return Array.from(slotsGrid.querySelectorAll('.slot-btn'));
    }

    function updateSummary() {
        const duration = parseInt(durationSelect.value || '1', 10);
        const studioOpt = studioSelect.options[studioSelect.selectedIndex];
        document.getElementById('summaryStudio').textContent = studioOpt?.dataset.name || '-';
        document.getElementById('summaryDate').textContent = dateInput.value || '-';
        document.getElementById('summaryDuration').textContent = duration + ' Jam';
        document.getElementById('durationHint').textContent = duration;

        const buttons = getSlotButtons();
        const selectedButtons = buttons.filter(btn => selectedIds.includes(parseInt(btn.dataset.id, 10)));

        selectedInputsContainer.innerHTML = '';
        let studioCost = 0;
        const labels = [];

        buttons.forEach(btn => {
            const id = parseInt(btn.dataset.id, 10);
            const isAvailable = btn.dataset.available === '1';
            if (!isAvailable) return;

            const statusEl = btn.querySelector('.slot-status-text');
            if (selectedIds.includes(id)) {
                btn.classList.remove('slot-tersedia');
                btn.classList.add('slot-dipilih');
                if (statusEl) statusEl.textContent = 'Dipilih';
            } else {
                btn.classList.remove('slot-dipilih');
                btn.classList.add('slot-tersedia');
                if (statusEl) statusEl.textContent = 'Tersedia';
            }
        });

        selectedButtons.forEach(btn => {
            const id = btn.dataset.id;
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'schedule_ids[]';
            input.value = id;
            selectedInputsContainer.appendChild(input);

            studioCost += parseFloat(btn.dataset.price || '0');
            labels.push(btn.dataset.label);
        });

        let equipmentCost = 0;
        document.querySelectorAll('.equipment-qty').forEach(inp => {
            const qty = Math.max(0, parseInt(inp.value || '0', 10));
            const price = parseFloat(inp.dataset.price || '0');
            equipmentCost += qty * price;
        });

        document.getElementById('summarySlots').textContent = labels.length ? labels.join(', ') : 'Belum dipilih';
        document.getElementById('summaryStudioCost').textContent = formatRupiah(studioCost);
        document.getElementById('summaryEquipmentCost').textContent = formatRupiah(equipmentCost);
        document.getElementById('summaryTotal').textContent = formatRupiah(studioCost + equipmentCost);

        submitBtn.disabled = selectedButtons.length !== duration;
    }

    function bindSlotClicks() {
        const buttons = getSlotButtons();
        buttons.forEach((btn, idx) => {
            btn.addEventListener('click', function () {
                if (btn.dataset.available !== '1') return;

                const duration = parseInt(durationSelect.value || '1', 10);
                const slice = buttons.slice(idx, idx + duration);

                if (slice.length < duration) {
                    showAlert(`Durasi ${duration} jam tidak mencukupi dari jam ${btn.dataset.label} karena mendekati jam tutup.`);
                    return;
                }

                const hasUnavailable = slice.some(b => b.dataset.available !== '1');
                if (hasUnavailable) {
                    showAlert(`Slot berurutan untuk ${duration} jam mulai ${btn.dataset.label} ada yang sudah terisi. Pilih jam lain.`);
                    return;
                }

                showAlert('');
                selectedIds = slice.map(b => parseInt(b.dataset.id, 10));
                updateSummary();
            });
        });
    }

    async function fetchSlots() {
        const studioId = studioSelect.value;
        const dateVal = dateInput.value;
        if (!studioId || !dateVal) return;

        showAlert('');
        selectedIds = [];
        slotsGrid.innerHTML = '<div class="col-12 text-center py-4 text-muted fs-7">Memuat jadwal slot...</div>';

        try {
            const url = `{{ route('pelanggan.reservasi.slots') }}?studio_id=${encodeURIComponent(studioId)}&date=${encodeURIComponent(dateVal)}`;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();

            if (!res.ok) {
                throw new Error(data.message || 'Gagal memuat slot.');
            }

            slotsGrid.innerHTML = data.slots.map(slot => {
                const cls = slot.available ? 'slot-tersedia' : 'slot-terisi';
                const statusText = slot.available ? 'Tersedia' : 'Terisi';
                const statusColor = slot.available ? 'text-success' : 'text-muted';
                const disabledAttr = slot.available ? '' : 'disabled';
                return `
                    <div class="col-6 col-sm-4 col-md-3">
                        <button type="button"
                            class="slot-btn w-100 ${cls}"
                            data-id="${slot.id}"
                            data-label="${slot.label}"
                            data-price="${slot.price}"
                            data-available="${slot.available ? '1' : '0'}"
                            ${disabledAttr}>
                            <div class="fw-bold fs-7">${slot.label}</div>
                            <div class="slot-status-text fs-8 mt-1 ${statusColor}">${statusText}</div>
                            <div class="slot-price-text fs-8 text-muted">${formatRupiah(slot.price)}</div>
                        </button>
                    </div>
                `;
            }).join('');

            bindSlotClicks();
            updateSummary();
        } catch (err) {
            slotsGrid.innerHTML = `<div class="col-12 text-center py-4 text-danger fs-7">${err.message}</div>`;
            updateSummary();
        }
    }

    studioSelect.addEventListener('change', fetchSlots);
    dateInput.addEventListener('change', fetchSlots);
    durationSelect.addEventListener('change', function () {
        showAlert('');
        selectedIds = [];
        updateSummary();
    });
    document.querySelectorAll('.equipment-qty').forEach(inp => {
        inp.addEventListener('input', updateSummary);
    });

    bindSlotClicks();
    updateSummary();
});
</script>
@endpush
