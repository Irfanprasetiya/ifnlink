<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    /**
     * Daftar master menu/modul yang bisa diatur per paket.
     * Key ini selaras dengan sidebar.blade.php dan parameter middleware plan.limit:<key>.
     */
    public static function availableMenus(): array
    {
        return [
            'stok_opname' => 'Stok Opname',
            'riwayat_stok' => 'Riwayat Stok',
            'laporan_stok' => 'Laporan Stok',
            'laporan_saldo' => 'Laporan Saldo',
            'laba_rugi' => 'Laba Rugi',
            'rekap' => 'Rekap Laporan',
        ];
    }

    public function index()
    {
        $plans = Plan::orderBy('harga', 'asc')->get();
        $availableMenus = self::availableMenus();

        $tenantCounts = Tenant::withTrashed()
            ->selectRaw('plan_id, COUNT(*) as total')
            ->whereNotNull('plan_id')
            ->groupBy('plan_id')
            ->pluck('total', 'plan_id');

        return view('developer.paket.index', compact('plans', 'tenantCounts', 'availableMenus'));
    }

    public function store(Request $request)
    {
        $validMenuKeys = array_keys(self::availableMenus());

        $request->validate([
            'nama_paket' => ['required', 'string', 'max:255', Rule::unique('plans', 'nama_paket')],
            'harga' => ['required', 'numeric', 'min:0'],
            'harga_normal' => ['nullable', 'numeric', 'min:0'],
            'durasi_hari' => ['required', 'integer', 'min:1'],
            'max_user' => ['nullable', 'integer', 'min:1'],
            'max_cabang' => ['nullable', 'integer', 'min:1'],
            'max_bank' => ['nullable', 'integer', 'min:1'],
            'max_produk' => ['nullable', 'integer', 'min:1'],
            'max_transaksi_harian' => ['nullable', 'integer', 'min:1'],
            'fitur' => ['nullable', 'string'],
            'allowed_menus' => ['nullable', 'array'],
            'allowed_menus.*' => ['string', Rule::in($validMenuKeys)],
        ], [
            'nama_paket.unique' => 'Nama paket sudah digunakan, silakan pilih nama lain.',
        ]);

        $plan = Plan::create([
            'nama_paket' => trim($request->nama_paket),
            'slug' => $this->generateUniqueSlug($request->nama_paket),
            'harga' => $request->harga,
            'harga_normal' => $request->filled('harga_normal') ? $request->harga_normal : null,
            'durasi_hari' => (int) $request->durasi_hari,
            'max_user' => $request->filled('max_user') ? (int) $request->max_user : null,
            'max_cabang' => $request->filled('max_cabang') ? (int) $request->max_cabang : null,
            'max_bank' => $request->filled('max_bank') ? (int) $request->max_bank : null,
            'max_produk' => $request->filled('max_produk') ? (int) $request->max_produk : null,
            'max_transaksi_harian' => $request->filled('max_transaksi_harian') ? (int) $request->max_transaksi_harian : null,
            'fitur' => $this->parseFeatures($request->fitur),
            'allowed_menus' => $request->has('all_menus')
                ? null
                : array_values($request->input('allowed_menus', [])),
            'is_active' => true,
        ]);

        ActivityLog::log('create', 'paket', "Tambah paket {$plan->nama_paket}");

        return back()->with('success', "Paket {$plan->nama_paket} berhasil ditambahkan.");
    }

    public function update(Request $request, Plan $plan)
    {
        $validMenuKeys = array_keys(self::availableMenus());

        $request->validate([
            'nama_paket' => ['required', 'string', 'max:255', Rule::unique('plans', 'nama_paket')->ignore($plan->id)],
            'harga' => ['required', 'numeric', 'min:0'],
            'harga_normal' => ['nullable', 'numeric', 'min:0'],
            'durasi_hari' => ['required', 'integer', 'min:1'],
            'max_user' => ['nullable', 'integer', 'min:1'],
            'max_cabang' => ['nullable', 'integer', 'min:1'],
            'max_bank' => ['nullable', 'integer', 'min:1'],
            'max_produk' => ['nullable', 'integer', 'min:1'],
            'max_transaksi_harian' => ['nullable', 'integer', 'min:1'],
            'fitur' => ['nullable', 'string'],
            'allowed_menus' => ['nullable', 'array'],
            'allowed_menus.*' => ['string', Rule::in($validMenuKeys)],
        ], [
            'nama_paket.unique' => 'Nama paket sudah digunakan oleh paket lain.',
        ]);

        $plan->update([
            'nama_paket' => trim($request->nama_paket),
            'slug' => $this->generateUniqueSlug($request->nama_paket, $plan->id),
            'harga' => $request->harga,
            'harga_normal' => $request->filled('harga_normal') ? $request->harga_normal : null,
            'durasi_hari' => (int) $request->durasi_hari,
            'max_user' => $request->filled('max_user') ? (int) $request->max_user : null,
            'max_cabang' => $request->filled('max_cabang') ? (int) $request->max_cabang : null,
            'max_bank' => $request->filled('max_bank') ? (int) $request->max_bank : null,
            'max_produk' => $request->filled('max_produk') ? (int) $request->max_produk : null,
            'max_transaksi_harian' => $request->filled('max_transaksi_harian') ? (int) $request->max_transaksi_harian : null,
            'fitur' => $this->parseFeatures($request->fitur),
            'allowed_menus' => $request->has('all_menus')
                ? null
                : array_values($request->input('allowed_menus', [])),
        ]);

        // Pengaman sinkronisasi limit ke tabel tenants (aman baik kolom nullable maupun NOT NULL)
        $maxUserCol = collect(Schema::getColumns('tenants'))->firstWhere('name', 'max_user');
        $allowNullMaxUser = $maxUserCol['nullable'] ?? false;

        $updateTenantPayload = [
            'max_user' => $plan->max_user ?? ($allowNullMaxUser ? null : 0),
        ];

        if (Schema::hasColumn('tenants', 'max_cabang')) {
            $updateTenantPayload['max_cabang'] = $plan->max_cabang;
        }

        Tenant::where('plan_id', $plan->id)->update($updateTenantPayload);

        ActivityLog::log('update', 'paket', "Update paket {$plan->nama_paket}");

        return back()->with('success', "Paket {$plan->nama_paket} berhasil diperbarui.");
    }

    public function toggleActive(Plan $plan)
    {
        $plan->update(['is_active' => !$plan->is_active]);

        ActivityLog::log(
            'toggle',
            'paket',
            ($plan->is_active ? 'Aktifkan' : 'Nonaktifkan') . " paket {$plan->nama_paket}"
        );

        return back()->with('success', $plan->is_active ? "Paket {$plan->nama_paket} diaktifkan." : "Paket {$plan->nama_paket} dinonaktifkan.");
    }

    public function destroy(Plan $plan)
    {
        $usedByTenants = Tenant::withTrashed()->where('plan_id', $plan->id)->count();

        if ($usedByTenants > 0) {
            return back()->with(
                'error',
                "Paket \"{$plan->nama_paket}\" tidak dapat dihapus karena masih digunakan oleh {$usedByTenants} pelanggan. Gunakan tombol Nonaktifkan agar tidak muncul di pilihan paket baru."
            );
        }

        $nama = $plan->nama_paket;
        $plan->delete();

        ActivityLog::log('delete', 'paket', "Hapus paket {$nama}");

        return back()->with('success', "Paket {$nama} berhasil dihapus.");
    }

    private function parseFeatures(?string $rawFeatures): array
    {
        if (empty($rawFeatures)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $rawFeatures);

        return array_values(array_filter(array_map('trim', $lines), fn($line) => $line !== ''));
    }

    private function generateUniqueSlug(string $namaPaket, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($namaPaket);
        $slug = $baseSlug;
        $counter = 2;

        while (
            Plan::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}