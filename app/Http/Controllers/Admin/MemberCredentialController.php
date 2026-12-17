<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MemberCredentialController extends Controller
{
    public function store(User $member): Response
    {
        abort_unless($member->role === 'member', 404);
        $password = Str::password(16);
        DB::transaction(function () use ($member, $password): void {
            $member->setRememberToken(Str::random(60));
            $member->fill(['password' => $password, 'must_change_password' => true, 'temporary_password_expires_at' => now()->addDay()])->save();
            DB::table('sessions')->where('user_id', $member->id)->delete();
        });

        return response()->view('admin.member-credentials', ['credentials' => [['email' => $member->email, 'password' => $password]]])
            ->header('Cache-Control', 'no-store, private');
    }
}
