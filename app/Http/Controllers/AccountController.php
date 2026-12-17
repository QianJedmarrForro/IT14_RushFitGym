<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAccountPasswordRequest;
use App\Http\Requests\UpdateAccountProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function profile(Request $request): View
    {
        return view('account.profile', ['account' => $request->user()]);
    }

    public function updateProfile(UpdateAccountProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return back()->with('status', 'Your profile was updated successfully.');
    }

    public function password(): View
    {
        return view('account.change-password');
    }

    public function updatePassword(UpdateAccountPasswordRequest $request): RedirectResponse
    {
        $request->user()->update(['password' => $request->validated('password'), 'must_change_password' => false, 'temporary_password_expires_at' => null]);
        $request->session()->regenerate();

        return back()->with('status', 'Your password was changed successfully.');
    }
}
