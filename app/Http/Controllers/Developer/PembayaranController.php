<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Query dasar dengan filter yang digunakan bersama oleh index() dan exportPdf()
     */
    private function filteredQuery(Request $request)
    {
        $query = Pembayaran::with(['tenant', 'plan']);

        // Filter status (disinkronkan dengan variasi status Midtrans)
        if ($request->filled('status') && $request->status !== 'semua') {
            match ($request->status) {
                'confirmed' => $query->whereIn('status', ['confirmed', 'settlement', 'capture', 'success']),
                'failed' => $query->whereIn('status', ['failed', 'deny']),
                'expired' => $query->whereIn('status', ['expired', 'expire']),
                default => $query->where('status', $request->status),
            };
        }

        // Filter rentang tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter pencarian (Nama Toko, Pemilik, Order ID, Transaction ID)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                    ->orWhere('transaction_id', 'like', "%{$search}%")
                    ->orWhereHas('tenant', function ($tenantQuery) use ($search) {
                        $tenantQuery->where('nama_toko', 'like', "%{$search}%")
                            ->orWhere('nama_pemilik', 'like', "%{$search}%");
                    });
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $filtered = $this->filteredQuery($request);

        // Total nominal lunas sesuai filter aktif
        $filteredSuccessAmount = (clone $filtered)
            ->whereIn('status', ['confirmed', 'settlement', 'capture', 'success'])
            ->sum('jumlah');

        $pembayarans = $filtered->latest()->paginate(20);

        // Statistik global
        $stats = [
            'total' => Pembayaran::count(),
            'total_revenue' => Pembayaran::whereIn('status', ['confirmed', 'settlement', 'capture', 'success'])->sum('jumlah'),
            'filtered_revenue' => $filteredSuccessAmount,
            'success' => Pembayaran::whereIn('status', ['confirmed', 'settlement', 'capture', 'success'])->count(),
            'pending' => Pembayaran::where('status', 'pending')->count(),
            'failed' => Pembayaran::whereIn('status', ['failed', 'expired', 'expire', 'deny'])->count(),
            'cancelled' => Pembayaran::where('status', 'cancelled')->count(),
        ];

        return view('developer.pembayaran.index', compact('pembayarans', 'stats'));
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with(['tenant', 'plan'])->findOrFail($id);

        return view('developer.pembayaran.show', compact('pembayaran'));
    }

    /**
     * Export PDF
     */
    public function exportPdf(Request $request)
    {
        $pembayarans = $this->filteredQuery($request)->latest()->get();

        $totalJumlahSukses = $pembayarans
            ->whereIn('status', ['confirmed', 'settlement', 'capture', 'success'])
            ->sum('jumlah');

        $totalJumlahSemua = $pembayarans->sum('jumlah');

        $totalTransaksiSukses = $pembayarans
            ->whereIn('status', ['confirmed', 'settlement', 'capture', 'success'])
            ->count();

        $pdf = Pdf::loadView('developer.pembayaran.export-pdf', compact(
            'pembayarans',
            'totalJumlahSukses',
            'totalJumlahSemua',
            'totalTransaksiSukses'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('riwayat-pembayaran-' . date('Y-m-d-His') . '.pdf');
    }
}