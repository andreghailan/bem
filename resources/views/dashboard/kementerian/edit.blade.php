@extends('layouts.app')
@section('title', 'Edit Kementerian')
@section('page-title', 'Edit Kementerian')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('dashboard.kementerian.update', $kementerian) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Nama Kementerian</label>
                <input type="text" name="name" value="{{ old('name', $kementerian->name) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-input">{{ old('description', $kementerian->description) }}</textarea>
            </div>
            <div>
                <label class="form-label">Logo</label>
                @if($kementerian->logo)
                    <img src="{{ asset('storage/'.$kementerian->logo) }}" class="w-16 h-16 rounded-lg mb-2 object-cover" alt="">
                @endif
                <input type="file" name="logo" accept="image/*" class="form-input">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Perbarui</button>
                <a href="{{ route('dashboard.kementerian.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
