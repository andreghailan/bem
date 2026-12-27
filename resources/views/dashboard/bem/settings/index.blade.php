@extends('layouts.app')
@section('title', 'Pengaturan BEM')
@section('page-title', 'Pengaturan BEM')

@section('content')
<div class="card max-w-5xl">
    <form method="POST" action="{{ $setting ? route('dashboard.bem-settings.update', $setting) : route('dashboard.bem-settings.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if($setting)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Nama BEM</label>
                <input type="text" name="nama_bem" value="{{ old('nama_bem', $setting->nama_bem ?? '') }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Periode</label>
                <input type="text" name="periode" value="{{ old('periode', $setting->periode ?? '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Universitas</label>
                <input type="text" name="universitas" value="{{ old('universitas', $setting->universitas ?? '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Fakultas</label>
                <input type="text" name="fakultas" value="{{ old('fakultas', $setting->fakultas ?? '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Nama Presma</label>
                <input type="text" name="nama_presma" value="{{ old('nama_presma', $setting->nama_presma ?? '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Program Studi Presma</label>
                <input type="text" name="prodi_presma" value="{{ old('prodi_presma', $setting->prodi_presma ?? '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Nama Wapresma</label>
                <input type="text" name="nama_wapresma" value="{{ old('nama_wapresma', $setting->nama_wapresma ?? '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Program Studi Wapresma</label>
                <input type="text" name="prodi_wapresma" value="{{ old('prodi_wapresma', $setting->prodi_wapresma ?? '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">YouTube Profile URL</label>
                <input type="url" name="link_youtube_profile" value="{{ old('link_youtube_profile', $setting->link_youtube_profile ?? '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Instagram Username</label>
                <input type="text" name="instagram_username" value="{{ old('instagram_username', $setting->instagram_username ?? '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Warna Primer</label>
                <input type="color" name="warna_primer" value="{{ old('warna_primer', $setting->warna_primer ?? '#0f766e') }}" class="form-input h-11">
            </div>
            <div>
                <label class="form-label">Warna Sekunder</label>
                <input type="color" name="warna_sekunder" value="{{ old('warna_sekunder', $setting->warna_sekunder ?? '#f59e0b') }}" class="form-input h-11">
            </div>
            <div>
                <label class="form-label">Logo</label>
                <input type="file" name="logo" class="form-input">
            </div>
            <div>
                <label class="form-label">Foto Presma</label>
                <input type="file" name="foto_presma" class="form-input">
            </div>
            <div>
                <label class="form-label">Foto Wapresma</label>
                <input type="file" name="foto_wapresma" class="form-input">
            </div>
        </div>

        <div>
            <label class="form-label">Visi</label>
            <textarea name="visi" rows="3" class="form-input">{{ old('visi', $setting->visi ?? '') }}</textarea>
        </div>
        <div>
            <label class="form-label">Misi</label>
            <textarea name="misi" rows="4" class="form-input">{{ old('misi', $setting->misi ?? '') }}</textarea>
        </div>

        <button class="btn-primary" type="submit">{{ $setting ? 'Perbarui' : 'Simpan' }} Pengaturan</button>
    </form>
</div>
@endsection
