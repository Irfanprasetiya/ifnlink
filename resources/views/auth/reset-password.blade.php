<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light only">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat Password Baru | Omzetly.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/images/logo/omzetly.png') }}" type="image/png">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["Inter", "ui-sans-serif", "system-ui"]
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            color-scheme: light only;
        }

        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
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
</head>

<body
    class="relative font-sans bg-slate-50/70 min-h-dvh text-slate-900 antialiased selection:bg-blue-600 selection:text-white flex items-center justify-center px-4 py-10 sm:px-6">

    {{-- Tekstur Grid Halus --}}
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

            {{-- Header Form --}}
            <div class="mb-6 text-center">
                <h1 class="text-2xl sm:text-[1.75rem] font-extrabold tracking-tight text-slate-950">
                    Buat Password Baru
                </h1>
                <p class="mt-2 text-sm sm:text-base text-slate-600 leading-relaxed">
                    Masukkan password baru minimal 8 karakter untuk mengamankan akun Anda.
                </p>
            </div>

            {{-- Global error (validasi) --}}
            @if ($errors->any())
                <div
                    class="flex items-start gap-3 px-4 py-3.5 mb-5 rounded-xl bg-red-50 border border-red-300 text-red-800 text-xs sm:text-sm font-medium">
                    <svg class="w-5 h-5 mt-0.5 shrink-0 text-red-600" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Session error (token invalid/expired) --}}
            @if (session('error'))
                <div
                    class="flex items-start gap-3 px-4 py-3.5 mb-5 rounded-xl bg-red-50 border border-red-300 text-red-800 text-xs sm:text-sm font-medium">
                    <svg class="w-5 h-5 mt-0.5 shrink-0 text-red-600" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Ringkasan Identitas Akun (Ringkas di Mobile) --}}
            <div class="mb-5 rounded-2xl border border-slate-200 bg-slate-50/80 p-3.5 sm:p-4 space-y-1.5">
                @if (!empty($namaToko))
                    <div class="flex items-center justify-between gap-2 text-xs sm:text-sm">
                        <span class="text-slate-500 font-medium">Toko</span>
                        <span class="font-bold text-slate-950 truncate">{{ $namaToko }}</span>
                    </div>
                @endif
                <div class="flex items-center justify-between gap-2 text-xs sm:text-sm">
                    <span class="text-slate-500 font-medium">Username</span>
                    <span class="font-bold text-slate-900 font-mono">{{ $username ?? old('username') }}</span>
                </div>
                @if (!empty($email))
                    <div class="flex items-center justify-between gap-2 text-xs sm:text-sm">
                        <span class="text-slate-500 font-medium">Email</span>
                        <span class="font-medium text-slate-700 truncate">{{ $email }}</span>
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('password.reset.store') }}" class="space-y-4 sm:space-y-5"
                id="resetForm" onsubmit="return handleReset(this)">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="username" value="{{ $username ?? old('username') }}">

                {{-- Password Baru --}}
                <div>
                    <label for="password" class="block text-sm sm:text-base font-semibold text-slate-900 mb-2">
                        Password Baru
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" minlength="8" required autofocus
                            autocomplete="new-password" placeholder="Minimal 8 karakter"
                            class="w-full pl-4 pr-11 py-3.5 rounded-xl border border-slate-300 bg-white text-slate-950 text-base font-medium placeholder:text-slate-400 placeholder:font-normal transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600">
                        <button type="button" onclick="togglePassword('password', this)"
                            aria-label="Tampilkan password"
                            class="touch-manipulation absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs sm:text-sm font-medium text-red-600" />
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label for="password_confirmation"
                        class="block text-sm sm:text-base font-semibold text-slate-900 mb-2">
                        Konfirmasi Password
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation" minlength="8"
                            required autocomplete="new-password" placeholder="Ulangi password baru"
                            class="w-full pl-4 pr-11 py-3.5 rounded-xl border border-slate-300 bg-white text-slate-950 text-base font-medium placeholder:text-slate-400 placeholder:font-normal transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600">
                        <button type="button" onclick="togglePassword('password_confirmation', this)"
                            aria-label="Tampilkan konfirmasi password"
                            class="touch-manipulation absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs sm:text-sm font-medium text-red-600" />
                </div>

                <button type="submit" id="btnReset"
                    class="touch-manipulation w-full flex items-center justify-center gap-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold py-3.5 rounded-xl text-base shadow-sm transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                    <svg id="resetSpinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span id="btnResetText">Simpan Password Baru</span>
                </button>
            </form>
        </div>

        {{-- Footer Link --}}
        <div class="mt-6 text-center">
            <a href="{{ route('login') }}"
                class="inline-flex items-center text-sm sm:text-base font-semibold text-blue-600 hover:underline">
                &larr; Kembali ke Halaman Masuk
            </a>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.classList.toggle('text-blue-600', isHidden);
            btn.classList.toggle('text-slate-400', !isHidden);
        }

        function handleReset(form) {
            const btn = document.getElementById('btnReset');
            const spinner = document.getElementById('resetSpinner');
            const text = document.getElementById('btnResetText');

            if (!btn || btn.disabled) return false;

            btn.disabled = true;
            if (spinner) spinner.classList.remove('hidden');
            if (text) text.textContent = 'Menyimpan...';

            return true;
        }

        window.addEventListener('pageshow', function() {
            const btn = document.getElementById('btnReset');
            const spinner = document.getElementById('resetSpinner');
            const text = document.getElementById('btnResetText');

            if (btn) btn.disabled = false;
            if (spinner) spinner.classList.add('hidden');
            if (text) text.textContent = 'Simpan Password Baru';
        });
    </script>
</body>

</html>
