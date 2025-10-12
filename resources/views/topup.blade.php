
@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <!-- Banner Game -->
    <div class="bg-gradient-to-r from-[#2d0b0b] to-[#a81d1d] rounded-xl shadow flex flex-col md:flex-row items-center mb-8 p-4">
        <div class="flex-shrink-0 flex justify-center items-center w-full md:w-1/4 mb-4 md:mb-0">
            <img src="{{ $game->image ?? asset('images/default_game.png') }}" alt="{{ $game->name }}" class="rounded-lg shadow max-h-32 object-contain bg-gray-800 w-full h-full">
        </div>
        <div class="md:ml-6 w-full md:w-3/4">
            <h2 class="text-2xl font-bold text-white mb-2">{{ $game->name }}</h2>
            <p class="text-gray-200">{{ $game->description }}</p>
        </div>
    </div>

    <!-- Form Input User -->
    <div class="bg-gray-800 rounded-xl shadow mb-8 p-6">
        <h3 class="text-lg font-semibold text-white mb-4">Masukkan Data Akun</h3>
        <form method="POST" action="{{ route('topup.order', $game) }}" class="space-y-4">
            @csrf
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <label class="block text-gray-300 mb-1">User ID</label>
                    <input type="text" name="user_id" class="w-full rounded border border-gray-600 bg-gray-900 text-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required>
                </div>
                @if($game->has_server)
                <div class="flex-1">
                    <label class="block text-gray-300 mb-1">{{ $game->server_label ?? 'Server ID' }}</label>
                    <input type="text" name="server_id" class="w-full rounded border border-gray-600 bg-gray-900 text-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required>
                </div>
                @endif
            </div>
            <button type="submit" class="w-full md:w-auto bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded shadow transition">Lanjutkan</button>
        </form>
    </div>

    <!-- Pilihan Paket / Item -->
    <div class="bg-gray-800 rounded-xl shadow mb-8 p-6">
        <div class="flex justify-between items-center mb-4">
            <span class="text-white font-semibold">Pilih Paket / Item</span>
            <span class="bg-gray-700 text-gray-200 text-xs px-3 py-1 rounded">{{ $game->nominals->count() }} paket tersedia</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($game->nominals as $nominal)
            <div class="bg-gradient-to-br from-[#a81d1d] to-[#2d0b0b] rounded-lg shadow p-5 flex flex-col justify-between">
                <div>
                    <h5 class="text-lg font-bold text-white mb-1">{{ $nominal->name }}</h5>
                    <p class="text-gray-200 text-sm mb-2">{{ $nominal->description }}</p>
                    <div class="text-yellow-300 font-bold text-xl mb-4">Rp {{ number_format($nominal->price,0,',','.') }}</div>
                </div>
                <form method="POST" action="{{ route('topup.checkout', [$game, $nominal]) }}" class="mt-auto">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ old('user_id') }}">
                    @if($game->has_server)
                    <input type="hidden" name="server_id" value="{{ old('server_id') }}">
                    @endif
                    <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 rounded transition">Pilih Paket</button>
                </form>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Security & Guarantee -->
    {{-- <div class="flex justify-end mb-4">
        <div class="w-full md:w-1/2">
            <div class="bg-gray-900 rounded-lg shadow p-4 text-white">
                <h6 class="font-bold mb-3">Security & Guarantee</h6>
                <ul class="space-y-2 text-sm">
                    <li><span class="inline-block bg-green-600 text-white px-2 py-1 rounded mr-2">100% Safe & Trusted</span>Transaksi 100% aman</li>
                    <li><span class="inline-block bg-blue-500 text-white px-2 py-1 rounded mr-2">Instant Process 24/7</span>Proses otomatis 24/7</li>
                    <li><span class="inline-block bg-yellow-400 text-gray-900 px-2 py-1 rounded mr-2">Money back guarantee</span>Garansi uang kembali</li>
                </ul>
            </div>
        </div>
    </div> --}}
</div>
@endsection
