<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\HargaCabang;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\ProdukKonter;
use App\Models\StokHistory;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PosController extends Controller
{
    private function getHargaCustoms(int $tenantId, ?int $cabangId, ?string $tanggal = null): array
    {
        if (!$cabangId) {
            return [];
        }

        $targetDate = $tanggal ?: Carbon::today('Asia/Jakarta')->toDateString();

        return HargaCabang::query()
            ->where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->aktif($targetDate)
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->pluck('harga_jual', 'voucher_id')
            ->toArray();
    }

    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today('Asia/Jakarta')->toDateString();

        $produks = ProdukKonter::query()
            ->select(['id', 'voucher_id', 'cabang_id', 'tenant_id', 'stok'])
            ->with([
                'voucher' => function ($q) {
                    $q->select(['id', 'nama_produk', 'harga_jual', 'kategori_id'])
                        ->with('kategori:id,nama_kategori');
                },
            ])
            ->where('cabang_id', $user->cabang_id)
            ->where('tenant_id', $user->tenant_id)
            ->orderByDesc('stok')
            ->get();

        $hargaCustoms = $this->getHargaCustoms((int) $user->tenant_id, $user->cabang_id ? (int) $user->cabang_id : null, $today);

        foreach ($produks as $produk) {
            if (!$produk->voucher) {
                continue;
            }

            if (array_key_exists($produk->voucher_id, $hargaCustoms)) {
                $produk->voucher->harga_jual = (float) $hargaCustoms[$produk->voucher_id];
                $produk->voucher->is_custom_harga = true;
            } else {
                $produk->voucher->is_custom_harga = false;
            }
        }

        return view('frontend.pos.index', compact('produks'));
    }

    public function store(Request $request)
    {
        $sanitizedItems = collect($request->input('items', []))->map(function ($item) {
            $item['diskon'] = isset($item['diskon']) && $item['diskon'] !== null && $item['diskon'] !== ''
                ? (int) preg_replace('/\D/', '', (string) $item['diskon'])
                : 0;
            $item['qty'] = isset($item['qty']) ? (int) preg_replace('/\D/', '', (string) $item['qty']) : 0;
            return $item;
        })->all();

        $request->merge([
            'items' => $sanitizedItems,
            'bayar' => $request->filled('bayar') ? (int) preg_replace('/\D/', '', (string) $request->bayar) : null,
            'diskon' => $request->filled('diskon') ? (int) preg_replace('/\D/', '', (string) $request->diskon) : 0,
        ]);

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.voucher_id' => 'required|integer|exists:vouchers,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.diskon' => 'nullable|numeric|min:0',
            'bayar' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
        ]);

        $user = Auth::user();
        $today = Carbon::today('Asia/Jakarta')->toDateString();

        DB::beginTransaction();

        try {
            $totalHarga = 0;
            $totalDiskonItem = 0;
            $items = [];

            $hargaCustoms = $this->getHargaCustoms(
                (int) $user->tenant_id,
                $user->cabang_id ? (int) $user->cabang_id : null,
                $today
            );

            $requestedVoucherIds = collect($request->items)->pluck('voucher_id')->unique()->values();

            $produksByVoucher = ProdukKonter::whereIn('voucher_id', $requestedVoucherIds)
                ->where('cabang_id', $user->cabang_id)
                ->where('tenant_id', $user->tenant_id)
                ->lockForUpdate()
                ->get()
                ->keyBy('voucher_id');

            $vouchersById = Voucher::whereIn('id', $requestedVoucherIds)
                ->where(function ($q) use ($user) {
                    $q->where('tenant_id', $user->tenant_id)->orWhereNull('tenant_id');
                })
                ->select(['id', 'harga_jual'])
                ->get()
                ->keyBy('id');

            foreach ($request->items as $item) {
                $qty = (int) $item['qty'];
                $diskonItem = (float) ($item['diskon'] ?? 0);
                $voucherId = (int) $item['voucher_id'];

                $produk = $produksByVoucher->get($voucherId);
                if (!$produk || $produk->stok < $qty) {
                    throw new \Exception('Stok tidak cukup untuk salah satu produk.');
                }

                $voucher = $vouchersById->get($voucherId);
                if (!$voucher) {
                    throw new \Exception('Produk tidak ditemukan.');
                }

                $hargaSatuan = (float) ($hargaCustoms[$voucher->id] ?? $voucher->harga_jual);
                $subtotal = $hargaSatuan * $qty;

                if ($diskonItem > $subtotal) {
                    throw new \Exception('Diskon item tidak boleh melebihi subtotal.');
                }

                $totalSetelahDiskonItem = $subtotal - $diskonItem;
                $totalHarga += $subtotal;
                $totalDiskonItem += $diskonItem;

                $items[] = [
                    'voucher_id' => $voucher->id,
                    'qty' => $qty,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                    'diskon' => $diskonItem,
                    'total_setelah_diskon' => $totalSetelahDiskonItem,
                    'produk_konter' => $produk,
                ];
            }

            $diskonTambahan = (float) ($request->diskon ?? 0);
            $sisaSetelahDiskonItem = $totalHarga - $totalDiskonItem;
            $totalSetelahDiskon = $sisaSetelahDiskonItem - $diskonTambahan;

            if ($totalDiskonItem > $totalHarga) {
                throw new \Exception('Total diskon item tidak boleh melebihi total.');
            }

            if ($diskonTambahan > $sisaSetelahDiskonItem) {
                throw new \Exception('Diskon tambahan tidak boleh melebihi total setelah diskon item.');
            }

            if ($totalSetelahDiskon < 0) {
                throw new \Exception('Total tidak boleh negatif.');
            }

            $bayar = (float) $request->bayar;
            if ($bayar < $totalSetelahDiskon) {
                throw new \Exception('Nominal bayar kurang.');
            }

            $kodeTransaksi = 'TRX-' . Carbon::now('Asia/Jakarta')->format('Ymd') . '-' . strtoupper(Str::random(6));

            $penjualan = Penjualan::create([
                'kode_transaksi' => $kodeTransaksi,
                'user_id' => $user->id,
                'tenant_id' => $user->tenant_id,
                'cabang_id' => $user->cabang_id,
                'total_harga' => $totalHarga,
                'diskon' => $totalDiskonItem + $diskonTambahan,
                'total_setelah_diskon' => $totalSetelahDiskon,
                'bayar' => $bayar,
                'kembalian' => $bayar - $totalSetelahDiskon,
                'status' => 'lunas',
            ]);

            foreach ($items as $item) {
                PenjualanDetail::create([
                    'penjualan_id' => $penjualan->id,
                    'tenant_id' => $user->tenant_id,
                    'cabang_id' => $user->cabang_id,
                    'voucher_id' => $item['voucher_id'],
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                    'diskon' => $item['diskon'],
                    'total_setelah_diskon' => $item['total_setelah_diskon'],
                ]);

                $item['produk_konter']->decrement('stok', $item['qty']);

                StokHistory::create([
                    'tenant_id' => $user->tenant_id,
                    'cabang_id' => $user->cabang_id,
                    'voucher_id' => $item['voucher_id'],
                    'jenis' => 'keluar',
                    'qty' => $item['qty'],
                    'keterangan' => 'Penjualan #' . $penjualan->kode_transaksi,
                    'user_id' => $user->id,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'penjualan_id' => $penjualan->id,
                'kode_transaksi' => $penjualan->kode_transaksi,
                'kembalian' => $penjualan->kembalian,
                'message' => 'Transaksi berhasil',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function laporan(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->start_date ?? Carbon::today('Asia/Jakarta')->toDateString();
        $endDate = $request->end_date ?? Carbon::today('Asia/Jakarta')->toDateString();

        $penjualans = Penjualan::with(['details.voucher.kategori', 'user'])
            ->where('tenant_id', $user->tenant_id)
            ->where('cabang_id', $user->cabang_id)
            ->whereBetween('created_at', [
                Carbon::parse($startDate, 'Asia/Jakarta')->startOfDay(),
                Carbon::parse($endDate, 'Asia/Jakarta')->endOfDay(),
            ])
            ->orderBy('created_at', 'asc')
            ->get();

        $totalPenjualan = $penjualans->sum('total_setelah_diskon');
        $totalTransaksi = $penjualans->count();
        $totalProdukTerjual = $penjualans->sum(function ($p) {
            return $p->details->sum('qty');
        });

        return view('frontend.pos.laporan', compact(
            'penjualans',
            'totalPenjualan',
            'totalTransaksi',
            'totalProdukTerjual',
            'startDate',
            'endDate'
        ));
    }

    public function adminLaporan(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->start_date ?? Carbon::today('Asia/Jakarta')->toDateString();
        $endDate = $request->end_date ?? Carbon::today('Asia/Jakarta')->toDateString();

        $query = Penjualan::with(['details.voucher.kategori', 'user', 'cabang'])
            ->where('tenant_id', $user->tenant_id)
            ->whereBetween('created_at', [
                Carbon::parse($startDate, 'Asia/Jakarta')->startOfDay(),
                Carbon::parse($endDate, 'Asia/Jakarta')->endOfDay(),
            ]);

        if ($request->filled('cabang_id')) {
            $query->where('cabang_id', $request->cabang_id);
        }

        $penjualans = $query->orderBy('created_at', 'asc')->get();

        $totalPenjualan = $penjualans->sum('total_setelah_diskon');
        $totalTransaksi = $penjualans->count();
        $totalProdukTerjual = $penjualans->sum(function ($p) {
            return $p->details->sum('qty');
        });

        $cabangs = Cabang::where(function ($q) use ($user) {
            $q->where('tenant_id', $user->tenant_id)->orWhereNull('tenant_id');
        })->get();

        $allVouchers = Voucher::where(function ($q) use ($user) {
            $q->where('tenant_id', $user->tenant_id)->orWhereNull('tenant_id');
        })->get();

        return view('admin_pos.laporan', compact(
            'penjualans',
            'totalPenjualan',
            'totalTransaksi',
            'totalProdukTerjual',
            'startDate',
            'endDate',
            'cabangs',
            'allVouchers'
        ));
    }

    public function adminLaporanPdf(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->start_date ?? Carbon::today('Asia/Jakarta')->toDateString();
        $endDate = $request->end_date ?? Carbon::today('Asia/Jakarta')->toDateString();

        $query = Penjualan::with(['details.voucher.kategori', 'cabang', 'user'])
            ->where('tenant_id', $user->tenant_id)
            ->whereBetween('created_at', [
                Carbon::parse($startDate, 'Asia/Jakarta')->startOfDay(),
                Carbon::parse($endDate, 'Asia/Jakarta')->endOfDay(),
            ]);

        if ($request->filled('cabang_id')) {
            $query->where('cabang_id', $request->cabang_id);
        }

        $penjualans = $query->orderBy('created_at', 'asc')->get();

        $totalPenjualan = $penjualans->sum('total_setelah_diskon');
        $totalTransaksi = $penjualans->count();
        $totalProdukTerjual = $penjualans->sum(function ($p) {
            return $p->details->sum('qty');
        });

        $pdf = \PDF::loadView('admin_pos.pdf', compact(
            'penjualans',
            'totalPenjualan',
            'totalTransaksi',
            'totalProdukTerjual',
            'startDate',
            'endDate'
        ));

        return $pdf->download('laporan-pos-admin-' . $startDate . '-sd-' . $endDate . '.pdf');
    }

    public function adminLaporanExcel(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->start_date ?? Carbon::today('Asia/Jakarta')->toDateString();
        $endDate = $request->end_date ?? Carbon::today('Asia/Jakarta')->toDateString();

        $query = Penjualan::with(['details.voucher.kategori', 'cabang', 'user'])
            ->where('tenant_id', $user->tenant_id)
            ->whereBetween('created_at', [
                Carbon::parse($startDate, 'Asia/Jakarta')->startOfDay(),
                Carbon::parse($endDate, 'Asia/Jakarta')->endOfDay(),
            ]);

        if ($request->filled('cabang_id')) {
            $query->where('cabang_id', $request->cabang_id);
        }

        $penjualans = $query->orderBy('created_at', 'asc')->get();

        $filename = 'laporan-pos-admin-' . $startDate . '-sd-' . $endDate . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($penjualans) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['No', 'ID Transaksi', 'Waktu', 'Produk', 'Kategori', 'Cabang', 'Kasir', 'Qty', 'Harga', 'Subtotal', 'Diskon', 'Total']);

            $no = 1;
            foreach ($penjualans as $p) {
                foreach ($p->details as $d) {
                    fputcsv($file, [
                        $no++,
                        $p->kode_transaksi ?? 'TRX-' . $p->id,
                        optional($p->created_at)->format('d/m/Y H:i') ?? '-',
                        $d->voucher->nama_produk ?? '-',
                        $d->voucher->kategori->nama_kategori ?? '-',
                        $p->cabang->nama_cabang ?? '-',
                        $p->user->name ?? '-',
                        $d->qty,
                        $d->harga_satuan,
                        $d->subtotal,
                        $p->diskon,
                        $p->total_setelah_diskon,
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function destroy($id)
    {
        $user = Auth::user();

        $penjualan = Penjualan::with('details')
            ->where('tenant_id', $user->tenant_id)
            ->findOrFail($id);

        DB::beginTransaction();

        try {
            $voucherIds = $penjualan->details->pluck('voucher_id')->unique()->values();
            $produksByVoucher = ProdukKonter::whereIn('voucher_id', $voucherIds)
                ->where('cabang_id', $penjualan->cabang_id)
                ->where('tenant_id', $penjualan->tenant_id)
                ->lockForUpdate()
                ->get()
                ->keyBy('voucher_id');

            foreach ($penjualan->details as $detail) {
                $produk = $produksByVoucher->get($detail->voucher_id);
                if ($produk) {
                    $produk->increment('stok', $detail->qty);
                }

                StokHistory::create([
                    'tenant_id' => $penjualan->tenant_id,
                    'cabang_id' => $penjualan->cabang_id,
                    'voucher_id' => $detail->voucher_id,
                    'jenis' => 'hapus',
                    'qty' => $detail->qty,
                    'keterangan' => 'Hapus transaksi #' . ($penjualan->kode_transaksi ?? 'TRX-' . $penjualan->id),
                    'user_id' => $user->id,
                ]);
            }

            $penjualan->details()->delete();
            $penjualan->delete();

            DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Transaksi berhasil dihapus, stok dikembalikan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Gagal hapus POS', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $user = Auth::user();

        $penjualan = Penjualan::with(['details.voucher', 'cabang'])
            ->where('tenant_id', $user->tenant_id)
            ->findOrFail($id);

        return response()->json([
            'id' => $penjualan->id,
            'kode_transaksi' => $penjualan->kode_transaksi,
            'total_harga' => $penjualan->total_harga,
            'diskon' => $penjualan->diskon,
            'total_setelah_diskon' => $penjualan->total_setelah_diskon,
            'details' => $penjualan->details->map(function ($d) {
                return [
                    'id' => $d->id,
                    'voucher_id' => $d->voucher_id,
                    'nama_produk' => $d->voucher->nama_produk ?? '-',
                    'qty' => $d->qty,
                    'harga_satuan' => $d->harga_satuan,
                    'subtotal' => $d->subtotal,
                ];
            }),
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->merge([
            'diskon' => $request->filled('diskon') ? (int) preg_replace('/\D/', '', (string) $request->diskon) : 0,
        ]);

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.detail_id' => 'required|integer|exists:penjualan_details,id',
            'items.*.voucher_id' => 'required|integer|exists:vouchers,id',
            'items.*.qty' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0',
        ]);

        $user = Auth::user();
        $today = Carbon::today('Asia/Jakarta')->toDateString();

        $penjualan = Penjualan::with('details')
            ->where('tenant_id', $user->tenant_id)
            ->findOrFail($id);

        DB::beginTransaction();

        try {
            $hargaCustoms = $this->getHargaCustoms(
                (int) $penjualan->tenant_id,
                $penjualan->cabang_id ? (int) $penjualan->cabang_id : null,
                $today
            );

            $existingDetailsById = $penjualan->details->keyBy('id');

            foreach ($request->items as $item) {
                if (!$existingDetailsById->has((int) $item['detail_id'])) {
                    throw new \Exception('Detail transaksi tidak valid.');
                }
            }

            $allVoucherIds = $penjualan->details->pluck('voucher_id')
                ->merge(collect($request->items)->pluck('voucher_id'))
                ->unique()
                ->values();

            $produksByVoucher = ProdukKonter::whereIn('voucher_id', $allVoucherIds)
                ->where('cabang_id', $penjualan->cabang_id)
                ->where('tenant_id', $penjualan->tenant_id)
                ->lockForUpdate()
                ->get()
                ->keyBy('voucher_id');

            $vouchersById = Voucher::whereIn('id', $allVoucherIds)
                ->where(function ($q) use ($user) {
                    $q->where('tenant_id', $user->tenant_id)->orWhereNull('tenant_id');
                })
                ->select(['id', 'harga_jual'])
                ->get()
                ->keyBy('id');

            // Kembalikan stok lama sebelum menerapkan detail baru
            foreach ($penjualan->details as $oldDetail) {
                $oldProduk = $produksByVoucher->get($oldDetail->voucher_id);
                if ($oldProduk) {
                    $oldProduk->increment('stok', $oldDetail->qty);
                }
            }

            $totalHarga = 0;
            $totalDiskonItem = 0;

            foreach ($request->items as $item) {
                $detailId = (int) $item['detail_id'];
                $newVoucherId = (int) $item['voucher_id'];
                $newQty = (int) $item['qty'];

                $detail = $existingDetailsById->get($detailId);
                $newProduk = $produksByVoucher->get($newVoucherId);

                if (!$newProduk || $newProduk->stok < $newQty) {
                    throw new \Exception('Stok tidak cukup untuk produk yang dipilih.');
                }

                $voucher = $vouchersById->get($newVoucherId);
                if (!$voucher) {
                    throw new \Exception('Produk tidak ditemukan.');
                }

                $hargaSatuan = (float) ($hargaCustoms[$voucher->id] ?? $voucher->harga_jual);
                $subtotal = $hargaSatuan * $newQty;
                $diskonItem = min((float) ($detail->diskon ?? 0), $subtotal);
                $totalDetail = $subtotal - $diskonItem;

                $totalHarga += $subtotal;
                $totalDiskonItem += $diskonItem;

                $detail->update([
                    'voucher_id' => $newVoucherId,
                    'qty' => $newQty,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                    'diskon' => $diskonItem,
                    'total_setelah_diskon' => $totalDetail,
                ]);

                $newProduk->decrement('stok', $newQty);

                StokHistory::create([
                    'tenant_id' => $penjualan->tenant_id,
                    'cabang_id' => $penjualan->cabang_id,
                    'voucher_id' => $newVoucherId,
                    'jenis' => 'koreksi',
                    'qty' => $newQty,
                    'keterangan' => 'Edit transaksi #' . ($penjualan->kode_transaksi ?? 'TRX-' . $penjualan->id),
                    'user_id' => $user->id,
                ]);
            }

            $diskonTambahan = (float) ($request->diskon ?? 0);
            $sisaSetelahDiskonItem = $totalHarga - $totalDiskonItem;

            if ($diskonTambahan > $sisaSetelahDiskonItem) {
                throw new \Exception('Diskon tidak boleh melebihi total harga.');
            }

            $totalSetelahDiskon = $sisaSetelahDiskonItem - $diskonTambahan;

            $penjualan->update([
                'total_harga' => $totalHarga,
                'diskon' => $totalDiskonItem + $diskonTambahan,
                'total_setelah_diskon' => $totalSetelahDiskon,
                'kembalian' => max(0, (float) $penjualan->bayar - $totalSetelahDiskon),
            ]);

            DB::commit();

            return back()->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function laporanPdf(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->start_date ?? Carbon::today('Asia/Jakarta')->toDateString();
        $endDate = $request->end_date ?? Carbon::today('Asia/Jakarta')->toDateString();

        $penjualans = Penjualan::with(['details.voucher.kategori', 'user'])
            ->where('tenant_id', $user->tenant_id)
            ->where('cabang_id', $user->cabang_id)
            ->whereBetween('created_at', [
                Carbon::parse($startDate, 'Asia/Jakarta')->startOfDay(),
                Carbon::parse($endDate, 'Asia/Jakarta')->endOfDay(),
            ])
            ->orderBy('created_at', 'asc')
            ->get();

        $totalPenjualan = $penjualans->sum('total_setelah_diskon');
        $totalTransaksi = $penjualans->count();
        $totalProdukTerjual = $penjualans->sum(function ($p) {
            return $p->details->sum('qty');
        });

        $pdf = \PDF::loadView('frontend.pos.pdf', compact(
            'penjualans',
            'totalPenjualan',
            'totalTransaksi',
            'totalProdukTerjual',
            'startDate',
            'endDate'
        ));

        return $pdf->download('laporan-pos-' . $startDate . '-sd-' . $endDate . '.pdf');
    }

    public function struk($kode)
    {
        $user = Auth::user();

        $penjualan = Penjualan::with(['details.voucher', 'user', 'cabang', 'tenant'])
            ->where('tenant_id', $user->tenant_id)
            ->where('cabang_id', $user->cabang_id)
            ->where('kode_transaksi', $kode)
            ->firstOrFail();

        return view('frontend.pos.struk', compact('penjualan'));
    }
}