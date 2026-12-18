@extends('layouts.app')

@section('title', 'Laporan Stok & Valuasi')

@section('container')
    <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 pb-32 relative mt-4 sm:mt-7">

        {{-- ========== PAGE HEADER ========== --}}
        <div
            class="bg-white rounded-xl sm:rounded-2xl shadow-sm sm:shadow-soft border border-slate-200/80 p-3.5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 sm:gap-4">

                <div>
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-800 tracking-tight">Laporan Stok &amp; Valuasi
                    </h1>
                    <p class="text-[11px] sm:text-sm text-slate-500 mt-0.5">
                        Nilai aset modal mengendap, estimasi omzet, dan rekap keluar-masuk barang per cabang
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('data_master.stok_opname.index') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition">
                    Stok Opname
                </a>
                <a href="{{ route('stok_history.index') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                    Log Mutasi
                </a>
            </div>
        </div>

        {{-- ========== SUMMARY CARDS ========== --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-2.5 sm:gap-4">
            <div class="bg-white rounded-xl sm:rounded-2xl p-3.5 sm:p-4 shadow-sm border border-slate-200/80">
                <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500">Total Item (SKU)</p>
                <p class="text-lg sm:text-2xl font-black text-slate-800 tabular-nums mt-1">{{ number_format($totalProduk) }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">Produk terdaftar</p>
            </div>

            <div class="bg-white rounded-xl sm:rounded-2xl p-3.5 sm:p-4 shadow-sm border border-slate-200/80">
                <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500">Total Fisik Stok</p>
                <p class="text-lg sm:text-2xl font-black text-blue-600 tabular-nums mt-1">{{ number_format($totalStok) }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">Unit tersedia</p>
            </div>

            <div class="bg-white rounded-xl sm:rounded-2xl p-3.5 sm:p-4 shadow-sm border border-slate-200/80">
                <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500">Total Aset Modal</p>
                <p class="text-base sm:text-xl font-black text-slate-900 tabular-nums mt-1">
                    Rp {{ number_format($totalNilaiModal, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">Valuasi HPP / beli</p>
            </div>

            <div class="bg-white rounded-xl sm:rounded-2xl p-3.5 sm:p-4 shadow-sm border border-slate-200/80">
                <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500">Potensi Omzet</p>
                <p class="text-base sm:text-xl font-black text-emerald-600 tabular-nums mt-1">
                    Rp {{ number_format($totalNilaiJual, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-emerald-600/80 font-semibold mt-0.5">
                    Est. Laba: Rp {{ number_format($totalNilaiJual - $totalNilaiModal, 0, ',', '.') }}
                </p>
            </div>

            <div
                class="col-span-2 lg:col-span-1 rounded-xl sm:rounded-2xl p-3.5 sm:p-4 shadow-sm border border-rose-200 bg-rose-50 flex items-center justify-between lg:block">
                <div>
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-rose-600">Perlu Kulakan (&le;5)
                    </p>
                    <p class="text-xl sm:text-2xl font-black text-rose-600 tabular-nums mt-0.5">
                        {{ number_format($stokMenipis) }}</p>
                </div>
                <p class="text-[11px] font-bold text-rose-700 mt-0.5">
                    Habis (0): {{ number_format($stokHabis) }} item
                </p>
            </div>
        </div>

        {{-- ========== TABS & FILTER ========== --}}
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-slate-200/80 p-4 space-y-4">
            {{-- Tab Switcher --}}
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 pb-3">
                <a href="{{ request()->fullUrlWithQuery(['tab' => 'posisi']) }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition {{ $tab !== 'mutasi' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                    1. Posisi Stok &amp; Valuasi
                </a>
                <a href="{{ request()->fullUrlWithQuery(['tab' => 'mutasi']) }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition {{ $tab === 'mutasi' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                    2. Rekap Mutasi Stok (Periode)
                </a>
            </div>

            {{-- Form Filter --}}
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cabang</label>
                    <select name="cabang_id"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 outline-none">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabangs as $cabang)
                            <option value="{{ $cabang->id }}"
                                {{ (string) request('cabang_id') === (string) $cabang->id ? 'selected' : '' }}>
                                {{ $cabang->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Kategori</label>
                    <select name="kategori_id"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}"
                                {{ (string) request('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if ($tab === 'mutasi')
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Dari
                            Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 outline-none">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Sampai
                            Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 outline-none">
                    </div>
                @else
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status
                            Stok</label>
                        <select name="status_stok"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 outline-none">
                            <option value="">Semua Status</option>
                            <option value="kritis" {{ request('status_stok') === 'kritis' ? 'selected' : '' }}>Perlu
                                Belanja (&le;5)</option>
                            <option value="habis" {{ request('status_stok') === 'habis' ? 'selected' : '' }}>Stok Habis
                                (0)</option>
                            <option value="menipis" {{ request('status_stok') === 'menipis' ? 'selected' : '' }}>Stok
                                Menipis (1-5)</option>
                            <option value="aman" {{ request('status_stok') === 'aman' ? 'selected' : '' }}>Stok Aman
                                (&gt;5)</option>
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cari
                        Produk</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama produk..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 outline-none">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition">
                        Terapkan
                    </button>
                    @if (request()->hasAny(['cabang_id', 'kategori_id', 'status_stok', 'search', 'start_date', 'end_date']))
                        <a href="{{ route('stok_history.laporan', ['tab' => $tab]) }}"
                            class="px-3 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-600 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- ========== TAB 1: POSISI STOK & VALUASI ========== --}}
        @if ($tab !== 'mutasi')
            <div
                class="bg-white lg:bg-transparent rounded-xl sm:rounded-2xl lg:shadow-soft lg:border lg:border-slate-200/80 overflow-hidden flex flex-col">
                <div class="hidden lg:flex px-5 py-4 border-b border-slate-100 items-center justify-between bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-sm">Rincian Stok &amp; Valuasi Aset per Cabang</h3>
                    <span class="text-xs font-semibold text-slate-500 tabular-nums">Menampilkan {{ $stoks->count() }}
                        baris</span>
                </div>

                {{-- Desktop Table --}}
                <div class="hidden lg:block overflow-x-auto bg-white">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead
                            class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3.5 text-center w-12">No</th>
                                <th class="px-4 py-3.5">Nama Produk</th>
                                <th class="px-4 py-3.5">Kategori</th>
                                <th class="px-4 py-3.5">Cabang</th>
                                <th class="px-4 py-3.5 text-right">HPP / Modal</th>
                                <th class="px-4 py-3.5 text-right">Harga Jual</th>
                                <th class="px-4 py-3.5 text-center">Stok</th>
                                <th class="px-4 py-3.5 text-right">Nilai Modal (Aset)</th>
                                <th class="px-4 py-3.5 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($stoks as $idx => $stok)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="px-4 py-3.5 text-center text-slate-500 font-medium tabular-nums">
                                        {{ $idx + 1 }}</td>
                                    <td class="px-4 py-3.5 font-bold text-slate-800">
                                        {{ $stok->voucher->nama_produk ?? '-' }}
                                        @if ($stok->is_harga_custom)
                                            <span
                                                class="ml-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                Harga Cabang
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-600 font-medium">
                                        <span
                                            class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs border border-slate-200">
                                            {{ $stok->voucher->kategori->nama_kategori ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 font-semibold text-slate-700">
                                        {{ $stok->cabang->nama_cabang ?? '-' }}</td>
                                    <td class="px-4 py-3.5 text-right text-xs font-semibold text-slate-600 tabular-nums">
                                        Rp {{ number_format($stok->harga_beli_efektif, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right text-xs font-semibold text-slate-700 tabular-nums">
                                        Rp {{ number_format($stok->harga_jual_efektif, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center tabular-nums">
                                        <span
                                            class="font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-md border border-blue-100">
                                            {{ number_format($stok->stok) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-extrabold text-slate-900 tabular-nums">
                                        Rp {{ number_format($stok->nilai_modal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        @if ($stok->stok <= 0)
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-900 text-white uppercase">
                                                Habis
                                            </span>
                                        @elseif ($stok->stok <= 5)
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/80 uppercase">
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5 animate-pulse"></span>
                                                Menipis
                                            </span>
                                        @elseif ($stok->stok <= 10)
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80 uppercase">
                                                Waspada
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 uppercase">
                                                Aman
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-5 py-16 text-center text-slate-500 font-medium">
                                        Data stok produk tidak ditemukan untuk filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($stoks->isNotEmpty())
                            <tfoot class="bg-slate-50 border-t-2 border-slate-200 text-sm">
                                <tr>
                                    <td colspan="6"
                                        class="px-4 py-3.5 text-right font-extrabold text-slate-700 uppercase text-xs tracking-wider">
                                        Total Keseluruhan
                                    </td>
                                    <td class="px-4 py-3.5 text-center font-black text-blue-700 tabular-nums">
                                        {{ number_format($totalStok) }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-black text-slate-950 tabular-nums">
                                        Rp {{ number_format($totalNilaiModal, 0, ',', '.') }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="block lg:hidden bg-slate-50/50 p-3 sm:p-4 rounded-xl border border-slate-200/80 space-y-3">
                    @forelse ($stoks as $idx => $stok)
                        <div class="bg-white border border-slate-200 rounded-xl p-3.5 shadow-sm">
                            <div class="flex items-center justify-between mb-2.5 pb-2 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="bg-slate-800 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">#{{ $idx + 1 }}</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        {{ $stok->cabang->nama_cabang ?? '-' }}
                                    </span>
                                </div>

                                @if ($stok->stok <= 0)
                                    <span
                                        class="px-2 py-0.5 rounded text-[9px] font-bold bg-slate-900 text-white uppercase">Habis</span>
                                @elseif ($stok->stok <= 5)
                                    <span
                                        class="px-2 py-0.5 rounded text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase">Menipis</span>
                                @elseif ($stok->stok <= 10)
                                    <span
                                        class="px-2 py-0.5 rounded text-[9px] font-bold bg-amber-50 text-amber-700 border border-amber-200 uppercase">Waspada</span>
                                @else
                                    <span
                                        class="px-2 py-0.5 rounded text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">Aman</span>
                                @endif
                            </div>

                            <div class="mb-2.5">
                                <h3 class="font-bold text-slate-800 text-sm leading-tight">
                                    {{ $stok->voucher->nama_produk ?? '-' }}</h3>
                                <span
                                    class="inline-block mt-1 text-[9px] font-bold uppercase tracking-wider text-slate-500 bg-slate-50 px-1.5 py-0.5 rounded border border-slate-100">
                                    {{ $stok->voucher->kategori->nama_kategori ?? '-' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-3 gap-2 pt-2.5 border-t border-dashed border-slate-200 text-center">
                                <div class="bg-slate-50 rounded-lg p-1.5">
                                    <p class="text-[9px] font-bold uppercase text-slate-400">HPP Modal</p>
                                    <p class="text-xs font-bold text-slate-700 tabular-nums mt-0.5">
                                        Rp {{ number_format($stok->harga_beli_efektif, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="bg-blue-50/70 rounded-lg p-1.5">
                                    <p class="text-[9px] font-bold uppercase text-blue-500">Stok</p>
                                    <p class="text-xs font-black text-blue-700 tabular-nums mt-0.5">
                                        {{ number_format($stok->stok) }}</p>
                                </div>
                                <div class="bg-slate-50 rounded-lg p-1.5">
                                    <p class="text-[9px] font-bold uppercase text-slate-400">Nilai Aset</p>
                                    <p class="text-xs font-extrabold text-slate-900 tabular-nums mt-0.5">
                                        Rp {{ number_format($stok->nilai_modal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-slate-500 text-xs font-medium">Data stok produk kosong.</div>
                    @endforelse
                </div>
            </div>
        @endif

        {{-- ========== TAB 2: REKAP MUTASI STOK ========== --}}
        @if ($tab === 'mutasi')
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div
                    class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-slate-50/50">
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">Rekapitulasi Pergerakan Stok</h3>
                        <p class="text-xs text-slate-500">
                            Periode {{ \Carbon\Carbon::parse($startDate)->locale('id')->translatedFormat('d M Y') }}
                            s/d {{ \Carbon\Carbon::parse($endDate)->locale('id')->translatedFormat('d M Y') }}
                        </p>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">
                        Rumus: Stok Awal + Masuk &minus; Keluar &plusmn; Retur &plusmn; Opname = Stok Akhir
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead
                            class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3.5 text-center w-12">No</th>
                                <th class="px-4 py-3.5">Nama Produk</th>
                                <th class="px-4 py-3.5">Cabang</th>
                                <th class="px-4 py-3.5 text-right">Stok Awal</th>
                                <th class="px-4 py-3.5 text-right text-emerald-700">Masuk (+)</th>
                                <th class="px-4 py-3.5 text-right text-rose-700">Keluar (&minus;)</th>
                                <th class="px-4 py-3.5 text-right">Retur</th>
                                <th class="px-4 py-3.5 text-right">Opname</th>
                                <th class="px-4 py-3.5 text-right">Stok Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm tabular-nums">
                            @forelse ($mutasiRows as $idx => $row)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3.5 text-center text-slate-500 font-medium">{{ $idx + 1 }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <p class="font-bold text-slate-800">{{ $row->nama_produk }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $row->nama_kategori }}</p>
                                    </td>
                                    <td class="px-4 py-3.5 font-semibold text-slate-700">{{ $row->nama_cabang }}</td>
                                    <td class="px-4 py-3.5 text-right font-semibold text-slate-700">
                                        {{ number_format($row->stok_awal) }}</td>
                                    <td class="px-4 py-3.5 text-right font-bold text-emerald-600">
                                        {{ $row->masuk > 0 ? '+' . number_format($row->masuk) : '0' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-bold text-rose-600">
                                        {{ $row->keluar > 0 ? '-' . number_format($row->keluar) : '0' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-semibold text-slate-700">
                                        {{ $row->retur > 0 ? '+' . number_format($row->retur) : number_format($row->retur) }}
                                    </td>
                                    <td
                                        class="px-4 py-3.5 text-right font-bold {{ $row->opname < 0 ? 'text-rose-600' : ($row->opname > 0 ? 'text-blue-600' : 'text-slate-500') }}">
                                        {{ $row->opname > 0 ? '+' . number_format($row->opname) : number_format($row->opname) }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-black text-slate-950 bg-slate-50/60">
                                        {{ number_format($row->stok_akhir) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-5 py-14 text-center text-slate-500 font-medium">
                                        Belum ada data produk untuk periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- ========== SMART SCROLL ARROW (MOBILE ONLY) ========== --}}
    <button id="smartScrollBtn"
        class="lg:hidden fixed bottom-24 right-5 z-[40] bg-blue-600/95 backdrop-blur-sm hover:bg-blue-700 text-white w-10 h-10 rounded-full shadow-[0_4px_12px_rgba(37,99,235,0.4)] flex items-center justify-center transition-transform active:scale-90">
        <svg id="scrollIcon" class="w-5 h-5 transition-transform duration-300 ease-in-out" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
        </svg>
    </button>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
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
                });

                scrollBtn.addEventListener('click', () => {
                    if (isPointingDown) {
                        window.scrollTo({
                            top: document.body.scrollHeight,
                            behavior: 'smooth'
                        });
                    } else {
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    }
                });
            }
        });
    </script>
@endsection
