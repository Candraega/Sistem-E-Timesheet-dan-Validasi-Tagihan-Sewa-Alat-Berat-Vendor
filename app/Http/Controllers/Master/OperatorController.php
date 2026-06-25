<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Operator;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
class OperatorController extends Controller
{
    private const INTERNAL_VENDOR_NAME = 'PT KPI (INTERNAL)';

    public function index()
    {
        $user = Auth::user();

        if ($user && $user->role === 'spv') {
            return $this->indexSpv();
        }

        $operators = Operator::where('vendor_id', $user->vendor_id)
                             ->orderBy('is_active', 'desc')
                             ->orderBy('name', 'asc')
                             ->get();

        return view('master.operator.index', compact('operators'));
    }

    /**
     * Ambil ID vendor internal yang dipakai khusus untuk SPV.
     */
    private function getInternalVendorId(): ?int
    {
        $vendor = Vendor::where('name', self::INTERNAL_VENDOR_NAME)->first();

        return $vendor?->id;
    }

    /**
     * Vendor ID yang dipakai saat menyimpan atau mengubah data operator.
     * Jika role-nya SPV, data wajib diarahkan ke vendor internal.
     */
    private function resolveVendorIdForSave(): ?int
    {
        $user = Auth::user();

        if ($user && $user->role === 'spv') {
            return $this->getInternalVendorId();
        }

        return $user?->vendor_id;
    }
    private function uploadSecureDocument($file, $jenis_dokumen)
    {
        // 1. Bikin nama file unik
        $vendorId = $this->resolveVendorIdForSave() ?? Auth::user()->vendor_id;
        $filename = $vendorId . '_' . $jenis_dokumen . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        
        // Path relatif untuk disimpan ke Database
        $path = 'private/operator_docs/' . $jenis_dokumen;

        // 2. Alamat mutlak (absolute path) untuk nyimpen file fisiknya
        $directory = storage_path('app/private/operator_docs/' . $jenis_dokumen);
        $absolutePath = $directory . '/' . $filename;

        if (!file_exists($directory)) {
            mkdir($directory, 0755, true); 
        }

// Nyalain mesin gambar
$manager = new ImageManager(new Driver());

// Baca file yang baru aja diupload sama Vendor
$image = $manager->read($file->getRealPath());

$fontSize = intval($image->width() * 0.95);

// Cap stempel tulisan di tengah-tengah gambar
$image->text(
    'CONFIDENTIAL - PT KPI',
    intval($image->width() / 2),
    intval($image->height() / 2),
    function ($font) use ($fontSize) {
        $font->size($fontSize);
        $font->color('rgba(200, 0, 0, 0.84)');
        $font->align('center');
        $font->valign('middle');
    }
);

// 3. Simpan gambar yang UDAH DISTEMPEL
$image->save($absolutePath);

        return $path . '/' . $filename;
    }
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'sio_number' => 'nullable|string|max:100',
            'sim_number' => 'nullable|string|max:100',
            'sio_expiry_date' => 'nullable|date',
            'sim_expiry_date' => 'nullable|date',
            'is_active' => 'nullable|boolean',
            'sio_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'sim_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        $vendorId = $this->resolveVendorIdForSave();

        if (!$vendorId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Vendor internal "PT KPI (INTERNAL)" belum ditemukan.'
            ], 404);
        }

        // Siapkan keranjang data
        $data = [
            // SPV hanya boleh menyimpan operator internal, jadi vendor_id diisi otomatis di sini.
            'vendor_id'       => $vendorId,
            'name'            => $request->name,
            'phone'           => $request->phone,
            'sio_number'      => $request->sio_number,
            'sim_number'      => $request->sim_number,
            'sio_expiry_date' => $request->sio_expiry_date,
            'sim_expiry_date' => $request->sim_expiry_date,
            'is_active'       => $request->is_active ?? 1,
        ];

        //  CEK & UPLOAD FOTO KALAU ADA FOTO YANG DIKIRIM
        if ($request->hasFile('sio_photo')) {
            $data['sio_photo'] = $this->uploadSecureDocument($request->file('sio_photo'), 'sio');
        }
        if ($request->hasFile('sim_photo')) {
            $data['sim_photo'] = $this->uploadSecureDocument($request->file('sim_photo'), 'sim');
        }

        $operator = Operator::create($data);

        $linked_count = \App\Models\TimesheetDetail::whereNull('operator_id')
            ->where('operator_name', 'LIKE', '%' . $operator->name . '%')
            ->whereHas('heavy_equipment', function($q) use ($operator) {
                $q->where('vendor_id', $operator->vendor_id); 
            })
            ->update([
                'operator_id' => $operator->id 
            ]);

        $pesan = 'Supir baru & dokumen berhasil ditambahkan!';
        if ($linked_count > 0) $pesan .= ' Dan ' . $linked_count . ' laporan historis otomatis tersinkronisasi!';

        return response()->json(['status' => 'success', 'message' => $pesan]);
    }

    public function update(Request $request, $id)
    {
        $vendorId = $this->resolveVendorIdForSave();

        if (!$vendorId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Vendor internal "PT KPI (INTERNAL)" belum ditemukan.'
            ], 404);
        }

        $operator = Operator::where('id', $id)
                            ->where('vendor_id', $vendorId)
                            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'sio_number' => 'nullable|string|max:100',
            'sim_number' => 'nullable|string|max:100',
            'sio_expiry_date' => 'nullable|date',
            'sim_expiry_date' => 'nullable|date',
            'is_active' => 'nullable|boolean',
            'sio_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sim_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name'            => $request->name,
            'phone'           => $request->phone,
            'sio_number'      => $request->sio_number,
            'sim_number'      => $request->sim_number,
            'sio_expiry_date' => $request->sio_expiry_date,
            'sim_expiry_date' => $request->sim_expiry_date,
            'is_active'       => $request->is_active ?? 1,
        ];

       
        if ($request->hasFile('sio_photo')) {
            // Hapus foto lama di brankas kalau ada
            if ($operator->sio_photo) Storage::disk('local')->delete($operator->sio_photo);
            // Simpan foto baru
            $data['sio_photo'] = $this->uploadSecureDocument($request->file('sio_photo'), 'sio');
        }

        if ($request->hasFile('sim_photo')) {
            if ($operator->sim_photo) Storage::disk('local')->delete($operator->sim_photo);
            $data['sim_photo'] = $this->uploadSecureDocument($request->file('sim_photo'), 'sim');
        }

        $operator->update($data);

        //  AGEN RAHASIA PAS UPDATE 
        $linked_count = \App\Models\TimesheetDetail::whereNull('operator_id')
            ->where('operator_name', 'LIKE', '%' . $operator->name . '%')
            ->whereHas('heavy_equipment', function($q) use ($operator) {
                $q->where('vendor_id', $operator->vendor_id); 
            })
            ->update([
                'operator_id' => $operator->id
            ]);

        $pesan = 'Data supir & dokumen diperbarui!';
        if ($linked_count > 0) $pesan .= ' (' . $linked_count . ' laporan historis ikut diperbarui)';

        return response()->json(['status' => 'success', 'message' => $pesan]);
    }

    public function destroy($id)
    {
        $vendorId = $this->resolveVendorIdForSave();

        if (!$vendorId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Vendor internal "PT KPI (INTERNAL)" belum ditemukan.'
            ], 404);
        }

        $operator = Operator::where('id', $id)
                            ->where('vendor_id', $vendorId)
                            ->firstOrFail();
                            
        if ($operator->sio_photo) Storage::disk('local')->delete($operator->sio_photo);
        if ($operator->sim_photo) Storage::disk('local')->delete($operator->sim_photo);
                            
        $operator->delete();

        return response()->json(['status' => 'success', 'message' => 'Data supir dan dokumennya berhasil dihapus!']);
    }
    public function showDocument($id, $type)
    {
        $operator = Operator::findOrFail($id);

        $user = Auth::user();
        if ($user->vendor_id && $operator->vendor_id != $user->vendor_id) {
            abort(403, 'Akses Ditolak! Anda bukan atasan supir ini.');
        }

        $path = $type === 'sio' ? $operator->sio_photo : $operator->sim_photo;

        // 1. Cek apakah di database kosong?
        if (empty($path)) {
            return response('Error: Alamat foto di database masih kosong (NULL).', 404);
        }

        // 2. Bikin alamat lengkapnya pakai Native PHP
        $absolutePath = storage_path('app/' . $path);

        if (!file_exists($absolutePath)) {
            return response('Error: File fisiknya hilang atau tidak ditemukan di Windows: ' . $absolutePath, 404);
        }

        return response()->file($absolutePath);
    }

public function indexSpv()
    {
        $internalVendorName = self::INTERNAL_VENDOR_NAME;

        // Query pakai JOIN vendor supaya nama vendor ikut terbawa langsung ke tabel SPV.
        $operators = \App\Models\Operator::query()
            ->join('vendors', 'vendors.id', '=', 'operators.vendor_id')
            ->select('operators.*', 'vendors.name as vendor_name')
            ->orderBy('vendors.name', 'asc')
            ->orderBy('operators.name', 'asc')
            ->get();

        $groupedOperators = collect($operators->groupBy('vendor_name')->all());

        if (!$groupedOperators->has($internalVendorName)) {
            $groupedOperators->put($internalVendorName, collect());
        }

        $orderedGroups = collect();
        $orderedGroups->put($internalVendorName, $groupedOperators->get($internalVendorName));

        foreach ($groupedOperators->except($internalVendorName) as $vendorName => $items) {
            $orderedGroups->put($vendorName, $items);
        }

        return view('master.operator.index_spv_internal', [
            'groupedOperators' => $orderedGroups,
            'internalVendorName' => $internalVendorName,
        ]);
    }
}
