<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="BEdzi2zW-7tUjaCJNDfToBYMbPc2lxiUWRskPdnmXQc" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/images/logo/omzetly.png') }}" type="image/png">
    <title>Omzetly.id - @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html,
        body {
            min-height: 100dvh;
        }

        [x-cloak] {
            display: none !important;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .pb-safe {
            padding-bottom: max(0.75rem, env(safe-area-inset-bottom));
        }
    </style>
</head>

<body x-data="{
    sidebarOpen: window.innerWidth >= 768 ?
        (localStorage.getItem('sidebarOpen') !== null ? localStorage.getItem('sidebarOpen') === 'true' : true) : false
}" x-init="$watch('sidebarOpen', val => {
    if (window.innerWidth >= 768) {
        localStorage.setItem('sidebarOpen', val);
    }
})" @resize.window="if (window.innerWidth < 768) sidebarOpen = false"
    class="bg-gray-100 min-h-dvh text-slate-900 antialiased">

    {{-- Overlay mobile --}}
    <div x-cloak x-show="sidebarOpen" x-transition.opacity.duration.150ms @click="sidebarOpen = false"
        class="fixed inset-0 bg-slate-900/50 z-30 md:hidden">
    </div>

    {{-- Navbar --}}
    @include('layouts.nav')

    <div class="flex pt-14 min-h-dvh">

        {{-- Sidebar --}}
        <aside x-cloak :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed top-14 left-0 bottom-0 w-64 bg-gray-800 z-40 overflow-y-auto overscroll-contain transition-transform duration-150 ease-out pb-safe">
            @include('layouts.sidebar')
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 w-full min-w-0 transition-[margin] duration-150 ease-out"
            :class="sidebarOpen ? 'md:ml-64' : 'md:ml-0'">
            <main class="p-3 sm:p-4 pb-safe w-full max-w-full overflow-x-hidden">
                @yield('container')
            </main>
        </div>
    </div>

    <x-onboarding-modal />
</body>

</html>
