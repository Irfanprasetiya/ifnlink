@extends('layouts.app')

@section('title', 'Data Produk Toko')

@section('container')
    @php
        $listVoucher = $vouchers ?? collect();
        $listKategori = $kategoris ?? collect();

        $tenant = auth()->user()?->tenant;
        $limitProduk = $tenant?->getLimitProduk();
        $totalProdukSaatIni = $tenant ? $tenant->produks()->count() : $listVoucher->count();
        $sisaProduk = is_null($limitProduk) ? null : max(0, $limitProduk - $totalProdukSaatIni);
        $canAddProduk = $tenant ? $tenant->canAddProduk() : true;
    @endphp

    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6 space-y-4 sm:space-y-5 pb-20 sm:pb-12 relative mt-3 sm:mt-6">

        {{-- Page Header & Filter --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-5 space-y-3.5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-base sm:text-xl font-extrabold text-slate-800 tracking-tight truncate">
                            Data Master Produk
                        </h1>

                        {{-- Badge Sisa Limit Produk --}}
                        @if (is_null($limitProduk))
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200 tabular-nums">
                                {{ $totalProdukSaatIni }} Produk · Unlimited
                            </span>
                        @elseif ($sisaProduk > 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $sisaProduk <= 5 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200' }} border tabular-nums">
                                {{ $totalProdukSaatIni }}/{{ $limitProduk }} Produk · Sisa {{ $sisaProduk }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200 tabular-nums">
                                {{ $totalProdukSaatIni }}/{{ $limitProduk }} Produk · Kuota Penuh
                            </span>
                        @endif
                    </div>

                    <p class="hidden sm:block text-xs text-slate-500 mt-0.5">
                        Kelola harga, kategori, dan tipe produk
                    </p>
                </div>

                @if ($canAddProduk)
                    <button type="button" onclick="openModal('create-modal')"
                        class="shrink-0 inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-colors active:scale-95 whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Produk</span>
                    </button>
                @else
                    <a href="{{ route('upgrade') }}"
                        class="shrink-0 inline-flex items-center justify-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-colors active:scale-95 whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span>Kuota Penuh · Upgrade</span>
                    </a>
                @endif
            </div>

            <form method="GET" class="pt-3 border-t border-slate-100 grid grid-cols-2 sm:grid-cols-12 gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
                    class="col-span-2 sm:col-span-4 w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">

                <select name="kategori_id"
                    class="col-span-1 sm:col-span-3 w-full bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-sm font-medium text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua Kategori</option>
                    @foreach ($listKategori as $kategori)
                        <option value="{{ $kategori->id }}" {{ (string) request('kategori_id') === (string) $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <select name="jenis_produk"
                    class="col-span-1 sm:col-span-3 w-full bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-sm font-medium text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua Tipe</option>
                    <option value="reguler" {{ request('jenis_produk') === 'reguler' ? 'selected' : '' }}>Reguler</option>
                    <option value="voucher_kosongan" {{ request('jenis_produk') === 'voucher_kosongan' ? 'selected' : '' }}>
                        Voucher Kosongan
                    </option>
                    <option value="voucher_jadi" {{ request('jenis_produk') === 'voucher_jadi' ? 'selected' : '' }}>
                        Voucher Jadi
                    </option>
                </select>

                <div class="col-span-2 sm:col-span-2 flex gap-1.5">
                    <button type="submit"
                        class="flex-1 bg-slate-900 hover:bg-slate-800 text-white px-3 py-2 rounded-xl text-xs sm:text-sm font-bold transition-colors active:scale-95">
                        Filter
                    </button>
                    @if (request('search') || request('kategori_id') || request('jenis_produk'))
                        <a href="{{ url()->current() }}" title="Reset Filter"
                            class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold flex items-center justify-center transition-colors">
                            &times;
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div class="flex items-start gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-3.5 py-3 rounded-xl text-xs sm:text-sm font-medium">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="flex items-start gap-2.5 bg-rose-50 border border-rose-200 text-rose-800 px-3.5 py-3 rounded-xl text-xs sm:text-sm font-medium">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Data Container --}}
        <div class="bg-white lg:bg-transparent rounded-2xl lg:border lg:border-slate-200 overflow-hidden flex flex-col">
            <div class="hidden lg:flex px-5 py-3.5 border-b border-slate-100 items-center justify-between bg-slate-50/50">
                <h3 class="font-extrabold text-slate-800 text-xs uppercase tracking-wider">Daftar Produk</h3>
                <span class="text-xs font-bold text-slate-500 tabular-nums">
                    Ditampilkan {{ $listVoucher->count() }} Item
                    @if (!is_null($limitProduk))
                        · Sisa Kuota {{ $sisaProduk }}
                    @endif
                </span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden lg:block overflow-x-auto bg-white">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 text-center w-12">No</th>
                            <th class="px-5 py-3.5">Nama Produk</th>
                            <th class="px-5 py-3.5">Tipe</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5 text-right">Harga Beli</th>
                            <th class="px-5 py-3.5 text-right">Harga Jual</th>
                            <th class="px-5 py-3.5">Keterangan</th>
                            <th class="px-5 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @php $noDesktop = 1; @endphp
                        @forelse ($listVoucher as $voucher)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-5 py-3.5 text-center text-slate-500 font-medium tabular-nums">{{ $noDesktop++ }}</td>
                                <td class="px-5 py-3.5 font-bold text-slate-800">{{ $voucher->nama_produk }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($voucher->jenis_produk === 'voucher_kosongan')
                                        <span class="text-[9px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 px-2 py-0.5 rounded border border-amber-200">
                                            Voucher Kosongan
                                        </span>
                                    @elseif ($voucher->jenis_produk === 'voucher_jadi')
                                        <span class="text-[9px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded border border-indigo-200">
                                            Voucher Jadi
                                        </span>
                                    @else
                                        <span class="text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 px-2 py-0.5 rounded border border-slate-200">
                                            Reguler
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 font-medium">
                                    <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs border border-slate-200">
                                        {{ $voucher->kategori->nama_kategori ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-medium text-slate-600 tabular-nums">
                                    Rp {{ number_format($voucher->harga_beli ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-emerald-600 tabular-nums">
                                    Rp {{ number_format($voucher->harga_jual ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 text-xs truncate max-w-[180px]">
                                    {{ $voucher->keterangan ?: '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex justify-center gap-2">
                                        <button type="button" onclick="openModal('edit-modal-{{ $voucher->id }}')"
                                            class="inline-flex items-center justify-center px-3 py-1.5 bg-white border border-amber-300 text-amber-700 rounded-lg text-xs font-bold hover:bg-amber-50 transition-colors active:scale-95">
                                            Edit
                                        </button>
                                        <form action="{{ route('data_master.vouchers.destroy', $voucher->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center px-3 py-1.5 bg-white border border-rose-300 text-rose-600 rounded-lg text-xs font-bold hover:bg-rose-50 transition-colors active:scale-95">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-14 text-center">
                                    <p class="font-medium text-slate-500">Belum ada data produk</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block lg:hidden bg-slate-50/50 p-3 space-y-2.5">
                @php $noMobile = 1; @endphp
                @forelse ($listVoucher as $voucher)
                    <div class="bg-white border border-slate-200 rounded-xl p-3.5">
                        <div class="flex items-start justify-between gap-2 mb-2.5 pb-2.5 border-b border-slate-100">
                            <div class="flex items-start gap-2 min-w-0">
                                <span class="bg-slate-800 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0 mt-0.5 tabular-nums">
                                    #{{ $noMobile++ }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-slate-800 text-sm leading-snug break-words mb-1">
                                        {{ $voucher->nama_produk }}
                                    </h3>
                                    <div class="flex flex-wrap items-center gap-1">
                                        <span class="text-[9px] font-bold uppercase tracking-wider text-slate-600 bg-slate-50 px-1.5 py-0.5 rounded border border-slate-200">
                                            {{ $voucher->kategori->nama_kategori ?? '-' }}
                                        </span>
                                        @if ($voucher->jenis_produk === 'voucher_kosongan')
                                            <span class="text-[9px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 px-1.5 py-0.5 rounded border border-amber-200">
                                                Kosongan
                                            </span>
                                        @elseif ($voucher->jenis_produk === 'voucher_jadi')
                                            <span class="text-[9px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 px-1.5 py-0.5 rounded border border-indigo-200">
                                                Voucher Jadi
                                            </span>
                                        @else
                                            <span class="text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 px-1.5 py-0.5 rounded border border-slate-200">
                                                Reguler
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" onclick="openModal('edit-modal-{{ $voucher->id }}')"
                                    class="p-1.5 bg-amber-50 text-amber-700 rounded-lg border border-amber-200 active:scale-95 transition-transform">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <form action="{{ route('data_master.vouchers.destroy', $voucher->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus?')" class="m-0 p-0">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 bg-rose-50 text-rose-600 rounded-lg border border-rose-200 active:scale-95 transition-transform">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        @if ($voucher->keterangan && $voucher->keterangan !== '-')
                            <p class="text-[11px] text-slate-500 mb-2.5 truncate">{{ $voucher->keterangan }}</p>
                        @endif

                        <div class="flex items-center justify-between pt-2 border-t border-dashed border-slate-200">
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase">Harga Beli</p>
                                <p class="font-semibold text-slate-600 text-xs tabular-nums">
                                    Rp {{ number_format($voucher->harga_beli ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9px] font-bold text-slate-400 uppercase">Harga Jual</p>
                                <p class="font-extrabold text-emerald-600 text-sm tabular-nums">
                                    Rp {{ number_format($voucher->harga_jual ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center flex flex-col items-center">
                        <p class="font-bold text-slate-500 text-xs">Belum ada data produk</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Modal Tambah Produk --}}
    <div id="create-modal" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-xl overflow-hidden my-8">
            <form method="POST" action="{{ route('data_master.vouchers.store') }}" id="form-create-voucher"
                onsubmit="return submitForm(event, this)">
                @csrf
                <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-800">Tambah Produk</h3>
                        @if (!is_null($limitProduk))
                            <p class="text-[11px] font-semibold text-slate-500">
                                Sisa kuota paket: <span class="text-blue-600 font-bold">{{ $sisaProduk }}</span> dari {{ $limitProduk }} produk
                            </p>
                        @endif
                    </div>
                    <button type="button" onclick="closeModal('create-modal')"
                        class="text-slate-400 hover:text-rose-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-5 space-y-3.5 max-h-[65vh] overflow-y-auto">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Nama Produk</label>
                        <input type="text" name="nama_produk" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Tipe Produk</label>
                        <select name="jenis_produk" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                            <option value="reguler" selected>Reguler</option>
                            <option value="voucher_kosongan">Voucher Kosongan</option>
                            <option value="voucher_jadi">Voucher Jadi</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Harga Beli</label>
                            <input type="text" name="harga_beli" id="harga_beli" inputmode="numeric" required
                                oninput="formatCurrency(this)" placeholder="0"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm tabular-nums focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Harga Jual</label>
                            <input type="text" name="harga_jual" id="harga_jual" inputmode="numeric" required
                                oninput="formatCurrency(this)" placeholder="0"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm tabular-nums focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Kategori</label>
                        <select name="kategori_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                            <option value="">Pilih Kategori</option>
                            @foreach ($listKategori as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" placeholder="Opsional"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                    </div>
                </div>
                <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('create-modal')"
                        class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-create"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition-colors disabled:opacity-60">
                        <svg id="loading-spinner" class="hidden w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="btn-text-submit">Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit per Produk --}}
    @foreach ($listVoucher as $voucher)
        <div id="edit-modal-{{ $voucher->id }}" tabindex="-1" aria-hidden="true"
            class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl w-full max-w-md shadow-xl overflow-hidden my-8">
                <form method="POST" action="{{ route('data_master.vouchers.update', $voucher->id) }}"
                    id="form-edit-voucher-{{ $voucher->id }}" onsubmit="return submitEditForm(event, this, {{ $voucher->id }})">
                    @csrf @method('PUT')
                    <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="text-base font-extrabold text-slate-800">Edit Produk</h3>
                        <button type="button" onclick="closeModal('edit-modal-{{ $voucher->id }}')"
                            class="text-slate-400 hover:text-rose-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="p-5 space-y-3.5 max-h-[65vh] overflow-y-auto">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Nama Produk</label>
                            <input type="text" name="nama_produk" value="{{ $voucher->nama_produk }}" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Tipe Produk</label>
                            <select name="jenis_produk" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                                <option value="reguler" {{ $voucher->jenis_produk === 'reguler' ? 'selected' : '' }}>
                                    Reguler
                                </option>
                                <option value="voucher_kosongan" {{ $voucher->jenis_produk === 'voucher_kosongan' ? 'selected' : '' }}>
                                    Voucher Kosongan
                                </option>
                                <option value="voucher_jadi" {{ $voucher->jenis_produk === 'voucher_jadi' ? 'selected' : '' }}>
                                    Voucher Jadi
                                </option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Harga Beli</label>
                                <input type="text" name="harga_beli" id="edit-harga-beli-{{ $voucher->id }}"
                                    inputmode="numeric" value="{{ number_format($voucher->harga_beli ?? 0, 0, ',', '.') }}"
                                    required oninput="formatCurrency(this)" placeholder="0"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm tabular-nums focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Harga Jual</label>
                                <input type="text" name="harga_jual" id="edit-harga-jual-{{ $voucher->id }}"
                                    inputmode="numeric" value="{{ number_format($voucher->harga_jual ?? 0, 0, ',', '.') }}"
                                    required oninput="formatCurrency(this)" placeholder="0"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm tabular-nums focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Kategori</label>
                            <select name="kategori_id" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                                @foreach ($listKategori as $kategori)
                                    <option value="{{ $kategori->id }}" {{ (string) $voucher->kategori_id === (string) $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Keterangan (Opsional)</label>
                            <input type="text" name="keterangan" value="{{ $voucher->keterangan }}" placeholder="Opsional"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 focus:bg-white outline-none">
                        </div>
                    </div>
                    <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-2">
                        <button type="button" onclick="closeModal('edit-modal-{{ $voucher->id }}')"
                            class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit" id="btn-submit-edit-{{ $voucher->id }}"
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition-colors disabled:opacity-60">
                            <svg id="loading-spinner-edit-{{ $voucher->id }}" class="hidden w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span id="btn-text-edit-{{ $voucher->id }}">Update</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <script>
        function formatCurrency(input) {
            const value = input.value.replace(/[^\d]/g, '');
            if (value === '') {
                input.value = '';
                return;
            }
            input.value = parseInt(value, 10).toLocaleString('id-ID');
        }

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';

                if (modalId === 'create-modal') resetCreateForm();
                if (modalId.startsWith('edit-modal-')) {
                    resetEditForm(modalId.replace('edit-modal-', ''));
                }
            }
        }

        function syncNumericHiddenInput(form, visibleInput, fieldName) {
            if (!visibleInput) return;
            const existing = form.querySelector(`input[type="hidden"][name="${fieldName}"]`);
            if (existing) existing.remove();

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = fieldName;
            hidden.value = visibleInput.value.replace(/[^\d]/g, '') || '0';
            visibleInput.removeAttribute('name');
            form.appendChild(hidden);
        }

        function submitForm(e, form) {
            const submitBtn = document.getElementById('btn-submit-create');
            if (submitBtn && submitBtn.disabled) {
                e.preventDefault();
                return false;
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                document.getElementById('loading-spinner')?.classList.remove('hidden');
                const btnText = document.getElementById('btn-text-submit');
                if (btnText) btnText.textContent = 'Menyimpan...';
            }

            syncNumericHiddenInput(form, document.getElementById('harga_beli'), 'harga_beli');
            syncNumericHiddenInput(form, document.getElementById('harga_jual'), 'harga_jual');
            return true;
        }

        function submitEditForm(e, form, voucherId) {
            const submitBtn = document.getElementById('btn-submit-edit-' + voucherId);
            if (submitBtn && submitBtn.disabled) {
                e.preventDefault();
                return false;
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                document.getElementById('loading-spinner-edit-' + voucherId)?.classList.remove('hidden');
                const btnText = document.getElementById('btn-text-edit-' + voucherId);
                if (btnText) btnText.textContent = 'Menyimpan...';
            }

            syncNumericHiddenInput(form, document.getElementById('edit-harga-beli-' + voucherId), 'harga_beli');
            syncNumericHiddenInput(form, document.getElementById('edit-harga-jual-' + voucherId), 'harga_jual');
            return true;
        }

        function restoreNumericInput(form, inputId, fieldName) {
            const input = document.getElementById(inputId);
            const hidden = form?.querySelector(`input[type="hidden"][name="${fieldName}"]`);
            if (hidden) {
                if (input && input.value === '') {
                    input.value = Number(hidden.value || 0).toLocaleString('id-ID');
                }
                hidden.remove();
            }
            if (input) input.setAttribute('name', fieldName);
        }

        function resetCreateForm() {
            const form = document.getElementById('form-create-voucher');
            if (!form) return;
            restoreNumericInput(form, 'harga_beli', 'harga_beli');
            restoreNumericInput(form, 'harga_jual', 'harga_jual');
            form.reset();

            const submitBtn = document.getElementById('btn-submit-create');
            if (submitBtn) submitBtn.disabled = false;
            document.getElementById('loading-spinner')?.classList.add('hidden');
            const btnText = document.getElementById('btn-text-submit');
            if (btnText) btnText.textContent = 'Simpan';
        }

        function resetEditForm(voucherId) {
            const form = document.getElementById('form-edit-voucher-' + voucherId);
            if (!form) return;
            restoreNumericInput(form, 'edit-harga-beli-' + voucherId, 'harga_beli');
            restoreNumericInput(form, 'edit-harga-jual-' + voucherId, 'harga_jual');

            const submitBtn = document.getElementById('btn-submit-edit-' + voucherId);
            if (submitBtn) submitBtn.disabled = false;
            document.getElementById('loading-spinner-edit-' + voucherId)?.classList.add('hidden');
            const btnText = document.getElementById('btn-text-edit-' + voucherId);
            if (btnText) btnText.textContent = 'Update';
        }

        document.addEventListener('click', function(event) {
            if (event.target.matches('[id="create-modal"], [id^="edit-modal-"]')) {
                closeModal(event.target.id);
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('[id="create-modal"]:not(.hidden), [id^="edit-modal-"]:not(.hidden)')
                    .forEach(modal => closeModal(modal.id));
            }
        });
    </script>
@endsection