@extends('layouts.app')
@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Admin Dashboard</h2>
    <ul class="space-y-4">
        <li>
            <a href="{{ route('admin.nominals.index') }}" class="text-blue-600 hover:underline">Daftar Nominal</a>
        </li>
        <li>
            <a href="{{ route('admin.payment_methods.index') }}" class="text-blue-600 hover:underline">Daftar Metode Pembayaran</a>
        </li>
    </ul>
</div>
@endsection
