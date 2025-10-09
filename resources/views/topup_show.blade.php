@extends('layouts.app')
{{-- @extends('layouts.frontend') --}}

@section('content')
@extends('layouts.nav')
<div class="min-h-screen flex items-center justify-center bg-gray-900 p-6">
    <div class="bg-gray-800 rounded-xl p-6 w-full max-w-lg text-gray-200">
        <h2 class="text-lg font-semibold mb-4">Order #{{ $order->id }}</h2>
        <h2 class="text-lg font-semibold mb-4">Detail Order #{{ $order->id }}</h2>
        <p class="text-sm mb-2">Game ID: <strong>{{ $order->game_id }}</strong></p>
        <p class="text-sm mb-2">Nominal: <strong>{{ $order->nominal->label }} ({{ $order->amount }})</strong></p>
        <p class="text-sm mb-2">Harga: <strong>Rp {{ number_format($order->price,0,',','.') }}</strong></p>
        <p class="text-sm mb-4">Metode: <strong>{{ $order->paymentMethod->name }}</strong></p>
        <p class="text-sm mb-4">Metode: <strong>{{ $order->paymentMethod->display_name ?? $order->paymentMethod->name }}</strong></p>

        <div class="bg-gray-700 rounded p-4 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-300">QRIS Placeholder</p>
                <p class="text-sm font-semibold mt-2">Scan untuk bayar</p>
            </div>
            <div class="w-28 h-28 bg-white"></div>
        <div class="bg-gray-700 rounded-lg p-4 text-center">
            <p class="text-sm text-gray-400 mb-4">Silakan selesaikan pembayaran Anda.</p>
            
            @if($order->paymentMethod->name === 'QRIS' && $order->paymentMethod->qris_file)
                <div class="bg-white p-2 rounded-lg inline-block">
                    <img src="{{ asset('storage/qris/' . $order->paymentMethod->qris_file) }}" alt="QRIS Code" class="mx-auto rounded-md w-64 h-64">
                </div>
                <p class="text-center mt-4 text-gray-400 text-sm">Pindai kode QRIS di atas.</p>
            @elseif(in_array($order->paymentMethod->name, ['Virtual Account', 'Bank Transfer']) && $order->paymentMethod->rekening)
                <p class="text-gray-400 text-sm">Transfer ke nomor rekening berikut:</p>
                <div class="bg-gray-900 p-4 rounded-lg mt-2">
                    <p class="text-white text-2xl font-bold tracking-widest">{{ $order->paymentMethod->rekening }}</p>
                </div>
            @endif

        </div>

        <div class="mt-4 text-right">
            <a href="{{ route('topup.index') }}" class="text-blue-400">Buat order lain</a>
            <a href="{{ route('topup.index') }}" class="text-blue-400 hover:underline">Buat order lain</a>
        </div>
    </div>
</div>

@endsection
