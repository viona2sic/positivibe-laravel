<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use App\Models\Announcement;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda guest dengan daftar studio aktif
     * dan pengumuman yang berstatus terbit.
     */
    public function index(): View
    {
        $studios = Studio::where('status', 'active')
            ->orderBy('id', 'asc')
            ->get();

        $announcements = Announcement::where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('guest.dashboard', compact('studios', 'announcements'));
    }
}
