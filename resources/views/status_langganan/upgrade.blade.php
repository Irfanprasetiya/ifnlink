@extends('layouts.app')

@section('title', 'Upgrade Paket | Omzetly.id')

@section('container')
    @php
        $currentTenant = auth()->user()?->tenant;
        $currentPlanId = $currentTenant?->plan_id;
        $gridColsClass = $plans->count() >= 3 ? 'md:grid-cols-3' : 'md:grid-cols-2';
    @endphp

    <div class="px-3 sm:px-6 lg:px-8 py-4 sm:py-6 max-w-6xl mx-auto">
        {{-- Header & Navigasi Kembali --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                    Upgrade Paket
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Pilih kapasitas dan modul yang sesuai untuk mengembangkan operasional toko Anda.
                </p>
            </div>

            <a href="{{ route('status.langganan') }}"
                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/70 transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Status Langganan
            </a>
        </div>

        {{-- Alerts --}}
        @if (session('error'))
            <div
                class="mb-5 px-4 py-3 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs sm:text-sm font-medium flex items-start gap-2.5">
                <svg class="w-4 h-4 shrink-0 mt-0.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (session('status'))
            <div
                class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-xs sm:text-sm font-medium flex items-start gap-2.5">
                <svg class="w-4 h-4 shrink-0 mt-0.5 text-emerald-500" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @error('plan_id')
            <div
                class="mb-5 px-4 py-3 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs sm:text-sm font-medium">
                {{ $message }}
            </div>
        @enderror

        {{-- Daftar Paket --}}
        @if ($plans->isEmpty())
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-8 text-center">
                <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                    Belum ada paket upgrade yang tersedia saat ini.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 {{ $gridColsClass }} gap-5">
                @foreach ($plans as $plan)
                    @php
                        $isCurrentPlan = $currentPlanId && (string) $currentPlanId === (string) $plan->id;
                        $features = $plan->display_features;
                        $durasiLabel =
                            ($plan->durasi_hari ?? 30) == 30 ? '/ bulan' : '/ ' . $plan->durasi_hari . ' hari';
                    @endphp

                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl border p-5 sm:p-6 flex flex-col justify-between transition-colors {{ $isCurrentPlan ? 'border-blue-500 ring-1 ring-blue-500/30' : 'border-slate-200 dark:border-slate-700' }}">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                                    {{ $plan->nama_paket }}
                                </h2>

                                @if ($isCurrentPlan)
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800 shrink-0">
                                        Paket Saat Ini
                                    </span>
                                @elseif (is_null($plan->allowed_menus))
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800 shrink-0">
                                        PRO
                                    </span>
                                @endif
                            </div>

                            <div class="mt-3 pb-4 border-b border-slate-100 dark:border-slate-700/80">
                                @if (!empty($plan->harga_normal) && $plan->harga_normal > $plan->harga)
                                    <p class="text-xs font-medium text-slate-400 line-through">
                                        Rp {{ number_format($plan->harga_normal, 0, ',', '.') }}
                                    </p>
                                @endif

                                @if ((float) $plan->harga == 0)
                                    <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">
                                        Gratis
                                        <span class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400">
                                            / {{ $plan->durasi_hari ?? 14 }} hari
                                        </span>
                                    </p>
                                @else
                                    <p
                                        class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums">
                                        Rp {{ number_format($plan->harga, 0, ',', '.') }}
                                        <span class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400">
                                            {{ $durasiLabel }}
                                        </span>
                                    </p>
                                @endif
                            </div>

                            <ul class="mt-4 space-y-2.5">
                                @forelse ($features as $fitur)
                                    <li
                                        class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-700 dark:text-slate-300">
                                        <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>{{ $fitur }}</span>
                                    </li>
                                @empty
                                    <li class="text-xs text-slate-400 dark:text-slate-500">
                                        Akses penuh fitur operasional sesuai paket.
                                    </li>
                                @endforelse
                            </ul>
                        </div>

                        <form action="{{ route('status.upgrade-proses') }}" method="POST" class="mt-6 pt-2">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button type="submit"
                                class="w-full py-2.5 px-4 text-xs sm:text-sm font-bold text-white {{ $isCurrentPlan ? 'bg-slate-800 hover:bg-slate-900' : 'bg-blue-600 hover:bg-blue-700' }} rounded-xl transition-colors flex items-center justify-center gap-2">
                                <span>{{ $isCurrentPlan ? 'Perpanjang Paket Ini' : 'Pilih Paket & Bayar' }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
