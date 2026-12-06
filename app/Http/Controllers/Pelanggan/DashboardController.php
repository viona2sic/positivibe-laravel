<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Studio;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $studios = Studio::where('status', 'active')
            ->orderBy('id', 'asc')
            ->get();

        $announcements = Announcement::where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('guest.dashboard', compact('pelanggan', 'studios', 'announcements'));
    }
}
