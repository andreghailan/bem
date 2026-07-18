@extends('layouts.app')
@section('title', 'Edit Proyek')
@section('page-title', 'Edit Proyek')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('dashboard.projects.update', $project) }}" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Departemen</label>
                <select name="departemen_id" class="form-input">
                    @foreach($departemen as $dep)
                        <option value="{{ $dep->id }}" {{ $project->departemen_id == $dep->id ? 'selected' : '' }}>
                            {{ $dep->name }} â€” {{ $dep->kementerian->name ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Nama Proyek</label>
                <input type="text" name="name" value="{{ old('name', $project->name) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="4" class="form-input">{{ old('description', $project->description) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input">
                    @foreach(['active' => 'Active', 'on_hold' => 'On Hold', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $val => $label)
                        <option value="{{ $val }}" {{ $project->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Perbarui</button>
                <a href="{{ route('dashboard.projects.show', $project) }}" class="btn-secondary">Batal</a>
                <form method="POST" action="{{ route('dashboard.projects.destroy', $project) }}" onsubmit="return confirm('Hapus proyek ini?')" class="ml-auto">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-500 hover:text-red-600 px-3 py-2 rounded-lg hover:bg-red-50 transition-colors">Hapus Proyek</button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
