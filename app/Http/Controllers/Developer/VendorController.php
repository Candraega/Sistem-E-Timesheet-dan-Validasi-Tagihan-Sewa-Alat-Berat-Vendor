<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::withCount([
            'users',
            'heavyEquipments',
            'operators',
            'purchaseOrders',
            'timesheets',
        ])->orderBy('name', 'asc')->get();

        return view('developer.vendors.index', compact('vendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:vendors,name'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'pic_name' => ['nullable', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'bank_account' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'inactive', 'blacklist'])],
        ]);

        Vendor::create($validated);

        return redirect()->route('developer.vendors.index')->with('success', 'Vendor berhasil ditambahkan!');
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('vendors', 'name')->ignore($vendor->id)],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'pic_name' => ['nullable', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'bank_account' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'inactive', 'blacklist'])],
        ]);

        $vendor->update($validated);

        return redirect()->route('developer.vendors.index')->with('success', 'Vendor berhasil diperbarui!');
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->loadCount([
            'users',
            'heavyEquipments',
            'operators',
            'purchaseOrders',
            'timesheets',
            'recapDocuments',
        ]);

        $relatedDataCount = $vendor->users_count
            + $vendor->heavy_equipments_count
            + $vendor->operators_count
            + $vendor->purchase_orders_count
            + $vendor->timesheets_count
            + $vendor->recap_documents_count;

        if ($relatedDataCount > 0) {
            return redirect()
                ->route('developer.vendors.index')
                ->with('error', 'Vendor tidak bisa dihapus karena masih terhubung dengan akun, unit, operator, PO, timesheet, atau dokumen rekap.');
        }

        $vendor->delete();

        return redirect()->route('developer.vendors.index')->with('success', 'Vendor berhasil dihapus!');
    }
}
