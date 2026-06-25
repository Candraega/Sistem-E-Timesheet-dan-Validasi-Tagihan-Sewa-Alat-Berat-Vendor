@extends('layouts.app')
@section('title', 'Data Operator')
@section('header_title', 'Master Data Operator')

@section('content')

{{-- PAGE HEADER --}}
<div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
    <div>
        <h3 class="font-bold text-gray-800 text-xl tracking-tight">Daftar Operator (Supir)</h3>
        <p class="text-sm text-gray-500">Mode Read-Only: Dikelompokkan per Vendor mitra KPI.</p>
    </div>
    
    {{-- Karena SPV cuma Read-Only, kita nggak kasih tombol Tambah di sini. --}}
    <div class="px-4 py-2 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-lg text-xs font-bold flex items-center shadow-sm">
        <i class="fa fa-info-circle mr-2"></i> Hanya View & Cek Dokumen
    </div>
</div>

{{-- CONTENT AREA --}}
@if($groupedOperators->isEmpty())
    {{-- Empty State --}}
    <div class="bg-white rounded-xl border-2 border-dashed border-gray-200 p-12 text-center">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
            <i class="fa fa-users text-3xl"></i>
        </div>
        <h6 class="text-gray-600 font-bold">Belum ada data operator.</h6>
        <p class="text-gray-400 text-sm mb-4">Vendor belum mendaftarkan operator mereka.</p>
    </div>
@else
    {{-- Loop Group per Vendor (DIBIKIN GRID 2 KOLOM) --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 items-start">
        @foreach($groupedOperators as $vendorName => $ops)
            @php 
                $tableId = 'tbl_' . Str::slug($vendorName);
            @endphp

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                
                {{-- CARD HEADER --}}
                <div class="px-5 py-4 border-b border-gray-50 flex justify-between items-center bg-white gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa fa-building"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-base md:text-lg uppercase">{{ $vendorName }}</h4>
                            <span class="text-[10px] md:text-xs text-gray-400 font-medium">Total: {{ $ops->count() }} Orang</span>
                        </div>
                    </div>
                </div>

                {{-- CARD BODY (DataTables) --}}
                <div class="p-0 overflow-x-auto">
                    <table id="{{ $tableId }}" class="w-full text-sm text-left datatable-init">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider">
                            <tr>
                                <th class="py-3 px-3 w-10 text-center">No</th>
                                <th class="py-3 px-3">Nama Supir</th>
                                <th class="py-3 px-3">No. HP</th>
                                <th class="py-3 px-3 text-center">Lisensi</th>
                                <th class="py-3 px-3 w-20 text-center">Cek Foto</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                        @foreach($ops as $index => $op)
                            @php
                                $phoneDigits = preg_replace('/\D+/', '', $op->phone ?? '');
                                $waPhone = '';
                                if ($phoneDigits !== '') {
                                    if (str_starts_with($phoneDigits, '0')) {
                                        $waPhone = '62' . substr($phoneDigits, 1);
                                    } elseif (str_starts_with($phoneDigits, '62')) {
                                        $waPhone = $phoneDigits;
                                    } else {
                                        $waPhone = $phoneDigits;
                                    }
                                }
                            @endphp
                            <tr class="hover:bg-blue-50/50 transition group">
                                <td class="py-3 px-3 text-center text-gray-400 font-mono text-xs">{{ $index + 1 }}</td>
                                {{-- Nama Supir --}}
                                <td class="py-3 px-3">
                                    <span class="font-bold text-gray-700 block">{{ $op->name }}</span>
                                </td>
                                {{-- No HP --}}
                                <td class="py-3 px-3">
                                    @if($waPhone)
                                        <a href="https://wa.me/{{ $waPhone }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 text-green-600 hover:text-green-700 font-semibold transition"
                                            title="Chat WhatsApp">
                                            <span>{{ $op->phone }}</span>
                                        </a>
                                    @else
                                        <span class="text-gray-700">-</span>
                                    @endif
                                </td>
                                    {{-- Info Lisensi (SIO & SIM digabung biar hemat tempat di layout 2 kolom) --}}
                                    <td class="py-3 px-3">
                                        <div class="flex flex-col gap-1 items-center">
                                            @if(!empty($op->sio_number))
                                                <span class="text-[9px] font-mono font-bold text-green-700 bg-green-50 px-1.5 py-0.5 rounded border border-green-100 w-fit">SIO: {{ $op->sio_number }}</span>
                                            @endif
                                            @if(!empty($op->sim_number))
                                                <span class="text-[9px] font-mono font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100 w-fit">SIM: {{ $op->sim_number }}</span>
                                            @endif
                                            @if(empty($op->sio_number) && empty($op->sim_number))
                                                <span class="text-[10px] text-gray-400 italic">Kosong</span>
                                            @endif
                                        </div>
                                    </td>
                                    {{-- Aksi (Tombol Lihat Foto) --}}
                                    <td class="py-3 px-3 text-center">
                                        <div class="flex justify-center gap-1">
                                            @if(!empty($op->sio_number))
                                                <button onclick="lihatDokumen('SIO', '{{ route('operators.document', ['id' => $op->id, 'type' => 'sio']) }}')" class="w-7 h-7 rounded bg-green-50 text-green-600 hover:text-white hover:bg-green-600 shadow-sm flex items-center justify-center transition" title="Lihat SIO">
                                                    <i class="fa fa-id-card text-[10px]"></i>
                                                </button>
                                            @endif
                                            @if(!empty($op->sim_number))
                                                <button onclick="lihatDokumen('SIM', '{{ route('operators.document', ['id' => $op->id, 'type' => 'sim']) }}')" class="w-7 h-7 rounded bg-blue-50 text-blue-600 hover:text-white hover:bg-blue-600 shadow-sm flex items-center justify-center transition" title="Lihat SIM">
                                                    <i class="fa fa-id-card text-[10px]"></i>
                                                </button>
                                            @endif
                                            @if(empty($op->sio_number) && empty($op->sim_number))
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- MODAL LIHAT DOKUMEN --}}
<div id="modalDokumen" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black bg-opacity-75 p-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col">
        <div class="px-4 py-3 bg-gray-800 text-white flex justify-between items-center">
            <h3 class="font-bold" id="modalDokumenTitle"><i class="fa fa-image mr-2"></i> Foto Dokumen</h3>
            <button onclick="$('#modalDokumen').addClass('hidden')" class="text-gray-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <div class="p-4 bg-gray-100 flex justify-center items-center min-h-[300px]">
            <i id="loadingDokumen" class="fa fa-spinner fa-spin text-4xl text-gray-400 hidden"></i>
            <img id="imgDokumen" src="" alt="Dokumen Lisensi" class="max-w-full max-h-[70vh] rounded shadow border border-gray-300 hidden object-contain">
            <div id="errorDokumen" class="hidden text-center text-gray-500">
                <i class="fa fa-broken-image text-5xl mb-2 text-gray-300"></i>
                <p class="font-bold">Foto dokumen tidak ditemukan.</p>
            </div>
        </div>
    </div>
</div>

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
                "searchPlaceholder": "Cari supir...",
                "emptyTable": "Tidak ada data",
                "info": "<span class='text-xs text-gray-400'>_START_-_END_ / _TOTAL_</span>",
                "paginate": {
                    "next": "<i class='fa fa-chevron-right text-xs'></i>",
                    "previous": "<i class='fa fa-chevron-left text-xs'></i>"
                }
            },
            "dom": '<"flex justify-between items-center px-4 py-2"f>t<"flex justify-between items-center px-4 py-2 bg-gray-50 border-t border-gray-100"ip>',
            "initComplete": function() {
                $(this.api().table().container()).find('.dataTables_filter input').addClass('border border-gray-300 rounded-lg px-3 py-1 text-xs focus:ring-blue-500 focus:border-blue-500 w-40');
            }
        });
    });

    function lihatDokumen(jenis, urlGambar) {
        $('#modalDokumenTitle').html(`<i class="fa fa-id-card mr-2"></i> Foto ${jenis}`);
        $('#modalDokumen').removeClass('hidden');
        
        $('#imgDokumen').addClass('hidden').attr('src', '');
        $('#errorDokumen').addClass('hidden');
        $('#loadingDokumen').removeClass('hidden');

        let img = new Image();
        img.onload = function() {
            $('#loadingDokumen').addClass('hidden');
            $('#imgDokumen').attr('src', urlGambar).removeClass('hidden');
        };
        img.onerror = function() {
            $('#loadingDokumen').addClass('hidden');
            $('#errorDokumen').removeClass('hidden');
        };
        img.src = urlGambar;
    }
</script>
@endpush
