@extends('layouts.app')

@section('title', 'Data Barang Keluar')

@section('container')
    <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 pb-32 relative mt-4 sm:mt-7">

        {{-- HEADER & FILTER --}}
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-slate-200/80 p-4 sm:p-6 space-y-4">

            {{-- Baris 1: Judul & Tombol Tambah --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-800">Data Barang Keluar</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Pencatatan pengurangan &amp; penyesuaian stok non-penjualan (rusak, hilang, retur, operasional)
                    </p>
                </div>

                <button type="button" onclick="openBkModal('create-bk-modal')"
                    class="inline-flex items-center justify-center gap-1.5 bg-rose-600 hover:bg-rose-700 text-white px-4 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap shrink-0 shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                    </svg>
                    <span>Barang Keluar</span>
                </button>
            </div>

            {{-- Baris 2: Filter Cabang, Kategori & Tanggal --}}
            <form method="GET"
                class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center gap-2.5">
                <div class="w-full lg:w-48">
                    <select name="cabang_id"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        <option value="">Semua Cabang</option>
                        @foreach ($cabangs as $cabang)
                            <option value="{{ $cabang->id }}" {{ request('cabang_id') == $cabang->id ? 'selected' : '' }}>
                                {{ $cabang->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full lg:w-52">
                    <select name="kategori"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        <option value="">Semua Alasan Keluar</option>
                        @foreach ($kategoriList as $key => $label)
                            <option value="{{ $key }}" {{ request('kategori') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full lg:w-44">
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                </div>

                <div class="sm:col-span-2 lg:col-span-1 flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 lg:flex-initial inline-flex items-center justify-center bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap transition">
                        Filter
                    </button>
                    <a href="{{ route('barang_keluar.index') }}"
                        class="flex-1 lg:flex-initial inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- ALERTS --}}
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- TABEL BARANG KELUAR --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4 text-center">No</th>
                            <th class="px-5 py-4">Kode</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4">Produk</th>
                            <th class="px-5 py-4">Cabang</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4 text-center">Qty Keluar</th>
                            <th class="px-5 py-4">Keterangan</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($barangKeluars as $item)
                            @php
                                $badgeColor = match ($item->kategori) {
                                    'rusak', 'kadaluarsa' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'hilang' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'retur' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'operasional' => 'bg-sky-50 text-sky-700 border-sky-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-5 py-3.5 text-center text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-5 py-3.5 font-mono text-xs font-bold text-slate-700">
                                    {{ $item->kode_keluar }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-500">{{ $item->tanggal->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5 font-bold text-slate-800">
                                    {{ $item->produk_konter->voucher->nama_produk ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5">{{ $item->produk_konter->cabang->nama_cabang ?? '-' }}</td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $badgeColor }}">
                                        {{ $item->kategori_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center font-extrabold text-rose-600 tabular-nums">
                                    -{{ $item->qty }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 text-xs max-w-xs truncate">
                                    {{ $item->keterangan ?: '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <form action="{{ route('barang_keluar.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Batalkan catatan {{ $item->kode_keluar }}? Stok akan dikembalikan ke cabang.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition"
                                            title="Batalkan Barang Keluar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-16 text-center text-slate-500">
                                    Belum ada data barang keluar pada tanggal ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH BARANG KELUAR --}}
    <div id="create-bk-modal" onclick="if (event.target === this) closeBkModal('create-bk-modal')"
        class="hidden fixed inset-0 z-50 bg-black/50 items-center justify-center p-4"
        x-data="{
            openProduk: false,
            searchProduk: '',
            voucherId: '',
            cabangId: '',
            qty: '',
            stokMap: @js($stokMap),
            get stokTersedia() {
                if (!this.cabangId || !this.voucherId) return null;
                return this.stokMap[`${this.cabangId}_${this.voucherId}`] ?? 0;
            },
            get melebihiStok() {
                return this.stokTersedia !== null && Number(this.qty) > this.stokTersedia;
            }
        }">
        <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-extrabold text-slate-800">Catat Barang Keluar</h3>
                <button type="button" onclick="closeBkModal('create-bk-modal')"
                    class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('barang_keluar.store') }}" id="form-bk"
                onsubmit="return submitBk(event)">
                @csrf

                {{-- Pilih Cabang --}}
                <div class="mb-3">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Cabang</label>
                    <select name="cabang_id" id="bk_cabang_id" x-model="cabangId" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="">Pilih Cabang</option>
                        @foreach ($cabangs as $cabang)
                            <option value="{{ $cabang->id }}">{{ $cabang->nama_cabang }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Pilih Produk --}}
                <div class="mb-3 relative" @click.outside="openProduk = false">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Produk</label>
                    <div class="relative">
                        <input type="text" x-model="searchProduk"
                            @focus="openProduk = true"
                            @input="openProduk = true; voucherId = ''"
                            placeholder="Ketik atau pilih nama produk..."
                            autocomplete="off"
                            :class="voucherId ? 'border-emerald-400 bg-emerald-50/30 pr-9' : 'border-slate-200 bg-slate-50'"
                            class="w-full border rounded-xl px-4 py-2.5 text-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">

                        <span x-show="voucherId !== ''" x-cloak
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-emerald-600 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                    </div>

                    <input type="hidden" name="voucher_id" id="bk_voucher_id" :value="voucherId" required>

                    <div x-show="openProduk" x-cloak
                        class="absolute z-20 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg max-h-44 overflow-y-auto">
                        @forelse ($vouchers as $voucher)
                            <button type="button"
                                data-id="{{ $voucher->id }}"
                                data-name="{{ $voucher->nama_produk }}"
                                @click="searchProduk = $el.dataset.name; voucherId = $el.dataset.id; openProduk = false"
                                x-show="searchProduk === '' || $el.dataset.name.toLowerCase().includes(searchProduk.toLowerCase())"
                                class="w-full text-left px-4 py-2.5 hover:bg-blue-50/60 text-sm border-b border-slate-100 last:border-0 flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-800">{{ $voucher->nama_produk }}</span>
                                <span x-show="cabangId !== ''"
                                    class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-600 shrink-0"
                                    x-text="'Stok: ' + (stokMap[`${cabangId}_{{ $voucher->id }}`] ?? 0)">
                                </span>
                            </button>
                        @empty
                            <div class="px-4 py-3 text-xs text-slate-500 text-center">
                                Belum ada data produk. Tambahkan produk terlebih dahulu.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Info Stok Cabang --}}
                <div x-show="stokTersedia !== null" x-cloak
                    :class="stokTersedia > 0 ? 'bg-blue-50 border-blue-200 text-blue-800' : 'bg-rose-50 border-rose-200 text-rose-700'"
                    class="mb-3 px-3.5 py-2 rounded-xl border text-xs font-semibold flex items-center justify-between">
                    <span>Sisa Stok di Cabang</span>
                    <span class="font-extrabold tabular-nums" x-text="stokTersedia + ' unit'"></span>
                </div>

                {{-- Alasan / Kategori Keluar --}}
                <div class="mb-3">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Alasan / Kategori Keluar</label>
                    <select name="kategori" id="bk_kategori" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="">Pilih Alasan</option>
                        @foreach ($kategoriList as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Qty & Tanggal --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Jumlah Keluar</label>
                        <input type="number" name="qty" id="bk_qty" x-model="qty" min="1"
                            :max="stokTersedia !== null ? stokTersedia : null" required placeholder="0"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <p x-show="melebihiStok" x-cloak class="text-xs font-semibold text-rose-600 mb-3">
                    Jumlah keluar melebihi sisa stok di cabang.
                </p>

                {{-- Keterangan --}}
                <div class="mb-4">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Keterangan Detail (Opsional)</label>
                    <input type="text" name="keterangan" placeholder="Contoh: SN tergores tidak terbaca / dipakai modem konter"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm">
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeBkModal('create-bk-modal')"
                        class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold px-4 py-2.5 rounded-xl text-sm">
                        Batal
                    </button>
                    <button type="submit" id="btn-simpan-bk" :disabled="melebihiStok || stokTersedia === 0"
                        class="bg-rose-600 hover:bg-rose-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold px-5 py-2.5 rounded-xl text-sm flex items-center gap-2">
                        <svg id="spinner-bk" class="hidden animate-spin h-4 w-4 text-white"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span id="text-simpan-bk">Simpan Barang Keluar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openBkModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBkModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitBk(event) {
            const cabang = document.getElementById('bk_cabang_id').value;
            const voucherId = document.getElementById('bk_voucher_id').value;
            const kategori = document.getElementById('bk_kategori').value;
            const qty = document.getElementById('bk_qty').value;

            if (!cabang) {
                event.preventDefault();
                alert('Pilih cabang terlebih dahulu!');
                return false;
            }
            if (!voucherId) {
                event.preventDefault();
                alert('Pilih produk dari daftar terlebih dahulu!');
                return false;
            }
            if (!kategori) {
                event.preventDefault();
                alert('Pilih alasan/kategori barang keluar!');
                return false;
            }
            if (!qty || qty < 1) {
                event.preventDefault();
                alert('Jumlah keluar minimal 1!');
                return false;
            }

            const btn = document.getElementById('btn-simpan-bk');
            const spinner = document.getElementById('spinner-bk');
            const text = document.getElementById('text-simpan-bk');

            btn.disabled = true;
            spinner.classList.remove('hidden');
            text.textContent = 'Menyimpan...';

            return true;
        }
    </script>
@endsection