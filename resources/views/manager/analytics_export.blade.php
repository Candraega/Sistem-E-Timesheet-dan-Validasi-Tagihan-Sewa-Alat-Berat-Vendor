<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Executive Analytics</title>
    <style>
        @page { margin: 1cm; size: A4 landscape; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 8pt; color: #111827; }
        h1 { margin: 0; font-size: 16pt; text-transform: uppercase; }
        .muted { color: #64748b; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 8px; margin-bottom: 12px; }
        .meta { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .meta td { padding: 2px 4px; }
        .summary { width: 100%; border-collapse: collapse; margin: 12px 0; }
        .summary td { border: 1px solid #cbd5e1; padding: 8px; }
        .summary .label { font-size: 7pt; color: #64748b; text-transform: uppercase; font-weight: bold; }
        .summary .value { font-size: 13pt; font-weight: bold; margin-top: 3px; }
        .data { width: 100%; border-collapse: collapse; }
        .data th, .data td { border: 1px solid #111827; padding: 5px; vertical-align: top; }
        .data th { background: #f1f5f9; text-transform: uppercase; font-size: 7pt; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .nowrap { white-space: nowrap; }
    </style>
</head>
<body>
@php
    if (!function_exists('analyticsFormatHours')) {
        function analyticsFormatHours($value) {
            $number = (float) $value;
            return rtrim(rtrim(number_format($number, 2, ',', '.'), '0'), ',') . ' Jam';
        }
    }
@endphp

<div class="header">
    <h1>Executive Analytics</h1>
    <div class="muted">Laporan utilisasi, biaya operasional, dan storing alat berat</div>
    <table class="meta">
        <tr>
            <td width="12%" class="text-bold">Periode</td>
            <td width="2%">:</td>
            <td width="36%">{{ $periodText }}</td>
            <td width="12%" class="text-bold">Tanggal Cetak</td>
            <td width="2%">:</td>
            <td width="36%">{{ $generatedAt }}</td>
        </tr>
        <tr>
            <td class="text-bold">Vendor</td>
            <td>:</td>
            <td>{{ $vendorName }}</td>
            <td class="text-bold">Kategori</td>
            <td>:</td>
            <td>{{ $kategori }}</td>
        </tr>
        <tr>
            <td class="text-bold">Pencarian Unit</td>
            <td>:</td>
            <td colspan="4">{{ $search }}</td>
        </tr>
    </table>
</div>

<table class="summary">
    <tr>
        <td width="25%">
            <div class="label">Total Serapan Dana</div>
            <div class="value">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</div>
        </td>
        <td width="25%">
            <div class="label">Total Jam Kerja</div>
            <div class="value">{{ analyticsFormatHours($totalJam) }}</div>
        </td>
        <td width="25%">
            <div class="label">Unit Aktif</div>
            <div class="value">{{ number_format($unitAktif, 0, ',', '.') }} Unit</div>
        </td>
        <td width="25%">
            <div class="label">Insiden Storing</div>
            <div class="value">{{ number_format($totalStoring, 0, ',', '.') }} Kasus</div>
        </td>
    </tr>
</table>

<table class="data">
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="9%">Tanggal</th>
            <th width="13%">No Timesheet</th>
            <th width="12%">Foreman</th>
            <th width="8%">Shift</th>
            <th width="13%">Unit</th>
            <th width="12%">Vendor</th>
            <th width="10%">Kategori</th>
            <th width="7%">Jam</th>
            <th width="7%">Storing</th>
            <th width="10%">Biaya</th>
            <th width="8%">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($details as $detail)
            @php
                $timesheet = $detail->timesheet;
                $unit = $detail->heavy_equipment;
                $biaya = $detail->total_harga > 0
                    ? (float) $detail->total_harga
                    : ((float) $detail->total_hours * (float) $detail->price_per_hour);
            @endphp
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center nowrap">{{ \Carbon\Carbon::parse($timesheet->doc_date)->format('d/m/Y') }}</td>
                <td>{{ $timesheet->timesheet_no }}</td>
                <td>{{ $timesheet->foreman->name ?? '-' }}</td>
                <td class="text-center">{{ $timesheet->shift }}</td>
                <td>{{ $detail->unit_code ?? $unit->unit_code ?? '-' }}</td>
                <td>{{ optional(optional($unit)->vendor)->name ?? 'Internal KPI' }}</td>
                <td>{{ $detail->category ?? $unit->category ?? '-' }}</td>
                <td class="text-center nowrap">{{ analyticsFormatHours($detail->total_hours) }}</td>
                <td class="text-center nowrap">{{ analyticsFormatHours($detail->deduction_hours) }}</td>
                <td class="text-right nowrap">Rp {{ number_format($biaya, 0, ',', '.') }}</td>
                <td class="text-center">{{ strtoupper(str_replace('_', ' ', $timesheet->status)) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="12" class="text-center">Data tidak ditemukan pada filter ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</body>
</html>
