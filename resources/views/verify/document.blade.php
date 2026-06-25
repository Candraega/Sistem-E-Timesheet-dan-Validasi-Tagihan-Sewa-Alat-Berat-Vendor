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

        {{-- STATUS BANNER --}}
        <div class="bg-green-50 border-b border-green-100 p-3 text-center">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                <i class="fa fa-check-circle"></i> Dokumen Tervalidasi Resmi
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

            {{-- Rekam Jejak Persetujuan (Approval Trail) --}}
            <div>
                <p class="text-xs text-gray-800 font-bold border-b border-gray-100 pb-2 mb-4">
                    <i class="fa fa-file-signature text-blue-500 mr-1"></i> Rekam Jejak Persetujuan
                </p>
                
                <div class="space-y-4 relative before:absolute before:inset-0 before:ml-3 before:-translate-x-px md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gray-200">
                    
                    {{-- Dibuat Oleh (Foreman) --}}
                    <div class="relative flex items-start gap-4">
                        <div class="flex items-center justify-center w-6 h-6 rounded-full bg-blue-500 text-white shadow ring-4 ring-white z-10 shrink-0">
                            <i class="fa fa-user-edit text-[10px]"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-500 uppercase">Dibuat Oleh</p>
                            <p class="font-bold text-sm text-gray-800">{{ strtoupper($timesheet->foreman->name ?? 'N/A') }}</p>
                            <p class="text-[10px] text-gray-400">Foreman</p>
                        </div>
                    </div>

                    {{-- Diperiksa (SPV) --}}
                    <div class="relative flex items-start gap-4">
                        @php $spvAcc = in_array($timesheet->status, ['pending_manager', 'approved']); @endphp
                        <div class="flex items-center justify-center w-6 h-6 rounded-full {{ $spvAcc ? 'bg-green-500' : 'bg-gray-300' }} text-white shadow ring-4 ring-white z-10 shrink-0">
                            <i class="fa {{ $spvAcc ? 'fa-check' : 'fa-clock' }} text-[10px]"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-500 uppercase">Diperiksa Oleh</p>
                            <p class="font-bold text-sm text-gray-800">{{ strtoupper($timesheet->spv->name ?? 'N/A') }}</p>
                            <p class="text-[10px] {{ $spvAcc ? 'text-green-600 font-medium' : 'text-gray-400' }}">Supervisor {{ $spvAcc ? '(Verified)' : '(Menunggu)' }}</p>
                        </div>
                    </div>

                    {{-- Disetujui (Manager) --}}
                    <div class="relative flex items-start gap-4">
                        @php $mgrAcc = ($timesheet->status == 'approved'); @endphp
                        <div class="flex items-center justify-center w-6 h-6 rounded-full {{ $mgrAcc ? 'bg-green-500' : 'bg-gray-300' }} text-white shadow ring-4 ring-white z-10 shrink-0">
                            <i class="fa {{ $mgrAcc ? 'fa-check-double' : 'fa-clock' }} text-[10px]"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-500 uppercase">Disetujui Final</p>
                            <p class="font-bold text-sm text-gray-800">{{ strtoupper($timesheet->manager->name ?? 'N/A') }}</p>
                            <p class="text-[10px] {{ $mgrAcc ? 'text-green-600 font-medium' : 'text-gray-400' }}">Manager {{ $mgrAcc ? '(Verified)' : '(Menunggu)' }}</p>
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