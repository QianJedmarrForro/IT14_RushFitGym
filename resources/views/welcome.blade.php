<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Welcome to Rush Gym Fitness—manage your membership, coaching schedule, and QR gym pass in one place.">
    <title>Welcome · Rush Gym Fitness</title>
    <style>
        :root {
            --lime: #97f916;
            --lime-soft: #c8ff72;
            --ink: #f7f9f4;
            --muted: #aab3aa;
            --surface: #080b09;
            --line: rgba(200, 255, 114, .16);
        }

        * { box-sizing: border-box; }
        html { color-scheme: dark; }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background:
                radial-gradient(circle at 50% 18%, rgba(92, 150, 24, .24), transparent 30rem),
                radial-gradient(circle at 8% 90%, rgba(151, 249, 22, .06), transparent 24rem),
                var(--surface);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        body::before {
            position: fixed;
            inset: 0;
            z-index: -2;
            background-image:
                linear-gradient(rgba(255, 255, 255, .018) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .018) 1px, transparent 1px);
            background-size: 48px 48px;
            content: "";
            mask-image: linear-gradient(to bottom, black, transparent 78%);
        }

        body::after {
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--lime), transparent);
            content: "";
        }

        a { color: inherit; }

        .welcome {
            position: relative;
            display: grid;
            min-height: 100vh;
            padding: 32px clamp(22px, 5vw, 76px);
            place-items: center;
            overflow: hidden;
        }

        .ring {
            position: absolute;
            width: min(28vw, 430px);
            aspect-ratio: 1;
            border: 1px solid rgba(151, 249, 22, .11);
            border-radius: 50%;
            pointer-events: none;
        }

        .ring-left { top: 34%; left: 0; transform: translateX(-62%); }
        .ring-right { right: 0; bottom: 3%; transform: translateX(58%); }

        .hero {
            width: min(880px, 100%);
            text-align: center;
            animation: arrive .75s cubic-bezier(.2, .8, .2, 1) both;
        }

        .gym-mark {
            display: grid;
            width: 132px;
            height: 132px;
            margin: 0 auto 30px;
            place-items: center;
            border: 1px solid rgba(200, 255, 114, .5);
            border-radius: 50%;
            background: linear-gradient(145deg, rgba(151, 249, 22, .18), rgba(7, 35, 10, .85));
            box-shadow: 0 0 0 7px rgba(151, 249, 22, .05), 0 28px 70px rgba(0, 0, 0, .38);
        }

        .gym-mark img { width: 118px; height: 118px; object-fit: contain; }

        .eyebrow {
            margin: 0 0 20px;
            color: var(--lime);
            font-size: clamp(.78rem, 1.5vw, .96rem);
            font-weight: 850;
            letter-spacing: .38em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(3.5rem, 9vw, 7.4rem);
            line-height: .92;
            letter-spacing: -.075em;
        }

        .lead {
            max-width: 680px;
            margin: 28px auto 0;
            color: var(--muted);
            font-size: clamp(1.05rem, 2vw, 1.28rem);
            line-height: 1.65;
        }

        .actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin-top: 38px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-flex;
            min-height: 58px;
            padding: 0 25px;
            align-items: center;
            justify-content: center;
            gap: 14px;
            border: 1px solid transparent;
            border-radius: 15px;
            font-weight: 800;
            text-decoration: none;
            transition: transform .2s ease, background .2s ease, border-color .2s ease;
        }

        .button:hover { transform: translateY(-2px); }
        .button:focus-visible { outline: 3px solid rgba(151, 249, 22, .35); outline-offset: 4px; }
        .button-primary { min-width: 245px; color: #101b06; background: var(--lime); box-shadow: 0 16px 42px rgba(151, 249, 22, .17); }
        .button-primary:hover { background: var(--lime-soft); }
        .button-secondary { color: #e4eadf; border-color: rgba(255, 255, 255, .16); background: rgba(255, 255, 255, .035); }
        .button-secondary:hover { border-color: rgba(151, 249, 22, .42); background: rgba(151, 249, 22, .07); }

        .arrow { font-size: 1.35rem; line-height: 1; transition: transform .2s ease; }
        .button:hover .arrow { transform: translateX(4px); }

        @keyframes arrive {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 620px) {
            .welcome { padding-top: 48px; padding-bottom: 48px; }
            .gym-mark { width: 106px; height: 106px; margin-bottom: 26px; }
            .gym-mark img { width: 94px; height: 94px; }
            .eyebrow { letter-spacing: .25em; }
            .actions { align-items: stretch; flex-direction: column; }
            .button { width: 100%; }
            .ring { width: 250px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
    <link rel="stylesheet" href="/css/clickable-hover.css">
</head>
<body>
<main class="welcome">
    <span class="ring ring-left" aria-hidden="true"></span>
    <span class="ring ring-right" aria-hidden="true"></span>

    <section class="hero" aria-labelledby="welcome-title">
        <div class="gym-mark" aria-hidden="true">
            <img src="{{ asset('images/logo.svg') }}" alt="">
        </div>

        <p class="eyebrow">Rush Gym Fitness</p>
        <h1 id="welcome-title">Welcome to Rush</h1>
        <p class="lead">Your fitness goals, coaching schedule, membership, and gym access are ready in one connected portal.</p>

        <div class="actions">
            <a class="button button-primary" href="{{ route('login') }}">
                Continue to login <span class="arrow" aria-hidden="true">→</span>
            </a>
            <a class="button button-secondary" href="{{ route('register') }}">
                Create member account
            </a>
        </div>

    </section>
</main>
</body>
</html>
