<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f3f4f6; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background-color: #1e3a8a; padding: 20px; text-align: center; border-bottom: 4px solid #3b82f6; }
        .header img { max-height: 50px; }
        .content { padding: 30px; color: #374151; line-height: 1.6; }
        .title { font-size: 20px; font-weight: bold; color: #1e3a8a; margin-bottom: 15px; border-bottom: 2px solid #f3f4f6; padding-bottom: 10px; }
        .info-box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 15px; margin-bottom: 20px; }
        .info-row { margin-bottom: 8px; font-size: 14px; }
        .info-label { font-weight: bold; color: #64748b; width: 120px; display: inline-block; }
        .btn { display: inline-block; background-color: #2563eb; color: #ffffff !important; text-decoration: none; padding: 12px 25px; border-radius: 6px; font-weight: bold; text-align: center; margin-top: 20px; }
        .footer { background-color: #f8fafc; padding: 15px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>

    {{-- LOGIKA BUNGLON SESUAI ROLE --}}
    @php
        $greeting = 'Halo,';
        $actionText = 'melihat detail lengkap laporan ini.';
        $dashboardUrl = url('/');

        switch(strtolower($role)) {
            case 'spv':
                $greeting = 'Halo Bapak/Ibu Supervisor,';
                $actionText = 'melihat detail lengkap dan melakukan persetujuan (Approve) atau Penolakan (Reject).';
                $dashboardUrl = url('/dashboard/spv');
                break;
            case 'manager':
                $greeting = 'Halo Bapak/Ibu Manager,';
                $actionText = 'melihat detail lengkap dan melakukan persetujuan akhir (Final Approve).';
                $dashboardUrl = url('/dashboard/manager');
                break;
            case 'foreman':
                $greeting = 'Halo Tim Foreman,';
                $actionText = 'melihat status laporan Anda beserta catatan revisi (jika ada).';
                $dashboardUrl = url('/dashboard/general');
                break;
            case 'vendor':
                $greeting = 'Halo Rekan Vendor,';
                $actionText = 'melihat rincian jam kerja unit/alat berat Anda yang tercatat pada sistem.';
                $dashboardUrl = url('/dashboard/vendor');
                break;
        }
    @endphp

    <div class="container">
        <div class="header">
            <img src="https://upload.wikimedia.org/wikipedia/commons/4/4b/Logo_Krakatau_Steel.png" alt="Logo PT Krakatau Pipe Industries">
        </div>

        <div class="content">
            <div class="title">Informasi E-Timesheet</div>
            
            <p><strong>{{ $greeting }}</strong></p>
            
            <p>{{ $pesan }} Berikut adalah rincian singkat laporan tersebut:</p>

            <div class="info-box">
                <div class="info-row"><span class="info-label">No. Dokumen</span> : <strong>{{ $timesheet->timesheet_no }}</strong></div>
                <div class="info-row"><span class="info-label">Tanggal</span> : {{ date('d F Y', strtotime($timesheet->doc_date)) }}</div>
                <div class="info-row"><span class="info-label">Foreman</span> : {{ $timesheet->foreman->name ?? 'System' }}</div>
                <div class="info-row"><span class="info-label">Lokasi / Shift</span> : {{ $timesheet->location }} ({{ $timesheet->shift }})</div>
            </div>

            <p>Silakan klik tombol di bawah ini untuk {{ $actionText }}</p>

            <center>
                <a href="{{ $dashboardUrl }}?show_timesheet={{ $timesheet->id }}" class="btn">Buka Laporan Timesheet</a>
            </center>
                <p style="margin-top: 30px; font-size: 13px; color: #6b7280;">Jika Anda tidak dapat mengklik tombol di atas, silakan salin dan tempel URL berikut ke browser Anda:</p>  
                <p style="font-size: 13px; color: #6b7280; word-break: break-all;">{{ $dashboardUrl }}?show_timesheet={{ $timesheet->id }}</p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} PT Krakatau Pipe Industries.<br>
            Sistem E-Timesheet Alat Berat
        </div>
    </div>
</body>
</html>