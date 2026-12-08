<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateCoachScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'coach';
    }

    public function rules(): array
    {
        return [
            'available_for_assignments' => ['nullable', 'boolean'],
            'schedule' => ['required', 'array'],
            'schedule.*.enabled' => ['nullable', 'boolean'],
            'schedule.*.from' => ['nullable', 'date_format:H:i'],
            'schedule.*.until' => ['nullable', 'date_format:H:i'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $enabled = 0;
            foreach ((array) $this->input('schedule', []) as $day => $hours) {
                if (! ($hours['enabled'] ?? false)) {
                    continue;
                }
                $enabled++;
                $from = (string) ($hours['from'] ?? '');
                $until = (string) ($hours['until'] ?? '');
                if ($from < '07:00' || $from >= '21:00') {
                    $validator->errors()->add("schedule.$day.from", 'Start time must be between 7:00 AM and 9:00 PM.');
                }
                if ($until > '21:00' || $until <= $from) {
                    $validator->errors()->add("schedule.$day.until", 'End time must be after the start and no later than 9:00 PM.');
                }
            }
            if ($enabled === 0) {
                $validator->errors()->add('schedule', 'Select at least one available day.');
            }
        }];
    }
}
