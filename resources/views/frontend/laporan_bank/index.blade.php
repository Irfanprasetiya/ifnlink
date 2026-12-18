@extends('layouts.frontend.app')

@section('container')
    @php
        $transaksis = $transaksis ?? collect();
        $tanggalFilter = request('tanggal');
        try {
            $tanggalValid = $tanggalFilter
                ? \Carbon\Carbon::parse($tanggalFilter, 'Asia/Jakarta')->toDateString()
                : \Carbon\Carbon::today('Asia/Jakarta')->toDateString();
        } catch (\Throwable $e) {
            $tanggalValid = \Carbon\Carbon::today('Asia/Jakarta')->toDateString();
        }
        $hasData = $transaksis->isNotEmpty();
    @endphp

    <section class="safe-bottom pb-24 mt-2 px-1 sm:px-0">
        <div class="max-w-7xl mx-auto space-y-4">

            {{-- Header & Tombol Rekap --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <div>
                    <h1 class="text-lg sm:text-xl font-bold text-slate-900">Laporan Harian</h1>
                    <p class="text-xs text-slate-700 mt-0.5 hidden sm:block">Laporan transaksi per bank dan kas</p>
                </div>

                <div class="shrink-0 w-full sm:w-auto">
                    <a href="{{ route('laporan-bank.rekap', ['tanggal' => $tanggalValid]) }}" data-nav-link
                        class="touch-manipulation w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold px-4 py-2.5 rounded-lg text-xs sm:text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Lihat Rekapitulasi
                    </a>
                </div>
            </div>

            {{-- Filter Box --}}
            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                <form method="GET" action="{{ route('laporan-bank') }}" class="flex flex-col sm:flex-row gap-3 items-end">
                    <div class="w-full sm:flex-1">
                        <label for="tanggal" class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Tanggal Laporan
                        </label>
                        <input type="date" name="tanggal" id="tanggal" value="{{ $tanggalValid }}"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-base sm:text-sm font-medium text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                    </div>
                    <div class="w-full sm:w-auto">
                        <button type="submit"
                            class="touch-manipulation w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#1d62fb] hover:bg-blue-700 active:bg-blue-800 text-white font-semibold px-5 py-2.5 rounded-lg text-sm">
                            Tampilkan Data
                        </button>
                    </div>
                </form>
            </div>

            {{-- Data List (Mobile: Desain 1 - 3 Kolom Sejajar, Desktop: Table) --}}
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">

                <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900">Detail Transaksi Harian</h2>
                    <span class="text-xs font-semibold text-slate-800 tabular-nums">{{ $transaksis->count() }} data</span>
                </div>

                @if ($hasData)
                    {{-- VIEW MOBILE: Desain 1 (Baris 1: Jenis & Bank | Baris 2: Nominal - Bayar - Saldo Akhir) --}}
                    <div class="block lg:hidden divide-y divide-slate-300">
                        @foreach ($transaksis as $index => $trx)
                            @php
                                $waktuCarbon = $trx->waktu_transaksi
                                    ? \Carbon\Carbon::parse($trx->waktu_transaksi)
                                    : null;
                                $adminJasa = isset($trx->laba_bersih)
                                    ? abs((float) $trx->laba_bersih)
                                    : abs((float) (($trx->bayar ?? 0) - ($trx->nominal ?? 0)));
                                $saldoKas = (float) ($trx->saldo_kas ?? 0);

                                $namaBank = strtolower(trim($trx->bank->nama_bank ?? ''));
                                $namaJenis = strtolower(trim($trx->jenis_transaksi->nama_transaksi ?? ''));
                                $isKasBank = ($trx->is_kas_row ?? false) || str_contains($namaBank, 'kas');
                                $isMutasiKas = $isKasBank || str_contains($namaJenis, 'kas');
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
                                            {{ number_format($trx->saldo_akhir ?? 0, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Baris Tambahan: Catatan, Admin / Jasa, dan Saldo Kas --}}
                                <div
                                    class="flex items-center justify-between gap-2 mt-2 pt-1.5 border-t border-slate-100 text-xs tabular-nums">
                                    <span class="text-slate-700 truncate">
                                        {{ $trx->keterangan ? 'Catatan: ' . $trx->keterangan : '' }}
                                    </span>

                                    <div class="flex items-center gap-3 shrink-0 ml-auto">
                                        <span class="font-bold text-emerald-700">
                                            Admin {{ number_format($adminJasa, 0, ',', '.') }}
                                        </span>

                                        @if ($isMutasiKas)
                                            <span class="text-slate-800">
                                                Kas: <strong
                                                    class="font-bold {{ $saldoKas >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">{{ number_format($saldoKas, 0, ',', '.') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- VIEW DESKTOP: Tabel --}}
                    <div class="hidden lg:block overflow-x-auto w-full">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-800">
                                    <th class="px-4 py-3 w-12 text-center">No</th>
                                    <th class="px-4 py-3">Waktu Transaksi</th>
                                    <th class="px-4 py-3">Jenis Transaksi</th>
                                    <th class="px-4 py-3">Bank</th>
                                    <th class="px-4 py-3 text-right">Nominal</th>
                                    <th class="px-4 py-3 text-right">Bayar</th>
                                    <th class="px-4 py-3 text-right">Admin / Jasa</th>
                                    <th class="px-4 py-3 text-right">Saldo Akhir</th>
                                    <th class="px-4 py-3 text-right">Saldo Kas</th>
                                    <th class="px-4 py-3">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 text-sm">
                                @foreach ($transaksis as $index => $trx)
                                    @php
                                        $waktuCarbon = $trx->waktu_transaksi
                                            ? \Carbon\Carbon::parse($trx->waktu_transaksi)
                                            : null;
                                        $adminJasa = isset($trx->laba_bersih)
                                            ? abs((float) $trx->laba_bersih)
                                            : abs((float) (($trx->bayar ?? 0) - ($trx->nominal ?? 0)));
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
                                        <td class="px-4 py-3 text-right font-bold tabular-nums text-emerald-700">
                                            Rp {{ number_format($adminJasa, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums">
                                            Rp {{ number_format($trx->saldo_akhir ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td
                                            class="px-4 py-3 text-right font-bold tabular-nums {{ $saldoKas >= 0 ? 'text-emerald-700 bg-emerald-50/40' : 'text-rose-600 bg-rose-50/40' }}">
                                            Rp {{ number_format($saldoKas, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-slate-800 max-w-[180px] truncate text-xs"
                                            title="{{ $trx->keterangan }}">
                                            {{ $trx->keterangan ?? '-' }}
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
                            Tidak ada data transaksi yang tercatat pada tanggal laporan yang dipilih.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </section>

    @if ($hasData)
        <button type="button" id="smartScrollBtn" aria-label="Gulir halaman"
            class="touch-manipulation lg:hidden fixed bottom-20 right-4 z-30 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-800 w-10 h-10 rounded-full border border-slate-300 shadow-sm flex items-center justify-center">
            <svg id="scrollIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 14l-7 7m0 0l-7-7m7 7V3">
                </path>
            </svg>
        </button>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                document.querySelectorAll('a[data-nav-link]').forEach(link => {
                    const prefetch = () => {
                        if (link.dataset.prefetched) return;
                        link.dataset.prefetched = '1';
                        const l = document.createElement('link');
                        l.rel = 'prefetch';
                        l.href = link.href;
                        document.head.appendChild(l);
                    };
                    link.addEventListener('pointerdown', prefetch, {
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
                    let scrollTicking = false;

                    const updateScrollBtn = () => {
                        const isScrollable = document.documentElement.scrollHeight > window.innerHeight + 120;
                        scrollBtn.classList.toggle('hidden', !isScrollable);

                        if (window.scrollY > 300) {
                            scrollIcon.style.transform = 'rotate(180deg)';
                            isPointingDown = false;
                        } else {
                            scrollIcon.style.transform = 'rotate(0deg)';
                            isPointingDown = true;
                        }
                        scrollTicking = false;
                    };

                    updateScrollBtn();
                    window.addEventListener('scroll', () => {
                        if (!scrollTicking) {
                            scrollTicking = true;
                            requestAnimationFrame(updateScrollBtn);
                        }
                    }, {
                        passive: true
                    });
                    window.addEventListener('resize', updateScrollBtn, {
                        passive: true
                    });

                    scrollBtn.addEventListener('click', () => {
                        window.scrollTo({
                            top: isPointingDown ? document.documentElement.scrollHeight : 0,
                            behavior: 'smooth'
                        });
                    });
                }
            });
        </script>
    @endif
@endsection
