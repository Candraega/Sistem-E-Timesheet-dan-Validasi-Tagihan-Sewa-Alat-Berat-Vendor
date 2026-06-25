@extends('layouts.app')
@section('title', 'Supervisor Ops')
@section('header_title', 'Operational Control Center')

@section('content')

@php
    $timesheets = $timesheets ?? collect([]); 
    $summaryTimesheets = $summaryTimesheets ?? $timesheets;
    $stats = $stats ?? [
        'pending_docs' => 0,
        'breakdown_count' => 0 
    ];
@endphp

{{-- 2. FILTER BAR --}}
<x-filter-card role="spv" />

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8 pb-10">
    
    {{-- KOLOM KIRI (UTAMA): STATS & TABEL --}}
    <div class="lg:col-span-3 space-y-6">
        
        {{-- STATS CARD --}}
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-blue-600 flex justify-between items-center transition hover:scale-[1.02]">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Dokumen Masuk</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stats['pending_docs'] }} <span class="text-xs font-normal text-gray-500">Laporan</span></h3>
                </div>
                <div class="p-3 bg-blue-50 text-blue-600 rounded-full"><i class="fa fa-inbox text-xl"></i></div>
            </div>
            
            <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-red-500 flex justify-between items-center transition hover:scale-[1.02]">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Laporan Storing</p>
                    <h3 class="text-2xl font-bold text-red-600">{{ $stats['breakdown_count'] }} <span class="text-xs font-normal text-gray-500">Laporan</span></h3>
                </div>
                <div class="p-3 bg-red-50 text-red-600 rounded-full animate-pulse"><i class="fa fa-wrench text-xl"></i></div>
            </div>
        </div>

        {{-- TABEL DATA --}}
        <x-timesheet-table :data="$timesheets" id="tblSpv" role="spv" />

    </div>

    {{-- KOLOM KANAN (SIDEBAR) --}}
    <div class="lg:col-span-1">
        <div class="sticky top-6 space-y-6">
            
            {{-- WIDGET 1: UNIT BERMASALAH (HARI INI) --}}
            <div class="bg-white rounded-xl shadow-sm border border-red-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-red-50/50 flex items-center justify-between">
                    <h3 class="font-bold text-red-800 text-sm"><i class="fa fa-triangle-exclamation mr-2"></i>Unit Bermasalah</h3>
                    <span class="text-xs bg-red-100 text-red-800 px-2 py-0.5 rounded-full font-bold border border-red-200">{{ $jumlah_bermasalah }}</span>
                </div>
                
                <div class="p-0 max-h-[300px] overflow-y-auto divide-y divide-gray-100 custom-scrollbar">
                 @forelse($unit_bermasalah as $storing)
    <div class="p-4 hover:bg-gray-50 transition group cursor-default border-l-4 border-l-transparent hover:border-l-red-500">
        
        {{-- Bungkus pakai flex biar teks di kiri, foto di kanan --}}
        <div class="flex gap-3">
            
            {{-- BAGIAN TEKS (KIRI) --}}
            <div class="flex-1">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-bold text-gray-800 text-sm">{{ $storing->heavy_equipment->unit_code ?? 'N/A' }}</span>
                    <span class="text-[10px] uppercase bg-gray-200 text-gray-600 px-1.5 py-0.5 rounded font-bold">{{ $storing->heavy_equipment->category ?? 'UNK' }}</span>
                </div>
                <p class="text-xs text-red-600 font-bold mb-2 flex items-center">
                    <i class="far fa-clock mr-1"></i> 
                    {{ \Carbon\Carbon::parse($storing->breakdown_time)->format('H:i') }} - 
                    {{ $storing->end_time ? \Carbon\Carbon::parse($storing->end_time)->format('H:i') : 'Sekarang' }}
                </p>
                <p class="text-xs text-gray-700 italic bg-yellow-50 p-2 rounded border border-yellow-100 border-l-2 border-l-yellow-400 line-clamp-2" title="{{ $storing->problem_description }}">
                    "{{ $storing->problem_description ?: 'Laporan breakdown' }}"
                </p>
                <div class="mt-2 text-left">
                     <span class="text-[10px] text-gray-400 font-medium">Lapor: {{ $storing->reporter->name ?? 'Foreman' }}</span>
                </div>
            </div>

            {{-- BAGIAN FOTO (KANAN) - Hanya muncul kalau ada foto --}}
            @if($storing->photo_proof)
                <div class="w-16 h-16 shrink-0 mt-6">
                    <button type="button" onclick="openImagePreview('{{ asset('storage/' . $storing->photo_proof) }}')" class="w-full h-full rounded-md border border-gray-200 overflow-hidden shadow-sm hover:ring-2 hover:ring-red-400 transition relative" title="Klik untuk lihat foto penuh">
                        <img src="{{ asset('storage/' . $storing->photo_proof) }}" alt="Bukti" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                        {{-- Icon zoom kecil di pojok foto --}}
                        <div class="absolute bottom-1 right-1 bg-black/50 rounded text-white text-[8px] p-1">
                            <i class="fa fa-search-plus"></i>
                        </div>
                    </button>
                </div>
            @endif

        </div>
    </div>
@empty
    <div class="p-6 text-center flex flex-col items-center justify-center">
        <div class="bg-green-100 p-3 rounded-full mb-3 border border-green-200">
            <i class="fa fa-check text-xl text-green-600"></i>
        </div>
        <p class="text-xs text-gray-500 font-medium">Semua unit beroperasi normal hari ini.</p>
    </div>
@endforelse
                </div>
                
                @if($jumlah_bermasalah > 0)
                    <div class="p-3 bg-gray-50 text-center border-t border-gray-100">
                        {{-- <button class="text-xs font-bold text-red-600 hover:text-red-800 hover:underline flex items-center justify-center w-full">
                            <i class="fa fa-print mr-1"></i> Cetak SPK Mekanik
                        </button> --}}
                    </div>
                @endif
            </div>

            {{-- WIDGET 2: RINGKASAN STATUS KESELURUHAN --}}
            @php
                $tot_ts = $summaryTimesheets->count();
                $c_appr = $summaryTimesheets->where('status', 'approved')->count();
                $c_p_mgr = $summaryTimesheets->where('status', 'pending_manager')->count();
                $c_p_spv = $stats['pending_spv'];
                $c_rej = $summaryTimesheets->where('status', 'rejected')->count();
            @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 text-sm mb-4"><i class="fa fa-chart-pie text-blue-500 mr-2"></i>Komposisi Dokumen</h3>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                            <span class="text-gray-600">Disetujui Final</span>
                        </div>
                        <span class="font-bold text-gray-800">{{ $c_appr }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                            <span class="text-gray-600">Menunggu Manager</span>
                        </div>
                        <span class="font-bold text-gray-800">{{ $c_p_mgr }}</span>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                            <span class="text-gray-600">Perlu Tindakan (SPV)</span>
                        </div>
                        <span class="font-bold text-gray-800">{{ $c_p_spv }}</span>
                    </div>

                    <div class="flex items-center justify-between text-sm pb-2 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                            <span class="text-gray-600">Ditolak</span>
                        </div>
                        <span class="font-bold text-gray-800">{{ $c_rej }}</span>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <span class="font-bold text-gray-800 text-xs uppercase">Total Laporan</span>
                        <span class="font-black text-blue-600 text-lg">{{ $tot_ts }}</span>
                    </div>
                </div>
            </div>

            {{-- WIDGET 3: JAM KERJA PER KATEGORI (TOP 3 SIBUK) --}}
            @php
                $category_hours = [];
                foreach($summaryTimesheets->where('status', '!=', 'rejected') as $ts) {
                    if($ts->relationLoaded('details')) {
                        foreach($ts->details as $det) {
                            $cat = $det->heavy_equipment->category ?? 'Lainnya';
                            if(!isset($category_hours[$cat])) {
                                $category_hours[$cat] = 0;
                            }
                            $category_hours[$cat] += $det->total_hours;
                        }
                    }
                }
                arsort($category_hours);
                $top_categories = array_slice($category_hours, 0, 3, true);
            @endphp
            
            <div class="bg-gradient-to-br from-blue-800 to-indigo-900 rounded-xl shadow-sm p-5 text-white relative overflow-hidden group">
                <i class="fa fa-stopwatch absolute -right-2 -bottom-4 text-7xl text-white opacity-10 group-hover:rotate-12 group-hover:scale-110 transition duration-500"></i>
                
                <div class="relative z-10">
                    <h3 class="font-bold text-sm mb-1">Top Utilisation (HM)</h3>
                    <p class="text-xs text-blue-200 mb-4 line-clamp-2">Kategori alat berat dengan jam kerja tertinggi hari ini.</p>
                    
                    <div class="space-y-3">
                        @forelse($top_categories as $kategori => $jam)
                            <div class="flex justify-between items-center text-sm border-b border-blue-700/50 pb-2 last:border-0 last:pb-0">
                                <span class="font-bold text-blue-50 tracking-wide uppercase text-xs">{{ $kategori }}</span>
                                <div class="flex items-end gap-1">
                                    <span class="font-black text-white">{{ $jam }}</span>
                                    <span class="text-[10px] text-blue-300 mb-0.5">Jam</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-2">
                                <span class="text-xs text-blue-300 italic">Belum ada data jam kerja.</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- WADAH MODAL DETAIL TIMESHEET (AJAX HTML)   --}}
{{-- ========================================== --}}
<div id="modalDetailTimesheet" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-5xl border border-gray-200">
                
                {{-- HEADER MODAL --}}
                <div class="bg-blue-900 px-4 py-3 sm:px-6 flex justify-between items-center border-b border-indigo-100">
                    <h3 class="text-lg font-bold text-white" id="modalDetailTitle">
                        Detail Timesheet
                    </h3>
                    <button type="button" class="text-gray-300 hover:text-white transition" onclick="$('#modalDetailTimesheet').addClass('hidden')">
                        <i class="fa fa-times text-xl"></i>
                    </button>
                </div>
                
                {{-- BODY MODAL --}}
                <div class="bg-white px-4 py-5 sm:p-6" id="modalDetailBody">
                    <div class="text-center py-10">
                        <i class="fa fa-circle-notch fa-spin text-4xl text-blue-600 mb-3"></i>
                        <p class="text-gray-500 font-bold">Memuat data detail...</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


{{-- MODAL IMAGE PREVIEW (FULLSCREEN) --}}
<div id="modalImagePreview" class="fixed inset-0 z-[200] hidden bg-black/90 backdrop-blur-sm flex items-center justify-center transition-opacity" onclick="$('#modalImagePreview').addClass('hidden')">
    <div class="relative max-w-4xl w-full mx-4 flex flex-col items-center">
        <button type="button" class="absolute -top-12 right-0 text-white hover:text-red-500 text-4xl font-bold drop-shadow-md" onclick="$('#modalImagePreview').addClass('hidden')">&times;</button>
        
        <img id="previewImageSrc" src="" class="max-h-[85vh] w-auto rounded-lg shadow-[0_0_30px_rgba(0,0,0,0.8)] border-2 border-gray-700 object-contain cursor-zoom-out">
        
        <p class="text-gray-300 text-sm mt-4 animate-pulse"><i class="fa fa-hand-pointer mr-2"></i>Klik di mana saja untuk menutup gambar</p>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const processUrlBase = "{{ url('/approval') }}";
    const csrfToken = "{{ csrf_token() }}";

    $(document).ready(function() {
        // Init Datatable
        if (typeof initKPITable === 'function') {
            initKPITable('#tblSpv');
        }

        // Aksi Tombol Detail (Buka Modal dari Tabel)
        $(document).on('click', '.btn-detail', function(e) {
            e.preventDefault(); 
            
            let tsId = $(this).data('id');
            let tsNo = $(this).data('no');

            // Set judul sementara
            $('#modalDetailTitle').html(`<i class="fa fa-file-invoice text-white mr-2"></i> ${tsNo}`);
            
            // Tampilkan animasi loading
            $('#modalDetailBody').html(`
                <div class="text-center py-10">
                    <i class="fa fa-circle-notch fa-spin text-4xl text-blue-600 mb-3"></i>
                    <p class="text-gray-500 font-bold">Menarik data operasional...</p>
                </div>
            `);
            
            // Buka Modal
            $('#modalDetailTimesheet').removeClass('hidden');
            $.ajax({
                url: `/timesheet/${tsId}`,
                type: 'GET',
                success: function(response) {
                    $('#modalDetailBody').html(response);
                },
                error: function(xhr) {
                    $('#modalDetailBody').html(`
                        <div class="text-center py-10 text-red-500">
                            <i class="fa fa-exclamation-triangle text-4xl mb-3"></i>
                            <p class="font-bold">Gagal memuat data (Error ${xhr.status}).</p>
                        </div>
                    `);
                }
            });
        });
    });

    function openImagePreview(imgUrl) {
        document.getElementById('previewImageSrc').src = imgUrl;
        document.getElementById('modalImagePreview').classList.remove('hidden');
    }
</script>
@endpush
