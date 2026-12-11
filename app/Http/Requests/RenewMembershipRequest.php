<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RenewMembershipRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $member = $this->user();

        return $member?->role === 'member'
            && $member->approval_status === 'approved'
            && $member->onboarding_completed_at !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'membership_plan' => ['required', Rule::exists('membership_plans', 'slug')->where('is_active', true)],
            'payment_method' => ['required', Rule::in(['cash'])],
        ];
    }
}
