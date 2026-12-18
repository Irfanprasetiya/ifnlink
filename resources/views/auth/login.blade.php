@extends('layouts.guest')

@section('title', 'Masuk | Omzetly.id')

@section('full_page')
    <div class="min-h-dvh lg:h-full flex">

        {{-- KIRI: Banner Satu Layar (Desktop) --}}
        <div
            class="hidden lg:flex lg:w-5/12 xl:w-1/2 lg:h-full lg:overflow-hidden items-center justify-center bg-slate-50 border-r border-slate-200 p-6 xl:p-10 select-none">
            <div class="w-full h-full max-w-xl rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 shadow-sm">
                <img src="{{ asset('assets/images/hero/banner-login.png') }}" alt="Banner Omzetly.id"
                    class="w-full h-full object-cover object-center block">
            </div>
        </div>

        {{-- KANAN: Form Login --}}
        <div
            class="w-full lg:w-7/12 xl:w-1/2 min-h-dvh lg:h-full lg:overflow-y-auto flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-[440px] my-auto">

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

                {{-- Header Form --}}
                <div class="mb-7 text-center">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">
                        Masuk ke Akun
                    </h1>
                </div>

                <x-auth-session-status class="mb-5" :status="session('status')" />

                {{-- Alerts --}}
                @if (session('error') || session('info') || request('message') === 'suspended')
                    <div class="space-y-3 mb-6">
                        @if (session('error'))
                            <div
                                class="flex items-start gap-3 px-4 py-3.5 rounded-xl bg-red-50 border border-red-300 text-red-800 text-sm sm:text-base font-medium">
                                <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        @if (session('info'))
                            <div
                                class="flex items-start gap-3 px-4 py-3.5 rounded-xl bg-blue-50 border border-blue-300 text-blue-900 text-sm sm:text-base font-medium">
                                <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ session('info') }}</span>
                            </div>
                        @endif

                        @if (request('message') === 'suspended')
                            <div
                                class="flex items-start gap-3 px-4 py-3.5 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-sm sm:text-base font-medium">
                                <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                                <span>Akun atau Toko Anda sedang dinonaktifkan sementara.</span>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5" id="loginForm"
                    onsubmit="return handleLogin(this)">
                    @csrf

                    <div>
                        <label for="username" class="block text-base font-semibold text-slate-900 mb-2">
                            Username
                        </label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" required
                            autofocus autocomplete="username" placeholder="Username"
                            class="w-full px-4 py-3.5 rounded-xl border-[1.5px] border-slate-400 bg-white text-slate-950 text-base font-medium transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600">
                        <x-input-error :messages="$errors->get('username')" class="mt-2 text-sm font-medium text-red-600" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-base font-semibold text-slate-900">
                                Password
                            </label>
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-semibold text-blue-600 hover:underline">
                                Lupa Password?
                            </a>
                        </div>
                        <div class="relative">
                            <input type="password" name="password" id="password" required autocomplete="current-password"
                                class="w-full px-4 py-3.5 pr-12 rounded-xl border-[1.5px] border-slate-400 bg-white text-slate-950 text-base font-medium transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600"
                                placeholder="Password">
                            <button type="button" onclick="togglePasswordVisibility()"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="touch-manipulation absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-600 hover:text-slate-950">
                                <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eyeClosed" class="hidden w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm font-medium text-red-600" />
                    </div>

                    <button type="submit" id="btnLogin"
                        class="touch-manipulation w-full flex items-center justify-center gap-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold py-3.5 rounded-xl text-base shadow-sm transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                        <svg id="loginSpinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <span id="btnLoginText">Masuk</span>
                    </button>
                </form>

                {{-- Footer links --}}
                <div class="mt-8 pt-6 border-t border-slate-200 space-y-3.5 text-center">
                    <p class="text-base text-slate-700">
                        Belum punya akun?
                        <a href="{{ route('agen.register') }}" class="font-bold text-blue-600 hover:underline">
                            Daftar sekarang
                        </a>
                    </p>
                    <a href="/"
                        class="inline-flex items-center text-sm sm:text-base font-medium text-slate-600 hover:text-slate-950 transition-colors">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            if (eyeOpen) eyeOpen.classList.toggle('hidden', isPassword);
            if (eyeClosed) eyeClosed.classList.toggle('hidden', !isPassword);
        }

        function handleLogin(form) {
            const btn = document.getElementById('btnLogin');
            const spinner = document.getElementById('loginSpinner');
            const text = document.getElementById('btnLoginText');

            if (!btn || btn.disabled) return false;

            btn.disabled = true;
            if (spinner) spinner.classList.remove('hidden');
            if (text) text.textContent = 'Memproses...';

            return true;
        }

        window.addEventListener('pageshow', function() {
            const btn = document.getElementById('btnLogin');
            const spinner = document.getElementById('loginSpinner');
            const text = document.getElementById('btnLoginText');

            if (btn) btn.disabled = false;
            if (spinner) spinner.classList.add('hidden');
            if (text) text.textContent = 'Masuk';
        });
    </script>
@endpush
