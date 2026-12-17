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
        <p class="lead">Build Muscle, Boost Energy, and Transform Your Body.</p>

        <div class="actions">
            <a class="button button-primary" href="{{ route('login') }}">
                Continue to Rush <span class="arrow" aria-hidden="true">→</span>
            </a>
            
        </div>

    </section>
</main>
@endsection
