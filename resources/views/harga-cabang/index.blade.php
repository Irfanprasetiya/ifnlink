@extends('layouts.app')

@section('title', 'Multi-Harga per Cabang')

@section('container')
    @php
        $listHarga = $hargaCabangs ?? collect();
        $listCabang = $cabangs ?? collect();
        $listVoucher = $vouchers ?? collect();
        $todayStr = $today ?? now()->toDateString();
    @endphp

    <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 pb-20 sm:pb-12 relative mt-3 sm:mt-5">

        {{-- Page Header --}}
        <div
            class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 sm:gap-4">
                <div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight">Multi-Harga Cabang</h1>
                    <p class="text-[11px] sm:text-xs text-slate-500 font-medium mt-0.5 sm:mt-1">
                        Atur harga jual berbeda untuk setiap cabang operasional.
                    </p>
                </div>
            </div>

            <div class="shrink-0 w-full sm:w-auto">
                <button type="button" onclick="openModal('create-modal')"
                    class="w-full sm:w-auto flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-3 sm:py-2.5 rounded-xl text-sm transition-colors active:scale-95">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Harga Custom
                </button>
            </div>
        </div>

        {{-- Alert Box --}}
        <div id="alertBox" class="hidden"></div>

        {{-- Filter --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
            <form method="GET" class="flex flex-col sm:flex-row gap-3 sm:gap-4 items-end">
                <div class="w-full sm:flex-1">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 ml-1">Filter
                        Cabang</label>
                    <select name="cabang_id"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-colors outline-none">
                        <option value="">Semua Cabang</option>
                        @foreach ($listCabang as $cabang)
                            <option value="{{ $cabang->id }}"
                                {{ (string) request('cabang_id') === (string) $cabang->id ? 'selected' : '' }}>
                                {{ $cabang->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full sm:flex-1">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 ml-1">Status
                        Aktif</label>
                    <select name="status"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-colors outline-none">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="flex gap-2 w-full sm:w-auto">
                    <button type="submit"
                        class="flex-1 sm:flex-none bg-slate-800 hover:bg-slate-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold transition-colors active:scale-95 text-center">
                        Terapkan
                    </button>

                    @if (request('cabang_id') || request('status'))
                        <a href="{{ route('harga-cabang.index') }}"
                            class="flex-1 sm:flex-none bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 px-6 py-2.5 rounded-xl text-sm font-bold transition-colors text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Data Container --}}
        <div
            class="bg-white lg:bg-transparent rounded-xl sm:rounded-2xl lg:border lg:border-slate-200 overflow-hidden flex flex-col">
            <div class="hidden lg:flex p-4 border-b border-slate-100 items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    <h3 class="font-bold text-slate-800 text-sm">Daftar Harga Custom</h3>
                </div>
                <span
                    class="text-xs font-bold text-slate-500 bg-white px-2.5 py-1 rounded-md border border-slate-200 tabular-nums">
                    {{ method_exists($listHarga, 'total') ? $listHarga->total() : $listHarga->count() }} Data
                </span>
            </div>

            {{-- Mobile Cards --}}
            <div class="block lg:hidden bg-slate-50/50 p-3 sm:p-4 rounded-xl border border-slate-200 space-y-3">
                @forelse($listHarga as $harga)
                    @php
                        $mulaiStr = $harga->tanggal_mulai?->format('Y-m-d');
                        $akhirStr = $harga->tanggal_berakhir?->format('Y-m-d');
                        $isExpired = $akhirStr && $akhirStr < $todayStr;
                        $isScheduled = $mulaiStr && $mulaiStr > $todayStr;
                        $isEffectiveActive = (bool) $harga->is_active && !$isExpired && !$isScheduled;
                        $isOnlyToday = $mulaiStr && $akhirStr && $mulaiStr === $akhirStr && $mulaiStr === $todayStr;
                    @endphp
                    <div class="bg-white border border-slate-200 rounded-xl p-3.5 relative overflow-hidden">
                        <div
                            class="absolute left-0 top-0 bottom-0 w-1 {{ $isEffectiveActive ? 'bg-emerald-500' : 'bg-slate-300' }}">
                        </div>

                        <div class="flex justify-between items-start mb-3 pb-3 border-b border-slate-100 pl-2">
                            <div class="min-w-0 pr-2">
                                <span
                                    class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200 mb-1.5">
                                    {{ $harga->cabang->nama_cabang ?? '-' }}
                                </span>
                                <h3 class="font-bold text-slate-800 text-sm leading-tight truncate">
                                    {{ $harga->voucher->nama_produk ?? '-' }}
                                </h3>
                            </div>
                            <div class="shrink-0 text-right">
                                @if ($isEffectiveActive)
                                    <span
                                        class="px-2 py-0.5 rounded text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-wide">Aktif</span>
                                @elseif ($isExpired)
                                    <span
                                        class="px-2 py-0.5 rounded text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-wide">Kedaluwarsa</span>
                                @elseif ($isScheduled)
                                    <span
                                        class="px-2 py-0.5 rounded text-[9px] font-bold bg-amber-50 text-amber-800 border border-amber-200 uppercase tracking-wide">Terjadwal</span>
                                @else
                                    <span
                                        class="px-2 py-0.5 rounded text-[9px] font-bold bg-slate-50 text-slate-500 border border-slate-200 uppercase tracking-wide">Nonaktif</span>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-3 pl-2">
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Harga Master
                                </p>
                                <p class="font-semibold text-slate-600 text-xs tabular-nums">
                                    Rp {{ number_format($harga->voucher->harga_jual ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Harga Custom
                                </p>
                                <p class="font-extrabold text-blue-600 text-sm tabular-nums">
                                    Rp {{ number_format($harga->harga_jual ?? 0, 0, ',', '.') }}
                                    @if ($harga->voucher && $harga->harga_jual > $harga->voucher->harga_jual)
                                        <span class="text-[10px] text-rose-500 ml-0.5" title="Lebih mahal">&uarr;</span>
                                    @elseif($harga->voucher && $harga->harga_jual < $harga->voucher->harga_jual)
                                        <span class="text-[10px] text-emerald-500 ml-0.5" title="Lebih murah">&darr;</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-3 border-t border-slate-100 pl-2 gap-2">
                            <p class="text-[10px] text-slate-500 font-medium tabular-nums">
                                Periode:
                                @if ($isOnlyToday)
                                    <span class="font-bold text-blue-600">Hari Ini
                                        ({{ $harga->tanggal_mulai->format('d/m/Y') }})</span>
                                @elseif ($mulaiStr || $akhirStr)
                                    {{ $harga->tanggal_mulai?->format('d/m/Y') ?? '&infin;' }} -
                                    {{ $harga->tanggal_berakhir?->format('d/m/Y') ?? '&infin;' }}
                                @else
                                    Selamanya
                                @endif
                            </p>
                            <div class="flex gap-2 shrink-0">
                                <button type="button" onclick="openModal('edit-modal-{{ $harga->id }}')"
                                    class="p-1.5 bg-amber-50 text-amber-700 rounded-md hover:bg-amber-100 transition-colors"
                                    title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2 2 0 112.828 2.828L11.828 13.828a2 2 0 01-1.414.586H9v-2z" />
                                    </svg>
                                </button>
                                <button type="button" onclick="hapusHarga({{ $harga->id }})"
                                    class="p-1.5 bg-rose-50 text-rose-600 rounded-md hover:bg-rose-100 transition-colors"
                                    title="Hapus">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a2 2 0 012 2v0a2 2 0 01-2 2H7a2 2 0 01-2-2v0a2 2 0 012-2h10z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center flex flex-col items-center">
                        <p class="font-medium text-slate-500 text-xs">Belum ada harga custom</p>
                    </div>
                @endforelse
            </div>

            {{-- Desktop Table --}}
            <div class="hidden lg:block overflow-x-auto bg-white">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead
                        class="bg-white text-[11px] font-extrabold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-4 text-center w-12">No</th>
                            <th class="px-5 py-4 text-left">Produk</th>
                            <th class="px-5 py-4 text-left">Cabang</th>
                            <th class="px-5 py-4 text-right">Harga Master</th>
                            <th class="px-5 py-4 text-right">Harga Custom</th>
                            <th class="px-5 py-4 text-center">Periode</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm font-medium">
                        @php $noDesktop = 1; @endphp
                        @forelse($listHarga as $harga)
                            @php
                                $mulaiStr = $harga->tanggal_mulai?->format('Y-m-d');
                                $akhirStr = $harga->tanggal_berakhir?->format('Y-m-d');
                                $isExpired = $akhirStr && $akhirStr < $todayStr;
                                $isScheduled = $mulaiStr && $mulaiStr > $todayStr;
                                $isEffectiveActive = (bool) $harga->is_active && !$isExpired && !$isScheduled;
                                $isOnlyToday =
                                    $mulaiStr && $akhirStr && $mulaiStr === $akhirStr && $mulaiStr === $todayStr;
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-5 py-3.5 text-center text-slate-400 font-bold tabular-nums">
                                    {{ $noDesktop++ }}</td>
                                <td class="px-5 py-3.5 font-bold text-slate-800">{{ $harga->voucher->nama_produk ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="inline-block px-2.5 py-1 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                                        {{ $harga->cabang->nama_cabang ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right text-slate-500 tabular-nums">
                                    Rp {{ number_format($harga->voucher->harga_jual ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-extrabold text-blue-600 tabular-nums">
                                    Rp {{ number_format($harga->harga_jual ?? 0, 0, ',', '.') }}
                                    @if ($harga->voucher && $harga->harga_jual > $harga->voucher->harga_jual)
                                        <span class="text-xs text-rose-500 ml-1"
                                            title="Lebih mahal dari master">&uarr;</span>
                                    @elseif($harga->voucher && $harga->harga_jual < $harga->voucher->harga_jual)
                                        <span class="text-xs text-emerald-500 ml-1"
                                            title="Lebih murah dari master">&darr;</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center text-xs text-slate-500 tabular-nums">
                                    @if ($isOnlyToday)
                                        <span
                                            class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-bold border border-blue-200">
                                            Hari Ini ({{ $harga->tanggal_mulai->format('d/m/Y') }})
                                        </span>
                                    @elseif ($mulaiStr || $akhirStr)
                                        {{ $harga->tanggal_mulai?->format('d/m/Y') ?? '&infin;' }} &ndash;
                                        {{ $harga->tanggal_berakhir?->format('d/m/Y') ?? '&infin;' }}
                                    @else
                                        <span class="italic">Selamanya</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    @if ($isEffectiveActive)
                                        <span
                                            class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-wide">Aktif</span>
                                    @elseif ($isExpired)
                                        <span
                                            class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-wide">Kedaluwarsa</span>
                                    @elseif ($isScheduled)
                                        <span
                                            class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 uppercase tracking-wide">Terjadwal</span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-slate-50 text-slate-500 border border-slate-200 uppercase tracking-wide">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" onclick="openModal('edit-modal-{{ $harga->id }}')"
                                            class="p-2 bg-amber-50 text-amber-700 rounded-lg hover:bg-amber-100 transition-colors"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2 2 0 112.828 2.828L11.828 13.828a2 2 0 01-1.414.586H9v-2z" />
                                            </svg>
                                        </button>
                                        <button type="button" onclick="hapusHarga({{ $harga->id }})"
                                            class="p-2 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 transition-colors"
                                            title="Hapus">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a2 2 0 012 2v0a2 2 0 01-2 2H7a2 2 0 01-2-2v0a2 2 0 012-2h10z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <p class="font-medium text-slate-600">Belum ada harga custom</p>
                                        <p class="text-xs mt-1">Klik &ldquo;Harga Custom&rdquo; untuk memulai</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($listHarga, 'hasPages') && $listHarga->hasPages())
                <div
                    class="px-4 md:px-5 py-3 md:py-4 border-t border-slate-200 bg-white lg:bg-slate-50/50 rounded-b-xl lg:rounded-none mt-2 lg:mt-0">
                    {{ $listHarga->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Tambah --}}
    <div id="create-modal"
        class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-xl my-8 overflow-hidden">
            <form method="POST" action="{{ route('harga-cabang.store') }}" id="formCreate"
                onsubmit="submitCreate(event)">
                @csrf
                <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Tambah Harga Cabang
                    </h3>
                    <button type="button" onclick="closeModal('create-modal')"
                        class="w-7 h-7 rounded-full bg-slate-100 text-slate-500 hover:text-rose-600 flex items-center justify-center font-bold transition-colors active:scale-95">
                        &times;
                    </button>
                </div>

                <div class="p-5 space-y-4 max-h-[70vh] overflow-y-auto">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Cabang <span
                                class="text-rose-500">*</span></label>
                        <select name="cabang_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach ($listCabang as $cabang)
                                <option value="{{ $cabang->id }}">{{ $cabang->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Produk <span
                                class="text-rose-500">*</span></label>
                        <select name="voucher_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($listVoucher as $voucher)
                                <option value="{{ $voucher->id }}">
                                    {{ $voucher->nama_produk }} (Rp
                                    {{ number_format($voucher->harga_jual ?? 0, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Harga Jual
                            Custom <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span
                                class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-slate-400 text-sm">Rp</span>
                            <input type="text" name="harga_jual" required inputmode="numeric"
                                oninput="formatCurrency(this)" placeholder="0"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm font-bold tabular-nums focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                            Harga Beli <span
                                class="text-slate-400 font-medium normal-case tracking-normal">(Opsional)</span>
                        </label>
                        <div class="relative">
                            <span
                                class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-slate-400 text-sm">Rp</span>
                            <input type="text" name="harga_beli" inputmode="numeric" oninput="formatCurrency(this)"
                                placeholder="0"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm tabular-nums focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Periode Berlaku</span>
                            <button type="button" onclick="setTodayRange('create-mulai', 'create-akhir')"
                                class="text-[11px] font-bold text-blue-600 hover:text-blue-700 bg-blue-50 px-2 py-0.5 rounded">
                                Hari Ini Saja
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Mulai
                                    Berlaku</label>
                                <input type="date" id="create-mulai" name="tanggal_mulai"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Berakhir
                                    Pada</label>
                                <input type="date" id="create-akhir" name="tanggal_berakhir"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                            Catatan <span class="text-slate-400 font-medium normal-case tracking-normal">(Opsional)</span>
                        </label>
                        <input type="text" name="catatan" placeholder="Contoh: promo akhir tahun"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                    </div>
                </div>

                <div class="px-5 py-4 border-t border-slate-100 flex justify-end gap-2 bg-slate-50/50">
                    <button type="button" onclick="closeModal('create-modal')"
                        class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-colors active:scale-95">Batal</button>
                    <button type="submit" id="btnCreate"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl text-xs transition-colors active:scale-95 disabled:opacity-50">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    @foreach ($listHarga as $harga)
        <div id="edit-modal-{{ $harga->id }}"
            class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl w-full max-w-md shadow-xl my-8 overflow-hidden">
                <form method="POST" action="{{ route('harga-cabang.update', $harga->id) }}"
                    onsubmit="submitEdit(event, {{ $harga->id }})">
                    @csrf @method('PUT')
                    <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                            Edit Harga Custom
                        </h3>
                        <button type="button" onclick="closeModal('edit-modal-{{ $harga->id }}')"
                            class="w-7 h-7 rounded-full bg-slate-100 text-slate-500 hover:text-rose-600 flex items-center justify-center font-bold transition-colors active:scale-95">
                            &times;
                        </button>
                    </div>

                    <div class="p-5 space-y-4">
                        <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100 text-sm flex flex-col gap-2">
                            <div class="flex justify-between gap-2">
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Produk</p>
                                <p class="font-bold text-slate-800 text-right">{{ $harga->voucher->nama_produk ?? '-' }}
                                </p>
                            </div>
                            <div class="flex justify-between gap-2 border-t border-slate-200/60 pt-2">
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Cabang</p>
                                <p class="font-bold text-slate-800 text-right">{{ $harga->cabang->nama_cabang ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Harga
                                Jual Baru <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span
                                    class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-slate-400 text-sm">Rp</span>
                                <input type="text" name="harga_jual"
                                    value="{{ number_format($harga->harga_jual ?? 0, 0, ',', '.') }}" required
                                    inputmode="numeric" oninput="formatCurrency(this)"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm font-bold tabular-nums focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                                Harga Beli <span
                                    class="text-slate-400 font-medium normal-case tracking-normal">(Opsional)</span>
                            </label>
                            <div class="relative">
                                <span
                                    class="absolute left-3.5 top-1/2 -translate-y-1/2 font-bold text-slate-400 text-sm">Rp</span>
                                <input type="text" name="harga_beli"
                                    value="{{ $harga->harga_beli ? number_format($harga->harga_beli, 0, ',', '.') : '' }}"
                                    inputmode="numeric" oninput="formatCurrency(this)" placeholder="0"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm tabular-nums focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Periode
                                    Berlaku</span>
                                <button type="button"
                                    onclick="setTodayRange('edit-mulai-{{ $harga->id }}', 'edit-akhir-{{ $harga->id }}')"
                                    class="text-[11px] font-bold text-blue-600 hover:text-blue-700 bg-blue-50 px-2 py-0.5 rounded">
                                    Hari Ini Saja
                                </button>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Mulai
                                        Berlaku</label>
                                    <input type="date" id="edit-mulai-{{ $harga->id }}" name="tanggal_mulai"
                                        value="{{ $harga->tanggal_mulai?->format('Y-m-d') }}"
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Berakhir
                                        Pada</label>
                                    <input type="date" id="edit-akhir-{{ $harga->id }}" name="tanggal_berakhir"
                                        value="{{ $harga->tanggal_berakhir?->format('Y-m-d') }}"
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                                Catatan <span
                                    class="text-slate-400 font-medium normal-case tracking-normal">(Opsional)</span>
                            </label>
                            <input type="text" name="catatan" value="{{ $harga->catatan }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-colors outline-none">
                        </div>

                        <label
                            class="flex items-center gap-2.5 cursor-pointer bg-slate-50 border border-slate-100 p-3 rounded-xl mt-2">
                            <input type="checkbox" name="is_active" value="1"
                                {{ $harga->is_active ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500/30">
                            <span class="text-sm font-bold text-slate-700">Tandai sebagai Aktif</span>
                        </label>
                    </div>

                    <div class="px-5 py-4 border-t border-slate-100 flex justify-end gap-2 bg-slate-50/50">
                        <button type="button" onclick="closeModal('edit-modal-{{ $harga->id }}')"
                            class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-colors active:scale-95">Batal</button>
                        <button type="submit" id="btnEdit-{{ $harga->id }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl text-xs transition-colors active:scale-95 disabled:opacity-50">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <script>
        const TODAY_STR = @json($todayStr);

        function setTodayRange(startId, endId) {
            const startEl = document.getElementById(startId);
            const endEl = document.getElementById(endId);
            if (startEl) startEl.value = TODAY_STR;
            if (endEl) endEl.value = TODAY_STR;
        }

        function formatCurrency(input) {
            const value = input.value.replace(/[^\d]/g, '');
            input.value = value ? parseInt(value, 10).toLocaleString('id-ID') : '';
        }

        function cleanCurrencyFormData(form) {
            const formData = new FormData(form);
            ['harga_jual', 'harga_beli'].forEach(field => {
                if (formData.has(field)) {
                    const clean = String(formData.get(field) || '').replace(/\./g, '').replace(/[^\d]/g, '');
                    formData.set(field, clean);
                }
            });
            return formData;
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function showAlert(type, message) {
            const box = document.getElementById('alertBox');
            if (!box) return;

            if (type === 'success') {
                box.className =
                    'flex items-start gap-2.5 sm:gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-3 sm:px-4 py-3 sm:py-3.5 rounded-xl text-[11px] sm:text-sm font-medium mb-4';
                box.innerHTML =
                    `<svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span>${message}</span>`;
            } else {
                box.className =
                    'flex items-start gap-2.5 sm:gap-3 bg-rose-50 border border-rose-200 text-rose-800 px-3 sm:px-4 py-3 sm:py-3.5 rounded-xl text-[11px] sm:text-sm font-medium mb-4';
                box.innerHTML =
                    `<svg class="w-4 h-4 sm:w-5 sm:h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span>${message}</span>`;
            }

            box.classList.remove('hidden');
        }

        async function submitCreate(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('btnCreate');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
            }

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: cleanCurrencyFormData(form),
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok && data.success) {
                    closeModal('create-modal');
                    window.location.reload();
                } else {
                    showAlert('error', data.message || 'Gagal menyimpan.');
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = 'Simpan';
                    }
                }
            } catch (err) {
                showAlert('error', 'Terjadi kesalahan koneksi.');
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Simpan';
                }
            }
        }

        async function submitEdit(event, id) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById(`btnEdit-${id}`);
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
            }

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: cleanCurrencyFormData(form),
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok && data.success) {
                    closeModal(`edit-modal-${id}`);
                    window.location.reload();
                } else {
                    showAlert('error', data.message || 'Gagal update.');
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = 'Simpan Perubahan';
                    }
                }
            } catch (err) {
                showAlert('error', 'Terjadi kesalahan koneksi.');
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Simpan Perubahan';
                }
            }
        }

        async function hapusHarga(id) {
            if (!confirm('Yakin ingin menghapus harga custom ini? Data akan dikembalikan ke harga master.')) return;

            try {
                const res = await fetch(`{{ url('/harga-cabang') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok && data.success) {
                    window.location.reload();
                } else {
                    showAlert('error', data.message || 'Gagal menghapus data.');
                }
            } catch (err) {
                showAlert('error', 'Terjadi kesalahan koneksi saat menghapus.');
            }
        }

        document.addEventListener('click', (e) => {
            if (e.target.matches('[id="create-modal"], [id^="edit-modal-"]')) {
                closeModal(e.target.id);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id="create-modal"]:not(.hidden), [id^="edit-modal-"]:not(.hidden)')
                    .forEach(m => closeModal(m.id));
            }
        });
    </script>
@endsection
