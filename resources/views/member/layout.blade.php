<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/images/logo.svg">
    <title>@yield('title', 'Member portal') · Rush Fitness</title>
    <link rel="stylesheet" href="/css/member-portal.css">
    @stack('styles')
    <link rel="stylesheet" href="/css/portal-theme.css">
</head>
<body>
@php($member = $member ?? auth()->user())
<div class="member-shell">
    @include('member.partials.sidebar', ['active' => $active ?? ''])
    <div class="member-workspace">
        @include('member.partials.topbar')
        <main class="member-main" id="main-content">
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
