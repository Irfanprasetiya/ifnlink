@extends('layouts.app')

@section('title', 'Riwayat Pembayaran | Omzetly.id')

@section('container')
    @php
        $activeStatus = request('status', 'semua');
        $hasActiveFilter =
            request()->filled('search') ||
            ($activeStatus && $activeStatus !== 'semua') ||
            request()->filled('start_date') ||
            request()->filled('end_date');
    @endphp

    <div class="relative w-full space-y-3">

        {{-- Header --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Pembayaran</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Pantau seluruh transaksi langganan tenant yang diproses melalui Midtrans.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('developer.pembayaran.export.pdf') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
                    class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-sm font-bold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export PDF</span>
                </a>
            </div>
        </div>

        {{-- KPI Summary & Quick Status Filter --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            {{-- Total Pemasukan Lunas --}}
            <div class="col-span-2 lg:col-span-1 bg-slate-900 text-white p-4 rounded-2xl border border-slate-800 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    {{ $hasActiveFilter ? 'Lunas (Terfilter)' : 'Total Pemasukan' }}
                </p>
                <p class="text-lg sm:text-xl font-black text-emerald-400 mt-1 tabular-nums">
                    Rp
                    {{ number_format($hasActiveFilter ? $stats['filtered_revenue'] : $stats['total_revenue'], 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 mt-1">
                    Dari {{ number_format($stats['success'], 0, ',', '.') }} transaksi lunas
                </p>
            </div>

            {{-- Filter: Lunas --}}
            <a href="{{ route('developer.pembayaran.index', array_merge(request()->except('page'), ['status' => 'confirmed'])) }}"
                class="p-4 rounded-2xl border transition shadow-sm {{ $activeStatus === 'confirmed' ? 'bg-emerald-50 border-emerald-400 ring-1 ring-emerald-400' : 'bg-white border-slate-200 hover:border-emerald-300' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Lunas</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </div>
                <p class="text-2xl font-black text-slate-900 mt-1.5 tabular-nums">{{ $stats['success'] }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Klik untuk filter</p>
            </a>

            {{-- Filter: Pending --}}
            <a href="{{ route('developer.pembayaran.index', array_merge(request()->except('page'), ['status' => 'pending'])) }}"
                class="p-4 rounded-2xl border transition shadow-sm {{ $activeStatus === 'pending' ? 'bg-amber-50 border-amber-400 ring-1 ring-amber-400' : 'bg-white border-slate-200 hover:border-amber-300' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Pending</span>
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                </div>
                <p class="text-2xl font-black text-slate-900 mt-1.5 tabular-nums">{{ $stats['pending'] }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Menunggu bayar</p>
            </a>

            {{-- Filter: Gagal / Expired --}}
            <a href="{{ route('developer.pembayaran.index', array_merge(request()->except('page'), ['status' => 'expired'])) }}"
                class="p-4 rounded-2xl border transition shadow-sm {{ in_array($activeStatus, ['failed', 'expired']) ? 'bg-rose-50 border-rose-400 ring-1 ring-rose-400' : 'bg-white border-slate-200 hover:border-rose-300' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-700">Gagal / Expired</span>
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                </div>
                <p class="text-2xl font-black text-slate-900 mt-1.5 tabular-nums">{{ $stats['failed'] }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Kedaluwarsa / ditolak</p>
            </a>

            {{-- Filter: Dibatalkan --}}
            <a href="{{ route('developer.pembayaran.index', array_merge(request()->except('page'), ['status' => 'cancelled'])) }}"
                class="p-4 rounded-2xl border transition shadow-sm {{ $activeStatus === 'cancelled' ? 'bg-slate-100 border-slate-400 ring-1 ring-slate-400' : 'bg-white border-slate-200 hover:border-slate-300' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Dibatalkan</span>
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                </div>
                <p class="text-2xl font-black text-slate-900 mt-1.5 tabular-nums">{{ $stats['cancelled'] }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Batal oleh user</p>
            </a>
        </div>

        {{-- Filter Bar --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
            <form method="GET" action="{{ route('developer.pembayaran.index') }}"
                class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">

                {{-- Pencarian --}}
                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Cari Transaksi / Tenant</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Nama toko, pemilik, atau Order ID..."
                            class="w-full bg-slate-50 border border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl pl-9 pr-4 py-2.5 text-sm">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                {{-- Status --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Status</label>
                    <select name="status"
                        class="w-full bg-slate-50 border border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="semua" {{ $activeStatus === 'semua' ? 'selected' : '' }}>Semua Status</option>
                        <option value="confirmed" {{ $activeStatus === 'confirmed' ? 'selected' : '' }}>Lunas</option>
                        <option value="pending" {{ $activeStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="expired" {{ $activeStatus === 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="failed" {{ $activeStatus === 'failed' ? 'selected' : '' }}>Gagal</option>
                        <option value="cancelled" {{ $activeStatus === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                {{-- Rentang Tanggal --}}
                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Rentang Tanggal</label>
                    <div class="flex items-center gap-2">
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="w-full bg-slate-50 border border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl px-3 py-2.5 text-sm">
                        <span class="text-slate-400 text-xs font-bold shrink-0">s/d</span>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                            class="w-full bg-slate-50 border border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl px-3 py-2.5 text-sm">
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-sm font-bold shadow-sm transition">
                        Filter
                    </button>
                    @if ($hasActiveFilter)
                        <a href="{{ route('developer.pembayaran.index') }}"
                            class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-bold transition"
                            title="Reset Filter">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Daftar Pembayaran --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            {{-- Tampilan Mobile (< md) --}}
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($pembayarans as $p)
                    @php
                        $metodeLabel = match ($p->metode) {
                            'bank_transfer', 'echannel' => 'Transfer Bank',
                            'gopay' => 'GoPay',
                            'shopeepay' => 'ShopeePay',
                            'qris' => 'QRIS',
                            'qris_manual' => 'QRIS Manual',
                            'credit_card' => 'Kartu Kredit',
                            'midtrans' => 'Midtrans Online',
                            default => ucfirst(str_replace('_', ' ', $p->metode ?? '-')),
                        };
                    @endphp
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-bold text-slate-900 text-sm">{{ $p->tenant->nama_toko ?? '-' }}</p>
                                <p class="font-mono text-[11px] text-slate-500 mt-0.5">{{ $p->order_id ?? '-' }}</p>
                            </div>

                            @if (in_array($p->status, ['confirmed', 'settlement', 'capture', 'success']))
                                <span
                                    class="text-[10px] bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-full font-bold">LUNAS</span>
                            @elseif ($p->status == 'pending')
                                <span
                                    class="text-[10px] bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-full font-bold">PENDING</span>
                            @elseif ($p->status == 'cancelled')
                                <span
                                    class="text-[10px] bg-slate-100 text-slate-600 border border-slate-200 px-2.5 py-1 rounded-full font-bold">DIBATALKAN</span>
                            @elseif (in_array($p->status, ['failed', 'deny']))
                                <span
                                    class="text-[10px] bg-rose-50 text-rose-700 border border-rose-200 px-2.5 py-1 rounded-full font-bold">GAGAL</span>
                            @elseif (in_array($p->status, ['expired', 'expire']))
                                <span
                                    class="text-[10px] bg-orange-50 text-orange-700 border border-orange-200 px-2.5 py-1 rounded-full font-bold">EXPIRED</span>
                            @else
                                <span
                                    class="text-[10px] bg-slate-100 text-slate-700 px-2.5 py-1 rounded-full font-bold">{{ strtoupper($p->status) }}</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $p->plan->nama_paket ?? '-' }} &bull; {{ $metodeLabel }}</span>
                            <span>{{ $p->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <span class="font-extrabold text-slate-900 text-sm tabular-nums">
                                Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('developer.pembayaran.show', $p->id) }}"
                                class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                                Lihat Detail &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-12 px-4 text-center text-slate-400 text-sm">
                        Belum ada data pembayaran yang sesuai.
                    </div>
                @endforelse
            </div>

            {{-- Tampilan Desktop (≥ md) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead
                        class="bg-slate-50/80 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-4">#</th>
                            <th class="px-5 py-4">Nama Toko</th>
                            <th class="px-5 py-4">Paket</th>
                            <th class="px-5 py-4 text-right">Nominal</th>
                            <th class="px-5 py-4">Metode</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4">Order ID</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($pembayarans as $p)
                            @php
                                $metodeLabel = match ($p->metode) {
                                    'bank_transfer', 'echannel' => 'Transfer Bank',
                                    'gopay' => 'GoPay',
                                    'shopeepay' => 'ShopeePay',
                                    'qris' => 'QRIS',
                                    'qris_manual' => 'QRIS Manual',
                                    'credit_card' => 'Kartu Kredit',
                                    'midtrans' => 'Midtrans Online',
                                    default => ucfirst(str_replace('_', ' ', $p->metode ?? '-')),
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-4 font-semibold text-slate-500 tabular-nums">
                                    {{ $loop->iteration + ($pembayarans->currentPage() - 1) * $pembayarans->perPage() }}
                                </td>
                                <td class="px-5 py-4">
                                    @if ($p->tenant)
                                        <a href="{{ route('developer.pelanggan.show', $p->tenant->id_tenant) }}"
                                            class="font-bold text-slate-800 hover:text-indigo-600 transition-colors">
                                            {{ $p->tenant->nama_toko }}
                                        </a>
                                        <p class="text-[11px] text-slate-400">{{ $p->tenant->nama_pemilik ?? '' }}</p>
                                    @else
                                        <span class="font-bold text-slate-400">Tenant Dihapus</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        {{ $p->plan->nama_paket ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right font-extrabold text-slate-900 tabular-nums">
                                    Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 text-slate-600 font-medium">
                                    {{ $metodeLabel }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if (in_array($p->status, ['confirmed', 'settlement', 'capture', 'success']))
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold">
                                            LUNAS
                                        </span>
                                    @elseif ($p->status == 'pending')
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] bg-amber-50 text-amber-700 border border-amber-200 font-bold">
                                            PENDING
                                        </span>
                                    @elseif ($p->status == 'cancelled')
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] bg-slate-100 text-slate-600 border border-slate-200 font-bold">
                                            DIBATALKAN
                                        </span>
                                    @elseif (in_array($p->status, ['failed', 'deny']))
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] bg-rose-50 text-rose-700 border border-rose-200 font-bold">
                                            GAGAL
                                        </span>
                                    @elseif (in_array($p->status, ['expired', 'expire']))
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] bg-orange-50 text-orange-700 border border-orange-200 font-bold">
                                            EXPIRED
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] bg-slate-100 text-slate-700 font-bold">
                                            {{ strtoupper($p->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-slate-600">
                                    {{ $p->order_id ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-slate-600 text-xs">
                                    {{ $p->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('developer.pembayaran.show', $p->id) }}"
                                        class="inline-flex items-center justify-center px-3 py-1.5 bg-white border border-slate-300 text-slate-700 text-xs font-bold rounded-lg shadow-sm hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-14 text-slate-400">
                                    <p class="font-bold text-slate-600">Tidak ada data pembayaran</p>
                                    <p class="text-xs mt-1">Coba ubah kata kunci pencarian atau reset filter yang aktif.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pembayarans->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                    {{ $pembayarans->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
