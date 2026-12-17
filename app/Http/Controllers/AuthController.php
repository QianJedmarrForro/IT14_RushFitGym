<?php

namespace App\Http\Controllers;

use App\Actions\CreateCoachAssignmentRequest;
use App\Http\Requests\RegisterMemberRequest;
use App\Models\MembershipTransaction;
use App\Models\User;
use App\Notifications\PortalAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:member,staff,coach'],
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attemptWhen(
            ['email' => $data['email'], 'password' => $data['password']],
            fn (User $user) => ! $user->temporaryPasswordExpired(),
        )) {
            return back()
                ->withErrors(['email' => 'Wrong email or password.'])
                ->onlyInput('email', 'role');
        }

        $request->session()->regenerate();

        if (Auth::user()->role !== $data['role']) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'This is not a '.$data['role'].' account. Pick the right tab.'])
                ->onlyInput('email', 'role');
        }

        $user = $request->user();

        if ($user->must_change_password) {
            return redirect()->route($user->passwordChangeRoute());
        }

        if ($user->role === 'member' && $user->onboarding_completed_at === null) {
            return redirect()->route('member.onboarding.show');
        }

        return redirect()->intended($this->home($user->role));
    }

    public function showRegister(): View
    {
        $coaches = User::query()
            ->where('role', 'coach')
            ->where('approval_status', 'approved')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('auth.register-multistep', [
            'coaches' => $coaches,
            'formAction' => route('register.store'),
            'isOnboarding' => false,
            'member' => null,
            'plans' => MembershipTransaction::plans(),
        ]);
    }

    public function register(RegisterMemberRequest $request, CreateCoachAssignmentRequest $createCoachRequest): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data, $createCoachRequest): User {
            $user = User::create([
                'name' => trim($data['full_name']),
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => 'member',
                'fitness_goal' => $data['fitness_goal'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'emergency_contact_name' => $data['emergency_contact_name'],
                'emergency_contact_phone' => $data['emergency_contact_phone'],
                'available_days' => $data['available_days'],
                'available_from' => $data['available_from'],
                'available_until' => $data['available_until'],
                'membership_plan' => $data['membership_plan'],
                'payment_method' => $data['payment_method'],
                'coaching_preference' => $data['coaching_preference'],
                'coach_id' => null,
                'approval_status' => 'pending',
                'onboarding_completed_at' => now(),
            ]);

            $user->update(['member_id' => 'RFG-'.str_pad((string) $user->id, 6, '0', STR_PAD_LEFT)]);
            $createCoachRequest->handle($user, isset($data['preferred_coach']) ? (int) $data['preferred_coach'] : null, $data['preferred_date'] ?? null);
            MembershipTransaction::pendingFor($user, 'registration', $data['membership_plan']);
            Notification::send(
                User::query()->where('role', 'staff')->get(),
                new PortalAlert('New member application', $user->name.' submitted a cash membership application.', route('admin.reviews.index', absolute: false)),
            );

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('member.home')
            ->with('onboarding_submitted', true)
            ->with('status', 'Membership application submitted for review.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function home(string $role): string
    {
        return match ($role) {
            'staff' => '/admin/overview',
            'coach' => '/coach/home',
            default => '/member/home',
        };
    }
}
