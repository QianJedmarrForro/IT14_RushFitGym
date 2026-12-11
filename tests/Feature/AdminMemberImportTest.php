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

    public function test_roster_import_keeps_valid_rows_and_reports_invalid_fields_and_duplicates(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff']));
        $csv = <<<'CSV'
Name,Email,Member_id,Fitness_goal,Membership_plan,Status
First Member, FIRST@example.com ,RFG-0001,endurance,basic_monthly,approved
,missing@example.com,RFG-0021,muscle_gain,basic_monthly,pending
Bad Email,invalid.example.com,RFG-0022,muscle_gain,basic_monthly,pending
Duplicate,first@example.com,RFG-0001,endurance,basic_monthly,approved
Bad ID,id@example.com,RFG-23,general_fitness,basic_monthly,pending
Bad Plan,plan@example.com,RFG-0024,muscle_gain,monthly_premium,pending
Bad Status,status@example.com,RFG-0025,muscle_gain,basic_monthly,paid
Second Member,second@example.com,RFG-0002,flexibility_mobility,annual_vip,pending
Third Member,third@example.com,RFG-0003,general_fitness,basic_monthly,pending
CSV;
        $upload = fn () => $this->post(route('admin.member-import.store'), [
            'file' => UploadedFile::fake()->createWithContent('roster.csv', $csv),
        ]);
        $response = $upload()->assertOk()->assertSeeText('3 members imported')->assertSeeText('6 rows rejected');
        $errors = array_column($response->viewData('rejected'), 'reason', 'row');
        $this->assertSame([3, 4, 5, 6, 7, 8], array_keys($errors));
        foreach ([3 => 'name', 4 => 'email', 5 => 'email', 6 => 'member ID', 7 => 'plan', 8 => 'status'] as $row => $field) {
            $this->assertStringContainsStringIgnoringCase($field, $errors[$row]);
        }
        $this->assertStringContainsStringIgnoringCase('member ID', $errors[5]);
        $this->assertCount(3, $response->viewData('credentials'));
        $this->assertDatabaseHas('users', [
            'member_id' => 'RFG-0001', 'email' => 'first@example.com', 'fitness_goal' => 'endurance_cardio',
            'approval_status' => 'approved', 'onboarding_completed_at' => null, 'membership_ends_at' => null,
            'must_change_password' => true, 'phone' => null,
        ]);
        $this->assertDatabaseHas('users', ['member_id' => 'RFG-0002', 'fitness_goal' => 'flexibility_mobility', 'approval_status' => 'pending']);
        $this->assertDatabaseHas('users', ['member_id' => 'RFG-0003', 'fitness_goal' => 'general_wellness']);
        $upload()->assertOk()->assertViewHas('imported', 0)->assertViewHas('credentials', []);
        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('membership_transactions', 0);
    }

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

    public function test_corrected_batch_imports_only_the_previously_rejected_member(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff']));
        $rows = [
            $this->row('', 'ana@example.com'),
            $this->row('Ben Lim', 'ben@example.com'),
        ];

        $this->post(route('admin.member-import.store'), [
            'file' => UploadedFile::fake()->createWithContent('members.csv', $this->csv($rows)),
        ])->assertOk()
            ->assertSeeText('1 member imported')
            ->assertSeeText('Row 2: Full name is required.');

        $this->assertDatabaseMissing('users', ['email' => 'ana@example.com']);
        $ben = User::where('email', 'ben@example.com')->firstOrFail();
        $this->assertSame('pending', $ben->approval_status);
        $payment = $ben->membershipTransactions()->sole();
        $this->assertSame('registration', $payment->type);
        $this->assertSame('pending', $payment->status);
        $this->assertDatabaseCount('membership_transactions', 1);

        $rows[0]['full_name'] = 'Ana Cruz';
        $this->post(route('admin.member-import.store'), [
            'file' => UploadedFile::fake()->createWithContent('members.csv', $this->csv($rows)),
        ])->assertOk()
            ->assertSeeText('1 member imported')
            ->assertSeeText('Row 3: Email already exists.');

        $ana = User::where('email', 'ana@example.com')->sole();
        $this->assertSame('pending', $ana->approval_status);
        $this->assertDatabaseHas('membership_transactions', [
            'user_id' => $ana->id, 'type' => 'registration', 'status' => 'pending',
        ]);
        $this->assertTrue($ben->membershipTransactions()->sole()->is($payment));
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
