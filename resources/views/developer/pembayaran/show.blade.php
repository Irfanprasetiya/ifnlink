@extends('layouts.app')

@section('title', 'Detail Pembayaran | Omzetly.id')

@section('container')
    @php
        $isPaid = in_array($pembayaran->status, ['confirmed', 'settlement', 'capture', 'success']);
        $isFailed = in_array($pembayaran->status, ['failed', 'deny']);
        $isExpired = in_array($pembayaran->status, ['expired', 'expire']);

        $metodeLabel = match ($pembayaran->metode) {
            'bank_transfer', 'echannel' => 'Transfer Bank (Virtual Account)',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'qris' => 'QRIS',
            'qris_manual' => 'QRIS Manual',
            'credit_card' => 'Kartu Kredit / Debit',
            'cstore' => 'Gerai Retail',
            'midtrans' => 'Pembayaran Online (Midtrans)',
            default => ucfirst(str_replace('_', ' ', $pembayaran->metode ?? '-')),
        };
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 sm:py-8 min-h-screen">
        <div class="max-w-3xl mx-auto space-y-6">

            {{-- Navigasi Kembali --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('developer.pembayaran.index') }}"
                    class="inline-flex items-center gap-2 text-sm font-bold text-slate-600 hover:text-indigo-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Riwayat Pembayaran</span>
                </a>

                @if ($pembayaran->tenant)
                    <a href="{{ route('developer.pelanggan.show', $pembayaran->tenant->id_tenant) }}"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 px-3 py-1.5 rounded-lg transition">
                        <span>Profil Tenant</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                @endif
            </div>

            {{-- Card Utama --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                {{-- Header Card --}}
                <div
                    class="p-6 sm:p-7 bg-slate-50/70 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Detail Transaksi</p>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1 font-mono">
                            #{{ $pembayaran->order_id ?? 'INV-' . str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT) }}
                        </h1>
                        <p class="text-xs text-slate-500 mt-1">
                            Dibuat pada {{ $pembayaran->created_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                        </p>
                    </div>

                    <div class="sm:text-right">
                        @if ($isPaid)
                            <span
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                LUNAS ({{ strtoupper($pembayaran->status) }})
                            </span>
                        @elseif ($pembayaran->status === 'pending')
                            <span
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                PENDING
                            </span>
                        @elseif ($pembayaran->status === 'cancelled')
                            <span
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-slate-200 text-slate-700 border border-slate-300">
                                DIBATALKAN
                            </span>
                        @elseif ($isExpired)
                            <span
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-orange-100 text-orange-800 border border-orange-200">
                                EXPIRED
                            </span>
                        @elseif ($isFailed)
                            <span
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-rose-100 text-rose-800 border border-rose-200">
                                GAGAL ({{ strtoupper($pembayaran->status) }})
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ strtoupper($pembayaran->status) }}
                            </span>
                        @endif

                        <p class="text-2xl sm:text-3xl font-black text-blue-600 mt-2.5 tabular-nums">
                            Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                {{-- Isi Rincian --}}
                <div class="p-6 sm:p-7 space-y-6">
                    {{-- Informasi Pelanggan & Paket --}}
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">
                            Informasi Pelanggan &amp; Paket
                        </h2>
                        <div
                            class="bg-slate-50/70 rounded-xl border border-slate-200/80 divide-y divide-slate-200/70 text-sm">
                            <div class="flex justify-between items-center px-4 py-3 gap-4">
                                <span class="text-slate-500">Nama Toko</span>
                                <span class="font-bold text-slate-900 text-right">
                                    {{ $pembayaran->tenant->nama_toko ?? 'Tenant Dihapus' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center px-4 py-3 gap-4">
                                <span class="text-slate-500">Nama Pemilik</span>
                                <span class="font-semibold text-slate-800 text-right">
                                    {{ $pembayaran->tenant->nama_pemilik ?? '-' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center px-4 py-3 gap-4">
                                <span class="text-slate-500">Paket Langganan</span>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ $pembayaran->plan->nama_paket ?? '-' }}
                                    @if ($pembayaran->plan?->durasi_hari)
                                        ({{ $pembayaran->plan->durasi_hari }} Hari)
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Log Teknis Midtrans --}}
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">
                            Data Teknis Payment Gateway
                        </h2>
                        <div
                            class="bg-slate-50/70 rounded-xl border border-slate-200/80 divide-y divide-slate-200/70 text-sm">
                            <div class="flex justify-between items-center px-4 py-3 gap-4">
                                <span class="text-slate-500">Order ID</span>
                                <span class="font-mono text-xs sm:text-sm font-semibold text-slate-800 text-right">
                                    {{ $pembayaran->order_id ?? '-' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center px-4 py-3 gap-4">
                                <span class="text-slate-500">Transaction ID</span>
                                <span class="font-mono text-xs sm:text-sm font-semibold text-slate-800 text-right">
                                    {{ $pembayaran->transaction_id ?? '-' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center px-4 py-3 gap-4">
                                <span class="text-slate-500">Metode Bayar</span>
                                <div class="text-right">
                                    <span class="font-bold text-slate-900">{{ $metodeLabel }}</span>
                                    @if ($pembayaran->metode)
                                        <span class="block font-mono text-[11px] text-slate-400">
                                            {{ $pembayaran->metode }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex justify-between items-center px-4 py-3 gap-4">
                                <span class="text-slate-500">Tanggal Bayar</span>
                                <span class="font-semibold text-slate-800 text-right">
                                    {{ $pembayaran->tanggal_bayar ? \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->locale('id')->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center px-4 py-3 gap-4">
                                <span class="text-slate-500">Tanggal Konfirmasi</span>
                                <span class="font-semibold text-slate-800 text-right">
                                    {{ $pembayaran->tanggal_konfirmasi ? \Carbon\Carbon::parse($pembayaran->tanggal_konfirmasi)->locale('id')->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                                </span>
                            </div>
                            <div
                                class="flex flex-col sm:flex-row sm:justify-between sm:items-start px-4 py-3 gap-1 sm:gap-4">
                                <span class="text-slate-500 shrink-0">Keterangan Sistem</span>
                                <span class="font-medium text-slate-700 sm:text-right break-words">
                                    {{ $pembayaran->keterangan ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
