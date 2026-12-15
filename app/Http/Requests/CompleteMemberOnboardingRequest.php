<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CompleteMemberOnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'member' && $this->user()?->onboarding_completed_at === null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'fitness_goal' => ['required', Rule::in(User::FITNESS_GOALS)],
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user())],
            'phone' => ['required', 'regex:/^09\d{9}$/'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', Rule::in(['female', 'male', 'non_binary', 'prefer_not_to_say'])],
            'emergency_contact_name' => ['required', 'string', 'min:2', 'max:120'],
            'emergency_contact_phone' => ['required', 'regex:/^09\d{9}$/'],
            'available_days' => ['required', 'array', 'min:1'],
            'available_days.*' => ['required', 'distinct', Rule::in(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])],
            'available_from' => ['required', 'date_format:H:i'],
            'available_until' => ['required', 'date_format:H:i'],
            'membership_plan' => ['required', Rule::exists('membership_plans', 'slug')->where('is_active', true)],
            'payment_method' => ['required', Rule::in(['cash'])],
            'coaching_preference' => ['required', Rule::in(['self_guided', 'personal', 'group'])],
            'preferred_date' => ['exclude_if:preferred_coach,null', 'nullable', 'date_format:Y-m-d', 'after_or_equal:'.now('Asia/Manila')->toDateString()],
            'preferred_coach' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', 'coach')
                    ->where('approval_status', 'approved')),
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => $this->normalizePhone($this->input('phone')),
            'emergency_contact_phone' => $this->normalizePhone($this->input('emergency_contact_phone')),
        ]);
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

    private function normalizePhone(mixed $phone): mixed
    {
        if (! is_string($phone)) {
            return $phone;
        }

        $phone = preg_replace('/[\s()-]/', '', $phone) ?? $phone;

        return str_starts_with($phone, '+63') ? '0'.substr($phone, 3) : $phone;
    }
}
