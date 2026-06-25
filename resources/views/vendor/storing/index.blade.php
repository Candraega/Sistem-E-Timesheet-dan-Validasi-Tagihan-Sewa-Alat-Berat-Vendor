@extends('layouts.app')
@section('title', 'Laporan Storing Unit')
@section('header_title', 'Monitor Storing Unit Saya')

@section('content')

{{-- PAGE HEADER --}}
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
    <div>
        <h3 class="font-bold text-gray-800 text-xl tracking-tight flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center text-sm">
                <i class="fa fa-tools"></i>
            </span>
            Riwayat Storing Unit
        </h3>
        <p class="text-sm text-gray-500 mt-1 ml-10">Pantau seluruh kejadian storing pada unit milik perusahaan Anda.</p>
    </div>
</div>

{{-- ============================================================ --}}
{{-- STAT CARDS --}}
{{-- ============================================================ --}}
<div class="grid grid-cols-2 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 text-xl">
            <i class="fa fa-list-alt"></i>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Total Kejadian Storing</p>
            <p class="text-3xl font-extrabold text-gray-800 mt-0.5">{{ $totalStorings }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center flex-shrink-0 text-xl">
            <i class="fa fa-truck-medical"></i>
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Unit Terdampak</p>
            <p class="text-3xl font-extrabold text-orange-600 mt-0.5">{{ $affectedUnitCount }}</p>
            <p class="text-[10px] text-gray-400">dari seluruh unit Anda</p>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- LAYOUT 2 KOLOM: CHART KIRI, REKAP UNIT KANAN --}}
{{-- ============================================================ --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">

    {{-- ---- KOLOM KIRI: TOP UNIT CHART ---- --}}
    <div class="xl:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 h-full flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <i class="fa fa-trophy text-sm"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm">Top Unit Storing</h4>
                    <p class="text-[10px] text-gray-400">5 unit paling sering mengalami masalah</p>
                </div>
            </div>

            @if($topUnits->isEmpty())
                <div class="flex-1 flex flex-col items-center justify-center text-center text-gray-400 py-8">
                    <i class="fa fa-chart-bar text-4xl mb-3 opacity-30"></i>
                    <p class="text-sm font-semibold">Belum ada data storing</p>
                </div>
            @else
                <div class="flex-1 relative" style="min-height: 220px;">
                    <canvas id="topUnitChart"></canvas>
                </div>
                <div class="mt-4 space-y-2">
                    @foreach($topUnits as $idx => $item)
                        @php
                            $dotColors = ['bg-red-500','bg-orange-400','bg-amber-400','bg-yellow-400','bg-lime-400'];
                            $pct = $totalStorings > 0 ? round(($item->total_storing / $totalStorings) * 100) : 0;
                        @endphp
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-2.5 h-2.5 rounded-full flex-shrink-0 {{ $dotColors[$idx] ?? 'bg-gray-300' }}"></span>
                                <span class="text-xs font-medium text-gray-700 truncate">{{ $item->heavy_equipment->unit_code ?? 'N/A' }}</span>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <span class="text-[10px] text-gray-400">{{ $pct }}%</span>
                                <span class="font-bold text-xs text-gray-800 bg-gray-100 rounded px-1.5 py-0.5">{{ $item->total_storing }}x</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- ---- KOLOM KANAN: REKAP PER UNIT ---- --}}
    <div class="xl:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden h-full">
            <div class="px-5 py-4 border-b border-gray-50 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-red-50 text-red-500 flex items-center justify-center">
                    <i class="fa fa-car-crash text-sm"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm">Rekap per Unit</h4>
                    <p class="text-[10px] text-gray-400">Frekuensi dan total waktu downtime per unit</p>
                </div>
            </div>

            @php
                // duration disimpan dalam JAM (bisa desimal, misal 1.5 = 1 jam 30 menit)
                $unitStoringSummary = $storings->groupBy('heavy_equipment_id')->map(function($rows) {
                    $totalJam = $rows->sum('duration'); // total jam (desimal)
                    return [
                        'unit'      => $rows->first()->heavy_equipment,
                        'total'     => $rows->count(),
                        'total_jam' => $totalJam > 0 ? $totalJam : null,
                        'last_date' => $rows->max('breakdown_time'),
                    ];
                })->sortByDesc('total')->values();
            @endphp

            @if($unitStoringSummary->isEmpty())
                <div class="py-14 text-center text-gray-400">
                    <i class="fa fa-check-double text-4xl mb-3 opacity-30"></i>
                    <p class="text-sm font-semibold">Semua unit dalam kondisi baik</p>
                    <p class="text-xs">Belum ada laporan storing tercatat.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table id="tblUnitStoring" class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 text-[10px] uppercase font-bold tracking-wider">
                            <tr>
                                <th class="py-3 px-4">Unit</th>
                                <th class="py-3 px-4 text-center">Frekuensi</th>
                                <th class="py-3 px-4 text-center">Total Downtime</th>
                                <th class="py-3 px-4">Kejadian Terakhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($unitStoringSummary as $s)
                                <tr class="hover:bg-orange-50/40 transition">
                                    <td class="py-3 px-4">
                                        <span class="font-bold text-gray-800 block">{{ $s['unit']->unit_code ?? 'N/A' }}</span>
                                        <span class="text-[10px] text-gray-400">{{ $s['unit']->category ?? '-' }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-block px-2 py-0.5 rounded-md bg-blue-100 text-blue-700 font-bold text-xs">{{ $s['total'] }}x</span>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if($s['total_jam'])
                                            @php
                                                // duration dalam JAM desimal → pisahkan jam + menit
                                                $tj = (int) floor($s['total_jam']);
                                                $tm = (int) round(($s['total_jam'] - floor($s['total_jam'])) * 60);
                                            @endphp
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-red-50 text-red-700 font-semibold text-xs whitespace-nowrap">
                                                <i class="fa fa-clock text-[9px]"></i>
                                                {{ $tj > 0 ? $tj.'j' : '' }}{{ $tm > 0 ? ' '.$tm.'m' : '' }}{{ $tj === 0 && $tm === 0 ? '<1m' : '' }}
                                            </span>
                                        @else
                                            <span class="text-gray-300 text-xs">—</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-xs text-gray-500 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($s['last_date'])->format('d M Y, H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- TABEL RIWAYAT LENGKAP --}}
{{-- ============================================================ --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-50 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
            <i class="fa fa-history text-sm"></i>
        </div>
        <div>
            <h4 class="font-bold text-gray-800 text-sm">Riwayat Semua Kejadian Storing</h4>
            <p class="text-[10px] text-gray-400">Detail setiap laporan storing seluruh unit Anda</p>
        </div>
    </div>
    <div class="overflow-x-auto p-2">
        <table id="tblStoringHistory" class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-500 text-[10px] uppercase font-bold tracking-wider">
                <tr>
                    <th class="py-3 px-3 w-10 text-center">No</th>
                    <th class="py-3 px-3">No. Storing</th>
                    <th class="py-3 px-3">Unit</th>
                    <th class="py-3 px-3">Waktu Storing</th>
                    <th class="py-3 px-3 text-center">Durasi</th>
                    <th class="py-3 px-3">Deskripsi Masalah</th>
                    <th class="py-3 px-3 text-center">Foto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($storings as $idx => $storing)
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="py-3 px-3 text-center text-gray-400 font-mono text-xs">{{ $idx + 1 }}</td>

                        <td class="py-3 px-3 font-mono text-xs font-bold text-gray-700">
                            {{ $storing->storing_no }}
                        </td>

                        <td class="py-3 px-3">
                            <span class="font-bold text-gray-800">{{ $storing->heavy_equipment->unit_code ?? 'N/A' }}</span>
                            <span class="text-[10px] text-gray-400 block">{{ $storing->heavy_equipment->category ?? '' }}</span>
                        </td>

                        {{-- Waktu Storing: tanggal digabung jika sama --}}
                        <td class="py-3 px-3 text-xs whitespace-nowrap">
                            @php
                                $sameDay = $storing->breakdown_time && $storing->end_time &&
                                           $storing->breakdown_time->format('Y-m-d') === $storing->end_time->format('Y-m-d');
                            @endphp

                            @if($sameDay)
                                {{-- Tanggal sama: tampilkan cukup sekali di atas --}}
                                <div class="text-[10px] text-gray-400 mb-0.5">
                                    {{ $storing->breakdown_time->format('d M Y') }}
                                </div>
                                <div class="font-medium text-gray-700 flex items-center gap-1">
                                    <i class="fa fa-play-circle text-red-400 text-[10px]"></i>
                                    {{ $storing->breakdown_time->format('H:i') }}
                                    <span class="text-gray-300 mx-0.5">→</span>
                                    <i class="fa fa-stop-circle text-green-500 text-[10px]"></i>
                                    <span class="text-green-700">{{ $storing->end_time->format('H:i') }}</span>
                                </div>
                            @else
                                {{-- Tanggal beda: tampilkan lengkap masing-masing --}}
                                <div class="text-gray-700">
                                    <i class="fa fa-play-circle text-red-400 text-[9px] mr-1"></i>
                                    {{ $storing->breakdown_time ? $storing->breakdown_time->format('d M Y, H:i') : '—' }}
                                </div>
                                <div class="mt-0.5">
                                    @if($storing->end_time)
                                        <i class="fa fa-stop-circle text-green-500 text-[9px] mr-1"></i>
                                        <span class="text-green-700">{{ $storing->end_time->format('d M Y, H:i') }}</span>
                                    @else
                                        <i class="fa fa-circle-notch fa-spin text-amber-400 text-[9px] mr-1"></i>
                                        <span class="text-amber-500 italic">Belum selesai</span>
                                    @endif
                                </div>
                            @endif
                        </td>

                        {{-- Durasi: duration disimpan dalam JAM (desimal) --}}
                        <td class="py-3 px-3 text-center">
                            @if($storing->duration !== null && $storing->duration > 0)
                                @php
                                    $jam   = (int) floor($storing->duration);
                                    $menit = (int) round(($storing->duration - floor($storing->duration)) * 60);
                                @endphp
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-red-50 text-red-700 font-bold text-xs whitespace-nowrap">
                                    <i class="fa fa-clock text-[9px]"></i>
                                    {{ $jam > 0 ? $jam.'j' : '' }}{{ $menit > 0 ? ($jam > 0 ? ' ' : '').$menit.'m' : '' }}{{ $jam === 0 && $menit === 0 ? '<1m' : '' }}
                                </span>
                            @else
                                <span class="text-gray-300 text-xs">—</span>
                            @endif
                        </td>

                        {{-- Deskripsi --}}
                        <td class="py-3 px-3 text-gray-600 text-xs max-w-[200px] truncate"
                            title="{{ $storing->problem_description }}">
                            {{ Str::limit($storing->problem_description, 55) }}
                        </td>

                        {{-- Foto Bukti --}}
<td class="py-3 px-3 text-center">
    @if($storing->photo_proof)
        <button type="button"
            class="btn-foto-thumb group w-12 h-12 rounded-lg overflow-hidden border-2 border-gray-200 hover:border-blue-400 transition mx-auto block cursor-pointer"
            data-src="{{ asset('storage/' . $storing->photo_proof) }}"
            data-no="{{ $storing->storing_no }}">

            <img src="{{ asset('storage/' . $storing->photo_proof) }}"
                 alt="Foto"
                 class="w-full h-full object-cover pointer-events-none group-hover:scale-110 transition-transform duration-200"
                 onerror="this.onerror=null; this.src='https://via.placeholder.com/150?text=No+Image';">
        </button>
    @else
        <span class="text-gray-200">
            <i class="fa fa-image text-lg"></i>
        </span>
    @endif
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-gray-400">
                            <i class="fa fa-shield-alt text-4xl mb-3 opacity-30 block"></i>
                            <p class="font-semibold text-sm">Tidak ada riwayat storing</p>
                            <p class="text-xs">Semua unit berjalan lancar.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL FOTO BUKTI (harus di dalam @section) --}}
{{-- ============================================================ --}}
<div id="fotoModal" class="fixed inset-0 z-[9999] hidden bg-black/70 flex items-center justify-center p-4">
    <div class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden">

        <div class="flex items-center justify-between px-5 py-3 border-b">
            <h5 class="font-bold text-gray-800 text-sm" id="fotoModalTitle">Foto Bukti</h5>
            <button onclick="closeFotoModal()" class="text-gray-400 hover:text-red-500 text-xl">&times;</button>
        </div>

        <div class="p-4 bg-gray-50 flex items-center justify-center" style="min-height: 300px;">
            <img id="fotoModalImg"
                 src=""
                 class="max-w-full max-h-[70vh] rounded-xl object-contain">
        </div>

    </div>
</div>

@endsection



@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
$(document).ready(function() {

    if ($('#tblUnitStoring').length) {
        if ($.fn.DataTable.isDataTable('#tblUnitStoring')) {
            $('#tblUnitStoring').DataTable().destroy();
        }
        $('#tblUnitStoring').DataTable({
            paging: false,
            searching: false,
            info: false,
            autoWidth: false,
        });
    }
    if ($('#tblStoringHistory').length) {
        if ($.fn.DataTable.isDataTable('#tblStoringHistory')) {
            $('#tblStoringHistory').DataTable().destroy();
        }
        $('#tblStoringHistory').DataTable({
            paging: true,
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            searching: true,
            info: true,
            autoWidth: false,
            order: [[3, 'desc']], 
            columnDefs: [
                { orderable: false, targets: [0, 6] } 
            ],
            language: {
                search: "",
                searchPlaceholder: "Cari storing...",
                emptyTable: "Tidak ada data",
                info: "<span class='text-xs text-gray-400'>_START_-_END_ dari _TOTAL_</span>",
                paginate: {
                    next: "<i class='fa fa-chevron-right text-xs'></i>",
                    previous: "<i class='fa fa-chevron-left text-xs'></i>"
                }
            },
            dom: '<"flex flex-col md:flex-row justify-between items-center px-2 py-3 gap-3"f>t<"flex justify-between items-center px-2 py-3 bg-gray-50 border-t border-gray-100"ip>',
            initComplete: function() {
                $(this.api().table().container()).find('.dataTables_filter input')
                    .addClass('border border-gray-300 rounded-lg px-3 py-1.5 text-xs focus:ring-blue-500 focus:border-blue-500 w-48');
            }
        });
    }
    $(document).on('click', '.btn-foto-thumb', function(e) {
        e.preventDefault();

        const src = $(this).attr('data-src');
        const no  = $(this).attr('data-no');

        console.log('Klik foto:', src);

        if (!src || src === '') {
            alert('Foto tidak tersedia');
            return;
        }

        openFotoModal(src, no);
    });

    const topUnitCanvas = document.getElementById('topUnitChart');

    if (topUnitCanvas) {
        const labels   = @json($topUnits->map(fn($u) => $u->heavy_equipment->unit_code ?? 'N/A'));
        const dataVals = @json($topUnits->pluck('total_storing'));

        const colors = [
            'rgba(239,68,68,0.85)',
            'rgba(249,115,22,0.85)',
            'rgba(234,179,8,0.85)',
            'rgba(132,204,22,0.75)',
            'rgba(34,197,94,0.75)',
        ];

        new Chart(topUnitCanvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    data: dataVals,
                    backgroundColor: colors.slice(0, labels.length),
                    borderRadius: 8,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` ${ctx.parsed.x}x kejadian`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(0,0,0,0.04)' },
                        ticks: { stepSize: 1 }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

});

function openFotoModal(src, storingNo) {
    const modal = document.getElementById('fotoModal');
    const img   = document.getElementById('fotoModalImg');
    const title = document.getElementById('fotoModalTitle');

    img.src = src;
    title.textContent = 'Foto Bukti — ' + storingNo;

    modal.classList.remove('hidden');
}

function closeFotoModal() {
    const modal = document.getElementById('fotoModal');
    const img   = document.getElementById('fotoModalImg');

    modal.classList.add('hidden');
    img.src = '';
}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('fotoModal');
    if (e.target === modal) {
        closeFotoModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeFotoModal();
    }
});
</script>
@endpush