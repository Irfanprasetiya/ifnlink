@extends('layouts.frontend.app')

@section('container')
    @php
        $tenant = $tenant ?? Auth::user()->tenant;
        $isFreePlan = $isFreePlan ?? $tenant && $tenant->plan && $tenant->plan->harga == 0;
        $maxTransaksi = $maxTransaksi ?? ($isFreePlan ? 10 : 9999);

        if (!isset($todayCount)) {
            $todayTransaksi =
                $tenant && $isFreePlan
                    ? App\Models\TransaksiBank::where('tenant_id', $tenant->id_tenant)
                        ->whereBetween('waktu_transaksi', [now()->startOfDay(), now()->endOfDay()])
                        ->count()
                    : 0;
            $todayCount = intdiv($todayTransaksi, 2);
        }

        $getBankBadge = function ($nama) {
            $n = strtolower(trim($nama));
            if (str_contains($n, 'bri')) {
                return ['code' => 'BRI', 'bg' => '#00529C', 'fg' => '#FFFFFF'];
            }
            if (str_contains($n, 'bca')) {
                return ['code' => 'BCA', 'bg' => '#0060AF', 'fg' => '#FFFFFF'];
            }
            if (str_contains($n, 'mandiri')) {
                return ['code' => 'MDR', 'bg' => '#003D79', 'fg' => '#FCD34D'];
            }
            if (str_contains($n, 'bni')) {
                return ['code' => 'BNI', 'bg' => '#F15A23', 'fg' => '#FFFFFF'];
            }
            if (str_contains($n, 'bsi')) {
                return ['code' => 'BSI', 'bg' => '#00A39D', 'fg' => '#FFFFFF'];
            }
            if (str_contains($n, 'seabank')) {
                return ['code' => 'SEA', 'bg' => '#FF5722', 'fg' => '#FFFFFF'];
            }
            if (str_contains($n, 'dana')) {
                return ['code' => 'DANA', 'bg' => '#118EEA', 'fg' => '#FFFFFF'];
            }
            if (str_contains($n, 'ovo')) {
                return ['code' => 'OVO', 'bg' => '#4C3494', 'fg' => '#FFFFFF'];
            }
            if (str_contains($n, 'gopay')) {
                return ['code' => 'GPY', 'bg' => '#00AED6', 'fg' => '#FFFFFF'];
            }
            if (str_contains($n, 'shopee')) {
                return ['code' => 'SPY', 'bg' => '#EE4D2D', 'fg' => '#FFFFFF'];
            }

            $clean = trim(str_ireplace('bank ', '', $nama));
            return [
                'code' => mb_strtoupper(mb_substr($clean, 0, 3)),
                'bg' => '#1E293B',
                'fg' => '#FFFFFF',
            ];
        };

        $kasItem = collect($data)->first(fn($i) => strtolower(trim($i['nama'])) === 'kas');

        $bankItems = collect($data)
            ->filter(fn($i) => strtolower(trim($i['nama'])) !== 'kas')
            ->sortBy(function ($i) {
                $s = (float) ($i['saldo'] ?? 0);
                if ($s > 0) {
                    return 0;
                }
                if ($s < 0) {
                    return 1;
                }
                return 2;
            })
            ->values();
    @endphp

    <section x-data="{
        filter: localStorage.getItem('omzetly_bank_filter') || 'all',
        q: '',
        navigatingId: null,
        setFilter(val) {
            this.filter = val;
            localStorage.setItem('omzetly_bank_filter', val);
        },
        cocok(nama, status) {
            const passFilter = this.filter === 'all' || status === 'ready';
            const passQuery = !this.q || nama.includes(this.q.toLowerCase());
            return passFilter && passQuery;
        }
    }" @pageshow.window="navigatingId = null" class="safe-bottom pb-24 w-full space-y-3.5">

        {{-- Notifikasi Limit Free Plan --}}
        @if ($isFreePlan && $todayCount >= $maxTransaksi - 3)
            <div
                class="px-4 py-2.5 rounded-2xl flex items-center justify-between gap-3 text-xs
                {{ $todayCount >= $maxTransaksi ? 'bg-amber-50 text-amber-900 border border-amber-200' : 'bg-slate-900 text-white' }}">
                <p class="font-medium">
                    @if ($todayCount >= $maxTransaksi)
                        Kuota harian habis ({{ $todayCount }}/{{ $maxTransaksi }}).
                    @else
                        Sisa <strong class="text-amber-400">{{ $maxTransaksi - $todayCount }} transaksi</strong> gratis hari
                        ini.
                    @endif
                </p>
                <a href="{{ route('upgrade') }}"
                    class="shrink-0 font-bold underline underline-offset-2 {{ $todayCount >= $maxTransaksi ? 'text-slate-900' : 'text-amber-400' }}">
                    Upgrade
                </a>
            </div>
        @endif

        {{-- Kartu Ringkasan Tunai Laci (Kas) --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Tunai Laci (Kas)</span>
                @if ($isFreePlan)
                    <span
                        class="px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums
                        {{ $todayCount >= 10 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-600' }}">
                        {{ $todayCount }}/10 transaksi
                    </span>
                @endif
            </div>

            <p class="text-2xl font-bold text-slate-900 tabular-nums tracking-tight mt-1">
                Rp {{ number_format($kasItem['saldo'] ?? 0, 0, ',', '.') }}
            </p>
        </div>

        {{-- Pencarian & Filter --}}
        @if ($bankItems->count() > 3)
            <div class="flex items-center gap-2">
                <input type="search" x-model.trim="q" placeholder="Cari bank..."
                    class="flex-1 min-w-0 bg-white border border-slate-200/90 shadow-2xs rounded-xl px-3.5 py-2 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:outline-none">

                <div class="inline-flex rounded-xl bg-slate-200/70 p-0.5 shrink-0 text-[11px] font-semibold">
                    <button type="button" @click="setFilter('all')"
                        :class="filter === 'all' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'"
                        class="px-3 py-1.5 rounded-lg transition-all">
                        Semua
                    </button>
                    <button type="button" @click="setFilter('ready')"
                        :class="filter === 'ready' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600'"
                        class="px-3 py-1.5 rounded-lg transition-all">
                        Tersedia
                    </button>
                </div>
            </div>
        @endif

        {{-- Daftar Rekening (1 Kartu Utuh Ramping) --}}
        @if ($bankItems->count() > 0)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-4 py-2.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-semibold text-slate-500">Pilih Rekening</span>
                    <span class="text-[11px] font-semibold text-slate-500">Saldo</span>
                </div>

                <div x-ref="bankGrid" class="divide-y divide-slate-100">
                    @foreach ($bankItems as $item)
                        @php
                            $saldo = (float) ($item['saldo'] ?? 0);
                            $badge = $getBankBadge($item['nama']);
                            $searchKey = mb_strtolower($item['nama']);
                            $bankId = $item['id'];
                        @endphp

                        @if ($saldo > 0)
                            <a href="{{ route('transaksi_banks.detail', ['bank_id' => $bankId]) }}" data-bank-link
                                data-name="{{ $searchKey }}" x-show="cocok($el.dataset.name, 'ready')"
                                @click="if (navigatingId !== null) { $event.preventDefault(); return; } navigatingId = {{ $bankId }};"
                                :class="{
                                    'bg-blue-50/80 ring-1 ring-inset ring-blue-500/30': navigatingId ===
                                        {{ $bankId }},
                                    'opacity-45 pointer-events-none': navigatingId !== null && navigatingId !==
                                        {{ $bankId }}
                                }"
                                class="group touch-manipulation flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-slate-50 active:bg-blue-50/70 active:scale-[0.99] transition-all duration-100">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-[11px] tracking-wide shrink-0 transition-transform duration-100 group-active:scale-95"
                                        style="background-color: {{ $badge['bg'] }}; color: {{ $badge['fg'] }};">
                                        {{ $badge['code'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <p
                                            class="text-sm font-bold text-slate-900 group-active:text-blue-700 truncate transition-colors">
                                            {{ $item['nama'] }}
                                        </p>
                                        <p x-show="navigatingId !== {{ $bankId }}"
                                            class="text-[11px] text-emerald-600 font-medium">
                                            Siap transaksi
                                        </p>
                                        <p x-cloak x-show="navigatingId === {{ $bankId }}"
                                            class="text-[11px] text-blue-600 font-semibold">
                                            Membuka...
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="text-sm font-bold text-slate-900 tabular-nums">
                                        Rp {{ number_format($saldo, 0, ',', '.') }}
                                    </span>
                                    <svg x-show="navigatingId !== {{ $bankId }}"
                                        class="w-4 h-4 text-slate-400 group-hover:text-slate-700 group-active:translate-x-0.5 transition-transform"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                    <svg x-cloak x-show="navigatingId === {{ $bankId }}"
                                        class="w-4 h-4 text-blue-600 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                    </svg>
                                </div>
                            </a>
                        @elseif ($saldo < 0)
                            <div data-name="{{ $searchKey }}" x-show="cocok($el.dataset.name, 'minus')"
                                class="flex items-center justify-between gap-3 px-4 py-3.5 bg-rose-50/40 cursor-not-allowed">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center font-bold text-[11px] shrink-0">
                                        {{ $badge['code'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-rose-800 truncate">{{ $item['nama'] }}</p>
                                        <p class="text-[11px] text-rose-600 font-medium">Saldo minus</p>
                                    </div>
                                </div>

                                <span class="text-sm font-bold text-rose-700 tabular-nums shrink-0">
                                    Rp {{ number_format($saldo, 0, ',', '.') }}
                                </span>
                            </div>
                        @else
                            <div data-name="{{ $searchKey }}" x-show="cocok($el.dataset.name, 'empty')"
                                class="flex items-center justify-between gap-3 px-4 py-3.5 opacity-50 cursor-not-allowed">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-[11px] shrink-0">
                                        {{ $badge['code'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-600 truncate">{{ $item['nama'] }}</p>
                                        <p class="text-[11px] text-slate-400">Saldo kosong</p>
                                    </div>
                                </div>

                                <span class="text-sm font-semibold text-slate-400 tabular-nums shrink-0">
                                    Rp 0
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-8 text-center">
                <h3 class="font-bold text-slate-800 text-sm">Belum Ada Rekening Bank</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Tambahkan data rekening bank atau e-wallet terlebih dahulu.
                </p>
            </div>
        @endif

    </section>

    <script>
        // Prefetch hanya saat benar-benar ditekan (pointerdown) atau hover mouse, bukan saat scroll
        document.querySelectorAll('a[data-bank-link]').forEach(link => {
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
    </script>
@endsection
