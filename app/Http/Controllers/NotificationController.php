<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function poll(Request $request): JsonResponse
    {
        $notifications = $request->user()->notifications()->latest()->limit(10)->get();

        return response()->json([
            'unread_count' => $request->user()->unreadNotifications()->count(),
            'html' => view('shared.notification-items', ['portalNotifications' => $notifications])->render(),
        ]);
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('status', 'Notifications marked as read.');
    }

    public function open(Request $request, string $notification): RedirectResponse
    {
        $item = $request->user()->notifications()->findOrFail($notification);
        $item->markAsRead();
        $url = (string) ($item->data['url'] ?? '');

        if (! str_starts_with($url, '/')) {
            $url = match ($request->user()->role) {
                'staff' => '/admin/overview',
                'coach' => '/coach/home',
                default => '/member/home',
            };
        }

        return redirect($url);
    }
}
