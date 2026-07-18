@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('page-title', 'Edit Anggota')

@section('content')
<div class="card max-w-3xl">
    <form method="POST" action="{{ route('dashboard.anggota.update', $item) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Nama</label><input type="text" name="nama" value="{{ old('nama', $item->nama) }}" class="form-input" required></div>
            <div><label class="form-label">NIM</label><input type="text" name="nim" value="{{ old('nim', $item->nim) }}" class="form-input"></div>
            <div><label class="form-label">Jabatan</label><input type="text" name="jabatan" value="{{ old('jabatan', $item->jabatan) }}" class="form-input" required></div>
            <div>
                <label class="form-label">Departemen</label>
                <select name="departemen" class="form-input">
                    <option value="">Pengurus Inti (Tidak ada departemen)</option>
                    @foreach($departemens as $dep)
                        <option value="{{ $dep }}" {{ old('departemen', $item->departemen) == $dep ? 'selected' : '' }}>{{ $dep }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="{{ old('urutan', $item->urutan) }}" class="form-input"></div>
            <div><label class="form-label">Foto</label><input type="file" name="foto" class="form-input"></div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Aktif</label>
        <div class="flex gap-2"><button type="submit" class="btn-primary">Perbarui</button><a href="{{ route('dashboard.anggota.index') }}" class="btn-secondary">Batal</a></div>
    </form>
</div>
@endsection
