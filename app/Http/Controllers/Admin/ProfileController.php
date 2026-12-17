<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAdminPasswordRequest;
use App\Http\Requests\UpdateAdminProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        return view('admin.profile');
    }

    public function update(UpdateAdminProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return back()->with('status', 'Your administrator profile was updated.');
    }

    public function editPassword(): View
    {
        return view('admin.change-password');
    }

    public function updatePassword(UpdateAdminPasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'), 'must_change_password' => false,
            'temporary_password_expires_at' => null,
        ]);
        $request->session()->regenerate();

        return back()->with('status', 'Your password was changed successfully.');
    }
}
