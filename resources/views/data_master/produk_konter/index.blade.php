@extends('layouts.app')

@section('title', 'Data Produk Konter')

@section('container')
    @php
        $listProduk = $produkKonters ?? collect();
        $listCabang = $cabangs ?? collect();
        $listVoucher = $vouchers ?? collect();
    @endphp

    <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 pb-20 sm:pb-12 relative mt-4 sm:mt-7">

        {{-- Page Header & Actions --}}
        <div
            class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-3.5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3 sm:gap-5">
            <div class="flex justify-between items-center lg:block">
                <h1 class="text-base sm:text-xl font-extrabold text-slate-800 tracking-tight">Data Produk Konter</h1>
                <p class="text-[11px] sm:text-sm text-slate-500 sm:mt-1 hidden sm:block">Kelola stok dan distribusi voucher
                    per cabang</p>
            </div>

            <div class="flex flex-col sm:flex-row w-full lg:w-auto gap-2 sm:gap-3">
                <form method="GET" class="flex flex-1 sm:flex-none gap-2">
                    <select name="cabang_id"
                        class="w-full sm:w-48 bg-slate-50 border border-slate-200 rounded-lg sm:rounded-xl px-2.5 sm:px-3 py-1.5 sm:py-2.5 text-xs sm:text-sm font-medium text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        <option value="">Semua Cabang</option>
                        @foreach ($listCabang as $cabang)
                            <option value="{{ $cabang->id }}"
                                {{ (string) request('cabang_id') === (string) $cabang->id ? 'selected' : '' }}>
                                {{ $cabang->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white px-3.5 sm:px-5 py-1.5 sm:py-2.5 rounded-lg sm:rounded-xl text-xs sm:text-sm font-bold transition-colors active:scale-95 shrink-0">
                        Filter
                    </button>
                </form>

                <button type="button" data-modal-target="create-modal" data-modal-toggle="create-modal"
                    class="w-full sm:w-auto justify-center bg-blue-600 hover:bg-blue-700 text-white px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-xs sm:text-sm font-bold flex items-center gap-1.5 transition-colors active:scale-95">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Produk
                </button>
            </div>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div
                class="flex items-start gap-2.5 sm:gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-3 sm:px-4 py-3 sm:py-3.5 rounded-xl text-[11px] sm:text-sm font-medium">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-start gap-2.5 sm:gap-3 bg-rose-50 border border-rose-200 text-rose-800 px-3 sm:px-4 py-3 sm:py-3.5 rounded-xl text-[11px] sm:text-sm font-medium">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Data Container --}}
        <div
            class="bg-white lg:bg-transparent rounded-xl sm:rounded-2xl lg:border lg:border-slate-200 overflow-hidden flex flex-col">
            <div class="hidden lg:flex p-4 border-b border-slate-100 items-center gap-2 bg-slate-50/50">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                </svg>
                <h3 class="font-bold text-slate-800 text-sm">Daftar Produk &amp; Stok</h3>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden lg:block overflow-x-auto bg-white">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead
                        class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4 text-center w-12">No</th>
                            <th class="px-5 py-4">Nama Voucher</th>
                            <th class="px-5 py-4">Cabang</th>
                            <th class="px-5 py-4 text-center">Stok</th>
                            <th class="px-5 py-4">Keterangan</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @php $noDesktop = 1; @endphp
                        @forelse ($listProduk as $item)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-5 py-3.5 text-center text-slate-500 font-medium tabular-nums">
                                    {{ $noDesktop++ }}</td>
                                <td class="px-5 py-3.5 font-bold text-slate-800">{{ $item->voucher->nama_produk ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 font-medium">
                                    <span
                                        class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs border border-slate-200">
                                        {{ $item->cabang->nama_cabang ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center tabular-nums">
                                    <span class="font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-md">
                                        {{ number_format($item->stok ?? 0, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 text-xs truncate max-w-[200px]">
                                    {{ $item->keterangan ?: '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex justify-center gap-2">
                                        <button type="button" data-modal-toggle="edit-modal-{{ $item->id }}"
                                            class="inline-flex items-center justify-center px-3 py-1.5 bg-white border border-amber-300 text-amber-700 rounded-lg text-xs font-bold hover:bg-amber-50 transition-colors active:scale-95">
                                            Edit
                                        </button>
                                        <form method="POST"
                                            action="{{ route('data_master.produk_konter.destroy', $item->id) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini dari konter?')">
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
                                <td colspan="6" class="px-5 py-16 text-center">
                                    <p class="font-medium text-slate-500">Belum ada data produk konter</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block lg:hidden bg-slate-50/50 p-3 sm:p-4 rounded-xl border border-slate-200 space-y-3">
                @php $noMobile = 1; @endphp
                @forelse ($listProduk as $item)
                    <div class="bg-white border border-slate-200 rounded-xl p-3.5">
                        <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-slate-100">
                            <div class="flex items-center gap-2 min-w-0">
                                <span
                                    class="bg-slate-800 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0 tabular-nums">#{{ $noMobile++ }}</span>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wider text-slate-500 truncate">{{ $item->cabang->nama_cabang ?? '-' }}</span>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" data-modal-toggle="edit-modal-{{ $item->id }}"
                                    class="p-1.5 bg-amber-50 text-amber-700 rounded-md border border-amber-200 active:scale-95 transition-transform">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </button>
                                <form method="POST" action="{{ route('data_master.produk_konter.destroy', $item->id) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus?')" class="m-0 p-0">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 bg-rose-50 text-rose-600 rounded-md border border-rose-200 active:scale-95 transition-transform">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mb-3">
                            <p class="font-bold text-slate-800 text-sm leading-tight">
                                {{ $item->voucher->nama_produk ?? '-' }}</p>
                            @if ($item->keterangan)
                                <p class="text-[10px] text-slate-500 mt-1 line-clamp-2">{{ $item->keterangan }}</p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between pt-2.5 border-t border-dashed border-slate-200">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Stok Tersedia</span>
                            <span
                                class="font-black text-blue-600 text-base bg-blue-50 px-2 py-0.5 rounded border border-blue-100 tabular-nums">
                                {{ number_format($item->stok ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center flex flex-col items-center">
                        <p class="font-medium text-slate-500 text-xs">Belum ada produk</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}
    <div id="create-modal" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-xl overflow-hidden">
            <form method="POST" action="{{ route('data_master.produk_konter.store') }}">
                @csrf
                <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="text-base font-extrabold text-slate-800">Tambah Produk Konter</h3>
                    <button type="button" data-modal-toggle="create-modal"
                        class="text-slate-400 hover:text-rose-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Pilih
                            Voucher</label>
                        <select name="voucher_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 outline-none">
                            <option value="">-- Pilih Voucher --</option>
                            @foreach ($listVoucher as $voucher)
                                <option value="{{ $voucher->id }}">{{ $voucher->nama_produk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Pilih
                            Cabang</label>
                        <select name="cabang_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 outline-none">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach ($listCabang as $cabang)
                                <option value="{{ $cabang->id }}">{{ $cabang->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Jumlah
                            Stok</label>
                        <input type="number" name="stok" min="0" required placeholder="0"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm tabular-nums focus:ring-2 focus:ring-blue-500/30 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Keterangan
                            (Opsional)</label>
                        <input type="text" name="keterangan" placeholder="Contoh: Stok awal bulan"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 outline-none">
                    </div>
                </div>
                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-2">
                    <button type="button" data-modal-toggle="create-modal"
                        class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-colors">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold transition-colors">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit per Produk Konter --}}
    @foreach ($listProduk as $item)
        <div id="edit-modal-{{ $item->id }}" tabindex="-1" aria-hidden="true"
            class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl w-full max-w-md shadow-xl overflow-hidden">
                <form method="POST" action="{{ route('data_master.produk_konter.update', $item->id) }}">
                    @csrf @method('PUT')
                    <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="text-base font-extrabold text-slate-800">Edit Produk Konter</h3>
                        <button type="button" data-modal-toggle="edit-modal-{{ $item->id }}"
                            class="text-slate-400 hover:text-rose-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="p-5 space-y-4">
                        <div>
                            <label
                                class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Voucher</label>
                            <select name="voucher_id" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 outline-none">
                                @foreach ($listVoucher as $voucher)
                                    <option value="{{ $voucher->id }}"
                                        {{ (string) $voucher->id === (string) $item->voucher_id ? 'selected' : '' }}>
                                        {{ $voucher->nama_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label
                                class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Cabang</label>
                            <select name="cabang_id" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 outline-none">
                                @foreach ($listCabang as $cabang)
                                    <option value="{{ $cabang->id }}"
                                        {{ (string) $cabang->id === (string) $item->cabang_id ? 'selected' : '' }}>
                                        {{ $cabang->nama_cabang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Jumlah
                                Stok</label>
                            <input type="number" name="stok" min="0" value="{{ $item->stok }}" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm tabular-nums focus:ring-2 focus:ring-blue-500/30 outline-none">
                        </div>
                        <div>
                            <label
                                class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Keterangan</label>
                            <input type="text" name="keterangan" value="{{ $item->keterangan }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/30 outline-none">
                        </div>
                    </div>
                    <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-2">
                        <button type="button" data-modal-toggle="edit-modal-{{ $item->id }}"
                            class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-colors">Batal</button>
                        <button type="submit"
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold transition-colors">Update
                            Data</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('[data-modal-toggle]').forEach(button => {
                button.addEventListener('click', function(e) {
                    const target = this.getAttribute('data-modal-toggle');
                    const modal = document.getElementById(target);
                    if (!modal) return;
                    e.preventDefault();
                    e.stopPropagation();
                    modal.classList.toggle('hidden');
                    document.body.style.overflow = modal.classList.contains('hidden') ? '' :
                        'hidden';
                });
            });

            document.querySelectorAll('[id="create-modal"], [id^="edit-modal-"]').forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                        document.body.style.overflow = '';
                    }
                });
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    document.querySelectorAll(
                            '[id="create-modal"]:not(.hidden), [id^="edit-modal-"]:not(.hidden)')
                        .forEach(modal => modal.classList.add('hidden'));
                    document.body.style.overflow = '';
                }
            });
        });
    </script>
@endsection
