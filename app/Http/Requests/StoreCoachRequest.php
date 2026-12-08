<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCoachRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'staff';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^09\d{9}$/'],
            'specialty' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'schedule' => ['nullable', 'array'],
            'schedule.*.enabled' => ['nullable', 'boolean'],
            'schedule.*.from' => ['nullable', 'date_format:H:i'],
            'schedule.*.until' => ['nullable', 'date_format:H:i'],
            'available_for_assignments' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/[\s()-]/', '', (string) $this->input('phone'));
        $this->merge(['phone' => str_starts_with($phone, '+63') ? '0'.substr($phone, 3) : $phone]);
    }
}
