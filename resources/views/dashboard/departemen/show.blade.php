@extends('layouts.app')
@section('title', $departemen->name)
@section('page-title', $departemen->name)

@section('content')
<div class="mb-6 flex items-center gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $departemen->name }}</h2>
        <p class="text-sm text-gray-500">{{ $departemen->kementerian->name ?? '' }}</p>
    </div>
    @hasrole('super_admin|admin|kementerian')
    <a href="{{ route('dashboard.departemen.edit', $departemen) }}" class="ml-auto btn-secondary">Edit</a>
    @endhasrole
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Anggota -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="p-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Anggota ({{ $departemen->users->count() }}/{{ $departemen->max_members }})</h3>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($departemen->users as $member)
            <div class="flex items-center gap-3 p-3">
                <img src="{{ $member->avatar_url }}" class="w-8 h-8 rounded-full object-cover" alt="">
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $member->name }}</p>
                    <p class="text-xs text-gray-400">{{ $member->email }}</p>
                </div>
            </div>
            @empty
            <div class="p-4 text-center text-xs text-gray-400">Belum ada anggota</div>
            @endforelse
        </div>
    </div>

    <!-- Projects -->
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="p-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Proyek ({{ $departemen->projects->count() }})</h3>
            <a href="{{ route('dashboard.projects.create') }}" class="text-xs text-indigo-600 hover:text-indigo-700 font-medium">+ Tambah</a>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($departemen->projects as $project)
            <a href="{{ route('dashboard.projects.show', $project) }}" class="block p-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                <div class="flex items-center justify-between">
                    <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $project->name }}</p>
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $project->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                    </span>
                </div>
                <p class="text-xs text-gray-400 mt-1">{{ $project->tasks->count() }} task</p>
            </a>
            @empty
            <div class="p-6 text-center text-xs text-gray-400">Belum ada proyek</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
