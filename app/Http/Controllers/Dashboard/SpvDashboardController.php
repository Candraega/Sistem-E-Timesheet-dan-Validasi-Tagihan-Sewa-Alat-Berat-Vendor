<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Timesheet;
use App\Models\Storing; 
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SpvDashboardController extends Controller
{
   public function index(Request $request)
{
    $default_status = 'pending_spv';
    $selected_status = $request->has('status') ? $request->input('status') : $default_status;

    // 1. MULAI QUERY BUILDER
    $baseQuery = Timesheet::with(['foreman', 'details.heavy_equipment'])
        ->where('status', '!=', 'deleted');

    // 2. TERAPKAN FILTER DARI REQUEST URL

    // A. Filter Shift
    if ($request->filled('shift')) {
        $baseQuery->where('shift', $request->shift);
    }

    // B. Filter Foreman (KHUSUS SPV & MANAGER)
    if ($request->filled('foreman_id') && $request->foreman_id !== 'all') {
        $baseQuery->where('foreman_id', $request->foreman_id);
    }

    // C. Filter Periode Waktu
    $period_type = $request->input('period_type', 'month');

    if ($period_type === 'month') {
        $month = (int) $request->input('month', date('m'));
        $year  = (int) $request->input('year', date('Y'));
        
        $baseQuery->whereMonth('doc_date', $month)->whereYear('doc_date', $year);
        
    } elseif ($period_type === 'year') {
        // Filter Tahunan
        $year = (int) $request->input('year', date('Y'));
        $baseQuery->whereYear('doc_date', $year);
        
    } elseif ($period_type === 'range') {
        // Filter Rentang Tanggal
        $start = $request->input('start_date');
        $end   = $request->input('end_date');
        
        if ($start && $end) {
            $baseQuery->whereBetween('doc_date', [$start, $end]);
        } elseif ($start) {
            $baseQuery->whereDate('doc_date', '>=', $start);
        } elseif ($end) {
            $baseQuery->whereDate('doc_date', '<=', $end);
        }
    }

    // 3. EKSEKUSI QUERY
    $timesheetQuery = clone $baseQuery;
    if ($selected_status !== 'all') {
        $timesheetQuery->where('status', $selected_status);
    }

    $timesheets = $timesheetQuery
        ->latest('doc_date')
        ->latest('created_at')
        ->get();

    $summaryTimesheets = (clone $baseQuery)
        ->latest('doc_date')
        ->latest('created_at')
        ->get();

    $total_dokumen_masuk = (clone $baseQuery)->count();

    // Dokumen yang memang masih perlu dicek SPV
    $pending_spv_count = (clone $baseQuery)->where('status', 'pending_spv')->count();

    // 4. DATA KERUSAKAN (UNIT BERMASALAH HARI INI - FIX OPSI 2)
    $unit_bermasalah = \App\Models\Storing::with(['heavy_equipment', 'reporter'])
        ->whereDate('breakdown_time', \Carbon\Carbon::today())
        ->orderBy('breakdown_time', 'desc')
        ->get();
        
    $jumlah_bermasalah = $unit_bermasalah->count();

    // Total laporan storing pada periode aktif
    $storingQuery = \App\Models\Storing::with(['heavy_equipment', 'reporter']);

    if ($request->filled('foreman_id') && $request->foreman_id !== 'all') {
        $storingQuery->where('reporter_id', $request->foreman_id);
    }

    if ($period_type === 'month') {
        $storingQuery->whereMonth('breakdown_time', $month)->whereYear('breakdown_time', $year);
    } elseif ($period_type === 'year') {
        $storingQuery->whereYear('breakdown_time', $year);
    } elseif ($period_type === 'range') {
        if ($start && $end) {
            $storingQuery->whereBetween('breakdown_time', [$start, $end]);
        } elseif ($start) {
            $storingQuery->whereDate('breakdown_time', '>=', $start);
        } elseif ($end) {
            $storingQuery->whereDate('breakdown_time', '<=', $end);
        }
    }

    $jumlah_storing = $storingQuery->count();

    // 5. HITUNG STATISTIK (WIDGET ATAS)
    $stats = [
        'pending_docs'    => $total_dokumen_masuk,
        'pending_spv'     => $pending_spv_count,
        'breakdown_count' => $jumlah_storing
    ];

    // 6. KIRIM KE VIEW
    return view('dashboard.spv', compact('timesheets', 'summaryTimesheets', 'stats', 'unit_bermasalah', 'jumlah_bermasalah', 'jumlah_storing'));
    }

    public function team()
    {
        // 1. AMBIL DATA FOREMAN YANG DIAWASI SPV INI
        $foremen = \App\Models\User::where('role', 'foreman')
            ->orderBy('name', 'asc')
            ->get();

        // 2. HITUNG STATISTIK CEPAT
        $stats = [
            'total_foremen' => $foremen->count(),
            'total_active_timesheets' => Timesheet::where('status', '!=', 'deleted')
                ->whereMonth('doc_date', date('m'))
                ->count(),
        ];

        // 3. KIRIM KE VIEW
        return view('spv.team', compact('foremen', 'stats'));
    }
}
