<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MaintenanceController extends Controller
{
    /**
     * Tampilkan halaman maintenance mode
     */
    public function index()
    {
        $isDown = app()->isDownForMaintenance();
        $maintenanceMessage = 'Sistem sedang dalam pemeliharaan rutin. Silakan coba beberapa saat lagi.';
        $downSince = null;

        if ($isDown) {
            $data = app()->maintenanceMode()->data();
            $maintenanceMessage = $data['message'] ?? $maintenanceMessage;
            $secret = $data['secret'] ?? Str::random(24);

            if (!empty($data['time'])) {
                $downSince = \Carbon\Carbon::createFromTimestamp($data['time'])
                    ->locale('id')
                    ->translatedFormat('d M Y, H:i');
            }
        } else {
            // Buat token acak SEBELUM diaktifkan agar developer sudah tahu & bisa menyalinnya dulu
            $secret = Str::random(24);
        }

        $bypassUrl = url('/' . ltrim($secret, '/'));

        return view('developer.maintenance', compact(
            'isDown',
            'maintenanceMessage',
            'secret',
            'bypassUrl',
            'downSince'
        ));
    }

    /**
     * Aktifkan maintenance mode menggunakan secret yang sudah ditampilkan di form
     */
    public function enable(Request $request)
    {
        if (Auth::user()?->role !== 'developer') {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengubah mode pemeliharaan.');
        }

        $request->validate([
            'message' => ['required', 'string', 'max:255'],
            'secret' => ['required', 'alpha_dash', 'min:8', 'max:64'],
        ]);

        $wasDown = app()->isDownForMaintenance();
        $message = trim($request->input('message'));
        $secret = trim($request->input('secret'));

        if ($wasDown) {
            $data = app()->maintenanceMode()->data();
            $secret = $data['secret'] ?? $secret;
            $data['message'] = $message;
            $data['secret'] = $secret;
            app()->maintenanceMode()->activate($data);

            ActivityLog::log('maintenance', 'system', 'Pesan maintenance diperbarui oleh ' . Auth::user()->name);

            return back()->with('success', 'Pesan maintenance berhasil diperbarui.');
        }

        // Aktifkan maintenance mode dengan secret dari form
        Artisan::call('down', [
            '--retry' => 60,
            '--secret' => $secret,
        ]);

        // Simpan pesan custom (kompatibel driver file maupun database)
        $data = app()->maintenanceMode()->data();
        $data['message'] = $message;
        $data['secret'] = $secret;
        app()->maintenanceMode()->activate($data);

        // Akhiri sesi pengguna lain kecuali sesi developer saat ini
        $this->terminateOtherSessions();

        ActivityLog::log('maintenance', 'system', 'Maintenance mode diaktifkan oleh ' . Auth::user()->name);

        // Redirect langsung ke URL secret agar middleware Laravel memasang cookie bypass yang valid
        return redirect('/' . ltrim($secret, '/'))
            ->with('success', 'Maintenance mode aktif. Browser ini otomatis terhubung menggunakan bypass.');
    }

    /**
     * Nonaktifkan maintenance mode
     */
    public function disable()
    {
        if (Auth::user()?->role !== 'developer') {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengubah mode pemeliharaan.');
        }

        if (!app()->isDownForMaintenance()) {
            return back()->with('error', 'Maintenance mode sudah dalam keadaan nonaktif.');
        }

        Artisan::call('up');

        ActivityLog::log('maintenance', 'system', 'Maintenance mode dinonaktifkan oleh ' . Auth::user()->name);

        return back()->with('success', 'Maintenance mode dinonaktifkan. Sistem kembali online.');
    }

    /**
     * Akhiri sesi pengguna lain tanpa memutus sesi developer saat ini
     */
    private function terminateOtherSessions(): void
    {
        $currentSessionId = session()->getId();
        $driver = config('session.driver');

        if ($driver === 'file') {
            $sessionDir = storage_path('framework/sessions');
            if (File::isDirectory($sessionDir)) {
                foreach (File::files($sessionDir) as $file) {
                    if ($file->getFilename() !== $currentSessionId) {
                        @unlink($file->getPathname());
                    }
                }
            }
        } elseif ($driver === 'database') {
            $table = config('session.table', 'sessions');
            DB::table($table)
                ->where('id', '!=', $currentSessionId)
                ->delete();
        }
    }
}