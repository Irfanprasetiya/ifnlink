{{-- File: resources/views/layouts/nav.blade.php --}}
<nav class="fixed top-0 z-50 w-full bg-blue-600 text-white border-b border-blue-700 shadow-md transition-all">
    <div class="px-3 sm:px-4 h-14 flex items-center">
        <div class="flex items-center justify-between gap-4 w-full">


            {{-- Kiri: Tombol Sidebar & Branding --}}
            <div class="flex items-center justify-start rtl:justify-end gap-3 sm:gap-4 min-w-0">
                <button x-on:click="sidebarOpen = !sidebarOpen"
                    class="inline-flex items-center justify-center p-2 text-blue-100 rounded-lg hover:bg-blue-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 transition-colors shrink-0">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z" />
                    </svg>
                </button>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <span
                        class="self-center font-extrabold tracking-tight select-none cursor-default text-white text-lg sm:text-xl md:text-2xl lg:text-2xl truncate">
                        @auth
                            {{ Auth::user()->tenant->nama_toko ?? (Auth::user()->role === 'developer' ? 'Developer Dashboard' : 'Dashboard') }}
                        @endauth
                    </span>
                </a>
            </div>

            {{-- Tengah: Tanggal + Status + Upgrade Button (Desktop) --}}
            @unless (session('impersonator_id'))
                <div class="hidden lg:flex items-center gap-3 flex-1 justify-center">
                    <span class="text-sm text-blue-100 font-medium">
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}
                    </span>

                    {{-- Badge Status Langganan (Kecuali Developer) --}}
                    @auth
                        @if (Auth::user()->role !== 'developer')
                            <span class="text-blue-400">|</span>
                            @php
                                $tenant = Auth::user()->tenant;
                                $currentPlan = $tenant?->plan;
                                $isFree = !$currentPlan || $currentPlan->harga == 0;

                                // Cek apakah ada QRIS menunggu verifikasi
                                $hasQrisVerify = false;
                                if ($tenant) {
                                    $hasQrisVerify = \App\Models\Pembayaran::where('tenant_id', $tenant->id_tenant)
                                        ->where('metode', 'qris_manual')
                                        ->where('status', 'menunggu_verifikasi')
                                        ->exists();
                                }

                                // Cek status expired konsisten hingga akhir hari (23:59:59)
                                $endOfDayBerakhir = $tenant?->tanggal_berakhir
                                    ? \Carbon\Carbon::parse($tenant->tanggal_berakhir)->endOfDay()
                                    : null;

                                $isExpired =
                                    $tenant &&
                                    ($tenant->status_langganan === 'expired' ||
                                        ($tenant->status_langganan === 'active' &&
                                            $endOfDayBerakhir &&
                                            now()->greaterThan($endOfDayBerakhir)));
                            @endphp

                            {{-- Badge Status Sinkron: Suspended / Diverifikasi / Expired / Pending / Trial / Aktif --}}
                            @if ($tenant && $tenant->status_langganan === 'suspended')
                                <span
                                    class="text-[10px] bg-rose-500/25 text-rose-100 px-3 py-1 rounded-full font-bold flex items-center gap-1.5 border border-rose-300/40">
                                    <span class="w-2 h-2 rounded-full bg-rose-300"></span>
                                    SUSPENDED
                                </span>
                            @elseif ($hasQrisVerify)
                                <span
                                    class="text-[10px] bg-blue-400/20 text-blue-100 px-3 py-1 rounded-full font-bold flex items-center gap-1.5 border border-blue-400/30">
                                    <span class="w-2 h-2 rounded-full bg-blue-200 animate-pulse"></span>
                                    DIVERIFIKASI
                                </span>
                            @elseif ($isExpired)
                                <span
                                    class="text-[10px] bg-rose-400/20 text-rose-100 px-3 py-1 rounded-full font-bold flex items-center gap-1.5 border border-rose-400/30">
                                    <span class="w-2 h-2 rounded-full bg-rose-300"></span>
                                    EXPIRED
                                </span>
                            @elseif ($tenant && $tenant->status_langganan === 'pending')
                                <span
                                    class="text-[10px] bg-amber-400/20 text-amber-200 px-3 py-1 rounded-full font-bold flex items-center gap-1.5 border border-amber-400/30">
                                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                    PENDING
                                </span>
                            @elseif ($tenant && $tenant->status_langganan === 'trial')
                                <span
                                    class="text-[10px] bg-amber-400/20 text-amber-200 px-3 py-1 rounded-full font-bold flex items-center gap-1.5 border border-amber-400/30">
                                    <span class="w-2 h-2 rounded-full bg-amber-300"></span>
                                    TRIAL
                                </span>
                            @else
                                <span
                                    class="text-[10px] bg-emerald-400/20 text-emerald-200 px-3 py-1 rounded-full font-bold flex items-center gap-1.5 border border-emerald-400/30">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    AKTIF
                                </span>
                            @endif

                            {{-- Tombol Upgrade PRO (Hanya untuk paket gratis & tidak sedang suspended) --}}
                            @if ($isFree && (!$tenant || $tenant->status_langganan !== 'suspended'))
                                <a href="{{ route('upgrade') }}"
                                    class="flex items-center gap-1.5 bg-white text-blue-600 px-3 py-1.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider hover:bg-blue-50 hover:scale-105 transition-all shadow-sm">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Upgrade PRO
                                </a>
                            @endif
                        @endif
                    @endauth
                </div>
            @endunless

            {{-- Tengah: Banner Impersonation --}}
            @if (session('impersonator_id'))
                <div class="hidden lg:block flex-1 max-w-2xl mx-4">
                    <div class="bg-amber-400 text-amber-900 rounded-lg shadow-sm">
                        <div class="px-4 py-2 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-2.5 text-sm font-medium">
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="truncate">
                                    @auth
                                        Login sebagai <strong class="font-bold">{{ auth()->user()->name }}</strong>
                                        <span class="opacity-80 text-xs">({{ auth()->user()->role }})</span> &bull;
                                        <strong
                                            class="font-bold">{{ auth()->user()->tenant->nama_toko ?? 'Unknown' }}</strong>
                                    @endauth
                                </span>
                            </div>
                            <form action="{{ route('developer.logout-impersonate') }}" method="POST"
                                class="m-0 shrink-0">
                                @csrf
                                <button type="submit"
                                    class="bg-white/90 hover:bg-white text-amber-900 border border-transparent px-3 py-1.5 rounded-md text-xs font-bold uppercase tracking-wide transition-colors shadow-sm">
                                    Kembali
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Kanan: Notifikasi & User Profile --}}
            <div class="flex items-center shrink-0">
                <div class="flex items-center gap-3">

                    {{-- Notifikasi Stok Menipis (Kecuali Developer) --}}
                    @auth
                        @if (Auth::user()->role !== 'developer')
                            @php
                                $stokMenipisCount = App\Models\ProdukKonter::where('tenant_id', Auth::user()->tenant_id)
                                    ->where('stok', '<=', 5)
                                    ->count();
                            @endphp

                            <a href="{{ route('stok_history.menipis') }}"
                                class="relative flex items-center justify-center w-10 h-10 text-blue-100 rounded-full hover:bg-blue-700 hover:text-white transition-colors"
                                title="Stok Menipis">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>

                                @if ($stokMenipisCount > 0)
                                    <span
                                        class="absolute -top-1 -right-1 bg-rose-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-blue-600">
                                        {{ $stokMenipisCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        {{-- Nama User --}}
                        <div class="hidden md:block text-right">
                            <span
                                class="block text-sm sm:text-base font-semibold text-white tracking-wide">{{ Auth::user()->name }}</span>
                        </div>
                    @endauth

                    <button type="button"
                        class="flex items-center justify-center w-10 h-10 text-sm bg-blue-700 border border-blue-500 rounded-full focus:ring-4 focus:ring-blue-400 hover:bg-blue-800 transition-all shadow-sm"
                        data-dropdown-toggle="dropdown-user">
                        <svg class="w-5 h-5 text-blue-100" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    {{-- Dropdown Modal User --}}
                    <div class="z-50 hidden my-4 list-none bg-white border border-slate-100 rounded-xl shadow-xl w-52 overflow-hidden dark:bg-slate-800 dark:border-slate-700"
                        id="dropdown-user">

                        @if (session('impersonator_id'))
                            <div
                                class="block lg:hidden px-4 py-3 bg-amber-50 border-b border-amber-100 text-xs text-amber-800">
                                <span class="block font-bold mb-1.5">Mode Developer</span>
                                <form action="{{ route('developer.logout-impersonate') }}" method="POST"
                                    class="m-0">
                                    @csrf
                                    <button type="submit"
                                        class="w-full bg-white hover:bg-amber-100 text-amber-700 border border-amber-200 px-2.5 py-1.5 rounded text-xs font-bold transition-colors shadow-sm">
                                        Kembali ke Developer
                                    </button>
                                </form>
                            </div>
                        @endif

                        <ul class="py-1.5 text-slate-700">
                            <form method="POST" action="{{ route('logout') }}" id="logoutForm"
                                onsubmit="return handleLogout(this)">
                                @csrf
                                <button type="submit" id="btnLogout"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-rose-600 hover:bg-rose-50 dark:hover:bg-slate-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-transparent">
                                    <svg id="logoutIcon" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <svg id="logoutSpinner" class="hidden w-4 h-4 animate-spin shrink-0"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    <span id="logoutText">Log Out</span>
                                </button>
                            </form>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    function handleLogout(form) {
        const btn = document.getElementById('btnLogout');
        const icon = document.getElementById('logoutIcon');
        const spinner = document.getElementById('logoutSpinner');
        const text = document.getElementById('logoutText');

        if (btn.disabled) {
            return false;
        }

        btn.disabled = true;
        icon.classList.add('hidden');
        spinner.classList.remove('hidden');
        text.textContent = 'Keluar...';

        return true;
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
