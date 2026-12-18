@extends('layouts.app')

@section('title', 'Log Aktivitas | Omzetly.id')

@section('container')
    @php
        $hasActiveFilter = request()->anyFilled(['search', 'aksi', 'modul', 'date_from', 'date_to']);

        $badgeColors = [
            'login' => 'bg-blue-50 text-blue-700 border-blue-200',
            'logout' => 'bg-slate-100 text-slate-600 border-slate-200',
            'create' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'update' => 'bg-sky-50 text-sky-700 border-sky-200',
            'update_status' => 'bg-amber-50 text-amber-700 border-amber-200',
            'toggle' => 'bg-amber-50 text-amber-700 border-amber-200',
            'delete' => 'bg-rose-50 text-rose-700 border-rose-200',
            'restore' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'force_delete' => 'bg-rose-100 text-rose-800 border-rose-300',
            'impersonate' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'logout_impersonate' => 'bg-slate-100 text-slate-700 border-slate-300',
            'clear_log' => 'bg-orange-50 text-orange-700 border-orange-200',
        ];
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 min-h-screen">

        {{-- Header --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Log Aktivitas
                </h1>
                <p class="text-sm text-slate-500 mt-1 tabular-nums">
                    Riwayat audit tindakan sistem dan developer &bull;
                    <span class="font-bold text-slate-700">{{ number_format($logs->total(), 0, ',', '.') }}</span> aktivitas tercatat
                </p>
            </div>

            @if ($logs->total() > 0)
                <form action="{{ route('developer.log.clear') }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus seluruh riwayat log aktivitas?')" class="shrink-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-bold text-rose-600 bg-rose-50 border border-rose-200 rounded-xl hover:bg-rose-100 transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Bersihkan Log</span>
                    </button>
                </form>
            @endif
        </div>

        {{-- Alert Sukses --}}
        @if (session('success'))
            <div
                class="flex items-center gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Filter Bar --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
            <form method="GET" action="{{ route('developer.log.index') }}"
                class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">

                {{-- Cari --}}
                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Cari Aktivitas</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Deskripsi, nama user, atau IP..."
                            class="w-full pl-9 pr-4 py-2.5 text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition">
                    </div>
                </div>

                {{-- Aksi --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Aksi</label>
                    <select name="aksi"
                        class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Aksi</option>
                        @foreach ($aksis as $aksi)
                            <option value="{{ $aksi }}" {{ request('aksi') === $aksi ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $aksi)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Modul --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Modul</label>
                    <select name="modul"
                        class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Modul</option>
                        @foreach ($moduls as $modul)
                            <option value="{{ $modul }}" {{ request('modul') === $modul ? 'selected' : '' }}>
                                {{ ucfirst($modul) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Rentang Tanggal --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3 focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3 focus:ring-2 focus:ring-blue-500">
                </div>

                {{-- Tombol Filter --}}
                <div class="md:col-span-12 flex items-center justify-end gap-2 pt-1">
                    @if ($hasActiveFilter)
                        <a href="{{ route('developer.log.index') }}"
                            class="px-4 py-2 text-xs sm:text-sm font-bold bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition">
                            Reset Filter
                        </a>
                    @endif
                    <button type="submit"
                        class="px-5 py-2 text-xs sm:text-sm font-bold bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition shadow-sm">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        {{-- Daftar Log --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- Tampilan Mobile (< md) --}}
            <div class="md:hidden divide-y divide-slate-100">
                @forelse ($logs as $log)
                    <div class="p-4 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeColors[$log->aksi] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                {{ ucfirst(str_replace('_', ' ', $log->aksi)) }}
                            </span>
                            <span class="text-[11px] text-slate-400 tabular-nums">
                                {{ $log->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>

                        <p class="text-sm font-medium text-slate-900 leading-snug">
                            {{ $log->deskripsi }}
                        </p>

                        <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                            <span>
                                <strong class="text-slate-700">{{ $log->user->name ?? 'System' }}</strong>
                                &bull; {{ $log->modul ? ucfirst($log->modul) : '-' }}
                            </span>
                            <span class="font-mono text-[11px] text-slate-400">{{ $log->ip_address ?? '-' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-14 px-4 text-center text-slate-400 text-sm">
                        Belum ada log aktivitas yang sesuai.
                    </div>
                @endforelse
            </div>

            {{-- Tampilan Desktop (≥ md) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th
                                class="py-3.5 px-5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                                Waktu
                            </th>
                            <th
                                class="py-3.5 px-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                                User
                            </th>
                            <th
                                class="py-3.5 px-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                                Aksi
                            </th>
                            <th
                                class="py-3.5 px-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                                Modul
                            </th>
                            <th class="py-3.5 px-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                                Deskripsi
                            </th>
                            <th
                                class="py-3.5 px-5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                                IP Address
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-5 text-xs text-slate-500 whitespace-nowrap tabular-nums">
                                    {{ $log->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-bold text-slate-800">
                                        {{ $log->user->name ?? 'System' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badgeColors[$log->aksi] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ ucfirst(str_replace('_', ' ', $log->aksi)) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-slate-100 text-slate-600">
                                        {{ $log->modul ? ucfirst($log->modul) : '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-800 font-medium">
                                    {{ $log->deskripsi }}
                                </td>
                                <td class="py-3.5 px-5 text-right text-xs text-slate-400 font-mono whitespace-nowrap">
                                    {{ $log->ip_address ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <p class="font-bold text-slate-700 text-sm">Belum ada log aktivitas</p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Aktivitas sistem dan developer akan tercatat otomatis di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                    {{ $logs->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection