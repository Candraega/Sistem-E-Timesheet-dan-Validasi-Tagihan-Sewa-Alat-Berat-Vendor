@extends('layouts.app')

@section('title', 'Vendor Area')
@section('header_title', 'Halo, ' . Auth::user()->name)

@section('content')
@if(!$isProfileComplete)
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fa fa-exclamation-circle text-red-500"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-bold text-red-800">Profil Vendor Tidak Ditemukan</h3>
                <div class="text-sm text-red-700 mt-1">
                    Akun user ini ({{ Auth::user()->name }}) memiliki role 'Vendor' tetapi belum terhubung ke data Master Vendor (vendor_id = NULL). 
                    <br><strong>Solusi:</strong> Buka Database, tabel `users`, isi kolom `vendor_id` dengan ID yang sesuai.
                </div>
            </div>
        </div>
    </div>
@endif
    <div class="bg-blue-900 text-blue-100 p-4 rounded-xl shadow-lg mb-8 flex items-center justify-between">
        <div class="flex items-center">
            <div class="p-3 bg-blue-800 rounded-lg mr-4">
                <i class="fa fa-building text-2xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg">Partner Dashboard</h3>
                <p class="text-sm opacity-80">Pantau performa unit dan estimasi tagihan Anda secara real-time.</p>
            </div>
        </div>
        <div class="hidden md:block text-right">
            <p class="text-xs uppercase font-bold tracking-widest opacity-60">Vendor ID</p>
            <p class="font-mono font-bold text-xl">VND-{{ str_pad(Auth::user()->vendor_id, 4, '0', STR_PAD_LEFT) }}</p>
        </div>
    </div>
<x-filter-card :role="Auth::user()->role === 'manager' ? 'manager' : 'vendor'" />

    {{-- WIDGET RINGKASAN (DIJADIKAN 4 KOLOM BIAR LENGKAP) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        
        {{-- 1. Total Unit --}}
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-b-4 border-blue-500">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Total Unit Terdaftar</p>
            <div class="flex items-end justify-between mt-2">
                <h3 class="text-3xl font-black text-gray-800">{{ $my_units->count() }}</h3>
                <i class="fa fa-truck-monster text-blue-100 text-4xl"></i>
            </div>
            <p class="text-[10px] text-gray-500 mt-2"><i class="fa fa-info-circle"></i> Unit siap beroperasi</p>
        </div>

        {{-- 2. Pending & Ditolak --}}
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-b-4 border-yellow-400 flex flex-col justify-between">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Menunggu Validasi</p>
                <div class="flex items-end justify-between mt-2">
                    <h3 class="text-3xl font-black text-gray-800">{{ $pending_docs ?? 0 }} <span class="text-sm font-normal text-gray-500">Berkas</span></h3>
                    <i class="fa fa-hourglass-half text-yellow-100 text-4xl"></i>
                </div>
            </div>
            {{-- Alert kalau ada yang ditolak --}}
            @if(($rejected_docs ?? 0) > 0)
                <p class="text-[10px] text-red-600 mt-2 font-bold bg-red-50 px-2 py-1 rounded border border-red-100 w-fit">
                    <i class="fa fa-exclamation-triangle"></i> {{ $rejected_docs }} Dokumen Ditolak!
                </p>
            @else
                <p class="text-[10px] text-yellow-600 mt-2 font-bold"><i class="fa fa-clock"></i> Belum masuk tagihan</p>
            @endif
        </div>

        {{-- 3. Disetujui (Approved) --}}
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-b-4 border-green-500">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tervalidasi (Approved)</p>
            <div class="flex items-end justify-between mt-2">
                <h3 class="text-3xl font-black text-gray-800">{{ $performance->total_dokumen ?? 0 }} <span class="text-sm font-normal text-gray-500">Berkas</span></h3>
                <i class="fa fa-check-circle text-green-100 text-4xl"></i>
            </div>
            <p class="text-[10px] text-green-600 mt-2 font-bold"><i class="fa fa-stopwatch"></i> Total: {{ number_format($performance->total_jam ?? 0, 1) }} Jam Kerja</p>
        </div>

        {{-- 4. Estimasi Pendapatan --}}
        <div class="bg-gradient-to-br from-green-500 to-green-700 p-5 rounded-xl shadow-sm text-white border-b-4 border-green-900">
            <p class="text-[11px] font-bold text-green-100 uppercase tracking-wider">Estimasi Pendapatan</p>
            <div class="flex items-end justify-between mt-2">
                <div>
                    <span class="text-sm opacity-80 font-bold">Rp</span>
                    <h3 class="text-2xl font-black tracking-tight">{{ number_format($total_income, 0, ',', '.') }}</h3>
                </div>
                <i class="fa fa-wallet text-green-300 text-3xl opacity-50"></i>
            </div>
            <p class="text-[9px] text-green-100 mt-2 opacity-80">*Hanya dari dokumen tervalidasi</p>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        
        {{-- BAGIAN KIRI (TABEL UTAMA): NGAMBIL 2 KOLOM --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
        <h3 class="font-bold text-gray-800"><i class="fa fa-list-alt text-blue-600 mr-2"></i> Rincian Timesheet Unit Anda</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-800 text-white text-xs uppercase font-bold">
                <tr>
                    <th class="py-3 px-4 text-center w-12">No</th>
                    <th class="py-3 px-4">Info Dokumen</th>
                    <th class="py-3 px-4 text-center">Nomor PO</th>
                    <th class="py-3 px-4">Unit Alat Berat</th>
                    <th class="py-3 px-4 text-center">Rincian Jam & Tarif</th>
                    <th class="py-3 px-4 text-right">Estimasi Tagihan</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recent_activities as $index => $act)
                    <tr class="hover:bg-blue-50/50 transition">
                        {{-- 1. NO --}}
                        <td class="py-3 px-4 text-center font-bold text-gray-500">{{ $index + 1 }}</td>
                        
                        {{-- 2. INFO DOKUMEN --}}
                        <td class="py-3 px-4">
                            <span class="block font-bold text-gray-800">{{ date('d M Y', strtotime($act->timesheet->doc_date)) }}</span>
                            <span class="text-[10px] text-gray-500 font-mono">{{ $act->timesheet->timesheet_no }}</span>
                        </td>

                        {{-- 3. NOMOR PO --}}
                        <td class="py-3 px-4 text-center">
                            @if($act->timesheet->purchaseOrder?->nomor_po)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold border bg-green-100 text-green-700 border-green-200">
                                    {{ $act->timesheet->purchaseOrder->nomor_po }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold border bg-yellow-100 text-yellow-700 border-yellow-200">
                                    Menunggu Approval
                                </span>
                            @endif
                        </td>
                        
                        {{-- 4. UNIT ALAT --}}
                        <td class="py-3 px-4">
                            <span class="font-bold text-blue-700 block">{{ $act->heavy_equipment->unit_code }}</span>
                            <span class="text-xs text-gray-500">{{ strtoupper($act->heavy_equipment->category) }}</span>
                        </td>
                        
                        {{-- 5. JAM & TARIF --}}
                        <td class="py-3 px-4 text-center">
                            <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded text-xs font-bold">{{ $act->total_hours }} Jam</span>
                            <span class="block text-[10px] text-gray-500 mt-1">@ Rp {{ number_format($act->heavy_equipment->price_per_hour, 0, ',', '.') }}</span>
                        </td>
                        
                        {{-- 6. ESTIMASI TAGIHAN --}}
                        <td class="py-3 px-4 text-right">
                            <span class="font-bold text-green-600 font-mono text-sm">
                                Rp {{ number_format($act->total_hours * $act->heavy_equipment->price_per_hour, 0, ',', '.') }}
                            </span>
                        </td>
                        
                        {{-- 7. STATUS --}}
                        <td class="py-3 px-4 text-center">
                            @if($act->timesheet->status == 'approved')
                                <span class="bg-green-100 text-green-700 border border-green-200 px-2 py-1 rounded-md text-[10px] font-bold uppercase">Disetujui</span>
                            @elseif($act->timesheet->status == 'rejected')
                                <span class="bg-red-100 text-red-700 border border-red-200 px-2 py-1 rounded-md text-[10px] font-bold uppercase">Ditolak</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 border border-yellow-200 px-2 py-1 rounded-md text-[10px] font-bold uppercase">Pending</span>
                            @endif
                        </td>
                        
                        {{-- 8. AKSI --}}
                        <td class="py-3 px-4 text-center">
                            <div class="flex items-center justify-center gap-1">
                                {{-- Tombol View Modal --}}
                                <button onclick="openDetailModal({{ $act->timesheet->id }})" class="bg-gray-100 hover:bg-gray-200 text-gray-700 p-1.5 rounded" title="Lihat Detail">
                                    <i class="fa fa-eye text-xs"></i>
                                </button>
                                
                                {{-- Tombol Cetak PDF Satuan (Aktif kalau udah Approved) --}}
                                @if($act->timesheet->status == 'approved')
                                    <a href="{{ url('/report/print?tipe=print&id=' . $act->timesheet->id) }}" target="_blank" class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 p-1.5 rounded transition" title="Cetak PDF">
                                        <i class="fa fa-file-pdf text-xs"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-gray-400">
                            <i class="fa fa-folder-open text-4xl mb-3 opacity-20"></i>
                            <p>Belum ada riwayat timesheet untuk periode ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-gray-200 font-bold border-t-2 border-gray-300">
                <tr>
                    <td colspan="5" class="py-3 px-4 text-right text-xs uppercase text-gray-600">Total Tagihan Periode Ini:</td>
                    <td class="py-3 px-4 text-right text-green-700 font-mono text-base">Rp {{ number_format($total_income, 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 h-fit">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-bold text-gray-700">Daftar Aset Saya</h3>
            </div>
            <div class="p-4 space-y-3 max-h-[420px] overflow-y-auto custom-scrollbar">
                @forelse($my_units as $unit)
                    <div class="flex items-center justify-between p-3 border rounded-lg hover:shadow-md transition bg-white">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 mr-3">
                                <i class="fa fa-truck-moving"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sm text-gray-800">{{ $unit->unit_code }}</p>
                                {{-- Brand diganti jadi Kategori, dibikin Uppercase biar rapi --}}
                                <p class="text-[10px] font-bold text-gray-400 tracking-wider uppercase">{{ $unit->category }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-blue-600">Rp {{ number_format($unit->price_per_hour/1000, 0) }}rb<span class="text-[10px] text-gray-500 font-normal">/jam</span></p>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-400">
                        <i class="fa fa-truck-moving text-3xl mb-3 opacity-30"></i>
                        <p class="text-sm font-medium">Belum ada unit terdaftar.</p>
                    </div>
                @endforelse
            </div>
            @if($my_units->count() > 5)
                <div class="p-4 border-t border-gray-100 text-center bg-gray-50 rounded-b-xl">
                    <a href="{{ route('vendor.my_equipments.index') }}" class="inline-flex items-center justify-center gap-2 text-sm text-blue-600 hover:text-blue-800 font-bold">
                        Lihat Selengkapnya <i class="fa fa-arrow-right text-xs"></i>
                    </a>
                </div>
            @endif
        </div>

    </div>
{{-- WADAH MODAL DETAIL TIMESHEET --}}
    <div id="modalDetailTimesheet" class="hidden fixed inset-0 z-[60] bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[95vh] flex flex-col transform transition-all">
            
            {{-- Header Modal --}}
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-xl">
                <h3 class="font-bold text-gray-800 text-lg">
                    <i class="fa fa-file-contract text-blue-600 mr-2"></i> Detail Timesheet
                </h3>
                <button type="button" onclick="$('#modalDetailTimesheet').addClass('hidden')" class="text-gray-400 hover:text-red-500 text-2xl font-bold transition focus:outline-none">&times;</button>
            </div>
            
            {{-- Isi Modal (Akan diisi oleh Javascript via AJAX) --}}
            <div id="modalContentDetail" class="p-6 overflow-y-auto custom-scrollbar bg-gray-50/50">
                <div class="text-center py-10 text-gray-400">
                    <i class="fa fa-spinner fa-spin text-4xl mb-3"></i>
                    <p>Memuat data...</p>
                </div>
            </div>

        </div>
    </div>

    {{-- JAVASCRIPT UNTUK MEMANGGIL MODAL --}}
    <script>
        function openDetailModal(id) {
            $('#modalDetailTimesheet').removeClass('hidden');
            
            $('#modalContentDetail').html(`
                <div class="text-center py-10 text-gray-400">
                    <i class="fa fa-spinner fa-spin text-4xl mb-3"></i>
                    <p>Memuat rincian timesheet...</p>
                </div>
            `);
            $.ajax({
                url: "{{ url('/timesheet') }}/" + id,
                type: "GET",
                success: function(response) {
                    $('#modalContentDetail').html(response);
                },
                error: function() {
                    $('#modalContentDetail').html(`
                        <div class="text-center py-10 text-red-500">
                            <i class="fa fa-exclamation-triangle text-4xl mb-3"></i>
                            <p>Gagal memuat data. Silakan coba lagi.</p>
                        </div>
                    `);
                }
            });
        }
    </script>
@endsection
