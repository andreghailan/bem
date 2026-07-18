@extends('layouts.app')
@section('title', 'Edit Galeri')
@section('page-title', 'Edit Galeri')

@section('content')
<div class="card max-w-3xl">
    <form method="POST" action="{{ route('dashboard.galeri.update', $item) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div><label class="form-label">Judul Kegiatan</label><input type="text" name="judul_kegiatan" value="{{ old('judul_kegiatan', $item->judul_kegiatan) }}" class="form-input" required></div>
        <div><label class="form-label">Foto</label><input type="file" name="foto" class="form-input"></div>
        <div class="grid md:grid-cols-2 gap-3"><div><label class="form-label">Tanggal Kegiatan</label><input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', optional($item->tanggal_kegiatan)->format('Y-m-d')) }}" class="form-input"></div><div><label class="form-label">Urutan</label><input type="number" name="urutan" value="{{ old('urutan', $item->urutan) }}" class="form-input"></div></div>
        <div><label class="form-label">Keterangan</label><textarea name="keterangan" rows="4" class="form-input">{{ old('keterangan', $item->keterangan) }}</textarea></div>
        <div class="flex gap-2"><button class="btn-primary">Perbarui</button><a href="{{ route('dashboard.galeri.index') }}" class="btn-secondary">Batal</a></div>
    </form>
</div>
@endsection
