@section('title', 'Verifikasi Email | Omzetly.id')

<x-guest-layout>
    <div class="py-2">
        {{-- Logo & Header --}}
        <div class="text-center mb-5">
            <img src="{{ asset('assets/images/logo/omzetly.png') }}" alt="Omzetly.id"
                class="w-12 h-12 mx-auto mb-3 object-contain">
            <h1 class="text-xl font-bold text-slate-800 dark:text-white">
                Verifikasi Email Anda
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                Kami telah mengirimkan 6 digit kode OTP ke alamat email:<br>
                <span class="font-semibold text-slate-800 dark:text-slate-200 break-all">{{ $email }}</span>
            </p>
        </div>

        {{-- Alert Status Sukses (Kirim Ulang OTP) --}}
        @if (session('status'))
            <div
                class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-950/50 dark:border-emerald-800 dark:text-emerald-300 text-xs font-medium text-center">
                {{ session('status') }}
            </div>
        @endif

        {{-- Alert Error Umum --}}
        @if (session('error'))
            <div
                class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 dark:bg-rose-950/50 dark:border-rose-800 dark:text-rose-300 text-xs font-medium text-center">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form 6 Kotak Input OTP --}}
        <form method="POST" action="{{ route('otp.verify') }}" id="otp-form">
            @csrf

            {{-- Nilai gabungan 6 digit yang dikirim ke controller --}}
            <input type="hidden" name="otp" id="otp-hidden">

            <div class="flex justify-center gap-2 sm:gap-2.5 my-5" id="otp-container">
                @for ($i = 0; $i < 6; $i++)
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1"
                        autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                        aria-label="Digit OTP ke-{{ $i + 1 }}"
                        class="otp-box w-10 h-12 sm:w-11 sm:h-13 text-center text-lg sm:text-xl font-bold rounded-xl border border-slate-300 bg-slate-50 text-slate-900 tabular-nums focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700/60 dark:border-slate-600 dark:text-white dark:focus:bg-slate-900 dark:focus:border-blue-400 outline-none transition-colors">
                @endfor
            </div>

            {{-- Error Validasi OTP --}}
            @error('otp')
                <p class="mb-4 text-xs font-medium text-rose-600 dark:text-rose-400 text-center">
                    {{ $message }}
                </p>
            @enderror

            <button type="submit" id="otp-submit" disabled
                class="w-full py-2.5 px-4 bg-blue-600 text-white font-bold rounded-xl text-sm transition-colors flex items-center justify-center gap-2 opacity-50 cursor-not-allowed">
                <svg id="otp-spinner" class="hidden w-4 h-4 animate-spin shrink-0" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                <span id="submit-text">Verifikasi Kode OTP</span>
            </button>
        </form>

        {{-- Kirim Ulang OTP dengan Cooldown --}}
        <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-700/80 text-center">
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Tidak menerima email? Cek folder <span class="font-semibold text-slate-600 dark:text-slate-300">Spam /
                    Promosi</span> atau
            </p>

            <form method="POST" action="{{ route('otp.resend') }}" id="resend-form" class="mt-1.5">
                @csrf
                <span id="countdown-wrapper" class="text-xs text-slate-400 dark:text-slate-500">
                    Kirim ulang kode dalam <span id="countdown-seconds"
                        class="font-semibold text-slate-600 dark:text-slate-300 tabular-nums">60 detik</span>
                </span>
                <button type="submit" id="resend-btn"
                    class="hidden text-xs font-bold text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:underline disabled:opacity-50 disabled:cursor-not-allowed">
                    Kirim Ulang Kode OTP
                </button>
            </form>
        </div>

        {{-- Opsi keluar jika salah memasukkan email saat registrasi --}}
        <div class="mt-4 text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 underline transition-colors">
                    Salah memasukkan email? Keluar &amp; daftar ulang
                </button>
            </form>
        </div>
    </div>

    <script>
        (function() {
            const boxes = Array.from(document.querySelectorAll('.otp-box'));
            const hiddenInput = document.getElementById('otp-hidden');
            const submitBtn = document.getElementById('otp-submit');
            const submitSpinner = document.getElementById('otp-spinner');
            const submitText = document.getElementById('submit-text');
            const form = document.getElementById('otp-form');
            const resendForm = document.getElementById('resend-form');

            function syncOtp() {
                const code = boxes.map(b => b.value).join('');
                hiddenInput.value = code;

                if (code.length === 6) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    submitBtn.classList.add('hover:bg-blue-700');
                } else {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    submitBtn.classList.remove('hover:bg-blue-700');
                }
            }

            boxes.forEach((box, index) => {
                box.addEventListener('input', function() {
                    const clean = this.value.replace(/\D/g, '');
                    this.value = clean ? clean.charAt(clean.length - 1) : '';
                    syncOtp();

                    if (this.value && index < boxes.length - 1) {
                        boxes[index + 1].focus();
                    }
                });

                box.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace') {
                        if (this.value === '' && index > 0) {
                            boxes[index - 1].value = '';
                            boxes[index - 1].focus();
                            syncOtp();
                        }
                    } else if (/^[0-9]$/.test(e.key) && this.value !== '') {
                        e.preventDefault();
                        this.value = e.key;
                        syncOtp();
                        if (index < boxes.length - 1) {
                            boxes[index + 1].focus();
                        }
                    } else if (e.key === 'ArrowLeft' && index > 0) {
                        e.preventDefault();
                        boxes[index - 1].focus();
                    } else if (e.key === 'ArrowRight' && index < boxes.length - 1) {
                        e.preventDefault();
                        boxes[index + 1].focus();
                    }
                });

                box.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData)
                        .getData('text')
                        .replace(/\D/g, '')
                        .slice(0, 6);

                    if (!pasted) return;

                    for (let i = 0; i < boxes.length; i++) {
                        boxes[i].value = pasted[i] || '';
                    }
                    syncOtp();

                    const nextIndex = Math.min(pasted.length, boxes.length - 1);
                    boxes[nextIndex].focus();
                });
            });

            form.addEventListener('submit', function(e) {
                syncOtp();
                if (hiddenInput.value.length !== 6) {
                    e.preventDefault();
                    return;
                }
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('hover:bg-blue-700');
                if (submitSpinner) submitSpinner.classList.remove('hidden');
                submitText.textContent = 'Memverifikasi...';
            });

            let seconds = {{ (int) ($cooldownSeconds ?? 0) }};
            const countdownWrapper = document.getElementById('countdown-wrapper');
            const countdownSeconds = document.getElementById('countdown-seconds');
            const resendBtn = document.getElementById('resend-btn');

            function updateCountdownUI() {
                if (seconds > 0) {
                    countdownSeconds.textContent = seconds + ' detik';
                    countdownWrapper.classList.remove('hidden');
                    resendBtn.classList.add('hidden');
                } else {
                    countdownWrapper.classList.add('hidden');
                    resendBtn.classList.remove('hidden');
                }
            }

            updateCountdownUI();

            if (seconds > 0) {
                const timer = setInterval(function() {
                    seconds--;
                    updateCountdownUI();
                    if (seconds <= 0) {
                        clearInterval(timer);
                    }
                }, 1000);
            }

            if (resendForm) {
                resendForm.addEventListener('submit', function() {
                    if (resendBtn) {
                        resendBtn.disabled = true;
                        resendBtn.textContent = 'Mengirim ulang...';
                    }
                });
            }

            window.addEventListener('pageshow', function() {
                if (submitSpinner) submitSpinner.classList.add('hidden');
                submitText.textContent = 'Verifikasi Kode OTP';
                syncOtp();
                if (resendBtn) {
                    resendBtn.disabled = false;
                    resendBtn.textContent = 'Kirim Ulang Kode OTP';
                }
            });

            if (boxes[0]) {
                boxes[0].focus();
            }
        })();
    </script>
</x-guest-layout>
