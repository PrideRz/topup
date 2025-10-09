@extends('admin.layouts.app')

@section('content')
<div class="p-4">
    <div class="bg-white p-4 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl sm:text-2xl font-semibold text-gray-900">Edit Game: {{ $game->name }}</h1>
            <a href="{{ route('admin.games.index') }}" class="text-white bg-gray-400 hover:bg-gray-500 focus:ring-4 focus:ring-gray-200 font-medium inline-flex items-center justify-center rounded-lg text-sm px-3 py-2 text-center sm:w-auto">
                <svg class="-ml-1 mr-2 h-6 w-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 19a9 9 0 100-18 9 9 0 000 18zm.707-10.293a1 1 0 00-1.414-1.414l-3 3a1 1 0 001.414 1.414L10 11.414l2.293 2.293a1 1 0 001.414-1.414l-3-3z"></path></svg>
                Batal
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Nama Game</label>
                    <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5" placeholder="Masukkan nama game" required value="{{ old('name', $game->name) }}">
                </div>
                <div>
                    <label for="icon" class="block mb-2 text-sm font-medium text-gray-900">Ikon Game</label>
                    <div class="flex items-center space-x-4">
                        <img src="{{ $game->image }}" alt="{{ $game->name }}" class="h-16 w-16 rounded-full">
                        <input type="file" name="icon" id="icon" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Kosongkan jika tidak ingin mengubah ikon. PNG, JPG, WEBP or JPEG (MAX. 2048KB).</p>
                </div>
                <div>
                    <label for="is_active" class="block mb-2 text-sm font-medium text-gray-900">Status</label>
                    <select name="is_active" id="is_active" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5">
                        <option value="1" {{ old('is_active', $game->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $game->is_active) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Simpan Perubahan</button>
            </div>
        </form>

    </div>

    <!-- Manajemen Nominal per Game -->
    {{-- <div class="bg-white p-4 rounded-lg shadow-md mt-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Daftar Nominal untuk {{ $game->name }}</h2>
            <a href="{{ route('admin.nominals.create', $game) }}" class="bg-cyan-600 hover:bg-cyan-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Tambah Nominal</a>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Item</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($nominals as $nominal)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $nominal->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($nominal->price,0,',','.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $nominal->description }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.nominals.edit', [$game, $nominal]) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs font-medium">Edit</a>
                        <form action="{{ route('admin.nominals.destroy', [$game, $nominal]) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-medium" onclick="return confirm('Yakin hapus nominal ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada nominal untuk game ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div> --}}
</div>
@endsection