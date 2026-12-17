<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use PDOException;
use Tests\TestCase;

class AdminContactDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_see_registration_contacts_for_all_coaches_and_members_only(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $otherStaff = User::factory()->create(['role' => 'staff', 'phone' => '09000000000']);
        $coach = User::factory()->create(['role' => 'coach', 'phone' => '09000000001']);
        $pending = User::factory()->create(['role' => 'member', 'phone' => '09000000002', 'emergency_contact_phone' => '09000000003']);
        $approved = User::factory()->create(['role' => 'member', 'approval_status' => 'approved', 'phone' => null]);

        $this->actingAs($staff)->get('/admin/contact')->assertOk()
            ->assertSee($coach->email)->assertSee($coach->phone)
            ->assertSee($pending->email)->assertSee($pending->phone)
            ->assertSee($approved->email)->assertSee('Not provided')
            ->assertDontSee($pending->emergency_contact_phone)
            ->assertDontSee($otherStaff->email)->assertDontSee($otherStaff->phone);
    }

    public function test_staff_can_search_by_name_email_or_mobile_without_exposing_search_values_in_links(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $otherStaff = User::factory()->create(['role' => 'staff', 'email' => 'private@fixture.test', 'phone' => '09000000022']);
        $coach = User::factory()->create([
            'name' => 'Alex Rivera', 'email' => 'training@fixture.test', 'role' => 'coach', 'phone' => '09000000021',
        ]);
        $member = User::factory()->create(['name' => 'Drew Santos', 'email' => 'drew@example.test', 'phone' => '09000000031']);

        $this->actingAs($staff);
        foreach (['rivera', '@fixture.test', '000002'] as $search) {
            $this->post('/admin/contact', ['search' => $search])->assertOk()
                ->assertSee($coach->name)->assertSee($coach->email)->assertSee($coach->phone)
                ->assertDontSee($member->email)->assertDontSee($otherStaff->email)
                ->assertDontSee('search=', false);
        }

        $this->post('/admin/contact', ['search' => 'no match'])->assertOk()->assertSee('No contacts found');
    }

    public function test_pagination_preserves_search_and_orders_identical_names_consistently(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $others = User::factory()->count(21)->create(['name' => 'Alpha', 'phone' => '09000000011']);
        $matches = User::factory()->count(21)->create(['name' => 'Bravo', 'phone' => '09000000022']);
        $data = ['search' => '09000000022'];

        $this->actingAs($staff)->get('/admin/contact')->assertOk()
            ->assertSee($others->first()->email)->assertDontSee($others->last()->email);
        $this->post('/admin/contact', $data)->assertOk()
            ->assertSee('Page 1 of 2')->assertSee($matches->first()->email)->assertDontSee($matches->last()->email)
            ->assertSee('name="page" value="2"', false)->assertDontSee('search=', false);
        $this->post('/admin/contact', $data + ['page' => 2])->assertOk()
            ->assertSee('Page 2 of 2')->assertSee($matches->last()->email)
            ->assertDontSee($matches->first()->email)->assertDontSee($others->last()->email);
    }

    public function test_guests_coaches_and_members_cannot_browse_or_search_the_directory(): void
    {
        $this->get('/admin/contact')->assertRedirect(route('login'));
        $this->post('/admin/contact', ['search' => 'Alex'])->assertRedirect(route('login'));

        foreach (['coach', 'member'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->get('/admin/contact')->assertForbidden();
            $this->post('/admin/contact', ['search' => 'Alex'])->assertForbidden();
        }
    }

    public function test_search_database_failures_do_not_report_contact_bindings(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        Exceptions::fake();
        DB::beforeExecuting(function ($sql, $bindings) {
            if (str_contains(implode(' ', $bindings), 'private@fixture.test')) {
                throw new QueryException('testing', $sql, $bindings, new PDOException('Directory unavailable'));
            }
        });

        $this->actingAs($staff)->post('/admin/contact', ['search' => 'private@fixture.test'])
            ->assertStatus(503)->assertDontSee('private@fixture.test');
        Exceptions::assertNotReported(QueryException::class);
    }
}
