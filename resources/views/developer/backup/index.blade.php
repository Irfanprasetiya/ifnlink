@extends('layouts.app')

@section('title', 'Backup & Restore Database | Omzetly.id')

@section('container')
    <div class="relative w-full space-y-3">

        {{-- Header --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Backup &amp; Restore Database
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Cadangkan seluruh data operasional tenant atau pulihkan database dari file SQL.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="hidden md:block text-right mr-2">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Arsip Tersimpan</p>
                    <p class="text-sm font-extrabold text-slate-800 tabular-nums">
                        {{ $backups->count() }} File ({{ $totalSize ?? '0 B' }})
                    </p>
                </div>
                <a href="{{ route('developer.backup.download') }}"
                    class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Backup Sekarang</span>
                </a>
            </div>
        </div>

        {{-- Notifikasi --}}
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
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Grid Aksi Backup & Restore --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Card Backup --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-4">
                        <div
                            class="h-11 w-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Download Backup SQL</h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Ekspor struktur tabel dan seluruh data aplikasi ke file <code class="font-mono">.sql</code>
                            </p>
                        </div>
                    </div>

                    <div
                        class="bg-slate-50 border border-slate-200/80 rounded-xl p-3.5 text-xs text-slate-600 space-y-1.5 mb-5">
                        <p class="font-bold text-slate-700">Catatan Cadangan:</p>
                        <ul class="list-disc list-inside space-y-1 text-slate-500">
                            <li>File otomatis tersimpan di arsip server (<code
                                    class="font-mono">storage/app/backups</code>).</li>
                            <li>Tabel <code class="font-mono">activity_logs</code> dilewati agar ukuran file tetap ringkas.
                            </li>
                            <li>Disarankan melakukan backup rutin sebelum pembaruan sistem.</li>
                        </ul>
                    </div>
                </div>

                <a href="{{ route('developer.backup.download') }}"
                    class="inline-flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span>Buat &amp; Download Backup Sekarang</span>
                </a>
            </div>

            {{-- Card Restore --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-4">
                        <div
                            class="h-11 w-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Restore Database</h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Unggah file <code class="font-mono">.sql</code> (maksimal 50 MB) untuk memulihkan data
                            </p>
                        </div>
                    </div>

                    <div class="bg-rose-50/70 border border-rose-200 rounded-xl p-3.5 text-xs text-rose-800 mb-4">
                        <p class="font-bold">Peringatan Penting:</p>
                        <p class="mt-0.5 text-rose-700">
                            Proses restore akan <strong>menimpa seluruh data</strong> saat ini dengan isi file backup.
                            Pastikan Anda telah mengunduh backup terbaru terlebih dahulu.
                        </p>
                    </div>
                </div>

                <form action="{{ route('developer.backup.restore') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-3"
                    onsubmit="return confirm('PERINGATAN: Seluruh data database saat ini akan ditimpa dengan isi file backup. Yakin ingin melanjutkan?')">
                    @csrf
                    <div>
                        <input type="file" name="backup_file" accept=".sql,.txt" required
                            class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-700 file:mr-3 file:py-2 file:px-3.5 file:rounded-l-xl file:border-0 file:text-xs file:font-bold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 cursor-pointer">
                    </div>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Mulai Restore Database</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Riwayat File Backup --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Arsip File Backup</h2>
                    <p class="text-xs text-slate-500">Daftar file SQL yang tersimpan di penyimpanan server</p>
                </div>
                <span
                    class="text-xs font-bold text-slate-600 bg-white px-3 py-1 rounded-lg border border-slate-200 tabular-nums">
                    {{ $backups->count() }} File
                </span>
            </div>

            @if ($backups->count() > 0)
                <div class="divide-y divide-slate-100">
                    @foreach ($backups as $backup)
                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 hover:bg-slate-50/80 transition-colors">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div
                                    class="h-10 w-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 font-mono truncate">
                                        {{ $backup['filename'] }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                        {{ $backup['date'] }} WIB &bull; <span
                                            class="font-semibold">{{ $backup['size'] }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                                @if (\Illuminate\Support\Facades\Route::has('developer.backup.file'))
                                    <a href="{{ route('developer.backup.file', $backup['filename']) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-300 text-slate-700 hover:text-indigo-600 hover:bg-slate-50 rounded-lg text-xs font-bold shadow-xs transition">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        <span>Unduh</span>
                                    </a>
                                @endif

                                <form action="{{ route('developer.backup.delete', $backup['filename']) }}" method="POST"
                                    onsubmit="return confirm('Hapus file backup {{ $backup['filename'] }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 border border-rose-200 text-rose-600 hover:bg-rose-100 rounded-lg text-xs font-bold transition">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-14 px-6 text-center">
                    <p class="font-bold text-slate-700 text-sm">Belum ada arsip file backup</p>
                    <p class="text-xs text-slate-400 mt-1">
                        Klik tombol <strong>Backup Sekarang</strong> untuk membuat cadangan database pertama Anda.
                    </p>
                </div>
            @endif
        </div>
    </div>
@endsection
