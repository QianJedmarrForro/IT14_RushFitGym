<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RequirePasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user?->temporaryPasswordExpired()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Temporary password expired. Request a replacement.']);
        }

        if ($user?->must_change_password && ! $request->routeIs('account.password.*', 'admin.password.*', 'logout')) {
            return redirect()->route($user->passwordChangeRoute());
        }

        return $next($request);
    }
}
