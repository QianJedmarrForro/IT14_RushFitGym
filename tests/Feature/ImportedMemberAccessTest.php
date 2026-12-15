<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ImportedMemberAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_sample_import_can_complete_password_approval_payment_and_attendance_flow(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $response = $this->actingAs($staff)->post(route('admin.member-import.store'), [
            'file' => UploadedFile::fake()->createWithContent('members.csv', file_get_contents(base_path('docs/sample-members.csv'))),
        ])->assertOk()->assertViewHas('imported', 12)->assertViewHas('credentials');
        $credentials = $response->viewData('credentials');
        $this->assertCount(12, $credentials);
        $member = User::where('email', $credentials[0]['email'])->firstOrFail();
        $this->assertTrue($member->temporary_password_expires_at->isFuture());
        $this->assertTrue(Hash::check($credentials[0]['password'], $member->password));
        $this->post(route('logout'));
        $this->post(route('login.store'), ['role' => 'member', 'email' => $member->email, 'password' => $credentials[0]['password']])->assertRedirect(route('account.password.edit'));
        $this->get(route('member.home'))->assertRedirect(route('account.password.edit'));
        $this->put(route('account.password.update'), ['current_password' => $credentials[0]['password'], 'password' => 'MyNewPassword123!', 'password_confirmation' => 'MyNewPassword123!'])->assertSessionHasNoErrors();
        $this->assertFalse($member->refresh()->must_change_password);
        $this->assertNull($member->temporary_password_expires_at);
        $this->get(route('member.home'))->assertOk()->assertDontSee('Your membership QR');
        $this->actingAs($staff)->post(route('admin.members.approve', $member))->assertSessionHasNoErrors();
        $payment = $member->membershipTransactions()->firstOrFail();
        $this->post(route('admin.payments.approve', $payment))->assertSessionHasNoErrors();
        $this->actingAs($member->fresh())->get(route('member.home'))->assertOk()->assertSee('Your membership QR');
        $this->actingAs($staff)->postJson(route('admin.attendance.scan'), ['member_id' => $member->member_id])->assertOk()->assertJsonPath('action', 'checked_in');
        $this->travel(5)->seconds();
        $this->postJson(route('admin.attendance.scan'), ['member_id' => $member->member_id])->assertOk()->assertJsonPath('action', 'checked_out');
        $this->actingAs($member->fresh())->get(route('member.attendance'))->assertOk();
        $this->assertDatabaseCount('attendances', 1);
    }

    public function test_only_staff_can_reissue_a_member_temporary_password(): void
    {
        $member = User::factory()->create(['password' => 'OldPassword123!']);
        $this->actingAs($member)->post('/admin/members/'.$member->id.'/credentials')->assertForbidden();
        $staff = User::factory()->create(['role' => 'staff']);
        $response = $this->actingAs($staff)->post('/admin/members/'.$member->id.'/credentials')->assertOk()->assertViewHas('credentials');
        $password = $response->viewData('credentials')[0]['password'];
        $this->assertTrue(Hash::check($password, $member->fresh()->password));
        $this->assertFalse(Hash::check('OldPassword123!', $member->fresh()->password));
        $this->assertTrue($member->fresh()->must_change_password);
        $this->post('/admin/members/'.$staff->id.'/credentials')->assertNotFound();
    }
}
