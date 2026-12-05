<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $status = (string) $request->input('status', '');

        $announcements = Announcement::with('author')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($status === 'published', fn ($q) => $q->where('is_published', true))
            ->when($status === 'draft', fn ($q) => $q->where('is_published', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all'       => Announcement::count(),
            'published' => Announcement::where('is_published', true)->count(),
            'draft'     => Announcement::where('is_published', false)->count(),
        ];

        return view('admin.announcements.index', compact('announcements', 'search', 'status', 'counts'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $validated   = $request->validated();
        $isPublished = $validated['status'] === 'published';

        $publishedAt = null;
        if ($isPublished) {
            $publishedAt = !empty($validated['published_at'])
                ? Carbon::parse($validated['published_at'])
                : now();
        }

        Announcement::create([
            'user_admin_id' => Auth::guard('admin')->id(),
            'title'         => $validated['title'],
            'slug'          => $this->generateUniqueSlug($validated['title']),
            'content'       => $validated['content'],
            'target'        => $validated['target'],
            'is_published'  => $isPublished,
            'published_at'  => $publishedAt,
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman/agenda berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $validated   = $request->validated();
        $isPublished = $validated['status'] === 'published';

        $publishedAt = null;
        if ($isPublished) {
            if (!empty($validated['published_at'])) {
                $publishedAt = Carbon::parse($validated['published_at']);
            } else {
                $publishedAt = $announcement->published_at ?? now();
            }
        }

        $slug = $announcement->title === $validated['title']
            ? $announcement->slug
            : $this->generateUniqueSlug($validated['title'], $announcement->id);

        $announcement->update([
            'title'        => $validated['title'],
            'slug'         => $slug,
            'content'      => $validated['content'],
            'target'       => $validated['target'],
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman/agenda berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman/agenda berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'pengumuman';
        $slug     = $baseSlug;
        $counter  = 1;

        while (
            Announcement::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
