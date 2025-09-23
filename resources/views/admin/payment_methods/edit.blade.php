@extends('admin.layouts.app')
@section('content')
<div class="p-4">
<div class="max-w-lg mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Edit Metode Pembayaran</h2>
    <form method="POST" action="{{ route('admin.payment_methods.update', $method->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama Pembayaran</label>
            <input type="text" name="display_name" value="{{ $method->display_name ?? $method->name }}" class="w-full border rounded px-3 py-2" required placeholder="Contoh: QRIS, BCA Virtual Account, Transfer BCA">
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Jenis Metode</label>
            <select name="name" class="w-full border rounded px-3 py-2" required>
                <option value="" disabled>Pilih Metode</option>
                <option value="QRIS" @if($method->name == 'QRIS') selected @endif>QRIS</option>
                <option value="Virtual Account" @if($method->name == 'Virtual Account') selected @endif>Virtual Account</option>
                <option value="Bank Transfer" @if($method->name == 'Bank Transfer') selected @endif>Bank Transfer</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="active" @if($method->status=='active') selected @endif>Aktif</option>
                <option value="coming_soon" @if($method->status=='coming_soon') selected @endif>Segera Hadir</option>
            </select>
        </div>
        <div class="mb-4" id="va-rekening" style="display:none;">
            <label class="block mb-1 font-semibold">Nomor Rekening / Virtual Account</label>
            <input type="text" name="rekening" value="{{ $method->rekening ?? '' }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4" id="qris-upload" style="display:none;">
            <label class="block mb-1 font-semibold">Upload File QRIS</label>
            <input type="file" name="qris_file" class="w-full border rounded px-3 py-2">
            @if(!empty($method->qris_file))
            <div class="mt-2">
                <span class="text-sm text-gray-600">File QRIS saat ini:</span>
                <a href="{{ asset('storage/qris/'.$method->qris_file) }}" target="_blank" class="text-blue-600 underline">Lihat QRIS</a>
            </div>
            @endif
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nameSelect = document.querySelector('select[name="name"]');
            const qrisDiv = document.getElementById('qris-upload');
            const vaDiv = document.getElementById('va-rekening');

            function toggleFields() {
                const selectedValue = nameSelect.value.toUpperCase();
                qrisDiv.style.display = selectedValue === 'QRIS' ? '' : 'none';
                vaDiv.style.display = (selectedValue === 'VIRTUAL ACCOUNT' || selectedValue === 'BANK TRANSFER') ? '' : 'none';
            }

            // Panggil saat halaman dimuat
            toggleFields();

            // Panggil saat pilihan berubah
            nameSelect.addEventListener('change', toggleFields);
        });
        </script>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
</div>
@endsection
