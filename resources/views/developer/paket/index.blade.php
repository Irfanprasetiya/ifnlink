@extends('layouts.app')

@section('title', 'Kelola Paket Langganan | Omzetly.id')

@section('container')
    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 min-h-screen">

        {{-- Header Page --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Kelola Paket Langganan
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Atur harga paket, harga coret promo, durasi aktif, batas penggunaan, serta akses menu agen.
                </p>
            </div>
            <button type="button" onclick="openPaketModal('modalTambahPaket')"
                class="inline-flex items-center justify-center gap-2 bg-[#1d62fb] hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm transition-all shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Paket</span>
            </button>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div
                class="flex items-center gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center gap-2.5 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl text-sm shadow-sm">
                <p class="font-bold mb-1">Periksa kembali input Anda:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Grid Kartu Paket --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($plans as $plan)
                @php
                    $subscriberCount = $tenantCounts[$plan->id] ?? 0;
                    $features = is_array($plan->fitur) ? $plan->fitur : [];
                    $allowedMenus = is_array($plan->allowed_menus) ? $plan->allowed_menus : null;
                @endphp
                <div
                    class="bg-white rounded-2xl border {{ $plan->is_active ? 'border-slate-200' : 'border-slate-200/80 opacity-85' }} shadow-sm p-6 flex flex-col justify-between hover:shadow-md transition-all">
                    <div>
                        {{-- Header Card --}}
                        <div class="flex items-start justify-between gap-3 mb-4">
                            <div>
                                <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">{{ $plan->nama_paket }}
                                </h3>
                                <p class="text-xs text-slate-400 font-medium mt-0.5">
                                    {{ $subscriberCount }} toko terdaftar · Masa aktif {{ $plan->durasi_hari ?? 30 }} hari
                                </p>
                            </div>
                            <span
                                class="text-[11px] font-bold px-3 py-1 rounded-full border shrink-0 {{ $plan->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                                {{ $plan->is_active ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </div>

                        {{-- Harga & Batasan --}}
                        <div class="mb-5 pb-4 border-b border-slate-100">
                            @if ($plan->harga_normal && (float) $plan->harga_normal > (float) $plan->harga)
                                <div class="text-xs font-semibold text-slate-400 line-through">
                                    Rp {{ number_format($plan->harga_normal, 0, ',', '.') }}
                                </div>
                            @endif

                            <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight tabular-nums">
                                @if ((float) $plan->harga === 0.0)
                                    Gratis
                                    <span class="text-xs font-medium text-slate-400">/ {{ $plan->durasi_hari ?? 14 }}
                                        hari</span>
                                @else
                                    Rp {{ number_format($plan->harga, 0, ',', '.') }}
                                    <span class="text-xs font-medium text-slate-400">/ {{ $plan->durasi_hari ?? 30 }}
                                        hari</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 mt-3 text-xs font-semibold text-slate-600">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 shrink-0"></span>
                                    <span>{{ $plan->max_user ? 'Maks. ' . $plan->max_user . ' user' : 'User unlimited' }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 shrink-0"></span>
                                    <span>{{ $plan->max_cabang ? 'Maks. ' . $plan->max_cabang . ' cabang' : 'Cabang unlimited' }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                    <span>{{ $plan->max_bank ? 'Maks. ' . $plan->max_bank . ' bank' : 'Bank unlimited' }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                    <span>{{ $plan->max_produk ? 'Maks. ' . $plan->max_produk . ' produk' : 'Produk unlimited' }}</span>
                                </div>
                                <div class="col-span-2 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                    <span>{{ $plan->max_transaksi_harian ? 'Maks. ' . $plan->max_transaksi_harian . ' transaksi/hari' : 'Transaksi harian unlimited' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Akses Menu --}}
                        <div class="mb-5">
                            <span class="text-[11px] uppercase tracking-wider font-bold text-slate-400 block mb-2">
                                Akses Menu Sistem
                            </span>
                            @if (is_null($allowedMenus))
                                <span
                                    class="inline-block text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-lg">
                                    Semua Menu Terbuka
                                </span>
                            @elseif (count($allowedMenus) > 0)
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($allowedMenus as $menuKey)
                                        <span
                                            class="text-[11px] font-semibold bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-lg">
                                            {{ $availableMenus[$menuKey] ?? $menuKey }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-xs text-slate-400 italic">Hanya menu dasar (menu Pro terkunci).</p>
                            @endif
                        </div>

                        {{-- Daftar Fitur --}}
                        <div class="mb-6">
                            <span class="text-[11px] uppercase tracking-wider font-bold text-slate-400 block mb-3">
                                Poin Fitur (Tampil di Pricing)
                            </span>
                            @if (count($features) > 0)
                                <ul class="space-y-2">
                                    @foreach ($features as $f)
                                        <li class="text-xs sm:text-sm text-slate-600 flex items-start gap-2.5 font-medium">
                                            <div
                                                class="w-4 h-4 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                            <span>{{ $f }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-xs text-slate-400 italic">Belum ada rincian fitur ditambahkan.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Tombol Aksi Bawah --}}
                    <div
                        class="grid grid-cols-3 gap-1.5 pt-3 border-t border-slate-100 mt-auto bg-slate-50/70 -mx-6 -mb-6 p-3.5 rounded-b-2xl">
                        <button type="button"
                            data-plan="{{ json_encode([
                                'id' => $plan->id,
                                'nama_paket' => $plan->nama_paket,
                                'harga' => $plan->harga,
                                'harga_normal' => $plan->harga_normal,
                                'durasi_hari' => $plan->durasi_hari ?? 30,
                                'max_user' => $plan->max_user,
                                'max_cabang' => $plan->max_cabang,
                                'max_bank' => $plan->max_bank,
                                'max_produk' => $plan->max_produk,
                                'max_transaksi_harian' => $plan->max_transaksi_harian,
                                'fitur' => $features,
                                'allowed_menus' => $allowedMenus,
                            ]) }}"
                            onclick="openEditModal(this)"
                            class="text-xs font-bold text-indigo-600 hover:bg-indigo-50 rounded-xl py-2 px-1 transition text-center">
                            Edit
                        </button>

                        <form action="{{ route('developer.paket.toggle', $plan->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="w-full text-xs font-bold text-slate-600 hover:bg-slate-200/70 rounded-xl py-2 px-1 transition text-center">
                                {{ $plan->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        @if ($subscriberCount > 0)
                            <button type="button" disabled
                                title="Paket masih digunakan oleh {{ $subscriberCount }} pelanggan"
                                class="w-full text-xs font-bold text-slate-300 cursor-not-allowed rounded-xl py-2 px-1 text-center">
                                Hapus
                            </button>
                        @else
                            <form action="{{ route('developer.paket.destroy', $plan->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus paket {{ addslashes($plan->nama_paket) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl py-2 px-1 transition text-center">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full bg-white rounded-2xl border border-slate-200 p-14 text-center text-slate-500 text-sm">
                    <p class="font-bold text-slate-800">Belum ada paket langganan</p>
                    <p class="text-xs text-slate-400 mt-1">
                        Klik tombol <span class="text-blue-600 font-bold">+ Tambah Paket</span> untuk membuat paket pertama.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- Modal Tambah Paket --}}
        <div id="modalTambahPaket" tabindex="-1" aria-hidden="true"
            class="paket-modal hidden fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="closePaketModal('modalTambahPaket')">
            </div>
            <div
                class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 sm:p-7 w-full max-w-lg my-auto max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-100">
                    <h3 class="text-base font-extrabold text-slate-900">Tambah Paket Baru</h3>
                    <button type="button" onclick="closePaketModal('modalTambahPaket')"
                        class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:text-rose-600 flex items-center justify-center font-bold transition">
                        &times;
                    </button>
                </div>

                <form action="{{ route('developer.paket.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Nama Paket
                        </label>
                        <input type="text" name="nama_paket" required placeholder="Contoh: Starter / Pro / Trial"
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Harga Aktif (Rp)
                            </label>
                            <input type="number" name="harga" required min="0" step="1000"
                                placeholder="Contoh: 25000"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Harga Coret <span class="text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <input type="number" name="harga_normal" min="0" step="1000"
                                placeholder="Contoh: 35000"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Durasi (Hari)
                            </label>
                            <input type="number" name="durasi_hari" required min="1" value="30"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. User
                            </label>
                            <input type="number" name="max_user" min="1" placeholder="Tak terbatas"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. Cabang
                            </label>
                            <input type="number" name="max_cabang" min="1" placeholder="Tak terbatas"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. Akun Bank
                            </label>
                            <input type="number" name="max_bank" min="1" placeholder="Tak terbatas"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. Produk POS
                            </label>
                            <input type="number" name="max_produk" min="1" placeholder="Tak terbatas"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. Trx / Hari
                            </label>
                            <input type="number" name="max_transaksi_harian" min="1" placeholder="Tak terbatas"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                    </div>

                    {{-- Akses Menu --}}
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-600">
                                Akses Menu Lanjutan (Pro)
                            </label>
                            <label class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 cursor-pointer">
                                <input type="checkbox" name="all_menus" value="1" checked
                                    onchange="toggleMenuCheckboxes('add', this.checked)"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>Semua Menu</span>
                            </label>
                        </div>
                        <div id="add_menus_list"
                            class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 opacity-50 pointer-events-none">
                            @foreach ($availableMenus as $key => $label)
                                <label
                                    class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="allowed_menus[]" value="{{ $key }}" checked
                                        class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Daftar Fitur <span class="text-slate-400 font-normal">(Satu fitur per baris)</span>
                        </label>
                        <textarea name="fitur" rows="3"
                            placeholder="Pencatatan transaksi tanpa batas&#10;Rekonsiliasi saldo kas &amp; bank&#10;Export laporan Excel &amp; PDF"
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl p-3.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closePaketModal('modalTambahPaket')"
                            class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-[#1d62fb] hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-sm transition-all">
                            Simpan Paket
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Paket --}}
        <div id="modalEditPaket" tabindex="-1" aria-hidden="true"
            class="paket-modal hidden fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="closePaketModal('modalEditPaket')"></div>
            <div
                class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 sm:p-7 w-full max-w-lg my-auto max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-100">
                    <h3 class="text-base font-extrabold text-slate-900">Edit Paket Langganan</h3>
                    <button type="button" onclick="closePaketModal('modalEditPaket')"
                        class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:text-rose-600 flex items-center justify-center font-bold transition">
                        &times;
                    </button>
                </div>

                <form id="formEditPaket" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Nama Paket
                        </label>
                        <input type="text" name="nama_paket" id="edit_nama_paket" required
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Harga Aktif (Rp)
                            </label>
                            <input type="number" name="harga" id="edit_harga" required min="0"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Harga Coret <span class="text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <input type="number" name="harga_normal" id="edit_harga_normal" min="0"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Durasi (Hari)
                            </label>
                            <input type="number" name="durasi_hari" id="edit_durasi_hari" required min="1"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. User
                            </label>
                            <input type="number" name="max_user" id="edit_max_user" min="1"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. Cabang
                            </label>
                            <input type="number" name="max_cabang" id="edit_max_cabang" min="1"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. Akun Bank
                            </label>
                            <input type="number" name="max_bank" id="edit_max_bank" min="1"
                                placeholder="Tak terbatas"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. Produk POS
                            </label>
                            <input type="number" name="max_produk" id="edit_max_produk" min="1"
                                placeholder="Tak terbatas"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Maks. Trx / Hari
                            </label>
                            <input type="number" name="max_transaksi_harian" id="edit_max_transaksi_harian"
                                min="1" placeholder="Tak terbatas"
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        </div>
                    </div>

                    {{-- Akses Menu --}}
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-600">
                                Akses Menu Lanjutan (Pro)
                            </label>
                            <label class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 cursor-pointer">
                                <input type="checkbox" name="all_menus" id="edit_all_menus" value="1"
                                    onchange="toggleMenuCheckboxes('edit', this.checked)"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>Semua Menu</span>
                            </label>
                        </div>
                        <div id="edit_menus_list" class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                            @foreach ($availableMenus as $key => $label)
                                <label
                                    class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="allowed_menus[]" value="{{ $key }}"
                                        class="edit-menu-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Daftar Fitur <span class="text-slate-400 font-normal">(Satu fitur per baris)</span>
                        </label>
                        <textarea name="fitur" id="edit_fitur" rows="3"
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl p-3.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closePaketModal('modalEditPaket')"
                            class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-[#1d62fb] hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-sm transition-all">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openPaketModal(id) {
            document.getElementById(id)?.classList.remove('hidden');
        }

        function closePaketModal(id) {
            document.getElementById(id)?.classList.add('hidden');
        }

        function toggleMenuCheckboxes(prefix, isAllChecked) {
            const container = document.getElementById(`${prefix}_menus_list`);
            if (!container) return;

            if (isAllChecked) {
                container.classList.add('opacity-50', 'pointer-events-none');
                container.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = true);
            } else {
                container.classList.remove('opacity-50', 'pointer-events-none');
            }
        }

        function openEditModal(button) {
            const plan = JSON.parse(button.dataset.plan);
            document.getElementById('formEditPaket').action = `{{ url('/developer/paket') }}/${plan.id}`;
            document.getElementById('edit_nama_paket').value = plan.nama_paket ?? '';
            document.getElementById('edit_harga').value = Math.round(plan.harga ?? 0);
            document.getElementById('edit_harga_normal').value = plan.harga_normal ? Math.round(plan.harga_normal) : '';
            document.getElementById('edit_durasi_hari').value = plan.durasi_hari ?? 30;
            document.getElementById('edit_max_user').value = plan.max_user ?? '';
            document.getElementById('edit_max_cabang').value = plan.max_cabang ?? '';
            document.getElementById('edit_max_bank').value = plan.max_bank ?? '';
            document.getElementById('edit_max_produk').value = plan.max_produk ?? '';
            document.getElementById('edit_max_transaksi_harian').value = plan.max_transaksi_harian ?? '';
            document.getElementById('edit_fitur').value = Array.isArray(plan.fitur) ? plan.fitur.join('\n') : '';

            const allMenusCheckbox = document.getElementById('edit_all_menus');
            const menuCheckboxes = document.querySelectorAll('.edit-menu-checkbox');

            if (plan.allowed_menus === null) {
                allMenusCheckbox.checked = true;
                toggleMenuCheckboxes('edit', true);
            } else {
                allMenusCheckbox.checked = false;
                toggleMenuCheckboxes('edit', false);
                menuCheckboxes.forEach(cb => {
                    cb.checked = Array.isArray(plan.allowed_menus) && plan.allowed_menus.includes(cb.value);
                });
            }

            openPaketModal('modalEditPaket');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.paket-modal').forEach(modal => modal.classList.add('hidden'));
            }
        });
    </script>
@endsection
