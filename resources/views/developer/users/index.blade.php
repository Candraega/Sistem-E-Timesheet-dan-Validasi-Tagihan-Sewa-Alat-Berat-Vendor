@extends('layouts.app')
@section('title', 'User Management')
@section('header_title', 'Kelola Akun Sistem')

@section('content')

{{-- PAGE HEADER --}}
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h3 class="font-bold text-gray-800 text-xl tracking-tight">Manajemen Akun (User)</h3>
        <p class="text-sm text-gray-500">Hak akses eksklusif Developer. Tambah, edit, atau hapus akun pengguna.</p>
    </div>
    
    <button onclick="openModal('add')" class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg transition transform hover:-translate-y-0.5 flex items-center gap-2">
        <i class="fa fa-user-plus"></i> Tambah Akun Baru
    </button>
</div>

{{-- ALERT SUCCESS/ERROR --}}
@if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded shadow-sm">
        <div class="flex items-center">
            <i class="fa fa-check-circle text-green-500 mr-3 text-lg"></i>
            <p class="text-green-700 font-bold text-sm">{{ session('success') }}</p>
        </div>
    </div>
@endif
@if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded shadow-sm">
        <div class="flex items-center">
            <i class="fa fa-exclamation-triangle text-red-500 mr-3 text-lg"></i>
            <p class="text-red-700 font-bold text-sm">{{ session('error') }}</p>
        </div>
    </div>
@endif

{{-- TABEL USERS --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-0 overflow-x-auto">
        <table class="w-full text-sm text-left datatable-init">
            <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider">
                <tr>
                    <th class="py-3 px-4 w-12 text-center">No</th>
                    <th class="py-3 px-4">Informasi Akun</th>
                    <th class="py-3 px-4 text-center w-32">Role (Akses)</th>
                    <th class="py-3 px-4">Instansi / Vendor</th>
                    <th class="py-3 px-4 w-24 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($users as $index => $u)
                    <tr class="hover:bg-blue-50/50 transition">
                        <td class="py-3 px-4 text-center text-gray-400 font-mono text-xs">{{ $index + 1 }}</td>
                        
                        <td class="py-3 px-4">
                            <span class="font-bold text-gray-800 block text-base">{{ $u->name }}</span>
                            <span class="text-xs text-gray-500 block mt-0.5"><i class="fa fa-envelope mr-1 text-gray-400"></i> {{ $u->email }}</span>
                        </td>

                        <td class="py-3 px-4 text-center">
                            @if($u->role == 'developer')
                                <span class="bg-gray-800 text-white px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest shadow-sm">Developer</span>
                            @elseif($u->role == 'manager')
                                <span class="bg-purple-100 text-purple-700 border border-purple-200 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest">Manager</span>
                            @elseif($u->role == 'spv')
                                <span class="bg-blue-100 text-blue-700 border border-blue-200 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest">Supervisor</span>
                            @elseif($u->role == 'vendor')
                                <span class="bg-yellow-100 text-yellow-700 border border-yellow-200 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest">Vendor</span>
                            @else
                                <span class="bg-green-100 text-green-700 border border-green-200 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest">Foreman</span>
                            @endif
                        </td>

                        <td class="py-3 px-4">
                            @if($u->role == 'vendor')
                                <span class="font-bold text-gray-700 text-xs uppercase"><i class="fa fa-building text-yellow-500 mr-1"></i> {{ $u->vendor ? $u->vendor->name : 'N/A' }}</span>
                            @else
                                <span class="text-xs text-gray-400 italic">Internal PT KPI</span>
                            @endif
                        </td>

                        <td class="py-3 px-4 text-right">
                            <div class="flex justify-end gap-1">
                                <button onclick="openModal('edit', {{ json_encode($u) }})" class="w-8 h-8 rounded bg-white border border-gray-200 text-blue-500 hover:text-white hover:bg-blue-500 hover:border-blue-500 shadow-sm flex items-center justify-center transition" title="Edit Akun">
                                    <i class="fa fa-pencil-alt text-xs"></i>
                                </button>
                                
                                {{-- Cegah tombol hapus untuk akun sendiri --}}
                                @if(auth()->user()->id !== $u->id)
                                <form action="{{ route('developer.users.destroy', $u->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded bg-white border border-gray-200 text-red-500 hover:text-white hover:bg-red-500 hover:border-red-500 shadow-sm flex items-center justify-center transition" title="Hapus Akun">
                                        <i class="fa fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH/EDIT USER --}}
<div id="modalUser" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black bg-opacity-50 p-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden flex flex-col transform transition-all">
        
        <div class="px-6 py-4 bg-gray-800 text-white flex justify-between items-center">
            <h3 class="font-bold text-lg" id="modalTitle"><i class="fa fa-user-plus mr-2"></i> Tambah Akun Baru</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-white text-2xl font-bold transition">&times;</button>
        </div>
        
        <form id="formUser" method="POST" action="{{ route('developer.users.store') }}" class="p-6">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            
            <div class="space-y-4">
                {{-- Nama Lengkap --}}
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Contoh: Budi Santoso">
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" required class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Contoh: budi@krakataupipe.com">
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Password <span id="pwdReq" class="text-red-500">*</span></label>
                    <input type="password" name="password" id="password" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Minimal 6 karakter">
                    <p id="pwdHelp" class="text-[10px] text-gray-400 mt-1 hidden"><i class="fa fa-info-circle"></i> Kosongkan jika tidak ingin mengubah password lama.</p>
                </div>

                {{-- Role --}}
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Role Akses <span class="text-red-500">*</span></label>
                    <select name="role" id="role" required class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm font-bold text-gray-700 cursor-pointer">
                        <option value="">-- Pilih Akses Level --</option>
                        <option value="developer">Developer (Super Admin)</option>
                        <option value="manager">Manager</option>
                        <option value="spv">Supervisor</option>
                        <option value="foreman">Foreman</option>
                        <option value="vendor">Vendor (Partner)</option>
                    </select>
                </div>

                {{-- Dropdown Vendor (Disembunyikan default) --}}
                <div id="vendorWrapper" class="hidden bg-yellow-50 p-3 rounded-lg border border-yellow-200">
                    <label class="block text-xs font-bold text-yellow-800 uppercase tracking-wider mb-1"><i class="fa fa-building mr-1"></i> Pilih Instansi Vendor <span class="text-red-500">*</span></label>
                    <select name="vendor_id" id="vendor_id" class="w-full border-yellow-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 shadow-sm bg-white">
                        <option value="">-- Pilih Data Vendor --</option>
                        @foreach($vendors as $v)
                            <option value="{{ $v->id }}">{{ $v->name }}</option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-yellow-600 mt-1">Akun ini akan otomatis tertaut ke data Dashboard Vendor terkait.</p>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-2 border-t border-gray-100 pt-4">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg hover:bg-gray-50 transition shadow-sm">Batal</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition shadow-md flex items-center gap-2">
                    <i class="fa fa-save"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.datatable-init').DataTable({
            "language": {
                "search": "",
                "searchPlaceholder": "Cari nama atau email...",
                "emptyTable": "Belum ada akun terdaftar",
            },
            "dom": '<"flex justify-between items-center px-4 py-3"f>t<"flex justify-between items-center px-4 py-3 bg-gray-50 border-t border-gray-100"ip>',
            "initComplete": function() {
                $(this.api().table().container()).find('.dataTables_filter input').addClass('border border-gray-300 rounded-lg px-3 py-1.5 text-xs focus:ring-blue-500 focus:border-blue-500 w-64');
            }
        });

        // LOGIC MUNCULIN DROPDOWN VENDOR
        $('#role').change(function() {
            if ($(this).val() === 'vendor') {
                $('#vendorWrapper').slideDown(200);
                $('#vendor_id').prop('required', true);
            } else {
                $('#vendorWrapper').slideUp(200);
                $('#vendor_id').prop('required', false).val('');
            }
        });
    });

    function openModal(mode, data = null) {
        let form = $('#formUser');
        
        if (mode === 'add') {
            $('#modalTitle').html('<i class="fa fa-user-plus mr-2"></i> Tambah Akun Baru');
            form.attr('action', '{{ route('developer.users.store') }}');
            $('#formMethod').val('POST');
            
            // Reset Form
            $('#name').val('');
            $('#email').val('');
            $('#password').prop('required', true).val('');
            $('#role').val('').trigger('change');
            
            $('#pwdReq').show();
            $('#pwdHelp').hide();
        } else {
            $('#modalTitle').html('<i class="fa fa-user-edit mr-2"></i> Edit Data Akun');
            form.attr('action', `/developer/users/${data.id}`);
            $('#formMethod').val('PUT');
            
            // Isi Form
            $('#name').val(data.name);
            $('#email').val(data.email);
            $('#password').prop('required', false).val('');
            
            // Set Role dan pancing event onchange
            $('#role').val(data.role).trigger('change');
            
            // Set Vendor kalau rolenya vendor
            if (data.role === 'vendor' && data.vendor_id) {
                $('#vendor_id').val(data.vendor_id);
            }
            
            $('#pwdReq').hide();
            $('#pwdHelp').show();
        }

        $('#modalUser').removeClass('hidden');
    }

    function closeModal() {
        $('#modalUser').addClass('hidden');
    }
</script>
@endpush