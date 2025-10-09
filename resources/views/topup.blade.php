
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Banner Game -->
    <div class="card bg-dark text-white mb-4 border-0 shadow" style="background: linear-gradient(90deg, #2d0b0b 60%, #a81d1d 100%);">
        <div class="row g-0 align-items-center">
            <div class="col-md-3 text-center p-3">
                <img src="{{ $game->image_url ?? asset('images/default_game.png') }}" alt="{{ $game->name }}" class="img-fluid rounded shadow" style="max-height:120px;">
            </div>
            <div class="col-md-9">
                <div class="card-body">
                    <h2 class="card-title fw-bold">{{ $game->name }}</h2>
                    <p class="card-text">{{ $game->description }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Input User -->
    <div class="card mb-4 shadow rounded-lg">
        <div class="card-header bg-danger text-white fw-bold">Masukkan Data Akun</div>
        <div class="card-body">
            <form method="POST" action="{{ route('topup.order', $game) }}">
                @csrf
                <div class="row g-3 align-items-center">
                    <div class="col-md-6">
                        <label class="form-label">User ID</label>
                        <input type="text" name="user_id" class="form-control" required>
                    </div>
                    @if($game->has_server)
                    <div class="col-md-6">
                        <label class="form-label">{{ $game->server_label ?? 'Server ID' }}</label>
                        <input type="text" name="server_id" class="form-control" required>
                    </div>
                    @endif
                </div>
                <button type="submit" class="btn btn-danger mt-3">Lanjutkan</button>
            </form>
        </div>
    </div>

    <!-- Pilihan Paket / Item -->
    <div class="card shadow rounded-lg mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span class="fw-bold">Pilih Paket / Item</span>
            <span class="badge bg-secondary">{{ $game->nominals->count() }} paket tersedia</span>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($game->nominals as $nominal)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm bg-gradient" style="background: linear-gradient(135deg, #a81d1d 60%, #2d0b0b 100%);">
                        <div class="card-body text-white">
                            <h5 class="card-title fw-bold">{{ $nominal->name }}</h5>
                            <p class="card-text">{{ $nominal->description }}</p>
                            <div class="fw-bold fs-5 mb-2">Rp {{ number_format($nominal->price,0,',','.') }}</div>
                            <form method="POST" action="{{ route('topup.checkout', [$game, $nominal]) }}">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ old('user_id') }}">
                                @if($game->has_server)
                                <input type="hidden" name="server_id" value="{{ old('server_id') }}">
                                @endif
                                <button type="submit" class="btn btn-warning w-100 fw-bold">Pilih Paket</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Security & Guarantee -->
    <div class="row mb-4">
        <div class="col-md-4 offset-md-8">
            <div class="card border-0 shadow-sm bg-dark text-white">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Security & Guarantee</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><span class="badge bg-success me-2">100% Safe & Trusted</span>Transaksi 100% aman</li>
                        <li class="mb-2"><span class="badge bg-info me-2">Instant Process 24/7</span>Proses otomatis 24/7</li>
                        <li><span class="badge bg-warning text-dark me-2">Money back guarantee</span>Garansi uang kembali</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
