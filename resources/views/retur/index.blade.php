@extends('layouts.app')

@section('title', 'Daftar Retur')

@section('container')
    <div class="w-full max-w-full overflow-x-hidden space-y-4 sm:space-y-5 pb-20 mt-3 sm:mt-5">

        {{-- Header --}}
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-950 tracking-tight">
                        Daftar Retur
                    </h1>
                    <p class="hidden sm:block text-xs sm:text-sm text-slate-500 mt-0.5 font-medium">
                        Kelola dan tinjau pengajuan retur barang dari cabang.
                    </p>
                </div>
                @if (method_exists($returs, 'total'))
                    <span class="text-xs font-bold text-slate-600 tabular-nums">
                        {{ $returs->total() }} Pengajuan
                    </span>
                @endif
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

        {{-- Daftar Retur --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-5 py-3.5 border-b border-slate-200 bg-slate-50/60 flex items-center justify-between">
                <h2 class="text-sm sm:text-base font-bold text-slate-900">Pengajuan Retur</h2>
                @if (method_exists($returs, 'total'))
                    <span class="hidden lg:inline text-xs font-bold text-slate-600 tabular-nums">
                        Total: {{ $returs->total() }}
                    </span>
                @endif
            </div>

            {{-- Desktop Table --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead
                        class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5 text-center w-12">No</th>
                            <th class="px-5 py-3.5">Kode Retur</th>
                            <th class="px-5 py-3.5">Cabang</th>
                            <th class="px-5 py-3.5">Diajukan Oleh</th>
                            <th class="px-5 py-3.5 text-right">Total Refund</th>
                            <th class="px-5 py-3.5 text-center">Status</th>
                            <th class="px-5 py-3.5">Waktu</th>
                            <th class="px-5 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 text-sm">
                        @forelse($returs as $r)
                            @php
                                $nomorUrut =
                                    method_exists($returs, 'firstItem') && $returs->firstItem()
                                        ? $returs->firstItem() + $loop->index
                                        : $loop->iteration;

                                $statusMeta = match ($r->status) {
                                    'pending' => [
                                        'class' => 'bg-amber-50 text-amber-800 border-amber-300',
                                        'label' => 'Pending',
                                    ],
                                    'approved' => [
                                        'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'label' => 'Disetujui',
                                    ],
                                    default => [
                                        'class' => 'bg-red-50 text-red-700 border-red-200',
                                        'label' => 'Ditolak',
                                    ],
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-3.5 text-center text-slate-500 font-semibold tabular-nums">
                                    {{ $nomorUrut }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="font-mono text-xs font-bold text-slate-900 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200">
                                        {{ $r->kode_retur }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 font-bold text-slate-950">
                                    {{ $r->cabang->nama_cabang ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 font-medium">
                                    {{ $r->user->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-slate-950 tabular-nums">
                                    Rp {{ number_format($r->total_refund ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $statusMeta['class'] }}">
                                        {{ $statusMeta['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 text-xs font-medium tabular-nums">
                                    {{ optional($r->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <a href="{{ route('admin.retur.show', $r->id) }}"
                                        class="inline-flex items-center justify-center px-3.5 py-1.5 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-800 hover:bg-slate-50 hover:border-blue-600 hover:text-blue-600 transition-colors">
                                        Tinjau
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-12 text-center text-slate-500 text-sm font-medium">
                                    Belum ada pengajuan retur.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block lg:hidden p-3.5 space-y-3 bg-slate-50/50">
                @forelse($returs as $r)
                    @php
                        $statusMeta = match ($r->status) {
                            'pending' => [
                                'class' => 'bg-amber-50 text-amber-800 border-amber-300',
                                'label' => 'Pending',
                            ],
                            'approved' => [
                                'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                'label' => 'Disetujui',
                            ],
                            default => [
                                'class' => 'bg-red-50 text-red-700 border-red-200',
                                'label' => 'Ditolak',
                            ],
                        };
                    @endphp
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm space-y-3">
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-200/80">
                            <span
                                class="font-mono text-xs font-bold text-slate-900 bg-slate-100 px-2.5 py-0.5 rounded-lg border border-slate-200">
                                {{ $r->kode_retur }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $statusMeta['class'] }}">
                                {{ $statusMeta['label'] }}
                            </span>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-950 text-sm">
                                {{ $r->cabang->nama_cabang ?? '-' }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                {{ $r->user->name ?? '-' }} &bull;
                                {{ optional($r->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M, H:i') ?? '-' }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-2.5 border-t border-slate-200/80">
                            <div>
                                <p class="text-[11px] font-semibold text-slate-500">Total Refund</p>
                                <p class="font-extrabold text-slate-950 text-sm tabular-nums">
                                    Rp {{ number_format($r->total_refund ?? 0, 0, ',', '.') }}
                                </p>
                            </div>

                            <a href="{{ route('admin.retur.show', $r->id) }}"
                                class="touch-manipulation inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm transition-colors">
                                Tinjau
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-xs font-medium text-slate-500">
                        Belum ada pengajuan retur.
                    </div>
                @endforelse
            </div>

            @if (method_exists($returs, 'hasPages') && $returs->hasPages())
                <div class="px-4 sm:px-5 py-3.5 border-t border-slate-200 bg-white">
                    {{ $returs->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
