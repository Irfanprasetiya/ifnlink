@extends('layouts.app')

@section('title', 'Stok Menipis')

@section('container')
    @php
        $listStok = collect($stokMenipis ?? []);
        $jumlahHabis = $listStok->filter(fn($s) => ($s->stok ?? 0) <= 0)->count();
        $jumlahMenipis = $listStok->count() - $jumlahHabis;
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 pb-28 space-y-4">

        {{-- HEADER & AKSI UTAMA --}}
        <div class="bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div
                class="px-4 py-3.5 sm:px-5 bg-slate-100/80 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-rose-600 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-extrabold text-slate-950 tracking-tight">Peringatan Stok
                            Menipis</h1>
                        <p class="text-xs font-medium text-slate-600 mt-0.5">
                            Produk dengan sisa stok &le; 5 unit yang perlu segera diisi ulang
                        </p>
                    </div>
                </div>

                <a href="{{ route('barang_masuk.index') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-[#1d62fb] hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg text-xs sm:text-sm font-bold shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Input Barang Masuk</span>
                </a>
            </div>

            {{-- RINGKASAN ANGKA --}}
            <div class="grid grid-cols-3 divide-x divide-slate-200 bg-white">
                <div class="p-3.5 sm:p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Perlu Restock</p>
                    <p class="text-xl sm:text-2xl font-black text-slate-950 tabular-nums mt-0.5">
                        {{ number_format($listStok->count(), 0, ',', '.') }}
                    </p>
                </div>
                <div class="p-3.5 sm:p-4 bg-rose-50/60">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Stok Habis (0)</p>
                    <p class="text-xl sm:text-2xl font-black text-rose-700 tabular-nums mt-0.5">
                        {{ number_format($jumlahHabis, 0, ',', '.') }}
                    </p>
                </div>
                <div class="p-3.5 sm:p-4 bg-amber-50/50">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Menipis (1&ndash;5)</p>
                    <p class="text-xl sm:text-2xl font-black text-amber-800 tabular-nums mt-0.5">
                        {{ number_format($jumlahMenipis, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- TABEL DESKTOP --}}
        <div class="hidden lg:block bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-100/80 flex items-center justify-between">
                <h2 class="font-extrabold text-slate-950 text-sm">Rincian Produk Perlu Restock</h2>
                <span class="text-xs font-bold text-slate-600 tabular-nums">{{ $listStok->count() }} Produk</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-300 text-[11px] font-extrabold uppercase tracking-wider text-slate-700">
                        <tr>
                            <th class="px-4 py-3 text-center w-14">No</th>
                            <th class="px-4 py-3">Nama Produk</th>
                            <th class="px-4 py-3">Cabang Pengelola</th>
                            <th class="px-4 py-3 text-center">Sisa Stok</th>
                            <th class="px-4 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse($listStok as $stok)
                            @php $isHabis = ($stok->stok ?? 0) <= 0; @endphp
                            <tr class="{{ $isHabis ? 'bg-rose-50/40' : 'bg-white' }}">
                                <td class="px-4 py-3 text-center font-semibold text-slate-600 tabular-nums">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-4 py-3 font-bold text-slate-950">
                                    {{ $stok->voucher->nama_produk ?? '-' }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-700">
                                    {{ $stok->cabang->nama_cabang ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums">
                                    <span
                                        class="inline-block min-w-[2.5rem] font-black px-2.5 py-1 rounded-md border {{ $isHabis ? 'bg-rose-600 text-white border-rose-700' : 'bg-amber-50 text-amber-900 border-amber-300' }}">
                                        {{ $stok->stok ?? 0 }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if ($isHabis)
                                        <span
                                            class="inline-block px-2.5 py-1 rounded-md text-[11px] font-extrabold uppercase tracking-wider bg-rose-100 text-rose-800 border border-rose-300">
                                            Habis
                                        </span>
                                    @else
                                        <span
                                            class="inline-block px-2.5 py-1 rounded-md text-[11px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-300">
                                            Menipis
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-14 text-center">
                                    <p class="text-sm font-extrabold text-emerald-700">Semua stok produk dalam kondisi aman.
                                    </p>
                                    <p class="text-xs font-medium text-slate-500 mt-1">Tidak ada produk dengan sisa stok
                                        &le; 5.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KARTU MOBILE --}}
        <div class="lg:hidden space-y-2.5">
            @forelse($listStok as $stok)
                @php $isHabis = ($stok->stok ?? 0) <= 0; @endphp
                <div class="bg-white border {{ $isHabis ? 'border-rose-300' : 'border-slate-300' }} rounded-xl p-3.5">
                    <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-200">
                        <div class="flex items-center gap-2 min-w-0">
                            <span
                                class="bg-slate-900 text-white text-[10px] font-bold px-2 py-0.5 rounded tabular-nums shrink-0">
                                #{{ $loop->iteration }}
                            </span>
                            <span class="text-xs font-bold text-slate-700 truncate">
                                {{ $stok->cabang->nama_cabang ?? '-' }}
                            </span>
                        </div>

                        @if ($isHabis)
                            <span
                                class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-rose-600 text-white shrink-0">
                                Habis
                            </span>
                        @else
                            <span
                                class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-300 shrink-0">
                                Menipis
                            </span>
                        @endif
                    </div>

                    <div class="pt-2.5 flex items-center justify-between gap-3">
                        <p class="font-bold text-slate-950 text-sm leading-snug">
                            {{ $stok->voucher->nama_produk ?? '-' }}
                        </p>

                        <div class="text-right shrink-0">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Sisa</span>
                            <span
                                class="inline-block mt-0.5 font-black text-base tabular-nums px-2.5 py-0.5 rounded-lg border {{ $isHabis ? 'bg-rose-600 text-white border-rose-700' : 'bg-amber-50 text-amber-900 border-amber-300' }}">
                                {{ $stok->stok ?? 0 }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-slate-300 rounded-xl py-12 px-4 text-center">
                    <p class="text-sm font-extrabold text-emerald-700">Semua stok produk aman.</p>
                    <p class="text-xs font-medium text-slate-500 mt-1">Tidak ada produk dengan sisa stok &le; 5.</p>
                </div>
            @endforelse
        </div>

    </div>
@endsection
