@extends('layouts.app')
@section('title', 'Tambah Nilai Utama')
@section('page-title', 'Tambah Nilai Utama')

@section('content')
<div class="card max-w-2xl">
    <form method="POST" action="{{ route('dashboard.nilai-utama.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="form-label">Judul</label>
            <input type="text" name="judul" value="{{ old('judul') }}" class="form-input" required>
        </div>
        <div>
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-input">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="form-label">Icon</label>
                <input type="text" name="icon" value="{{ old('icon') }}" class="form-input" placeholder="contoh: â­">
            </div>
            <div>
                <label class="form-label">Urutan</label>
                <input type="number" name="urutan" value="{{ old('urutan', 0) }}" class="form-input">
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('dashboard.nilai-utama.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
