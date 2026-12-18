<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('aksi'), function ($q) use ($request) {
                $q->where('aksi', $request->aksi);
            })
            ->when($request->filled('modul'), function ($q) use ($request) {
                $q->where('modul', $request->modul);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim($request->search);
                $q->where(function ($sub) use ($search) {
                    $sub->where('deskripsi', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $aksis = ActivityLog::whereNotNull('aksi')
            ->distinct()
            ->orderBy('aksi')
            ->pluck('aksi');

        $moduls = ActivityLog::whereNotNull('modul')
            ->distinct()
            ->orderBy('modul')
            ->pluck('modul');

        return view('developer.log.index', compact('logs', 'aksis', 'moduls'));
    }

    public function clear()
    {
        ActivityLog::truncate();

        ActivityLog::log('clear_log', 'system', 'Semua log aktivitas dibersihkan');

        return back()->with('success', 'Seluruh log aktivitas berhasil dibersihkan.');
    }
}