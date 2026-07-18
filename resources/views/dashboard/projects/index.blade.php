@extends('layouts.app')
@section('title', 'Proyek')
@section('page-title', 'Daftar Proyek')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500 text-sm">{{ $projects->total() }} proyek</p>
    @hasrole('super_admin|admin|kementerian|departemen')
    <a href="{{ route('dashboard.projects.create') }}" class="btn-primary">
        <i class="fa-solid fa-plus"></i>
        Buat Proyek
    </a>
    @endhasrole
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @forelse($projects as $project)
    <a href="{{ route('dashboard.projects.show', $project) }}" class="block bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 hover:shadow-md transition-all group">
        <div class="flex items-start justify-between mb-3">
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-gray-900 dark:text-white truncate group-hover:text-indigo-600 transition-colors">{{ $project->name }}</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $project->departemen->name ?? '' }}</p>
            </div>
            <span class="shrink-0 ml-2 text-xs px-2 py-0.5 rounded-full
                @if($project->status === 'active') bg-emerald-100 text-emerald-700
                @elseif($project->status === 'on_hold') bg-yellow-100 text-yellow-700
                @elseif($project->status === 'completed') bg-blue-100 text-blue-700
                @else bg-red-100 text-red-700 @endif">
                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
            </span>
        </div>

        @if($project->description)
            <p class="text-sm text-gray-500 line-clamp-2 mb-3">{{ $project->description }}</p>
        @endif

        <div class="flex items-center gap-3 text-xs text-gray-400">
            <span class="flex items-center gap-1">
                <i class="fa-solid fa-briefcase"></i>
                {{ $project->tasks_count }} task
            </span>
            @if($project->end_date)
            <span class="flex items-center gap-1 {{ $project->end_date->isPast() && $project->status !== 'completed' ? 'text-red-400' : '' }}">
                <i class="fa-solid fa-calendar"></i>
                {{ $project->end_date->format('d M Y') }}
            </span>
            @endif
            <span class="ml-auto">{{ $project->created_at->diffForHumans() }}</span>
        </div>
    </a>
    @empty
    <div class="col-span-3 py-16 text-center text-gray-400">
        <i class="fa-solid fa-briefcase"></i>
        <p class="text-sm">Belum ada proyek. <a href="{{ route('dashboard.projects.create') }}" class="text-indigo-600">Buat sekarang â†’</a></p>
    </div>
    @endforelse
</div>
<div class="mt-4">{{ $projects->links() }}</div>
@endsection
