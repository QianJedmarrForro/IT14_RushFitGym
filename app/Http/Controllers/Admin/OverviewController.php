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
        return view('admin.overview', [
            'totalMembers' => User::query()->where('role', 'member')->count(),
            'activeSubscriptions' => User::query()->where('role', 'member')->where('approval_status', 'approved')->where(fn ($query) => $query->whereNull('membership_ends_at')->orWhere('membership_ends_at', '>=', now()))->count(),
            'availableCoaches' => User::query()->where('role', 'coach')->where('available_for_assignments', true)->count(),
            'attendances' => Attendance::query()->with('member:id,name')->whereDate('checked_in_at', today())->latest('checked_in_at')->limit(12)->get(),
            'expiringMembers' => User::query()->where('role', 'member')->whereBetween('membership_ends_at', [now(), now()->addDays(3)])->orderBy('membership_ends_at')->get(),
        ]);
    }
}
