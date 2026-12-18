@extends('layouts.app')

@section('title', 'Rekapitulasi Bisnis')

@section('container')
    @php
        try {
            $tanggalParsed = \Carbon\Carbon::parse($tanggal ?? now()->toDateString());
        } catch (\Exception $e) {
            $tanggalParsed = now();
        }
        $tanggalFormatted = $tanggalParsed->locale('id')->translatedFormat('d F Y');
        $tanggalInput = request('tanggal', $tanggalParsed->toDateString());

        $profit = ($totalOmzet ?? 0) - ($totalPengeluaran ?? 0);
        $totalNonKas = ($totalTransfer ?? 0) + ($totalTarikTunai ?? 0) + ($totalNumpang ?? 0);
        $rataOmzet = $totalNonKas > 0 ? ($totalOmzet ?? 0) / $totalNonKas : 0;

        $stokMenipis = (int) ($stokMenipisCount ?? 0);
        $returPending = (int) ($returPendingCount ?? 0);
    @endphp

    <div class="w-full max-w-full overflow-x-hidden space-y-5 sm:space-y-6 pb-12 mt-3 sm:mt-5">

        {{-- Header & Tombol Export --}}
        <div
            class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 shadow-sm">

            <div class="flex items-start sm:items-center gap-3.5 sm:gap-4">
                <div
                    class="w-11 h-11 sm:w-12 sm:h-12 bg-slate-900 text-white rounded-xl sm:rounded-2xl flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                            Rekapitulasi Bisnis
                        </h1>
                        <span
                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] sm:text-xs font-bold bg-slate-100 text-slate-800 border border-slate-200">
                            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $tanggalFormatted }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                        Ringkasan kinerja omzet, arus kas, cabang, dan petugas harian.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:flex sm:flex-nowrap items-center gap-2.5 w-full md:w-auto shrink-0">
                <a href="{{ route('rekap.pdf', request()->only(['tanggal', 'cabang_id'])) }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs sm:text-sm shadow-sm transition-all active:scale-95">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    Export PDF
                </a>
                <a href="{{ route('rekap.excel', request()->only(['tanggal', 'cabang_id'])) }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs sm:text-sm shadow-sm transition-all active:scale-95">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

        {{-- Filter Box --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <button type="button" id="filterToggleBtn" aria-expanded="false" onclick="toggleFilter()"
                class="w-full flex md:hidden items-center justify-between p-4 bg-slate-50/80 text-slate-800 hover:bg-slate-100 transition-colors">
                <span class="font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter Tanggal & Cabang
                </span>
                <svg id="filterIcon" class="w-4 h-4 text-slate-500 transform transition-transform duration-200"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="filterBody" class="hidden md:block p-4 sm:p-5 border-t border-slate-200 md:border-t-0">
                <form method="GET" class="flex flex-col md:flex-row flex-wrap gap-3 sm:gap-4 items-end">
                    <div class="w-full sm:w-auto flex-1 min-w-[200px]">
                        <label for="tanggal"
                            class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Tanggal Laporan
                        </label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ $tanggalInput }}"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-900 font-semibold text-sm rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 p-2.5 transition-colors outline-none appearance-none">
                    </div>

                    <div class="w-full sm:w-auto flex-1 min-w-[200px]">
                        <label for="cabang_id"
                            class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Pilih Cabang
                        </label>
                        <select id="cabang_id" name="cabang_id"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-900 font-semibold text-sm rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 p-2.5 transition-colors outline-none">
                            <option value="semua"
                                {{ !request('cabang_id') || request('cabang_id') === 'semua' ? 'selected' : '' }}>
                                Semua Cabang
                            </option>
                            @foreach ($cabangs ?? [] as $cabang)
                                <option value="{{ $cabang->id }}"
                                    {{ (string) request('cabang_id') === (string) $cabang->id ? 'selected' : '' }}>
                                    {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-full md:w-auto mt-1 md:mt-0">
                        <button type="submit"
                            class="w-full md:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm shadow-sm transition-all outline-none active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Tampilkan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- 5 Card Ringkasan Utama --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">

            {{-- Laba Kotor --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <p class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-slate-500">Laba Kotor</p>
                    <div
                        class="w-8 h-8 sm:w-9 sm:h-9 bg-blue-50 rounded-xl flex items-center justify-center border border-blue-100 text-blue-600 shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xl sm:text-2xl font-black text-slate-950 tracking-tight tabular-nums truncate">
                        Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1 font-medium">Omzet transaksi operasional</p>
                </div>
            </div>

            {{-- Biaya Operasional --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <p class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-slate-500">Biaya Ops</p>
                    <div
                        class="w-8 h-8 sm:w-9 sm:h-9 bg-rose-50 rounded-xl flex items-center justify-center border border-rose-100 text-rose-600 shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xl sm:text-2xl font-black text-rose-600 tracking-tight tabular-nums truncate">
                        Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1 font-medium">Listrik, PDAM, Internet</p>
                </div>
            </div>

            {{-- Profit Bersih --}}
            <div
                class="bg-white rounded-2xl border {{ $profit >= 0 ? 'border-emerald-200' : 'border-rose-200' }} shadow-sm p-4 sm:p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <p class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-slate-500">Profit Bersih</p>
                    <div
                        class="w-8 h-8 sm:w-9 sm:h-9 {{ $profit >= 0 ? 'bg-emerald-50 border-emerald-100 text-emerald-600' : 'bg-rose-50 border-rose-100 text-rose-600' }} rounded-xl flex items-center justify-center border shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p
                        class="text-xl sm:text-2xl font-black {{ $profit >= 0 ? 'text-emerald-600' : 'text-rose-600' }} tracking-tight tabular-nums truncate">
                        {{ $profit >= 0 ? '' : '-' }}Rp {{ number_format(abs($profit), 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1 font-medium">Laba Kotor - Biaya Ops</p>
                </div>
            </div>

            {{-- Rata Omzet / Transaksi --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <p class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-slate-500">Rata / Trx</p>
                    <div
                        class="w-8 h-8 sm:w-9 sm:h-9 bg-indigo-50 rounded-xl flex items-center justify-center border border-indigo-100 text-indigo-600 shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xl sm:text-2xl font-black text-slate-950 tracking-tight tabular-nums truncate">
                        Rp {{ number_format($rataOmzet, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1 font-medium">Omzet / Total Transaksi</p>
                </div>
            </div>

            {{-- Saldo Kas --}}
            <div
                class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col justify-between sm:col-span-2 lg:col-span-1">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <p class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-slate-500">Saldo Kas</p>
                    <div
                        class="w-8 h-8 sm:w-9 sm:h-9 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-200 text-slate-800 shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xl sm:text-2xl font-black text-slate-950 tracking-tight tabular-nums truncate">
                        Rp {{ number_format($totalSaldoKas ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1 font-medium tabular-nums">
                        <span class="text-emerald-600 font-bold">+{{ number_format($totalPenambahanKas ?? 0) }}</span> in,
                        <span class="text-rose-600 font-bold">-{{ number_format($totalPenguranganKas ?? 0) }}</span> out
                    </p>
                </div>
            </div>
        </div>

        {{-- 3 Card POS, Stok & Retur --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
            <a href="{{ route('admin.pos.laporan') }}"
                class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 text-center hover:border-slate-300 hover:shadow-md transition-all">
                <p class="text-[11px] sm:text-xs font-extrabold text-slate-500 uppercase tracking-wider">Transaksi POS</p>
                <p class="text-xl sm:text-2xl font-black text-slate-950 tabular-nums mt-1.5">
                    {{ number_format($totalPos ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-xs font-bold text-slate-700 tabular-nums mt-1">
                    Rp {{ number_format($totalPosNominal ?? 0, 0, ',', '.') }}
                </p>
            </a>

            <a href="{{ route('stok_history.menipis') }}"
                class="bg-white rounded-2xl border {{ $stokMenipis > 0 ? 'border-rose-200' : 'border-slate-200' }} shadow-sm p-4 sm:p-5 text-center hover:shadow-md transition-all">
                <p class="text-[11px] sm:text-xs font-extrabold text-slate-500 uppercase tracking-wider">Stok Menipis</p>
                <p
                    class="text-xl sm:text-2xl font-black {{ $stokMenipis > 0 ? 'text-rose-600' : 'text-slate-950' }} tabular-nums mt-1.5">
                    {{ number_format($stokMenipis, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 font-medium mt-1">Produk perlu restock</p>
            </a>

            <a href="{{ route('admin.retur.index') }}"
                class="bg-white rounded-2xl border {{ $returPending > 0 ? 'border-amber-200' : 'border-slate-200' }} shadow-sm p-4 sm:p-5 text-center hover:shadow-md transition-all col-span-2 sm:col-span-1">
                <p class="text-[11px] sm:text-xs font-extrabold text-slate-500 uppercase tracking-wider">Retur Pending</p>
                <p
                    class="text-xl sm:text-2xl font-black {{ $returPending > 0 ? 'text-amber-600' : 'text-slate-950' }} tabular-nums mt-1.5">
                    {{ number_format($returPending, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 font-medium mt-1">Menunggu approval</p>
            </a>
        </div>

        {{-- 6 Card Statistik Aktivitas --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 text-center shadow-sm">
                <p class="text-[10px] sm:text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Total Trx</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 text-center shadow-sm">
                <p class="text-[10px] sm:text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Transfer</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalTransfer ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 text-center shadow-sm">
                <p class="text-[10px] sm:text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Tarik Tunai</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalTarikTunai ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 text-center shadow-sm">
                <p class="text-[10px] sm:text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Numpang</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalNumpang ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 text-center shadow-sm">
                <p class="text-[10px] sm:text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Tambah Kas</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalPenambahanKas ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 text-center shadow-sm">
                <p class="text-[10px] sm:text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Kurang Kas</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalPenguranganKas ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- Grid Rekap per Bank & Cabang --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">

            {{-- Rekap per Bank --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-slate-700" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Rekap per Bank
                    </h2>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Mutasi Harian</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left whitespace-nowrap">
                        <thead
                            class="bg-slate-50 border-b border-slate-200 text-[10px] sm:text-xs font-extrabold text-slate-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-4 sm:px-5 py-3">Bank</th>
                                <th class="px-4 sm:px-5 py-3 text-center">Trx</th>
                                <th class="px-4 sm:px-5 py-3 text-right">Debit</th>
                                <th class="px-4 sm:px-5 py-3 text-right">Kredit</th>
                                <th class="px-4 sm:px-5 py-3 text-right">Saldo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                            @forelse ($rekapBank ?? [] as $bank)
                                @php
                                    $saldoBankVal = (float) ($bank['saldo'] ?? 0);
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-4 sm:px-5 py-3 font-extrabold text-slate-800">{{ $bank['nama'] ?? '-' }}</td>
                                    <td class="px-4 sm:px-5 py-3 text-center font-semibold text-slate-600 tabular-nums">
                                        {{ number_format($bank['total_trx'] ?? 0) }}
                                    </td>
                                    <td class="px-4 sm:px-5 py-3 text-right font-semibold text-slate-800 tabular-nums">
                                        Rp {{ number_format($bank['debit'] ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 sm:px-5 py-3 text-right font-semibold text-slate-800 tabular-nums">
                                        Rp {{ number_format($bank['kredit'] ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td
                                        class="px-4 sm:px-5 py-3 text-right font-black tabular-nums {{ $saldoBankVal >= 0 ? 'text-slate-950' : 'text-rose-600' }}">
                                        Rp {{ number_format($saldoBankVal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-slate-400 font-medium text-xs sm:text-sm">
                                        Tidak ada data rekap bank
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Rekap per Cabang --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-slate-700" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Rekap per Cabang
                    </h2>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Performa Unit</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left whitespace-nowrap">
                        <thead
                            class="bg-slate-50 border-b border-slate-200 text-[10px] sm:text-xs font-extrabold text-slate-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-4 sm:px-5 py-3">Cabang</th>
                                <th class="px-4 sm:px-5 py-3 text-center">Trx</th>
                                <th class="px-4 sm:px-5 py-3 text-right">Omzet</th>
                                <th class="px-4 sm:px-5 py-3 text-right">Biaya</th>
                                <th class="px-4 sm:px-5 py-3 text-right">Profit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                            @forelse ($rekapCabang ?? [] as $cabang)
                                @php
                                    $cabangProfit = (float) ($cabang['profit'] ?? 0);
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-4 sm:px-5 py-3 font-extrabold text-slate-800">{{ $cabang['nama'] ?? '-' }}</td>
                                    <td class="px-4 sm:px-5 py-3 text-center font-semibold text-slate-600 tabular-nums">
                                        {{ number_format($cabang['total_trx'] ?? 0) }}
                                    </td>
                                    <td class="px-4 sm:px-5 py-3 text-right font-bold text-slate-900 tabular-nums">
                                        Rp {{ number_format($cabang['omzet'] ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 sm:px-5 py-3 text-right font-semibold text-rose-600 tabular-nums">
                                        Rp {{ number_format($cabang['pengeluaran'] ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td
                                        class="px-4 sm:px-5 py-3 text-right font-black tabular-nums {{ $cabangProfit >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $cabangProfit >= 0 ? '' : '-' }}Rp
                                        {{ number_format(abs($cabangProfit), 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-slate-400 font-medium text-xs sm:text-sm">
                                        Tidak ada data rekap cabang
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Rekap per User --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-slate-700" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Rekap Kinerja User
                </h2>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kontribusi Operator</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-200 text-[10px] sm:text-xs font-extrabold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 sm:px-6 py-3">User</th>
                            <th class="px-4 sm:px-6 py-3">Cabang</th>
                            <th class="px-4 sm:px-6 py-3 text-center">Trx</th>
                            <th class="px-4 sm:px-6 py-3 text-right">Laba Kotor</th>
                            <th class="px-4 sm:px-6 py-3 text-right">Biaya</th>
                            <th class="px-4 sm:px-6 py-3 text-right">Profit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                        @forelse ($rekapUser ?? [] as $user)
                            @php
                                $userProfit = ($user['omzet'] ?? 0) - ($user['pengeluaran'] ?? 0);
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-4 sm:px-6 py-3 sm:py-4 font-extrabold text-slate-800">{{ $user['nama'] ?? '-' }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] sm:text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                        {{ $user['cabang'] ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-center font-bold text-slate-700 tabular-nums">
                                    {{ number_format($user['total_trx'] ?? 0) }}
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-right font-bold text-slate-900 tabular-nums">
                                    Rp {{ number_format($user['omzet'] ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-right font-semibold text-rose-600 tabular-nums">
                                    Rp {{ number_format($user['pengeluaran'] ?? 0, 0, ',', '.') }}
                                </td>
                                <td
                                    class="px-4 sm:px-6 py-3 sm:py-4 text-right font-black tabular-nums {{ $userProfit >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $userProfit >= 0 ? '' : '-' }}Rp {{ number_format(abs($userProfit), 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-slate-400 font-medium text-xs sm:text-sm">
                                    Tidak ada data kinerja user
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Grafik --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
            <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Tren Omzet 7 Hari</h2>
                    <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                        Harian
                    </span>
                </div>
                <div class="w-full h-56 sm:h-72"><canvas id="chartOmzet7Hari"></canvas></div>
            </div>

            <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Transaksi per Jam</h2>
                    <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                        Distribusi Waktu
                    </span>
                </div>
                <div class="w-full h-56 sm:h-72"><canvas id="chartPerJam"></canvas></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function toggleFilter() {
            const fb = document.getElementById('filterBody');
            const fi = document.getElementById('filterIcon');
            const btn = document.getElementById('filterToggleBtn');
            if (!fb || !fi) return;

            const isHidden = fb.classList.contains('hidden');
            fb.classList.toggle('hidden', !isHidden);
            fb.classList.toggle('block', isHidden);
            fi.classList.toggle('rotate-180', isHidden);
            if (btn) btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        }

        const omzetCanvas = document.getElementById('chartOmzet7Hari');
        if (omzetCanvas) {
            new Chart(omzetCanvas, {
                type: 'line',
                data: {
                    labels: @json($labelsOmzet7Hari ?? []),
                    datasets: [{
                            label: 'Omzet',
                            data: @json($dataOmzet7Hari ?? []),
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37,99,235,0.08)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#2563eb',
                            pointRadius: 3,
                            pointHoverRadius: 5
                        },
                        {
                            label: 'Pengeluaran',
                            data: @json($dataPengeluaran7Hari ?? []),
                            borderColor: '#dc2626',
                            backgroundColor: 'rgba(220,38,38,0.05)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#dc2626',
                            pointRadius: 3,
                            pointHoverRadius: 5
                        },
                        {
                            label: 'Profit',
                            data: @json($dataProfit7Hari ?? []),
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5,150,105,0.08)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#059669',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                color: '#0f172a',
                                font: {
                                    size: 11,
                                    weight: '600'
                                },
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 15
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    return ctx.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(
                                        ctx.parsed.y);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#334155',
                                font: {
                                    size: 11,
                                    weight: '600'
                                }
                            }
                        },
                        y: {
                            grid: {
                                color: '#f1f5f9'
                            },
                            ticks: {
                                color: '#334155',
                                font: {
                                    size: 11,
                                    weight: '600'
                                },
                                callback: function(v) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                        notation: 'compact'
                                    }).format(v);
                                }
                            }
                        }
                    }
                }
            });
        }

        const perJamCanvas = document.getElementById('chartPerJam');
        if (perJamCanvas) {
            new Chart(perJamCanvas, {
                type: 'bar',
                data: {
                    labels: @json($labelsPerJam ?? []),
                    datasets: [{
                        label: 'Transaksi',
                        data: @json($dataPerJam ?? []),
                        backgroundColor: '#0f172a',
                        hoverBackgroundColor: '#1e293b',
                        borderRadius: 6,
                        barThickness: 'flex',
                        maxBarThickness: 36
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    return ctx.parsed.y + ' Transaksi';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#0f172a',
                                font: {
                                    size: 10,
                                    weight: '600'
                                }
                            }
                        },
                        y: {
                            grid: {
                                color: '#f1f5f9'
                            },
                            beginAtZero: true,
                            ticks: {
                                color: '#334155',
                                stepSize: 1,
                                font: {
                                    size: 11,
                                    weight: '600'
                                },
                                callback: function(v) {
                                    return v + ' Trx';
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
@endsection