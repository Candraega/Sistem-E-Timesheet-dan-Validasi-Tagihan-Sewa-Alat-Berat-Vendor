<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Timesheet</title>
    <style>
        @page { margin: 1cm; size: A4 portrait; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 8pt; color: #000; background-color: #fff; }

        .header-wrapper { margin-bottom: 15px; }
        .header-title { text-align: center; margin-bottom: 10px; }
        .header-title h3 { margin: 0; font-size: 14pt; font-weight: bold; text-transform: uppercase; color: #000; }
        .header-title .periode { font-weight: bold; font-size: 10pt; margin: 2px 0; color: #000; }

        .meta-table { width: 100%; border-collapse: collapse; font-size: 9pt; margin-top: 5px; color: #000; }
        .meta-table td { padding: 2px; vertical-align: top; }
        .meta-label { font-weight: bold; width: 15%; }
        .meta-sep { width: 2%; text-align: center; }
        .meta-val { width: 33%; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; color: #000; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 5px; vertical-align: middle; }

        .data-table th {
            background-color: #fff;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7.5pt;
            border-bottom: 1px solid #000;
        }

        .cat-header {
            background-color: #fff;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }

        .row-subtotal {
            background-color: #fff;
            font-weight: bold;
        }
        .row-subtotal td {
            border-top: 1px dashed #000;
            border-bottom: 1px solid #000;
        }

        .row-grandtotal {
            background-color: #fff;
            font-weight: bold;
            font-size: 9pt;
        }
        .row-grandtotal td {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .text-money { font-family: 'Courier New', monospace; text-align: right; white-space: nowrap; }
    </style>
</head>
<body>

    @php
        $base_cols = 8;
        $total_cols = ($mode_laporan == 'financial') ? ($base_cols + 2) : $base_cols;

        if (!function_exists('formatJamTeks')) {
            function formatJamTeks($decimal) {
                $jam = floor($decimal);
                $menit = round(($decimal - $jam) * 60);
                $teks = '';
                if ($jam > 0) $teks .= $jam . 'j ';
                if ($menit > 0) $teks .= $menit . 'm';
                return trim($teks) ?: '0j';
            }
        }
    @endphp

    <div class="header-wrapper">
        <div class="header-title">
            <h3>Laporan Rekapitulasi Timesheet Alat Berat</h3>
            <div class="periode">PERIODE: {{ $periode_text }}</div>
        </div>

        <hr style="border: 0; border-top: 2px solid #000; margin: 5px 0 10px 0;">

        <table class="meta-table">
            <tr>
                <td class="meta-label">FOREMAN</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ $header_foreman }}</td>

                <td class="meta-label">JENIS LAPORAN</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ ($mode_laporan == 'financial') ? 'FINANCIAL (COSTING)' : 'OPERASIONAL (JAM KERJA)' }}</td>
            </tr>
            <tr>
                <td class="meta-label">SHIFT</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ $header_shift }}</td>
                <td class="meta-label">VENDOR</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ $header_vendor }}</td>
            </tr>
            <tr>
                <td class="meta-label">NOMOR PO</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ $header_po ?? 'SEMUA PO' }}</td>
                <td class="meta-label">TGL CETAK</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
    </div>

    @if($grouped->isEmpty())
        <div style="text-align:center; padding: 20px; border: 1px dashed #000; font-weight: bold;">
            DATA TIDAK DITEMUKAN PADA PERIODE INI.
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th width="4%">NO</th>
                    <th width="10%">TANGGAL</th>
                    <th width="12%">UNIT / NOPOL</th>
                    <th width="14%">OPERATOR</th>
                    <th width="8%">SHIFT</th>
                    <th width="12%">JAM KERJA</th>
                    <th width="10%">NOMOR PO</th>
                    <th width="8%">TOTAL JAM</th>
                    @if($mode_laporan == 'financial')
                        <th width="10%">RATE / JAM</th>
                        <th width="12%">TOTAL BIAYA</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @php
                    $grand_total_jam = 0;
                    $grand_total_rp = 0;
                @endphp

                @foreach($grouped as $kategori => $items)
                    @php
                        $sub_total_jam = 0;
                        $sub_total_rp = 0;
                    @endphp

                    <tr><td colspan="{{ $total_cols }}" class="cat-header">KATEGORI: {{ $kategori }}</td></tr>

                    @foreach($items as $index => $d)
                        @php
                            $jam = floatval($d->total_hours);
                            $rate = floatval($d->price_per_hour);
                            $total_biaya = $d->total_harga > 0 ? $d->total_harga : ($jam * $rate);

                            $sub_total_jam += $jam;
                            $sub_total_rp += $total_biaya;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($d->timesheet->doc_date)->format('d/m/Y') }}</td>
                            <td>{{ $d->unit_code }}</td>
                            <td>{{ $d->operator_name }}</td>
                            <td class="text-center">{{ $d->timesheet->shift }}</td>
                            <td class="text-center">{{ substr($d->start_time, 0, 5) }} - {{ substr($d->end_time, 0, 5) }}</td>
                            <td class="text-center">{{ $d->timesheet->purchaseOrder->nomor_po ?? '-' }}</td>
                            <td class="text-center text-bold">{{ formatJamTeks($jam) }}</td>

                            @if($mode_laporan == 'financial')
                                <td class="text-money">Rp {{ number_format($rate, 0, ',', '.') }}</td>
                                <td class="text-money">Rp {{ number_format($total_biaya, 0, ',', '.') }}</td>
                            @endif
                        </tr>
                    @endforeach

                    <tr class="row-subtotal">
                        <td colspan="7" class="text-right">SUBTOTAL {{ $kategori }}:</td>
                        <td class="text-center">{{ formatJamTeks($sub_total_jam) }}</td>
                        @if($mode_laporan == 'financial')
                            <td class="text-money"></td>
                            <td class="text-money">Rp {{ number_format($sub_total_rp, 0, ',', '.') }}</td>
                        @endif
                    </tr>

                    @php
                        $grand_total_jam += $sub_total_jam;
                        $grand_total_rp += $sub_total_rp;
                    @endphp
                @endforeach

                <tr class="row-grandtotal">
                    <td colspan="7" class="text-right">GRAND TOTAL KESELURUHAN:</td>
                    <td class="text-center">{{ formatJamTeks($grand_total_jam) }}</td>
                    @if($mode_laporan == 'financial')
                        <td></td>
                        <td class="text-money">Rp {{ number_format($grand_total_rp, 0, ',', '.') }}</td>
                    @endif
                </tr>
            </tbody>
        </table>
    @endif

    @if(!empty($recapDocument) && !empty($recapQrBase64))
        <div style="margin-top: 14px; text-align: right;">
            <div style="font-size: 8pt; margin-bottom: 4px;">Scan QR untuk validasi dokumen rekap.</div>
            <img src="data:image/svg+xml;base64,{{ $recapQrBase64 }}" alt="QR Validasi Rekap" style="width: 108px; height: 108px;">
        </div>
    @endif

</body>
</html>


