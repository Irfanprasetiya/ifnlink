{{-- resources/views/laporan_bank/rekap.blade.php --}}

@extends('layouts.app')

@section('title', 'Rekap Laporan Bank')

@section('container')
    @php
        $saldoAwalKas = $saldoAwalKas ?? 0;
        $tambahanKas = $tambahanKas ?? 0;
        $penguranganKas = $penguranganKas ?? 0;
        $totalTransfer = $totalTransfer ?? 0;
        $totalTarikTunai = $totalTarikTunai ?? 0;
        $saldoAkhirKas = $saldoAkhirKas ?? 0;
        $saldoBank = $saldoBank ?? [];

        $bankNonKas = collect($saldoBank)->reject(fn($saldo, $bank) => strtolower(trim((string) $bank)) === 'kas');
        $chartBankLabels = $bankNonKas->keys()->map(fn($b) => strtoupper((string) $b))->values();
        $chartBankValues = $bankNonKas->values()->map(fn($v) => (float) $v)->values();

        $tanggalFormatted = !empty($tanggal)
            ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y')
            : '-';

        $filterParams = request()->only(['tanggal', 'cabang_id', 'user_id']);
        $namaCabang = $cabang->nama_cabang ?? ($user->cabang->nama_cabang ?? '-');
    @endphp

    <div class="w-full max-w-7xl mx-auto overflow-x-hidden space-y-4 sm:space-y-5 pb-24 sm:pb-12 mt-3 px-2 sm:px-4">

        {{-- Header Laporan & Tombol Aksi --}}
        <div
            class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 relative overflow-hidden flex flex-col lg:flex-row lg:items-center justify-between gap-4">

            <div class="relative z-10 flex items-start sm:items-center gap-3.5 sm:gap-4">
                <div
                    class="w-11 h-11 sm:w-12 sm:h-12 bg-slate-900 text-white rounded-xl sm:rounded-2xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                            Rekap Laporan Bank
                        </h1>
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                            {{ $tanggalFormatted }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                        Operator: <span class="font-bold text-slate-800">{{ $user->name ?? '-' }}</span>
                        <span class="mx-1.5 text-slate-300">&bull;</span>
                        Cabang: <span class="font-bold text-slate-800">{{ $namaCabang }}</span>
                    </p>
                </div>
            </div>

            <div class="relative z-10 flex flex-wrap sm:flex-nowrap items-center gap-2.5 w-full lg:w-auto">
                <a href="{{ route('laporan-bank.admin.index', $filterParams) }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-bold px-4 py-2.5 rounded-xl text-xs sm:text-sm transition-colors active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>

                <a href="{{ route('laporan-bank.rekap.pdf', $filterParams) }}"
                    class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs sm:text-sm transition-colors active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v16h16V8l-4-4H4z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 4v4h4" />
                    </svg>
                    Unduh PDF
                </a>

                <a href="{{ route('laporan-bank.rekap.excel', $filterParams) }}"
                    class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs sm:text-sm transition-colors active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v3h16v-3" />
                    </svg>
                    Unduh Excel
                </a>
            </div>
        </div>

        {{-- Ringkasan Arus Kas (Metric Cards) --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Ringkasan Arus Kas</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi pergerakan kas tunai harian</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                {{-- Saldo Awal Kas --}}
                <div class="bg-slate-50/70 rounded-xl border border-slate-200/80 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Saldo Awal Kas</span>
                        <span
                            class="w-7 h-7 rounded-lg bg-blue-100/80 text-blue-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                        Rp {{ number_format($saldoAwalKas, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Tambahan Kas --}}
                <div class="bg-slate-50/70 rounded-xl border border-slate-200/80 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tambahan Kas</span>
                        <span
                            class="w-7 h-7 rounded-lg bg-emerald-100/80 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                        Rp {{ number_format($tambahanKas, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Pengurangan Kas --}}
                <div class="bg-slate-50/70 rounded-xl border border-slate-200/80 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengurangan Kas</span>
                        <span
                            class="w-7 h-7 rounded-lg bg-rose-100/80 text-rose-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                        Rp {{ number_format($penguranganKas, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Total Transfer --}}
                <div class="bg-slate-50/70 rounded-xl border border-slate-200/80 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Transfer</span>
                        <span
                            class="w-7 h-7 rounded-lg bg-amber-100/80 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                        Rp {{ number_format($totalTransfer, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Total Tarik Tunai --}}
                <div class="bg-slate-50/70 rounded-xl border border-slate-200/80 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Tarik Tunai</span>
                        <span
                            class="w-7 h-7 rounded-lg bg-indigo-100/80 text-indigo-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight tabular-nums">
                        Rp {{ number_format($totalTarikTunai, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Saldo Akhir Kas (Highlight Utama) --}}
                <div class="bg-slate-900/5 rounded-xl border-2 border-slate-900 p-4 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-900">
                            Saldo Akhir Kas
                        </span>
                        <span
                            class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-slate-900 text-white">
                            Setoran Fisik
                        </span>
                    </div>
                    <p class="text-xl sm:text-2xl font-black text-slate-950 tracking-tight tabular-nums">
                        Rp {{ number_format($saldoAkhirKas, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Saldo Akhir Per Rekening Bank --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Saldo Akhir Rekening Bank
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Posisi saldo digital pada masing-masing akun bank/e-wallet</p>
                </div>
            </div>

            @if ($bankNonKas->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                    @foreach ($bankNonKas as $bank => $saldo)
                        <div
                            class="bg-slate-50/70 hover:bg-slate-50 transition-colors rounded-xl p-4 border border-slate-200/80 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider truncate">
                                    {{ $bank }}
                                </p>
                                <p
                                    class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight tabular-nums mt-1">
                                    Rp {{ number_format($saldo ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                            <div
                                class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-700 flex items-center justify-center shrink-0">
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
                <div class="py-8 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    <p class="text-xs font-semibold text-slate-500">Tidak ada data saldo bank selain Kas pada tanggal ini.
                    </p>
                </div>
            @endif
        </div>

        {{-- Grafik Ringkasan --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
            <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6">
                <div class="mb-4">
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Perbandingan Transaksi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Total nominal Transfer vs Tarik Tunai</p>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="grafikTransaksi"></canvas>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6">
                <div class="mb-4">
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Distribusi Saldo Bank</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Proporsi saldo antar rekening bank/e-wallet</p>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="grafikPieBank"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Chart === 'undefined') return;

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
                            borderRadius: 8,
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
                                    color: '#334155',
                                    font: {
                                        weight: '600',
                                        size: 11
                                    },
                                    callback: (val) => formatRupiah(val)
                                },
                                grid: {
                                    color: '#F1F5F9'
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#0F172A',
                                    font: {
                                        weight: '700',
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
                                        weight: '600',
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
