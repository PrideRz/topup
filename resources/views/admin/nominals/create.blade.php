@extends('admin.layouts.app')
@section('content')
<div class="p-4">
<div class="max-w-lg mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Tambah Nominal</h2>
    <form method="POST" action="{{ route('admin.nominals.store', $game->id) }}">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Label</label>
            <input type="text" name="label" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Jumlah (Amount)</label>
            <input type="number" name="amount" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Harga (Price)</label>
            <input type="number" name="price" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Badge (opsional)</label>
            <select name="badge" class="w-full border rounded px-3 py-2">
                <option value="">-</option>
                <option value="HOT">HOT</option>
                <option value="BEST">BEST</option>
                <option value="NEW">NEW</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
</div>
@endsection
