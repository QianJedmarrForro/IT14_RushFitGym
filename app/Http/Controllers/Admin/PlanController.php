<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlanRequest;
use App\Models\MembershipPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        return view('admin.plans', ['plans' => MembershipPlan::query()->withCount('transactions')->orderBy('duration_days')->get()]);
    }

    public function create(): View
    {
        return view('admin.plan-form');
    }

    public function store(StorePlanRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $baseSlug = Str::slug($validated['name'], '_');
        $slug = $baseSlug;
        $suffix = 2;
        while (MembershipPlan::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'_'.$suffix++;
        }

        MembershipPlan::create([
            ...$validated,
            'slug' => $slug,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.plans.index')->with('status', 'Membership plan created successfully.');
    }
}
