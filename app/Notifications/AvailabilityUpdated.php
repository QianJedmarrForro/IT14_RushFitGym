<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AvailabilityUpdated extends Notification
{
    use Queueable;

    public function __construct(public User $member) {}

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
        return [
            'title' => $this->member->name.' updated availability',
            'message' => collect($this->member->available_days)->map(fn (string $day): string => ucfirst($day))->join(', ').' · '.date('g:i A', strtotime($this->member->available_from)).'–'.date('g:i A', strtotime($this->member->available_until)),
            'url' => route('coach.home', absolute: false),
            'member_id' => $this->member->id,
            'member_code' => $this->member->member_id,
            'member_name' => $this->member->name,
            'available_days' => $this->member->available_days,
            'available_from' => $this->member->available_from,
            'available_until' => $this->member->available_until,
        ];
    }
}
