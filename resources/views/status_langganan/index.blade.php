@extends('layouts.app')

@section('title', 'Status Langganan')

@section('container')
    @php
        $pendingPembayaran = $pembayarans->where('status', 'pending')->first();
        $hasPending = (bool) $pendingPembayaran;

        // Sembunyikan order batal yang belum sempat memilih metode pembayaran
        $riwayatPembayaran = $pembayarans->reject(function ($item) {
            return $item->status === 'cancelled' && $item->metode === 'midtrans';
        });

        // Pembayaran lunas terakhir sebagai patokan awal periode aktif saat ini
        $lastConfirmed = $pembayarans->where('status', 'confirmed')->first();

        // Hitung sisa hari secara presisi per hari kalender
        $endDate = $tenant->tanggal_berakhir ? \Carbon\Carbon::parse($tenant->tanggal_berakhir)->endOfDay() : null;
        $sisaHari = $endDate
            ? (int) now()
                ->startOfDay()
                ->diffInDays($endDate->copy()->startOfDay(), false)
            : 0;

        $isFreePlan = !$tenant->plan || $tenant->plan->harga == 0;
        $isSuspended = $tenant->status_langganan === 'suspended';
        $isPendingPayment = !$isSuspended && ($tenant->status_langganan === 'pending' || $hasPending);
        $isExpiredStatus = !$isSuspended && !$isFreePlan && ($isExpired || $sisaHari < 0);
        $canRenewEarly = !$isSuspended && !$isFreePlan && !$isExpiredStatus && $sisaHari <= 7;

        $activeUsersCount = $tenant->users->count();
        $maxUsers = $tenant->max_user ?? ($isFreePlan ? 3 : 10);
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 sm:py-8 min-h-screen">
        <!-- Header + Quick Action -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 sm:mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    Langganan Saya
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm sm:text-base">
                    Pantau masa aktif paket, kuota akun, dan riwayat tagihan Anda.
                </p>
            </div>

            @unless ($isSuspended)
                <div class="flex items-center gap-3 self-start sm:self-auto">
                    <a href="{{ route('upgrade') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/70 shadow-sm transition">
                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span>{{ $isFreePlan ? 'Upgrade ke PRO' : 'Lihat Pilihan Paket' }}</span>
                    </a>
                </div>
            @endunless
        </div>

        <!-- Flash Alerts -->
        @if (session('success'))
            <div
                class="flex items-center gap-3 mb-6 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800/60 text-emerald-800 dark:text-emerald-300 px-4 py-3.5 rounded-2xl shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="currentColor"
                    viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center gap-3 mb-6 bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800/60 text-rose-800 dark:text-rose-300 px-4 py-3.5 rounded-2xl shadow-sm">
                <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
                <span class="font-medium text-sm">{{ session('error') }}</span>
            </div>
        @endif

        @if (session('info'))
            <div
                class="flex items-center gap-3 mb-6 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800/60 text-blue-800 dark:text-blue-300 px-4 py-3.5 rounded-2xl shadow-sm">
                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd" />
                </svg>
                <span class="font-medium text-sm">{{ session('info') }}</span>
            </div>
        @endif

        {{-- BANNER TAGIHAN PENDING --}}
        @if (!$isSuspended && ($hasPendingPayment ?? $hasPending) && $pendingPembayaran)
            @php
                $pendingPlan =
                    \App\Models\Plan::find($pendingPembayaran->plan_id ?? session('upgrade_plan_id')) ?? $tenant->plan;
                $pendingHarga = $pendingPembayaran->jumlah;
                $pendingNama = $pendingPlan ? $pendingPlan->nama_paket : $tenant->plan->nama_paket ?? '-';
            @endphp

            <div
                class="mb-6 bg-amber-50/90 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/70 rounded-2xl p-4 sm:p-5 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div
                            class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/60 border border-amber-200 dark:border-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-amber-700 dark:text-amber-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-amber-900 dark:text-amber-200 text-sm sm:text-base">
                                    Menunggu Penyelesaian Pembayaran
                                </h3>
                                @if ($pendingPembayaran->order_id)
                                    <span
                                        class="font-mono text-[11px] bg-amber-100 dark:bg-amber-900/70 text-amber-800 dark:text-amber-300 px-2 py-0.5 rounded-md">
                                        #{{ $pendingPembayaran->order_id }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs sm:text-sm text-amber-800/90 dark:text-amber-300/90 mt-1">
                                Paket <strong>{{ $pendingNama }}</strong> sebesar
                                <strong class="tabular-nums">Rp {{ number_format($pendingHarga, 0, ',', '.') }}</strong>.
                                Selesaikan pembayaran atau batalkan tagihan sebelum memilih paket lain.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0 pl-13 sm:pl-0">
                        <a href="{{ route('checkout', $pendingPlan->id ?? $tenant->plan_id) }}"
                            class="inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold shadow-sm transition">
                            <span>Lanjutkan Bayar</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        <form action="{{ route('status.batalkan') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center justify-center bg-white dark:bg-gray-800 border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold hover:bg-rose-50 dark:hover:bg-rose-950/50 transition"
                                onclick="return confirm('Yakin ingin membatalkan tagihan ini?')">
                                Batalkan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <!-- TOP GRID: OVERVIEW PAKET & PUSAT AKSI -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">

            <!-- KIRI: Detail Paket & Kuota -->
            <div
                class="lg:col-span-7 xl:col-span-8 relative overflow-hidden rounded-3xl bg-white dark:bg-gray-800 p-6 sm:p-8 shadow-sm border border-gray-200/90 dark:border-gray-700 flex flex-col justify-between">
                <div
                    class="absolute -right-20 -top-20 h-56 w-56 rounded-full bg-blue-50/80 dark:bg-blue-900/15 blur-3xl pointer-events-none">
                </div>

                <div class="relative z-10">
                    <!-- Top Row: Plan Name & Status Badge -->
                    <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
                        <div>
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="text-blue-600 dark:text-blue-400 text-xs font-bold uppercase tracking-widest">
                                    Paket Saat Ini
                                </span>
                                @if ($isFreePlan)
                                    <span
                                        class="text-[11px] bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-2.5 py-0.5 rounded-full font-bold">
                                        GRATIS
                                    </span>
                                @else
                                    <span
                                        class="text-[11px] bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 px-2.5 py-0.5 rounded-full font-bold tabular-nums">
                                        Rp {{ number_format($tenant->plan->harga, 0, ',', '.') }} /
                                        {{ $tenant->plan->durasi_hari ?? 30 }} hari
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-2xl sm:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                                {{ $tenant->plan->nama_paket ?? 'Paket Dasar' }}
                            </h2>
                        </div>

                        <div>
                            @if ($isSuspended)
                                <span
                                    class="inline-flex items-center gap-2 bg-rose-50 border border-rose-200 text-rose-700 dark:bg-rose-900/30 dark:border-rose-800 dark:text-rose-400 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold">
                                    <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                                    Suspended
                                </span>
                            @elseif ($isExpiredStatus)
                                <span
                                    class="inline-flex items-center gap-2 bg-rose-50 border border-rose-200 text-rose-700 dark:bg-rose-900/30 dark:border-rose-800 dark:text-rose-400 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    Berakhir
                                </span>
                            @elseif ($tenant->status_langganan == 'active')
                                <span
                                    class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-400 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Aktif
                                </span>
                            @elseif($tenant->status_langganan == 'trial')
                                <span
                                    class="inline-flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-700 dark:bg-amber-900/30 dark:border-amber-800 dark:text-amber-400 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    Masa Trial
                                </span>
                            @elseif($tenant->status_langganan == 'pending')
                                <span
                                    class="inline-flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-700 dark:bg-amber-900/30 dark:border-amber-800 dark:text-amber-400 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                    Menunggu Bayar
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-2 bg-rose-50 border border-rose-200 text-rose-700 dark:bg-rose-900/30 dark:border-rose-800 dark:text-rose-400 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    {{ ucfirst($tenant->status_langganan) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Metadata Periode -->
                    <div
                        class="grid grid-cols-2 sm:grid-cols-3 gap-4 border-t border-gray-100 dark:border-gray-700/80 pt-5">
                        <div>
                            <p class="text-gray-500 dark:text-gray-400 text-xs mb-1">Bergabung Sejak</p>
                            <p class="font-bold text-gray-900 dark:text-white text-sm sm:text-base">
                                {{ $tenant->created_at->locale('id')->translatedFormat('d M Y') }}
                            </p>
                        </div>

                        @if ($lastConfirmed)
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-xs mb-1">Pembayaran Terakhir</p>
                                <p class="font-bold text-gray-900 dark:text-white text-sm sm:text-base">
                                    {{ \Carbon\Carbon::parse($lastConfirmed->tanggal_bayar ?? $lastConfirmed->created_at)->locale('id')->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        @endif

                        <div>
                            <p class="text-gray-500 dark:text-gray-400 text-xs mb-1">Berlaku Sampai</p>
                            <p class="font-bold text-gray-900 dark:text-white text-sm sm:text-base">
                                @if ($endDate)
                                    {{ $endDate->locale('id')->translatedFormat('d M Y') }}
                                @else
                                    <span class="text-gray-400 font-medium">Selamanya</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Progress Bar Masa Aktif (Paket Berbayar) -->
                    @if (!$isFreePlan && $endDate)
                        @php
                            $durasiPaket = (int) ($tenant->plan->durasi_hari ?? 30);
                            $cycleStart = $lastConfirmed
                                ? \Carbon\Carbon::parse(
                                    $lastConfirmed->tanggal_bayar ?? $lastConfirmed->created_at,
                                )->startOfDay()
                                : $endDate->copy()->subDays($durasiPaket)->startOfDay();
                            $totalDays = max(1, (int) $cycleStart->diffInDays($endDate->copy()->startOfDay()));
                            $elapsedDays = max(0, min($totalDays, $totalDays - max(0, $sisaHari)));
                            $percent = $sisaHari < 0 ? 100 : min(100, round(($elapsedDays / $totalDays) * 100));

                            $barColor = $isSuspended
                                ? 'bg-rose-500'
                                : ($sisaHari <= 3
                                    ? 'bg-rose-500'
                                    : ($sisaHari <= 7
                                        ? 'bg-amber-500'
                                        : 'bg-blue-600'));
                            $textStatusColor = $isSuspended
                                ? 'text-rose-600 dark:text-rose-400'
                                : ($sisaHari <= 3
                                    ? 'text-rose-600 dark:text-rose-400'
                                    : ($sisaHari <= 7
                                        ? 'text-amber-600 dark:text-amber-400'
                                        : 'text-blue-600 dark:text-blue-400'));
                        @endphp

                        <div
                            class="mt-6 bg-gray-50/90 dark:bg-gray-700/40 p-4 rounded-2xl border border-gray-100 dark:border-gray-700">
                            <div class="flex justify-between items-center text-xs sm:text-sm mb-2">
                                <span class="font-semibold text-gray-700 dark:text-gray-300">Sisa Masa Aktif</span>
                                <span class="font-bold tabular-nums {{ $textStatusColor }}">
                                    @if ($isSuspended)
                                        Ditangguhkan sementara
                                    @elseif ($sisaHari > 1)
                                        {{ $sisaHari }} hari tersisa
                                    @elseif ($sisaHari === 1)
                                        Berakhir besok (23:59)
                                    @elseif ($sisaHari === 0)
                                        Berakhir hari ini (23:59)
                                    @else
                                        Berakhir {{ abs($sisaHari) }} hari lalu
                                    @endif
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2.5 overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 {{ $barColor }}"
                                    style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Ringkasan Kuota Akun -->
                <div class="relative z-10 mt-6 pt-5 border-t border-gray-100 dark:border-gray-700/80">
                    <div class="grid grid-cols-3 gap-3 text-center sm:text-left">
                        <div class="bg-gray-50/70 dark:bg-gray-700/30 rounded-xl px-3.5 py-2.5">
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">Kuota User</p>
                            <p
                                class="text-sm sm:text-base font-extrabold text-gray-900 dark:text-white tabular-nums mt-0.5">
                                {{ $activeUsersCount }} <span class="text-xs font-normal text-gray-400">/
                                    {{ $maxUsers }}</span>
                            </p>
                        </div>
                        <div class="bg-gray-50/70 dark:bg-gray-700/30 rounded-xl px-3.5 py-2.5">
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">Transaksi Harian</p>
                            <p class="text-sm sm:text-base font-extrabold text-gray-900 dark:text-white mt-0.5">
                                {{ $isFreePlan ? '10 / hari' : 'Unlimited' }}
                            </p>
                        </div>
                        <div class="bg-gray-50/70 dark:bg-gray-700/30 rounded-xl px-3.5 py-2.5">
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">Metode Bayar</p>
                            <p class="text-sm sm:text-base font-extrabold text-gray-900 dark:text-white mt-0.5">
                                {{ $isFreePlan ? 'Gratis' : 'Otomatis' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KANAN: Status & Tindakan Langganan -->
            <div class="lg:col-span-5 xl:col-span-4 flex flex-col justify-between gap-6">
                @if ($isSuspended)
                    <div
                        class="bg-white dark:bg-gray-800 rounded-3xl p-6 sm:p-7 border border-rose-200 dark:border-rose-800/70 shadow-sm flex-1 flex flex-col justify-between">
                        <div class="text-center my-auto">
                            <div
                                class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-rose-50 dark:bg-rose-900/40 border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400 mb-4">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                            </div>
                            <h3 class="font-extrabold text-lg text-rose-700 dark:text-rose-400">
                                Layanan Ditangguhkan
                            </h3>
                            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1.5 leading-relaxed">
                                Akun toko Anda saat ini berstatus <strong>Suspended</strong> oleh administrator sistem.
                                Silakan hubungi tim dukungan Omzetly.id untuk mengaktifkan kembali layanan Anda.
                            </p>
                        </div>

                        <div class="mt-6">
                            <div
                                class="w-full text-center bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 font-bold py-3 px-4 rounded-xl text-xs">
                                Akses Transaksi Operasional Dikunci Sementara
                            </div>
                        </div>
                    </div>
                @elseif ($isFreePlan)
                    <div
                        class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-6 sm:p-7 text-white shadow-lg flex-1 flex flex-col justify-between">
                        <div>
                            <span
                                class="inline-block text-[11px] font-bold uppercase tracking-wider bg-white/15 px-3 py-1 rounded-full mb-4">
                                Tingkatkan Kapasitas
                            </span>
                            <h3 class="text-xl sm:text-2xl font-extrabold leading-snug mb-2">
                                Buka Transaksi Tanpa Batas
                            </h3>
                            <p class="text-sm text-blue-100 leading-relaxed mb-6">
                                Bebas limit 10 transaksi/hari, kelola lebih banyak kasir, dan nikmati laporan pembukuan
                                lengkap.
                            </p>
                        </div>

                        <a href="{{ route('upgrade') }}"
                            class="block w-full text-center bg-white text-blue-700 hover:bg-blue-50 font-extrabold py-3.5 px-5 rounded-xl shadow-md transition">
                            Upgrade ke PRO Sekarang
                        </a>
                    </div>
                @else
                    <div
                        class="bg-white dark:bg-gray-800 rounded-3xl p-6 sm:p-7 border border-gray-200/90 dark:border-gray-700 shadow-sm flex-1 flex flex-col justify-between">
                        @if ($isPendingPayment)
                            <div class="text-center my-auto">
                                <div
                                    class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-900/40 border border-amber-200 dark:border-amber-800 text-amber-600 dark:text-amber-400 mb-4">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="font-extrabold text-lg text-gray-900 dark:text-white">Tagihan Belum Dibayar</h3>
                                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1.5 leading-relaxed">
                                    Selesaikan pembayaran tagihan aktif agar layanan tetap berjalan tanpa gangguan.
                                </p>
                            </div>

                            <div class="mt-6 space-y-2.5">
                                <a href="{{ route('checkout', $pendingPembayaran->plan_id ?? $tenant->plan_id) }}"
                                    class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-sm transition">
                                    Bayar Sekarang
                                </a>
                            </div>
                        @elseif ($isExpiredStatus)
                            <div class="text-center my-auto">
                                <div
                                    class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-rose-50 dark:bg-rose-900/40 border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400 mb-4">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <h3 class="font-extrabold text-lg text-rose-700 dark:text-rose-400">Masa Aktif Berakhir
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1.5 leading-relaxed">
                                    Perpanjang paket <strong>{{ $tenant->plan->nama_paket }}</strong> untuk membuka kembali
                                    seluruh akses fitur.
                                </p>
                            </div>

                            <div class="mt-6 space-y-2.5">
                                <a href="{{ route('status.perpanjang') }}"
                                    class="block w-full text-center bg-rose-600 hover:bg-rose-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-sm transition">
                                    Perpanjang Sekarang
                                </a>
                                <a href="{{ route('upgrade') }}"
                                    class="block w-full text-center text-xs font-semibold text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200 py-1.5 transition">
                                    Atau ganti ke paket lain
                                </a>
                            </div>
                        @elseif ($canRenewEarly)
                            <div class="text-center my-auto">
                                <div
                                    class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-900/40 border border-amber-200 dark:border-amber-800 text-amber-600 dark:text-amber-400 mb-4">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="font-extrabold text-lg text-gray-900 dark:text-white">
                                    {{ $sisaHari === 0 ? 'Berakhir Hari Ini' : "Tersisa {$sisaHari} Hari" }}
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1.5 leading-relaxed">
                                    Perpanjang lebih awal sekarang—sisa hari aktif Anda akan otomatis diakumulasikan.
                                </p>
                            </div>

                            <div class="mt-6 space-y-2.5">
                                <a href="{{ route('status.perpanjang') }}"
                                    class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-sm transition">
                                    Perpanjang Langganan
                                </a>
                                <a href="{{ route('upgrade') }}"
                                    class="block w-full text-center text-xs font-semibold text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200 py-1.5 transition">
                                    Lihat opsi upgrade paket
                                </a>
                            </div>
                        @else
                            <div class="text-center my-auto">
                                <div
                                    class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-600 dark:text-emerald-400 mb-4">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="font-extrabold text-lg text-gray-900 dark:text-white">Langganan Aman</h3>
                                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1.5 leading-relaxed">
                                    Paket Anda aktif untuk <strong
                                        class="text-gray-800 dark:text-gray-200">{{ $sisaHari }}
                                        hari</strong> ke depan. Tombol perpanjangan otomatis dibuka 7 hari sebelum jatuh
                                    tempo.
                                </p>
                            </div>

                            <div class="mt-6">
                                <a href="{{ route('upgrade') }}"
                                    class="block w-full text-center bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-bold py-3 px-4 rounded-xl text-sm transition">
                                    Upgrade Paket
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- RIWAYAT TAGIHAN & PEMBAYARAN --}}
        <div
            class="bg-white dark:bg-gray-800 rounded-3xl border border-gray-200/90 dark:border-gray-700 shadow-sm overflow-hidden">
            <div
                class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">
                        Riwayat Tagihan &amp; Pembayaran
                    </h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        Unduh bukti invoice PDF untuk transaksi yang sudah lunas.
                    </p>
                </div>

                @if ($hasPendingPayment ?? $hasPending)
                    <span
                        class="inline-flex items-center gap-2 text-xs font-medium text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-800 px-3 py-1.5 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                        Memantau status otomatis
                    </span>
                @endif
            </div>

            @if ($riwayatPembayaran->count() > 0)
                {{-- Tampilan Mobile (< md) --}}
                <div class="md:hidden divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach ($riwayatPembayaran as $p)
                        @php
                            $metodeLabel = match ($p->metode) {
                                'bank_transfer', 'echannel' => 'Transfer Bank',
                                'gopay' => 'GoPay',
                                'qris' => 'QRIS',
                                'qris_manual' => 'QRIS Manual',
                                'midtrans' => 'Pembayaran Online',
                                default => ucfirst(str_replace('_', ' ', $p->metode ?? '-')),
                            };
                        @endphp
                        <div class="p-4 space-y-3" data-payment-id="{{ $p->id }}">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="font-mono text-xs font-bold text-gray-900 dark:text-white">
                                        #{{ $p->order_id ?? 'INV-' . str_pad($p->id, 5, '0', STR_PAD_LEFT) }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                        {{ $p->created_at->locale('id')->translatedFormat('d M Y, H:i') }} &bull;
                                        {{ $metodeLabel }}
                                    </p>
                                </div>

                                <div class="status-cell shrink-0">
                                    @if ($p->status == 'confirmed')
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">Lunas</span>
                                    @elseif($p->status == 'pending')
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200 animate-pulse">Menunggu</span>
                                    @elseif($p->status == 'rejected')
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200">Ditolak</span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">{{ ucfirst($p->status) }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <span class="text-sm font-extrabold text-gray-900 dark:text-white tabular-nums">
                                    Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                                </span>

                                @if ($p->status === 'confirmed')
                                    <a href="{{ route('status.invoice', $p->id) }}"
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        <span>Unduh Invoice</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Tampilan Desktop (≥ md) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left whitespace-nowrap" id="tabel-pembayaran">
                        <thead
                            class="bg-gray-50/80 dark:bg-gray-900/30 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-3.5 px-6">No. Tagihan</th>
                                <th class="py-3.5 px-6">Tanggal</th>
                                <th class="py-3.5 px-6">Metode</th>
                                <th class="py-3.5 px-6">Jumlah</th>
                                <th class="py-3.5 px-6 text-center">Status</th>
                                <th class="py-3.5 px-6 text-right">Invoice</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                            @foreach ($riwayatPembayaran as $p)
                                @php
                                    $metodeLabel = match ($p->metode) {
                                        'bank_transfer', 'echannel' => 'Transfer Bank',
                                        'gopay' => 'GoPay',
                                        'qris' => 'QRIS',
                                        'qris_manual' => 'QRIS Manual',
                                        'midtrans' => 'Pembayaran Online',
                                        default => ucfirst(str_replace('_', ' ', $p->metode ?? '-')),
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-700/30 transition"
                                    data-payment-id="{{ $p->id }}">
                                    <td class="py-4 px-6 font-mono text-xs font-bold text-gray-900 dark:text-white">
                                        #{{ $p->order_id ?? 'INV-' . str_pad($p->id, 5, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="py-4 px-6 text-gray-600 dark:text-gray-400">
                                        {{ $p->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="py-4 px-6 text-gray-700 dark:text-gray-300 font-medium">
                                        {{ $metodeLabel }}
                                    </td>
                                    <td class="py-4 px-6 font-extrabold text-gray-900 dark:text-white tabular-nums">
                                        Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-6 text-center status-cell">
                                        @if ($p->status == 'confirmed')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">Lunas</span>
                                        @elseif($p->status == 'pending')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200 animate-pulse">Menunggu</span>
                                        @elseif($p->status == 'rejected')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200">Ditolak</span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">{{ ucfirst($p->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        @if ($p->status === 'confirmed')
                                            <a href="{{ route('status.invoice', $p->id) }}"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-blue-50 hover:text-blue-700 dark:hover:bg-blue-900/40 dark:hover:text-blue-300 transition"
                                                title="Download PDF">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                </svg>
                                                <span>PDF</span>
                                            </a>
                                        @else
                                            <span class="text-gray-300 dark:text-gray-600">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-16 px-4 text-center">
                    <div
                        class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gray-100 dark:bg-gray-700 mb-4">
                        <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <p class="text-gray-900 dark:text-white font-bold text-base sm:text-lg">Belum ada riwayat tagihan</p>
                    <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1 max-w-sm mx-auto">
                        Semua transaksi pembayaran dan invoice langganan Anda akan tercatat otomatis di sini.
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- Polling Script --}}
    @if ($hasPendingPayment ?? $hasPending)
        <script>
            (function() {
                const URL_CEK = @json(route('status.langganan.cek'));
                const INTERVAL = 5000;
                let timer = null;
                let stopped = false;

                function badgeHtml(status) {
                    if (status === 'confirmed') {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">Lunas</span>';
                    }
                    if (status === 'pending') {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200 animate-pulse">Menunggu</span>';
                    }
                    if (status === 'rejected') {
                        return '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200">Ditolak</span>';
                    }
                    return '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">' +
                        status.charAt(0).toUpperCase() + status.slice(1) + '</span>';
                }

                async function poll() {
                    if (stopped) return;
                    try {
                        const res = await fetch(URL_CEK, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            credentials: 'same-origin',
                        });
                        if (!res.ok) return;
                        const json = await res.json();

                        (json.data || []).forEach(item => {
                            document.querySelectorAll('[data-payment-id="' + item.id + '"] .status-cell')
                                .forEach(cell => {
                                    cell.innerHTML = badgeHtml(item.status);
                                });
                        });

                        if (!json.has_pending) {
                            stopped = true;
                            if (timer) clearInterval(timer);
                            setTimeout(() => window.location.reload(), 800);
                        }
                    } catch (e) {
                        console.warn('Polling status gagal:', e);
                    }
                }

                timer = setInterval(poll, INTERVAL);
                poll();

                document.addEventListener('visibilitychange', () => {
                    if (document.hidden) {
                        if (timer) clearInterval(timer);
                    } else if (!stopped) {
                        timer = setInterval(poll, INTERVAL);
                        poll();
                    }
                });
            })();
        </script>
    @endif
@endsection