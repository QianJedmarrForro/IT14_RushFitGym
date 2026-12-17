<?php

namespace App\Services;

use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class MemberCsvImporter
{
    private const FULL_HEADERS = [
        'full_name', 'email', 'phone', 'date_of_birth', 'gender', 'fitness_goal',
        'membership_plan', 'payment_method', 'coaching_preference', 'available_days',
        'available_from', 'available_until', 'emergency_contact_name', 'emergency_contact_phone',
    ];

    private const ROSTER_HEADERS = ['name', 'email', 'member_id', 'fitness_goal', 'membership_plan', 'status'];

    /** @return array{imported:int, rejected:list<array{row:int, reason:string}>, credentials:list<array{email:string, password:string}>} */
    public function import(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'rb');
        if ($handle === false) {
            throw ValidationException::withMessages(['file' => 'The CSV file could not be opened.']);
        }

        try {
            // Consume an optional UTF-8 BOM before the parser sees the first quoted field.
            if (fread($handle, 3) !== "\xEF\xBB\xBF") {
                rewind($handle);
            }
            $headers = array_map(fn ($value) => strtolower(trim((string) $value)), fgetcsv($handle, escape: '') ?: []);
            $roster = $headers === self::ROSTER_HEADERS;
            if (! $roster && $headers !== self::FULL_HEADERS) {
                throw ValidationException::withMessages(['file' => 'The CSV headers do not match the required import format. Check the column names and their order.']);
            }

            $credentials = [];
            $rejected = [];
            $number = 1;

            while (($values = fgetcsv($handle, escape: '')) !== false) {
                $number++;
                $values = array_map(fn ($value) => trim((string) $value), $values);
                if (array_filter($values, fn ($value) => $value !== '') === []) {
                    continue;
                }
                if (count($values) > count($headers)) {
                    $rejected[] = ['row' => $number, 'reason' => 'The row has more columns than the required import format.'];

                    continue;
                }
                $row = array_combine($headers, array_pad($values, count($headers), ''));
                $row['email'] = strtolower($row['email']);
                try {
                    $attributes = $roster ? $this->rosterAttributes($row) : $this->fullAttributes($row);
                    $password = str()->password(16);
                    DB::transaction(function () use ($attributes, $password, $roster): void {
                        $member = User::create($attributes + [
                            'password' => $password, 'role' => 'member', 'must_change_password' => true,
                            'temporary_password_expires_at' => now()->addDay(),
                        ]);
                        if (! $roster) {
                            $member->update(['member_id' => 'RFG-'.str_pad((string) $member->id, 6, '0', STR_PAD_LEFT)]);
                            MembershipTransaction::pendingFor($member, 'registration', $member->membership_plan);
                        }
                    });
                    $credentials[] = ['email' => $row['email'], 'password' => $password];
                } catch (ValidationException $exception) {
                    $rejected[] = ['row' => $number, 'reason' => implode(' ', array_merge(...array_values($exception->errors())))];
                } catch (UniqueConstraintViolationException $exception) {
                    $rejected[] = ['row' => $number, 'reason' => 'A unique value conflicts with an existing record. Check the email and member ID.'];
                } catch (Throwable $exception) {
                    Log::error('Member CSV import row failed.', ['row' => $number, 'exception_type' => $exception::class]);
                    $rejected[] = ['row' => $number, 'reason' => 'The row could not be imported.'];
                }
            }

            if ($credentials === [] && $rejected === []) {
                $rejected[] = ['row' => 2, 'reason' => 'No data rows were found in the CSV file.'];
            }

            return ['imported' => count($credentials), 'rejected' => $rejected, 'credentials' => $credentials];
        } finally {
            fclose($handle);
        }
    }

    private function commonRules(): array
    {
        return [
            'email' => ['bail', 'required', 'email', 'max:255', Rule::unique('users', 'email')],
            'fitness_goal' => ['required', Rule::in(User::FITNESS_GOALS)],
            'membership_plan' => ['required', Rule::exists('membership_plans', 'slug')->where('is_active', true)],
        ];
    }

    private function rosterAttributes(array $row): array
    {
        $row['fitness_goal'] = match ($row['fitness_goal']) {
            'endurance' => 'endurance_cardio',
            'general_fitness' => 'general_wellness',
            default => $row['fitness_goal'],
        };
        $attributes = Validator::make($row, $this->commonRules() + [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'member_id' => ['bail', 'required', 'regex:/^RFG-[0-9]{4}$/D', Rule::unique('users', 'member_id')],
            'status' => ['required', Rule::in(['approved', 'pending'])],
        ], [
            'name.required' => 'Full name is required.',
            'email.unique' => 'Email already exists.',
            'member_id.unique' => 'Member ID already exists.',
            'member_id.regex' => 'Member ID must be RFG- followed by four digits.',
            'membership_plan.exists' => 'Membership plan is unknown or inactive.',
            'status.in' => 'Status must be approved or pending.',
        ])->validate();

        $attributes['approval_status'] = $attributes['status'];
        unset($attributes['status']);

        return $attributes;
    }

    private function fullAttributes(array $row): array
    {
        $attributes = Validator::make($row, $this->commonRules() + [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'regex:/^09\d{9}$/'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', Rule::in(['female', 'male', 'non_binary', 'prefer_not_to_say'])],
            'payment_method' => ['required', Rule::in(['cash'])],
            'coaching_preference' => ['required', Rule::in(['self_guided', 'personal', 'group'])],
            'available_days' => ['required', 'string'],
            'available_from' => ['required', 'date_format:H:i'],
            'available_until' => ['required', 'date_format:H:i'],
            'emergency_contact_name' => ['required', 'string', 'min:2', 'max:120'],
            'emergency_contact_phone' => ['required', 'regex:/^09\d{9}$/'],
        ], [
            'full_name.required' => 'Full name is required.',
            'date_of_birth.date' => 'Date of birth must be a valid date.',
            'email.unique' => 'Email already exists.',
        ])->validate();

        $days = array_values(array_filter(array_map('trim', explode(',', $row['available_days']))));
        $allowedDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        if ($days === [] || count($days) !== count(array_unique($days)) || array_diff($days, $allowedDays) !== []) {
            throw ValidationException::withMessages(['available_days' => 'Available days must be valid and distinct.']);
        }
        if ($row['available_from'] < '07:00' || $row['available_until'] > '21:00' || $row['available_until'] <= $row['available_from']) {
            throw ValidationException::withMessages(['available_until' => 'Availability must be between 7:00 AM and 9:00 PM, with the end after the start.']);
        }

        $attributes['name'] = $attributes['full_name'];
        unset($attributes['full_name']);
        $attributes['available_days'] = $days;
        $attributes['approval_status'] = 'pending';
        $attributes['onboarding_completed_at'] = now();

        return $attributes;
    }
}
