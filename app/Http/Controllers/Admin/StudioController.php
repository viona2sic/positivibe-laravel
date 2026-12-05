<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudioRequest;
use App\Http\Requests\Admin\UpdateStudioRequest;
use App\Models\Studio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudioController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');

        $studios = Studio::withCount('reservations')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all'         => Studio::count(),
            'active'      => Studio::where('status', 'active')->count(),
            'maintenance' => Studio::where('status', 'maintenance')->count(),
            'inactive'    => Studio::where('status', 'inactive')->count(),
        ];

        return view('admin.studios.index', compact('studios', 'search', 'status', 'counts'));
    }

    public function create(): View
    {
        return view('admin.studios.create');
    }

    public function store(StoreStudioRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'));
        }

        Studio::create([
            'name'        => $validated['name'],
            'slug'        => $this->generateUniqueSlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'hourly_rate' => $validated['hourly_rate'],
            'capacity'    => $validated['capacity'] ?? null,
            'image'       => $imagePath,
            'status'      => $validated['status'],
        ]);

        return redirect()
            ->route('admin.studios.index')
            ->with('success', 'Studio baru berhasil ditambahkan dan siap tampil di halaman guest.');
    }

    public function edit(Studio $studio): View
    {
        return view('admin.studios.edit', compact('studio'));
    }

    public function update(UpdateStudioRequest $request, Studio $studio): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $studio->image;

        if ($request->boolean('remove_image') && $studio->image) {
            $this->deleteImage($studio->image);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($studio->image) {
                $this->deleteImage($studio->image);
            }
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $slug = $studio->name === $validated['name']
            ? $studio->slug
            : $this->generateUniqueSlug($validated['name'], $studio->id);

        $studio->update([
            'name'        => $validated['name'],
            'slug'        => $slug,
            'description' => $validated['description'] ?? null,
            'hourly_rate' => $validated['hourly_rate'],
            'capacity'    => $validated['capacity'] ?? null,
            'image'       => $imagePath,
            'status'      => $validated['status'],
        ]);

        return redirect()
            ->route('admin.studios.index')
            ->with('success', "Data studio \"{$studio->name}\" berhasil diperbarui.");
    }

    public function destroy(Studio $studio): RedirectResponse
    {
        if ($studio->reservations()->exists()) {
            return back()->with('error', "Studio \"{$studio->name}\" tidak dapat dihapus karena memiliki data reservasi. Ubah status menjadi Nonaktif jika ingin menyembunyikannya dari halaman guest.");
        }

        if ($studio->image) {
            $this->deleteImage($studio->image);
        }

        $name = $studio->name;
        $studio->delete();

        return redirect()
            ->route('admin.studios.index')
            ->with('success', "Studio \"{$name}\" berhasil dihapus.");
    }

    private function uploadImage(UploadedFile $file): string
    {
        $directory = public_path('uploads/studios');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/studios/' . $filename;
    }

    private function deleteImage(string $relativePath): void
    {
        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'studio';
        $slug     = $baseSlug;
        $counter  = 1;

        while (
            Studio::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
