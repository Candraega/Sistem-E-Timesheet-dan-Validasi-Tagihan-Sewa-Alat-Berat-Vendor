@extends('layouts.app')
@section('title', 'Master Unit')
@section('header_title', 'Master Data Kendaraan')

@section('content')
@php
    $canManageUnits = auth()->user()->role === 'spv';
@endphp

{{-- PAGE HEADER --}}
<div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
    <div>
        <h3 class="font-bold text-gray-800 text-xl tracking-tight">Master Data Kendaraan</h3>
        <p class="text-sm text-gray-500">
            {{ $canManageUnits ? 'Kelola unit operasional, dikelompokkan per kategori.' : 'Mode Read-Only: daftar unit operasional untuk referensi.' }}
        </p>
    </div>

    @if($canManageUnits)
        <button onclick="openModalBatch()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg transition transform hover:-translate-y-0.5 flex items-center gap-2">
            <i class="fa fa-layer-group"></i> Tambah Group Alat
        </button>
    @else
        <div class="px-4 py-2 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-lg text-xs font-bold flex items-center shadow-sm">
            <i class="fa fa-info-circle mr-2"></i> Hanya View
        </div>
    @endif
</div>

{{-- CONTENT AREA --}}
@if($groupedUnits->isEmpty())
    {{-- Empty State --}}
    <div class="bg-white rounded-xl border-2 border-dashed border-gray-200 p-12 text-center">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
            <i class="fa fa-truck text-3xl"></i>
        </div>
        <h6 class="text-gray-600 font-bold">Belum ada data kendaraan.</h6>
        <p class="text-gray-400 text-sm mb-4">
            {{ $canManageUnits ? 'Silakan klik tombol di atas untuk menambahkan unit.' : 'Data hanya bisa dilihat oleh role read-only.' }}
        </p>
    </div>
@else
    {{-- Loop Group per Kategori (DIBIKIN GRID 2 KOLOM) --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 items-start">
        @foreach($groupedUnits as $category => $units)
            @php 
                $firstUnit = $units->first(); 
                $tableId = 'tbl_' . Str::slug($category);
            @endphp

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                
                {{-- CARD HEADER --}}
                <div class="px-5 py-4 border-b border-gray-50 flex justify-between items-center bg-white gap-2">
                    
                    {{-- Left: Icon & Title --}}
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa fa-layer-group"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-base md:text-lg">{{ $category }}</h4>
                            <span class="text-[10px] md:text-xs text-gray-400 font-medium">Total: {{ $units->count() }} Unit</span>
                        </div>
                    </div>

                    {{-- Right: Price & Add Button --}}
                    <div class="flex items-center gap-2">
                        <div class="hidden sm:flex px-2 py-1 bg-blue-50 text-blue-700 rounded-lg border border-blue-100 items-center">
                            <span class="font-bold font-mono text-xs">Rp {{ number_format($firstUnit->price_per_hour/1000, 0) }}k/jam</span>
                        </div>

                        @if($canManageUnits)
                            <button onclick="openModalAddUnit('{{ $category }}', '{{ $firstUnit->price_per_hour }}')" 
                                class="text-[11px] md:text-xs font-bold text-blue-600 hover:text-white border border-blue-200 hover:bg-blue-600 px-2.5 py-1.5 rounded-lg transition flex items-center gap-1 shadow-sm">
                                <i class="fa fa-plus"></i> <span class="hidden sm:inline">Unit</span>
                            </button>
                        @endif
                    </div>
                </div>

                {{-- CARD BODY --}}
                <div class="p-0 overflow-x-auto">
                    <table id="{{ $tableId }}" class="w-full text-sm text-left datatable-init">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider">
                            <tr>
                                <th class="py-3 px-3 w-10 text-center">No</th>
                                <th class="py-3 px-3">Nopol</th>
                                <th class="py-3 px-3">Vendor</th>
                                <th class="py-3 px-3 w-20 text-center">Status</th>
                                @if($canManageUnits)
                                    <th class="py-3 px-3 w-16 text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($units as $index => $u)
                                <tr class="hover:bg-blue-50/50 transition group">
                                    <td class="py-3 px-3 text-center text-gray-400 font-mono text-xs">{{ $index + 1 }}</td>
                                    
                                    {{-- Kode Unit --}}
                                    <td class="py-3 px-3">
                                        <span class="font-bold text-gray-700 block">{{ $u->unit_code }}</span>
                                        {{-- Tampilan Harga Pindah ke Bawah Nopol Biar Hemat Tempat --}}
                                        <span class="text-[9px] font-mono text-gray-400 sm:hidden">Rp{{ number_format($u->price_per_hour/1000, 0) }}k/j</span>
                                    </td>

                                    {{-- Vendor --}}
                                    <td class="py-3 px-3">
                                        @if($u->vendor)
                                            <span class="text-[9px] font-bold text-purple-600 bg-purple-50 px-1.5 py-0.5 rounded border border-purple-100 truncate block max-w-[100px] md:max-w-[150px]">
                                                {{($u->vendor->name) }}
                                            </span>
                                        @else
                                            <span class="text-[10px] text-gray-400 italic">Silahkan Pilih Pemilik Unit</span>
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td class="py-3 px-3 text-center">
                                        @if($u->status == 'active')
                                            <span class="inline-flex items-center justify-center w-12 py-0.5 rounded text-[9px] font-bold bg-green-100 text-green-700">Aktif</span>
                                        @elseif($u->status == 'breakdown')
                                            <span class="inline-flex items-center justify-center w-12 py-0.5 rounded text-[9px] font-bold bg-red-100 text-red-700">Rusak</span>
                                        @else
                                            <span class="inline-flex items-center justify-center w-12 py-0.5 rounded text-[9px] font-bold bg-gray-100 text-gray-600">Maint</span>
                                        @endif
                                    </td>

                                    @if($canManageUnits)
                                        {{-- Aksi --}}
                                        <td class="py-3 px-3 text-right">
                                            <div class="flex justify-end gap-1">
                                                <button onclick="editSingle({{ json_encode($u) }})" class="w-6 h-6 rounded bg-white border border-gray-200 text-yellow-500 hover:text-white hover:bg-yellow-500 shadow-sm flex items-center justify-center transition" title="Edit">
                                                    <i class="fa fa-pencil-alt text-[10px]"></i>
                                                </button>
                                                <button onclick="deleteUnit({{ $u->id }})" class="w-6 h-6 rounded bg-white border border-gray-200 text-red-400 hover:text-white hover:bg-red-500 shadow-sm flex items-center justify-center transition" title="Hapus">
                                                    <i class="fa fa-trash-alt text-[10px]"></i>
                                                </button>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- INCLUDE MODALS --}}
@if($canManageUnits)
    @include('master.heavy_equipment.modals')
@endif

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.datatable-init').DataTable({
            "paging": true,
            "pageLength": 5,
            "lengthMenu": [5, 10, 25],
            "searching": true,
            "info": true,
            "autoWidth": false, 
            "language": {
                "search": "",
                "searchPlaceholder": "Cari unit...",
                "emptyTable": "Tidak ada data",
                "info": "<span class='text-xs text-gray-400'>_START_-_END_ / _TOTAL_</span>",
                "paginate": {
                    "next": "<i class='fa fa-chevron-right text-xs'></i>",
                    "previous": "<i class='fa fa-chevron-left text-xs'></i>"
                }
            },
            "dom": '<"flex justify-between items-center px-4 py-2"f>t<"flex justify-between items-center px-4 py-2 bg-gray-50 border-t border-gray-100"ip>',
            "initComplete": function() {
                // Styling Search Input
                $(this.api().table().container()).find('.dataTables_filter input').addClass('border border-gray-300 rounded-lg px-3 py-1 text-xs focus:ring-blue-500 focus:border-blue-500 w-48');
            }
        });
    });

    @if($canManageUnits)
    function openModalAddUnit(kategori, harga) {
        $('#formBatch')[0].reset();
        $('#batchContainer').empty();
        
        $('input[name="kategori_batch"]').val(kategori);
        
        let priceFormatted = Math.floor(harga).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        $('input[name="harga_batch"]').val(priceFormatted);

        addBatchRow();
        addBatchRow();

        $('#modalBatch').removeClass('hidden');
    }
    @endif
</script>
@endpush
