@extends('layouts.app')
@section('title', 'Tambah Artikel')
@section('page-title', 'Tambah Artikel')

@section('content')
<div class="card max-w-4xl">
    <form method="POST" action="{{ route('dashboard.artikel-admin.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Judul</label><input type="text" name="judul" value="{{ old('judul') }}" class="form-input" required></div>
            <div><label class="form-label">Slug</label><input type="text" name="slug" value="{{ old('slug') }}" class="form-input" required></div>
            <div><label class="form-label">Penulis</label><input type="text" name="penulis" value="{{ old('penulis') }}" class="form-input"></div>
            <div><label class="form-label">Kategori</label><select name="kategori" class="form-input" required>@foreach(['artikel','berita','pengumuman'] as $k)<option value="{{ $k }}">{{ $k }}</option>@endforeach</select></div>
            <div><label class="form-label">Tanggal Publish</label><input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="form-input"></div>
            <div><label class="form-label">Gambar Cover</label><input type="file" name="gambar_cover" class="form-input"></div>
        </div>
        <div><label class="form-label">Ringkasan</label><textarea name="ringkasan" rows="3" class="form-input">{{ old('ringkasan') }}</textarea></div>
        <div><label class="form-label">Konten</label><textarea name="konten" rows="10" class="form-input rich-editor">{{ old('konten') }}</textarea></div>
        <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" checked> Publish</label>
        <div class="flex gap-2"><button class="btn-primary">Simpan</button><a href="{{ route('dashboard.artikel-admin.index') }}" class="btn-secondary">Batal</a></div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js"></script>
<script>tinymce.init({ selector: 'textarea.rich-editor', height: 340, menubar: false });</script>
@endpush
