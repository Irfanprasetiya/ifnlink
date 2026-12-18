@extends('layouts.app')

@section('title', 'Detail Pelanggan - ' . $tenant->nama_toko . ' | Omzetly.id')

@section('container')
    @php
        $tglBerakhir = $tenant->tanggal_berakhir ? \Carbon\Carbon::parse($tenant->tanggal_berakhir) : null;
        $isTenantExpired =
            !$tenant->trashed() &&
            ($tenant->status_langganan === 'expired' ||
                ($tenant->status_langganan === 'active' &&
                    $tglBerakhir &&
                    now()->greaterThan($tglBerakhir->copy()->endOfDay())));
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 min-h-screen">

        {{-- Notifikasi --}}
        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
                <p class="font-bold mb-1">Terjadi kesalahan input:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm">
            <a href="{{ route('developer.pelanggan.index') }}"
                class="font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
                Kelola Pelanggan
            </a>
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="font-bold text-slate-900 truncate">{{ $tenant->nama_toko }}</span>
        </nav>

        {{-- Banner Info Jika di Trash --}}
        @if ($tenant->trashed())
            <div
                class="bg-amber-50 border border-amber-200 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-extrabold text-amber-900">Akun Pelanggan Dinonaktifkan (Trash)</p>
                    <p class="text-xs text-amber-800 mt-1">
                        Dinonaktifkan
                        {{ $tenant->deleted_at ? $tenant->deleted_at->locale('id')->translatedFormat('d F Y, H:i') : '' }}
                        @if ($tenant->deleted_by)
                            oleh <span class="font-bold">{{ $tenant->deleted_by }}</span>
                        @endif
                        @if ($tenant->delete_reason)
                            &bull; Alasan: <span class="font-bold">{{ $tenant->delete_reason }}</span>
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <form action="{{ route('developer.pelanggan.restore', $tenant->id_tenant) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs sm:text-sm font-bold text-white bg-emerald-600 rounded-xl hover:bg-emerald-700 transition shadow-sm">
                            Pulihkan Akun
                        </button>
                    </form>
                    <button type="button" onclick="openModal('force-delete-modal')"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs sm:text-sm font-bold text-rose-700 bg-white border border-rose-300 rounded-xl hover:bg-rose-50 transition">
                        Hapus Permanen
                    </button>
                </div>
            </div>
        @endif

        {{-- Header Card --}}
        <div
            class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <div
                    class="h-14 w-14 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0">
                    <span class="text-xl font-extrabold text-indigo-600">
                        {{ strtoupper(mb_substr($tenant->nama_toko, 0, 2)) }}
                    </span>
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 truncate">
                            {{ $tenant->nama_toko }}
                        </h1>
                        <span
                            class="font-mono text-xs font-bold px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600 border border-slate-200">
                            {{ $tenant->id_tenant }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mt-1 truncate">
                        {{ $tenant->nama_pemilik }} &bull; {{ $tenant->email }}
                    </p>
                </div>
            </div>

            @if (!$tenant->trashed())
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <form action="{{ route('developer.pelanggan.login-as', $tenant->id_tenant) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-bold text-white bg-emerald-600 rounded-xl hover:bg-emerald-700 transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span>Login Sebagai Owner</span>
                        </button>
                    </form>

                    <button type="button" onclick="openModal('status-modal')"
                        class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition shadow-sm">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Ubah Langganan</span>
                    </button>

                    <button type="button" onclick="openModal('delete-modal')"
                        class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-bold text-rose-600 bg-rose-50 border border-rose-200 rounded-xl hover:bg-rose-100 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Nonaktifkan</span>
                    </button>
                </div>
            @endif
        </div>

        {{-- Grid Konten Utama --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Kolom Kiri (2/3) --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Informasi Toko --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h2 class="text-base font-extrabold text-slate-900 mb-4">Informasi Toko</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nama Toko</p>
                            <p class="font-bold text-slate-900 mt-1">{{ $tenant->nama_toko }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nama Pemilik</p>
                            <p class="font-bold text-slate-900 mt-1">{{ $tenant->nama_pemilik }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Email</p>
                            <p class="font-medium text-slate-800 mt-1">{{ $tenant->email }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">No. HP / WhatsApp</p>
                            <p class="font-medium text-slate-800 mt-1">{{ $tenant->no_hp ?? '-' }}</p>
                        </div>
                        @if (!empty($tenant->alamat))
                            <div class="sm:col-span-2">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Alamat</p>
                                <p class="font-medium text-slate-800 mt-1">{{ $tenant->alamat }}</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tanggal Bergabung</p>
                            <p class="font-medium text-slate-800 mt-1">
                                {{ $tenant->created_at ? $tenant->created_at->locale('id')->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pembaruan Terakhir</p>
                            <p class="font-medium text-slate-800 mt-1">
                                {{ $tenant->updated_at ? $tenant->updated_at->locale('id')->diffForHumans() : '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Langganan --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-extrabold text-slate-900">Detail Langganan</h2>
                        @if (!$tenant->trashed())
                            <button type="button" onclick="openModal('status-modal')"
                                class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                                Ubah Paket / Status &rarr;
                            </button>
                        @endif
                    </div>

                    <div
                        class="grid grid-cols-1 sm:grid-cols-3 gap-5 bg-slate-50/70 p-4 rounded-xl border border-slate-200/80">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Paket Saat Ini</p>
                            @if ($tenant->plan)
                                <p class="text-base font-extrabold text-slate-900 mt-1">{{ $tenant->plan->nama_paket }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                    Rp {{ number_format($tenant->plan->harga, 0, ',', '.') }}
                                    @if ($tenant->plan->durasi_hari)
                                        / {{ $tenant->plan->durasi_hari }} hari
                                    @endif
                                </p>
                            @else
                                <p class="text-sm text-slate-400 mt-1">-</p>
                            @endif
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Status</p>
                            <div class="mt-1.5">
                                @if ($tenant->trashed())
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-700">
                                        TRASH
                                    </span>
                                @elseif ($isTenantExpired)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        EXPIRED
                                    </span>
                                @elseif ($tenant->status_langganan === 'active')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        AKTIF
                                    </span>
                                @elseif ($tenant->status_langganan === 'trial')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        TRIAL
                                    </span>
                                @elseif ($tenant->status_langganan === 'pending')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        PENDING
                                    </span>
                                @elseif ($tenant->status_langganan === 'suspended')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-300">
                                        SUSPENDED
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                        {{ strtoupper($tenant->status_langganan) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Masa Berlaku</p>
                            @if ($tglBerakhir)
                                <p class="text-sm font-extrabold text-slate-900 mt-1">
                                    {{ $tglBerakhir->locale('id')->translatedFormat('d F Y') }}
                                </p>
                                @if ($isTenantExpired)
                                    <p class="text-xs font-semibold text-rose-600 mt-0.5">
                                        Berakhir {{ $tglBerakhir->locale('id')->diffForHumans() }}
                                    </p>
                                @else
                                    <p class="text-xs font-medium text-emerald-600 mt-0.5">
                                        Aktif ({{ $tglBerakhir->copy()->endOfDay()->locale('id')->diffForHumans() }})
                                    </p>
                                @endif
                            @else
                                <p class="text-sm font-bold text-slate-800 mt-1">Tanpa Batas Waktu</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Kuota {{ $tenant->plan->max_users ?? ($tenant->max_user ?? '-') }} user
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Daftar User --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/50">
                        <h2 class="text-base font-extrabold text-slate-900">Daftar Pengguna Toko</h2>
                        <span
                            class="text-xs font-bold text-slate-500 bg-white px-2.5 py-1 rounded-lg border border-slate-200">
                            {{ $tenant->users->count() }} / {{ $tenant->plan->max_users ?? ($tenant->max_user ?? '∞') }}
                            User
                        </span>
                    </div>

                    @if ($tenant->users->count() > 0)
                        <div class="divide-y divide-slate-100">
                            @foreach ($tenant->users as $user)
                                <div
                                    class="flex items-center justify-between px-6 py-4 hover:bg-slate-50/70 transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div
                                            class="h-10 w-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                            <span class="text-sm font-bold text-slate-700">
                                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-900 truncate">{{ $user->name }}</p>
                                            <p class="text-xs text-slate-500 truncate">
                                                {{ '@' . $user->username }}
                                                @if ($user->email)
                                                    &bull; {{ $user->email }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3 shrink-0">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold {{ $user->role === 'super_admin' ? 'bg-indigo-50 text-indigo-700 border border-indigo-100' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $user->role === 'super_admin' ? 'Owner' : ucfirst(str_replace('_', ' ', $user->role)) }}
                                        </span>
                                        <span
                                            class="inline-flex items-center gap-1 text-[11px] font-semibold {{ $user->is_active ?? true ? 'text-emerald-600' : 'text-rose-600' }}">
                                            <span
                                                class="w-2 h-2 rounded-full {{ $user->is_active ?? true ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-8 text-center">
                            <p class="text-sm text-slate-400">Belum ada pengguna terdaftar pada toko ini.</p>
                        </div>
                    @endif
                </div>

                {{-- Aktivitas Transaksi Terbaru Tenant --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 bg-slate-50/50">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Transaksi Agen Terbaru</h2>
                            <p class="text-xs text-slate-500">20 catatan transaksi operasional terakhir oleh toko</p>
                        </div>
                        <span class="text-xs font-bold text-slate-500 tabular-nums">
                            Total: {{ number_format($transactionStats['total'] ?? 0, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-sm whitespace-nowrap">
                            <thead class="bg-slate-50/80 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-5 py-3 text-left">Waktu</th>
                                    <th class="px-5 py-3 text-left">Jenis Transaksi</th>
                                    <th class="px-5 py-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($tenant->transaksi as $trx)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-5 py-3 text-xs text-slate-600">
                                            {{ $trx->created_at ? $trx->created_at->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                                        </td>
                                        <td class="px-5 py-3 font-medium text-slate-800">
                                            {{ $trx->jenis_transaksi->nama_jenis ?? ($trx->keterangan ?? 'Transaksi') }}
                                        </td>
                                        <td class="px-5 py-3 text-right font-bold text-slate-900 tabular-nums">
                                            Rp {{ number_format($trx->nominal ?? 0, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-5 py-8 text-center text-xs text-slate-400">
                                            Toko ini belum mencatat transaksi operasional.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Sidebar Kanan (1/3) --}}
            <div class="space-y-6">
                {{-- Statistik Operasional --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h2 class="text-base font-extrabold text-slate-900 mb-4">Statistik Penggunaan</h2>
                    <div class="space-y-3.5 text-sm">
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <span class="text-slate-500">Total User</span>
                            <span class="font-extrabold text-slate-900 tabular-nums">{{ $tenant->users->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <span class="text-slate-500">Total Transaksi</span>
                            <span class="font-extrabold text-slate-900 tabular-nums">
                                {{ number_format($transactionStats['total'] ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <span class="text-slate-500">Transaksi Bulan Ini</span>
                            <span class="font-extrabold text-indigo-600 tabular-nums">
                                {{ number_format($transactionStats['this_month'] ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-slate-500">Akumulasi Nominal</span>
                            <span class="font-extrabold text-emerald-600 tabular-nums">
                                Rp {{ number_format($transactionStats['total_amount'] ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Aksi Cepat --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h2 class="text-base font-extrabold text-slate-900 mb-4">Aksi Developer</h2>
                    @if (!$tenant->trashed())
                        <div class="space-y-2.5">
                            <form action="{{ route('developer.pelanggan.login-as', $tenant->id_tenant) }}"
                                method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-3 text-sm font-bold text-emerald-700 bg-emerald-50/70 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                    </svg>
                                    <span>Login sebagai Owner</span>
                                </button>
                            </form>

                            <button type="button" onclick="openModal('status-modal')"
                                class="w-full text-left px-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl transition flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span>Ubah Paket &amp; Status</span>
                            </button>

                            <a href="{{ route('developer.pembayaran.index', ['search' => $tenant->nama_toko]) }}"
                                class="w-full text-left px-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl transition flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                                </svg>
                                <span>Riwayat Pembayaran Toko</span>
                            </a>

                            <button type="button" onclick="openModal('delete-modal')"
                                class="w-full text-left px-4 py-3 text-sm font-bold text-rose-600 bg-rose-50/70 hover:bg-rose-100 border border-rose-200 rounded-xl transition flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Nonaktifkan Pelanggan</span>
                            </button>
                        </div>
                    @else
                        <div class="space-y-2.5">
                            <form action="{{ route('developer.pelanggan.restore', $tenant->id_tenant) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-3 text-sm font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl transition flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    <span>Pulihkan Akun</span>
                                </button>
                            </form>

                            <button type="button" onclick="openModal('force-delete-modal')"
                                class="w-full text-left px-4 py-3 text-sm font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl transition flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Hapus Permanen</span>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL UBAH LANGGANAN --}}
    @if (!$tenant->trashed())
        <div id="status-modal" class="app-modal fixed inset-0 z-50 hidden" aria-modal="true">
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="closeModal('status-modal')"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full p-6">
                    <h3 class="text-lg font-extrabold text-slate-900">Ubah Langganan</h3>
                    <p class="text-xs text-slate-500 mt-0.5 mb-5">{{ $tenant->nama_toko }} ({{ $tenant->id_tenant }})</p>

                    <form action="{{ route('developer.pelanggan.status', $tenant->id_tenant) }}" method="POST"
                        class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Paket Langganan</label>
                            <select name="plan_id"
                                class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3.5">
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}"
                                        {{ $tenant->plan_id == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->nama_paket }} (Rp {{ number_format($plan->harga, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Langganan</label>
                            <select name="status_langganan" required
                                class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3.5">
                                <option value="active" {{ $tenant->status_langganan === 'active' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="trial" {{ $tenant->status_langganan === 'trial' ? 'selected' : '' }}>
                                    Trial
                                </option>
                                <option value="pending" {{ $tenant->status_langganan === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="expired" {{ $tenant->status_langganan === 'expired' ? 'selected' : '' }}>
                                    Expired
                                </option>
                                <option value="suspended"
                                    {{ $tenant->status_langganan === 'suspended' ? 'selected' : '' }}>
                                    Suspended
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Berakhir</label>
                            <input type="date" name="tanggal_berakhir"
                                value="{{ $tglBerakhir ? $tglBerakhir->format('Y-m-d') : '' }}"
                                class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3.5">
                        </div>

                        <div class="flex gap-2 justify-end pt-2">
                            <button type="button" onclick="closeModal('status-modal')"
                                class="px-4 py-2.5 text-sm font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2.5 text-sm font-bold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL NONAKTIFKAN --}}
        <div id="delete-modal" class="app-modal fixed inset-0 z-50 hidden" aria-modal="true">
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="closeModal('delete-modal')"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full p-6">
                    <h3 class="text-lg font-extrabold text-slate-900 mb-1">Nonaktifkan Pelanggan</h3>
                    <p class="text-sm text-slate-500 mb-4">
                        Data <strong class="text-slate-800">{{ $tenant->nama_toko }}</strong> akan dipindahkan ke Trash
                        dan
                        masih dapat dipulihkan kembali.
                    </p>
                    <form action="{{ route('developer.pelanggan.destroy', $tenant->id_tenant) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="mb-5">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Penonaktifan</label>
                            <select name="delete_reason" required
                                class="w-full text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-900 py-2.5 px-3.5">
                                <option value="">Pilih alasan...</option>
                                <option value="Permintaan pelanggan">Permintaan pelanggan</option>
                                <option value="Tidak melanjutkan berlangganan">Tidak melanjutkan berlangganan</option>
                                <option value="Pelanggaran aturan">Pelanggaran aturan</option>
                                <option value="Duplikat akun">Duplikat akun</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="flex gap-2 justify-end">
                            <button type="button" onclick="closeModal('delete-modal')"
                                class="px-4 py-2.5 text-sm font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2.5 text-sm font-bold text-white bg-rose-600 rounded-xl hover:bg-rose-700 transition">
                                Ya, Nonaktifkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        {{-- MODAL HAPUS PERMANEN --}}
        <div id="force-delete-modal" class="app-modal fixed inset-0 z-50 hidden" aria-modal="true">
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" onclick="closeModal('force-delete-modal')">
                </div>
                <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full p-6">
                    <h3 class="text-lg font-extrabold text-rose-600 mb-1">Hapus Permanen</h3>
                    <p class="text-sm text-slate-600 mb-3">
                        Ketik <strong class="font-mono text-slate-900 underline">{{ $tenant->nama_toko }}</strong> untuk
                        konfirmasi penghapusan permanen.
                    </p>
                    <form
                        action="{{ \Illuminate\Support\Facades\Route::has('developer.pelanggan.force-delete') ? route('developer.pelanggan.force-delete', $tenant->id_tenant) : url('/developer/pelanggan/' . $tenant->id_tenant . '/force') }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="mb-5">
                            <input type="text" name="confirm_name" required placeholder="Ketik persis nama toko..."
                                class="w-full text-sm border border-rose-300 rounded-xl bg-rose-50/40 text-slate-900 py-2.5 px-3.5 focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                        </div>
                        <div class="flex gap-2 justify-end">
                            <button type="button" onclick="closeModal('force-delete-modal')"
                                class="px-4 py-2.5 text-sm font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2.5 text-sm font-bold text-white bg-rose-600 rounded-xl hover:bg-rose-700 transition">
                                Hapus Permanen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script>
        function openModal(id) {
            document.getElementById(id)?.classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id)?.classList.add('hidden');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.app-modal').forEach(modal => modal.classList.add('hidden'));
            }
        });
    </script>
@endsection
