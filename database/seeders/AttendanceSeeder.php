<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $member = User::query()->where('email', 'member@rushgym.test')->first();
        $staff = User::query()->where('email', 'admin@rushgym.test')->first();

        if ($member === null || Attendance::query()->where('user_id', $member->id)->exists()) {
            return;
        }

        foreach ([
            [5, 8, 10, 95],
            [3, 17, 35, 80],
            [1, 7, 20, 110],
        ] as [$daysAgo, $hour, $minute, $duration]) {
            $checkedInAt = now()->subDays($daysAgo)->setTime($hour, $minute);

            Attendance::query()->create([
                'user_id' => $member->id,
                'checked_in_at' => $checkedInAt,
                'checked_out_at' => $checkedInAt->copy()->addMinutes($duration),
                'checked_in_by' => $staff?->id,
                'checked_out_by' => $staff?->id,
                'source' => 'qr',
            ]);
        }
    }
}
