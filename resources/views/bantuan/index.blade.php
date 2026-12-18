@php
    $isAdminLayout = in_array(auth()->user()->role ?? '', ['super_admin', 'admin'], true);
    $activeLayout = $isAdminLayout ? 'layouts.app' : 'layouts.frontend.app';
    $defaultMobileTab = request()->hasAny(['kategori', 'status', 'page']) ? 'riwayat' : 'lapor';
@endphp

@extends($activeLayout)

@section('title', 'Masukan & Bantuan')

@section('container')
    <div x-data="{ mobileTab: '{{ $defaultMobileTab }}' }"
        class="{{ $isAdminLayout ? 'mx-auto max-w-6xl px-4 py-6 sm:px-6' : 'w-full pb-24' }} space-y-4">

        {{-- Alert Notifikasi --}}
        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div
                class="bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-xl text-xs sm:text-sm">
                <p class="font-bold">Periksa kembali isian:</p>
                <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tab Navigasi Mobile --}}
        <div class="lg:hidden grid grid-cols-2 bg-slate-100 p-1 rounded-xl border border-slate-300">
            <button type="button" @click="mobileTab = 'lapor'"
                :class="mobileTab === 'lapor' ? 'bg-[#1d62fb] text-white font-bold' : 'text-slate-700 font-semibold'"
                class="py-2 px-3 rounded-lg text-xs">
                Lapor
            </button>
            <button type="button" @click="mobileTab = 'riwayat'"
                :class="mobileTab === 'riwayat' ? 'bg-[#1d62fb] text-white font-bold' : 'text-slate-700 font-semibold'"
                class="py-2 px-3 rounded-lg text-xs flex items-center justify-center gap-1.5">
                <span>Riwayat</span>
                <span :class="mobileTab === 'riwayat' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-800'"
                    class="px-1.5 py-0.5 rounded text-[10px] font-bold tabular-nums">
                    {{ $stats['total'] }}
                </span>
            </button>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 items-start">
            {{-- Kolom Kiri: Form Laporan --}}
            <div class="lg:col-span-5" :class="mobileTab === 'lapor' ? 'block' : 'hidden lg:block'">
                <form id="ticketForm" action="{{ route('bantuan.store') }}" method="POST" enctype="multipart/form-data"
                    class="bg-white rounded-xl border border-slate-300 divide-y divide-slate-200 overflow-hidden">
                    @csrf

                    {{-- Header Form --}}
                    <div class="px-4 py-3.5 sm:px-5 flex items-center justify-between gap-2 bg-slate-100/80">
                        <h1 class="text-base font-extrabold text-slate-900 tracking-tight">
                            Masukan &amp; Bantuan
                        </h1>
                        <span
                            class="hidden lg:inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-md bg-slate-900 text-white tabular-nums">
                            {{ $stats['total'] }} Tiket
                        </span>
                    </div>

                    {{-- Input Form --}}
                    <div class="p-4 sm:p-5 space-y-4">
                        <div>
                            <label for="kategori" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Jenis Laporan <span class="text-rose-600">*</span>
                            </label>
                            <select id="kategori" name="kategori" required
                                class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1d62fb]/20 focus:border-[#1d62fb]">
                                <option value="bug" {{ old('kategori') === 'bug' ? 'selected' : '' }}>
                                    Bug / Error Sistem
                                </option>
                                <option value="selisih_data" {{ old('kategori') === 'selisih_data' ? 'selected' : '' }}>
                                    Selisih Saldo / Transaksi
                                </option>
                                <option value="request_fitur" {{ old('kategori') === 'request_fitur' ? 'selected' : '' }}>
                                    Request Menu / Fitur Baru
                                </option>
                                <option value="lainnya" {{ old('kategori') === 'lainnya' ? 'selected' : '' }}>
                                    Pertanyaan / Lainnya
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="judul" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Judul Laporan <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required
                                maxlength="150" placeholder="Contoh: Saldo kas tidak berkurang saat tarik tunai"
                                class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1d62fb]/20 focus:border-[#1d62fb]">
                        </div>

                        <div>
                            <label for="halaman" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Menu / Halaman <span class="font-normal text-slate-500">(Opsional)</span>
                            </label>
                            <input type="text" id="halaman" name="halaman" value="{{ old('halaman') }}"
                                maxlength="100" placeholder="Contoh: Transaksi Bank, POS, Retur"
                                class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1d62fb]/20 focus:border-[#1d62fb]">
                        </div>

                        <div>
                            <label for="deskripsi" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Detail Kendala / Usulan <span class="text-rose-600">*</span>
                            </label>
                            <textarea id="deskripsi" name="deskripsi" rows="4" required maxlength="3000"
                                placeholder="Tuliskan kronologi kejadian, nominal transaksi, atau alur menu yang diinginkan..."
                                class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1d62fb]/20 focus:border-[#1d62fb]">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div>
                            <label for="lampiran" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Screenshot / Foto <span class="font-normal text-slate-500">(Maks. 2 MB)</span>
                            </label>
                            <input type="file" id="lampiran" name="lampiran" accept=".jpg,.jpeg,.png,.webp"
                                class="w-full cursor-pointer bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm text-slate-800 file:mr-3 file:border-0 file:border-r file:border-slate-300 file:bg-slate-200 file:px-3.5 file:py-2.5 file:text-xs file:font-bold file:text-slate-900">
                        </div>
                    </div>

                    {{-- Footer Submit --}}
                    <div class="p-4 sm:p-5 bg-slate-50">
                        <button type="submit" id="btnSubmitTicket"
                            class="w-full bg-[#1d62fb] hover:bg-blue-700 text-white font-bold py-3 rounded-lg text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                            <span id="btnSubmitText">Kirim Laporan</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kolom Kanan: Daftar Riwayat --}}
            <div class="lg:col-span-7" :class="mobileTab === 'riwayat' ? 'block' : 'hidden lg:block'">
                <div class="bg-white rounded-xl border border-slate-300 divide-y divide-slate-200 overflow-hidden">
                    {{-- Header Riwayat & Filter --}}
                    <div
                        class="px-4 py-3.5 sm:px-5 flex flex-col gap-2.5 sm:flex-row sm:items-center sm:justify-between bg-slate-100/80">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900 tracking-tight">
                                {{ $isAdminLayout ? 'Riwayat Laporan Toko' : 'Riwayat Laporan Saya' }}
                            </h2>
                            <p class="text-xs font-medium text-slate-600 mt-0.5 tabular-nums">
                                Menunggu <strong class="text-amber-700">{{ $stats['menunggu'] }}</strong> &bull;
                                Diproses <strong class="text-[#1d62fb]">{{ $stats['diproses'] }}</strong> &bull;
                                Selesai <strong class="text-emerald-700">{{ $stats['selesai'] }}</strong>
                            </p>
                        </div>

                        <form method="GET" action="{{ route('bantuan.index') }}" class="flex items-center gap-2">
                            <select name="kategori" onchange="this.form.submit()"
                                class="bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-[#1d62fb]">
                                <option value="">Semua Jenis</option>
                                <option value="bug" {{ request('kategori') === 'bug' ? 'selected' : '' }}>
                                    Bug / Error
                                </option>
                                <option value="selisih_data"
                                    {{ request('kategori') === 'selisih_data' ? 'selected' : '' }}>
                                    Selisih Saldo
                                </option>
                                <option value="request_fitur"
                                    {{ request('kategori') === 'request_fitur' ? 'selected' : '' }}>
                                    Request Fitur
                                </option>
                                <option value="lainnya" {{ request('kategori') === 'lainnya' ? 'selected' : '' }}>
                                    Lainnya
                                </option>
                            </select>

                            <select name="status" onchange="this.form.submit()"
                                class="bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-[#1d62fb]">
                                <option value="">Semua Status</option>
                                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>
                                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>
                                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                            </select>
                        </form>
                    </div>

                    {{-- List Tiket --}}
                    <div class="divide-y divide-slate-200">
                        @forelse ($tickets as $ticket)
                            @php
                                $statusBadge = match ($ticket->status) {
                                    'diproses' => 'bg-blue-100 text-blue-800 border-blue-300',
                                    'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                    default => 'bg-amber-100 text-amber-800 border-amber-300',
                                };
                                $kategoriBadge = match ($ticket->kategori) {
                                    'bug' => 'bg-rose-100 text-rose-800 border-rose-300',
                                    'selisih_data' => 'bg-orange-100 text-orange-800 border-orange-300',
                                    'request_fitur' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                                    default => 'bg-slate-200 text-slate-800 border-slate-300',
                                };
                            @endphp

                            <div class="p-4 sm:p-5 space-y-2.5 bg-white">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span
                                            class="text-[11px] font-bold px-2 py-0.5 rounded border {{ $kategoriBadge }}">
                                            {{ $ticket->kategori_label }}
                                        </span>
                                        @if ($ticket->halaman)
                                            <span
                                                class="text-[11px] font-semibold px-2 py-0.5 rounded bg-slate-100 border border-slate-300 text-slate-700">
                                                {{ $ticket->halaman }}
                                            </span>
                                        @endif
                                    </div>
                                    <span
                                        class="text-[11px] font-bold px-2.5 py-0.5 rounded border shrink-0 {{ $statusBadge }}">
                                        {{ $ticket->status_label }}
                                    </span>
                                </div>

                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">{{ $ticket->judul }}</h3>
                                    <p class="mt-1 whitespace-pre-line text-xs sm:text-sm leading-relaxed text-slate-700">
                                        {{ $ticket->deskripsi }}</p>
                                </div>

                                @if ($ticket->lampiran)
                                    <div>
                                        <a href="{{ asset('storage/' . $ticket->lampiran) }}" target="_blank"
                                            class="inline-flex items-center gap-1 text-xs font-bold text-[#1d62fb] underline">
                                            Lihat Screenshot Lampiran
                                        </a>
                                    </div>
                                @endif

                                @if ($ticket->balasan_admin)
                                    <div
                                        class="rounded-lg border-l-4 border-l-[#1d62fb] border border-blue-200 bg-blue-50/80 p-3">
                                        <p class="text-xs font-extrabold text-slate-900">
                                            Tanggapan Tim Omzetly
                                            @if ($ticket->dibalas_pada)
                                                <span class="font-medium text-slate-600 tabular-nums">&bull;
                                                    {{ $ticket->dibalas_pada->format('d M Y, H:i') }}</span>
                                            @endif
                                        </p>
                                        <p class="mt-1 whitespace-pre-line text-xs leading-relaxed text-slate-800">
                                            {{ $ticket->balasan_admin }}</p>
                                    </div>
                                @endif

                                <div
                                    class="flex items-center justify-between pt-1.5 border-t border-slate-100 text-[11px] font-medium text-slate-500 tabular-nums">
                                    <span>Oleh: {{ $ticket->user->name ?? 'User' }}
                                        ({{ ucfirst(str_replace('_', ' ', $ticket->user->role ?? '')) }})
                                    </span>
                                    <span>{{ $ticket->created_at->format('d M Y, H:i') }} WIB</span>
                                </div>
                            </div>
                        @empty
                            <div class="py-12 px-4 text-center">
                                <p class="text-sm font-bold text-slate-700">Belum ada riwayat laporan.</p>
                            </div>
                        @endforelse
                    </div>

                    @if ($tickets->hasPages())
                        <div class="px-4 py-3 bg-slate-50">
                            {{ $tickets->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('ticketForm')?.addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmitTicket');
            const txt = document.getElementById('btnSubmitText');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                if (txt) txt.textContent = 'Mengirim...';
            }
        });
    </script>
@endsection
