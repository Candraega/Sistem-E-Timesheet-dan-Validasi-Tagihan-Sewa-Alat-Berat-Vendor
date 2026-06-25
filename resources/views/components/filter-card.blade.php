@props([
    'role' => 'general',
    'action' => url()->current(),
    'purchaseOrders' => collect(),
    'selectedPurchaseOrderId' => null,
])

@php
    // Cek filter aktif
    $isActive = request()->anyFilled(['start_date', 'end_date', 'status', 'month', 'year', 'shift', 'period_type', 'foreman_id', 'category', 'po_number', 'purchase_order_id']);
    $isAtasan = ($role == 'manager' || $role == 'spv');
    $defaultStatus = $role == 'spv' ? 'pending_spv' : ($role == 'manager' ? 'pending_manager' : null);
    
    // Tarik list Foreman khusus untuk atasan
    $list_foreman = [];
    if($isAtasan) {
        $list_foreman = \App\Models\User::where('role', 'foreman')->orderBy('name', 'asc')->get();
    }

    // 🌟 TAMBAHAN: Tarik list Kategori unik dari Master Alat Berat
    $list_kategori = \App\Models\HeavyEquipment::select('category')->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
@endphp

{{-- COMPACT HORIZONTAL TOOLBAR FILTER --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6 p-3 flex flex-col xl:flex-row gap-4 items-center justify-between relative z-20">
    
    {{-- KIRI: FORM FILTER INLINE --}}
    <form id="filterForm" action="{{ $action }}" method="GET" class="flex flex-wrap items-center gap-2 w-full xl:w-auto">
        
        {{-- Ikon Filter --}}
        <div class="text-blue-600 bg-blue-50 w-8 h-8 rounded flex items-center justify-center mr-1">
            <i class="fa fa-filter text-sm"></i>
        </div>

        {{-- 1. Tipe Periode --}}
        <select name="period_type" id="f_type" onchange="toggleFilterPeriode(this.value)" class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 hover:bg-white transition cursor-pointer">
            <option value="month" {{ request('period_type', 'month') == 'month' ? 'selected' : '' }}>Bulanan</option>
            <option value="year" {{ request('period_type') == 'year' ? 'selected' : '' }}>Tahunan</option>
            <option value="range" {{ request('period_type') == 'range' ? 'selected' : '' }}>Tanggal</option>
        </select>

        {{-- 2. Area Dinamis: Bulan & Tahun --}}
        <div id="area_month" class="flex gap-1 hidden">
            <select name="month" class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-white">
                @foreach(range(1, 12) as $m)
                    <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ request('month', date('m')) == $m ? 'selected' : '' }}>
                        {{ date('M', mktime(0, 0, 0, $m, 10)) }}
                    </option>
                @endforeach
            </select>
            <select name="year" class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-white w-20">
                @foreach(range(date('Y'), date('Y')-2) as $y)
                    <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        {{-- Area Dinamis: Tahun Saja --}}
        <div id="area_year" class="hidden">
            <select id="f_year_only" name="year" class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-white w-20">
                @foreach(range(date('Y'), date('Y')-2) as $y)
                    <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        {{-- Area Dinamis: Range Tanggal --}}
        <div id="area_range" class="flex items-center gap-1 hidden">
            <input type="date" name="start_date" class="rounded text-xs border-gray-300 py-1.5 px-2 focus:ring-blue-500 focus:border-blue-500 bg-white w-28" value="{{ request('start_date') }}">
            <span class="text-gray-400 text-xs">-</span>
            <input type="date" name="end_date" class="rounded text-xs border-gray-300 py-1.5 px-2 focus:ring-blue-500 focus:border-blue-500 bg-white w-28" value="{{ request('end_date') }}">
        </div>

        <span class="text-gray-300 mx-1 hidden sm:inline-block">|</span>

        {{-- 3. Filter Foreman & Vendor (Khusus Internal KPI) --}}
        @if($isAtasan)
            <select name="foreman_id" class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-white max-w-[150px] truncate">
                <option value="all">Semua Foreman</option>
                @foreach($list_foreman as $f)
                    <option value="{{ $f->id }}" {{ request('foreman_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                @endforeach
            </select>
            
            @if($role == 'manager')
                <select name="vendor_id" class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-white max-w-[150px] truncate">
                    <option value="all">Semua Vendor</option>
                    @foreach(\App\Models\Vendor::orderBy('name')->get() as $v)
                        <option value="{{ $v->id }}" {{ request('vendor_id') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                    @endforeach
                </select>
            @endif
        @endif

        {{-- 4. 🌟 FILTER KATEGORI ALAT BERAT (Tampil Buat Semua Kecuali Foreman) 🌟 --}}
        @if($role != 'foreman')
            <select name="category" class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-white max-w-[130px] truncate">
                <option value="all">Semua Kategori</option>
                @foreach($list_kategori as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        @endif

        {{-- 5. Shift (Sembunyikan buat Vendor biar ga sumpek) --}}
        @if($role != 'vendor')
            <select name="shift" class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-white max-w-[100px]">
                <option value="">Semua Shift</option>
                <option value="Non Shift" {{ request('shift') == 'Non Shift' ? 'selected' : '' }}>Non Shift</option>
                <option value="Shift 1" {{ request('shift') == 'Shift 1' ? 'selected' : '' }}>Shift 1</option>
                <option value="Shift 2" {{ request('shift') == 'Shift 2' ? 'selected' : '' }}>Shift 2</option>
                <option value="Shift 3" {{ request('shift') == 'Shift 3' ? 'selected' : '' }}>Shift 3</option>
            </select>
        @endif

        @if($role == 'manager')
            <select
                name="purchase_order_id"
                onchange="this.form.submit()"
                class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-white max-w-[180px] truncate"
            >
                <option value="all">Semua Nomor PO</option>
                @foreach($purchaseOrders as $po)
                    <option value="{{ $po->id }}" {{ (string) request('purchase_order_id', $selectedPurchaseOrderId) === (string) $po->id ? 'selected' : '' }}>
                        {{ $po->nomor_po }}
                    </option>
                @endforeach
            </select>
        @endif

        @if($role == 'vendor')
            <input
                type="text"
                name="po_number"
                value="{{ request('po_number') }}"
                placeholder="Cari Nomor PO"
                class="rounded text-xs border-gray-300 py-1.5 px-2 focus:ring-blue-500 focus:border-blue-500 bg-white w-36"
            >
        @endif

        {{-- 6. Status (Disesuaikan Per Role) --}}
        <select name="status" class="rounded text-xs border-gray-300 py-1.5 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 bg-white max-w-[130px] truncate">
            <option value="all">Semua Status</option>
            @if($role == 'foreman')
                <option value="my_input" {{ request('status', 'my_input') == 'my_input' ? 'selected' : '' }}>Inputan Saya</option>
            @endif
            @if($role == 'spv')
                <option value="pending_spv" {{ request('status', $defaultStatus) == 'pending_spv' ? 'selected' : '' }}>Perlu Dicek</option>
            @endif
            @if($role == 'manager')
                <option value="pending_manager" {{ request('status', $defaultStatus) == 'pending_manager' ? 'selected' : '' }}>Siap Approve</option>
            @endif
            @if($role == 'vendor')
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
            @endif
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Final (Approved)</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
        </select>

        {{-- 7. Tombol Aksi --}}
        <div class="flex gap-1 ml-1">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white rounded px-3 py-1.5 transition shadow-sm" title="Terapkan Filter">
                <i class="fa fa-search text-xs"></i>
            </button>
            <a href="{{ $action }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 rounded px-3 py-1.5 transition shadow-sm" title="Reset Filter">
                <i class="fa fa-sync-alt text-xs"></i>
            </a>
        </div>
    </form>

    {{-- KANAN: DROPDOWN CETAK LAPORAN --}}
    @if($isAtasan || $role == 'vendor') 
        <div class="relative w-full xl:w-auto mt-2 xl:mt-0">
            <button id="printDropdownBtn" class="w-full xl:w-auto bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-xs font-bold transition flex items-center justify-center shadow-sm gap-2">
                <i class="fa fa-print"></i> 
                <span>Cetak Laporan</span>
                <i class="fa fa-caret-down ml-1"></i>
            </button>

            {{-- MENU DROPDOWN --}}
            <div id="printMenu" class="hidden absolute right-0 mt-2 w-72 bg-white border border-gray-100 rounded-lg shadow-xl z-50 origin-top-right">
                
                {{-- SECTION PDF --}}
                <div class="py-2">
                    <div class="px-4 py-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">Format PDF</div>
                    <a href="javascript:void(0);" onclick="cetakData('print', 'operasional')" class="flex items-center px-4 py-2 hover:bg-gray-50 transition group">
                        <i class="fa fa-file-pdf text-red-400 group-hover:text-red-600 text-lg mr-3 w-5 text-center"></i>
                        <div>
                            <span class="block text-sm font-bold text-gray-700 group-hover:text-gray-900">Rekap Operasional</span>
                        </div>
                    </a>
                    <a href="javascript:void(0);" onclick="cetakData('print', 'financial')" class="flex items-center px-4 py-2 hover:bg-gray-50 transition group">
                        <i class="fa fa-file-pdf text-red-400 group-hover:text-red-600 text-lg mr-3 w-5 text-center"></i>
                        <div>
                            <span class="block text-sm font-bold text-gray-700 group-hover:text-gray-900">Rekap Keuangan (Tagihan)</span>
                        </div>
                    </a>
                </div>

                <div class="border-t border-gray-100"></div>

                {{-- SECTION EXCEL --}}
                <div class="py-2">
                    <div class="px-4 py-1 text-[10px] font-bold text-green-600 uppercase tracking-wider">Format Excel</div>
                    <a href="javascript:void(0);" onclick="cetakData('excel', 'operasional')" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition">
                        <i class="fa fa-file-excel text-green-500 mr-3 w-5 text-center"></i> Rekap Operasional
                    </a>
                    <a href="javascript:void(0);" onclick="cetakData('excel', 'financial')" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition">
                        <i class="fa fa-file-excel text-green-500 mr-3 w-5 text-center"></i> Rekap Keuangan
                    </a>
                </div>
                
                {{-- GEMBOK KHUSUS ATASAN BUAT MONITORING FOREMAN --}}
                @if($isAtasan)
                <div class="border-t border-gray-100"></div>
                @endif

            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const fTypeSelect = document.getElementById('f_type');
        if (fTypeSelect) {
            toggleFilterPeriode(fTypeSelect.value);
        }

        const printBtn = document.getElementById('printDropdownBtn');
        const printMenu = document.getElementById('printMenu');

        if(printBtn && printMenu) {
            printBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                printMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!printBtn.contains(e.target) && !printMenu.contains(e.target)) {
                    printMenu.classList.add('hidden');
                }
            });
        }
    });

    function toggleFilterPeriode(type) {
        const areas = ['area_month', 'area_year', 'area_range'];
        areas.forEach(id => {
            let el = document.getElementById(id);
            if(el) {
                el.classList.add('hidden');
                el.querySelectorAll('select, input').forEach(input => input.disabled = true);
            }
        });

        let activeEl = document.getElementById('area_' + type);
        if(activeEl) {
            activeEl.classList.remove('hidden');
            activeEl.querySelectorAll('select, input').forEach(input => input.disabled = false);
        }
    }

    function cetakData(tipe, mode) {
        const formData = new FormData(document.getElementById('filterForm'));
        const params = new URLSearchParams(formData).toString();
        const url = `{{ url('/report/print') }}?tipe=${tipe}&mode=${mode}&${params}`;
        
        Swal.fire({
            title: 'Memproses Dokumen',
            html: `Mempersiapkan Laporan <b>${mode.toUpperCase()}</b><br>Format: ${tipe.toUpperCase()}`,
            icon: 'info',
            timer: 1500,
            timerProgressBar: true,
            showConfirmButton: false,
            didClose: () => {
                window.open(url, '_blank');
            }
        });
    }

</script>

