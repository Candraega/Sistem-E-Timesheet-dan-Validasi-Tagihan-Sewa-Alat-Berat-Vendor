<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HeavyEquipment;
use App\Models\Storing;

class StoringController extends Controller
{
    public function index(Request $request)
    {
        $vendor_id = Auth::user()->vendor_id;

        // 1. Ambil semua ID unit milik vendor ini
        $myUnits = HeavyEquipment::where('vendor_id', $vendor_id)->pluck('id');

        // 2. Ambil semua data storing milik unit vendor, diurutkan terbaru
        $storings = Storing::with(['heavy_equipment'])
            ->whereIn('heavy_equipment_id', $myUnits)
            ->orderByDesc('breakdown_time')
            ->get();

        // 3. Top 5 unit yang paling sering storing
        $topUnits = Storing::selectRaw('heavy_equipment_id, COUNT(*) as total_storing')
            ->whereIn('heavy_equipment_id', $myUnits)
            ->groupBy('heavy_equipment_id')
            ->orderByDesc('total_storing')
            ->limit(5)
            ->with('heavy_equipment')
            ->get();

        // 4. Statistik ringkasan
        $totalStorings     = $storings->count();
        $affectedUnitCount = $storings->pluck('heavy_equipment_id')->unique()->count();

        return view('vendor.storing.index', compact(
            'storings',
            'topUnits',
            'totalStorings',
            'affectedUnitCount'
        ));
    }
}
