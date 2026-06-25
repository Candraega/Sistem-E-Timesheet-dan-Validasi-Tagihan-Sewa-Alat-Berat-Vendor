@props(['data', 'id' => 'tableData', 'role' => 'viewer'])

<div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 overflow-hidden">
    <div class="flex justify-between items-center mb-6 px-2">
        <h3 class="font-bold text-gray-800 text-lg">
            <i class="fa fa-list-alt mr-2 text-blue-600"></i>Data Timesheet
        </h3>
        <span class="text-[10px] bg-gray-100 text-gray-500 px-2 py-1 rounded border font-bold">
            Total: {{ count($data) }} Data
        </span>
    </div>

    <div class="overflow-x-auto w-full custom-scrollbar">
    <table id="{{ $id }}" class="w-full text-sm text-left stripe hover whitespace-nowrap" style="width:100%">
        <thead class="bg-blue-900 text-white">
            <tr>
                <th class="py-3 px-4 rounded-tl-lg">No. Dokumen</th>
                <th class="py-3 px-4">Waktu Kerja</th>

                @if ($role !== 'foreman')
                    <th class="py-3 px-4">Foreman</th>
                @endif

                <th class="py-3 px-4">Lokasi / Area</th>
                <th class="py-3 px-4 text-center">
                    {{ $role !== 'foreman' ? 'Durasi & Biaya' : 'Total Jam' }}
                </th>
                
                <th class="py-3 px-4 text-center">Status</th>
                <th class="py-3 px-4 text-center rounded-tr-lg">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-700">
            @foreach ($data as $ts)
                <tr class="border-b hover:bg-blue-50 transition">

                   {{-- 1. No Dokumen & Catatan --}}
<td class="py-3 px-4">
    <div class="font-bold text-blue-600">
        {{ $ts->timesheet_no }}
    </div>
    
    @if(!empty($ts->remarks)) 
        {{-- Wrapper dengan class 'group' untuk trigger hover --}}
        <div class="relative group mt-1 w-max">
            
            {{-- Teks & Icon (Pemicu) --}}
            <span class="text-[10px] text-gray-500 flex items-center cursor-help">
                <i class="fa fa-comment-dots text-gray-400 mr-1 group-hover:text-blue-500 transition-colors"></i> Ada Catatan
            </span>
            
            {{-- Box Tooltip Melayang (Muncul saat di-hover) --}}
            <div class="absolute bottom-full left-0 mb-2 w-48 p-2.5 bg-gray-800 text-white text-[11px] rounded shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 whitespace-normal break-words leading-relaxed">
                {{ $ts->remarks }}
                
                {{-- Segitiga Panah Bawah --}}
                <div class="absolute top-full left-4 border-4 border-transparent border-t-gray-800"></div>
            </div>
            
        </div>
    @endif
</td>

                    {{-- 2. Waktu Kerja (Tanggal & Shift Tumpuk) --}}
                    <td class="py-3 px-4">
                        <div class="font-bold text-gray-800">{{ date('d M Y', strtotime($ts->doc_date)) }}</div>
                        <div class="text-[10px] text-indigo-600 font-bold mt-1 uppercase bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded w-max">
                            {{ $ts->shift ?? 'Non Shift' }}
                        </div>
                    </td>

                    {{-- 3. Foreman --}}
                    @if ($role !== 'foreman')
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-[10px] font-bold text-gray-600">
                                    {{ substr(optional($ts->foreman)->name ?? '?', 0, 1) }}
                                </div>
                                <span>{{ optional($ts->foreman)->name ?? 'User Tidak Ditemukan' }}</span>
                            </div>
                        </td>
                    @endif

                    {{-- 4. LOKASI / AREA --}}
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                            <i class="fa fa-map-marker-alt text-gray-400"></i>
                            <span class="font-bold text-gray-800">{{ $ts->location ?? 'General Area' }}</span>
                        </div>
                    </td>

                    {{-- 5. DURASI & BIAYA (Menggunakan kolom DB bahasa Inggris) --}}
                    <td class="py-3 px-4 text-center">
                        @php
                            // Menggunakan total_hours sesuai update Controller
                            $jam_desimal = $ts->total_hours ?? 0; 
                            $jam = floor($jam_desimal);
                            $menit = round(($jam_desimal - $jam) * 60);
                        @endphp
                        
                      {{-- Tampilan Jam (Semua Role Bisa Lihat) --}}
                        <div class="font-bold text-gray-800 text-sm flex items-center justify-center gap-1">
                            <i class="fa fa-clock text-gray-400 text-xs"></i>
                            @if($jam > 0) <span>{{ $jam }}<span class="text-[10px] font-normal text-gray-500">j</span></span> @endif
                            @if($menit > 0) <span>{{ $menit }}<span class="text-[10px] font-normal text-gray-500">m</span></span> @endif
                            @if($jam == 0 && $menit == 0) <span>0<span class="text-[10px] font-normal text-gray-500">j</span></span> @endif
                        </div>
                        
                        {{-- Tampilan Est Biaya (KHUSUS SPV & MANAGER) --}}
                        @if ($role !== 'foreman')
                            <div class="text-[11px] font-bold text-green-700 mt-1 bg-green-50 border border-green-200 rounded px-2 inline-block">
                                Rp {{ number_format($ts->estimated_cost ?? 0, 0, ',', '.') }}
                            </div>
                        @endif
                    </td>

                    {{-- 6. Status --}}
                    <td class="py-3 px-4 text-center">
                        @if ($ts->status == 'approved')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[10px] font-bold uppercase border border-green-200 inline-flex items-center">
                                <i class="fa fa-check mr-1"></i> OK
                            </span>
                        @elseif($ts->status == 'rejected')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-[10px] font-bold uppercase border border-red-200 inline-flex items-center">
                                <i class="fa fa-times mr-1"></i> NO
                            </span>
                        @elseif($ts->status == 'pending_manager')
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-[10px] font-bold uppercase border border-blue-200 inline-flex items-center">
                                <i class="fa fa-user-tie mr-1"></i> MGR
                            </span>
                        @else
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-[10px] font-bold uppercase border border-yellow-200 inline-flex items-center">
                                <i class="fa fa-clock mr-1"></i> SPV
                            </span>
                        @endif
                    </td>

                    {{-- 7. Aksi --}}
                    <td class="py-3 px-4 text-center">
                        <div class="flex justify-center gap-1">

                            {{-- Tombol Edit --}}
                            @if (!in_array($ts->status, ['pending_manager', 'approved']) && auth()->id() == $ts->foreman_id)
                                <a href="{{ route('timesheet.edit', $ts->id) }}"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-yellow-50 text-yellow-600 hover:bg-yellow-100 hover:text-yellow-700 transition"
                                    title="Edit Timesheet">
                                    <i class="fa fa-edit"></i>
                                </a>
                            @endif

                            {{-- Cek Hak Akses Approval --}}
                            @php
                                $canApprove = ($role == 'manager' && $ts->status == 'pending_manager') || ($role == 'spv' && $ts->status == 'pending_spv');
                            @endphp

                            {{-- Tombol Detail --}}
                            <button class="btn-detail inline-flex items-center justify-center w-8 h-8 rounded-md bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-700 transition" 
                                    data-id="{{ $ts->id }}" 
                                    data-no="{{ $ts->timesheet_no }}"
                                    data-approve="{{ $canApprove ? 'yes' : 'no' }}" 
                                    title="Lihat Detail">
                                <i class="fa fa-eye"></i>
                            </button>

                            {{-- Tombol Delete --}}
                            @if (!in_array($ts->status, ['pending_manager', 'approved']) && auth()->id() == $ts->foreman_id)
                                <button class="btn-delete inline-flex items-center justify-center w-8 h-8 rounded-md bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 transition"
                                        data-id="{{ $ts->id }}" title="Hapus Timesheet">
                                    <i class="fa fa-trash-alt"></i>
                                </button>
                            @endif

                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
