@extends('layouts.guest')

@section('title', 'Daftar Agen | Omzetly.id')

@section('body_attr')
    x-data="{
        step: 1,
        plan_id: '{{ old('plan_id', '') }}',
        plan_harga: 0,
        plan_nama: '',
        passwordMatch: null,
        hasErrors: @json($errors->any()),
    
        nextStep() {
            if (this.hasErrors) return;
    
            const inputs = document.querySelectorAll('#step1 [required]');
            for (const input of inputs) {
                if (!input.value.trim()) {
                    input.reportValidity();
                    return;
                }
            }
    
            const hpEl = document.getElementById('no_hp');
            if (hpEl) {
                hpEl.value = hpEl.value.replace(/\D+/g, '');
                if (hpEl.value.length < 8) {
                    hpEl.setCustomValidity('Nomor handphone minimal 8 digit angka.');
                    hpEl.reportValidity();
                    hpEl.setCustomValidity('');
                    return;
                }
            }
    
            const pw = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            if (pw !== confirm) {
                this.passwordMatch = false;
                return;
            }
            this.passwordMatch = true;
            this.step = 2;
        },
    
        selectPlan(id, harga, nama) {
            this.plan_id = String(id);
            this.plan_harga = Number(harga) || 0;
            this.plan_nama = nama;
        }
    }"
@endsection

@section('full_page')
    <div class="min-h-dvh lg:h-full flex">

        {{-- KIRI: Banner Satu Layar (Desktop) --}}
        <div
            class="hidden lg:flex lg:w-5/12 xl:w-1/2 lg:h-full lg:overflow-hidden items-center justify-center bg-slate-50 border-r border-slate-200 p-6 xl:p-10 select-none">
            <div class="w-full h-full max-w-xl rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 shadow-sm">
                <img src="{{ asset('assets/images/hero/banner-login.jpg') }}" alt="Banner Omzetly.id"
                    class="w-full h-full object-cover object-center block">
            </div>
        </div>

        {{-- KANAN: Form Pendaftaran Tenant --}}
        <div
            class="w-full lg:w-7/12 xl:w-1/2 min-h-dvh lg:h-full lg:overflow-y-auto flex items-center justify-center px-5 py-8 sm:px-10">
            <div class="w-full max-w-[520px] my-auto">

                {{-- Logo & Nama Brand --}}
                <a href="/" class="inline-flex items-center justify-center w-full gap-3 mb-6 group">
                    <div
                        class="h-11 w-11 rounded-xl overflow-hidden border border-slate-300 bg-white flex items-center justify-center shrink-0 transition group-hover:scale-105">
                        <img src="{{ asset('assets/images/logo/omzetly.png') }}" alt="Omzetly.id"
                            class="h-full w-full object-contain">
                    </div>
                    <span class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">
                        Omzetly<span class="text-blue-600">.id</span>
                    </span>
                </a>

                {{-- Header Form --}}
                <div class="mb-6 text-center">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">
                        Daftar Akun Agen
                    </h1>
                </div>

                {{-- Indikator Langkah --}}
                <div class="mb-6">
                    <div class="flex items-center justify-between text-xs sm:text-sm font-semibold text-slate-600 mb-2">
                        <span :class="step === 1 ? 'text-blue-600 font-bold' : 'text-slate-600'">1. Data Toko &amp;
                            Akun</span>
                        <span :class="step === 2 ? 'text-blue-600 font-bold' : 'text-slate-500'">2. Pilih Paket</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-2 rounded-full transition-colors duration-200"
                            :class="step >= 1 ? 'bg-blue-600' : 'bg-slate-200'">
                        </div>
                        <div class="flex-1 h-2 rounded-full transition-colors duration-200"
                            :class="step >= 2 ? 'bg-blue-600' : 'bg-slate-200'">
                        </div>
                    </div>
                </div>

                {{-- Alerts --}}
                @if (session('error') || session('info'))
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
                    </div>
                @endif

                @php
                    $pendingTenantId = session('pending_tenant_id');
                    $pendingTenant = $pendingTenantId ? \App\Models\Tenant::find($pendingTenantId) : null;
                @endphp

                @if ($pendingTenant && $pendingTenant->status_langganan === 'pending')
                    <div class="mb-6 bg-amber-50 border border-amber-300 text-amber-950 px-4 py-4 rounded-xl">
                        <p class="text-sm font-medium mb-3 leading-relaxed">
                            Pendaftaran <strong>{{ $pendingTenant->nama_toko }}</strong> sudah tersimpan. Selesaikan
                            pembayaran untuk mengaktifkan akun.
                        </p>
                        <a href="{{ route('checkout', ['plan' => $pendingTenant->plan_id]) }}"
                            class="inline-flex items-center justify-center w-full sm:w-auto bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition">
                            Lanjutkan Pembayaran
                        </a>
                    </div>
                @endif

                <form method="POST" action="{{ route('agen.store') }}" class="space-y-4" id="registerForm">
                    @csrf
                    <input type="hidden" name="plan_id" x-model="plan_id">

                    {{-- STEP 1: Data Toko & Akun --}}
                    <div x-show="step === 1" id="step1" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_toko"
                                    class="block mb-1.5 text-sm sm:text-base font-semibold text-slate-900">
                                    Nama Toko
                                </label>
                                <input type="text" name="nama_toko" id="nama_toko" value="{{ old('nama_toko') }}"
                                    required @input="hasErrors = false"
                                    class="w-full px-4 py-3 rounded-xl border-[1.5px] border-slate-400 bg-white text-slate-950 text-base font-medium placeholder:text-slate-400 placeholder:font-normal transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600"
                                    placeholder="Contoh: Berkah Cell">
                                <x-input-error :messages="$errors->get('nama_toko')" class="mt-1.5 text-sm font-medium text-red-600" />
                            </div>

                            <div>
                                <label for="nama_pemilik"
                                    class="block mb-1.5 text-sm sm:text-base font-semibold text-slate-900">
                                    Nama Pemilik
                                </label>
                                <input type="text" name="nama_pemilik" id="nama_pemilik"
                                    value="{{ old('nama_pemilik') }}" required @input="hasErrors = false"
                                    class="w-full px-4 py-3 rounded-xl border-[1.5px] border-slate-400 bg-white text-slate-950 text-base font-medium transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600"
                                    placeholder="Nama Pemilik">
                                <x-input-error :messages="$errors->get('nama_pemilik')" class="mt-1.5 text-sm font-medium text-red-600" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="no_hp"
                                    class="block mb-1.5 text-sm sm:text-base font-semibold text-slate-900">
                                    No. Handphone / WA
                                </label>
                                <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="15" name="no_hp"
                                    id="no_hp" value="{{ old('no_hp') }}" required
                                    oninput="this.value = this.value.replace(/\D+/g, '')" @input="hasErrors = false"
                                    class="w-full px-4 py-3 rounded-xl border-[1.5px] border-slate-400 bg-white text-slate-950 text-base font-medium tabular-nums placeholder:text-slate-400 placeholder:font-normal transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600"
                                    placeholder="08xxxxxxxxxx">
                                <x-input-error :messages="$errors->get('no_hp')" class="mt-1.5 text-sm font-medium text-red-600" />
                            </div>

                            <div>
                                <label for="email"
                                    class="block mb-1.5 text-sm sm:text-base font-semibold text-slate-900">
                                    Email
                                </label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                    @input="hasErrors = false"
                                    class="w-full px-4 py-3 rounded-xl border-[1.5px] border-slate-400 bg-white text-slate-950 text-base font-medium placeholder:text-slate-400 placeholder:font-normal transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600"
                                    placeholder="nama@email.com">
                                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-sm font-medium text-red-600" />
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-200">
                            <label for="username"
                                class="block mt-2 mb-1.5 text-sm sm:text-base font-semibold text-slate-900">
                                Username Login
                            </label>
                            <input type="text" name="username" id="username" value="{{ old('username') }}" required
                                autocomplete="username" @input="hasErrors = false"
                                class="w-full px-4 py-3 rounded-xl border-[1.5px] border-slate-400 bg-white text-slate-950 text-base font-medium transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600"
                                placeholder="Username">
                            <x-input-error :messages="$errors->get('username')" class="mt-1.5 text-sm font-medium text-red-600" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password"
                                    class="block mb-1.5 text-sm sm:text-base font-semibold text-slate-900">
                                    Password
                                </label>
                                <div class="relative" x-data="{ show: false }">
                                    <input :type="show ? 'text' : 'password'" name="password" id="password"
                                        minlength="6" required autocomplete="new-password"
                                        @input="passwordMatch = null; hasErrors = false"
                                        class="w-full px-4 py-3 pr-11 rounded-xl border-[1.5px] border-slate-400 bg-white text-slate-950 text-base font-medium placeholder:text-slate-400 placeholder:font-normal transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600"
                                        placeholder="Min. 6 karakter">
                                    <button type="button" @click="show = !show"
                                        aria-label="Tampilkan atau sembunyikan password"
                                        class="touch-manipulation absolute inset-y-0 right-0 px-3 flex items-center text-slate-600 hover:text-slate-950">
                                        <svg x-show="!show" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="show" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 012.617-3.675m6.758-1.158A9.96 9.96 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.96 9.96 0 01-2.617 3.675" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-sm font-medium text-red-600" />
                            </div>

                            <div>
                                <label for="password_confirmation"
                                    class="block mb-1.5 text-sm sm:text-base font-semibold text-slate-900">
                                    Ulangi Password
                                </label>
                                <div class="relative" x-data="{ show: false }">
                                    <input :type="show ? 'text' : 'password'" name="password_confirmation"
                                        id="password_confirmation" minlength="6" required autocomplete="new-password"
                                        @input="passwordMatch = ($el.value === document.getElementById('password').value); hasErrors = false"
                                        class="w-full px-4 py-3 pr-11 rounded-xl border-[1.5px] border-slate-400 bg-white text-slate-950 text-base font-medium transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600"
                                        placeholder="Ulangi Password">
                                    <button type="button" @click="show = !show"
                                        aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                        class="touch-manipulation absolute inset-y-0 right-0 px-3 flex items-center text-slate-600 hover:text-slate-950">
                                        <svg x-show="!show" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="show" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 012.617-3.675m6.758-1.158A9.96 9.96 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.96 9.96 0 01-2.617 3.675" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                                <p x-show="passwordMatch === true"
                                    class="text-xs sm:text-sm text-emerald-600 mt-1.5 font-semibold">
                                    Password cocok
                                </p>
                                <p x-show="passwordMatch === false"
                                    class="text-xs sm:text-sm text-red-600 mt-1.5 font-semibold">
                                    Password belum sama
                                </p>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-sm font-medium text-red-600" />
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="button" @click="nextStep()" :disabled="hasErrors"
                                class="touch-manipulation w-full py-3.5 text-white font-bold text-base bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                                Lanjut Pilih Paket
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                            <p x-show="hasErrors" class="text-sm text-red-600 text-center mt-2.5 font-medium">
                                Perbaiki isian yang bertanda merah di atas sebelum lanjut.
                            </p>
                        </div>
                    </div>

                    {{-- STEP 2: Pilih Paket --}}
                    <div x-show="step === 2" x-cloak class="space-y-4">
                        <div class="space-y-3">
                            @forelse($plans as $plan)
                                <label class="block border-[1.5px] rounded-2xl p-4 cursor-pointer transition-colors"
                                    :class="plan_id === '{{ $plan->id }}' ?
                                        'border-blue-600 ring-4 ring-blue-600/15 bg-blue-50/40' :
                                        'border-slate-300 bg-white hover:border-slate-400'">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3.5">
                                            <input type="radio" name="plan_radio" value="{{ $plan->id }}"
                                                x-model="plan_id"
                                                @change="selectPlan('{{ $plan->id }}', {{ (int) $plan->harga }}, '{{ $plan->nama_paket }}')"
                                                class="w-4 h-4 text-blue-600 focus:ring-blue-600/20 border-slate-400">
                                            <div>
                                                <p
                                                    class="font-bold text-slate-950 text-base flex items-center flex-wrap gap-2">
                                                    {{ $plan->nama_paket }}
                                                    @if ($plan->harga == 0)
                                                        <span
                                                            class="text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded-md">Gratis</span>
                                                    @elseif($plan->harga == $plans->where('harga', '>', 0)->max('harga'))
                                                        <span
                                                            class="text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200 px-2 py-0.5 rounded-md">Populer</span>
                                                    @endif
                                                </p>
                                                @if ($plan->max_user)
                                                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5 font-medium">
                                                        Maksimal {{ $plan->max_user }} akun kasir/operator
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-right shrink-0">
                                            @if ($plan->harga == 0)
                                                <p class="font-extrabold text-emerald-600 text-base sm:text-lg">
                                                    Gratis
                                                </p>
                                            @else
                                                <p class="font-extrabold text-slate-950 text-base sm:text-lg tabular-nums">
                                                    Rp {{ number_format($plan->harga, 0, ',', '.') }}
                                                </p>
                                                <p class="text-xs text-slate-500 font-medium">
                                                    / bulan
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </label>
                            @empty
                                <div class="text-center py-8 bg-slate-50 rounded-2xl border border-slate-200">
                                    <p class="text-sm sm:text-base text-slate-600 font-medium">
                                        Belum ada paket tersedia saat ini.
                                    </p>
                                </div>
                            @endforelse
                        </div>

                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-300" x-show="plan_id">
                            <div class="flex justify-between items-center text-sm sm:text-base">
                                <span class="text-slate-600 font-medium">Paket dipilih:</span>
                                <span class="font-bold text-slate-950" x-text="plan_nama"></span>
                            </div>
                            <div class="flex justify-between items-center text-sm sm:text-base mt-1.5">
                                <span class="text-slate-600 font-medium">Tagihan:</span>
                                <span class="font-extrabold tabular-nums">
                                    <span x-show="plan_harga == 0" class="text-emerald-600">Gratis 14 Hari</span>
                                    <span x-show="plan_harga > 0" class="text-blue-600"
                                        x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(plan_harga) + ' / bln'"></span>
                                </span>
                            </div>
                        </div>

                        <div class="flex gap-3 pt-1">
                            <button type="button" @click="step = 1"
                                class="touch-manipulation w-1/3 py-3.5 border-[1.5px] border-slate-400 text-slate-800 font-bold text-base rounded-xl hover:bg-slate-50 transition-colors">
                                &larr; Kembali
                            </button>
                            <button type="submit" id="btnSubmitRegister" :disabled="!plan_id"
                                class="touch-manipulation w-2/3 py-3.5 text-white font-bold text-base bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                                <svg id="registerSpinner" class="hidden w-5 h-5 animate-spin" fill="none"
                                    viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <span id="btnSubmitRegisterText">
                                    <span x-show="plan_harga == 0">Daftar Sekarang</span>
                                    <span x-show="plan_harga > 0">Lanjut Pembayaran</span>
                                </span>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Footer Links --}}
                <div class="mt-7 pt-6 border-t border-slate-200 space-y-3 text-center">
                    <p class="text-base text-slate-700">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">
                            Masuk di sini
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
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const hpEl = document.getElementById('no_hp');
            if (hpEl) {
                hpEl.value = hpEl.value.replace(/\D+/g, '');
            }

            const btn = document.getElementById('btnSubmitRegister');
            const spinner = document.getElementById('registerSpinner');
            const text = document.getElementById('btnSubmitRegisterText');

            if (btn) {
                btn.disabled = true;
                if (spinner) spinner.classList.remove('hidden');
                if (text) text.textContent = 'Memproses...';
            }
        });

        window.addEventListener('pageshow', function() {
            const btn = document.getElementById('btnSubmitRegister');
            const spinner = document.getElementById('registerSpinner');
            if (btn) btn.disabled = false;
            if (spinner) spinner.classList.add('hidden');
        });
    </script>
@endpush
