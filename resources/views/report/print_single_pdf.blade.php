<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Timesheet {{ $timesheet->timesheet_no }}</title>
    <style>
        @page { margin: 1cm; size: A4 portrait; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 7.5pt; color: #000; background-color: #fff; }

        .header-title { text-align: center; margin-bottom: 20px; }
        .header-title h3 { margin: 0; font-size: 14pt; font-weight: bold; text-decoration: underline; text-transform: uppercase; }
        .header-title p { margin: 5px 0 0 0; font-size: 9pt; }

        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .info-table td { padding: 3px; vertical-align: top; }
        .label { font-weight: bold; width: 15%; }
        .sep { width: 2%; text-align: center; }
        .val { width: 33%; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; border: 1px solid #000; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 6px 4px; vertical-align: middle; }
        .data-table th { background-color: #ffffff; text-align: center; font-weight: bold; text-transform: uppercase; font-size: 7.5pt; }

        .cat-header { background-color: #ffffff; font-weight: bold; text-align: left; text-transform: uppercase; font-size: 8pt; }
        .row-subtotal td { font-weight: bold; background-color: #ffffff; }
        .row-grandtotal td { font-weight: bold; background-color: #ffffff; }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .text-money { font-family: 'Courier New', monospace; text-align: right; white-space: nowrap; }

        .remarks-box { border: 1px solid #000; padding: 8px; font-style: italic; min-height: 30px; margin-bottom: 25px; font-size: 8pt; }
        .remarks-title { font-weight: bold; font-style: normal; margin-bottom: 3px; text-decoration: underline;}

        .sign-table { width: 100%; text-align: center; margin-top: 20px; border: none; page-break-inside: avoid; }
        .sign-table td { width: 33.3%; border: none; padding: 0; vertical-align: bottom; }
        .sign-space { min-height: 85px; margin: 10px 0 5px 0; }
        .sign-name { font-weight: bold; text-decoration: underline; font-size: 9pt; }
        .sign-role { font-size: 7.5pt; color: #333; margin-top: 2px; }

        .vendor-alert { text-align: center; font-size: 8pt; color: #555; margin-bottom: 15px; font-style: italic; }
    </style>
</head>
<body>

    @php
        $user = auth()->user();
        $can_see_price = in_array($user->role, ['spv', 'manager', 'vendor']);
        $total_columns = $can_see_price ? 10 : 8;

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
    @endphp

    <div class="header-title">
        <h3>LAPORAN TIMESHEET ALAT BERAT</h3>
        <p>NO. DOKUMEN: <strong>{{ $timesheet->timesheet_no }}</strong></p>
    </div>

    @if($user->role === 'vendor')
    <div class="vendor-alert">
        * Dokumen ini merupakan ekstrak khusus untuk keperluan tagihan (Invoice) unit milik {{ strtoupper($user->name) }}.
    </div>
    @endif

    <table class="info-table">
        <tr>
            <td class="label">TANGGAL</td>
            <td class="sep">:</td>
            <td class="val">{{ \Carbon\Carbon::parse($timesheet->doc_date)->format('d/m/Y') }}</td>

            <td class="label">LOKASI KERJA</td>
            <td class="sep">:</td>
            <td class="val">{{ strtoupper($timesheet->location ?? 'General Area') }}</td>
        </tr>
        <tr>
            <td class="label">FOREMAN</td>
            <td class="sep">:</td>
            <td class="val">{{ strtoupper($timesheet->foreman->name ?? 'N/A') }}</td>

            <td class="label">SHIFT</td>
            <td class="sep">:</td>
            <td class="val">{{ strtoupper($timesheet->shift ?? 'Non Shift') }}</td>
        </tr>
        <tr>
            <td class="label">NOMOR PO</td>
            <td class="sep">:</td>
            <td class="val">{{ $timesheet->purchaseOrder->nomor_po ?? '-' }}</td>
            <td class="label"></td>
            <td class="sep"></td>
            <td class="val"></td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="3%">NO</th>
                <th width="9%">TANGGAL</th>
                <th width="10%">UNIT / NOPOL</th>
                <th width="12%">OPERATOR</th>
                <th width="7%">SHIFT</th>
                <th width="11%">JAM KERJA</th>
                <th width="7%">TOTAL<br>JAM</th>
                @if($can_see_price)
                    <th width="10%">RATE / JAM</th>
                    <th width="11%">TOTAL BIAYA</th>
                    <th width="17%">CATATAN DETAIL</th>
                @else
                    <th width="38%">CATATAN DETAIL</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @php
                $grand_total_jam = 0;
                $grand_total_rp = 0;
            @endphp

            @forelse($grouped_details as $kategori => $items)
                <tr>
                    <td colspan="{{ $total_columns }}" class="cat-header">KATEGORI: {{ $kategori }}</td>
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
                        <td class="text-center">{{ $no++ }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($timesheet->doc_date)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $d->unit_code ?? optional($d->heavy_equipment)->unit_code ?? '-' }}</td>
                        <td>{{ $d->operator_name ?? '-' }}</td>
                        <td class="text-center">{{ $timesheet->shift ?? '-' }}</td>
                        <td class="text-center">{{ substr($d->start_time, 0, 5) }} - {{ substr($d->end_time, 0, 5) }}</td>
                        <td class="text-center text-bold">{{ formatJamTeks($jam) }}</td>
                        @if($can_see_price)
                            <td class="text-money">Rp {{ number_format($rate, 0, ',', '.') }}</td>
                            <td class="text-money">Rp {{ number_format($total_biaya, 0, ',', '.') }}</td>
                        @endif
                        <td style="font-size: 6.5pt;">{{ $d->remarks ?? '-' }}</td>
                    </tr>
                @endforeach

                <tr class="row-subtotal">
                    <td colspan="6" class="text-right">SUBTOTAL {{ $kategori }}:</td>
                    <td class="text-center">{{ formatJamTeks($sub_total_jam) }}</td>
                    @if($can_see_price)
                        <td></td>
                        <td class="text-money">Rp {{ number_format($sub_total_rp, 0, ',', '.') }}</td>
                        <td></td>
                    @else
                        <td></td>
                    @endif
                </tr>

                @php
                    $grand_total_jam += $sub_total_jam;
                    $grand_total_rp += $sub_total_rp;
                @endphp

            @empty
                <tr>
                    <td colspan="{{ $total_columns }}" class="text-center">Tidak ada detail alat berat pada dokumen ini.</td>
                </tr>
            @endforelse

            <tr class="row-grandtotal">
                <td colspan="6" class="text-right">
                    @if($user->role === 'vendor')
                        TOTAL ESTIMASI TAGIHAN ANDA:
                    @else
                        GRAND TOTAL KESELURUHAN:
                    @endif
                </td>
                <td class="text-center">{{ formatJamTeks($grand_total_jam) }}</td>
                @if($can_see_price)
                    <td></td>
                    <td class="text-money">Rp {{ number_format($grand_total_rp, 0, ',', '.') }}</td>
                    <td></td>
                @else
                    <td></td>
                @endif
            </tr>
        </tbody>
    </table>

    <div class="remarks-box">
        <div class="remarks-title">Catatan Laporan Foreman:</div>
        {{ $timesheet->remarks ?: 'Tidak ada catatan tambahan.' }}
    </div>

    <table class="sign-table">
        <tr>
            @php
                $verifyUrl = url('/verify/' . $timesheet->qr_token);
                $urlForeman = $verifyUrl . "?sign=foreman";
                $urlSpv     = $verifyUrl . "?sign=spv";
                $urlManager = $verifyUrl . "?sign=manager";
            @endphp

            <td>
                <div>Dibuat Oleh,</div>
                <div class="sign-space">
                    <img src="data:image/svg+xml;base64,{{ base64_encode(SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(70)->generate($urlForeman)) }}" alt="QR Foreman">
                </div>
                <div class="sign-name">{{ strtoupper($timesheet->foreman->name ?? '.........................') }}</div>
                <div class="sign-role">Foreman / Pelapor</div>
            </td>

            <td>
                <div>Diperiksa Oleh,</div>
                <div class="sign-space">
                    @if(in_array($timesheet->status, ['pending_manager', 'approved']))
                        <img src="data:image/svg+xml;base64,{{ base64_encode(SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(70)->generate($urlSpv)) }}" alt="QR SPV">
                    @else
                        <span style="font-size: 7.5pt; color: #888; display: block; margin-top: 25px;">(Menunggu Approval)</span>
                    @endif
                </div>
                <div class="sign-name">{{ strtoupper($timesheet->spv->name ?? '.........................') }}</div>
                <div class="sign-role">Supervisor</div>
            </td>

            <td>
                <div>Disetujui Oleh,</div>
                <div class="sign-space">
                    @if($timesheet->status == 'approved')
                        <img src="data:image/svg+xml;base64,{{ base64_encode(SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(70)->generate($urlManager)) }}" alt="QR Manager">
                    @else
                        <span style="font-size: 7.5pt; color: #888; display: block; margin-top: 25px;">(Menunggu Approval)</span>
                    @endif
                </div>
                <div class="sign-name">{{ strtoupper($timesheet->manager->name ?? '.........................') }}</div>
                <div class="sign-role">Manager</div>
            </td>
        </tr>
    </table>

</body>
</html>
