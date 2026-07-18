@extends('layouts.app')
@section('title', 'Buat Proyek')
@section('page-title', 'Buat Proyek')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('dashboard.projects.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="form-label">Departemen <span class="text-red-500">*</span></label>
                <select name="departemen_id" required class="form-input">
                    <option value="">Pilih departemen...</option>
                    @foreach($departemen as $dep)
                        <option value="{{ $dep->id }}" {{ old('departemen_id') == $dep->id ? 'selected' : '' }}>
                            {{ $dep->kementerian->name ?? '' }} â€” {{ $dep->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Nama Proyek <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="Nama proyek...">
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="4" class="form-input" placeholder="Deskripsi proyek...">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" class="form-input">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Buat Proyek</button>
                <a href="{{ route('dashboard.projects.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
