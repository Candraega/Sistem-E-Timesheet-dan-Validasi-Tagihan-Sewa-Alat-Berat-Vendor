@extends('layouts.app')
@section('title', 'Manager Dashboard')
@section('header_title', 'Overview Approval')

@section('content')

{{-- 1. DATA PREPARATION --}}
@php
    $timesheets = $timesheets ?? collect([]); 
    $stats = $stats ?? ['pending'=>0, 'approved'=>0, 'rejected'=>0];
@endphp

{{-- 2. FILTER & STATS --}}
<x-filter-card
    role="manager"
    :purchaseOrders="$purchaseOrders ?? collect()"
    :selectedPurchaseOrderId="$selectedPurchaseOrderId ?? null"
/>

@if(!is_null($totalHoursForSelectedPo ?? null) && !empty($selectedPurchaseOrder))
    <div class="mb-4 rounded-lg border border-gray-200 bg-white px-4 py-2.5">
        <p class="text-sm text-gray-600 inline-flex items-center gap-2">
            <span>PO <span class="font-semibold text-gray-800">{{ $selectedPurchaseOrder->nomor_po }}</span></span>
            <span class="text-gray-300">|</span>
            <span class="font-semibold text-gray-800">Total Jam: {{ rtrim(rtrim(number_format($totalHoursForSelectedPo, 2, '.', ''), '0'), '.') }}</span>
        </p>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500 transition hover:scale-[1.02]">
        <p class="text-xs text-gray-500 font-bold uppercase">Menunggu Approval</p>
        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['pending'] }} <span class="text-xs font-normal text-gray-500">Dokumen</span></h3>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 transition hover:scale-[1.02]">
        <p class="text-xs text-gray-500 font-bold uppercase">Disetujui</p>
        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['approved'] }} <span class="text-xs font-normal text-gray-500">Dokumen</span></h3>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-red-500 transition hover:scale-[1.02]">
        <p class="text-xs text-gray-500 font-bold uppercase">Ditolak</p>
        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['rejected'] }} <span class="text-xs font-normal text-gray-500">Dokumen</span></h3>
    </div>
</div>
{{-- 3. TABEL DATA (Panggil Component) --}}
<div class="mb-10">
    <x-timesheet-table :data="$timesheets" id="tblManager" role="manager" />
</div>

{{-- ========================================== --}}
{{-- 4. WADAH MODAL DETAIL TIMESHEET (AJAX)     --}}
{{-- ========================================== --}}
<div id="modalDetailTimesheet" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-5xl border border-gray-200">
                
                {{-- HEADER MODAL --}}
                <div class="bg-blue-900 px-4 py-3 sm:px-6 flex justify-between items-center">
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
                        <p class="text-gray-500 font-bold">Menarik data operasional & biaya...</p>
                    </div>
                </div>

                {{-- FOOTER MODAL LAMA SUDAH DIHAPUS BIAR GAK TUMPANG TINDIH --}}

            </div>
        </div>
    </div>
</div>

@endsection

{{-- 5. SCRIPT KHUSUS --}}
@push('scripts')
<script>
    const processUrlBase = "{{ url('/approval') }}";
    const csrfToken = "{{ csrf_token() }}";

    $(document).ready(function() {
        // Init Global Table
        if (typeof initKPITable === 'function') {
            initKPITable('#tblManager');
        }

        // Aksi Buka Modal Detail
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
                    <p class="text-gray-500 font-bold">Menarik data operasional & biaya...</p>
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
</script>
@endpush
