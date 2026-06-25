@extends('layouts.app')

@section('title', 'Edit Timesheet')
@section('header_title', 'Edit Laporan Harian')

@section('content')

{{-- CDN LIBRARIES (GAK PERLU JQUERY LAGI DI SINI BIAR NGGAK AMNESIA) --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    .select2-container .select2-selection--single {
        height: 34px !important; 
        min-height: 34px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 0.375rem !important; 
        display: flex !important;
        align-items: center !important;
        background-color: #fff !important;
        padding: 0 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #374151 !important;
        font-size: 0.875rem !important; 
        font-weight: 600 !important;
        line-height: 34px !important;
        padding-left: 0.75rem !important;
        padding-right: 20px !important;
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 32px !important;
        position: absolute !important;
        top: 1px !important;
        right: 1px !important;
        width: 20px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #9ca3af transparent transparent transparent !important;
        border-width: 5px 4px 0 4px !important;
        margin-top: 0 !important;
    }
    .select2-results__option {
        font-size: 0.875rem !important; 
        padding: 8px 12px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #9ca3af !important;
    }
    .select2-container,
    .select2-dropdown {
        z-index: 1 !important;
    }
    /* Custom Scrollbar untuk Modal Storing */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<div class="max-w-7xl mx-auto">
    
{{-- 3. HEADER HALAMAN --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <div class="flex items-center gap-3">
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Edit Timesheet</h2>
                
                <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2 py-1 rounded border border-gray-200" title="{{ $cost_nm_found ?? '' }}">
                    <i class="fa fa-building mr-1"></i> {{ $cost_no_found ?? 'Area Proyek' }}
                </span>
            </div>
            <p class="text-sm text-gray-500 mt-1">Mengubah data untuk Laporan No: <span class="font-bold text-blue-600">{{ $timesheet->timesheet_no }}</span></p>
        </div>
        <a href="{{ route('dashboard.foreman') }}" class="text-gray-500 hover:text-blue-600 font-bold text-sm transition flex items-center">
            <i class="fa fa-arrow-left mr-2"></i> Batal & Kembali
        </a>
    </div>

    {{-- 4. LOADING OVERLAY --}}
    <div id="loading_overlay" class="text-center py-20 bg-white rounded-xl shadow-sm border border-gray-100">
        <i class="fa fa-circle-notch fa-spin text-5xl text-blue-600 mb-4"></i>
        <h3 class="text-lg font-bold text-gray-700">Menyiapkan Formulir...</h3>
        <p class="text-gray-400 text-sm animate-pulse">Memuat data master kendaraan & lokasi</p>
    </div>


    {{-- 5. FORM WRAPPER --}}
    <div id="form_wrapper" style="display:none;">
        <form id="formTimesheet" action="{{ route('timesheet.update', $timesheet->id) }}" method="POST">
    @csrf
    {{-- @method('PUT') --}}
            <input type="hidden" name="storing_json" id="storing_json" value="">
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">
<div id="location-status" class="mb-4 inline-flex items-center w-fit text-[11px] bg-gray-50 py-1 px-3 rounded-full border border-gray-200 shadow-sm transition-all duration-300">
    <span class="text-gray-500 font-semibold"><i class="fa fa-spinner fa-spin mr-1"></i> Menunggu sinyal GPS...</span>
</div>
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                
                {{-- BAGIAN KIRI: SIDEBAR INFO --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="sticky top-6 space-y-4">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                            <h3 class="font-bold text-gray-800 border-b pb-3 mb-4 flex items-center text-sm">
                                <i class="fa fa-info-circle mr-2 text-blue-500"></i> Informasi Header
                            </h3>

                            @if($is_proxy_input ?? false)
                                <div class="mb-3">
                                    <label class="block text-[10px] font-bold text-red-600 uppercase mb-1">Pilih Foreman <span class="text-red-500">*</span></label>
                                    <select class="select2-foreman w-full text-xs" name="foreman_id" id="pilih_foreman" required>
                                        <option value="">-- Cari Nama --</option>
                                        @foreach($list_foreman as $f)
                                            <option value="{{ $f->id }}" {{ $timesheet->foreman_id == $f->id ? 'selected' : '' }}>{{ $f->name }} ({{ $f->email }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <hr class="my-3 border-gray-100">
                            @endif

                            <div class="mb-3">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Tanggal Dokumen <span class="text-red-500">*</span></label>
                                <input type="date" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border font-bold text-gray-700 text-sm" 
                                    name="doc_date" value="{{ $timesheet->doc_date }}" readonly>
                            </div>

                            <div class="mb-3 relative">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Lokasi Kerja  <span class="text-red-500">*</span></label>
                               
                                <input type="text" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border text-sm" 
                                    name="lokasi" id="input_lokasi" value="{{ $timesheet->location }}" placeholder="Ketik Area..." required autocomplete="off">
                                <ul id="suggestion_lokasi" class="absolute z-50 bg-white border border-gray-200 w-full mt-1 rounded-lg shadow-lg hidden max-h-48 overflow-y-auto"></ul>
                            </div>

                            <div class="mb-3">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Shift Operasional <span class="text-red-500">*</span></label>
                                <select class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border text-sm" id="pilih_shift" name="shift" required>
                                    <option value="">-- Pilih Shift --</option>
                                    <option value="Non Shift" {{ $timesheet->shift == 'Non Shift' ? 'selected' : '' }}>Non Shift (09:00-17:00)</option>
                                    <option value="Shift 1" {{ $timesheet->shift == 'Shift 1' ? 'selected' : '' }}>Shift 1 (00:00-08:00)</option>
                                    <option value="Shift 2" {{ $timesheet->shift == 'Shift 2' ? 'selected' : '' }}>Shift 2 (08:00-16:00)</option>
                                    <option value="Shift 3" {{ $timesheet->shift == 'Shift 3' ? 'selected' : '' }}>Shift 3 (16:00-00:00)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Catatan (Opsional)</label>
                               
                                <textarea class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border text-sm" 
                                    name="remarks_header" placeholder="Contoh: Hujan deras..." rows="2">{{ $timesheet->remarks }}</textarea>
                            </div>

<div class="border-t border-gray-100 pt-4 mt-2">
        <button type="submit" id="btnSimpan" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-2.5 px-4 rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition mb-2 flex items-center justify-center text-sm">
            <i class="fa fa-save mr-2"></i> UPDATE LAPORAN
        </button>
        <a href="{{ route('dashboard.foreman') }}" class="block w-full text-center text-gray-500 hover:text-red-500 font-bold py-2 rounded-lg transition text-xs">
            Batal
        </a>
    </div>
                        </div>
                    </div>
                </div>

                {{-- BAGIAN KANAN: INPUT ALAT --}}
                <div class="lg:col-span-3">
                    <div id="container_categories" class="space-y-6">
                        <div id="empty_state" hidden>
                            
                        </div>
                    </div>

                    {{-- TOMBOL TAMBAH KATEGORI --}}
                    <div class="relative text-center mt-8 mb-12 dropdown-wrapper" style="z-index: 40;">
                        <button type="button" class="bg-white border-2 border-blue-100 text-blue-600 font-bold py-3 px-8 rounded-full shadow-sm hover:shadow-md hover:border-blue-300 hover:bg-blue-50 transition transform hover:-translate-y-0.5 w-full max-w-sm mx-auto flex items-center justify-center gap-2" 
                            onclick="$('#dropdown_list_container').fadeToggle()">
                            <i class="fa fa-plus-circle text-xl"></i> Tambah Kategori Alat
                        </button>
                        
                        <div id="dropdown_list_container" class="hidden absolute left-1/2 transform -translate-x-1/2 bottom-full mb-2 w-72 bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden z-50 max-h-80 overflow-y-auto">
                            {{-- LIST KATEGORI DIINJECT JS --}}
                        </div>
                    </div>
                    <div class="h-20"></div>
                </div>
            </div>
        </form> 
    </div>
</div>

{{-- 6. MODAL STORING --}}
<div id="modalStoring" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-200">
                <div class="bg-red-600 px-4 py-3 sm:px-6 flex justify-between items-center shadow-md">
                    <h3 class="text-base font-bold leading-6 text-white flex items-center">
                        <i class="fa fa-wrench mr-2"></i> Input Storing / Breakdown
                    </h3>
                    <button type="button" class="text-red-100 hover:text-white transition" onclick="closeStoringModal()">
                        <i class="fa fa-times text-xl"></i>
                    </button>
                </div>
                <div class="bg-gray-50 px-4 py-4 sm:p-6">
                    <input type="hidden" id="storing_current_row_id">
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-3 mb-4 rounded shadow-sm">
                        <p class="text-xs text-yellow-700 font-bold">Waktu storing akan otomatis mengurangi total jam kerja unit ini.</p>
                    </div>
                    <div id="storing_list_container" class="space-y-3 mb-4 max-h-60 overflow-y-auto custom-scrollbar px-1"></div>
                    <button type="button" class="w-full border-2 border-dashed border-red-300 text-red-500 font-bold py-3 rounded-xl hover:bg-red-50 transition" onclick="addStoringItem()">
                        <i class="fa fa-plus-circle mr-2"></i> Tambah Masalah Lain
                    </button>
                </div>
                <div class="bg-white px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100 items-center">
                    <button type="button" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white shadow-lg hover:bg-red-700 sm:ml-3 sm:w-auto" onclick="saveStoringToRow()">Simpan</button>
                    <button type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" onclick="closeStoringModal()">Batal</button>
                    <div class="mr-auto mt-3 sm:mt-0"><span class="text-xs font-bold text-gray-400 mr-2">Total Potongan:</span><span class="text-sm font-bold text-red-600" id="storing_total_display">0 Jam</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- MODAL PETA GEOFENCING --}}
<div id="geofenceModal" class="fixed inset-0 z-[110] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-gray-200">
                <div class="bg-red-600 px-4 py-3 sm:px-6 flex justify-between items-center shadow-md">
                    <h3 class="text-lg font-bold leading-6 text-white flex items-center">
                        <i class="fa fa-map-marker-alt mr-2"></i> Di Luar Area Proyek!
                    </h3>
                    <button type="button" class="text-red-100 hover:text-white transition" onclick="$('#geofenceModal').addClass('hidden')">
                        <i class="fa fa-times text-xl"></i>
                    </button>
                </div>
                <div class="bg-gray-50 px-4 py-4 sm:p-6">
                    <div class="bg-red-50 border-l-4 border-red-500 p-3 mb-4 rounded shadow-sm">
                        <p id="geofence-msg" class="text-sm text-red-700 font-bold text-center"></p>
                    </div>
                    <div id="map" class="w-full rounded-xl border border-gray-300 shadow-inner" style="height: 400px; z-index: 1;"></div>
                </div>
                <div class="bg-white px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                    <button type="button" class="mt-3 inline-flex w-full justify-center rounded-lg bg-gray-800 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-gray-900 sm:mt-0 sm:w-auto" onclick="$('#geofenceModal').addClass('hidden')">Tutup Peta</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // --- 0. GEOFENCING FRONTEND ---
    const PUSAT_LAT = -7.955939; 
    const PUSAT_LNG =  112.616239;
    const RADIUS_MAKSIMAL = 2000;
    const WAKTU_CACHE_MS = 5 * 60 * 1000; 
    
    function hitungJarakMeters(lat1, lon1, lat2, lon2) {
        var R = 6371e3; 
        var φ1 = lat1 * Math.PI/180;
        var φ2 = lat2 * Math.PI/180;
        var Δφ = (lat2-lat1) * Math.PI/180;
        var Δλ = (lon2-lon1) * Math.PI/180;
        var a = Math.sin(Δφ/2) * Math.sin(Δφ/2) + Math.cos(φ1) * Math.cos(φ2) * Math.sin(Δλ/2) * Math.sin(Δλ/2);
        return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a))); 
    }

    function jalankanGeofence() {
        let locStatus = document.getElementById('location-status');
        let btnSimpan = document.getElementById('btnSimpan');
        let latInput = document.getElementById('latitude');
        let lngInput = document.getElementById('longitude');

        let cachedTime = localStorage.getItem('geofence_time');
        let cachedLat = localStorage.getItem('geofence_lat');
        let cachedLng = localStorage.getItem('geofence_lng');

        if (cachedTime && cachedLat && cachedLng) {
            let umurCache = Date.now() - parseInt(cachedTime);
            if (umurCache < WAKTU_CACHE_MS) {
                let jarak = hitungJarakMeters(PUSAT_LAT, PUSAT_LNG, parseFloat(cachedLat), parseFloat(cachedLng));
                if(latInput) latInput.value = cachedLat;
                if(lngInput) lngInput.value = cachedLng;
                if(locStatus) locStatus.innerHTML = `<span class="text-green-600 font-semibold"><i class="fa fa-check-circle mr-1"></i> Area Proyek (${Math.round(jarak)}m) - Tersimpan</span>`;
                if(btnSimpan) { btnSimpan.disabled = false; btnSimpan.classList.remove('opacity-50', 'cursor-not-allowed'); }
                return; 
            }
        }

        if (navigator.geolocation) {
            Swal.fire({
                title: 'Mencari Lokasi GPS...',
                html: 'Memeriksa akurasi lokasi. Mohon tunggu...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            function tembakGPS(percobaan) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    let user_lat = position.coords.latitude;
                    let user_lng = position.coords.longitude;
                    let akurasi = position.coords.accuracy;
                    let jarak = hitungJarakMeters(PUSAT_LAT, PUSAT_LNG, user_lat, user_lng);

                    if (jarak > RADIUS_MAKSIMAL || akurasi > 2000) {
                        if (percobaan < 3) {
                            console.log(`Percobaan ${percobaan} gagal. Mencoba ulang otomatis...`);
                            setTimeout(() => { tembakGPS(percobaan + 1); }, 2500); 
                            return; 
                        }

                        Swal.fire({ 
                            icon: 'error', 
                            title: 'Di Luar Area / Sinyal Lemah', 
                            html: `Jarak: <b>${Math.round(jarak)}m</b> (Max: ${RADIUS_MAKSIMAL}m)<br>Akurasi Sinyal: ±${Math.round(akurasi)}m`, 
                            confirmButtonText: '<i class="fa fa-sync"></i> Deteksi Ulang',
                            showCancelButton: true,
                            cancelButtonText: 'Batal',
                            allowOutsideClick: false
                        }).then((result) => {
                            if(result.isConfirmed) tembakGPS(1); 
                        });

                        if(latInput) latInput.value = user_lat;
                        if(lngInput) lngInput.value = user_lng;
                        if(locStatus) locStatus.innerHTML = `<span class="text-red-600 font-bold"><i class="fa fa-ban"></i> Di luar area (${Math.round(jarak)}m)</span>`;
                        if(btnSimpan) { btnSimpan.disabled = true; btnSimpan.classList.add('opacity-50', 'cursor-not-allowed'); }
                        $('.dropdown-wrapper').hide(); 

                    } else {
                        if(latInput) latInput.value = user_lat;
                        if(lngInput) lngInput.value = user_lng;

                        localStorage.setItem('geofence_lat', user_lat);
                        localStorage.setItem('geofence_lng', user_lng);
                        localStorage.setItem('geofence_time', Date.now());

                        Swal.fire({ icon: 'success', title: 'Lokasi Valid!', text: 'Anda berada di area proyek.', timer: 1500, showConfirmButton: false });
                        if(locStatus) locStatus.innerHTML = `<span class="text-green-600 font-semibold"><i class="fa fa-check-circle mr-1"></i> Area Proyek (${Math.round(jarak)}m)</span>`;                    
                        if(btnSimpan) { btnSimpan.disabled = false; btnSimpan.classList.remove('opacity-50', 'cursor-not-allowed'); }
                    }
                }, function(error) {
                    if (percobaan < 3) {
                        setTimeout(() => { tembakGPS(percobaan + 1); }, 2500);
                        return;
                    }
                    Swal.fire({ icon: 'error', title: 'Akses GPS Gagal', text: 'Sistem tidak bisa membaca lokasi Anda.', confirmButtonText: '<i class="fa fa-sync"></i> Coba Deteksi Ulang', showCancelButton: true }).then((r) => { if(r.isConfirmed) tembakGPS(1); });
                    if(locStatus) locStatus.innerHTML = `<span class="text-red-500 font-semibold"><i class="fa fa-ban mr-1"></i> GPS Gagal</span>`;        
                }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }); 
            }

            tembakGPS(1);

        } else {
            Swal.fire('Error', 'Browser tidak mendukung GPS.', 'error');
        }
    }

    // --- 1. DATA & VARIABEL GLOBAL ---
    var db_kendaraan = {!! $json_master_kendaraan !!};
    var db_operator = {!! $json_master_operator !!}; 
    var dataListLokasi = {!! $json_lokasi !!};
    var db_bookings = {!! $json_existing_bookings ?? '[]' !!}; 
    var currentUserID = "{{ $persno ?? '' }}";
    var catIndex = 0;
    var rowGlobalIndex = 0;
    var storingDataMap = {}; 

    // --- 2. HELPER FUNCTIONS ---
    function timeToMinutes(timeStr) {
        if (!timeStr) return 0;
        var parts = timeStr.split(':');
        return (parseInt(parts[0]) * 60) + parseInt(parts[1]);
    }

    function decimalToReadable(decimal) {
        if (!decimal || decimal <= 0) return "0 Jam";
        var hours = Math.floor(decimal);
        var minutes = Math.round((decimal - hours) * 60);
        if (minutes === 60) { hours++; minutes = 0; }
        if (hours === 0) return minutes + "m";
        if (minutes === 0) return hours + " Jam";
        return hours + "j " + (minutes < 10 ? "0" + minutes : minutes) + "m";
    }

    // --- 3. FUNGSI HITUNG JAM ---
    window.calculateRowDuration = function (row) {
        if (!(row instanceof jQuery)) { row = $(row); }
        var startStr = row.find('.input-time-start').val();
        var endStr = row.find('.input-time-end').val();
        var restHours = parseFloat(row.find('.input-rest').val()) || 0; 
        var uid = row.data('uid');
        
        var storingHours = 0;
        if (storingDataMap[uid]) { 
            storingDataMap[uid].forEach(item => { storingHours += parseFloat(item.durasi); }); 
        }

        if (startStr && endStr) {
            var startMin = timeToMinutes(startStr);
            var endMin = timeToMinutes(endStr);
            if (endMin < startMin) { endMin += 1440; }

            var totalWorkMinutes = endMin - startMin;
            var restMinutes = restHours * 60;
            var storingMinutes = storingHours * 60;

            var netMinutes = totalWorkMinutes - restMinutes - storingMinutes;
            if (netMinutes < 0) netMinutes = 0;

            var netHoursDecimal = netMinutes / 60;
            row.find('.input-total').val(decimalToReadable(netHoursDecimal));
            
            if(storingHours > 0) {
                row.find('.btn-storing').removeClass('text-gray-400').addClass('text-red-600 animate-pulse');
            } else {
                row.find('.btn-storing').addClass('text-gray-400').removeClass('text-red-600 animate-pulse');
            }
        }
    };

    // --- 4. MAIN SCRIPT ---
    $(document).ready(function () {
        jalankanGeofence();

        $(document).on('change keyup', '.input-time-start, .input-time-end, .input-rest', function () { 
            var $row = $(this).closest('tr');
            calculateRowDuration($row); 
            if(typeof checkOverlapRealtime === 'function') checkOverlapRealtime($row);
        });

        if ($('.select2-foreman').length > 0) {
            $('.select2-foreman').select2({ placeholder: "Pilih Foreman...", allowClear: true, width: '100%' });
        }

        $('#input_lokasi').on('keyup focus', function () {
            const input = $(this).val().toLowerCase();
            let filtered = input === "" ? dataListLokasi.slice(0, 5) : dataListLokasi.filter(item => item.toLowerCase().includes(input));
            let suggestions = '';
            if (filtered.length > 0) {
                filtered.forEach(item => { suggestions += `<li class="suggestion-item px-4 py-2 hover:bg-blue-50 cursor-pointer text-sm text-gray-700 border-b border-gray-100 last:border-none transition"><i class="fa fa-map-marker-alt mr-2 text-gray-400"></i>${item}</li>`; });
                $('#suggestion_lokasi').html(suggestions).removeClass('hidden');
            } else { $('#suggestion_lokasi').addClass('hidden'); }
        });
        $(document).on('click', '.suggestion-item', function () { $('#input_lokasi').val($(this).text()); $('#suggestion_lokasi').addClass('hidden'); });
        $(document).on('click', function (e) { if (!$(e.target).closest('#input_lokasi, #suggestion_lokasi').length) { $('#suggestion_lokasi').addClass('hidden'); } });

        function renderDropdownMenu() {
            var list_kat = []; 
            var htmlDrop = '<div class="bg-gray-50 px-4 py-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider border-b">Pilih Group Alat</div>';
            
            if (db_kendaraan.length === 0) { 
                htmlDrop += '<a class="block px-4 py-3 text-sm text-gray-400 italic" href="#">(Data Master Kosong)</a>'; 
            } else {
                $.each(db_kendaraan, function (i, item) { 
                    if (!list_kat.includes(item.kategori) && item.kategori !== 'Lainnya') list_kat.push(item.kategori); 
                });
                list_kat.sort();
                list_kat.forEach(function (katName) {
                    htmlDrop += `<a class="block px-4 py-3 text-sm font-bold text-gray-700 hover:bg-blue-50 hover:text-blue-700 cursor-pointer border-b border-gray-100 last:border-0 transition btn-add-category flex items-center" data-cat="${katName}">
                        <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3 text-xs"><i class="fa fa-truck"></i></div>
                        ${katName}
                    </a>`;
                });
            }
            $('#dropdown_list_container').html(htmlDrop);
        }

        function checkEmpty() { 
            if ($('#container_categories .category-card').length > 0) $('#empty_state').slideUp(); 
            else $('#empty_state').slideDown(); 
        }

        $(document).on('click', '.btn-add-category', function () {
            var categoryName = $(this).data('cat');
            catIndex++; 
            var cid = catIndex;
            $('#dropdown_list_container').fadeOut(); 

            var html = `
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden category-card mb-4" id="card_cat_${cid}" style="display:none;">
                <div class="bg-gradient-to-r from-gray-50 to-white px-4 py-2 border-b border-gray-200 flex justify-between items-center">
                    <span class="font-bold text-gray-800 flex items-center text-sm uppercase tracking-wide">
                        <i class="fa fa-layer-group text-blue-500 mr-2"></i> ${categoryName}
                    </span>
                    <button type="button" class="text-gray-300 hover:text-red-500 transition btn-remove-card p-1"><i class="fa fa-times text-lg"></i></button>
                </div>
                <div class="p-0 overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-500 font-bold uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-2 py-3 w-40">Unit / Nopol</th>
                                <th class="px-2 py-3 w-40">Operator</th>
                                <th class="px-1 py-3 w-20 text-center">Mulai</th>
                                <th class="px-1 py-3 w-20 text-center">Selesai</th>
                                <th class="px-1 py-3 w-14 text-center">Rest</th>
                                <th class="px-1 py-3 w-16 text-center">Total</th>
                                <th class="px-2 py-3">Uraian</th>
                                <th class="px-2 py-3 w-24 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbody_cat_${cid}" class="divide-y divide-gray-100"></tbody>
                    </table>
                </div>
                <div class="bg-gray-50 px-6 py-3 text-center border-t border-gray-200">
                    <button type="button" class="bg-white border border-blue-300 text-blue-600 font-bold py-1.5 px-4 rounded-full text-xs hover:bg-blue-50 transition shadow-sm btn-add-unit" 
                        data-cid="${cid}" data-cat="${categoryName}">
                        <i class="fa fa-plus-circle mr-1"></i> Tambah Unit
                    </button>
                </div>
            </div>`;

            $('#container_categories').append(html); 
            $('#card_cat_' + cid).slideDown(300); 
            checkEmpty(); 
            addUnitRow(cid, categoryName);
        });

        $(document).on('click', '.btn-add-unit', function() {
            addUnitRow($(this).data('cid'), $(this).data('cat'));
        });

        window.addUnitRow = function (cid, categoryName, prefillData = null) {
            rowGlobalIndex++; 
            var rid = rowGlobalIndex; 
            
            var uniqueID = prefillData ? prefillData.uid : (cid + "_" + rid);
            
            var shift = $('#pilih_shift').val();
            var def_start = "09:00", def_end = "17:00";
            if (shift == "Shift 1") { def_start = "00:00"; def_end = "08:00"; }
            else if (shift == "Shift 2") { def_start = "08:00"; def_end = "16:00"; }
            else if (shift == "Shift 3") { def_start = "16:00"; def_end = "00:00"; }

            var start_val = prefillData ? prefillData.start : def_start;
            var end_val   = prefillData ? prefillData.end : def_end;
            var rest_val  = prefillData ? (prefillData.rest || 0) : 1;
            var desc_val  = prefillData ? prefillData.desc : '';
            var unit_val  = prefillData ? (prefillData.id_kendaraan || prefillData.unit_id) : '';
            var op_val    = prefillData ? prefillData.operator_id : '';
            
            // 💡 TANGKAP NAMA OPERATOR DARURAT DARI HISTORI!
            var op_name   = prefillData ? prefillData.operator_name : ''; 

            var optionsUnit = '<option value="">-- Pilih --</option>';
            if(typeof db_kendaraan !== 'undefined' && Array.isArray(db_kendaraan)) {
                db_kendaraan.forEach(function (item) {
                    if (item.kategori === categoryName) {
                        var isSelected = (item.id == unit_val) ? 'selected' : '';
                        optionsUnit += `<option value="${item.id}" data-op="${item.operator}" data-vendor="${item.vendor_id || ''}" ${isSelected}>${item.nopol}</option>`;
                    }
                });
            }

            var optionsOp = '<option value="">-- Pilih Unit Dulu --</option>';
            if (unit_val) {
                var unitData = db_kendaraan.find(k => k.id == unit_val);
                var vendorId = unitData && unitData.vendor_id ? String(unitData.vendor_id) : '';
                optionsOp = '<option value="">-- Pilih / Ketik Nama Supir --</option>';
                var opFound = false;

                if (typeof db_operator !== 'undefined') {
                    db_operator.forEach(function(op) {
                        var opVendor = op.vendor_id ? String(op.vendor_id) : '';
                        if (opVendor === vendorId || (!opVendor && !vendorId)) {
                            var isSelected = (op.id == op_val) ? 'selected' : '';
                            if (isSelected) opFound = true;
                            optionsOp += `<option value="${op.id}" ${isSelected}>${op.nama} (${op.lisensi})</option>`;
                        }
                    });
                    
if (!opFound) {
                        // 💡 SATPAM LEBIH KETAT: Cuma anggap ID resmi kalau dia beneran ANGKA!
                        var isNumericId = op_val && !isNaN(op_val) && op_val !== '0' && String(op_val).toLowerCase() !== 'null';
                        
                        if (isNumericId) { 
                            var fallbackOp = db_operator.find(o => o.id == op_val);
                            if(fallbackOp) {
                                optionsOp += `<option value="${fallbackOp.id}" selected>${fallbackOp.nama} (${fallbackOp.lisensi})</option>`;
                            } else {
                                optionsOp += `<option value="${op_val}" selected>Operator Lama Terhapus</option>`;
                            }
                        } else {
                            // 💡 JALUR DARURAT: Kalau bukan angka, berarti fix ini "Udi" si Supir Manual!
                            var finalName = (op_name && op_name !== '-') ? op_name : op_val;
                            if (finalName && String(finalName).toLowerCase() !== 'null' && finalName !== 'Tanpa Operator') {
                                optionsOp += `<option value="${finalName}" selected>${finalName} (Histori Manual)</option>`;
                            } else {
                                optionsOp += `<option value="" selected>-- Pilih Unit Dulu --</option>`;
                            }
                        }
                    }
                }
            }

            var rowHtml = `
            <tr class="unit-row hover:bg-blue-50/50 transition group" id="row_${uniqueID}" style="display:none;" data-uid="${uniqueID}" data-cat="${categoryName}">
                <td class="px-2 py-2 align-top">
                    <select class="unit-select select2-init w-full font-bold text-sm" name="items[${cid}][${rid}][id_kendaraan]" required>${optionsUnit}</select>
                    <input type="hidden" name="items[${cid}][${rid}][uid_row]" value="${uniqueID}">
                </td>
                <td class="px-2 py-2 align-top">
                    <select class="operator-select select2-init-op w-full font-bold text-sm text-gray-700" name="items[${cid}][${rid}][operator_id]" required>
                        ${optionsOp}
                    </select>
                </td>
                <td class="px-1 py-2 align-top"><input type="time" class="w-full border-gray-300 rounded text-sm p-1.5 text-center input-time-start focus:ring-blue-500" name="items[${cid}][${rid}][start]" required value="${start_val}"></td>
                <td class="px-1 py-2 align-top"><input type="time" class="w-full border-gray-300 rounded text-sm p-1.5 text-center input-time-end focus:ring-blue-500" name="items[${cid}][${rid}][end]" required value="${end_val}"></td>
                <td class="px-1 py-2 align-top"><input type="number" class="w-full border-gray-300 rounded text-sm p-1.5 text-center input-rest focus:ring-blue-500" name="items[${cid}][${rid}][rest]" step="0.5" min="0" value="${rest_val}"></td>
                <td class="px-1 py-2 align-top"><input type="text" class="w-full bg-blue-50 border-transparent rounded text-sm p-1.5 text-center font-bold text-blue-700 input-total" readonly value="0"></td>
                <td class="px-2 py-2 align-top"><input type="text" class="w-full border-gray-300 rounded text-sm p-1.5 focus:ring-blue-500" name="items[${cid}][${rid}][desc]" placeholder="Ket..." value="${desc_val}"></td>
                <td class="px-2 py-2 text-center align-top pt-2">
                    <div class="flex items-center justify-center gap-3">
                        <button type="button" class="text-gray-400 hover:text-yellow-600 btn-storing transition transform hover:scale-110" onclick="openStoringModal('${uniqueID}')" title="Input Masalah"><i class="fa fa-wrench"></i></button>
                        <button type="button" class="text-gray-400 hover:text-red-600 btn-remove-row transition transform hover:scale-110" title="Hapus"><i class="fa fa-trash-alt"></i></button>
                    </div>
                </td>
            </tr>`;

            var $row = $(rowHtml); 
            $('#tbody_cat_' + cid).append($row); 
            $row.show();

            try {
                $row.find('.select2-init').select2({ placeholder: "Ketik/Cari Unit...", width: '100%', allowClear: true, minimumResultsForSearch: 0 });
                
                // 💡 INIT SELECT2 OPERATOR (LANGSUNG DENGAN MODE TAGS TRUE!)
                $row.find('.select2-init-op').select2({
                    tags: true, 
                    placeholder: "Pilih / Ketik Nama Supir...",
                    width: '100%',
                    allowClear: true,
                    createTag: function (params) {
                        var term = $.trim(params.term);
                        if (term === '') return null;
                        return {
                            id: term, 
                            text: term + ' (Input Darurat)',
                            newTag: true
                        }
                    }
                });
            } catch(e) { console.error("Error Select2:", e); }
            
            setTimeout(function() { if (typeof window.calculateRowDuration === "function") calculateRowDuration($row); }, 50);
            if (typeof checkFormState === "function") checkFormState();
        };

        // =========================================================================
        // 🌟 TAHAP 3: FILTER OTOMATIS OPERATOR BERDASARKAN VENDOR ALAT (AJAX) 🌟
        // =========================================================================
        $(document).on('change', '.unit-select', function (e) {
            var $row = $(this).closest('tr');
            var unitId = $(this).val();
            var opSelect = $row.find('.operator-select');

            if (!unitId) {
                if (opSelect.hasClass("select2-hidden-accessible")) opSelect.select2('destroy');
                opSelect.empty().html('<option value="">-- Pilih Unit Dulu --</option>').select2({ width: '100%' });
                return;
            }

            if (opSelect.hasClass("select2-hidden-accessible")) opSelect.select2('destroy');
            opSelect.empty().html('<option value="">⏳ Sedang mencari...</option>').select2({ width: '100%' });

            $.ajax({
                url: `/api/equipment/${unitId}/details`,
                type: 'GET',
                success: function(res) {
                    if (res.status === 'success') {
                        if (opSelect.hasClass("select2-hidden-accessible")) opSelect.select2('destroy');
                        
                        opSelect.empty();
                        opSelect.append(new Option("-- Pilih / Ketik Nama Supir --", ""));

                        if (res.operators && res.operators.length > 0) {
                            res.operators.forEach(function(op) {
                                opSelect.append(new Option(op.name + ' (SIO: ' + (op.sio_number || '-') + ')', op.id));
                            });
                        }

                        // BANGUN ULANG DENGAN JURUS TAGS (Ketik Manual)
                        opSelect.select2({
                            tags: true, 
                            placeholder: "Pilih / Ketik Nama Supir...",
                            width: '100%',
                            allowClear: true,
                            createTag: function (params) {
                                var term = $.trim(params.term);
                                if (term === '') return null;
                                return {
                                    id: term, 
                                    text: term + ' (Input Darurat)',
                                    newTag: true
                                }
                            }
                        });

                        if (res.last_operator_id) {
                            if (opSelect.find(`option[value="${res.last_operator_id}"]`).length) {
                                opSelect.val(res.last_operator_id).trigger('change');
                            }
                        } else if (res.last_operator_name) {
                            var newOption = new Option(res.last_operator_name + ' (Histori)', res.last_operator_name, true, true);
                            opSelect.append(newOption).trigger('change');
                        }

                        setTimeout(function() { 
                            if(typeof checkOverlapRealtime === 'function') checkOverlapRealtime($row); 
                        }, 150);
                    }
                },
                error: function(xhr) {
                    console.error("AJAX Error:", xhr);
                    if (opSelect.hasClass("select2-hidden-accessible")) opSelect.select2('destroy');
                    opSelect.empty().html('<option value="">❌ Error Server</option>').select2({ width: '100%' });
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error!',
                        text: 'Gagal menarik data supir. Cek tab "Console" atau "Network" untuk detailnya.'
                    });
                }
            });
        });
        $(document).on('select2:open', function(e) {
            setTimeout(function() {
                let searchField = document.querySelector('.select2-search__field');
                if(searchField) searchField.focus();
            }, 50);
        });
        $(document).on('change', '.operator-select, .input-time-start, .input-time-end, .input-rest', function () {
            var $row = $(this).closest('tr');
            calculateRowDuration($row);
            if(typeof checkOverlapRealtime === 'function') checkOverlapRealtime($row);
        });
        $(document).on('click', '.btn-remove-card', function () {
            var card = $(this).closest('.category-card');
            Swal.fire({
                title: 'Hapus Grup?', text: "Semua unit di grup ini akan dihapus.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus'
            }).then((result) => { if (result.isConfirmed) card.slideUp(300, function(){ $(this).remove(); checkEmpty(); checkFormState(); }); });
        });

        $(document).on('change', '#pilih_shift', function () {
            var shift = $(this).val();
            if ($('.unit-row').length > 0 && shift !== "") {
                Swal.fire({
                    title: 'Ubah Jam?', text: "Sesuaikan jam unit ke " + shift + "?", icon: 'question',
                    showCancelButton: true, confirmButtonText: 'Ya, Sesuaikan'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var def_start = "09:00", def_end = "17:00";
                        if (shift == "Shift 1") { def_start = "00:00"; def_end = "08:00"; }
                        else if (shift == "Shift 2") { def_start = "08:00"; def_end = "16:00"; }
                        else if (shift == "Shift 3") { def_start = "16:00"; def_end = "00:00"; }
                        
                        $('.input-time-start').val(def_start);
                        $('.input-time-end').val(def_end);
                        $('.unit-row').each(function () { 
                            calculateRowDuration($(this)); 
                            if(typeof checkOverlapRealtime === 'function') checkOverlapRealtime($(this)); 
                        });
                    }
                });
            }
        });

        // --- SUBMIT FORM ---
        $('#formTimesheet').submit(function (e) {
            e.preventDefault();
            if ($('.unit-row').length == 0) { Swal.fire('Data Kosong', 'Minimal satu unit!', 'warning'); return; }

            $('#storing_json').val(JSON.stringify(storingDataMap));
            var formData = $(this).serialize();

            Swal.fire({
                title: 'Simpan Laporan?', icon: 'question', showCancelButton: true, confirmButtonText: 'Ya, Kirim', confirmButtonColor: '#2563EB', showLoaderOnConfirm: true, allowOutsideClick: false,
                preConfirm: () => {
                    return $.ajax({
                        url: "{{ route('timesheet.update', $timesheet->id) }}", 
                        type: "POST", 
                        data: formData, 
                        dataType: 'json',
                        success: function(response) { return response; },
                        error: function(xhr) {
                            if (xhr.status === 403) {
                                let response = xhr.responseJSON; let mapData = response.map_data;
                                document.getElementById('geofence-msg').innerText = response.message; Swal.close(); $('#geofenceModal').removeClass('hidden');
                                setTimeout(function() {
                                    if (window.myMap) { window.myMap.remove(); }
                                    window.myMap = L.map('map').setView([mapData.pusat_lat, mapData.pusat_lng], 16);
                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(window.myMap);
                                    L.circle([mapData.pusat_lat, mapData.pusat_lng], { color: 'blue', fillColor: '#30f', fillOpacity: 0.2, radius: mapData.radius }).addTo(window.myMap).bindPopup("Titik Pusat Proyek");
                                    L.marker([mapData.user_lat, mapData.user_lng]).addTo(window.myMap).bindPopup("Lokasi HP Anda!").openPopup();
                                    window.myMap.invalidateSize(); 
                                }, 500); 
                                return false; 
                            } else {
                                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : xhr.statusText;
                                Swal.showValidationMessage("Gagal: " + msg);
                            }
                        }
                    });
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) { 
                    Swal.fire('Berhasil!', result.value.message, 'success').then(() => { window.location.href = "{{ route('dashboard.foreman') }}"; });
                }
            });
        });

        $('#loading_overlay').fadeOut(); $('#form_wrapper').fadeIn(); renderDropdownMenu();
    });

// --- 5. LOGIC MODAL STORING ---
function openStoringModal(uid) {
    $('#storing_current_row_id').val(uid);
    $('#storing_list_container').empty();
    
    var existingData = storingDataMap[uid] || [];
    if (existingData.length === 0) {
        addStoringItem();
    } else {
        existingData.forEach(item => addStoringItem(item.start, item.end, item.jenis, item.desc, item.foto || ""));
    }
    
    calculateStoringTotalModal();
    $('#modalStoring').removeClass('hidden'); 
}

function closeStoringModal() { 
    $('#modalStoring').addClass('hidden'); 
}

window.previewFotoStoring = function(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            var base64String = e.target.result;
            var $item = $(input).closest('.storing-item');
            $item.find('.s-foto-base64').val(base64String);
            $item.find('.foto-preview img').attr('src', base64String);
            $item.find('.foto-preview').removeClass('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
};

function addStoringItem(s="", e="", j="maintenance", d="", f="") {
    var imgPreviewHtml = f ? `<div class="foto-preview mt-2"><img src="${f}" class="h-16 w-16 rounded object-cover border border-gray-300"></div>` : `<div class="foto-preview mt-2 hidden"><img src="" class="h-16 w-16 rounded object-cover border border-gray-300"></div>`;

    var html = `
    <div class="storing-item bg-gray-50 p-3 rounded-lg border border-gray-200 relative mb-3 shadow-sm hover:shadow-md transition">
        <button type="button" class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition" onclick="$(this).closest('.storing-item').remove(); calculateStoringTotalModal();"><i class="fa fa-times-circle"></i></button>
        
        <div class="grid grid-cols-2 gap-3 mb-2">
            <div><label class="text-[10px] font-bold text-gray-400 uppercase">Mulai</label><input type="time" class="w-full border-gray-300 rounded text-sm p-1.5 s-start focus:ring-red-500 focus:border-red-500" value="${s}" onchange="calculateStoringTotalModal()"></div>
            <div><label class="text-[10px] font-bold text-gray-400 uppercase">Selesai</label><input type="time" class="w-full border-gray-300 rounded text-sm p-1.5 s-end focus:ring-red-500 focus:border-red-500" value="${e}" onchange="calculateStoringTotalModal()"></div>
        </div>
        
        <div class="grid grid-cols-3 gap-3 mb-2">
            <div class="col-span-1">
                <select class="w-full border-gray-300 rounded text-xs p-1.5 s-jenis font-bold text-gray-700">
                    <option value="maintenance" ${j=="maintenance"?"selected":""}>Maint</option>
                    <option value="hujan" ${j=="hujan"?"selected":""}>Hujan</option>
                    <option value="standby" ${j=="standby"?"selected":""}>Standby</option>
                    <option value="breakdown" ${j=="breakdown"?"selected":""}>Rusak</option>
                </select>
            </div>
            <div class="col-span-2">
                <input type="text" class="w-full border-gray-300 rounded text-xs p-1.5 s-desc" placeholder="Keterangan kerusakan..." value="${d}">
            </div>
        </div>

        <div class="mt-2 border-t border-gray-200 pt-2">
            <label class="text-[10px] font-bold text-gray-400 uppercase text-red-500"><i class="fa fa-camera mr-1"></i> Bukti Foto (Wajib!)</label>
            <input type="file" accept="image/*" capture="environment" class="w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 mt-1" onchange="previewFotoStoring(this)">
            <input type="hidden" class="s-foto-base64" value="${f}">
            ${imgPreviewHtml}
        </div>
    </div>`;
    $('#storing_list_container').append(html);
}
function calculateStoringTotalModal() {
    var totalMinutes = 0;
    $('.storing-item').each(function () {
        var s = $(this).find('.s-start').val(); var e = $(this).find('.s-end').val();
        if (s && e) { var sMin = timeToMinutes(s); var eMin = timeToMinutes(e); if (eMin < sMin) eMin += 1440; totalMinutes += (eMin - sMin); }
    });
    $('#storing_total_display').text(decimalToReadable(totalMinutes / 60));
}

function saveStoringToRow() {
    var uid = $('#storing_current_row_id').val();
    var newData = [];
    var isFotoValid = true; 
    
    $('.storing-item').each(function () {
        var s = $(this).find('.s-start').val();
        var e = $(this).find('.s-end').val();
        var j = $(this).find('.s-jenis').val();
        var d = $(this).find('.s-desc').val();
        var f = $(this).find('.s-foto-base64').val(); 
        
        if (s && e) {
            if (!f || f.trim() === '') {
                isFotoValid = false;
                Swal.fire({
                    icon: 'warning',
                    title: 'Foto Wajib!',
                    text: 'Bro, bukti foto kerusakan wajib diupload untuk setiap baris laporan.'
                });
                return false; 
            }

            var sMin = timeToMinutes(s);
            var eMin = timeToMinutes(e);
            if (eMin < sMin) eMin += 1440;
            var durasiJam = (eMin - sMin) / 60;
            
            newData.push({ start: s, end: e, jenis: j, desc: d, durasi: durasiJam, foto: f });
        }
    });

    if (!isFotoValid) return; 

    if (newData.length > 0) storingDataMap[uid] = newData;
    else delete storingDataMap[uid];

    calculateRowDuration($('#row_' + uid));
    closeStoringModal();
}

// --- FUNGSI ALARM CCTV ---
function checkOverlapRealtime($currentRow) {
    var currentUid = $currentRow.data('uid');
    var $unitSelect = $currentRow.find('.unit-select');
    var $opSelect   = $currentRow.find('.operator-select');
    var $startInput = $currentRow.find('.input-time-start');
    var $endInput   = $currentRow.find('.input-time-end');
    
    var selectedDate = $('input[name="doc_date"]').val() || $('input[type="date"]').first().val();

    var unitId = $unitSelect.val();
    var opId   = $opSelect.val();
    var start  = $startInput.val();
    var end    = $endInput.val();

    if (!start || !end || (!unitId && !opId)) return;

    var startMin = timeToMinutes(start);
    var endMin   = timeToMinutes(end);
    if (endMin < startMin) endMin += 1440; 

    var isConflict  = false;
    var conflictMsg = "";

    $('.unit-row').each(function() {
        var $otherRow = $(this);
        if (currentUid === $otherRow.data('uid')) return; 

        var oUnit  = $otherRow.find('.unit-select').val();
        var oOp    = $otherRow.find('.operator-select').val();
        var oStart = $otherRow.find('.input-time-start').val();
        var oEnd   = $otherRow.find('.input-time-end').val();

        if (!oStart || !oEnd) return;

        var oStartMin = timeToMinutes(oStart);
        var oEndMin   = timeToMinutes(oEnd);
        if (oEndMin < oStartMin) oEndMin += 1440;

        if (startMin < oEndMin && endMin > oStartMin) {
            if (unitId && unitId === oUnit) {
                isConflict = true; conflictMsg = "⚠️ Unit ini sudah kamu pakai di baris atas/bawah pada jam tersebut!"; return false; 
            }
            if (opId && opId === oOp) {
                isConflict = true; conflictMsg = "⚠️ Operator ini sedang kamu tugaskan di baris lain pada jam tersebut!"; return false; 
            }
        }
    });

    if (!isConflict && typeof db_bookings !== 'undefined' && Array.isArray(db_bookings)) {
        for (var i = 0; i < db_bookings.length; i++) {
            var booking = db_bookings[i];
            if (booking.date !== selectedDate) continue;

            var bStartMin = timeToMinutes(booking.start);
            var bEndMin   = timeToMinutes(booking.end);
            if (bEndMin < bStartMin) bEndMin += 1440;

            if (startMin < bEndMin && endMin > bStartMin) {
                if (unitId && String(unitId) === String(booking.unit_id)) {
                    isConflict = true; 
                    conflictMsg = `DITOLAK: Unit ini sudah digunakan pada laporan lain di jam ${booking.start} - ${booking.end}.`; 
                    break;
                }
                if (opId && String(opId) === String(booking.operator_id)) {
                    isConflict = true; 
                    conflictMsg = `DITOLAK: Operator ini sudah ditugaskan pada laporan lain di jam ${booking.start} - ${booking.end}.`; 
                    break;
                }
            }
        }
    }

    if (isConflict) {
        Swal.fire({
            icon: 'error',
            title: 'Jadwal Bentrok!',
            text: conflictMsg,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Oke, Saya Ganti'
        });
        
        $startInput.val('');
        $endInput.val('');
        $unitSelect.val(null).trigger('change'); 
        calculateRowDuration($currentRow);
    }
}

var existingItems = {!! $json_existing_items !!};
var existingStorings = {!! $json_existing_storings !!};
var activeVendorId   = {{ $timesheet->vendor_id ?? 'null' }}; // dari database
var activeVendorName = '{{ optional($timesheet->vendor)->name ?? '' }}';

function findUnitById(unitId) {
    if (!unitId || typeof db_kendaraan === 'undefined' || !Array.isArray(db_kendaraan)) return null;

    return db_kendaraan.find(function(item) {
        return String(item.id) === String(unitId);
    }) || null;
}

function getVendorLockFromRows() {
    var firstSelectedUnitId = null;

    $('.unit-row').each(function() {
        var unitId = $(this).find('.unit-select').val();
        if (unitId) {
            firstSelectedUnitId = unitId;
            return false;
        }
    });

    if (!firstSelectedUnitId) {
        return { id: null, name: null };
    }

    var selectedItem = findUnitById(firstSelectedUnitId);
    if (!selectedItem) {
        return { id: null, name: null };
    }

    return {
        id: selectedItem.vendor_id || 0,
        name: selectedItem.vendor || null
    };
}

function renderVendorLockBanner() {
    let $banner = $('#vendor-lock-banner');
    
    // 1. Inisialisasi jika belum ada (Minimalist approach)
    if (!$banner.length) {
        $banner = $('<div id="vendor-lock-banner" class="mb-5 hidden rounded-lg border px-4 py-2.5 text-xs flex items-center gap-3 transition-all duration-300"></div>');
        $('#container_categories').before($banner);
    }

    // 2. Tentukan State (Content & Styling)
    let content = '';
    let styleClasses = '';

    if (activeVendorId) {
        // State: Locked to Vendor (Elegant Blue)
        styleClasses = 'bg-blue-50 border-blue-100 text-blue-700';
        content = `
            <i class="fa fa-lock text-blue-500"></i>
            <div>
                Mode Terkunci: <span class="font-bold">${activeVendorName || 'ID: ' + activeVendorId}</span>
                <span class="block opacity-75 font-normal">Hanya dapat menambah alat dari vendor yang sama dalam satu laporan.</span>
            </div>`;
    } else if (activeVendorId === 0) {
        styleClasses = 'bg-slate-50 border-slate-200 text-slate-600';
        content = `
            <i class="fa fa-info-circle text-slate-400"></i>
            <span>Unit Internal &mdash; <span class="font-normal text-slate-500">Formulir tidak terkunci ke vendor eksternal.</span></span>`;
    }

    // 3. Render dengan Transition Logic
    if (content) {
        $banner
            .attr('class', `mb-5 rounded-lg border px-4 py-2.5 text-xs flex items-center gap-3 transition-all ${styleClasses}`)
            .html(content)
            .hide().fadeIn(200);
    } else {
        $banner.fadeOut(200, function() { $(this).addClass('hidden'); });
    }
}

function buildFilteredOptions(categoryName) {
    var options = '<option value="">-- Pilih --</option>';
    if (typeof db_kendaraan === 'undefined' || !Array.isArray(db_kendaraan)) return options;

    db_kendaraan.forEach(function (item) {
        if (item.kategori !== categoryName) return;
        if (activeVendorId !== null && activeVendorId !== 0) {
            if (item.vendor_id != activeVendorId) return;
        }
        options += '<option value="' + item.id + '" data-op="' + item.operator
                 + '" data-vendor="' + (item.vendor_id || '') + '">' + item.nopol + '</option>';
    });
    return options;
}
function refreshAllUnitDropdowns($skipSelect) {
    $('.unit-row').each(function () {
        var $row    = $(this);
        var $sel    = $row.find('.unit-select');
        if ($skipSelect && $sel.is($skipSelect)) return;

        var currentVal = $sel.val();
        var catName    = $row.data('cat');
        if (!catName) return;

        var filtered = buildFilteredOptions(catName);

        if ($sel.hasClass('select2-hidden-accessible')) $sel.select2('destroy');
        $sel.html(filtered);
        $sel.select2({ placeholder: 'Ketik/Cari Unit...', width: '100%', allowClear: true, minimumResultsForSearch: 0 });
        if (currentVal && $sel.find('option[value="' + currentVal + '"]').length) {
            $sel.val(currentVal).trigger('change.select2');
        }
    });
}

function checkFormState($changedSelect) {
    var totalRows = $('.unit-row').length;

    if (totalRows === 0) {
        activeVendorId = null;
        activeVendorName = null;
        renderVendorLockBanner();
        refreshAllUnitDropdowns();
        return;
    }

    var vendorLock = getVendorLockFromRows();
    activeVendorId = vendorLock.id;
    activeVendorName = vendorLock.name;

    renderVendorLockBanner();
    refreshAllUnitDropdowns($changedSelect);
}

$(document).ready(function() {
    $('#timesheet_body').empty();
    loadDataLama();
    setTimeout(function() {
        checkFormState();
    }, 200);

    $(document).on('change', '.unit-select', function() {
        var $currentSelect = $(this);
        setTimeout(function() {
            checkFormState($currentSelect);
        }, 0);
    });

    $(document).on('click', '.btn-remove-row', function() {
        setTimeout(function() {
            checkFormState();
        }, 250);
    });

    $(document).on('change', '.unit-select', function (e) {
        var $select    = $(this);
        var selectedId = $select.val();

        if (!selectedId) return; 

        // Cari info vendor dari master data
        var selectedItem = null;
        db_kendaraan.forEach(function (item) {
            if (item.id == selectedId) selectedItem = item;
        });
        if (!selectedItem) return;

        var newVendorId = selectedItem.vendor_id || 0;

        // Vendor belum terkunci → kunci sekarang
        if (activeVendorId === null) {
            activeVendorId   = newVendorId;
            activeVendorName = selectedItem.vendor || '';
            renderVendorLockBanner();
            refreshAllUnitDropdowns($select);
            return;
        }

        // Vendor dipilih melanggar lock → tolak & reset ke kosong
        if (newVendorId !== 0 && activeVendorId !== 0 && newVendorId != activeVendorId) {
            Swal.fire({
                icon: 'error',
                title: 'Vendor Tidak Cocok!',
                html: 'Unit ini milik vendor <strong>' + selectedItem.vendor + '</strong>,<br>'
                    + 'sedangkan form sudah terkunci ke vendor <strong>' + activeVendorName + '</strong>.<br><br>'
                    + 'Semua alat dalam 1 formulir harus dari vendor yang sama.',
                confirmButtonColor: '#dc2626'
            });
            if ($select.hasClass('select2-hidden-accessible')) $select.val(null).trigger('change');
            else $select.val('');
        }
    });
    $(document).on('click', '.btn-remove-row', function () {
        var uid = $(this).closest('tr').data('uid');
        delete storingDataMap[uid];
        var $tr = $(this).closest('tr');

        $tr.fadeOut(200, function () {
            $(this).remove(); // Hapus dari DOM dulu
            var sisaBaris = $('.unit-row').length;

            if (sisaBaris === 0) {
                activeVendorId   = null;
                activeVendorName = null;
                renderVendorLockBanner(); 
                refreshAllUnitDropdowns(); 
            }
        });
    });
});

function loadDataLama() {
    if(existingItems.length === 0) return;

    var groupedItems = {};
    existingItems.forEach(function(item) {
        if(!groupedItems[item.kategori]) { groupedItems[item.kategori] = []; }
        groupedItems[item.kategori].push(item);
    });

    $.each(groupedItems, function(categoryName, items) {
        catIndex++; 
        var cid = catIndex;
        
        var htmlCard = `
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden category-card mb-4" id="card_cat_${cid}">
            <div class="bg-gradient-to-r from-gray-50 to-white px-4 py-2 border-b border-gray-200 flex justify-between items-center">
                <span class="font-bold text-gray-800 flex items-center text-sm uppercase tracking-wide">
                    <i class="fa fa-layer-group text-blue-500 mr-2"></i> ${categoryName}
                </span>
                <button type="button" class="text-gray-300 hover:text-red-500 transition btn-remove-card p-1"><i class="fa fa-times text-lg"></i></button>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-500 font-bold uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-2 py-3 w-40">Unit / Nopol</th>
                            <th class="px-2 py-3 w-40">Operator</th>
                            <th class="px-1 py-3 w-20 text-center">Mulai</th>
                            <th class="px-1 py-3 w-20 text-center">Selesai</th>
                            <th class="px-1 py-3 w-14 text-center">Rest</th>
                            <th class="px-1 py-3 w-16 text-center">Total</th>
                            <th class="px-2 py-3">Uraian</th>
                            <th class="px-2 py-3 w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody_cat_${cid}" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>
            <div class="bg-gray-50 px-6 py-3 text-center border-t border-gray-200">
                <button type="button" class="bg-white border border-blue-300 text-blue-600 font-bold py-1.5 px-4 rounded-full text-xs hover:bg-blue-50 transition shadow-sm btn-add-unit" 
                    data-cid="${cid}" data-cat="${categoryName}">
                    <i class="fa fa-plus-circle mr-1"></i> Tambah Unit
                </button>
            </div>
        </div>`;

        $('#container_categories').append(htmlCard); 

        items.forEach(function(item) {
            item.rest = (item.rest !== undefined && item.rest !== null) ? item.rest : 1;
            addUnitRow(cid, categoryName, item); 
            
            if (existingStorings[item.uid]) {
                storingDataMap[item.uid] = existingStorings[item.uid];
            }

            setTimeout(function() { 
                calculateRowDuration($('#row_' + item.uid)); 
            }, 150);
        });
    });

    $('#dropdown_list_container').hide();
    $('#empty_state').hide();
}
</script>
@endsection
