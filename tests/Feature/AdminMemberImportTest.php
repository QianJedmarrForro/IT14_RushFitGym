<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMemberImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_import_valid_members_and_report_invalid_rows(): void
    {
        Storage::fake('local');

        $staff = User::factory()->create(['role' => 'staff']);
        $csv = $this->csv([
            $this->row('Ana Cruz', 'ana@example.com'),
            $this->row('Ben Lim', 'ben@example.com'),
            $this->row('', 'missing-name@example.com'),
            $this->row('Ben Lim', 'ana@example.com'),
            $this->row('Cara Tan', 'cara@example.com', 'not-a-date'),
        ]);

        $response = $this->actingAs($staff)->post(route('admin.member-import.store'), [
            'file' => UploadedFile::fake()->createWithContent('members.csv', $csv),
        ]);

        $response->assertOk()
            ->assertSee('2 members imported')
            ->assertSee('Row 4')
            ->assertSee('Row 5')
            ->assertSee('Row 6')
            ->assertSee('Full name is required')
            ->assertSee('Date of birth must be a valid date');

        $this->assertDatabaseHas('users', ['email' => 'ana@example.com', 'approval_status' => 'pending']);
        $this->assertDatabaseHas('users', ['email' => 'ben@example.com']);
        $this->assertDatabaseCount('membership_transactions', 2);
    }

    public function test_import_rejects_unexpected_headers_without_importing_rows(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $csv = "name,email\nAna Cruz,ana@example.com\n";

        $response = $this->actingAs($staff)->post(route('admin.member-import.store'), [
            'file' => UploadedFile::fake()->createWithContent('members.csv', $csv),
        ]);

        $response->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('users', ['email' => 'ana@example.com']);
    }

    public function test_non_staff_users_cannot_open_or_submit_member_import(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->actingAs($member)
            ->get(route('admin.member-import.create'))
            ->assertForbidden();

        $this->actingAs($member)
            ->post(route('admin.member-import.store'))
            ->assertForbidden();
    }

    public function test_coaches_cannot_open_member_import(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);

        $this->actingAs($coach)
            ->get(route('admin.member-import.create'))
            ->assertForbidden();
    }

    public function test_header_only_file_reports_that_no_data_rows_were_found(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $csv = implode(',', array_keys($this->row('Ana Cruz', 'ana@example.com')))."\n";

        $this->actingAs($staff)
            ->post(route('admin.member-import.store'), [
                'file' => UploadedFile::fake()->createWithContent('members.csv', $csv),
            ])
            ->assertOk()
            ->assertSee('No data rows were found');
    }

    public function test_import_rejects_invalid_availability_and_oversized_files(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $invalid = $this->row('Invalid Availability', 'invalid@example.com');
        $invalid['available_days'] = 'monday,notaday';
        $invalid['available_from'] = '20:00';
        $invalid['available_until'] = '08:00';

        $this->actingAs($staff)
            ->post(route('admin.member-import.store'), [
                'file' => UploadedFile::fake()->createWithContent('members.csv', $this->csv([$invalid])),
            ])
            ->assertOk()
            ->assertSee('Available days must be valid and distinct.');

        $this->actingAs($staff)
            ->post(route('admin.member-import.store'), [
                'file' => UploadedFile::fake()->create('members.csv', 2049, 'text/csv'),
            ])
            ->assertSessionHasErrors('file');
    }

    /** @param array<int, array<string, string>> $rows */
    private function csv(array $rows): string
    {
        $headers = array_keys($rows[0]);
        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, $headers);

        foreach ($rows as $row) {
            fputcsv($stream, array_map(fn (string $header): string => $row[$header], $headers));
        }

        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return $csv;
    }

    /** @return array<string, string> */
    private function row(string $name, string $email, string $dateOfBirth = '1995-04-12'): array
    {
        return [
            'full_name' => $name,
            'email' => $email,
            'phone' => '09171234567',
            'date_of_birth' => $dateOfBirth,
            'gender' => 'prefer_not_to_say',
            'fitness_goal' => 'general_wellness',
            'membership_plan' => 'basic_monthly',
            'payment_method' => 'cash',
            'coaching_preference' => 'self_guided',
            'available_days' => 'monday,wednesday,friday',
            'available_from' => '08:00',
            'available_until' => '18:00',
            'emergency_contact_name' => 'Emergency Contact',
            'emergency_contact_phone' => '09171234566',
        ];
    }
}
