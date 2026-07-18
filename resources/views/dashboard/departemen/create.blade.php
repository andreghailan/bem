@extends('layouts.app')
@section('title', 'Tambah Departemen')
@section('page-title', 'Tambah Departemen')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('dashboard.departemen.store') }}" class="space-y-5" enctype="multipart/form-data">
            @csrf
            <div>
                <label class="form-label">Kementerian <span class="text-red-500">*</span></label>
                <select name="kementerian_id" required class="form-input">
                    <option value="">Pilih kementerian...</option>
                    @foreach($kementerian as $kem)
                        <option value="{{ $kem->id }}" {{ old('kementerian_id') == $kem->id ? 'selected' : '' }}>{{ $kem->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Nama Departemen <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="Humas, Teknisi, Medkre...">
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-input">{{ old('description') }}</textarea>
            </div>
            <div>
                <label class="form-label">Foto Grup (Opsional)</label>
                <input type="file" name="foto" accept="image/*" class="form-input mt-1 block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-md file:border-0
                    file:text-sm file:font-semibold
                    file:bg-indigo-50 file:text-indigo-700
                    hover:file:bg-indigo-100">
                <p class="text-xs text-gray-500 mt-1">Gunakan foto rame-rame departemen. Max 2MB.</p>
            </div>
            <div>
                <label class="form-label">Maks Anggota</label>
                <input type="number" name="max_members" value="{{ old('max_members', 5) }}" min="1" max="20" class="form-input w-32">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Simpan</button>
                <a href="{{ route('dashboard.departemen.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
