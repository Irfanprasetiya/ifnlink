<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="color-scheme" content="light only">
    <title>Omzetly.id — Manajemen Transaksi Agen Digital</title>
    <meta name="description"
        content="Platform cloud untuk owner agen digital: catat transaksi, hitung laba otomatis, dan pantau performa cabang dari mana saja.">
    <meta name="google-site-verification" content="BEdzi2zW-7tUjaCJNDfToBYMbPc2lxiUWRskPdnmXQc" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Preconnect CDN agar handshake lebih cepat --}}
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Alpine.js versi terkunci --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js" defer></script>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["Figtree", "Poppins", "ui-sans-serif", "system-ui"],
                    }
                }
            }
        }
    </script>

    {{-- Flowbite CSS & JS --}}
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js" defer></script>

    {{-- Font Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Icon Material Symbols --}}
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        media="print" onload="this.media='all'" />

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('assets/images/logo/omzetly.png') }}" type="image/png">

    <style>
        :root {
            color-scheme: light only;
        }

        html,
        body {
            min-height: 100dvh;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        /* Helper responsif untuk bottom navigation di Android & iOS */
        .pb-safe {
            padding-bottom: max(0.5rem, env(safe-area-inset-bottom));
        }

        .main-bottom-space {
            padding-bottom: calc(5.5rem + env(safe-area-inset-bottom));
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-50 min-h-dvh flex flex-col text-slate-800 antialiased">

    @include('layouts.frontend.navbar')

    <main
        class="flex-1 flex flex-col w-full max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 main-bottom-space
        {{ Request::routeIs('main') || Request::is('laporan-bank/rekap') ? 'mt-3' : 'mt-20 sm:mt-24' }}">

        @if (Request::routeIs('main'))
            @include('layouts.frontend.header')
        @endif

        @yield('container')

    </main>

    @include('layouts.frontend.footer')

</body>

</html>
