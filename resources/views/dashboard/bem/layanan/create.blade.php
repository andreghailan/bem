@extends('layouts.app')
@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Layanan')

@section('content')
<div class="card max-w-3xl">
    <form method="POST" action="{{ route('dashboard.layanan.store') }}" class="space-y-4">
        @csrf
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Nama Layanan</label><input type="text" name="nama_layanan" value="{{ old('nama_layanan') }}" class="form-input" required></div>
            <div><label class="form-label">Icon</label><input type="text" name="icon" value="{{ old('icon') }}" class="form-input"></div>
            <div><label class="form-label">Link Form</label><input type="url" name="link_form" value="{{ old('link_form') }}" class="form-input"></div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="{{ old('urutan', 0) }}" class="form-input"></div>
        </div>
        <div><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="4" class="form-input">{{ old('deskripsi') }}</textarea></div>
        <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
        <div class="flex gap-2"><button class="btn-primary" type="submit">Simpan</button><a href="{{ route('dashboard.layanan.index') }}" class="btn-secondary">Batal</a></div>
    </form>
</div>
@endsection
