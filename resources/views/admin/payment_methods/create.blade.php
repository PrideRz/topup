@extends('admin.layouts.app')
@section('content')
<div class="p-4">
<div class="max-w-lg mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Tambah Metode Pembayaran</h2>
    <form method="POST" action="{{ route('admin.payment_methods.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Jenis Metode</label>
            <select name="type" class="w-full border rounded px-3 py-2" required>
                <option value="" selected disabled>Pilih Metode</option>
                <option value="QRIS">QRIS</option>
                <option value="Virtual Account">Virtual Account</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama Pembayaran (ditampilkan ke user)</label>
            <input type="text" name="display_name" class="w-full border rounded px-3 py-2" required placeholder="Contoh: QRIS, BCA Virtual Account, Transfer BCA">
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="active">Aktif</option>
                <option value="coming_soon">Segera Hadir</option>
            </select>
        </div>
        <div class="mb-4" id="va-rekening" style="display:none;">
            <label class="block mb-1 font-semibold">Nomor Rekening / Virtual Account</label>
            <input type="text" name="rekening" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4" id="qris-upload" style="display:none;">
            <label class="block mb-1 font-semibold">Upload File QRIS</label>
            <input type="file" name="qris_file" class="w-full border rounded px-3 py-2">
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nameSelect = document.querySelector('select[name="type"]');
            const qrisDiv = document.getElementById('qris-upload');
            const vaDiv = document.getElementById('va-rekening');

            nameSelect.addEventListener('change', function(e) {
                const selectedValue = e.target.value.toUpperCase();
                qrisDiv.style.display = selectedValue === 'QRIS' ? '' : 'none';
                vaDiv.style.display = (selectedValue === 'VIRTUAL ACCOUNT' || selectedValue === 'BANK TRANSFER') ? '' : 'none';
            });
        });
        </script>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
</div>
@endsection
