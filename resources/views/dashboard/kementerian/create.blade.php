@extends('layouts.app')
@section('title', 'Tambah Kementerian')
@section('page-title', 'Tambah Kementerian')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('dashboard.kementerian.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div>
                <label class="form-label">Nama Kementerian <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="Kementerian Komunikasi dan Digital">
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-input">{{ old('description') }}</textarea>
            </div>
            <div>
                <label class="form-label">Logo</label>
                <input type="file" name="logo" accept="image/*" class="form-input">
                <p class="text-xs text-gray-400 mt-1">JPG, PNG, maks 2MB</p>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Simpan Kementerian</button>
                <a href="{{ route('dashboard.kementerian.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
