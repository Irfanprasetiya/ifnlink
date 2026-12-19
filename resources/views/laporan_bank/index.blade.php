@extends('layouts.app')

@section('title', 'Laporan Bank')

@section('container')
    <div class="w-full max-w-7xl mx-auto space-y-4 pb-16 mt-2 px-1 sm:px-4">

        {{-- Header & Tombol Export --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-1">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-slate-900">
                    Riwayat Transaksi
                </h1>
                <p class="text-xs text-slate-700 mt-0.5 hidden sm:block">
                    Pantau dan kelola riwayat transaksi keuangan pada bank dan kas cabang.
                </p>
            </div>

            @if (request('cabang_id') && request('user_id'))
                <div class="shrink-0 w-full sm:w-auto">
                    <a href="{{ route('laporan_bank.rekap', request()->only(['tanggal', 'cabang_id', 'user_id'])) }}"
                        class="touch-manipulation inline-flex items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold px-4 py-2.5 rounded-lg text-xs sm:text-sm w-full sm:w-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Rekap Laporan
                    </a>
                </div>
            @endif
        </div>

        {{-- Filter Box --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <button type="button" onclick="toggleFilter()"
                class="touch-manipulation w-full flex md:hidden items-center justify-between px-4 py-3 text-slate-800 active:bg-slate-50">
                <span class="font-semibold text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#1d62fb]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter Data
                </span>
                <svg id="filterIcon" class="w-4 h-4 text-slate-400 transition-transform" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="filterBody" class="hidden md:block p-4 sm:p-5 border-t border-slate-100 md:border-t-0">
                <form method="GET" action="{{ route('laporan-bank.admin.index') }}"
                    class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 items-end">
                    <div>
                        <label for="tanggal" class="block text-xs font-semibold text-slate-800 mb-1.5">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal"
                            value="{{ request('tanggal', now()->toDateString()) }}"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                    </div>

                    <div>
                        <label for="cabang_id" class="block text-xs font-semibold text-slate-800 mb-1.5">Cabang</label>
                        <select name="cabang_id" id="cabang_id"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                            <option value="">Pilih Cabang</option>
                            @foreach ($cabangs as $cabang)
                                <option value="{{ $cabang->id }}"
                                    {{ request('cabang_id') == $cabang->id ? 'selected' : '' }}>
                                    {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="user_id" class="block text-xs font-semibold text-slate-800 mb-1.5">Akun
                            Operator</label>
                        <select name="user_id" id="user_id"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                            <option value="">Pilih Akun</option>
                        </select>
                    </div>

                    <div class="sm:col-span-3 flex justify-end pt-1">
                        <button type="submit"
                            class="touch-manipulation inline-flex items-center justify-center gap-2 bg-[#1d62fb] hover:bg-blue-700 active:bg-blue-800 text-white font-semibold px-5 py-2.5 rounded-lg text-sm w-full sm:w-auto">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Alerts --}}
        @if ($errors->any())
            <div
                class="bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-3 rounded-xl text-xs sm:text-sm flex gap-2.5">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('warning'))
            <div
                class="bg-amber-50 border border-amber-200 text-amber-800 px-3.5 py-3 rounded-xl text-xs sm:text-sm font-medium">
                {{ session('warning') }}
            </div>
        @endif

        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-3.5 py-3 rounded-xl text-xs sm:text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div
                class="bg-rose-50 border border-rose-200 text-rose-800 px-3.5 py-3 rounded-xl text-xs sm:text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        {{-- Data List (Mobile: Desain 1 - 3 Kolom Sejajar, Desktop: Table) --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Daftar Riwayat Transaksi</h2>
                <span class="text-xs font-semibold text-slate-800 tabular-nums">
                    {{ count($transaksis) }} data
                </span>
            </div>

            @if (count($transaksis) > 0)

                {{-- VIEW MOBILE: Desain 1 (Baris 1: No + Jenis + Jam & Bank | Baris 2: Nominal - Bayar - Saldo Akhir) --}}
                <div class="block lg:hidden divide-y divide-slate-300">
                    @foreach ($transaksis as $index => $trx)
                        @php
                            $waktuCarbon = $trx->waktu_transaksi ? \Carbon\Carbon::parse($trx->waktu_transaksi) : null;
                            $labaBersih = (float) ($trx->laba_bersih ?? 0);
                            $saldoKas = (float) ($trx->saldo_kas ?? 0);
                        @endphp

                        <div class="px-4 py-3.5">
                            {{-- Baris 1: No + Jenis + Jam di Kiri | Nama Bank Tegas di Kanan --}}
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0 flex items-baseline gap-1.5">
                                    <span class="text-xs font-bold text-slate-700 tabular-nums shrink-0">
                                        #{{ $index + 1 }}
                                    </span>
                                    <p class="text-sm font-bold text-slate-900 truncate">
                                        {{ $trx->jenis_transaksi->nama_transaksi ?? '-' }}
                                    </p>
                                    <span class="text-xs text-slate-700 tabular-nums shrink-0">
                                        · {{ $waktuCarbon ? $waktuCarbon->format('H:i') : '-' }}
                                    </span>
                                </div>

                                <span
                                    class="shrink-0 px-2 py-0.5 rounded bg-slate-100 border border-slate-300 text-xs font-bold text-slate-900">
                                    {{ $trx->bank->nama_bank ?? '-' }}
                                </span>
                            </div>

                            {{-- Baris 2: 3 Kolom Sejajar (Nominal | Bayar | Saldo Akhir) --}}
                            <div class="grid grid-cols-3 gap-2 mt-2.5 pt-2 border-t border-slate-100 tabular-nums">
                                <div>
                                    <p class="text-[11px] font-medium text-slate-700">Nominal</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">
                                        {{ number_format($trx->nominal ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="text-center">
                                    <p class="text-[11px] font-medium text-slate-700">Bayar</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">
                                        {{ number_format($trx->bayar ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-[11px] font-medium text-slate-700">Saldo Akhir</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">
                                        {{ number_format($trx->saldo_akhir_dynamic ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            {{-- Baris Tambahan: Catatan, Laba & Saldo Kas --}}
                            <div
                                class="flex items-center justify-between gap-2 mt-2 pt-1.5 border-t border-slate-100 text-xs tabular-nums">
                                <span class="text-slate-700 truncate">
                                    {{ $trx->keterangan ? 'Catatan: ' . $trx->keterangan : '' }}
                                </span>

                                <div class="flex items-center gap-3 shrink-0 ml-auto">
                                    <span class="font-bold {{ $labaBersih >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                        Laba
                                        {{ $labaBersih >= 0 ? '+' : '-' }}{{ number_format(abs($labaBersih), 0, ',', '.') }}
                                    </span>

                                    <span class="text-slate-800">
                                        Kas: <strong
                                            class="font-bold {{ $saldoKas >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">{{ number_format($saldoKas, 0, ',', '.') }}</strong>
                                    </span>
                                </div>
                            </div>

                            {{-- Baris Aksi Admin --}}
                            <div class="flex items-center justify-end gap-2 mt-2.5 pt-2 border-t border-slate-100">
                                @if (Auth::user()->role === 'super_admin')
                                    <span class="text-[11px] font-medium text-slate-400">Read only</span>
                                @else
                                    <button type="button"
                                        onclick="document.getElementById('edit-modal-{{ $trx->id }}').classList.remove('hidden')"
                                        class="touch-manipulation px-3 py-1.5 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-700 border border-slate-300 rounded-lg text-xs font-semibold">
                                        Edit
                                    </button>
                                    <form action="{{ route('laporan-bank.destroy', $trx->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="touch-manipulation px-3 py-1.5 bg-white hover:bg-rose-50 active:bg-rose-100 text-rose-600 border border-rose-200 rounded-lg text-xs font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- VIEW DESKTOP: Tabel (Selaras dengan Role User) --}}
                <div class="hidden lg:block overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-800">
                                <th class="px-4 py-3 text-center w-12">No</th>
                                <th class="px-4 py-3">Waktu Transaksi</th>
                                <th class="px-4 py-3">Jenis Transaksi</th>
                                <th class="px-4 py-3">Bank</th>
                                <th class="px-4 py-3 text-right">Nominal</th>
                                <th class="px-4 py-3 text-right">Bayar</th>
                                <th class="px-4 py-3 text-right">Laba Bersih</th>
                                <th class="px-4 py-3 text-right">Saldo Akhir</th>
                                <th class="px-4 py-3 text-right">Saldo Kas</th>
                                <th class="px-4 py-3">Keterangan</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm">
                            @foreach ($transaksis as $index => $trx)
                                @php
                                    $waktuCarbon = $trx->waktu_transaksi
                                        ? \Carbon\Carbon::parse($trx->waktu_transaksi)
                                        : null;
                                    $labaBersih = (float) ($trx->laba_bersih ?? 0);
                                    $saldoKas = (float) ($trx->saldo_kas ?? 0);
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-center font-semibold text-slate-700 tabular-nums">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-800 tabular-nums">
                                        @if ($waktuCarbon)
                                            <span
                                                class="font-medium text-slate-900">{{ $waktuCarbon->format('d/m/Y') }}</span>
                                            <span
                                                class="text-slate-700 ml-1 text-xs">{{ $waktuCarbon->format('H:i') }}</span>
                                        @else
                                            <span class="text-slate-700">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">
                                        {{ $trx->jenis_transaksi->nama_transaksi ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-medium text-slate-800">
                                        {{ $trx->bank->nama_bank ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums">
                                        Rp {{ number_format($trx->nominal ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-medium text-slate-900 tabular-nums">
                                        Rp {{ number_format($trx->bayar ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td
                                        class="px-4 py-3 text-right font-bold tabular-nums {{ $labaBersih >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                        Rp {{ number_format(abs($labaBersih), 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums">
                                        Rp {{ number_format($trx->saldo_akhir_dynamic ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td
                                        class="px-4 py-3 text-right font-bold tabular-nums {{ $saldoKas >= 0 ? 'text-emerald-700 bg-emerald-50/40' : 'text-rose-600 bg-rose-50/40' }}">
                                        Rp {{ number_format($saldoKas, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-800 max-w-[180px] truncate text-xs"
                                        title="{{ $trx->keterangan }}">
                                        {{ $trx->keterangan ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-center gap-1.5">
                                            @if (Auth::user()->role === 'super_admin')
                                                <span class="text-xs text-slate-400">Read only</span>
                                            @else
                                                <button type="button"
                                                    onclick="document.getElementById('edit-modal-{{ $trx->id }}').classList.remove('hidden')"
                                                    class="px-2.5 py-1 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-md text-xs font-semibold">
                                                    Edit
                                                </button>
                                                <form action="{{ route('laporan-bank.destroy', $trx->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Hapus transaksi ini? Data saldo akan dikalkulasi ulang.')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="px-2.5 py-1 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 rounded-md text-xs font-semibold">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-12 flex flex-col items-center justify-center text-slate-700">
                    <p class="text-sm font-bold text-slate-900">Belum ada transaksi</p>
                    <p class="text-xs text-slate-700 mt-1 text-center px-4">
                        {{ request('cabang_id') && request('user_id') ? 'Tidak ada transaksi pada tanggal tersebut.' : 'Silakan pilih cabang dan akun terlebih dahulu.' }}
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL EDIT --}}
    @foreach ($transaksis as $trx)
        @php
            $namaJenis = strtolower($trx->jenis_transaksi->nama_transaksi ?? '');
            $isTTInit = str_contains($namaJenis, 'tarik') || preg_match('/\btt\b/', $namaJenis);
            $isTFInit = str_contains($namaJenis, 'transfer') || preg_match('/\btf\b/', $namaJenis);

            // Hitung nilai awal admin dari selisih nominal & bayar (atau gunakan kolom admin jika ada)
            if (isset($trx->admin)) {
                $adminInit = (float) $trx->admin;
            } elseif ($isTTInit) {
                $adminInit = max(0, (float) $trx->nominal - (float) $trx->bayar);
            } elseif ($isTFInit) {
                $adminInit = max(0, (float) $trx->bayar - (float) $trx->nominal);
            } else {
                $adminInit = 0;
            }
        @endphp

        <div id="edit-modal-{{ $trx->id }}" tabindex="-1"
            class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            onclick="if(event.target === this) this.classList.add('hidden')">

            <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 w-full max-w-lg">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-200">
                    <h3 class="text-base font-bold text-slate-900">
                        Edit Transaksi #{{ $trx->id }}
                    </h3>
                    <button type="button"
                        onclick="document.getElementById('edit-modal-{{ $trx->id }}').classList.add('hidden')"
                        class="touch-manipulation w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center font-bold">
                        &times;
                    </button>
                </div>

                <div class="max-h-[75vh] overflow-y-auto pr-0.5">
                    <form action="{{ route('laporan-bank.update', $trx->id) }}" method="POST"
                        onsubmit="return submitEditForm(this)" class="space-y-4 edit-trx-form">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Bank Terkait</label>
                            <select name="bank_id"
                                class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none focus:border-[#1d62fb]"
                                required>
                                @foreach ($dataBanks as $bank)
                                    <option value="{{ $bank->id }}"
                                        {{ $trx->bank_id == $bank->id ? 'selected' : '' }}>
                                        {{ $bank->nama_bank }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Transaksi</label>
                            <select name="jenis_transaksi_id"
                                class="edit-jenis-select w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none focus:border-[#1d62fb]"
                                required>
                                <option value="">Pilih Jenis Transaksi</option>
                                @foreach ($jenisTransaksis as $jenis)
                                    <option value="{{ $jenis->id }}"
                                        data-nama="{{ strtolower($jenis->nama_transaksi) }}"
                                        {{ $trx->jenis_transaksi_id == $jenis->id ? 'selected' : '' }}>
                                        {{ $jenis->nama_transaksi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Nominal & Uang Bayar --}}
                        <div class="grid grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nominal</label>
                                <div class="relative">
                                    <span
                                        class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs font-semibold">Rp</span>
                                    <input type="text" inputmode="numeric" name="nominal"
                                        value="{{ number_format($trx->nominal, 0, ',', '.') }}"
                                        class="currency-input-edit edit-nominal-input font-semibold tabular-nums w-full bg-white border border-slate-300 rounded-lg pl-9 pr-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:outline-none focus:border-[#1d62fb]"
                                        required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Uang Bayar</label>
                                <div class="relative">
                                    <span
                                        class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs font-semibold">Rp</span>
                                    <input type="text" inputmode="numeric" name="bayar"
                                        value="{{ number_format($trx->bayar, 0, ',', '.') }}"
                                        class="currency-input-edit edit-bayar-input font-semibold tabular-nums w-full bg-white border border-slate-300 rounded-lg pl-9 pr-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                                </div>
                            </div>
                        </div>

                        {{-- Field Admin (Otomatis muncul untuk TT & TF) --}}
                        <div class="edit-admin-wrapper {{ $isTTInit || $isTFInit ? '' : 'hidden' }}">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Admin
                                <span class="edit-admin-hint text-[11px] font-normal text-slate-500 ml-1">
                                    @if ($isTTInit)
                                        (Bayar = Nominal - Admin)
                                    @elseif ($isTFInit)
                                        (Otomatis: Bayar - Nominal)
                                    @endif
                                </span>
                            </label>
                            <div class="relative">
                                <span
                                    class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs font-semibold">Rp</span>
                                <input type="text" inputmode="numeric" name="admin"
                                    value="{{ number_format($adminInit, 0, ',', '.') }}"
                                    class="currency-input-edit edit-admin-input font-semibold tabular-nums w-full border border-slate-300 rounded-lg pl-9 pr-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:outline-none focus:border-[#1d62fb] {{ $isTFInit ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-white' }}"
                                    {{ $isTFInit ? 'disabled' : '' }}>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Keterangan <span class="text-slate-400 font-normal">(opsional)</span>
                            </label>
                            <input type="text" name="keterangan" value="{{ $trx->keterangan }}"
                                class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:outline-none focus:border-[#1d62fb]"
                                placeholder="Tulis keterangan singkat">
                        </div>

                        <div class="pt-2 flex gap-2 justify-end">
                            <button type="button"
                                onclick="document.getElementById('edit-modal-{{ $trx->id }}').classList.add('hidden')"
                                class="btn-cancel-edit touch-manipulation px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 disabled:opacity-50 disabled:cursor-not-allowed">
                                Batal
                            </button>
                            <button type="submit"
                                class="btn-submit-edit touch-manipulation inline-flex items-center justify-center gap-2 bg-[#1d62fb] hover:bg-blue-700 active:bg-blue-800 text-white font-semibold px-5 py-2.5 rounded-lg text-xs disabled:opacity-60 disabled:cursor-not-allowed">
                                <svg class="btn-edit-spinner hidden w-4 h-4 animate-spin" fill="none"
                                    viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <span class="btn-edit-text">Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Script JavaScript --}}
    <script>
        function toggleFilter() {
            const filterBody = document.getElementById('filterBody');
            const filterIcon = document.getElementById('filterIcon');

            if (filterBody.classList.contains('hidden')) {
                filterBody.classList.remove('hidden');
                filterBody.classList.add('block');
                filterIcon.classList.add('rotate-180');
            } else {
                filterBody.classList.add('hidden');
                filterBody.classList.remove('block');
                filterIcon.classList.remove('rotate-180');
            }
        }

        function parseRupiah(val) {
            const num = parseInt(String(val || '').replace(/\D/g, ''), 10);
            return isNaN(num) ? 0 : num;
        }

        function formatRupiah(num) {
            return num > 0 ? new Intl.NumberFormat('id-ID').format(num) : '0';
        }

        function detectJenisType(selectEl) {
            const opt = selectEl.options[selectEl.selectedIndex];
            const nama = (opt?.getAttribute('data-nama') || opt?.textContent || '').toLowerCase();
            if (nama.includes('tarik') || /\btt\b/.test(nama)) return 'TT';
            if (nama.includes('transfer') || /\btf\b/.test(nama)) return 'TF';
            return 'OTHER';
        }

        // Format input ribuan
        document.querySelectorAll('.currency-input-edit').forEach(function(input) {
            input.addEventListener('input', function() {
                let raw = this.value.replace(/\D/g, '');
                this.value = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
            });
        });

        // Logika dinamis Edit Modal (TT vs TF)
        document.querySelectorAll('.edit-trx-form').forEach(function(form) {
            const jenisSelect = form.querySelector('.edit-jenis-select');
            const nominalInput = form.querySelector('.edit-nominal-input');
            const bayarInput = form.querySelector('.edit-bayar-input');
            const adminWrapper = form.querySelector('.edit-admin-wrapper');
            const adminInput = form.querySelector('.edit-admin-input');
            const adminHint = form.querySelector('.edit-admin-hint');

            function syncUI() {
                const tipe = detectJenisType(jenisSelect);

                if (tipe === 'TT') {
                    adminWrapper.classList.remove('hidden');
                    adminInput.disabled = false;
                    adminInput.classList.remove('bg-slate-100', 'text-slate-500', 'cursor-not-allowed');
                    adminInput.classList.add('bg-white');
                    adminHint.textContent = '(Bayar = Nominal - Admin)';

                    bayarInput.readOnly = true;
                    bayarInput.classList.add('bg-slate-100', 'text-slate-600');
                    bayarInput.classList.remove('bg-white');

                    // Hitung ulang bayar = nominal - admin
                    const nominal = parseRupiah(nominalInput.value);
                    const admin = parseRupiah(adminInput.value);
                    bayarInput.value = formatRupiah(Math.max(0, nominal - admin));
                } else if (tipe === 'TF') {
                    adminWrapper.classList.remove('hidden');
                    adminInput.disabled = true;
                    adminInput.classList.add('bg-slate-100', 'text-slate-500', 'cursor-not-allowed');
                    adminInput.classList.remove('bg-white');
                    adminHint.textContent = '(Otomatis: Bayar - Nominal)';

                    bayarInput.readOnly = false;
                    bayarInput.classList.remove('bg-slate-100', 'text-slate-600');
                    bayarInput.classList.add('bg-white');

                    // Hitung ulang admin = bayar - nominal
                    const nominal = parseRupiah(nominalInput.value);
                    const bayar = parseRupiah(bayarInput.value);
                    adminInput.value = formatRupiah(Math.max(0, bayar - nominal));
                } else {
                    adminWrapper.classList.add('hidden');
                    adminInput.disabled = true;
                    bayarInput.readOnly = false;
                    bayarInput.classList.remove('bg-slate-100', 'text-slate-600');
                    bayarInput.classList.add('bg-white');
                    adminHint.textContent = '';
                }
            }

            jenisSelect.addEventListener('change', syncUI);

            nominalInput.addEventListener('input', function() {
                const tipe = detectJenisType(jenisSelect);
                const nominal = parseRupiah(nominalInput.value);
                if (tipe === 'TT') {
                    const admin = parseRupiah(adminInput.value);
                    bayarInput.value = formatRupiah(Math.max(0, nominal - admin));
                } else if (tipe === 'TF') {
                    const bayar = parseRupiah(bayarInput.value);
                    adminInput.value = formatRupiah(Math.max(0, bayar - nominal));
                }
            });

            bayarInput.addEventListener('input', function() {
                if (detectJenisType(jenisSelect) === 'TF') {
                    const nominal = parseRupiah(nominalInput.value);
                    const bayar = parseRupiah(bayarInput.value);
                    adminInput.value = formatRupiah(Math.max(0, bayar - nominal));
                }
            });

            adminInput.addEventListener('input', function() {
                if (detectJenisType(jenisSelect) === 'TT') {
                    const nominal = parseRupiah(nominalInput.value);
                    const admin = parseRupiah(adminInput.value);
                    bayarInput.value = formatRupiah(Math.max(0, nominal - admin));
                }
            });

            // Inisialisasi saat halaman dimuat
            syncUI();
        });

        function submitEditForm(form) {
            // Cegah klik 2 kali
            if (form.dataset.submitting === 'true') {
                return false;
            }
            form.dataset.submitting = 'true';

            // Bersihkan format ribuan sebelum kirim ke server
            form.querySelectorAll('.currency-input-edit').forEach(function(input) {
                input.value = input.value.replace(/\D/g, '');
            });

            // Aktifkan status loading pada tombol
            const submitBtn = form.querySelector('.btn-submit-edit');
            const cancelBtn = form.querySelector('.btn-cancel-edit');
            const spinner = form.querySelector('.btn-edit-spinner');
            const btnText = form.querySelector('.btn-edit-text');

            if (submitBtn) submitBtn.disabled = true;
            if (cancelBtn) cancelBtn.disabled = true;
            if (spinner) spinner.classList.remove('hidden');
            if (btnText) btnText.textContent = 'Menyimpan...';

            return true;
        }

        // Reset tombol jika pengguna kembali lewat tombol Back browser (bfcache)
        window.addEventListener('pageshow', function() {
            document.querySelectorAll('.edit-trx-form').forEach(function(form) {
                form.dataset.submitting = 'false';
                const submitBtn = form.querySelector('.btn-submit-edit');
                const cancelBtn = form.querySelector('.btn-cancel-edit');
                const spinner = form.querySelector('.btn-edit-spinner');
                const btnText = form.querySelector('.btn-edit-text');

                if (submitBtn) submitBtn.disabled = false;
                if (cancelBtn) cancelBtn.disabled = false;
                if (spinner) spinner.classList.add('hidden');
                if (btnText) btnText.textContent = 'Simpan Perubahan';
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const cabangSelect = document.getElementById('cabang_id');
            const userSelect = document.getElementById('user_id');
            const selectedUser = '{{ request('user_id') }}';

            function loadUsers(cabangId) {
                userSelect.innerHTML = '<option value="">Pilih Akun</option>';
                if (!cabangId) return;
                fetch(`/laporan-bank-admin/get-users-by-cabang/${cabangId}`)
                    .then(res => res.json())
                    .then(data => {
                        data.forEach(user => {
                            const opt = document.createElement('option');
                            opt.value = user.id;
                            opt.textContent = user.name;
                            if (user.id == selectedUser) opt.selected = true;
                            userSelect.appendChild(opt);
                        });
                    });
            }

            cabangSelect.addEventListener('change', function() {
                loadUsers(this.value);
            });

            if (cabangSelect.value) loadUsers(cabangSelect.value);
        });
    </script>
@endsection
