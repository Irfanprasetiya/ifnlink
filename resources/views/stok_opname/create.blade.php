@extends('layouts.app')

@section('title', 'Buat Sesi Stok Opname')

@section('container')
    <div class="max-w-3xl mx-auto space-y-5 pb-20 mt-4 sm:mt-6">

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">Buat Sesi Stok Opname</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Sistem akan mengunci daftar produk cabang sebagai Draft untuk dicetak ke Kertas Kerja (KKSO).
                    </p>
                </div>
                <a href="{{ route('data_master.stok_opname.index') }}"
                    class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">
                    Kembali
                </a>
            </div>

            @if (session('error'))
                <div
                    class="mt-4 bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <form id="formCreateOpname" action="{{ route('data_master.stok_opname.store') }}" method="POST"
                class="mt-5 space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cabang_id"
                            class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
                            Pilih Cabang <span class="text-rose-600">*</span>
                        </label>
                        <select id="cabang_id" name="cabang_id" required
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:bg-white focus:border-blue-600 outline-none">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach ($cabangs as $cabang)
                                <option value="{{ $cabang->id }}" {{ old('cabang_id') == $cabang->id ? 'selected' : '' }}>
                                    {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                        @error('cabang_id')
                            <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal_opname"
                            class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
                            Tanggal Opname <span class="text-rose-600">*</span>
                        </label>
                        <input type="date" id="tanggal_opname" name="tanggal_opname"
                            value="{{ old('tanggal_opname', date('Y-m-d')) }}" required
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:bg-white focus:border-blue-600 outline-none">
                        @error('tanggal_opname')
                            <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="catatan"
                        class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
                        Catatan Sesi (Opsional)
                    </label>
                    <textarea id="catatan" name="catatan" rows="2" placeholder="Contoh: Opname rutin akhir bulan / pergantian shift"
                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-blue-600 outline-none">{{ old('catatan') }}</textarea>
                </div>

                <div id="previewInfo"
                    class="hidden bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs text-slate-700 font-semibold">
                    Ditemukan <span id="jumlahProdukText" class="font-extrabold text-slate-950">0</span> produk terdaftar
                    pada cabang ini yang siap dihitung.
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="submit" id="btnSubmitCreate"
                        class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-sm transition active:scale-95">
                        Mulai Sesi &amp; Siapkan Kertas Kerja
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('cabang_id')?.addEventListener('change', function() {
            const cabangId = this.value;
            const infoBox = document.getElementById('previewInfo');
            const countSpan = document.getElementById('jumlahProdukText');

            if (!cabangId) {
                infoBox.classList.add('hidden');
                return;
            }

            const url = `{{ route('data_master.stok_opname.produk_by_cabang', ':id') }}`.replace(':id', cabangId);
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    countSpan.textContent = Array.isArray(data) ? data.length : 0;
                    infoBox.classList.remove('hidden');
                })
                .catch(() => infoBox.classList.add('hidden'));
        });

        const formCreate = document.getElementById('formCreateOpname');
        const btnSubmit = document.getElementById('btnSubmitCreate');
        let isSubmittingCreate = false;

        formCreate?.addEventListener('submit', function(e) {
            if (isSubmittingCreate) {
                e.preventDefault();
                return;
            }
            isSubmittingCreate = true;
            if (btnSubmit) {
                btnSubmit.textContent = 'Menyiapkan Sesi...';
                btnSubmit.classList.add('opacity-60', 'cursor-not-allowed', 'pointer-events-none');
                setTimeout(() => {
                    btnSubmit.disabled = true;
                }, 0);
            }
        });
    </script>
@endsection
