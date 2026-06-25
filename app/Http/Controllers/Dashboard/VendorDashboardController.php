<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request; 
use App\Models\HeavyEquipment;
use App\Models\TimesheetDetail;
use App\Models\Timesheet;

class VendorDashboardController extends Controller
{
    public function index(Request $request) 
    {
        $user = Auth::user();
        $isVendor = $user->role === 'vendor';
        $isManager = $user->role === 'manager';

        // 1. Validasi Role
        if (!$isVendor && !$isManager) {
            abort(403, 'Akses khusus Vendor.');
        }

        // 2. Ambil ID Vendor
        $vendor_id = $user->vendor_id;
        $vendorData = $user->vendor; 
        $selectedVendorId = $isVendor ? $vendor_id : $request->input('vendor_id');
        $isProfileComplete = $isVendor ? !empty($vendor_id) : true;

        // 3. Siapkan Variabel Default
        $my_units = collect([]);
        $performance = (object) ['total_jam' => 0, 'total_dokumen' => 0];
        $total_income = 0;
        $recent_activities = collect([]);
        $pending_docs = 0;   
        $rejected_docs = 0;  
        
        $stats = [
            'total_hours' => 0,
            'active_units' => 0,
            'pending_invoice' => 0
        ];

        // 4. Jika Profil Vendor Lengkap, Hitung Data Sesuai Filter
        if ($isProfileComplete) {
            // A. Ambil Daftar Alat (Ini gak terpengaruh filter tanggal)
            $myUnitsQuery = HeavyEquipment::query();

            if ($isVendor) {
                $myUnitsQuery->where('vendor_id', $vendor_id);
            } elseif ($selectedVendorId && $selectedVendorId !== 'all') {
                $myUnitsQuery->where('vendor_id', $selectedVendorId);
            } else {
                $myUnitsQuery->whereNotNull('vendor_id');
            }

            $my_units = $myUnitsQuery->get();
            $stats['active_units'] = $my_units->count();

            $period_type = $request->input('period_type', 'month');

            $baseDateQuery = TimesheetDetail::query()
                ->whereHas('timesheet', function($q) use ($request, $period_type, $isVendor, $vendor_id, $selectedVendorId) {
                    if ($isVendor) {
                        $q->where('vendor_id', $vendor_id);
                    } elseif ($selectedVendorId && $selectedVendorId !== 'all') {
                        $q->where('vendor_id', $selectedVendorId);
                    }
                    
                    // Logika Filter Tanggal
                    if ($period_type === 'month') {
                        $q->whereMonth('doc_date', (int)$request->input('month', date('m')))
                          ->whereYear('doc_date', (int)$request->input('year', date('Y')));
                    } elseif ($period_type === 'year') {
                        $q->whereYear('doc_date', (int)$request->input('year', date('Y')));
                    } elseif ($period_type === 'range') {
                        if ($request->start_date) $q->whereDate('doc_date', '>=', $request->start_date);
                        if ($request->end_date) $q->whereDate('doc_date', '<=', $request->end_date);
                    }

                    if ($request->filled('po_number')) {
                        $poNumber = trim($request->input('po_number'));
                        $q->whereHas('purchaseOrder', function ($poQuery) use ($poNumber) {
                            $poQuery->where('nomor_po', 'like', '%' . $poNumber . '%');
                        });
                    }
                });

            // --- 1. HITUNG YANG APPROVED (PERFORMA & DUIT) ---
            $approvedQuery = (clone $baseDateQuery)->whereHas('timesheet', function($q) {
                $q->where('status', 'approved');
            });

            $performance = (object) [
                'total_jam' => (clone $approvedQuery)->sum('total_hours'),
                'total_dokumen' => (clone $approvedQuery)->distinct('timesheet_id')->count('timesheet_id')
            ];
            $stats['total_hours'] = $performance->total_jam;

            // Hitung Duit
            $filtered_details = (clone $approvedQuery)->get();
            foreach ($filtered_details as $detail) {
                $rate = $detail->price_per_hour > 0 ? $detail->price_per_hour : ($detail->heavy_equipment->price_per_hour ?? 0);
                $total_income += ($detail->total_hours * $rate);
            }

            // --- 2. HITUNG YANG PENDING & REJECTED ---
            $pending_docs = (clone $baseDateQuery)->whereHas('timesheet', function($q) {
                $q->where('status', 'like', '%pending%'); 
            })->distinct('timesheet_id')->count('timesheet_id');

            $rejected_docs = (clone $baseDateQuery)->whereHas('timesheet', function($q) {
                $q->where('status', 'rejected');
            })->distinct('timesheet_id')->count('timesheet_id');

            // --- 3. AMBIL DATA TABEL (DENGAN FILTER KATEGORI & STATUS) ---
            $recentQuery = clone $baseDateQuery;

            // Filter berdasarkan Kategori Alat Berat
            if ($request->filled('category') && $request->input('category') !== 'all') {
                $recentQuery->whereHas('heavy_equipment', function($q) use ($request) {
                    $q->where('category', $request->input('category'));
                });
            }

            // Filter berdasarkan Status Timesheet
            if ($request->filled('status') && $request->input('status') !== 'all') {
                $recentQuery->whereHas('timesheet', function($q) use ($request) {
                    if ($request->input('status') === 'pending') {
                        $q->where('status', 'like', '%pending%');
                    } else {
                        $q->where('status', $request->input('status')); // approved / rejected
                    }
                });
            }

            $recent_activities = $recentQuery->with([
                    'timesheet.purchaseOrder',
                    'timesheet.vendor',
                    'heavy_equipment'
                ])
                ->latest()
                ->get(); 
        }

        // 5. Kirim Semua ke View
        return view('dashboard.vendor', compact(
            'vendorData', 
            'isProfileComplete', 
            'my_units', 
            'performance', 
            'total_income', 
            'recent_activities',
            'stats',
            'pending_docs',     
            'rejected_docs'     
        ));
    }
}
