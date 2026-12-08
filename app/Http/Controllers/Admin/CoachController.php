<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCoachRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CoachController extends Controller
{
    public function index(): View
    {
        return view('admin.coaches', [
            'coaches' => User::query()->where('role', 'coach')->withCount('coachedMembers')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.coach-form');
    }

    public function store(StoreCoachRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $schedule = collect($validated['schedule'] ?? [])->filter(fn (array $day): bool => (bool) ($day['enabled'] ?? false))->map(fn (array $day): array => ['from' => $day['from'] ?? '08:00', 'until' => $day['until'] ?? '17:00'])->all();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'coach',
            'specialty' => $validated['specialty'],
            'coach_schedule' => $schedule,
            'available_for_assignments' => $request->boolean('available_for_assignments'),
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.coaches.index')->with('status', 'Coach account created successfully.');
    }
}
