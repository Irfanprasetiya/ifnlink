@extends('layouts.frontend.app')
@section('title', 'Laporan Setoran Harian')
@section('container')
    @php
        $saldoAwalKas = $saldoAwalKas ?? 0;
        $tambahanKas = $tambahanKas ?? 0;
        $penguranganKas = $penguranganKas ?? 0;
        $totalTransfer = $totalTransfer ?? 0;
        $totalTarikTunai = $totalTarikTunai ?? 0;
        $saldoAkhirKas = $saldoAkhirKas ?? 0;
        $saldoBank = $saldoBank ?? [];

        $posPenjualans = collect($posPenjualans ?? []);
        $totalPosNota = $totalPosNota ?? $posPenjualans->count();
        $totalPosItem = $totalPosItem ?? $posPenjualans->sum(fn($p) => collect($p->details ?? [])->sum('qty'));
        $totalPosPenjualan = $totalPosPenjualan ?? $posPenjualans->sum('total_setelah_diskon');
        $totalPosDiskon = $totalPosDiskon ?? $posPenjualans->sum('diskon');

        $bankNonKas = collect($saldoBank)->reject(fn($saldo, $bank) => strtolower(trim($bank)) === 'kas');
        $chartBankLabels = $bankNonKas->keys()->map(fn($b) => strtoupper($b))->values();
        $chartBankValues = $bankNonKas->values()->map(fn($v) => (float) $v)->values();
    @endphp

    <div class="w-full space-y-4 pb-24 mt-10 py-6">

        {{-- Header Laporan & Tombol Export --}}
        <div class="bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div class="p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-3.5">
                    <div class="w-11 h-11 bg-slate-900 text-white rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-base sm:text-xl font-extrabold text-slate-950 tracking-tight">
                                Laporan Setoran Harian
                            </h1>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-slate-100 text-slate-800 border border-slate-300 tabular-nums">
                                {{ \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y') }}
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 font-medium mt-1">
                            Petugas: <span class="font-bold text-slate-900">{{ $user->name ?? '-' }}</span>
                            <span class="mx-1.5 text-slate-300">&bull;</span>
                            Cabang: <span class="font-bold text-slate-900">{{ $user->cabang->nama_cabang ?? '-' }}</span>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full lg:w-auto">
                    <a href="{{ route('laporan-bank', ['tanggal' => $tanggal]) }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-white hover:bg-slate-100 text-slate-900 border border-slate-300 font-bold px-4 py-2.5 rounded-lg text-xs sm:text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali
                    </a>

                    <a href="{{ route('laporan-setoran.pdf', ['tanggal' => $tanggal, 'user_id' => $user->id ?? '']) }}"
                        class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold px-4 py-2.5 rounded-lg text-xs sm:text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v16h16V8l-4-4H4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 4v4h4" />
                        </svg>
                        Unduh PDF
                    </a>

                    <a href="{{ route('laporan-setoran.excel', ['tanggal' => $tanggal, 'user_id' => $user->id ?? '']) }}"
                        class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-lg text-xs sm:text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v3h16v-3" />
                        </svg>
                        Unduh Excel
                    </a>
                </div>
            </div>
        </div>

        {{-- Ringkasan Arus Kas --}}
        <div class="bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div class="px-4 py-3 sm:px-5 bg-slate-100 border-b border-slate-300">
                <h2 class="text-xs sm:text-sm font-extrabold text-slate-950 uppercase tracking-wider">Ringkasan Arus Kas
                </h2>
            </div>

            <div class="p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <div class="bg-white rounded-lg border border-slate-300 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Saldo Awal Kas</span>
                        <span
                            class="w-7 h-7 rounded-md bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-black text-slate-950 tabular-nums">
                        Rp {{ number_format($saldoAwalKas, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white rounded-lg border border-slate-300 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Tambahan Kas</span>
                        <span
                            class="w-7 h-7 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-black text-slate-950 tabular-nums">
                        Rp {{ number_format($tambahanKas, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white rounded-lg border border-slate-300 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Pengurangan Kas</span>
                        <span
                            class="w-7 h-7 rounded-md bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-black text-slate-950 tabular-nums">
                        Rp {{ number_format($penguranganKas, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white rounded-lg border border-slate-300 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Total Transfer</span>
                        <span
                            class="w-7 h-7 rounded-md bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-black text-slate-950 tabular-nums">
                        Rp {{ number_format($totalTransfer, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white rounded-lg border border-slate-300 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Total Tarik Tunai</span>
                        <span
                            class="w-7 h-7 rounded-md bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-black text-slate-950 tabular-nums">
                        Rp {{ number_format($totalTarikTunai, 0, ',', '.') }}
                    </p>
                </div>

                <div
                    class="bg-slate-900 rounded-lg border-2 border-slate-950 p-4 flex flex-col justify-between text-white">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-200">
                            Saldo Akhir Kas
                        </span>
                        <span
                            class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-white text-slate-950">
                            Setoran Fisik
                        </span>
                    </div>
                    <p class="text-xl sm:text-2xl font-black text-white tabular-nums">
                        Rp {{ number_format($saldoAkhirKas, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Laporan Penjualan POS --}}
        <div class="bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div class="px-4 py-3 sm:px-5 bg-slate-100 border-b border-slate-300 flex items-center justify-between gap-2">
                <h2 class="text-xs sm:text-sm font-extrabold text-slate-950 uppercase tracking-wider">Laporan Penjualan POS
                </h2>
                <a href="{{ route('pos.laporan', ['start_date' => $tanggal, 'end_date' => $tanggal]) }}"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#1d62fb] hover:bg-blue-700 text-xs font-bold text-white shrink-0">
                    Detail POS &rarr;
                </a>
            </div>

            <div class="p-4 sm:p-5 grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="bg-white rounded-lg border border-slate-300 p-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Nota POS</span>
                    <p class="text-lg sm:text-xl font-black text-slate-950 tabular-nums mt-1.5">
                        {{ number_format($totalPosNota, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white rounded-lg border border-slate-300 p-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Item Terjual</span>
                    <p class="text-lg sm:text-xl font-black text-slate-950 tabular-nums mt-1.5">
                        {{ number_format($totalPosItem, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white rounded-lg border border-slate-300 p-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Total Diskon</span>
                    <p class="text-lg sm:text-xl font-black text-rose-600 tabular-nums mt-1.5">
                        Rp {{ number_format($totalPosDiskon, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-blue-50 rounded-lg border-2 border-[#1d62fb] p-4">
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#1d62fb]">Omzet POS</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-extrabold uppercase bg-[#1d62fb] text-white">
                            Kasir
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-black text-slate-950 tabular-nums mt-1.5">
                        Rp {{ number_format($totalPosPenjualan, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Saldo Akhir Per Rekening Bank --}}
        <div class="bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div class="px-4 py-3 sm:px-5 bg-slate-100 border-b border-slate-300">
                <h2 class="text-xs sm:text-sm font-extrabold text-slate-950 uppercase tracking-wider">Saldo Akhir Rekening
                    Bank</h2>
            </div>

            <div class="p-4 sm:p-5">
                @if ($bankNonKas->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($bankNonKas as $bank => $saldo)
                            <div
                                class="bg-white rounded-lg p-4 border border-slate-300 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-slate-600 uppercase tracking-wider truncate">
                                        {{ $bank }}
                                    </p>
                                    <p class="text-base sm:text-lg font-black text-slate-950 tabular-nums mt-1">
                                        Rp {{ number_format($saldo, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div
                                    class="w-9 h-9 rounded-lg bg-slate-100 border border-slate-300 text-slate-800 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-6 text-center bg-slate-50 rounded-lg border border-slate-300">
                        <p class="text-xs font-bold text-slate-600">Tidak ada saldo rekening bank selain Kas.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Grafik Ringkasan --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl border border-slate-300 overflow-hidden">
                <div class="px-4 py-3 sm:px-5 bg-slate-100 border-b border-slate-300">
                    <h2 class="text-xs sm:text-sm font-extrabold text-slate-950 uppercase tracking-wider">Perbandingan
                        Transaksi</h2>
                </div>
                <div class="p-4 sm:p-5">
                    <div class="relative h-64 w-full">
                        <canvas id="grafikTransaksi"></canvas>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-300 overflow-hidden">
                <div class="px-4 py-3 sm:px-5 bg-slate-100 border-b border-slate-300">
                    <h2 class="text-xs sm:text-sm font-extrabold text-slate-950 uppercase tracking-wider">Distribusi Saldo
                        Bank</h2>
                </div>
                <div class="p-4 sm:p-5">
                    <div class="relative h-64 w-full">
                        <canvas id="grafikPieBank"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const formatRupiah = (value) => 'Rp ' + Number(value || 0).toLocaleString('id-ID');

            const barCanvas = document.getElementById('grafikTransaksi');
            if (barCanvas) {
                new Chart(barCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: ['Transfer', 'Tarik Tunai'],
                        datasets: [{
                            label: 'Jumlah (Rp)',
                            data: [@json((float) $totalTransfer), @json((float) $totalTarikTunai)],
                            backgroundColor: ['#0F172A', '#2563EB'],
                            borderRadius: 6,
                            maxBarThickness: 56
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
                                    label: (ctx) => ' ' + formatRupiah(ctx.parsed.y)
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    color: '#0F172A',
                                    font: {
                                        weight: '700',
                                        size: 11
                                    },
                                    callback: (val) => formatRupiah(val)
                                },
                                grid: {
                                    color: '#E2E8F0'
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#0F172A',
                                    font: {
                                        weight: '800',
                                        size: 12
                                    }
                                },
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            const pieCanvas = document.getElementById('grafikPieBank');
            if (pieCanvas) {
                new Chart(pieCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: @json($chartBankLabels),
                        datasets: [{
                            data: @json($chartBankValues),
                            backgroundColor: ['#0F172A', '#2563EB', '#059669', '#D97706', '#64748B',
                                '#7C3AED'
                            ],
                            borderWidth: 2,
                            borderColor: '#FFFFFF'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '58%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#0F172A',
                                    font: {
                                        weight: '700',
                                        size: 11
                                    },
                                    padding: 14,
                                    usePointStyle: true
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => ' ' + ctx.label + ': ' + formatRupiah(ctx.parsed)
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection
