<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Timesheet;
use App\Models\Vendor;
use App\Models\HeavyEquipment;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalyticsController extends Controller
{
    public function index()
    {
        $vendors = Vendor::all();
        $categories = HeavyEquipment::select('category')->distinct()->pluck('category'); 

        $recentTimesheets = Timesheet::with(['details.heavy_equipment.vendor'])
            ->where('status', '!=', 'deleted')
            ->orderBy('doc_date', 'desc')
            ->paginate(10);
        
        return view('manager.analytics', compact('vendors', 'categories', 'recentTimesheets'));
    }

    public function getStats(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $vendor_id = $request->vendor;
        $kategori = $request->kategori;
        $search = $request->search; 
        $queryBase = Timesheet::with(['details.heavy_equipment.vendor'])
            ->whereMonth('doc_date', $bulan)
            ->where('status', '!=', 'deleted');

        if ($vendor_id && $vendor_id !== 'semua') {
            $queryBase->whereHas('details.heavy_equipment', function($q) use ($vendor_id) {
                $q->where('vendor_id', $vendor_id);
            });
        }

        if ($kategori && $kategori !== 'semua') {
            $queryBase->whereHas('details', function($q) use ($kategori) {
                $q->where('category', $kategori);
            });
        }

        $tableQuery = clone $queryBase;
        
        if ($search) {
            $tableQuery->whereHas('details.heavy_equipment', function($q) use ($search) {
                $q->where('unit_code', 'like', "%{$search}%");
            });
        }
        
        $paginatedTable = $tableQuery->orderBy('doc_date', 'desc')->paginate(10);
        
        $paginatedTable->getCollection()->transform(function($log) {
            return [
                'doc_date' => Carbon::parse($log->doc_date)->format('d M Y'),
                'status' => str_replace('_', ' ', $log->status),
                'total_hours' => $log->details->sum('total_hours'),
                'total_harga' => $log->details->sum('total_harga'),
                'units' => $log->details->map(function($d) {
                    return [
                        'code' => $d->heavy_equipment->unit_code ?? 'Unknown',
                        'vendor' => optional($d->heavy_equipment->vendor)->name ?? 'Internal KPI'
                    ];
                })
            ];
        });
        $timesheets = (clone $queryBase)->orderBy('doc_date', 'asc')->get();
        $topUnits = $timesheets->flatMap->details
            ->groupBy('heavy_equipment_id')
            ->map(function ($group) {
                $unit = optional($group->first()->heavy_equipment);
                $vendorName = optional($unit->vendor)->name ?? 'Internal KPI';

                return [
                    'unit_code' => $unit->unit_code ?? 'Unknown',
                    'vendor' => $vendorName,
                    'total_hours' => $group->sum('total_hours')
                ];
            })
            ->sortByDesc('total_hours')
            ->take(5)
            ->values();


        $barCategories = $topUnits->map(function ($item) {
            return $item['unit_code'] . ' (' . $item['vendor'] . ')';
        })->values()->toArray();

        $barSeries = $topUnits->pluck('total_hours')->values()->toArray();

        $totalBiaya = $timesheets->sum('estimated_cost');
        $totalJam = $timesheets->sum('total_hours');
        $unitAktif = $timesheets->flatMap->details->pluck('heavy_equipment_id')->unique()->count();
        $dates = $timesheets->pluck('doc_date')->unique()->values();

        $trendCost = $timesheets->groupBy('doc_date')
            ->map(fn($g) => $g->sum('estimated_cost') / 1000000)
            ->values();

        $trendHours = $timesheets->groupBy('doc_date')
            ->map(fn($g) => $g->sum('total_hours'))
            ->values();
        $details = $timesheets->flatMap->details
            ->filter(function ($detail) use ($vendor_id, $kategori) {
                $unit = $detail->heavy_equipment;

                if ($vendor_id && $vendor_id !== 'semua' && optional($unit)->vendor_id != $vendor_id) {
                    return false;
                }

                if ($kategori && $kategori !== 'semua' && ($detail->category ?? optional($unit)->category) !== $kategori) {
                    return false;
                }

                return true;
            })
            ->values();

        $vendorCosts = $details->groupBy(function ($detail) {
            $vendor = optional(optional($detail->heavy_equipment)->vendor)->name;
            return $vendor ? $vendor : 'Internal KPI';
        })->map(function ($group) {
            return $group->sum(function ($detail) {
                return $detail->total_harga > 0
                    ? (float) $detail->total_harga
                    : ((float) $detail->total_hours * (float) $detail->price_per_hour);
            });
        })->filter(fn ($value) => $value > 0);

        $totalAll = $vendorCosts->sum();

        $donutLabels = array_values($vendorCosts->keys()->toArray());

        $donutSeries = array_values(
            $vendorCosts->map(function ($value) use ($totalAll) {
                return $totalAll > 0 ? round(($value / $totalAll) * 100, 1) : 0;
            })->toArray()
        );
        $storingData = $timesheets->flatMap->details
            ->filter(fn($d) => $d->deduction_hours > 0)
            ->groupBy('heavy_equipment_id')
            ->map(function ($group) {
                $unit = optional($group->first()->heavy_equipment);

                return [
                    'id' => $unit->unit_code ?? 'Unknown Unit',
                    'vendorName' => optional($unit->vendor)->name ?? 'Internal KPI',
                    'count' => $group->count(),
                    'hours' => $group->sum('deduction_hours')
                ];
            })
            ->sortByDesc('count')
            ->take(5)
            ->values();

        // TOTAL INSIDEN
        $totalStoring = $timesheets->flatMap->details
            ->filter(fn($d) => $d->deduction_hours > 0)
            ->count();

        // =======================
        // AI ANALYTICS (CLEAN & SHORT)
        // =======================
        $aiParts = [];

        // TREND
        $biayaPerHari = $timesheets->groupBy('doc_date')->map(fn($g) => $g->sum('estimated_cost'));
        $first = $biayaPerHari->first();
        $last = $biayaPerHari->last();

        if ($first && $last) {
            $diff = $last - $first;

            $aiParts[] = $diff > 0
                ? "Biaya operasional meningkat sebesar Rp " . number_format($diff, 0, ',', '.')
                : "Biaya operasional menurun sebesar Rp " . number_format(abs($diff), 0, ',', '.');
        }

        // VENDOR
        if ($vendorCosts->count() > 0) {
            $topVendor = $vendorCosts->sortDesc()->keys()->first();
            $topValue = $vendorCosts->sortDesc()->first();
            $persen = $totalAll > 0 ? round(($topValue / $totalAll) * 100, 1) : 0;

            $aiParts[] = "{$topVendor} mendominasi pengeluaran ({$persen}%)";
        }

        // STORING
        if ($storingData->count() > 0) {
            $top = $storingData->first();
            $aiParts[] = "Unit {$top['id']} paling sering mengalami gangguan ({$top['count']}x)";
        }

        // EFISIENSI
        $efficiency = $totalJam > 0 ? $totalBiaya / $totalJam : 0;
        $aiParts[] = "Biaya rata-rata Rp " . number_format($efficiency, 0, ',', '.') . " per jam";

        // FINAL (MAX 3 KALIMAT)
        $aiText = collect($aiParts)->take(3)->implode(". ") . ".";
        return response()->json([
            'dates' => $dates,
            'trendCost' => $trendCost,
            'trendHours' => $trendHours,
            'totalBiaya' => $totalBiaya,
            'totalJam' => $totalJam,
            'unitAktif' => $unitAktif,
            'aiText' => $aiText,
            'storingUnits' => $storingData,
            'unitRusak' => $totalStoring,
            'barCategories' => $barCategories,
            'barSeries' => $barSeries,
            'donut' => $donutSeries,
            'donutLabels' => $donutLabels,
            'tableData' => $paginatedTable 
        ]);
    }

    public function export(Request $request, string $type)
    {
        abort_unless(in_array($type, ['pdf', 'excel']), 404);

        $data = $this->buildExportData($request);
        $filename = 'Executive_Analytics_' . $data['safePeriod'] . '_' . date('Ymd_His');

        if ($type === 'excel') {
            return response()
                ->view('manager.analytics_export', $data)
                ->header('Content-Type', 'application/vnd-ms-excel')
                ->header('Content-Disposition', "attachment; filename={$filename}.xls");
        }

        $pdf = Pdf::loadView('manager.analytics_export', $data)
            ->setPaper('A4', 'landscape');

        return $pdf->stream("{$filename}.pdf");
    }

    private function buildExportData(Request $request): array
    {
        $bulan = (int) $request->input('bulan', date('m'));
        $year = (int) $request->input('year', date('Y'));
        $vendorId = $request->input('vendor', 'semua');
        $kategori = $request->input('kategori', 'semua');
        $search = $request->input('search');

        $query = Timesheet::with(['foreman', 'details.heavy_equipment.vendor'])
            ->whereMonth('doc_date', $bulan)
            ->whereYear('doc_date', $year)
            ->where('status', '!=', 'deleted');

        if ($vendorId && $vendorId !== 'semua') {
            $query->whereHas('details.heavy_equipment', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
            });
        }

        if ($kategori && $kategori !== 'semua') {
            $query->whereHas('details', function ($q) use ($kategori) {
                $q->where('category', $kategori);
            });
        }

        if ($search) {
            $query->whereHas('details.heavy_equipment', function ($q) use ($search) {
                $q->where('unit_code', 'like', "%{$search}%");
            });
        }

        $timesheets = $query->orderBy('doc_date', 'asc')->get();
        $details = $timesheets->flatMap(function ($timesheet) {
                return $timesheet->details->each(function ($detail) use ($timesheet) {
                    $detail->setRelation('timesheet', $timesheet);
                });
            })
            ->filter(function ($detail) use ($vendorId, $kategori, $search) {
                $unit = $detail->heavy_equipment;

                if ($vendorId && $vendorId !== 'semua' && optional($unit)->vendor_id != $vendorId) {
                    return false;
                }

                if ($kategori && $kategori !== 'semua' && ($detail->category ?? optional($unit)->category) !== $kategori) {
                    return false;
                }

                if ($search && stripos(optional($unit)->unit_code ?? $detail->unit_code ?? '', $search) === false) {
                    return false;
                }

                return true;
            })
            ->values();

        $totalBiaya = $details->sum(function ($detail) {
            return $detail->total_harga > 0
                ? (float) $detail->total_harga
                : ((float) $detail->total_hours * (float) $detail->price_per_hour);
        });

        $vendorName = 'Semua Vendor';
        if ($vendorId && $vendorId !== 'semua') {
            $vendorName = optional(Vendor::find($vendorId))->name ?? 'Vendor Terpilih';
        }

        return [
            'timesheets' => $timesheets,
            'details' => $details,
            'periodText' => Carbon::create($year, $bulan, 1)->translatedFormat('F Y'),
            'safePeriod' => Carbon::create($year, $bulan, 1)->format('Ym'),
            'vendorName' => $vendorName,
            'kategori' => ($kategori && $kategori !== 'semua') ? $kategori : 'Semua Alat',
            'search' => $search ?: '-',
            'totalBiaya' => $totalBiaya,
            'totalJam' => $details->sum('total_hours'),
            'unitAktif' => $details->pluck('heavy_equipment_id')->unique()->filter()->count(),
            'totalStoring' => $details->filter(fn ($detail) => $detail->deduction_hours > 0)->count(),
            'generatedAt' => Carbon::now()->format('d/m/Y H:i'),
        ];
    }
}
