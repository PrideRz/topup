@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-900 p-6">
    <div class="bg-gray-800 rounded-xl p-6 w-full max-w-lg text-gray-200">
        <h2 class="text-lg font-semibold mb-4">Order #{{ $order->id }}</h2>
        <p class="text-sm mb-2">Game ID: <strong>{{ $order->game_id }}</strong></p>
        <p class="text-sm mb-2">Nominal: <strong>{{ $order->nominal->label }} ({{ $order->amount }})</strong></p>
        <p class="text-sm mb-2">Harga: <strong>Rp {{ number_format($order->price,0,',','.') }}</strong></p>
        <p class="text-sm mb-4">Metode: <strong>{{ $order->paymentMethod->name }}</strong></p>

        <div class="bg-gray-700 rounded p-4 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-300">QRIS Placeholder</p>
                <p class="text-sm font-semibold mt-2">Scan untuk bayar</p>
            </div>
            <div class="w-28 h-28 bg-white"></div>
        </div>

        <div class="mt-4 text-right">
            <a href="{{ route('topup.index') }}" class="text-blue-400">Buat order lain</a>
        </div>
    </div>
</div>

@endsection
