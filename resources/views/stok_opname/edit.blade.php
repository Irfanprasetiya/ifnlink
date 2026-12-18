@extends('layouts.app')

@section('title', 'Input Stok Fisik - ' . $opname->kode_opname)

@section('container')
    @php
        $totalItem = $opname->details->count();
        $sudahDihitung = $opname->details->whereNotNull('stok_aktual')->count();
        $belumDihitung = $totalItem - $sudahDihitung;
        $totalSelisihItem = $opname->details->whereNotNull('stok_aktual')->where('selisih', '!=', 0)->count();
        $totalNilaiSelisih = $opname->details->sum('nilai_selisih');
    @endphp

    <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 pb-28 mt-4 sm:mt-6">

        <div
            class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-extrabold bg-slate-900 text-white px-2.5 py-1 rounded-md">
                        {{ $opname->kode_opname }}
                    </span>
                    <span
                        class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-amber-50 text-amber-800 border border-amber-200">
                        Status: Draft Hitung
                    </span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">
                    Penghitungan Fisik — {{ $opname->cabang->nama_cabang ?? '-' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Tanggal: <strong
                        class="text-slate-800">{{ $opname->tanggal_opname->locale('id')->translatedFormat('d F Y') }}</strong>
                    &bull; Petugas: <strong class="text-slate-800">{{ $opname->user->name ?? '-' }}</strong>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('data_master.stok_opname.kertas_kerja', ['kode' => $opname->kode_opname, 'blind' => 1]) }}"
                    target="_blank"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm">
                    Cetak KKSO (Blind Count)
                </a>
                <a href="{{ route('data_master.stok_opname.kertas_kerja', ['kode' => $opname->kode_opname, 'blind' => 0]) }}"
                    target="_blank"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-800 text-xs font-bold">
                    Cetak KKSO + Stok Sistem
                </a>
                <a href="{{ route('data_master.stok_opname.index') }}"
                    class="inline-flex items-center px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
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

        @if (session('error'))
            <div
                class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3.5 rounded-xl text-xs sm:text-sm font-bold">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3.5 rounded-xl text-xs sm:text-sm font-semibold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Ringkasan Progres & Estimasi Rugi/Surplus --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Total Produk</p>
                <p class="text-xl font-black text-slate-950 tabular-nums mt-1">{{ $totalItem }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Sudah Dihitung</p>
                <p class="text-xl font-black text-slate-950 tabular-nums mt-1">{{ $sudahDihitung }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Belum Diisi</p>
                <p
                    class="text-xl font-black {{ $belumDihitung > 0 ? 'text-amber-600' : 'text-slate-950' }} tabular-nums mt-1">
                    {{ $belumDihitung }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Item Berselisih</p>
                <p
                    class="text-xl font-black {{ $totalSelisihItem > 0 ? 'text-rose-600' : 'text-emerald-600' }} tabular-nums mt-1">
                    {{ $totalSelisihItem }}
                </p>
            </div>
            <div class="col-span-2 lg:col-span-1 bg-white rounded-2xl border border-slate-200 p-4 text-center shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Estimasi Selisih (Rp)</p>
                <p id="totalNilaiSelisihBox"
                    class="text-lg sm:text-xl font-black tabular-nums mt-1 {{ $totalNilaiSelisih < 0 ? 'text-rose-600' : ($totalNilaiSelisih > 0 ? 'text-emerald-600' : 'text-slate-950') }}">
                    {{ $totalNilaiSelisih < 0 ? '-Rp ' . number_format(abs($totalNilaiSelisih), 0, ',', '.') : ($totalNilaiSelisih > 0 ? '+Rp ' . number_format($totalNilaiSelisih, 0, ',', '.') : 'Rp 0') }}
                </p>
            </div>
        </div>

        {{-- Form Input Hitungan Fisik --}}
        <form id="formOpname" action="{{ route('data_master.stok_opname.update', $opname->kode_opname) }}" method="POST"
            class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @csrf
            @method('PUT')

            <div
                class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-filter="all"
                        class="filter-tab px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white">
                        Semua ({{ $totalItem }})
                    </button>
                    <button type="button" data-filter="selisih"
                        class="filter-tab px-3 py-1.5 rounded-lg text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50">
                        Hanya Selisih / Recount ({{ $totalSelisihItem }})
                    </button>
                    <button type="button" data-filter="belum"
                        class="filter-tab px-3 py-1.5 rounded-lg text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50">
                        Belum Diisi ({{ $belumDihitung }})
                    </button>
                </div>

                <div class="w-full sm:w-64">
                    <input type="text" id="searchProduk" placeholder="Cari nama / kode produk..."
                        class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-900 focus:border-blue-600 outline-none">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3.5 text-center w-12">No</th>
                            <th class="px-4 py-3.5">Nama Produk</th>
                            <th class="px-4 py-3.5 text-right">HPP / Modal</th>
                            <th class="px-4 py-3.5 text-center w-24">Sistem</th>
                            <th class="px-4 py-3.5 text-center w-32">Stok Fisik</th>
                            <th class="px-4 py-3.5 text-center w-24">Selisih</th>
                            <th class="px-4 py-3.5 text-right">Nilai Selisih (Rp)</th>
                            <th class="px-4 py-3.5">Keterangan Selisih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($opname->details as $i => $detail)
                            @php
                                $namaProduk = $detail->nama_produk;
                                $kodeProduk = $detail->kode_produk;
                                $hargaModal =
                                    (int) ($detail->harga_modal ?:
                                    $detail->voucher->harga_modal ?? ($detail->voucher->harga_beli ?? 0));
                                $currentFisik = old("items.{$i}.stok_aktual", $detail->stok_aktual);
                                $hasVal = $currentFisik !== null && $currentFisik !== '';
                                $selisihVal = $hasVal ? (int) $currentFisik - (int) $detail->stok_sistem : 0;
                                $nilaiSelisih = $hasVal ? $selisihVal * $hargaModal : 0;
                            @endphp
                            <tr class="opname-row hover:bg-slate-50/80 transition-colors"
                                data-search="{{ strtolower($namaProduk . ' ' . $kodeProduk) }}"
                                data-has-input="{{ $hasVal ? '1' : '0' }}"
                                data-has-selisih="{{ $hasVal && $selisihVal !== 0 ? '1' : '0' }}"
                                data-nilai="{{ $nilaiSelisih }}">
                                <td class="px-4 py-3 text-center text-xs font-semibold text-slate-500 tabular-nums">
                                    {{ $i + 1 }}
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-extrabold text-slate-900 text-xs sm:text-sm">{{ $namaProduk }}</p>
                                    @if ($kodeProduk)
                                        <p class="font-mono text-[11px] text-slate-500">{{ $kodeProduk }}</p>
                                    @endif
                                    <input type="hidden" name="items[{{ $i }}][detail_id]"
                                        value="{{ $detail->id }}">
                                </td>
                                <td class="px-4 py-3 text-right text-xs font-semibold text-slate-700 tabular-nums">
                                    Rp {{ number_format($hargaModal, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center font-extrabold text-slate-900 tabular-nums">
                                    {{ number_format($detail->stok_sistem) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <input type="number" min="0" step="1"
                                        name="items[{{ $i }}][stok_aktual]" value="{{ $currentFisik }}"
                                        data-sistem="{{ (int) $detail->stok_sistem }}" data-modal="{{ $hargaModal }}"
                                        placeholder="Isi fisik"
                                        class="input-fisik w-28 text-center bg-slate-50 border border-slate-300 rounded-xl px-2.5 py-2 text-sm font-black text-slate-950 tabular-nums focus:bg-white focus:border-blue-600 outline-none">
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums">
                                    <span
                                        class="selisih-badge inline-block px-2.5 py-1 rounded-lg text-xs font-extrabold
                                        {{ !$hasVal ? 'bg-slate-100 text-slate-500' : ($selisihVal === 0 ? 'bg-emerald-50 text-emerald-700' : ($selisihVal > 0 ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700')) }}">
                                        @if (!$hasVal)
                                            -
                                        @elseif ($selisihVal === 0)
                                            0 (Klop)
                                        @else
                                            {{ $selisihVal > 0 ? '+' . $selisihVal : $selisihVal }}
                                        @endif
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right tabular-nums">
                                    <span
                                        class="nilai-selisih-text text-xs font-extrabold
                                        {{ !$hasVal || $nilaiSelisih === 0 ? 'text-slate-500' : ($nilaiSelisih > 0 ? 'text-emerald-600' : 'text-rose-600') }}">
                                        @if (!$hasVal || $nilaiSelisih === 0)
                                            Rp 0
                                        @elseif ($nilaiSelisih > 0)
                                            +Rp {{ number_format($nilaiSelisih, 0, ',', '.') }}
                                        @else
                                            -Rp {{ number_format(abs($nilaiSelisih), 0, ',', '.') }}
                                        @endif
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="items[{{ $i }}][keterangan]"
                                        value="{{ old("items.{$i}.keterangan", $detail->keterangan) }}"
                                        placeholder="Misal: Hilang / Rusak / Belum input"
                                        class="w-full min-w-[180px] bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:bg-white focus:border-blue-600 outline-none">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 sm:p-5 border-t border-slate-200 bg-slate-50/70 space-y-4">
                <div>
                    <label for="catatan"
                        class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1">
                        Catatan Berita Acara
                    </label>
                    <input type="text" id="catatan" name="catatan" value="{{ old('catatan', $opname->catatan) }}"
                        placeholder="Catatan tambahan hasil pengecekan fisik..."
                        class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-xs sm:text-sm text-slate-900 outline-none">
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <button type="submit"
                        class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-sm transition active:scale-95">
                        Simpan Progres Hitungan (Draft)
                    </button>
                </div>
            </div>
        </form>

        {{-- Panel Pengesahan & Pembatalan Draft --}}
        <div
            class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Pengesahan Stok Opname</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pastikan seluruh kolom <strong>Stok Fisik</strong> sudah terisi. Setelah disahkan, stok master akan
                    diperbarui otomatis.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <form action="{{ route('data_master.stok_opname.destroy', $opname->kode_opname) }}" method="POST"
                    onsubmit="return confirm('Batalkan dan hapus draft opname ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs sm:text-sm font-bold">
                        Batalkan Draft
                    </button>
                </form>

                <button type="submit" form="formOpname"
                    formaction="{{ route('data_master.stok_opname.approve', $opname->kode_opname) }}"
                    onclick="return confirm('Sahkan stok opname ini sekarang? Stok produk akan langsung disesuaikan dengan hasil fisik.');"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-sm">
                    Sahkan &amp; Sesuaikan Stok
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.opname-row');
            const filterTabs = document.querySelectorAll('.filter-tab');
            const searchInput = document.getElementById('searchProduk');
            const totalBox = document.getElementById('totalNilaiSelisihBox');
            const formOpname = document.getElementById('formOpname');
            let currentFilter = 'all';
            let isSubmittingOpname = false;

            formOpname?.addEventListener('submit', function(e) {
                if (isSubmittingOpname) {
                    e.preventDefault();
                    return;
                }
                isSubmittingOpname = true;
                const submitter = e.submitter;
                if (submitter) {
                    submitter.textContent = 'Memproses...';
                    submitter.classList.add('opacity-60', 'cursor-not-allowed', 'pointer-events-none');
                    setTimeout(() => {
                        submitter.disabled = true;
                    }, 0);
                }
            });

            function formatRupiahSigned(val) {
                if (val === 0) return 'Rp 0';
                const absFormatted = Math.abs(val).toLocaleString('id-ID');
                return val > 0 ? `+Rp ${absFormatted}` : `-Rp ${absFormatted}`;
            }

            function recalculateTotal() {
                let grandTotal = 0;
                rows.forEach(row => {
                    grandTotal += parseInt(row.dataset.nilai || '0', 10);
                });
                if (totalBox) {
                    totalBox.textContent = formatRupiahSigned(grandTotal);
                    totalBox.className = 'text-lg sm:text-xl font-black tabular-nums mt-1 ' +
                        (grandTotal < 0 ? 'text-rose-600' : (grandTotal > 0 ? 'text-emerald-600' :
                            'text-slate-950'));
                }
            }

            function applyFilters() {
                const keyword = (searchInput?.value || '').toLowerCase().trim();
                rows.forEach(row => {
                    const matchSearch = !keyword || row.dataset.search.includes(keyword);
                    let matchTab = true;
                    if (currentFilter === 'selisih') matchTab = row.dataset.hasSelisih === '1';
                    if (currentFilter === 'belum') matchTab = row.dataset.hasInput === '0';
                    row.style.display = (matchSearch && matchTab) ? '' : 'none';
                });
            }

            filterTabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    currentFilter = tab.dataset.filter;
                    filterTabs.forEach(t => {
                        t.className =
                            'filter-tab px-3 py-1.5 rounded-lg text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50';
                    });
                    tab.className =
                        'filter-tab px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-900 text-white';
                    applyFilters();
                });
            });

            searchInput?.addEventListener('input', applyFilters);

            document.querySelectorAll('.input-fisik').forEach(input => {
                input.addEventListener('input', function() {
                    const row = this.closest('.opname-row');
                    const badge = row.querySelector('.selisih-badge');
                    const nilaiText = row.querySelector('.nilai-selisih-text');
                    const sistem = parseInt(this.dataset.sistem, 10) || 0;
                    const modal = parseInt(this.dataset.modal, 10) || 0;

                    if (this.value === '') {
                        badge.textContent = '-';
                        badge.className =
                            'selisih-badge inline-block px-2.5 py-1 rounded-lg text-xs font-extrabold bg-slate-100 text-slate-500';
                        nilaiText.textContent = 'Rp 0';
                        nilaiText.className =
                            'nilai-selisih-text text-xs font-extrabold text-slate-500';
                        row.dataset.hasInput = '0';
                        row.dataset.hasSelisih = '0';
                        row.dataset.nilai = '0';
                        recalculateTotal();
                        return;
                    }

                    const fisik = parseInt(this.value, 10) || 0;
                    const selisih = fisik - sistem;
                    const nilai = selisih * modal;

                    row.dataset.hasInput = '1';
                    row.dataset.hasSelisih = selisih !== 0 ? '1' : '0';
                    row.dataset.nilai = String(nilai);

                    if (selisih === 0) {
                        badge.textContent = '0 (Klop)';
                        badge.className =
                            'selisih-badge inline-block px-2.5 py-1 rounded-lg text-xs font-extrabold bg-emerald-50 text-emerald-700';
                    } else if (selisih > 0) {
                        badge.textContent = '+' + selisih;
                        badge.className =
                            'selisih-badge inline-block px-2.5 py-1 rounded-lg text-xs font-extrabold bg-blue-50 text-blue-700';
                    } else {
                        badge.textContent = selisih;
                        badge.className =
                            'selisih-badge inline-block px-2.5 py-1 rounded-lg text-xs font-extrabold bg-rose-50 text-rose-700';
                    }

                    nilaiText.textContent = formatRupiahSigned(nilai);
                    nilaiText.className = 'nilai-selisih-text text-xs font-extrabold ' +
                        (nilai === 0 ? 'text-slate-500' : (nilai > 0 ? 'text-emerald-600' :
                            'text-rose-600'));

                    recalculateTotal();
                });
            });
        });
    </script>
@endsection
