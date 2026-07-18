@extends('layouts.app')
@section('title', 'Dashboard Saya')
@section('page-title', 'Dashboard Saya')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
        <p class="text-sm text-gray-500 mb-2">Task Aktif</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['my_tasks'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
        <p class="text-sm text-gray-500 mb-2">Task Selesai</p>
        <p class="text-2xl font-bold text-emerald-600">{{ $stats['my_tasks_done'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
        <p class="text-sm text-gray-500 mb-2">Task Terlambat</p>
        <p class="text-2xl font-bold text-red-500">{{ $stats['my_tasks_overdue'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
        <p class="text-sm text-gray-500 mb-2">Proyek Tim</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['projects'] }}</p>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
    <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900 dark:text-white">Task Saya</h3>
        @if($departemen)
            <a href="{{ route('dashboard.projects.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">Semua Proyek â†’</a>
        @endif
    </div>
    <div class="divide-y divide-gray-100 dark:divide-gray-700">
        @forelse($myTasks as $task)
        <a href="{{ route('dashboard.tasks.show', $task) }}" class="flex items-center gap-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
            <div class="w-2 h-2 rounded-full mt-0.5 shrink-0
                @if($task->priority === 'critical') bg-red-500
                @elseif($task->priority === 'high') bg-orange-500
                @elseif($task->priority === 'medium') bg-yellow-500
                @else bg-green-500 @endif"></div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $task->title }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ $task->project->name }}</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="text-xs px-2 py-0.5 rounded-full {{ $task->status_color }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                @if($task->due_date)
                    <span class="text-xs {{ $task->due_date->isPast() ? 'text-red-500' : 'text-gray-400' }}">
                        {{ $task->due_date->format('d M') }}
                    </span>
                @endif
            </div>
        </a>
        @empty
        <div class="p-8 text-center text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <p class="text-sm">Tidak ada task aktif. Kerja bagus!</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
