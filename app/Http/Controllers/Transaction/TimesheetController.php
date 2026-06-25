<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\HeavyEquipment;
use App\Models\Operator;
use App\Models\Timesheet;
use App\Models\TimesheetDetail;
use App\Models\Storing;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Notifications\TimesheetNotification;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class TimesheetController extends Controller
{
    public function index()
    {
        $data = Timesheet::where('status', '!=', 'deleted')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transaction.timesheet.index', compact('data'));
    }

    // --- 1. TAMPILKAN FORM (VIEW) ---
    public function create()
    {
        $user = Auth::user();
        $is_proxy_input = in_array($user->role, ['admin', 'spv']);
        $list_foreman = \App\Models\User::where('role', 'foreman')->get();

        $raw_units = HeavyEquipment::with('vendor')
            ->whereIn('status', ['active', 'standby', 'breakdown'])
            ->orderBy('category', 'asc')
            ->orderBy('unit_code', 'asc')
            ->get();

        $master_kendaraan = $raw_units->map(function ($item) {
            return [
                'id'        => $item->id,
                'kategori'  => $item->category,
                'nopol'     => $item->unit_code,
                'operator'  => $item->operator ?? '-',
                'vendor_id' => $item->vendor_id,
                'vendor'    => $item->vendor->name ?? 'Internal',
                'rate'      => $item->price_per_hour
            ];
        });

        $raw_operators = Operator::where('is_active', true)->get();
        $master_operator = $raw_operators->map(function ($op) {
            $lisensi = 'Tanpa Lisensi';
            if (!empty($op->sio_number) && $op->sio_number != '-') {
                $lisensi = 'SIO: ' . $op->sio_number;
            } elseif (!empty($op->sim_number) && $op->sim_number != '-') {
                $lisensi = 'SIM: ' . $op->sim_number;
            }
            return [
                'id'        => $op->id,
                'nama'      => $op->name,
                // 'phone'     => $op->phone,
                'vendor_id' => $op->vendor_id, 
                'lisensi'   => $lisensi
            ];
        });

        $recent_bookings = \App\Models\TimesheetDetail::with('timesheet')->whereHas('timesheet', function ($q) {
            $q->where('doc_date', '>=', now()->subDays(30)->toDateString())
                ->where('status', '!=', 'rejected');
        })->get()->map(function ($detail) {
            return [
                'date'        => $detail->timesheet->doc_date,
                'unit_id'     => $detail->heavy_equipment_id,
                'operator_id' => $detail->operator_id,
                'start'       => date('H:i', strtotime($detail->start_time)),
                'end'         => date('H:i', strtotime($detail->end_time))
            ];
        });

        $list_lokasi = ["Pit Arahan", "Disposal Barat", "Front Loading A", "Workshop", "Jalan Hauling KM 5"];

        return view('transaction.timesheet.create', [
            'is_proxy_input'         => $is_proxy_input,
            'list_foreman'           => $list_foreman,
            'json_master_kendaraan'  => $master_kendaraan->toJson(),
            'json_master_operator'   => $master_operator->toJson(),
            'json_lokasi'            => json_encode($list_lokasi),
            'cost_no_found'          => 'CC-101',
            'json_existing_bookings' => $recent_bookings->toJson(),
            'cost_nm_found'          => 'Mining Operation',
            'persno'                 => $user->id,
            'persnm'                 => $user->name,
        ]);
    }
// --- 2. PROSES SIMPAN (BACKEND LOGIC) ---
    public function store(Request $request)
    {
        $request->validate([
            'doc_date'  => 'required|date',
            'items'     => 'required|array',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ], [
            'latitude.required'  => 'Lokasi GPS tidak ditemukan! Pastikan GPS aktif.',
            'longitude.required' => 'Lokasi GPS tidak ditemukan! Pastikan GPS aktif.',
        ]);

        $pusat_lat = -7.955939;
        $pusat_lng = 112.616239;
        $user_lat = $request->latitude;
        $user_lng = $request->longitude;

        $theta = $pusat_lng - $user_lng;
        $miles = (sin(deg2rad($pusat_lat)) * sin(deg2rad($user_lat))) + (cos(deg2rad($pusat_lat)) * cos(deg2rad($user_lat)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $meters = $miles * 60 * 1.1515 * 1.609344 * 1000;

        $radius_maksimal = 2000;

        if ($meters > $radius_maksimal) {
            return response()->json([
                'status'   => 'error',
                'message'  => 'Gagal Absen! Anda berada di luar area proyek (' . round($meters) . ' meter dari pusat).',
                'map_data' => ['user_lat' => $user_lat, 'user_lng' => $user_lng, 'pusat_lat' => $pusat_lat, 'pusat_lng' => $pusat_lng, 'radius' => $radius_maksimal]
            ], 403);
        }

        $foreman_id = $request->has('foreman_id') && !empty($request->foreman_id) ? $request->foreman_id : Auth::id();

        $storing_map = [];
        if ($request->has('storing_json') && !empty($request->storing_json)) {
            $storing_map = json_decode($request->storing_json, true);
        }

        $existing_bookings = TimesheetDetail::whereHas('timesheet', function ($q) use ($request) {
            $q->where('doc_date', $request->doc_date)
                ->where('status', '!=', 'rejected'); 
        })->get();

        $session_bookings = []; 

        DB::beginTransaction();
        try {
            $semua_unit_ids = [];
            foreach ($request->items as $cat_group) {
                foreach ($cat_group as $row) {
                    if (!empty($row['id_kendaraan'])) {
                        $semua_unit_ids[] = $row['id_kendaraan'];
                    }
                }
            }

            $vendor_ids_unik = HeavyEquipment::whereIn('id', $semua_unit_ids)
                ->whereNotNull('vendor_id')
                ->distinct()
                ->pluck('vendor_id');

            if ($vendor_ids_unik->count() > 1) {
                throw new \Exception(
                    'Gagal menyimpan! Semua alat dalam 1 formulir timesheet wajib berasal dari VENDOR YANG SAMA. ' .
                    'Ditemukan alat dari ' . $vendor_ids_unik->count() . ' vendor berbeda. ' .
                    'Pisahkan laporan untuk tiap vendor.'
                );
            }

            $detected_vendor_id = $vendor_ids_unik->first();
            $bulan = date('m');
            $tahun = date('Y');
            $romawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$bulan - 1];

            $last_ts = \App\Models\Timesheet::whereMonth('doc_date', $bulan)
                ->whereYear('doc_date', $tahun)
                ->latest()
                ->first();
            $next_no = $last_ts ? ((int) substr($last_ts->timesheet_no, -4)) + 1 : 1;
            $formatted_no = str_pad($next_no, 4, '0', STR_PAD_LEFT);

$nomor_dokumen = "KPI/TS/" . $tahun . "/" . $romawi . "/" . $formatted_no;
            $timesheet = Timesheet::create([
                'timesheet_no' => $nomor_dokumen,
                'foreman_id'   => $foreman_id,
                'doc_date'     => $request->doc_date,
                'shift'        => $request->shift ?? 'Non Shift',
                'location'     => $request->lokasi ?? 'General',
                'remarks'      => $request->remarks_header,
                'status'       => 'pending_spv',
                'vendor_id'    => $detected_vendor_id, 
            ]);


            $grand_total_hours = 0;
            $grand_total_cost = 0;

            foreach ($request->items as $cat_group) {
                foreach ($cat_group as $row) {
                    $start_time = $row['start'];
                    $end_time   = $row['end'];
                    $rest_hours = floatval($row['rest'] ?? 0);

                    $d1 = new \DateTime($request->doc_date . ' ' . $start_time);
                    $d2 = new \DateTime($request->doc_date . ' ' . $end_time);
                    if ($d2 < $d1) {
                        $d2->modify('+1 day');
                    } 

                    $ts_start = $d1->getTimestamp();
                    $ts_end   = $d2->getTimestamp();

                    $unit_id = $row['id_kendaraan'];
                    $input_operator = $row['operator_id'] ?? null;
                    $operator_id = null;
                    $opName = 'Tanpa Operator';

                    if (!empty($input_operator)) {
                        if (is_numeric($input_operator)) {
                            $operator_id = $input_operator;
                            $opData = Operator::find($operator_id);
                            $opName = $opData ? $opData->name : 'Tanpa Operator';
                        } else {
                            $operator_id = null;
                            $opName = $input_operator;
                        }
                    }

                    // Satpam Cek DB
                    foreach ($existing_bookings as $booking) {
                        $bd1 = new \DateTime($request->doc_date . ' ' . $booking->start_time);
                        $bd2 = new \DateTime($request->doc_date . ' ' . $booking->end_time);
                        if ($bd2 < $bd1) $bd2->modify('+1 day');

                        $bts_start = $bd1->getTimestamp();
                        $bts_end   = $bd2->getTimestamp();

                        if ($ts_start < $bts_end && $ts_end > $bts_start) {
                            if ($booking->heavy_equipment_id == $unit_id) {
                                throw new \Exception("Unit ini sudah dipakai pada jam " . $booking->start_time . " - " . $booking->end_time . " oleh laporan lain.");
                            }
                            if ($operator_id && $booking->operator_id == $operator_id) {
                                throw new \Exception("Operator ini sedang bertugas di unit lain pada jam " . $booking->start_time . " - " . $booking->end_time . ".");
                            }
                        }
                    }

                    // Satpam Cek Sesi (Form saat ini)
                    foreach ($session_bookings as $sess) {
                        if ($ts_start < $sess['end'] && $ts_end > $sess['start']) {
                            if ($sess['unit_id'] == $unit_id) throw new \Exception("Gagal! Anda menginput Unit yang sama pada jam yang bertabrakan di form ini.");
                            if ($operator_id && $sess['operator_id'] == $operator_id) throw new \Exception("Gagal! Anda menginput Operator yang sama pada jam yang bertabrakan di form ini.");
                        }
                    }

                    $session_bookings[] = ['start' => $ts_start, 'end' => $ts_end, 'unit_id' => $unit_id, 'operator_id' => $operator_id];

                    $diff_seconds = $ts_end - $ts_start;
                    $diff_hours   = $diff_seconds / 3600;

                    $row_uid = $row['uid_row'] ?? null;
                    $storing_deduction = 0;

                    if ($row_uid && isset($storing_map[$row_uid])) {
                        foreach ($storing_map[$row_uid] as $store_item) {
                            $durasi_store = floatval($store_item['durasi']);
                            $storing_deduction += $durasi_store;

                            $photo_path = null;
                            if (!empty($store_item['foto'])) {
                                if (preg_match('/^data:image\/(\w+);base64,/', $store_item['foto'], $type)) {
                                    $image_data = substr($store_item['foto'], strpos($store_item['foto'], ',') + 1);
                                    $image_type = strtolower($type[1]);
                                    $image_base64 = base64_decode($image_data);
                                    $filename = 'storing_' . time() . '_' . Str::random(5) . '.' . $image_type;
                                    Storage::disk('public')->put('storing_photos/' . $filename, $image_base64);
                                    $photo_path = 'storing_photos/' . $filename;
                                }
                            }

                            Storing::create([
                                'storing_no'          => 'BRK-' . strtoupper(Str::random(6)),
                                'heavy_equipment_id'  => $unit_id,
                                'reporter_id'         => $foreman_id,
                                'breakdown_time'      => $request->doc_date . ' ' . $store_item['start'],
                                'end_time'            => $request->doc_date . ' ' . $store_item['end'],
                                'duration'            => $store_item['durasi'],
                                'problem_description' => $store_item['desc'] ?? 'Laporan Timesheet',
                                'category'            => $store_item['jenis'] ?? 'light',
                                'status'              => 'open',
                                'photo_proof'         => $photo_path
                            ]);

                            try {
                                $unit_data = \App\Models\HeavyEquipment::find($unit_id);
                                if ($unit_data && $unit_data->vendor_id) {
                                    $userVendors = \App\Models\User::where('vendor_id', $unit_data->vendor_id)->get();
                                    foreach ($userVendors as $userVendor) {
                                        $pesan_vendor = "🚨 DARURAT: Alat berat " . ($unit_data->unit_code ?? 'Anda') . " dilaporkan mengalami kerusakan (Breakdown) pada jam " . $store_item['start'] . " - " . $store_item['end'] . ". Silakan segera kirim mekanik!";
                                        $userVendor->notify(new \App\Notifications\TimesheetNotification($timesheet, $pesan_vendor, 'vendor'));
                                    }
                                }
                            } catch (\Exception $e) {
                                \Illuminate\Support\Facades\Log::error('Gagal notif Vendor Breakdown: ' . $e->getMessage());
                            }
                        }
                    }
                    
                    $net_hours = $diff_hours - $rest_hours - $storing_deduction;
                    if ($net_hours < 0) $net_hours = 0;

                    $unit_data = HeavyEquipment::find($unit_id);
                    $tarif_per_jam = $unit_data->price_per_hour ?? 0;
                    $total_harga   = $net_hours * $tarif_per_jam;

                    $grand_total_hours += $net_hours;
                    $grand_total_cost += $total_harga;

                    TimesheetDetail::create([
                        'timesheet_id'       => $timesheet->id,
                        'heavy_equipment_id' => $unit_id,
                        'operator_id'        => $operator_id,
                        'unit_code'          => $unit_data->unit_code ?? '-',
                        'category'           => $unit_data->category ?? 'Lainnya',
                        'operator_name'      => $opName,
                        'price_per_hour'     => $tarif_per_jam,
                        'total_harga'        => $total_harga,
                        'start_time'         => $start_time,
                        'end_time'           => $end_time,
                        'total_hours'        => $net_hours,
                        'deduction_hours'    => $rest_hours + $storing_deduction,
                        'work_type'          => ($storing_deduction > 0) ? 'breakdown' : 'working',
                        'remarks'            => $row['desc'] ?? '-',
                    ]);
                }
            }

            $timesheet->update([
                'total_hours'    => $grand_total_hours,
                'estimated_cost' => $grand_total_cost
            ]);

            // PINDAHIN KODINGAN LOG KE DALAM TRY
            \App\Models\TimesheetLog::create([
                'timesheet_id' => $timesheet->id,
                'user_id'      => Auth::id(),
                'action'       => 'created',
                'notes'        => 'Foreman membuat laporan timesheet baru.'
            ]);

            DB::commit();

            // PENGIRIMAN EMAIL DIBUAT TERPISAH BIAR GAK NGERUSAK PROSES SAVE KALAU GAGAL
            try {
                $spvs = User::where('role', 'spv')->get();
                $pesan = "Ada dokumen Timesheet BARU dari Foreman yang menunggu verifikasi Anda.";
                $waktu_tunggu = 0;
                
                foreach ($spvs as $spv) {
                    $spv->notify((new TimesheetNotification($timesheet, $pesan, 'spv'))
                        ->delay(now()->addSeconds($waktu_tunggu)));
                    $waktu_tunggu += 3; 
                }
            } catch (\Exception $e) {
                Log::error('Gagal kirim notif SPV: ' . $e->getMessage());
            }

            return response()->json(['status' => 'success', 'message' => 'Laporan berhasil disimpan! No: ' . $timesheet->timesheet_no]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }
    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $kilometers = $miles * 60 * 1.1515 * 1.609344;
        $meters = $kilometers * 1000;
        return $meters;
    }

    public function show(Request $request, $id)
    {
        $user = Auth::user();

        $timesheetQuery = \App\Models\Timesheet::with([
            'foreman',
            'spv',
            'manager',
            'vendor',
            'purchaseOrder',
            'logs.user',
            'details' => function ($query) use ($user) {
                if ($user->role === 'vendor') {
                    $query->whereHas('heavy_equipment', function ($q) use ($user) {
                        $q->where('vendor_id', $user->vendor_id);
                    });
                }
            },
            'details.heavy_equipment',
            'details.operator'
        ])->whereKey($id);

        if ($user->role === 'vendor') {
            if (empty($user->vendor_id)) {
                abort(403, 'Akun vendor belum terhubung ke data vendor.');
            }

            $timesheetQuery->where('vendor_id', $user->vendor_id);
        }

        $timesheet = $timesheetQuery->firstOrFail();

        $grouped_details = $timesheet->details->groupBy(function ($detail) {
            return $detail->category ?? optional($detail->heavy_equipment)->category ?? 'LAINNYA';
        });

        $unit_ids = $timesheet->details->pluck('heavy_equipment_id')->unique();
        $storings = \App\Models\Storing::whereIn('heavy_equipment_id', $unit_ids)
            ->whereDate('breakdown_time', $timesheet->doc_date)
            ->get()
            ->groupBy('heavy_equipment_id');

        if ($request->ajax()) {
            return view('transaction.timesheet._modal_detail', compact('timesheet', 'grouped_details', 'storings'))->render();
        }

        return view('transaction.timesheet.show', compact('timesheet', 'grouped_details', 'storings'));
    }

    // --- 3. TAMPILKAN FORM EDIT (VIEW) ---
    public function edit($id)
    {
        $user = Auth::user();
        $timesheet = Timesheet::with('details')->findOrFail($id);

        if (in_array($timesheet->status, ['pending_manager', 'approved'])) {
            return redirect()->back()->with('error', 'Timesheet yang sudah lolos approve SPV tidak dapat diedit!');
        }

        $is_proxy_input = in_array($user->role, ['admin', 'spv']);
        $list_foreman = \App\Models\User::where('role', 'foreman')->get();

        $raw_units = HeavyEquipment::with('vendor')
            ->whereIn('status', ['active', 'standby', 'breakdown'])
            ->orderBy('category', 'asc')
            ->orderBy('unit_code', 'asc')
            ->get();

        $master_kendaraan = $raw_units->map(function ($item) {
            return [
                'id'        => $item->id,
                'kategori'  => $item->category,
                'nopol'     => $item->unit_code,
                'operator'  => $item->operator ?? '-',
                'vendor_id' => $item->vendor_id,
                'vendor'    => $item->vendor->name ?? 'Internal',
                'rate'      => $item->price_per_hour
            ];
        });

        $raw_operators = Operator::where('is_active', true)->get();
        $master_operator = $raw_operators->map(function ($op) {
            $lisensi = 'Tanpa Lisensi';
            if (!empty($op->sio_number) && $op->sio_number != '-') $lisensi = 'SIO: ' . $op->sio_number;
            elseif (!empty($op->sim_number) && $op->sim_number != '-') $lisensi = 'SIM: ' . $op->sim_number;

            return [
                'id'        => $op->id,
                'nama'      => $op->name,
                // 'phone'     => $op->phone,
                'vendor_id' => $op->vendor_id,
                'lisensi'   => $lisensi
            ];
        });

        $list_lokasi = ["Pit Arahan", "Disposal Barat", "Front Loading A", "Workshop", "Jalan Hauling KM 5"];

        $existing_items = [];
        $existing_storings = [];

        foreach ($timesheet->details as $detail) {
            $uid = $detail->id; 
            $existing_items[] = [
                'uid'         => $detail->id,
                'kategori'    => $detail->category ?? 'Lainnya',
                'unit_id'     => $detail->heavy_equipment_id,
                'operator_id' => $detail->operator_id ?? $detail->operator_name, // <-- AMBIL ID ATAU NAMA KALAU DARURAT
                'start'       => date('H:i', strtotime($detail->start_time)),
                'end'         => date('H:i', strtotime($detail->end_time)),
                'rest'        => $detail->deduction_hours,
                'desc'        => $detail->remarks
            ];

            $storings = \App\Models\Storing::where('heavy_equipment_id', $detail->heavy_equipment_id)
                ->whereDate('breakdown_time', $timesheet->doc_date)
                ->get();

            $storing_arr = [];
            foreach ($storings as $st) {
                $storing_arr[] = [
                    'start'  => date('H:i', strtotime($st->breakdown_time)),
                    'end'    => $st->end_time ? date('H:i', strtotime($st->end_time)) : '',
                    'durasi' => $st->duration,
                    'jenis'  => strtolower($st->category),
                    'desc'   => $st->problem_description,
                    'foto'   => $st->photo_proof ? asset('storage/' . $st->photo_proof) : ''
                ];
            }

            if (count($storing_arr) > 0) {
                $existing_storings[$uid] = $storing_arr;
            }
        }
        $cost_nm_found = true; 

        return view('transaction.timesheet.edit', [
            'persno'                 => $user->id,
            'persnm'                 => $user->name,
            'cost_no_found'          => 'CC-101',
            'timesheet'              => $timesheet,
            'cost_nm_found'          => $cost_nm_found,
            'is_proxy_input'         => $is_proxy_input,
            'list_foreman'           => $list_foreman,
            'json_master_kendaraan'  => $master_kendaraan->toJson(),
            'json_master_operator'   => $master_operator->toJson(),
            'json_lokasi'            => json_encode($list_lokasi),
            'json_existing_items'    => json_encode($existing_items),
            'json_existing_storings' => json_encode($existing_storings),
        ]);
    }

    // --- 4. PROSES UPDATE DATA (BACKEND LOGIC) ---
    public function update(Request $request, $id)
    {
        $request->validate([
            'doc_date'  => 'required|date',
            'items'     => 'required|array',
        ]);

        $timesheet = Timesheet::with('details')->findOrFail($id);

        if (in_array($timesheet->status, ['pending_manager', 'approved'])) {
            return response()->json(['status' => 'error', 'message' => 'Timesheet yang sudah lolos approve SPV tidak bisa diedit!'], 403);
        }

        $foreman_id = $request->has('foreman_id') && !empty($request->foreman_id) ? $request->foreman_id : Auth::id();
        $storing_map = [];
        if ($request->has('storing_json') && !empty($request->storing_json)) {
            $storing_map = json_decode($request->storing_json, true);
        }

        $session_bookings = [];

        DB::beginTransaction();
        try {
            $timesheet->update([
                'foreman_id'   => $foreman_id,
                'shift'        => $request->shift ?? 'Non Shift',
                'location'     => $request->lokasi ?? 'General',
                'remarks'      => $request->remarks_header,
                'status'       => 'pending_spv', 
            ]);

            $old_unit_ids = $timesheet->details->pluck('heavy_equipment_id')->unique();
            \App\Models\Storing::whereIn('heavy_equipment_id', $old_unit_ids)
                ->whereDate('breakdown_time', $timesheet->doc_date)
                ->delete();

            $timesheet->details()->delete();

            $grand_total_hours = 0;
            $grand_total_cost = 0;

            foreach ($request->items as $cat_group) {
                foreach ($cat_group as $row) {
                    $start_time = $row['start'];
                    $end_time   = $row['end'];
                    $rest_hours = floatval($row['rest'] ?? 0);

                    $d1 = new \DateTime($timesheet->doc_date . ' ' . $start_time);
                    $d2 = new \DateTime($timesheet->doc_date . ' ' . $end_time);
                    if ($d2 < $d1) {
                        $d2->modify('+1 day');
                    }

                    $ts_start = $d1->getTimestamp();
                    $ts_end   = $d2->getTimestamp();
                    $unit_id = $row['id_kendaraan'];
                    $input_operator = $row['operator_id'] ?? null;
                    $operator_id = null;
                    $opName = 'Tanpa Operator';

                    if (!empty($input_operator)) {
                        if (is_numeric($input_operator)) {
                            // Milih dari dropdown
                            $operator_id = $input_operator;
                            $opData = Operator::find($operator_id);
                            $opName = $opData ? $opData->name : 'Tanpa Operator';
                        } else {
                            // Ngetik manual (Jalur Darurat)
                            $operator_id = null;
                            $opName = $input_operator;
                        }
                    }

                    foreach ($session_bookings as $sess) {
                        if ($ts_start < $sess['end'] && $ts_end > $sess['start']) {
                            if ($sess['unit_id'] == $unit_id) throw new \Exception("Gagal! Anda menginput Unit yang sama pada jam yang bertabrakan.");
                            if ($operator_id && $sess['operator_id'] == $operator_id) throw new \Exception("Gagal! Anda menginput Operator yang sama pada jam yang bertabrakan.");
                        }
                    }
                    $session_bookings[] = ['start' => $ts_start, 'end' => $ts_end, 'unit_id' => $unit_id, 'operator_id' => $operator_id];

                    $diff_hours   = ($ts_end - $ts_start) / 3600;
                    $row_uid = $row['uid_row'] ?? null;
                    $storing_deduction = 0;

                    if ($row_uid && isset($storing_map[$row_uid])) {
                        foreach ($storing_map[$row_uid] as $store_item) {
                            $durasi_store = floatval($store_item['durasi']);
                            $storing_deduction += $durasi_store;

                            $photo_path = null;
                            if (!empty($store_item['foto'])) {
                                if (preg_match('/^data:image\/(\w+);base64,/', $store_item['foto'], $type)) {
                                    $image_data = substr($store_item['foto'], strpos($store_item['foto'], ',') + 1);
                                    $image_base64 = base64_decode($image_data);
                                    $filename = 'storing_' . time() . '_' . Str::random(5) . '.' . strtolower($type[1]);
                                    \Illuminate\Support\Facades\Storage::disk('public')->put('storing_photos/' . $filename, $image_base64);
                                    $photo_path = 'storing_photos/' . $filename;
                                } else {
                                    $url_parts = explode('storage/', $store_item['foto']);
                                    if (isset($url_parts[1])) $photo_path = $url_parts[1];
                                }
                            }

                            \App\Models\Storing::create([
                                'storing_no'          => 'BRK-' . strtoupper(Str::random(6)),
                                'heavy_equipment_id'  => $unit_id,
                                'reporter_id'         => $foreman_id,
                                'breakdown_time'      => $timesheet->doc_date . ' ' . $store_item['start'],
                                'end_time'            => $store_item['end'] ? ($timesheet->doc_date . ' ' . $store_item['end']) : null,
                                'duration'            => $store_item['durasi'],
                                'problem_description' => $store_item['desc'] ?? '-',
                                'category'            => $store_item['jenis'] ?? 'light',
                                'status'              => 'open',
                                'photo_proof'         => $photo_path
                            ]);
                        }
                    }

                    $net_hours = $diff_hours - $rest_hours - $storing_deduction;
                    if ($net_hours < 0) $net_hours = 0;

                    $unit_data = \App\Models\HeavyEquipment::find($unit_id);
                    $tarif_per_jam = $unit_data->price_per_hour ?? 0;
                    $total_harga = $net_hours * $tarif_per_jam;

                    $grand_total_hours += $net_hours;
                    $grand_total_cost += $total_harga;

                    \App\Models\TimesheetDetail::create([
                        'timesheet_id'       => $timesheet->id,
                        'heavy_equipment_id' => $unit_id,
                        'operator_id'        => $operator_id,
                        'unit_code'          => $unit_data->unit_code ?? '-',
                        'category'           => $unit_data->category ?? 'Lainnya',
                        'operator_name'      => $opName,
                        'price_per_hour'     => $tarif_per_jam,
                        'total_harga'        => $total_harga,
                        'start_time'         => $start_time,
                        'end_time'           => $end_time,
                        'total_hours'        => $net_hours,
                        'deduction_hours'    => $rest_hours + $storing_deduction,
                        'work_type'          => ($storing_deduction > 0) ? 'breakdown' : 'working',
                        'remarks'            => $row['desc'] ?? '-',
                    ]);
                }
            }

            $timesheet->update([
                'total_hours'    => $grand_total_hours,
                'estimated_cost' => $grand_total_cost
            ]);

            DB::commit();

            try {
                $spvs = User::where('role', 'spv')->get();
                $pesan = "Ada dokumen Timesheet BARU dari Foreman yang menunggu verifikasi Anda.";

                $waktu_tunggu = 0;
                foreach ($spvs as $spv) {
                    $spv->notify((new TimesheetNotification($timesheet, $pesan, 'spv'))
                        ->delay(now()->addSeconds($waktu_tunggu)));
                    $waktu_tunggu += 3; 
                }
            } catch (\Exception $e) {
                Log::error('Gagal kirim notif Store: ' . $e->getMessage());
            }
            \App\Models\TimesheetLog::create([
                'timesheet_id' => $timesheet->id,
                'user_id'      => Auth::id(), 
                'action'       => 'revised',
                'notes'        => 'Foreman melakukan revisi dokumen.'
            ]);

            return response()->json(['status' => 'success', 'message' => 'Laporan berhasil diperbarui!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    public function destroy($id)
    {
        $timesheet = Timesheet::findOrFail($id);

        if (Auth::id() != $timesheet->foreman_id) {
            return response()->json(['status' => 'error', 'message' => 'Akses Ditolak! Anda bukan pembuat laporan ini.'], 403);
        }

        if (in_array($timesheet->status, ['pending_manager', 'approved'])) {
            return response()->json(['status' => 'error', 'message' => 'Timesheet yang sudah lolos approve SPV tidak dapat dihapus!'], 403);
        }

        $timesheet->status = 'deleted';
        $timesheet->save();

        \App\Models\TimesheetLog::create([
            'timesheet_id' => $timesheet->id,
            'user_id'      => Auth::id(),
            'action'       => 'deleted', 
            'notes'        => 'Foreman membatalkan/menghapus laporan timesheet.' 
        ]);
        return response()->json(['status' => 'success', 'message' => 'Laporan Timesheet berhasil dihapus!']);
    }

    // API: Ambil Detail Alat Berat, Vendor, Operator & Histori Terakhir
    public function getEquipmentDetails($id)
    {
        $equipment = \App\Models\HeavyEquipment::with('vendor')->findOrFail($id);

        $operators = [];
        if ($equipment->vendor_id) {
            $operators = \App\Models\Operator::where('vendor_id', $equipment->vendor_id)
                            ->where('is_active', 1) 
                            ->orderBy('name', 'asc')
                            ->get();
        }

        $last_usage = \App\Models\TimesheetDetail::where('heavy_equipment_id', $id)
            ->whereHas('timesheet', function($q) {
                $q->where('foreman_id', Auth::user()->id); 
            })
            ->latest('id') 
            ->first();

        $last_operator_id = $last_usage ? $last_usage->operator_id : null;
        $last_operator_name = $last_usage ? $last_usage->operator_name : ''; 

        return response()->json([
            'status'             => 'success',
            'equipment_code'     => $equipment->unit_code,
            'vendor_name'        => $equipment->vendor ? $equipment->vendor->name : 'Milik Sendiri (Internal)',
            'operators'          => $operators,
            'last_operator_id'   => $last_operator_id,
            'last_operator_name' => $last_operator_name
        ]);
    }
}
