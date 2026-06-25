<?php
if (!function_exists('formatJamTeks')) {
    function formatJamTeks($decimal) {
        if(empty($decimal)) return '0j';
        $jam = floor($decimal);
        $menit = round(($decimal - $jam) * 60);
        $teks = '';
        if ($jam > 0) $teks .= $jam . 'j ';
        if ($menit > 0) $teks .= $menit . 'm';
        return trim($teks) ?: '0j';
    }
}

$grouped_details = $timesheet->details->groupBy(function($item) {
    return strtoupper($item->heavy_equipment->category ?? 'LAINNYA');
});
?>
<table border="0" cellpadding="3" cellspacing="0" style="font-family: Arial, sans-serif; font-size: 10pt;">

    <tr>
        <td colspan="10" align="center" style="font-size: 14pt; font-weight: bold;">LAPORAN TIMESHEET ALAT BERAT</td>
    </tr>
    <tr>
        <td colspan="10" align="center">NO. DOKUMEN: {{ $timesheet->timesheet_no }}</td>
    </tr>
    <tr><td colspan="10"></td></tr>

    <tr>
        <td style="font-weight: bold;">TANGGAL</td>
        <td>:</td>
        <td colspan="3">{{ \Carbon\Carbon::parse($timesheet->doc_date)->format('d/m/Y') }}</td>

        <td style="font-weight: bold;">LOKASI KERJA</td>
        <td>:</td>
        <td colspan="3">{{ strtoupper($timesheet->location ?? 'General Area') }}</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">FOREMAN</td>
        <td>:</td>
        <td colspan="3">{{ strtoupper($timesheet->foreman->name ?? 'N/A') }}</td>

        <td style="font-weight: bold;">SHIFT</td>
        <td>:</td>
        <td colspan="3">{{ strtoupper($timesheet->shift ?? 'Non Shift') }}</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">NOMOR PO</td>
        <td>:</td>
        <td colspan="3">{{ $timesheet->purchaseOrder->nomor_po ?? '-' }}</td>
        <td colspan="5"></td>
    </tr>
    <tr><td colspan="10"></td></tr>

    <tr>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">NO</th>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">TANGGAL</th>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">UNIT / NOPOL</th>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">OPERATOR</th>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">SHIFT</th>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">JAM KERJA</th>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">TOTAL JAM</th>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">RATE / JAM</th>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">TOTAL BIAYA</th>
        <th style="border: 1px solid #000; background-color: #e2e8f0; font-weight: bold;">CATATAN DETAIL</th>
    </tr>

    @php
        $grand_total_jam = 0;
        $grand_total_rp = 0;
    @endphp

    @forelse($grouped_details as $kategori => $items)
        <tr>
            <td colspan="10" style="border: 1px solid #000; background-color: #f8f9fa; font-weight: bold;">KATEGORI: {{ $kategori }}</td>
        </tr>

        @php
            $sub_total_jam = 0;
            $sub_total_rp = 0;
            $no = 1;
        @endphp

        @foreach($items as $d)
            @php
                $jam = floatval($d->total_hours);
                $rate = floatval($d->price_per_hour);
                $total_biaya = $d->total_harga > 0 ? $d->total_harga : ($jam * $rate);

                $sub_total_jam += $jam;
                $sub_total_rp += $total_biaya;
            @endphp
            <tr>
                <td align="center" style="border: 1px solid #000;">{{ $no++ }}</td>
                <td align="center" style="border: 1px solid #000;">{{ \Carbon\Carbon::parse($timesheet->doc_date)->format('d/m/Y') }}</td>
                <td align="center" style="border: 1px solid #000;">{{ $d->unit_code ?? optional($d->heavy_equipment)->unit_code ?? '-' }}</td>
                <td style="border: 1px solid #000;">{{ $d->operator_name ?? '-' }}</td>
                <td align="center" style="border: 1px solid #000;">{{ $timesheet->shift ?? '-' }}</td>
                <td align="center" style="border: 1px solid #000;">{{ substr($d->start_time, 0, 5) }} - {{ substr($d->end_time, 0, 5) }}</td>
                <td align="center" style="border: 1px solid #000; font-weight: bold;">{{ formatJamTeks($jam) }}</td>
                <td align="right" style="border: 1px solid #000;">Rp {{ number_format($rate, 0, ',', '.') }}</td>
                <td align="right" style="border: 1px solid #000;">Rp {{ number_format($total_biaya, 0, ',', '.') }}</td>
                <td style="border: 1px solid #000;">{{ $d->remarks ?? '-' }}</td>
            </tr>
        @endforeach

        <tr>
            <td colspan="6" align="right" style="border: 1px solid #000; font-weight: bold; background-color: #f8f9fa;">SUBTOTAL {{ $kategori }}:</td>
            <td align="center" style="border: 1px solid #000; font-weight: bold; background-color: #f8f9fa;">{{ formatJamTeks($sub_total_jam) }}</td>
            <td style="border: 1px solid #000; background-color: #f8f9fa;"></td>
            <td align="right" style="border: 1px solid #000; font-weight: bold; background-color: #f8f9fa;">Rp {{ number_format($sub_total_rp, 0, ',', '.') }}</td>
            <td style="border: 1px solid #000; background-color: #f8f9fa;"></td>
        </tr>

        @php
            $grand_total_jam += $sub_total_jam;
            $grand_total_rp += $sub_total_rp;
        @endphp

    @empty
        <tr>
            <td colspan="10" align="center" style="border: 1px solid #000;">Tidak ada detail alat berat pada dokumen ini.</td>
        </tr>
    @endforelse

    <tr>
        <td colspan="6" align="right" style="border: 1px solid #000; font-weight: bold;">GRAND TOTAL KESELURUHAN:</td>
        <td align="center" style="border: 1px solid #000; font-weight: bold;">{{ formatJamTeks($grand_total_jam) }}</td>
        <td style="border: 1px solid #000;"></td>
        <td align="right" style="border: 1px solid #000; font-weight: bold;">Rp {{ number_format($grand_total_rp, 0, ',', '.') }}</td>
        <td style="border: 1px solid #000;"></td>
    </tr>

    <tr><td colspan="10"></td></tr>

    <tr>
        <td colspan="10" style="font-weight: bold; text-decoration: underline;">Catatan Laporan Foreman (Global):</td>
    </tr>
    <tr>
        <td colspan="10" style="font-style: italic;">{{ $timesheet->remarks ?: 'Tidak ada catatan tambahan.' }}</td>
    </tr>

    <tr><td colspan="10"></td></tr>
    <tr><td colspan="10"></td></tr>

    <tr>
        <td colspan="3" align="center">Dibuat Oleh,</td>
        <td colspan="3" align="center">Diperiksa Oleh,</td>
        <td colspan="4" align="center">Disetujui Oleh,</td>
    </tr>
    <tr>
        <td colspan="3" align="center" style="height: 60px; vertical-align: bottom;">
            <strong><u>{{ strtoupper($timesheet->foreman->name ?? '.........................') }}</u></strong>
        </td>
        <td colspan="3" align="center" style="height: 60px; vertical-align: bottom;">
            <strong><u>{{ strtoupper($timesheet->spv->name ?? '.........................') }}</u></strong>
        </td>
        <td colspan="4" align="center" style="height: 60px; vertical-align: bottom;">
            <strong><u>{{ strtoupper($timesheet->manager->name ?? '.........................') }}</u></strong>
        </td>
    </tr>
    <tr>
        <td colspan="3" align="center">Foreman / Pelapor</td>
        <td colspan="3" align="center">Supervisor</td>
        <td colspan="4" align="center">Manager</td>
    </tr>
</table>
