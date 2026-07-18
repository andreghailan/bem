@extends('layouts.app')
@section('title', 'Tambah Event Kalender')
@section('page-title', 'Tambah Event Kalender')

@section('content')
<div class="card max-w-3xl">
    <form method="POST" action="{{ route('dashboard.kalender.store') }}" class="space-y-4">
        @csrf
        <div><label class="form-label">Judul Event</label><input type="text" name="judul_event" value="{{ old('judul_event') }}" class="form-input" required></div>
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Tanggal Mulai</label><input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="form-input" required></div>
            <div><label class="form-label">Tanggal Selesai</label><input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="form-input"></div>
            <div><label class="form-label">Tipe</label><select name="tipe" class="form-input" required>@foreach(['proker','hari_libur','pengumuman','internal'] as $t)<option value="{{ $t }}">{{ $t }}</option>@endforeach</select></div>
            <div><label class="form-label">Warna</label><input type="color" name="warna" value="{{ old('warna', '#0f766e') }}" class="form-input h-11"></div>
        </div>
        <div><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="4" class="form-input">{{ old('deskripsi') }}</textarea></div>
        <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" checked> Publish</label>
        <div class="flex gap-2"><button class="btn-primary">Simpan</button><a href="{{ route('dashboard.kalender.index') }}" class="btn-secondary">Batal</a></div>
    </form>
</div>
@endsection
