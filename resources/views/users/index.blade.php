@extends('layouts.app')

@section('title', 'Manajemen User')

@section('container')
    @php
        $tenant = Auth::user()->tenant;
        $limitUser = $tenant?->getLimitUser();
        $isUnlimited = is_null($limitUser);
        $currentUser = $tenant ? $tenant->users()->count() : 0;
        $sisaUser = $isUnlimited ? null : max(0, $limitUser - $currentUser);
        $canAddUser = $tenant ? $tenant->canAddUser() : true;
        $namaPaket = $tenant?->plan?->nama_paket ?? 'Paket Anda';
        $isSuperAdmin = Auth::user()->role === 'super_admin';
    @endphp

    <div class="w-full max-w-full overflow-x-hidden space-y-4 sm:space-y-5 pb-20 mt-3 sm:mt-5">

        {{-- Banner Peringatan Saat Kuota Penuh --}}
        @if (!$canAddUser)
            <div
                class="bg-red-50 border border-red-300 text-red-900 px-4 py-3.5 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start sm:items-center gap-3">
                    <svg class="w-5 h-5 mt-0.5 sm:mt-0 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <p class="text-xs sm:text-sm font-medium leading-relaxed">
                        Kuota user paket <strong>{{ $namaPaket }}</strong> sudah penuh
                        (<strong>{{ $currentUser }}/{{ $limitUser }}</strong> akun).
                    </p>
                </div>
                <a href="{{ route('upgrade') }}"
                    class="touch-manipulation inline-flex items-center justify-center w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shrink-0">
                    Upgrade Paket
                </a>
            </div>
        @endif

        {{-- Alert Sukses --}}
        @if (session('success'))
            <div id="alert-success"
                class="flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3.5 rounded-2xl">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-xs sm:text-sm font-semibold">{{ session('success') }}</span>
                </div>
                <button type="button"
                    class="text-emerald-700 hover:text-emerald-950 font-bold px-1.5 py-0.5 text-lg leading-none"
                    data-dismiss-target="#alert-success" aria-label="Tutup">&times;</button>
            </div>
        @endif

        {{-- Alert Hasil Auto-Generate Password --}}
        @if (session('generated_password'))
            <div id="alert-generated-password"
                class="bg-blue-50 border border-blue-300 text-blue-950 px-4 py-3.5 rounded-2xl flex items-start justify-between gap-3">
                <div class="space-y-1 text-xs sm:text-sm min-w-0">
                    <p class="font-bold">
                        Password baru untuk <span
                            class="font-mono">{{ session('reset_username') ?? 'akun terpilih' }}</span>:
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-0.5">
                        <code id="generatedPassText"
                            class="px-2.5 py-1 rounded-lg bg-white border border-blue-200 font-mono font-extrabold text-sm sm:text-base text-blue-700 select-all">
                            {{ session('generated_password') }}
                        </code>
                        <button type="button" onclick="copyGeneratedPassword()" id="btnCopyPass"
                            class="touch-manipulation px-3 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-colors">
                            Salin
                        </button>
                    </div>
                    <p class="text-xs text-blue-800 pt-0.5">
                        Catat atau kirimkan password ini langsung kepada pengguna terkait.
                    </p>
                </div>
                <button type="button" onclick="document.getElementById('alert-generated-password')?.remove()"
                    class="text-blue-700 hover:text-blue-950 font-bold px-1.5 py-0.5 text-lg leading-none shrink-0"
                    aria-label="Tutup">&times;</button>
            </div>
        @endif

        {{-- Alert Error Umum (jika error berasal dari modal edit/reset) --}}
        @if ($errors->any() && old('_method') === 'PUT')
            <div class="bg-red-50 border border-red-300 text-red-900 px-4 py-3.5 rounded-2xl text-xs sm:text-sm">
                <p class="font-bold mb-1">Gagal memperbarui data user:</p>
                <ul class="list-disc pl-5 space-y-0.5 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header & Tombol Tambah --}}
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                <div class="flex items-start sm:items-center gap-3">

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-base sm:text-xl font-extrabold text-slate-950 tracking-tight">
                                Manajemen User
                            </h1>

                            @if ($isUnlimited)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 tabular-nums">
                                    {{ $currentUser }} User · Unlimited
                                </span>
                            @elseif ($sisaUser > 0)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $sisaUser <= 1 ? 'bg-amber-50 text-amber-800 border-amber-300' : 'bg-slate-100 text-slate-700 border-slate-200' }} border tabular-nums">
                                    {{ $currentUser }}/{{ $limitUser }} User · Sisa {{ $sisaUser }}
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200 tabular-nums">
                                    {{ $currentUser }}/{{ $limitUser }} User · Penuh
                                </span>
                            @endif
                        </div>
                        <p class="hidden sm:block text-xs sm:text-sm text-slate-500 mt-0.5 font-medium">
                            Kelola akun kasir, admin, dan penempatan cabang toko.
                        </p>
                    </div>
                </div>

                <div class="shrink-0">
                    @if ($canAddUser)
                        <button data-modal-target="crud-modal" data-modal-toggle="crud-modal" type="button"
                            class="touch-manipulation w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold px-4 sm:px-5 py-2.5 rounded-xl text-sm shadow-sm transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Tambah User</span>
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

        {{-- Auto open modal tambah hanya jika error berasal dari form tambah user --}}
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

        {{-- Tabel Daftar User --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 bg-slate-50/60 flex items-center justify-between">
                <h2 class="text-sm sm:text-base font-bold text-slate-900">Daftar Pengguna</h2>
                @if (!$isUnlimited)
                    <span class="text-xs font-bold text-slate-600 tabular-nums">
                        Sisa {{ $sisaUser }} Slot
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 sm:px-5 py-3.5 text-center w-12">No</th>
                            <th class="px-4 sm:px-5 py-3.5 hidden sm:table-cell">Nama Pemilik</th>
                            <th class="px-4 sm:px-5 py-3.5">Nama &amp; Akun</th>
                            <th class="px-4 sm:px-5 py-3.5 hidden sm:table-cell">Username</th>
                            <th class="px-4 sm:px-5 py-3.5 text-center hidden md:table-cell">Password</th>
                            <th class="px-4 sm:px-5 py-3.5 text-center">Role</th>
                            <th class="px-4 sm:px-5 py-3.5 hidden sm:table-cell">Cabang</th>
                            <th class="px-4 sm:px-5 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 text-xs sm:text-sm">
                        @forelse ($users as $user)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-4 sm:px-5 py-3.5 text-center font-semibold text-slate-500 tabular-nums">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-4 sm:px-5 py-3.5 font-medium text-slate-700 hidden sm:table-cell">
                                    {{ $user->tenant->nama_pemilik ?? '-' }}
                                </td>

                                <td class="px-4 sm:px-5 py-3.5">
                                    <div class="font-bold text-slate-950">{{ $user->name }}</div>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1 sm:hidden">
                                        <span class="text-[11px] text-slate-600 font-mono">
                                            <span>@</span>{{ $user->username }}
                                        </span>
                                        <span class="text-slate-300">•</span>
                                        <span class="text-[11px] font-medium text-slate-600 truncate max-w-[130px]">
                                            {{ $user->cabang->nama_cabang ?? 'Pusat' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-4 sm:px-5 py-3.5 text-slate-700 font-semibold font-mono hidden sm:table-cell">
                                    {{ $user->username }}
                                </td>

                                <td
                                    class="px-4 sm:px-5 py-3.5 text-center text-slate-400 hidden md:table-cell tracking-widest select-none">
                                    ••••••
                                </td>

                                <td class="px-4 sm:px-5 py-3.5 text-center">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 text-[11px] sm:text-xs font-bold rounded-lg
                                        {{ $user->role === 'super_admin' ? 'bg-red-50 text-red-700 border border-red-200' : '' }}
                                        {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-700 border border-purple-200' : '' }}
                                        {{ $user->role === 'user' ? 'bg-blue-50 text-blue-700 border border-blue-200' : '' }}">
                                        {{ $user->role === 'super_admin' ? 'Owner' : ($user->role === 'user' ? 'Kasir' : ucfirst($user->role)) }}
                                    </span>
                                </td>

                                <td class="px-4 sm:px-5 py-3.5 text-slate-700 hidden sm:table-cell">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $user->cabang->nama_cabang ?? '-' }}
                                        @if ($user->cabang && is_null($user->cabang->tenant_id))
                                            <span class="text-slate-500 ml-1">(Pusat)</span>
                                        @endif
                                    </span>
                                </td>

                                <td class="px-4 sm:px-5 py-3.5">
                                    <div class="flex items-center justify-center gap-1.5 sm:gap-2">
                                        {{-- Tombol Reset --}}
                                        <button type="button" data-modal-target="reset-modal-{{ $user->id }}"
                                            data-modal-toggle="reset-modal-{{ $user->id }}" title="Reset Password"
                                            class="touch-manipulation w-8 h-8 flex items-center justify-center bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-xl transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                            </svg>
                                        </button>

                                        {{-- Tombol Edit --}}
                                        <button type="button" data-modal-target="edit-modal-{{ $user->id }}"
                                            data-modal-toggle="edit-modal-{{ $user->id }}" title="Edit User"
                                            class="touch-manipulation w-8 h-8 flex items-center justify-center bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 rounded-xl transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2 2 0 112.828 2.828L11.828 13.828a2 2 0 01-1.414.586H9v-2z" />
                                            </svg>
                                        </button>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus User"
                                                class="touch-manipulation w-8 h-8 flex items-center justify-center bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 rounded-xl transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a2 2 0 012 2v0a2 2 0 01-2 2H7a2 2 0 01-2-2v0a2 2 0 012-2h10z" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="text-center py-12 text-slate-500 text-xs sm:text-sm font-medium">
                                    Belum ada data user terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ==================== MODAL RESET PASSWORD & EDIT USER ==================== --}}
        @foreach ($users as $user)
            @php $selectedEditRole = old('role', $user->role); @endphp

            {{-- MODAL RESET PASSWORD --}}
            <form method="POST" action="{{ route('users.reset-password', $user->id) }}" class="modal-submit-form">
                @csrf
                <div id="reset-modal-{{ $user->id }}" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-[100] items-center justify-center bg-slate-900/60 p-4">
                    <div
                        class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden my-auto">
                        <div class="px-5 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50/60">
                            <h3 class="text-base font-extrabold text-slate-950">Reset Password</h3>
                            <button type="button" data-modal-toggle="reset-modal-{{ $user->id }}"
                                class="w-8 h-8 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors text-lg leading-none">&times;</button>
                        </div>

                        <div class="p-4 sm:p-6 space-y-4 max-h-[78vh] overflow-y-auto">
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-base shrink-0">
                                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-950 truncate">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-600 font-mono">
                                        <span>@</span>{{ $user->username }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label for="reset_password_{{ $user->id }}"
                                    class="block text-sm font-bold text-slate-900 mb-1.5">
                                    Password Baru <span class="text-slate-400 font-normal">(opsional)</span>
                                </label>
                                <input type="text" id="reset_password_{{ $user->id }}" name="password"
                                    minlength="6" autocomplete="new-password"
                                    placeholder="Kosongkan untuk password otomatis"
                                    class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium placeholder:text-slate-400 placeholder:font-normal focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                                <p class="text-xs text-slate-500 mt-1.5">
                                    Jika dikosongkan, sistem membuat password acak (min. 6 karakter jika diisi manual).
                                </p>
                            </div>

                            <div
                                class="pt-3 border-t border-slate-200 flex flex-col-reverse sm:flex-row justify-end gap-2.5">
                                <button type="button" data-modal-toggle="reset-modal-{{ $user->id }}"
                                    class="touch-manipulation w-full sm:w-auto px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors text-center">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="touch-manipulation w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-sm shadow-sm transition-colors text-center">
                                    Reset Password
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            {{-- MODAL EDIT USER --}}
            <form method="POST" action="{{ route('users.update', $user->id) }}" class="modal-submit-form">
                @csrf
                @method('PUT')
                <div id="edit-modal-{{ $user->id }}" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-[100] items-center justify-center bg-slate-900/60 p-4">
                    <div
                        class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden my-auto">
                        <div class="px-5 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50/60">
                            <h3 class="text-base font-extrabold text-slate-950">Edit Data User</h3>
                            <button type="button" data-modal-toggle="edit-modal-{{ $user->id }}"
                                class="w-8 h-8 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors text-lg leading-none">&times;</button>
                        </div>

                        <div class="p-4 sm:p-6 space-y-4 max-h-[78vh] overflow-y-auto">
                            <div>
                                <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                    Nama Lengkap <span class="text-red-600">*</span>
                                </label>
                                <input type="text" name="name" value="{{ $user->name }}" required
                                    class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                    Username <span class="text-red-600">*</span>
                                </label>
                                <input type="text" name="username" value="{{ $user->username }}" required
                                    class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                    Role Akses <span class="text-red-600">*</span>
                                </label>
                                <select name="role" required
                                    class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-semibold focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                                    <option value="user" {{ $selectedEditRole === 'user' ? 'selected' : '' }}>
                                        Kasir / Operator
                                    </option>
                                    <option value="admin" {{ $selectedEditRole === 'admin' ? 'selected' : '' }}>
                                        Admin
                                    </option>
                                    @if ($isSuperAdmin)
                                        <option value="super_admin"
                                            {{ $selectedEditRole === 'super_admin' ? 'selected' : '' }}>
                                            Owner
                                        </option>
                                    @endif
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                    Penempatan Cabang <span class="text-red-600">*</span>
                                </label>
                                <select name="cabang_id" required
                                    class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-semibold focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                                    <option value="" disabled>Pilih Cabang</option>
                                    @foreach ($cabangs as $cabang)
                                        @php $isGudang = is_null($cabang->tenant_id); @endphp
                                        <option value="{{ $cabang->id }}"
                                            {{ $user->cabang_id == $cabang->id ? 'selected' : '' }}>
                                            {{ $cabang->nama_cabang }} {{ $isGudang ? '(Pusat)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div
                                class="pt-3 border-t border-slate-200 flex flex-col-reverse sm:flex-row justify-end gap-2.5">
                                <button type="button" data-modal-toggle="edit-modal-{{ $user->id }}"
                                    class="touch-manipulation w-full sm:w-auto px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors text-center">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="touch-manipulation w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-sm shadow-sm transition-colors text-center">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endforeach

        {{-- ==================== MODAL TAMBAH USER ==================== --}}
        <form method="POST" action="{{ route('users.register') }}" id="formTambahUser" class="modal-submit-form">
            @csrf
            <div id="crud-modal" tabindex="-1" aria-hidden="true"
                class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-[100] items-center justify-center bg-slate-900/60 p-4">
                <div
                    class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden my-auto">
                    <div class="px-5 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50/60">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-950">Tambah User Baru</h3>
                            @if (!$isUnlimited)
                                <p class="text-xs font-medium text-slate-500 mt-0.5">
                                    Sisa kuota: <span class="text-blue-600 font-bold">{{ $sisaUser }}</span>
                                    dari {{ $limitUser }} akun
                                </p>
                            @endif
                        </div>
                        <button type="button" data-modal-toggle="crud-modal"
                            class="w-8 h-8 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors text-lg leading-none">&times;</button>
                    </div>

                    <div class="p-4 sm:p-6 space-y-4 max-h-[78vh] overflow-y-auto">
                        @if ($errors->any() && old('_method') !== 'PUT')
                            <div
                                class="bg-red-50 border border-red-300 text-red-800 px-3.5 py-3 rounded-xl text-xs sm:text-sm font-medium">
                                <ul class="list-disc pl-4 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                Nama Lengkap <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="w-full bg-white border {{ $errors->has('name') ? 'border-red-400' : 'border-slate-300' }} rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                Username Login <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="username" value="{{ old('username') }}" required
                                autocomplete="username"
                                class="w-full bg-white border {{ $errors->has('username') ? 'border-red-400' : 'border-slate-300' }} rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                Password <span class="text-red-600">*</span>
                            </label>
                            <input type="password" name="password" placeholder="Minimal 6 karakter" required
                                autocomplete="new-password"
                                class="w-full bg-white border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium placeholder:text-slate-400 placeholder:font-normal focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                Ulangi Password <span class="text-red-600">*</span>
                            </label>
                            <input type="password" name="password_confirmation" required autocomplete="new-password"
                                class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-medium focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                Role Akses <span class="text-red-600">*</span>
                            </label>
                            <select name="role" required
                                class="w-full bg-white border {{ $errors->has('role') ? 'border-red-400' : 'border-slate-300' }} rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-semibold focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                                <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>
                                    Kasir / Operator
                                </option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>
                                @if ($isSuperAdmin)
                                    <option value="super_admin" {{ old('role') === 'super_admin' ? 'selected' : '' }}>
                                        Owner
                                    </option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-900 mb-1.5">
                                Penempatan Cabang <span class="text-red-600">*</span>
                            </label>
                            <select name="cabang_id" required
                                class="w-full bg-white border {{ $errors->has('cabang_id') ? 'border-red-400' : 'border-slate-300' }} rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-950 font-semibold focus:ring-4 focus:ring-blue-600/15 focus:border-blue-600 outline-none">
                                <option value="" disabled {{ old('cabang_id') ? '' : 'selected' }}>
                                    Pilih Cabang
                                </option>
                                @foreach ($cabangs as $cabang)
                                    @php $isGudang = is_null($cabang->tenant_id); @endphp
                                    <option value="{{ $cabang->id }}"
                                        {{ old('cabang_id') == $cabang->id ? 'selected' : '' }}>
                                        {{ $cabang->nama_cabang }} {{ $isGudang ? '(Pusat)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex flex-col-reverse sm:flex-row justify-end gap-2.5">
                            <button type="button" data-modal-toggle="crud-modal"
                                class="touch-manipulation w-full sm:w-auto px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors text-center">
                                Batal
                            </button>
                            <button type="submit"
                                class="touch-manipulation w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl text-sm shadow-sm transition-colors text-center">
                                Simpan User
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>

    <script>
        function copyGeneratedPassword() {
            const el = document.getElementById('generatedPassText');
            const btn = document.getElementById('btnCopyPass');
            if (!el) return;

            const text = el.textContent.trim();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function() {
                    if (btn) {
                        btn.textContent = 'Tersalin';
                        setTimeout(() => btn.textContent = 'Salin', 1800);
                    }
                }).catch(() => {});
            }
        }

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
