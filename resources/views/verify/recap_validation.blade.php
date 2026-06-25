<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Dokumen Rekap</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">

        @if($isValid && $recapDocument)
            <div class="bg-green-600 text-white px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-2xl">?</div>
                    <div>
                        <h1 class="text-xl font-bold">Dokumen Rekap Valid & Resmi</h1>
                        <p class="text-sm text-green-100">Token terverifikasi di sistem.</p>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-3 text-sm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Nomor Dokumen</p>
                        <p class="font-semibold text-gray-800">{{ $recapDocument->document_no }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Total Timesheet</p>
                        <p class="font-semibold text-gray-800">{{ number_format($recapDocument->total_timesheets) }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Total Jam</p>
                        <p class="font-semibold text-gray-800">{{ number_format($recapDocument->total_hours) }} Jam</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Total Biaya</p>
                        <p class="font-semibold text-gray-800">Rp {{ number_format($recapDocument->total_amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Vendor</p>
                        <p class="font-semibold text-gray-800">{{ optional($recapDocument->vendor)->name ?? '-' }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Nomor PO</p>
                        <p class="font-semibold text-gray-800">{{ optional($recapDocument->purchaseOrder)->nomor_po ?? '-' }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 md:col-span-2">
                        <p class="text-gray-500">Dicetak Oleh</p>
                        <p class="font-semibold text-gray-800">{{ optional($recapDocument->generator)->name ?? '-' }}</p>
                    </div>
                </div>

                <p class="text-xs text-gray-500 pt-2">
                    Diverifikasi pada: {{ now()->format('d/m/Y H:i') }}
                </p>
            </div>
        @else
            <div class="bg-red-600 text-white px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-2xl">!</div>
                    <div>
                        <h1 class="text-xl font-bold">Dokumen Tidak Ditemukan / Indikasi Palsu</h1>
                        <p class="text-sm text-red-100">Token QR tidak valid atau tidak terdaftar.</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <p class="text-sm text-gray-700">
                    Pastikan QR Code berasal dari dokumen rekap resmi yang di-generate oleh sistem.
                </p>
            </div>
        @endif
    </div>
</body>
</html>
