@extends('layouts.app')
@section('title', 'Edit Program Kerja')
@section('page-title', 'Edit Program Kerja')

@section('content')
<div class="card max-w-4xl">
    <form method="POST" action="{{ route('dashboard.program-kerja.update', $item) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Judul</label><input type="text" name="judul" value="{{ old('judul', $item->judul) }}" class="form-input" required></div>
            <div><label class="form-label">Slug</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="form-input" required></div>
            <div><label class="form-label">Departemen</label><input type="text" name="departemen" value="{{ old('departemen', $item->departemen) }}" class="form-input"></div>
            <div><label class="form-label">Status</label><select name="status" class="form-input" required>@foreach(['aktif','selesai','rencana'] as $st)<option value="{{ $st }}" @selected(old('status', $item->status)===$st)>{{ $st }}</option>@endforeach</select></div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="{{ old('urutan', $item->urutan) }}" class="form-input"></div>
            <div><label class="form-label">Gambar</label><input type="file" name="gambar" class="form-input"></div>
        </div>
        <div><label class="form-label">Deskripsi Singkat</label><textarea name="deskripsi_singkat" rows="3" class="form-input">{{ old('deskripsi_singkat', $item->deskripsi_singkat) }}</textarea></div>
        <div><label class="form-label">Konten</label><textarea name="konten" rows="8" class="form-input rich-editor">{{ old('konten', $item->konten) }}</textarea></div>
        <div class="flex gap-2"><button class="btn-primary" type="submit">Perbarui</button><a href="{{ route('dashboard.program-kerja.index') }}" class="btn-secondary">Batal</a></div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js"></script>
<script>tinymce.init({ selector: 'textarea.rich-editor', height: 320, menubar: false });</script>
@endpush
