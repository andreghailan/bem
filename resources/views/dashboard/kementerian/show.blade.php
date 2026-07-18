@extends('layouts.app')
@section('title', $kementerian->name)
@section('page-title', $kementerian->name)

@section('content')
<div class="flex items-center gap-4 mb-6">
    @if($kementerian->logo)
        <img src="{{ asset('storage/'.$kementerian->logo) }}" class="w-16 h-16 rounded-2xl object-cover" alt="">
    @else
        <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 font-bold text-2xl">
            {{ strtoupper(substr($kementerian->name, 0, 2)) }}
        </div>
    @endif
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $kementerian->name }}</h1>
        @if($kementerian->description)
            <p class="text-gray-500 text-sm mt-1">{{ $kementerian->description }}</p>
        @endif
    </div>
    @hasrole('super_admin')
    <div class="ml-auto flex gap-2">
        <a href="{{ route('dashboard.kementerian.edit', $kementerian) }}" class="btn-secondary">Edit</a>
    </div>
    @endhasrole
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @forelse($departemen as $dep)
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between mb-2">
            <h3 class="font-semibold text-gray-900 dark:text-white">{{ $dep->name }}</h3>
            <span class="text-xs text-gray-400">{{ $dep->users_count }}/{{ $dep->max_members }} anggota</span>
        </div>
        @if($dep->description)
            <p class="text-sm text-gray-500 line-clamp-2 mb-3">{{ $dep->description }}</p>
        @endif
        <div class="flex items-center justify-between text-xs text-gray-400">
            <span>{{ $dep->projects_count }} proyek</span>
            <a href="{{ route('dashboard.departemen.show', $dep) }}" class="text-indigo-600 hover:text-indigo-700 font-medium">Detail â†’</a>
        </div>
    </div>
    @empty
    <div class="col-span-3 py-12 text-center text-gray-400 text-sm">Belum ada departemen</div>
    @endforelse
</div>
@endsection
