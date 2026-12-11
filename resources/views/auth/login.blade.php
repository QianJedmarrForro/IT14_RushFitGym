@extends('layouts.guest')
@section('title', 'Sign in · Rush Fitness Gym')
@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/pages/auth-login.css">
    <link rel="stylesheet" href="/css/clickable-hover.css">
@endpush
@section('content')
<div class="split">
    <section class="hero">
        <div class="brand">
            <img class="logo" src="/images/logo.svg" alt="Rush Fitness Gym logo">
            <span>Rush Fitness Gym</span>
        </div>
        <div class="hero-body">
            <div class="eyebrow">Tagum City · Since March 2020</div>
            <h1>Scan in.<br>Get to work.</h1>
            <p>Members show a QR pass at the front desk. Staff check the subscription before anyone walks in. No logbooks, no queue.</p>
        </div>
        <div class="tags">
            <span class="tag">Boxing</span>
            <span class="tag">MMA</span>
            <span class="tag">Muay Thai</span>
        </div>
    </section>

    <section class="panel">
        <div class="form-wrap">
            <h2>Sign in</h2>
            <p class="lead">Open your QR pass, check your membership and message your coach.</p>

            @if ($errors->any())
                <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="roles" role="radiogroup" aria-label="Sign in as">
                    <label><input type="radio" name="role" value="member" {{ old('role', 'member') === 'member' ? 'checked' : '' }}><span>Member</span></label>
                    <label><input type="radio" name="role" value="staff" {{ old('role') === 'staff' ? 'checked' : '' }}><span>Staff</span></label>
                    <label><input type="radio" name="role" value="coach" {{ old('role') === 'coach' ? 'checked' : '' }}><span>Coach</span></label>
                </div>

                <div class="field">
                    <label class="lbl" for="email">Email</label>
                    <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>
                </div>
                <div class="field">
                    <label class="lbl" for="password">Password</label>
                    <div class="password-control">
                        <input class="input" type="password" id="password" name="password" placeholder="Your password" autocomplete="current-password" required>
                        <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                            <svg data-password-show viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg>
                            <svg data-password-hide viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M3 3l18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a17.7 17.7 0 0 1-2.1 2.8M6.6 6.7C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.5 0 2.9-.4 4.1-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit" id="submitBtn">Sign in to my pass</button>
            </form>

            <p class="alt">New to Rush? <a class="auth-action-link" href="/register">Create a member account</a></p>

        </div>
    </section>
</div>

<script>
    // Change the button text to match the selected tab.
    (function () {
        var labels = { member: 'Sign in to my pass', staff: 'Sign in to the front desk', coach: 'Sign in to my members' };
        var btn = document.getElementById('submitBtn');
        document.querySelectorAll('input[name="role"]').forEach(function (r) {
            r.addEventListener('change', function () { btn.textContent = labels[r.value]; });
            if (r.checked) { btn.textContent = labels[r.value]; }
        });

        document.querySelectorAll('[data-password-toggle]').forEach(function (toggle) {
            var input = document.getElementById(toggle.dataset.passwordToggle);
            toggle.addEventListener('click', function () {
                var isVisible = input.type === 'text';
                input.type = isVisible ? 'password' : 'text';
                toggle.setAttribute('aria-pressed', isVisible ? 'false' : 'true');
                toggle.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
                toggle.querySelector('[data-password-show]').hidden = !isVisible;
                toggle.querySelector('[data-password-hide]').hidden = isVisible;
            });
        });
    })();
</script>
@endsection
