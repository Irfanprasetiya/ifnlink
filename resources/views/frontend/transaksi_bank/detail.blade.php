@extends('layouts.frontend.app')

@section('container')
    @php
        $nBank = strtolower(trim($bank->nama_bank));
        $bankBadge = match (true) {
            str_contains($nBank, 'bri') => ['code' => 'BRI', 'style' => 'bg-[#00529C] text-white'],
            str_contains($nBank, 'bca') => ['code' => 'BCA', 'style' => 'bg-[#0060AF] text-white'],
            str_contains($nBank, 'mandiri') => ['code' => 'MDR', 'style' => 'bg-[#003D79] text-amber-300'],
            str_contains($nBank, 'bni') => ['code' => 'BNI', 'style' => 'bg-[#F15A23] text-white'],
            str_contains($nBank, 'bsi') => ['code' => 'BSI', 'style' => 'bg-[#00A39D] text-white'],
            str_contains($nBank, 'seabank') => ['code' => 'SEA', 'style' => 'bg-[#FF5722] text-white'],
            str_contains($nBank, 'dana') => ['code' => 'DANA', 'style' => 'bg-[#118EEA] text-white'],
            str_contains($nBank, 'ovo') => ['code' => 'OVO', 'style' => 'bg-[#4C3494] text-white'],
            str_contains($nBank, 'gopay') => ['code' => 'GPY', 'style' => 'bg-[#00AED6] text-white'],
            str_contains($nBank, 'shopee') => ['code' => 'SPY', 'style' => 'bg-[#EE4D2D] text-white'],
            default => [
                'code' => mb_strtoupper(mb_substr(trim(str_ireplace('bank ', '', $bank->nama_bank)), 0, 3)),
                'style' => 'bg-slate-900 text-white',
            ],
        };
    @endphp

    <section class="safe-bottom pb-24 w-full px-1 sm:px-0">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5">

            {{-- KOLOM KIRI: Form Utama (Tata Letak Sebelumnya) --}}
            <div class="lg:col-span-8 xl:col-span-9">
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">

                    {{-- Header Form --}}
                    <div class="border-b border-slate-200 p-3.5 sm:p-5">
                        <div class="flex items-center justify-between gap-3">

                            {{-- Sisi Kiri: Tombol Kembali & Judul --}}
                            <div class="flex items-center gap-2.5 sm:gap-3.5 min-w-0">
                                <a href="{{ route('transaksi-bank') }}" title="Ganti Bank"
                                    class="touch-manipulation w-9 h-9 sm:w-10 sm:h-10 bg-white hover:bg-slate-100 text-slate-700 rounded-lg flex items-center justify-center shrink-0 border border-slate-300 active:bg-slate-200">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </a>
                                <div class="min-w-0">
                                    <h1 class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">
                                        Transaksi Bank
                                    </h1>
                                    <p class="hidden sm:block text-xs font-medium text-slate-500 mt-0.5">
                                        Input nominal transaksi sesuai mutasi rekening dan uang fisik pelanggan
                                    </p>
                                </div>
                            </div>

                            {{-- Sisi Kanan: Badge Bank Terpilih + Saldo --}}
                            <div
                                class="flex items-center gap-2.5 bg-slate-50 px-2.5 py-1.5 sm:px-3.5 sm:py-2 rounded-lg border border-slate-200 shrink-0">
                                <div
                                    class="px-2.5 h-7 sm:h-8 {{ $bankBadge['style'] }} rounded-md flex items-center justify-center font-extrabold text-[11px] tracking-wider shrink-0">
                                    {{ $bankBadge['code'] }}
                                </div>
                                <div class="min-w-0 text-right sm:text-left">
                                    <p
                                        class="font-extrabold text-slate-900 text-xs sm:text-sm truncate max-w-[110px] sm:max-w-[180px]">
                                        {{ $bank->nama_bank }}
                                    </p>
                                    @if (isset($saldo))
                                        <p class="text-[11px] sm:text-xs font-extrabold text-slate-700 tabular-nums">
                                            Rp {{ number_format($saldo, 0, ',', '.') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Form Content --}}
                    <div class="p-4 sm:p-6">
                        <form action="{{ route('transaksi_banks.store') }}" method="POST" class="space-y-4"
                            id="formTransaksiBank">
                            @csrf
                            <input type="hidden" name="bank_id" value="{{ $bank->id }}">
                            <input type="hidden" name="nominal" id="nominal" value="{{ old('nominal') }}">
                            <input type="hidden" name="bayar" id="bayar" value="{{ old('bayar') }}">

                            @if (session('error'))
                                <div
                                    class="flex items-start gap-2.5 p-3.5 text-rose-900 rounded-lg bg-rose-50 border border-rose-300">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0 mt-0.5 text-rose-600" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="font-semibold text-xs sm:text-sm leading-relaxed">
                                        {{ session('error') }}
                                    </span>
                                </div>
                            @endif

                            <div class="grid gap-4 md:grid-cols-2">

                                {{-- Jenis Transaksi --}}
                                <div class="md:col-span-2">
                                    <label for="jenis_transaksi_id" class="block mb-1.5 text-xs font-bold text-slate-700">
                                        Jenis Transaksi <span class="text-rose-600">*</span>
                                    </label>
                                    <select name="jenis_transaksi_id" id="jenis_transaksi_id"
                                        class="bg-white border border-slate-300 text-slate-900 text-base sm:text-sm rounded-lg focus:border-slate-900 focus:outline-none block w-full px-3.5 py-2.5 font-semibold"
                                        required>
                                        <option value="" disabled {{ old('jenis_transaksi_id') ? '' : 'selected' }}>
                                            Pilih Jenis Transaksi
                                        </option>
                                        @foreach ($jenisTransaksis as $jenis)
                                            <option value="{{ $jenis->id }}"
                                                data-nama="{{ strtolower(trim($jenis->nama_transaksi)) }}"
                                                {{ old('jenis_transaksi_id') == $jenis->id ? 'selected' : '' }}>
                                                {{ $jenis->nama_transaksi }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('jenis_transaksi_id')
                                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- No Tujuan --}}
                                <div id="field_no_tujuan" class="hidden md:col-span-2">
                                    <label for="no_tujuan" class="block mb-1.5 text-xs font-bold text-slate-700">
                                        No. Tujuan / Rekening <span
                                            class="hidden sm:inline text-slate-400 font-normal">(opsional)</span>
                                    </label>
                                    <input type="text" name="no_tujuan" id="no_tujuan" value="{{ old('no_tujuan') }}"
                                        class="bg-white border border-slate-300 text-slate-900 text-base sm:text-sm rounded-lg focus:border-slate-900 focus:outline-none block w-full px-3.5 py-2.5 font-medium placeholder:text-slate-400"
                                        placeholder="Nomor rekening / HP (opsional)">
                                    @error('no_tujuan')
                                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Input 1: Nominal --}}
                                <div id="field_input_nominal" class="hidden">
                                    <label for="input_nominal" class="block mb-1.5 text-xs font-bold text-slate-700">
                                        <span id="lbl_nom_transfer">Nominal Transfer <span
                                                class="hidden sm:inline text-slate-400 font-normal">(Saldo
                                                Terpotong)</span></span>
                                        <span id="lbl_nom_tarik" class="hidden">Nominal Tarik Tunai <span
                                                class="hidden sm:inline text-slate-400 font-normal">(Saldo
                                                Masuk)</span></span>
                                        <span class="text-rose-600">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                            <span class="text-slate-500 font-bold text-sm">Rp</span>
                                        </div>
                                        <input type="text" inputmode="numeric" id="input_nominal"
                                            class="currency-input bg-white border border-slate-300 text-slate-900 text-base rounded-lg focus:border-slate-900 focus:outline-none block w-full pl-10 pr-3.5 py-2.5 font-extrabold tabular-nums placeholder:text-slate-300"
                                            placeholder="100.000">
                                    </div>
                                    @error('nominal')
                                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Input 2 (Khusus Transfer): Uang Diterima dari Pelanggan --}}
                                <div id="field_input_bayar" class="hidden">
                                    <label for="input_bayar" class="block mb-1.5 text-xs font-bold text-slate-700">
                                        Uang Diterima Pelanggan <span class="text-rose-600">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                            <span class="text-slate-500 font-bold text-sm">Rp</span>
                                        </div>
                                        <input type="text" inputmode="numeric" id="input_bayar"
                                            class="currency-input bg-white border border-slate-300 text-slate-900 text-base rounded-lg focus:border-slate-900 focus:outline-none block w-full pl-10 pr-3.5 py-2.5 font-extrabold tabular-nums placeholder:text-slate-300"
                                            placeholder="107.000">
                                    </div>
                                    @error('bayar')
                                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Input 3 (Khusus Tarik Tunai & Numpang Transfer): Biaya Admin --}}
                                <div id="field_input_admin" class="hidden">
                                    <label for="input_admin" class="block mb-1.5 text-xs font-bold text-slate-700">
                                        Biaya Admin <span class="text-rose-600">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                            <span class="text-slate-500 font-bold text-sm">Rp</span>
                                        </div>
                                        <input type="text" inputmode="numeric" id="input_admin"
                                            class="currency-input bg-white border border-slate-300 text-slate-900 text-base rounded-lg focus:border-slate-900 focus:outline-none block w-full pl-10 pr-3.5 py-2.5 font-extrabold tabular-nums placeholder:text-slate-300"
                                            placeholder="5.000">
                                    </div>
                                </div>

                                {{-- Alert Ringkasan Otomatis --}}
                                <div id="box_ringkasan" class="hidden md:col-span-2">
                                    <div id="card_ringkasan"
                                        class="flex items-center gap-2.5 p-3.5 bg-slate-100 border border-slate-200 text-slate-800 rounded-lg text-xs sm:text-sm">
                                        <svg id="icon_ringkasan" class="w-4 h-4 sm:w-5 sm:h-5 shrink-0 text-slate-900"
                                            fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span id="text_ringkasan" class="font-semibold leading-relaxed"></span>
                                    </div>
                                </div>

                                {{-- Keterangan --}}
                                <div class="md:col-span-2">
                                    <label for="keterangan" class="block mb-1.5 text-xs font-bold text-slate-700">
                                        Catatan <span class="hidden sm:inline text-slate-400 font-normal">(opsional)</span>
                                    </label>
                                    <input type="text" name="keterangan" id="keterangan"
                                        value="{{ old('keterangan') }}"
                                        class="bg-white border border-slate-300 text-slate-900 text-base sm:text-sm rounded-lg focus:border-slate-900 focus:outline-none block w-full px-3.5 py-2.5 font-medium placeholder:text-slate-400"
                                        placeholder="Catatan (opsional)">
                                    @error('keterangan')
                                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            <div class="pt-3 border-t border-slate-100 flex justify-end">
                                <button type="submit" id="btnSimpan"
                                    class="touch-manipulation w-full sm:w-auto inline-flex justify-center items-center gap-2 text-white bg-slate-900 hover:bg-slate-800 active:bg-black font-bold rounded-lg text-sm px-6 py-3">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Simpan Transaksi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: Panduan (Tata Letak Sebelumnya) --}}
            <div class="hidden lg:block lg:col-span-4 xl:col-span-3">
                <div class="sticky top-20 bg-white rounded-xl border border-slate-200 p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-7 h-7 bg-slate-900 text-white rounded-md flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h2 class="font-extrabold text-slate-900 text-sm">Panduan Pengisian</h2>
                    </div>
                    <ul class="space-y-2.5 text-xs text-slate-600 font-medium leading-relaxed">
                        <li class="flex items-start gap-2">
                            <span class="text-slate-900 font-bold shrink-0">•</span>
                            <span><strong class="text-slate-900">Transfer:</strong> Isi nominal saldo yang terpotong dan
                                uang tunai yang diterima dari pelanggan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-slate-900 font-bold shrink-0">•</span>
                            <span><strong class="text-slate-900">Tarik Tunai:</strong> Cukup isi nominal saldo masuk dan
                                biaya admin, uang tunai diberikan otomatis terpotong.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-slate-900 font-bold shrink-0">•</span>
                            <span>Untuk <strong class="text-slate-900">Topup E-Wallet</strong>, <strong
                                    class="text-slate-900">Tagihan</strong>, atau <strong
                                    class="text-slate-900">Pulsa</strong>, pilih jenis transaksi <strong
                                    class="text-slate-900">Transfer</strong>.</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <script>
        const rupiahFormatter = new Intl.NumberFormat('id-ID');
        const saldoTersedia = Number(@json((float) ($saldo ?? 0)));

        function formatRupiah(angka) {
            return rupiahFormatter.format(angka);
        }

        function parseCurrency(value) {
            return parseInt((value || '').replace(/\D/g, ''), 10) || 0;
        }

        function formatCurrencyInput(inputElement) {
            inputElement.addEventListener('input', function() {
                if (this.value === '') return;
                const cursorPos = this.selectionStart;
                const originalLength = this.value.length;
                const raw = this.value.replace(/\D/g, '');
                const formatted = raw ? rupiahFormatter.format(Number(raw)) : '';
                if (this.value !== formatted) {
                    this.value = formatted;
                    const diff = this.value.length - originalLength;
                    try {
                        this.setSelectionRange(cursorPos + diff, cursorPos + diff);
                    } catch (e) {}
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.currency-input').forEach(formatCurrencyInput);

            const jenisSelect = document.getElementById('jenis_transaksi_id');
            const fieldNoTujuan = document.getElementById('field_no_tujuan');
            const fieldInputNominal = document.getElementById('field_input_nominal');
            const fieldInputBayar = document.getElementById('field_input_bayar');
            const fieldInputAdmin = document.getElementById('field_input_admin');
            const lblNomTransfer = document.getElementById('lbl_nom_transfer');
            const lblNomTarik = document.getElementById('lbl_nom_tarik');

            const inputNominal = document.getElementById('input_nominal');
            const inputBayar = document.getElementById('input_bayar');
            const inputAdmin = document.getElementById('input_admin');
            const hiddenNominal = document.getElementById('nominal');
            const hiddenBayar = document.getElementById('bayar');

            const boxRingkasan = document.getElementById('box_ringkasan');
            const cardRingkasan = document.getElementById('card_ringkasan');
            const iconRingkasan = document.getElementById('icon_ringkasan');
            const textRingkasan = document.getElementById('text_ringkasan');

            let currentNamaJenis = '';
            let lastAlertError = null;

            function setAlertTheme(isError) {
                if (lastAlertError === isError) return;
                lastAlertError = isError;

                if (isError) {
                    cardRingkasan.classList.remove('bg-slate-100', 'border-slate-200', 'text-slate-800');
                    cardRingkasan.classList.add('bg-rose-50', 'border-rose-300', 'text-rose-900');
                    iconRingkasan.classList.remove('text-slate-900');
                    iconRingkasan.classList.add('text-rose-600');
                } else {
                    cardRingkasan.classList.remove('bg-rose-50', 'border-rose-300', 'text-rose-900');
                    cardRingkasan.classList.add('bg-slate-100', 'border-slate-200', 'text-slate-800');
                    iconRingkasan.classList.remove('text-rose-600');
                    iconRingkasan.classList.add('text-slate-900');
                }
            }

            function hitungTransaksi() {
                const nama = currentNamaJenis;
                const nomInput = parseCurrency(inputNominal.value);
                const byrInput = parseCurrency(inputBayar.value);
                const admInput = parseCurrency(inputAdmin.value);

                if (!nama) {
                    boxRingkasan.classList.add('hidden');
                    hiddenNominal.value = '';
                    hiddenBayar.value = '';
                    return;
                }

                if (nama === 'numpang transfer') {
                    hiddenNominal.value = 0;
                    hiddenBayar.value = admInput;

                    if (admInput <= 0) {
                        boxRingkasan.classList.add('hidden');
                        return;
                    }

                    boxRingkasan.classList.remove('hidden');
                    setAlertTheme(false);
                    textRingkasan.innerHTML =
                        `Biaya Admin / Keuntungan Bersih: <strong class="text-slate-950 font-extrabold">+Rp ${formatRupiah(admInput)}</strong>`;
                    return;
                }

                if (nomInput <= 0) {
                    boxRingkasan.classList.add('hidden');
                    hiddenNominal.value = '';
                    hiddenBayar.value = '';
                    return;
                }

                if (nama === 'transfer') {
                    const untung = byrInput - nomInput;
                    hiddenNominal.value = nomInput;
                    hiddenBayar.value = byrInput;

                    if (saldoTersedia > 0 && nomInput > saldoTersedia) {
                        boxRingkasan.classList.remove('hidden');
                        setAlertTheme(true);
                        textRingkasan.innerHTML =
                            `Saldo rekening tidak mencukupi (Sisa saldo: <strong class="font-extrabold">Rp ${formatRupiah(saldoTersedia)}</strong>).`;
                        return;
                    }

                    if (byrInput <= 0) {
                        boxRingkasan.classList.add('hidden');
                        return;
                    }

                    boxRingkasan.classList.remove('hidden');
                    const tidakValid = untung < 0;
                    setAlertTheme(tidakValid);

                    textRingkasan.innerHTML = tidakValid ?
                        `Uang diterima kurang <strong class="font-extrabold">Rp ${formatRupiah(Math.abs(untung))}</strong> dari nominal transfer.` :
                        `Biaya Admin (Keuntungan Bersih): <strong class="text-slate-950 font-extrabold">+Rp ${formatRupiah(untung)}</strong>`;
                    return;
                }

                if (nama === 'tarik tunai') {
                    const finalBayar = Math.max(0, nomInput - admInput);
                    const untung = nomInput - finalBayar;
                    hiddenNominal.value = nomInput;
                    hiddenBayar.value = finalBayar;

                    boxRingkasan.classList.remove('hidden');
                    const tidakValid = admInput >= nomInput;
                    setAlertTheme(tidakValid);

                    textRingkasan.innerHTML = tidakValid ?
                        `Biaya admin tidak boleh melebihi atau sama dengan nominal tarik tunai.` :
                        `Uang Tunai Diberikan: <strong class="text-slate-950 font-extrabold">Rp ${formatRupiah(finalBayar)}</strong> • Keuntungan Bersih: <strong class="text-slate-950 font-extrabold">+Rp ${formatRupiah(untung)}</strong>`;
                    return;
                }

                const finalBayar = nomInput + admInput;
                hiddenNominal.value = nomInput;
                hiddenBayar.value = finalBayar;

                boxRingkasan.classList.remove('hidden');
                setAlertTheme(false);
                textRingkasan.innerHTML =
                    `Total Bayar: <strong class="text-slate-950 font-extrabold">Rp ${formatRupiah(finalBayar)}</strong> • Biaya Admin: <strong class="text-slate-950 font-extrabold">+Rp ${formatRupiah(admInput)}</strong>`;
            }

            function toggleFields(resetHiddenInputs = true) {
                const selected = jenisSelect.options[jenisSelect.selectedIndex];
                currentNamaJenis = selected ? (selected.dataset.nama || '') : '';

                const isNumpang = currentNamaJenis === 'numpang transfer';
                const isTransfer = currentNamaJenis === 'transfer';
                const isOther = Boolean(currentNamaJenis) && !isNumpang && !isTransfer;

                if (resetHiddenInputs) {
                    if (isNumpang) {
                        inputNominal.value = '';
                        inputBayar.value = '';
                    } else if (isTransfer) {
                        inputAdmin.value = '';
                    } else if (isOther) {
                        inputBayar.value = '';
                    }
                }

                fieldNoTujuan.classList.toggle('hidden', !isTransfer && !isOther);
                fieldInputNominal.classList.toggle('hidden', !isTransfer && !isOther);
                fieldInputBayar.classList.toggle('hidden', !isTransfer);
                fieldInputAdmin.classList.toggle('hidden', !isNumpang && !isOther);
                fieldInputAdmin.classList.toggle('md:col-span-2', isNumpang);

                lblNomTransfer.classList.toggle('hidden', !isTransfer);
                lblNomTarik.classList.toggle('hidden', isTransfer);

                hitungTransaksi();
            }

            (function restoreOldValues() {
                const selected = jenisSelect.options[jenisSelect.selectedIndex];
                const nama = selected ? (selected.dataset.nama || '') : '';
                const oldNom = parseInt(@json(old('nominal', 0)), 10) || 0;
                const oldByr = parseInt(@json(old('bayar', 0)), 10) || 0;

                if (nama && (oldNom > 0 || oldByr > 0)) {
                    if (nama === 'numpang transfer') {
                        if (oldByr > 0) inputAdmin.value = formatRupiah(oldByr);
                    } else if (nama === 'transfer') {
                        if (oldNom > 0) inputNominal.value = formatRupiah(oldNom);
                        if (oldByr > 0) inputBayar.value = formatRupiah(oldByr);
                    } else {
                        if (oldNom > 0) inputNominal.value = formatRupiah(oldNom);
                        if (oldNom >= oldByr) inputAdmin.value = formatRupiah(oldNom - oldByr);
                    }
                }

                toggleFields(false);
            })();

            jenisSelect.addEventListener('change', () => toggleFields(true));
            inputNominal.addEventListener('input', hitungTransaksi);
            inputBayar.addEventListener('input', hitungTransaksi);
            inputAdmin.addEventListener('input', hitungTransaksi);

            document.getElementById('formTransaksiBank').addEventListener('submit', function(e) {
                const nomVal = parseInt(hiddenNominal.value, 10) || 0;
                const byrVal = parseInt(hiddenBayar.value, 10) || 0;

                if (currentNamaJenis !== 'numpang transfer' && nomVal <= 0) {
                    e.preventDefault();
                    alert('Nominal transaksi wajib diisi!');
                    inputNominal.focus();
                    return;
                }

                if (currentNamaJenis === 'transfer' && saldoTersedia > 0 && nomVal > saldoTersedia) {
                    e.preventDefault();
                    alert('Saldo rekening tidak mencukupi (Sisa saldo: Rp ' + formatRupiah(saldoTersedia) +
                        ').');
                    inputNominal.focus();
                    return;
                }

                if (byrVal <= 0) {
                    e.preventDefault();
                    alert('Total bayar harus lebih dari Rp 0. Periksa kembali nominal yang diinput.');
                    if (currentNamaJenis === 'transfer') {
                        inputBayar.focus();
                    } else {
                        inputAdmin.focus();
                    }
                    return;
                }

                if (currentNamaJenis === 'transfer' && byrVal < nomVal) {
                    e.preventDefault();
                    alert('Uang diterima dari pelanggan tidak boleh lebih kecil dari nominal transfer!');
                    inputBayar.focus();
                    return;
                }

                const btn = document.getElementById('btnSimpan');
                if (btn.dataset.submitting === 'true') {
                    e.preventDefault();
                    return;
                }
                btn.dataset.submitting = 'true';
                btn.disabled = true;
                btn.classList.add('opacity-75', 'cursor-not-allowed');
                btn.textContent = 'Memproses...';
            });
        });
    </script>
@endsection
