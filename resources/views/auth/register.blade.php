<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="/images/logo.svg">
    <title>Create account · Rush Fitness Gym</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root { --dark: #062009; --bg: #f2f7ee; --ink: #08160b; --muted: #4a544e; --green: #0d5e16; --green-dark: #084a10; --line: #86a082; --red: #a3200f; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Barlow', sans-serif; color: var(--ink); background: var(--bg); min-height: 100vh; }
        a { color: inherit; }

        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 14px 24px; border-bottom: 1px solid #dde9d5; }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .logo { width: 36px; height: 34px; border-radius: 10px; background: var(--green); display: grid; place-items: center; font: italic 700 22px 'Barlow Condensed', sans-serif; color: #fff; }
        .brand span { font: 700 20px 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: .02em; }
        .topbar p { font-size: 16px; }
        .topbar p a { color: var(--green-dark); font-weight: 600; }

        .wrap { max-width: 498px; margin: 44px auto 60px; padding: 0 16px; }
        h1 { font: 700 40px/1 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .lead { font-size: 17px; line-height: 1.4; margin: 10px 0 24px; max-width: 30em; }

        .card { background: #fff; border: 1px solid #dde9d5; border-radius: 22px; padding: 24px; }
        .roles { display: grid; grid-template-columns: 1fr 1fr; background: #e1edd8; border-radius: 14px; padding: 4px; margin-bottom: 22px; }
        .roles label { cursor: pointer; }
        .roles input { position: absolute; opacity: 0; pointer-events: none; }
        .roles span { display: block; text-align: center; padding: 12px 8px; border-radius: 10px; font-weight: 600; font-size: 15px; }
        .roles input:checked + span { background: var(--dark); color: #fff; }
        .roles input:focus-visible + span { outline: 2px solid var(--green); outline-offset: 2px; }

        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .field { margin-bottom: 18px; }
        .lbl { display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; }
        .input { width: 100%; font: 400 16px 'Barlow', sans-serif; padding: 12px 14px; border: 1px solid var(--line); border-radius: 12px; background: #fff; color: var(--ink); }
        .input:focus-visible { outline: 2px solid var(--green); outline-offset: 1px; }
        .password-control { position: relative; }
        .password-control .input { padding-right: 50px; }
        .password-toggle { position: absolute; top: 50%; right: 7px; display: grid; width: 36px; height: 36px; padding: 0; border: 0; border-radius: 9px; place-items: center; color: var(--muted); background: transparent; cursor: pointer; transform: translateY(-50%); }
        .password-toggle:hover { color: var(--green-dark); background: #edf4e8; }
        .password-toggle:focus-visible { outline: 2px solid var(--green); outline-offset: 1px; }
        .password-toggle svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .password-toggle svg[hidden] { display: none; }
        .hint { font-size: 13px; margin-top: 6px; color: var(--ink); }
        .hint.bad, .fielderr { color: var(--red); }
        .fielderr { font-size: 13px; margin-top: 6px; font-weight: 500; }

        .submit { width: 100%; font: 600 16px 'Barlow', sans-serif; color: #fff; background: var(--green); border: 0; border-radius: 12px; padding: 14px; cursor: pointer; margin-top: 4px; }
        .submit:hover:not(:disabled) { background: var(--green-dark); }
        .submit:disabled { background: #a5c9a0; cursor: not-allowed; }
        .submit:focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }

        @media (max-width: 520px) { .row { grid-template-columns: 1fr; gap: 0; } .topbar p { font-size: 14px; } }
        .logo { width: 42px; height: 42px; border-radius: 50%; background: none; object-fit: contain; display: block; }
    </style>
    <link rel="stylesheet" href="/css/clickable-hover.css">
</head>
<body>

<header class="topbar">
    <a href="/" class="brand"><img class="logo" src="/images/logo.svg" alt="Rush Fitness Gym logo"><span>Rush Fitness Gym</span></a>
    <p>Already have an account? <a class="auth-action-link" href="/">Sign in</a></p>
</header>

<main class="wrap">
    <h1>Create your account</h1>
    <p class="lead">It takes a minute. Your QR pass switches on once the front desk confirms your payment.</p>

    <form class="card" id="regForm" method="POST" action="/register" novalidate>
        @csrf

        <div class="roles" role="radiogroup" aria-label="I am a">
            <label><input type="radio" name="role" value="member" {{ old('role', 'member') === 'member' ? 'checked' : '' }}><span>I'm a member</span></label>
            <label><input type="radio" name="role" value="coach" {{ old('role') === 'coach' ? 'checked' : '' }}><span>I'm a coach</span></label>
        </div>

        <div class="row">
            <div class="field">
                <label class="lbl" for="first_name">First name</label>
                <input class="input" type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required>
                @error('first_name') <div class="fielderr">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label class="lbl" for="last_name">Last name</label>
                <input class="input" type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required>
                @error('last_name') <div class="fielderr">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="field">
            <label class="lbl" for="email">Email</label>
            <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>
            @error('email') <div class="fielderr">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="lbl" for="phone">Mobile number</label>
            <input class="input" type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="09XXXXXXXXX" inputmode="numeric" maxlength="11" autocomplete="tel" required>
            @error('phone') <div class="fielderr">{{ $message }}</div> @else <div class="hint" data-hint="phone">11 digits, starting with 09.</div> @enderror
        </div>

        <div class="field">
            <label class="lbl" for="facebook_url">Facebook profile link</label>
            <input class="input" type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url') }}" placeholder="https://facebook.com/your.name" autocomplete="url" required>
            @error('facebook_url') <div class="fielderr">{{ $message }}</div> @else <div class="hint" data-hint="facebook_url">Your coach and the front desk can use this link to message you.</div> @enderror
        </div>

        <div class="field">
            <label class="lbl" for="password">Password</label>
            <div class="password-control">
                <input class="input" type="password" id="password" name="password" autocomplete="new-password" required>
                <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                    <svg data-password-show viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg>
                    <svg data-password-hide viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M3 3l18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a17.7 17.7 0 0 1-2.1 2.8M6.6 6.7C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.5 0 2.9-.4 4.1-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
            @error('password') <div class="fielderr">{{ $message }}</div> @else <div class="hint" data-hint="password">At least 8 characters.</div> @enderror
        </div>

        <button type="submit" class="submit" id="submitBtn">Create account</button>
    </form>
</main>

<script>
    (function () {
        var form = document.getElementById('regForm');
        var btn = document.getElementById('submitBtn');

        var rules = {
            first_name: function (v) { return v.trim().length > 0; },
            last_name: function (v) { return v.trim().length > 0; },
            email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()); },
            phone: function (v) { return /^09\d{9}$/.test(v); },
            facebook_url: function (v) { return /^https?:\/\/(www\.|m\.)?facebook\.com\/\S+/i.test(v.trim()); },
            password: function (v) { return v.length >= 8; }
        };

        function check() {
            var ok = true;
            Object.keys(rules).forEach(function (name) {
                if (!rules[name](form.elements[name].value)) { ok = false; }
            });
            btn.disabled = !ok;
        }

        // Phone: digits only, up to 11.
        form.elements['phone'].addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 11);
        });

        // Turn a hint red when what was typed is not valid yet.
        form.addEventListener('input', function () {
            document.querySelectorAll('[data-hint]').forEach(function (hint) {
                var name = hint.getAttribute('data-hint');
                var value = form.elements[name].value;
                hint.classList.toggle('bad', value !== '' && !rules[name](value));
            });
            check();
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
                input.focus({ preventScroll: true });
            });
        });

        check();
    })();
</script>
</body>
</html>
