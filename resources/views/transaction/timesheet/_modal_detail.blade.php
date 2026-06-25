{{-- ISI MODAL DETAIL TIMESHEET (WITH APPROVAL LOG & UNIFIED TABLE) --}}
<div class="space-y-6">

    {{-- 1. KARTU INFORMASI UTAMA & STATUS SUMMARY --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-2">

            {{-- KIRI: DETAIL BASIC --}}
            <div class="p-5 md:border-r border-gray-200">
                
                {{-- HEADER DENGAN TOMBOL CETAK --}}
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    {{-- TOMBOL CETAK (EXCEL & PDF) --}}
                    <div class="flex gap-2">
                        <a href="{{ url('/report/print?tipe=excel&id=' . $timesheet->id) }}" class="bg-green-50 hover:bg-green-100 text-green-700 border border-green-200 px-3 py-1.5 rounded flex items-center text-xs font-bold transition shadow-sm" title="Download Excel">
                            <i class="fa fa-file-excel mr-1 text-green-600"></i> Excel
                        </a>
                        
                        <a href="{{ url('/report/print?tipe=print&id=' . $timesheet->id) }}" target="_blank" class="bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3 py-1.5 rounded flex items-center text-xs font-bold transition shadow-sm" title="Cetak PDF">
                            <i class="fa fa-file-pdf mr-1 text-red-600"></i> PDF
                        </a>
                    </div>
                </div>

                {{-- FORM INPUT NOMOR PO — KHUSUS MANAGER (GAYA SIMPEL & KECIL) --}}
                @if(auth()->user()->role == 'manager' && $timesheet->status == 'pending_manager')
                    <div class="mb-4 pb-3 border-b border-gray-100">
                        <div class="flex justify-between items-center mb-1.5 gap-2">
                            <label for="modal_nomor_po_{{ $timesheet->id }}" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Nomor PO <span class="text-red-500" title="Wajib Diisi">*</span>
                            </label>
                            @if($timesheet->vendor)
                                <span class="text-[10px] font-medium text-gray-500 truncate max-w-[180px]" title="{{ $timesheet->vendor->name }}">
                                    <i class="fa fa-building text-gray-400 mr-1"></i>{{ $timesheet->vendor->name }}
                                </span>
                            @endif
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 pointer-events-none">
                                <i class="fa fa-file-invoice text-xs"></i>
                            </span>
                            <input
                                type="text"
                                id="modal_nomor_po_{{ $timesheet->id }}"
                                data-ts-id="{{ $timesheet->id }}"
                                name="nomor_po"
                                maxlength="80"
                                autocomplete="off"
                                spellcheck="false"
                                placeholder="Contoh: PO-KPI-2026-001"
                                {{-- Ukuran dikecilkan (py-1.5, text-sm), tanpa shadow-inner --}}
                                class="w-full pl-8 pr-3 py-1.5 border border-gray-300 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 rounded font-mono text-sm text-gray-800 placeholder-gray-400 outline-none transition tracking-wide"
                                oninput="handleModalPOInput(this)"
                            >
                        </div>
                        {{-- Teks Preview & Auto-format dihapus --}}
                    </div>
                @endif

                <table class="w-full text-sm text-gray-700 mb-4">
                    <tbody>
                        <tr class="border-b border-gray-100">
                            <td class="py-2.5 font-semibold text-gray-500 w-1/3">Nomor PO</td>
                            <td class="py-2.5">
                                @if($timesheet->purchaseOrder?->nomor_po)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold border bg-green-100 text-green-700 border-green-200 font-mono">
                                        {{ $timesheet->purchaseOrder->nomor_po }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold border bg-yellow-100 text-yellow-700 border-yellow-200">
                                        Menunggu Approval
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-2.5 font-semibold text-gray-500">Vendor</td>
                            <td class="py-2.5 font-bold uppercase">{{ $timesheet->vendor?->name ?? auth()->user()->vendor?->name ?? 'N/A' }}</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-2.5 font-semibold text-gray-500 w-1/3">Tanggal</td>
                            <td class="py-2.5 font-bold">
                                {{ \Carbon\Carbon::parse($timesheet->doc_date)->format('d F Y') }}</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-2.5 font-semibold text-gray-500">Foreman</td>
                            <td class="py-2.5 font-bold uppercase">{{ $timesheet->foreman?->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 font-semibold text-gray-500">Lokasi Kerja</td>
                            <td class="py-2.5 font-bold text-blue-600 flex items-center gap-1">
                                <i class="fa fa-map-marker-alt"></i>
                                <span class="text-gray-800">{{ $timesheet->location ?? 'General Area' }}</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-2.5 font-semibold text-gray-500">Shift</td>
                            <td class="py-2.5 font-bold">
                                <span class="bg-indigo-50 text-indigo-700 border border-indigo-100 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider">
                                    {{ $timesheet->shift ?? 'Non Shift' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">
                        <i class="fa fa-comment-alt mr-1"></i> Catatan Laporan
                    </p>
                    <p class="text-xs text-gray-700 italic">
                        "{{ $timesheet->remarks ?: 'Tidak ada catatan tambahan dari Foreman.' }}"
                    </p>
                </div>
            </div>

            {{-- KANAN: STATUS SUMMARY CEPAT --}}
            <div class="p-5 flex flex-col justify-center">
                
                @php
                    $is_rejected_by_spv = ($timesheet->status == 'rejected' && empty($timesheet->manager_id));
                    $is_rejected_by_manager = ($timesheet->status == 'rejected' && !empty($timesheet->manager_id));
                @endphp

                <div class="space-y-4">
                    {{-- Status SPV --}}
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            @if (in_array($timesheet->status, ['pending_manager', 'approved']) || $is_rejected_by_manager)
                                <i class="fa fa-check text-green-600 text-lg"></i>
                                <span class="font-bold text-green-600 text-base">Disetujui Supervisor:</span>
                            @elseif($is_rejected_by_spv)
                                <i class="fa fa-times text-red-600 text-lg"></i>
                                <span class="font-bold text-red-600 text-base">Ditolak Supervisor:</span>
                            @else
                                <i class="fa fa-clock text-yellow-500 text-lg"></i>
                                <span class="font-bold text-yellow-600 text-base">Menunggu Supervisor:</span>
                            @endif
                        </div>
                        <div class="ml-7 text-sm text-gray-700 uppercase">
                            @if (!empty($timesheet->spv_id))
                                <span class="font-bold text-gray-800">{{ $timesheet->spv?->name ?? 'SYSTEM / SPV' }}</span>
                                <span class="text-gray-500 normal-case">({{ \Carbon\Carbon::parse($timesheet->spv_approved_at ?? $timesheet->updated_at)->format('d/m H:i') }})</span>
                            @else
                                <span class="text-gray-400 italic normal-case">- Belum ada tindakan -</span>
                            @endif
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    {{-- Status Manager --}}
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            @if ($timesheet->status == 'approved')
                                <i class="fa fa-check-double text-green-600 text-lg"></i>
                                <span class="font-bold text-green-600 text-base">Disetujui Manager:</span>
                            @elseif($is_rejected_by_manager)
                                <i class="fa fa-times text-red-600 text-lg"></i>
                                <span class="font-bold text-red-600 text-base">Ditolak Manager:</span>
                            @else
                                <i class="fa fa-clock text-gray-400 text-lg"></i>
                                <span class="font-bold text-gray-500 text-base">Menunggu Manager:</span>
                            @endif
                        </div>
                        <div class="ml-7 text-sm text-gray-700 uppercase">
                            @if (!empty($timesheet->manager_id))
                                <span class="font-bold text-gray-800">{{ $timesheet->manager?->name ?? 'SYSTEM / MANAGER' }}</span>
                                <span class="text-gray-500 normal-case">({{ \Carbon\Carbon::parse($timesheet->manager_approved_at ?? $timesheet->updated_at)->format('d/m H:i') }})</span>
                            @else
                                <span class="text-gray-400 italic normal-case">- Belum ada tindakan -</span>
                            @endif
                        </div>
                        @if(auth()->user()->role === 'manager')
                            <div class="ml-7 mt-1 text-sm text-gray-700">
                                <span class="font-semibold text-gray-500">Nomor PO:</span>
                                @if($timesheet->purchaseOrder?->nomor_po)
                                    <span class="font-bold text-blue-700 font-mono ml-1">{{ $timesheet->purchaseOrder->nomor_po }}</span>
                                @elseif($timesheet->status === 'pending_manager')
                                    <span class="text-gray-400 italic ml-1">Belum diisi</span>
                                @else
                                    <span class="text-gray-400 italic ml-1">-</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-5 bg-cyan-50 text-cyan-800 px-4 py-2.5 rounded text-xs font-bold flex items-center">
                    <i class="fa fa-info-circle mr-2 text-cyan-600 text-base"></i> Rincian riwayat lengkap ada di bawah.
                </div>
            </div>

        </div>
    </div>
    {{-- ============================================================== --}}
    {{-- TIMELINE HISTORY (VERSI DROPDOWN / ACCORDION)                  --}}
    {{-- ============================================================== --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <button type="button" onclick="$('#historyContent').slideToggle(); $('#historyIcon').toggleClass('rotate-180');" class="w-full px-5 py-3 flex justify-between items-center bg-gray-50 hover:bg-blue-50 transition focus:outline-none cursor-pointer">
            <div class="font-bold text-gray-800 text-sm uppercase tracking-wider flex items-center">
                <i class="fa fa-history mr-2 text-blue-600"></i> Riwayat Dokumen
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded font-bold">{{ isset($timesheet->logs) ? $timesheet->logs->count() : 0 }} Aktivitas</span>
                <i id="historyIcon" class="fa fa-chevron-down text-gray-500 transition-transform duration-300"></i>
            </div>
        </button>
        
        <div id="historyContent" class="hidden border-t border-gray-200 bg-white max-h-48 overflow-y-auto custom-scrollbar p-5">
            <div class="pl-2">
                @if(isset($timesheet->logs) && $timesheet->logs->count() > 0)
                    <div class="relative border-l-2 border-gray-200 ml-2 space-y-4 pb-1">
                        @foreach($timesheet->logs as $log)
                            @php
                                $bgColor = 'bg-gray-400';
                                if($log->action == 'created') $bgColor = 'bg-blue-500';
                                elseif($log->action == 'approved_spv' || $log->action == 'approved_manager') $bgColor = 'bg-green-500';
                                elseif($log->action == 'rejected') $bgColor = 'bg-red-500';
                                elseif($log->action == 'revised') $bgColor = 'bg-yellow-500';
                            @endphp
                            
                            <div class="relative pl-5">
                                <div class="absolute -left-[9px] top-1 {{ $bgColor }} w-4 h-4 rounded-full border-[3px] border-white shadow-sm"></div>
                                <p class="text-xs text-gray-800">
                                    <span class="font-bold">{{ $log->user->name ?? 'Sistem' }}</span> 
                                    <span class="text-gray-500 ml-1">({{ \Carbon\Carbon::parse($log->created_at)->format('d/m H:i') }})</span>
                                </p>
                                <p class="text-[11px] text-gray-600 mt-0.5">{{ $log->notes }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-2 flex flex-col items-center justify-center">
                        <p class="text-xs text-gray-500 italic">Belum ada riwayat dokumen.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    {{-- ============================================================== --}}

    {{-- 2. TABEL DETAIL (UNIFIED TABLE) --}}
    @php
        $grand_total_hours = 0;
        $grand_total_price = 0;

        $can_see_price = in_array(auth()->user()->role, ['spv', 'manager','vendor']);
        $total_columns = $can_see_price ? 7 : 5;

        // --- HELPER FORMAT JAM KE JAM & MENIT ---
        if (!function_exists('formatJamTimesheet')) {
            function formatJamTimesheet($decimal) {
                if (empty($decimal) || $decimal == 0) return '0j';
                $is_negative = $decimal < 0;
                $decimal = abs($decimal);
                $jam = floor($decimal);
                $menit = round(($decimal - $jam) * 60);
                if ($menit == 60) { $jam += 1; $menit = 0; }
                $teks = '';
                if ($jam > 0) $teks .= $jam . 'j ';
                if ($menit > 0) $teks .= $menit . 'm';
                $hasil = trim($teks);
                return $is_negative ? '-' . $hasil : $hasil;
            }
        }
    @endphp

    @if(auth()->user()->role === 'vendor')
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-xs flex items-start gap-3 shadow-sm">
            <i class="fa fa-info-circle text-yellow-500 text-lg mt-0.5"></i>
            <div>
                <strong class="font-bold block text-sm mb-0.5">Filter Keamanan Aktif</strong>
                Demi menjaga privasi data antar perusahaan, tabel di bawah ini <b>telah difilter</b> dan hanya menampilkan rincian jam kerja serta estimasi biaya untuk unit/alat berat milik perusahaan Anda saja.
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto max-h-[50vh] overflow-y-auto custom-scrollbar">
            <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-gray-800 text-white font-bold sticky top-0 z-10">
                    <tr>
                        <th class="px-3 py-3 w-32">Unit/Nopol</th>
                        <th class="px-3 py-3 w-40">Operator</th>
                        <th class="px-3 py-3 text-center w-24">Jam</th>
                        <th class="px-3 py-3 text-center w-20">Total</th>
                        @if ($can_see_price)
                            <th class="px-3 py-3 text-right w-32">Harga/Jam</th>
                            <th class="px-3 py-3 text-right w-32">Subtotal</th>
                        @endif
                        <th class="px-3 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($grouped_details as $category => $details)
                        <tr class="bg-blue-50/80">
                            <td colspan="{{ $total_columns }}" class="px-3 py-2 font-bold text-blue-800 text-[10px] uppercase tracking-wider border-y border-blue-200">
                                <i class="fa fa-truck-moving mr-1"></i> Kategori: {{ $category }}
                            </td>
                        </tr>
                        @foreach($details as $item)
                            @php 
                                $grand_total_hours += $item->total_hours; 
                                $harga_per_jam = $item->price_per_hour > 0 ? $item->price_per_hour : ($item->heavy_equipment?->price_per_hour ?? 0); 
                                $subtotal = $item->total_harga > 0 ? $item->total_harga : ($harga_per_jam * $item->total_hours);
                                $grand_total_price += $subtotal;
                            @endphp
                        
                            <tr class="hover:bg-gray-50 transition align-top">
                                <td class="px-3 py-2.5 font-bold text-gray-800 mt-1">
                                    {{ $item->unit_code ?? $item->heavy_equipment?->unit_code ?? 'Alat Dihapus' }}
                                </td>
                                <td class="px-3 py-2.5 text-gray-700 mt-1">
                                    {{ $item->operator_name ?? $item->operator?->name ?? 'Tanpa Operator' }}
                                </td>                            
                                <td class="px-3 py-2.5 text-center text-gray-500 font-mono mt-1">
                                    {{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }}
                                </td>
                                <td class="px-3 py-2.5 text-center font-bold text-blue-600 align-top">
                                    <div class="mt-1">{{ formatJamTimesheet($item->total_hours) }}</div>                                    
                                    @php
                                        $total_storing_hours = 0;
                                        if(isset($storings) && $storings->has($item->heavy_equipment_id)) {
                                            $total_storing_hours = $storings[$item->heavy_equipment_id]->sum('duration');
                                        }
                                    @endphp

                                    @if($total_storing_hours > 0)
                                        <div class="mt-1">
                                            <button type="button" class="text-[10px] text-red-600 hover:text-red-800 hover:underline cursor-pointer inline-flex items-center justify-center w-full" 
                                                onclick="openViewStoringModal({{ $item->heavy_equipment_id }}, '{{ $item->unit_code ?? $item->heavy_equipment?->unit_code ?? 'Tanpa Nopol' }}')">
                                                <i class="fa fa-wrench mr-1"></i> -{{ formatJamTimesheet($total_storing_hours) }}
                                            </button>
                                        </div>

                                        <template id="template-storing-{{ $item->heavy_equipment_id }}">
                                            @foreach($storings[$item->heavy_equipment_id] as $store)
                                                <tr class="border-b hover:bg-gray-50">
                                                    <td class="p-2 text-center text-xs whitespace-nowrap">
                                                        {{ \Carbon\Carbon::parse($store->breakdown_time)->format('H:i') }}
                                                        @if($store->end_time) - {{ \Carbon\Carbon::parse($store->end_time)->format('H:i') }} @endif
                                                    </td>
                                                    <td class="p-2 text-center text-xs font-bold text-gray-700">
                                                        {{ $store->duration ? formatJamTimesheet($store->duration) : '-' }}
                                                    </td>
                                                    <td class="p-2 text-xs text-gray-600 whitespace-normal min-w-[150px]">{{ $store->problem_description }}</td>
                                                    <td class="p-2 text-center">
                                                        @if($store->photo_proof)
                                                            <button type="button" onclick="openImagePreview('{{ asset('storage/' . $store->photo_proof) }}')" title="Lihat Foto Full">
                                                                <img src="{{ asset('storage/' . $store->photo_proof) }}" class="h-10 w-12 object-cover mx-auto rounded border border-gray-300 hover:opacity-80 transition hover:scale-105">
                                                            </button>
                                                        @else
                                                            <span class="text-gray-400 text-[10px] italic">No Image</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </template>
                                    @endif
                                </td>
                                
                                @if($can_see_price)
                                    <td class="px-3 py-2.5 text-right text-gray-600 font-mono mt-1">Rp {{ number_format($harga_per_jam, 0, ',', '.') }}</td>
                                    <td class="px-3 py-2.5 text-right font-bold text-green-600 font-mono mt-1">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                @endif
                                
                                <td class="px-3 py-2.5 text-gray-500 italic truncate max-w-[150px] mt-1" title="{{ $item->remarks }}">{{ $item->remarks ?? '-' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-100 font-bold border-t-2 border-gray-300 sticky bottom-0 z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                    <tr>
                        <td colspan="3" class="px-3 py-3.5 text-right uppercase tracking-wider text-[11px] text-gray-600">
                            @if(auth()->user()->role === 'vendor')
                                <i class="fa fa-file-invoice-dollar text-green-600 mr-2"></i> Total Estimasi Tagihan Anda:
                            @else
                                <i class="fa fa-calculator mr-2"></i> Grand Total Keseluruhan:
                            @endif
                        </td>
                        <td class="px-3 py-3.5 text-center text-blue-700 text-sm border-l border-gray-200">
                            {{ formatJamTimesheet($grand_total_hours) }}
                        </td>
                        @if ($can_see_price)
                            <td class="px-3 py-3.5 text-right border-l border-gray-200"></td>
                            <td class="px-3 py-3.5 text-right text-green-700 text-sm">
                                Rp {{ number_format($grand_total_price, 0, ',', '.') }}
                            </td>
                        @endif
                        <td class="px-3 py-3.5 border-l border-gray-200"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- FOOTER TOMBOL AKSI & TUTUP --}}
    <div class="mt-6 flex flex-col gap-3 pt-4 border-t border-gray-100">

        {{-- TOMBOL-TOMBOL AKSI --}}
        <div class="flex flex-col sm:flex-row gap-2 justify-end items-center">

            {{-- TOMBOL EDIT KHUSUS FOREMAN --}}
            @if(auth()->user()->role == 'foreman' && auth()->id() == $timesheet->foreman_id && in_array($timesheet->status, ['rejected', 'pending_spv']))
                <a href="{{ route('timesheet.edit', $timesheet->id) }}" class="w-full sm:w-auto bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-yellow-600 shadow-sm transition flex justify-center items-center">
                    <i class="fa fa-edit mr-1"></i> Revisi Laporan
                </a>
            @endif

            {{-- TOMBOL APPROVE/REJECT KHUSUS SPV & MANAGER --}}
            @if(
                (auth()->user()->role == 'spv' && $timesheet->status == 'pending_spv') ||
                (auth()->user()->role == 'manager' && $timesheet->status == 'pending_manager')
            )
                <button type="button" onclick="handleDocAction({{ $timesheet->id }}, 'reject', '{{ url('/approval') }}', '{{ csrf_token() }}')" class="w-full sm:w-auto bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-600 shadow-sm transition">
                    <i class="fa fa-times mr-1"></i> Reject
                </button>

                @if(auth()->user()->role == 'manager')
                    {{-- Manager: Final Approve memanggil fungsi JS khusus yang validasi PO dulu --}}
                    <button type="button" onclick="handleManagerApproveFromModal({{ $timesheet->id }}, '{{ url('/approval') }}', '{{ csrf_token() }}')" class="w-full sm:w-auto bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-green-700 shadow-sm transition">
                        <i class="fa fa-check-double mr-1"></i> Final Approve
                    </button>
                @else
                    <button type="button" onclick="handleDocAction({{ $timesheet->id }}, 'approve', '{{ url('/approval') }}', '{{ csrf_token() }}')" class="w-full sm:w-auto bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-green-700 shadow-sm transition">
                        <i class="fa fa-check mr-1"></i> Approve Laporan
                    </button>
                @endif
            @endif

            {{-- TOMBOL TUTUP (SELALU ADA) --}}
            <button type="button" onclick="$('#globalNotifModal').addClass('hidden'); $('#modalDetailTimesheet').addClass('hidden');" class="w-full sm:w-auto bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-gray-700 shadow-sm transition">
                Tutup
            </button>
        </div>

    </div>

</div>

{{-- MODAL Rincian Breakdown/Storing & Image Preview (TIDAK BERUBAH) --}}
<div id="modalViewRincianStoring" class="fixed inset-0 z-[100] hidden bg-black bg-opacity-50 flex items-center justify-center transition-opacity">
    <div class="bg-white rounded-xl shadow-2xl w-11/12 md:w-3/4 lg:w-1/2 max-h-[90vh] flex flex-col transform transition-all">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-xl">
            <h3 class="text-lg font-bold text-gray-800">
                <i class="fa fa-exclamation-triangle text-red-500 mr-2"></i> Rincian Kendala 
                <span id="storing_modal_nopol" class="text-blue-600 ml-1 italic"></span>
            </h3>
            <button type="button" onclick="$('#modalViewRincianStoring').addClass('hidden')" class="text-gray-400 hover:text-red-600 text-xl font-bold">&times;</button>
        </div>
        
        <div class="p-4 overflow-y-auto custom-scrollbar">
            <table class="w-full text-sm text-left border border-gray-200">
                <thead class="text-xs text-gray-600 bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="p-3 text-center w-1/5">Jam</th>
                        <th class="p-3 text-center w-1/6">Durasi</th>
                        <th class="p-3 w-1/3">Keterangan</th>
                        <th class="p-3 text-center">Bukti</th>
                    </tr>
                </thead>
                <tbody id="view_storing_tbody" class="divide-y divide-gray-100">
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100 flex justify-end bg-gray-50 rounded-b-xl">
            <button type="button" onclick="$('#modalViewRincianStoring').addClass('hidden')" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded shadow transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<div id="modalImagePreview" class="fixed inset-0 z-[110] hidden bg-black bg-opacity-80 flex items-center justify-center transition-opacity" onclick="$('#modalImagePreview').addClass('hidden')">
    <div class="relative max-w-3xl w-full mx-4 flex flex-col items-center">
        <button type="button" class="absolute -top-10 right-0 text-white hover:text-red-500 text-4xl font-bold drop-shadow-md" onclick="$('#modalImagePreview').addClass('hidden')">&times;</button>
        <img id="previewImageSrc" src="" class="max-h-[85vh] w-auto rounded-lg shadow-[0_0_20px_rgba(0,0,0,0.5)] border-2 border-gray-600 object-contain cursor-zoom-out">
        <p class="text-gray-300 text-sm mt-3 animate-pulse"><i class="fa fa-hand-pointer mr-1"></i> Klik dimana saja untuk menutup</p>
    </div>
</div>

<script>
    function openViewStoringModal(unitId, nopol) {
        $('#storing_modal_nopol').text('- Unit: ' + nopol);
        var templateHtml = $('#template-storing-' + unitId).html();
        
        if (templateHtml && templateHtml.trim() !== '') {
            $('#view_storing_tbody').html(templateHtml);
        } else {
            $('#view_storing_tbody').html('<tr><td colspan="5" class="text-center p-4 text-gray-500 italic">Data rincian breakdown tidak ditemukan atau belum tersimpan sempurna.</td></tr>');
        }
        
        $('#modalViewRincianStoring').removeClass('hidden');
    }

    function openImagePreview(imgUrl) {
        $('#previewImageSrc').attr('src', imgUrl);
        $('#modalImagePreview').removeClass('hidden');
    }

    function handleModalPOInput(inputEl) {
        var raw     = inputEl.value;
        var cleaned = raw.replace(/\s/g, '').toUpperCase();

        if (raw !== cleaned) {
            var curPos = inputEl.selectionStart - (raw.length - cleaned.length);
            inputEl.value = cleaned;
            if (inputEl.setSelectionRange) {
                inputEl.setSelectionRange(curPos, curPos);
            }
        }
    }

  
    function handleManagerApproveFromModal(tsId, approvalUrl, csrfToken) {
        // 1. Ambil & bersihkan PO (sekali lagi di sisi JS = defense in depth)
        var $input   = $('#modal_nomor_po_' + tsId);
        var nomorPO  = $input.val().replace(/\s/g, '').toUpperCase();

        // 2. Validasi wajib isi PO
        if (!nomorPO) {
            Swal.fire({
                icon: 'warning',
                title: 'Nomor PO Belum Diisi!',
                text: 'Harap isi Nomor Purchase Order sebelum melakukan Final Approval.',
                confirmButtonColor: '#2563eb'
            });
            $input.focus();
            return;
        }

        // 3. Konfirmasi SweetAlert sebelum kirim
        Swal.fire({
            title: 'Final Approve Dokumen?',
            html: 'Nomor PO: <strong class="font-mono text-blue-700 text-base">' + nomorPO + '</strong> akan disimpan.<br><small class="text-gray-500">Tindakan ini tidak dapat dibatalkan.</small>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            confirmButtonText: '<i class="fa fa-check-double mr-1"></i> Ya, Final Approve',
            cancelButtonText: 'Batal',
            showLoaderOnConfirm: true,
            allowOutsideClick: false,
            preConfirm: function() {
                // 4. Kirim AJAX ke backend
                return $.ajax({
                    url: approvalUrl + '/' + tsId,
                    type: 'POST',
                    data: {
                        _token:   csrfToken,
                        action:   'approve',
                        nomor_po: nomorPO
                    },
                    dataType: 'json'
                }).catch(function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message)
                              ? xhr.responseJSON.message
                              : 'Terjadi kesalahan sistem.';
                    Swal.showValidationMessage('Gagal: ' + msg);
                });
            }
        }).then(function(result) {
            if (result.isConfirmed && result.value && result.value.success) {
                // 5. Sukses → tampilkan notif & reload
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: result.value.message || 'Dokumen Final Disetujui.',
                    timer: 2500,
                    showConfirmButton: false
                }).then(function() {
                    location.reload();
                });
            }
        });
    }
</script>
