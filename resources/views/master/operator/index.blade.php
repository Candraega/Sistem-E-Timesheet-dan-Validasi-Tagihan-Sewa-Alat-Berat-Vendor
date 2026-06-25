@extends('layouts.app')
@section('title', 'Master Operator')
@section('header_title', 'Master Data Operator')

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h3 class="font-bold text-gray-800 text-xl tracking-tight">Data Operator (Supir)</h3>
            <p class="text-sm text-gray-500">Kelola data legalitas supir yang akan bertugas di PT KPI.</p>
        </div>

        <button onclick="openModalAdd()"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg transition transform hover:-translate-y-0.5 flex items-center gap-2">
            <i class="fa fa-plus-circle"></i> Tambah Supir
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4">
            <table id="operatorTable" class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4">Nama Operator</th>
                        <th class="py-3 px-4">No. HP</th>
                        <th class="py-3 px-4">Legalitas (SIO/SIM)</th>
                        <th class="py-3 px-4 w-24 text-center">Status</th>
                        <th class="py-3 px-4 w-20 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                            @forelse($operators as $index => $op)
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
                                <tr class="hover:bg-blue-50/50 transition">
                                    <td class="py-3 px-4 text-center text-gray-400 font-mono text-xs">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 font-bold text-gray-700">{{ $op->name }}</td>
                            <td class="py-3 px-4 text-gray-600">
                                @if($waPhone)
                                    <a href="https://wa.me/{{ $waPhone }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 text-green-600 hover:text-green-700 font-semibold transition"
                                        title="Chat WhatsApp">
                                        <span>{{ $op->phone }}</span>
                                    </a>
                                @else
                                    <span>-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-col gap-1 text-[10px]">
                                    {{-- BAGIAN SIO --}}
                                    <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded border border-gray-200">
                                        <i class="fa fa-id-card mr-1 text-blue-400"></i> SIO: <span
                                            class="font-bold">{{ $op->sio_number ?? 'Belum ada' }}</span>

                                     {{-- TOMBOL LIHAT FOTO SIO LANGSUNG DI TABEL --}}
@if($op->sio_photo) 
    <button type="button" onclick="viewDocument('{{ route('operators.document', ['id' => $op->id, 'type' => 'sio']) }}', 'SIO: {{ $op->name }}')" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 ml-2 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100 transition shadow-sm text-[9px] uppercase tracking-wider">
        <i class="fa fa-eye"></i> Lihat SIO
    </button> 
@endif
                                    </span>

                                    {{-- BAGIAN SIM --}}
                                    <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded border border-gray-200">
                                        <i class="fa fa-id-badge mr-1 text-green-400"></i> SIM: <span
                                            class="font-bold">{{ $op->sim_number ?? 'Belum ada' }}</span>

                                    {{-- TOMBOL LIHAT FOTO SIM LANGSUNG DI TABEL --}}
@if($op->sim_photo) 
    <button type="button" onclick="viewDocument('{{ route('operators.document', ['id' => $op->id, 'type' => 'sim']) }}', 'SIM: {{ $op->name }}')" class="inline-flex items-center gap-1 text-green-600 hover:text-green-800 ml-2 bg-green-50 px-1.5 py-0.5 rounded border border-green-100 transition shadow-sm text-[9px] uppercase tracking-wider">
        <i class="fa fa-eye"></i> Lihat SIM
    </button> 
@endif
                                    </span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if ($op->is_active)
                                    <span
                                        class="inline-flex items-center justify-center w-16 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-700">Aktif</span>
                                @else
                                    <span
                                        class="inline-flex items-center justify-center w-16 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button onclick="editOperator({{ json_encode($op) }})"
                                        class="w-7 h-7 rounded-full bg-white border border-gray-200 text-yellow-500 hover:text-yellow-600 hover:border-yellow-300 shadow-sm flex items-center justify-center transition"
                                        title="Edit">
                                        <i class="fa fa-pencil-alt text-[10px]"></i>
                                    </button>
                                    <button onclick="deleteOperator({{ $op->id }})"
                                        class="w-7 h-7 rounded-full bg-white border border-gray-200 text-red-400 hover:text-red-600 hover:border-red-300 shadow-sm flex items-center justify-center transition"
                                        title="Hapus">
                                        <i class="fa fa-trash-alt text-[10px]"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 font-bold">
                                <div class="mb-3 text-3xl"><i class="fa fa-users text-gray-300"></i></div>
                                Belum ada data supir.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

   {{-- MODAL FORM (Dipakai buat Add & Edit) --}}
<div id="modalOperator" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            {{-- PERHATIKAN: max-w-lg diubah jadi max-w-4xl agar modal bisa melebar ke samping --}}
            <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all w-full max-w-4xl border border-gray-200">
                <div class="bg-blue-600 px-6 py-4 flex justify-between items-center" id="modalHeader">
                    <h3 class="text-lg font-bold text-white" id="modalTitle"><i class="fa fa-user mr-2"></i> Tambah Supir Baru</h3>
                    <button type="button" onclick="closeModal()" class="text-blue-200 hover:text-white text-xl transition">&times;</button>
                </div>
                
                <form id="formOperator" onsubmit="submitForm(event)" enctype="multipart/form-data">
                    <input type="hidden" id="operator_id" name="id">
                    
                    <div class="p-6 space-y-5"> 
                        
                        {{-- BARIS 1: Nama, HP, Status (Sejajar ke samping) --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-800 focus:ring-2 focus:ring-blue-500 outline-none" required placeholder="Nama supir">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No. Handphone</label>
                                <input type="text" id="phone" name="phone" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-800 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="0812...">
                            </div>
                            <div id="statusWrapper">
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Operasional</label>
                                <select id="is_active" name="is_active" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-800 font-semibold focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer">
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        {{-- BARIS 2: SIO (Kiri) & SIM (Kanan) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            
                            {{-- BOX SIO --}}
                            <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100">
                                <h4 class="font-bold text-blue-700 text-sm border-b border-blue-200 pb-2 mb-3"><i class="fa fa-id-card mr-1"></i> Data SIO</h4>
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
                                    <div id="sio_preview_msg" class="hidden mt-1 text-[11px] font-bold text-green-600"><i class="fa fa-check-circle mr-1"></i> File tersimpan (Upload untuk ganti)</div>
                                </div>
                            </div>

                            {{-- BOX SIM --}}
                            <div class="bg-green-50/50 p-4 rounded-xl border border-green-100">
                                <h4 class="font-bold text-green-700 text-sm border-b border-green-200 pb-2 mb-3"><i class="fa fa-id-badge mr-1"></i> Data SIM</h4>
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
                                    <div id="sim_preview_msg" class="hidden mt-1 text-[11px] font-bold text-green-600"><i class="fa fa-check-circle mr-1"></i> File tersimpan (Upload untuk ganti)</div>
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

{{-- MODAL VIEW DOKUMEN (POPUP FOTO) --}}
<div id="modalDocument" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-80 transition-opacity backdrop-blur-sm" onclick="closeDocumentModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all w-full max-w-3xl border border-gray-200">
                
                {{-- Header Modal --}}
                <div class="bg-gray-800 px-4 py-3 flex justify-between items-center">
                    <h3 class="text-sm font-bold text-white" id="documentModalTitle"><i class="fa fa-image mr-2"></i> Preview Dokumen</h3>
                    <button type="button" onclick="closeDocumentModal()" class="text-gray-400 hover:text-white text-2xl leading-none transition">&times;</button>
                </div>
                
                {{-- Area Gambar --}}
                <div class="p-4 bg-gray-100 flex justify-center items-center min-h-[300px] relative">
                    {{-- Animasi Loading --}}
                    <div id="loadingDocument" class="absolute text-gray-500 font-bold flex flex-col items-center">
                        <i class="fa fa-spinner fa-spin text-3xl mb-2 text-blue-500"></i> Memuat gambar...
                    </div>
                    
                    {{-- Gambar Asli (Otomatis menghilangkan loading saat selesai dimuat) --}}
                    <img id="documentImage" src="" class="max-w-full max-h-[70vh] rounded-lg shadow-md relative z-10 hidden" 
                         onload="this.classList.remove('hidden'); document.getElementById('loadingDocument').classList.add('hidden');" 
                         onerror="this.classList.add('hidden'); document.getElementById('loadingDocument').innerHTML = '<span class=\'text-red-500\'><i class=\'fa fa-exclamation-triangle mr-1\'></i> Gagal memuat gambar.</span>';">
                </div>
                
                {{-- Footer Modal --}}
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
            $('#operatorTable').DataTable({
                "pageLength": 10,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Cari nama supir..."
                },
                "dom": '<"flex justify-between items-center px-4 py-2"f>t<"flex justify-between items-center px-4 py-2 bg-gray-50 border-t border-gray-100"ip>',
                "initComplete": function() {
                    $(this.api().table().container()).find('.dataTables_filter input').addClass(
                        'border border-gray-300 rounded-lg px-3 py-1 text-xs w-64');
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

            // Reset File Input & Pesan Preview
            $('#sio_photo').val('');
            $('#sim_photo').val('');
            $('#sio_preview_msg').addClass('hidden');
            $('#sim_preview_msg').addClass('hidden');

            $('#modalTitle').html('<i class="fa fa-user-plus mr-2"></i> Tambah Supir Baru');
            $('#modalHeader').removeClass('bg-gray-800').addClass('bg-blue-600');
            $('#btnSubmit').removeClass('bg-gray-800 hover:bg-black').addClass('bg-blue-600 hover:bg-blue-700').text(
                'Simpan Baru');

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
    
    if(data.sio_expiry_date) $('#sio_expiry_date').val(data.sio_expiry_date.substring(0,10));
    if(data.sim_expiry_date) $('#sim_expiry_date').val(data.sim_expiry_date.substring(0,10));

    let statusValue = (data.is_active == 1 || data.is_active == true) ? '1' : '0';
    $('#is_active').val(statusValue); 
    $('#sio_photo').val('');
    $('#sim_photo').val('');
    if (data.sio_photo) { $('#sio_preview_msg').removeClass('hidden'); } else { $('#sio_preview_msg').addClass('hidden'); }
    if (data.sim_photo) { $('#sim_preview_msg').removeClass('hidden'); } else { $('#sim_preview_msg').addClass('hidden'); }
    
    $('#modalTitle').html('<i class="fa fa-edit mr-2"></i> Edit Data Supir');
    $('#modalHeader').removeClass('bg-blue-600').addClass('bg-gray-800');
    $('#btnSubmit').removeClass('bg-blue-600 hover:bg-blue-700').addClass('bg-gray-800 hover:bg-black').text('Update Data');
    
    $('#modalOperator').removeClass('hidden');
}

        function submitForm(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Menyimpan...',
                didOpen: () => {
                    Swal.showLoading()
                }
            });

            let id = $('#operator_id').val();
            let url = saveMethod === 'add' ? "{{ route('operators.store') }}" : "{{ route('operators.update', ':id') }}"
                .replace(':id', id);

            // JURUS AJAX UNTUK NGIRIM FILE (FORMDATA)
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
                }, // Pastikan header untuk response JSON
                success: function(res) {
                    if (res.status === 'success') {
                        Swal.fire('Sukses!', res.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal!', res.message, 'error');
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    Swal.fire('Error', 'Terjadi kesalahan saat mengunggah data/file', 'error');
                }
            });
        }

        function deleteOperator(id) {
            Swal.fire({
                title: 'Hapus Supir?',
                text: "Data supir beserta foto SIO/SIM akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus...',
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                    $.ajax({
                        url: "{{ route('operators.destroy', ':id') }}".replace(':id', id),
                        type: "POST",
                        data: {
                            _method: 'DELETE',
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            Swal.fire('Terhapus!', res.message, 'success').then(() => location
                        .reload());
                        }
                    });
                }
            });
        }
function viewDocument(url, title) {
    $('#documentModalTitle').html('<i class="fa fa-id-card mr-2"></i> ' + title);
    $('#btnDownloadDocument').attr('href', url);
    $('#documentImage').addClass('hidden').attr('src', '');
    $('#loadingDocument').removeClass('hidden').html('<i class="fa fa-spinner fa-spin text-3xl mb-2 text-blue-500"></i> Memuat gambar...');
    $('#documentImage').attr('src', url);
    
    // Tampilkan Modalnya
    $('#modalDocument').removeClass('hidden');
}

function closeDocumentModal() {
    $('#modalDocument').addClass('hidden');
    $('#documentImage').attr('src', ''); 
}
    </script>
@endpush
