<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Timesheet;

class ForemanDashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Foreman (General)
     */
    public function index(Request $request) 
    {
        $userId = Auth::id();

        // Query Dasar (Langsung singkirkan yang statusnya deleted)
        $query = Timesheet::with(['details.heavy_equipment'])
                ->where('foreman_id', $userId)
                ->where('status', '!=', 'deleted');

        // 1. Filter Range Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('doc_date', [$request->start_date, $request->end_date]);
        }

        // 2. Filter Status
        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        // 3. Filter Bulan (Jika pakai mode bulan)
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('doc_date', $request->month)
                  ->whereYear('doc_date', $request->year);
        }

        $riwayat = $query->orderBy('created_at', 'desc')->get();

        return view('dashboard.foreman', compact('riwayat'));
    }

    /**
     * Menampilkan daftar rekan sesama Foreman
     */
    public function rekanForeman()
    {
        // Ambil semua foreman
        $foremen = \App\Models\User::where('role', 'foreman')
            ->orderBy('name', 'asc')
            ->get();

        // Hitung statistik timesheet bulan ini per foreman
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $foremen = $foremen->map(function ($foreman) use ($bulanIni, $tahunIni) {
            $tsQuery = Timesheet::where('foreman_id', $foreman->id)
                ->where('status', '!=', 'deleted')
                ->whereMonth('doc_date', $bulanIni)
                ->whereYear('doc_date', $tahunIni);

            $foreman->ts_bulan_ini = $tsQuery->count();
            $foreman->ts_approved  = (clone $tsQuery)->where('status', 'approved')->count();
            $foreman->ts_pending   = (clone $tsQuery)->whereIn('status', ['pending_spv', 'pending_manager'])->count();
            $foreman->ts_rejected  = (clone $tsQuery)->where('status', 'rejected')->count();
            $foreman->is_me        = ($foreman->id === Auth::id());

            return $foreman;
        });

        return view('foreman.rekan', compact('foremen', 'bulanIni', 'tahunIni'));
    }
}