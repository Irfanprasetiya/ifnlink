@extends('layouts.frontend.app')

@section('container')
    @php
        $produkOptions = ($produks ?? collect())
            ->filter(fn($p) => $p->voucher && (int) $p->stok > 0)
            ->map(function ($p) {
                return [
                    'id' => (int) $p->voucher_id,
                    'nama' => (string) $p->voucher->nama_produk,
                    'harga' => (float) $p->voucher->harga_jual,
                    'stok' => (int) $p->stok,
                ];
            })
            ->values();
    @endphp

    <div class="max-w-3xl mx-auto pb-24 pt-2">
        @if (session('error'))
            <div
                class="mb-3 bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('retur.store') }}" method="POST" id="form-retur"
            class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 overflow-hidden">
            @csrf

            {{-- Baris 1: Judul Menyatu --}}
            <div class="px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-2 bg-slate-50/50">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 leading-tight">Ajukan Retur</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Pilih produk, atur jumlah, lalu kirim pengajuan</p>
                </div>
                <span id="badge-count"
                    class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-100 tabular-nums shrink-0">
                    0 Item
                </span>
            </div>

            {{-- Baris 2: Cari Produk + Daftar Item Terpilih --}}
            <div class="p-4 sm:p-5 space-y-3">
                <div class="relative" x-data="returPicker()">
                    <input type="text" x-model="search" @focus="open = true" @click.away="open = false"
                        placeholder="Cari & klik produk untuk menambahkan..." autocomplete="off"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">

                    <div x-show="open" x-cloak
                        class="absolute z-20 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg max-h-48 overflow-y-auto divide-y divide-slate-100">
                        <template x-for="item in filteredItems()" :key="item.id">
                            <button type="button" @click="pilihProduk(item); search = ''; open = false"
                                class="w-full text-left px-3.5 py-2 hover:bg-blue-50/60 text-xs sm:text-sm flex items-center justify-between gap-2 transition-colors">
                                <span class="font-bold text-slate-800 truncate" x-text="item.nama"></span>
                                <span class="text-slate-500 text-[11px] shrink-0 tabular-nums"
                                    x-text="'Stok ' + item.stok + ' · Rp ' + Number(item.harga).toLocaleString('id-ID')"></span>
                            </button>
                        </template>
                        <div x-show="filteredItems().length === 0" class="px-3.5 py-2.5 text-xs text-slate-400">
                            Produk tidak ditemukan.
                        </div>
                    </div>
                </div>

                <div id="selected-items"
                    class="divide-y divide-slate-100 border border-slate-200/80 rounded-xl bg-slate-50/40">
                    <div class="py-6 text-center text-xs text-slate-400">Belum ada produk dipilih.</div>
                </div>
            </div>

            {{-- Baris 3: Alasan & Ringkasan + Submit Menyatu --}}
            <div class="p-4 sm:p-5 space-y-3 bg-slate-50/30">
                <div>
                    <label for="alasan" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                        Alasan Retur
                    </label>
                    <input type="text" id="alasan" name="alasan" maxlength="500" value="{{ old('alasan') }}"
                        placeholder="Contoh: Barang rusak, expired, salah kirim"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <span class="text-xs font-bold text-slate-500">Estimasi Refund</span>
                    <span id="estimasi-refund" class="text-base font-black text-blue-600 tabular-nums">Rp 0</span>
                </div>

                <button type="submit" id="btn-submit-retur"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl text-sm transition-colors active:scale-[0.99] disabled:opacity-50">
                    Kirim Pengajuan Retur
                </button>
            </div>
        </form>
    </div>

    <script>
        const PRODUK_TERSEDIA = @json($produkOptions);
        let selectedProduk = [];

        function formatRupiah(val) {
            return 'Rp ' + Math.round(Number(val || 0)).toLocaleString('id-ID');
        }

        function escapeHtml(text) {
            return String(text ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function addProduk(id, nama, harga, stok) {
            const numId = Number(id);
            const maxStok = Math.max(1, parseInt(stok, 10) || 1);
            const existing = selectedProduk.find(p => p.id === numId);

            if (existing) {
                if (existing.qty < existing.stok) {
                    existing.qty += 1;
                    renderSelected();
                }
                return;
            }

            selectedProduk.push({
                id: numId,
                nama: String(nama),
                harga: Number(harga) || 0,
                stok: maxStok,
                qty: 1,
            });
            renderSelected();
        }

        function updateQty(index, value) {
            const item = selectedProduk[index];
            if (!item) return;

            let qty = parseInt(value, 10);
            if (!Number.isFinite(qty) || qty < 1) {
                qty = 1;
            }
            if (qty > item.stok) {
                qty = item.stok;
            }

            item.qty = qty;
            renderSelected();
        }

        function removeProduk(index) {
            selectedProduk.splice(index, 1);
            renderSelected();
        }

        function updateSummary() {
            const totalItems = selectedProduk.reduce((sum, p) => sum + (parseInt(p.qty, 10) || 0), 0);
            const totalRefund = selectedProduk.reduce((sum, p) => sum + ((Number(p.harga) || 0) * (parseInt(p.qty, 10) ||
                0)), 0);

            const badge = document.getElementById('badge-count');
            const refundEl = document.getElementById('estimasi-refund');

            if (badge) badge.textContent = `${totalItems} Item`;
            if (refundEl) refundEl.textContent = formatRupiah(totalRefund);
        }

        function renderSelected() {
            const container = document.getElementById('selected-items');
            if (!container) return;

            if (selectedProduk.length === 0) {
                container.innerHTML =
                '<div class="py-6 text-center text-xs text-slate-400">Belum ada produk dipilih.</div>';
                updateSummary();
                return;
            }

            container.innerHTML = selectedProduk.map((p, index) => {
                const subtotal = (Number(p.harga) || 0) * (parseInt(p.qty, 10) || 1);
                return `
                    <div class="flex items-center justify-between gap-2.5 px-3 py-2.5 bg-white first:rounded-t-xl last:rounded-b-xl">
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-xs sm:text-sm text-slate-800 truncate">${escapeHtml(p.nama)}</p>
                            <p class="text-[11px] text-slate-500 tabular-nums">
                                Stok ${p.stok} · <span class="font-semibold text-slate-700">${formatRupiah(subtotal)}</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <input type="hidden" name="items[${index}][voucher_id]" value="${p.id}">
                            <input type="number" name="items[${index}][qty]" min="1" max="${p.stok}" value="${p.qty}"
                                onchange="updateQty(${index}, this.value)"
                                class="w-16 bg-slate-50 border border-slate-200 rounded-lg px-2 py-1.5 text-xs sm:text-sm font-bold text-center tabular-nums">
                            <button type="button" onclick="removeProduk(${index})" aria-label="Hapus item"
                                class="w-7 h-7 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-bold transition-colors">&times;</button>
                        </div>
                    </div>
                `;
            }).join('');

            updateSummary();
        }

        document.addEventListener('alpine:init', () => {
            Alpine.data('returPicker', () => ({
                open: false,
                search: '',
                filteredItems() {
                    const q = this.search.trim().toLowerCase();
                    if (!q) return PRODUK_TERSEDIA;
                    return PRODUK_TERSEDIA.filter(i => i.nama.toLowerCase().includes(q));
                },
                pilihProduk(item) {
                    addProduk(item.id, item.nama, item.harga, item.stok);
                }
            }));
        });

        document.getElementById('form-retur').addEventListener('submit', function(e) {
            if (selectedProduk.length === 0) {
                e.preventDefault();
                alert('Pilih minimal satu produk yang ingin diretur.');
                return;
            }
            const btn = document.getElementById('btn-submit-retur');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Mengirim...';
            }
        });
    </script>
@endsection
