@extends('layouts.app')

@section('title', 'Laporan POS')

@section('container')
    @php
        $vouchersList = collect($allVouchers ?? [])
            ->map(function ($v) {
                return [
                    'id' => $v->id,
                    'nama_produk' => $v->nama_produk ?? '',
                    'harga_jual' => (float) ($v->harga_jual ?? 0),
                ];
            })
            ->values();

        $listPenjualan = collect($penjualans ?? []);
        $startFormatted = !empty($startDate)
            ? \Carbon\Carbon::parse($startDate)->locale('id')->translatedFormat('d M Y')
            : '-';
        $endFormatted = !empty($endDate)
            ? \Carbon\Carbon::parse($endDate)->locale('id')->translatedFormat('d M Y')
            : '-';
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 space-y-4">

        @if (session('success'))
            <div
                class="rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 text-xs sm:text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div
                class="rounded-xl bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 text-xs sm:text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        {{-- HEADER & FILTER --}}
        <div class="bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div
                class="px-4 py-3.5 sm:px-5 bg-slate-100/80 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                <div>
                    <h1 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">Laporan POS</h1>
                    <p class="text-xs font-medium text-slate-600 mt-0.5 tabular-nums">
                        Periode: <strong class="text-slate-900">{{ $startFormatted }} &ndash; {{ $endFormatted }}</strong>
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.pos.laporan.pdf', ['start_date' => $startDate, 'end_date' => $endDate, 'cabang_id' => request('cabang_id')]) }}"
                        class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 bg-rose-600 hover:bg-rose-700 text-white px-3.5 py-2 rounded-lg text-xs font-bold">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3M3 17v1a2 2 0 002 2h14a2 2 0 002-2v-1M3 7v1a2 2 0 002 2h14a2 2 0 002-2V7M3 7a2 2 0 012-2h14a2 2 0 012 2v0" />
                        </svg>
                        <span>PDF</span>
                    </a>
                    <a href="{{ route('admin.pos.laporan.excel', ['start_date' => $startDate, 'end_date' => $endDate, 'cabang_id' => request('cabang_id')]) }}"
                        class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-2 rounded-lg text-xs font-bold">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Excel</span>
                    </a>
                </div>
            </div>

            <form method="GET" class="p-3.5 sm:p-4 bg-white">
                <div class="grid grid-cols-2 lg:grid-cols-12 gap-2.5 items-end">
                    <div class="lg:col-span-3">
                        <label for="start_date" class="block text-[11px] font-bold text-slate-700 mb-1">Dari Tanggal</label>
                        <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                    </div>
                    <div class="lg:col-span-3">
                        <label for="end_date" class="block text-[11px] font-bold text-slate-700 mb-1">Sampai Tanggal</label>
                        <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                    </div>
                    <div class="col-span-2 lg:col-span-4">
                        <label for="cabang_id" class="block text-[11px] font-bold text-slate-700 mb-1">Cabang</label>
                        <select id="cabang_id" name="cabang_id"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                            <option value="">Semua Cabang</option>
                            @foreach ($cabangs ?? [] as $cabang)
                                <option value="{{ $cabang->id }}"
                                    {{ (string) request('cabang_id') === (string) $cabang->id ? 'selected' : '' }}>
                                    {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 lg:col-span-2">
                        <button type="submit"
                            class="w-full bg-slate-900 hover:bg-slate-800 text-white px-4 py-2.5 sm:py-2 rounded-lg text-xs sm:text-sm font-bold">
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- RINGKASAN ANGKA TEGAS --}}
        <div
            class="bg-white rounded-xl border border-slate-300 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 grid grid-cols-2 sm:grid-cols-3 overflow-hidden">
            <div class="p-3.5 sm:p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Transaksi</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-0.5">
                    {{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="p-3.5 sm:p-4 border-l border-slate-200 sm:border-l-0">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Item Terjual</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-0.5">
                    {{ number_format($totalProdukTerjual ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="col-span-2 sm:col-span-1 p-3.5 sm:p-4 bg-blue-50/50">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#1d62fb]">Total Penjualan</p>
                <p class="text-xl sm:text-2xl font-black text-slate-900 tabular-nums mt-0.5">
                    Rp {{ number_format($totalPenjualan ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- TABEL DESKTOP --}}
        <div class="hidden lg:block bg-white rounded-xl border border-slate-300 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-100/80 flex items-center justify-between">
                <h2 class="font-extrabold text-slate-900 text-sm">Rincian Transaksi POS</h2>
                <span class="text-xs font-bold text-slate-600 tabular-nums">{{ $listPenjualan->count() }} Nota</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead
                        class="bg-slate-50 text-[11px] font-extrabold uppercase text-slate-700 border-b border-slate-300">
                        <tr>
                            <th class="px-4 py-3 text-center">No</th>
                            <th class="px-4 py-3">ID Transaksi</th>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Cabang</th>
                            <th class="px-4 py-3">Kasir</th>
                            <th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                            <th class="px-4 py-3 text-right">Diskon</th>
                            <th class="px-4 py-3 text-right">Total Akhir</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @php $no = 1; @endphp
                        @forelse($listPenjualan as $p)
                            @foreach ($p->details ?? [] as $detail)
                                <tr class="{{ $loop->first ? 'border-t-2 border-t-slate-200' : '' }}">
                                    <td class="px-4 py-3 text-center font-medium text-slate-600 tabular-nums">
                                        {{ $no++ }}</td>
                                    <td class="px-4 py-3">
                                        @if ($loop->first)
                                            <span
                                                class="font-mono text-xs font-bold bg-slate-100 border border-slate-300 text-slate-900 px-2 py-0.5 rounded">
                                                {{ $p->kode_transaksi ?? 'TRX-' . str_pad($p->id, 5, '0', STR_PAD_LEFT) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs font-medium text-slate-600 tabular-nums">
                                        {{ $loop->first ? optional($p->created_at)->locale('id')->translatedFormat('d M Y H:i') ?? '-' : '' }}
                                    </td>
                                    <td class="px-4 py-3 font-bold text-slate-900">
                                        {{ $detail->voucher->nama_produk ?? '-' }}</td>
                                    <td class="px-4 py-3 text-xs font-medium text-slate-600">
                                        {{ $detail->voucher->kategori->nama_kategori ?? '-' }}</td>
                                    <td class="px-4 py-3 font-medium text-slate-700">
                                        {{ $loop->first ? $p->cabang->nama_cabang ?? '-' : '' }}</td>
                                    <td class="px-4 py-3 font-medium text-slate-700">
                                        {{ $loop->first ? $p->user->name ?? '-' : '' }}</td>
                                    <td class="px-4 py-3 text-center font-bold text-slate-800 tabular-nums">
                                        {{ $detail->qty ?? 0 }}</td>
                                    <td class="px-4 py-3 text-right font-bold text-slate-800 tabular-nums">
                                        Rp
                                        {{ number_format($detail->subtotal ?? ($detail->harga_satuan ?? 0) * ($detail->qty ?? 0), 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-rose-600 text-xs font-bold tabular-nums">
                                        @if (($p->diskon ?? 0) > 0 && $loop->first)
                                            -Rp {{ number_format($p->diskon, 0, ',', '.') }}
                                        @elseif($loop->first)
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right tabular-nums">
                                        @if ($loop->first)
                                            <span
                                                class="bg-emerald-50 border border-emerald-300 text-emerald-800 font-extrabold px-2.5 py-0.5 rounded">
                                                Rp {{ number_format($p->total_setelah_diskon ?? 0, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if ($loop->first)
                                            <div class="inline-flex items-center gap-1.5">
                                                <button type="button" onclick="openEditModal({{ $p->id }})"
                                                    class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 border border-amber-300 text-amber-800 rounded-lg text-xs font-bold">
                                                    Edit
                                                </button>
                                                <form action="{{ route('admin.pos.destroy', $p->id) }}" method="POST"
                                                    onsubmit="return confirm('Hapus transaksi ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 border border-rose-300 text-rose-700 rounded-lg text-xs font-bold">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="12" class="text-center py-14 font-bold text-slate-600 text-sm">
                                    Tidak ada transaksi POS pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- MOBILE CARDS (ACCORDION RINGKAS + AKSI CEPAT) --}}
        <div class="lg:hidden space-y-2.5">
            @php $noMobile = 1; @endphp
            @forelse($listPenjualan as $p)
                @php
                    $details = $p->details ?? collect();
                    $itemCount = $details->sum('qty');
                @endphp
                <div x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }" class="bg-white border border-slate-300 rounded-xl overflow-hidden">

                    {{-- Baris Utama --}}
                    <div @click="open = !open" class="p-3.5 cursor-pointer select-none">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span
                                    class="bg-slate-900 text-white text-[10px] font-bold px-2 py-0.5 rounded tabular-nums shrink-0">
                                    #{{ $noMobile++ }}
                                </span>
                                <span class="font-mono text-xs font-extrabold text-slate-900 truncate">
                                    {{ $p->kode_transaksi ?? 'TRX-' . str_pad($p->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-500 tabular-nums shrink-0">
                                {{ optional($p->created_at)->locale('id')->translatedFormat('d M, H:i') ?? '-' }}
                            </span>
                        </div>

                        <div class="mt-1.5 flex flex-wrap items-center gap-1.5 text-[11px] font-semibold text-slate-600">
                            <span class="bg-slate-100 border border-slate-200 px-2 py-0.5 rounded">
                                {{ $p->cabang->nama_cabang ?? '-' }}
                            </span>
                            <span>&bull; Kasir: <strong class="text-slate-800">{{ $p->user->name ?? '-' }}</strong></span>
                        </div>

                        <div class="mt-2.5 flex items-end justify-between gap-2">
                            <div>
                                <p class="text-xs font-semibold text-slate-600 tabular-nums">
                                    {{ $details->count() }} Produk ({{ $itemCount }} Item)
                                    @if (($p->diskon ?? 0) > 0)
                                        <span class="text-rose-600 font-bold">&bull; Diskon -Rp
                                            {{ number_format($p->diskon, 0, ',', '.') }}</span>
                                    @endif
                                </p>
                                <p class="text-base font-black text-emerald-700 tabular-nums mt-0.5">
                                    Rp {{ number_format($p->total_setelah_diskon ?? 0, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0" @click.stop>
                                <button type="button" onclick="openEditModal({{ $p->id }})"
                                    class="bg-amber-50 border border-amber-300 text-amber-800 font-bold px-2.5 py-1.5 rounded-lg text-xs">
                                    Edit
                                </button>
                                <form action="{{ route('admin.pos.destroy', $p->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="bg-rose-50 border border-rose-300 text-rose-700 font-bold px-2.5 py-1.5 rounded-lg text-xs">
                                        Hapus
                                    </button>
                                </form>
                                <button type="button" @click="open = !open" aria-label="Rincian item"
                                    class="p-1.5 rounded-lg border border-slate-300 bg-slate-50 text-slate-700">
                                    <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Rincian Produk (Collapsible) --}}
                    <div x-show="open" x-cloak
                        class="border-t border-slate-200 bg-slate-50/70 px-3.5 py-2.5 divide-y divide-slate-200/80">
                        @foreach ($details as $d)
                            <div class="py-2 first:pt-0.5 last:pb-0.5 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 truncate">{{ $d->voucher->nama_produk ?? '-' }}</p>
                                    <p class="text-[11px] font-medium text-slate-600 tabular-nums">
                                        {{ $d->qty ?? 0 }} x Rp {{ number_format($d->harga_satuan ?? 0, 0, ',', '.') }}
                                        @if ($d->voucher?->kategori?->nama_kategori)
                                            &bull; {{ $d->voucher->kategori->nama_kategori }}
                                        @endif
                                    </p>
                                </div>
                                <span class="font-extrabold text-slate-900 tabular-nums shrink-0">
                                    Rp
                                    {{ number_format($d->subtotal ?? ($d->harga_satuan ?? 0) * ($d->qty ?? 0), 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white border border-slate-300 rounded-xl py-12 px-4 text-center">
                    <p class="text-sm font-bold text-slate-700">Tidak ada transaksi POS pada periode ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div id="edit-modal"
        class="hidden fixed inset-0 z-[60] flex items-end sm:items-center justify-center bg-slate-900/60 p-0 sm:p-4"
        onclick="if(event.target === this) closeEditModal()">
        <div
            class="bg-white rounded-t-2xl sm:rounded-xl border border-slate-300 w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden">
            <div class="px-4 py-3.5 sm:px-5 border-b border-slate-200 flex justify-between items-center bg-slate-100/80">
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm sm:text-base">Edit Transaksi POS</h3>
                    <p class="text-xs font-mono font-bold text-slate-600">TRX: <span id="edit-kode"></span></p>
                </div>
                <button type="button" onclick="closeEditModal()"
                    class="p-1 rounded-lg border border-slate-300 bg-white text-slate-700 hover:text-rose-600 text-lg leading-none">&times;</button>
            </div>

            <form id="edit-form" method="POST" onsubmit="return submitEdit(event)"
                class="flex flex-col flex-1 overflow-hidden">
                @csrf @method('PUT')

                <div class="p-4 sm:p-5 overflow-y-auto flex-1">
                    <p class="text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2.5">Daftar Produk</p>
                    <div id="edit-items" class="space-y-3"></div>
                </div>

                <div class="px-4 py-3.5 sm:px-5 border-t border-slate-200 bg-slate-50 space-y-2.5">
                    <div class="flex justify-between text-xs sm:text-sm">
                        <span class="font-semibold text-slate-600">Subtotal</span>
                        <span id="edit-subtotal" class="font-bold text-slate-900 tabular-nums">Rp 0</span>
                    </div>
                    <div>
                        <label for="edit-diskon"
                            class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Diskon (Rp)</label>
                        <input type="text" inputmode="numeric" id="edit-diskon" name="diskon"
                            oninput="formatDiskonInput(this); updateEditTotal();"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm font-bold text-rose-600 text-right tabular-nums mt-1 focus:outline-none focus:border-[#1d62fb]"
                            placeholder="0">
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-2">
                        <span class="font-extrabold text-sm text-slate-900">Total Akhir</span>
                        <span id="edit-total" class="font-black text-base text-emerald-700 tabular-nums">Rp 0</span>
                    </div>
                    <button type="submit" id="btn-simpan"
                        class="w-full bg-[#1d62fb] hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg text-sm flex items-center justify-center gap-2 disabled:opacity-60">
                        <svg id="btn-simpan-spinner" class="hidden animate-spin h-4 w-4"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
                            </path>
                        </svg>
                        <span id="btn-simpan-text">Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentPenjualanId = null;
        let editItems = [];
        const allVouchers = @json($vouchersList);

        function escapeHtml(text) {
            return String(text ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function formatDiskonInput(input) {
            const raw = input.value.replace(/\D/g, '');
            input.value = raw ? parseInt(raw, 10).toLocaleString('id-ID') : '';
        }

        function getDiskonValue() {
            const el = document.getElementById('edit-diskon');
            if (!el) return 0;
            return parseInt(el.value.replace(/\D/g, ''), 10) || 0;
        }

        function openEditModal(id) {
            currentPenjualanId = id;
            fetch(`/admin/pos/${id}/edit`)
                .then(res => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(data => {
                    document.getElementById('edit-kode').textContent = data.kode_transaksi || `TRX-${id}`;
                    document.getElementById('edit-diskon').value = Number(data.diskon || 0) > 0 ?
                        Number(data.diskon).toLocaleString('id-ID') :
                        '';
                    document.getElementById('edit-form').action = `/admin/pos/${id}/update`;
                    editItems = Array.isArray(data.details) ? data.details : [];
                    renderEditItems();
                    updateEditTotal();
                    document.getElementById('edit-modal').classList.remove('hidden');
                })
                .catch(err => {
                    console.error('Gagal memuat detail transaksi POS:', err);
                });
        }

        function renderEditItems() {
            const container = document.getElementById('edit-items');
            if (!container) return;

            container.innerHTML = editItems.map((item, index) => {
                const safeNama = escapeHtml(item.nama_produk);
                const qtyVal = Math.max(1, parseInt(item.qty, 10) || 1);
                const hargaVal = Number(item.harga_satuan || 0);

                return `
                <div class="bg-white border border-slate-300 rounded-lg p-3">
                    <input type="hidden" name="items[${index}][detail_id]" value="${escapeHtml(item.id)}">
                    <input type="hidden" name="items[${index}][voucher_id]" id="voucher-${index}" value="${escapeHtml(item.voucher_id)}">

                    <div class="relative">
                        <label class="block text-[10px] font-extrabold text-slate-600 uppercase mb-1">Produk</label>
                        <input type="text" id="search-produk-${index}" value="${safeNama}" autocomplete="off"
                            onfocus="toggleVoucherDropdown(${index}, true)"
                            oninput="filterVoucherDropdown(${index}, this.value)"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm font-bold text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                        <div id="dropdown-produk-${index}"
                            class="hidden mt-1 w-full bg-white border border-slate-300 rounded-lg max-h-36 overflow-y-auto divide-y divide-slate-200">
                            ${renderVoucherOptionsHtml(index, item.nama_produk || '')}
                        </div>
                    </div>

                    <p id="harga-label-${index}" class="text-xs font-semibold text-slate-600 mt-1.5 tabular-nums">
                        Harga: ${formatRupiah(hargaVal)}
                    </p>

                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-slate-100">
                        <span class="text-xs font-bold text-slate-700">Qty</span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="changeQty(${index}, -1)"
                                class="w-8 h-8 bg-slate-100 border border-slate-300 hover:bg-slate-200 rounded-lg font-extrabold text-slate-800">-</button>
                            <input type="number" name="items[${index}][qty]" id="qty-input-${index}" value="${qtyVal}" min="1"
                                oninput="setQty(${index}, this.value)"
                                class="w-14 text-center border border-slate-300 rounded-lg py-1 text-sm font-extrabold text-slate-900 tabular-nums">
                            <button type="button" onclick="changeQty(${index}, 1)"
                                class="w-8 h-8 bg-blue-50 border border-blue-300 hover:bg-blue-100 text-[#1d62fb] rounded-lg font-extrabold">+</button>
                        </div>
                    </div>
                </div>
            `;
            }).join('');
        }

        function renderVoucherOptionsHtml(itemIndex, keyword) {
            const q = String(keyword || '').trim().toLowerCase();
            const filtered = allVouchers.filter(v => !q || String(v.nama_produk || '').toLowerCase().includes(q));
            if (filtered.length === 0) {
                return `<div class="px-3 py-2 text-xs font-medium text-slate-500">Produk tidak ditemukan</div>`;
            }
            return filtered.slice(0, 30).map(v => `
                <button type="button"
                    onclick="pilihVoucherItem(${itemIndex}, ${v.id}, '${escapeHtml(v.nama_produk)}', ${Number(v.harga_jual || 0)})"
                    class="w-full text-left px-3 py-2 hover:bg-slate-100 text-xs sm:text-sm flex justify-between items-center gap-2">
                    <span class="font-bold text-slate-900 truncate">${escapeHtml(v.nama_produk)}</span>
                    <span class="text-xs font-semibold text-slate-600 tabular-nums shrink-0">${formatRupiah(v.harga_jual)}</span>
                </button>
            `).join('');
        }

        function toggleVoucherDropdown(index, show) {
            const dd = document.getElementById(`dropdown-produk-${index}`);
            if (!dd) return;
            if (show) {
                dd.innerHTML = renderVoucherOptionsHtml(index, '');
                dd.classList.remove('hidden');
            } else {
                dd.classList.add('hidden');
            }
        }

        function filterVoucherDropdown(index, keyword) {
            const dd = document.getElementById(`dropdown-produk-${index}`);
            if (!dd) return;
            dd.innerHTML = renderVoucherOptionsHtml(index, keyword);
            dd.classList.remove('hidden');
        }

        function pilihVoucherItem(index, voucherId, namaProduk, hargaJual) {
            if (!editItems[index]) return;
            editItems[index].voucher_id = voucherId;
            editItems[index].nama_produk = namaProduk;
            editItems[index].harga_satuan = hargaJual;

            const hiddenInput = document.getElementById(`voucher-${index}`);
            const searchInput = document.getElementById(`search-produk-${index}`);
            const hargaLabel = document.getElementById(`harga-label-${index}`);
            const dd = document.getElementById(`dropdown-produk-${index}`);

            if (hiddenInput) hiddenInput.value = voucherId;
            if (searchInput) searchInput.value = namaProduk;
            if (hargaLabel) hargaLabel.textContent = 'Harga: ' + formatRupiah(hargaJual);
            if (dd) dd.classList.add('hidden');

            updateEditTotal();
        }

        function changeQty(index, delta) {
            if (!editItems[index]) return;
            const currentQty = Math.max(1, parseInt(editItems[index].qty, 10) || 1);
            const newQty = currentQty + delta;
            if (newQty >= 1) {
                editItems[index].qty = newQty;
                const qtyInput = document.getElementById(`qty-input-${index}`);
                if (qtyInput) qtyInput.value = newQty;
                updateEditTotal();
            }
        }

        function setQty(index, value) {
            if (!editItems[index]) return;
            const parsed = parseInt(value, 10);
            editItems[index].qty = parsed >= 1 ? parsed : 1;
            updateEditTotal();
        }

        function updateEditTotal() {
            const subtotal = editItems.reduce((sum, item) => {
                const qty = Math.max(1, parseInt(item.qty, 10) || 1);
                const harga = Number(item.harga_satuan || 0);
                return sum + (harga * qty);
            }, 0);
            const diskon = getDiskonValue();
            const total = subtotal - diskon;

            document.getElementById('edit-subtotal').textContent = formatRupiah(subtotal);
            document.getElementById('edit-total').textContent = formatRupiah(total >= 0 ? total : 0);
        }

        function submitEdit(event) {
            const btn = document.getElementById('btn-simpan');
            if (btn.disabled || btn.dataset.submitting === 'true') {
                event.preventDefault();
                return false;
            }
            btn.dataset.submitting = 'true';
            btn.disabled = true;
            document.getElementById('btn-simpan-spinner').classList.remove('hidden');
            document.getElementById('btn-simpan-text').textContent = 'Menyimpan...';
            return true;
        }

        function closeEditModal() {
            document.getElementById('edit-modal').classList.add('hidden');
        }
    </script>
@endsection
