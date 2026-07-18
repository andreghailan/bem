@extends('layouts.app')

@section('title', 'Upload LPJ')
@section('page-title', 'Upload LPJ')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('dashboard.lpj.store') }}" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Judul LPJ</label>
            <input type="text" name="judul" value="{{ old('judul') }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
            @error('judul')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Keterangan (opsional)</label>
            <textarea name="keterangan" rows="4" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">{{ old('keterangan') }}</textarea>
            @error('keterangan')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">File LPJ</label>
            <input type="file" name="file_lpj" required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" class="w-full text-sm">
            <p class="text-xs text-gray-500 mt-1">Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX. Maksimal 10 MB.</p>
            @error('file_lpj')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-2 pt-2">
            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Upload</button>
            <a href="{{ route('dashboard.lpj.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
