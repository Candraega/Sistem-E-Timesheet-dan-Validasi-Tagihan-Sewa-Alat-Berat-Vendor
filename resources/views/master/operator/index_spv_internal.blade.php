@extends('layouts.app')
@section('title', 'Data Operator Internal')
@section('header_title', 'Master Data Operator')

@section('content')
@php
    $internalVendorName = $internalVendorName ?? 'PT KPI (INTERNAL)';
@endphp

<div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
    <div>
        <h3 class="font-bold text-gray-800 text-xl tracking-tight">Manajemen Operator SPV</h3>
        <p class="text-sm text-gray-500">Operator eksternal bersifat read-only, sementara operator internal dapat di-CRUD oleh SPV.</p>
    </div>
<!-- 
    <div class="px-4 py-2 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-lg text-xs font-bold flex items-center shadow-sm">
        <i class="fa fa-info-circle mr-2"></i> Fokus Kelola Internal KPI
    </div> -->
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-8 items-start">
    @foreach($groupedOperators as $vendorName => $ops)
        @php
            $tableId = 'tbl_' . \Illuminate\Support\Str::slug($vendorName);
            $isInternalVendor = $vendorName === $internalVendorName;
        @endphp

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-50 flex justify-between items-center bg-white gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                        <i class="fa fa-building"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800 text-base md:text-lg uppercase">{{ $vendorName }}</h4>
                        <span class="text-[10px] md:text-xs text-gray-400 font-medium">Total: {{ $ops->count() }} Orang</span>
                    </div>
                </div>

                @if($isInternalVendor)
                    <button type="button" onclick="openModalAdd()"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-sm transition">
                        <i class="fa fa-plus-circle"></i>
                        Tambah Operator Internal
                    </button>
                @endif
            </div>

            <div class="p-0 overflow-x-auto">
                <table id="{{ $tableId }}" class="w-full text-sm text-left datatable-init">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider">
                        <tr>
                            <th class="py-3 px-3 w-10 text-center">No</th>
                            <th class="py-3 px-3">Nama Operator</th>
                            <th class="py-3 px-3">No. HP</th>
                            <th class="py-3 px-3">Lisensi</th>
                            <th class="py-3 px-3 w-28 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($ops as $index => $op)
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
                                <td class="py-3 px-3">
                                    <span class="font-bold text-gray-700 block">{{ $op->name }}</span>
                                </td>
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
                                <td class="py-3 px-3">
                                    <div class="flex flex-col gap-1">
                                        <div class="text-[10px] font-semibold text-green-700 bg-green-50 px-2 py-1 rounded border border-green-100 w-fit">
                                            SIO: {{ $op->sio_number ?? 'Belum ada' }}
                                        </div>
                                        <div class="text-[10px] font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100 w-fit">
                                            SIM: {{ $op->sim_number ?? 'Belum ada' }}
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <div class="flex justify-center gap-1 flex-wrap">
                                        @if(!empty($op->sio_photo))
                                            <button type="button"
                                                onclick="lihatDokumen('SIO', '{{ route('operators.document', ['id' => $op->id, 'type' => 'sio']) }}')"
                                                class="w-7 h-7 rounded bg-green-50 text-green-600 hover:text-white hover:bg-green-600 shadow-sm flex items-center justify-center transition"
                                                title="Lihat SIO">
                                                <i class="fa fa-id-card text-[10px]"></i>
                                            </button>
                                        @endif
                                        @if(!empty($op->sim_photo))
                                            <button type="button"
                                                onclick="lihatDokumen('SIM', '{{ route('operators.document', ['id' => $op->id, 'type' => 'sim']) }}')"
                                                class="w-7 h-7 rounded bg-blue-50 text-blue-600 hover:text-white hover:bg-blue-600 shadow-sm flex items-center justify-center transition"
                                                title="Lihat SIM">
                                                <i class="fa fa-id-card text-[10px]"></i>
                                            </button>
                                        @endif

                                        @if($isInternalVendor)
                                            <button type="button" onclick="editOperator(@js($op))"
                                                class="w-7 h-7 rounded bg-white border border-gray-200 text-yellow-500 hover:text-yellow-600 hover:border-yellow-300 shadow-sm flex items-center justify-center transition"
                                                title="Edit">
                                                <i class="fa fa-pencil-alt text-[10px]"></i>
                                            </button>
                                            <button type="button" onclick="deleteOperator({{ $op->id }})"
                                                class="w-7 h-7 rounded bg-white border border-gray-200 text-red-400 hover:text-red-600 hover:border-red-300 shadow-sm flex items-center justify-center transition"
                                                title="Hapus">
                                                <i class="fa fa-trash-alt text-[10px]"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-gray-400 font-bold">
                                    <div class="mb-3 text-3xl"><i class="fa fa-users text-gray-300"></i></div>
                                    Belum ada data operator pada vendor ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>

<div id="modalOperator" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all w-full max-w-4xl border border-gray-200">
                <div class="bg-blue-600 px-6 py-4 flex justify-between items-center" id="modalHeader">
                    <h3 class="text-lg font-bold text-white" id="modalTitle">
                        <i class="fa fa-user-plus mr-2"></i> Tambah Operator Internal
                    </h3>
                    <button type="button" onclick="closeModal()" class="text-blue-200 hover:text-white text-xl transition">&times;</button>
                </div>

                <form id="formOperator" onsubmit="submitForm(event)" enctype="multipart/form-data">
                    <input type="hidden" id="operator_id" name="id">

                    <div class="p-6 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-800 focus:ring-2 focus:ring-blue-500 outline-none" required placeholder="Nama operator">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No. Handphone</label>
                                <input type="text" id="phone" name="phone" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-800 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="0812...">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Operasional</label>
                                <select id="is_active" name="is_active" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-800 font-semibold focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer">
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100">
                                <h4 class="font-bold text-blue-700 text-sm border-b border-blue-200 pb-2 mb-3">
                                    <i class="fa fa-id-card mr-1"></i> Data SIO
                                </h4>
                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. SIO</label>
                                        <input type="text" id="sio_number" name="sio_number" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Nomor SIO">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Berlaku s/d</label>
                                        <input type="date" id="sio_expiry_date" name="sio_expiry_date" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:ring-2 focus:ring-blue-500 outline-none">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1">Upload Foto SIO</label>
                                    <input type="file" id="sio_photo" name="sio_photo" accept="image/*" class="w-full text-xs text-gray-600 file:cursor-pointer file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 border border-gray-300 rounded-lg cursor-pointer bg-white">
                                    <div id="sio_preview_msg" class="hidden mt-1 text-[11px] font-bold text-green-600">
                                        <i class="fa fa-check-circle mr-1"></i> File tersimpan (Upload untuk ganti)
                                    </div>
                                </div>
                            </div>

                            <div class="bg-green-50/50 p-4 rounded-xl border border-green-100">
                                <h4 class="font-bold text-green-700 text-sm border-b border-green-200 pb-2 mb-3">
                                    <i class="fa fa-id-badge mr-1"></i> Data SIM
                                </h4>
                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. SIM</label>
                                        <input type="text" id="sim_number" name="sim_number" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:ring-2 focus:ring-green-500 outline-none" placeholder="Nomor SIM">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Berlaku s/d</label>
                                        <input type="date" id="sim_expiry_date" name="sim_expiry_date" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:ring-2 focus:ring-green-500 outline-none">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1">Upload Foto SIM</label>
                                    <input type="file" id="sim_photo" name="sim_photo" accept="image/*" class="w-full text-xs text-gray-600 file:cursor-pointer file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:font-semibold file:bg-green-600 file:text-white hover:file:bg-green-700 border border-gray-300 rounded-lg cursor-pointer bg-white">
                                    <div id="sim_preview_msg" class="hidden mt-1 text-[11px] font-bold text-green-600">
                                        <i class="fa fa-check-circle mr-1"></i> File tersimpan (Upload untuk ganti)
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-200">
                        <button type="button" onclick="closeModal()" class="px-5 py-2 bg-white border border-gray-300 rounded-lg font-bold text-gray-600 hover:bg-gray-100 transition-all">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 shadow-md transition-all" id="btnSubmit">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modalDocument" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-80 transition-opacity backdrop-blur-sm" onclick="closeDocumentModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all w-full max-w-3xl border border-gray-200">
                <div class="bg-gray-800 px-4 py-3 flex justify-between items-center">
                    <h3 class="text-sm font-bold text-white" id="documentModalTitle">
                        <i class="fa fa-image mr-2"></i> Preview Dokumen
                    </h3>
                    <button type="button" onclick="closeDocumentModal()" class="text-gray-400 hover:text-white text-2xl leading-none transition">&times;</button>
                </div>

                <div class="p-4 bg-gray-100 flex justify-center items-center min-h-[300px] relative">
                    <div id="loadingDocument" class="absolute text-gray-500 font-bold flex flex-col items-center">
                        <i class="fa fa-spinner fa-spin text-3xl mb-2 text-blue-500"></i> Memuat gambar...
                    </div>

                    <img id="documentImage" src="" class="max-w-full max-h-[70vh] rounded-lg shadow-md relative z-10 hidden"
                         onload="this.classList.remove('hidden'); document.getElementById('loadingDocument').classList.add('hidden');"
                         onerror="this.classList.add('hidden'); document.getElementById('loadingDocument').innerHTML = '<span class=\'text-red-500\'><i class=\'fa fa-exclamation-triangle mr-1\'></i> Gagal memuat gambar.</span>';">
                </div>

                <div class="bg-white px-4 py-3 flex justify-end border-t border-gray-200 gap-2">
                    <a href="" id="btnDownloadDocument" target="_blank" class="px-4 py-2 bg-blue-50 text-blue-600 border border-blue-200 rounded-lg text-xs font-bold hover:bg-blue-100 transition-all">
                        <i class="fa fa-external-link-alt mr-1"></i> Buka Fullscreen
                    </a>
                    <button type="button" onclick="closeDocumentModal()" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-xs font-bold hover:bg-gray-900 shadow-md transition-all">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.datatable-init').DataTable({
            paging: true,
            pageLength: 5,
            lengthMenu: [5, 10, 25],
            searching: true,
            info: true,
            autoWidth: false,
            language: {
                search: "",
                searchPlaceholder: "Cari supir...",
                emptyTable: "Tidak ada data",
                info: "<span class='text-xs text-gray-400'>_START_-_END_ / _TOTAL_</span>",
                paginate: {
                    next: "<i class='fa fa-chevron-right text-xs'></i>",
                    previous: "<i class='fa fa-chevron-left text-xs'></i>"
                }
            },
            dom: '<"flex justify-between items-center px-4 py-2"f>t<"flex justify-between items-center px-4 py-2 bg-gray-50 border-t border-gray-100"ip>',
            initComplete: function() {
                $(this.api().table().container()).find('.dataTables_filter input').addClass('border border-gray-300 rounded-lg px-3 py-1 text-xs focus:ring-blue-500 focus:border-blue-500 w-40');
            }
        });
    });

    let saveMethod = 'add';

    function closeModal() {
        $('#modalOperator').addClass('hidden');
    }

    function openModalAdd() {
        saveMethod = 'add';
        $('#formOperator')[0].reset();
        $('#operator_id').val('');
        $('#is_active').val('1');
        $('#sio_photo').val('');
        $('#sim_photo').val('');
        $('#sio_preview_msg').addClass('hidden');
        $('#sim_preview_msg').addClass('hidden');
        $('#modalTitle').html('<i class="fa fa-user-plus mr-2"></i> Tambah Operator Internal');
        $('#modalHeader').removeClass('bg-gray-800').addClass('bg-blue-600');
        $('#btnSubmit').removeClass('bg-gray-800 hover:bg-black').addClass('bg-blue-600 hover:bg-blue-700').text('Simpan Baru');
        $('#modalOperator').removeClass('hidden');
    }

    function editOperator(data) {
        saveMethod = 'edit';
        $('#formOperator')[0].reset();
        $('#operator_id').val(data.id);
        $('#name').val(data.name);
        $('#phone').val(data.phone);
        $('#sio_number').val(data.sio_number);
        $('#sim_number').val(data.sim_number);
        if (data.sio_expiry_date) $('#sio_expiry_date').val(data.sio_expiry_date.substring(0, 10));
        if (data.sim_expiry_date) $('#sim_expiry_date').val(data.sim_expiry_date.substring(0, 10));
        $('#is_active').val((data.is_active == 1 || data.is_active == true) ? '1' : '0');
        $('#sio_photo').val('');
        $('#sim_photo').val('');
        data.sio_photo ? $('#sio_preview_msg').removeClass('hidden') : $('#sio_preview_msg').addClass('hidden');
        data.sim_photo ? $('#sim_preview_msg').removeClass('hidden') : $('#sim_preview_msg').addClass('hidden');
        $('#modalTitle').html('<i class="fa fa-edit mr-2"></i> Edit Operator Internal');
        $('#modalHeader').removeClass('bg-blue-600').addClass('bg-gray-800');
        $('#btnSubmit').removeClass('bg-blue-600 hover:bg-blue-700').addClass('bg-gray-800 hover:bg-black').text('Update Data');
        $('#modalOperator').removeClass('hidden');
    }

    function submitForm(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Menyimpan...',
            didOpen: () => Swal.showLoading()
        });

        let id = $('#operator_id').val();
        let url = saveMethod === 'add' ? "{{ route('operators.store') }}" : "{{ route('operators.update', ':id') }}".replace(':id', id);
        let formData = new FormData($('#formOperator')[0]);

        if (saveMethod === 'edit') {
            formData.append('_method', 'PUT');
        }
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'Accept': 'application/json'
            },
            success: function(res) {
                if (res.status === 'success') {
                    Swal.fire('Sukses!', res.message, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Gagal!', res.message, 'error');
                }
            },
            error: function(xhr) {
                let message = 'Terjadi kesalahan saat menyimpan data';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                Swal.fire('Error', message, 'error');
            }
        });
    }

    function deleteOperator(id) {
        Swal.fire({
            title: 'Hapus Operator?',
            text: 'Data operator internal beserta dokumennya akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menghapus...',
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "{{ route('operators.destroy', ':id') }}".replace(':id', id),
                    type: "POST",
                    data: {
                        _method: 'DELETE',
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        Swal.fire('Terhapus!', res.message, 'success').then(() => location.reload());
                    }
                });
            }
        });
    }

    function lihatDokumen(jenis, urlGambar) {
        $('#documentModalTitle').html('<i class="fa fa-id-card mr-2"></i> Foto ' + jenis);
        $('#btnDownloadDocument').attr('href', urlGambar);
        $('#documentImage').addClass('hidden').attr('src', '');
        $('#loadingDocument').removeClass('hidden').html('<i class="fa fa-spinner fa-spin text-3xl mb-2 text-blue-500"></i> Memuat gambar...');
        $('#documentImage').attr('src', urlGambar);
        $('#modalDocument').removeClass('hidden');
    }

    function closeDocumentModal() {
        $('#modalDocument').addClass('hidden');
        $('#documentImage').attr('src', '');
    }
</script>
@endpush
