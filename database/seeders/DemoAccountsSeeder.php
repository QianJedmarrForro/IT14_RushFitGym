<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@rushgym.test'],
            [
                'name' => 'Rush Gym Admin',
                'password' => Hash::make('RushAdmin123!'),
                'role' => 'staff',
                'approval_status' => 'approved',
                'approved_at' => now(),
            ],
        );

        $coach = User::updateOrCreate(
            ['email' => 'coach@rushgym.test'],
            [
                'name' => 'Coach Maya Santos',
                'password' => Hash::make('RushCoach123!'),
                'phone' => '09171234568',
                'role' => 'coach',
                'approval_status' => 'approved',
                'approved_at' => now(),
                'approved_by' => $admin->id,
            ],
        );

        User::updateOrCreate(
            ['email' => 'member@rushgym.test'],
            [
                'name' => 'Demo Member',
                'password' => Hash::make('RushMember123!'),
                'phone' => '09171234567',
                'role' => 'member',
                'member_id' => 'RFG-DEMO-001',
                'fitness_goal' => null,
                'date_of_birth' => null,
                'gender' => null,
                'emergency_contact_name' => null,
                'emergency_contact_phone' => null,
                'available_days' => null,
                'available_from' => null,
                'available_until' => null,
                'membership_plan' => null,
                'coaching_preference' => null,
                'coach_id' => null,
                'approval_status' => 'pending',
                'onboarding_completed_at' => null,
                'approved_at' => null,
                'approved_by' => null,
            ],
        );
    }
}
