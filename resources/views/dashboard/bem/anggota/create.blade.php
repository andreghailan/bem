@extends('layouts.app')
@section('title', 'Tambah Anggota')
@section('page-title', 'Tambah Anggota')

@section('content')
<div class="card max-w-3xl">
    <form method="POST" action="{{ route('dashboard.anggota.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Nama</label><input type="text" name="nama" value="{{ old('nama') }}" class="form-input" required></div>
            <div><label class="form-label">NIM</label><input type="text" name="nim" value="{{ old('nim') }}" class="form-input"></div>
            <div><label class="form-label">Jabatan</label><input type="text" name="jabatan" value="{{ old('jabatan') }}" class="form-input" required></div>
            <div>
                <label class="form-label">Departemen</label>
                <select name="departemen" class="form-input">
                    <option value="">Pengurus Inti (Tidak ada departemen)</option>
                    @foreach($departemens as $dep)
                        <option value="{{ $dep }}" {{ old('departemen') == $dep ? 'selected' : '' }}>{{ $dep }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="{{ old('urutan', 0) }}" class="form-input"></div>
            <div><label class="form-label">Foto</label><input type="file" name="foto" class="form-input"></div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
        <div class="flex gap-2"><button type="submit" class="btn-primary">Simpan</button><a href="{{ route('dashboard.anggota.index') }}" class="btn-secondary">Batal</a></div>
    </form>
</div>
@endsection
