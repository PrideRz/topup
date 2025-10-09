@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow rounded-lg">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">Tambah / Edit Game</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ isset($game) ? route('admin.games.update', $game) : route('admin.games.store') }}" enctype="multipart/form-data">
                @csrf
                @if(isset($game))
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label class="form-label">Nama Game</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $game->name ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Game</label>
                    <input type="file" name="image" class="form-control">
                    @if(isset($game) && $game->image)
                        <img src="{{ asset('storage/' . $game->image) }}" alt="Game Image" class="mt-2 rounded" style="max-width:120px;">
                    @endif
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="has_server" name="has_server" value="1" {{ old('has_server', $game->has_server ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="has_server">Game ini memerlukan ID Server?</label>
                </div>
                <div class="mb-3" id="server_input" style="display: {{ old('has_server', $game->has_server ?? false) ? 'block' : 'none' }};">
                    <label class="form-label">Label Input Server</label>
                    <input type="text" name="server_label" class="form-control" value="{{ old('server_label', $game->server_label ?? '') }}" placeholder="Contoh: Server ID">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $game->description ?? '') }}</textarea>
                </div>
                <button type="submit" class="btn btn-danger">Simpan</button>
            </form>
        </div>
    </div>
</div>
<script>
document.getElementById('has_server').addEventListener('change', function() {
    document.getElementById('server_input').style.display = this.checked ? 'block' : 'none';
});
</script>
@endsection
