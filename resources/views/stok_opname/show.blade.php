@extends('layouts.app')

@section('title', 'Detail Stok Opname - ' . $opname->kode_opname)

@section('container')
    @php
        $totalItem = $opname->details->count();
        $itemKlop = $opname->details->where('selisih', 0)->count();
        $itemPlus = $opname->details->where('selisih', '>', 0)->count();
        $itemMinus = $opname->details->where('selisih', '<', 0)->count();
        $totalKerugian = $opname->details->where('nilai_selisih', '<', 0)->sum('nilai_selisih');
        $totalSurplus = $opname->details->where('nilai_selisih', '>', 0)->sum('nilai_selisih');
        $netNilaiSelisih = $opname->details->sum('nilai_selisih');
    @endphp

    <div class="max-w-7xl mx-auto space-y-5 pb-24 mt-4 sm:mt-6">

        <div
            class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-extrabold bg-slate-900 text-white px-2.5 py-1 rounded-md">
                        {{ $opname->kode_opname }}
                    </span>
                    <span
                        class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disahkan (Final)
                    </span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">
                    Hasil Stok Opname — {{ $opname->cabang->nama_cabang ?? '-' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Tanggal: <strong
                        class="text-slate-800">{{ $opname->tanggal_opname->locale('id')->translatedFormat('d F Y') }}</strong>
                    &bull; Dihitung: <strong class="text-slate-800">{{ $opname->user->name ?? '-' }}</strong>
                    &bull; Disahkan: <strong class="text-slate-800">{{ $opname->approver->name ?? '-' }}</strong>
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('data_master.stok_opname.pdf', $opname->kode_opname) }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold shadow-sm">
                    Cetak Berita Acara (PDF)
                </a>
                <a href="{{ route('data_master.stok_opname.index') }}"
                    class="inline-flex items-center px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-700 hover:bg-slate-50">
                    Kembali
                </a>
            </div>
        </div>

        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3.5 rounded-xl text-xs sm:text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        {{-- Ringkasan Qty & Nilai Rupiah --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Total Produk</p>
                <p class="text-xl font-black text-slate-950 tabular-nums mt-1">{{ $totalItem }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Sesuai (Klop)</p>
                <p class="text-xl font-black text-emerald-600 tabular-nums mt-1">{{ $itemKlop }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Selisih Lebih (+)</p>
                <p class="text-xl font-black text-slate-950 tabular-nums mt-1">{{ $itemPlus }}</p>
                @if ($totalSurplus > 0)
                    <p class="text-[11px] font-bold text-emerald-600 tabular-nums mt-0.5">
                        +Rp {{ number_format($totalSurplus, 0, ',', '.') }}
                    </p>
                @endif
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Selisih Kurang (-)</p>
                <p class="text-xl font-black {{ $itemMinus > 0 ? 'text-rose-600' : 'text-slate-950' }} tabular-nums mt-1">
                    {{ $itemMinus }}
                </p>
                @if ($totalKerugian < 0)
                    <p class="text-[11px] font-bold text-rose-600 tabular-nums mt-0.5">
                        -Rp {{ number_format(abs($totalKerugian), 0, ',', '.') }}
                    </p>
                @endif
            </div>
            <div class="col-span-2 lg:col-span-1 bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    {{ $netNilaiSelisih < 0 ? 'Total Kerugian' : 'Net Selisih (Rp)' }}
                </p>
                <p
                    class="text-lg sm:text-xl font-black tabular-nums mt-1 {{ $netNilaiSelisih < 0 ? 'text-rose-600' : ($netNilaiSelisih > 0 ? 'text-emerald-600' : 'text-slate-950') }}">
                    {{ $netNilaiSelisih < 0 ? '-Rp ' . number_format(abs($netNilaiSelisih), 0, ',', '.') : ($netNilaiSelisih > 0 ? '+Rp ' . number_format($netNilaiSelisih, 0, ',', '.') : 'Rp 0') }}
                </p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3.5 text-center w-12">No</th>
                            <th class="px-4 py-3.5">Nama Produk</th>
                            <th class="px-4 py-3.5 text-right">Stok Sistem</th>
                            <th class="px-4 py-3.5 text-right">Stok Fisik</th>
                            <th class="px-4 py-3.5 text-right">Selisih</th>
                            <th class="px-4 py-3.5 text-right">HPP / Modal</th>
                            <th class="px-4 py-3.5 text-right">Nilai Selisih (Rp)</th>
                            <th class="px-4 py-3.5">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($opname->details as $i => $detail)
                            @php
                                $namaProduk = $detail->nama_produk;
                                $selisih = (int) $detail->selisih;
                                $hargaModal = (int) ($detail->harga_modal ?? 0);
                                $nilaiSelisih = (int) ($detail->nilai_selisih ?? $selisih * $hargaModal);
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3.5 text-center text-slate-500 font-semibold tabular-nums">
                                    {{ $i + 1 }}</td>
                                <td class="px-4 py-3.5 font-extrabold text-slate-900">{{ $namaProduk }}</td>
                                <td class="px-4 py-3.5 text-right font-semibold text-slate-700 tabular-nums">
                                    {{ number_format($detail->stok_sistem) }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-extrabold text-slate-950 tabular-nums">
                                    {{ number_format($detail->stok_aktual) }}
                                </td>
                                <td
                                    class="px-4 py-3.5 text-right font-black tabular-nums
                                    {{ $selisih === 0 ? 'text-slate-600' : ($selisih > 0 ? 'text-emerald-600' : 'text-rose-600') }}">
                                    {{ $selisih > 0 ? '+' . number_format($selisih) : number_format($selisih) }}
                                </td>
                                <td class="px-4 py-3.5 text-right text-xs font-semibold text-slate-600 tabular-nums">
                                    Rp {{ number_format($hargaModal, 0, ',', '.') }}
                                </td>
                                <td
                                    class="px-4 py-3.5 text-right font-black tabular-nums
                                    {{ $nilaiSelisih === 0 ? 'text-slate-600' : ($nilaiSelisih > 0 ? 'text-emerald-600' : 'text-rose-600') }}">
                                    @if ($nilaiSelisih === 0)
                                        Rp 0
                                    @elseif ($nilaiSelisih > 0)
                                        +Rp {{ number_format($nilaiSelisih, 0, ',', '.') }}
                                    @else
                                        -Rp {{ number_format(abs($nilaiSelisih), 0, ',', '.') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">{{ $detail->keterangan ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 border-t-2 border-slate-200 text-sm">
                        <tr>
                            <td colspan="6"
                                class="px-4 py-3.5 text-right font-extrabold text-slate-800 uppercase text-xs tracking-wider">
                                Total Nilai Selisih / Kerugian
                            </td>
                            <td
                                class="px-4 py-3.5 text-right font-black tabular-nums {{ $netNilaiSelisih < 0 ? 'text-rose-600' : ($netNilaiSelisih > 0 ? 'text-emerald-600' : 'text-slate-950') }}">
                                {{ $netNilaiSelisih < 0 ? '-Rp ' . number_format(abs($netNilaiSelisih), 0, ',', '.') : ($netNilaiSelisih > 0 ? '+Rp ' . number_format($netNilaiSelisih, 0, ',', '.') : 'Rp 0') }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
