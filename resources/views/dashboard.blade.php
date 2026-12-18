@extends('layouts.app')

@section('title', 'Dashboard')

@section('container')
    @php
        $periode = $periode ?? 'harian';
        $cabangId = $cabangId ?? 'semua';
        $profit = ($totalLabaKotor ?? 0) - ($totalPengeluaran ?? 0);
        $stokMenipis = (int) ($stokMenipisCount ?? 0);
        $returPending = (int) ($returPendingCount ?? 0);
    @endphp

    <div class="w-full max-w-full overflow-x-hidden space-y-4 sm:space-y-6 pb-12">

        {{-- Top Bar Header & Filter --}}
        <div
            class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200">

            <div class="shrink-0">
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Dashboard Overview</h1>
                <p class="hidden sm:block text-sm text-slate-500 mt-1">
                    Ringkasan performa bisnis dan transaksi agen secara real-time.
                </p>
            </div>

            <form method="GET" action="{{ route('dashboard') }}"
                class="grid grid-cols-2 sm:flex sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
                <select name="periode" aria-label="Periode"
                    class="col-span-1 w-full sm:w-auto bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors truncate">
                    <option value="harian" {{ $periode === 'harian' ? 'selected' : '' }}>Harian</option>
                    <option value="mingguan" {{ $periode === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                    <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                </select>

                <select name="cabang_id" aria-label="Cabang"
                    class="col-span-1 w-full sm:w-auto bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors truncate">
                    <option value="semua" {{ $cabangId === 'semua' ? 'selected' : '' }}>Semua Cabang</option>
                    @foreach ($cabangs ?? [] as $cabang)
                        <option value="{{ $cabang->id }}"
                            {{ (string) $cabangId === (string) $cabang->id ? 'selected' : '' }}>
                            {{ $cabang->nama_cabang }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                    class="col-span-2 sm:col-span-1 w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-colors active:scale-95">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                        </path>
                    </svg>
                    Terapkan
                </button>
            </form>
        </div>

        {{-- Quick Actions + Jam --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 bg-slate-900 p-3 sm:p-4 rounded-2xl">
            <div class="flex items-center justify-between w-full sm:w-auto shrink-0">
                <span class="text-[11px] font-bold text-slate-400 sm:hidden tracking-widest uppercase">Menu Cepat</span>

                <div
                    class="text-[11px] sm:text-xs font-medium text-slate-300 bg-slate-800/90 px-3 py-1.5 rounded-xl border border-slate-700/70 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                    <span id="jam" class="text-white font-semibold tracking-wide tabular-nums"></span>
                </div>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto overflow-x-auto pb-0.5 sm:pb-0">
                <a href="{{ route('trx-bank.index') }}"
                    class="shrink-0 flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-500 text-white px-3.5 py-2 rounded-xl text-xs font-bold transition-colors active:scale-95">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Transaksi</span>
                </a>

                <a href="{{ route('laporan-bank.admin.index') }}" title="Laporan"
                    class="shrink-0 inline-flex items-center justify-center bg-slate-800 hover:bg-slate-700 text-slate-200 w-9 h-9 sm:w-auto sm:h-auto sm:px-3.5 sm:py-2 rounded-xl text-xs font-semibold transition-colors border border-slate-700 active:scale-95">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="hidden sm:inline-block sm:ml-1.5">Laporan</span>
                </a>

                <a href="{{ route('users.index') }}" title="User"
                    class="shrink-0 inline-flex items-center justify-center bg-slate-800 hover:bg-slate-700 text-slate-200 w-9 h-9 sm:w-auto sm:h-auto sm:px-3.5 sm:py-2 rounded-xl text-xs font-semibold transition-colors border border-slate-700 active:scale-95">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="hidden sm:inline-block sm:ml-1.5">User</span>
                </a>

                <a href="{{ route('data_master.cabang.index') }}" title="Cabang"
                    class="shrink-0 inline-flex items-center justify-center bg-slate-800 hover:bg-slate-700 text-slate-200 w-9 h-9 sm:w-auto sm:h-auto sm:px-3.5 sm:py-2 rounded-xl text-xs font-semibold transition-colors border border-slate-700 active:scale-95">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span class="hidden sm:inline-block sm:ml-1.5">Cabang</span>
                </a>
            </div>
        </div>

        {{-- 2 Card Utama (Profit & Saldo Kas) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Profit Bersih</span>
                    <div
                        class="w-10 h-10 rounded-xl {{ $profit >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
                <div
                    class="text-2xl sm:text-3xl font-black {{ $profit >= 0 ? 'text-emerald-600' : 'text-rose-600' }} tracking-tight tabular-nums truncate">
                    {{ $profit >= 0 ? '' : '-' }}Rp {{ number_format(abs($profit), 0, ',', '.') }}
                </div>
                <p class="text-xs text-slate-500 mt-2 font-medium">Omzet - Biaya Operasional</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Saldo Kas</span>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-800 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-slate-950 tracking-tight tabular-nums truncate">
                    Rp {{ number_format($totalSaldoKas ?? 0, 0, ',', '.') }}
                </div>
                <p class="text-xs text-slate-500 mt-2 font-medium">Akumulasi kas tunai saat ini</p>
            </div>
        </div>

        {{-- Card POS, Stok & Retur --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <a href="{{ route('admin.pos.laporan') }}"
                class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 text-center hover:border-slate-300 transition-colors">
                <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Transaksi POS</p>
                <p class="text-xl sm:text-2xl font-black text-slate-950 tabular-nums mt-1.5">
                    {{ number_format($totalPos ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-xs font-bold text-slate-700 tabular-nums mt-1">
                    Rp {{ number_format($totalPosNominal ?? 0, 0, ',', '.') }}
                </p>
            </a>

            <a href="{{ route('stok_history.menipis') }}"
                class="bg-white rounded-2xl border {{ $stokMenipis > 0 ? 'border-rose-200' : 'border-slate-200' }} p-4 sm:p-5 text-center hover:border-slate-300 transition-colors">
                <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Stok Menipis</p>
                <p
                    class="text-xl sm:text-2xl font-black {{ $stokMenipis > 0 ? 'text-rose-600' : 'text-slate-950' }} tabular-nums mt-1.5">
                    {{ number_format($stokMenipis, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 font-medium mt-1">Produk perlu restock</p>
            </a>

            <a href="{{ route('admin.retur.index') }}"
                class="bg-white rounded-2xl border {{ $returPending > 0 ? 'border-amber-200' : 'border-slate-200' }} p-4 sm:p-5 text-center hover:border-slate-300 transition-colors col-span-2 sm:col-span-1">
                <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Retur Pending</p>
                <p
                    class="text-xl sm:text-2xl font-black {{ $returPending > 0 ? 'text-amber-600' : 'text-slate-950' }} tabular-nums mt-1.5">
                    {{ number_format($returPending, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 font-medium mt-1">Menunggu approval</p>
            </a>
        </div>

        {{-- Card Statistik Operasional --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center">
                <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Total Transaksi</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center">
                <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Transfer</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalTransfer ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center">
                <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Tarik Tunai</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalTarikTunai ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center">
                <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Numpang TF</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format($totalNumpang ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center col-span-2 sm:col-span-1">
                <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Cabang Aktif</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-1">
                    {{ number_format(($cabangs ?? collect())->count(), 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- Grafik Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
            <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-extrabold text-slate-900">Grafik Profit</h2>
                    <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                        {{ $periode === 'harian' ? '7 Hari Terakhir' : ($periode === 'mingguan' ? '8 Minggu Terakhir' : '6 Bulan Terakhir') }}
                    </span>
                </div>
                <div class="w-full h-64 sm:h-72">
                    <canvas id="chartOmzet"></canvas>
                </div>
            </div>

            <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-extrabold text-slate-900">Perbandingan Cabang</h2>
                    <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                        Total Profit
                    </span>
                </div>
                <div class="w-full h-64 sm:h-72">
                    <canvas id="chartCabang"></canvas>
                </div>
            </div>
        </div>

        {{-- Transaksi Terbaru --}}
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Transaksi Terbaru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi mutakhir sesuai filter terpilih.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                            <th class="px-4 sm:px-6 py-3.5">Waktu</th>
                            <th class="px-4 sm:px-6 py-3.5">Jenis</th>
                            <th class="px-4 sm:px-6 py-3.5 hidden sm:table-cell">Cabang</th>
                            <th class="px-4 sm:px-6 py-3.5">Bank</th>
                            <th class="px-4 sm:px-6 py-3.5 text-right">Nominal</th>
                            <th class="px-4 sm:px-6 py-3.5 text-right">Bayar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($transaksiTerbaru ?? [] as $trx)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td
                                    class="px-4 sm:px-6 py-3.5 whitespace-nowrap text-xs font-semibold text-slate-600 tabular-nums">
                                    {{ $trx->waktu_transaksi ? \Carbon\Carbon::parse($trx->waktu_transaksi)->format('H:i:s') : '-' }}
                                </td>
                                <td class="px-4 sm:px-6 py-3.5 font-bold text-slate-800">
                                    <div>{{ $trx->jenis_transaksi->nama_transaksi ?? '-' }}</div>
                                    <div class="sm:hidden text-[11px] font-medium text-slate-500 mt-0.5">
                                        {{ $trx->cabang->nama_cabang ?? '-' }}
                                    </div>
                                </td>
                                <td
                                    class="px-4 sm:px-6 py-3.5 text-xs font-semibold text-slate-600 hidden sm:table-cell whitespace-nowrap">
                                    {{ $trx->cabang->nama_cabang ?? '-' }}
                                </td>
                                <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-800 border border-slate-200/70">
                                        {{ $trx->bank->nama_bank ?? '-' }}
                                    </span>
                                </td>
                                <td
                                    class="px-4 sm:px-6 py-3.5 text-right font-extrabold text-slate-900 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($trx->nominal ?? 0, 0, ',', '.') }}
                                </td>
                                <td
                                    class="px-4 sm:px-6 py-3.5 text-right font-extrabold text-slate-950 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($trx->bayar ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-sm font-medium text-slate-500">
                                    Belum ada catatan transaksi saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                function updateJam() {
                    const jamEl = document.getElementById('jam');
                    if (!jamEl) return;
                    const now = new Date();
                    jamEl.textContent = now.toLocaleString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    });
                }
                updateJam();
                setInterval(updateJam, 1000);

                if (typeof Chart === 'undefined') return;

                const omzetCanvas = document.getElementById('chartOmzet');
                if (omzetCanvas) {
                    new Chart(omzetCanvas, {
                        type: 'line',
                        data: {
                            labels: @json($labelsOmzet ?? []),
                            datasets: [{
                                    label: 'Omzet',
                                    data: @json($dataOmzetKotor ?? []),
                                    borderColor: '#2563eb',
                                    backgroundColor: 'transparent',
                                    borderWidth: 2,
                                    fill: false,
                                    tension: 0.4,
                                },
                                {
                                    label: 'Pengeluaran',
                                    data: @json($dataPengeluaranChart ?? []),
                                    borderColor: '#dc2626',
                                    backgroundColor: 'transparent',
                                    borderWidth: 2,
                                    fill: false,
                                    tension: 0.4,
                                },
                                {
                                    label: 'Profit',
                                    data: @json($dataOmzet ?? []),
                                    borderColor: '#059669',
                                    backgroundColor: 'rgba(5, 150, 105, 0.08)',
                                    borderWidth: 3,
                                    fill: true,
                                    tension: 0.4,
                                    pointBackgroundColor: '#059669',
                                    pointRadius: 4,
                                    pointHoverRadius: 6,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                    labels: {
                                        color: '#0f172a',
                                        font: {
                                            weight: '600'
                                        }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return context.dataset.label + ': Rp ' + new Intl.NumberFormat(
                                                'id-ID').format(
                                                context.parsed.y);
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#334155',
                                        font: {
                                            weight: '600'
                                        }
                                    }
                                },
                                y: {
                                    grid: {
                                        color: '#f1f5f9'
                                    },
                                    ticks: {
                                        color: '#334155',
                                        font: {
                                            weight: '600'
                                        },
                                        callback: function(value) {
                                            return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                                notation: 'compact'
                                            }).format(value);
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                const cabangCanvas = document.getElementById('chartCabang');
                if (cabangCanvas) {
                    new Chart(cabangCanvas, {
                        type: 'bar',
                        data: {
                            labels: @json($labelsCabang ?? []),
                            datasets: [{
                                label: 'Total Profit',
                                data: @json($dataCabang ?? []),
                                backgroundColor: '#0f172a',
                                borderRadius: 8,
                                barThickness: 'flex',
                                maxBarThickness: 36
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
                                        label: function(context) {
                                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(context
                                                .parsed.y);
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#0f172a',
                                        font: {
                                            size: 11,
                                            weight: '600'
                                        }
                                    }
                                },
                                y: {
                                    grid: {
                                        color: '#f1f5f9'
                                    },
                                    ticks: {
                                        color: '#334155',
                                        font: {
                                            size: 11,
                                            weight: '600'
                                        },
                                        callback: function(value) {
                                            return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                                notation: 'compact'
                                            }).format(value);
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    </div>
@endsection
