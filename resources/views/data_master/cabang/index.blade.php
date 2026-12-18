@extends('layouts.app')

@section('title', 'Daftar Cabang')

@section('container')
    @php
        $tenant = Auth::user()->tenant;
        $listCabang = $cabangs ?? collect();

        $limitCabang = $tenant?->getLimitCabang();
        $isUnlimited = is_null($limitCabang);
        $currentCabang = $tenant ? $tenant->cabang()->where('nama_cabang', '!=', 'Gudang')->count() : 0;
        $sisaCabang = $isUnlimited ? null : max(0, $limitCabang - $currentCabang);
        $canAddCabang = $tenant ? $tenant->canAddCabang() : true;
        $namaPaket = $tenant?->plan?->nama_paket ?? 'Paket Anda';
        $isSuperAdmin = Auth::user()->role === 'super_admin';
    @endphp

    <div class="w-full max-w-full overflow-x-hidden space-y-4 sm:space-y-5 pb-20 mt-3 sm:mt-5">

        @if (!$canAddCabang)
            <div
                class="bg-red-50 border border-red-300 text-red-900 px-4 py-3.5 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start sm:items-center gap-3">
                    <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5 sm:mt-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <p class="text-xs sm:text-sm font-medium leading-relaxed">
                        Kuota cabang paket <strong>{{ $namaPaket }}</strong> sudah penuh
                        (<strong>{{ $currentCabang }}/{{ $limitCabang }}</strong> cabang).
                    </p>
                </div>
                <a href="{{ route('upgrade') }}"
                    class="touch-manipulation inline-flex items-center justify-center w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shrink-0">
                    Upgrade Paket
                </a>
            </div>
        @endif

        @if (session('success'))
            <div id="alert-success"
                class="flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3.5 rounded-2xl">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-xs sm:text-sm font-semibold">{{ session('success') }}</span>
                </div>
                <button type="button"
                    class="text-emerald-700 hover:text-emerald-950 font-bold px-1.5 py-0.5 text-lg leading-none"
                    data-dismiss-target="#alert-success" aria-label="Tutup">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div id="alert-error"
                class="flex items-center justify-between gap-3 bg-red-50 border border-red-300 text-red-900 px-4 py-3.5 rounded-2xl">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-xs sm:text-sm font-semibold">{{ session('error') }}</span>
                </div>
                <button type="button" class="text-red-700 hover:text-red-950 font-bold px-1.5 py-0.5 text-lg leading-none"
                    data-dismiss-target="#alert-error" aria-label="Tutup">&times;</button>
            </div>
        @endif

        {{-- Header & Tombol Tambah --}}
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                <div class="flex items-start sm:items-center gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-base sm:text-xl font-extrabold text-slate-950 tracking-tight">
                                Daftar Cabang
                            </h1>

                            @if ($isUnlimited)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 tabular-nums">
                                    {{ $currentCabang }} Cabang · Unlimited
                                </span>
                            @elseif ($sisaCabang > 0)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 tabular-nums">
                                    {{ $currentCabang }}/{{ $limitCabang }} Cabang · Sisa {{ $sisaCabang }}
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200 tabular-nums">
                                    {{ $currentCabang }}/{{ $limitCabang }} Cabang · Penuh
                                </span>
                            @endif
                        </div>
                        <p class="hidden sm:block text-xs sm:text-sm text-slate-500 mt-0.5 font-medium">
                            Kelola lokasi cabang operasional (Gudang bawaan tidak mengurangi kuota).
                        </p>
                    </div>
                </div>

                <div class="shrink-0">
                    @if ($canAddCabang)
                        <button data-modal-target="crud-modal" data-modal-toggle="crud-modal" type="button"
                            class="touch-manipulation w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold px-4 sm:px-5 py-2.5 rounded-xl text-sm shadow-sm transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Tambah Cabang</span>
                        </button>
                    @else
                        <a href="{{ route('upgrade') }}"
                            class="touch-manipulation w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold px-4 sm:px-5 py-2.5 rounded-xl text-sm shadow-sm transition-colors">
                            <span>Upgrade Paket</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if ($errors->any() && old('_method') !== 'PUT')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const modal = document.getElementById('crud-modal');
                    if (modal) {
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                    }
                });
            </script>
        @endif

        {{-- Tabel Cabang --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 bg-slate-50/60 flex items-center justify-between">
                <h2 class="text-sm sm:text-base font-bold text-slate-900">Lokasi Cabang</h2>
                @if (!$isUnlimited)
                    <span class="text-xs font-bold text-slate-600 tabular-nums">
                        Sisa {{ $sisaCabang }} Slot
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 sm:px-5 py-3.5 text-center w-12 hidden sm:table-cell">No</th>
                            <th class="px-4 sm:px-5 py-3.5">Nama Cabang</th>
                            <th class="px-4 sm:px-5 py-3.5 hidden md:table-cell">Alamat</th>
                            <th class="px-4 sm:px-5 py-3.5 hidden lg:table-cell">Keterangan</th>
                            <th class="px-4 sm:px-5 py-3.5 text-center w-24 sm:w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 text-xs sm:text-sm">
                        @forelse ($listCabang as $cabang)
                            @php $isGudang = strtolower((string) $cabang->nama_cabang) === 'gudang'; @endphp

                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td
                                    class="px-4 sm:px-5 py-3.5 text-center hidden sm:table-cell font-semibold text-slate-500 tabular-nums">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-4 sm:px-5 py-3.5">
                                    <div class="font-bold {{ $isGudang ? 'text-amber-700' : 'text-slate-950' }}">
                                        {{ $cabang->nama_cabang }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 md:hidden truncate max-w-[200px]">
                                        {{ $cabang->alamat_cabang ?: 'Alamat belum diisi' }}
                                    </div>
                                </td>

                                <td class="px-4 sm:px-5 py-3.5 text-slate-700 hidden md:table-cell truncate max-w-[260px]">
                                    {{ $cabang->alamat_cabang ?: '-' }}
                                </td>

                                <td class="px-4 sm:px-5 py-3.5 text-slate-600 hidden lg:table-cell truncate max-w-[220px]">
                                    {{ $cabang->keterangan ?: '-' }}
                                </td>

                                <td class="px-4 sm:px-5 py-3.5">
                                    <div class="flex items-center justify-center gap-1.5 sm:gap-2">
                                        @if ($isGudang)
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                Pusat
                                            </span>
                                        @elseif ($isSuperAdmin)
                                            <span class="text-xs font-medium text-slate-400">Bawaan</span>
                                        @else
                                            <button type="button" data-modal-target="edit-modal-{{ $cabang->id }}"
                                                data-modal-toggle="edit-modal-{{ $cabang->id }}" title="Edit Cabang"
                                                class="touch-manipulation w-8 h-8 flex items-center justify-center bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 rounded-xl transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2 2 0 112.828 2.828L11.828 13.828a2 2 0 01-1.414.586H9v-2z" />
                                                </svg>
                                            </button>

                                            <form action="{{ route('cabang.destroy', $cabang->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin hapus cabang {{ $cabang->nama_cabang }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus Cabang"
                                                    class="touch-manipulation w-8 h-8 flex items-center justify-center bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 rounded-xl transition-colors">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a2 2 0 012 2v0a2 2 0 01-2 2H7a2 2 0 01-2-2v0a2 2 0 012-2h10z" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="text-center py-12 text-slate-500 text-xs sm:text-sm font-medium">
                                    Belum ada data cabang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Edit per Cabang --}}
    @foreach ($listCabang as $cabang)
        @if (strtolower((string) $cabang->nama_cabang) !== 'gudang' && !$isSuperAdmin)
            <div id="edit-modal-{{ $cabang->id }}" tabindex="-1" aria-hidden="true"
                class="hidden overflow-y-auto fixed inset-0 z-[100] items-center justify-center bg-slate-900/60 p-4">
                <div
                    class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden my-auto">
                    <div class="px-5 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50/60">
                        <h3 class="text-base font-extrabold text-slate-950">Edit Cabang</h3>
                        <button type="button" data-modal-toggle="edit-modal-{{ $cabang->id }}"
                            class="w-8 h-8 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors text-lg leading-none">&times;</button>
                    </div>

                    <form method="POST" action="{{ route('cabang.update', $cabang->id) }}"
                        class="modal-submit-form p-4 sm:p-6 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                Nama Cabang <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="nama_cabang" value="{{ $cabang->nama_cabang }}" required
                                class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                Alamat <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="alamat_cabang" value="{{ $cabang->alamat_cabang }}" required
                                class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                Keterangan <span class="text-slate-400 font-normal">(opsional)</span>
                            </label>
                            <input type="text" name="keterangan" value="{{ $cabang->keterangan }}"
                                class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex flex-col-reverse sm:flex-row justify-end gap-2.5">
                            <button type="button" data-modal-toggle="edit-modal-{{ $cabang->id }}"
                                class="touch-manipulation w-full sm:w-auto px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors text-center">
                                Batal
                            </button>
                            <button type="submit"
                                class="touch-manipulation w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-sm shadow-sm transition-colors text-center">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endforeach

    {{-- Modal Tambah Cabang --}}
    <div id="crud-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto fixed inset-0 z-[100] items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden my-auto">
            <div class="px-5 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50/60">
                <div>
                    <h3 class="text-base font-extrabold text-slate-950">Tambah Cabang</h3>
                    @if (!$isUnlimited)
                        <p class="text-xs font-medium text-slate-500 mt-0.5">
                            Sisa kuota: <span class="text-blue-600 font-bold">{{ $sisaCabang }}</span> dari
                            {{ $limitCabang }} cabang
                        </p>
                    @endif
                </div>
                <button type="button" data-modal-toggle="crud-modal"
                    class="w-8 h-8 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors text-lg leading-none">&times;</button>
            </div>

            <form method="POST" action="{{ route('data_master.cabang.store') }}"
                class="modal-submit-form p-4 sm:p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-slate-900 mb-1.5">
                        Nama Cabang <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="nama_cabang" value="{{ old('nama_cabang') }}" required
                        placeholder="Contoh: Cabang Sudimampir"
                        class="w-full bg-white border {{ $errors->has('nama_cabang') ? 'border-red-400' : 'border-slate-300' }} rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium placeholder:text-slate-400 placeholder:font-normal focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                    <x-input-error :messages="$errors->get('nama_cabang')" class="mt-1.5 text-xs font-medium text-red-600" />
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-900 mb-1.5">
                        Alamat <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="alamat_cabang" value="{{ old('alamat_cabang') }}" required
                        placeholder="Alamat lengkap cabang"
                        class="w-full bg-white border {{ $errors->has('alamat_cabang') ? 'border-red-400' : 'border-slate-300' }} rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium placeholder:text-slate-400 placeholder:font-normal focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                    <x-input-error :messages="$errors->get('alamat_cabang')" class="mt-1.5 text-xs font-medium text-red-600" />
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-900 mb-1.5">
                        Keterangan <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                        placeholder="Catatan operasional"
                        class="w-full bg-white border {{ $errors->has('keterangan') ? 'border-red-400' : 'border-slate-300' }} rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium placeholder:text-slate-400 placeholder:font-normal focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                    <x-input-error :messages="$errors->get('keterangan')" class="mt-1.5 text-xs font-medium text-red-600" />
                </div>

                <div class="pt-3 border-t border-slate-200 flex flex-col-reverse sm:flex-row justify-end gap-2.5">
                    <button type="button" data-modal-toggle="crud-modal"
                        class="touch-manipulation w-full sm:w-auto px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors text-center">
                        Batal
                    </button>
                    <button type="submit"
                        class="touch-manipulation w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl text-sm shadow-sm transition-colors text-center">
                        Simpan Cabang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.querySelectorAll('.modal-submit-form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                const btn = this.querySelector('button[type="submit"]');
                if (!btn) return;
                if (btn.dataset.submitting === 'true') {
                    e.preventDefault();
                    return;
                }
                btn.dataset.submitting = 'true';
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
                btn.textContent = 'Memproses...';
            });
        });
    </script>
@endsection
