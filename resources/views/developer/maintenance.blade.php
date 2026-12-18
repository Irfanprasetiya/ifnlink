@extends('layouts.app')

@section('title', 'Maintenance Mode | Omzetly.id')

@section('container')
    <div class="w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 min-h-screen">

        {{-- Header Page --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-start gap-4">
                <div
                    class="p-3 rounded-xl shrink-0 {{ $isDown ? 'bg-rose-50 text-rose-600 border border-rose-100' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Maintenance Mode
                    </h1>
                    <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                        Tutup akses publik sementara dengan halaman HTTP 503 saat melakukan pembaruan atau perbaikan sistem.
                    </p>
                </div>
            </div>

            {{-- Badge Status --}}
            <div
                class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold border shrink-0 self-start sm:self-center {{ $isDown ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-emerald-50 border-emerald-200 text-emerald-700' }}">
                <span class="relative flex h-2.5 w-2.5">
                    @if ($isDown)
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600"></span>
                    @else
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    @endif
                </span>
                <span>{{ $isDown ? 'MAINTENANCE AKTIF' : 'SISTEM ONLINE' }}</span>
            </div>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div
                class="flex items-center gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center gap-2.5 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl text-sm shadow-sm">
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Box URL Bypass (Selalu tampil baik sebelum maupun sesudah aktif) --}}
        <div
            class="{{ $isDown ? 'bg-rose-50/80 border-rose-200' : 'bg-amber-50/70 border-amber-200' }} border rounded-2xl p-5 sm:p-6 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <p
                        class="text-xs font-extrabold uppercase tracking-wider {{ $isDown ? 'text-rose-700' : 'text-amber-800' }}">
                        {{ $isDown ? 'URL Bypass Sedang Berlaku' : 'Simpan URL Bypass Sebelum Mengaktifkan' }}
                    </p>
                    <p class="text-xs {{ $isDown ? 'text-rose-700/80' : 'text-amber-800/80' }} mt-0.5">
                        Buka link ini jika kamu mengakses dari browser lain atau mode penyamaran saat maintenance aktif.
                    </p>
                </div>
                @if ($isDown && $downSince)
                    <span
                        class="text-xs font-semibold text-rose-700 bg-white px-3 py-1.5 rounded-lg border border-rose-200 shrink-0 self-start">
                        Aktif sejak {{ $downSince }} WIB
                    </span>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                <code id="bypass-url-text"
                    class="flex-1 text-xs sm:text-sm font-mono bg-white px-3.5 py-2.5 rounded-xl border {{ $isDown ? 'border-rose-200 text-rose-800' : 'border-amber-200 text-amber-950' }} select-all overflow-x-auto">
                    {{ $bypassUrl }}
                </code>
                <button type="button" onclick="copyBypassUrl()"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-white border {{ $isDown ? 'border-rose-300 text-rose-700 hover:bg-rose-100' : 'border-amber-300 text-amber-800 hover:bg-amber-100' }} rounded-xl text-xs font-bold transition shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span id="copy-btn-label">Salin URL Bypass</span>
                </button>
            </div>
        </div>

        {{-- Grid Kontrol --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Form Enable / Update Pesan --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="h-10 w-10 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">
                                {{ $isDown ? 'Perbarui Pesan Maintenance' : 'Tutup Akses (Aktifkan)' }}
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $isDown ? 'Ubah keterangan yang tampil di halaman 503' : 'Alihkan seluruh trafik non-developer ke halaman 503' }}
                            </p>
                        </div>
                    </div>

                    <form id="enable-maintenance-form" action="{{ route('developer.maintenance.enable') }}" method="POST"
                        class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Token Secret Bypass
                            </label>
                            <input type="text" name="secret" id="secret-input" value="{{ old('secret', $secret) }}"
                                {{ $isDown ? 'readonly' : 'required' }} oninput="updateBypassPreview(this.value)"
                                class="w-full font-mono text-xs sm:text-sm {{ $isDown ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-slate-50 text-slate-800 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 focus:bg-white' }} border border-slate-300 rounded-xl px-3.5 py-2.5 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Pesan Pemberitahuan
                            </label>
                            <textarea name="message" rows="3" required
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 focus:bg-white transition"
                                placeholder="Contoh: Sistem sedang dalam pemeliharaan rutin hingga pukul 23:00 WIB.">{{ old('message', $maintenanceMessage) }}</textarea>
                        </div>
                    </form>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100">
                    <button type="submit" form="enable-maintenance-form"
                        class="w-full inline-flex items-center justify-center gap-2 {{ $isDown ? 'bg-slate-800 hover:bg-slate-900' : 'bg-rose-600 hover:bg-rose-700' }} text-white font-bold py-2.5 px-4 rounded-xl text-sm shadow-sm transition"
                        onclick="return confirm('{{ $isDown ? 'Simpan perubahan pesan maintenance?' : 'Aktifkan Maintenance Mode sekarang? Kamu akan otomatis diarahkan ke URL bypass.' }}')">
                        <span>{{ $isDown ? 'Simpan Pesan Maintenance' : 'Aktifkan Maintenance Mode' }}</span>
                    </button>
                </div>
            </div>

            {{-- Form Disable --}}
            <div
                class="bg-white rounded-2xl border {{ $isDown ? 'border-emerald-300 ring-2 ring-emerald-500/15' : 'border-slate-200 opacity-75' }} shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="h-10 w-10 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Buka Akses (Nonaktifkan)</h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Kembalikan akses aplikasi secara normal untuk semua agen
                            </p>
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 text-xs text-slate-600 space-y-2">
                        <p class="font-bold text-slate-700">Dampak Penonaktifan:</p>
                        <ul class="list-disc list-inside space-y-1 text-slate-500">
                            <li>Halaman login dan dashboard pelanggan langsung dapat diakses kembali.</li>
                            <li>Token bypass lama otomatis hangus dan diganti token acak baru saat berikutnya diaktifkan.
                            </li>
                            <li>Endpoint webhook pembayaran kembali menerima notifikasi normal.</li>
                        </ul>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100">
                    <form action="{{ route('developer.maintenance.disable') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm shadow-sm transition disabled:opacity-40 disabled:cursor-not-allowed"
                            {{ !$isDown ? 'disabled' : '' }}
                            onclick="return confirm('Nonaktifkan Maintenance Mode dan buka kembali akses sistem?')">
                            <span>Nonaktifkan Maintenance Mode</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const baseAppUrl = @json(rtrim(url('/'), '/'));

        function updateBypassPreview(secretValue) {
            const target = document.getElementById('bypass-url-text');
            if (!target) return;
            const clean = secretValue.trim().replace(/^\/+/, '');
            target.textContent = clean ? `${baseAppUrl}/${clean}` : `${baseAppUrl}/`;
        }

        function copyBypassUrl() {
            const url = document.getElementById('bypass-url-text')?.textContent?.trim();
            if (!url) return;

            navigator.clipboard.writeText(url).then(() => {
                const label = document.getElementById('copy-btn-label');
                if (label) {
                    label.textContent = 'Tersalin!';
                    setTimeout(() => {
                        label.textContent = 'Salin URL Bypass';
                    }, 2000);
                }
            });
        }
    </script>
@endsection
