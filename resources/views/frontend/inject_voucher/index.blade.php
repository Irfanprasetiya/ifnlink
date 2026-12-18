@extends('layouts.frontend.app')

@section('container')
    <section class="safe-bottom pb-24 w-full px-1 sm:px-0 space-y-4">

        {{-- Header Bersih Tanpa Kotak Ikon --}}
        <div class="flex items-center justify-between gap-3 pt-1">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900 truncate">
                    Inject Voucher
                </h1>
                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">
                    Isi paket data ke voucher kosongan & sinkron stok POS
                </p>
            </div>

            <a href="{{ route('pos.index') }}" data-nav-link
                class="touch-manipulation px-3.5 py-2 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-700 border border-slate-300 text-xs sm:text-sm font-semibold rounded-lg shrink-0">
                Kasir POS
            </a>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-3.5 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between gap-3">
                <span class="font-medium">{{ session('success') }}</span>
                @if (session('struk_kode'))
                    <a href="{{ url('/pos/struk/' . session('struk_kode')) }}" target="_blank"
                        class="touch-manipulation px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg shrink-0">
                        Cetak Struk
                    </a>
                @endif
            </div>
        @endif

        @if (session('error'))
            <div
                class="bg-rose-50 border border-rose-200 text-rose-800 px-3.5 py-3 rounded-xl text-xs sm:text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form & Simulasi HPP --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            {{-- FORM INJECT --}}
            <form action="{{ route('inject-voucher.store') }}" method="POST" id="formInject"
                class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-4 sm:p-5 space-y-4">
                @csrf
                <input type="hidden" name="metode_output" id="metode_output" value="simpan_stok">

                {{-- Server Pulsa --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="bank_id" class="block text-xs font-semibold text-slate-700">
                            Server
                        </label>
                        <span id="info-sisa-server" class="text-xs font-medium text-slate-500 tabular-nums"></span>
                    </div>
                    <select name="bank_id" id="bank_id" required onchange="hitungKalkulasi()"
                        class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                        <option value="" data-saldo="0">Pilih Server</option>
                        @foreach ($serverBanks as $sb)
                            @php $sisa = $saldoServerMap[$sb->id] ?? 0; @endphp
                            <option value="{{ $sb->id }}" data-saldo="{{ $sisa }}">
                                {{ $sb->nama_bank }} — Rp {{ number_format($sisa, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Voucher Kosongan & Voucher Jadi --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="voucher_kosongan_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Voucher Kosongan
                        </label>
                        <select name="voucher_kosongan_id" id="voucher_kosongan_id" required onchange="hitungKalkulasi()"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                            <option value="" data-hpp="0" data-stok="0">Pilih Kosongan</option>
                            @foreach ($voucherKosongans as $vk)
                                <option value="{{ $vk->voucher_id }}"
                                    data-hpp="{{ $vk->voucher->hargaBeliUntukCabang(Auth::user()->cabang_id) }}"
                                    data-stok="{{ $vk->stok }}">
                                    {{ $vk->voucher->nama_produk }} ({{ $vk->stok }} pcs)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="voucher_jadi_id" class="block text-xs font-semibold text-slate-700">
                                Voucher Jadi
                            </label>
                            <button type="button" id="btnToggleVoucherBaru" onclick="toggleVoucherBaru()"
                                class="touch-manipulation text-xs font-semibold text-[#1d62fb] hover:underline">
                                + Buat Baru
                            </button>
                        </div>

                        <select name="voucher_jadi_id" id="voucher_jadi_id" required onchange="onSelectVoucherJadi()"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                            <option value="" data-jual="0">Pilih Voucher Jadi</option>
                            @foreach ($voucherJadis as $vj)
                                <option value="{{ $vj->id }}" data-jual="{{ $vj->harga_jual_aktif }}">
                                    {{ $vj->nama_produk }} ({{ $vj->stok_cabang }} pcs)
                                </option>
                            @endforeach
                        </select>

                        <input type="text" name="nama_voucher_jadi_baru" id="nama_voucher_jadi_baru"
                            placeholder="Nama produk baru"
                            class="hidden w-full bg-white border border-[#1d62fb] rounded-lg px-3 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none">
                    </div>
                </div>

                {{-- Qty, Modal Server, Harga Jual --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div class="col-span-2 sm:col-span-1">
                        <label for="qty" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Qty
                        </label>
                        <input type="number" name="qty" id="qty" value="1" min="1" max="500"
                            required oninput="hitungKalkulasi()"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-base sm:text-sm font-semibold text-slate-900 tabular-nums focus:outline-none focus:border-[#1d62fb]">
                    </div>

                    <div>
                        <label for="modal_server_satuan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Modal Server
                        </label>
                        <input type="text" name="modal_server_satuan" id="modal_server_satuan" inputmode="numeric"
                            required oninput="formatCurrencyField(this); hitungKalkulasi()" placeholder="0"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-base sm:text-sm font-semibold text-slate-900 tabular-nums focus:outline-none focus:border-[#1d62fb]">
                    </div>

                    <div>
                        <label for="harga_jual_satuan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Harga Jual
                        </label>
                        <input type="text" name="harga_jual_satuan" id="harga_jual_satuan" inputmode="numeric"
                            oninput="formatCurrencyField(this); hitungKalkulasi()" placeholder="0"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-base sm:text-sm font-semibold text-emerald-700 tabular-nums focus:outline-none focus:border-emerald-600">
                    </div>
                </div>

                {{-- Peringatan Saldo / Stok Kurang --}}
                <div id="warning-kalkulasi"
                    class="hidden bg-rose-50 border border-rose-200 text-rose-700 px-3 py-2 rounded-lg text-xs font-medium">
                </div>

                {{-- Tujuan Setelah Inject --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Tujuan
                    </label>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" data-sub="simpan_stok" onclick="setSubMetode('simpan_stok')"
                            class="touch-manipulation btn-sub py-2 px-2 rounded-lg border border-[#1d62fb] bg-blue-50 text-[#1d62fb] text-xs font-semibold">
                            Simpan Stok
                        </button>
                        <button type="button" data-sub="langsung_lunas" onclick="setSubMetode('langsung_lunas')"
                            class="touch-manipulation btn-sub py-2 px-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-medium hover:bg-slate-50">
                            Langsung Lunas
                        </button>
                        <button type="button" data-sub="masuk_keranjang" onclick="setSubMetode('masuk_keranjang')"
                            class="touch-manipulation btn-sub py-2 px-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-medium hover:bg-slate-50">
                            Keranjang
                        </button>
                    </div>
                </div>

                {{-- Uang Diterima (Khusus Langsung Lunas) --}}
                <div id="wrapper-bayar-pelanggan" class="hidden">
                    <label for="bayar_pelanggan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Uang Diterima <span class="font-normal text-slate-400">(kosongkan jika uang pas)</span>
                    </label>
                    <input type="text" name="bayar_pelanggan" id="bayar_pelanggan" inputmode="numeric"
                        oninput="formatCurrencyField(this)" placeholder="Kosong = Uang Pas"
                        class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-base sm:text-sm font-semibold text-slate-900 tabular-nums focus:outline-none focus:border-emerald-600">
                </div>

                {{-- Catatan --}}
                <div>
                    <input type="text" name="keterangan" placeholder="Catatan (opsional)"
                        class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-base sm:text-sm text-slate-800 focus:outline-none focus:border-[#1d62fb]">
                </div>

                <button type="submit" id="btnSubmitInject"
                    class="touch-manipulation w-full bg-[#1d62fb] hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm py-3 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed">
                    Proses Inject
                </button>
            </form>

            {{-- RINGKASAN RINCIAN HPP & SALDO --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 space-y-4 h-fit">
                <div class="space-y-2 text-xs sm:text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Voucher Kosongan / pcs</span>
                        <span class="font-semibold text-slate-800 tabular-nums" id="info-hpp-kosongan">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Modal Server / pcs</span>
                        <span class="font-semibold text-slate-800 tabular-nums" id="info-modal-server">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-slate-200">
                        <span class="font-semibold text-slate-900">Total HPP / pcs</span>
                        <span class="font-bold text-slate-900 text-sm sm:text-base tabular-nums" id="info-hpp-jadi">Rp
                            0</span>
                    </div>
                </div>

                <div class="space-y-2 text-xs sm:text-sm pt-3 border-t border-slate-100">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Total Potong Server</span>
                        <span class="font-semibold text-rose-600 tabular-nums" id="info-total-potong">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Estimasi Laba / pcs</span>
                        <span class="font-semibold text-emerald-700 tabular-nums" id="info-estimasi-laba">Rp 0</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 space-y-2">
                    <p class="text-xs font-semibold text-slate-500">Saldo Server</p>
                    <div class="space-y-1.5">
                        @forelse ($serverBanks as $sb)
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-600 truncate pr-2">{{ $sb->nama_bank }}</span>
                                <span class="font-semibold text-slate-900 shrink-0 tabular-nums">
                                    Rp {{ number_format($saldoServerMap[$sb->id] ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada server.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- RIWAYAT HARI INI --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">
                    Riwayat Hari Ini
                </h2>
                <span class="text-xs font-medium text-slate-500 tabular-nums">
                    {{ $riwayats->count() }} transaksi
                </span>
            </div>

            @php
                $hasData = $riwayats->count() > 0;
                $noDesktop = 1;
                $badges = [
                    'simpan_stok' => ['Stok', 'text-[#1d62fb] bg-blue-50'],
                    'langsung_lunas' => ['Lunas', 'text-emerald-700 bg-emerald-50'],
                    'masuk_keranjang' => ['Keranjang', 'text-slate-700 bg-slate-100'],
                ];
            @endphp

            <div class="w-full">
                @if ($hasData)
                    {{-- VIEW MOBILE: List Ringkas Tanpa Kotak Berlapis --}}
                    <div class="block lg:hidden divide-y divide-slate-100">
                        @foreach ($riwayats as $rw)
                            @php
                                [$label, $cls] = $badges[$rw->metode_output] ?? ['-', 'text-slate-600 bg-slate-100'];
                            @endphp
                            <div class="px-4 py-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900 text-sm truncate">
                                            {{ $rw->voucherJadi->nama_produk ?? $rw->keterangan }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                            {{ $rw->created_at->format('H:i') }} · {{ $rw->bank->nama_bank ?? '-' }} ·
                                            {{ $rw->qty }} pcs
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="font-semibold text-sm text-rose-600 tabular-nums">
                                            -Rp {{ number_format($rw->total_modal_server, 0, ',', '.') }}
                                        </p>
                                        <span
                                            class="inline-block mt-0.5 px-2 py-0.5 rounded text-[11px] font-medium {{ $cls }}">
                                            {{ $label }}
                                        </span>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between text-xs text-slate-500 mt-2 pt-1.5 border-t border-slate-100 tabular-nums">
                                    <span>HPP: <strong class="font-semibold text-slate-800">Rp
                                            {{ number_format($rw->hpp_jadi_satuan, 0, ',', '.') }}</strong>/pcs</span>
                                    <span>{{ number_format($rw->hpp_kosongan, 0, ',', '.') }} +
                                        {{ number_format($rw->modal_server_satuan, 0, ',', '.') }}</span>
                                </div>

                                @if ($rw->keterangan)
                                    <p class="mt-1.5 text-xs text-slate-500 truncate">
                                        Catatan: {{ $rw->keterangan }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    {{-- VIEW DESKTOP: Tabel --}}
                    <div class="hidden lg:block overflow-x-auto w-full">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                                    <th class="px-4 py-3 w-12 text-center">No</th>
                                    <th class="px-4 py-3">Waktu</th>
                                    <th class="px-4 py-3">Produk</th>
                                    <th class="px-4 py-3">Server</th>
                                    <th class="px-4 py-3 text-center">Qty</th>
                                    <th class="px-4 py-3 text-right">Potong Server</th>
                                    <th class="px-4 py-3 text-right">Rincian HPP</th>
                                    <th class="px-4 py-3 text-right">HPP / pcs</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                    <th class="px-4 py-3">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @foreach ($riwayats as $rw)
                                    @php
                                        [$label, $cls] = $badges[$rw->metode_output] ?? [
                                            '-',
                                            'text-slate-600 bg-slate-100',
                                        ];
                                    @endphp
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-3 text-center text-slate-400 tabular-nums">
                                            {{ $noDesktop++ }}
                                        </td>
                                        <td class="px-4 py-3 text-slate-600 tabular-nums">
                                            {{ $rw->created_at->format('H:i') }}
                                        </td>
                                        <td class="px-4 py-3 font-semibold text-slate-900">
                                            {{ $rw->voucherJadi->nama_produk ?? $rw->keterangan }}
                                        </td>
                                        <td class="px-4 py-3 text-slate-700">
                                            {{ $rw->bank->nama_bank ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-center font-medium text-slate-800 tabular-nums">
                                            {{ $rw->qty }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-rose-600 tabular-nums">
                                            Rp {{ number_format($rw->total_modal_server, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-xs text-slate-500 tabular-nums">
                                            Rp {{ number_format($rw->hpp_kosongan, 0, ',', '.') }} + Rp
                                            {{ number_format($rw->modal_server_satuan, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums">
                                            Rp {{ number_format($rw->hpp_jadi_satuan, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="inline-block px-2 py-0.5 rounded text-xs font-medium {{ $cls }}">
                                                {{ $label }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-slate-500 max-w-[160px] truncate text-xs"
                                            title="{{ $rw->keterangan }}">
                                            {{ $rw->keterangan ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="py-12 flex flex-col items-center justify-center text-slate-500">
                        <p class="text-sm font-semibold text-slate-700">Belum ada riwayat inject hari ini</p>
                        <p class="text-xs text-slate-400 mt-1">
                            Transaksi inject yang diproses akan muncul di sini.
                        </p>
                    </div>
                @endif
            </div>
        </div>

    </section>

    {{-- Smart Scroll Button (Mobile) --}}
    @if ($hasData)
        <button id="smartScrollBtn" type="button"
            class="touch-manipulation lg:hidden fixed bottom-20 right-4 z-30 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-700 w-10 h-10 rounded-full border border-slate-300 shadow-sm flex items-center justify-center">
            <svg id="scrollIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </button>
    @endif

    <script>
        const fmtRp = (n) => 'Rp ' + Math.round(n || 0).toLocaleString('id-ID');
        const parseNum = (val) => parseInt((val || '').toString().replace(/\D/g, '')) || 0;
        let isVoucherBaru = false;

        function formatCurrencyField(el) {
            const raw = el.value.replace(/\D/g, '');
            el.value = raw ? parseInt(raw).toLocaleString('id-ID') : '';
        }

        function toggleVoucherBaru() {
            isVoucherBaru = !isVoucherBaru;
            const selJadi = document.getElementById('voucher_jadi_id');
            const inpBaru = document.getElementById('nama_voucher_jadi_baru');
            const inpJual = document.getElementById('harga_jual_satuan');
            const btnToggle = document.getElementById('btnToggleVoucherBaru');

            if (isVoucherBaru) {
                selJadi.classList.add('hidden');
                selJadi.required = false;
                selJadi.value = '';

                inpBaru.classList.remove('hidden');
                inpBaru.required = true;
                inpBaru.focus();

                inpJual.required = true;
                btnToggle.textContent = 'Pilih Daftar';
            } else {
                inpBaru.classList.add('hidden');
                inpBaru.required = false;
                inpBaru.value = '';

                selJadi.classList.remove('hidden');
                selJadi.required = true;

                inpJual.required = false;
                btnToggle.textContent = '+ Buat Baru';
            }
        }

        function setSubMetode(sub) {
            document.getElementById('metode_output').value = sub;

            document.querySelectorAll('.btn-sub').forEach(btn => {
                const isSelected = btn.getAttribute('data-sub') === sub;
                btn.className = isSelected ?
                    'touch-manipulation btn-sub py-2 px-2 rounded-lg border border-[#1d62fb] bg-blue-50 text-[#1d62fb] text-xs font-semibold' :
                    'touch-manipulation btn-sub py-2 px-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-medium hover:bg-slate-50';
            });

            document.getElementById('wrapper-bayar-pelanggan').classList.toggle('hidden', sub !== 'langsung_lunas');
        }

        function onSelectVoucherJadi() {
            const sel = document.getElementById('voucher_jadi_id');
            const opt = sel.options[sel.selectedIndex];
            const hargaJual = parseFloat(opt?.getAttribute('data-jual')) || 0;

            if (hargaJual > 0) {
                document.getElementById('harga_jual_satuan').value = Math.round(hargaJual).toLocaleString('id-ID');
            }
            hitungKalkulasi();
        }

        function hitungKalkulasi() {
            const bankSel = document.getElementById('bank_id');
            const bankOpt = bankSel.options[bankSel.selectedIndex];
            const saldoServer = parseFloat(bankOpt?.getAttribute('data-saldo')) || 0;

            const vkSel = document.getElementById('voucher_kosongan_id');
            const vkOpt = vkSel.options[vkSel.selectedIndex];
            const hppKosongan = parseFloat(vkOpt?.getAttribute('data-hpp')) || 0;
            const stokKosongan = parseInt(vkOpt?.getAttribute('data-stok')) || 0;

            const qty = Math.max(1, parseInt(document.getElementById('qty').value) || 1);
            const modalServer = parseNum(document.getElementById('modal_server_satuan').value);
            const hargaJual = parseNum(document.getElementById('harga_jual_satuan').value);

            const hppJadi = hppKosongan + modalServer;
            const totalPotong = modalServer * qty;
            const estimasiLaba = hargaJual > 0 ? (hargaJual - hppJadi) : 0;

            document.getElementById('info-hpp-kosongan').textContent = fmtRp(hppKosongan);
            document.getElementById('info-modal-server').textContent = fmtRp(modalServer);
            document.getElementById('info-hpp-jadi').textContent = fmtRp(hppJadi);
            document.getElementById('info-total-potong').textContent = fmtRp(totalPotong);

            const sisaInfo = document.getElementById('info-sisa-server');
            if (bankSel.value) {
                const sisaSetelah = saldoServer - totalPotong;
                sisaInfo.textContent = 'Sisa saldo: ' + fmtRp(sisaSetelah);
                sisaInfo.className = sisaSetelah < 0 ?
                    'text-xs font-semibold text-rose-600 tabular-nums' :
                    'text-xs font-medium text-slate-500 tabular-nums';
            } else {
                sisaInfo.textContent = '';
            }

            const labaEl = document.getElementById('info-estimasi-laba');
            labaEl.textContent = fmtRp(estimasiLaba);
            labaEl.className = estimasiLaba < 0 ?
                'font-semibold text-rose-600 tabular-nums' :
                'font-semibold text-emerald-700 tabular-nums';

            const warnEl = document.getElementById('warning-kalkulasi');
            const warnings = [];
            if (bankSel.value && totalPotong > saldoServer) {
                warnings.push('Saldo server tidak cukup untuk memotong ' + fmtRp(totalPotong) + '.');
            }
            if (vkSel.value && qty > stokKosongan) {
                warnings.push('Qty melebihi stok voucher kosongan (' + stokKosongan + ' pcs).');
            }

            if (warnings.length > 0) {
                warnEl.textContent = warnings.join(' ');
                warnEl.classList.remove('hidden');
            } else {
                warnEl.classList.add('hidden');
                warnEl.textContent = '';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            hitungKalkulasi();

            document.querySelectorAll('a[data-nav-link]').forEach(link => {
                const prefetch = () => {
                    if (link.dataset.prefetched) return;
                    link.dataset.prefetched = '1';
                    const l = document.createElement('link');
                    l.rel = 'prefetch';
                    l.href = link.href;
                    document.head.appendChild(l);
                };
                link.addEventListener('touchstart', prefetch, {
                    passive: true
                });
                link.addEventListener('mouseenter', prefetch, {
                    passive: true
                });
            });

            const scrollBtn = document.getElementById('smartScrollBtn');
            const scrollIcon = document.getElementById('scrollIcon');
            if (scrollBtn && scrollIcon) {
                let isPointingDown = true;
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 300) {
                        scrollIcon.style.transform = 'rotate(180deg)';
                        isPointingDown = false;
                    } else {
                        scrollIcon.style.transform = 'rotate(0deg)';
                        isPointingDown = true;
                    }
                }, {
                    passive: true
                });
                scrollBtn.addEventListener('click', () => {
                    window.scrollTo({
                        top: isPointingDown ? document.body.scrollHeight : 0,
                        behavior: 'smooth'
                    });
                });
            }
        });

        document.getElementById('formInject').addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmitInject');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
        });
    </script>
@endsection
