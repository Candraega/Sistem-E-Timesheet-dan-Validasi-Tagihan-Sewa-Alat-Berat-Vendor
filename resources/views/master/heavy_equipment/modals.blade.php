{{-- ========================================== --}}
{{-- 1. MODAL BATCH ADD (INPUT MASSAL) --}}
{{-- ========================================== --}}
<div id="modalBatch" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all w-full max-w-4xl border border-gray-200">

                {{-- Header --}}
                <div class="bg-blue-600 px-6 py-4 flex justify-between items-center shadow-md">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fa fa-layer-group"></i> Input Massal Unit
                    </h3>
                    <button type="button" onclick="closeModal('modalBatch')" class="text-blue-200 hover:text-white text-2xl transition">&times;</button>
                </div>

                {{-- Form --}}
                <form id="formBatch" onsubmit="submitBatch(event)">
                    <div class="p-6 max-h-[75vh] overflow-y-auto custom-scrollbar">

                        {{-- Config Group --}}
                        <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-5 mb-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                
                                {{-- 1. Kategori --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kategori Alat <span class="text-red-500">*</span></label>
                                    <input type="text" name="kategori_batch" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 font-bold text-gray-700 shadow-sm" placeholder="Contoh: Excavator PC200" required>
                                </div>

                                {{-- 2. Harga Sewa --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Harga Sewa (Per Jam) <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 font-bold">Rp</span>
                                        </div>
                                        <input type="text" name="harga_batch" class="input-currency w-full pl-10 rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 font-bold text-gray-700 shadow-sm" placeholder="0" required>
                                    </div>
                                </div>

                                {{-- 3. Vendor (TIDAK REQUIRED) --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Vendor Pemilik</label>
                                    {{-- Hapus attribute 'required' --}}
                                    <select name="vendor_id" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-gray-700 font-bold shadow-sm">
                                        <option value="">-- Milik Sendiri (Internal) --</option>
                                        @foreach($vendors as $v)
                                            <option value="{{ $v->id }}">{{ $v->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>

                        {{-- Dynamic Table --}}
                        <div class="flex justify-between items-end mb-2">
                            <h4 class="font-bold text-gray-700 text-sm">Daftar Unit:</h4>
                            <button type="button" onclick="addBatchRow()" class="text-xs bg-blue-50 text-blue-600 px-3 py-1 rounded-full font-bold hover:bg-blue-100 transition">
                                <i class="fa fa-plus mr-1"></i> Tambah Baris
                            </button>
                        </div>

                        <div class="border border-gray-200 rounded-lg overflow-hidden mb-3 shadow-sm">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-gray-100 text-gray-600 font-bold border-b border-gray-200">
                                    <tr>
                                        <th class="p-3 w-5/12 text-xs uppercase">Kode Unit / Nopol <span class="text-red-500">*</span></th>
                                        <th class="p-3 w-2/12 text-xs uppercase">Status</th>
                                        <th class="p-3 w-10 text-center"><i class="fa fa-trash"></i></th>
                                    </tr>
                                </thead>
                                <tbody id="batchContainer" class="divide-y divide-gray-100 bg-white"></tbody>
                            </table>
                        </div>

                        <div class="text-center">
                            <button type="button" onclick="addBatchRow()" class="w-full py-3 border-2 border-dashed border-gray-300 text-gray-400 font-bold rounded-lg hover:border-blue-400 hover:text-blue-600 hover:bg-blue-50 transition duration-200">
                                <i class="fa fa-plus-circle text-lg"></i> Tambah Baris Unit Lagi
                            </button>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-100 rounded-b-xl">
                        <button type="button" onclick="closeModal('modalBatch')" class="px-5 py-2.5 bg-white text-gray-700 border border-gray-300 rounded-lg font-bold hover:bg-gray-50 transition shadow-sm">Batal</button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 flex items-center gap-2">
                            <i class="fa fa-save"></i> Simpan Semua
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- 2. MODAL EDIT SINGLE --}}
{{-- ========================================== --}}
<div id="modalEdit" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all w-full max-w-lg border border-gray-200">
                <div class="bg-gray-800 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white"><i class="fa fa-edit mr-2"></i> Edit Data Unit</h3>
                    <button type="button" onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-white text-xl transition">&times;</button>
                </div>
                <form id="formEdit" onsubmit="submitEdit(event)">
                    <input type="hidden" id="edit_id">
                    <div class="p-6 space-y-5">
                        
                        {{-- Kode Unit --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kode Unit</label>
                            <input type="text" id="edit_code" name="unit_code" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 font-bold" required>
                        </div>

                        {{-- Kategori --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kategori</label>
                            <input type="text" id="edit_category" name="category" class="w-full rounded-lg border-gray-300 focus:ring-blue-500" required>
                        </div>

                        {{-- Vendor (Dropdown) - TIDAK REQUIRED --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Vendor Pemilik</label>
                            <select name="vendor_id" id="edit_vendor_id" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 font-bold text-gray-700">
                                <option value="">-- Milik Sendiri (Internal) --</option>
                                @foreach($vendors as $v)
                                    <option value="{{ $v->id }}">{{ $v->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Operator --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Operator Default</label>
                            <input type="text" id="edit_operator" name="operator" class="w-full rounded-lg border-gray-300 focus:ring-blue-500" placeholder="Nama Operator">
                        </div>

                        {{-- Harga Sewa --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Harga Sewa</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-bold">Rp</span>
                                <input type="text" id="edit_price" name="price" class="input-currency w-full pl-10 rounded-lg border-gray-300 focus:ring-blue-500 font-bold" required>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Status</label>
                            <select id="edit_status" name="status" class="w-full rounded-lg border-gray-300 focus:ring-blue-500">
                                <option value="active">Active</option>
                                <option value="breakdown">Breakdown</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-100">
                        <button type="button" onclick="closeModal('modalEdit')" class="px-4 py-2 bg-white border border-gray-300 rounded-lg font-bold text-gray-600">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded-lg font-bold hover:bg-black">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- 3. JAVASCRIPT LOGIC --}}
{{-- ========================================== --}}
@push('scripts')
    <script>
        $(document).ready(function () {
            $(document).on('keyup', '.input-currency', function (e) {
                let val = $(this).val().replace(/[^0-9]/g, '');
                $(this).val(val.replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            });
        });

        window.closeModal = function (id) {
            $('#' + id).addClass('hidden');
        }

        window.openModalBatch = function () {
            $('#formBatch')[0].reset();
            $('#batchContainer').empty();
            addBatchRow();
            addBatchRow();
            $('#modalBatch').removeClass('hidden');
        }

        window.addBatchRow = function () {
            let idx = Date.now() + Math.floor(Math.random() * 1000);
            let html = `
    <tr class="batch-row group hover:bg-blue-50 transition">
        <td class="p-2">
            <input type="text" name="items[${idx}][unit_code]" class="w-full rounded-lg border-gray-300 text-sm focus:ring-blue-500 uppercase font-bold" placeholder="Contoh: DT-05" required>
        </td>
        <td class="p-2">
            <select name="items[${idx}][status]" class="w-full rounded-lg border-gray-300 text-sm focus:ring-blue-500">
                <option value="active">Active</option>
                <option value="maintenance">Maint</option>
                <option value="breakdown">Rusak</option>
            </select>
        </td>
        <td class="p-2 text-center">
            <button type="button" onclick="$(this).closest('tr').remove()" class="text-gray-300 hover:text-red-500 transition"><i class="fa fa-times-circle text-xl"></i></button>
        </td>
    </tr>
`;
            $('#batchContainer').append(html);
        }

        window.submitBatch = function (e) {
            e.preventDefault();
            if ($('.batch-row').length === 0) {
                Swal.fire('Warning', 'Tambahkan minimal satu unit!', 'warning');
                return;
            }
            Swal.fire({
                title: 'Simpan Data?', icon: 'question', showCancelButton: true, confirmButtonText: 'Ya, Simpan'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Menyimpan...', didOpen: () => { Swal.showLoading() } });
                    $.ajax({
                        url: "{{ route('units.store_batch') }}",
                        type: "POST",
                        data: $('#formBatch').serialize() + "&_token={{ csrf_token() }}",
                        success: function (res) {
                            if (res.status == 'success') Swal.fire('Sukses', res.message, 'success').then(() => location.reload());
                            else Swal.fire('Gagal', res.message, 'error');
                        },
                        error: function () { Swal.fire('Error', 'Terjadi kesalahan server.', 'error'); }
                    });
                }
            });
        }

        window.editSingle = function (data) {
            $('#edit_id').val(data.id);
            $('#edit_code').val(data.unit_code);
            $('#edit_category').val(data.category);
            $('#edit_status').val(data.status);
            
            // Isi Vendor Dropdown
            $('#edit_vendor_id').val(data.vendor_id).trigger('change');

            let priceVal = data.price_per_hour || 0;
            let price = Math.floor(priceVal).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            $('#edit_price').val(price);
            
            $('#modalEdit').removeClass('hidden');
        }

        window.submitEdit = function (e) {
            e.preventDefault();
            let id = $('#edit_id').val();
            let url = "{{ route('units.update', ':id') }}".replace(':id', id);
            Swal.fire({ title: 'Mengupdate...', didOpen: () => { Swal.showLoading() } });
            $.ajax({
                url: url, type: "POST",
                data: $('#formEdit').serialize() + "&_method=PUT&_token={{ csrf_token() }}",
                success: function (res) { Swal.fire('Sukses', res.message, 'success').then(() => location.reload()); },
                error: function () { Swal.fire('Error', 'Gagal update data', 'error'); }
            });
        }

        window.deleteUnit = function (id) {
            Swal.fire({
                title: 'Hapus Unit?', text: "Data tidak bisa kembali!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Menghapus...', didOpen: () => { Swal.showLoading() } });
                    $.ajax({
                        url: "{{ route('units.destroy', ':id') }}".replace(':id', id),
                        type: "POST",
                        data: { _method: 'DELETE', _token: "{{ csrf_token() }}" },
                        success: function (res) { Swal.fire('Terhapus!', res.message, 'success').then(() => location.reload()); }
                    });
                }
            });
        }
    </script>
@endpush