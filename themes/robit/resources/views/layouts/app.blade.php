@php
    // Sections are escaped when they are set.
    $title = trim($__env->yieldContent('title'));
    $title = match (true) {
        $title === '' => e($storeName),
        str_contains($title, e($storeName)) => $title,
        default => $title.' · '.e($storeName),
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#fdfbf7">

    <title>{!! $title !!}</title>
    <meta name="description" content="@yield('meta_description', $currentStore?->tagline ?? $storeName)">

    <meta property="og:site_name" content="{{ $storeName }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', $storeName)">
    <meta property="og:description" content="@yield('og_description', $currentStore?->tagline ?? $storeName)">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og_image')
        <meta property="og:image" content="{{ url(trim($__env->yieldContent('og_image'))) }}">
    @endif

    @vite(app(\App\Support\StorefrontTheme::class)->entries())
    @livewireStyles
    @stack('styles')
</head>
<body class="flex min-h-screen flex-col text-ink antialiased">
    <a href="#main-content" class="btn btn-primary sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50">{{ __('robit.skip') }}</a>

    <x-home-navbar />
    <x-robit.flash-messages />

    <main id="main-content" tabindex="-1" class="grow outline-none">
        @yield('content')
    </main>

    <x-robit.footer />

    @livewireScripts
    @stack('scripts')
</body>
</html>
