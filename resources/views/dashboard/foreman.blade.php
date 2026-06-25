@extends('layouts.app')

@section('title', 'Foreman Area')
@section('header_title', 'Halo, ' . Auth::user()->name)

@section('content')

@php
    $pending = $riwayat->whereIn('status', ['pending_spv', 'pending_manager'])->count();
    $rejected = $riwayat->where('status', 'rejected')->count();
    $approved = $riwayat->where('status', 'approved')->count();
@endphp

<div class="max-w-7xl mx-auto pb-10">

    {{-- 1. FILTER CARD --}}
    <div class="mb-6">
        <x-filter-card role="foreman" />
    </div>
    
    {{-- 2. STATISTIK RINGKAS (NOTIFICATION STYLE) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        
        {{-- Card Pending --}}
        <div class="bg-white rounded-lg p-4 border-l-4 border-yellow-400 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Menunggu Validasi</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $pending }} <span class="text-xs font-normal text-gray-500">Dok</span></h4>
            </div>
            <div class="bg-yellow-50 text-yellow-500 w-10 h-10 rounded-full flex items-center justify-center">
                <i class="fa fa-clock"></i>
            </div>
        </div>

        {{-- Card Rejected --}}
        <div class="bg-white rounded-lg p-4 border-l-4 border-red-500 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Ditolak (Revisi)</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $rejected }} <span class="text-xs font-normal text-gray-500">Dok</span></h4>
            </div>
            <div class="bg-red-50 text-red-500 w-10 h-10 rounded-full flex items-center justify-center">
                <i class="fa fa-exclamation-triangle"></i>
            </div>
        </div>

        {{-- Card Approved --}}
        <div class="bg-white rounded-lg p-4 border-l-4 border-green-500 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Disetujui</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ $approved }} <span class="text-xs font-normal text-gray-500">Dok</span></h4>
            </div>
            <div class="bg-green-50 text-green-500 w-10 h-10 rounded-full flex items-center justify-center">
                <i class="fa fa-check-circle"></i>
            </div>
        </div>
    </div>

    {{-- 3. TABEL TIMESHEET --}}
    <x-timesheet-table :data="$riwayat" id="tblForeman" role="foreman" />    

</div>

{{-- ========================================== --}}
{{-- WADAH MODAL DETAIL TIMESHEET (AJAX)        --}}
{{-- ========================================== --}}
<div id="modalDetailTimesheet" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-gray-200">
                
                {{-- HEADER MODAL --}}
                <div class="bg-gray-50 px-4 py-3 sm:px-6 flex justify-between items-center border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800" id="modalDetailTitle">
                        Detail Timesheet
                    </h3>
                    <button type="button" class="text-gray-400 hover:text-red-500 transition" onclick="$('#modalDetailTimesheet').addClass('hidden')">
                        <i class="fa fa-times text-xl"></i>
                    </button>
                </div>
                
                {{-- BODY MODAL (AKAN DIISI LEWAT AJAX) --}}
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
{{-- ========================================== --}}

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Init Datatable
        initKPITable('#tblForeman');

        // Trigger AJAX Detail Modal
        $(document).on('click', '.btn-detail', function(e) {
            e.preventDefault(); 
            
            let tsId = $(this).data('id');
            let tsNo = $(this).data('no');

            // Set judul sementara
            $('#modalDetailTitle').html(`<i class="fa fa-file-alt text-blue-600 mr-2"></i> ${tsNo}`);
            
            // Tampilkan animasi loading
            $('#modalDetailBody').html(`
                <div class="text-center py-10">
                    <i class="fa fa-circle-notch fa-spin text-4xl text-blue-600 mb-3"></i>
                    <p class="text-gray-500 font-bold">Memuat data detail...</p>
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
                    console.log("ERROR AJAX:", xhr.responseText); 
                    
                    $('#modalDetailBody').html(`
                        <div class="text-center py-10 text-red-500">
                            <i class="fa fa-exclamation-triangle text-4xl mb-3"></i>
                            <p class="font-bold">Gagal memuat data (Error ${xhr.status}).</p>
                            <p class="text-xs text-gray-500 mt-2">Cek fitur "Inspect Element -> Console" untuk detailnya.</p>
                        </div>
                    `);
                }
            });
        });
    });
</script>
@endpush