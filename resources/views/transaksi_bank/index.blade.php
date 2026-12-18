@extends('layouts.app')

@section('title', 'Transaksi Bank')

@section('container')
    @php
        $userAuth = Auth::user();
        $tenant = $userAuth?->tenant;

        $limitHarian = $tenant?->getLimitTransaksiHarian();
        $sisaTransaksi = $tenant ? $tenant->sisa_transaksi : 'Unlimited';
        $isUnlimited = is_null($limitHarian);
        $terpakaiHariIni = $isUnlimited ? 0 : max(0, $limitHarian - (int) $sisaTransaksi);
        $canAddTransaksi = $tenant ? $tenant->canAddTransaction() : true;
        $namaPaket = $tenant?->plan?->nama_paket ?? 'Paket Anda';

        $kasDanBank = $banks->filter(fn($b) => is_null($b->tenant_id) || ($b->kategori ?? 'bank') === 'bank');
        $ewallets = $banks->filter(fn($b) => !is_null($b->tenant_id) && $b->kategori === 'ewallet');
        $serverPulsas = $banks->filter(fn($b) => !is_null($b->tenant_id) && $b->kategori === 'server_pulsa');

        $bankGroups = [
            'Kas & Bank' => $kasDanBank,
            'E-Wallet' => $ewallets,
            'Server Pulsa' => $serverPulsas,
        ];

        $usersForFilter = $users
            ->map(
                fn($u) => [
                    'id' => $u->id,
                    'name' => $u->name,
                    'cabang_id' => $u->cabang_id,
                ],
            )
            ->values();
    @endphp

    <div class="w-full max-w-full overflow-x-hidden space-y-4 sm:space-y-5 pb-12 mt-3 sm:mt-5">

        {{-- Banner Peringatan Hanya Saat Kuota Harian Habis --}}
        @if (!$isUnlimited && !$canAddTransaksi)
            <div
                class="bg-rose-50 border border-rose-200 text-rose-800 px-4 sm:px-5 py-3 sm:py-3.5 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start sm:items-center gap-2.5">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-rose-600 shrink-0 mt-0.5 sm:mt-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <p class="text-xs sm:text-sm font-medium leading-relaxed">
                        Kuota transaksi harian <strong>{{ $namaPaket }}</strong> sudah habis
                        (<strong>{{ $terpakaiHariIni }}/{{ $limitHarian }}</strong> transaksi hari ini).
                    </p>
                </div>
                <a href="{{ route('upgrade') }}"
                    class="inline-flex items-center justify-center w-full sm:w-auto bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-xl transition-colors active:scale-95 shrink-0">
                    Upgrade Paket
                </a>
            </div>
        @endif

        {{-- Header & Tombol Aksi --}}
        <div
            class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-4 sm:p-6 rounded-2xl border border-slate-200">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 w-full">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-lg sm:text-2xl font-bold text-slate-800 tracking-tight flex items-center gap-2.5">
                            Transaksi Saldo
                        </h1>

                        @if ($isUnlimited)
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                Unlimited Transaksi
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $sisaTransaksi > 0 ? 'bg-slate-100 text-slate-700 border-slate-200' : 'bg-rose-50 text-rose-700 border-rose-200' }} border tabular-nums">
                                Sisa {{ $sisaTransaksi }}/{{ $limitHarian }} Hari Ini
                            </span>
                        @endif
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium hidden sm:block">
                        Kelola penambahan modal, pengeluaran operasional, dan oper saldo antar akun atau cabang.
                    </p>
                </div>

                <div class="grid grid-cols-3 sm:flex sm:flex-nowrap gap-2 sm:gap-3 w-full sm:w-auto">
                    <button type="button" onclick="openModal('penambahan')"
                        class="flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-2 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm transition-colors active:scale-95"
                        title="Tambah Saldo">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        <span>Tambah</span>
                    </button>
                    <button type="button" onclick="openModal('pengeluaran')"
                        class="flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 bg-rose-600 hover:bg-rose-700 text-white font-semibold px-2 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm transition-colors active:scale-95"
                        title="Pengeluaran Operasional">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 12H6" />
                        </svg>
                        <span>Pengeluaran</span>
                    </button>
                    <button type="button" onclick="openTransferModal()"
                        class="flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-2 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm transition-colors active:scale-95"
                        title="Oper Saldo Antar Akun / Cabang">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        <span>Oper</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Alerts Inline (Ringan tanpa popup duplikat) --}}
        @if (session('success'))
            <div
                class="flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 sm:px-5 py-3 rounded-2xl">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-xs sm:text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()"
                    class="text-emerald-600 hover:text-emerald-800 p-1 rounded-lg shrink-0" aria-label="Tutup">
                    &times;
                </button>
            </div>
        @endif

        @if (session('warning'))
            <div
                class="flex items-center justify-between gap-3 bg-amber-50 border border-amber-200 text-amber-800 px-4 sm:px-5 py-3 rounded-2xl">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0 text-amber-600" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <span class="text-xs sm:text-sm font-medium">{{ session('warning') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()"
                    class="text-amber-600 hover:text-amber-800 p-1 rounded-lg shrink-0" aria-label="Tutup">
                    &times;
                </button>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center justify-between gap-3 bg-rose-50 border border-rose-200 text-rose-800 px-4 sm:px-5 py-3 rounded-2xl">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0 text-rose-600" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-xs sm:text-sm font-bold">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()"
                    class="text-rose-600 hover:text-rose-800 p-1 rounded-lg shrink-0" aria-label="Tutup">
                    &times;
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 sm:px-5 py-3 rounded-2xl text-xs sm:text-sm">
                <div class="flex items-center justify-between mb-1.5 font-bold text-rose-700">
                    <span>Terdapat Kesalahan:</span>
                    <button type="button" onclick="this.parentElement.parentElement.remove()"
                        class="text-rose-600 hover:text-rose-800 p-1 rounded-lg">&times;</button>
                </div>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Filter Box --}}
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <button type="button" onclick="toggleFilter()"
                class="w-full flex md:hidden items-center justify-between p-4 bg-slate-50/50 text-slate-700 hover:bg-slate-100 transition-colors">
                <span class="font-bold text-xs sm:text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Pencarian &amp; Filter Data
                </span>
                <svg id="filterIcon" class="w-4 h-4 transform transition-transform duration-150" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div id="filterBody" class="hidden md:block p-4 sm:p-5 border-t border-slate-100 md:border-t-0">
                <form method="GET" action="{{ route('trx-bank.index') }}"
                    class="flex flex-col md:flex-row flex-wrap gap-3 sm:gap-4 items-end">
                    <div class="w-full sm:w-auto flex-1 min-w-[150px]">
                        <label for="tanggal"
                            class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal"
                            value="{{ request('tanggal', now()->toDateString()) }}"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none">
                    </div>
                    <div class="w-full sm:w-auto flex-1 min-w-[150px]">
                        <label for="cabang_id"
                            class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">Cabang</label>
                        <select name="cabang_id" id="cabang_id"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none">
                            <option value="">-- Semua Cabang --</option>
                            @foreach ($cabangs as $cabang)
                                <option value="{{ $cabang->id }}" {{ $cabang_id == $cabang->id ? 'selected' : '' }}>
                                    {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-full sm:w-auto flex-1 min-w-[150px]">
                        <label for="user_id"
                            class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">Akun</label>
                        <select name="user_id" id="user_id"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none">
                            <option value="">-- Semua Akun --</option>
                        </select>
                    </div>
                    <div class="w-full md:w-auto">
                        <button type="submit"
                            class="w-full md:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition-colors active:scale-95">
                            Filter Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Data Bank --}}
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr class="text-[10px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="px-4 sm:px-6 py-3 sm:py-4 w-12 sm:w-16 text-center hidden sm:table-cell">#</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4">Nama Akun / Bank / Kas</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-center hidden sm:table-cell">Status</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-right">Saldo Saat Ini</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                        @forelse ($banks as $bank)
                            @php
                                $nilaiSaldo = $saldoTotal[strtolower($bank->nama_bank)] ?? 0;
                                $isActiveBank = ($statusBank[$bank->id] ?? 'Disable') === 'Active';
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td
                                    class="px-4 sm:px-6 py-3 sm:py-4 text-center text-slate-500 font-medium hidden sm:table-cell">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-4 sm:px-6 py-3 sm:py-4">
                                    <div class="flex items-center gap-2.5 sm:gap-3">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs sm:text-sm border border-blue-100 shrink-0">
                                            {{ substr($bank->nama_bank, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-1.5">
                                                <span class="font-bold text-slate-800">{{ $bank->nama_bank }}</span>
                                                @if (!is_null($bank->tenant_id))
                                                    @if ($bank->kategori === 'ewallet')
                                                        <span
                                                            class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-purple-50 text-purple-700 border border-purple-200">E-Wallet</span>
                                                    @elseif ($bank->kategori === 'server_pulsa')
                                                        <span
                                                            class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Server
                                                            Pulsa</span>
                                                    @endif
                                                @endif
                                            </div>

                                            <div class="sm:hidden mt-0.5">
                                                <span
                                                    class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider {{ $isActiveBank ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }} border">
                                                    {{ $isActiveBank ? 'Active' : 'Disable' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-center hidden sm:table-cell">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] sm:text-[11px] font-bold uppercase tracking-wide {{ $isActiveBank ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }} border">
                                        {{ $isActiveBank ? 'Active' : 'Disable' }}
                                    </span>
                                </td>

                                <td
                                    class="px-4 sm:px-6 py-3 sm:py-4 text-right font-extrabold text-sm sm:text-base tabular-nums {{ $nilaiSaldo < 0 ? 'text-rose-600' : 'text-slate-800' }}">
                                    Rp {{ number_format($nilaiSaldo, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-12 text-slate-400 text-xs sm:text-sm">Belum ada
                                    data bank tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Template opsi akun bank (dirender 1x untuk hemat ukuran DOM) --}}
    <template id="bank-options-template">
        <option value="">-- Pilih Akun --</option>
        @foreach ($bankGroups as $groupLabel => $groupItems)
            @if ($groupItems->isNotEmpty())
                <optgroup label="{{ $groupLabel }}">
                    @foreach ($groupItems as $bank)
                        <option value="{{ $bank->id }}">{{ $bank->nama_bank }}</option>
                    @endforeach
                </optgroup>
            @endif
        @endforeach
    </template>

    {{-- MODAL TAMBAH / PENGELUARAN OPERASIONAL --}}
    <div id="modalTambahSaldo"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 sm:p-0">
        <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl w-full max-w-md overflow-hidden my-auto">
            <div
                class="flex justify-between items-center px-5 py-4 sm:px-6 sm:py-5 border-b border-slate-100 bg-slate-50/50">
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-800" id="modalTambahSaldoTitle">Tambah Saldo</h3>
                    @if (!$isUnlimited)
                        <p class="text-[11px] font-semibold text-slate-500">
                            Sisa kuota hari ini: <span class="text-blue-600 font-bold">{{ $sisaTransaksi }}</span> dari
                            {{ $limitHarian }} transaksi
                        </p>
                    @endif
                </div>
                <button type="button" onclick="document.getElementById('modalTambahSaldo').classList.add('hidden')"
                    class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 text-slate-400 hover:bg-slate-200 hover:text-rose-600 transition-colors">
                    &times;
                </button>
            </div>
            <form action="{{ route('trx-bank.store') }}" method="POST" id="formTambahSaldo"
                class="p-5 sm:p-6 space-y-4" onsubmit="return confirmSubmit()">
                @csrf
                <input type="hidden" name="jenis_transaksi" id="jenis_transaksi" value="penambahan">
                <input type="hidden" name="cabang_id" id="modal_cabang_id_hidden">

                <div>
                    <label
                        class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">User
                        dan Cabang</label>
                    <select name="user_id" id="modal_user_id" required
                        class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none">
                        <option value="">-- Pilih User --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" data-cabang-id="{{ $user->cabang_id }}">
                                {{ $user->name }} ({{ $user->cabang->nama_cabang ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label
                        class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih
                        Akun / Bank / Kas</label>
                    <select id="modal_bank_id" name="bank_id" required data-bank-select
                        class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none"></select>
                </div>

                {{-- Kategori Pengeluaran Operasional --}}
                <div id="kategoriPengeluaranBox" class="hidden">
                    <label class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                        Kategori Pengeluaran Operasional <span class="text-rose-500">*</span>
                    </label>
                    <select name="akun_pengeluaran_id" id="modal_akun_pengeluaran_id"
                        class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none">
                        <option value="">-- Pilih Kategori Biaya --</option>
                        @foreach ($akunPengeluaran as $akun)
                            <option value="{{ $akun->id }}">{{ $akun->nama_akun }}</option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-slate-500 mt-1.5 font-medium">
                        Untuk pindah saldo antar bank, kas, atau cabang, gunakan tombol <strong
                            class="text-blue-600">Oper</strong>.
                    </p>
                    <p class="text-xs text-rose-500 mt-1 font-medium hidden" id="errorAkun">Wajib pilih kategori
                        pengeluaran.</p>
                </div>

                <div>
                    <label
                        class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nominal
                        (Rp)</label>
                    <div class="relative">
                        <span
                            class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center text-slate-400 font-bold text-sm">Rp</span>
                        <input id="nominal_input" type="text" inputmode="numeric" name="nominal" required
                            class="currency-input w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 block pl-12 pr-4 py-2.5 font-bold outline-none"
                            placeholder="0">
                    </div>
                </div>

                <div>
                    <label
                        class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Keterangan
                        <span class="font-normal capitalize text-slate-400">(Opsional)</span></label>
                    <input id="keterangan_input" name="keterangan" type="text"
                        class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none"
                        placeholder="Tulis keterangan...">
                </div>

                <div class="pt-3">
                    <button type="submit" id="btnSimpan"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl text-sm transition-colors active:scale-95 text-center">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL OPER SALDO ANTAR AKUN / CABANG --}}
    <div id="modalTransferSaldo"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 sm:p-0">
        <div
            class="bg-white rounded-2xl sm:rounded-3xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto overscroll-contain">
            <div
                class="flex justify-between items-center px-5 py-4 sm:px-6 sm:py-5 border-b border-slate-100 bg-slate-50 sticky top-0 z-20">
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-800">Oper Saldo Antar Akun / Cabang</h3>
                    @if (!$isUnlimited)
                        <p class="text-[11px] font-semibold text-slate-500">
                            Sisa kuota hari ini: <span class="text-blue-600 font-bold">{{ $sisaTransaksi }}</span> dari
                            {{ $limitHarian }} transaksi
                        </p>
                    @endif
                </div>
                <button type="button" onclick="document.getElementById('modalTransferSaldo').classList.add('hidden')"
                    class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 text-slate-400 hover:bg-slate-200 hover:text-rose-600 transition-colors">
                    &times;
                </button>
            </div>

            <form action="{{ route('trx-bank.transfer') }}" method="POST" id="formTransferSaldo"
                class="p-5 sm:p-6 space-y-4">
                @csrf

                {{-- Sumber --}}
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3.5">
                    <div
                        class="flex items-center gap-2 text-slate-700 font-bold text-xs sm:text-sm border-b border-slate-200 pb-2">
                        <span
                            class="w-5 h-5 rounded flex items-center justify-center text-xs bg-rose-100 text-rose-600">1</span>
                        Data Sumber (Asal Dana)
                    </div>
                    <div>
                        <label
                            class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">User
                            Asal</label>
                        <select name="source_user_id" required
                            class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none">
                            <option value="">-- Pilih User --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}
                                    ({{ $user->cabang->nama_cabang ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label
                                class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Akun
                                Asal</label>
                            <select name="source_bank_id" required data-bank-select
                                class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none"></select>
                        </div>
                        <div>
                            <label
                                class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nominal
                                Keluar</label>
                            <input type="text" inputmode="numeric" name="nominal_keluar" id="nominal_keluar" required
                                class="currency-input w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 font-bold outline-none"
                                placeholder="Rp 0">
                        </div>
                    </div>
                </div>

                {{-- Tujuan --}}
                <div class="p-4 bg-blue-50/50 border border-blue-100 rounded-2xl space-y-3.5">
                    <div
                        class="flex items-center gap-2 text-blue-800 font-bold text-xs sm:text-sm border-b border-blue-200 pb-2">
                        <span
                            class="w-5 h-5 rounded flex items-center justify-center text-xs bg-blue-200 text-blue-700">2</span>
                        Data Tujuan (Penerima Dana)
                    </div>
                    <div>
                        <label
                            class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">User
                            Tujuan</label>
                        <select name="dest_user_id" required
                            class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none">
                            <option value="">-- Pilih User --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}
                                    ({{ $user->cabang->nama_cabang ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label
                                class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Akun
                                Tujuan</label>
                            <select name="dest_bank_id" required data-bank-select
                                class="w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none"></select>
                        </div>
                        <div>
                            <label
                                class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nominal
                                Masuk</label>
                            <input type="text" inputmode="numeric" name="nominal_masuk" id="nominal_masuk"
                                autocomplete="off"
                                class="currency-input w-full bg-white border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 font-bold outline-none"
                                placeholder="Otomatis sama">
                            <p id="infoNominalMasuk" class="text-[10px] text-slate-500 mt-1">
                                Kosongkan agar saldo masuk sama dengan nominal keluar.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Selisih Box --}}
                <div id="selisihBox"
                    class="hidden bg-amber-50 border border-amber-200 text-amber-800 text-xs sm:text-sm rounded-xl px-4 py-2.5 flex justify-between items-center font-medium">
                    <span>Biaya Admin (Masuk Laba Rugi):</span>
                    <span id="selisihValue"
                        class="font-bold text-amber-700 bg-white px-2.5 py-0.5 rounded-md border border-amber-100 tabular-nums">Rp
                        0</span>
                </div>

                <div>
                    <label
                        class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Keterangan
                        Oper <span class="font-normal capitalize text-slate-400">(Opsional)</span></label>
                    <input type="text" name="keterangan"
                        class="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 px-3.5 py-2.5 outline-none"
                        placeholder="Contoh: Deposit Digipos, Tarik modal kas...">
                </div>

                <div class="pt-3 sticky bottom-0 bg-white border-t border-slate-100 sm:border-transparent">
                    <button type="submit" id="btnSimpanTransfer"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl text-sm transition-colors active:scale-95 text-center">
                        Proses Oper Saldo
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT --}}
    <script>
        let masukEditedManually = false;
        const allUsers = @json($usersForFilter);

        function toggleFilter() {
            const fb = document.getElementById('filterBody');
            const fi = document.getElementById('filterIcon');
            if (!fb || !fi) return;

            const isHidden = fb.classList.contains('hidden');
            fb.classList.toggle('hidden', !isHidden);
            fb.classList.toggle('block', isHidden);
            fi.classList.toggle('rotate-180', isHidden);
        }

        function formatCurrencyInput(el) {
            el.addEventListener('input', function() {
                const start = this.selectionStart ?? this.value.length;
                const oldLen = this.value.length;
                const raw = this.value.replace(/\D/g, '');
                const formatted = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
                if (this.value === formatted) return;

                this.value = formatted;
                const nextPos = Math.max(0, Math.min(formatted.length, start + (formatted.length - oldLen)));
                if (typeof this.setSelectionRange === 'function') {
                    this.setSelectionRange(nextPos, nextPos);
                }
            });
        }

        function parseCurrency(v) {
            return parseInt((v || '').replace(/\D/g, ''), 10) || 0;
        }

        function syncModalCabang() {
            const modalUserSelect = document.getElementById('modal_user_id');
            const cabangHidden = document.getElementById('modal_cabang_id_hidden');
            if (!modalUserSelect || !cabangHidden) return;
            const selectedOption = modalUserSelect.options[modalUserSelect.selectedIndex];
            cabangHidden.value = selectedOption ? (selectedOption.getAttribute('data-cabang-id') || '') : '';
        }

        function openModal(type) {
            const modal = document.getElementById('modalTambahSaldo');
            const jenisInput = document.getElementById('jenis_transaksi');
            const title = document.getElementById('modalTambahSaldoTitle');
            const kategoriBox = document.getElementById('kategoriPengeluaranBox');
            const akunSelect = document.getElementById('modal_akun_pengeluaran_id');
            const errorAkun = document.getElementById('errorAkun');

            modal.classList.remove('hidden');
            jenisInput.value = type;
            title.textContent = type === 'penambahan' ? 'Tambah Saldo / Modal' : 'Pengeluaran Operasional';
            syncModalCabang();

            if (type === 'pengeluaran') {
                kategoriBox.classList.remove('hidden');
                akunSelect.setAttribute('required', 'required');
            } else {
                kategoriBox.classList.add('hidden');
                akunSelect.removeAttribute('required');
                akunSelect.value = '';
                errorAkun.classList.add('hidden');
            }
        }

        function openTransferModal() {
            masukEditedManually = false;
            const masukEl = document.getElementById('nominal_masuk');
            const boxEl = document.getElementById('selisihBox');
            const infoEl = document.getElementById('infoNominalMasuk');
            if (masukEl) masukEl.value = '';
            if (boxEl) boxEl.classList.add('hidden');
            if (infoEl) infoEl.textContent = 'Kosongkan agar saldo masuk sama dengan nominal keluar.';
            document.getElementById('modalTransferSaldo').classList.remove('hidden');
        }

        function confirmSubmit() {
            const jenis = document.getElementById('jenis_transaksi').value;
            const akun = document.getElementById('modal_akun_pengeluaran_id');
            const akunNama = akun.options[akun.selectedIndex]?.text || '';
            const nominal = document.getElementById('nominal_input').value;

            if (jenis === 'pengeluaran') {
                return confirm(
                    'Konfirmasi Pengeluaran Operasional\n\n' +
                    `Kategori: ${akunNama}\n` +
                    `Nominal: Rp ${nominal}\n\n` +
                    'Transaksi ini akan memotong saldo dan mengurangi Laba Bersih. Lanjutkan?'
                );
            }
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Salin opsi bank dari 1 template ke semua select akun bank
            const bankTemplate = document.getElementById('bank-options-template');
            if (bankTemplate) {
                document.querySelectorAll('select[data-bank-select]').forEach(sel => {
                    sel.appendChild(bankTemplate.content.cloneNode(true));
                });
            }

            document.querySelectorAll('.currency-input').forEach(i => formatCurrencyInput(i));

            document.getElementById('formTambahSaldo').addEventListener('submit', function(e) {
                const jenis = document.getElementById('jenis_transaksi').value;
                const akun = document.getElementById('modal_akun_pengeluaran_id').value;
                const errorAkun = document.getElementById('errorAkun');

                if (jenis === 'pengeluaran' && !akun) {
                    e.preventDefault();
                    errorAkun.classList.remove('hidden');
                    document.getElementById('modal_akun_pengeluaran_id').focus();
                    return;
                }

                const btn = this.querySelector('button[type="submit"]');
                if (btn.dataset.submitting === 'true') {
                    e.preventDefault();
                    return;
                }
                btn.dataset.submitting = 'true';
                this.querySelectorAll('.currency-input').forEach(i => i.value = i.value.replace(/\D/g, ''));
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
                btn.textContent = 'Menyimpan...';
            });

            const keluar = document.getElementById('nominal_keluar');
            const masuk = document.getElementById('nominal_masuk');
            const box = document.getElementById('selisihBox');
            const value = document.getElementById('selisihValue');
            const infoMasuk = document.getElementById('infoNominalMasuk');

            function updateSelisih() {
                const k = parseCurrency(keluar.value);
                const rawMasuk = masuk.value.trim();
                const m = rawMasuk === '' ? k : parseCurrency(rawMasuk);

                if (infoMasuk) {
                    infoMasuk.textContent = (rawMasuk === '' && k > 0) ?
                        'Akan diproses sama dengan nominal keluar: Rp ' + k.toLocaleString('id-ID') :
                        'Kosongkan agar saldo masuk sama dengan nominal keluar.';
                }

                if (k > 0 && m > 0 && k > m) {
                    box.classList.remove('hidden');
                    value.textContent = 'Rp ' + (k - m).toLocaleString('id-ID');
                } else {
                    box.classList.add('hidden');
                }
            }

            document.getElementById('formTransferSaldo').addEventListener('submit', function(e) {
                const k = parseCurrency(keluar.value);
                const rawMasuk = masuk.value.trim();
                const m = rawMasuk === '' ? k : parseCurrency(rawMasuk);

                if (k <= 0) {
                    e.preventDefault();
                    alert('Nominal keluar harus lebih besar dari 0.');
                    keluar.focus();
                    return;
                }

                if (m > k) {
                    e.preventDefault();
                    alert('Nominal masuk tidak boleh lebih besar dari nominal keluar.');
                    masuk.focus();
                    return;
                }

                const btn = this.querySelector('button[type="submit"]');
                if (btn.dataset.submitting === 'true') {
                    e.preventDefault();
                    return;
                }
                btn.dataset.submitting = 'true';

                keluar.value = String(k);
                masuk.value = String(m);

                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
                btn.textContent = 'Memproses...';
            });

            const cabangSelect = document.getElementById('cabang_id');
            const userSelect = document.getElementById('user_id');
            const selectedUserId = "{{ request('user_id') }}";

            function populateFilterUsers(cabangId, currentUserId = null) {
                userSelect.innerHTML = '<option value="">-- Semua Akun --</option>';

                const filtered = cabangId ?
                    allUsers.filter(u => String(u.cabang_id) === String(cabangId)) :
                    allUsers;

                const fragment = document.createDocumentFragment();
                filtered.forEach(u => {
                    const option = document.createElement('option');
                    option.value = u.id;
                    option.textContent = u.name;
                    if (currentUserId && String(u.id) === String(currentUserId)) {
                        option.selected = true;
                    }
                    fragment.appendChild(option);
                });
                userSelect.appendChild(fragment);
            }

            populateFilterUsers(cabangSelect.value, selectedUserId);
            cabangSelect.addEventListener('change', function() {
                populateFilterUsers(this.value);
            });

            const modalUserSelect = document.getElementById('modal_user_id');
            modalUserSelect.addEventListener('change', syncModalCabang);
            syncModalCabang();

            keluar.addEventListener('input', function() {
                if (!masukEditedManually) {
                    masuk.value = this.value;
                }
                updateSelisih();
            });

            masuk.addEventListener('input', function() {
                masukEditedManually = true;
                updateSelisih();
            });
        });
    </script>
@endsection
