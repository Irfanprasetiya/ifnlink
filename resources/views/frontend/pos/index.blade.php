@extends('layouts.frontend.app')

@section('container')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5 pb-28 relative px-1 sm:px-0">

        {{-- ========== DAFTAR PRODUK ========== --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-5 flex flex-col h-full">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold text-slate-900">Kasir POS</h1>
                        <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Ketuk produk untuk menambahkan ke keranjang</p>
                    </div>
                    <span class="sm:hidden text-xs font-medium text-slate-500 tabular-nums">
                        {{ count($produks) }} produk
                    </span>
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <div class="relative flex-1 sm:w-64">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text" id="search-produk" placeholder="Cari voucher / produk..." autocomplete="off"
                            class="w-full bg-white border border-slate-300 rounded-xl pl-9 pr-8 py-2 text-base sm:text-sm text-slate-900 focus:outline-none focus:border-[#1d62fb]">
                        <button type="button" id="clear-search" aria-label="Hapus pencarian"
                            class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <button type="button" id="toggle-ready-only"
                        class="touch-manipulation shrink-0 px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                        Ada Stok
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-2.5 sm:gap-3 overflow-y-auto" id="produk-list">
                @forelse($produks as $produk)
                    @php
                        $isHabis = $produk->stok <= 0;
                        $isCustom = $produk->voucher->is_custom_harga ?? false;
                    @endphp

                    <button type="button"
                        class="touch-manipulation produk-item relative flex flex-col justify-between border rounded-xl p-3 sm:p-3.5 text-left transition-colors duration-100
                        {{ $isHabis
                            ? 'border-slate-200 bg-slate-50 opacity-55 cursor-not-allowed'
                            : 'border-slate-200 bg-white hover:border-[#1d62fb] active:bg-blue-50/60' }}"
                        data-id="{{ $produk->voucher_id }}"
                        data-nama="{{ $produk->voucher->nama_produk }}"
                        data-nama-lower="{{ mb_strtolower($produk->voucher->nama_produk) }}"
                        data-harga="{{ $produk->voucher->harga_jual }}"
                        data-stok="{{ $produk->stok }}"
                        data-habis="{{ $isHabis ? '1' : '0' }}"
                        {{ $isHabis ? 'disabled' : '' }}>

                        {{-- Badge Qty Terpilih di Keranjang --}}
                        <span data-cart-badge
                            class="hidden absolute -top-1.5 -right-1.5 min-w-[22px] h-[22px] px-1.5 rounded-full bg-[#1d62fb] text-white text-[11px] font-bold flex items-center justify-center shadow-sm tabular-nums z-20">
                            0x
                        </span>

                        @if ($isCustom)
                            <span
                                class="inline-block w-fit mb-1.5 text-[10px] bg-amber-50 text-amber-800 px-1.5 py-0.5 rounded font-semibold border border-amber-200">
                                Custom
                            </span>
                        @endif

                        <div class="w-full">
                            <p
                                class="font-semibold text-sm leading-snug line-clamp-2
                                {{ $isHabis ? 'text-slate-500' : 'text-slate-800' }}">
                                {{ $produk->voucher->nama_produk }}
                            </p>
                        </div>

                        <div class="mt-3 pt-2 border-t border-slate-100 w-full">
                            <p
                                class="font-bold text-sm sm:text-base tabular-nums {{ $isHabis ? 'text-slate-400' : 'text-slate-900' }}">
                                Rp {{ number_format($produk->voucher->harga_jual, 0, ',', '.') }}
                            </p>

                            <div class="flex items-center gap-1.5 mt-1">
                                <span data-stok-dot
                                    class="w-1.5 h-1.5 rounded-full shrink-0
                                    {{ $produk->stok > 5 ? 'bg-emerald-500' : ($produk->stok > 0 ? 'bg-amber-500' : 'bg-rose-500') }}">
                                </span>
                                <p data-stok-label
                                    class="text-xs tabular-nums {{ $isHabis ? 'text-rose-600 font-semibold' : 'text-slate-500' }}">
                                    {{ $isHabis ? 'Stok habis' : 'Stok ' . $produk->stok }}
                                </p>
                            </div>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full flex flex-col items-center justify-center py-14 text-slate-400">
                        <p class="text-sm font-semibold text-slate-700">Belum ada produk tersedia</p>
                        <p class="text-xs text-slate-400 mt-1">Tambahkan stok voucher terlebih dahulu.</p>
                    </div>
                @endforelse

                <div id="search-empty"
                    class="hidden col-span-full flex flex-col items-center justify-center py-14 text-slate-400">
                    <p class="text-sm font-semibold text-slate-700">Produk tidak ditemukan</p>
                    <p class="text-xs text-slate-400 mt-1">Coba kata kunci pencarian lain.</p>
                </div>
            </div>
        </div>

        {{-- ========== KERANJANG ========== --}}
        <div id="keranjang-section" class="lg:sticky lg:top-20 h-fit flex flex-col">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-5 flex flex-col">
                <div class="flex items-center justify-between mb-3 border-b border-slate-200 pb-3">
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-bold text-slate-900">Keranjang</h2>
                        <span id="badge-item-count"
                            class="bg-slate-100 text-slate-700 text-xs font-semibold px-2.5 py-0.5 rounded-md tabular-nums">
                            0 item
                        </span>
                    </div>

                    <button type="button" id="btn-clear-cart"
                        class="hidden touch-manipulation text-xs font-semibold text-rose-600 hover:text-rose-700">
                        Kosongkan
                    </button>
                </div>

                <div id="cart-alert"
                    class="hidden mb-3 bg-rose-50 border border-rose-200 text-rose-700 px-3 py-2.5 rounded-lg text-xs font-medium flex items-start gap-2">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    <span id="cart-alert-text"></span>
                </div>

                <div id="cart-items"
                    class="divide-y divide-slate-100 max-h-[38vh] lg:max-h-[320px] overflow-y-auto no-scrollbar mb-3">
                    <div class="text-center py-8 text-slate-400 text-sm">
                        Keranjang masih kosong.
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-3.5 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-medium text-slate-500">Subtotal</span>
                        <span id="total-harga" class="text-sm font-semibold text-slate-900 tabular-nums">Rp 0</span>
                    </div>

                    {{-- Toggle Diskon Total (Ringkas by Default) --}}
                    <div>
                        <div class="flex items-center justify-between">
                            <button type="button" id="toggle-diskon-total"
                                class="touch-manipulation text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1">
                                <span id="diskon-toggle-icon">+</span>
                                <span>Potongan Diskon Total</span>
                            </button>
                            <span id="diskon-preview" class="hidden text-xs font-semibold text-rose-600 tabular-nums">-Rp 0</span>
                        </div>

                        <div id="diskon-total-box" class="hidden relative mt-2">
                            <span
                                class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">Rp</span>
                            <input type="text" id="diskon" inputmode="numeric" placeholder="0"
                                class="w-full bg-white border border-slate-300 rounded-xl pl-9 pr-3.5 py-2 text-base sm:text-sm font-semibold text-slate-900 tabular-nums focus:outline-none focus:border-[#1d62fb]">
                        </div>
                    </div>

                    <div class="flex justify-between items-center border-y border-slate-100 py-3">
                        <span class="text-sm font-semibold text-slate-800">Total Akhir</span>
                        <span id="total-setelah-diskon" class="text-xl font-bold text-[#1d62fb] tabular-nums">Rp 0</span>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="bayar" class="text-xs font-semibold text-slate-700">
                                Uang Pelanggan
                            </label>
                            <div class="flex items-center gap-1.5">
                                <button type="button" data-quick-pay="20000"
                                    class="touch-manipulation px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-[11px] font-semibold text-slate-700 tabular-nums">
                                    20rb
                                </button>
                                <button type="button" data-quick-pay="50000"
                                    class="touch-manipulation px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-[11px] font-semibold text-slate-700 tabular-nums">
                                    50rb
                                </button>
                                <button type="button" data-quick-pay="100000"
                                    class="touch-manipulation px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-[11px] font-semibold text-slate-700 tabular-nums">
                                    100rb
                                </button>
                                <button type="button" id="btn-uang-pas"
                                    class="touch-manipulation px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-[11px] font-bold text-[#1d62fb]">
                                    Pas
                                </button>
                            </div>
                        </div>
                        <div class="relative">
                            <span
                                class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">Rp</span>
                            <input type="text" id="bayar" inputmode="numeric" placeholder="0"
                                class="w-full bg-white border border-slate-300 rounded-xl pl-9 pr-3.5 py-2.5 text-base font-bold text-slate-900 tabular-nums focus:outline-none focus:border-emerald-600">
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-0.5">
                        <span class="text-xs font-semibold text-slate-600">Kembalian</span>
                        <span id="kembalian" class="text-base font-bold text-emerald-700 tabular-nums">Rp 0</span>
                    </div>

                    <button type="button" id="btn-bayar" disabled
                        class="touch-manipulation w-full bg-[#1d62fb] hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm py-3 rounded-xl disabled:opacity-45 disabled:cursor-not-allowed transition-colors">
                        Proses Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Floating Bar Mobile (Tampilkan Total Akhir + Tombol Lihat Keranjang) --}}
    <button type="button" id="fab-cart"
        class="touch-manipulation lg:hidden fixed bottom-20 inset-x-4 z-40 bg-slate-900 hover:bg-slate-800 active:bg-slate-950 text-white px-4 py-3 rounded-2xl shadow-lg flex items-center justify-between transition-opacity duration-150 opacity-0 pointer-events-none">
        <div class="flex items-center gap-2.5">
            <span id="fab-badge"
                class="bg-[#1d62fb] text-white text-xs font-bold px-2 py-0.5 rounded-lg tabular-nums">0</span>
            <span class="text-xs font-semibold text-slate-200">Lihat Keranjang</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span id="fab-total" class="text-sm font-bold text-white tabular-nums">Rp 0</span>
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </button>

    {{-- Modal Sukses --}}
    <div id="success-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 w-full max-w-sm text-center shadow-lg">
            <div
                class="w-12 h-12 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center mx-auto mb-3.5">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Transaksi Berhasil</h3>
            <p class="text-xs text-slate-500 mt-1">Kembalian pelanggan</p>
            <div id="success-kembalian" class="text-2xl font-bold text-emerald-700 mt-1 mb-5 tabular-nums">Rp 0</div>

            <div class="space-y-2">
                <a id="btn-struk" href="#" target="_blank"
                    class="touch-manipulation w-full inline-block bg-[#1d62fb] hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-xl">
                    Cetak Struk
                </a>
                <button type="button" onclick="closeSuccess()"
                    class="touch-manipulation w-full bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-semibold py-2.5 rounded-xl">
                    Transaksi Baru
                </button>
            </div>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <script>
        let cart = [];
        let isSubmitting = false;
        let readyOnly = false;

        const formatRupiah = (angka) => 'Rp ' + Math.round(Number(angka || 0)).toLocaleString('id-ID');
        const parseRupiah = (value) => parseInt(String(value || '').replace(/[^\d]/g, ''), 10) || 0;

        function escapeHtml(text) {
            return String(text ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function showCartAlert(msg) {
            const alertEl = document.getElementById('cart-alert');
            document.getElementById('cart-alert-text').textContent = msg;
            alertEl.classList.remove('hidden');
            clearTimeout(alertEl._timeout);
            alertEl._timeout = setTimeout(() => alertEl.classList.add('hidden'), 3000);
        }

        function syncProductBadges() {
            const qtyMap = {};
            for (const item of cart) {
                qtyMap[item.id] = item.qty;
            }

            document.querySelectorAll('.produk-item').forEach(btn => {
                const badge = btn.querySelector('[data-cart-badge]');
                const qty = qtyMap[btn.dataset.id] || 0;
                if (!badge) return;

                if (qty > 0) {
                    badge.textContent = qty + 'x';
                    badge.classList.remove('hidden');
                    btn.classList.add('border-[#1d62fb]', 'bg-blue-50/30');
                } else {
                    badge.classList.add('hidden');
                    btn.classList.remove('border-[#1d62fb]', 'bg-blue-50/30');
                }
            });
        }

        function addVoucherToCart(id, nama, harga, stok, isHabis) {
            if (isHabis || stok <= 0) {
                showCartAlert(`Maaf, stok ${nama} habis.`);
                return;
            }

            const existing = cart.find(item => item.id === String(id));
            if (existing) {
                if (existing.qty >= stok) {
                    showCartAlert(`Stok ${nama} tidak mencukupi (Sisa ${stok}).`);
                    return;
                }
                existing.qty++;
            } else {
                cart.push({
                    id: String(id),
                    nama: String(nama),
                    harga: Number(harga) || 0,
                    qty: 1,
                    stok: Number(stok) || 0,
                    diskon: 0,
                });
            }

            renderCart();
        }

        document.getElementById('produk-list').addEventListener('click', function(e) {
            const btn = e.target.closest('.produk-item');
            if (!btn || btn.disabled) return;

            addVoucherToCart(
                btn.dataset.id,
                btn.dataset.nama,
                parseFloat(btn.dataset.harga),
                parseInt(btn.dataset.stok, 10),
                btn.dataset.habis === '1'
            );
        });

        function getItemNet(item) {
            const subtotal = item.harga * item.qty;
            const diskonItem = Math.min(item.diskon || 0, subtotal);
            return Math.max(0, subtotal - diskonItem);
        }

        function updateSingleItemView(index) {
            const item = cart[index];
            if (!item) return;

            const diskonItem = Math.min(item.diskon || 0, item.harga * item.qty);
            const totalItem = getItemNet(item);

            const qtyEl = document.getElementById(`qty-item-${index}`);
            const metaEl = document.getElementById(`meta-item-${index}`);
            const totalEl = document.getElementById(`total-item-${index}`);

            if (qtyEl) qtyEl.textContent = item.qty;
            if (metaEl) {
                metaEl.innerHTML = `${item.qty} x ${formatRupiah(item.harga)}` +
                    (diskonItem > 0 ? ` <span class="text-rose-600 font-semibold">(-${formatRupiah(diskonItem)})</span>` :
                        '');
            }
            if (totalEl) totalEl.textContent = formatRupiah(totalItem);

            const totalItems = cart.reduce((sum, i) => sum + i.qty, 0);
            document.getElementById('badge-item-count').textContent = `${totalItems} item`;
            document.getElementById('fab-badge').textContent = `${totalItems} item`;

            syncProductBadges();
            updateTotals();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            const badgeCount = document.getElementById('badge-item-count');
            const fabBadge = document.getElementById('fab-badge');
            const fabCart = document.getElementById('fab-cart');
            const btnClear = document.getElementById('btn-clear-cart');

            syncProductBadges();

            if (cart.length === 0) {
                container.innerHTML =
                    `<div class="text-center py-8 text-slate-400 text-sm">Keranjang masih kosong.</div>`;
                badgeCount.textContent = '0 item';
                btnClear.classList.add('hidden');
                fabCart.classList.add('opacity-0', 'pointer-events-none');
                updateTotals();
                return;
            }

            btnClear.classList.remove('hidden');

            let totalItems = 0;

            container.innerHTML = cart.map((item, index) => {
                const diskonItem = Math.min(item.diskon || 0, item.harga * item.qty);
                const totalItem = getItemNet(item);
                totalItems += item.qty;

                return `
                    <div class="py-3 first:pt-1 last:pb-1">
                        <div class="flex justify-between items-start gap-2">
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-sm text-slate-900 truncate">${escapeHtml(item.nama)}</p>
                                <p id="meta-item-${index}" class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                    ${item.qty} x ${formatRupiah(item.harga)}
                                    ${diskonItem > 0 ? `<span class="text-rose-600 font-semibold"> (-${formatRupiah(diskonItem)})</span>` : ''}
                                </p>
                                <p id="total-item-${index}" class="text-xs font-bold text-slate-900 mt-1 tabular-nums">${formatRupiah(totalItem)}</p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" onclick="updateQty(${index}, -1)"
                                    class="touch-manipulation w-8 h-8 flex items-center justify-center bg-white border border-slate-300 text-slate-700 rounded-lg font-semibold hover:bg-slate-50 active:bg-slate-100">-</button>
                                <span id="qty-item-${index}" class="font-semibold text-sm w-6 text-center tabular-nums text-slate-900">${item.qty}</span>
                                <button type="button" onclick="updateQty(${index}, 1)"
                                    class="touch-manipulation w-8 h-8 flex items-center justify-center bg-white border border-slate-300 text-slate-700 rounded-lg font-semibold hover:bg-slate-50 active:bg-slate-100">+</button>
                                <button type="button" onclick="removeItem(${index})" aria-label="Hapus item"
                                    class="touch-manipulation shrink-0 w-8 h-8 ml-0.5 flex items-center justify-center text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-2">
                            <label for="diskon-item-${index}" class="text-xs font-medium text-slate-500">Diskon item</label>
                            <div class="relative w-28">
                                <span class="absolute left-2 top-1/2 -translate-y-1/2 text-[11px] text-slate-400">Rp</span>
                                <input type="text"
                                    inputmode="numeric"
                                    id="diskon-item-${index}"
                                    value="${diskonItem > 0 ? diskonItem.toLocaleString('id-ID') : ''}"
                                    oninput="setDiskonItem(${index}, this)"
                                    placeholder="0"
                                    class="w-full bg-white border border-slate-200 rounded-lg pl-6 pr-2 py-1 text-xs font-semibold text-rose-600 text-right tabular-nums focus:outline-none focus:border-[#1d62fb]">
                            </div>
                        </div>
                    </div>`;
            }).join('');

            badgeCount.textContent = `${totalItems} item`;
            fabBadge.textContent = `${totalItems} item`;
            fabCart.classList.remove('opacity-0', 'pointer-events-none');

            updateTotals();
        }

        function setDiskonItem(index, inputEl) {
            const item = cart[index];
            if (!item) return;

            const maxSubtotal = item.harga * item.qty;
            const raw = parseRupiah(inputEl.value);
            if (raw > maxSubtotal) {
                showCartAlert(`Diskon item maksimal ${formatRupiah(maxSubtotal)}.`);
            }
            const clamped = Math.min(raw, maxSubtotal);

            item.diskon = clamped;
            inputEl.value = clamped > 0 ? clamped.toLocaleString('id-ID') : '';

            updateSingleItemView(index);
        }

        function updateTotals() {
            const subtotal = getTotal();
            const totalAkhir = getTotalSetelahDiskon();
            const diskon = getDiskon();

            document.getElementById('total-harga').textContent = formatRupiah(subtotal);
            document.getElementById('total-setelah-diskon').textContent = formatRupiah(totalAkhir);
            document.getElementById('fab-total').textContent = formatRupiah(totalAkhir);

            const diskonPreview = document.getElementById('diskon-preview');
            if (diskon > 0) {
                diskonPreview.textContent = '-' + formatRupiah(diskon);
                diskonPreview.classList.remove('hidden');
            } else {
                diskonPreview.classList.add('hidden');
            }

            hitungKembalian();
        }

        function updateQty(index, delta) {
            const item = cart[index];
            if (!item) return;

            const newQty = item.qty + delta;
            if (newQty <= 0) {
                cart.splice(index, 1);
                renderCart();
                return;
            }
            if (newQty > item.stok) {
                showCartAlert(`Maksimal stok ${item.nama} adalah ${item.stok}.`);
                return;
            }

            item.qty = newQty;
            const maxSubtotal = item.harga * item.qty;
            if ((item.diskon || 0) > maxSubtotal) {
                item.diskon = maxSubtotal;
                renderCart();
                return;
            }

            updateSingleItemView(index);
        }

        function removeItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        document.getElementById('btn-clear-cart').addEventListener('click', () => {
            cart = [];
            document.getElementById('diskon').value = '';
            document.getElementById('bayar').value = '';
            renderCart();
        });

        function getTotal() {
            return cart.reduce((sum, item) => sum + getItemNet(item), 0);
        }

        function getDiskon() {
            return parseRupiah(document.getElementById('diskon').value);
        }

        function getTotalSetelahDiskon() {
            return Math.max(0, getTotal() - getDiskon());
        }

        function hitungKembalian() {
            const totalSetelahDiskon = getTotalSetelahDiskon();
            const bayar = parseRupiah(document.getElementById('bayar').value);
            const kembalian = bayar - totalSetelahDiskon;
            const btnBayar = document.getElementById('btn-bayar');

            document.getElementById('total-setelah-diskon').textContent = formatRupiah(totalSetelahDiskon);
            btnBayar.disabled = isSubmitting || cart.length === 0 || bayar < totalSetelahDiskon;

            const elKembalian = document.getElementById('kembalian');
            if (bayar > 0 && kembalian >= 0) {
                elKembalian.textContent = formatRupiah(kembalian);
                elKembalian.classList.remove('text-rose-600');
                elKembalian.classList.add('text-emerald-700');
            } else if (bayar > 0 && kembalian < 0) {
                elKembalian.textContent = 'Kurang ' + formatRupiah(Math.abs(kembalian));
                elKembalian.classList.remove('text-emerald-700');
                elKembalian.classList.add('text-rose-600');
            } else {
                elKembalian.textContent = 'Rp 0';
                elKembalian.classList.remove('text-rose-600');
                elKembalian.classList.add('text-emerald-700');
            }
        }

        ['bayar', 'diskon'].forEach(id => {
            document.getElementById(id).addEventListener('input', function() {
                const raw = parseRupiah(this.value);
                this.value = raw > 0 ? raw.toLocaleString('id-ID') : '';
                updateTotals();
            });
        });

        document.getElementById('btn-uang-pas').addEventListener('click', () => {
            if (cart.length === 0) return;
            const total = getTotalSetelahDiskon();
            document.getElementById('bayar').value = total > 0 ? total.toLocaleString('id-ID') : '';
            hitungKembalian();
        });

        document.querySelectorAll('[data-quick-pay]').forEach(btn => {
            btn.addEventListener('click', () => {
                if (cart.length === 0) return;
                const nominal = parseInt(btn.dataset.quickPay, 10) || 0;
                document.getElementById('bayar').value = nominal.toLocaleString('id-ID');
                hitungKembalian();
            });
        });

        document.getElementById('toggle-diskon-total').addEventListener('click', () => {
            const box = document.getElementById('diskon-total-box');
            const icon = document.getElementById('diskon-toggle-icon');
            const isHidden = box.classList.toggle('hidden');
            icon.textContent = isHidden ? '+' : '−';
            if (!isHidden) {
                document.getElementById('diskon').focus();
            }
        });

        // Filter Produk (Pencarian + Ada Stok)
        const searchInput = document.getElementById('search-produk');
        const clearSearchBtn = document.getElementById('clear-search');
        const toggleReadyBtn = document.getElementById('toggle-ready-only');
        const searchEmpty = document.getElementById('search-empty');
        let searchTimeout;

        function filterProdukList() {
            const keyword = searchInput.value.toLowerCase().trim();
            clearSearchBtn.classList.toggle('hidden', !keyword);

            const items = document.querySelectorAll('.produk-item');
            let found = 0;

            items.forEach(btn => {
                const nama = btn.dataset.namaLower || '';
                const stok = parseInt(btn.dataset.stok, 10) || 0;
                const matchKeyword = !keyword || nama.includes(keyword);
                const matchReady = !readyOnly || stok > 0;
                const visible = matchKeyword && matchReady;

                btn.classList.toggle('hidden', !visible);
                if (visible) found++;
            });

            searchEmpty.classList.toggle('hidden', found > 0 || items.length === 0);
        }

        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(filterProdukList, 100);
        });

        clearSearchBtn.addEventListener('click', () => {
            searchInput.value = '';
            filterProdukList();
            searchInput.focus();
        });

        toggleReadyBtn.addEventListener('click', () => {
            readyOnly = !readyOnly;

            toggleReadyBtn.classList.toggle('bg-slate-900', readyOnly);
            toggleReadyBtn.classList.toggle('text-white', readyOnly);
            toggleReadyBtn.classList.toggle('border-slate-900', readyOnly);
            toggleReadyBtn.classList.toggle('hover:bg-slate-800', readyOnly);

            toggleReadyBtn.classList.toggle('bg-white', !readyOnly);
            toggleReadyBtn.classList.toggle('text-slate-700', !readyOnly);
            toggleReadyBtn.classList.toggle('border-slate-300', !readyOnly);
            toggleReadyBtn.classList.toggle('hover:bg-slate-50', !readyOnly);

            filterProdukList();
        });

        document.getElementById('fab-cart').addEventListener('click', () => {
            document.getElementById('keranjang-section').scrollIntoView({
                behavior: 'smooth'
            });
        });

        function kurangiStokLokalSetelahBayar() {
            for (const item of cart) {
                const btn = document.querySelector(`.produk-item[data-id="${item.id}"]`);
                if (!btn) continue;

                const sisaStok = Math.max(0, (parseInt(btn.dataset.stok, 10) || 0) - item.qty);
                btn.dataset.stok = sisaStok;

                const dot = btn.querySelector('[data-stok-dot]');
                const label = btn.querySelector('[data-stok-label]');

                if (sisaStok <= 0) {
                    btn.dataset.habis = '1';
                    btn.disabled = true;
                    btn.classList.remove('bg-white', 'hover:border-[#1d62fb]', 'active:bg-blue-50/60');
                    btn.classList.add('bg-slate-50', 'opacity-55', 'cursor-not-allowed');
                    if (dot) dot.className = 'w-1.5 h-1.5 rounded-full shrink-0 bg-rose-500';
                    if (label) {
                        label.className = 'text-xs tabular-nums text-rose-600 font-semibold';
                        label.textContent = 'Stok habis';
                    }
                } else {
                    if (dot) {
                        dot.className = 'w-1.5 h-1.5 rounded-full shrink-0 ' +
                            (sisaStok > 5 ? 'bg-emerald-500' : 'bg-amber-500');
                    }
                    if (label) {
                        label.textContent = 'Stok ' + sisaStok;
                    }
                }
            }
            filterProdukList();
        }

        document.getElementById('btn-bayar').addEventListener('click', () => {
            if (isSubmitting) return;
            if (cart.length === 0) {
                showCartAlert('Keranjang masih kosong!');
                return;
            }

            const totalSetelahDiskon = getTotalSetelahDiskon();
            const bayar = parseRupiah(document.getElementById('bayar').value);
            const diskon = getDiskon();

            if (bayar < totalSetelahDiskon) {
                showCartAlert('Nominal bayar pelanggan tidak cukup!');
                return;
            }

            const btn = document.getElementById('btn-bayar');
            isSubmitting = true;
            btn.disabled = true;
            btn.textContent = 'Memproses...';

            fetch('{{ route('pos.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        items: cart.map(item => ({
                            voucher_id: Number(item.id),
                            qty: item.qty,
                            diskon: item.diskon || 0,
                        })),
                        bayar: bayar,
                        diskon: diskon,
                    }),
                })
                .then(async res => {
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.success) {
                        throw new Error(data.message || 'Gagal menyimpan transaksi.');
                    }
                    return data;
                })
                .then(data => {
                    kurangiStokLokalSetelahBayar();
                    const modal = document.getElementById('success-modal');
                    document.getElementById('success-kembalian').textContent = formatRupiah(data.kembalian);
                    document.getElementById('btn-struk').href = '{{ url('/pos/struk') }}/' +
                        encodeURIComponent(data.kode_transaksi);
                    modal.classList.remove('hidden');
                })
                .catch(err => {
                    showCartAlert(err.message || 'Terjadi kesalahan koneksi sistem.');
                    isSubmitting = false;
                    hitungKembalian();
                    btn.textContent = 'Proses Transaksi';
                });
        });

        function closeSuccess() {
            document.getElementById('success-modal').classList.add('hidden');
            cart = [];
            isSubmitting = false;
            document.getElementById('diskon').value = '';
            document.getElementById('bayar').value = '';
            document.getElementById('btn-bayar').textContent = 'Proses Transaksi';
            renderCart();
        }

        @if (session('auto_add_cart'))
            document.addEventListener('DOMContentLoaded', () => {
                const autoItem = @json(session('auto_add_cart'));
                const targetBtn = document.querySelector(`.produk-item[data-id="${autoItem.voucher_id}"]`);
                if (targetBtn && !targetBtn.disabled) {
                    const qtyToAdd = parseInt(autoItem.qty, 10) || 1;
                    for (let i = 0; i < qtyToAdd; i++) {
                        targetBtn.click();
                    }
                    showCartAlert(`Voucher "${autoItem.nama}" (${qtyToAdd} pcs) otomatis masuk keranjang!`);
                }
            });
        @endif
    </script>
@endsection
