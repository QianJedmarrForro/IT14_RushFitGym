<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CoachCalendarNoteController extends Controller
{
    public function show(Request $request, string $date, ?int $member = null): Response
    {
        $day = $this->calendarDay($date);
        $coach = $request->user();
        $clients = $this->clients($coach)->orderBy('name')->get(['id', 'name', 'member_id']);
        $selected = $member === null ? null : $clients->find($member);
        abort_if($member !== null && ! $selected, 404);

        $notes = DB::table('coach_calendar_notes')
            ->where('coach_id', $coach->id)
            ->where('date', $date)
            ->whereIn('member_id', $clients->modelKeys());

        return response()->view('coach.calendar-notes', [
            'day' => $day,
            'clients' => $clients,
            'selected' => $selected,
            'saved' => $notes->pluck('member_id'),
            'note' => $selected ? $notes->where('member_id', $selected->id)->value('note') : null,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function update(Request $request, string $date, int $member): RedirectResponse
    {
        $this->calendarDay($date);
        $coach = $request->user();
        abort_unless($this->clients($coach)->whereKey($member)->exists(), 404);
        $data = $request->validate(['note' => ['required', 'string', 'max:5000']]);

        DB::table('coach_calendar_notes')->upsert([
            'coach_id' => $coach->id,
            'member_id' => $member,
            'date' => $date,
            'note' => $data['note'],
            'created_at' => now(),
            'updated_at' => now(),
        ], ['coach_id', 'date', 'member_id'], ['note', 'updated_at']);

        return to_route('coach.calendar.show', [$date, $member])->with('status', 'Private note saved.');
    }

    private function clients(User $coach): HasMany
    {
        return $coach->coachedMembers()->where('role', 'member')
            ->whereHas('coachAssignmentRequests', fn ($query) => $query
                ->where('coach_id', $coach->id)->where('status', 'approved'));
    }

    private function calendarDay(string $date): CarbonImmutable
    {
        abort_unless(Validator::make(['date' => $date], ['date' => 'date_format:Y-m-d'])->passes(), 404);

        return CarbonImmutable::parse($date, 'Asia/Manila');
    }
}
