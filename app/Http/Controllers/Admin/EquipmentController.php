<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEquipmentRequest;
use App\Http\Requests\Admin\UpdateEquipmentRequest;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        $search    = trim((string) $request->input('q', ''));
        $category  = (string) $request->input('category', '');
        $available = (string) $request->input('available', '');

        $equipments = Equipment::withCount('reservationEquipment')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($available === '1', fn ($q) => $q->where('is_available', true))
            ->when($available === '0', fn ($q) => $q->where('is_available', false))
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $categories = [
            'guitar'      => 'Gitar',
            'bass'        => 'Bass',
            'drum'        => 'Drum',
            'keyboard'    => 'Keyboard',
            'microphone'  => 'Mikrofon',
            'amplifier'   => 'Amplifier',
            'accessories' => 'Aksesoris',
            'general'     => 'Umum',
        ];

        return view('admin.equipment.index', compact('equipments', 'search', 'category', 'available', 'categories'));
    }

    public function create(): View
    {
        return view('admin.equipment.create');
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'));
        }

        Equipment::create([
            'name'         => $validated['name'],
            'category'     => $validated['category'],
            'description'  => $validated['description'] ?? null,
            'rental_price' => $validated['rental_price'],
            'stock'        => $validated['stock'],
            'condition'    => $validated['condition'],
            'image'        => $imagePath,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('admin.equipment.index')
            ->with('success', 'Alat sewa baru berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('admin.equipment.edit', compact('equipment'));
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $equipment->image;

        if ($request->boolean('remove_image') && $equipment->image) {
            $this->deleteImage($equipment->image);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($equipment->image) {
                $this->deleteImage($equipment->image);
            }
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $equipment->update([
            'name'         => $validated['name'],
            'category'     => $validated['category'],
            'description'  => $validated['description'] ?? null,
            'rental_price' => $validated['rental_price'],
            'stock'        => $validated['stock'],
            'condition'    => $validated['condition'],
            'image'        => $imagePath,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('admin.equipment.index')
            ->with('success', "Data alat \"{$equipment->name}\" berhasil diperbarui.");
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        if ($equipment->reservationEquipment()->exists()) {
            return back()->with('error', "Alat \"{$equipment->name}\" tidak dapat dihapus karena tercatat pada riwayat reservasi. Nonaktifkan ketersediaannya jika tidak lagi disewakan.");
        }

        if ($equipment->image) {
            $this->deleteImage($equipment->image);
        }

        $name = $equipment->name;
        $equipment->delete();

        return redirect()
            ->route('admin.equipment.index')
            ->with('success', "Alat \"{$name}\" berhasil dihapus.");
    }

    private function uploadImage(UploadedFile $file): string
    {
        $directory = public_path('uploads/equipment');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/equipment/' . $filename;
    }

    private function deleteImage(string $relativePath): void
    {
        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
