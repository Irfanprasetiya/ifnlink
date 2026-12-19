<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light only">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Omzetly.id')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/images/logo/omzetly.png') }}" type="image/png">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["Poppins", "ui-sans-serif", "system-ui"]
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            color-scheme: light only;
        }

        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        .bg-grid-pattern {
            background-size: 40px 40px;
            background-image:
                linear-gradient(to right, rgba(15, 23, 42, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.04) 1px, transparent 1px);
            mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, #000 50%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, #000 50%, transparent 100%);
        }
    </style>
    @stack('head')
</head>

@hasSection('full_page')
    {{-- MODE 1: Layar Penuh / Split-Screen (Login & Register) --}}

    <body
        class="font-sans bg-white min-h-dvh lg:h-dvh lg:overflow-hidden text-slate-900 antialiased selection:bg-blue-600 selection:text-white"
        @yield('body_attr')>

        @yield('full_page')

        @stack('scripts')
    </body>
@else
    {{-- MODE 2: Kartu Terpusat (Lupa Password, Reset Password, Verifikasi OTP) --}}

    <body
        class="relative font-sans bg-slate-50/70 min-h-dvh text-slate-900 antialiased selection:bg-blue-600 selection:text-white flex items-center justify-center px-4 py-10 sm:px-6">

        <div class="pointer-events-none fixed inset-0 bg-grid-pattern"></div>

        <div class="relative w-full max-w-[460px]">
            {{-- Logo & Nama Brand --}}
            <a href="/" class="inline-flex items-center justify-center w-full gap-3 mb-7 group">
                <div
                    class="h-12 w-12 rounded-xl overflow-hidden border border-slate-300 bg-white flex items-center justify-center shrink-0 transition group-hover:scale-105">
                    <img src="{{ asset('assets/images/logo/omzetly.png') }}" alt="Omzetly.id"
                        class="h-full w-full object-contain">
                </div>
                <span class="text-3xl font-extrabold tracking-tight text-slate-950">
                    Omzetly<span class="text-blue-600">.id</span>
                </span>
            </a>

            {{-- Kartu Form --}}
            <div class="rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-8 shadow-sm">
                @hasSection('container')
                    @yield('container')
                @else
                    {{ $slot ?? '' }}
                @endif
            </div>

            @hasSection('footer')
                <div class="mt-6 text-center">
                    @yield('footer')
                </div>
            @endif
        </div>

        @stack('scripts')
    </body>
@endif

</html>
