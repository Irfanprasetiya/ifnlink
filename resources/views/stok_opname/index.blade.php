@extends('layouts.app')

@section('title', 'Stok Opname')

@section('container')
    <div class="w-full max-w-full overflow-x-hidden space-y-4 sm:space-y-5 pb-20 mt-3 sm:mt-5">

        {{-- Header --}}
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                <div class="flex items-start sm:items-center gap-3">
                    <div>
                        <h1 class="text-base sm:text-xl font-extrabold text-slate-950 tracking-tight">
                            Stok Opname
                        </h1>
                        <p class="hidden sm:block text-xs sm:text-sm text-slate-500 mt-0.5 font-medium">
                            Kertas kerja, hitung fisik, dan penyesuaian stok per cabang.
                        </p>
                    </div>
                </div>

                <a href="{{ route('data_master.stok_opname.create') }}"
                    class="touch-manipulation w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold px-4 sm:px-5 py-2.5 rounded-xl text-sm shadow-sm transition-colors shrink-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Buat Sesi Opname</span>
                </a>
            </div>
        </div>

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

        {{-- Filter --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3.5 items-end">
                <div>
                    <label for="cabang_id" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Cabang
                    </label>
                    <select id="cabang_id" name="cabang_id"
                        class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-semibold focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                        <option value="semua">Semua Cabang</option>
                        @foreach ($cabangs ?? [] as $cabang)
                            <option value="{{ $cabang->id }}"
                                {{ (string) request('cabang_id') === (string) $cabang->id ? 'selected' : '' }}>
                                {{ $cabang->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Status Dokumen
                    </label>
                    <select id="status" name="status"
                        class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-semibold focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft Hitung</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disahkan</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit"
                        class="touch-manipulation flex-1 sm:flex-initial inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm transition-colors">
                        Terapkan Filter
                    </button>
                    @if ((request()->filled('cabang_id') && request('cabang_id') !== 'semua') || request()->filled('status'))
                        <a href="{{ route('data_master.stok_opname.index') }}"
                            class="touch-manipulation inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Daftar Sesi --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 bg-slate-50/60 flex items-center justify-between">
                <h2 class="text-sm sm:text-base font-bold text-slate-900">Riwayat Sesi</h2>
                <span class="text-xs font-bold text-slate-600 tabular-nums">
                    {{ $opnames->total() }} Dokumen
                </span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5 text-center w-12">No</th>
                            <th class="px-5 py-3.5">Kode</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Cabang</th>
                            <th class="px-5 py-3.5 text-center">Item / Selisih</th>
                            <th class="px-5 py-3.5 text-right">Nilai Selisih</th>
                            <th class="px-5 py-3.5 text-center">Status</th>
                            <th class="px-5 py-3.5">Petugas</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 text-sm">
                        @forelse($opnames as $index => $opname)
                            @php
                                $nilaiSelisih = (int) ($opname->total_nilai_selisih ?? 0);
                                $selisihLabel =
                                    $nilaiSelisih === 0
                                        ? 'Rp 0'
                                        : ($nilaiSelisih > 0
                                            ? '+Rp ' . number_format($nilaiSelisih, 0, ',', '.')
                                            : '-Rp ' . number_format(abs($nilaiSelisih), 0, ',', '.'));
                                $selisihClass =
                                    $nilaiSelisih < 0
                                        ? 'text-red-600'
                                        : ($nilaiSelisih > 0
                                            ? 'text-emerald-700'
                                            : 'text-slate-500');
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-3.5 text-center text-slate-500 font-semibold tabular-nums">
                                    {{ ($opnames->firstItem() ?? 1) + $index }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="font-mono text-xs font-bold text-slate-900 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200">
                                        {{ $opname->kode_opname }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-800 font-medium tabular-nums">
                                    {{ $opname->tanggal_opname ? $opname->tanggal_opname->locale('id')->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-3.5 font-bold text-slate-950">
                                    {{ $opname->cabang->nama_cabang ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-center tabular-nums">
                                    <span class="font-bold text-slate-950">{{ $opname->details_count ?? 0 }}</span>
                                    <span class="text-xs text-slate-500">item</span>
                                    @if (($opname->selisih_count ?? 0) > 0)
                                        <span
                                            class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                            {{ $opname->selisih_count }} selisih
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold tabular-nums text-xs {{ $selisihClass }}">
                                    {{ $selisihLabel }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    @if ($opname->status === 'approved')
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Disahkan
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                            Draft Hitung
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 font-medium">
                                    {{ $opname->user->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if ($opname->status === 'draft')
                                            <a href="{{ route('data_master.stok_opname.kertas_kerja', $opname->kode_opname) }}"
                                                target="_blank"
                                                class="inline-flex items-center px-3 py-1.5 bg-white border border-slate-300 text-slate-800 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors">
                                                Cetak KKSO
                                            </a>
                                            <a href="{{ route('data_master.stok_opname.edit', $opname->kode_opname) }}"
                                                class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700 transition-colors">
                                                Input Fisik
                                            </a>
                                        @else
                                            <a href="{{ route('data_master.stok_opname.pdf', $opname->kode_opname) }}"
                                                class="inline-flex items-center px-3 py-1.5 bg-white border border-slate-300 text-slate-800 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors">
                                                PDF
                                            </a>
                                            <a href="{{ route('data_master.stok_opname.show', $opname->kode_opname) }}"
                                                class="inline-flex items-center px-3 py-1.5 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition-colors">
                                                Detail
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-12 text-center text-slate-500 text-sm font-medium">
                                    Belum ada sesi stok opname. Klik <strong>Buat Sesi Opname</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block lg:hidden p-3.5 space-y-3 bg-slate-50/50">
                @forelse($opnames as $opname)
                    @php
                        $nilaiSelisih = (int) ($opname->total_nilai_selisih ?? 0);
                        $selisihLabel =
                            $nilaiSelisih > 0
                                ? '+Rp ' . number_format($nilaiSelisih, 0, ',', '.')
                                : '-Rp ' . number_format(abs($nilaiSelisih), 0, ',', '.');
                        $selisihClass = $nilaiSelisih < 0 ? 'text-red-600' : 'text-emerald-700';
                    @endphp
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm space-y-3">
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-200/80">
                            <span
                                class="font-mono text-xs font-bold text-slate-900 bg-slate-100 px-2.5 py-0.5 rounded-lg border border-slate-200">
                                {{ $opname->kode_opname }}
                            </span>
                            @if ($opname->status === 'approved')
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Disahkan
                                </span>
                            @else
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                    Draft Hitung
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-950 text-sm">{{ $opname->cabang->nama_cabang ?? '-' }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $opname->tanggal_opname ? $opname->tanggal_opname->locale('id')->translatedFormat('d M Y') : '-' }}
                                &bull; {{ $opname->user->name ?? '-' }}
                            </p>
                            <p class="text-xs font-bold text-slate-800 mt-1.5 tabular-nums">
                                {{ $opname->details_count ?? 0 }} Produk
                                @if (($opname->selisih_count ?? 0) > 0)
                                    <span class="text-red-600 ml-1">({{ $opname->selisih_count }} selisih)</span>
                                @endif
                            </p>
                            @if ($nilaiSelisih !== 0)
                                <p class="text-xs font-bold mt-0.5 tabular-nums {{ $selisihClass }}">
                                    Selisih: {{ $selisihLabel }}
                                </p>
                            @endif
                        </div>

                        <div class="pt-2.5 border-t border-slate-200/80 flex items-center gap-2">
                            @if ($opname->status === 'draft')
                                <a href="{{ route('data_master.stok_opname.kertas_kerja', $opname->kode_opname) }}"
                                    target="_blank"
                                    class="touch-manipulation flex-1 text-center px-3 py-2 bg-white border border-slate-300 text-slate-800 rounded-xl text-xs font-bold">
                                    Cetak KKSO
                                </a>
                                <a href="{{ route('data_master.stok_opname.edit', $opname->kode_opname) }}"
                                    class="touch-manipulation flex-1 text-center px-3 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold">
                                    Input Fisik
                                </a>
                            @else
                                <a href="{{ route('data_master.stok_opname.pdf', $opname->kode_opname) }}"
                                    class="touch-manipulation px-3.5 py-2 bg-white border border-slate-300 text-slate-800 rounded-xl text-xs font-bold">
                                    PDF
                                </a>
                                <a href="{{ route('data_master.stok_opname.show', $opname->kode_opname) }}"
                                    class="touch-manipulation flex-1 text-center px-3 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold">
                                    Detail
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-xs font-medium text-slate-500">
                        Belum ada data stok opname.
                    </div>
                @endforelse
            </div>

            @if ($opnames->hasPages())
                <div class="px-4 sm:px-5 py-3.5 border-t border-slate-200 bg-white">
                    {{ $opnames->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
