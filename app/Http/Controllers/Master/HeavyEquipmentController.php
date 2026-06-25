<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeavyEquipment;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HeavyEquipmentController extends Controller
{
    private function abortUnlessSpv(): void
    {
        abort_unless(Auth::user()?->role === 'spv', 403, 'Akses read-only untuk role ini.');
    }
 
    public function index()
    {
        // 1. Ambil data Unit, urutkan
        $units = HeavyEquipment::with('vendor') 
                    ->orderBy('category', 'asc')
                    ->orderBy('unit_code', 'asc')
                    ->get();

        // 2. Grouping berdasarkan Kategori
        $groupedUnits = $units->groupBy('category');

        // 3. Ambil Data Vendor untuk Dropdown
        $vendors = Vendor::orderBy('name', 'asc')->get();

        return view('master.heavy_equipment.index', compact('groupedUnits', 'vendors'));
    }

    // FUNGSI SIMPAN MASSAL (BATCH STORE)
    public function storeBatch(Request $request)
    {
        $this->abortUnlessSpv();

        // Bersihkan format currency
        $price = str_replace('.', '', $request->harga_batch);
        $category = $request->kategori_batch;
        
        // Ambil Vendor ID dari Form Batch
        $vendor_id = $request->vendor_id; 

        $items = $request->items; 

        if(empty($items)) {
            return response()->json(['status' => 'error', 'message' => 'Belum ada unit yang diinput!']);
        }

        DB::beginTransaction();
        try {
            $count = 0;
            foreach($items as $item) {
                if(empty($item['unit_code'])) continue;

                // Cek Duplikat
                $exists = HeavyEquipment::where('unit_code', $item['unit_code'])->exists();
                if($exists) continue; 

                HeavyEquipment::create([
                    'unit_code' => $item['unit_code'],
                    'category'  => $category,
                    'model'     => '-', 
                    'brand'     => '-', 
                    'price_per_hour' => $price, 
                    'status'         => $item['status'] ?? 'active',
                    'vendor_id'  => $vendor_id ?: null, 
                    'project_id' => null, 
                ]);
                $count++;
            }
            
            DB::commit();
            return response()->json(['status' => 'success', 'message' => $count . ' Unit berhasil ditambahkan!']);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => 'Error DB: ' . $e->getMessage()]);
        }
    }

    // FUNGSI UPDATE SINGLE
    public function update(Request $request, $id)
    {
        $this->abortUnlessSpv();

        $price = str_replace('.', '', $request->price); 
        
        $unit = HeavyEquipment::findOrFail($id);
        
        $unit->update([
            'unit_code' => $request->unit_code,
            'category'  => $request->category,
            'model'     => '-', 
            'price_per_hour' => $price,
            'status'    => $request->status,
            'vendor_id' => $request->vendor_id ?: null,            
        ]);

        return response()->json(['status' => 'success', 'message' => 'Data unit diperbarui']);
    }

    // FUNGSI HAPUS
    public function destroy($id)
    {
        $this->abortUnlessSpv();

        HeavyEquipment::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Unit dihapus']);
    }

}
