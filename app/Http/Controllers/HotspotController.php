<?php

namespace App\Http\Controllers;

use App\Models\HotspotActiveSession;
use App\Models\HotspotProfile;
use App\Models\HotspotUser;
use Illuminate\View\View;

class HotspotController extends Controller
{
    public function dashboard(): View
    {
        $totalProfiles = HotspotProfile::count();
        $totalUsers = HotspotUser::count();
        $activeUsers = HotspotUser::where('status', 'active')->count();
        $activeSessions = HotspotActiveSession::count();
        $recentSessions = HotspotActiveSession::with('user:id,username')->latest()->take(5)->get();

        return view('hotspot.dashboard', compact(
            'totalProfiles',
            'totalUsers',
            'activeUsers',
            'activeSessions',
            'recentSessions'
        ));
    }

    public function sessions(Request $request): View
    {
        $sessions = HotspotActiveSession::with('user:id,username')
            ->when($request->search, fn ($q, $s) => $q->whereHas('user', fn ($uq) => $uq->where('username', 'like', "%{$s}%")))
            ->latest()
            ->paginate(15);

        return view('hotspot.sessions', compact('sessions'));
    }
}
