<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Timesheet;
use App\Models\PurchaseOrder;
use App\Models\Storing; 
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ManagerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $default_status = 'pending_manager';
        $selected_status = $request->has('status') ? $request->input('status') : $default_status;

        // 1. MULAI QUERY BUILDER
        $baseQuery = Timesheet::with(['foreman', 'purchaseOrder', 'details.heavy_equipment'])
            ->where('status', '!=', 'deleted');

        // 2. TERAPKAN FILTER DARI REQUEST URL (SAMA SEPERTI SPV)

        // A. Filter Shift
        if ($request->filled('shift')) {
            $baseQuery->where('shift', $request->shift);
        }

        // B. Filter Foreman
        if ($request->filled('foreman_id') && $request->foreman_id !== 'all') {
            $baseQuery->where('foreman_id', $request->foreman_id);
        }

        // B1. Filter Vendor (Khusus Manager)
        if ($request->filled('vendor_id') && $request->vendor_id !== 'all') {
            $baseQuery->whereHas('details.heavy_equipment.vendor', function($q) use ($request) {
                $q->where('vendors.id', $request->vendor_id);
            });
        }

        // B2. Filter Kategori Alat Berat
        if ($request->filled('category') && $request->category !== 'all') {
            $baseQuery->whereHas('details.heavy_equipment', function($q) use ($request) {
                $q->where('category', $request->category);
            });
        }

        // B3. Filter Purchase Order (Nomor PO)
        if ($request->has('purchase_order_id') && $request->purchase_order_id !== 'all' && $request->purchase_order_id !== '') {
            $baseQuery->where('purchase_order_id', $request->purchase_order_id);
        }

        // C. Filter Periode Waktu
        $period_type = $request->input('period_type', 'month');

        if ($period_type === 'month') {
            $month = (int) $request->input('month', date('m'));
            $year  = (int) $request->input('year', date('Y'));
            $baseQuery->whereMonth('doc_date', $month)->whereYear('doc_date', $year);

        } elseif ($period_type === 'year') {
            $year = (int) $request->input('year', date('Y'));
            $baseQuery->whereYear('doc_date', $year);

        } elseif ($period_type === 'range') {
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

        // 3B. Data dropdown PO (unik berdasarkan nomor PO)
        $purchaseOrders = PurchaseOrder::query()
            ->select('id', 'nomor_po')
            ->whereNotNull('nomor_po')
            ->orderBy('nomor_po', 'asc')
            ->get()
            ->unique('nomor_po')
            ->values();

        $selectedPurchaseOrderId = $request->input('purchase_order_id');
        $selectedPurchaseOrder = null;
        $totalHoursForSelectedPo = null;

        if ($request->filled('purchase_order_id') && $selectedPurchaseOrderId !== 'all') {
            $selectedPurchaseOrder = $purchaseOrders->firstWhere('id', (int) $selectedPurchaseOrderId)
                ?? PurchaseOrder::find($selectedPurchaseOrderId);

            $totalHoursForSelectedPo = (float) $timesheets->sum('total_hours');
        }

        // 4. DATA KERUSAKAN (Opsional, barangkali Manager juga lihat widget unit rusak)
        $unit_bermasalah = Storing::with(['heavy_equipment', 'reporter'])
            ->whereDate('breakdown_time', Carbon::today())
            ->orderBy('breakdown_time', 'desc')
            ->get();

        $jumlah_bermasalah = $unit_bermasalah->count();

        // 5. HITUNG STATISTIK WIDGET MANAGER
        $stats = [
            'pending'         => (clone $baseQuery)->where('status', 'pending_manager')->count(),
            'approved'        => (clone $baseQuery)->where('status', 'approved')->count(),
            'rejected'        => (clone $baseQuery)->where('status', 'rejected')->count(),
            'breakdown_count' => $jumlah_bermasalah
        ];

        // 6. KIRIM KE VIEW
        return view('dashboard.manager', compact(
            'timesheets',
            'stats',
            'unit_bermasalah',
            'jumlah_bermasalah',
            'purchaseOrders',
            'selectedPurchaseOrderId',
            'selectedPurchaseOrder',
            'totalHoursForSelectedPo'
        ));
    }

    public function team()
    {
        // 1. AMBIL DATA FOREMAN & SPV
        $foremen = User::where('role', 'foreman')
            ->orderBy('name', 'asc')
            ->get();

        $spvs = User::where('role', 'spv')
            ->orderBy('name', 'asc')
            ->get();

        // 2. HITUNG STATISTIK CEPAT
        $stats = [
            'total_foremen' => $foremen->count(),
            'total_spvs' => $spvs->count(),
            'total_team' => $foremen->count() + $spvs->count(),
        ];

        // 3. KIRIM KE VIEW
        return view('manager.team', compact('foremen', 'spvs', 'stats'));
    }

    public function foremanActivity(Request $request)
    {
        // 1. AMBIL PARAMETER BULAN & TAHUN
        $month = (int) $request->input('month', date('m'));
        $year  = (int) $request->input('year', date('Y'));

        // 2. AMBIL LIST FOREMAN
        $foremen = User::where('role', 'foreman')
            ->orderBy('name', 'asc')
            ->get();

        // 3. HITUNG JUMLAH TIMESHEET PER FOREMAN PER HARI
        $activityData = [];

        foreach ($foremen as $foreman) {
            $timesheets = Timesheet::where('foreman_id', $foreman->id)
                ->whereMonth('doc_date', $month)
                ->whereYear('doc_date', $year)
                ->whereNotIn('status', ['deleted'])
                ->get()
                ->groupBy(function ($item) {
                    $date = $item->doc_date instanceof \Carbon\Carbon
                        ? $item->doc_date
                        : Carbon::parse($item->doc_date);
                    return $date->format('Y-m-d');
                })
                ->map(function ($group) {
                    return $group->count();
                });

            $activityData[$foreman->id] = [
                'name' => $foreman->name,
                'data' => $timesheets
            ];
        }

        // 4. TENENTUKAN JUMLAH HARI DALAM BULAN
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $monthName = Carbon::create($year, $month)->format('F Y');

        // 5. KIRIM KE VIEW
        return view('manager.foreman_activity', compact(
            'activityData',
            'foremen',
            'month',
            'year',
            'daysInMonth',
            'monthName'
        ));
    }
}
