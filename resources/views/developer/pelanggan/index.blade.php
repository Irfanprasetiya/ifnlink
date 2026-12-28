@extends('layouts.app')

@section('title', 'Kelola Pelanggan | Omzetly.id')

@section('container')
    @php
        $currentTab = request('tab');
        $currentStatus = request('status');
        $hasActiveFilter = request()->anyFilled(['search', 'plan', 'date_from', 'date_to', 'status', 'tab']);
    @endphp

    <div class="relative w-full space-y-3">

        {{-- Page Header --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Kelola Pelanggan
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manajemen akun agen BRILink, masa aktif paket langganan, dan akses dukungan teknis.
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('developer.paket.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-300 text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-50 transition shadow-sm">
                    <span>Kelola Paket</span>
                </a>
            </div>
        </div>

        {{-- Statistik Ringkas --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
            <a href="{{ route('developer.pelanggan.index') }}"
                class="bg-white rounded-2xl border p-4 shadow-sm transition {{ !$currentTab && !$currentStatus ? 'border-indigo-400 ring-1 ring-indigo-400' : 'border-slate-200 hover:border-slate-300' }}">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Toko</p>
                <p class="text-2xl font-black text-slate-900 mt-1 tabular-nums">{{ $stats['total'] }}</p>
            </a>

            <a href="{{ route('developer.pelanggan.index', ['status' => 'active']) }}"
                class="bg-white rounded-2xl border p-4 shadow-sm transition {{ $currentStatus === 'active' ? 'border-emerald-400 ring-1 ring-emerald-400 bg-emerald-50/30' : 'border-slate-200 hover:border-emerald-300' }}">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Aktif</p>
                <p class="text-2xl font-black text-emerald-600 mt-1 tabular-nums">{{ $stats['active'] }}</p>
            </a>

            <a href="{{ route('developer.pelanggan.index', ['status' => 'trial']) }}"
                class="bg-white rounded-2xl border p-4 shadow-sm transition {{ $currentStatus === 'trial' ? 'border-amber-400 ring-1 ring-amber-400 bg-amber-50/30' : 'border-slate-200 hover:border-amber-300' }}">
                <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Trial</p>
                <p class="text-2xl font-black text-amber-600 mt-1 tabular-nums">{{ $stats['trial'] }}</p>
            </a>

            <a href="{{ route('developer.pelanggan.index', ['status' => 'expired']) }}"
                class="bg-white rounded-2xl border p-4 shadow-sm transition {{ $currentStatus === 'expired' ? 'border-rose-400 ring-1 ring-rose-400 bg-rose-50/30' : 'border-slate-200 hover:border-rose-300' }}">
                <p class="text-xs font-bold uppercase tracking-wider text-rose-600">Expired</p>
                <p class="text-2xl font-black text-rose-600 mt-1 tabular-nums">{{ $stats['expired'] }}</p>
            </a>

            <a href="{{ route('developer.pelanggan.index', ['tab' => 'trash']) }}"
                class="bg-white rounded-2xl border p-4 shadow-sm transition {{ $currentTab === 'trash' ? 'border-slate-400 ring-1 ring-slate-400 bg-slate-50' : 'border-slate-200 hover:border-slate-300' }}">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Trash</p>
                <p class="text-2xl font-black text-slate-600 mt-1 tabular-nums">{{ $stats['trashed'] }}</p>
            </a>

            <div class="bg-white rounded-2xl border border-slate-200 border-l-4 border-l-blue-500 p-4 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Baru Bulan Ini</p>
                <p class="text-2xl font-black text-blue-600 mt-1 tabular-nums">+{{ $stats['new_this_month'] }}</p>
            </div>
        </div>

        {{-- Main Content Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- Tab Navigation --}}
            <div class="border-b border-slate-200 overflow-x-auto bg-slate-50/50">
                <nav class="flex px-4 sm:px-6 gap-2 min-w-max">
                    <a href="{{ route('developer.pelanggan.index') }}"
                        class="py-3.5 px-3 text-sm font-bold border-b-2 transition-colors whitespace-nowrap
                        {{ !$currentTab && !$currentStatus ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        Semua ({{ $stats['total'] }})
                    </a>
                    <a href="{{ route('developer.pelanggan.index', ['status' => 'active']) }}"
                        class="py-3.5 px-3 text-sm font-bold border-b-2 transition-colors whitespace-nowrap
                        {{ $currentStatus === 'active' ? 'border-emerald-600 text-emerald-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        Aktif ({{ $stats['active'] }})
                    </a>
                    <a href="{{ route('developer.pelanggan.index', ['status' => 'trial']) }}"
                        class="py-3.5 px-3 text-sm font-bold border-b-2 transition-colors whitespace-nowrap
                        {{ $currentStatus === 'trial' ? 'border-amber-600 text-amber-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        Trial ({{ $stats['trial'] }})
                    </a>
                    <a href="{{ route('developer.pelanggan.index', ['status' => 'expired']) }}"
                        class="py-3.5 px-3 text-sm font-bold border-b-2 transition-colors whitespace-nowrap
                        {{ $currentStatus === 'expired' ? 'border-rose-600 text-rose-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        Expired ({{ $stats['expired'] }})
                    </a>
                    <a href="{{ route('developer.pelanggan.index', ['status' => 'suspended']) }}"
                        class="py-3.5 px-3 text-sm font-bold border-b-2 transition-colors whitespace-nowrap
                        {{ $currentStatus === 'suspended' ? 'border-slate-700 text-slate-800' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        Suspended
                    </a>
                    <a href="{{ route('developer.pelanggan.index', ['tab' => 'trash']) }}"
                        class="py-3.5 px-3 text-sm font-bold border-b-2 transition-colors whitespace-nowrap inline-flex items-center gap-1.5
                        {{ $currentTab === 'trash' ? 'border-slate-700 text-slate-800' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        <span>Trash</span>
                        @if ($stats['trashed'] > 0)
                            <span class="bg-slate-200 text-slate-700 text-[11px] font-extrabold px-2 py-0.5 rounded-full">
                                {{ $stats['trashed'] }}
                            </span>
                        @endif
                    </a>
                </nav>
            </div>

            {{-- Filter Bar --}}
            <div class="p-4 sm:p-5 border-b border-slate-200">
                <form method="GET" action="{{ route('developer.pelanggan.index') }}"
                    class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    @if ($currentTab)
                        <input type="hidden" name="tab" value="{{ $currentTab }}">
                    @endif
                    @if ($currentStatus)
                        <input type="hidden" name="status" value="{{ $currentStatus }}">
                    @endif

                    {{-- Pencarian --}}
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Cari Pelanggan</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Nama toko, pemilik, email, atau ID..."
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition">
                        </div>
                    </div>

                    {{-- Filter Paket --}}
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Paket</label>
                        <select name="plan"
                            class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Paket</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" {{ request('plan') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->nama_paket }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Tanggal Daftar --}}
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Tanggal Bergabung</label>
                        <div class="flex items-center gap-2">
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3 focus:ring-2 focus:ring-blue-500">
                            <span class="text-slate-400 text-xs font-bold shrink-0">s/d</span>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3 focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit"
                            class="flex-1 px-4 py-2.5 text-sm font-bold bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition shadow-sm">
                            Filter
                        </button>
                        @if ($hasActiveFilter)
                            <a href="{{ route('developer.pelanggan.index') }}"
                                class="px-3.5 py-2.5 text-sm font-bold bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 whitespace-nowrap">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th
                                class="py-3.5 pl-5 pr-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Toko &amp; ID
                            </th>
                            <th
                                class="py-3.5 px-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500 hidden md:table-cell">
                                Pemilik
                            </th>
                            <th class="py-3.5 px-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Paket &amp; Masa Aktif
                            </th>
                            <th
                                class="py-3.5 px-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500 hidden sm:table-cell">
                                User
                            </th>
                            <th
                                class="py-3.5 px-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500 hidden lg:table-cell">
                                Transaksi
                            </th>
                            <th class="py-3.5 px-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500">
                                Status
                            </th>
                            <th
                                class="py-3.5 px-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500 hidden lg:table-cell">
                                Bergabung
                            </th>
                            <th
                                class="py-3.5 pr-5 pl-3 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($tenants as $tenant)
                            @php
                                $isTenantExpired =
                                    !$tenant->trashed() &&
                                    ($tenant->status_langganan === 'expired' ||
                                        ($tenant->status_langganan === 'active' &&
                                            $tenant->tanggal_berakhir &&
                                            now()->greaterThan(
                                                \Carbon\Carbon::parse($tenant->tanggal_berakhir)->endOfDay(),
                                            )));
                            @endphp
                            <tr
                                class="hover:bg-slate-50/80 transition-colors {{ $tenant->trashed() ? 'bg-slate-50/50 opacity-75' : '' }}">
                                {{-- Toko --}}
                                <td class="py-4 pl-5 pr-3">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="h-9 w-9 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0">
                                            <span class="text-xs font-extrabold text-indigo-600">
                                                {{ strtoupper(mb_substr($tenant->nama_toko, 0, 2)) }}
                                            </span>
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('developer.pelanggan.show', $tenant->id_tenant) }}"
                                                class="font-bold text-slate-900 hover:text-indigo-600 transition-colors block truncate max-w-[180px] sm:max-w-[220px]">
                                                {{ $tenant->nama_toko }}
                                            </a>
                                            <p
                                                class="text-[11px] text-slate-400 font-mono truncate max-w-[180px] sm:max-w-[220px]">
                                                {{ $tenant->id_tenant }} &bull; {{ $tenant->email }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Pemilik --}}
                                <td class="py-4 px-3 hidden md:table-cell">
                                    <p class="font-medium text-slate-800">{{ $tenant->nama_pemilik }}</p>
                                    @if ($tenant->no_hp)
                                        <p class="text-[11px] text-slate-400">{{ $tenant->no_hp }}</p>
                                    @endif
                                </td>

                                {{-- Paket & Masa Aktif --}}
                                <td class="py-4 px-3">
                                    @if ($tenant->plan)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold {{ $tenant->plan->harga == 0 ? 'bg-slate-100 text-slate-700 border border-slate-200' : 'bg-indigo-50 text-indigo-700 border border-indigo-100' }}">
                                            {{ $tenant->plan->nama_paket }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif

                                    @if ($tenant->tanggal_berakhir)
                                        <p
                                            class="text-[11px] mt-1 {{ $isTenantExpired ? 'text-rose-600 font-semibold' : 'text-slate-400' }}">
                                            s/d
                                            {{ \Carbon\Carbon::parse($tenant->tanggal_berakhir)->locale('id')->translatedFormat('d M Y') }}
                                        </p>
                                    @endif
                                </td>

                                {{-- User --}}
                                <td class="py-4 px-3 text-center hidden sm:table-cell tabular-nums">
                                    <span class="font-bold text-slate-800">{{ $tenant->users_count }}</span>
                                </td>

                                {{-- Transaksi --}}
                                <td class="py-4 px-3 text-center hidden lg:table-cell tabular-nums">
                                    <span class="font-medium text-slate-700">
                                        {{ number_format($tenant->transaksi_count ?? 0, 0, ',', '.') }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="py-4 px-3 text-center">
                                    @if ($tenant->trashed())
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-200 text-slate-700">
                                            TRASH
                                        </span>
                                    @elseif ($isTenantExpired)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            EXPIRED
                                        </span>
                                    @elseif ($tenant->status_langganan === 'active')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            AKTIF
                                        </span>
                                    @elseif ($tenant->status_langganan === 'trial')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            TRIAL
                                        </span>
                                    @elseif ($tenant->status_langganan === 'pending')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            PENDING
                                        </span>
                                    @elseif ($tenant->status_langganan === 'suspended')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-300">
                                            SUSPENDED
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">
                                            {{ strtoupper($tenant->status_langganan) }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Bergabung --}}
                                <td class="py-4 px-3 text-center hidden lg:table-cell text-xs text-slate-500">
                                    {{ $tenant->created_at ? $tenant->created_at->locale('id')->translatedFormat('d M Y') : '-' }}
                                </td>

                                {{-- Actions --}}
                                <td class="py-4 pr-5 pl-3 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        @if (!$tenant->trashed())
                                            {{-- Detail --}}
                                            <a href="{{ route('developer.pelanggan.show', $tenant->id_tenant) }}"
                                                class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                                                title="Lihat Detail">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>

                                            {{-- Login As --}}
                                            <form action="{{ route('developer.pelanggan.login-as', $tenant->id_tenant) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="p-2 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors"
                                                    title="Login Sebagai Owner">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                                    </svg>
                                                </button>
                                            </form>

                                            {{-- Edit Status & Paket --}}
                                            <button type="button"
                                                onclick="openModal('status-modal-{{ $tenant->id_tenant }}')"
                                                class="p-2 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors"
                                                title="Ubah Status & Paket">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            {{-- Soft Delete --}}
                                            <button type="button" data-id="{{ $tenant->id_tenant }}"
                                                data-name="{{ $tenant->nama_toko }}" onclick="confirmDelete(this)"
                                                class="p-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                                                title="Nonaktifkan">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        @else
                                            {{-- Restore --}}
                                            <form action="{{ route('developer.pelanggan.restore', $tenant->id_tenant) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="p-2 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors"
                                                    title="Pulihkan">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                </button>
                                            </form>

                                            {{-- Force Delete --}}
                                            <button type="button" data-id="{{ $tenant->id_tenant }}"
                                                data-name="{{ $tenant->nama_toko }}" onclick="confirmForceDelete(this)"
                                                class="p-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                                                title="Hapus Permanen">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-16 text-center">
                                    <div class="max-w-sm mx-auto">
                                        <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <h3 class="mt-3 text-sm font-bold text-slate-800">
                                            {{ $currentTab === 'trash' ? 'Trash Kosong' : 'Tidak Ada Pelanggan' }}
                                        </h3>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $currentTab === 'trash' ? 'Tidak ada data pelanggan yang dinonaktifkan.' : 'Belum ada data pelanggan yang sesuai dengan filter.' }}
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($tenants->hasPages())
                <div class="border-t border-slate-200 px-5 py-4 bg-slate-50/50">
                    {{ $tenants->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Modals Edit Status (Di luar tabel agar valid secara HTML) --}}
    @foreach ($tenants as $tenant)
        @if (!$tenant->trashed())
            <div id="status-modal-{{ $tenant->id_tenant }}" class="app-modal fixed inset-0 z-50 hidden"
                aria-modal="true">
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"
                        onclick="closeModal('status-modal-{{ $tenant->id_tenant }}')"></div>
                    <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full p-6">
                        <h3 class="text-lg font-extrabold text-slate-900">Ubah Langganan</h3>
                        <p class="text-xs text-slate-500 mt-0.5 mb-5">{{ $tenant->nama_toko }} ({{ $tenant->id_tenant }})
                        </p>

                        <form action="{{ route('developer.pelanggan.status', $tenant->id_tenant) }}" method="POST"
                            class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Paket Langganan</label>
                                <select name="plan_id"
                                    class="w-full border border-slate-300 rounded-xl bg-slate-50 text-slate-900 p-2.5 text-sm">
                                    @foreach ($plans as $plan)
                                        <option value="{{ $plan->id }}"
                                            {{ $tenant->plan_id == $plan->id ? 'selected' : '' }}>
                                            {{ $plan->nama_paket }} (Rp {{ number_format($plan->harga, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Langganan</label>
                                <select name="status_langganan"
                                    class="w-full border border-slate-300 rounded-xl bg-slate-50 text-slate-900 p-2.5 text-sm">
                                    <option value="active" {{ $tenant->status_langganan === 'active' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="trial" {{ $tenant->status_langganan === 'trial' ? 'selected' : '' }}>
                                        Trial
                                    </option>
                                    <option value="pending"
                                        {{ $tenant->status_langganan === 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="expired"
                                        {{ $tenant->status_langganan === 'expired' ? 'selected' : '' }}>
                                        Expired
                                    </option>
                                    <option value="suspended"
                                        {{ $tenant->status_langganan === 'suspended' ? 'selected' : '' }}>
                                        Suspended
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Berakhir</label>
                                <input type="date" name="tanggal_berakhir"
                                    value="{{ $tenant->tanggal_berakhir ? \Carbon\Carbon::parse($tenant->tanggal_berakhir)->format('Y-m-d') : '' }}"
                                    class="w-full border border-slate-300 rounded-xl bg-slate-50 text-slate-900 p-2.5 text-sm">
                            </div>

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="closeModal('status-modal-{{ $tenant->id_tenant }}')"
                                    class="px-4 py-2 text-sm font-bold border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 transition">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="px-4 py-2 text-sm font-bold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    {{-- Modal Soft Delete --}}
    <div id="delete-modal" class="app-modal fixed inset-0 z-50 hidden" aria-modal="true">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="closeModal('delete-modal')"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-10 w-10 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                        <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Nonaktifkan Pelanggan</h3>
                        <p class="text-xs text-slate-500">Data dipindahkan ke Trash dan masih dapat dipulihkan.</p>
                    </div>
                </div>

                <p class="text-sm text-slate-600 mb-4">
                    Anda akan menonaktifkan toko <span id="delete-name" class="font-bold text-slate-900"></span>.
                </p>

                <form id="delete-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Penonaktifan</label>
                        <select name="delete_reason" required
                            class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3.5 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition">
                            <option value="">Pilih alasan...</option>
                            <option value="Permintaan pelanggan">Permintaan pelanggan</option>
                            <option value="Tidak melanjutkan berlangganan">Tidak melanjutkan berlangganan</option>
                            <option value="Pelanggaran aturan">Pelanggaran aturan</option>
                            <option value="Duplikat akun">Duplikat akun</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2 justify-end">
                        <button type="button" onclick="closeModal('delete-modal')"
                            class="px-4 py-2.5 text-sm font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition order-2 sm:order-1">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2.5 text-sm font-bold text-white bg-rose-600 rounded-xl hover:bg-rose-700 transition order-1 sm:order-2">
                            Ya, Nonaktifkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Force Delete --}}
    <div id="force-delete-modal" class="app-modal fixed inset-0 z-50 hidden" aria-modal="true">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="closeModal('force-delete-modal')"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-10 w-10 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                        <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Hapus Permanen</h3>
                        <p class="text-xs text-rose-600 font-semibold">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <p class="text-sm text-slate-600 mb-2">
                    Seluruh akun pengguna dan data <span id="force-delete-name" class="font-bold text-slate-900"></span>
                    akan dihapus permanen dari database.
                </p>
                <p class="text-xs text-rose-600 font-semibold mb-4">
                    Ketik ulang <span id="force-delete-confirm" class="font-mono font-extrabold underline"></span> untuk
                    konfirmasi:
                </p>

                <form id="force-delete-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="mb-5">
                        <input type="text" name="confirm_name" required placeholder="Ketik persis nama toko..."
                            class="w-full text-sm border border-rose-300 rounded-xl bg-rose-50/40 text-slate-900 py-2.5 px-3.5 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition">
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2 justify-end">
                        <button type="button" onclick="closeModal('force-delete-modal')"
                            class="px-4 py-2.5 text-sm font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition order-2 sm:order-1">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2.5 text-sm font-bold text-white bg-rose-600 rounded-xl hover:bg-rose-700 transition order-1 sm:order-2">
                            Hapus Permanen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id)?.classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id)?.classList.add('hidden');
        }

        function confirmDelete(button) {
            const id = button.dataset.id;
            const name = button.dataset.name;
            document.getElementById('delete-name').textContent = name;
            document.getElementById('delete-form').action = `{{ url('/developer/pelanggan') }}/${id}`;
            openModal('delete-modal');
        }

        function confirmForceDelete(button) {
            const id = button.dataset.id;
            const name = button.dataset.name;
            document.getElementById('force-delete-name').textContent = name;
            document.getElementById('force-delete-confirm').textContent = name;
            document.getElementById('force-delete-form').action = `{{ url('/developer/pelanggan') }}/${id}/force`;
            openModal('force-delete-modal');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.app-modal').forEach(modal => modal.classList.add('hidden'));
            }
        });
    </script>
@endsection
