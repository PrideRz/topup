@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow rounded-lg mb-4">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Nominal untuk {{ $game->name }}</h4>
            <a href="{{ route('admin.nominals.create', $game) }}" class="btn btn-warning">Tambah Nominal</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Nama Item</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($game->nominals as $nominal)
                        <tr>
                            <td>{{ $nominal->name }}</td>
                            <td>Rp {{ number_format($nominal->price,0,',','.') }}</td>
                            <td>{{ $nominal->description }}</td>
                            <td>
                                <a href="{{ route('admin.nominals.edit', [$game, $nominal]) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.nominals.destroy', [$game, $nominal]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada nominal untuk game ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
