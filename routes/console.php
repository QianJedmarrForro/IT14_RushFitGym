<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('rushfit:operator {--recover : Reset an existing staff or coach account}', function () {
    $recover = $this->option('recover');
    if (! $this->input->isInteractive() || (! $recover && User::where('role', 'staff')->exists())) {
        $this->error('Use an interactive terminal. Initial setup requires an empty staff roster.');

        return 1;
    }

    $name = $recover ? null : trim((string) $this->ask('Staff name'));
    $email = trim((string) $this->secret('Account email', false));
    $account = User::where('email', $email)->first();
    if ($recover) {
        if (! in_array($account?->role, ['staff', 'coach'], true)
            || ! $this->confirm('Reset this '.$account->role.' account and revoke its sessions?')) {
            return 1;
        }
    } elseif ($account || validator(compact('name', 'email'), [
        'name' => 'required|string|max:120', 'email' => 'required|email|max:255',
    ])->fails()) {
        $this->error('Provide a valid name and unused email.');

        return 1;
    }

    $password = $this->secret('Temporary password', false);
    $confirmation = $this->secret('Confirm temporary password', false);
    if (! is_string($password) || strlen($password) < 16 || strlen($password) > 72
        || trim($password) !== $password || $password !== $confirmation
        || ($account && Hash::check($password, $account->password))) {
        $this->error('Choose a new password of 16 to 72 bytes and enter it twice.');

        return 1;
    }

    $saved = DB::transaction(function () use ($account, $name, $email, $password) {
        $credentials = [
            'password' => $password, 'must_change_password' => true,
            'temporary_password_expires_at' => now()->addDay(),
        ];
        if (! $account) {
            if (User::where('role', 'staff')->lockForUpdate()->first()) {
                return false;
            }
            User::create($credentials + [
                'name' => $name, 'email' => $email, 'role' => 'staff',
                'approval_status' => 'approved', 'approved_at' => now(),
            ]);
        } else {
            $current = User::whereKey($account->id)->where('email', $email)
                ->where('role', $account->role)->lockForUpdate()->first();
            if (! $current || $current->password !== $account->password) {
                return false;
            }
            $current->setRememberToken(Str::random(60));
            $current->fill($credentials)->save();
            DB::table('sessions')->where('user_id', $current->id)->delete();
        }

        return true;
    });
    if (! $saved) {
        $this->error('Account state changed. Check the roster before retrying.');

        return 1;
    }

    $this->info('Account ready. Replace the temporary password within 24 hours.');

    return 0;
})->purpose('Create the first staff login or recover a verified staff or coach account');
