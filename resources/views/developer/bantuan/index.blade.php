@extends('layouts.app')

@section('title', 'Masukan & Bantuan Pelanggan')

@section('container')
    <div class="w-full space-y-3" x-data="{
        replyModalOpen: false,
        detailModalOpen: false,
        selectedTicket: null,
        openReply(ticket) {
            this.selectedTicket = ticket;
            this.replyModalOpen = true;
        },
        openDetail(ticket) {
            this.selectedTicket = ticket;
            this.detailModalOpen = true;
        }
    }">
        {{-- Header Halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Masukan &amp; Bantuan Pelanggan</h1>
                <p class="mt-0.5 text-sm text-gray-500">
                    Kelola laporan kendala sistem, selisih data, dan usulan fitur dari seluruh toko.
                </p>
            </div>
        </div>

        {{-- Alert Notifikasi --}}
        @if (session('success'))
            <div
                class="flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span class="material-symbols-outlined text-[20px] text-emerald-600 shrink-0">check_circle</span>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <span class="material-symbols-outlined text-[20px] text-rose-600 shrink-0">error</span>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-inside list-disc space-y-0.5 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Ringkasan Statistik --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="rounded-xl border border-gray-200 bg-white p-3.5">
                <p class="text-xs font-medium text-gray-500">Total Tiket</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-3.5">
                <p class="text-xs font-medium text-gray-500">Menunggu</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['menunggu'] }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-3.5">
                <p class="text-xs font-medium text-gray-500">Diproses</p>
                <p class="mt-1 text-2xl font-bold text-[#1d62fb]">{{ $stats['diproses'] }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-3.5">
                <p class="text-xs font-medium text-gray-500">Selesai</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['selesai'] }}</p>
            </div>
        </div>

        {{-- Card Utama: Filter & Daftar Tiket --}}
        <div class="rounded-xl border border-gray-200 bg-white overflow-hidden">
            {{-- Filter Bar --}}
            <div class="p-3 border-b border-gray-200 bg-gray-50/60">
                <form method="GET" action="{{ route('developer.bantuan.index') }}"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                    <div class="relative">
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="Cari judul atau isi laporan..."
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#1d62fb] focus:ring-2 focus:ring-[#1d62fb]/20">
                    </div>

                    <select name="tenant_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-[#1d62fb] focus:ring-2 focus:ring-[#1d62fb]/20">
                        <option value="">Semua Toko</option>
                        @foreach ($tenants as $t)
                            <option value="{{ $t->getKey() }}"
                                {{ (string) request('tenant_id') === (string) $t->getKey() ? 'selected' : '' }}>
                                {{ $t->nama_toko }}
                            </option>
                        @endforeach
                    </select>

                    <select name="kategori"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-[#1d62fb] focus:ring-2 focus:ring-[#1d62fb]/20">
                        <option value="">Semua Kategori</option>
                        <option value="bug" {{ request('kategori') === 'bug' ? 'selected' : '' }}>Bug / Error Sistem
                        </option>
                        <option value="selisih_data" {{ request('kategori') === 'selisih_data' ? 'selected' : '' }}>Selisih
                            Saldo / Transaksi</option>
                        <option value="request_fitur" {{ request('kategori') === 'request_fitur' ? 'selected' : '' }}>
                            Request Menu / Fitur</option>
                        <option value="lainnya" {{ request('kategori') === 'lainnya' ? 'selected' : '' }}>Pertanyaan /
                            Lainnya</option>
                    </select>

                    <select name="status"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-[#1d62fb] focus:ring-2 focus:ring-[#1d62fb]/20">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="flex-1 rounded-lg bg-[#1d62fb] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition">
                            Filter
                        </button>
                        @if (request()->hasAny(['q', 'tenant_id', 'kategori', 'status']))
                            <a href="{{ route('developer.bantuan.index') }}"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Desktop --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase text-gray-600">
                        <tr>
                            <th class="px-3 py-2.5">Tiket &amp; Toko</th>
                            <th class="px-3 py-2.5">Kategori</th>
                            <th class="px-3 py-2.5">Judul &amp; Deskripsi</th>
                            <th class="px-3 py-2.5">Status</th>
                            <th class="px-3 py-2.5">Waktu</th>
                            <th class="px-3 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($tickets as $ticket)
                            @php
                                $statusBadge = match ($ticket->status) {
                                    'diproses' => 'bg-blue-50 text-[#1d62fb] border-blue-200',
                                    'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                                };
                                $kategoriBadge = match ($ticket->kategori) {
                                    'bug' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'selisih_data' => 'bg-orange-50 text-orange-700 border-orange-200',
                                    'request_fitur' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    default => 'bg-gray-100 text-gray-700 border-gray-200',
                                };
                                $ticketPayload = [
                                    'id' => $ticket->id,
                                    'toko' => $ticket->tenant->nama_toko ?? 'Tenant #' . $ticket->tenant_id,
                                    'pelapor' =>
                                        ($ticket->user->name ?? 'User') .
                                        ' (' .
                                        ucfirst(str_replace('_', ' ', $ticket->user->role ?? '-')) .
                                        ')',
                                    'kategori' => $ticket->kategori_label,
                                    'halaman' => $ticket->halaman,
                                    'judul' => $ticket->judul,
                                    'deskripsi' => $ticket->deskripsi,
                                    'lampiran' => $ticket->lampiran ? asset('storage/' . $ticket->lampiran) : null,
                                    'status' => $ticket->status,
                                    'status_label' => $ticket->status_label,
                                    'balasan_admin' => $ticket->balasan_admin ?? '',
                                    'dibalas_pada' => $ticket->dibalas_pada
                                        ? $ticket->dibalas_pada->format('d M Y, H:i') . ' WIB'
                                        : null,
                                    'created_at' => $ticket->created_at->format('d M Y, H:i') . ' WIB',
                                    'reply_url' => route('developer.bantuan.reply', $ticket->id),
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="px-3 py-2.5 align-top">
                                    <div class="font-semibold text-gray-900">
                                        #{{ $ticket->id }} &bull;
                                        {{ $ticket->tenant->nama_toko ?? 'Tenant #' . $ticket->tenant_id }}
                                    </div>
                                    <div class="mt-0.5 text-xs text-gray-500">
                                        {{ $ticket->user->name ?? 'User' }}
                                        ({{ ucfirst(str_replace('_', ' ', $ticket->user->role ?? '-')) }})
                                    </div>
                                </td>
                                <td class="px-3 py-2.5 align-top">
                                    <span
                                        class="inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-medium {{ $kategoriBadge }}">
                                        {{ $ticket->kategori_label }}
                                    </span>
                                    @if ($ticket->halaman)
                                        <div class="mt-1 text-xs text-gray-500">Menu: {{ $ticket->halaman }}</div>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 align-top max-w-md">
                                    <div class="font-semibold text-gray-900">{{ $ticket->judul }}</div>
                                    <p class="mt-0.5 text-xs text-gray-600 line-clamp-2">{{ $ticket->deskripsi }}</p>
                                    <div class="mt-1.5 flex items-center gap-3">
                                        @if ($ticket->lampiran)
                                            <a href="{{ asset('storage/' . $ticket->lampiran) }}" target="_blank"
                                                class="inline-flex items-center gap-1 text-xs font-medium text-[#1d62fb] hover:underline">
                                                <span class="material-symbols-outlined text-[15px]">image</span>
                                                Lampiran
                                            </a>
                                        @endif
                                        @if ($ticket->balasan_admin)
                                            <span
                                                class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700">
                                                <span class="material-symbols-outlined text-[15px]">check</span>
                                                Sudah dibalas
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-2.5 align-top whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $statusBadge }}">
                                        {{ $ticket->status_label }}
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 align-top whitespace-nowrap text-xs text-gray-500">
                                    {{ $ticket->created_at->format('d M Y') }}<br>
                                    {{ $ticket->created_at->format('H:i') }} WIB
                                </td>
                                <td class="px-3 py-2.5 align-top whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click='openDetail(@json($ticketPayload))'
                                            class="rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                            Detail
                                        </button>
                                        <button type="button" @click='openReply(@json($ticketPayload))'
                                            class="rounded-lg bg-[#1d62fb] px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                                            Balas
                                        </button>
                                        <form action="{{ route('developer.bantuan.destroy', $ticket->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus tiket #{{ $ticket->id }} secara permanen?')"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-100">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-12 text-center">
                                    <p class="text-sm font-semibold text-gray-700">Belum ada laporan atau masukan</p>
                                    <p class="mt-0.5 text-xs text-gray-500">Semua tiket dari toko akan tampil di tabel ini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Kartu Mobile --}}
            <div class="md:hidden divide-y divide-gray-200">
                @forelse ($tickets as $ticket)
                    @php
                        $statusBadge = match ($ticket->status) {
                            'diproses' => 'bg-blue-50 text-[#1d62fb] border-blue-200',
                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                        };
                        $kategoriBadge = match ($ticket->kategori) {
                            'bug' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'selisih_data' => 'bg-orange-50 text-orange-700 border-orange-200',
                            'request_fitur' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            default => 'bg-gray-100 text-gray-700 border-gray-200',
                        };
                        $ticketPayload = [
                            'id' => $ticket->id,
                            'toko' => $ticket->tenant->nama_toko ?? 'Tenant #' . $ticket->tenant_id,
                            'pelapor' =>
                                ($ticket->user->name ?? 'User') .
                                ' (' .
                                ucfirst(str_replace('_', ' ', $ticket->user->role ?? '-')) .
                                ')',
                            'kategori' => $ticket->kategori_label,
                            'halaman' => $ticket->halaman,
                            'judul' => $ticket->judul,
                            'deskripsi' => $ticket->deskripsi,
                            'lampiran' => $ticket->lampiran ? asset('storage/' . $ticket->lampiran) : null,
                            'status' => $ticket->status,
                            'status_label' => $ticket->status_label,
                            'balasan_admin' => $ticket->balasan_admin ?? '',
                            'dibalas_pada' => $ticket->dibalas_pada
                                ? $ticket->dibalas_pada->format('d M Y, H:i') . ' WIB'
                                : null,
                            'created_at' => $ticket->created_at->format('d M Y, H:i') . ' WIB',
                            'reply_url' => route('developer.bantuan.reply', $ticket->id),
                        ];
                    @endphp
                    <div class="p-3.5 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="text-xs font-bold text-gray-900">
                                    #{{ $ticket->id }} &bull;
                                    {{ $ticket->tenant->nama_toko ?? 'Tenant #' . $ticket->tenant_id }}
                                </span>
                                <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                    <span
                                        class="rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $kategoriBadge }}">
                                        {{ $ticket->kategori_label }}
                                    </span>
                                    @if ($ticket->halaman)
                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-[11px] text-gray-600">
                                            {{ $ticket->halaman }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <span
                                class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold shrink-0 {{ $statusBadge }}">
                                {{ $ticket->status_label }}
                            </span>
                        </div>

                        <div>
                            <h3 class="text-sm font-bold text-gray-900">{{ $ticket->judul }}</h3>
                            <p class="mt-0.5 text-xs text-gray-600 line-clamp-2">{{ $ticket->deskripsi }}</p>
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-gray-500 pt-1">
                            <span>{{ $ticket->user->name ?? 'User' }}</span>
                            <span>{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <button type="button" @click='openDetail(@json($ticketPayload))'
                                class="flex-1 rounded-lg border border-gray-300 bg-white py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                Detail
                            </button>
                            <button type="button" @click='openReply(@json($ticketPayload))'
                                class="flex-1 rounded-lg bg-[#1d62fb] py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                                Balas
                            </button>
                            <form action="{{ route('developer.bantuan.destroy', $ticket->id) }}" method="POST"
                                onsubmit="return confirm('Hapus tiket #{{ $ticket->id }} secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-100">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="text-sm font-semibold text-gray-700">Belum ada laporan atau masukan</p>
                        <p class="mt-0.5 text-xs text-gray-500">Semua tiket dari toko akan tampil di sini.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($tickets->hasPages())
                <div class="px-3 py-2.5 border-t border-gray-200 bg-gray-50/50">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>

        {{-- Modal Detail Tiket --}}
        <div x-show="detailModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4"
            @keydown.escape.window="detailModalOpen = false">
            <div @click.outside="detailModalOpen = false"
                class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white shadow-xl overflow-hidden">
                <div class="flex items-center justify-between border-b border-gray-200 px-5 py-3.5">
                    <h3 class="text-base font-bold text-gray-900"
                        x-text="selectedTicket ? 'Detail Tiket #' + selectedTicket.id : 'Detail Tiket'"></h3>
                    <button type="button" @click="detailModalOpen = false"
                        class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <div class="p-5 space-y-3 text-sm" x-show="selectedTicket">
                    <div class="grid grid-cols-2 gap-2 rounded-xl bg-gray-50 p-3 text-xs">
                        <div>
                            <span class="text-gray-500">Toko:</span>
                            <p class="font-semibold text-gray-900" x-text="selectedTicket?.toko"></p>
                        </div>
                        <div>
                            <span class="text-gray-500">Pelapor:</span>
                            <p class="font-semibold text-gray-900" x-text="selectedTicket?.pelapor"></p>
                        </div>
                        <div>
                            <span class="text-gray-500">Kategori:</span>
                            <p class="font-semibold text-gray-900" x-text="selectedTicket?.kategori"></p>
                        </div>
                        <div>
                            <span class="text-gray-500">Status:</span>
                            <p class="font-semibold text-gray-900" x-text="selectedTicket?.status_label"></p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-500">Judul</p>
                        <p class="mt-0.5 font-bold text-gray-900" x-text="selectedTicket?.judul"></p>
                    </div>

                    <template x-if="selectedTicket?.halaman">
                        <div>
                            <p class="text-xs font-medium text-gray-500">Menu / Halaman Terkait</p>
                            <p class="mt-0.5 text-gray-800" x-text="selectedTicket?.halaman"></p>
                        </div>
                    </template>

                    <div>
                        <p class="text-xs font-medium text-gray-500">Deskripsi Lengkap</p>
                        <p class="mt-1 whitespace-pre-line rounded-xl border border-gray-200 bg-gray-50/60 p-3 text-xs sm:text-sm text-gray-800"
                            x-text="selectedTicket?.deskripsi"></p>
                    </div>

                    <template x-if="selectedTicket?.lampiran">
                        <div>
                            <a :href="selectedTicket?.lampiran" target="_blank"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-[#1d62fb] hover:bg-gray-50">
                                <span class="material-symbols-outlined text-[16px]">image</span>
                                Buka Screenshot Lampiran
                            </a>
                        </div>
                    </template>

                    <template x-if="selectedTicket?.balasan_admin">
                        <div class="rounded-xl border border-blue-200 bg-blue-50/70 p-3">
                            <p class="text-xs font-bold text-[#1d62fb]">Balasan Developer</p>
                            <p class="mt-1 whitespace-pre-line text-xs sm:text-sm text-gray-800"
                                x-text="selectedTicket?.balasan_admin"></p>
                        </div>
                    </template>
                </div>

                <div class="flex justify-end gap-2 border-t border-gray-200 bg-gray-50 px-5 py-3">
                    <button type="button" @click="detailModalOpen = false"
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                        Tutup
                    </button>
                    <button type="button" @click="detailModalOpen = false; replyModalOpen = true"
                        class="rounded-lg bg-[#1d62fb] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                        Tindak Lanjut / Balas
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal Balas & Ubah Status --}}
        <div x-show="replyModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4"
            @keydown.escape.window="replyModalOpen = false">
            <div @click.outside="replyModalOpen = false"
                class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white shadow-xl overflow-hidden">
                <div class="flex items-center justify-between border-b border-gray-200 px-5 py-3.5">
                    <h3 class="text-base font-bold text-gray-900"
                        x-text="selectedTicket ? 'Tindak Lanjut Tiket #' + selectedTicket.id : 'Tindak Lanjut Tiket'"></h3>
                    <button type="button" @click="replyModalOpen = false"
                        class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <form :action="selectedTicket?.reply_url" method="POST" id="modalReplyForm" class="p-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="rounded-xl bg-gray-50 p-3 text-xs">
                        <p class="font-bold text-gray-900" x-text="selectedTicket?.judul"></p>
                        <p class="mt-0.5 text-gray-500" x-text="selectedTicket?.toko + ' • ' + selectedTicket?.pelapor">
                        </p>
                    </div>

                    <div>
                        <label for="modal_status" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Status Penanganan
                        </label>
                        <select id="modal_status" name="status" x-model="selectedTicket.status"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-[#1d62fb] focus:ring-2 focus:ring-[#1d62fb]/20">
                            <option value="menunggu">Menunggu</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>

                    <div>
                        <label for="modal_balasan" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Balasan / Catatan untuk Toko
                        </label>
                        <textarea id="modal_balasan" name="balasan_admin" rows="4" maxlength="3000"
                            x-model="selectedTicket.balasan_admin"
                            placeholder="Tulis penjelasan perbaikan bug, solusi, atau informasi rilis fitur..."
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[#1d62fb] focus:ring-2 focus:ring-[#1d62fb]/20"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                        <button type="button" @click="replyModalOpen = false"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" id="btnModalSubmitReply"
                            class="rounded-lg bg-[#1d62fb] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-60 disabled:cursor-not-allowed">
                            Simpan &amp; Kirim Balasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('modalReplyForm')?.addEventListener('submit', function() {
            const btn = document.getElementById('btnModalSubmitReply');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
            }
        });
    </script>
@endsection
