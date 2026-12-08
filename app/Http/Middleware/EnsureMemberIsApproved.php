<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMemberIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->approval_status !== 'approved') {
            return redirect()->route('member.home')->with('status', 'Your account is still waiting for administrator approval.');
        }

        return $next($request);
    }
}
