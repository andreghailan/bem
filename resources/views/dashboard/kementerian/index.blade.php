@extends('layouts.app')
@section('title', 'Kementerian')
@section('page-title', 'Manajemen Kementerian')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500 text-sm">Total: {{ $kementerian->total() }} kementerian</p>
    @hasrole('super_admin')
    <a href="{{ route('dashboard.kementerian.create') }}" class="btn-primary">
        <i class="fa-solid fa-plus"></i>
        Tambah Kementerian
    </a>
    @endhasrole
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @forelse($kementerian as $kem)
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
        <div class="flex items-start gap-3 mb-3">
            @if($kem->logo)
                <img src="{{ asset('storage/'.$kem->logo) }}" class="w-12 h-12 rounded-xl object-cover shrink-0" alt="">
            @else
                <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center text-indigo-600 font-bold shrink-0">
                    {{ strtoupper(substr($kem->name, 0, 2)) }}
                </div>
            @endif
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-gray-900 dark:text-white truncate">{{ $kem->name }}</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $kem->departemen_count }} departemen</p>
            </div>
        </div>
        @if($kem->description)
            <p class="text-sm text-gray-500 line-clamp-2 mb-4">{{ $kem->description }}</p>
        @endif
        <div class="flex items-center gap-2 pt-3 border-t border-gray-100 dark:border-gray-700">
            <a href="{{ route('dashboard.kementerian.show', $kem) }}" class="flex-1 text-center text-sm text-indigo-600 hover:text-indigo-700 font-medium py-1.5 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors">Detail</a>
            @hasrole('super_admin')
            <a href="{{ route('dashboard.kementerian.edit', $kem) }}" class="flex-1 text-center text-sm text-gray-600 hover:text-gray-700 font-medium py-1.5 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">Edit</a>
            <form method="POST" action="{{ route('dashboard.kementerian.destroy', $kem) }}" onsubmit="return confirm('Hapus kementerian ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-3 text-sm text-red-500 hover:text-red-600 py-1.5 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">Hapus</button>
            </form>
            @endhasrole
        </div>
    </div>
    @empty
    <div class="col-span-3 py-16 text-center text-gray-400">
        <p class="text-sm">Belum ada kementerian. <a href="{{ route('dashboard.kementerian.create') }}" class="text-indigo-600">Tambah sekarang â†’</a></p>
    </div>
    @endforelse
</div>

<div class="mt-6">{{ $kementerian->links() }}</div>
@endsection
