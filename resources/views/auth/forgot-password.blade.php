<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light only">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Password | Omzetly.id</title>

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
                    Reset Password
                </h1>
                <p class="mt-2 text-sm sm:text-base text-slate-600 leading-relaxed">
                    Masukkan username atau email pemilik toko untuk mengirim link atur ulang password.
                </p>
            </div>

            {{-- Session Status (Berhasil kirim email) --}}
            @if (session('status'))
                <div
                    class="px-4 py-3.5 mb-6 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm font-medium space-y-2">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 shrink-0 text-emerald-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>

                    {{-- Tampil otomatis saat APP_ENV=local untuk testing --}}
                    @if (session('reset_link'))
                        <div class="pt-2 border-t border-emerald-200/80 text-xs space-y-1.5">
                            @if (session('user_info'))
                                <p class="font-bold text-slate-900">{{ session('user_info') }}</p>
                            @endif
                            <a href="{{ session('reset_link') }}"
                                class="block break-all text-blue-700 hover:text-blue-800 underline font-semibold">
                                {{ session('reset_link') }}
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Error --}}
            @if (session('error'))
                <div
                    class="flex items-start gap-3 px-4 py-3.5 mb-6 rounded-xl bg-red-50 border border-red-300 text-red-800 text-sm font-medium">
                    <svg class="w-5 h-5 mt-0.5 shrink-0 text-red-600" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('password.email') }}" class="space-y-5" id="forgotForm"
                onsubmit="return handleForgot(this)">
                @csrf

                <div>
                    <label for="login" class="block text-sm sm:text-base font-semibold text-slate-900 mb-2">
                        Username atau Email
                    </label>
                    <input type="text" name="login" id="login" value="{{ old('login') }}" required autofocus
                        autocomplete="username"
                        class="w-full px-4 py-3.5 rounded-xl border border-slate-300 bg-white text-slate-950 text-base font-medium placeholder:text-slate-400 placeholder:font-normal transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600">
                    <x-input-error :messages="$errors->get('login')" class="mt-2 text-sm font-medium text-red-600" />
                </div>

                <button type="submit" id="btnForgot"
                    class="touch-manipulation w-full flex items-center justify-center gap-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold py-3.5 rounded-xl text-base shadow-sm transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                    <svg id="forgotSpinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span id="btnForgotText">Kirim Link Reset Password</span>
                </button>
            </form>

            {{-- Catatan Akun Kasir / Cabang --}}
            <div
                class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                <span class="font-semibold text-slate-800">Akun kasir / cabang:</span> Akun yang dibuat oleh pemilik
                toko tidak terhubung ke email. Hubungi admin toko untuk mengatur ulang password.
            </div>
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
        function handleForgot(form) {
            const btn = document.getElementById('btnForgot');
            const spinner = document.getElementById('forgotSpinner');
            const text = document.getElementById('btnForgotText');

            if (!btn || btn.disabled) return false;

            btn.disabled = true;
            if (spinner) spinner.classList.remove('hidden');
            if (text) text.textContent = 'Mengirim...';

            return true;
        }

        window.addEventListener('pageshow', function() {
            const btn = document.getElementById('btnForgot');
            const spinner = document.getElementById('forgotSpinner');
            const text = document.getElementById('btnForgotText');

            if (btn) btn.disabled = false;
            if (spinner) spinner.classList.add('hidden');
            if (text) text.textContent = 'Kirim Link Reset Password';
        });
    </script>
</body>

</html>
