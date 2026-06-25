@extends('layouts.app')

@section('title', 'Detail Approval - ' . $timesheet->timesheet_no)
@section('header_title', 'Detail & Approval Dokumen')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-5xl mx-auto space-y-6">

    {{-- ============================================================ --}}
    {{-- HEADER HALAMAN                                                --}}
    {{-- ============================================================ --}}
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg text-base font-bold">
                    <i class="fa fa-file-alt mr-1"></i> {{ $timesheet->timesheet_no }}
                </span>
                Detail Dokumen
            </h2>
            <p class="text-sm text-gray-500 mt-1">Review laporan sebelum melakukan tindakan approval.</p>
        </div>
        <a href="{{ url()->previous() }}" class="text-sm text-gray-500 hover:text-blue-600 font-bold flex items-center gap-2 transition">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Alert Flash Session --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl flex items-center gap-3 shadow-sm">
            <i class="fa fa-check-circle text-green-500 text-2xl"></i>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl flex items-center gap-3 shadow-sm">
            <i class="fa fa-exclamation-circle text-red-500 text-2xl"></i>
            <span class="font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    {{-- ============================================================ --}}
    {{-- SECTION 1: INFORMASI HEADER TIMESHEET                         --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Info Vendor & Status Banner --}}
        <div class="bg-gradient-to-r from-kpi-dark to-kpi-light px-6 py-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-blue-200 text-xs font-bold uppercase tracking-widest mb-0.5">
                    <i class="fa fa-building mr-1"></i> Vendor / Pemilik Alat
                </p>
                <p class="text-white text-xl font-bold">
                    {{ $timesheet->vendor?->name ?? '— Vendor otomatis terdeteksi saat simpan —' }}
                </p>
            </div>
            <div class="text-right">
                @php
                    $statusCfg = match($timesheet->status) {
                        'pending_spv'     => ['bg-yellow-400 text-yellow-900', 'fa-clock', 'Menunggu SPV'],
                        'pending_manager' => ['bg-orange-400 text-orange-900', 'fa-user-tie', 'Menunggu Manager'],
                        'approved'        => ['bg-green-400 text-green-900', 'fa-check-double', 'Final Disetujui'],
                        'rejected'        => ['bg-red-400 text-red-900', 'fa-times-circle', 'Ditolak'],
                        default           => ['bg-gray-400 text-gray-900', 'fa-question', ucfirst($timesheet->status)]
                    };
                @endphp
                <span class="inline-flex items-center gap-2 {{ $statusCfg[0] }} font-bold text-sm px-4 py-2 rounded-full shadow-sm">
                    <i class="fa {{ $statusCfg[1] }}"></i> {{ $statusCfg[2] }}
                </span>
            </div>
        </div>

        {{-- Detail Info --}}
        <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-y divide-gray-100">
            <div class="p-5">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Tanggal Dokumen</p>
                <p class="font-bold text-gray-800 text-base">
                    {{ \Carbon\Carbon::parse($timesheet->doc_date)->translatedFormat('d F Y') }}
                </p>
            </div>
            <div class="p-5">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Dibuat Oleh (Foreman)</p>
                <p class="font-bold text-gray-800 uppercase">{{ $timesheet->foreman?->name ?? 'N/A' }}</p>
            </div>
            <div class="p-5">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Shift & Lokasi</p>
                <p class="font-bold text-gray-800">{{ $timesheet->shift ?? 'Non Shift' }}</p>
                <p class="text-xs text-gray-500 mt-0.5"><i class="fa fa-map-marker-alt text-gray-400 mr-1"></i>{{ $timesheet->location ?? '-' }}</p>
            </div>
            <div class="p-5">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor PO Terkait</p>
                @if($timesheet->purchaseOrder)
                    <p class="font-bold text-green-700 text-base font-mono">
                        <i class="fa fa-file-invoice mr-1"></i> {{ $timesheet->purchaseOrder->nomor_po }}
                    </p>
                @else
                    <p class="text-gray-400 italic text-sm">— Belum ada PO —</p>
                @endif
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- SECTION 2: TABEL DETAIL ALAT BERAT                           --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
            <i class="fa fa-list-ul text-blue-600 text-lg"></i>
            <h3 class="font-bold text-gray-800 text-base">Rincian Alat Berat yang Dipakai</h3>
            <span class="ml-auto text-xs bg-blue-50 text-blue-700 border border-blue-100 px-2 py-1 rounded-full font-bold">
                {{ $timesheet->details->count() }} unit
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-xs tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Unit / Nopol</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Operator</th>
                        <th class="px-4 py-3 text-center">Jam Kerja</th>
                        <th class="px-4 py-3 text-center">Total Jam</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                        <th class="px-4 py-3">Ket.</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php
                        $no = 1;
                        $grand_hours = 0;
                        $grand_cost  = 0;
                    @endphp
                    @forelse($timesheet->details as $det)
                        @php
                            $grand_hours += $det->total_hours;
                            $grand_cost  += $det->total_harga ?? 0;
                        @endphp
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="px-4 py-3 text-gray-400 font-bold">{{ $no++ }}</td>
                            <td class="px-4 py-3 font-bold text-gray-800">
                                {{ $det->unit_code ?? $det->heavy_equipment?->unit_code ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="bg-indigo-50 text-indigo-700 border border-indigo-100 px-2 py-0.5 rounded text-xs font-bold">
                                    {{ $det->category ?? $det->heavy_equipment?->category ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $det->operator_name ?? $det->operator?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-center text-gray-600 font-mono text-xs">
                                {{ \Carbon\Carbon::parse($det->start_time)->format('H:i') }} –
                                {{ \Carbon\Carbon::parse($det->end_time)->format('H:i') }}
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-blue-600">
                                {{ number_format($det->total_hours, 1) }} j
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-green-700">
                                Rp {{ number_format($det->total_harga ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-gray-500 italic text-xs">{{ $det->remarks ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-gray-400 italic">Tidak ada detail alat berat.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-100 font-bold border-t-2 border-gray-300">
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-right text-gray-600 text-xs uppercase tracking-wider">
                            <i class="fa fa-calculator mr-2"></i> Grand Total:
                        </td>
                        <td class="px-4 py-3 text-center text-blue-700">
                            {{ number_format($grand_hours, 1) }} j
                        </td>
                        <td class="px-4 py-3 text-right text-green-700">
                            Rp {{ number_format($grand_cost, 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- SECTION 3: PANEL APPROVAL (KONDISIONAL PER ROLE)             --}}
    {{-- ============================================================ --}}

    {{-- ---- PANEL APPROVE SPV ---- --}}
    @if(auth()->user()->role == 'spv' && $timesheet->status == 'pending_spv')
        <div class="bg-white rounded-2xl shadow-sm border border-yellow-200 overflow-hidden">
            <div class="bg-yellow-50 px-6 py-4 border-b border-yellow-100 flex items-center gap-3">
                <i class="fa fa-user-check text-yellow-600 text-xl"></i>
                <h3 class="font-bold text-yellow-800 text-base">Tindakan Supervisor (SPV)</h3>
            </div>
            <div class="p-6 flex flex-wrap gap-3">
                <button type="button" id="btn-approve-spv"
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-xl shadow transition flex items-center justify-center gap-2 text-sm">
                    <i class="fa fa-check"></i> Setujui & Teruskan ke Manager
                </button>
                <button type="button" id="btn-reject-spv"
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-6 rounded-xl shadow transition flex items-center justify-center gap-2 text-sm">
                    <i class="fa fa-times"></i> Tolak Dokumen
                </button>
            </div>
        </div>
    @endif

    {{-- ---- PANEL APPROVE MANAGER (DENGAN INPUT PO) ---- --}}
    @if(auth()->user()->role == 'manager' && $timesheet->status == 'pending_manager')
        <div class="bg-white rounded-2xl shadow-sm border border-blue-200 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 flex items-center gap-3">
                <i class="fa fa-user-tie text-white text-xl"></i>
                <div>
                    <h3 class="font-bold text-white text-base">Tindakan Manager — Final Approval</h3>
                    <p class="text-blue-200 text-xs mt-0.5">Isi Nomor PO terlebih dahulu sebelum menekan tombol Final Approve.</p>
                </div>
            </div>
            <div class="p-6 space-y-5">

                {{-- ====== INPUT NOMOR PO ====== --}}
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
                    <label for="input_nomor_po" class="block text-sm font-bold text-blue-800 mb-1">
                        <i class="fa fa-file-invoice mr-1 text-blue-600"></i>
                        Nomor Purchase Order (PO)
                        <span class="text-red-500">*</span>
                    </label>
                    <p class="text-xs text-blue-600 mb-3">
                        Masukkan nomor PO untuk vendor
                        <strong>{{ $timesheet->vendor?->name ?? '—' }}</strong>.
                        Sistem akan otomatis menyimpan PO baru jika belum ada.
                    </p>

                    {{-- Saran PO yang sudah ada untuk vendor ini --}}
                    @if($existing_pos->isNotEmpty())
                        <div class="mb-3">
                            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">
                                <i class="fa fa-history mr-1"></i> PO yang pernah digunakan vendor ini:
                            </p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($existing_pos as $po)
                                    <button type="button"
                                        onclick="pilihPO('{{ $po->nomor_po }}')"
                                        class="bg-white border border-blue-300 text-blue-700 text-xs font-bold px-3 py-1.5 rounded-full hover:bg-blue-600 hover:text-white hover:border-blue-600 transition shadow-sm">
                                        <i class="fa fa-file-invoice mr-1"></i> {{ $po->nomor_po }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Input utama PO --}}
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-blue-400 font-bold text-lg">
                            <i class="fa fa-hashtag"></i>
                        </span>
                        <input
                            type="text"
                            id="input_nomor_po"
                            name="nomor_po"
                            class="w-full pl-10 pr-4 py-3 border-2 border-blue-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-xl font-bold font-mono text-blue-900 text-base placeholder-gray-400 uppercase tracking-widest outline-none transition"
                            placeholder="Ketik nomor PO, contoh: PO-KPI-2026-001"
                            autocomplete="off"
                            spellcheck="false"
                            maxlength="80"
                            id="input_nomor_po"
                        >
                    </div>

                    {{-- Preview PO setelah dibersihkan --}}
                    <div class="mt-2 flex items-center gap-2">
                        <span class="text-[10px] text-gray-500 font-bold uppercase">Preview (setelah diformat):</span>
                        <span id="preview_po" class="text-sm font-mono font-bold text-blue-800 bg-white border border-blue-200 px-3 py-1 rounded-lg tracking-widest">—</span>
                    </div>
                </div>

                {{-- Keterangan tambahan (opsional) --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        <i class="fa fa-comment-alt mr-1 text-gray-400"></i> Catatan Approval (Opsional)
                    </label>
                    <textarea id="catatan_manager" rows="2"
                        class="w-full border border-gray-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition"
                        placeholder="Contoh: PO sudah dikonfirmasi budgeting..."></textarea>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap gap-3 pt-2 border-t border-gray-100">
                    <button type="button" id="btn-final-approve"
                        class="flex-1 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2 text-sm">
                        <i class="fa fa-check-double"></i> Final Approve & Simpan PO
                    </button>
                    <button type="button" id="btn-reject-manager"
                        class="bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-6 rounded-xl shadow transition flex items-center justify-center gap-2 text-sm">
                        <i class="fa fa-times"></i> Tolak
                    </button>
                </div>

                <p class="text-[10px] text-gray-400 italic text-center">
                    <i class="fa fa-shield-alt mr-1"></i>
                    Double-protection aktif: sistem akan membersihkan spasi & mengubah ke UPPERCASE secara otomatis sebelum disimpan.
                </p>

            </div>
        </div>
    @endif

    {{-- ---- PANEL STATUS SUDAH FINAL ---- --}}
    @if($timesheet->status == 'approved')
        <div class="bg-green-50 border border-green-200 rounded-2xl p-6 flex items-start gap-4 shadow-sm">
            <div class="bg-green-100 p-3 rounded-xl">
                <i class="fa fa-check-double text-green-600 text-2xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-green-800 text-base">Dokumen Telah Final Disetujui</h3>
                <p class="text-sm text-green-700 mt-1">
                    Disetujui oleh Manager: <strong>{{ $timesheet->manager?->name ?? '—' }}</strong>
                    @if($timesheet->manager_approved_at)
                        pada {{ \Carbon\Carbon::parse($timesheet->manager_approved_at)->translatedFormat('d F Y, H:i') }}
                    @endif
                </p>
                @if($timesheet->purchaseOrder)
                    <p class="text-sm text-green-700 mt-1">
                        Nomor PO: <strong class="font-mono">{{ $timesheet->purchaseOrder->nomor_po }}</strong>
                    </p>
                @endif
            </div>
        </div>
    @endif

    @if($timesheet->status == 'rejected')
        <div class="bg-red-50 border border-red-200 rounded-2xl p-6 flex items-start gap-4 shadow-sm">
            <div class="bg-red-100 p-3 rounded-xl">
                <i class="fa fa-times-circle text-red-600 text-2xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-red-800 text-base">Dokumen Telah Ditolak</h3>
                <p class="text-sm text-red-700 mt-1">Alasan: {{ $timesheet->reject_reason ?? '—' }}</p>
            </div>
        </div>
    @endif

    {{-- ============================================================ --}}
    {{-- SECTION 4: RIWAYAT LOG DOKUMEN                               --}}
    {{-- ============================================================ --}}
    @if($timesheet->logs->count() > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                <i class="fa fa-history text-gray-500 text-lg"></i>
                <h3 class="font-bold text-gray-800 text-base">Riwayat Aktivitas Dokumen</h3>
            </div>
            <div class="p-6">
                <div class="relative border-l-2 border-gray-200 ml-3 space-y-5">
                    @foreach($timesheet->logs as $log)
                        @php
                            $dot = match($log->action) {
                                'created'          => 'bg-blue-500',
                                'approved_spv'     => 'bg-green-500',
                                'approved_manager' => 'bg-emerald-600',
                                'rejected'         => 'bg-red-500',
                                'revised'          => 'bg-yellow-500',
                                default            => 'bg-gray-400'
                            };
                        @endphp
                        <div class="relative pl-6">
                            <div class="absolute -left-[9px] top-1 {{ $dot }} w-4 h-4 rounded-full border-[3px] border-white shadow-sm"></div>
                            <p class="text-sm font-bold text-gray-800">
                                {{ $log->user?->name ?? 'Sistem' }}
                                <span class="text-xs text-gray-500 font-normal ml-2">
                                    {{ \Carbon\Carbon::parse($log->created_at)->translatedFormat('d M Y, H:i') }}
                                </span>
                            </p>
                            <p class="text-xs text-gray-600 mt-0.5">{{ $log->notes }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

</div>{{-- END max-w-5xl --}}

@push('scripts')
<script>
$(document).ready(function () {

    var CSRF_TOKEN = '{{ csrf_token() }}';
    var APPROVAL_URL = '{{ route("approval.process", $timesheet->id) }}';
    $('#input_nomor_po').on('input', function () {
        var raw = $(this).val();
        var cleaned = raw.replace(/\s/g, '').toUpperCase();

        if (raw !== cleaned) {
            var curPos = this.selectionStart - (raw.length - cleaned.length);
            $(this).val(cleaned);
            this.setSelectionRange(curPos, curPos);
        }

        $('#preview_po').text(cleaned || '—');
    });

    window.pilihPO = function(nomor) {
        var cleaned = nomor.replace(/\s/g, '').toUpperCase();
        $('#input_nomor_po').val(cleaned).trigger('input');
    };

    $('#btn-approve-spv').on('click', function() {
        Swal.fire({
            title: 'Setujui & Teruskan ke Manager?',
            text: 'Dokumen akan diteruskan ke Manager untuk Final Approval.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            confirmButtonText: '<i class="fa fa-check"></i> Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) kirimApproval('approve', '');
        });
    });
    $('#btn-reject-spv').on('click', function() {
        Swal.fire({
            title: 'Tolak Dokumen?',
            input: 'textarea',
            inputLabel: 'Alasan Penolakan',
            inputPlaceholder: 'Jelaskan alasan penolakan...',
            inputValidator: val => { if (!val) return 'Alasan wajib diisi!'; },
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: '<i class="fa fa-times"></i> Tolak',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) kirimApproval('reject', result.value);
        });
    });

    $('#btn-final-approve').on('click', function() {
        var nomorPO = $('#input_nomor_po').val().replace(/\s/g, '').toUpperCase();

        // Validasi wajib ada PO
        if (!nomorPO) {
            Swal.fire({
                icon: 'warning',
                title: 'Nomor PO Belum Diisi!',
                text: 'Harap isi Nomor Purchase Order sebelum melakukan Final Approval.',
                confirmButtonColor: '#2563eb'
            });
            $('#input_nomor_po').focus();
            return;
        }

        var catatan = $('#catatan_manager').val();

        Swal.fire({
            title: 'Final Approve Dokumen?',
            html: `Nomor PO: <strong class="font-mono text-blue-700 text-lg">${nomorPO}</strong> akan tersimpan.<br><small class="text-gray-500">Tindakan ini tidak bisa dibatalkan.</small>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            confirmButtonText: '<i class="fa fa-check-double"></i> Ya, Final Approve',
            cancelButtonText: 'Batalkan',
            showLoaderOnConfirm: true,
            allowOutsideClick: false,
            preConfirm: () => {
                return $.ajax({
                    url: APPROVAL_URL,
                    type: 'POST',
                    data: {
                        _token: CSRF_TOKEN,
                        action: 'approve',
                        nomor_po: nomorPO,
                        catatan: catatan
                    },
                    dataType: 'json'
                }).catch(xhr => {
                    var msg = xhr.responseJSON?.message ?? 'Terjadi kesalahan sistem.';
                    Swal.showValidationMessage('Gagal: ' + msg);
                });
            }
        }).then(result => {
            if (result.isConfirmed && result.value?.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: result.value.message,
                    timer: 2500,
                    showConfirmButton: false
                }).then(() => location.reload());
            }
        });
    });

    // ================================================================
    // TOMBOL REJECT MANAGER
    // ================================================================
    $('#btn-reject-manager').on('click', function() {
        Swal.fire({
            title: 'Tolak Dokumen (Final)?',
            input: 'textarea',
            inputLabel: 'Alasan Penolakan Manager',
            inputPlaceholder: 'Jelaskan alasan penolakan...',
            inputValidator: val => { if (!val) return 'Alasan wajib diisi!'; },
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: '<i class="fa fa-times"></i> Tolak Dokumen',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) kirimApproval('reject', result.value);
        });
    });

    // ================================================================
    // FUNGSI HELPER: Kirim Request Approve/Reject via AJAX
    // ================================================================
    function kirimApproval(action, reason) {
        Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: APPROVAL_URL,
            type: 'POST',
            data: { _token: CSRF_TOKEN, action: action, reason: reason },
            dataType: 'json',
            success: function(res) {
                Swal.fire({
                    icon: 'success', title: 'Berhasil!', text: res.message,
                    timer: 2000, showConfirmButton: false
                }).then(() => location.reload());
            },
            error: function(xhr) {
                var msg = xhr.responseJSON?.message ?? 'Terjadi kesalahan.';
                Swal.fire('Gagal!', msg, 'error');
            }
        });
    }
});
</script>
@endpush

@endsection