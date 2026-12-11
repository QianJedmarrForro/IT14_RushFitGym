@extends('layouts.guest')
@section('title', 'Welcome · Rush Gym Fitness')
@push('styles')
<link rel="stylesheet" href="/css/pages/welcome.css">
    <link rel="stylesheet" href="/css/clickable-hover.css">
@endpush
@section('content')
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
@endsection
