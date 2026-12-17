<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function __invoke(): View
    {
        $now = now()->toImmutable();
        $today = $now->setTimezone('Asia/Manila')->startOfDay();

        return view('admin.overview', [
            'today' => $today,
            'totalMembers' => User::query()->where('role', 'member')->count(),
            'activeSubscriptions' => User::query()->where('role', 'member')->where('approval_status', 'approved')->where('membership_ends_at', '>', $now)->count(),
            'availableCoaches' => User::query()->where('role', 'coach')->where('available_for_assignments', true)->count(),
            'attendances' => Attendance::query()->with('member:id,name')
                ->where('checked_in_at', '>=', $today->utc())
                ->where('checked_in_at', '<', $today->addDay()->utc())
                ->latest('checked_in_at')->limit(12)->get(),
            'expiringMembers' => User::query()->where('role', 'member')
                ->where('membership_ends_at', '>', $now)
                ->where('membership_ends_at', '<=', $now->addDays(3))
                ->orderBy('membership_ends_at')->get(),
        ]);
    }
}
