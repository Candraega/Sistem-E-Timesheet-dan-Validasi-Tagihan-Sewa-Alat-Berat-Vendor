<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeavyEquipment;
use Illuminate\Support\Facades\Auth;

class HeavyEquipmentController extends Controller
{
public function index()
    {
        $vendor_id = Auth::user()->vendor_id;
        $equipments = HeavyEquipment::where('vendor_id', $vendor_id)
                        ->orderBy('category', 'asc')
                        ->orderBy('unit_code', 'asc')
                        ->get();

        $groupedEquipments = $equipments->groupBy('category');
        return view('master.vendor_heavy_equipment.index', compact('equipments', 'groupedEquipments'));
    }
}