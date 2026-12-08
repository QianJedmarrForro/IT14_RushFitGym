<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $member = $this->user();

        return $member?->role === 'member'
            && $member->approval_status === 'approved'
            && $member->coach_id !== null
            && $member->coach()->where('role', 'coach')->exists();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'available_days' => ['required', 'array', 'min:1'],
            'available_days.*' => ['required', 'distinct', Rule::in(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])],
            'available_from' => ['required', 'date_format:H:i'],
            'available_until' => ['required', 'date_format:H:i'],
        ];
    }

    /** @return array<int, callable(Validator): void> */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['available_from', 'available_until'])) {
                    return;
                }

                $from = (string) $this->input('available_from');
                $until = (string) $this->input('available_until');

                if ($from < '07:00' || $from >= '21:00') {
                    $validator->errors()->add('available_from', 'Available From must be between 7:00 AM and 9:00 PM.');
                }

                if ($until > '21:00' || $until <= '07:00') {
                    $validator->errors()->add('available_until', 'Available Until must be after 7:00 AM and no later than 9:00 PM.');
                } elseif ($until <= $from) {
                    $validator->errors()->add('available_until', 'Available Until must be later than Available From.');
                }
            },
        ];
    }
}
