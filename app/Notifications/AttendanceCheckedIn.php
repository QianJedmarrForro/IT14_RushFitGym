<?php

namespace App\Notifications;

use App\Models\Attendance;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AttendanceCheckedIn extends Notification
{
    use Queueable;

    public function __construct(public Attendance $attendance) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $checkedInAt = $this->attendance->checked_in_at->copy()->timezone('Asia/Manila');

        return [
            'title' => 'Check-in successful',
            'message' => 'Your gym entry was recorded on '.$checkedInAt->format('M j, Y').' at '.$checkedInAt->format('g:i A').'.',
            'url' => route('member.attendance', absolute: false),
            'attendance_id' => $this->attendance->id,
            'checked_in_at' => $this->attendance->checked_in_at->toIso8601String(),
        ];
    }
}
