@extends('layouts.app')

@section('title', 'Tambah Saldo Awal')

@section('container')

    <div class="w-full max-w-full overflow-x-hidden space-y-4 sm:space-y-5 pb-24 mt-3 sm:mt-5">

        {{-- Header --}}
        <div class="bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-950 tracking-tight">
                        Saldo Awal Shift
                    </h1>
                    <p class="hidden sm:block text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                        Atur posisi saldo masing-masing rekening, e-wallet, dan server pulsa sebelum transaksi dimulai.
                    </p>
                </div>
            </div>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3.5 rounded-xl text-xs sm:text-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <div>
                    <span class="font-bold block">Berhasil disimpan</span>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div
                class="bg-red-50 border border-red-300 text-red-900 px-4 py-3.5 rounded-xl text-xs sm:text-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-bold block">Gagal menyimpan</span>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <form action="{{ route('saldo.store') }}" method="POST" id="formSaldoAwal" class="space-y-4 sm:space-y-5">
            @csrf

            {{-- STEP 1: Pemilihan Cabang & Akun --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-3.5 sm:p-5">
                <div class="w-full sm:w-2/3 lg:w-1/2">
                    <label for="input_cabang_user" class="block text-xs sm:text-sm font-bold text-slate-900 mb-1.5">
                        1. Cabang &amp; Akun Kasir <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <select name="cabang_user" id="input_cabang_user" required
                            class="appearance-none block w-full pl-3.5 pr-10 py-2.5 sm:py-3 text-base sm:text-sm border border-slate-300 rounded-xl bg-white text-slate-950 font-semibold transition focus:outline-none focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 cursor-pointer">
                            <option value="" disabled selected>Pilih cabang dan akun</option>
                            @foreach ($cabangs as $cabang)
                                <optgroup label="{{ $cabang->nama_cabang }}" class="font-bold text-slate-900 bg-white">
                                    @foreach ($cabang->akuns as $akun)
                                        @php
                                            $sudahInput = ($akun->status_saldo_awal ?? '') === 'tersimpan';
                                        @endphp
                                        <option value="{{ $cabang->id }}|{{ $akun->id }}"
                                            data-status="{{ $akun->status_saldo_awal }}"
                                            data-label-akun="{{ $cabang->nama_cabang }} — {{ $akun->name }}"
                                            class="font-normal text-slate-800">
                                            {{ $cabang->nama_cabang }} — {{ $akun->name }}
                                            ({{ $sudahInput ? 'Sudah diisi' : 'Belum' }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-500">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>

                    <p id="selectedAccountStatusText" class="mt-2 text-xs text-slate-500 font-medium">
                        Pilih cabang dan akun untuk mengecek status saldo awal hari ini.
                    </p>
                </div>
            </div>

            {{-- STEP 2: Input Nominal Grid --}}
            <div id="sectionNominalSaldo"
                class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden scroll-mt-4">
                <div
                    class="px-3.5 sm:px-5 py-3 sm:py-3.5 border-b border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:justify-between items-start sm:items-center gap-2">
                    <h2 class="text-xs sm:text-sm font-bold text-slate-900">
                        2. Nominal Saldo per Akun
                    </h2>
                    <span id="statusIndicator"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-2.5 py-1 rounded-lg">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                        Pilih akun terlebih dahulu
                    </span>
                </div>

                <div class="p-3.5 sm:p-5 space-y-4">
                    {{-- Banner Informasi Auto-Fill / Pengguna Baru --}}
                    <div id="infoBannerBox" class="hidden rounded-xl px-3.5 py-3 text-xs sm:text-sm border">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                            <div class="flex items-start sm:items-center gap-2.5" id="infoBannerContent"></div>
                            <button type="button" id="btnKosongkanAutoFill" onclick="clearAutoFillInputs()"
                                class="touch-manipulation hidden shrink-0 self-start sm:self-auto px-3 py-1.5 rounded-lg text-xs font-bold bg-white border border-blue-300 text-blue-700 hover:bg-blue-50 transition-colors">
                                Kosongkan
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4">
                        @foreach ($banks as $bank)
                            <div class="bank-wrapper flex flex-col transition-opacity duration-150"
                                id="wrapper_bank_{{ $bank->id }}">
                                <div class="flex items-center justify-between gap-1.5 mb-1.5">
                                    <label for="input_bank_{{ $bank->id }}"
                                        class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-2 min-w-0">
                                        <span
                                            class="w-6 h-6 rounded-md bg-slate-100 text-slate-700 flex items-center justify-center text-xs font-extrabold shrink-0 border border-slate-200">
                                            {{ mb_strtoupper(mb_substr($bank->nama_bank, 0, 1)) }}
                                        </span>
                                        <span class="truncate">{{ $bank->nama_bank }}</span>
                                        @if (!is_null($bank->tenant_id))
                                            @if ($bank->kategori === 'ewallet')
                                                <span
                                                    class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-purple-50 text-purple-700 border border-purple-200 shrink-0">E-Wallet</span>
                                            @elseif ($bank->kategori === 'server_pulsa')
                                                <span
                                                    class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">Pulsa</span>
                                            @endif
                                        @endif
                                    </label>

                                    {{-- Status Tersimpan --}}
                                    <span
                                        class="hidden items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200 badge-tersimpan shrink-0"
                                        id="badge_bank_{{ $bank->id }}">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Tersimpan
                                    </span>

                                    {{-- Status Auto-Fill --}}
                                    <span
                                        class="hidden items-center text-[10px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200 badge-autofill shrink-0"
                                        id="badge_auto_{{ $bank->id }}">
                                        Otomatis
                                    </span>
                                </div>

                                <div class="relative mt-auto">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                        <span class="text-slate-500 font-bold text-sm">Rp</span>
                                    </div>
                                    <input type="text" inputmode="numeric" name="saldo[{{ $bank->id }}]"
                                        id="input_bank_{{ $bank->id }}" data-bank-id="{{ $bank->id }}"
                                        class="currency-input block w-full pl-10 pr-3.5 py-2.5 text-base sm:text-sm text-slate-950 bg-white border border-slate-300 rounded-xl focus:border-blue-600 focus:ring-4 focus:ring-blue-600/15 transition font-extrabold tabular-nums outline-none placeholder:text-slate-300 placeholder:font-semibold
                                        read-only:bg-slate-100 read-only:text-slate-500 read-only:border-slate-200 read-only:cursor-not-allowed"
                                        placeholder="0">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Footer Action Area --}}
                <div class="px-3.5 sm:px-5 py-3.5 bg-slate-50/60 border-t border-slate-200 flex justify-end">
                    <button type="submit" id="submitButton" disabled
                        class="touch-manipulation w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3 text-sm sm:text-base font-bold text-white rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 shadow-sm transition-colors
                        disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-600">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Saldo Awal
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        const rupiahFormatter = new Intl.NumberFormat('id-ID');

        function formatCurrencyInput(inputElement) {
            inputElement.addEventListener('input', function() {
                if (this.readOnly) return;

                const cursorPos = this.selectionStart ?? this.value.length;
                const originalLength = this.value.length;
                const raw = this.value.replace(/\D/g, '');
                const formatted = raw ? rupiahFormatter.format(Number(raw)) : '';

                if (this.value !== formatted) {
                    this.value = formatted;
                    const newLength = this.value.length;
                    const nextPos = Math.max(0, Math.min(newLength, cursorPos + (newLength - originalLength)));

                    if (typeof this.setSelectionRange === 'function') {
                        try {
                            this.setSelectionRange(nextPos, nextPos);
                        } catch (e) {}
                    }
                }

                const bankId = this.getAttribute('data-bank-id');
                const autoBadge = document.getElementById('badge_auto_' + bankId);
                if (autoBadge) {
                    autoBadge.classList.add('hidden');
                    autoBadge.classList.remove('flex');
                }
            });
        }

        function updateSelectedAccountStatus() {
            const selectEl = document.getElementById('input_cabang_user');
            const statusTextEl = document.getElementById('selectedAccountStatusText');
            if (!selectEl || !statusTextEl) return;

            const selectedOpt = selectEl.options[selectEl.selectedIndex];
            if (!selectedOpt || !selectedOpt.value) {
                statusTextEl.className = 'mt-2 text-xs text-slate-500 font-medium';
                statusTextEl.textContent = 'Pilih cabang dan akun untuk mengecek status saldo awal hari ini.';
                return;
            }

            const status = selectedOpt.getAttribute('data-status');
            const labelAkun = selectedOpt.getAttribute('data-label-akun') || selectedOpt.textContent.trim();

            if (status === 'tersimpan') {
                statusTextEl.className = 'mt-2 text-xs font-semibold text-emerald-700';
                statusTextEl.textContent = `${labelAkun} — Saldo awal hari ini sudah tercatat.`;
            } else {
                statusTextEl.className = 'mt-2 text-xs font-semibold text-amber-700';
                statusTextEl.textContent = `${labelAkun} — Saldo awal hari ini belum tercatat.`;
            }
        }

        function resetAllBankInputs() {
            document.querySelectorAll('.currency-input').forEach(function(input) {
                input.value = '';
                input.readOnly = false;
                input.removeAttribute('data-autofilled');
            });
            document.querySelectorAll('.badge-tersimpan, .badge-autofill').forEach(function(badge) {
                badge.classList.add('hidden');
                badge.classList.remove('flex');
            });
            document.querySelectorAll('.bank-wrapper').forEach(function(wrapper) {
                wrapper.classList.remove('opacity-60');
            });

            const banner = document.getElementById('infoBannerBox');
            const btnClear = document.getElementById('btnKosongkanAutoFill');
            if (banner) banner.classList.add('hidden');
            if (btnClear) btnClear.classList.add('hidden');
        }

        function clearAutoFillInputs() {
            document.querySelectorAll('.currency-input').forEach(function(input) {
                if (!input.readOnly) {
                    input.value = '';
                    input.removeAttribute('data-autofilled');
                    const bankId = input.getAttribute('data-bank-id');
                    const autoBadge = document.getElementById('badge_auto_' + bankId);
                    if (autoBadge) {
                        autoBadge.classList.add('hidden');
                        autoBadge.classList.remove('flex');
                    }
                }
            });
            const btnClear = document.getElementById('btnKosongkanAutoFill');
            if (btnClear) btnClear.classList.add('hidden');
            updateSubmitButton();
        }

        function showInfoBanner(type, message, showClearBtn = false) {
            const banner = document.getElementById('infoBannerBox');
            const content = document.getElementById('infoBannerContent');
            const btnClear = document.getElementById('btnKosongkanAutoFill');

            banner.className = 'rounded-xl px-3.5 py-3 text-xs sm:text-sm border';
            if (type === 'first_time') {
                banner.classList.add('bg-amber-50', 'border-amber-300', 'text-amber-900');
                content.innerHTML = `
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-amber-600 shrink-0 mt-0.5 sm:mt-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>${message}</span>
                `;
            } else {
                banner.classList.add('bg-blue-50', 'border-blue-300', 'text-blue-900');
                content.innerHTML = `
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-600 shrink-0 mt-0.5 sm:mt-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>${message}</span>
                `;
            }

            if (showClearBtn) {
                btnClear.classList.remove('hidden');
            } else {
                btnClear.classList.add('hidden');
            }
        }

        function updateSubmitButton() {
            const submitBtn = document.getElementById('submitButton');
            const allInputs = document.querySelectorAll('.currency-input');
            const cabangUserSelect = document.getElementById('input_cabang_user');
            const statusIndicator = document.getElementById('statusIndicator');

            if (!cabangUserSelect.value) {
                submitBtn.disabled = true;
                statusIndicator.innerHTML = `
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    Pilih akun terlebih dahulu
                `;
                return;
            }

            let hasEditableInput = false;
            let hasPositiveEditableValue = false;
            let hasFilledReadonlyInput = false;

            allInputs.forEach(function(input) {
                const numericVal = parseInt((input.value || '').replace(/\D/g, ''), 10) || 0;
                if (!input.readOnly) {
                    hasEditableInput = true;
                    if (numericVal > 0) {
                        hasPositiveEditableValue = true;
                    }
                } else if (input.value) {
                    hasFilledReadonlyInput = true;
                }
            });

            if (!hasEditableInput) {
                submitBtn.disabled = true;
                statusIndicator.innerHTML = `
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span class="text-emerald-700">Semua saldo tersimpan</span>
                `;
            } else if (hasEditableInput && hasFilledReadonlyInput) {
                submitBtn.disabled = !hasPositiveEditableValue;
                statusIndicator.innerHTML = `
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span class="text-amber-700">Sebagian sudah tersimpan</span>
                `;
            } else {
                submitBtn.disabled = !hasPositiveEditableValue;
                statusIndicator.innerHTML = `
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                    <span class="text-blue-700">${hasPositiveEditableValue ? 'Siap disimpan' : 'Isi nominal saldo'}</span>
                `;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const submitBtn = document.getElementById('submitButton');
            submitBtn.disabled = true;

            document.querySelectorAll('.currency-input').forEach(function(input) {
                formatCurrencyInput(input);
                input.addEventListener('input', updateSubmitButton);
            });

            const cabangUserSelect = document.getElementById('input_cabang_user');
            const sectionNominal = document.getElementById('sectionNominalSaldo');

            cabangUserSelect.addEventListener('change', function() {
                resetAllBankInputs();
                updateSelectedAccountStatus();
                updateSubmitButton();

                if (!this.value) return;

                const [cabangId, userId] = this.value.split('|');
                document.body.style.cursor = 'wait';

                fetch(`/saldo-awal/cek/${cabangId}/${userId}?_=${Date.now()}`)
                    .then(res => {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then(res => {
                        const savedToday = res.saved_today || {};
                        const autofill = res.autofill || {};
                        const isFirstTime = Boolean(res.is_first_time);
                        const lastDate = res.last_date || '';

                        Object.keys(savedToday).forEach(function(bankId) {
                            const input = document.getElementById('input_bank_' + bankId);
                            const badge = document.getElementById('badge_bank_' + bankId);
                            const wrapper = document.getElementById('wrapper_bank_' + bankId);
                            const savedVal = Number(savedToday[bankId] || 0);

                            if (input && savedVal > 0) {
                                input.value = rupiahFormatter.format(savedVal);
                                input.readOnly = true;
                            }
                            if (badge && Object.prototype.hasOwnProperty.call(savedToday,
                                    bankId)) {
                                badge.classList.remove('hidden');
                                badge.classList.add('flex');
                            }
                            if (wrapper && input && input.readOnly) {
                                wrapper.classList.add('opacity-60');
                            }
                        });

                        let countAutoFilled = 0;
                        Object.keys(autofill).forEach(function(bankId) {
                            const input = document.getElementById('input_bank_' + bankId);
                            const autoBadge = document.getElementById('badge_auto_' + bankId);
                            const autoVal = Number(autofill[bankId] || 0);

                            if (input && !input.readOnly && autoVal > 0) {
                                input.value = rupiahFormatter.format(autoVal);
                                input.setAttribute('data-autofilled', 'true');
                                countAutoFilled++;

                                if (autoBadge) {
                                    autoBadge.classList.remove('hidden');
                                    autoBadge.classList.add('flex');
                                }
                            }
                        });

                        if (isFirstTime) {
                            showInfoBanner(
                                'first_time',
                                '<strong>Akun baru:</strong> Belum ada riwayat saldo sebelumnya. Isi nominal saldo awal secara manual.',
                                false
                            );
                        } else if (countAutoFilled > 0) {
                            showInfoBanner(
                                'autofill',
                                `<strong>Terisi otomatis</strong> dari saldo akhir tanggal <strong>${lastDate}</strong>. Ubah angka jika ada penyesuaian sebelum menyimpan.`,
                                true
                            );
                        }

                        updateSubmitButton();

                        if (window.innerWidth < 768 && sectionNominal) {
                            sectionNominal.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    })
                    .catch(err => {
                        console.error('Gagal memuat data saldo awal:', err);
                        updateSubmitButton();
                    })
                    .finally(() => {
                        document.body.style.cursor = 'default';
                    });
            });

            document.getElementById('formSaldoAwal').addEventListener('submit', function(e) {
                const btn = this.querySelector('button[type="submit"]');

                if (btn.disabled || btn.dataset.submitting === 'true') {
                    e.preventDefault();
                    return;
                }
                btn.dataset.submitting = 'true';

                document.querySelectorAll('.currency-input').forEach(function(input) {
                    input.value = input.value.replace(/\D/g, '');
                });

                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
                btn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Menyimpan...
                `;
            });
        });
    </script>
@endsection
