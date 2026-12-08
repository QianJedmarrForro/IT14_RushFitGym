<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoSeedPersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_reseeding_preserves_demo_progress_and_changed_passwords(): void
    {
        $this->seed(DatabaseSeeder::class);
        $member = User::where('email', 'member@rushgym.test')->firstOrFail();
        $member->update(['approval_status' => 'approved', 'onboarding_completed_at' => now(), 'password' => 'ChangedPassword123!', 'membership_ends_at' => now()->addDays(30)]);
        $this->seed(DatabaseSeeder::class);
        $member->refresh();
        $this->assertSame('approved', $member->approval_status);
        $this->assertNotNull($member->onboarding_completed_at);
        $this->assertTrue(Hash::check('ChangedPassword123!', $member->password));
        $this->assertDatabaseCount('users', 3);
    }
}
