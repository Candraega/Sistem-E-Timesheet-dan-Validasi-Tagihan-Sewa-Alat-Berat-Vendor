@extends('layouts.app')
@section('title', 'Vendor Management')
@section('header_title', 'Kelola Vendor')

@section('content')

<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h3 class="font-bold text-gray-800 text-xl tracking-tight">Manajemen Vendor</h3>
        <p class="text-sm text-gray-500">Akses untuk Developer dan Supervisor. Kelola data partner vendor yang dipakai akun, unit, operator, dan dokumen operasional.</p>
    </div>

    <button onclick="openVendorModal('add')" class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg transition transform hover:-translate-y-0.5 flex items-center gap-2">
        <i class="fa fa-plus"></i> Tambah Vendor
    </button>
</div>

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

@if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded shadow-sm">
        <div class="flex items-start">
            <i class="fa fa-circle-xmark text-red-500 mr-3 text-lg mt-0.5"></i>
            <div>
                <p class="text-red-700 font-bold text-sm">Data vendor belum berhasil disimpan.</p>
                <ul class="text-red-600 text-xs mt-2 space-y-1 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs uppercase tracking-widest text-gray-400 font-bold">Total Vendor</p>
        <p class="text-2xl font-extrabold text-gray-800 mt-2">{{ $vendors->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-green-100 shadow-sm p-4">
        <p class="text-xs uppercase tracking-widest text-green-500 font-bold">Status Aktif</p>
        <p class="text-2xl font-extrabold text-green-700 mt-2">{{ $vendors->where('status', 'active')->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-yellow-100 shadow-sm p-4">
        <p class="text-xs uppercase tracking-widest text-yellow-500 font-bold">Tidak Aktif</p>
        <p class="text-2xl font-extrabold text-yellow-700 mt-2">{{ $vendors->where('status', 'inactive')->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-red-100 shadow-sm p-4">
        <p class="text-xs uppercase tracking-widest text-red-500 font-bold">Blacklist</p>
        <p class="text-2xl font-extrabold text-red-700 mt-2">{{ $vendors->where('status', 'blacklist')->count() }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-0 overflow-x-auto">
        <table class="w-full text-sm text-left datatable-init">
            <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider">
                <tr>
                    <th class="py-3 px-4 w-12 text-center">No</th>
                    <th class="py-3 px-4">Vendor</th>
                    <th class="py-3 px-4">Kontak</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-center">Relasi Data</th>
                    <th class="py-3 px-4 w-24 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($vendors as $index => $vendor)
                    @php
                        $vendorPayload = [
                            'id' => $vendor->id,
                            'name' => $vendor->name,
                            'address' => $vendor->address,
                            'phone' => $vendor->phone,
                            'pic_name' => $vendor->pic_name,
                            'bank_name' => $vendor->bank_name,
                            'bank_account' => $vendor->bank_account,
                            'status' => $vendor->status,
                        ];
                    @endphp
                    <tr class="hover:bg-blue-50/50 transition">
                        <td class="py-3 px-4 text-center text-gray-400 font-mono text-xs">{{ $index + 1 }}</td>
                        <td class="py-3 px-4">
                            <span class="font-bold text-gray-800 block text-base">{{ $vendor->name }}</span>
                            <span class="text-xs text-gray-500 block mt-0.5">
                                <i class="fa fa-location-dot mr-1 text-gray-400"></i>
                                {{ $vendor->address ?: 'Alamat belum diisi' }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-semibold text-gray-700 text-xs block">
                                <i class="fa fa-user-tie text-gray-400 mr-1"></i>
                                {{ $vendor->pic_name ?: 'PIC belum diisi' }}
                            </span>
                            <span class="text-xs text-gray-500 block mt-1">
                                <i class="fa fa-phone text-gray-400 mr-1"></i>
                                {{ $vendor->phone ?: '-' }}
                            </span>
                            <span class="text-xs text-gray-400 block mt-1">
                                <i class="fa fa-building-columns text-gray-400 mr-1"></i>
                                {{ $vendor->bank_name ?: '-' }}{{ $vendor->bank_account ? ' / ' . $vendor->bank_account : '' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($vendor->status === 'active')
                                <span class="bg-green-100 text-green-700 border border-green-200 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest">Active</span>
                            @elseif($vendor->status === 'inactive')
                                <span class="bg-yellow-100 text-yellow-700 border border-yellow-200 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest">Inactive</span>
                            @else
                                <span class="bg-red-100 text-red-700 border border-red-200 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest">Blacklist</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <div class="grid grid-cols-2 gap-2 text-[11px] text-gray-600">
                                <span class="bg-gray-50 border border-gray-200 rounded-lg px-2 py-1">Akun: {{ $vendor->users_count }}</span>
                                <span class="bg-gray-50 border border-gray-200 rounded-lg px-2 py-1">Unit: {{ $vendor->heavy_equipments_count }}</span>
                                <span class="bg-gray-50 border border-gray-200 rounded-lg px-2 py-1">Operator: {{ $vendor->operators_count }}</span>
                                <span class="bg-gray-50 border border-gray-200 rounded-lg px-2 py-1">PO: {{ $vendor->purchase_orders_count }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="flex justify-end gap-1">
                                <button onclick='openVendorModal("edit", @json($vendorPayload))' class="w-8 h-8 rounded bg-white border border-gray-200 text-blue-500 hover:text-white hover:bg-blue-500 hover:border-blue-500 shadow-sm flex items-center justify-center transition" title="Edit Vendor">
                                    <i class="fa fa-pencil-alt text-xs"></i>
                                </button>
                                <form action="{{ route('developer.vendors.destroy', $vendor->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus vendor ini? Pastikan tidak ada data yang masih terhubung.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded bg-white border border-gray-200 text-red-500 hover:text-white hover:bg-red-500 hover:border-red-500 shadow-sm flex items-center justify-center transition" title="Hapus Vendor">
                                        <i class="fa fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="modalVendor" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black bg-opacity-50 p-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col transform transition-all">
        <div class="px-6 py-4 bg-gray-800 text-white flex justify-between items-center">
            <h3 class="font-bold text-lg" id="modalVendorTitle"><i class="fa fa-building mr-2"></i> Tambah Vendor</h3>
            <button onclick="closeVendorModal()" class="text-gray-400 hover:text-white text-2xl font-bold transition">&times;</button>
        </div>

        <form id="formVendor" method="POST" action="{{ route('developer.vendors.store') }}" class="p-6">
            @csrf
            <input type="hidden" name="_method" id="vendorFormMethod" value="POST">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Nama Vendor <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="vendor_name" required class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Contoh: PT Traktor Nusantara">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Alamat</label>
                    <input type="text" name="address" id="vendor_address" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Alamat vendor">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" id="vendor_phone" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Kontak vendor">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">PIC Vendor</label>
                    <input type="text" name="pic_name" id="vendor_pic_name" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Nama penanggung jawab">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Nama Bank</label>
                    <input type="text" name="bank_name" id="vendor_bank_name" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Contoh: BCA">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">No. Rekening</label>
                    <input type="text" name="bank_account" id="vendor_bank_account" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Nomor rekening vendor">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" id="vendor_status" required class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm font-bold text-gray-700 cursor-pointer">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="blacklist">Blacklist</option>
                    </select>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-2 border-t border-gray-100 pt-4">
                <button type="button" onclick="closeVendorModal()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg hover:bg-gray-50 transition shadow-sm">Batal</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition shadow-md flex items-center gap-2">
                    <i class="fa fa-save"></i> Simpan Vendor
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
            language: {
                search: "",
                searchPlaceholder: "Cari vendor atau PIC...",
                emptyTable: "Belum ada vendor terdaftar",
            },
            dom: '<"flex justify-between items-center px-4 py-3"f>t<"flex justify-between items-center px-4 py-3 bg-gray-50 border-t border-gray-100"ip>',
            initComplete: function() {
                $(this.api().table().container()).find('.dataTables_filter input').addClass('border border-gray-300 rounded-lg px-3 py-1.5 text-xs focus:ring-blue-500 focus:border-blue-500 w-64');
            }
        });
    });

    function openVendorModal(mode, data = null) {
        const form = $('#formVendor');

        if (mode === 'add') {
            $('#modalVendorTitle').html('<i class="fa fa-building mr-2"></i> Tambah Vendor');
            form.attr('action', '{{ route('developer.vendors.store') }}');
            $('#vendorFormMethod').val('POST');

            $('#vendor_name').val('');
            $('#vendor_address').val('');
            $('#vendor_phone').val('');
            $('#vendor_pic_name').val('');
            $('#vendor_bank_name').val('');
            $('#vendor_bank_account').val('');
            $('#vendor_status').val('active');
        } else {
            $('#modalVendorTitle').html('<i class="fa fa-pen-to-square mr-2"></i> Edit Vendor');
            form.attr('action', `/developer/vendors/${data.id}`);
            $('#vendorFormMethod').val('PUT');

            $('#vendor_name').val(data.name || '');
            $('#vendor_address').val(data.address || '');
            $('#vendor_phone').val(data.phone || '');
            $('#vendor_pic_name').val(data.pic_name || '');
            $('#vendor_bank_name').val(data.bank_name || '');
            $('#vendor_bank_account').val(data.bank_account || '');
            $('#vendor_status').val(data.status || 'active');
        }

        $('#modalVendor').removeClass('hidden');
    }

    function closeVendorModal() {
        $('#modalVendor').addClass('hidden');
    }
</script>
@endpush
