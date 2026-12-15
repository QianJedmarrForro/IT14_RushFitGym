<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCoachScheduleRequest;
use App\Models\CoachAssignmentRequest;
use App\Models\CoachScheduleUpdateRequest;
use App\Models\User;
use App\Notifications\PortalAlert;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class CoachPortalController extends Controller
{
    public function index(Request $request): View
    {
        $coach = $request->user();
        return view('coach.dashboard', ['coach' => $coach, 'clients' => $this->activeClients($coach), 'pendingCount' => $coach->incomingCoachRequests()->where('status', 'pending')->count()]);
    }

    public function contacts(Request $request): View
    {
        $clients = $request->user()->linkedMembers()
            ->orderBy('name')->orderBy('id')
            ->paginate(20, ['id', 'name', 'email', 'phone']);

        return view('coach.contactmembers', compact('clients'));
    }

    public function clients(Request $request): View
    {
        return view('coach.clients', ['coach' => $request->user(), 'clients' => $this->activeClients($request->user())]);
    }

    public function approvals(Request $request): View
    {
        return view('coach.approvals', [
            'coach' => $request->user(),
            'requests' => $request->user()->incomingCoachRequests()->where('status', 'pending')->with('member')->latest('requested_at')->get(),
        ]);
    }

    public function approve(Request $request, CoachAssignmentRequest $coachRequest): RedirectResponse
    {
        abort_unless($coachRequest->coach_id === $request->user()->id, 403);
        $message = DB::transaction(function () use ($request, $coachRequest): string {
            $locked = CoachAssignmentRequest::query()->lockForUpdate()->findOrFail($coachRequest->id);
            if ($locked->status !== 'pending') {
                return "Coaching request already {$locked->status}.";
            }

            $approvedAt = now();
            $locked->update(['status' => 'approved', 'responded_at' => $approvedAt, 'responded_by' => $request->user()->id]);
            $locked->member()->update(['coach_id' => $request->user()->id]);
            CoachAssignmentRequest::query()->where('member_id', $locked->member_id)->where('id', '!=', $locked->id)->where('status', 'pending')->update(['status' => 'declined', 'responded_at' => $approvedAt, 'responded_by' => $request->user()->id]);
            $approved = $approvedAt->timezone('Asia/Manila')->format('M j, Y \a\t g:i A');
            $locked->member->notify(new PortalAlert('Coach request approved', $request->user()->name.' approved your coaching request on '.$approved.'.', route('member.home', absolute: false)));

            return $locked->member->approval_status === 'approved'
                ? 'Coaching request approved. The member is now in your Clients list.'
                : 'Coaching request approved. The member will appear in Clients after admin membership approval.';
        });

        return back()->with('status', $message);
    }

    public function decline(Request $request, CoachAssignmentRequest $coachRequest): RedirectResponse
    {
        abort_unless($coachRequest->coach_id === $request->user()->id, 403);
        $message = DB::transaction(function () use ($request, $coachRequest): string {
            $locked = CoachAssignmentRequest::query()->lockForUpdate()->findOrFail($coachRequest->id);
            if ($locked->status !== 'pending') {
                return "Coaching request already {$locked->status}.";
            }

            $locked->update(['status' => 'declined', 'responded_at' => now(), 'responded_by' => $request->user()->id]);
            $locked->member->notify(new PortalAlert('Coach request declined', $request->user()->name.' could not accept your coaching request. Please contact the front desk.', route('member.home', absolute: false)));

            return 'Coaching request declined.';
        });

        return back()->with('status', $message);
    }

    public function availability(Request $request): View
    {
        return view('coach.availability', ['coach' => $request->user(), 'pendingUpdate' => $request->user()->scheduleUpdateRequests()->where('status', 'pending')->latest('requested_at')->first()]);
    }

    public function updateAvailability(UpdateCoachScheduleRequest $request): RedirectResponse
    {
        $coach = $request->user();
        $schedule = collect($request->validated('schedule'))->filter(fn (array $day): bool => (bool) ($day['enabled'] ?? false))->map(fn (array $day): array => ['from' => $day['from'], 'until' => $day['until']])->all();
        DB::transaction(function () use ($coach, $request, $schedule): void {
            $coach->scheduleUpdateRequests()->where('status', 'pending')->update(['status' => 'superseded', 'declined_at' => now()]);
            $scheduleRequest = $coach->scheduleUpdateRequests()->create(['proposed_schedule' => $schedule, 'available_for_assignments' => $request->boolean('available_for_assignments'), 'status' => 'pending', 'requested_at' => now()]);
            $submitted = $scheduleRequest->requested_at->timezone('Asia/Manila')->format('M j, Y \a\t g:i A');
            Notification::send(User::query()->where('role', 'staff')->get(), new PortalAlert('Coach availability update', $coach->name.' submitted new availability on '.$submitted.'.', route('admin.reviews.index', absolute: false)));
        });
        return back()->with('status', 'Availability submitted. It is pending admin approval.');
    }

    /** @return Collection<int, User> */
    private function activeClients(User $coach): Collection
    {
        return $coach->linkedMembers()->where('approval_status', 'approved')->orderBy('name')->get();
    }
}
