<nav class="bg-[#1d62fb] border-b border-blue-700 fixed w-full z-20 top-0 start-0">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-14 items-center justify-between">
            <div class="flex items-center gap-4">
                <span
                    class="text-white font-extrabold select-none cursor-default text-xl sm:text-2xl truncate max-w-[160px] sm:max-w-none">
                    @auth
                        {{ Auth::user()->tenant->nama_toko ?? 'Tanpa Toko' }}
                    @endauth
                </span>

                <ul class="hidden md:flex items-center gap-1 text-sm">
                    {{-- Home --}}
                    <li>
                        <a href="{{ route('main') }}"
                            class="flex items-center gap-1.5 px-3 py-2 rounded-lg
                                {{ request()->routeIs('main') ? 'text-white font-semibold bg-white/15' : 'text-blue-100 hover:text-white hover:bg-white/10' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path
                                    d="m4 12 8-8 8 8M6 10.5V19a1 1 0 0 0 1 1h3v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h3a1 1 0 0 0 1-1v-8.5" />
                            </svg>
                            Home
                        </a>
                    </li>

                    {{-- Transaksi --}}
                    <li class="relative" x-data="{ open: false }" x-on:click.outside="open = false">
                        <button type="button" x-on:click="open = !open"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium focus:outline-none
                                {{ request()->routeIs('transaksi-bank*') || request()->routeIs('transaksi_banks.*') || request()->routeIs('pos.index') || request()->routeIs('inject-voucher.*') ? 'text-white font-semibold bg-white/15' : 'text-blue-100 hover:text-white hover:bg-white/10' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path
                                    d="M17 8H5m12 0a1 1 0 0 1 1 1v2.6M17 8l-4-4M5 8a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.6M5 8l4-4 4 4m6 4h-4a2 2 0 1 0 0 4h4a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1Z" />
                            </svg>
                            Transaksi
                            <svg class="w-4 h-4 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M6 9l6 6 6-6"></path>
                            </svg>
                        </button>

                        <div x-show="open" x-cloak
                            class="absolute left-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-30">
                            @php $isPos = request()->routeIs('pos.index'); @endphp
                            <a href="{{ route('pos.index') }}"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-slate-50
                                    {{ $isPos ? 'text-[#1d62fb] font-bold bg-blue-50/60' : 'text-slate-700' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path
                                        d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                POS Transaksi
                            </a>
                            <a href="{{ route('inject-voucher.index') }}"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-slate-50
                                    {{ request()->routeIs('inject-voucher.*') ? 'text-[#1d62fb] font-bold bg-blue-50/60' : 'text-slate-700' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                Inject Voucher
                            </a>
                            <a href="{{ route('transaksi-bank') }}"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-slate-50
                                    {{ request()->routeIs('transaksi-bank*') || request()->routeIs('transaksi_banks.*') ? 'text-[#1d62fb] font-bold bg-blue-50/60' : 'text-slate-700' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                Transaksi Bank
                            </a>
                        </div>
                    </li>

                    {{-- Laporan --}}
                    <li class="relative" x-data="{ open: false }" x-on:click.outside="open = false">
                        <button type="button" x-on:click="open = !open"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium focus:outline-none
                                {{ request()->routeIs('laporan-bank') || request()->routeIs('laporan-bank.rekap') || request()->routeIs('laporan_konter') || request()->routeIs('pos.laporan') ? 'text-white font-semibold bg-white/15' : 'text-blue-100 hover:text-white hover:bg-white/10' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path
                                    d="M6 4v10m0 0a2 2 0 1 0 0 4m0-4a2 2 0 1 1 0 4m0 0v2m6-16v2m0 0a2 2 0 1 0 0 4m0-4a2 2 0 1 1 0 4m0 0v10m6-16v10m0 0a2 2 0 1 0 0 4m0-4a2 2 0 1 1 0 4m0 0v2" />
                            </svg>
                            Laporan
                            <svg class="w-4 h-4 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M6 9l6 6 6-6"></path>
                            </svg>
                        </button>

                        <div x-show="open" x-cloak
                            class="absolute left-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-30">
                            @php $isLapPos = request()->routeIs('pos.laporan'); @endphp
                            <a href="{{ route('pos.laporan') }}"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-slate-50
                                    {{ $isLapPos ? 'text-[#1d62fb] font-bold bg-blue-50/60' : 'text-slate-700' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Laporan POS
                            </a>
                            <a href="{{ route('laporan-bank') }}"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm hover:bg-slate-50
                                    {{ request()->routeIs('laporan-bank') || request()->routeIs('laporan-bank.rekap') ? 'text-[#1d62fb] font-bold bg-blue-50/60' : 'text-slate-700' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Laporan Bank
                            </a>
                        </div>
                    </li>

                    {{-- Retur --}}
                    <li>
                        @php $isRetur = request()->routeIs('retur.*'); @endphp
                        <a href="{{ route('retur.riwayat') }}"
                            class="flex items-center gap-1.5 px-3 py-2 rounded-lg
                            {{ $isRetur ? 'text-white font-semibold bg-white/15' : 'text-blue-100 hover:text-white hover:bg-white/10' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path
                                    d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14v-2a4 4 0 00-3-3.87M4 7a3 3 0 013-3h1m8 0a3 3 0 013 3v1" />
                            </svg>
                            Retur
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Dropdown Profil & Bantuan --}}
            <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false">
                <button type="button" x-on:click="open = !open"
                    class="flex items-center gap-2 text-white text-sm font-medium hover:bg-white/10 rounded-lg px-2 py-1.5 focus:outline-none">
                    <span
                        class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-xs font-semibold shrink-0">
                        @auth
                            {{ strtoupper(substr(Auth::user()->name ?? '?', 0, 1)) }}
                        @endauth
                    </span>
                    <span class="hidden sm:inline max-w-[100px] truncate">
                        @auth{{ Auth::user()->name }}@endauth
                    </span>
                    <svg class="w-4 h-4 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M6 9l6 6 6-6"></path>
                    </svg>
                </button>

                <div x-show="open" x-cloak
                    class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-30">
                    <a href="{{ route('bantuan.index') }}"
                        class="w-full px-4 py-2 text-sm font-medium flex items-center gap-2.5 {{ request()->routeIs('bantuan.*') ? 'text-[#1d62fb] font-bold bg-blue-50/60' : 'text-slate-700 hover:bg-slate-50' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        <span>Masukan &amp; Bantuan</span>
                    </a>

                    <div class="my-1 border-t border-slate-100"></div>

                    <form method="POST" action="{{ route('logout') }}" id="logoutForm"
                        onsubmit="return handleLogout(this)">
                        @csrf
                        <button type="submit" id="btnLogout"
                            class="w-full px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-2.5 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg id="logoutIcon" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <svg id="logoutSpinner" class="hidden w-4 h-4 animate-spin shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            <span id="logoutText">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- Mobile Nav Bottom --}}
<div id="mobile-bottom-nav" class="fixed md:hidden bottom-0 inset-x-0 z-40 pointer-events-none"
    x-data="{
        activeMenu: null,
        toggle(name, triggerEl) {
            this.activeMenu = this.activeMenu === name ? null : name;
            if (this.activeMenu && triggerEl) {
                this.$nextTick(() => positionMobileDropdown(name, triggerEl));
            }
        },
        close() {
            this.activeMenu = null;
        }
    }" x-on:click.outside="close()" x-on:keydown.escape.window="close()">

    {{-- Popup Transaksi --}}
    <div id="mobile-dropdown-transaksi" x-show="activeMenu === 'transaksi'" x-cloak style="--arrow-x: 96px;"
        class="fixed z-40 w-52 bg-white border border-slate-200 rounded-xl shadow-lg p-1.5 pointer-events-auto">
        @php $isPosMobile = request()->routeIs('pos.index'); @endphp
        <a href="{{ route('pos.index') }}"
            class="touch-manipulation flex items-center gap-2.5 px-3 py-2.5 text-sm rounded-lg active:bg-slate-100 {{ $isPosMobile ? 'bg-blue-50 text-[#1d62fb] font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path
                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
            POS Transaksi
        </a>

        @php $isInjectMobile = request()->routeIs('inject-voucher.*'); @endphp
        <a href="{{ route('inject-voucher.index') }}"
            class="touch-manipulation flex items-center gap-2.5 px-3 py-2.5 text-sm rounded-lg active:bg-slate-100 {{ $isInjectMobile ? 'bg-blue-50 text-[#1d62fb] font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            Inject Voucher
        </a>

        @php $isTxBank = request()->routeIs('transaksi-bank*') || request()->routeIs('transaksi_banks.*'); @endphp
        <a href="{{ route('transaksi-bank') }}"
            class="touch-manipulation flex items-center gap-2.5 px-3 py-2.5 text-sm rounded-lg active:bg-slate-100 {{ $isTxBank ? 'bg-blue-50 text-[#1d62fb] font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
            Transaksi Bank
        </a>

        <span aria-hidden="true" style="left: var(--arrow-x);"
            class="pointer-events-none absolute -bottom-2 -translate-x-1/2 w-3.5 h-3.5 bg-white border-r border-b border-slate-200 rotate-45">
        </span>
    </div>

    {{-- Popup Laporan --}}
    <div id="mobile-dropdown-laporan" x-show="activeMenu === 'laporan'" x-cloak style="--arrow-x: 96px;"
        class="fixed z-40 w-48 bg-white border border-slate-200 rounded-xl shadow-lg p-1.5 pointer-events-auto">
        @php $isLapPosMobile = request()->routeIs('pos.laporan'); @endphp
        <a href="{{ route('pos.laporan') }}"
            class="touch-manipulation flex items-center gap-2.5 px-3 py-2.5 text-sm rounded-lg active:bg-slate-100 {{ $isLapPosMobile ? 'bg-blue-50 text-[#1d62fb] font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Laporan POS
        </a>

        @php $isLapBank = request()->routeIs('laporan-bank') || request()->routeIs('laporan-bank.rekap'); @endphp
        <a href="{{ route('laporan-bank') }}"
            class="touch-manipulation flex items-center gap-2.5 px-3 py-2.5 text-sm rounded-lg active:bg-slate-100 {{ $isLapBank ? 'bg-blue-50 text-[#1d62fb] font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path
                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Laporan Bank
        </a>

        <span aria-hidden="true" style="left: var(--arrow-x);"
            class="pointer-events-none absolute -bottom-2 -translate-x-1/2 w-3.5 h-3.5 bg-white border-r border-b border-slate-200 rotate-45">
        </span>
    </div>

    {{-- Bar Bottom Nav --}}
    <div id="mobile-bottom-bar"
        class="relative z-50 bg-white border-t border-slate-200 flex items-center justify-between h-16 w-full px-2 pointer-events-auto">

        {{-- 1. Menu Home --}}
        @php $isHome = request()->routeIs('main'); @endphp
        <a href="{{ route('main') }}"
            class="touch-manipulation relative flex-1 flex flex-col items-center justify-center h-full active:bg-slate-100 rounded-lg {{ $isHome ? 'text-[#1d62fb]' : 'text-slate-500' }}">
            <div class="flex flex-col items-center gap-0.5">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path
                        d="m4 12 8-8 8 8M6 10.5V19a1 1 0 0 0 1 1h3v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h3a1 1 0 0 0 1-1v-8.5" />
                </svg>
                <span class="text-[10px] {{ $isHome ? 'font-bold' : 'font-medium' }}">Beranda</span>
            </div>
            @if ($isHome)
                <span class="absolute bottom-1 w-1.5 h-1.5 bg-[#1d62fb] rounded-full"></span>
            @endif
        </a>

        {{-- 2. Menu Transaksi --}}
        @php $isTransaksi = request()->routeIs('transaksi-bank*') || request()->routeIs('transaksi_banks.*') || request()->routeIs('pos.index') || request()->routeIs('inject-voucher.*'); @endphp
        <div class="relative flex-1 flex items-center justify-center h-full">
            <button type="button" data-nav-trigger="transaksi" x-on:click="toggle('transaksi', $el)"
                class="touch-manipulation relative flex flex-col items-center justify-center w-full h-full active:bg-slate-100 rounded-lg outline-none {{ $isTransaksi ? 'text-[#1d62fb]' : 'text-slate-500' }}">
                <div class="flex flex-col items-center gap-0.5">
                    <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path
                            d="M17 8H5m12 0a1 1 0 0 1 1 1v2.6M17 8l-4-4M5 8a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.6M5 8l4-4 4 4m6 4h-4a2 2 0 1 0 0 4h4a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1Z" />
                    </svg>
                    <span class="text-[10px] {{ $isTransaksi ? 'font-bold' : 'font-medium' }}">Transaksi</span>
                </div>
                @if ($isTransaksi)
                    <span class="absolute bottom-1 w-1.5 h-1.5 bg-[#1d62fb] rounded-full"></span>
                @endif
            </button>
        </div>

        {{-- 3. Menu Laporan --}}
        @php $isLaporan = request()->routeIs('laporan-bank') || request()->routeIs('laporan-bank.rekap') || request()->routeIs('laporan_konter') || request()->routeIs('pos.laporan'); @endphp
        <div class="relative flex-1 flex items-center justify-center h-full">
            <button type="button" data-nav-trigger="laporan" x-on:click="toggle('laporan', $el)"
                class="touch-manipulation relative flex flex-col items-center justify-center w-full h-full active:bg-slate-100 rounded-lg outline-none {{ $isLaporan ? 'text-[#1d62fb]' : 'text-slate-500' }}">
                <div class="flex flex-col items-center gap-0.5">
                    <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path
                            d="M6 4v10m0 0a2 2 0 1 0 0 4m0-4a2 2 0 1 1 0 4m0 0v2m6-16v2m0 0a2 2 0 1 0 0 4m0-4a2 2 0 1 1 0 4m0 0v10m6-16v10m0 0a2 2 0 1 0 0 4m0-4a2 2 0 1 1 0 4m0 0v2" />
                    </svg>
                    <span class="text-[10px] {{ $isLaporan ? 'font-bold' : 'font-medium' }}">Laporan</span>
                </div>
                @if ($isLaporan)
                    <span class="absolute bottom-1 w-1.5 h-1.5 bg-[#1d62fb] rounded-full"></span>
                @endif
            </button>
        </div>

        {{-- 4. Retur Mobile --}}
        @php $isReturMobile = request()->routeIs('retur.*'); @endphp
        <a href="{{ route('retur.riwayat') }}"
            class="touch-manipulation relative flex-1 flex flex-col items-center justify-center h-full active:bg-slate-100 rounded-lg {{ $isReturMobile ? 'text-[#1d62fb]' : 'text-slate-500' }}">
            <div class="flex flex-col items-center gap-0.5">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14v-2a4 4 0 00-3-3.87" />
                </svg>
                <span class="text-[10px] {{ $isReturMobile ? 'font-bold' : 'font-medium' }}">Retur</span>
            </div>
            @if ($isReturMobile)
                <span class="absolute bottom-1 w-1.5 h-1.5 bg-[#1d62fb] rounded-full"></span>
            @endif
        </a>

    </div>
</div>

<script>
    function positionMobileDropdown(name, triggerEl) {
        const dropdownEl = document.getElementById(`mobile-dropdown-${name}`);
        const barEl = document.getElementById('mobile-bottom-bar');
        if (!dropdownEl || !triggerEl) return;

        const margin = 12;
        const barRect = barEl ? barEl.getBoundingClientRect() : {
            top: window.innerHeight - 64
        };
        const btnRect = triggerEl.getBoundingClientRect();
        const btnCenterX = btnRect.left + (btnRect.width / 2);

        const menuWidth = dropdownEl.offsetWidth || 208;
        const minLeft = margin;
        const maxLeft = Math.max(margin, window.innerWidth - menuWidth - margin);

        let left = btnCenterX - (menuWidth / 2);
        left = Math.min(Math.max(left, minLeft), maxLeft);

        const bottomOffset = (window.innerHeight - barRect.top) + 10;

        const arrowMin = 18;
        const arrowMax = Math.max(arrowMin, menuWidth - 18);
        const arrowX = Math.min(Math.max(btnCenterX - left, arrowMin), arrowMax);

        dropdownEl.style.left = `${left}px`;
        dropdownEl.style.bottom = `${bottomOffset}px`;
        dropdownEl.style.setProperty('--arrow-x', `${arrowX}px`);
    }

    window.addEventListener('resize', () => {
        const txEl = document.getElementById('mobile-dropdown-transaksi');
        const lapEl = document.getElementById('mobile-dropdown-laporan');
        if (txEl && getComputedStyle(txEl).display !== 'none') {
            const btn = document.querySelector('[data-nav-trigger="transaksi"]');
            if (btn) positionMobileDropdown('transaksi', btn);
        }
        if (lapEl && getComputedStyle(lapEl).display !== 'none') {
            const btn = document.querySelector('[data-nav-trigger="laporan"]');
            if (btn) positionMobileDropdown('laporan', btn);
        }
    }, {
        passive: true
    });

    function handleLogout(form) {
        const btn = document.getElementById('btnLogout');
        const icon = document.getElementById('logoutIcon');
        const spinner = document.getElementById('logoutSpinner');
        const text = document.getElementById('logoutText');

        if (btn && btn.disabled) {
            return false;
        }

        if (btn) btn.disabled = true;
        if (icon) icon.classList.add('hidden');
        if (spinner) spinner.classList.remove('hidden');
        if (text) text.textContent = 'Keluar...';

        return true;
    }
</script>
