<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Models\Timesheet;
use App\Http\Controllers\Controller;
use App\Models\TimesheetDetail;
use App\Models\User;
use App\Models\PurchaseOrder;
use App\Models\Vendor;
use App\Models\RecapDocument;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ReportController extends Controller
{
    public function print(Request $request)
    {
        $tipe = $request->input('tipe', 'print');
        $mode_laporan = $request->input('mode', 'operasional');
        $user = Auth::user();

        $sanitize = function ($text) {
            return preg_replace('/[\/\\:*?"<>|]/', '-', $text);
        };

        // 1. CETAK SATUAN (SINGLE TIMESHEET)
        if ($request->filled('id')) {
            $timesheet = Timesheet::with([
                'foreman',
                'spv',
                'manager',
                'purchaseOrder',
                'details' => function ($query) use ($user) {
                    if ($user->role === 'vendor') {
                        $query->whereHas('heavy_equipment', function ($q) use ($user) {
                            $q->where('vendor_id', $user->vendor_id);
                        });
                    }
                },
                'details.heavy_equipment'
            ])->findOrFail($request->id);

            $safe_no = $sanitize($timesheet->timesheet_no);
            $filename = "Timesheet_" . $safe_no;

            if ($tipe == 'excel') {
                return response()
                    ->view('report.print_single_excel', compact('timesheet'))
                    ->header('Content-Type', 'application/vnd-ms-excel')
                    ->header('Content-Disposition', "attachment; filename={$filename}.xls");
            }

            $pdf = Pdf::loadView('report.print_single_pdf', compact('timesheet'))
                ->setPaper('A4', 'portrait');

            return $pdf->stream("{$filename}.pdf");
        }

        // 2. CETAK REKAPITULASI
        $period_type = $request->input('period_type', 'month');
        $periode_text = 'SEMUA PERIODE';

        if ($period_type == 'month') {
            $m = (int) $request->input('month', date('m'));
            $y = (int) $request->input('year', date('Y'));
            $periode_text = 'BULAN ' . strtoupper(Carbon::create()->month($m)->translatedFormat('F')) . ' ' . $y;
        } elseif ($period_type == 'year') {
            $year = (int) $request->input('year', date('Y'));
            $periode_text = 'TAHUN ' . $year;
        } elseif ($period_type == 'range') {
            $start = $request->input('start_date');
            $end = $request->input('end_date');
            if ($start && $end) {
                $periode_text = Carbon::parse($start)->format('d M Y') . ' s/d ' . Carbon::parse($end)->format('d M Y');
            }
        }

        $query = TimesheetDetail::with([
            'timesheet.foreman',
            'timesheet.spv',
            'timesheet.manager',
            'timesheet.purchaseOrder',
            'heavy_equipment'
        ])
        ->whereHas('timesheet', function ($q) use ($request, $period_type) {
            $q->where('status', '!=', 'deleted');

            if ($request->filled('status') && $request->status !== 'all') {
                $q->where('status', $request->status);
            } else {
                $q->where('status', 'approved');
            }

            if ($request->filled('shift')) {
                $q->where('shift', $request->shift);
            }

            if ($request->filled('foreman_id') && $request->foreman_id !== 'all') {
                $q->where('foreman_id', $request->foreman_id);
            }

            if ($request->filled('purchase_order_id') && $request->purchase_order_id !== 'all') {
                $q->where('purchase_order_id', $request->purchase_order_id);
            }

            if ($period_type === 'month') {
                $q->whereMonth('doc_date', (int) $request->input('month', date('m')))
                  ->whereYear('doc_date', (int) $request->input('year', date('Y')));
            } elseif ($period_type === 'year') {
                $q->whereYear('doc_date', (int) $request->input('year', date('Y')));
            } elseif ($period_type === 'range') {
                if ($request->start_date) {
                    $q->whereDate('doc_date', '>=', $request->start_date);
                }
                if ($request->end_date) {
                    $q->whereDate('doc_date', '<=', $request->end_date);
                }
            }
        });

        $target_vendor_id = $request->input('vendor_id');
        if ($user->role === 'vendor') {
            $target_vendor_id = $user->vendor_id;
        }

        if ($target_vendor_id && $target_vendor_id !== 'all') {
            $query->whereHas('heavy_equipment', function ($q) use ($target_vendor_id) {
                $q->where('vendor_id', $target_vendor_id);
            });
        }

        $details = $query->get()->sortBy(function ($detail) {
            return $detail->category . '-' . $detail->timesheet->doc_date;
        });

        $grouped = $details->groupBy(function ($item) {
            return strtoupper($item->category ?? 'LAINNYA');
        });

        $header_foreman = 'SEMUA FOREMAN';
        if ($request->filled('foreman_id') && $request->foreman_id !== 'all') {
            $foreman = User::find($request->foreman_id);
            if ($foreman) {
                $header_foreman = strtoupper($foreman->name);
            }
        }

        $header_shift = $request->filled('shift') ? strtoupper($request->shift) : 'ALL SHIFT';

        $header_vendor = 'SEMUA VENDOR';
        if ($target_vendor_id && $target_vendor_id !== 'all') {
            $vendor = Vendor::find($target_vendor_id);
            if ($vendor) {
                $header_vendor = strtoupper($vendor->name);
            }
        }

        $header_po = 'SEMUA PO';
        if ($request->filled('purchase_order_id') && $request->purchase_order_id !== 'all') {
            $selectedPo = PurchaseOrder::find($request->purchase_order_id);
            if ($selectedPo) {
                $header_po = strtoupper($selectedPo->nomor_po);
            }
        }

        $recapDocument = null;
        $recapQrBase64 = null;
        $recapValidationUrl = null;

        if ($tipe !== 'excel' && $details->isNotEmpty()) {
            $totalTimesheets = $details->pluck('timesheet_id')->unique()->count();
            $totalHoursDecimal = (float) $details->sum('total_hours');
            $totalHoursInteger = (int) round($totalHoursDecimal);
            $totalAmount = (float) $details->sum(function ($detail) {
                $jam = (float) ($detail->total_hours ?? 0);
                $rate = (float) ($detail->price_per_hour ?? 0);
                return ($detail->total_harga > 0) ? (float) $detail->total_harga : ($jam * $rate);
            });

            $resolvedPurchaseOrderId = $this->resolvePurchaseOrderId($request, $details);
            $resolvedVendorId = $this->resolveVendorId($target_vendor_id, $details);
            $periodCode = $this->resolvePeriodCode($request, $period_type);

            $recapDocument = DB::transaction(function () use (
                $resolvedPurchaseOrderId,
                $resolvedVendorId,
                $totalTimesheets,
                $totalHoursInteger,
                $totalAmount,
                $periodCode,
                $user
            ) {
                $documentNo = $this->generateRecapDocumentNo($resolvedPurchaseOrderId, $periodCode);

                return RecapDocument::create([
                    'document_no'      => $documentNo,
                    'qr_token'         => (string) Str::uuid(),
                    'purchase_order_id'=> $resolvedPurchaseOrderId,
                    'vendor_id'        => $resolvedVendorId,
                    'total_timesheets' => $totalTimesheets,
                    'total_hours'      => $totalHoursInteger,
                    'total_amount'     => $totalAmount,
                    'generated_by'     => $user->id,
                ]);
            });

            $recapValidationUrl = route('validate.recap', $recapDocument->qr_token);
            $qrSvg = QrCode::format('svg')->size(120)->margin(1)->generate($recapValidationUrl);
            $recapQrBase64 = base64_encode($qrSvg);
        }

        $data = [
            'mode_laporan'      => $mode_laporan,
            'periode_text'      => $periode_text,
            'header_foreman'    => $header_foreman,
            'header_shift'      => $header_shift,
            'header_vendor'     => $header_vendor,
            'header_po'         => $header_po,
            'grouped'           => $grouped,
            'recapDocument'     => $recapDocument,
            'recapQrBase64'     => $recapQrBase64,
            'recapValidationUrl'=> $recapValidationUrl,
        ];

        $filename = $sanitize('Laporan_Timesheet_' . $mode_laporan . '_' . date('Ymd'));

        if ($tipe == 'excel') {
            return response()
                ->view('report.print_pdf', $data)
                ->header('Content-Type', 'application/vnd-ms-excel')
                ->header('Content-Disposition', "attachment; filename={$filename}.xls");
        }

        $pdf = Pdf::loadView('report.print_pdf', $data)
            ->setPaper('A4', 'portrait');

        return $pdf->stream("{$filename}.pdf");
    }

    private function resolvePurchaseOrderId(Request $request, $details): ?int
    {
        if ($request->filled('purchase_order_id') && $request->purchase_order_id !== 'all') {
            return (int) $request->purchase_order_id;
        }

        $poIds = $details->pluck('timesheet.purchase_order_id')->filter()->unique()->values();
        return $poIds->count() === 1 ? (int) $poIds->first() : null;
    }

    private function resolveVendorId($targetVendorId, $details): ?int
    {
        if (!empty($targetVendorId) && $targetVendorId !== 'all') {
            return (int) $targetVendorId;
        }

        $vendorIds = $details->pluck('timesheet.vendor_id')->filter()->unique()->values();
        return $vendorIds->count() === 1 ? (int) $vendorIds->first() : null;
    }

    private function resolvePeriodCode(Request $request, string $periodType): string
    {
        if ($periodType === 'month') {
            $month = (int) $request->input('month', date('m'));
            $year = (int) $request->input('year', date('Y'));
            return sprintf('%04d%02d', $year, $month);
        }

        if ($periodType === 'year') {
            $year = (int) $request->input('year', date('Y'));
            return sprintf('%04d%02d', $year, 1);
        }

        if ($periodType === 'range' && $request->filled('start_date')) {
            return Carbon::parse($request->start_date)->format('Ym');
        }

        return now()->format('Ym');
    }

    private function generateRecapDocumentNo(?int $purchaseOrderId, string $periodCode): string
    {
        $poSegment = $purchaseOrderId ? 'PO' : 'ALL';
        $prefix = 'RECAP-' . $poSegment . '-' . $periodCode . '-';

        $lastDoc = RecapDocument::where('document_no', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($lastDoc) {
            $lastSeq = (int) substr($lastDoc->document_no, -3);
            $nextNumber = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
