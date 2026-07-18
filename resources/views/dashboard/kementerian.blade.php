@extends('layouts.app')
@section('title', 'Dashboard Kementerian')
@section('page-title', 'Dashboard â€” ' . ($kementerian->name ?? ''))

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
        <p class="text-sm text-gray-500 mb-2">Departemen</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_departemen'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
        <p class="text-sm text-gray-500 mb-2">Total Anggota</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_anggota'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
        <p class="text-sm text-gray-500 mb-2">Total Proyek</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_projects'] }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
        <p class="text-sm text-gray-500 mb-2">Task Selesai</p>
        <p class="text-2xl font-bold text-emerald-600">{{ $stats['tasks_done'] }}</p>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
    <div class="p-5 border-b border-gray-100 dark:border-gray-700">
        <h3 class="font-semibold text-gray-900 dark:text-white">Departemen</h3>
    </div>
    <div class="divide-y divide-gray-100 dark:divide-gray-700">
        @forelse($departemen as $dep)
        <div class="p-4">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-medium text-gray-900 dark:text-white">{{ $dep->name }}</h4>
                    <p class="text-sm text-gray-400 mt-0.5">{{ $dep->users_count }} / {{ $dep->max_members }} anggota Â· {{ $dep->projects_count }} proyek</p>
                </div>
                <a href="{{ route('dashboard.departemen.show', $dep) }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">Lihat â†’</a>
            </div>
            @php
                $depTasks = $dep->projects->flatMap->tasks;
                $doneTasks = $depTasks->where('status', 'done')->count();
                $totalTasks = max($depTasks->count(), 1);
                $pct = round(($doneTasks / $totalTasks) * 100);
            @endphp
            <div class="mt-3 flex items-center gap-2">
                <div class="flex-1 bg-gray-100 dark:bg-gray-700 rounded-full h-1.5">
                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                </div>
                <span class="text-xs text-gray-400">{{ $pct }}%</span>
            </div>
        </div>
        @empty
        <div class="p-6 text-center text-gray-400 text-sm">Belum ada departemen</div>
        @endforelse
    </div>
</div>
@endsection
