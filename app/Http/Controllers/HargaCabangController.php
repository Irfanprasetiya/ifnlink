<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\HargaCabang;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HargaCabangController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        $cabangs = Cabang::where('tenant_id', $user->tenant_id)
            ->select('id', 'nama_cabang')
            ->orderBy('nama_cabang')
            ->get();

        $query = HargaCabang::with([
            'voucher:id,nama_produk,harga_jual',
            'cabang:id,nama_cabang',
        ])->where('tenant_id', $user->tenant_id);

        if ($request->filled('cabang_id')) {
            $query->where('cabang_id', $request->cabang_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('is_active', true)
                    ->where(function ($q) use ($today) {
                        $q->whereNull('tanggal_mulai')
                            ->orWhereDate('tanggal_mulai', '<=', $today);
                    })
                    ->where(function ($q) use ($today) {
                        $q->whereNull('tanggal_berakhir')
                            ->orWhereDate('tanggal_berakhir', '>=', $today);
                    });
            } elseif ($request->status === 'nonaktif') {
                $query->where(function ($q) use ($today) {
                    $q->where('is_active', false)
                        ->orWhereDate('tanggal_berakhir', '<', $today);
                });
            }
        }

        $hargaCabangs = $query->orderByDesc('created_at')->paginate(20);

        $vouchers = Voucher::where(function ($q) use ($user) {
            $q->where('tenant_id', $user->tenant_id)
                ->orWhereNull('tenant_id');
        })
            ->select('id', 'nama_produk', 'harga_jual')
            ->orderBy('nama_produk')
            ->get();

        return view('harga-cabang.index', compact('hargaCabangs', 'cabangs', 'vouchers', 'today'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cabang_id' => 'required|exists:cabangs,id',
            'voucher_id' => 'required|exists:vouchers,id',
            'harga_jual' => 'required|numeric|min:0',
            'harga_beli' => 'nullable|numeric|min:0',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'catatan' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalBerakhir = $validated['tanggal_berakhir'] ?? null;

        // Jika hanya satu tanggal yang diisi, samakan agar berlaku pada tanggal tersebut
        if ($tanggalMulai && !$tanggalBerakhir) {
            $tanggalBerakhir = $tanggalMulai;
        } elseif (!$tanggalMulai && $tanggalBerakhir) {
            $tanggalMulai = $tanggalBerakhir;
        }

        $isExpired = $tanggalBerakhir && $tanggalBerakhir < $today;
        $isActive = !$isExpired;

        DB::beginTransaction();
        try {
            $existing = HargaCabang::where('tenant_id', $user->tenant_id)
                ->where('cabang_id', $validated['cabang_id'])
                ->where('voucher_id', $validated['voucher_id'])
                ->where('is_active', true)
                ->whereNull('tanggal_mulai')
                ->whereNull('tanggal_berakhir')
                ->exists();

            if ($existing) {
                throw new \Exception('Harga custom tanpa batas tanggal untuk produk & cabang ini sudah aktif.');
            }

            $harga = HargaCabang::create([
                'tenant_id' => $user->tenant_id,
                'cabang_id' => $validated['cabang_id'],
                'voucher_id' => $validated['voucher_id'],
                'harga_jual' => $validated['harga_jual'],
                'harga_beli' => $validated['harga_beli'] ?? null,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_berakhir' => $tanggalBerakhir,
                'is_active' => $isActive,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Harga cabang berhasil disimpan.',
                'data' => $harga,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'harga_jual' => 'required|numeric|min:0',
            'harga_beli' => 'nullable|numeric|min:0',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'is_active' => 'nullable|boolean',
            'catatan' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        $harga = HargaCabang::where('tenant_id', $user->tenant_id)
            ->findOrFail($id);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalBerakhir = $validated['tanggal_berakhir'] ?? null;

        if ($tanggalMulai && !$tanggalBerakhir) {
            $tanggalBerakhir = $tanggalMulai;
        } elseif (!$tanggalMulai && $tanggalBerakhir) {
            $tanggalMulai = $tanggalBerakhir;
        }

        $requestedActive = $request->boolean('is_active');
        $isExpired = $tanggalBerakhir && $tanggalBerakhir < $today;
        $finalActive = $isExpired ? false : $requestedActive;

        $harga->update([
            'harga_jual' => $validated['harga_jual'],
            'harga_beli' => $validated['harga_beli'] ?? null,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_berakhir' => $tanggalBerakhir,
            'is_active' => $finalActive,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Harga cabang berhasil diupdate.',
        ]);
    }

    public function destroy($id)
    {
        $user = Auth::user();

        $harga = HargaCabang::where('tenant_id', $user->tenant_id)
            ->findOrFail($id);

        $harga->delete();

        return response()->json([
            'success' => true,
            'message' => 'Harga cabang berhasil dihapus.',
        ]);
    }
}