@extends('layouts.app')

@section('title', 'Mutasi Stok Antar Cabang')

@section('container')
    <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 pb-32 relative mt-4 sm:mt-7">

        {{-- HEADER & FILTER --}}
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-slate-200/80 p-4 sm:p-6 space-y-4">

            {{-- Baris 1: Judul & Tombol Tambah --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-800">Mutasi Stok Antar Cabang</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Transfer dan distribusi stok produk antar cabang konter secara real-time
                    </p>
                </div>

                <button type="button" onclick="openMutasiModal('create-mutasi-modal')"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap shrink-0 shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span>Buat Mutasi Stok</span>
                </button>
            </div>

            {{-- Baris 2: Filter --}}
            <form method="GET"
                class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center gap-2.5">
                <div class="w-full lg:w-48">
                    <select name="cabang_asal_id"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        <option value="">Semua Cabang Asal</option>
                        @foreach ($cabangs as $cabang)
                            <option value="{{ $cabang->id }}"
                                {{ request('cabang_asal_id') == $cabang->id ? 'selected' : '' }}>
                                Dari: {{ $cabang->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full lg:w-48">
                    <select name="cabang_tujuan_id"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        <option value="">Semua Cabang Tujuan</option>
                        @foreach ($cabangs as $cabang)
                            <option value="{{ $cabang->id }}"
                                {{ request('cabang_tujuan_id') == $cabang->id ? 'selected' : '' }}>
                                Ke: {{ $cabang->nama_cabang }}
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
                    <a href="{{ route('mutasi_stok.index') }}"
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

        {{-- TABEL MUTASI STOK (TANPA SCROLL SAMPING) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead
                    class="bg-slate-50 border-b border-slate-200 text-[11px] sm:text-xs font-bold uppercase text-slate-500">
                    <tr>
                        <th class="hidden md:table-cell px-4 py-3.5 text-center w-12">No</th>
                        <th class="hidden lg:table-cell px-4 py-3.5">Kode Mutasi</th>
                        <th class="hidden sm:table-cell px-4 py-3.5">Tanggal</th>
                        <th class="px-3.5 sm:px-4 py-3.5">Produk</th>
                        <th class="px-2 sm:px-4 py-3.5">Jalur Mutasi</th>
                        <th class="px-2 sm:px-4 py-3.5 text-center">Qty</th>
                        <th class="hidden xl:table-cell px-4 py-3.5">Keterangan</th>
                        <th class="px-3 sm:px-4 py-3.5 text-center w-14">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse ($mutasiStoks as $item)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="hidden md:table-cell px-4 py-3.5 text-center text-slate-500 tabular-nums align-top">
                                {{ $loop->iteration }}
                            </td>
                            <td
                                class="hidden lg:table-cell px-4 py-3.5 font-mono text-xs font-bold text-slate-700 align-top">
                                {{ $item->kode_mutasi }}
                            </td>
                            <td class="hidden sm:table-cell px-4 py-3.5 text-slate-500 tabular-nums align-top">
                                {{ $item->tanggal->format('d/m/Y') }}
                            </td>
                            <td class="px-3.5 sm:px-4 py-3 sm:py-3.5 align-top">
                                <p class="font-bold text-slate-800 leading-snug">
                                    {{ $item->voucher->nama_produk ?? '-' }}
                                </p>
                                {{-- Info tambahan yang disembunyikan di layar kecil --}}
                                <p class="lg:hidden font-mono text-[10px] font-semibold text-slate-500 mt-0.5">
                                    {{ $item->kode_mutasi }}<span class="sm:hidden"> &bull;
                                        {{ $item->tanggal->format('d/m/Y') }}</span>
                                </p>
                                @if ($item->keterangan)
                                    <p class="xl:hidden text-[11px] text-slate-500 mt-0.5 line-clamp-1">
                                        {{ $item->keterangan }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-2 sm:px-4 py-3 sm:py-3.5 align-top">
                                <div
                                    class="flex flex-col sm:inline-flex sm:flex-row sm:items-center gap-1 sm:gap-2 text-[11px] sm:text-xs font-semibold">
                                    <span
                                        class="px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-md sm:rounded-lg bg-rose-50 text-rose-700 border border-rose-100 leading-tight">
                                        {{ $item->cabangAsal->nama_cabang ?? '-' }}
                                    </span>
                                    <svg class="hidden sm:block w-3.5 h-3.5 text-slate-400 shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                    <span
                                        class="px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-md sm:rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 leading-tight">
                                        {{ $item->cabangTujuan->nama_cabang ?? '-' }}
                                    </span>
                                </div>
                            </td>
                            <td
                                class="px-2 sm:px-4 py-3 sm:py-3.5 text-center font-extrabold text-blue-600 tabular-nums align-top">
                                {{ $item->qty }}
                            </td>
                            <td class="hidden xl:table-cell px-4 py-3.5 text-slate-500 text-xs max-w-xs truncate align-top"
                                title="{{ $item->keterangan }}">
                                {{ $item->keterangan ?: '-' }}
                            </td>
                            <td class="px-3 sm:px-4 py-3 sm:py-3.5 text-center align-top">
                                <form action="{{ route('mutasi_stok.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Batalkan mutasi {{ $item->kode_mutasi }}? Stok akan dikembalikan ke cabang asal.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center justify-center p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition"
                                        title="Batalkan Mutasi">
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
                            <td colspan="8" class="px-4 py-16 text-center text-sm text-slate-500">
                                Belum ada data mutasi stok pada tanggal ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL BUAT MUTASI STOK --}}
    <div id="create-mutasi-modal" onclick="if (event.target === this) closeMutasiModal('create-mutasi-modal')"
        class="hidden fixed inset-0 z-50 bg-black/50 items-center justify-center p-4" x-data="{
            openProduk: false,
            searchProduk: '',
            voucherId: '',
            cabangAsalId: '',
            cabangTujuanId: '',
            qty: '',
            stokMap: @js($stokMap),
            get stokTersedia() {
                if (!this.cabangAsalId || !this.voucherId) return null;
                return this.stokMap[`${this.cabangAsalId}_${this.voucherId}`] ?? 0;
            },
            get melebihiStok() {
                return this.stokTersedia !== null && Number(this.qty) > this.stokTersedia;
            }
        }">
        <div class="bg-white rounded-2xl shadow-xl p-5 sm:p-6 w-full max-w-md max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-800">Buat Mutasi Stok</h3>
                <button type="button" onclick="closeMutasiModal('create-mutasi-modal')"
                    class="text-slate-400 hover:text-slate-600 p-1 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('mutasi_stok.store') }}" id="form-mutasi"
                onsubmit="return submitMutasi(event)" class="space-y-3.5">
                @csrf

                {{-- Cabang Asal & Tujuan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Cabang Asal</label>
                        <select name="cabang_asal_id" id="mutasi_cabang_asal" x-model="cabangAsalId"
                            @change="if (cabangTujuanId === cabangAsalId) cabangTujuanId = ''" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            <option value="">Pilih Asal</option>
                            @foreach ($cabangs as $cabang)
                                <option value="{{ $cabang->id }}">{{ $cabang->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Cabang Tujuan</label>
                        <select name="cabang_tujuan_id" id="mutasi_cabang_tujuan" x-model="cabangTujuanId" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            <option value="">Pilih Tujuan</option>
                            @foreach ($cabangs as $cabang)
                                <option value="{{ $cabang->id }}" :disabled="cabangAsalId == '{{ $cabang->id }}'">
                                    {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Pilih Produk --}}
                <div class="relative" @click.outside="openProduk = false">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Produk</label>
                    <div class="relative">
                        <input type="text" x-model="searchProduk" @focus="openProduk = true"
                            @input="openProduk = true; voucherId = ''" placeholder="Ketik atau pilih nama produk..."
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

                    <input type="hidden" name="voucher_id" id="mutasi_voucher_id" :value="voucherId" required>

                    <div x-show="openProduk" x-cloak
                        class="absolute z-20 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg max-h-44 overflow-y-auto">
                        @forelse ($vouchers as $voucher)
                            <button type="button" data-id="{{ $voucher->id }}"
                                data-name="{{ $voucher->nama_produk }}"
                                @click="searchProduk = $el.dataset.name; voucherId = $el.dataset.id; openProduk = false"
                                x-show="searchProduk === '' || $el.dataset.name.toLowerCase().includes(searchProduk.toLowerCase())"
                                class="w-full text-left px-4 py-2.5 hover:bg-blue-50/60 text-sm border-b border-slate-100 last:border-0 flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-800">{{ $voucher->nama_produk }}</span>
                                <span x-show="cabangAsalId !== ''"
                                    class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-600 tabular-nums shrink-0"
                                    x-text="'Stok: ' + (stokMap[`${cabangAsalId}_{{ $voucher->id }}`] ?? 0)">
                                </span>
                            </button>
                        @empty
                            <div class="px-4 py-3 text-xs text-slate-500 text-center">
                                Belum ada data produk. Tambahkan produk terlebih dahulu.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Info Stok Cabang Asal --}}
                <div x-show="stokTersedia !== null" x-cloak
                    :class="stokTersedia > 0 ? 'bg-blue-50 border-blue-200 text-blue-800' :
                        'bg-rose-50 border-rose-200 text-rose-700'"
                    class="px-3.5 py-2 rounded-xl border text-xs font-semibold flex items-center justify-between">
                    <span>Sisa Stok di Cabang Asal</span>
                    <span class="font-extrabold tabular-nums" x-text="stokTersedia + ' unit'"></span>
                </div>

                {{-- Qty & Tanggal --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Jumlah Mutasi</label>
                        <input type="number" name="qty" id="mutasi_qty" x-model="qty" min="1"
                            :max="stokTersedia !== null ? stokTersedia : null" required placeholder="0"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    </div>
                </div>

                <p x-show="melebihiStok" x-cloak class="text-xs font-semibold text-rose-600">
                    Jumlah mutasi melebihi sisa stok di cabang asal.
                </p>

                {{-- Keterangan --}}
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Keterangan (Opsional)</label>
                    <input type="text" name="keterangan" placeholder="Contoh: Permintaan stok cabang timur"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" onclick="closeMutasiModal('create-mutasi-modal')"
                        class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold px-4 py-2.5 rounded-xl text-sm transition">
                        Batal
                    </button>
                    <button type="submit" id="btn-simpan-mutasi" :disabled="melebihiStok || stokTersedia === 0"
                        class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold px-5 py-2.5 rounded-xl text-sm flex items-center gap-2 transition">
                        <svg id="spinner-mutasi" class="hidden animate-spin h-4 w-4 text-white"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
                            </path>
                        </svg>
                        <span id="text-simpan-mutasi">Proses Mutasi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openMutasiModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeMutasiModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitMutasi(event) {
            const asal = document.getElementById('mutasi_cabang_asal').value;
            const tujuan = document.getElementById('mutasi_cabang_tujuan').value;
            const voucherId = document.getElementById('mutasi_voucher_id').value;
            const qty = document.getElementById('mutasi_qty').value;

            if (!asal || !tujuan) {
                event.preventDefault();
                alert('Pilih cabang asal dan cabang tujuan!');
                return false;
            }
            if (asal === tujuan) {
                event.preventDefault();
                alert('Cabang tujuan tidak boleh sama dengan cabang asal!');
                return false;
            }
            if (!voucherId) {
                event.preventDefault();
                alert('Pilih produk dari daftar terlebih dahulu!');
                return false;
            }
            if (!qty || qty < 1) {
                event.preventDefault();
                alert('Jumlah mutasi minimal 1!');
                return false;
            }

            const btn = document.getElementById('btn-simpan-mutasi');
            const spinner = document.getElementById('spinner-mutasi');
            const text = document.getElementById('text-simpan-mutasi');

            btn.disabled = true;
            spinner.classList.remove('hidden');
            text.textContent = 'Memproses...';

            return true;
        }
    </script>
@endsection
