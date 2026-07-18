@extends('layouts.app')
@section('title', 'Edit Nilai Utama')
@section('page-title', 'Edit Nilai Utama')

@section('content')
<div class="card max-w-2xl">
    <form method="POST" action="{{ route('dashboard.nilai-utama.update', $item) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="form-label">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $item->judul) }}" class="form-input" required>
        </div>
        <div>
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-input">{{ old('deskripsi', $item->deskripsi) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="form-label">Icon</label>
                <input type="text" name="icon" value="{{ old('icon', $item->icon) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Urutan</label>
                <input type="number" name="urutan" value="{{ old('urutan', $item->urutan) }}" class="form-input">
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">Perbarui</button>
            <a href="{{ route('dashboard.nilai-utama.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
