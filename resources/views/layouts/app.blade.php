<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO --}}
    <title>@yield('title', config('app.name', 'Yasmin AI'))</title>
    <meta name="description" content="@yield('meta_description', 'Yasmin AI is a private, tool-powered assistant with onboarding, preferences and offline-ready PWA experience.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph (nice for sharing) --}}
    <meta property="og:title" content="@yield('og_title', config('app.name', 'Yasmin AI'))">
    <meta property="og:description" content="@yield('og_description', 'Private, tool-powered assistant with onboarding and offline-ready PWA.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('brand/yasmin-icon.png') }}">

    {{-- Theme --}}
    <meta name="theme-color" content="#fcf6f0">

    {{-- Favicons + Manifest (your RealFaviconGenerator pack) --}}
    <link rel="apple-touch-icon" href="{{ asset('favicons/apple-touch-icon.png') }}">
    <link rel="icon" href="{{ asset('favicons/favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicons/favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" type="image/png" href="{{ asset('favicons/favicon-96x96.png') }}" sizes="96x96">
    <link rel="manifest" href="{{ asset('favicons/site.webmanifest') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased min-h-screen text-[#2c241e]"
      style="background-color:#fcf6f0; background-image:
        radial-gradient(circle at 10% 20%, rgba(255, 225, 200, 0.45) 0%, transparent 35%),
        radial-gradient(circle at 92% 70%, rgba(210, 170, 140, 0.25) 0%, transparent 42%),
        radial-gradient(circle at 55% 105%, rgba(190, 120, 70, 0.12) 0%, transparent 55%);">

    <div class="min-h-screen">
        @include('layouts.navigation')

        {{-- Page Heading --}}
        @isset($header)
            <header class="border-b border-[#e7cfbe] bg-white/55 backdrop-blur-md">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- Page Content --}}
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            {{ $slot }}
        </main>
    </div>

       {{-- PWA: install prompt + service worker --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            window.__yasminInstallPrompt = e;
        });
    </script>

    @stack('scripts')
</body>
</html>