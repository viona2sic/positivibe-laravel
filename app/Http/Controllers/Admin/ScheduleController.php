<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GenerateScheduleRequest;
use App\Models\Studio;
use App\Models\StudioSchedule;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $studioId = $request->input('studio_id', '');
        $date     = (string) $request->input('date', '');
        $status   = (string) $request->input('status', '');
        $search   = trim((string) $request->input('q', ''));

        $schedules = StudioSchedule::with('studio')
            ->withExists('reservationSlots')
            ->when($studioId !== '', fn ($q) => $q->where('studio_id', (int) $studioId))
            ->when($date !== '', fn ($q) => $q->whereDate('date', $date))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('studio', fn ($sq) => $sq->where('name', 'like', "%{$search}%"))
                        ->orWhere('start_time', 'like', "%{$search}%")
                        ->orWhere('end_time', 'like', "%{$search}%");
                });
            })
            ->orderBy('date', 'asc')
            ->orderBy('studio_id', 'asc')
            ->orderBy('start_time', 'asc')
            ->paginate(15)
            ->withQueryString();

        $studios = Studio::orderBy('id', 'asc')->get();

        $counts = [
            'all'         => StudioSchedule::count(),
            'available'   => StudioSchedule::where('status', 'available')->count(),
            'booked'      => StudioSchedule::where('status', 'booked')->count(),
            'maintenance' => StudioSchedule::where('status', 'maintenance')->count(),
        ];

        return view('admin.schedules.index', compact(
            'schedules',
            'studios',
            'studioId',
            'date',
            'status',
            'search',
            'counts'
        ));
    }

    public function generate(GenerateScheduleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $studio    = Studio::findOrFail($validated['studio_id']);
        $date      = Carbon::parse($validated['date'])->toDateString();
        $price     = $validated['price'] !== null ? (float) $validated['price'] : (float) $studio->hourly_rate;

        $created = 0;
        for ($hour = (int) $validated['start_hour']; $hour < (int) $validated['end_hour']; $hour++) {
            $startTime = sprintf('%02d:00:00', $hour);
            $endTime   = sprintf('%02d:00:00', $hour + 1);

            $exists = StudioSchedule::where('studio_id', $studio->id)
                ->whereDate('date', $date)
                ->where('start_time', $startTime)
                ->exists();

            if (! $exists) {
                StudioSchedule::create([
                    'studio_id'  => $studio->id,
                    'date'       => $date,
                    'start_time' => $startTime,
                    'end_time'   => $endTime,
                    'price'      => $price,
                    'status'     => $validated['status'],
                ]);
                $created++;
            }
        }

        return redirect()
            ->route('admin.schedules.index', ['studio_id' => $studio->id, 'date' => $date])
            ->with('success', "{$created} slot jadwal berhasil dibuat untuk {$studio->name} pada {$date}.");
    }

    public function toggleBlock(StudioSchedule $schedule): RedirectResponse
    {
        if ($schedule->status === 'booked' || $schedule->reservationSlots()->exists()) {
            return back()->with('error', 'Slot yang sudah dipesan pelanggan tidak dapat diblokir atau dibuka.');
        }

        $newStatus = $schedule->status === 'maintenance' ? 'available' : 'maintenance';
        $schedule->update(['status' => $newStatus]);

        $label = $newStatus === 'maintenance' ? 'diblokir (maintenance)' : 'dibuka kembali (tersedia)';

        return back()->with('success', "Slot {$schedule->date?->format('d M Y')} jam " . substr($schedule->start_time, 0, 5) . " berhasil {$label}.");
    }

    public function destroy(StudioSchedule $schedule): RedirectResponse
    {
        if ($schedule->status === 'booked' || $schedule->reservationSlots()->exists()) {
            return back()->with('error', 'Slot yang sudah dipesan pelanggan tidak dapat dihapus.');
        }

        $schedule->delete();

        return back()->with('success', 'Slot jadwal berhasil dihapus.');
    }
}
