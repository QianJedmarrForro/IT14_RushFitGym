<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/images/logo.png">
    <title>Sign in · Rush Fitness Gym</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root { --dark: #062009; --bg: #f2f7ee; --ink: #08160b; --muted: #4a544e; --green: #0d5e16; --green-dark: #084a10; --line: #86a082; --red: #a3200f; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Barlow', sans-serif; color: var(--ink); background: var(--bg); min-height: 100vh; }
        .split { display: grid; grid-template-columns: 1fr 1fr; min-height: 100vh; }

        .hero { background: var(--dark); color: #f1f3ec; padding: 40px 44px; display: flex; flex-direction: column; }
        .brand { display: flex; align-items: center; gap: 14px; }
        .logo { width: 48px; height: 44px; border-radius: 12px; background: var(--green); display: grid; place-items: center; font: italic 700 28px 'Barlow Condensed', sans-serif; color: #fff; }
        .brand span { font: 700 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: .02em; }
        .hero-body { flex: 1; display: flex; flex-direction: column; justify-content: center; padding: 40px 0; }
        .eyebrow { font: 600 17px 'Barlow', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #97f916; margin-bottom: 18px; }
        .hero h1 { font: 700 76px/.95 'Barlow Condensed', sans-serif; text-transform: uppercase; margin-bottom: 22px; }
        .hero p { font-size: 21px; line-height: 1.5; color: #cfe0c9; max-width: 28em; }
        .tags { display: flex; gap: 10px; flex-wrap: wrap; }
        .tag { font: 600 18px 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: .04em; border: 1px solid #2c5a32; border-radius: 999px; padding: 8px 18px; }

        .panel { display: flex; align-items: center; justify-content: center; padding: 40px 6vw; }
        .form-wrap { width: 100%; max-width: 420px; }
        .form-wrap h2 { font: 700 40px 'Barlow Condensed', sans-serif; text-transform: uppercase; line-height: 1; }
        .lead { font-size: 17px; line-height: 1.4; margin: 10px 0 24px; }

        .roles { display: grid; grid-template-columns: repeat(3, 1fr); background: #e1edd8; border-radius: 14px; padding: 4px; margin-bottom: 22px; }
        .roles label { cursor: pointer; }
        .roles input { position: absolute; opacity: 0; pointer-events: none; }
        .roles span { display: block; text-align: center; padding: 14px 8px; border-radius: 10px; font-weight: 600; font-size: 17px; }
        .roles input:checked + span { background: var(--dark); color: #fff; }
        .roles input:focus-visible + span { outline: 2px solid var(--green); outline-offset: 2px; }

        .field { margin-bottom: 16px; }
        .lbl { display: block; font-weight: 600; font-size: 15px; margin-bottom: 6px; }
        .input { width: 100%; font: 400 17px 'Barlow', sans-serif; padding: 15px 16px; border: 1px solid var(--line); border-radius: 12px; background: #fff; color: var(--ink); }
        .input:focus-visible { outline: 2px solid var(--green); outline-offset: 1px; }
        .submit { width: 100%; font: 600 18px 'Barlow', sans-serif; color: #fff; background: var(--green); border: 0; border-radius: 12px; padding: 16px; cursor: pointer; margin-top: 6px; }
        .submit:hover { background: var(--green-dark); }
        .submit:focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }
        .alt { margin-top: 22px; font-size: 17px; }
        .alt a { color: var(--green-dark); font-weight: 600; text-decoration: underline; }
        .alert { background: #f8dfda; color: var(--red); border-radius: 12px; padding: 12px 16px; margin-bottom: 16px; font-size: 16px; font-weight: 500; }
        .fielderr { color: var(--red); font-size: 15px; margin-top: 5px; }

        @media (max-width: 900px) {
            .split { grid-template-columns: 1fr; }
            .hero { padding: 28px 24px; }
            .hero h1 { font-size: 52px; }
            .hero-body { padding: 28px 0; }
            .panel { padding: 32px 24px 48px; }
        }
        .logo { width: 60px; height: 60px; border-radius: 50%; background: none; object-fit: contain; display: block; }
    </style>
</head>
<body>
<div class="split">
    <section class="hero">
        <div class="brand">
            <img class="logo" src="/images/logo.png" alt="Rush Fitness Gym logo">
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
                    <input class="input" type="password" id="password" name="password" placeholder="Your password" autocomplete="current-password" required>
                </div>

                <button type="submit" class="submit" id="submitBtn">Sign in to my pass</button>
            </form>

            <p class="alt">New to Rush? <a href="/register">Create a member account</a></p>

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
    })();
</script>
</body>
</html>