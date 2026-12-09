<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $isOnboarding ? 'Complete Member Onboarding' : 'Member Registration' }} · Rush Gym Fitness</title>
    <style>
        :root {
            --mint-50: #f2fbf7;
            --mint-100: #dcf7ea;
            --mint-200: #bcebd5;
            --mint-400: #52c99a;
            --mint-500: #25ad7b;
            --mint-600: #16875f;
            --mint-700: #126b4d;
            --ink: #15211c;
            --muted: #637069;
            --line: #dfe8e3;
            --surface: #ffffff;
            --danger: #c53f4b;
            --shadow: 0 24px 70px rgba(32, 81, 61, .12);
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background:
                radial-gradient(circle at 10% 8%, rgba(82, 201, 154, .15), transparent 28rem),
                radial-gradient(circle at 92% 85%, rgba(188, 235, 213, .36), transparent 30rem),
                #f7faf8;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        button, input, select { font: inherit; }
        button, label { -webkit-tap-highlight-color: transparent; }

        .page-shell {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0 56px;
        }

        .brand-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--ink);
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: -.02em;
            text-decoration: none;
        }

        .brand-mark {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(145deg, var(--mint-400), var(--mint-700));
            box-shadow: 0 10px 24px rgba(37, 173, 123, .24);
        }

        .brand-mark svg { width: 23px; height: 23px; }

        .signin-link { color: var(--muted); font-size: .9rem; }
        .signin-link a { color: var(--mint-700); font-weight: 700; text-underline-offset: 3px; }

        .registration-card {
            overflow: hidden;
            border: 1px solid rgba(207, 224, 216, .9);
            border-radius: 28px;
            background: rgba(255, 255, 255, .96);
            box-shadow: var(--shadow);
        }

        .progress-panel {
            padding: 30px clamp(24px, 5vw, 60px) 27px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(180deg, #fff, #fbfefc);
        }

        .progress-eyebrow {
            margin: 0 0 18px;
            color: var(--mint-700);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .steps {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .steps::before,
        .progress-line {
            position: absolute;
            top: 18px;
            right: 12.5%;
            left: 12.5%;
            height: 2px;
            border-radius: 999px;
            content: "";
        }

        .steps::before { background: #e3ebe7; }

        .progress-line {
            z-index: 1;
            width: 0;
            right: auto;
            background: var(--mint-500);
            transition: width .38s ease;
        }

        .step-item {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            flex-direction: column;
            gap: 9px;
            color: #8a958f;
            font-size: .78rem;
            font-weight: 650;
            text-align: center;
            transition: color .25s ease;
        }

        .step-number {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border: 2px solid #dbe5e0;
            border-radius: 50%;
            background: #fff;
            transition: border-color .25s ease, background .25s ease, color .25s ease, transform .25s ease;
        }

        .step-item.is-active,
        .step-item.is-complete { color: var(--ink); }

        .step-item.is-active .step-number {
            border-color: var(--mint-500);
            color: #fff;
            background: var(--mint-500);
            box-shadow: 0 0 0 6px var(--mint-100);
            transform: scale(1.05);
        }

        .step-item.is-complete .step-number {
            border-color: var(--mint-500);
            color: var(--mint-700);
            background: var(--mint-100);
        }

        .form-body { padding: clamp(28px, 5vw, 58px); }

        .server-errors {
            margin-bottom: 28px;
            padding: 16px 18px;
            border: 1px solid #f1c6ca;
            border-radius: 14px;
            color: #8c2630;
            background: #fff5f6;
            font-size: .9rem;
        }

        .server-errors strong { display: block; margin-bottom: 6px; }
        .server-errors ul { margin: 0; padding-left: 18px; }

        .form-slide {
            display: none;
            opacity: 0;
            transform: translateX(18px);
        }

        .form-slide.is-active {
            display: block;
            animation: slide-in .36s ease both;
        }

        .form-slide.is-reversing { animation-name: slide-in-reverse; }

        @keyframes slide-in {
            from { opacity: 0; transform: translateX(18px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes slide-in-reverse {
            from { opacity: 0; transform: translateX(-18px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .slide-heading { margin-bottom: 30px; }
        .slide-kicker { margin: 0 0 8px; color: var(--mint-700); font-size: .76rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .slide-heading h1 { margin: 0; font-size: clamp(1.65rem, 3vw, 2.35rem); line-height: 1.12; letter-spacing: -.045em; }
        .slide-heading p { max-width: 650px; margin: 11px 0 0; color: var(--muted); font-size: .97rem; line-height: 1.65; }

        .choice-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; }
        .choice-card { position: relative; display: block; cursor: pointer; }
        .choice-card input { position: absolute; width: 1px; height: 1px; opacity: 0; }

        .choice-content {
            display: flex;
            min-height: 178px;
            height: 100%;
            padding: 20px 17px;
            border: 1px solid var(--line);
            border-radius: 18px;
            flex-direction: column;
            background: #fff;
            transition: border-color .2s ease, background .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .choice-card:hover .choice-content { border-color: var(--mint-400); transform: translateY(-2px); }
        .choice-card input:checked + .choice-content { border-color: var(--mint-500); background: var(--mint-50); box-shadow: 0 0 0 3px rgba(82, 201, 154, .16); }
        .choice-card input:focus-visible + .choice-content { outline: 3px solid rgba(37, 173, 123, .28); outline-offset: 3px; }

        .choice-icon {
            display: grid;
            width: 42px;
            height: 42px;
            margin-bottom: 22px;
            place-items: center;
            border-radius: 13px;
            color: var(--mint-700);
            background: var(--mint-100);
        }

        .choice-icon svg { width: 21px; height: 21px; }
        .choice-content strong { font-size: .94rem; line-height: 1.25; }
        .choice-content small { display: block; margin-top: 7px; color: var(--muted); font-size: .78rem; line-height: 1.45; }

        .field-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
        .field-group { min-width: 0; }
        .field-group.full-width { grid-column: 1 / -1; }

        .field-label {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
            font-size: .85rem;
            font-weight: 700;
        }

        .optional { color: #8a958f; font-size: .74rem; font-weight: 500; }

        .form-control {
            width: 100%;
            min-height: 50px;
            padding: 0 14px;
            border: 1px solid #cfdad4;
            border-radius: 12px;
            outline: none;
            color: var(--ink);
            background: #fff;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        select.form-control { cursor: pointer; }
        .form-control::placeholder { color: #9ca7a1; }
        .form-control:focus { border-color: var(--mint-500); box-shadow: 0 0 0 4px rgba(82, 201, 154, .14); }
        .form-control.is-invalid { border-color: var(--danger); box-shadow: 0 0 0 3px rgba(197, 63, 75, .1); }
        .password-control { position: relative; }
        .password-control .form-control { padding-right: 52px; }
        .password-toggle { position: absolute; top: 25px; right: 8px; display: grid; width: 38px; height: 38px; padding: 0; border: 0; border-radius: 9px; place-items: center; color: var(--muted); background: transparent; cursor: pointer; transform: translateY(-50%); }
        .password-toggle:hover { color: var(--mint-700); background: var(--mint-50); }
        .password-toggle:focus-visible { outline: 3px solid rgba(37, 173, 123, .25); outline-offset: 1px; }
        .password-toggle svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .password-toggle svg[hidden] { display: none; }

        .field-hint { margin: 7px 0 0; color: var(--muted); font-size: .75rem; line-height: 1.45; }
        .field-error { min-height: 1.1rem; margin: 6px 0 0; color: var(--danger); font-size: .76rem; font-weight: 650; }

        .days-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; }
        .day-toggle { position: relative; cursor: pointer; }
        .day-toggle input { position: absolute; width: 1px; height: 1px; opacity: 0; }
        .day-toggle span {
            display: grid;
            min-height: 48px;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 12px;
            color: var(--muted);
            background: #fff;
            font-size: .82rem;
            font-weight: 700;
            transition: .2s ease;
        }

        .day-toggle:hover span { border-color: var(--mint-400); }
        .day-toggle input:checked + span { border-color: var(--mint-500); color: var(--mint-700); background: var(--mint-100); box-shadow: 0 0 0 2px rgba(82, 201, 154, .12); }
        .day-toggle input:focus-visible + span { outline: 3px solid rgba(37, 173, 123, .25); outline-offset: 2px; }

        .time-card { margin-top: 25px; padding: 24px; border: 1px solid var(--line); border-radius: 18px; background: #fbfefc; }
        .time-grid { display: grid; grid-template-columns: 1fr auto 1fr; align-items: end; gap: 18px; }
        .time-separator { padding-bottom: 16px; color: #93a099; font-weight: 800; }
        .hours-note { display: inline-flex; align-items: center; gap: 8px; margin-top: 17px; color: var(--mint-700); font-size: .8rem; font-weight: 700; }
        .hours-note svg { width: 17px; height: 17px; }

        .plan-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        .plan-card { position: relative; cursor: pointer; }
        .plan-card input { position: absolute; width: 1px; height: 1px; opacity: 0; }
        .plan-content { display: flex; min-height: 220px; padding: 22px; border: 1px solid var(--line); border-radius: 18px; flex-direction: column; background: #fff; transition: .2s ease; }
        .plan-image { height: 112px; margin: -22px -22px 18px; border-radius: 16px 16px 0 0; background-position: center; background-size: cover; box-shadow: inset 0 -34px 34px rgba(5, 20, 12, .18); }
        .plan-card:hover .plan-content { border-color: var(--mint-400); transform: translateY(-2px); }
        .plan-card input:checked + .plan-content { border-color: var(--mint-500); background: var(--mint-50); box-shadow: 0 0 0 3px rgba(82, 201, 154, .15); }
        .plan-card input:focus-visible + .plan-content { outline: 3px solid rgba(37, 173, 123, .25); outline-offset: 3px; }
        .plan-name { font-size: 1rem; font-weight: 800; }
        .plan-price { margin: 12px 0 18px; font-size: 1.75rem; font-weight: 850; letter-spacing: -.05em; }
        .plan-price small { color: var(--muted); font-size: .75rem; font-weight: 600; letter-spacing: 0; }
        .plan-features { display: grid; gap: 9px; margin: auto 0 0; color: var(--muted); font-size: .78rem; }
        .plan-features > span { display: flex; gap: 8px; align-items: flex-start; }
        .plan-features > span::before { color: var(--mint-600); content: "✓"; font-weight: 900; }

        .section-divider { height: 1px; margin: 32px 0; border: 0; background: var(--line); }
        .subheading { margin: 0 0 16px; font-size: 1.05rem; }
        .coach-options { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .coach-option { position: relative; cursor: pointer; }
        .coach-option input { position: absolute; width: 1px; height: 1px; opacity: 0; }
        .coach-option span { display: block; min-height: 82px; padding: 17px; border: 1px solid var(--line); border-radius: 14px; background: #fff; transition: .2s ease; }
        .coach-option strong { display: block; margin-bottom: 5px; font-size: .87rem; }
        .coach-option small { color: var(--muted); font-size: .75rem; line-height: 1.35; }
        .coach-option:hover span { border-color: var(--mint-400); }
        .coach-option input:checked + span { border-color: var(--mint-500); background: var(--mint-50); box-shadow: 0 0 0 2px rgba(82, 201, 154, .13); }
        .coach-option input:focus-visible + span { outline: 3px solid rgba(37, 173, 123, .25); outline-offset: 3px; }

        .coach-picker { display: none; margin-top: 18px; }
        .coach-picker.is-visible { display: block; animation: reveal .25s ease both; }
        .payment-options { display: flex; gap: 12px; flex-wrap: wrap; }
        .payment-option { position: relative; cursor: pointer; }
        .payment-option input { position: absolute; width: 1px; height: 1px; opacity: 0; }
        .payment-option span { display: block; min-width: 130px; padding: 15px 18px; border: 1px solid var(--line); border-radius: 13px; font-weight: 800; text-align: center; transition: .2s ease; }
        .payment-option input:checked + span { border-color: var(--mint-500); color: var(--mint-700); background: var(--mint-50); box-shadow: 0 0 0 3px rgba(82, 201, 154, .15); }

        @keyframes reveal {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .step-error {
            display: none;
            margin: 22px 0 0;
            padding: 12px 14px;
            border-radius: 11px;
            color: #952d38;
            background: #fff1f2;
            font-size: .84rem;
            font-weight: 650;
        }

        .step-error.is-visible { display: block; }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 34px;
            padding-top: 26px;
            border-top: 1px solid var(--line);
        }

        .button {
            display: inline-flex;
            min-height: 48px;
            padding: 0 21px;
            border: 0;
            border-radius: 12px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-size: .88rem;
            font-weight: 800;
            cursor: pointer;
            transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
        }

        .button:hover { transform: translateY(-1px); }
        .button:focus-visible { outline: 3px solid rgba(37, 173, 123, .3); outline-offset: 3px; }
        .button-secondary { color: var(--ink); background: #eef3f0; }
        .button-secondary:hover { background: #e4ece8; }
        .button-primary { color: #fff; background: var(--mint-600); box-shadow: 0 10px 25px rgba(22, 135, 95, .2); }
        .button-primary:hover { background: var(--mint-700); }
        .button[hidden] { display: none; }
        .button:disabled { opacity: .65; cursor: wait; transform: none; }
        .button svg { width: 17px; height: 17px; }

        .step-count { color: var(--muted); font-size: .8rem; font-weight: 650; }

        @media (max-width: 900px) {
            .choice-grid { grid-template-columns: repeat(2, 1fr); }
            .choice-card:last-child { grid-column: 1 / -1; }
            .choice-content { min-height: 145px; }
            .choice-icon { margin-bottom: 16px; }
            .days-grid { grid-template-columns: repeat(4, 1fr); }
        }

        @media (max-width: 720px) {
            .page-shell { width: min(100% - 20px, 620px); padding-top: 18px; }
            .brand-bar { margin-bottom: 18px; padding: 0 5px; }
            .brand span { display: none; }
            .registration-card { border-radius: 22px; }
            .progress-panel { padding: 24px 20px 22px; }
            .step-label { display: none; }
            .steps::before, .progress-line { right: 12.5%; left: 12.5%; }
            .form-body { padding: 28px 20px; }
            .field-grid, .plan-grid, .coach-options { grid-template-columns: 1fr; }
            .time-grid { grid-template-columns: 1fr; gap: 14px; }
            .time-separator { display: none; }
            .plan-content { min-height: 0; }
        }

        @media (max-width: 460px) {
            .choice-grid { grid-template-columns: 1fr; }
            .choice-card:last-child { grid-column: auto; }
            .choice-content { min-height: 0; }
            .days-grid { grid-template-columns: repeat(2, 1fr); }
            .form-actions { flex-wrap: wrap; }
            .step-count { width: 100%; order: -1; text-align: center; }
            .button { flex: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
        }
    </style>
    <link rel="stylesheet" href="/css/clickable-hover.css">
    @if ($isOnboarding)<link rel="stylesheet" href="/css/member-portal.css">@endif
</head>
<body>
@if ($isOnboarding)
<div class="portal-onboarding">
    @include('member.partials.sidebar', ['active' => 'overview'])
    <div class="portal-onboarding-workspace">
        @include('member.partials.topbar')
@endif
<div class="page-shell">
    <header class="brand-bar">
        <a class="brand" href="{{ url('/') }}" aria-label="Rush Gym Fitness home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6.5 8.5v7M3.5 10v4M17.5 8.5v7M20.5 10v4M6.5 12h11"/>
                </svg>
            </span>
            <span>Rush Gym Fitness</span>
        </a>
        <div class="signin-link">
            @if ($isOnboarding)
                Signed in as <strong>{{ $member->email }}</strong>
            @else
                Already a member? <a href="{{ url('/') }}">Sign in</a>
            @endif
        </div>
    </header>

    <main class="registration-card">
        <div class="progress-panel">
            <p class="progress-eyebrow">Member registration</p>
            <ol class="steps" id="stepIndicator" aria-label="Registration progress">
                <span class="progress-line" id="progressLine" aria-hidden="true"></span>
                <li class="step-item is-active" data-step-indicator="0" aria-current="step">
                    <span class="step-number">1</span>
                    <span class="step-label">Fitness goal</span>
                </li>
                <li class="step-item" data-step-indicator="1">
                    <span class="step-number">2</span>
                    <span class="step-label">Your details</span>
                </li>
                <li class="step-item" data-step-indicator="2">
                    <span class="step-number">3</span>
                    <span class="step-label">Availability</span>
                </li>
                <li class="step-item" data-step-indicator="3">
                    <span class="step-number">4</span>
                    <span class="step-label">Membership</span>
                </li>
            </ol>
        </div>

        <form class="form-body" id="memberRegistrationForm" method="POST" action="{{ $formAction }}" novalidate>
            @csrf

            @if ($errors->any())
                <div class="server-errors" role="alert">
                    <strong>Please review the information below.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="form-slide is-active" data-step="0" aria-labelledby="step-one-heading">
                <div class="slide-heading">
                    <p class="slide-kicker">Step 1 of 4</p>
                    <h1 id="step-one-heading">What is your main fitness goal?</h1>
                    <p>Choose the goal that matters most right now. This helps us tailor your gym experience.</p>
                </div>

                <div class="choice-grid" role="radiogroup" aria-label="Main fitness goal">
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="weight_loss" {{ old('fitness_goal', $member?->fitness_goal) === 'weight_loss' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21a9 9 0 1 0-9-9"/><path d="M3 4v5h5"/><path d="m9 12 2 2 4-5"/></svg>
                            </span>
                            <strong>Weight Loss</strong>
                            <small>Build sustainable habits and reduce body fat.</small>
                        </span>
                    </label>
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="muscle_gain" {{ old('fitness_goal', $member?->fitness_goal) === 'muscle_gain' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 7.5v9M3.5 9.5v5M17.5 7.5v9M20.5 9.5v5M6.5 12h11"/></svg>
                            </span>
                            <strong>Muscle Gain / Hypertrophy</strong>
                            <small>Grow muscle with focused, progressive training.</small>
                        </span>
                    </label>
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="strength_conditioning" {{ old('fitness_goal', $member?->fitness_goal) === 'strength_conditioning' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 2.2 6.8H21l-5.5 4 2.1 6.7-5.6-4.1-5.6 4.1 2.1-6.7-5.5-4h6.8z"/></svg>
                            </span>
                            <strong>Strength &amp; Conditioning</strong>
                            <small>Improve power, movement, and performance.</small>
                        </span>
                    </label>
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="endurance_cardio" {{ old('fitness_goal', $member?->fitness_goal) === 'endurance_cardio' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2-5 4 10 2-5h6"/></svg>
                            </span>
                            <strong>Endurance &amp; Cardio</strong>
                            <small>Boost stamina, heart health, and energy.</small>
                        </span>
                    </label>
                    <label class="choice-card">
                        <input type="radio" name="fitness_goal" value="general_wellness" {{ old('fitness_goal', $member?->fitness_goal) === 'general_wellness' ? 'checked' : '' }} required>
                        <span class="choice-content">
                            <span class="choice-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/></svg>
                            </span>
                            <strong>General Health &amp; Wellness</strong>
                            <small>Move better, feel stronger, and stay active.</small>
                        </span>
                    </label>
                </div>
                <p class="step-error" data-step-error role="alert">Please select your main fitness goal before continuing.</p>
            </section>

            <section class="form-slide" data-step="1" aria-labelledby="step-two-heading" hidden>
                <div class="slide-heading">
                    <p class="slide-kicker">Step 2 of 4</p>
                    <h1 id="step-two-heading">Client Information</h1>
                    <p>Tell us a little about yourself so we can create your member profile and keep your account secure.</p>
                </div>

                <div class="field-grid">
                    <div class="field-group full-width">
                        <label class="field-label" for="full_name">Full Name</label>
                        <input class="form-control" id="full_name" name="full_name" type="text" value="{{ old('full_name', $member?->name) }}" autocomplete="name" placeholder="e.g. Alex Rivera" minlength="2" maxlength="120" required>
                        <p class="field-error" data-error-for="full_name"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="email">Email Address</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $member?->email) }}" autocomplete="email" placeholder="alex@example.com" maxlength="255" required>
                        <p class="field-error" data-error-for="email"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="phone">Phone Number</label>
                        <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone', $member?->phone) }}" autocomplete="tel" inputmode="tel" placeholder="09XXXXXXXXX" pattern="(?:\+63|0)9\d{9}" required>
                        <p class="field-hint">Use 09XXXXXXXXX or +639XXXXXXXXX.</p>
                        <p class="field-error" data-error-for="phone"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="date_of_birth">Date of Birth</label>
                        <input class="form-control" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $member?->date_of_birth?->format('Y-m-d')) }}" autocomplete="bday" required>
                        <p class="field-error" data-error-for="date_of_birth"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="gender">Gender</label>
                        <select class="form-control" id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <option value="female" {{ old('gender', $member?->gender) === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="male" {{ old('gender', $member?->gender) === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="non_binary" {{ old('gender', $member?->gender) === 'non_binary' ? 'selected' : '' }}>Non-binary</option>
                            <option value="prefer_not_to_say" {{ old('gender', $member?->gender) === 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                        </select>
                        <p class="field-error" data-error-for="gender"></p>
                    </div>
                    @unless ($isOnboarding)
                        <div class="field-group">
                            <label class="field-label" for="password">Password</label>
                            <div class="password-control">
                                <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" placeholder="At least 8 characters" minlength="8" required>
                                <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                                    <svg data-password-show viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg>
                                    <svg data-password-hide viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M3 3l18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a17.7 17.7 0 0 1-2.1 2.8M6.6 6.7C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.5 0 2.9-.4 4.1-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                                </button>
                            </div>
                            <p class="field-hint">Use at least 8 characters.</p>
                            <p class="field-error" data-error-for="password"></p>
                        </div>
                        <div class="field-group">
                            <label class="field-label" for="password_confirmation">Confirm Password</label>
                            <div class="password-control">
                                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Repeat your password" minlength="8" required>
                                <button class="password-toggle" type="button" data-password-toggle="password_confirmation" aria-label="Show confirm password" aria-pressed="false">
                                    <svg data-password-show viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg>
                                    <svg data-password-hide viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M3 3l18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a17.7 17.7 0 0 1-2.1 2.8M6.6 6.7C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.5 0 2.9-.4 4.1-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                                </button>
                            </div>
                            <p class="field-error" data-error-for="password_confirmation"></p>
                        </div>
                    @endunless
                    <div class="field-group">
                        <label class="field-label" for="emergency_contact_name">Emergency Contact Name</label>
                        <input class="form-control" id="emergency_contact_name" name="emergency_contact_name" type="text" value="{{ old('emergency_contact_name', $member?->emergency_contact_name) }}" autocomplete="off" placeholder="Contact person's full name" minlength="2" maxlength="120" required>
                        <p class="field-error" data-error-for="emergency_contact_name"></p>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="emergency_contact_phone">Emergency Contact Phone</label>
                        <input class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" type="tel" value="{{ old('emergency_contact_phone', $member?->emergency_contact_phone) }}" autocomplete="off" inputmode="tel" placeholder="09XXXXXXXXX" pattern="(?:\+63|0)9\d{9}" required>
                        <p class="field-error" data-error-for="emergency_contact_phone"></p>
                    </div>
                </div>
                <p class="step-error" data-step-error role="alert">Please correct the highlighted fields before continuing.</p>
            </section>

            <section class="form-slide" data-step="2" aria-labelledby="step-three-heading" hidden>
                <div class="slide-heading">
                    <p class="slide-kicker">Step 3 of 4</p>
                    <h1 id="step-three-heading">Schedule Availability</h1>
                    <p>Select every day you are usually available, then choose a time window within our operating hours.</p>
                </div>

                <div class="field-group">
                    <span class="field-label">Available Days</span>
                    <div class="days-grid" role="group" aria-label="Available days">
                        @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                            <label class="day-toggle">
                                <input type="checkbox" name="available_days[]" value="{{ strtolower($day) }}" {{ in_array(strtolower($day), old('available_days', $member?->available_days ?? []), true) ? 'checked' : '' }}>
                                <span>{{ substr($day, 0, 3) }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="field-error" id="availableDaysError"></p>
                </div>

                <div class="time-card">
                    <div class="time-grid">
                        <div class="field-group">
                            <label class="field-label" for="available_from">Available From</label>
                            <input class="form-control" id="available_from" name="available_from" type="time" value="{{ old('available_from', $member?->available_from ? substr($member->available_from, 0, 5) : '07:00') }}" min="07:00" max="20:59" step="60" required>
                            <p class="field-error" data-error-for="available_from"></p>
                        </div>
                        <div class="time-separator" aria-hidden="true">to</div>
                        <div class="field-group">
                            <label class="field-label" for="available_until">Available Until</label>
                            <input class="form-control" id="available_until" name="available_until" type="time" value="{{ old('available_until', $member?->available_until ? substr($member->available_until, 0, 5) : '09:00') }}" min="07:01" max="21:00" step="60" required>
                            <p class="field-error" data-error-for="available_until"></p>
                        </div>
                    </div>
                    <div class="hours-note">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        Gym hours: 7:00 AM–9:00 PM
                    </div>
                </div>
                <p class="step-error" data-step-error role="alert">Choose at least one day and a valid time range between 7:00 AM and 9:00 PM.</p>
            </section>

            <section class="form-slide" data-step="3" aria-labelledby="step-four-heading" hidden>
                <div class="slide-heading">
                    <p class="slide-kicker">Step 4 of 4</p>
                    <h1 id="step-four-heading">Select a Membership Plan &amp; Coaching Preference</h1>
                    <p>Pick the membership and coaching setup that best supports your goal. You can update these later with the front desk.</p>
                </div>

                <div class="plan-grid" role="radiogroup" aria-label="Membership plan">
                    @foreach ($plans as $slug => $plan)
                        <label class="plan-card">
                            <input type="radio" name="membership_plan" value="{{ $slug }}" {{ old('membership_plan', $member?->membership_plan) === $slug ? 'checked' : '' }} required>
                            <span class="plan-content"><span class="plan-image" style="background-image:url('{{ $plan['image'] }}')"></span><span class="plan-name">{{ $plan['label'] }}</span><span class="plan-price">₱{{ number_format((float)$plan['amount'], 2) }} <small>/ {{ $plan['duration_days'] }} {{ Str::plural('day', $plan['duration_days']) }}</small></span><span class="plan-features"><span>Full gym access</span><span>Member QR pass</span><span>Locker room access</span></span></span>
                        </label>
                    @endforeach
                </div>

                <hr class="section-divider">

                <h2 class="subheading">Coaching Preference</h2>
                <div class="coach-options" role="radiogroup" aria-label="Coaching preference">
                    <label class="coach-option">
                        <input type="radio" name="coaching_preference" value="self_guided" {{ old('coaching_preference', $member?->coaching_preference) === 'self_guided' ? 'checked' : '' }} required>
                        <span><strong>Self-Guided / No Coach</strong><small>Train independently at your own pace.</small></span>
                    </label>
                    <label class="coach-option">
                        <input type="radio" name="coaching_preference" value="personal" {{ old('coaching_preference', $member?->coaching_preference) === 'personal' ? 'checked' : '' }} required>
                        <span><strong>Personal 1-on-1 Coaching</strong><small>Individual attention and a tailored program.</small></span>
                    </label>
                    <label class="coach-option">
                        <input type="radio" name="coaching_preference" value="group" {{ old('coaching_preference', $member?->coaching_preference) === 'group' ? 'checked' : '' }} required>
                        <span><strong>Group Class Coaching</strong><small>High-energy coaching with a supportive group.</small></span>
                    </label>
                </div>

                <div class="coach-picker" id="coachPicker">
                    <label class="field-label" for="preferred_coach">Preferred Coach <span class="optional">Optional</span></label>
                    <select class="form-control" id="preferred_coach" name="preferred_coach">
                        <option value="">No preference — match me with someone</option>
                        @foreach ($coaches as $coach)
                            <option value="{{ $coach->id }}" {{ (string) old('preferred_coach', $member?->coach_id) === (string) $coach->id ? 'selected' : '' }}>{{ $coach->name }}</option>
                        @endforeach
                    </select>
                </div>

                <hr class="section-divider">
                <h2 class="subheading">Payment Method</h2>
                <div class="payment-options" role="radiogroup" aria-label="Payment method">
                    <label class="payment-option"><input type="radio" name="payment_method" value="cash" checked required><span>Cash at the front desk</span></label>
                </div>
                <p class="step-error" data-step-error role="alert">Please select a membership plan, coaching preference, and payment method.</p>
            </section>

            <div class="form-actions">
                <button class="button button-secondary" id="previousButton" type="button" hidden>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    Previous
                </button>
                <span class="step-count" id="stepCount">Step 1 of 4</span>
                <button class="button button-primary" id="nextButton" type="button" title="Continue to the next step">
                    Next
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </button>
                <button class="button button-primary" id="submitButton" type="submit" hidden>{{ $isOnboarding ? 'Submit for Admin Approval' : 'Complete Registration' }}</button>
            </div>
        </form>
    </main>
</div>
@if ($isOnboarding)
    </div>
</div>
@endif

<script>
    (function () {
        'use strict';

        var form = document.getElementById('memberRegistrationForm');
        var slides = Array.prototype.slice.call(document.querySelectorAll('[data-step]'));
        var indicators = Array.prototype.slice.call(document.querySelectorAll('[data-step-indicator]'));
        var nextButton = document.getElementById('nextButton');
        var previousButton = document.getElementById('previousButton');
        var submitButton = document.getElementById('submitButton');
        var stepCount = document.getElementById('stepCount');
        var progressLine = document.getElementById('progressLine');
        var coachPicker = document.getElementById('coachPicker');
        var preferredCoach = document.getElementById('preferred_coach');
        var dateOfBirth = document.getElementById('date_of_birth');
        var availableFrom = document.getElementById('available_from');
        var availableUntil = document.getElementById('available_until');
        var currentStep = {{ $errors->any() ? 1 : 0 }};

        var fieldMessages = {
            full_name: 'Enter the member\'s full name.',
            email: 'Enter a valid email address.',
            phone: 'Enter a valid Philippine mobile number.',
            date_of_birth: 'Select a valid date of birth.',
            gender: 'Select a gender option.',
            emergency_contact_name: 'Enter an emergency contact name.',
            emergency_contact_phone: 'Enter a valid emergency contact number.',
            password: 'Use at least 8 characters for your password.',
            password_confirmation: 'Confirm your password.',
            available_from: 'Choose a start time from 7:00 AM onward.',
            available_until: 'Choose an end time no later than 9:00 PM.'
        };

        function todayAsDateInput() {
            var today = new Date();
            var localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000);

            return localDate.toISOString().slice(0, 10);
        }

        dateOfBirth.max = todayAsDateInput();

        function updateView(isReversing) {
            slides.forEach(function (slide, index) {
                var isActive = index === currentStep;
                slide.hidden = !isActive;
                slide.classList.toggle('is-active', isActive);
                slide.classList.toggle('is-reversing', isActive && isReversing);
            });

            indicators.forEach(function (indicator, index) {
                indicator.classList.toggle('is-active', index === currentStep);
                indicator.classList.toggle('is-complete', index < currentStep);
                if (index === currentStep) {
                    indicator.setAttribute('aria-current', 'step');
                } else {
                    indicator.removeAttribute('aria-current');
                }
            });

            progressLine.style.width = (currentStep / (slides.length - 1) * 75) + '%';
            previousButton.hidden = currentStep === 0;
            nextButton.hidden = currentStep === slides.length - 1;
            submitButton.hidden = currentStep !== slides.length - 1;
            stepCount.textContent = 'Step ' + (currentStep + 1) + ' of ' + slides.length;
            updateNavigationState();

            var heading = slides[currentStep].querySelector('h1');
            if (heading) {
                heading.setAttribute('tabindex', '-1');
                heading.focus({ preventScroll: true });
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function showFieldError(field, message) {
            var error = document.querySelector('[data-error-for="' + field.name + '"]');
            field.classList.toggle('is-invalid', Boolean(message));
            field.setAttribute('aria-invalid', message ? 'true' : 'false');
            if (error) {
                error.textContent = message || '';
            }
        }

        function validateStandardFields(slide) {
            var isValid = true;
            var fields = Array.prototype.slice.call(slide.querySelectorAll('input:not([type="radio"]):not([type="checkbox"]), select'));

            fields.forEach(function (field) {
                if (field.disabled) {
                    return;
                }

                var message = '';
                if (!field.checkValidity()) {
                    message = fieldMessages[field.name] || field.validationMessage;
                    isValid = false;
                }
                showFieldError(field, message);
            });

            return isValid;
        }

        function validateTimeRange() {
            var from = availableFrom.value;
            var until = availableUntil.value;
            var fromMessage = '';
            var untilMessage = '';

            if (!from || from < '07:00' || from >= '21:00') {
                fromMessage = 'Start time must be at or after 7:00 AM and before 9:00 PM.';
            }

            if (!until || until > '21:00' || until <= '07:00') {
                untilMessage = 'End time must be after 7:00 AM and no later than 9:00 PM.';
            } else if (from && until <= from) {
                untilMessage = 'Available Until must be later than Available From.';
            }

            showFieldError(availableFrom, fromMessage);
            showFieldError(availableUntil, untilMessage);

            return !fromMessage && !untilMessage;
        }

        function isStepComplete(step) {
            var slide = slides[step];

            if (step === 0) {
                return Boolean(slide.querySelector('input[name="fitness_goal"]:checked'));
            }

            if (step === 1) {
                var fields = Array.prototype.slice.call(slide.querySelectorAll('input:not([type="radio"]):not([type="checkbox"]), select'));
                var fieldsValid = fields.every(function (field) {
                    return field.disabled || field.checkValidity();
                });
                var password = document.getElementById('password');
                var passwordConfirmation = document.getElementById('password_confirmation');
                var passwordsMatch = !password || !passwordConfirmation || password.value === passwordConfirmation.value;

                return fieldsValid && passwordsMatch;
            }

            if (step === 2) {
                var hasDay = Boolean(slide.querySelector('input[name="available_days[]"]:checked'));
                var from = availableFrom.value;
                var until = availableUntil.value;

                return hasDay && from >= '07:00' && from < '21:00' && until > from && until <= '21:00';
            }

            if (step === 3) {
                return Boolean(slide.querySelector('input[name="membership_plan"]:checked'))
                    && Boolean(slide.querySelector('input[name="coaching_preference"]:checked'))
                    && Boolean(slide.querySelector('input[name="payment_method"]:checked'));
            }

            return false;
        }

        function updateNavigationState() {
            var isComplete = isStepComplete(currentStep);
            nextButton.disabled = currentStep === slides.length - 1;
            nextButton.title = isComplete
                ? 'Continue to the next step'
                : 'Click to review the required fields on this step';
            submitButton.disabled = currentStep !== slides.length - 1;
        }

        function validateStep(step) {
            var slide = slides[step];
            var stepError = slide.querySelector('[data-step-error]');
            var isValid = true;

            if (step === 0) {
                isValid = Boolean(slide.querySelector('input[name="fitness_goal"]:checked'));
            } else if (step === 1) {
                isValid = validateStandardFields(slide);
                var password = document.getElementById('password');
                var passwordConfirmation = document.getElementById('password_confirmation');
                if (password && passwordConfirmation && password.value !== passwordConfirmation.value) {
                    showFieldError(passwordConfirmation, 'Passwords do not match.');
                    isValid = false;
                }
            } else if (step === 2) {
                var hasDay = Boolean(slide.querySelector('input[name="available_days[]"]:checked'));
                document.getElementById('availableDaysError').textContent = hasDay ? '' : 'Select at least one available day.';
                isValid = hasDay && validateStandardFields(slide) && validateTimeRange();
            } else if (step === 3) {
                var hasPlan = Boolean(slide.querySelector('input[name="membership_plan"]:checked'));
                var hasCoaching = Boolean(slide.querySelector('input[name="coaching_preference"]:checked'));
                var hasPayment = Boolean(slide.querySelector('input[name="payment_method"]:checked'));
                isValid = hasPlan && hasCoaching && hasPayment;
            }

            stepError.classList.toggle('is-visible', !isValid);

            if (!isValid) {
                var invalidField = slide.querySelector('.is-invalid, input:invalid, select:invalid');
                if (invalidField) {
                    invalidField.focus();
                }
            }

            return isValid;
        }

        function updateCoachPicker() {
            var selected = form.querySelector('input[name="coaching_preference"]:checked');
            var needsCoach = selected && selected.value !== 'self_guided';
            coachPicker.classList.toggle('is-visible', Boolean(needsCoach));
            preferredCoach.disabled = !needsCoach;
            if (!needsCoach) {
                preferredCoach.value = '';
            }
        }

        nextButton.addEventListener('click', function () {
            if (!validateStep(currentStep)) {
                return;
            }

            currentStep += 1;
            updateView(false);
        });

        previousButton.addEventListener('click', function () {
            if (currentStep === 0) {
                return;
            }

            currentStep -= 1;
            updateView(true);
        });

        form.addEventListener('input', function (event) {
            var field = event.target;
            var slide = field.closest('[data-step]');
            if (!slide) {
                return;
            }

            var stepError = slide.querySelector('[data-step-error]');
            stepError.classList.remove('is-visible');

            if (field.matches('.form-control')) {
                showFieldError(field, '');
            }

            if (field.name === 'coaching_preference') {
                updateCoachPicker();
            }

            if (field.name === 'available_from' || field.name === 'available_until') {
                validateTimeRange();
            }

            updateNavigationState();
        });

        form.addEventListener('change', updateNavigationState);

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

        form.addEventListener('submit', function (event) {
            var firstInvalidStep = -1;

            for (var step = 0; step < slides.length; step += 1) {
                if (!validateStep(step)) {
                    firstInvalidStep = step;
                    break;
                }
            }

            if (firstInvalidStep !== -1) {
                event.preventDefault();
                currentStep = firstInvalidStep;
                updateView(firstInvalidStep < slides.length - 1);
                validateStep(currentStep);
                return;
            }

            submitButton.disabled = true;
            submitButton.textContent = {{ Js::from($isOnboarding ? 'Submitting for approval…' : 'Completing registration…') }};
        });

        updateCoachPicker();
        updateView(false);
    })();
</script>
</body>
</html>
