@extends('layouts.frontend.app')

@section('title', 'Laporan Penjualan')

@section('container')
    @php
        $listPenjualan = $penjualans ?? collect();
        $startFormatted = !empty($startDate)
            ? \Carbon\Carbon::parse($startDate)->locale('id')->translatedFormat('d M Y')
            : '-';
        $endFormatted = !empty($endDate)
            ? \Carbon\Carbon::parse($endDate)->locale('id')->translatedFormat('d M Y')
            : '-';
    @endphp

    <div class="w-full space-y-4 pb-24 sm:pb-12">

        {{-- HEADER & FILTER --}}
        <div class="bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div
                class="px-4 py-3.5 sm:px-5 bg-slate-100/80 border-b border-slate-200 flex items-center justify-between gap-2">
                <div>
                    <h1 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Laporan Penjualan</h1>
                    <p class="text-xs font-medium text-slate-600 mt-0.5 tabular-nums">
                        Periode: <strong class="text-slate-900">{{ $startFormatted }} &ndash; {{ $endFormatted }}</strong>
                    </p>
                </div>

                <a href="{{ route('pos.laporan.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                    class="inline-flex items-center gap-1.5 bg-rose-600 hover:bg-rose-700 text-white px-3.5 py-2 rounded-lg text-xs font-bold shrink-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3M3 17v1a2 2 0 002 2h14a2 2 0 002-2v-1M3 7v1a2 2 0 002 2h14a2 2 0 002-2V7M3 7a2 2 0 012-2h14a2 2 0 012 2v0" />
                    </svg>
                    <span>Export PDF</span>
                </a>
            </div>

            <form method="GET" class="p-3.5 sm:p-4 bg-white">
                <div class="grid grid-cols-2 sm:flex sm:items-end gap-2.5">
                    <div>
                        <label for="start_date" class="block text-[11px] font-bold text-slate-700 mb-1">Dari Tanggal</label>
                        <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                    </div>
                    <div>
                        <label for="end_date" class="block text-[11px] font-bold text-slate-700 mb-1">Sampai Tanggal</label>
                        <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                    </div>
                    <button type="submit"
                        class="col-span-2 sm:w-auto bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 sm:py-2 rounded-lg text-xs sm:text-sm font-bold">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        {{-- RINGKASAN ANGKA TEGAS --}}
        <div
            class="bg-white rounded-xl border border-slate-300 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 grid grid-cols-2 sm:grid-cols-3 overflow-hidden">
            <div class="p-3.5 sm:p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Transaksi</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-0.5">
                    {{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="p-3.5 sm:p-4 border-l border-slate-200 sm:border-l-0">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Item Terjual</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-0.5">
                    {{ number_format($totalProdukTerjual ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="col-span-2 sm:col-span-1 p-3.5 sm:p-4 bg-blue-50/50">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#1d62fb]">Total Penjualan</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-0.5">
                    Rp {{ number_format($totalPenjualan ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- TABEL DESKTOP --}}
        <div class="hidden lg:block bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-100/80 flex items-center justify-between">
                <h2 class="font-extrabold text-slate-900 text-sm">Rincian Transaksi</h2>
                <span class="text-xs font-bold text-slate-600 tabular-nums">{{ $listPenjualan->count() }} Nota</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead
                        class="bg-slate-50 text-[11px] font-extrabold uppercase text-slate-700 border-b border-slate-300">
                        <tr>
                            <th class="px-4 py-3 text-center">No</th>
                            <th class="px-4 py-3">ID Transaksi</th>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3 text-right">Harga</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                            <th class="px-4 py-3 text-right">Diskon</th>
                            <th class="px-4 py-3 text-right">Total Akhir</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @php $no = 1; @endphp
                        @forelse($listPenjualan as $p)
                            @foreach ($p->details ?? [] as $d)
                                <tr class="{{ $loop->first ? 'border-t-2 border-t-slate-200' : '' }}">
                                    <td class="px-4 py-3 text-center font-medium text-slate-600 tabular-nums">
                                        {{ $no++ }}</td>
                                    <td class="px-4 py-3">
                                        @if ($loop->first)
                                            <span
                                                class="font-mono text-xs font-bold bg-slate-100 border border-slate-300 text-slate-900 px-2 py-0.5 rounded">
                                                {{ $p->kode_transaksi ?? 'TRX-' . str_pad($p->id, 5, '0', STR_PAD_LEFT) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs font-medium text-slate-600 tabular-nums">
                                        {{ $loop->first ? optional($p->created_at)->locale('id')->translatedFormat('d M H:i') ?? '-' : '' }}
                                    </td>
                                    <td class="px-4 py-3 font-bold text-slate-900">{{ $d->voucher->nama_produk ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-xs font-medium text-slate-600">
                                        {{ $d->voucher->kategori->nama_kategori ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-slate-800 tabular-nums">
                                        {{ $d->qty ?? 0 }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-700 tabular-nums">
                                        Rp {{ number_format($d->harga_satuan ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold text-slate-800 tabular-nums">
                                        Rp {{ number_format($d->subtotal ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-rose-600 text-xs font-bold tabular-nums">
                                        @if ($loop->first && ($p->diskon ?? 0) > 0)
                                            -Rp {{ number_format($p->diskon, 0, ',', '.') }}
                                        @elseif ($loop->first)
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right tabular-nums">
                                        @if ($loop->first)
                                            <span
                                                class="bg-emerald-50 border border-emerald-300 text-emerald-800 font-extrabold px-2.5 py-0.5 rounded">
                                                Rp {{ number_format($p->total_setelah_diskon ?? 0, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if ($loop->first)
                                            <a href="{{ route('pos.struk', $p->kode_transaksi) }}" target="_blank"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-bold">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                                Struk
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-14 font-bold text-slate-600 text-sm">
                                    Tidak ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- MOBILE CARDS (ACCORDION RINGKAS + STRUK CEPAT) --}}
        <div class="lg:hidden space-y-2.5">
            @php $noMobile = 1; @endphp
            @forelse($listPenjualan as $p)
                @php
                    $details = $p->details ?? collect();
                    $itemCount = $details->sum('qty');
                @endphp
                <div x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }" class="bg-white border border-slate-300 rounded-xl overflow-hidden">

                    {{-- Baris Utama: Klik untuk Buka/Tutup Item --}}
                    <div @click="open = !open" class="p-3.5 cursor-pointer select-none">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span
                                    class="bg-slate-900 text-white text-[10px] font-bold px-2 py-0.5 rounded tabular-nums shrink-0">
                                    #{{ $noMobile++ }}
                                </span>
                                <span class="font-mono text-xs font-extrabold text-slate-900 truncate">
                                    {{ $p->kode_transaksi ?? 'TRX-' . str_pad($p->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-500 tabular-nums shrink-0">
                                {{ optional($p->created_at)->locale('id')->translatedFormat('d M, H:i') ?? '-' }}
                            </span>
                        </div>

                        <div class="mt-2.5 flex items-end justify-between gap-2">
                            <div>
                                <p class="text-xs font-semibold text-slate-600 tabular-nums">
                                    {{ $details->count() }} Produk ({{ $itemCount }} Item)
                                    @if (($p->diskon ?? 0) > 0)
                                        <span class="text-rose-600 font-bold">&bull; Diskon -Rp
                                            {{ number_format($p->diskon, 0, ',', '.') }}</span>
                                    @endif
                                </p>
                                <p class="text-base font-black text-emerald-700 tabular-nums mt-0.5">
                                    Rp {{ number_format($p->total_setelah_diskon ?? 0, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0" @click.stop>
                                <a href="{{ route('pos.struk', $p->kode_transaksi) }}" target="_blank"
                                    class="inline-flex items-center gap-1 bg-slate-900 text-white font-bold px-3 py-1.5 rounded-lg text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    Struk
                                </a>
                                <button type="button" @click="open = !open" aria-label="Rincian item"
                                    class="p-1.5 rounded-lg border border-slate-300 bg-slate-50 text-slate-700">
                                    <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Rincian Produk (Collapsible) --}}
                    <div x-show="open" x-cloak
                        class="border-t border-slate-200 bg-slate-50/70 px-3.5 py-2.5 divide-y divide-slate-200/80">
                        @foreach ($details as $d)
                            <div class="py-2 first:pt-0.5 last:pb-0.5 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 truncate">{{ $d->voucher->nama_produk ?? '-' }}</p>
                                    <p class="text-[11px] font-medium text-slate-600 tabular-nums">
                                        {{ $d->qty ?? 0 }} x Rp {{ number_format($d->harga_satuan ?? 0, 0, ',', '.') }}
                                        @if ($d->voucher?->kategori?->nama_kategori)
                                            &bull; {{ $d->voucher->kategori->nama_kategori }}
                                        @endif
                                    </p>
                                </div>
                                <span class="font-extrabold text-slate-900 tabular-nums shrink-0">
                                    Rp {{ number_format($d->subtotal ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white border border-slate-300 rounded-xl py-12 px-4 text-center">
                    <p class="text-sm font-bold text-slate-700">Tidak ada transaksi pada periode ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
