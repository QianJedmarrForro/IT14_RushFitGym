<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'in:member,staff,coach'],
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
            return back()
                ->withErrors(['email' => 'Wrong email or password.'])
                ->onlyInput('email', 'role');
        }

        $request->session()->regenerate();

        // The tab they picked must match the account type.
        if (Auth::user()->role !== $data['role']) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'This is not a ' . $data['role'] . ' account. Pick the right tab.'])
                ->onlyInput('email', 'role');
        }

        return redirect()->intended($this->home(Auth::user()->role));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'in:member,coach'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^09\d{9}$/'],
            'facebook_url' => ['required', 'url', 'max:255', 'regex:/^https?:\/\/(www\.|m\.)?facebook\.com\/.+/i'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'phone.regex' => 'Enter 11 digits, starting with 09.',
            'facebook_url.url' => 'Enter the full link, starting with https://',
            'facebook_url.regex' => 'This should be a facebook.com link.',
        ]);

        // Only member and coach can sign up here. Staff accounts are created by the gym.
        $user = new User();
        $user->name = trim($data['first_name'] . ' ' . $data['last_name']);
        $user->email = $data['email'];
        $user->phone = $data['phone'];
        $user->facebook_url = $data['facebook_url'];
        $user->password = Hash::make($data['password']);
        $user->role = $data['role'];
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->home($user->role));
    }

    public function logout(Request $request)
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