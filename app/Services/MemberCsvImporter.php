<?php

namespace App\Services;

use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class MemberCsvImporter
{
    /** @var array<int, string> */
    private const HEADERS = [
        'full_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'fitness_goal',
        'membership_plan',
        'payment_method',
        'coaching_preference',
        'available_days',
        'available_from',
        'available_until',
        'emergency_contact_name',
        'emergency_contact_phone',
    ];

    public function hasExpectedHeaders(UploadedFile $file): bool
    {
        $handle = fopen($file->getRealPath(), 'rb');

        if ($handle === false) {
            return false;
        }

        $headers = fgetcsv($handle);
        fclose($handle);

        if (! is_array($headers)) {
            return false;
        }

        $headers = array_map(fn (mixed $header): string => trim((string) $header), $headers);
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0] ?? '') ?? ($headers[0] ?? '');

        return $headers === self::HEADERS;
    }

    /**
     * @return array{imported:int, rejected:array<int, array{row:int, reason:string}>}
     */
    public function import(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'rb');

        if ($handle === false) {
            return ['imported' => 0, 'rejected' => [['row' => 1, 'reason' => 'The CSV file could not be opened.']]];
        }

        $headers = fgetcsv($handle);
        $headers = is_array($headers) ? array_map(fn (mixed $header): string => trim((string) $header), $headers) : [];
        $headers[0] = isset($headers[0]) ? preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]) ?? $headers[0] : '';

        if ($headers !== self::HEADERS) {
            fclose($handle);

            return ['imported' => 0, 'rejected' => [['row' => 1, 'reason' => 'The CSV headers do not match the required import format.']]];
        }

        $imported = 0;
        $credentials = [];
        $rejected = [];
        $seenEmails = [];
        $rowNumber = 1;
        $dataRows = 0;

        while (($values = fgetcsv($handle)) !== false) {
            $rowNumber++;

            if ($this->isBlankRow($values)) {
                continue;
            }

            $dataRows++;

            if (count($values) > count(self::HEADERS)) {
                $rejected[] = ['row' => $rowNumber, 'reason' => 'The row has more columns than the required import format.'];

                continue;
            }

            $row = array_combine(self::HEADERS, array_pad($values, count(self::HEADERS), ''));
            $row = array_map(fn (mixed $value): string => trim((string) $value), $row);
            $row['email'] = strtolower($row['email']);

            $validator = Validator::make($row, [
                'full_name' => ['required', 'string', 'min:2', 'max:120'],
                'email' => ['required', 'email', 'max:255'],
                'phone' => ['required', 'regex:/^09\d{9}$/'],
                'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
                'gender' => ['required', Rule::in(['female', 'male', 'non_binary', 'prefer_not_to_say'])],
                'fitness_goal' => ['required', Rule::in(['weight_loss', 'muscle_gain', 'strength_conditioning', 'endurance_cardio', 'general_wellness'])],
                'membership_plan' => ['required', Rule::exists('membership_plans', 'slug')->where('is_active', true)],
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
            ]);

            if ($validator->fails()) {
                $rejected[] = ['row' => $rowNumber, 'reason' => $validator->errors()->first()];

                continue;
            }

            $availableDays = array_values(array_filter(array_map('trim', explode(',', $row['available_days']))));
            $allowedDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

            if (count($availableDays) === 0 || count($availableDays) !== count(array_unique($availableDays)) || count(array_diff($availableDays, $allowedDays)) > 0) {
                $rejected[] = ['row' => $rowNumber, 'reason' => 'Available days must be valid and distinct.'];

                continue;
            }

            if ($row['available_from'] < '07:00' || $row['available_from'] >= '21:00' || $row['available_until'] > '21:00' || $row['available_until'] <= $row['available_from']) {
                $rejected[] = ['row' => $rowNumber, 'reason' => 'Availability must be between 7:00 AM and 9:00 PM, with the end after the start.'];

                continue;
            }

            if (isset($seenEmails[$row['email']]) || User::query()->where('email', $row['email'])->exists()) {
                $rejected[] = ['row' => $rowNumber, 'reason' => 'Email already exists.'];

                continue;
            }

            try {
                $temporaryPassword = str()->password(16);
                DB::transaction(function () use ($row, $availableDays, $temporaryPassword): void {
                    $member = User::create([
                        'name' => $row['full_name'],
                        'email' => $row['email'],
                        'phone' => $row['phone'],
                        'password' => $temporaryPassword,
                        'must_change_password' => true,
                        'role' => 'member',
                        'fitness_goal' => $row['fitness_goal'],
                        'date_of_birth' => $row['date_of_birth'],
                        'gender' => $row['gender'],
                        'emergency_contact_name' => $row['emergency_contact_name'],
                        'emergency_contact_phone' => $row['emergency_contact_phone'],
                        'available_days' => $availableDays,
                        'available_from' => $row['available_from'],
                        'available_until' => $row['available_until'],
                        'membership_plan' => $row['membership_plan'],
                        'payment_method' => 'cash',
                        'coaching_preference' => $row['coaching_preference'],
                        'approval_status' => 'pending',
                        'onboarding_completed_at' => now(),
                    ]);

                    $member->update(['member_id' => 'RFG-'.str_pad((string) $member->id, 6, '0', STR_PAD_LEFT)]);
                    MembershipTransaction::pendingFor($member, 'registration', $row['membership_plan']);
                });

                $seenEmails[$row['email']] = true;
                $credentials[] = ['email' => $row['email'], 'password' => $temporaryPassword];
                $imported++;
            } catch (Throwable $exception) {
                Log::error('Member CSV import row failed.', ['row' => $rowNumber, 'exception' => $exception]);
                $rejected[] = ['row' => $rowNumber, 'reason' => 'The row could not be imported.'];
            }
        }

        fclose($handle);

        if ($dataRows === 0) {
            $rejected[] = ['row' => 2, 'reason' => 'No data rows were found in the CSV file.'];
        }

        return ['imported' => $imported, 'rejected' => $rejected, 'credentials' => $credentials];
    }

    /** @param array<int, mixed> $values */
    private function isBlankRow(array $values): bool
    {
        return count(array_filter($values, fn (mixed $value): bool => trim((string) $value) !== '')) === 0;
    }
}
