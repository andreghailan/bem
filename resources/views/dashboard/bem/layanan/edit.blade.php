@extends('layouts.app')
@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan')

@section('content')
<div class="card max-w-3xl">
    <form method="POST" action="{{ route('dashboard.layanan.update', $item) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Nama Layanan</label><input type="text" name="nama_layanan" value="{{ old('nama_layanan', $item->nama_layanan) }}" class="form-input" required></div>
            <div><label class="form-label">Icon</label><input type="text" name="icon" value="{{ old('icon', $item->icon) }}" class="form-input"></div>
            <div><label class="form-label">Link Form</label><input type="url" name="link_form" value="{{ old('link_form', $item->link_form) }}" class="form-input"></div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="{{ old('urutan', $item->urutan) }}" class="form-input"></div>
        </div>
        <div><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="4" class="form-input">{{ old('deskripsi', $item->deskripsi) }}</textarea></div>
        <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Aktif</label>
        <div class="flex gap-2"><button class="btn-primary" type="submit">Perbarui</button><a href="{{ route('dashboard.layanan.index') }}" class="btn-secondary">Batal</a></div>
    </form>
</div>
@endsection
