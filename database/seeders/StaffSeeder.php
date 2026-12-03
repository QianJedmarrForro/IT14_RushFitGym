<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        // Creates the staff account, or resets it if it already exists.
        $user = User::firstOrNew(['email' => 'staff@rush.test']);
        $user->name = 'Gym Staff';
        $user->password = Hash::make('password123');
        $user->role = 'staff';
        $user->save();
    }
}