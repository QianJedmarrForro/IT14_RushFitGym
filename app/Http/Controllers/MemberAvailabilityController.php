<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAvailabilityRequest;
use App\Notifications\AvailabilityUpdated;
use Illuminate\Http\RedirectResponse;

class MemberAvailabilityController extends Controller
{
    public function __invoke(UpdateAvailabilityRequest $request): RedirectResponse
    {
        $member = $request->user();
        $data = $request->validated();

        $member->update([
            'available_days' => $data['available_days'],
            'available_from' => $data['available_from'],
            'available_until' => $data['available_until'],
        ]);

        $member->coach->notify(new AvailabilityUpdated($member));

        return redirect()->route('member.home')->with('status', 'Availability updated. Your coach has been notified.');
    }
}
