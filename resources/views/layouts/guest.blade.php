<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/images/logo.svg">
    <title>@yield('title', 'Rush Fitness')</title>
    @stack('styles')
    <link rel="stylesheet" href="/css/portal-theme.css">
</head>
<body class="guest-page">
@yield('content')
@stack('scripts')
</body>
</html>
