@extends('layouts.frontend.app')

@section('container')
    @php
        $todayTrx = (int) ($todayTrx ?? 0);
        $yesterdayTrx = (int) ($yesterdayTrx ?? 0);
        $todayPos = (int) ($todayPos ?? 0);
        $todayPosTotal = (float) ($todayPosTotal ?? 0);
        $saldoAkhirKas = (float) ($saldoAkhirKas ?? 0);
        $tambahanKas = (float) ($tambahanKas ?? 0);
        $penguranganKas = (float) ($penguranganKas ?? 0);
        $totalTarikTunai = (float) ($totalTarikTunai ?? 0);
        $totalTransfer = (float) ($totalTransfer ?? 0);

        $trxDiff = $todayTrx - $yesterdayTrx;
        $trxUp = $trxDiff > 0;
        $trxDown = $trxDiff < 0;
    @endphp

    <section class="safe-bottom pb-24 mt-2 px-1 sm:px-2">
        <div class="mb-8">

            {{-- Header --}}
            <div class="mb-4">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900">
                    Ringkasan Hari Ini
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">Aktivitas transaksi toko hari ini</p>
            </div>

            {{-- Saldo Kas Utama (Hero Card selaras biru primer) --}}
            <a href="{{ route('transaksi-bank') }}" data-nav-link
                class="touch-manipulation block bg-[#1d62fb] hover:bg-blue-700 active:bg-blue-800 rounded-xl p-4 sm:p-5 mb-3.5 text-white group">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-blue-100 mb-1">
                            Saldo Kas Utama
                        </p>
                        <p class="text-2xl sm:text-3xl font-bold tracking-tight truncate tabular-nums">
                            Rp {{ number_format($saldoAkhirKas, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="shrink-0 flex items-center gap-1 text-xs font-medium text-blue-100 group-hover:text-white">
                        <span class="hidden sm:inline">Lihat mutasi</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </div>
            </a>

            {{-- Grid 1: Transaksi & Perbandingan --}}
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-slate-500 mb-2.5">Total Transaksi</p>
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="text-2xl font-bold text-slate-900 tabular-nums">
                            {{ $todayTrx }}
                        </p>
                        @if ($todayTrx > 0)
                            <span class="text-xs font-medium text-slate-400">transaksi</span>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col justify-between">
                    <p class="text-xs font-medium text-slate-500 mb-2.5">Kemarin</p>
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="text-2xl font-bold text-slate-900 tabular-nums">
                            {{ $yesterdayTrx > 0 ? $yesterdayTrx : '-' }}
                        </p>
                        @if ($trxDiff != 0 && $yesterdayTrx > 0)
                            <span
                                class="text-xs font-semibold tabular-nums {{ $trxUp ? 'text-emerald-700' : 'text-rose-600' }}">
                                {{ $trxUp ? '+' : '' }}{{ $trxDiff }}
                            </span>
                        @elseif($yesterdayTrx > 0)
                            <span class="text-xs font-medium text-slate-400">sama</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Grid 2: POS --}}
            <div class="grid grid-cols-2 gap-3 mb-3">
                <a href="{{ route('pos.index') }}" data-nav-link
                    class="touch-manipulation bg-white rounded-xl border border-slate-200 p-4 flex flex-col justify-between hover:border-slate-300 active:bg-slate-50">
                    <div class="flex items-center justify-between mb-2.5">
                        <p class="text-xs font-medium text-slate-500">Transaksi POS</p>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-900 tabular-nums">
                        {{ $todayPos }}
                    </p>
                </a>

                <a href="{{ route('pos.laporan') }}" data-nav-link
                    class="touch-manipulation bg-white rounded-xl border border-slate-200 p-4 flex flex-col justify-between hover:border-slate-300 active:bg-slate-50">
                    <div class="flex items-center justify-between mb-2.5">
                        <p class="text-xs font-medium text-slate-500">Omzet POS</p>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                    <p class="text-base sm:text-lg font-bold text-slate-900 truncate tabular-nums">
                        Rp {{ number_format($todayPosTotal, 0, ',', '.') }}
                    </p>
                </a>
            </div>

            {{-- Grid 3: Rincian Arus Kas & Bank --}}
            <div
                class="bg-white rounded-xl border border-slate-200 divide-y md:divide-y-0 md:divide-x divide-slate-100 grid grid-cols-2 md:grid-cols-4">
                <div class="p-3.5 sm:p-4 border-r border-slate-100 md:border-r-0">
                    <p class="text-xs font-medium text-slate-500 mb-1">Kas Masuk</p>
                    <p class="text-sm sm:text-base font-bold text-emerald-700 truncate tabular-nums">
                        Rp {{ number_format($tambahanKas, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-3.5 sm:p-4">
                    <p class="text-xs font-medium text-slate-500 mb-1">Kas Keluar</p>
                    <p class="text-sm sm:text-base font-bold text-rose-600 truncate tabular-nums">
                        Rp {{ number_format($penguranganKas, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-3.5 sm:p-4 border-r border-slate-100 md:border-r-0">
                    <p class="text-xs font-medium text-slate-500 mb-1">Tarik Tunai</p>
                    <p class="text-sm sm:text-base font-bold text-slate-900 truncate tabular-nums">
                        Rp {{ number_format($totalTarikTunai, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-3.5 sm:p-4">
                    <p class="text-xs font-medium text-slate-500 mb-1">Transfer</p>
                    <p class="text-sm sm:text-base font-bold text-slate-900 truncate tabular-nums">
                        Rp {{ number_format($totalTransfer, 0, ',', '.') }}
                    </p>
                </div>
            </div>

        </div>
    </section>

    <script>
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
    </script>
@endsection
