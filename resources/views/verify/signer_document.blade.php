<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen - {{ $timesheet->timesheet_no }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="max-w-sm w-full bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        
        {{-- HEADER PERUSAHAAN --}}
        <div class="bg-blue-700 p-6 text-center relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
            <div class="absolute -left-4 -bottom-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
            
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-md relative z-10">
                <i class="fa fa-shield-check text-3xl text-blue-600"></i>
            </div>
            <h1 class="text-white font-bold text-lg tracking-wide relative z-10">E-TIMESHEET KPI</h1>
            <p class="text-blue-100 text-xs relative z-10">Sistem Verifikasi Dokumen Digital</p>
        </div>

        {{-- STATUS BANNER OTOMATIS --}}
        @php
            $bannerBg = $signStatus == 'VALID' ? 'bg-green-50 border-green-100' : 'bg-yellow-50 border-yellow-100';
            $badgeBg = $signStatus == 'VALID' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700';
            $icon = $signStatus == 'VALID' ? 'fa-check-circle' : 'fa-clock';
            $bannerText = $signStatus == 'VALID' ? 'Tanda Tangan Tervalidasi' : 'Menunggu Validasi';
        @endphp
        <div class="{{ $bannerBg }} border-b p-3 text-center transition-colors">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $badgeBg }} text-xs font-bold transition-colors">
                <i class="fa {{ $icon }}"></i> {{ $bannerText }}
            </span>
        </div>

        {{-- KONTEN UTAMA --}}
        <div class="p-6 space-y-5">
            
            {{-- Info Dokumen --}}
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                <div class="mb-3">
                    <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mb-0.5">Nomor Dokumen</p>
                    <p class="text-base font-bold text-gray-800">{{ $timesheet->timesheet_no }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mb-0.5">Tanggal</p>
                        <p class="font-semibold text-gray-800 text-sm">{{ \Carbon\Carbon::parse($timesheet->doc_date)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mb-0.5">Shift</p>
                        <p class="font-semibold text-gray-800 text-sm">{{ $timesheet->shift ?? 'Non Shift' }}</p>
                    </div>
                </div>
            </div>

            {{-- DATA PENANDATANGAN (Sesuai Mockup Lu) --}}
            <div>
                <p class="text-xs text-gray-800 font-bold border-b border-gray-100 pb-2 mb-4">
                    <i class="fa fa-user-check text-blue-500 mr-1"></i> Detail Kepemilikan Tanda Tangan
                </p>
                
                <div class="space-y-4 px-1">
                    <div class="flex items-center gap-2">
                        <p class="text-xs font-medium text-gray-500 w-28 shrink-0">Nama</p>
                        <p class="text-sm font-bold text-blue-700">: {{ $signerName }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <p class="text-xs font-medium text-gray-500 w-28 shrink-0">Jabatan</p>
                        <p class="text-sm font-medium text-gray-800">: {{ $signerRole }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <p class="text-xs font-medium text-gray-500 w-28 shrink-0">Status TTD</p>
                        <div class="flex items-center gap-1.5">
                            <p class="text-sm font-medium text-gray-800">:</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded {{ $signStatus == 'VALID' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }} text-[10px] font-bold uppercase tracking-wider">
                                {{ $signStatus }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <p class="text-xs font-medium text-gray-500 w-28 shrink-0">Status Dokumen</p>
                        <div class="flex items-center gap-1.5">
                            <p class="text-sm font-medium text-gray-800">:</p>
                            @php
                                $docStatusBg = 'bg-gray-100 text-gray-800';
                                if ($docStatus == 'FINAL (APPROVED)') {
                                    $docStatusBg = 'bg-blue-100 text-blue-700';
                                } elseif ($docStatus == 'ON PROGRESS') {
                                    $docStatusBg = 'bg-yellow-100 text-yellow-700';
                                }
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded {{ $docStatusBg }} text-[10px] font-bold uppercase tracking-wider">
                                {{ $docStatus }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        
        {{-- FOOTER --}}
        <div class="bg-gray-50 p-4 text-center border-t border-gray-100">
            <p class="text-[10px] text-gray-400 font-medium tracking-wide">
                &copy; {{ date('Y') }} PT KRAKATAU PIPE INDUSTRIES
            </p>
        </div>
    </div>

</body>
</html>