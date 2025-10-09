
@extends('admin.layouts.app')

@section('content')
<div class="p-4">
    <div class="bg-white p-4 rounded-lg shadow-md max-w-lg mx-auto">
        <h2 class="text-xl font-semibold text-gray-900 mb-4 border-b pb-2">
            {{ isset($nominal) ? 'Edit Nominal' : 'Tambah Nominal' }} untuk {{ $game->name }}
        </h2>
        <form method="POST" action="{{route('admin.nominals.store', ['game' => $game->id]) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Nama Item</label>
                <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-cyan-600 focus:border-cyan-600" value="{{ old('name', $nominal->name ?? '') }}" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Harga (Rp)</label>
                <input type="number" name="price" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-cyan-600 focus:border-cyan-600" value="{{ old('price', $nominal->price ?? '') }}" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                <textarea name="description" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-cyan-600 focus:border-cyan-600" rows="2">{{ old('description', $nominal->description ?? '') }}</textarea>
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.games.edit', $game->id) }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg text-sm font-medium">Batal</a>
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
