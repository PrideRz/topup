@extends('admin.layouts.app')
@section('content')
<div class="p-4">
<div class="max-w-lg mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Tambah Nominal</h2>
    <form method="POST" action="{{ route('admin.nominals.store', ['game' => $game->id]) }}">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama Item</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Harga (Rp)</label>
            <input type="number" name="price" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Deskripsi</label>
            <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
</div>
@endsection
