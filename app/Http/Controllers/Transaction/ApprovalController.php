<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Timesheet;
use App\Models\PurchaseOrder;
use App\Notifications\TimesheetNotification;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;


class ApprovalController extends Controller
{
    /**
     * Tampilkan halaman detail approval.
     * Untuk Manager, kita juga sertakan daftar PO existing vendor terkait
     * agar bisa ditawarkan sebagai pilihan cepat (quick-pick).
     */
    public function show($id)
    {
        $user = Auth::user();

        $timesheet = Timesheet::with([
            'foreman',
            'vendor',           
            'purchaseOrder',    
            'details' => function ($query) use ($user) {
                if ($user->role === 'vendor') {
                    $query->whereHas('heavy_equipment', function ($q) use ($user) {
                        $q->where('vendor_id', $user->vendor_id);
                    });
                }
            },
            'details.heavy_equipment',
            'details.operator',
            'logs.user',
        ])->findOrFail($id);

        $existing_pos = collect(); 
        if ($user->role === 'manager' && $timesheet->vendor_id) {
            $existing_pos = PurchaseOrder::where('vendor_id', $timesheet->vendor_id)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        }

        return view('transaction.approval.show', compact('timesheet', 'existing_pos'));
    }

    public function process(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'reason' => 'nullable|string',
        ]);

        $timesheet = Timesheet::findOrFail($id);

        $user      = Auth::user();
        $user_role = $user->role;

        $message_flash = '';

        if ($request->action == 'reject') {
            $timesheet->status        = 'rejected';
            $timesheet->reject_reason = $request->reason . ' (Ditolak oleh ' . ucfirst($user_role) . ')';

            if ($user_role === 'spv') {
                $timesheet->spv_id          = $user->id;
                $timesheet->spv_approved_at = now();
            } elseif ($user_role === 'manager') {
                $timesheet->manager_id          = $user->id;
                $timesheet->manager_approved_at = now();
            }

            $timesheet->save();
            $message_flash = 'Dokumen ditolak.';

            // Notifikasi balik ke Foreman
            try {
                $foreman = User::find($timesheet->foreman_id);
                if ($foreman) {
                    $pesan = "Maaf, Timesheet (No: {$timesheet->timesheet_no}) telah DITOLAK oleh " . strtoupper($user_role) . ". Alasan: " . $request->reason;
                    $foreman->notify(new TimesheetNotification($timesheet, $pesan, 'foreman'));
                }
            } catch (\Exception $e) {
                Log::error('Gagal notif Reject ke Foreman: ' . $e->getMessage());
            }

            \App\Models\TimesheetLog::create([
                'timesheet_id' => $timesheet->id,
                'user_id'      => $user->id,
                'action'       => 'rejected',
                'notes'        => 'Dokumen ditolak oleh ' . strtoupper($user_role) . '. Alasan: ' . $request->reason
            ]);
        }

        // ================================================================
        // LOGIKA APPROVE (Beda Level)
        // ================================================================
        if ($request->action == 'approve') {

            if ($user_role === 'spv') {
                // Level 1 SPV → Lempar ke Manager
                $timesheet->status          = 'pending_manager';
                $timesheet->spv_id          = $user->id;
                $timesheet->spv_approved_at = now();
                $message_flash              = 'Dokumen disetujui SPV! Lanjut ke Manager.';

                // Notif ke semua Manager
                try {
                    $managers = User::where('role', 'manager')->get();
                    $pesan    = "Timesheet (No: {$timesheet->timesheet_no}) telah diverifikasi oleh SPV dan kini menunggu Approval Final Anda.";
                    foreach ($managers as $mgr) {
                        $mgr->notify(new TimesheetNotification($timesheet, $pesan, 'manager'));
                    }
                } catch (\Exception $e) {
                    Log::error('Gagal notif Approve SPV ke Manager: ' . $e->getMessage());
                }

                \App\Models\TimesheetLog::create([
                    'timesheet_id' => $timesheet->id,
                    'user_id'      => $user->id,
                    'action'       => 'approved_spv',
                    'notes'        => 'Dokumen diverifikasi dan disetujui oleh SPV.'
                ]);

            } elseif ($user_role === 'manager') {
                // ============================================================
                // LEVEL 2: MANAGER (FINAL APPROVAL + SIMPAN NOMOR PO)
                // ============================================================

                // --- Validasi khusus: wajib ada nomor PO ---
                $request->validate([
                    'nomor_po' => 'required|string|max:80',
                ], [
                    'nomor_po.required' => 'Nomor PO wajib diisi sebelum Final Approve!'
                ]);

                $nomor_po_bersih = strtoupper(str_replace(' ', '', $request->nomor_po));

                // Pastikan setelah dicuci tidak kosong
                if (empty($nomor_po_bersih)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Nomor PO tidak valid setelah diformat. Harap periksa kembali.'
                    ], 422);
                }

                DB::beginTransaction();
                try {
                    $purchase_order = PurchaseOrder::firstOrCreate(
                        [   
                            'nomor_po'  => $nomor_po_bersih,
                            'vendor_id' => $timesheet->vendor_id,
                        ]
                    );

                    // Update timesheet: pasang PO ID, set manager, dan ubah status final
                    $timesheet->status                = 'approved';
                    $timesheet->manager_id            = $user->id;
                    $timesheet->manager_approved_at   = now();
                    $timesheet->purchase_order_id     = $purchase_order->id; // <-- Kunci Final
                    $timesheet->save();

                    // Log aktivitas Manager
                    \App\Models\TimesheetLog::create([
                        'timesheet_id' => $timesheet->id,
                        'user_id'      => $user->id,
                        'action'       => 'approved_manager',
                        'notes'        => 'Dokumen mendapatkan Final Approval dari Manager. PO: ' . $nomor_po_bersih
                            . ($purchase_order->wasRecentlyCreated ? ' (PO Baru Dibuat)' : ' (PO Existing Dipakai)')
                    ]);

                    DB::commit();

                    // Notif ke Foreman
                    try {
                        $foreman = User::find($timesheet->foreman_id);
                        if ($foreman) {
                            $pesan = "Selamat! Timesheet (No: {$timesheet->timesheet_no}) telah mendapatkan APPROVAL FINAL dari Manager. PO: {$nomor_po_bersih}. Dokumen siap dicetak.";
                            $foreman->notify(new TimesheetNotification($timesheet, $pesan, 'foreman'));
                        }
                    } catch (\Exception $e) {
                        Log::error('Gagal notif Final Approve ke Foreman: ' . $e->getMessage());
                    }

                    // Notif ke Vendor
                    try {
                        $timesheet->load('details.heavy_equipment');
                        $vendor_ids = $timesheet->details->map(function ($d) {
                            return $d->heavy_equipment->vendor_id ?? null;
                        })->filter()->unique()->toArray();

                        if (!empty($vendor_ids)) {
                            $userVendors = User::whereIn('vendor_id', $vendor_ids)->get();
                            foreach ($userVendors as $uv) {
                                $pesan_v = "✅ SAH: Timesheet (No: {$timesheet->timesheet_no}) telah disetujui Final oleh Manager. PO: {$nomor_po_bersih}. Jam kerja sah untuk ditagihkan.";
                                $uv->notify(new TimesheetNotification($timesheet, $pesan_v, 'vendor'));
                            }
                        }
                    } catch (\Exception $e) {
                        Log::error('Gagal notif Vendor Final Approve: ' . $e->getMessage());
                    }

                    $message_flash = 'Dokumen Final Disetujui! PO ' . $nomor_po_bersih . ' tersimpan.';

                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json(['success' => true, 'message' => $message_flash]);
                    }
                    return redirect()->back()->with('success', $message_flash);

                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error('Gagal Final Approve: ' . $e->getMessage());

                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
                    }
                    return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
                }

            } else {
                return abort(403, 'Anda tidak punya hak akses approval.');
            }

            $timesheet->save();
        }

        // --- PENGEMBALIAN RESPONSE (untuk SPV / Reject) ---
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message_flash]);
        }

        return redirect()->back()->with('success', $message_flash);
    }

    /**
     * API: Ambil detail timesheet sebagai JSON (untuk modal notifikasi).
     */
    public function getDetails($id)
    {
        $timesheet = Timesheet::with([
            'details.heavy_equipment',
            'details.operator',
            'foreman',
            'vendor',
            'purchaseOrder',
        ])->findOrFail($id);

        $timesheet->formatted_date = date('d F Y', strtotime($timesheet->doc_date));

        return response()->json($timesheet);
    }
}