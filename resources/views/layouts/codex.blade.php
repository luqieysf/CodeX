<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CodeX Network')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="cx-grid-bg">
    <div class="cx-scanlines" aria-hidden="true"></div>

    @include('partials.nav')

    <main class="cx-main" style="max-width:1200px;margin:0 auto;padding:2rem 1.25rem 4rem">
        @yield('content')
    </main>

    @include('partials.toast')

    @stack('scripts')
</body>
</html>
