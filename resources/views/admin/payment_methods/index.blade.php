@extends('admin.layouts.app')
@section('content')
<div class="p-4">
    <div class="bg-white p-4 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl sm:text-2xl font-semibold text-gray-900">Daftar Metode Pembayaran</h1>
            <button type="button" data-modal-toggle="add-method-modal" class="text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200 font-medium inline-flex items-center justify-center rounded-lg text-sm px-3 py-2 text-center sm:w-auto">
                <svg class="-ml-1 mr-2 h-6 w-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                Tambah Metode
            </button>
        </div>

        <div class="flex flex-col">
            <div class="overflow-x-auto">
                <div class="align-middle inline-block min-w-full">
                    <div class="shadow overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th scope="col" class="p-4 text-left text-xs font-medium text-gray-500 uppercase">Nama Tampilan</th>
                                    <th scope="col" class="p-4 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                                    <th scope="col" class="p-4 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th scope="col" class="p-4 text-left text-xs font-medium text-gray-500 uppercase">Detail</th>
                                    <th scope="col" class="p-4 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($methods as $method)
                                <tr class="hover:bg-gray-100">
                                    <td class="p-4 whitespace-nowrap text-base font-semibold text-gray-900">{{ $method->display_name }}</td>
                                    <td class="p-4 whitespace-nowrap text-base font-medium text-gray-900">{{ $method->type ?? '-' }}</td>
                                    <td class="p-4 whitespace-nowrap text-base font-medium text-gray-900">
                                        @if($method->status == 'active')
                                            <span class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-md">Aktif</span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-md">Segera Hadir</span>
                                        @endif
                                    </td>
                                    <td class="p-4 whitespace-nowrap text-base font-medium text-gray-900">
                                        @if(in_array($method->type, ['Virtual Account', 'Bank Transfer']) && $method->rekening)
                                            No. Rek: {{ $method->rekening }}
                                        @elseif($method->type == 'QRIS' && $method->qris_file)
                                            <a href="{{ Illuminate\Support\Facades\Storage::url('qris/'.$method->qris_file) }}" target="_blank" class="text-blue-600 underline">Lihat QRIS</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="p-4 whitespace-nowrap space-x-2">
                                        <button type="button" data-modal-toggle="edit-method-modal"
                                            data-id="{{ $method->id }}"
                                            data-display_name="{{ $method->display_name }}"
                                            data-type="{{ $method->type }}"
                                            data-status="{{ $method->status }}"
                                            data-rekening="{{ $method->rekening ?? '' }}"
                                            data-qris_file_url="{{ $method->qris_file ? Illuminate\Support\Facades\Storage::url('qris/'.$method->qris_file) : '' }}"
                                            data-qris_filename="{{ $method->qris_file ?? '' }}"
                                            class="edit-button text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200 font-medium rounded-lg text-sm inline-flex items-center px-3 py-2 text-center">
                                            <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"></path><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"></path></svg>
                                            Edit
                                        </button>
                                        <button type="button" data-modal-toggle="delete-method-modal"
                                            data-id="{{ $method->id }}"
                                            class="delete-button text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-3 py-2 text-center">
                                            <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                            Hapus
                                        </button>
                                        <form action="{{ route('admin.payment_methods.toggle', $method->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" class="text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 font-medium rounded-lg text-sm inline-flex items-center px-3 py-2 text-center">
                                                <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v5a1 1 0 102 0V7zM9 13a1 1 0 112 0 1 1 0 01-2 0z" clip-rule="evenodd"></path></svg>
                                                {{ $method->status == 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Method Modal -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed top-4 left-0 right-0 md:inset-0 z-50 justify-center items-center h-modal sm:h-full" id="add-method-modal">
    <div class="relative w-full max-w-2xl px-4 h-full md:h-auto">
        <div class="bg-white rounded-lg shadow relative">
            <div class="flex items-start justify-between p-5 border-b rounded-t">
                <h3 class="text-xl font-semibold">Tambah Metode Pembayaran</h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="add-method-modal">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
            <div class="p-6 space-y-6">
                <form action="{{ route('admin.payment_methods.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-6 gap-6">

                        <div class="col-span-6 sm:col-span-3">
                            <label class="block mb-1 font-semibold">Nama Tampilan</label>
                            <input type="text" name="display_name" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5" required placeholder="Contoh: QRIS, BCA VA">
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label class="block mb-1 font-semibold">Tipe</label>
                            <select name="type" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5" required>
                                <option value="" selected disabled>Pilih Tipe</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Virtual Account">Virtual Account</option>
                            </select>
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label class="block mb-1 font-semibold">Status</label>
                            <select name="status" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5">
                                <option value="active">Aktif</option>
                                <option value="coming_soon">Segera Hadir</option>
                            </select>
                        </div>
                        <div class="col-span-6 sm:col-span-3 add-va-rekening" style="display:none;">
                            <label class="block mb-1 font-semibold">Nomor Rekening / VA</label>
                            <input type="text" name="rekening" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5">
                        </div>
                        <div class="col-span-6 sm:col-span-3 add-qris-upload" style="display:none;">
                            <label class="block mb-1 font-semibold">Upload File QRIS</label>
                            <input type="file" name="qris_file" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5">
                        </div>
                    </div>
                    <div class="items-center pt-6 border-t border-gray-200 rounded-b mt-6">
                        <button class="text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center" type="submit">Tambah Metode</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Method Modal -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed top-4 left-0 right-0 md:inset-0 z-50 justify-center items-center h-modal sm:h-full" id="edit-method-modal">
    <div class="relative w-full max-w-2xl px-4 h-full md:h-auto">
        <div class="bg-white rounded-lg shadow relative">
            <div class="flex items-start justify-between p-5 border-b rounded-t">
                <h3 class="text-xl font-semibold">Edit Metode Pembayaran</h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="edit-method-modal">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
            <div class="p-6 space-y-6">
                <form id="edit-method-form" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-6 gap-6">

                        <div class="col-span-6 sm:col-span-3">
                            <label class="block mb-1 font-semibold">Nama Tampilan</label>
                            <input type="text" name="display_name" id="edit-display_name" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5" required>
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label class="block mb-1 font-semibold">Tipe</label>
                            <select name="type" id="edit-type" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5" required>
                                <option value="QRIS">QRIS</option>
                                <option value="Virtual Account">Virtual Account</option>
                            </select>
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label class="block mb-1 font-semibold">Status</label>
                            <select name="status" id="edit-status" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5">
                                <option value="active">Aktif</option>
                                <option value="coming_soon">Segera Hadir</option>
                            </select>
                        </div>
                        <div class="col-span-6 sm:col-span-3 edit-va-rekening" style="display:none;">
                            <label class="block mb-1 font-semibold">Nomor Rekening / VA</label>
                            <input type="text" name="rekening" id="edit-rekening" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5">
                        </div>
                        <div class="col-span-6 sm:col-span-3 edit-qris-upload" style="display:none;">
                            <label class="block mb-1 font-semibold">Upload File QRIS Baru (Opsional)</label>
                            <input type="file" name="qris_file" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5">
                            <div id="edit-qris-current" class="mt-2"></div>
                        </div>
                    </div>
                    <div class="items-center pt-6 border-t border-gray-200 rounded-b mt-6">
                        <button class="text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center" type="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Method Modal -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed top-4 left-0 right-0 md:inset-0 z-50 justify-center items-center h-modal sm:h-full" id="delete-method-modal">
    <div class="relative w-full max-w-md px-4 h-full md:h-auto">
        <div class="bg-white rounded-lg shadow relative">
            <div class="flex justify-end p-2">
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="delete-method-modal">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>  
                </button>
            </div>
            <div class="p-6 pt-0 text-center">
                <svg class="w-20 h-20 text-red-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="text-xl font-normal text-gray-500 mt-5 mb-6">Anda yakin ingin menghapus metode ini?</h3>
                <form id="delete-method-form" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-base inline-flex items-center px-3 py-2.5 text-center mr-2">
                        Ya, saya yakin
                    </button>
                </form>
                <button data-modal-toggle="delete-method-modal" type="button" class="text-gray-900 bg-white hover:bg-gray-100 focus:ring-4 focus:ring-cyan-200 border border-gray-200 font-medium inline-flex items-center rounded-lg text-base px-3 py-2.5 text-center">
                    Tidak, batalkan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Logic for conditional fields in modals ---
    function setupConditionalFields(modalType) {
        const typeSelect = document.querySelector(`#${modalType}-method-modal select[name="type"]`);
        const qrisDiv = document.querySelector(`.${modalType}-qris-upload`);
        const vaDiv = document.querySelector(`.${modalType}-va-rekening`);

        function toggleFields() {
            if (!typeSelect.value) return;
            const selectedValue = typeSelect.value.toUpperCase();
            qrisDiv.style.display = selectedValue === 'QRIS' ? 'block' : 'none';
            vaDiv.style.display = (selectedValue === 'VIRTUAL ACCOUNT' || selectedValue === 'BANK TRANSFER') ? 'block' : 'none';
        }

        typeSelect.addEventListener('change', toggleFields);
        
        // Special handling to trigger toggle on edit modal open
        if (modalType === 'edit') {
            const editModal = document.getElementById('edit-method-modal');
            const observer = new MutationObserver((mutations) => {
                for (const mutation of mutations) {
                    if (mutation.attributeName === 'class' && !editModal.classList.contains('hidden')) {
                        toggleFields();
                    }
                }
            });
            observer.observe(editModal, { attributes: true });
        }
    }

    setupConditionalFields('add');
    setupConditionalFields('edit');

    // --- Edit Modal ---
    const editButtons = document.querySelectorAll('.edit-button');
    const editModalForm = document.getElementById('edit-method-form');
    const editDisplayName = document.getElementById('edit-display_name');
    const editType = document.getElementById('edit-type');
    const editStatus = document.getElementById('edit-status');
    const editRekening = document.getElementById('edit-rekening');
    const editQrisCurrent = document.getElementById('edit-qris-current');

    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            let url = "{{ route('admin.payment_methods.update', ':id') }}";
            url = url.replace(':id', id);
            
            editModalForm.setAttribute('action', url);
            
            editDisplayName.value = this.dataset.display_name;
            editType.value = this.dataset.type;
            editStatus.value = this.dataset.status;
            editRekening.value = this.dataset.rekening;

            if (this.dataset.qris_filename) {
                editQrisCurrent.innerHTML = `<span class="text-sm text-gray-600">File saat ini:</span> <a href="${this.dataset.qris_file_url}" target="_blank" class="text-blue-600 underline">${this.dataset.qris_filename}</a>`;
            } else {
                editQrisCurrent.innerHTML = '';
            }
        });
    });

    // Delete Modal
    const deleteButtons = document.querySelectorAll('.delete-button');
    const deleteModalForm = document.getElementById('delete-method-form');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            let url = "{{ route('admin.payment_methods.destroy', ':id') }}";
            url = url.replace(':id', this.dataset.id);
            deleteModalForm.setAttribute('action', url);
        });
    });
});
</script>
@endsection
