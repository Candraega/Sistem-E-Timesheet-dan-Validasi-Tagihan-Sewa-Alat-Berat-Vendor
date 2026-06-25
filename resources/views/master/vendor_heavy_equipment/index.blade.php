@extends('layouts.app')
@section('title', 'Aset Alat Berat')
@section('header_title', 'Aset Kendaraan Saya')

@section('content')

{{-- PAGE HEADER --}}
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h3 class="font-bold text-gray-800 text-xl tracking-tight">Daftar Alat Berat Saya</h3>
        <p class="text-sm text-gray-500">Pantau seluruh aset kendaraan Anda yang disetujui untuk beroperasi di PT KPI.</p>
    </div>
</div>

@if($equipments->isEmpty())
    {{-- Empty State --}}
    <div class="bg-white rounded-xl border-2 border-dashed border-gray-200 p-12 text-center mt-6">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
            <i class="fa fa-box-open text-3xl"></i>
        </div>
        <h6 class="text-gray-600 font-bold">Belum ada aset kendaraan.</h6>
        <p class="text-gray-400 text-sm mb-4">PT KPI belum mendaftarkan alat berat atas nama vendor Anda.</p>
    </div>
@else
    
    {{-- Kita grouping datanya langsung di Blade biar aman --}}
    @php
        $groupedEquipments = $equipments->groupBy('category')->sortKeys();
    @endphp

    {{-- 🌟 FILTER BAR 🌟 --}}
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row gap-4 items-center justify-between">
        
        {{-- Input Pencarian Global --}}
        <div class="relative w-full md:w-96">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa fa-search text-gray-400"></i>
            </div>
            <input type="text" id="searchInput" class="pl-11 w-full rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 text-sm outline-none transition-all" placeholder="Cari Kode Unit (Nopol)...">
        </div>

        {{-- Dropdown Filter Kategori --}}
        <div class="w-full md:w-64 flex items-center gap-3">
            <label class="text-sm font-bold text-gray-500 uppercase tracking-wide hidden md:block">Filter:</label>
            <div class="relative w-full">
                <select id="categoryFilter" class="w-full rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-4 text-sm cursor-pointer outline-none transition-all appearance-none bg-white">
                    <option value="all">Semua Kategori</option>
                    @foreach($groupedEquipments->keys() as $cat)
                        <option value="{{ strtolower($cat) }}">{{ $cat }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa fa-chevron-down text-xs"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- AREA GRID 2 KOLOM (GAYA BARU) --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 items-start" id="equipmentContainer">
        @foreach($groupedEquipments as $category => $units)
            @php 
                $firstUnit = $units->first(); 
                $tableId = 'tbl_' . Str::slug($category);
            @endphp

            <div class="category-group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="{{ strtolower($category) }}">
                
                {{-- CARD HEADER --}}
                <div class="px-5 py-4 border-b border-gray-50 flex justify-between items-center bg-white gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa fa-layer-group"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-base md:text-lg uppercase">{{ $category }}</h4>
                            <span class="text-[10px] md:text-xs text-gray-400 font-medium">Total: {{ $units->count() }} Unit</span>
                        </div>
                    </div>

                    {{-- Harga Sewa ditaruh di Header --}}
                    <div class="px-2.5 py-1.5 bg-blue-50 text-blue-700 rounded-lg border border-blue-100 items-center">
                        <span class="font-bold font-mono text-xs">Rp {{ number_format($firstUnit->price_per_hour/1000, 0) }}k/jam</span>
                    </div>
                </div>

                {{-- CARD BODY (TABEL DATATABLES) --}}
                <div class="p-0 overflow-x-auto">
                    <table id="{{ $tableId }}" class="w-full text-sm text-left datatable-init">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider">
                            <tr>
                                <th class="py-3 px-3 w-12 text-center">No</th>
                                <th class="py-3 px-3">Kode Unit (Nopol)</th>
                                <th class="py-3 px-3 w-24 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($units as $index => $u)
                                <tr class="hover:bg-blue-50/50 transition">
                                    <td class="py-3 px-3 text-center text-gray-400 font-mono text-xs">{{ $index + 1 }}</td>
                                    
                                    {{-- Kode Unit --}}
                                    <td class="py-3 px-3">
                                        <span class="font-bold text-gray-700 block">{{ $u->unit_code }}</span>
                                    </td>

                                    {{-- Status --}}
                                    <td class="py-3 px-3 text-center">
                                        @if($u->status == 'active')
                                            <span class="inline-flex items-center justify-center w-14 py-0.5 rounded text-[9px] font-bold bg-green-100 text-green-700">Aktif</span>
                                        @elseif($u->status == 'breakdown')
                                            <span class="inline-flex items-center justify-center w-14 py-0.5 rounded text-[9px] font-bold bg-red-100 text-red-700">Rusak</span>
                                        @else
                                            <span class="inline-flex items-center justify-center w-14 py-0.5 rounded text-[9px] font-bold bg-gray-100 text-gray-600">Maint</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        @endforeach
    </div>

    {{-- Pesan Kalau Pencarian Ga Ketemu --}}
    <div id="noResultMessage" class="hidden py-16 flex flex-col items-center justify-center bg-transparent">
        <i class="fa fa-search text-4xl text-gray-300 mb-4"></i>
        <h4 class="font-bold text-gray-600">Unit tidak ditemukan</h4>
        <p class="text-sm text-gray-400 text-center">Coba cari dengan kata kunci nopol lain atau reset filter.</p>
    </div>

@endif

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // 1. INIT DATATABLES
        $('.datatable-init').DataTable({
            "paging": true,
            "pageLength": 5,
            "lengthMenu": [5, 10, 25],
            "searching": true,
            "info": true,
            "autoWidth": false,
            "language": {
                "search": "",
                "searchPlaceholder": "Cari nopol...",
                "emptyTable": "Tidak ada data",
                "info": "<span class='text-xs text-gray-400'>_START_-_END_ / _TOTAL_</span>",
                "paginate": {
                    "next": "<i class='fa fa-chevron-right text-xs'></i>",
                    "previous": "<i class='fa fa-chevron-left text-xs'></i>"
                }
            },
            "dom": '<"flex justify-between items-center px-4 py-2"f>t<"flex justify-between items-center px-4 py-2 bg-gray-50 border-t border-gray-100"ip>',
            "initComplete": function() {
                // Styling Search Input bawaan DataTables
                $(this.api().table().container()).find('.dataTables_filter input').addClass('border border-gray-300 rounded-lg px-3 py-1 text-xs focus:ring-blue-500 focus:border-blue-500 w-32');
            }
        });

        // 2. LOGIC LIVE SEARCH & FILTER (Sync sama DataTables)
        function filterEquipments() {
            let searchTerm = $('#searchInput').val().toLowerCase().trim();
            let selectedCategory = $('#categoryFilter').val();
            let totalVisibleGroups = 0;

            $('.category-group').each(function() {
                let group = $(this);
                let catName = group.data('category');
                
                // Cek Dropdown Kategori dulu
                if (selectedCategory !== 'all' && catName !== selectedCategory) {
                    group.hide();
                    return; // Lanjut ke grup berikutnya
                }

                // Tembak kata kunci ke API Search DataTables
                let tableApi = group.find('.datatable-init').DataTable();
                tableApi.search(searchTerm).draw();

                // Cek apakah tabel ini punya hasil pencarian?
                let info = tableApi.page.info();
                if (info.recordsDisplay === 0) {
                    group.hide(); // Sembunyiin kotak kategorinya kalau kosong
                } else {
                    group.show(); // Tampilin kalau ada isinya
                    totalVisibleGroups++;
                }
            });

            // Tampilkan pesan "Not Found" kalau hasil semua filter 0
            if (totalVisibleGroups === 0) {
                $('#equipmentContainer').hide();
                $('#noResultMessage').removeClass('hidden');
            } else {
                $('#equipmentContainer').show();
                $('#noResultMessage').addClass('hidden');
            }
        }

        // Jalankan fungsi filter setiap kali ngetik atau milih dropdown
        $('#searchInput').on('keyup', filterEquipments);
        $('#categoryFilter').on('change', filterEquipments);
    });
</script>
@endpush