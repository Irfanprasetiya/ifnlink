<?php

namespace App\Http\Controllers;

use App\Models\ProdukKonter;
use App\Models\Retur;
use App\Models\ReturDetail;
use App\Models\StokHistory;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReturController extends Controller
{
    /**
     * Form ajukan retur (User)
     */
    public function create()
    {
        $user = Auth::user();

        $produks = ProdukKonter::with('voucher:id,nama_produk,harga_jual,kategori_id')
            ->where('tenant_id', $user->tenant_id)
            ->where('cabang_id', $user->cabang_id)
            ->where('stok', '>', 0)
            ->orderByDesc('stok')
            ->get();

        return view('frontend.retur.create', compact('produks'));
    }

    /**
     * Simpan pengajuan retur (User)
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.voucher_id' => 'required|integer',
            'items.*.qty' => 'sometimes|integer|min:0',
            'alasan' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $tenantId = (int) $user->tenant_id;
        $cabangId = (int) $user->cabang_id;

        $groupedItems = collect($request->items)
            ->filter(fn($item) => (int) ($item['qty'] ?? 0) > 0)
            ->groupBy('voucher_id')
            ->map(fn($rows, $voucherId) => [
                'voucher_id' => (int) $voucherId,
                'qty' => (int) $rows->sum(fn($r) => (int) $r['qty']),
            ])
            ->values();

        if ($groupedItems->isEmpty()) {
            return back()->with('error', 'Pilih minimal satu produk dengan qty lebih dari 0')->withInput();
        }

        $voucherIds = $groupedItems->pluck('voucher_id')->unique()->values();

        DB::beginTransaction();

        try {
            $vouchersById = Voucher::where('tenant_id', $tenantId)
                ->whereIn('id', $voucherIds)
                ->select(['id', 'nama_produk', 'harga_jual'])
                ->get()
                ->keyBy('id');

            $produksByVoucher = ProdukKonter::where('tenant_id', $tenantId)
                ->where('cabang_id', $cabangId)
                ->whereIn('voucher_id', $voucherIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('voucher_id');

            $totalRefund = 0;
            $returItems = [];

            foreach ($groupedItems as $item) {
                $voucherId = $item['voucher_id'];
                $qty = $item['qty'];

                $voucher = $vouchersById->get($voucherId);
                if (!$voucher) {
                    throw new \Exception('Produk voucher tidak ditemukan atau tidak valid.');
                }

                $produk = $produksByVoucher->get($voucherId);
                if (!$produk || (int) $produk->stok < $qty) {
                    $sisaStok = (int) ($produk->stok ?? 0);
                    throw new \Exception("Stok {$voucher->nama_produk} tidak mencukupi (Sisa: {$sisaStok}).");
                }

                $hargaSatuan = (float) $voucher->harga_jual;
                $subtotal = $hargaSatuan * $qty;
                $totalRefund += $subtotal;

                $returItems[] = [
                    'voucher_id' => $voucher->id,
                    'qty' => $qty,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ];
            }

            $nowWib = Carbon::now('Asia/Jakarta');
            $kodeRetur = 'RET-' . $nowWib->format('Ymd') . '-' . strtoupper(Str::random(6));

            $retur = Retur::create([
                'kode_retur' => $kodeRetur,
                'tenant_id' => $tenantId,
                'cabang_id' => $cabangId,
                'user_id' => $user->id,
                'total_refund' => $totalRefund,
                'alasan' => $request->alasan,
                'status' => 'pending',
            ]);

            foreach ($returItems as $item) {
                ReturDetail::create([
                    'retur_id' => $retur->id,
                    'voucher_id' => $item['voucher_id'],
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            DB::commit();

            return redirect()->route('retur.riwayat')
                ->with('success', 'Pengajuan retur berhasil dikirim, menunggu approval admin');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Riwayat retur (User)
     */
    public function riwayat()
    {
        $user = Auth::user();

        $returs = Retur::with([
            'details:id,retur_id,voucher_id,qty,harga_satuan,subtotal',
            'details.voucher:id,nama_produk',
            'penjualan:id,kode_transaksi',
        ])
            ->where('tenant_id', $user->tenant_id)
            ->where('cabang_id', $user->cabang_id)
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('frontend.retur.riwayat', compact('returs'));
    }

    /**
     * Daftar retur (Admin)
     */
    public function index()
    {
        $user = Auth::user();

        $returs = Retur::with([
            'details:id,retur_id,voucher_id,qty,harga_satuan,subtotal',
            'details.voucher:id,nama_produk',
            'user:id,name',
            'cabang:id,nama_cabang',
            'penjualan:id,kode_transaksi',
        ])
            ->where('tenant_id', $user->tenant_id)
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'approved' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('retur.index', compact('returs'));
    }

    /**
     * Detail retur (Admin)
     */
    public function show($id)
    {
        $user = Auth::user();

        $retur = Retur::with([
            'details.voucher',
            'user:id,name',
            'cabang:id,nama_cabang',
            'penjualan.details.voucher',
        ])
            ->where('tenant_id', $user->tenant_id)
            ->findOrFail($id);

        return view('retur.show', compact('retur'));
    }

    /**
     * Approve retur (Admin)
     */
    public function approve($id)
    {
        $user = Auth::user();
        $tenantId = (int) $user->tenant_id;

        DB::beginTransaction();

        try {
            $retur = Retur::with('details.voucher:id,nama_produk')
                ->where('tenant_id', $tenantId)
                ->lockForUpdate()
                ->findOrFail($id);

            if ($retur->status !== 'pending') {
                throw new \Exception('Pengajuan retur ini sudah diproses sebelumnya.');
            }

            $voucherIds = $retur->details->pluck('voucher_id')->unique()->values();

            $produksByVoucher = ProdukKonter::where('tenant_id', $tenantId)
                ->where('cabang_id', $retur->cabang_id)
                ->whereIn('voucher_id', $voucherIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('voucher_id');

            foreach ($retur->details as $detail) {
                $qty = (int) $detail->qty;
                $produk = $produksByVoucher->get($detail->voucher_id);

                if (!$produk || (int) $produk->stok < $qty) {
                    $namaProduk = $detail->voucher->nama_produk ?? 'Produk';
                    $sisaStok = (int) ($produk->stok ?? 0);
                    throw new \Exception("Gagal approve: Stok {$namaProduk} saat ini tidak mencukupi (Sisa: {$sisaStok}).");
                }

                $produk->decrement('stok', $qty);

                StokHistory::create([
                    'tenant_id' => $retur->tenant_id,
                    'cabang_id' => $retur->cabang_id,
                    'voucher_id' => $detail->voucher_id,
                    'jenis' => 'retur',
                    'qty' => $qty,
                    'keterangan' => 'Retur #' . $retur->kode_retur,
                    'user_id' => $user->id,
                ]);
            }

            $retur->update([
                'status' => 'approved',
                'approved_by' => $user->id,
                'approved_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();

            return back()->with('success', 'Retur disetujui, stok dikurangi');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject retur (Admin)
     */
    public function reject($id)
    {
        $user = Auth::user();

        $updated = Retur::where('tenant_id', $user->tenant_id)
            ->where('id', $id)
            ->where('status', 'pending')
            ->update([
                'status' => 'rejected',
                'approved_by' => $user->id,
                'approved_at' => Carbon::now('Asia/Jakarta'),
            ]);

        if (!$updated) {
            return back()->with('error', 'Pengajuan retur tidak ditemukan atau sudah diproses.');
        }

        return back()->with('success', 'Retur ditolak');
    }
}