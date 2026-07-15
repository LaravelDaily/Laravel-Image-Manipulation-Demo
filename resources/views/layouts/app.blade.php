<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Four readable ways to handle image uploads in Laravel 13.">

    <title>@yield('title') · Image Lab</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('intervention.index') }}" aria-label="Image Lab home">
            <span class="brand-mark">IL</span>
            <span>Image Lab</span>
        </a>

        <nav class="demo-nav" aria-label="Image upload demos">
            <a @class(['active' => request()->routeIs('intervention.*')]) href="{{ route('intervention.index') }}">1. Intervention</a>
            <a @class(['active' => request()->routeIs('laravel.*')]) href="{{ route('laravel.index') }}">2. Laravel Native</a>
            <a @class(['active' => request()->routeIs('media-library.*')]) href="{{ route('media-library.index') }}">3. Media Library</a>
            <a @class(['active' => request()->routeIs('media-library-plus.*')]) href="{{ route('media-library-plus.index') }}">4. Media Library++</a>
            <a @class(['active' => request()->routeIs('laravel-native-plus.*')]) href="{{ route('laravel-native-plus.index') }}">5. Laravel Native++</a>
        </nav>
    </header>

    <main class="page-shell">
        @yield('content')
    </main>
</body>
</html>
